<?php

namespace Tests\Feature\Models;

use App\Enums\ProficiencyLevel;
use App\Models\ContactMessage;
use App\Models\CvDocument;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\Technology;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Eloquent\MassAssignmentException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelBehaviourTest extends TestCase
{
    use RefreshDatabase;

    public function test_slugs_are_generated_unique_and_stable(): void
    {
        $a = Project::create(['title' => 'My Project']);
        $b = Project::create(['title' => 'My Project']);

        $this->assertSame('my-project', $a->slug);
        $this->assertSame('my-project-2', $b->slug);

        $a->update(['title' => 'Renamed']);
        $this->assertSame('my-project', $a->fresh()->slug, 'Renaming must not change the public URL.');
    }

    public function test_publishing_sets_published_at_once(): void
    {
        $project = Project::create(['title' => 'X']);
        $this->assertNull($project->published_at);

        $project->update(['is_published' => true]);
        $first = $project->fresh()->published_at;
        $this->assertNotNull($first);

        $this->travel(1)->day();
        $project->update(['is_published' => false]);
        $project->update(['is_published' => true]);
        $this->assertEquals($first, $project->fresh()->published_at);
    }

    public function test_deleting_a_project_removes_images_and_technology_links(): void
    {
        $project = Project::create(['title' => 'X']);
        ProjectImage::create(['project_id' => $project->id, 'path' => 'projects/a.jpg']);
        $project->technologies()->sync(Technology::idsFromNames(['Laravel', 'laravel', ' MySQL ', '']));

        $this->assertSame(2, Technology::count(), 'Duplicates and blanks are ignored.');

        $project->delete();

        $this->assertDatabaseCount('project_images', 0);
        $this->assertDatabaseCount('project_technology', 0);
        $this->assertSame(2, Technology::count(), 'Technologies are kept for reuse.');
    }

    public function test_deleting_a_category_keeps_its_skills(): void
    {
        $category = SkillCategory::create(['name' => 'Backend']);
        $skill = Skill::create(['name' => 'PHP', 'skill_category_id' => $category->id, 'level' => 'advanced']);

        $category->delete();

        $this->assertNull($skill->fresh()->skill_category_id);
        $this->assertSame(ProficiencyLevel::Advanced, $skill->fresh()->level);
    }

    public function test_settings_are_cached_and_refreshed_on_write(): void
    {
        Setting::put(['contact_email' => 'a@example.test']);
        $this->assertSame('a@example.test', Setting::get('contact_email'));

        Setting::put(['contact_email' => 'b@example.test']);
        $this->assertSame('b@example.test', Setting::get('contact_email'));

        Setting::put(['contact_email' => '']);
        $this->assertSame('fallback', Setting::get('contact_email', 'fallback'));
    }

    public function test_only_one_cv_is_active(): void
    {
        $old = CvDocument::create(['original_name' => 'a.pdf', 'path' => 'cv/a.pdf', 'size' => 10]);
        $new = CvDocument::create(['original_name' => 'b.pdf', 'path' => 'cv/b.pdf', 'size' => 10]);

        $old->activate();
        $new->activate();

        $this->assertFalse($old->fresh()->is_active);
        $this->assertTrue(CvDocument::current()->is($new));
    }

    public function test_message_search_and_read_state(): void
    {
        $m = ContactMessage::create(['name' => 'Ann', 'email' => 'ann@example.test', 'subject' => 'Hello', 'message' => 'Project 100% ready?']);
        ContactMessage::create(['name' => 'Bob', 'email' => 'bob@example.test', 'subject' => 'Hi', 'message' => 'Other']);

        $this->assertSame(1, ContactMessage::search('100%')->count());
        $this->assertSame(2, ContactMessage::unread()->count());

        $m->markAsRead();
        $this->assertSame(1, ContactMessage::unread()->count());

        $m->markAsUnread();
        $this->assertSame(2, ContactMessage::unread()->count());
    }

    public function test_is_admin_cannot_be_mass_assigned(): void
    {
        $this->expectException(MassAssignmentException::class);

        User::create(['name' => 'X', 'email' => 'x@example.test', 'password' => 'secret', 'is_admin' => true]);
    }

    public function test_seeders_are_idempotent_and_publish_nothing(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, Project::count());
        $this->assertSame(0, Project::published()->count());
        $this->assertSame(0, Skill::visible()->count());
        $this->assertSame(0, User::count(), 'Seeders never create an administrator.');
    }
}

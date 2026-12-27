<?php

namespace Tests\Feature\Admin;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\SkillCategory;

class ContentManagementTest extends AdminTestCase
{
    public function test_skill_crud_and_visibility(): void
    {
        $category = SkillCategory::create(['name' => 'Backend']);

        $this->post('/admin/skills', [
            'name' => 'Laravel', 'skill_category_id' => $category->id, 'level' => 'advanced',
            'icon' => 'laravel', 'description' => 'Daily driver', 'is_visible' => '1', 'sort_order' => '1',
        ])->assertRedirect('/admin/skills');

        $skill = Skill::firstOrFail();
        $this->get('/')->assertSee('Laravel')->assertSee('Daily driver')->assertSee('Advanced');

        $this->put("/admin/skills/{$skill->id}", ['name' => 'Laravel', 'skill_category_id' => '', 'level' => 'expert', 'is_visible' => '1'])->assertSessionHasNoErrors();
        $this->assertSame('expert', $skill->fresh()->level->value);
        $this->assertNull($skill->fresh()->skill_category_id);

        $this->patch("/admin/skills/{$skill->id}/toggle");
        $this->assertFalse($skill->fresh()->is_visible);
        $this->get('/')->assertDontSee('Daily driver');

        $this->delete("/admin/skills/{$skill->id}");
        $this->assertModelMissing($skill);
    }

    public function test_skill_validation(): void
    {
        Skill::create(['name' => 'PHP']);

        $this->post('/admin/skills', ['name' => 'PHP', 'level' => 'godlike', 'icon' => '../../etc/passwd', 'skill_category_id' => 999])
            ->assertSessionHasErrors(['name', 'level', 'icon', 'skill_category_id']);
    }

    public function test_skill_categories(): void
    {
        $this->post('/admin/skill-categories', ['name' => 'Frontend', 'sort_order' => 2])->assertSessionHas('success');
        $category = SkillCategory::firstOrFail();

        $this->post('/admin/skill-categories', ['name' => 'Frontend'])->assertSessionHasErrorsIn('category', 'name');

        $this->put("/admin/skill-categories/{$category->id}", ['name' => 'Front-end'])->assertSessionHas('success');
        $this->assertSame('Front-end', $category->fresh()->name);

        $skill = Skill::create(['name' => 'CSS', 'skill_category_id' => $category->id]);
        $this->delete("/admin/skill-categories/{$category->id}");
        $this->assertNull($skill->fresh()->skill_category_id);
    }

    public function test_experience_rules_and_public_display(): void
    {
        $base = ['organization' => 'Acme', 'job_title' => 'Developer', 'start_date' => '2024-01-01', 'is_visible' => '1'];

        $this->post('/admin/experiences', $base + ['is_current' => '0'])->assertSessionHasErrors('end_date');
        $this->post('/admin/experiences', $base + ['is_current' => '0', 'end_date' => '2023-01-01'])->assertSessionHasErrors('end_date');

        $this->post('/admin/experiences', $base + [
            'is_current' => '1', 'end_date' => '2025-01-01',
            'responsibilities' => "Build features\nReview code",
            'achievements' => 'Shipped v2',
        ])->assertRedirect('/admin/experiences');

        $job = Experience::firstOrFail();
        $this->assertNull($job->end_date, 'End date is cleared for current roles.');
        $this->assertSame(['Build features', 'Review code'], $job->responsibilities);
        $this->get('/')->assertSee('Acme')->assertSee('Present')->assertSee('Shipped v2');

        $this->delete("/admin/experiences/{$job->id}");
        $this->assertDatabaseCount('experiences', 0);
    }

    public function test_education_cannot_be_visible_without_institution(): void
    {
        $this->post('/admin/education', ['qualification' => 'HND', 'is_visible' => '1'])->assertSessionHasErrors('institution');

        $this->post('/admin/education', ['qualification' => 'HND', 'field_of_study' => 'Computer Science', 'is_visible' => '0'])->assertRedirect('/admin/education');
        $entry = Education::firstOrFail();
        $this->get('/')->assertSee('Education details are being updated.')->assertDontSee('Computer Science');

        $this->put("/admin/education/{$entry->id}", ['qualification' => 'HND', 'field_of_study' => 'Computer Science', 'institution' => 'Test Institute', 'start_date' => '2020-09-01', 'end_date' => '2022-07-01', 'is_visible' => '1'])
            ->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Test Institute')->assertSee('2020 — 2022');
    }
}

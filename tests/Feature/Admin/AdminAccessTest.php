<?php

namespace Tests\Feature\Admin;

use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private const PAGES = [
        '/admin', '/admin/projects', '/admin/projects/create', '/admin/skills', '/admin/skills/create',
        '/admin/experiences', '/admin/experiences/create', '/admin/education', '/admin/education/create',
        '/admin/about', '/admin/messages', '/admin/cv', '/admin/settings', '/admin/activity', '/admin/account',
    ];

    public function test_guests_are_redirected_from_every_admin_page(): void
    {
        foreach (self::PAGES as $page) {
            $this->get($page)->assertRedirect('/admin/login');
        }
    }

    public function test_guests_cannot_change_anything(): void
    {
        $this->seed(DatabaseSeeder::class);
        $project = Project::first();

        $this->post('/admin/projects', ['title' => 'Hack'])->assertRedirect('/admin/login');
        $this->put("/admin/projects/{$project->slug}", ['title' => 'Hack'])->assertRedirect('/admin/login');
        $this->delete("/admin/projects/{$project->slug}")->assertRedirect('/admin/login');
        $this->put('/admin/settings', ['site_title' => 'Hack'])->assertRedirect('/admin/login');

        $this->assertSame('Kids Luxury Cars', $project->fresh()->title);
        $this->assertDatabaseCount('projects', 1);
    }

    public function test_non_admin_users_cannot_use_admin_actions(): void
    {
        $message = ContactMessage::create(['name' => 'A', 'email' => 'a@example.test', 'subject' => 'Hi', 'message' => 'Hello there']);

        $this->actingAs(User::factory()->create())
            ->delete("/admin/messages/{$message->id}")
            ->assertRedirect('/admin/login');

        $this->assertModelExists($message);
    }

    public function test_every_admin_page_renders_for_an_administrator(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->admin()->create());

        foreach (self::PAGES as $page) {
            $this->get($page)->assertOk();
        }

        $this->get('/admin/projects/kids-luxury-cars/edit')->assertOk()->assertSee('Kids Luxury Cars');
    }
}

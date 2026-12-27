<?php

namespace Tests\Feature\Admin;

use App\Models\Project;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProjectManagementTest extends AdminTestCase
{
    private function payload(array $overrides = []): array
    {
        return $overrides + [
            'title' => 'Kids Luxury Cars',
            'category' => 'E-commerce',
            'summary' => 'An online store.',
            'description' => "## Overview\nBuilt with care.",
            'role' => 'Full-stack developer',
            'key_features' => "Product catalogue\n- Shopping cart\n\n• Multi-currency",
            'technologies' => 'Laravel, MySQL, laravel , Tailwind CSS',
            'live_url' => 'https://kidsluxurycars.com',
            'repository_url' => '',
            'status' => 'deployed',
            'is_published' => '1',
            'is_featured' => '1',
            'sort_order' => '0',
        ];
    }

    public function test_admin_can_create_a_project_with_cover_features_and_technologies(): void
    {
        $response = $this->post('/admin/projects', $this->payload([
            'cover' => UploadedFile::fake()->image('cover.jpg', 2400, 1500),
        ]));

        $project = Project::firstOrFail();
        $response->assertRedirect("/admin/projects/{$project->slug}/edit");

        $this->assertSame('kids-luxury-cars', $project->slug);
        $this->assertSame(['Product catalogue', 'Shopping cart', 'Multi-currency'], $project->key_features);
        $this->assertSame(['Laravel', 'MySQL', 'Tailwind CSS'], $project->technologies->pluck('name')->all());
        $this->assertNotNull($project->published_at);

        // Cover re-encoded, resized to max 1920 wide, with a WebP copy.
        Storage::disk('public')->assertExists($project->cover_image);
        Storage::disk('public')->assertExists(str_replace('.jpg', '.webp', $project->cover_image));
        [$w] = getimagesizefromstring(Storage::disk('public')->get($project->cover_image));
        $this->assertSame(1920, $w);

        $this->assertDatabaseHas('activities', ['action' => 'created', 'subject_id' => $project->id]);

        // Reflected on the public site.
        $this->get('/')->assertSee('Kids Luxury Cars');
        $this->get('/projects/kids-luxury-cars')->assertOk()->assertSee('Multi-currency')->assertSee('Tailwind CSS');
    }

    public function test_validation_rejects_bad_input(): void
    {
        $this->post('/admin/projects', $this->payload([
            'title' => '',
            'live_url' => 'javascript:alert(1)',
            'status' => 'nonsense',
            'started_at' => '2025-06-01',
            'completed_at' => '2025-01-01',
            'slug' => 'has spaces!',
        ]))->assertSessionHasErrors(['title', 'live_url', 'status', 'completed_at', 'slug']);

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_dangerous_uploads_are_rejected(): void
    {
        $svg = UploadedFile::fake()->createWithContent('cover.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');
        $this->post('/admin/projects', $this->payload(['cover' => $svg]))->assertSessionHasErrors('cover');

        $php = UploadedFile::fake()->createWithContent('cover.jpg', '<?php echo "pwned"; ?>');
        $this->post('/admin/projects', $this->payload(['cover' => $php]))->assertSessionHasErrors('cover');

        $tiny = UploadedFile::fake()->image('cover.png', 100, 100);
        $this->post('/admin/projects', $this->payload(['cover' => $tiny]))->assertSessionHasErrors('cover');

        $this->assertDatabaseCount('projects', 0);
        $this->assertEmpty(Storage::disk('public')->allFiles());
    }

    public function test_replacing_and_removing_the_cover_cleans_up_files(): void
    {
        $this->post('/admin/projects', $this->payload(['cover' => UploadedFile::fake()->image('a.jpg', 1600, 1000)]));
        $project = Project::first();
        $first = $project->cover_image;

        $this->put("/admin/projects/{$project->slug}", $this->payload(['cover' => UploadedFile::fake()->image('b.jpg', 1600, 1000)]));
        $second = $project->fresh()->cover_image;
        $this->assertNotSame($first, $second);
        Storage::disk('public')->assertMissing($first);

        $this->put("/admin/projects/{$project->slug}", $this->payload(['remove_cover' => '1']));
        $this->assertNull($project->fresh()->cover_image);
        Storage::disk('public')->assertMissing($second);
    }

    public function test_publish_and_feature_toggles(): void
    {
        $project = Project::create(['title' => 'Toggle me']);

        $this->patch("/admin/projects/{$project->slug}/toggle", ['field' => 'is_published'])->assertSessionHas('success');
        $this->assertTrue($project->fresh()->is_published);
        $this->get('/projects/toggle-me')->assertOk();

        $this->patch("/admin/projects/{$project->slug}/toggle", ['field' => 'is_published']);
        $this->get('/projects/toggle-me')->assertNotFound();

        $this->patch("/admin/projects/{$project->slug}/toggle", ['field' => 'is_featured']);
        $this->assertTrue($project->fresh()->is_featured);

        $this->patch("/admin/projects/{$project->slug}/toggle", ['field' => 'title'])->assertSessionHasErrors('field');
    }

    public function test_screenshots_can_be_uploaded_edited_and_deleted(): void
    {
        $project = Project::create(['title' => 'Gallery', 'is_published' => true]);

        $this->post("/admin/projects/{$project->slug}/images", [
            'screenshots' => [UploadedFile::fake()->image('1.png', 1200, 800), UploadedFile::fake()->image('2.jpg', 1200, 800)],
        ])->assertSessionHas('success');

        $images = $project->images()->get();
        $this->assertCount(2, $images);
        $this->assertSame(1200, $images[0]->width);

        $this->patch("/admin/projects/{$project->slug}/images/{$images[0]->id}", ['alt' => 'Home page', 'caption' => 'The landing page', 'sort_order' => 5]);
        $this->assertSame('Home page', $images[0]->fresh()->alt);
        $this->get('/projects/gallery')->assertSee('The landing page');

        $path = $images[1]->path;
        $this->delete("/admin/projects/{$project->slug}/images/{$images[1]->id}");
        $this->assertCount(1, $project->images()->get());
        Storage::disk('public')->assertMissing($path);
    }

    public function test_images_of_another_project_cannot_be_touched(): void
    {
        $a = Project::create(['title' => 'A']);
        $b = Project::create(['title' => 'B']);
        $image = $b->images()->create(['path' => 'projects/x.jpg']);

        $this->delete("/admin/projects/{$a->slug}/images/{$image->id}")->assertNotFound();
        $this->assertModelExists($image);
    }

    public function test_deleting_a_project_removes_all_its_files(): void
    {
        $this->post('/admin/projects', $this->payload(['cover' => UploadedFile::fake()->image('a.jpg', 1600, 1000)]));
        $project = Project::first();
        $this->post("/admin/projects/{$project->slug}/images", ['screenshots' => [UploadedFile::fake()->image('1.png', 800, 600)]]);

        $this->assertNotEmpty(Storage::disk('public')->allFiles());

        $this->delete("/admin/projects/{$project->slug}")->assertRedirect('/admin/projects');

        $this->assertDatabaseCount('projects', 0);
        $this->assertDatabaseCount('project_images', 0);
        $this->assertEmpty(Storage::disk('public')->allFiles());
    }

    public function test_project_list_search_and_filters(): void
    {
        Project::create(['title' => 'Alpha Store', 'is_published' => true]);
        Project::create(['title' => 'Beta Draft']);

        $this->get('/admin/projects?q=alpha')->assertSee('Alpha Store')->assertDontSee('Beta Draft');
        $this->get('/admin/projects?filter=draft')->assertSee('Beta Draft')->assertDontSee('Alpha Store');
    }
}

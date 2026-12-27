<?php

namespace Tests\Feature\Site;

use App\Models\CvDocument;
use App\Models\Education;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\SocialLink;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_home_page_shows_identity_and_hides_unconfirmed_content(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('DARILE')
            ->assertSee('Software Engineer')
            ->assertSee('Building digital solutions.')
            ->assertSee('name="description"', false)
            ->assertSee('og:title', false)
            ->assertSee('application/ld+json', false)
            // Seeded drafts must not leak.
            ->assertDontSee('Kids Luxury Cars')
            ->assertDontSee('id="skills"', false)
            ->assertDontSee('id="education"', false)
            ->assertDontSee('id="about"', false);
    }

    public function test_published_content_appears_and_navigation_follows_it(): void
    {
        Project::where('slug', 'kids-luxury-cars')->update(['is_published' => true]);
        Skill::where('name', 'Laravel')->update(['is_visible' => true, 'level' => 'advanced']);
        Education::where('qualification', 'HND')->update(['is_visible' => true, 'institution' => 'Test Institute']);
        SocialLink::create(['platform' => 'github', 'url' => 'https://github.com/example']);
        Setting::put(['about_intro' => 'Hello from the about section.']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Kids Luxury Cars')
            ->assertSee('Laravel')
            ->assertSee('Advanced')
            ->assertSee('Test Institute')
            ->assertSee('Hello from the about section.')
            ->assertSee('https://github.com/example')
            ->assertSee('href="#skills"', false)
            ->assertSee('href="#education"', false);
    }

    public function test_project_pages_only_show_published_projects(): void
    {
        $this->get('/projects/kids-luxury-cars')->assertNotFound();
        $this->get('/projects')->assertOk()->assertSee('Projects coming soon')->assertDontSee('Kids Luxury Cars');

        Project::where('slug', 'kids-luxury-cars')->update(['is_published' => true]);

        $this->get('/projects')->assertOk()->assertSee('Kids Luxury Cars');
        $this->get('/projects/kids-luxury-cars')
            ->assertOk()
            ->assertSee('Kids Luxury Cars')
            ->assertSee('https://kidsluxurycars.com')
            ->assertSee('og:type" content="article"', false);
    }

    public function test_projects_can_be_filtered_by_category(): void
    {
        Project::create(['title' => 'Shop', 'category' => 'E-commerce', 'is_published' => true]);
        Project::create(['title' => 'Tool', 'category' => 'Utility', 'is_published' => true]);

        $this->get('/projects?category=Utility')->assertOk()->assertSee('Tool')->assertDontSee('>Shop<', false);
        $this->get('/projects?category=<script>')->assertOk()->assertSee('Shop')->assertSee('Tool');
    }

    public function test_project_markdown_is_rendered_safely(): void
    {
        Project::create([
            'title' => 'Safe',
            'is_published' => true,
            'description' => "**Bold** <script>alert('x')</script> [bad](javascript:alert(1))",
        ]);

        $this->get('/projects/safe')
            ->assertOk()
            ->assertSee('<strong>Bold</strong>', false)
            ->assertDontSee("<script>alert('x')</script>", false)
            ->assertDontSee('javascript:alert', false);
    }

    public function test_cv_download(): void
    {
        $this->get('/cv')->assertNotFound();

        Storage::fake('local');
        Storage::disk('local')->put('cv/test.pdf', '%PDF-1.4 test');
        $cv = CvDocument::create(['original_name' => 'test.pdf', 'path' => 'cv/test.pdf', 'size' => 13]);
        $cv->activate();

        $this->get('/')->assertSee(route('cv.download'));

        $this->get('/cv')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertDownload('Darile-Wilson-CV.pdf');

        $this->assertSame(1, $cv->fresh()->download_count);
    }
}

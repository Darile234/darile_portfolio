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
            ->assertSeeText('Building digital solutions.')
            ->assertSee('name="description"', false)
            ->assertSee('og:title', false)
            ->assertSee('application/ld+json', false)
            // Seeded drafts and hidden entries must not leak…
            ->assertDontSee('Kids Luxury Cars')
            ->assertDontSee('PHP</span>', false)
            ->assertDontSee('HND')
            // …but every menu section exists, with a "being updated" note, so no link is dead.
            ->assertSee('id="about"', false)
            ->assertSee('id="experience"', false)
            ->assertSee('id="education"', false)
            ->assertSee('Education details are being updated.')
            ->assertSee('href="#about"', false)
            ->assertSee('href="#experience"', false)
            ->assertSee(route('cv.download'), false);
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

        // The header dropdown lists every published project, so check the result cards only.
        $this->get('/projects?category=Utility')->assertOk()->assertSee('focus:outline-none">Tool</a>', false)->assertDontSee('focus:outline-none">Shop</a>', false);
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
        // No CV yet: the button still works and leads to the contact form.
        $this->get('/cv')->assertRedirect(route('contact.create', ['subject' => 'CV request']));
        $this->followingRedirects()->get('/cv')->assertSee('My latest CV is being updated')->assertSee('value="CV request"', false);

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

    public function test_headline_highlights_are_escaped_and_quick_facts_are_always_listed(): void
    {
        Setting::put([
            'hero_headline' => '*Building* <b>safe</b> things.',
            'about_intro' => 'Hello.',
            'about_fact_education' => 'HND in Computer Science',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('<span class="text-gold">Building</span>', false)
            ->assertDontSee('<b>safe</b>', false)
            ->assertSee('HND in Computer Science')
            ->assertSee('Career Goal') // not filled in yet: listed with a "Being updated" note
            ->assertSee('Being updated')
            ->assertSee('Learn More')
            ->assertDontSee('data-disclosure=', false); // no extra biography, so "Learn More" is a plain link
    }

    public function test_light_and_dark_mode_toggle_is_available(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-theme-toggle', false)
            ->assertSee('aria-label="Switch to light mode"', false)
            ->assertSee("localStorage.getItem('dw-theme')", false);
    }

    public function test_header_projects_dropdown_lists_only_published_projects(): void
    {
        Project::create(['title' => 'Visible One', 'is_published' => true]);

        $this->get('/contact')
            ->assertOk()
            ->assertSee('id="nav-projects"', false)
            ->assertSee('Visible One')
            ->assertDontSee('Kids Luxury Cars');
    }

    public function test_social_platform_icons_render_from_synced_logos(): void
    {
        SocialLink::create(['platform' => 'telegram', 'url' => 'https://t.me/example', 'is_visible' => true]);

        $this->get('/')->assertOk()->assertSee('https://t.me/example', false)->assertSee('Telegram (opens in a new tab)');
    }

    public function test_legal_pages_are_public_and_linked_from_every_page(): void
    {
        $this->get('/privacy-policy')->assertOk()->assertSee('Privacy')->assertSee('contact form');
        $this->get('/terms')->assertOk()->assertSee('Terms');

        $this->get('/')->assertSee(route('privacy'), false)->assertSee(route('terms'), false);
        $this->get('/sitemap.xml')->assertSee(route('privacy'), false)->assertSee(route('terms'), false);
    }
}

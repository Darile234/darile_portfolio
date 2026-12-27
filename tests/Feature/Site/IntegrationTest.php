<?php

namespace Tests\Feature\Site;

use App\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class IntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_sitemap_lists_only_public_pages(): void
    {
        Project::create(['title' => 'Public One', 'is_published' => true]);

        $response = $this->get('/sitemap.xml')->assertOk()->assertHeader('content-type', 'application/xml; charset=UTF-8');
        $xml = simplexml_load_string($response->getContent());
        $locs = collect();
        foreach ($xml->url as $url) {
            $locs->push((string) $url->loc);
        }

        $this->assertCount(6, $locs); // home, projects, contact, privacy, terms + the published project

        $this->assertTrue($locs->contains(route('home')));
        $this->assertTrue($locs->contains(route('projects.show', 'public-one')));
        $this->assertFalse($locs->contains(route('projects.show', 'kids-luxury-cars')), 'Drafts are not listed.');
        $this->assertFalse($locs->contains(fn ($l) => str_contains($l, '/admin')));
    }

    public function test_robots_blocks_everything_outside_production(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /');
    }

    public function test_robots_in_production_points_to_sitemap_and_hides_admin(): void
    {
        $this->app['env'] = 'production';

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap: '.route('sitemap'));
    }

    public function test_security_headers_and_csp_nonce(): void
    {
        $response = $this->get('/')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        $csp = $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("frame-ancestors 'none'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertMatchesRegularExpression("/script-src 'self' 'nonce-([A-Za-z0-9+\/=]+)'/", $csp);

        preg_match("/'nonce-([^']+)'/", $csp, $m);
        $response->assertSee('nonce="'.$m[1].'"', false);

        // No inline event handlers anywhere they would be blocked by the CSP.
        $this->assertDoesNotMatchRegularExpression('/\son(click|change|submit|load)=/i', $response->getContent());
    }

    public function test_admin_pages_have_no_inline_event_handlers(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        foreach (['/admin', '/admin/projects', '/admin/messages', '/admin/settings', '/admin/skills'] as $page) {
            $this->assertDoesNotMatchRegularExpression('/\son(click|change|submit|load)=/i', $this->get($page)->getContent(), $page);
        }
    }

    public function test_branded_404_page(): void
    {
        $this->get('/no-such-page')
            ->assertNotFound()
            ->assertSee('Page not found')
            ->assertSee('Back to home')
            ->assertSee('noindex', false);
    }

    public function test_500_page_does_not_leak_details_in_production(): void
    {
        config(['app.debug' => false]);
        Route::get('/__boom', fn () => throw new \RuntimeException('secret-internal-detail'));

        $this->get('/__boom')
            ->assertStatus(500)
            ->assertSee('Something went wrong')
            ->assertDontSee('secret-internal-detail')
            ->assertDontSee('RuntimeException');
    }

    public function test_home_page_query_count_stays_small(): void
    {
        Project::query()->update(['is_published' => true]);
        $this->get('/'); // warm caches

        DB::enableQueryLog();
        $this->get('/')->assertOk();
        $count = count(DB::getQueryLog());

        $this->assertLessThanOrEqual(12, $count, "Home page ran {$count} queries.");
    }

    public function test_default_social_image_is_the_branded_card(): void
    {
        $this->get('/')->assertSee('images/brand/dw-og.png', false);
    }
}

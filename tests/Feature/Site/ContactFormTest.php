<?php

namespace Tests\Feature\Site;

use App\Http\Requests\Site\ContactRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    /** A token issued long enough ago to pass the "too fast" check. */
    private function validPayload(array $overrides = []): array
    {
        return $overrides + [
            'name' => 'Jane Visitor',
            'email' => 'Jane@Example.test',
            'subject' => 'Project enquiry',
            'message' => 'Hello, I would like to discuss a project.',
            'website' => '',
            'form_token' => Crypt::encryptString((string) now()->subSeconds(30)->timestamp),
        ];
    }

    public function test_contact_page_renders_form_with_spam_protection(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee('name="form_token"', false)
            ->assertSee('name="website"', false);
    }

    public function test_valid_message_is_stored(): void
    {
        $this->from('/contact')->post('/contact', $this->validPayload())
            ->assertRedirect('/contact#contact')
            ->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Jane Visitor',
            'email' => 'jane@example.test',
            'subject' => 'Project enquiry',
            'read_at' => null,
        ]);
    }

    public function test_invalid_input_is_rejected_with_errors(): void
    {
        $this->from('/contact')->post('/contact', $this->validPayload([
            'name' => '',
            'email' => 'not-an-email',
            'subject' => 'x',
            'message' => 'short',
        ]))->assertRedirect('/contact')->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_honeypot_submissions_are_silently_discarded(): void
    {
        $this->post('/contact', $this->validPayload(['website' => 'http://spam.example']))
            ->assertSessionHas('contact_success');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_instant_and_forged_submissions_are_discarded(): void
    {
        $this->post('/contact', $this->validPayload(['form_token' => ContactRequest::token()]));
        $this->post('/contact', $this->validPayload(['form_token' => 'forged']));
        $this->post('/contact', $this->validPayload(['form_token' => Crypt::encryptString((string) now()->subHours(3)->timestamp)]));

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_message_content_is_escaped_when_echoed_back(): void
    {
        $this->from('/contact')->post('/contact', $this->validPayload(['subject' => '<b>x</b>', 'message' => '']));

        $this->get('/contact')->assertSee('&lt;b&gt;x&lt;/b&gt;', false);
    }

    public function test_contact_form_is_rate_limited(): void
    {
        $this->post('/contact', $this->validPayload());
        $this->post('/contact', $this->validPayload());
        $this->from('/contact')->post('/contact', $this->validPayload())
            ->assertRedirect('/contact')
            ->assertSessionHasErrors('message')
            ->assertSessionHasInput('subject', 'Project enquiry');

        $this->assertDatabaseCount('contact_messages', 2);
    }

    public function test_a_foreign_referer_never_becomes_a_redirect_target(): void
    {
        $evil = ['Referer' => 'https://evil.example/phish'];

        $this->withHeaders($evil)->withServerVariables(['REMOTE_ADDR' => '10.0.0.1'])->post('/contact', $this->validPayload())
            ->assertRedirect(route('contact.create').'#contact');

        $this->withHeaders($evil)->withServerVariables(['REMOTE_ADDR' => '10.0.0.2'])->post('/contact', $this->validPayload(['email' => 'not-an-email']))
            ->assertRedirect(route('contact.create'));

        // Same-site pages are still honoured (the home page form returns to the home page).
        $this->withHeaders(['Referer' => route('home')])->withServerVariables(['REMOTE_ADDR' => '10.0.0.3'])->post('/contact', $this->validPayload())
            ->assertRedirect(route('home').'#contact');
    }

    public function test_page_expired_screen_does_not_link_to_a_foreign_site(): void
    {
        Route::middleware('web')->get('/__test-419', fn () => abort(419));

        $this->withHeaders(['Referer' => 'https://evil.example/'])
            ->get('/__test-419')->assertStatus(419)->assertSee('Page expired')->assertDontSee('evil.example');
    }
}

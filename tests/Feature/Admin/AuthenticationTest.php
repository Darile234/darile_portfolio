<?php

namespace Tests\Feature\Admin;

use App\Http\Requests\Admin\LoginRequest;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(array $attributes = []): User
    {
        return User::factory()->admin()->create($attributes + ['email' => 'admin@example.test', 'password' => 'Str0ng!Passw0rd']);
    }

    public function test_login_page_renders_with_csrf_field_and_noindex(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee('noindex, nofollow', false);
    }

    public function test_guests_are_redirected_from_every_admin_page_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->post('/admin/logout')->assertRedirect('/admin/login');
    }

    public function test_admin_can_sign_in(): void
    {
        $admin = $this->admin();

        $this->post('/admin/login', ['email' => 'ADMIN@example.test ', 'password' => 'Str0ng!Passw0rd'])
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin);
        $this->assertNotNull($admin->fresh()->last_login_at);
        $this->assertDatabaseHas('activities', ['user_id' => $admin->id, 'action' => 'login']);

        $this->get('/admin')->assertOk()->assertSee('Welcome');
    }

    public function test_wrong_password_is_rejected_with_a_generic_message(): void
    {
        $this->admin();

        $this->from('/admin/login')
            ->post('/admin/login', ['email' => 'admin@example.test', 'password' => 'wrong-password'])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors(['email' => __('auth.failed')]);

        $this->assertGuest();
    }

    public function test_non_admin_accounts_cannot_sign_in(): void
    {
        User::factory()->create(['email' => 'user@example.test', 'password' => 'Str0ng!Passw0rd']);

        $this->post('/admin/login', ['email' => 'user@example.test', 'password' => 'Str0ng!Passw0rd'])
            ->assertSessionHasErrors(['email' => __('auth.failed')]);

        $this->assertGuest();
    }

    public function test_an_authenticated_non_admin_is_logged_out_of_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertRedirect('/admin/login');

        $this->assertGuest();
    }

    public function test_account_is_locked_after_too_many_failed_attempts(): void
    {
        $this->admin();

        for ($i = 0; $i < LoginRequest::MAX_ATTEMPTS; $i++) {
            $this->post('/admin/login', ['email' => 'admin@example.test', 'password' => 'wrong']);
        }

        // Even the correct password is refused during the lockout.
        $response = $this->post('/admin/login', ['email' => 'admin@example.test', 'password' => 'Str0ng!Passw0rd']);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Too many login attempts', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_successful_login_clears_failed_attempts(): void
    {
        $this->admin();

        $this->post('/admin/login', ['email' => 'admin@example.test', 'password' => 'wrong']);
        $this->post('/admin/login', ['email' => 'admin@example.test', 'password' => 'Str0ng!Passw0rd']);

        $this->assertSame(0, RateLimiter::attempts('admin-login|admin@example.test|127.0.0.1'));
    }

    public function test_per_ip_throttle_blocks_login_floods(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/admin/login', ['email' => "user{$i}@example.test", 'password' => 'x']);
        }

        $this->post('/admin/login', ['email' => 'other@example.test', 'password' => 'x'])->assertStatus(429);
    }

    public function test_signed_in_admin_visiting_login_is_sent_to_dashboard(): void
    {
        $this->actingAs($this->admin())->get('/admin/login')->assertRedirect('/admin');
    }

    public function test_admin_can_sign_out(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/logout')->assertRedirect('/admin/login');

        $this->assertGuest();
        $this->assertSame('logout', Activity::latest('id')->first()->action);
    }
}

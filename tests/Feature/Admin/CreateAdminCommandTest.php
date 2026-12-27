<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_an_administrator_with_a_hashed_password(): void
    {
        $this->artisan('admin:create', ['--email' => 'Owner@Example.test', '--name' => 'Owner'])
            ->expectsQuestion('Password (min. 12 characters, upper & lower case, a number and a symbol)', 'Str0ng!Passw0rd')
            ->expectsQuestion('Confirm password', 'Str0ng!Passw0rd')
            ->assertSuccessful();

        $user = User::where('email', 'owner@example.test')->firstOrFail();
        $this->assertTrue($user->isAdmin());
        $this->assertNotSame('Str0ng!Passw0rd', $user->password);
        $this->assertTrue(Hash::check('Str0ng!Passw0rd', $user->password));
    }

    public function test_it_rejects_weak_passwords(): void
    {
        $this->artisan('admin:create', ['--email' => 'owner@example.test', '--name' => 'Owner'])
            ->expectsQuestion('Password (min. 12 characters, upper & lower case, a number and a symbol)', 'password')
            ->expectsQuestion('Confirm password', 'password')
            ->assertFailed();

        $this->assertDatabaseCount('users', 0);
    }

    public function test_it_rejects_mismatched_confirmation(): void
    {
        $this->artisan('admin:create', ['--email' => 'owner@example.test', '--name' => 'Owner'])
            ->expectsQuestion('Password (min. 12 characters, upper & lower case, a number and a symbol)', 'Str0ng!Passw0rd')
            ->expectsQuestion('Confirm password', 'Different!Passw0rd')
            ->assertFailed();

        $this->assertDatabaseCount('users', 0);
    }

    public function test_it_can_reset_an_existing_password(): void
    {
        $user = User::factory()->admin()->create(['email' => 'owner@example.test']);

        $this->artisan('admin:create', ['--email' => 'owner@example.test'])
            ->expectsConfirmation('An account for owner@example.test already exists. Reset its password and grant admin access?', 'yes')
            ->expectsQuestion('Password (min. 12 characters, upper & lower case, a number and a symbol)', 'N3w!Passw0rd-x')
            ->expectsQuestion('Confirm password', 'N3w!Passw0rd-x')
            ->assertSuccessful();

        $this->assertTrue(Hash::check('N3w!Passw0rd-x', $user->fresh()->password));
        $this->assertDatabaseCount('users', 1);
    }
}

<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

/**
 * Creates the dashboard administrator, or resets an existing administrator's password.
 * The password is typed interactively (hidden) and never stored in code or config.
 */
class CreateAdmin extends Command
{
    protected $signature = 'admin:create
                            {--email= : Administrator email address}
                            {--name= : Display name}';

    protected $description = 'Create the dashboard administrator (or reset an administrator password)';

    public function handle(): int
    {
        $email = Str::lower(trim((string) ($this->option('email') ?: $this->ask('Administrator email'))));

        if (Validator::make(['email' => $email], ['email' => ['required', 'email', 'max:191']])->fails()) {
            $this->error('Please enter a valid email address.');

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        if ($user && ! $this->confirm("An account for {$email} already exists. Reset its password and grant admin access?")) {
            $this->info('Nothing changed.');

            return self::SUCCESS;
        }

        $name = $user?->name ?? trim((string) ($this->option('name') ?: $this->ask('Display name', 'Darile Wilson')));

        $password = (string) $this->secret('Password (min. 12 characters, upper & lower case, a number and a symbol)');
        $confirmation = (string) $this->secret('Confirm password');

        $validator = Validator::make(
            ['name' => $name, 'password' => $password, 'password_confirmation' => $confirmation],
            ['name' => ['required', 'string', 'max:120'], 'password' => ['required', 'confirmed', Password::defaults()]],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        $user ??= new User(['email' => $email]);
        $user->fill(['name' => $name, 'password' => $password]);
        $user->forceFill(['is_admin' => true, 'email_verified_at' => $user->email_verified_at ?? now()]);
        $user->save();

        $this->info($user->wasRecentlyCreated
            ? "Administrator {$email} created. Sign in at ".route('admin.login')
            : "Password reset for {$email}.");

        return self::SUCCESS;
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Seeds starter content. Safe to run more than once: existing records are not duplicated
 * or overwritten. No administrator is created here — use `php artisan admin:create`.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SettingsSeeder::class,
            SkillSeeder::class,
            StarterContentSeeder::class,
        ]);
    }
}

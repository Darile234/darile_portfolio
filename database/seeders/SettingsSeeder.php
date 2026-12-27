<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Default site settings. Only confirmed facts are filled in; personal details
 * (bio, contact information, availability) stay empty until the owner provides them.
 */
class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            // Identity
            'site_title' => 'Darile Wilson — Software Engineer',
            'owner_name' => 'Darile Wilson',
            'professional_title' => 'Software Engineer',
            'motto' => 'Dream big. Build better.',

            // Hero
            'hero_headline' => '*Building* digital solutions.',
            'hero_subheadline' => 'Turning ideas into *powerful technology.*',
            'hero_intro' => null,

            // Availability (hidden until set)
            'availability_enabled' => '0',
            'availability_text' => null,

            // About me
            'about_intro' => null,
            'about_background' => null,
            'about_interests' => null,
            'about_objectives' => null,
            'about_fact_education' => null,
            'about_fact_experience' => null,
            'about_fact_goal' => null,
            'profile_photo' => null,

            // Contact
            'contact_email' => null,
            'contact_phone' => null,
            'contact_location' => null,

            // Branding
            'logo' => null,
            'favicon' => null,

            // SEO
            'seo_description' => 'Portfolio of Darile Wilson, software engineer.',
            'seo_keywords' => null,
            'og_image' => null,

            // Footer
            'footer_text' => 'Dream big. Build better.',
        ];

        foreach ($defaults as $key => $value) {
            Setting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}

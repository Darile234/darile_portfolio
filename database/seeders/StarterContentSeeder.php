<?php

namespace Database\Seeders;

use App\Enums\ProjectStatus;
use App\Models\Education;
use App\Models\Project;
use Illuminate\Database\Seeder;

/**
 * Starter records built only from facts the owner has stated. Everything is created
 * as a draft (unpublished / hidden) so nothing appears publicly until it is confirmed.
 */
class StarterContentSeeder extends Seeder
{
    public function run(): void
    {
        Project::query()->firstOrCreate(
            ['slug' => 'kids-luxury-cars'],
            [
                'title' => 'Kids Luxury Cars',
                'category' => 'E-commerce',
                'summary' => 'An e-commerce platform.',
                'live_url' => 'https://kidsluxurycars.com',
                'status' => ProjectStatus::Deployed,
                'is_featured' => true,
                'is_published' => false,
            ],
        );

        // Known academic path; institutions and dates still to be confirmed.
        $education = [
            ['qualification' => 'O Level', 'sort_order' => 30],
            ['qualification' => 'A Level', 'sort_order' => 20],
            ['qualification' => 'HND', 'field_of_study' => 'Computer Science', 'sort_order' => 10],
        ];

        foreach ($education as $entry) {
            Education::query()->firstOrCreate(
                ['qualification' => $entry['qualification']],
                $entry + ['is_visible' => false],
            );
        }
    }
}

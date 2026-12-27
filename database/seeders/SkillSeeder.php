<?php

namespace Database\Seeders;

use App\Models\Skill;
use App\Models\SkillCategory;
use Illuminate\Database\Seeder;

/**
 * Candidate skills from the project brief. They are created HIDDEN and without a
 * proficiency level: the owner decides in the dashboard which ones to show and at what level.
 */
class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $catalogue = [
            'Backend' => ['PHP' => 'php', 'Laravel' => 'laravel'],
            'Frontend' => ['JavaScript' => 'javascript', 'HTML5' => 'html5', 'CSS3' => 'css3', 'Tailwind CSS' => 'tailwindcss', 'React' => 'react'],
            'Database' => ['MySQL' => 'mysql'],
            'Tools & Workflow' => ['Git' => 'git', 'GitHub' => 'github', 'Linux' => 'linux'],
        ];

        $categoryOrder = 0;

        foreach ($catalogue as $categoryName => $skills) {
            $category = SkillCategory::query()->firstOrCreate(
                ['name' => $categoryName],
                ['sort_order' => $categoryOrder],
            );
            $categoryOrder++;

            $skillOrder = 0;
            foreach ($skills as $name => $icon) {
                Skill::query()->firstOrCreate(
                    ['name' => $name],
                    ['skill_category_id' => $category->id, 'icon' => $icon, 'is_visible' => false, 'sort_order' => $skillOrder],
                );
                $skillOrder++;
            }
        }
    }
}

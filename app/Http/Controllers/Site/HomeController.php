<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SkillCategory;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        // Visible skills grouped by category (uncategorised skills go last under "Other").
        $skills = Skill::visible()->with('category')->ordered()->get();
        $categories = SkillCategory::ordered()->get()
            ->map(fn (SkillCategory $c) => ['name' => $c->name, 'skills' => $skills->where('skill_category_id', $c->id)->values()])
            ->push(['name' => 'Other', 'skills' => $skills->whereNull('skill_category_id')->values()])
            ->filter(fn ($group) => $group['skills']->isNotEmpty())
            ->values();

        return view('site.home', [
            'skillGroups' => $categories,
            'projects' => Project::published()->with('technologies')->ordered()->take(6)->get(),
            'projectCount' => Project::published()->count(),
            'experiences' => Experience::visible()->ordered()->get(),
            'education' => Education::visible()->ordered()->get(),
        ]);
    }
}

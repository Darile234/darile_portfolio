<?php

namespace App\Support;

use App\Models\CvDocument;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\SocialLink;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Site-wide data used by every public page (cached; cleared whenever content changes).
 */
class SiteContent
{
    public const CACHE_KEY = 'site.content';

    /** @return array{sections: array<string, bool>, socials: Collection<int, SocialLink>, projects: array<int, array{title: string, slug: string}>} */
    public static function shared(): array
    {
        // Only plain arrays are cached (Laravel refuses to unserialize objects from the cache).
        $data = Cache::rememberForever(self::CACHE_KEY, fn () => [
            'sections' => [
                'about' => self::hasAbout(),
                'skills' => Skill::visible()->exists(),
                'projects' => Project::published()->exists(),
                'experience' => Experience::visible()->exists(),
                'education' => Education::visible()->exists(),
                'cv' => CvDocument::active()->exists(),
            ],
            'socials' => SocialLink::visible()->ordered()->get()->map->getAttributes()->all(),
            // Header "Projects" dropdown.
            'projects' => Project::published()->ordered()->take(6)->get(['title', 'slug'])
                ->map(fn (Project $p) => ['title' => $p->title, 'slug' => $p->slug])->all(),
        ]);

        return [
            'sections' => $data['sections'],
            'socials' => SocialLink::hydrate($data['socials']),
            'projects' => $data['projects'] ?? [],
        ];
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public static function hasAbout(): bool
    {
        foreach (['about_intro', 'about_background', 'about_interests', 'about_objectives', 'about_fact_education', 'about_fact_experience', 'about_fact_goal'] as $key) {
            if (filled(Setting::get($key))) {
                return true;
            }
        }

        return false;
    }
}

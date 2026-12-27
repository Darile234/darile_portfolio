<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Setting;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    /** XML sitemap of every public page. */
    public function sitemap(): Response
    {
        $projects = Project::published()->ordered()->get(['slug', 'updated_at']);
        $latest = $projects->max('updated_at') ?? now();
        $settingsUpdated = Setting::query()->max('updated_at');

        $urls = [
            ['loc' => route('home'), 'lastmod' => max($latest, $settingsUpdated ?? $latest), 'priority' => '1.0'],
            ['loc' => route('projects.index'), 'lastmod' => $latest, 'priority' => '0.8'],
            ['loc' => route('contact.create'), 'lastmod' => null, 'priority' => '0.5'],
            ['loc' => route('privacy'), 'lastmod' => null, 'priority' => '0.2'],
            ['loc' => route('terms'), 'lastmod' => null, 'priority' => '0.2'],
        ];

        foreach ($projects as $project) {
            $urls[] = ['loc' => route('projects.show', $project), 'lastmod' => $project->updated_at, 'priority' => '0.7'];
        }

        return response()
            ->view('site.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /** robots.txt — outside production, search engines are asked not to index anything. */
    public function robots(): Response
    {
        $lines = app()->isProduction()
            ? ['User-agent: *', 'Disallow: /admin', 'Disallow: /cv', '', 'Sitemap: '.route('sitemap')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}

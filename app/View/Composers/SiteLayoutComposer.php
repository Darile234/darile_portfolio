<?php

namespace App\View\Composers;

use App\Models\Setting;
use App\Support\SiteContent;
use Illuminate\View\View;

/**
 * Shares settings, social links, section availability and navigation with the public layout and its partials.
 */
class SiteLayoutComposer
{
    public function compose(View $view): void
    {
        $shared = SiteContent::shared();
        $sections = $shared['sections'];

        $view->with([
            'site' => Setting::allCached(),
            'sections' => $sections,
            'socials' => $shared['socials'],
            'navItems' => $this->navigation($sections, $shared['projects']),
        ]);
    }

    /**
     * Section links only appear when that section has published content.
     *
     * "spy" is the home-page section id that highlights the item while it is on screen.
     *
     * @param  array<string, bool>  $sections
     * @param  array<int, array{title: string, slug: string}>  $projects
     * @return array<int, array{label: string, href: string, spy: string, active: bool, children?: array<int, array{label: string, href: string}>}>
     */
    private function navigation(array $sections, array $projects): array
    {
        $onHome = request()->routeIs('home');
        $anchor = fn (string $id) => $onHome ? "#{$id}" : route('home')."#{$id}";

        $children = array_map(fn ($p) => ['label' => $p['title'], 'href' => route('projects.show', $p['slug'])], $projects);

        $items = [
            ['label' => 'Home', 'href' => $onHome ? '#home' : route('home'), 'spy' => 'home', 'show' => true, 'active' => $onHome],
            ['label' => 'About', 'href' => $anchor('about'), 'spy' => 'about', 'show' => $sections['about']],
            ['label' => 'Skills', 'href' => $anchor('skills'), 'spy' => 'skills', 'show' => $sections['skills']],
            ['label' => 'Projects', 'href' => route('projects.index'), 'spy' => 'projects', 'show' => $sections['projects'], 'active' => request()->routeIs('projects.*'), 'children' => $children],
            ['label' => 'Experience', 'href' => $anchor('experience'), 'spy' => 'experience', 'show' => $sections['experience']],
            ['label' => 'Education', 'href' => $anchor('education'), 'spy' => 'education', 'show' => $sections['education']],
            ['label' => 'Contact', 'href' => route('contact.create'), 'spy' => 'contact', 'show' => true, 'active' => request()->routeIs('contact.*')],
        ];

        return array_values(array_map(
            fn ($i) => array_diff_key($i, ['show' => true]) + ['active' => false],
            array_filter($items, fn ($i) => $i['show']),
        ));
    }
}

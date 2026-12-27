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
            'navItems' => $this->navigation($sections),
        ]);
    }

    /**
     * Section links only appear when that section has published content.
     *
     * @param  array<string, bool>  $sections
     * @return array<int, array{label: string, href: string, active?: bool}>
     */
    private function navigation(array $sections): array
    {
        $onHome = request()->routeIs('home');
        $anchor = fn (string $id) => $onHome ? "#{$id}" : route('home')."#{$id}";

        $items = [
            ['label' => 'Home', 'href' => route('home'), 'show' => true],
            ['label' => 'About', 'href' => $anchor('about'), 'show' => $sections['about']],
            ['label' => 'Skills', 'href' => $anchor('skills'), 'show' => $sections['skills']],
            ['label' => 'Projects', 'href' => route('projects.index'), 'show' => $sections['projects'], 'active' => request()->routeIs('projects.*')],
            ['label' => 'Experience', 'href' => $anchor('experience'), 'show' => $sections['experience']],
            ['label' => 'Education', 'href' => $anchor('education'), 'show' => $sections['education']],
            ['label' => 'Contact', 'href' => route('contact.create'), 'show' => true, 'active' => request()->routeIs('contact.*')],
        ];

        return array_values(array_map(
            fn ($i) => array_diff_key($i, ['show' => true]),
            array_filter($items, fn ($i) => $i['show']),
        ));
    }
}

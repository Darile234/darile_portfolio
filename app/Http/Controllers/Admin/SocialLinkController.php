<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SocialLinkController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $link = SocialLink::create($this->validated($request));
        Activity::record('created', "Added {$link->displayName()} link", $link);

        return redirect()->to(route('admin.settings.edit').'#social')->with('success', "{$link->displayName()} link added.");
    }

    public function update(Request $request, SocialLink $socialLink): RedirectResponse
    {
        $socialLink->update($this->validated($request));
        Activity::record('updated', "Updated {$socialLink->displayName()} link", $socialLink);

        return redirect()->to(route('admin.settings.edit').'#social')->with('success', "{$socialLink->displayName()} link saved.");
    }

    public function destroy(SocialLink $socialLink): RedirectResponse
    {
        $name = $socialLink->displayName();
        $socialLink->delete();
        Activity::record('deleted', "Removed {$name} link");

        return redirect()->to(route('admin.settings.edit').'#social')->with('success', "{$name} link removed.");
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        $data = $request->validateWithBag('social', [
            'platform' => ['required', Rule::in(array_keys(SocialLink::PLATFORMS))],
            'label' => ['nullable', 'string', 'max:80'],
            'url' => ['required', 'url:https,http', 'max:500'],
            'is_visible' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ]);

        return ['sort_order' => (int) ($data['sort_order'] ?? 0), 'is_visible' => $request->boolean('is_visible', true)] + $data;
    }
}

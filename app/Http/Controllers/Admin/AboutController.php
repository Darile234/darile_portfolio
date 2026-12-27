<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Setting;
use App\Services\ImageProcessor;
use App\Support\Media;
use App\Support\Uploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Hero introduction, biography and the profile photograph.
 */
class AboutController extends Controller
{
    public const TEXT_FIELDS = [
        'owner_name', 'professional_title', 'hero_headline', 'hero_subheadline', 'hero_intro',
        'about_intro', 'about_background', 'about_interests', 'about_objectives',
    ];

    public function edit(): View
    {
        return view('admin.about.edit', ['settings' => Setting::allCached()]);
    }

    public function update(Request $request, ImageProcessor $images): RedirectResponse
    {
        $data = $request->validate([
            'owner_name' => ['required', 'string', 'max:120'],
            'professional_title' => ['required', 'string', 'max:120'],
            'hero_headline' => ['nullable', 'string', 'max:160'],
            'hero_subheadline' => ['nullable', 'string', 'max:160'],
            'hero_intro' => ['nullable', 'string', 'max:600'],
            'about_intro' => ['nullable', 'string', 'max:4000'],
            'about_background' => ['nullable', 'string', 'max:4000'],
            'about_interests' => ['nullable', 'string', 'max:4000'],
            'about_objectives' => ['nullable', 'string', 'max:4000'],
            // Portrait: real photograph, reasonably large.
            'profile_photo' => ['nullable', Uploads::image(15360, 600, 750)],
            'remove_photo' => ['boolean'],
        ]);

        $values = array_intersect_key($data, array_flip(self::TEXT_FIELDS));

        if ($request->hasFile('profile_photo')) {
            Media::delete(Setting::get('profile_photo'));
            // 4:5 portrait, cropped from the top so the face stays in frame.
            $values['profile_photo'] = $images->store($request->file('profile_photo'), 'profile', 960, 1200, 4 / 5, true, 88)['path'];
        } elseif ($request->boolean('remove_photo')) {
            Media::delete(Setting::get('profile_photo'));
            $values['profile_photo'] = null;
        }

        Setting::put($values);
        Activity::record('updated', 'Updated About me'.(array_key_exists('profile_photo', $values) ? ' and profile photograph' : ''));

        return redirect()->route('admin.about.edit')->with('success', 'About me saved.');
    }
}

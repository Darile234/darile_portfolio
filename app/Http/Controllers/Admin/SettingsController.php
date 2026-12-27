<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Setting;
use App\Models\SocialLink;
use App\Services\ImageProcessor;
use App\Support\Media;
use App\Support\Uploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => Setting::allCached(),
            'socialLinks' => SocialLink::ordered()->get(),
        ]);
    }

    public function update(Request $request, ImageProcessor $images): RedirectResponse
    {
        $data = $request->validate([
            'site_title' => ['required', 'string', 'max:120'],
            'motto' => ['nullable', 'string', 'max:120'],
            'contact_email' => ['nullable', 'email:rfc', 'max:191'],
            'contact_phone' => ['nullable', 'string', 'max:40', 'regex:/^[\d\s+().-]+$/'],
            'contact_location' => ['nullable', 'string', 'max:120'],
            'availability_enabled' => ['boolean'],
            'availability_text' => ['nullable', 'required_if:availability_enabled,1', 'string', 'max:80'],
            'seo_description' => ['nullable', 'string', 'max:300'],
            'seo_keywords' => ['nullable', 'string', 'max:255'],
            'footer_text' => ['nullable', 'string', 'max:200'],
            'logo' => ['nullable', Uploads::image(4096, 64, 64)],
            'favicon' => ['nullable', 'file', 'mimes:png', 'mimetypes:image/png', 'max:1024', 'dimensions:min_width=32,min_height=32,ratio=1'],
            'og_image' => ['nullable', Uploads::image(8192, 1200, 630)],
            'remove_logo' => ['boolean'],
            'remove_favicon' => ['boolean'],
            'remove_og_image' => ['boolean'],
        ], [
            'contact_phone.regex' => 'Use digits, spaces and + ( ) - only.',
            'availability_text.required_if' => 'Enter the availability message to display.',
            'favicon.dimensions' => 'The favicon must be a square PNG (at least 32×32, ideally 512×512).',
        ]);

        $values = collect($data)->except(['logo', 'favicon', 'og_image', 'remove_logo', 'remove_favicon', 'remove_og_image'])->all();
        $values['availability_enabled'] = $request->boolean('availability_enabled') ? '1' : '0';

        foreach ([
            'logo' => fn ($file) => $images->store($file, 'branding', 600, 200),
            'favicon' => fn ($file) => $images->store($file, 'branding', 512, 512, 1.0),
            'og_image' => fn ($file) => $images->store($file, 'branding', 1200, 630, 1200 / 630),
        ] as $key => $process) {
            if ($request->hasFile($key)) {
                Media::delete(Setting::get($key));
                $values[$key] = $process($request->file($key))['path'];
            } elseif ($request->boolean("remove_{$key}")) {
                Media::delete(Setting::get($key));
                $values[$key] = null;
            }
        }

        Setting::put($values);
        Activity::record('updated', 'Updated website settings');

        return redirect()->route('admin.settings.edit')->with('success', 'Settings saved.');
    }
}

<x-layouts.admin title="Settings">
    <x-admin.page-header title="Website settings" eyebrow="Configuration" />

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="grid gap-8 xl:grid-cols-[1fr_340px]">
        @csrf @method('PUT')

        <div class="min-w-0 space-y-8">
            <x-admin.form-section title="General">
                <div class="grid gap-6 sm:grid-cols-2">
                    <x-admin.input name="site_title" label="Website title" :value="$settings['site_title'] ?? ''" required maxlength="120" help="Shown in browser tabs and search results." />
                    <x-admin.input name="motto" label="Motto" :value="$settings['motto'] ?? ''" maxlength="120" />
                </div>
                <x-admin.input name="footer_text" label="Footer text" :value="$settings['footer_text'] ?? ''" maxlength="200" />
            </x-admin.form-section>

            <x-admin.form-section title="Availability" description="A green badge at the top of the home page.">
                <x-admin.toggle name="availability_enabled" label="Show availability status" :checked="($settings['availability_enabled'] ?? '0') === '1'" />
                <x-admin.input name="availability_text" label="Message" :value="$settings['availability_text'] ?? ''" maxlength="80" placeholder="e.g. Open to new opportunities" />
            </x-admin.form-section>

            <x-admin.form-section title="Contact information" description="Shown in the contact section and footer. Leave empty to hide.">
                <div class="grid gap-6 sm:grid-cols-2">
                    <x-admin.input name="contact_email" label="Public email address" type="email" :value="$settings['contact_email'] ?? ''" maxlength="191" />
                    <x-admin.input name="contact_phone" label="Telephone" type="tel" :value="$settings['contact_phone'] ?? ''" maxlength="40" />
                </div>
                <x-admin.input name="contact_location" label="Location" :value="$settings['contact_location'] ?? ''" maxlength="120" help="E.g. city and country." />
            </x-admin.form-section>

            <x-admin.form-section title="Search engines & sharing">
                <x-admin.textarea name="seo_description" label="Meta description" :value="$settings['seo_description'] ?? ''" rows="2" maxlength="300" help="Shown under your name in Google results (about 155 characters is ideal)." />
                <x-admin.input name="seo_keywords" label="Keywords" :value="$settings['seo_keywords'] ?? ''" maxlength="255" help="Optional, comma separated." />
                <x-admin.file name="og_image" label="Social sharing image" :current="\App\Support\Media::url($settings['og_image'] ?? null)" removable="remove_og_image" help="Preview image on LinkedIn, WhatsApp, X… 1200×630 px, JPG/PNG/WebP." />
            </x-admin.form-section>
        </div>

        <aside class="space-y-8 xl:sticky xl:top-8 xl:self-start">
            <x-admin.form-section title="Branding" description="Leave empty to use the built-in DW logo and favicon.">
                <x-admin.file name="logo" label="Logo" :current="\App\Support\Media::url($settings['logo'] ?? null)" removable="remove_logo" help="Replaces the DW logo in the header. PNG with transparency recommended." />
                <x-admin.file name="favicon" label="Favicon" accept="image/png" :current="\App\Support\Media::url($settings['favicon'] ?? null)" removable="remove_favicon" help="Square PNG, 512×512 px." />
            </x-admin.form-section>
            <button type="submit" class="btn-gold w-full" data-submit-once><i data-lucide="save" class="size-4"></i> Save settings</button>
        </aside>
    </form>

    {{-- Social links (separate forms) --}}
    <section id="social" class="mt-12 scroll-mt-8">
        <x-admin.form-section title="Social media links" description="Shown as icons in the hero, contact section and footer. Only add accounts that are yours.">
            @foreach ($socialLinks as $link)
                <form method="POST" action="{{ route('admin.social-links.update', $link) }}" class="grid items-end gap-3 border border-line bg-ink-soft p-4 md:grid-cols-[160px_1fr_90px_auto_auto]">
                    @csrf @method('PUT')
                    <div>
                        <label class="field-label" for="pl-{{ $link->id }}">Platform</label>
                        <select id="pl-{{ $link->id }}" name="platform" class="field py-2">
                            @foreach (\App\Models\SocialLink::PLATFORMS as $value => $label)
                                <option value="{{ $value }}" @selected($link->platform === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="field-label" for="url-{{ $link->id }}">URL</label>
                        <input id="url-{{ $link->id }}" name="url" type="url" value="{{ $link->url }}" required maxlength="500" class="field py-2">
                    </div>
                    <div>
                        <label class="field-label" for="so-{{ $link->id }}">Order</label>
                        <input id="so-{{ $link->id }}" name="sort_order" type="number" min="0" value="{{ $link->sort_order }}" class="field py-2">
                    </div>
                    <label class="flex items-center gap-2 pb-2.5 text-sm text-silver"><input type="hidden" name="is_visible" value="0"><input type="checkbox" name="is_visible" value="1" @checked($link->is_visible) class="size-4 accent-[#D4AF37]"> Visible</label>
                    <div class="flex items-center gap-1">
                        <button class="btn-outline btn-sm"><i data-lucide="save" class="size-3.5"></i> Save</button>
                    </div>
                </form>
                <div class="-mt-4 text-right">
                    <x-admin.delete-button :action="route('admin.social-links.destroy', $link)" compact label="Remove {{ $link->displayName() }}" confirm="Remove the {{ $link->displayName() }} link?" />
                </div>
            @endforeach

            <form method="POST" action="{{ route('admin.social-links.store') }}" class="grid items-end gap-3 border-t border-line pt-6 md:grid-cols-[160px_1fr_auto]">
                @csrf
                <div>
                    <label class="field-label" for="new-platform">Platform</label>
                    <select id="new-platform" name="platform" class="field py-2">
                        @foreach (\App\Models\SocialLink::PLATFORMS as $value => $label)
                            <option value="{{ $value }}" @selected(old('platform') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label" for="new-url">Profile URL</label>
                    <input id="new-url" name="url" type="url" value="{{ old('url') }}" required maxlength="500" placeholder="https://" class="field py-2 @if ($errors->social->has('url')) border-danger @endif">
                </div>
                <button class="btn-gold btn-sm py-2.5"><i data-lucide="plus" class="size-4"></i> Add link</button>
                @if ($errors->social->any())
                    <p class="field-error md:col-span-3">{{ $errors->social->first() }}</p>
                @endif
            </form>
        </x-admin.form-section>
    </section>
</x-layouts.admin>

<x-layouts.admin title="About me">
    <x-admin.page-header title="About me" eyebrow="Profile" description="Your introduction on the home page and your biography. Empty fields are simply not shown." />

    <form method="POST" action="{{ route('admin.about.update') }}" enctype="multipart/form-data" class="grid gap-8 xl:grid-cols-[1fr_360px]">
        @csrf @method('PUT')

        <div class="min-w-0 space-y-8">
            <x-admin.form-section title="Hero introduction" description="The first thing visitors see.">
                <div class="grid gap-6 sm:grid-cols-2">
                    <x-admin.input name="owner_name" label="Full name" :value="$settings['owner_name'] ?? ''" required maxlength="120" />
                    <x-admin.input name="professional_title" label="Professional title" :value="$settings['professional_title'] ?? ''" required maxlength="120" />
                    <x-admin.input name="hero_headline" label="Headline" :value="$settings['hero_headline'] ?? ''" maxlength="160" help="Wrap words in *asterisks* to show them in gold." />
                    <x-admin.input name="hero_subheadline" label="Second line" :value="$settings['hero_subheadline'] ?? ''" maxlength="160" help="*Asterisks* highlight in gold here too." />
                </div>
                <x-admin.textarea name="hero_intro" label="Short professional description" :value="$settings['hero_intro'] ?? ''" rows="3" maxlength="600" help="Two or three sentences under the headline." />
            </x-admin.form-section>

            <x-admin.form-section title="Biography" description="Markdown supported: **bold**, - bullet lists, [link](https://…).">
                <x-admin.textarea name="about_intro" label="Personal introduction" :value="$settings['about_intro'] ?? ''" rows="5" maxlength="4000" help="Shown next to your photo on the home page." />
                <p class="text-sm text-silver">The three sections below appear when a visitor clicks “Learn more”.</p>
                <x-admin.textarea name="about_background" label="Professional background" :value="$settings['about_background'] ?? ''" rows="4" maxlength="4000" />
                <x-admin.textarea name="about_interests" label="Software engineering & technical interests" :value="$settings['about_interests'] ?? ''" rows="4" maxlength="4000" />
                <x-admin.textarea name="about_objectives" label="Career objectives" :value="$settings['about_objectives'] ?? ''" rows="4" maxlength="4000" />
            </x-admin.form-section>

            <x-admin.form-section title="Quick facts" description="Short one-line facts shown beside your biography. Leave empty to hide.">
                <div class="grid gap-6 sm:grid-cols-3">
                    <x-admin.input name="about_fact_education" label="Education" :value="$settings['about_fact_education'] ?? ''" maxlength="120" />
                    <x-admin.input name="about_fact_experience" label="Experience" :value="$settings['about_fact_experience'] ?? ''" maxlength="120" />
                    <x-admin.input name="about_fact_goal" label="Career goal" :value="$settings['about_fact_goal'] ?? ''" maxlength="120" />
                </div>
            </x-admin.form-section>
        </div>

        <aside class="space-y-8 xl:sticky xl:top-8 xl:self-start">
            <x-admin.form-section title="Profile photograph" description="Your real professional photo. JPG/PNG/WebP, at least 1200 px on the short side, max 15 MB. It is optimised automatically (never cropped or retouched); keep your face in the upper-middle of the frame.">
                <x-admin.file name="profile_photo" label="Photograph" :current="\App\Support\Media::url($settings['profile_photo'] ?? null)" removable="remove_photo" />
            </x-admin.form-section>
            <button type="submit" class="btn-gold w-full" data-submit-once><i data-lucide="save" class="size-4"></i> Save</button>
        </aside>
    </form>
</x-layouts.admin>

@php($editing = $experience->exists)
<x-layouts.admin :title="$editing ? 'Edit experience' : 'Add experience'">
    <x-admin.page-header :title="$editing ? $experience->job_title : 'Add experience'" eyebrow="Experience" :back="route('admin.experiences.index')" />

    <form method="POST" action="{{ $editing ? route('admin.experiences.update', $experience) : route('admin.experiences.store') }}" class="max-w-4xl space-y-8">
        @csrf
        @if ($editing) @method('PUT') @endif

        <x-admin.form-section title="Role">
            <div class="grid gap-6 sm:grid-cols-2">
                <x-admin.input name="job_title" label="Job title" :value="$experience->job_title" required maxlength="150" />
                <x-admin.input name="organization" label="Organisation" :value="$experience->organization" required maxlength="150" />
                <x-admin.input name="location" label="Location" :value="$experience->location" maxlength="150" />
                <x-admin.input name="employment_type" label="Employment type" :value="$experience->employment_type" maxlength="40" help="E.g. Full-time, Internship, Freelance." />
            </div>
        </x-admin.form-section>

        <x-admin.form-section title="Employment period">
            <div class="grid gap-6 sm:grid-cols-2">
                <x-admin.input name="start_date" label="Start date" type="date" :value="$experience->start_date?->format('Y-m-d')" required />
                <x-admin.input name="end_date" label="End date" type="date" :value="$experience->end_date?->format('Y-m-d')" />
            </div>
            <x-admin.toggle name="is_current" label="I currently work here" :checked="$experience->is_current" help="Shows “Present” instead of an end date." />
        </x-admin.form-section>

        <x-admin.form-section title="Details">
            <x-admin.textarea name="description" label="Description" :value="$experience->description" rows="3" maxlength="3000" />
            <x-admin.textarea name="responsibilities" label="Responsibilities" :value="implode(PHP_EOL, $experience->responsibilities ?? [])" rows="5" help="One per line." />
            <x-admin.textarea name="achievements" label="Achievements" :value="implode(PHP_EOL, $experience->achievements ?? [])" rows="4" help="One per line. Only list achievements you can stand behind." />
        </x-admin.form-section>

        <x-admin.form-section title="Display">
            <x-admin.toggle name="is_visible" label="Visible on website" :checked="$experience->is_visible" />
            <x-admin.input name="sort_order" label="Tie-break order" type="number" min="0" max="65535" :value="$experience->sort_order ?? 0" help="Only used when two roles start on the same date." />
        </x-admin.form-section>

        <div class="flex gap-3">
            <button type="submit" class="btn-gold" data-submit-once><i data-lucide="save" class="size-4"></i> {{ $editing ? 'Save changes' : 'Add experience' }}</button>
            <a href="{{ route('admin.experiences.index') }}" class="btn-ghost">Cancel</a>
        </div>
    </form>
</x-layouts.admin>

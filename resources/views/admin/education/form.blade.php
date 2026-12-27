@php($editing = $entry->exists)
<x-layouts.admin :title="$editing ? 'Edit qualification' : 'Add qualification'">
    <x-admin.page-header :title="$editing ? $entry->qualification : 'Add qualification'" eyebrow="Education" :back="route('admin.education.index')" />

    <form method="POST" action="{{ $editing ? route('admin.education.update', $entry) : route('admin.education.store') }}" class="max-w-4xl space-y-8">
        @csrf
        @if ($editing) @method('PUT') @endif

        <x-admin.form-section title="Qualification">
            <div class="grid gap-6 sm:grid-cols-2">
                <x-admin.input name="qualification" label="Qualification" :value="$entry->qualification" required maxlength="150" help="E.g. HND, A Level, BSc." />
                <x-admin.input name="field_of_study" label="Field of study" :value="$entry->field_of_study" maxlength="150" />
                <x-admin.input name="institution" label="Institution" :value="$entry->institution" maxlength="150" help="Required before the entry can be visible." />
                <x-admin.input name="location" label="Location" :value="$entry->location" maxlength="150" />
                <x-admin.input name="start_date" label="Start date" type="date" :value="$entry->start_date?->format('Y-m-d')" />
                <x-admin.input name="end_date" label="Completion date" type="date" :value="$entry->end_date?->format('Y-m-d')" />
            </div>
            <x-admin.toggle name="is_current" label="Currently studying" :checked="$entry->is_current" />
            <x-admin.input name="grade" label="Grade / result" :value="$entry->grade" maxlength="80" />
            <x-admin.textarea name="description" label="Description" :value="$entry->description" rows="3" maxlength="3000" />
        </x-admin.form-section>

        <x-admin.form-section title="Display">
            <x-admin.toggle name="is_visible" label="Visible on website" :checked="$entry->is_visible" />
            <x-admin.input name="sort_order" label="Display order" type="number" min="0" max="65535" :value="$entry->sort_order ?? 0" help="Lower numbers appear first (e.g. put your highest qualification at 10)." />
        </x-admin.form-section>

        <div class="flex gap-3">
            <button type="submit" class="btn-gold" data-submit-once><i data-lucide="save" class="size-4"></i> {{ $editing ? 'Save changes' : 'Add qualification' }}</button>
            <a href="{{ route('admin.education.index') }}" class="btn-ghost">Cancel</a>
        </div>
    </form>
</x-layouts.admin>

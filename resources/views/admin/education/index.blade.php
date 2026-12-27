<x-layouts.admin title="Education">
    <x-admin.page-header title="Education" eyebrow="Qualifications" description="Hidden entries are drafts — confirm institution and dates before making them visible.">
        <x-slot:actions><a href="{{ route('admin.education.create') }}" class="btn-gold"><i data-lucide="plus" class="size-4"></i> Add qualification</a></x-slot:actions>
    </x-admin.page-header>

    @if ($entries->isEmpty())
        <x-admin.empty-state icon="graduation-cap" title="No qualifications yet">
            <a href="{{ route('admin.education.create') }}" class="btn-gold"><i data-lucide="plus" class="size-4"></i> Add qualification</a>
        </x-admin.empty-state>
    @else
        <div class="card divide-y divide-line">
            @foreach ($entries as $entry)
                <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center">
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('admin.education.edit', $entry) }}" class="text-lg font-semibold text-white transition hover:text-gold">{{ $entry->qualification }}@if ($entry->field_of_study) — {{ $entry->field_of_study }}@endif</a>
                        <p class="text-sm text-silver">{{ $entry->institution ?: 'Institution not set' }}@if ($entry->period) · {{ $entry->period }}@endif</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-admin.status-badge :on="$entry->is_visible" on-label="Visible" off-label="Hidden" />
                        <a href="{{ route('admin.education.edit', $entry) }}" class="p-2 text-silver transition hover:text-gold" aria-label="Edit"><i data-lucide="pencil" class="size-4"></i></a>
                        <x-admin.delete-button :action="route('admin.education.destroy', $entry)" compact label="Delete" confirm="Delete “{{ $entry->qualification }}”?" />
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-layouts.admin>

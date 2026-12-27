<x-layouts.admin title="Experience">
    <x-admin.page-header title="Professional experience" eyebrow="Experience" description="Roles are listed with the current position first, then by start date.">
        <x-slot:actions><a href="{{ route('admin.experiences.create') }}" class="btn-gold"><i data-lucide="plus" class="size-4"></i> Add experience</a></x-slot:actions>
    </x-admin.page-header>

    @if ($experiences->isEmpty())
        <x-admin.empty-state icon="briefcase" title="No experience yet" text="Add your roles, responsibilities and achievements.">
            <a href="{{ route('admin.experiences.create') }}" class="btn-gold"><i data-lucide="plus" class="size-4"></i> Add experience</a>
        </x-admin.empty-state>
    @else
        <div class="card divide-y divide-line">
            @foreach ($experiences as $job)
                <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center">
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('admin.experiences.edit', $job) }}" class="text-lg font-semibold text-white transition hover:text-gold">{{ $job->job_title }}</a>
                        <p class="text-sm text-silver">{{ $job->organization }} · {{ $job->period }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-admin.status-badge :on="$job->is_visible" on-label="Visible" off-label="Hidden" />
                        <a href="{{ route('admin.experiences.edit', $job) }}" class="p-2 text-silver transition hover:text-gold" aria-label="Edit"><i data-lucide="pencil" class="size-4"></i></a>
                        <x-admin.delete-button :action="route('admin.experiences.destroy', $job)" compact label="Delete" confirm="Delete “{{ $job->job_title }}” at {{ $job->organization }}?" />
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-layouts.admin>

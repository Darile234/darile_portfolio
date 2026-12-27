<x-layouts.admin title="Projects">
    <x-admin.page-header title="Projects" eyebrow="Portfolio" description="Create, publish and feature the work shown on your website.">
        <x-slot:actions>
            <a href="{{ route('admin.projects.create') }}" class="btn-gold"><i data-lucide="plus" class="size-4"></i> New project</a>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="GET" class="mb-6 flex flex-col gap-3 sm:flex-row" role="search">
        <label for="q" class="sr-only">Search projects</label>
        <div class="relative flex-1">
            <i data-lucide="search" class="pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-silver"></i>
            <input id="q" name="q" value="{{ request('q') }}" placeholder="Search by title or category" class="field pl-11">
        </div>
        <label for="filter" class="sr-only">Filter</label>
        <select id="filter" name="filter" class="field sm:w-48" onchange="this.form.submit()">
            @foreach (['' => 'All projects', 'published' => 'Published', 'draft' => 'Drafts', 'featured' => 'Featured'] as $value => $label)
                <option value="{{ $value }}" @selected($filter === $value || ($value === '' && ! $filter))>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn-outline">Search</button>
    </form>

    @if ($projects->isEmpty())
        <x-admin.empty-state icon="folder-kanban" title="No projects found" :text="request()->hasAny(['q', 'filter']) ? 'Try a different search or filter.' : 'Add your first project to start building your portfolio.'">
            <a href="{{ route('admin.projects.create') }}" class="btn-gold"><i data-lucide="plus" class="size-4"></i> New project</a>
        </x-admin.empty-state>
    @else
        <div class="card divide-y divide-line">
            @foreach ($projects as $project)
                <div class="flex flex-col gap-4 p-5 md:flex-row md:items-center">
                    <div class="flex min-w-0 flex-1 items-center gap-4">
                        <div class="size-16 shrink-0 overflow-hidden border border-line bg-ink-soft">
                            @if ($project->cover_url)
                                <img src="{{ $project->cover_url }}" alt="" class="size-full object-cover" loading="lazy">
                            @else
                                <span class="flex size-full items-center justify-center font-display text-2xl text-gold/70">{{ Str::upper(Str::substr($project->title, 0, 1)) }}</span>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <a href="{{ route('admin.projects.edit', $project) }}" class="block truncate text-lg font-semibold text-white transition hover:text-gold">{{ $project->title }}</a>
                            <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-silver">
                                @if ($project->category)<span>{{ $project->category }}</span>@endif
                                <span>{{ $project->status->label() }}</span>
                                <span>{{ $project->images_count }} {{ Str::plural('screenshot', $project->images_count) }}</span>
                                <span>Updated {{ $project->updated_at->diffForHumans() }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <form method="POST" action="{{ route('admin.projects.toggle', $project) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="field" value="is_published">
                            <button type="submit" title="{{ $project->is_published ? 'Unpublish' : 'Publish' }}"><x-admin.status-badge :on="$project->is_published" /></button>
                        </form>
                        <form method="POST" action="{{ route('admin.projects.toggle', $project) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="field" value="is_featured">
                            <button type="submit" @class(['badge', 'border-gold/50 text-gold' => $project->is_featured, 'border-line text-silver/70' => ! $project->is_featured]) title="{{ $project->is_featured ? 'Remove from featured' : 'Mark as featured' }}">
                                <i data-lucide="star" class="size-3"></i> {{ $project->is_featured ? 'Featured' : 'Feature' }}
                            </button>
                        </form>
                        @if ($project->is_published)
                            <a href="{{ route('projects.show', $project) }}" target="_blank" rel="noopener" class="p-2 text-silver transition hover:text-gold" aria-label="View on website" title="View on website"><i data-lucide="eye" class="size-4"></i></a>
                        @endif
                        <a href="{{ route('admin.projects.edit', $project) }}" class="p-2 text-silver transition hover:text-gold" aria-label="Edit {{ $project->title }}" title="Edit"><i data-lucide="pencil" class="size-4"></i></a>
                        <x-admin.delete-button :action="route('admin.projects.destroy', $project)" compact label="Delete {{ $project->title }}" confirm="Delete the project “{{ $project->title }}” and all its images? This cannot be undone." />
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">{{ $projects->links() }}</div>
    @endif
</x-layouts.admin>

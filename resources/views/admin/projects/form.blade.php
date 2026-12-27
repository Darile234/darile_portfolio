@php($editing = $project->exists)
<x-layouts.admin :title="$editing ? 'Edit project' : 'New project'">
    <x-admin.page-header :title="$editing ? $project->title : 'New project'" eyebrow="Projects" :back="route('admin.projects.index')">
        @if ($editing)
            <x-slot:actions>
                @if ($project->is_published)
                    <a href="{{ route('projects.show', $project) }}" target="_blank" rel="noopener" class="btn-outline btn-sm"><i data-lucide="eye" class="size-4"></i> View live</a>
                @endif
                <x-admin.delete-button :action="route('admin.projects.destroy', $project)" confirm="Delete the project “{{ $project->title }}” and all its images? This cannot be undone." />
            </x-slot:actions>
        @endif
    </x-admin.page-header>

    <form method="POST" action="{{ $editing ? route('admin.projects.update', $project) : route('admin.projects.store') }}" enctype="multipart/form-data" class="grid gap-8 xl:grid-cols-[1fr_340px]">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="min-w-0 space-y-8">
            <x-admin.form-section title="Project details">
                <x-admin.input name="title" label="Title" :value="$project->title" required maxlength="150" />
                <div class="grid gap-6 sm:grid-cols-2">
                    <x-admin.input name="category" label="Category" :value="$project->category" maxlength="80" help="E.g. E-commerce, Web application, Mobile app." />
                    <x-admin.input name="role" label="Your role" :value="$project->role" maxlength="150" help="E.g. Full-stack developer (solo)." />
                </div>
                <x-admin.textarea name="summary" label="Short summary" :value="$project->summary" rows="2" maxlength="300" help="One or two sentences shown on project cards (max 300 characters)." />
                <x-admin.textarea name="description" label="Full description" :value="$project->description" rows="10" maxlength="20000" help="Shown on the project page. Markdown supported: ## Heading, **bold**, - bullet lists, [link](https://…)." />
                <x-admin.textarea name="key_features" label="Key features" :value="implode(PHP_EOL, $project->key_features ?? [])" rows="5" help="One feature per line." />
                <x-admin.input name="technologies" label="Technologies used" :value="$project->technologies?->pluck('name')->implode(', ')" maxlength="1000" help="Separate with commas, e.g. Laravel, MySQL, Tailwind CSS." />
            </x-admin.form-section>

            <x-admin.form-section title="Links">
                <div class="grid gap-6 sm:grid-cols-2">
                    <x-admin.input name="live_url" label="Live website URL" type="url" :value="$project->live_url" placeholder="https://" />
                    <x-admin.input name="repository_url" label="GitHub repository URL" type="url" :value="$project->repository_url" placeholder="https://github.com/…" />
                </div>
            </x-admin.form-section>

            <x-admin.form-section title="Cover image" description="Shown on project cards and at the top of the project page. JPG, PNG or WebP, at least 600×400 px, max 8 MB. Ideal: 1600×1000 px.">
                <x-admin.file name="cover" label="Cover image" :current="$project->cover_url" removable="remove_cover" />
                <x-admin.input name="cover_alt" label="Cover description (alt text)" :value="$project->cover_alt" maxlength="200" help="Describe the image for screen readers and search engines." />
            </x-admin.form-section>

            <x-admin.form-section title="Search engines">
                <x-admin.input name="slug" label="URL slug" :value="$project->slug" maxlength="170" :help="'The project address: '.url('/projects').'/your-slug — leave empty to generate it from the title.'" />
                <x-admin.textarea name="meta_description" label="Meta description" :value="$project->meta_description" rows="2" maxlength="300" help="Shown in Google results. Defaults to the short summary." />
            </x-admin.form-section>
        </div>

        <aside class="space-y-8 xl:sticky xl:top-8 xl:self-start">
            <x-admin.form-section title="Publishing">
                <x-admin.toggle name="is_published" label="Published" :checked="$project->is_published" help="Visible on the public website." />
                <x-admin.toggle name="is_featured" label="Featured" :checked="$project->is_featured" help="Highlighted and listed first." />
                <x-admin.select name="status" label="Project status" :options="\App\Enums\ProjectStatus::options()" :value="$project->status" required />
                <div class="grid grid-cols-2 gap-4">
                    <x-admin.input name="started_at" label="Started" type="date" :value="$project->started_at?->format('Y-m-d')" />
                    <x-admin.input name="completed_at" label="Completed" type="date" :value="$project->completed_at?->format('Y-m-d')" />
                </div>
                <x-admin.input name="sort_order" label="Display order" type="number" min="0" max="65535" :value="$project->sort_order ?? 0" help="Lower numbers appear first." />
            </x-admin.form-section>

            <button type="submit" class="btn-gold w-full" data-submit-once><i data-lucide="save" class="size-4"></i> {{ $editing ? 'Save changes' : 'Create project' }}</button>
        </aside>
    </form>

    @if ($editing)
        <section id="screenshots" class="mt-12 scroll-mt-8">
            <x-admin.form-section title="Screenshots" description="Additional images shown in the gallery on the project page. Up to {{ \App\Http\Controllers\Admin\ProjectImageController::MAX_PER_PROJECT }} per project, 10 per upload, JPG/PNG/WebP, max 8 MB each.">
                <form method="POST" action="{{ route('admin.projects.images.store', $project) }}" enctype="multipart/form-data" class="flex flex-col gap-4 sm:flex-row sm:items-end">
                    @csrf
                    <div class="flex-1"><x-admin.file name="screenshots[]" label="Add screenshots" multiple /></div>
                    <button type="submit" class="btn-outline" data-submit-once><i data-lucide="upload" class="size-4"></i> Upload</button>
                </form>

                @if ($project->images->isNotEmpty())
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($project->images as $image)
                            <div class="border border-line bg-ink-soft">
                                <img src="{{ $image->url }}" alt="{{ $image->alt }}" class="aspect-[16/10] w-full object-cover" loading="lazy">
                                <form method="POST" action="{{ route('admin.projects.images.update', [$project, $image]) }}" class="space-y-3 p-4">
                                    @csrf @method('PATCH')
                                    <label class="sr-only" for="alt-{{ $image->id }}">Description</label>
                                    <input id="alt-{{ $image->id }}" name="alt" value="{{ $image->alt }}" maxlength="200" placeholder="Description (alt text)" class="field py-2 text-xs">
                                    <label class="sr-only" for="cap-{{ $image->id }}">Caption</label>
                                    <input id="cap-{{ $image->id }}" name="caption" value="{{ $image->caption }}" maxlength="255" placeholder="Caption (optional)" class="field py-2 text-xs">
                                    <div class="flex items-center gap-2">
                                        <label class="sr-only" for="ord-{{ $image->id }}">Order</label>
                                        <input id="ord-{{ $image->id }}" name="sort_order" type="number" min="0" value="{{ $image->sort_order }}" class="field w-20 py-2 text-xs" title="Display order">
                                        <button type="submit" class="btn-outline btn-sm flex-1"><i data-lucide="save" class="size-3.5"></i> Save</button>
                                    </div>
                                </form>
                                <div class="border-t border-line px-4 py-2 text-right">
                                    <x-admin.delete-button :action="route('admin.projects.images.destroy', [$project, $image])" compact label="Delete screenshot" confirm="Delete this screenshot?" />
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-admin.form-section>
        </section>
    @endif
</x-layouts.admin>

<x-layouts.admin title="CV">
    <x-admin.page-header title="Curriculum vitae" eyebrow="Documents" description="Visitors download the active CV as “Darile-Wilson-CV.pdf”. Files are stored privately and are never directly accessible." />

    <div class="grid gap-8 xl:grid-cols-[1fr_360px]">
        <div class="min-w-0">
            @if ($documents->isEmpty())
                <x-admin.empty-state icon="file-text" title="No CV uploaded" text="Upload a PDF to enable the Download CV buttons on your website." />
            @else
                <div class="card divide-y divide-line">
                    @foreach ($documents as $cv)
                        <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center">
                            <span @class(['flex size-12 shrink-0 items-center justify-center border', 'border-gold text-gold' => $cv->is_active, 'border-line text-silver' => ! $cv->is_active])><i data-lucide="file-text" class="size-5"></i></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-semibold text-white">{{ $cv->original_name }}</p>
                                <p class="text-xs text-silver">{{ Number::fileSize($cv->size) }} · uploaded {{ $cv->created_at->format('j M Y') }} · {{ $cv->download_count }} {{ Str::plural('download', $cv->download_count) }}</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($cv->is_active)
                                    <span class="badge border-success/40 text-success"><i data-lucide="check" class="size-3"></i> Active</span>
                                @else
                                    <form method="POST" action="{{ route('admin.cv.activate', $cv) }}">
                                        @csrf @method('PATCH')
                                        <button class="btn-outline btn-sm">Make active</button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.cv.show', $cv) }}" target="_blank" rel="noopener" class="p-2 text-silver transition hover:text-gold" aria-label="Preview {{ $cv->original_name }}" title="Preview"><i data-lucide="eye" class="size-4"></i></a>
                                <x-admin.delete-button :action="route('admin.cv.destroy', $cv)" compact label="Delete {{ $cv->original_name }}" confirm="Delete “{{ $cv->original_name }}”?{{ $cv->is_active ? ' It is the active CV, so the download will be disabled.' : '' }}" />
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <aside>
            <form method="POST" action="{{ route('admin.cv.store') }}" enctype="multipart/form-data">
                @csrf
                <x-admin.form-section title="Upload a CV" description="PDF only, max 10 MB.">
                    <x-admin.file name="cv" label="PDF file" accept="application/pdf,.pdf" />
                    <x-admin.toggle name="activate" label="Make this the downloadable CV" :checked="true" help="Replaces the current active CV." />
                    <button type="submit" class="btn-gold w-full" data-submit-once><i data-lucide="upload" class="size-4"></i> Upload</button>
                </x-admin.form-section>
            </form>
        </aside>
    </div>
</x-layouts.admin>

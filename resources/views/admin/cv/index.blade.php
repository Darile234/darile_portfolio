<x-layouts.admin title="CV Management">
    <x-admin.page-header title="CV Management" eyebrow="Documents" description="Upload, replace, preview and delete the CV visitors download from your website (saved for them as “Darile-Wilson-CV.pdf”). Files are stored privately and are never directly accessible." />

    @php
        $current = $documents->firstWhere('is_active', true);
        $others = $documents->reject(fn ($cv) => $cv->is($current));
    @endphp

    <div class="grid gap-8 xl:grid-cols-[minmax(0,1fr)_380px]">
        <div class="min-w-0 space-y-8">
            {{-- ===== Current CV ===== --}}
            <section class="card overflow-hidden" aria-labelledby="current-cv">
                <div class="flex flex-wrap items-center gap-4 border-b border-line p-5 sm:p-6">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-xl border border-gold/50 bg-gold/5 text-gold"><i data-lucide="file-text" class="size-6"></i></span>
                    <div class="min-w-0 flex-1 basis-64">
                        <h2 id="current-cv" class="font-sans text-xs font-semibold tracking-[0.2em] text-silver uppercase">Current CV</h2>
                        @if ($current)
                            <p class="mt-1 truncate text-lg font-semibold text-white">{{ $current->original_name }}</p>
                            <p class="text-xs text-silver">{{ Number::fileSize($current->size) }} · uploaded {{ $current->created_at->format('j M Y, H:i') }} · {{ $current->download_count }} {{ Str::plural('download', $current->download_count) }}</p>
                        @else
                            <p class="mt-1 text-lg font-semibold text-white">No CV uploaded yet</p>
                            <p class="text-xs text-silver">Until you upload one, the website’s “Download CV” button takes visitors to the contact form to request it.</p>
                        @endif
                    </div>
                    @if ($current)
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="badge border-success/40 text-success"><i data-lucide="check" class="size-3"></i> Live on website</span>
                            <a href="{{ route('admin.cv.show', $current) }}" target="_blank" rel="noopener" class="btn-outline btn-sm"><i data-lucide="external-link" class="size-4"></i> Open</a>
                            <a href="#upload-cv" class="btn-outline btn-sm"><i data-lucide="rotate-ccw" class="size-4"></i> Replace</a>
                            <x-admin.delete-button :action="route('admin.cv.destroy', $current)" label="Delete" confirm="Delete “{{ $current->original_name }}”? Visitors will not be able to download a CV until you upload or activate another one." />
                        </div>
                    @endif
                </div>

                @if ($current)
                    <iframe src="{{ route('admin.cv.show', $current) }}#view=FitH" title="Preview of {{ $current->original_name }}" class="block h-[70vh] min-h-[420px] w-full bg-ink-soft" loading="lazy"></iframe>
                @else
                    <div class="flex flex-col items-center gap-4 px-6 py-14 text-center">
                        <i data-lucide="upload" class="size-10 text-gold/70"></i>
                        <p class="max-w-md text-sm text-silver">Upload your CV as a PDF. You will be able to preview it before saving, and it appears here once uploaded.</p>
                        <a href="#upload-cv" class="btn-gold btn-sm"><i data-lucide="upload" class="size-4"></i> Upload CV</a>
                    </div>
                @endif
            </section>

            {{-- ===== Earlier versions ===== --}}
            @if ($others->isNotEmpty())
                <section aria-labelledby="cv-versions">
                    <h2 id="cv-versions" class="mb-4 font-sans text-xs font-semibold tracking-[0.2em] text-silver uppercase">Other uploaded versions</h2>
                    <div class="card divide-y divide-line">
                        @foreach ($others as $cv)
                            <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-lg border border-line text-silver"><i data-lucide="file-text" class="size-5"></i></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-semibold text-white">{{ $cv->original_name }}</p>
                                    <p class="text-xs text-silver">{{ Number::fileSize($cv->size) }} · uploaded {{ $cv->created_at->format('j M Y') }} · {{ $cv->download_count }} {{ Str::plural('download', $cv->download_count) }}</p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <form method="POST" action="{{ route('admin.cv.activate', $cv) }}">
                                        @csrf @method('PATCH')
                                        <button class="btn-outline btn-sm">Make current</button>
                                    </form>
                                    <a href="{{ route('admin.cv.show', $cv) }}" target="_blank" rel="noopener" class="p-2 text-silver transition hover:text-gold" aria-label="Preview {{ $cv->original_name }}" title="Preview"><i data-lucide="eye" class="size-4"></i></a>
                                    <x-admin.delete-button :action="route('admin.cv.destroy', $cv)" compact label="Delete {{ $cv->original_name }}" confirm="Delete “{{ $cv->original_name }}”?" />
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        {{-- ===== Upload / replace ===== --}}
        <aside id="upload-cv" class="scroll-mt-8 xl:sticky xl:top-8 xl:self-start">
            <form method="POST" action="{{ route('admin.cv.store') }}" enctype="multipart/form-data">
                @csrf
                <x-admin.form-section :title="$current ? 'Replace CV' : 'Upload CV'" description="PDF only, max 10 MB. Check the preview before saving.">
                    <div>
                        <label for="cv" class="field-label">PDF file</label>
                        <input id="cv" name="cv" type="file" accept="application/pdf,.pdf" required data-cv-preview="cv-preview"
                               class="field file:mr-4 file:rounded-full file:border-0 file:bg-gold-fill file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-on-gold @error('cv') border-danger @enderror"
                               @error('cv') aria-invalid="true" aria-describedby="cv-error" @enderror>
                        @error('cv')<p id="cv-error" class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div id="cv-preview" hidden class="space-y-2">
                        <p class="text-xs font-semibold tracking-[0.2em] text-silver uppercase">Preview <span data-cv-preview-name class="tracking-normal normal-case text-white"></span></p>
                        <iframe title="Preview of the selected PDF" class="block h-80 w-full rounded-xl border border-line bg-ink-soft"></iframe>
                        <p data-cv-preview-error hidden class="field-error">This file is not a PDF.</p>
                    </div>

                    @if ($current)
                        <x-admin.toggle name="activate" label="Make it the website’s CV" :checked="true" help="Visitors immediately download the new file." />
                        <x-admin.toggle name="replace_previous" label="Delete the CV it replaces" :checked="true" help="Removes “{{ Str::limit($current->original_name, 40) }}”. Turn off to keep it as an older version." />
                    @else
                        <input type="hidden" name="activate" value="1">
                    @endif

                    <button type="submit" class="btn-gold w-full" data-submit-once><i data-lucide="upload" class="size-4"></i> {{ $current ? 'Upload and replace' : 'Upload CV' }}</button>
                </x-admin.form-section>
            </form>
        </aside>
    </div>
</x-layouts.admin>

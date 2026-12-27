<x-layouts.site :title="$project->title"
                :description="$project->meta_description ?: ($project->summary ?: 'A project by Darile Wilson.')"
                :image="$project->cover_url"
                type="article">
    <article>
        <header class="relative overflow-hidden border-b border-line pt-36 pb-16 sm:pt-44">
            <div aria-hidden="true" class="pointer-events-none absolute -top-32 right-0 h-[420px] w-[620px] rounded-full bg-gold/10 blur-[130px]"></div>
            <div class="container-dw relative animate-fade-up">
                <a href="{{ route('projects.index') }}" class="mb-10 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.22em] text-silver transition hover:text-gold">
                    <i data-lucide="arrow-left" class="size-3.5"></i> All projects
                </a>

                <div class="flex flex-wrap items-center gap-3">
                    @if ($project->category)<span class="badge-gold">{{ $project->category }}</span>@endif
                    <span class="badge-muted">{{ $project->status->label() }}</span>
                    @if ($project->is_featured)<span class="badge-muted"><i data-lucide="star" class="size-3 text-gold"></i> Featured</span>@endif
                </div>

                <h1 class="mt-6 font-display text-5xl leading-[1.02] font-semibold text-white sm:text-7xl">{{ $project->title }}</h1>
                @if ($project->summary)
                    <p class="mt-6 max-w-3xl text-xl leading-relaxed text-silver">{{ $project->summary }}</p>
                @endif

                <div class="mt-10 flex flex-col gap-4 sm:flex-row">
                    @if ($project->live_url)
                        <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" class="btn-gold">Visit live site <i data-lucide="arrow-up-right" class="size-4"></i></a>
                    @endif
                    @if ($project->repository_url)
                        <a href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer" class="btn-outline"><x-brand-icon name="github" class="size-4" /> View source</a>
                    @endif
                </div>
            </div>
        </header>

        @if ($project->cover_url)
            <div class="container-dw -mb-px pt-14">
                <figure class="reveal overflow-hidden rounded-2xl border border-line bg-charcoal p-2 sm:p-3">
                    <img src="{{ $project->cover_url }}" alt="{{ $project->cover_alt ?: 'Screenshot of '.$project->title }}" width="1600" height="1000" class="w-full rounded-xl" fetchpriority="high">
                </figure>
            </div>
        @endif

        <div class="container-dw section !pt-16">
            <div class="grid gap-14 lg:grid-cols-[1fr_320px] lg:gap-20">
                <div class="min-w-0 space-y-14">
                    @if ($project->description)
                        <section class="reveal">
                            <h2 class="mb-6 text-3xl font-semibold text-white sm:text-4xl">Overview</h2>
                            <x-rich-text :text="$project->description" />
                        </section>
                    @endif

                    @if (! empty($project->key_features))
                        <section class="reveal">
                            <h2 class="mb-6 text-3xl font-semibold text-white sm:text-4xl">Key features</h2>
                            <ul class="grid gap-4 sm:grid-cols-2">
                                @foreach ($project->key_features as $feature)
                                    <li class="card flex items-start gap-4 p-5">
                                        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg border border-gold/40 text-gold"><i data-lucide="check" class="size-4"></i></span>
                                        <span class="text-silver">{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    @if ($project->images->isNotEmpty())
                        <section class="reveal">
                            <h2 class="mb-6 text-3xl font-semibold text-white sm:text-4xl">Screenshots</h2>
                            <div class="grid gap-4 sm:grid-cols-2" data-gallery>
                                @foreach ($project->images as $image)
                                    <figure class="group">
                                        <a href="{{ $image->url }}" data-gallery-item data-caption="{{ $image->caption }}" class="block overflow-hidden border border-line bg-charcoal">
                                            <img src="{{ $image->url }}" alt="{{ $image->alt ?: 'Screenshot '.$loop->iteration.' of '.$project->title }}" loading="lazy" decoding="async"
                                                 @if ($image->width) width="{{ $image->width }}" height="{{ $image->height }}" @endif
                                                 class="aspect-[16/10] w-full object-cover transition duration-700 ease-(--ease-elegant) group-hover:scale-105">
                                        </a>
                                        @if ($image->caption)<figcaption class="mt-2 text-sm text-silver">{{ $image->caption }}</figcaption>@endif
                                    </figure>
                                @endforeach
                            </div>
                        </section>
                    @endif
                </div>

                <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
                    <dl class="card divide-y divide-line">
                        @foreach (array_filter([
                            'Role' => $project->role,
                            'Category' => $project->category,
                            'Status' => $project->status->label(),
                            'Started' => $project->started_at?->format('F Y'),
                            'Completed' => $project->completed_at?->format('F Y'),
                        ]) as $label => $value)
                            <div class="px-6 py-4">
                                <dt class="text-[0.68rem] font-semibold uppercase tracking-[0.25em] text-gold">{{ $label }}</dt>
                                <dd class="mt-1 text-white">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>

                    @if ($project->technologies->isNotEmpty())
                        <div class="card p-6">
                            <p class="mb-4 text-[0.68rem] font-semibold uppercase tracking-[0.25em] text-gold">Technologies</p>
                            <ul class="flex flex-wrap gap-2">
                                @foreach ($project->technologies as $tech)
                                    <li class="badge-muted">{{ $tech->name }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </aside>
            </div>

            @if ($previous || $next)
                <nav class="mt-20 grid gap-4 border-t border-line pt-10 sm:grid-cols-2" aria-label="More projects">
                    <div>
                        @if ($previous)
                            <a href="{{ route('projects.show', $previous) }}" class="group block">
                                <span class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.22em] text-silver"><i data-lucide="arrow-left" class="size-3.5"></i> Previous</span>
                                <span class="mt-2 block font-display text-2xl text-white transition group-hover:text-gold">{{ $previous->title }}</span>
                            </a>
                        @endif
                    </div>
                    <div class="sm:text-right">
                        @if ($next)
                            <a href="{{ route('projects.show', $next) }}" class="group block">
                                <span class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.22em] text-silver sm:justify-end">Next <i data-lucide="arrow-right" class="size-3.5"></i></span>
                                <span class="mt-2 block font-display text-2xl text-white transition group-hover:text-gold">{{ $next->title }}</span>
                            </a>
                        @endif
                    </div>
                </nav>
            @endif
        </div>
    </article>
</x-layouts.site>

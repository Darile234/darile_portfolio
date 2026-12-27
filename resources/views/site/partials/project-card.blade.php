{{-- Expects $project (with technologies loaded). --}}
<article class="card card-hover group flex h-full flex-col overflow-hidden">
    <a href="{{ route('projects.show', $project) }}" class="relative block aspect-[16/10] overflow-hidden border-b border-line bg-ink-soft" tabindex="-1" aria-hidden="true">
        @if ($project->cover_url)
            <img src="{{ $project->cover_url }}" alt="" loading="lazy" decoding="async" width="800" height="500"
                 class="size-full object-cover transition duration-700 ease-(--ease-elegant) group-hover:scale-105">
        @else
            <div class="flex size-full items-center justify-center bg-[radial-gradient(circle_at_30%_20%,rgba(212,175,55,0.16),transparent_55%)]">
                <span class="font-display text-6xl text-gold/70">{{ Str::upper(Str::substr($project->title, 0, 1)) }}</span>
            </div>
        @endif
        @if ($project->is_featured)
            <span class="badge-gold absolute top-4 left-4 bg-ink/80 backdrop-blur"><i data-lucide="star" class="size-3"></i> Featured</span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-6 sm:p-7">
        <div class="mb-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-[0.68rem] font-semibold uppercase tracking-[0.2em]">
            @if ($project->category)
                <span class="text-gold">{{ $project->category }}</span>
            @endif
            <span class="text-silver/70">{{ $project->status->label() }}</span>
        </div>

        <h3 class="text-3xl text-white transition group-hover:text-gold-pale">
            <a href="{{ route('projects.show', $project) }}" class="after:absolute after:inset-0 focus:outline-none">{{ $project->title }}</a>
        </h3>

        @if ($project->summary)
            <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-silver">{{ $project->summary }}</p>
        @endif

        @if ($project->technologies->isNotEmpty())
            <ul class="mt-5 flex flex-wrap gap-2" aria-label="Technologies">
                @foreach ($project->technologies->take(5) as $tech)
                    <li class="badge-muted">{{ $tech->name }}</li>
                @endforeach
            </ul>
        @endif

        <div class="relative z-10 mt-auto flex items-center gap-5 pt-6 text-xs font-semibold uppercase tracking-[0.18em]">
            <a href="{{ route('projects.show', $project) }}" class="inline-flex items-center gap-2 text-gold transition hover:gap-3">Details <i data-lucide="arrow-right" class="size-3.5"></i></a>
            @if ($project->live_url)
                <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-silver transition hover:text-white">Live <i data-lucide="arrow-up-right" class="size-3.5"></i></a>
            @endif
            @if ($project->repository_url)
                <a href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-silver transition hover:text-white"><x-brand-icon name="github" class="size-3.5" /> Code</a>
            @endif
        </div>
    </div>
</article>

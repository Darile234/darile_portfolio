{{-- Wide featured-project card (image left, details right). Expects $project (with technologies loaded). --}}
<article class="group relative grid overflow-hidden rounded-2xl border border-gold/70 bg-ink-soft/90 shadow-[0_30px_80px_-40px_rgba(212,175,55,0.45)] backdrop-blur-sm transition duration-500 hover:border-gold md:grid-cols-[0.95fr_1.05fr]">
    <a href="{{ route('projects.show', $project) }}" class="relative block aspect-[16/10] overflow-hidden bg-charcoal md:aspect-auto md:min-h-64" tabindex="-1" aria-hidden="true">
        @if ($project->cover_url)
            <x-picture :path="$project->cover_image" sizes="(min-width: 768px) 420px, 100vw" class="block size-full md:absolute md:inset-0"
                       img-class="size-full object-cover object-left-top transition duration-700 ease-(--ease-elegant) group-hover:scale-105" />
        @else
            <div class="flex size-full items-center justify-center bg-[radial-gradient(circle_at_30%_20%,rgba(212,175,55,0.18),transparent_60%)] md:absolute md:inset-0">
                <span class="font-display text-7xl font-bold text-gold/70">{{ Str::upper(Str::substr($project->title, 0, 1)) }}</span>
            </div>
        @endif
        <span class="absolute top-3 left-3 rounded-full bg-gold-fill px-3 py-1 text-xs font-semibold text-on-gold">Featured</span>
    </a>

    <div class="flex flex-col justify-center gap-4 p-6 sm:p-8">
        <div>
            <h3 class="font-display text-2xl font-bold tracking-wide text-white uppercase sm:text-3xl">
                <a href="{{ route('projects.show', $project) }}" class="transition hover:text-gold-pale">{{ $project->title }}</a>
            </h3>
            @if ($project->category)
                <p class="mt-1 text-xs font-semibold tracking-[0.18em] text-gold uppercase">{{ $project->category }}</p>
            @endif
        </div>

        @if ($project->summary)
            <p class="text-base leading-relaxed text-white/85">{{ $project->summary }}</p>
        @endif

        @if ($project->technologies->isNotEmpty())
            <ul class="flex flex-wrap gap-2" aria-label="Technologies">
                @foreach ($project->technologies->take(6) as $tech)
                    <li class="rounded-full border border-line bg-charcoal px-3.5 py-1 text-sm text-white">{{ $tech->name }}</li>
                @endforeach
            </ul>
        @endif

        <div class="flex flex-wrap items-center gap-3 pt-1">
            @if ($project->live_url)
                <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" class="btn-gold btn-sm"><i data-lucide="external-link" class="size-4"></i> Live Demo</a>
            @endif
            @if ($project->repository_url)
                <a href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer" class="btn-outline btn-sm"><x-brand-icon name="github" class="size-4" /> GitHub</a>
            @endif
            <a href="{{ route('projects.show', $project) }}" class="btn-ghost btn-sm">Details <i data-lucide="arrow-right" class="size-4"></i></a>
        </div>
    </div>
</article>

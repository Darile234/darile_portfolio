@props(['title', 'eyebrow' => null, 'description' => null, 'back' => null])
<div class="mb-10 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
    <div class="min-w-0">
        @if ($back)
            <a href="{{ $back }}" class="mb-5 flex w-fit items-center gap-2 text-xs font-semibold uppercase tracking-[0.2em] text-silver transition hover:text-gold"><i data-lucide="arrow-left" class="size-3.5"></i> Back</a>
        @endif
        @if ($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
        <h1 class="mt-3 text-4xl text-white sm:text-5xl">{{ $title }}</h1>
        @if ($description)<p class="mt-2 max-w-2xl text-silver">{{ $description }}</p>@endif
    </div>
    @isset($actions)
        <div class="flex shrink-0 flex-wrap gap-3">{{ $actions }}</div>
    @endisset
</div>

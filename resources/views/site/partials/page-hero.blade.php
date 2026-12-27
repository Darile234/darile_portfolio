{{-- Compact hero for inner pages. Expects $eyebrow, $title; optional $intro. --}}
<section class="relative overflow-hidden border-b border-line pt-32 pb-14 sm:pt-40 sm:pb-16">
    @include('site.partials.streaks', ['variant' => 'projects'])
    <div class="container-dw relative animate-fade-up">
        <p class="mb-4 inline-flex items-center gap-2 rounded-full border border-line bg-charcoal/70 px-4 py-1.5 text-xs font-medium text-silver"><span class="size-1.5 rounded-full bg-gold"></span>{{ $eyebrow }}</p>
        <h1 class="font-display text-5xl leading-tight font-semibold text-white sm:text-6xl">{!! $title !!}</h1>
        <span aria-hidden="true" class="mt-5 block h-1 w-48 rounded-full bg-gradient-to-r from-gold to-transparent"></span>
        @if (! empty($intro))
            <p class="mt-6 max-w-2xl text-lg leading-relaxed text-silver">{{ $intro }}</p>
        @endif
    </div>
</section>

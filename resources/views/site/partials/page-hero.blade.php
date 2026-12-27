{{-- Compact hero for inner pages. Expects $eyebrow, $title; optional $intro. --}}
<section class="relative overflow-hidden border-b border-line pt-36 pb-16 sm:pt-44 sm:pb-20">
    <div aria-hidden="true" class="pointer-events-none absolute -top-32 left-1/2 h-[420px] w-[620px] -translate-x-1/2 rounded-full bg-gold/10 blur-[130px]"></div>
    <div class="container-dw relative animate-fade-up">
        <p class="eyebrow">{{ $eyebrow }}</p>
        <h1 class="section-title mt-5 max-w-4xl">{!! $title !!}</h1>
        @if (! empty($intro))
            <p class="mt-6 max-w-2xl text-lg leading-relaxed text-silver">{{ $intro }}</p>
        @endif
    </div>
</section>

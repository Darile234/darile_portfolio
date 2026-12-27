{{-- Expects $eyebrow, $title; optional $intro, $align ('left'|'center'). --}}
<div @class(['reveal mb-14 max-w-3xl sm:mb-16', 'mx-auto text-center' => ($align ?? 'left') === 'center'])>
    <p @class(['eyebrow', 'justify-center' => ($align ?? 'left') === 'center'])>{{ $eyebrow }}</p>
    <h2 class="section-title mt-5">{!! $title !!}</h2>
    @if (! empty($intro))
        <p class="mt-5 text-lg leading-relaxed text-silver">{{ $intro }}</p>
    @endif
</div>

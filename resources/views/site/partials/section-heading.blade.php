{{-- "My <gold>Technical Skills</gold> ——" heading. Expects $title (HTML); optional $intro, $align ('left'|'center'), $class. --}}
<div @class(['reveal max-w-3xl', $class ?? 'mb-10 sm:mb-12', 'mx-auto text-center' => ($align ?? 'left') === 'center'])>
    <h2 @class(['section-title', 'section-title-line' => ($align ?? 'left') !== 'center', 'section-title-center' => ($align ?? 'left') === 'center'])><span>{!! $title !!}</span></h2>
    @if (! empty($intro))
        <p class="mt-2 text-base leading-relaxed text-silver sm:text-lg">{{ $intro }}</p>
    @endif
</div>

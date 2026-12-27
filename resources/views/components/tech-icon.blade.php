@props(['name' => null, 'label' => null, 'colored' => false])

@php
    $svg = \App\Support\TechIcons::svg($name);
    $color = $colored ? \App\Support\TechIcons::color($name) : null;
    // Logos whose brand colour is black are stored as white; follow the theme's text colour so they show in both modes.
    if ($color && strtoupper($color) === '#FFFFFF') {
        $color = 'var(--color-white)';
    }
@endphp

@if ($svg)
    <span {{ $attributes->merge(['class' => 'inline-flex size-6 shrink-0 [&>svg]:size-full']) }} @if ($color) style="color: {{ $color }}" @endif @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif>{!! $svg !!}</span>
@else
    <span {{ $attributes->merge(['class' => 'inline-flex size-6 shrink-0 items-center justify-center']) }} aria-hidden="true"><i data-lucide="code-2" class="size-full"></i></span>
@endif

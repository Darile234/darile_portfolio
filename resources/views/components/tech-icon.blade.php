@props(['name' => null, 'label' => null])

@php($svg = \App\Support\TechIcons::svg($name))

@if ($svg)
    <span {{ $attributes->merge(['class' => 'inline-flex size-6 shrink-0 [&>svg]:size-full']) }} @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif>{!! $svg !!}</span>
@else
    <span {{ $attributes->merge(['class' => 'inline-flex size-6 shrink-0 items-center justify-center']) }} aria-hidden="true"><i data-lucide="code-2" class="size-full"></i></span>
@endif

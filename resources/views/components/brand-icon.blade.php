@props(['name'])

{{-- Brand logos (Lucide has none). Most come from simple-icons (CC0), synced into resources/icons/brands
     by scripts/sync-tech-icons.mjs; LinkedIn is inline because simple-icons no longer ships it.
     Unknown platforms fall back to a generic link icon. --}}
@php
    $key = strtolower(trim($name));
    $key = $key === 'twitter' ? 'x' : $key;
    $file = preg_match('/^[a-z0-9]+$/', $key) ? resource_path("icons/brands/{$key}.svg") : null;
    $svg = $file && is_file($file) ? file_get_contents($file) : null;
@endphp

@if ($svg)
    <span {{ $attributes->merge(['class' => 'inline-flex size-5 shrink-0 [&>svg]:size-full']) }} aria-hidden="true">{!! $svg !!}</span>
@else
    @switch($key)
        @case('linkedin')
            <svg {{ $attributes->merge(['class' => 'size-5']) }} viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.064 2.064 0 1 1 0-4.128 2.064 2.064 0 0 1 0 4.128zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
            @break
        @case('email')
        @case('mail')
            <i data-lucide="mail" {{ $attributes->merge(['class' => 'size-5']) }}></i>
            @break
        @case('website')
        @case('portfolio')
            <i data-lucide="globe" {{ $attributes->merge(['class' => 'size-5']) }}></i>
            @break
        @default
            <i data-lucide="link" {{ $attributes->merge(['class' => 'size-5']) }}></i>
    @endswitch
@endif

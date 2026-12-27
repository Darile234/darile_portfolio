@props([
    'wordmark' => true,   // show "DARILE WILSON" next to the monogram
    'size' => 'size-10',  // Tailwind size classes for the monogram
    'compact' => false,   // tighter wordmark for narrow spaces (e.g. admin sidebar)
    'tagline' => true,    // "Software Engineer" line under the name
])

@php($clipId = 'dw-w-'.\Illuminate\Support\Str::random(6))

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <svg class="{{ $size }} shrink-0 text-gold" viewBox="0 0 64 64" role="img" aria-label="DW — Darile Wilson">
        <defs><clipPath id="{{ $clipId }}"><path d="M0 21.8H40.5V24.5H45.5V21.8H64V42.2H0Z"/></clipPath></defs>
        <rect x="2" y="2" width="60" height="60" fill="none" stroke="currentColor" stroke-width="1.4"/>
        <rect x="5.5" y="5.5" width="53" height="53" fill="none" stroke="currentColor" stroke-width="0.5" opacity="0.5"/>
        <g transform="translate(-1.6 0)" fill="none" stroke="currentColor">
            <path d="M13.7 21V43" stroke-width="3.4"/>
            <path d="M10 21.8H20C27 21.8 30.5 26 30.5 32C30.5 38 27 42.2 20 42.2H10" stroke-width="1.6"/>
            <g clip-path="url(#{{ $clipId }})" stroke-linecap="square">
                <path d="M31.5 21.8L37 42.2M43 24.5L49 42.2" stroke-width="3"/>
                <path d="M37 42.2L43 24.5M49 42.2L55 21.8" stroke-width="1.3"/>
            </g>
            <path d="M29 21.8H34.5M52.5 21.8H57.5" stroke-width="1.3"/>
        </g>
    </svg>
    @if ($wordmark)
        <span class="flex flex-col whitespace-nowrap leading-none">
            <span @class(['font-display font-semibold text-white', 'text-xl tracking-[0.16em]' => ! $compact, 'text-base tracking-[0.14em]' => $compact])>DARILE <span class="text-gold">WILSON</span></span>
            @if ($tagline)
                <span @class(['mt-1.5 font-semibold uppercase text-silver', 'text-[0.58rem] tracking-[0.38em]' => ! $compact, 'text-[0.52rem] tracking-[0.28em]' => $compact])>Software Engineer</span>
            @endif
        </span>
    @endif
</span>

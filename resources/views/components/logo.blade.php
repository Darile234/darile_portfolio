@props([
    'wordmark' => true,   // show "DARILE WILSON" next to the monogram
    'size' => 'size-10',  // Tailwind size classes for the monogram
    'compact' => false,     // tighter wordmark for narrow spaces (e.g. admin sidebar)
])

@php($clipId = 'dw-w-'.\Illuminate\Support\Str::random(6))

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <svg class="{{ $size }} shrink-0" viewBox="0 0 64 64" role="img" aria-label="DW — Darile Wilson">
        <defs><clipPath id="{{ $clipId }}"><path d="M0 21.8H40.5V24.5H45.5V21.8H64V42.2H0Z"/></clipPath></defs>
        <rect x="2" y="2" width="60" height="60" fill="none" stroke="#D4AF37" stroke-width="1.4"/>
        <rect x="5.5" y="5.5" width="53" height="53" fill="none" stroke="#B8963E" stroke-width="0.5" opacity="0.6"/>
        <g transform="translate(-1.6 0)" fill="none" stroke="#D4AF37">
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
            <span @class(['font-display font-semibold text-white', 'text-lg tracking-[0.22em]' => ! $compact, 'text-base tracking-[0.16em]' => $compact])>DARILE WILSON</span>
            <span @class(['mt-1 font-semibold uppercase text-gold', 'text-[0.6rem] tracking-[0.42em]' => ! $compact, 'text-[0.55rem] tracking-[0.3em]' => $compact])>Software Engineer</span>
        </span>
    @endif
</span>

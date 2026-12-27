@props([
    'path',                 // file on the public disk written by ImageProcessor
    'alt' => '',
    'sizes' => '100vw',     // how wide the image is shown, so the browser can pick the right file
    'priority' => false,    // true for the main image above the fold (loads eagerly, high priority)
    'imgClass' => '',
])

{{-- Serves the small WebP to phones, the full WebP to large screens and the original as a fallback. --}}
@php
    $disk = Storage::disk('public');
    $base = Str::beforeLast($path, '.');
    $local = $disk->path($path);
    [$w, $h] = is_file($local) ? (getimagesize($local) ?: [1600, 1000]) : [1600, 1000];
    $srcset = collect([
        $disk->exists(\App\Services\ImageProcessor::smallPath($path)) ? $disk->url(\App\Services\ImageProcessor::smallPath($path)).' '.\App\Services\ImageProcessor::SMALL_WIDTH.'w' : null,
        $disk->exists($base.'.webp') ? $disk->url($base.'.webp').' '.$w.'w' : null,
    ])->filter()->implode(', ');
@endphp

<picture {{ $attributes }}>
    @if ($srcset)<source type="image/webp" srcset="{{ $srcset }}" sizes="{{ $sizes }}">@endif
    <img src="{{ $disk->url($path) }}" alt="{{ $alt }}" width="{{ $w }}" height="{{ $h }}" class="{{ $imgClass }}"
         @if ($priority) fetchpriority="high" @else loading="lazy" decoding="async" @endif>
</picture>

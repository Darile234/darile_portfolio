{{--
    Profile photograph frame. Shows the owner's uploaded photo; until one exists, an elegant
    DW monogram is displayed instead (never a stand-in or generated portrait).
    Expects $site; optional $variant: 'hero' | 'about'.
--}}
@php
    $variant = $variant ?? 'hero';
    $photo = $site['profile_photo'] ?? null;
    $name = $site['owner_name'] ?? 'Darile Wilson';
    $base = $photo ? Str::beforeLast($photo, '.') : null;
    $disk = Storage::disk('public');
    $webp = $base && $disk->exists($base.'.webp') ? $disk->url($base.'.webp') : null;
@endphp

<div @class(['relative mx-auto w-full', 'max-w-md lg:max-w-none' => $variant === 'hero', 'max-w-sm' => $variant === 'about'])>
    {{-- Offset gold frame --}}
    <div aria-hidden="true" class="absolute inset-0 translate-x-4 translate-y-4 border border-gold/50 sm:translate-x-6 sm:translate-y-6"></div>
    <div aria-hidden="true" class="absolute -top-3 -left-3 size-12 border-t border-l border-gold"></div>

    <div class="relative aspect-[4/5] overflow-hidden border border-line bg-charcoal">
        @if ($photo)
            <picture>
                @if ($webp)
                    <source srcset="{{ $webp }}" type="image/webp">
                @endif
                <img src="{{ $disk->url($photo) }}"
                     alt="Portrait of {{ $name }}"
                     width="960" height="1200"
                     class="size-full object-cover object-top"
                     @if ($variant === 'hero') fetchpriority="high" @else loading="lazy" decoding="async" @endif>
            </picture>
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-ink/70 to-transparent"></div>
        @else
            <div class="flex size-full flex-col items-center justify-center gap-6 bg-[radial-gradient(circle_at_50%_35%,rgba(212,175,55,0.14),transparent_60%)]">
                <x-logo :wordmark="false" size="size-32 sm:size-40" />
                <p class="text-[0.65rem] font-semibold uppercase tracking-[0.45em] text-gold/80">{{ $site['motto'] ?? 'Dream big. Build better.' }}</p>
            </div>
        @endif
    </div>
</div>

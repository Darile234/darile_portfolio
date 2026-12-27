{{--
    The owner's real photograph — shown unaltered; only CSS overlays around it blend it into the page.
    Until a photo is uploaded, the DW monogram is shown instead (never a stand-in or generated portrait).
    Expects $site; optional $variant: 'hero' (full-bleed, blended) | 'about' (square gold frame).
--}}
@php
    $variant = $variant ?? 'hero';
    $photo = $site['profile_photo'] ?? null;
    $name = $site['owner_name'] ?? 'Darile Wilson';
@endphp

@if ($variant === 'hero')
    <div class="relative size-full">
        @if ($photo)
            {{-- Soft edges (CSS mask) and a dimmed room around the subject; the photo itself is not altered. --}}
            <x-picture :path="$photo" :alt="'Portrait of '.$name" sizes="(min-width: 1024px) 50vw, 100vw" priority
                       class="hero-photo block size-full" img-class="size-full object-cover" />
            <div aria-hidden="true" class="hero-photo-dim pointer-events-none absolute inset-0"></div>
        @else
            <div class="flex size-full items-center justify-center bg-[radial-gradient(circle_at_55%_40%,rgba(212,175,55,0.16),transparent_60%)]">
                <x-logo :wordmark="false" size="size-40 sm:size-56" />
            </div>
        @endif
    </div>
@else
    <div class="relative mx-auto w-full max-w-[260px]">
        <div class="relative aspect-square overflow-hidden rounded-2xl border-4 border-gold bg-charcoal shadow-[0_20px_60px_-25px_rgba(212,175,55,0.6)]">
            @if ($photo)
                <x-picture :path="$photo" :alt="'Portrait of '.$name" sizes="420px" class="block size-full"
                           img-class="size-full object-contain" />
            @else
                <div class="flex size-full items-center justify-center bg-[radial-gradient(circle_at_50%_35%,rgba(212,175,55,0.14),transparent_60%)]">
                    <x-logo :wordmark="false" size="size-28" />
                </div>
            @endif
        </div>
    </div>
@endif

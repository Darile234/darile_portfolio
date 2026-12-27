@php
    $motto = $site['motto'] ?? 'Dream big. Build better.';
    // "Dream big. Build better." -> first sentence in gold, the rest in white.
    $mottoFirst = Str::contains($motto, '.') ? Str::before($motto, '.').'.' : $motto;
    $mottoRest = Str::contains($motto, '.') ? trim(Str::after($motto, '.')) : '';
@endphp
<footer class="relative border-t border-gold/40 bg-ink">
    <div class="container-dw grid items-center gap-6 py-8 text-center lg:grid-cols-3 lg:text-left">
        <div class="flex flex-col items-center gap-4 sm:flex-row sm:justify-center lg:justify-start">
            <a href="{{ route('home') }}" aria-label="Darile Wilson — home"><x-logo :wordmark="false" size="size-11" /></a>
            <p class="text-sm text-silver">&copy; {{ now()->year }} {{ $site['owner_name'] ?? 'Darile Wilson' }}. All rights reserved.</p>
        </div>

        <p class="font-display text-2xl font-bold tracking-wider uppercase lg:text-center">
            <span class="text-gold">{{ $mottoFirst }}</span> <span class="text-white">{{ $mottoRest }}</span>
        </p>

        <div class="flex flex-col items-center gap-4 sm:flex-row sm:justify-center lg:justify-end">
            <nav aria-label="Legal" class="flex items-center gap-3 text-xs text-silver">
                <a href="{{ route('terms') }}" class="transition hover:text-gold">Terms &amp; Conditions</a>
                <span aria-hidden="true" class="h-3 w-px bg-silver/40"></span>
                <a href="{{ route('privacy') }}" class="transition hover:text-gold">Privacy Policy</a>
            </nav>
            @include('site.partials.socials', ['size' => 'sm', 'class' => 'flex flex-wrap items-center justify-center gap-2.5'])
        </div>
    </div>
    @if (! empty($site['footer_text']) && Str::lower($site['footer_text']) !== Str::lower($motto))
        <p class="border-t border-line py-4 text-center text-xs text-silver/70">{{ $site['footer_text'] }}</p>
    @endif
</footer>

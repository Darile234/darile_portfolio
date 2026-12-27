{{-- Light / dark mode switch (behaviour in resources/js/theme.js). Shows a sun in dark mode, a moon in light mode. --}}
<button type="button" data-theme-toggle aria-pressed="false" aria-label="Switch to light mode" title="Light mode"
        {{ $attributes->merge(['class' => 'inline-flex size-10 shrink-0 items-center justify-center rounded-full border border-line text-white transition hover:border-gold/60 hover:text-gold']) }}>
    <i data-lucide="sun" class="size-[18px] light:hidden"></i>
    <i data-lucide="moon" class="hidden size-[18px] light:block"></i>
</button>

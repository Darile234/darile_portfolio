{{-- Decorative diagonal gold light streaks. Optional $variant: 'hero' | 'projects'. Purely visual (aria-hidden). --}}
@php($variant = $variant ?? 'hero')
<div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
    @if ($variant === 'hero')
        <span class="glass-band -top-1/4 right-[30%] h-[160%] w-40"></span>
        <span class="streak-soft top-[-20%] right-[6%] h-[140%] w-24"></span>
        <span class="streak top-[-10%] right-[9%] h-[85%] opacity-90"></span>
        <span class="streak top-[30%] right-[3%] h-[60%] w-[2px] opacity-60"></span>
        <span class="streak bottom-[-30%] left-[2%] h-[55%] w-[2px] opacity-70"></span>
        <span class="absolute -bottom-24 -left-24 size-64 rotate-45 bg-gradient-to-tr from-gold/25 to-transparent blur-sm"></span>
    @else
        <span class="glass-band -top-1/3 right-[22%] h-[180%] w-56"></span>
        <span class="streak-soft -top-1/4 right-[12%] h-[160%] w-28"></span>
        <span class="streak top-[5%] right-[16%] h-[110%] opacity-80"></span>
        <span class="streak top-[35%] right-[8%] h-[90%] w-[2px] opacity-50"></span>
    @endif
</div>

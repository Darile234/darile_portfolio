{{-- Placeholder for a section whose content has not been published yet. Expects $icon, $message. --}}
<div class="reveal flex flex-col items-start gap-5 rounded-2xl border border-dashed border-gold/30 bg-charcoal/40 p-7 sm:flex-row sm:items-center sm:p-8">
    <span class="flex size-12 shrink-0 items-center justify-center rounded-xl border border-gold/40 bg-gold/5 text-gold"><i data-lucide="{{ $icon }}" class="size-6"></i></span>
    <p class="flex-1 text-silver">{{ $message }}</p>
    <a href="{{ request()->routeIs('home') ? '#contact' : route('contact.create') }}" class="btn-outline btn-sm shrink-0">Get in touch <i data-lucide="arrow-right" class="size-4"></i></a>
</div>

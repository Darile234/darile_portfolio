
<footer class="relative border-t border-line bg-ink-soft">
    <div class="container-dw py-16">
        <div class="grid gap-12 md:grid-cols-[1.4fr_1fr_1fr]">
            <div class="space-y-5">
                <x-logo size="size-12" />
                <p class="max-w-sm font-display text-2xl italic text-gold-pale/90">{{ $site['motto'] ?? 'Dream big. Build better.' }}</p>
            </div>

            <div>
                <p class="mb-5 text-xs font-semibold uppercase tracking-[0.3em] text-gold">Navigate</p>
                <ul class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm text-silver">
                    @foreach ($navItems as $item)
                        <li><a href="{{ $item['href'] }}" class="transition hover:text-gold">{{ $item['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <p class="mb-5 text-xs font-semibold uppercase tracking-[0.3em] text-gold">Connect</p>
                @if (! empty($site['contact_email']))
                    <a href="mailto:{{ $site['contact_email'] }}" class="mb-5 flex items-center gap-3 text-sm text-silver transition hover:text-gold">
                        <i data-lucide="mail" class="size-4 text-gold"></i> {{ $site['contact_email'] }}
                    </a>
                @endif
                @include('site.partials.socials')
                @if ($socials->isEmpty() && empty($site['contact_email']))
                    <a href="{{ route('contact.create') }}" class="text-sm text-silver transition hover:text-gold">Send a message →</a>
                @endif
            </div>
        </div>

        <div class="gold-rule my-10"></div>

        <div class="flex flex-col items-center justify-between gap-4 text-xs tracking-wider text-silver/70 sm:flex-row">
            <p>&copy; {{ now()->year }} {{ $site['owner_name'] ?? 'Darile Wilson' }}. All rights reserved.</p>
            @if (! empty($site['footer_text']) && $site['footer_text'] !== ($site['motto'] ?? null))
                <p>{{ $site['footer_text'] }}</p>
            @endif
        </div>
    </div>
</footer>

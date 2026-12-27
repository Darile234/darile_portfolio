@php
    $details = array_filter([
        ['icon' => 'mail', 'label' => 'Email', 'value' => $site['contact_email'] ?? null, 'href' => ! empty($site['contact_email']) ? 'mailto:'.$site['contact_email'] : null],
        ['icon' => 'phone', 'label' => 'Phone', 'value' => $site['contact_phone'] ?? null, 'href' => ! empty($site['contact_phone']) ? 'tel:'.preg_replace('/[^\d+]/', '', $site['contact_phone']) : null],
        ['icon' => 'map-pin', 'label' => 'Location', 'value' => $site['contact_location'] ?? null, 'href' => null],
    ], fn ($d) => filled($d['value']));
@endphp

<div class="space-y-8">
    @if ($details)
        <ul class="space-y-6">
            @foreach ($details as $d)
                <li class="flex items-start gap-4">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-xl border border-gold/40 text-gold"><i data-lucide="{{ $d['icon'] }}" class="size-5"></i></span>
                    <span>
                        <span class="block text-xs font-semibold uppercase tracking-[0.25em] text-silver">{{ $d['label'] }}</span>
                        @if ($d['href'])
                            <a href="{{ $d['href'] }}" class="mt-1 block break-all text-lg text-white transition hover:text-gold">{{ $d['value'] }}</a>
                        @else
                            <span class="mt-1 block text-lg text-white">{{ $d['value'] }}</span>
                        @endif
                    </span>
                </li>
            @endforeach
        </ul>
    @endif

    @if ($socials->isNotEmpty())
        <div>
            <p class="mb-4 text-xs font-semibold uppercase tracking-[0.25em] text-silver">Find me online</p>
            @include('site.partials.socials')
        </div>
    @endif
</div>

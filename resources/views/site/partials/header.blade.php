<header data-site-header class="fixed inset-x-0 top-0 z-50 border-b border-gold/40 bg-ink/80 backdrop-blur-md transition-colors duration-500">
    <div class="container-dw flex h-[72px] items-center justify-between gap-4 xl:gap-6">
        <a href="{{ route('home') }}" class="shrink-0" aria-label="Darile Wilson — home">
            @if (! empty($site['logo']))
                <img src="{{ Storage::disk('public')->url($site['logo']) }}" alt="Darile Wilson" class="h-10 w-auto">
            @else
                <x-logo size="size-10" :tagline="false" />
            @endif
        </a>

        <nav class="hidden items-center gap-0.5 lg:flex xl:gap-1" aria-label="Main">
            @foreach ($navItems as $item)
                @php
                    $linkClass = 'rounded-full px-3 py-2 text-sm font-medium xl:px-4 text-white transition-colors duration-300 hover:text-gold data-active:bg-gold-fill data-active:text-on-gold data-active:hover:text-on-gold';
                @endphp
                @if (! empty($item['children']))
                    <div class="group relative" data-dropdown>
                        <div class="flex items-center">
                            <a href="{{ $item['href'] }}" data-nav-spy="{{ $item['spy'] }}" @if ($item['active']) data-active aria-current="page" @endif class="{{ $linkClass }} pr-1.5">{{ $item['label'] }}</a>
                            <button type="button" data-dropdown-toggle class="rounded-full p-1.5 text-white transition hover:text-gold" aria-expanded="false" aria-controls="nav-projects" aria-label="Show projects">
                                <i data-lucide="chevron-down" class="size-4 transition-transform group-data-open:rotate-180"></i>
                            </button>
                        </div>
                        <div id="nav-projects" data-dropdown-panel
                             class="invisible absolute top-full left-1/2 w-64 -translate-x-1/2 pt-3 opacity-0 transition duration-200 group-hover:visible group-hover:opacity-100 group-data-open:visible group-data-open:opacity-100">
                            <ul class="overflow-hidden rounded-2xl border border-line bg-charcoal p-2 shadow-2xl shadow-black/60">
                                @foreach ($item['children'] as $child)
                                    <li><a href="{{ $child['href'] }}" class="block truncate rounded-xl px-4 py-2.5 text-sm text-silver transition hover:bg-white/5 hover:text-white">{{ $child['label'] }}</a></li>
                                @endforeach
                                <li class="mt-1 border-t border-line pt-1">
                                    <a href="{{ $item['href'] }}" class="flex items-center justify-between rounded-xl px-4 py-2.5 text-sm font-semibold text-gold transition hover:bg-gold/10">All projects <i data-lucide="arrow-right" class="size-4"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                @else
                    <a href="{{ $item['href'] }}" data-nav-spy="{{ $item['spy'] }}" @if ($item['active']) data-active aria-current="page" @endif class="{{ $linkClass }}">{{ $item['label'] }}</a>
                @endif
            @endforeach
        </nav>

        <div class="flex items-center gap-2 sm:gap-3">
            <x-theme-toggle />
            <a href="{{ route('cv.download') }}" class="btn-outline btn-sm hidden sm:inline-flex"><i data-lucide="download" class="size-4 text-gold"></i> <span class="lg:max-xl:hidden">Download</span> CV</a>
            <button type="button" data-menu-toggle class="rounded-full p-2 text-white transition hover:text-gold lg:hidden" aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu">
                <i data-lucide="menu" class="size-6"></i>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div id="mobile-menu" data-menu hidden class="max-h-[calc(100svh-72px)] overflow-y-auto border-t border-line bg-ink lg:hidden">
        <nav class="container-dw flex flex-col py-6" aria-label="Mobile">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}" data-menu-link @if ($item['active']) aria-current="page" @endif
                   @class(['flex items-center justify-between border-b border-line/60 py-4 font-display text-2xl font-semibold transition hover:text-gold', 'text-gold' => $item['active'], 'text-white' => ! $item['active']])>
                    {{ $item['label'] }} <i data-lucide="arrow-up-right" class="size-4 text-gold"></i>
                </a>
            @endforeach
            <a href="{{ route('cv.download') }}" class="btn-gold mt-6"><i data-lucide="download" class="size-4"></i> Download CV</a>
        </nav>
    </div>
</header>

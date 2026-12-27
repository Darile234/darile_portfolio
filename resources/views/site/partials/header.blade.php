
<header data-site-header class="fixed inset-x-0 top-0 z-50 border-b border-transparent transition-all duration-500 ease-(--ease-elegant)">
    <div class="container-dw flex h-20 items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="shrink-0" aria-label="Darile Wilson — home">
            @if (! empty($site['logo']))
                <img src="{{ Storage::disk('public')->url($site['logo']) }}" alt="Darile Wilson" class="h-10 w-auto">
            @else
                <x-logo size="size-10" compact class="[&>span:last-child]:hidden sm:[&>span:last-child]:flex" />
            @endif
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Main">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}"
                   @class([
                       'relative px-3 py-2 text-[0.72rem] font-semibold uppercase tracking-[0.2em] transition-colors duration-300',
                       'text-gold' => $item['active'] ?? false,
                       'text-silver hover:text-white' => ! ($item['active'] ?? false),
                   ])
                   @if ($item['active'] ?? false) aria-current="page" @endif>{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-3">
            @if ($sections['cv'])
                <a href="{{ route('cv.download') }}" class="btn-outline btn-sm hidden sm:inline-flex"><i data-lucide="download" class="size-3.5"></i> CV</a>
            @endif
            <button type="button" data-menu-toggle class="p-2 text-silver transition hover:text-gold lg:hidden" aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu">
                <i data-lucide="menu" class="size-6"></i>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div id="mobile-menu" data-menu hidden class="border-t border-line bg-ink/98 backdrop-blur-lg lg:hidden">
        <nav class="container-dw flex flex-col py-6" aria-label="Mobile">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}" data-menu-link
                   class="flex items-center justify-between border-b border-line/60 py-4 font-display text-2xl text-white transition hover:text-gold">
                    {{ $item['label'] }} <i data-lucide="arrow-up-right" class="size-4 text-gold"></i>
                </a>
            @endforeach
            @if ($sections['cv'])
                <a href="{{ route('cv.download') }}" class="btn-gold mt-6"><i data-lucide="download" class="size-4"></i> Download CV</a>
            @endif
        </nav>
    </div>
</header>

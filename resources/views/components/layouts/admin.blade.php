@props(['title' => 'Dashboard', 'heading' => null])
<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => $title.' — Admin · Darile Wilson'])
    <meta name="robots" content="noindex, nofollow">
</head>
<body class="min-h-screen bg-ink">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:bg-gold-fill focus:px-4 focus:py-2 focus:text-on-gold">Skip to content</a>

    {{-- Mobile top bar --}}
    <header class="sticky top-0 z-30 flex items-center justify-between border-b border-line bg-ink/95 px-5 py-4 backdrop-blur lg:hidden">
        <a href="{{ route('admin.dashboard') }}"><x-logo :wordmark="false" size="size-9" /></a>
        <div class="flex items-center gap-2">
            <x-theme-toggle />
            <button type="button" data-sidebar-toggle class="p-2 text-silver hover:text-gold" aria-controls="admin-sidebar" aria-expanded="false" aria-label="Open menu">
                <i data-lucide="menu" class="size-6"></i>
            </button>
        </div>
    </header>

    <div data-sidebar-backdrop class="fixed inset-0 z-30 hidden bg-black/70 lg:hidden"></div>

    {{-- Sidebar --}}
    <aside id="admin-sidebar" data-sidebar
           class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-line bg-charcoal/95 backdrop-blur max-lg:transition-transform max-lg:duration-300 max-lg:ease-(--ease-elegant) lg:translate-x-0">
        <div class="flex items-center justify-between border-b border-line px-6 py-6">
            <a href="{{ route('admin.dashboard') }}"><x-logo size="size-10" compact /></a>
            <x-theme-toggle class="max-lg:hidden" />
            <button type="button" data-sidebar-close class="p-1 text-silver hover:text-gold lg:hidden" aria-label="Close menu">
                <i data-lucide="x" class="size-5"></i>
            </button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-6" aria-label="Admin">
            @foreach (config('admin.navigation') as $item)
                @if (Route::has($item['route']))
                    @php($active = request()->routeIs(...(array) ($item['active'] ?? $item['route'])))
                    <a href="{{ route($item['route']) }}"
                       @class([
                           'group flex items-center gap-3 border-l-2 px-4 py-3 text-sm font-medium transition',
                           'border-gold bg-gold/10 text-gold' => $active,
                           'border-transparent text-silver hover:border-gold/40 hover:bg-white/[0.03] hover:text-white' => ! $active,
                       ])
                       @if ($active) aria-current="page" @endif>
                        <i data-lucide="{{ $item['icon'] }}" class="size-[18px]"></i>
                        <span class="flex-1">{{ $item['label'] }}</span>
                        @if (($count = $adminBadges[$item['badge'] ?? ''] ?? 0) > 0)
                            <span class="min-w-6 bg-gold-fill px-1.5 py-0.5 text-center text-[0.65rem] font-bold text-on-gold">{{ $count }}</span>
                        @endif
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="border-t border-line p-4">
            <div class="mb-3 flex items-center gap-3 px-2">
                <span class="flex size-9 items-center justify-center border border-gold/40 font-display text-gold">{{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}</span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-silver">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ url('/') }}" target="_blank" rel="noopener" class="btn-ghost btn-sm justify-center whitespace-nowrap border border-line px-2 tracking-[0.1em]"><i data-lucide="external-link" class="size-3.5"></i> Site</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn-ghost btn-sm w-full justify-center whitespace-nowrap border border-line px-2 tracking-[0.1em]"><i data-lucide="log-out" class="size-3.5"></i> Sign out</button>
                </form>
            </div>
        </div>
    </aside>

    <div class="lg:pl-72">
        <main id="main" class="mx-auto max-w-7xl px-5 py-8 sm:px-8 lg:px-12 lg:py-12">
            @if ($heading)
                <div class="mb-8">{{ $heading }}</div>
            @endif

            @if (session('success'))
                <div class="mb-6 flex items-start gap-3 border border-success/30 bg-success/5 px-4 py-3 text-sm text-success" role="status">
                    <i data-lucide="check-circle-2" class="mt-0.5 size-4 shrink-0"></i> {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 flex items-start gap-3 border border-danger/30 bg-danger/5 px-4 py-3 text-sm text-danger" role="alert">
                    <i data-lucide="alert-circle" class="mt-0.5 size-4 shrink-0"></i> {{ session('error') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>

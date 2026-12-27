{{-- Standalone error layout: no database access, so it renders even when the app is failing. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => trim($__env->yieldContent('code')).' — '.trim($__env->yieldContent('title')).' · Darile Wilson'])
    <meta name="robots" content="noindex">
</head>
<body class="min-h-screen">
    <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-6 py-16 text-center">
        <div aria-hidden="true" class="pointer-events-none absolute top-1/3 left-1/2 h-[460px] w-[460px] -translate-x-1/2 rounded-full bg-gold/10 blur-[130px]"></div>
        <div class="relative max-w-xl animate-fade-up">
            <a href="{{ url('/') }}" class="inline-block" aria-label="Darile Wilson — home"><x-logo :wordmark="false" size="size-14" /></a>
            <p class="mt-10 font-display text-[7rem] leading-none font-semibold text-gold-gradient sm:text-[9rem]">@yield('code')</p>
            <h1 class="mt-2 text-4xl text-white sm:text-5xl">@yield('title')</h1>
            <p class="mx-auto mt-5 max-w-md text-lg leading-relaxed text-silver">@yield('message')</p>
            <div class="mt-10 flex flex-col justify-center gap-4 sm:flex-row">
                @hasSection('action')
                    @yield('action')
                @else
                    <a href="{{ url('/') }}" class="btn-gold"><i data-lucide="arrow-left" class="size-4"></i> Back to home</a>
                @endif
            </div>
            <p class="mt-16 text-[0.65rem] font-semibold uppercase tracking-[0.45em] text-gold/70">Dream big. Build better.</p>
        </div>
    </main>
</body>
</html>

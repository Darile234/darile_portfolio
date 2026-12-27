<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'Sign in — Admin · Darile Wilson'])
    <meta name="robots" content="noindex, nofollow">
</head>
<body class="min-h-screen">
    <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-5 py-16">
        {{-- Subtle gold glow --}}
        <div aria-hidden="true" class="pointer-events-none absolute -top-40 left-1/2 h-[480px] w-[480px] -translate-x-1/2 rounded-full bg-gold/10 blur-[120px]"></div>

        <div class="relative w-full max-w-md animate-fade-up">
            <div class="mb-10 flex flex-col items-center text-center">
                <x-logo :wordmark="false" size="size-16" />
                <p class="eyebrow mt-8">Administration</p>
                <h1 class="mt-3 text-4xl text-white">Welcome back</h1>
                <p class="mt-2 text-sm text-silver">Sign in to manage your portfolio.</p>
            </div>

            <div class="card border-gold/20 p-8 sm:p-10">
                @if (session('status'))
                    <div class="mb-6 flex items-start gap-3 border border-success/30 bg-success/5 px-4 py-3 text-sm text-success" role="status">
                        <i data-lucide="check-circle-2" class="mt-0.5 size-4 shrink-0"></i> {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-6" novalidate>
                    @csrf

                    <div>
                        <label for="email" class="field-label">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               class="field @error('email') border-danger @enderror"
                               @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email')
                            <p id="email-error" class="field-error flex items-center gap-2"><i data-lucide="alert-circle" class="size-4"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="field-label">Password</label>
                        <div class="relative">
                            <input id="password" name="password" type="password" required autocomplete="current-password"
                                   class="field pr-12 @error('password') border-danger @enderror"
                                   @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                            <button type="button" data-toggle-password="password" class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-silver transition hover:text-gold" aria-label="Show password">
                                <i data-lucide="eye" class="size-4"></i>
                            </button>
                        </div>
                        @error('password')
                            <p id="password-error" class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex cursor-pointer items-center gap-3 text-sm text-silver">
                        <input type="checkbox" name="remember" value="1" class="size-4 accent-[#D4AF37]" @checked(old('remember'))>
                        Keep me signed in on this device
                    </label>

                    <button type="submit" class="btn-gold w-full">
                        <i data-lucide="lock" class="size-4"></i> Sign in
                    </button>
                </form>
            </div>

            <p class="mt-8 text-center text-xs tracking-[0.2em] text-silver/60 uppercase">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 transition hover:text-gold"><i data-lucide="arrow-left" class="size-3.5"></i> Back to website</a>
            </p>
        </div>
    </main>
</body>
</html>

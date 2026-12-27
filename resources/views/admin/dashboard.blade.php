<x-layouts.admin title="Dashboard">
    <x-slot:heading>
        <p class="eyebrow">Overview</p>
        <h1 class="mt-3 text-4xl text-white sm:text-5xl">Welcome, {{ Str::before(auth()->user()->name, ' ') }}</h1>
        <p class="mt-2 text-silver">Signed in{{ auth()->user()->last_login_at ? ' · last sign-in '.auth()->user()->last_login_at->diffForHumans() : '' }}.</p>
    </x-slot:heading>

    <div class="card p-8">
        <p class="text-silver">The dashboard statistics and management modules are built in Phase 5.</p>
    </div>
</x-layouts.admin>

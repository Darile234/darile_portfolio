<x-layouts.admin title="Dashboard">
    <x-admin.page-header :title="'Welcome, '.Str::before(auth()->user()->name, ' ')" eyebrow="Overview"
                         :description="now()->format('l j F Y')">
        <x-slot:actions>
            <a href="{{ route('admin.projects.create') }}" class="btn-gold btn-sm"><i data-lucide="plus" class="size-4"></i> New project</a>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn-outline btn-sm"><i data-lucide="external-link" class="size-4"></i> View website</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($stats as $stat)
            <a href="{{ route($stat['route'], $stat['query'] ?? []) }}" class="card card-hover group flex items-center gap-5 p-6">
                <span @class(['flex size-12 shrink-0 items-center justify-center border', 'border-gold bg-gold/10 text-gold' => ($stat['highlight'] ?? false) && $stat['value'] > 0, 'border-line text-gold' => ! (($stat['highlight'] ?? false) && $stat['value'] > 0)])>
                    <i data-lucide="{{ $stat['icon'] }}" class="size-5"></i>
                </span>
                <div>
                    <p class="font-sans text-3xl leading-none font-semibold tabular-nums text-white">{{ $stat['value'] }}</p>
                    <p class="mt-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-silver">{{ $stat['label'] }}@isset($stat['note'])<span class="normal-case tracking-normal text-silver/60"> · {{ $stat['note'] }}</span>@endisset</p>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-8 grid gap-8 xl:grid-cols-[1fr_380px]">
        <div class="min-w-0 space-y-8">
            <section class="card">
                <header class="flex items-center justify-between border-b border-line px-6 py-4">
                    <h2 class="text-2xl text-white">Recent messages</h2>
                    <a href="{{ route('admin.messages.index') }}" class="text-xs font-semibold uppercase tracking-[0.18em] text-gold hover:text-gold-pale">All messages</a>
                </header>
                @forelse ($messages as $message)
                    <a href="{{ route('admin.messages.show', $message) }}" class="flex items-center gap-4 border-b border-line px-6 py-4 transition last:border-0 hover:bg-white/[0.02]">
                        <span @class(['size-2 shrink-0 rounded-full', 'bg-gold' => ! $message->isRead(), 'bg-line' => $message->isRead()])></span>
                        <div class="min-w-0 flex-1">
                            <p @class(['truncate text-sm', 'font-semibold text-white' => ! $message->isRead(), 'text-silver' => $message->isRead()])>{{ $message->name }} — {{ $message->subject }}</p>
                            <p class="truncate text-xs text-silver/70">{{ Str::limit($message->message, 90) }}</p>
                        </div>
                        <time class="shrink-0 text-xs text-silver/70">{{ $message->created_at->diffForHumans(short: true) }}</time>
                    </a>
                @empty
                    <p class="px-6 py-8 text-sm text-silver">No messages yet.</p>
                @endforelse
            </section>

            <section class="card">
                <header class="flex items-center justify-between border-b border-line px-6 py-4">
                    <h2 class="text-2xl text-white">Recent activity</h2>
                    <a href="{{ route('admin.activity.index') }}" class="text-xs font-semibold uppercase tracking-[0.18em] text-gold hover:text-gold-pale">Full log</a>
                </header>
                <div class="divide-y divide-line">
                    @forelse ($activities as $activity)
                        @include('admin.partials.activity-row')
                    @empty
                        <p class="px-6 py-8 text-sm text-silver">No activity yet.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <aside>
            @php($done = collect($checklist)->where('done', true)->count())
            <section class="card p-6">
                <h2 class="text-2xl text-white">Launch checklist</h2>
                <p class="mt-1 text-sm text-silver">{{ $done }} of {{ count($checklist) }} complete</p>
                <div class="mt-4 h-1 bg-line"><div class="h-1 bg-gold transition-all" style="width: {{ round($done / count($checklist) * 100) }}%"></div></div>
                <ul class="mt-6 space-y-1">
                    @foreach ($checklist as $item)
                        <li>
                            <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-2 py-2 text-sm transition hover:bg-white/[0.03]">
                                <span @class(['flex size-5 shrink-0 items-center justify-center border', 'border-success bg-success/10 text-success' => $item['done'], 'border-line text-transparent' => ! $item['done']])><i data-lucide="check" class="size-3"></i></span>
                                <span @class(['text-silver line-through decoration-silver/40' => $item['done'], 'text-white' => ! $item['done']])>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        </aside>
    </div>
</x-layouts.admin>

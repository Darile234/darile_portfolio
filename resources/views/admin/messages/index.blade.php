<x-layouts.admin title="Messages">
    <x-admin.page-header title="Messages" eyebrow="Inbox" :description="$counts['unread'].' unread of '.$counts['all'].' total.'" />

    <form method="GET" class="mb-6 flex flex-col gap-3 sm:flex-row" role="search">
        <label for="q" class="sr-only">Search messages</label>
        <div class="relative flex-1">
            <i data-lucide="search" class="pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-silver"></i>
            <input id="q" name="q" value="{{ $search }}" maxlength="100" placeholder="Search name, email, subject or message" class="field pl-11">
        </div>
        <label for="filter" class="sr-only">Filter</label>
        <select id="filter" name="filter" class="field sm:w-44" onchange="this.form.submit()">
            <option value="" @selected(! $filter)>All messages</option>
            <option value="unread" @selected($filter === 'unread')>Unread</option>
            <option value="read" @selected($filter === 'read')>Read</option>
        </select>
        <button class="btn-outline"><i data-lucide="filter" class="size-4"></i> Apply</button>
    </form>

    @if ($messages->isEmpty())
        <x-admin.empty-state icon="inbox" title="No messages" :text="$search || $filter ? 'Nothing matches this search.' : 'Messages sent through your contact form will appear here.'" />
    @else
        <div class="card divide-y divide-line">
            @foreach ($messages as $message)
                <a href="{{ route('admin.messages.show', $message) }}" @class(['flex gap-4 p-5 transition hover:bg-white/[0.02]', 'bg-gold/[0.03]' => ! $message->isRead()])>
                    <span @class(['mt-2 size-2 shrink-0 rounded-full', 'bg-gold' => ! $message->isRead(), 'bg-transparent' => $message->isRead()])><span class="sr-only">{{ $message->isRead() ? 'Read' : 'Unread' }}</span></span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-baseline justify-between gap-x-4">
                            <p @class(['truncate', 'font-semibold text-white' => ! $message->isRead(), 'text-silver' => $message->isRead()])>{{ $message->name }} <span class="text-sm font-normal text-silver/70">&lt;{{ $message->email }}&gt;</span></p>
                            <time class="text-xs text-silver/70" datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->diffForHumans() }}</time>
                        </div>
                        <p @class(['truncate text-sm', 'text-white' => ! $message->isRead(), 'text-silver' => $message->isRead()])>{{ $message->subject }}</p>
                        <p class="truncate text-sm text-silver/70">{{ Str::limit($message->message, 140) }}</p>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-8">{{ $messages->links() }}</div>
    @endif
</x-layouts.admin>

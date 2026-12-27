@php
    // Reply prepared in advance: works with Gmail in the browser, or with the computer's email app.
    $replySubject = Str::startsWith(Str::lower((string) $message->subject), 're:') ? $message->subject : 'Re: '.$message->subject;
    // Sign-off uses the name and title from Settings, so it stays in step with the website.
    $signature = "Best regards,\n".implode("\n", array_filter([
        \App\Models\Setting::get('owner_name', 'Darile Wilson'),
        \App\Models\Setting::get('professional_title'),
    ]));
    $replyBody = 'Hi '.$message->name.",\n\n\n\n".$signature."\n\n---\nOn ".$message->created_at->format('j M Y, H:i').', '.$message->name." wrote:\n> "
        .str_replace("\n", "\n> ", Str::limit(str_replace("\r", '', (string) $message->message), 1200));
    $gmailUrl = 'https://mail.google.com/mail/?'.http_build_query(['view' => 'cm', 'fs' => 1, 'to' => $message->email, 'su' => $replySubject, 'body' => $replyBody], '', '&', PHP_QUERY_RFC3986);
    $mailtoUrl = 'mailto:'.str_replace('%40', '@', rawurlencode($message->email)).'?'.http_build_query(['subject' => $replySubject, 'body' => $replyBody], '', '&', PHP_QUERY_RFC3986);
@endphp
<x-layouts.admin title="Message">
    <x-admin.page-header :title="$message->subject" eyebrow="Message" :back="route('admin.messages.index')">
        <x-slot:actions>
            <a href="{{ $gmailUrl }}" target="_blank" rel="noopener noreferrer" class="btn-gold btn-sm"><i data-lucide="send" class="size-4"></i> Reply in Gmail</a>
            <a href="{{ $mailtoUrl }}" class="btn-outline btn-sm" title="Opens the email app set up on this computer"><i data-lucide="mail" class="size-4"></i> Email app</a>
            <form method="POST" action="{{ route('admin.messages.update', $message) }}">
                @csrf @method('PATCH')
                <input type="hidden" name="read" value="0">
                <button class="btn-outline btn-sm"><i data-lucide="mail" class="size-4"></i> Mark unread</button>
            </form>
            <x-admin.delete-button :action="route('admin.messages.destroy', $message)" confirm="Delete this message from {{ $message->name }}?" />
        </x-slot:actions>
    </x-admin.page-header>

    <div class="grid gap-8 lg:grid-cols-[1fr_300px]">
        <article class="card p-6 sm:p-8">
            {{-- Visitor text is always escaped and shown as plain text. --}}
            <div class="whitespace-pre-line break-words leading-relaxed text-white/90">{{ $message->message }}</div>
        </article>
        <dl class="card divide-y divide-line self-start">
            @foreach (['From' => $message->name, 'Email' => $message->email, 'Received' => $message->created_at->format('j M Y, H:i'), 'Read' => $message->read_at?->format('j M Y, H:i'), 'IP address' => $message->ip_address] as $label => $value)
                @if ($value)
                    <div class="px-5 py-3">
                        <dt class="text-[0.68rem] font-semibold uppercase tracking-[0.22em] text-gold">{{ $label }}</dt>
                        <dd class="mt-1 flex items-start justify-between gap-3 text-sm text-white">
                            <span class="break-all">{{ $value }}</span>
                            @if ($label === 'Email')
                                <button type="button" data-copy="{{ $value }}" class="inline-flex shrink-0 items-center gap-1 text-xs font-semibold text-gold transition hover:text-gold-pale" aria-label="Copy email address">
                                    <i data-lucide="copy" class="size-3.5"></i> <span data-copy-label>Copy</span>
                                </button>
                            @endif
                        </dd>
                    </div>
                @endif
            @endforeach
        </dl>
    </div>
</x-layouts.admin>

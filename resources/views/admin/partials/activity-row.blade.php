@php($icon = match ($activity->action) {
    'created' => 'plus', 'updated' => 'pencil', 'deleted' => 'trash-2', 'uploaded' => 'upload',
    'published' => 'eye', 'featured' => 'star', 'login' => 'log-in', 'logout' => 'log-out', 'security' => 'shield',
    default => 'activity',
})
<div class="flex items-start gap-4 px-5 py-4">
    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center border border-line text-gold"><i data-lucide="{{ $icon }}" class="size-3.5"></i></span>
    <div class="min-w-0 flex-1">
        <p class="text-sm text-white">{{ $activity->description }}</p>
        <p class="mt-0.5 text-xs text-silver/80">
            {{ $activity->user?->name ?? 'System' }} ·
            <time datetime="{{ $activity->created_at->toIso8601String() }}" title="{{ $activity->created_at->format('j M Y, H:i') }}">{{ $activity->created_at->diffForHumans() }}</time>
            @if ($activity->ip_address) · {{ $activity->ip_address }}@endif
        </p>
    </div>
</div>

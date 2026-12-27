@props(['action', 'confirm' => 'Delete this item? This cannot be undone.', 'label' => 'Delete', 'icon' => true, 'compact' => false])
<form method="POST" action="{{ $action }}" data-confirm="{{ $confirm }}" class="inline">
    @csrf
    @method('DELETE')
    <button type="submit" {{ $attributes->class([$compact ? 'p-2 text-silver transition hover:text-danger' : 'btn-danger btn-sm']) }} @if ($compact) aria-label="{{ $label }}" title="{{ $label }}" @endif>
        @if ($icon)<i data-lucide="trash-2" class="size-4"></i>@endif
        @unless ($compact) {{ $label }} @endunless
    </button>
</form>

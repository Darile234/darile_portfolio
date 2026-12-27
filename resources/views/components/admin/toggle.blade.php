@props(['name', 'label', 'checked' => false, 'help' => null])
@php($id = $attributes->get('id', 'f-'.$name))
<div class="flex items-start gap-4">
    <input type="hidden" name="{{ $name }}" value="0">
    <input id="{{ $id }}" type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked)) class="peer sr-only">
    <label for="{{ $id }}" class="relative mt-0.5 inline-flex h-6 w-11 shrink-0 cursor-pointer items-center border border-line bg-ink-soft transition peer-checked:border-gold peer-checked:bg-gold/20 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-gold after:absolute after:left-1 after:size-3.5 after:bg-silver after:transition-all peer-checked:after:left-6 peer-checked:after:bg-gold">
        <span class="sr-only">{{ $label }}</span>
    </label>
    <label for="{{ $id }}" class="cursor-pointer">
        <span class="block text-sm font-semibold text-white">{{ $label }}</span>
        @if ($help)<span class="mt-0.5 block text-xs text-silver">{{ $help }}</span>@endif
    </label>
</div>

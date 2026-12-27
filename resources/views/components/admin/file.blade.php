@props(['name', 'label', 'accept' => 'image/jpeg,image/png,image/webp', 'help' => null, 'current' => null, 'multiple' => false, 'removable' => null])
@php
    $id = $attributes->get('id', 'f-'.str_replace(['[', ']'], '', $name));
    $key = str_replace('[]', '', $name);
    $error = $errors->first($key) ?: $errors->first($key.'.*');
@endphp
<div>
    <p class="field-label">{{ $label }}</p>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
        @if ($current)
            <img src="{{ $current }}" alt="Current {{ strtolower($label) }}" class="h-24 w-auto max-w-[180px] border border-line bg-ink-soft object-contain">
        @endif
        <div class="flex-1">
            <label for="{{ $id }}" @class(['flex cursor-pointer items-center gap-3 border border-dashed px-4 py-4 text-sm transition hover:border-gold/60 hover:text-white', 'border-danger text-danger' => $error, 'border-line text-silver' => ! $error])>
                <i data-lucide="upload" class="size-5 text-gold"></i>
                <span data-file-label>{{ $multiple ? 'Choose files…' : 'Choose a file…' }}</span>
            </label>
            <input id="{{ $id }}" name="{{ $name }}" type="file" accept="{{ $accept }}" @if ($multiple) multiple @endif class="sr-only" data-file-input
                   @if ($help || $error) aria-describedby="{{ $id }}-desc" @endif>
            @if ($error)
                <p id="{{ $id }}-desc" class="field-error">{{ $error }}</p>
            @elseif ($help)
                <p id="{{ $id }}-desc" class="mt-2 text-xs text-silver/80">{{ $help }}</p>
            @endif
            @if ($current && $removable)
                <label class="mt-3 inline-flex cursor-pointer items-center gap-2 text-xs text-silver">
                    <input type="checkbox" name="{{ $removable }}" value="1" class="size-4 accent-[#D4AF37]"> Remove current file
                </label>
            @endif
        </div>
    </div>
</div>

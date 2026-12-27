@props(['name', 'label', 'type' => 'text', 'value' => null, 'help' => null, 'required' => false])
@php
    $id = $attributes->get('id', 'f-'.str_replace(['[', ']', '.'], '-', $name));
    $key = str_replace(['[', ']'], ['.', ''], $name);
@endphp
<div>
    <label for="{{ $id }}" class="field-label">{{ $label }} @if ($required)<span class="text-gold" aria-hidden="true">*</span>@endif</label>
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($key, $value) }}" @required($required)
           {{ $attributes->except('id')->class(['field', 'border-danger' => $errors->has($key)]) }}
           @if ($errors->has($key)) aria-invalid="true" @endif
           @if ($help || $errors->has($key)) aria-describedby="{{ $id }}-desc" @endif>
    @if ($errors->has($key))
        <p id="{{ $id }}-desc" class="field-error">{{ $errors->first($key) }}</p>
    @elseif ($help)
        <p id="{{ $id }}-desc" class="mt-2 text-xs text-silver/80">{{ $help }}</p>
    @endif
</div>

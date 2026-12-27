@props(['name', 'label', 'value' => null, 'help' => null, 'required' => false, 'rows' => 4])
@php
    $id = $attributes->get('id', 'f-'.str_replace(['[', ']', '.'], '-', $name));
    $key = str_replace(['[', ']'], ['.', ''], $name);
@endphp
<div>
    <label for="{{ $id }}" class="field-label">{{ $label }} @if ($required)<span class="text-gold" aria-hidden="true">*</span>@endif</label>
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" @required($required)
              {{ $attributes->except('id')->class(['field resize-y leading-relaxed', 'border-danger' => $errors->has($key)]) }}
              @if ($errors->has($key)) aria-invalid="true" @endif
              @if ($help || $errors->has($key)) aria-describedby="{{ $id }}-desc" @endif>{{ old($key, $value) }}</textarea>
    @if ($errors->has($key))
        <p id="{{ $id }}-desc" class="field-error">{{ $errors->first($key) }}</p>
    @elseif ($help)
        <p id="{{ $id }}-desc" class="mt-2 text-xs text-silver/80">{{ $help }}</p>
    @endif
</div>

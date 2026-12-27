@props(['name', 'label', 'options' => [], 'value' => null, 'placeholder' => null, 'help' => null, 'required' => false])
@php
    $id = $attributes->get('id', 'f-'.str_replace(['[', ']', '.'], '-', $name));
    $selected = (string) old($name, $value instanceof \BackedEnum ? $value->value : $value);
@endphp
<div>
    <label for="{{ $id }}" class="field-label">{{ $label }} @if ($required)<span class="text-gold" aria-hidden="true">*</span>@endif</label>
    <select id="{{ $id }}" name="{{ $name }}" @required($required)
            {{ $attributes->except('id')->class(['field appearance-none bg-[url("data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%23D4AF37%27 stroke-width=%272%27%3E%3Cpath d=%27m6 9 6 6 6-6%27/%3E%3C/svg%3E")] bg-[length:16px] bg-[right_1rem_center] bg-no-repeat pr-10', 'border-danger' => $errors->has($name)]) }}
            @if ($errors->has($name)) aria-invalid="true" aria-describedby="{{ $id }}-desc" @elseif ($help) aria-describedby="{{ $id }}-desc" @endif>
        @if ($placeholder !== null)<option value="">{{ $placeholder }}</option>@endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected($selected === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @if ($errors->has($name))
        <p id="{{ $id }}-desc" class="field-error">{{ $errors->first($name) }}</p>
    @elseif ($help)
        <p id="{{ $id }}-desc" class="mt-2 text-xs text-silver/80">{{ $help }}</p>
    @endif
</div>

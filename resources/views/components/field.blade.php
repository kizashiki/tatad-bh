@props(['label', 'name', 'type' => 'text', 'value' => null, 'hint' => null, 'options' => null, 'placeholder' => null, 'required' => true])
@php
    $id = 'f_'.str_replace(['[', ']', '.'], '_', $name);
    $current = old($name, $value);
    $invalid = $errors->has($name);
@endphp
<label {{ $attributes->only('class')->merge(['class' => 'block']) }} for="{{ $id }}">
    <span class="label">{{ $label }}@unless($required)<span class="font-medium text-[#9aa29d]"> (optional)</span>@endunless</span>
    @if ($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" @class(['input mt-2', 'is-invalid' => $invalid]) @required($required) {{ $attributes->except('class') }}>
            <option value="">{{ $placeholder ?? 'Select one' }}</option>
            @foreach ($options as $optValue => $optLabel)
                @php $optValue = is_int($optValue) && array_is_list($options) ? $optLabel : $optValue; @endphp
                <option value="{{ $optValue }}" @selected((string) $current === (string) $optValue)>{{ $optLabel }}</option>
            @endforeach
        </select>
    @elseif ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" placeholder="{{ $placeholder }}" @class(['input mt-2', 'is-invalid' => $invalid]) @required($required) {{ $attributes->except('class') }}>{{ $current }}</textarea>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : $current }}" placeholder="{{ $placeholder }}" @class(['input mt-2', 'is-invalid' => $invalid]) @required($required) {{ $attributes->except('class') }}>
    @endif
    @if ($invalid)
        <p class="error-text">{{ $errors->first($name) }}</p>
    @elseif ($hint)
        <p class="hint">{{ $hint }}</p>
    @endif
</label>

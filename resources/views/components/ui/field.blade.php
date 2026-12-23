@props (['name', 'label', 'id' => null, 'hint' => null])

@php
    $fieldId = $id ?? str_replace(['.', '[', ']'], '-', $name);
@endphp

<div class="ui-field">
    <label for="{{ $fieldId }}">{{ $label }}</label>
    {{ $slot }}
    @if ($hint)
        <p class="ui-subtle text-sm" id="{{ $fieldId }}-hint">{{ $hint }}</p>
    @endif
    @error ($name)
        <x-ui.error id="{{ $fieldId }}-error">{{ $message }}</x-ui.error>
    @enderror
</div>

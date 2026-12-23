@props (['text'])

@php
    $tooltipId = 'tooltip-'.\Illuminate\Support\Str::uuid();
@endphp

<span
    {{ $attributes->class(['ui-tooltip']) }}
    tabindex="0"
    title="{{ $text }}"
    aria-describedby="{{ $tooltipId }}"
>
    {{ $slot }}
    <span class="sr-only" id="{{ $tooltipId }}">{{ $text }}</span>
</span>

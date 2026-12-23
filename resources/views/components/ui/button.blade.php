@props (['type' => 'button', 'variant' => 'primary', 'size' => 'md'])

<button
    type="{{ $type }}"
    {{ $attributes->class(['ui-button', 'ui-button--'.$variant, 'ui-button--'.$size]) }}
>
    {{ $slot }}
</button>

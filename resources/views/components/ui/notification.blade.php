@props (['type' => 'info'])

<div
    {{ $attributes->class(['ui-notice', 'ui-notice--'.$type]) }}
    role="{{ $type === 'error' ? 'alert' : 'status' }}"
    aria-live="{{ $type === 'error' ? 'assertive' : 'polite' }}"
>
    {{ $slot }}
</div>

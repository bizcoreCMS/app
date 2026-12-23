@props (['label' => 'Loading'])

<div {{ $attributes->class(['ui-loading']) }} role="status" aria-live="polite">
    <span class="ui-loading__spinner" aria-hidden="true"></span>
    <span>{{ $label }}</span>
</div>

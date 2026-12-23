@props (['label' => 'Content sections'])

<div {{ $attributes->class(['ui-tabs']) }} data-tabs>
    <div class="ui-tablist" role="tablist" aria-label="{{ $label }}">
        {{ $tabs }}
    </div>
    <div class="ui-tab-panels">{{ $slot }}</div>
</div>

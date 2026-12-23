<details {{ $attributes->class(['ui-dropdown']) }}>
    <summary class="ui-dropdown__trigger">{{ $trigger }}</summary>
    <div class="ui-dropdown__menu">{{ $slot }}</div>
</details>

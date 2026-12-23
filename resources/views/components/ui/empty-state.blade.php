@props (['title', 'description'])

<section {{ $attributes->class(['ui-empty']) }}>
    <h3 class="text-lg font-semibold">{{ $title }}</h3>
    <p class="ui-muted mt-2">{{ $description }}</p>
    {{ $slot }}
</section>

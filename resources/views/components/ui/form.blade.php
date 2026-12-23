@props (['method' => 'POST', 'action' => null])

@php
    $httpMethod = strtoupper($method);

    if (! in_array($httpMethod, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
        throw new \InvalidArgumentException('Unsupported form method.');
    }
@endphp

<form
    method="{{ in_array($httpMethod, ['GET', 'POST'], true) ? $httpMethod : 'POST' }}"
    action="{{ $action }}"
    {{ $attributes->class(['ui-form']) }}
>
    @if ($httpMethod !== 'GET')
        @csrf
    @endif
    @if (! in_array($httpMethod, ['GET', 'POST'], true))
        @method ($httpMethod)
    @endif
    {{ $slot }}
</form>

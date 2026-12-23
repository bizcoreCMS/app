@props (['caption'])

<div class="ui-table-wrap">
    <table {{ $attributes->class(['ui-table']) }}>
        <caption class="sr-only">
            {{ $caption }}
        </caption>
        @isset ($head)
            <thead>
                <tr>
                    {{ $head }}
                </tr>
            </thead>
        @endisset
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>

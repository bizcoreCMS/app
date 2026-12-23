@extends ('layouts.app')

@section ('title', 'Public content | BIZCORE Admin')

@section ('content')
    <main class="mx-auto max-w-7xl px-6 py-12">
        <header class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-300">BIZCORE Admin</p>
                <h1 class="mt-3 text-3xl font-bold">Public content</h1>
                <p class="ui-muted mt-2 max-w-3xl">Edit draft copy, preview it privately, then publish. Published content stays live until a new draft is published.</p>
            </div>
            <a class="ui-button ui-button--secondary" href="{{ route('admin.dashboard') }}">Admin dashboard</a>
        </header>

        <x-ui.card class="mt-8 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="ui-table">
                    <caption class="sr-only">Managed public pages</caption>
                    <thead>
                        <tr>
                            <th scope="col">Page</th>
                            <th scope="col">Publication</th>
                            <th scope="col">Draft status</th>
                            <th scope="col">Legal review</th>
                            <th scope="col"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pages as $page)
                            <tr>
                                <th class="text-left" scope="row">
                                    <span class="block font-semibold">{{ $page->draft_title }}</span>
                                    <span class="ui-subtle text-xs">/{{ $page->slug }}</span>
                                </th>
                                <td>
                                    @if ($page->published_at)
                                        <x-ui.badge tone="success">Published</x-ui.badge>
                                    @else
                                        <x-ui.badge tone="warning">Draft only</x-ui.badge>
                                    @endif
                                </td>
                                <td>
                                    @if ($page->has_unpublished_changes)
                                        <x-ui.badge tone="accent">Changes not published</x-ui.badge>
                                    @else
                                        <span class="ui-muted">Up to date</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($page->is_legal)
                                        @if ($page->legal_reviewed_at)
                                            <x-ui.badge tone="success">Owner reviewed</x-ui.badge>
                                        @else
                                            <x-ui.badge tone="warning">Review required</x-ui.badge>
                                        @endif
                                    @else
                                        <span class="ui-muted">Not required</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    @can ('admin.content.manage')
                                        <a class="ui-button ui-button--secondary ui-button--sm" href="{{ route('admin.content.edit', $page) }}">Edit</a>
                                    @else
                                        <span class="ui-muted text-sm">Read only</span>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    </main>
@endsection

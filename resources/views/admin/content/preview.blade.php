@extends ('layouts.app')

@section ('title', $metaTitle)

@section ('content')
    <main class="mx-auto max-w-4xl px-6 py-12">
        <x-ui.notification type="warning">
            Private preview of an unpublished draft. This page is not indexed and is not public.
        </x-ui.notification>
        <p class="mt-8 text-sm font-semibold uppercase tracking-[0.2em] text-cyan-300">BIZCORE Draft Preview</p>
        <h1 class="mt-3 text-4xl font-bold">{{ $page->draft_title }}</h1>
        @foreach (preg_split('/\n{2,}/', trim($page->draft_content)) ?: [] as $paragraph)
            <p class="ui-muted mt-6 text-lg leading-8 whitespace-pre-line">{{ $paragraph }}</p>
        @endforeach
        <a class="ui-button ui-button--secondary mt-8" href="{{ route('admin.content.edit', $page) }}">Return to editor</a>
    </main>
@endsection

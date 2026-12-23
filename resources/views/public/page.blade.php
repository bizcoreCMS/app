@extends ('layouts.public')

@section ('title', $metaTitle)

@section ('pageContent')
    <article class="mx-auto max-w-4xl py-8">
        <x-ui.badge tone="accent">BIZCORE</x-ui.badge>
        <h1 class="mt-5 text-4xl font-bold tracking-tight sm:text-5xl">{{ $page->published_title }}</h1>

        @if ($page->slug === 'blog')
            <x-ui.empty-state
                class="mt-8"
                title="No articles published"
                description="There are no BIZCORE blog posts to show yet."
            />
        @else
            @foreach (preg_split('/\n{2,}/', trim($page->published_content)) ?: [] as $paragraph)
                <p class="ui-muted mt-6 text-lg leading-8 whitespace-pre-line">{{ $paragraph }}</p>
            @endforeach
        @endif

        @if ($page->slug === 'features' || $page->slug === 'applications')
            <a class="ui-button ui-button--secondary mt-8" href="{{ route('public.plans') }}">View membership plans</a>
        @endif
    </article>
@endsection

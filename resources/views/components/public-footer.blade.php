<footer class="border-t border-slate-700 bg-slate-900">
    <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-8 text-sm sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <p class="ui-muted">BIZCORE — Everything You Need. One Hub.</p>
        <nav class="flex flex-wrap gap-x-5 gap-y-2" aria-label="Legal pages">
            @foreach ($publishedPublicPages->where('is_legal', true) as $page)
                <a class="ui-muted hover:text-inherit" href="{{ $page->publicUrl() }}">{{ $page->navigation_label }}</a>
            @endforeach
        </nav>
    </div>
</footer>

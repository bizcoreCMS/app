<header class="border-b border-slate-700 bg-slate-900">
    <x-ui.navigation aria-label="Main">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 pb-4 pt-20 sm:px-6 lg:px-8">
            <a class="inline-flex shrink-0 items-center gap-3 font-bold text-inherit no-underline" href="{{ route('public.home') }}">
                <x-ui.app-icon icon="bi bi-grid-1x2-fill" tone="indigo" />
                <span class="text-xl">BIZCORE</span>
            </a>

            <nav class="hidden items-center gap-4 text-sm font-semibold xl:flex" aria-label="Public pages">
                @foreach ($publishedPublicPages->where('published_show_in_navigation', true) as $page)
                    <a class="ui-muted hover:text-inherit" href="{{ $page->publicUrl() }}">{{ $page->published_navigation_label }}</a>
                @endforeach
            </nav>

            <div class="hidden items-center gap-3 sm:flex">
                @auth ('web')
                    <span class="ui-muted max-w-40 truncate text-sm">{{ auth('web')->user()->name }}</span>
                    <form method="POST" action="{{ route('public.logout') }}">
                        @csrf
                        <x-ui.button size="sm" variant="secondary" type="submit">Sign out</x-ui.button>
                    </form>
                @else
                    <a class="ui-muted font-semibold" href="{{ route('public.login') }}">Sign in</a>
                    <a class="ui-button ui-button--primary ui-button--sm" href="{{ route('public.register') }}">Start free</a>
                @endauth
            </div>

            <details class="ui-dropdown sm:hidden">
                <summary class="ui-dropdown__trigger">Menu</summary>
                <div class="ui-dropdown__menu">
                    @foreach ($publishedPublicPages->where('published_show_in_navigation', true) as $page)
                        <a class="block rounded-lg px-3 py-2 hover:bg-slate-800" href="{{ $page->publicUrl() }}">{{ $page->published_navigation_label }}</a>
                    @endforeach
                    @auth ('web')
                        <form class="mt-2 border-t border-slate-700 pt-2" method="POST" action="{{ route('public.logout') }}">
                            @csrf
                            <x-ui.button class="w-full" size="sm" type="submit" variant="secondary">Sign out</x-ui.button>
                        </form>
                    @else
                        <a class="block rounded-lg px-3 py-2 hover:bg-slate-800" href="{{ route('public.login') }}">Sign in</a>
                        <a class="block rounded-lg px-3 py-2 hover:bg-slate-800" href="{{ route('public.register') }}">Create account</a>
                    @endauth
                </div>
            </details>
        </div>
    </x-ui.navigation>
</header>

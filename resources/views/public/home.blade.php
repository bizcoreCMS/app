@extends ('layouts.public')

@section ('title', $metaTitle)

@section ('pageContent')
    @if (session('status'))
        <x-ui.notification class="mb-6" type="success">{{ session('status') }}</x-ui.notification>
    @endif

    <section class="grid items-center gap-10 py-10 lg:grid-cols-[minmax(0,1.2fr)_minmax(18rem,0.8fr)] lg:py-20">
        <div>
            <x-ui.badge tone="accent">BIZCORE workspace</x-ui.badge>
            <h1 class="mt-6 max-w-3xl text-5xl font-bold tracking-tight sm:text-6xl">
                {{ $page->published_title }}
            </h1>
            <p class="ui-muted mt-6 max-w-2xl text-lg leading-8 whitespace-pre-line">
                {{ $page->published_content }}
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                @if ($registrationEnabled)
                    <a class="ui-button ui-button--primary ui-button--lg" href="{{ route('public.register') }}">
                        Start Free Trial
                    </a>
                @else
                    <x-ui.button size="lg" type="button" variant="primary" disabled>
                        Sign-up paused
                    </x-ui.button>
                @endif
                <a class="ui-button ui-button--secondary ui-button--lg" href="{{ route('public.pages.show', ['slug' => 'features']) }}">
                    Explore features
                </a>
            </div>
            @unless ($registrationEnabled)
                <p class="ui-subtle mt-3 text-sm">
                    New accounts open after the owner reviews and publishes the Terms and Privacy Policy.
                </p>
            @endunless
        </div>

        <x-ui.card class="p-6 sm:p-8">
            <x-ui.app-icon icon="bi bi-grid-1x2-fill" tone="indigo" />
            <h2 class="mt-5 text-2xl font-bold">A workspace in one hub</h2>
            <p class="ui-muted mt-3 leading-7">
                BIZCORE is being built around connected tools for communication, planning, documents, and storage.
            </p>
            <ul class="mt-6 grid gap-3 text-sm">
                <li class="flex items-center gap-3"><x-ui.app-icon class="!h-9 !w-9 !rounded-xl !text-sm" icon="bi bi-stars" tone="violet" /> Assistant</li>
                <li class="flex items-center gap-3"><x-ui.app-icon class="!h-9 !w-9 !rounded-xl !text-sm" icon="bi bi-chat-dots" tone="cyan" /> Messenger</li>
                <li class="flex items-center gap-3"><x-ui.app-icon class="!h-9 !w-9 !rounded-xl !text-sm" icon="bi bi-calendar3" tone="emerald" /> Calendar</li>
                <li class="flex items-center gap-3"><x-ui.app-icon class="!h-9 !w-9 !rounded-xl !text-sm" icon="bi bi-folder2" tone="amber" /> Storage</li>
            </ul>
            <p class="ui-subtle mt-5 text-sm">These modules are planned; availability will be shown as each one is released.</p>
        </x-ui.card>
    </section>

    <section class="mt-12 grid gap-4 border-t border-slate-700 pt-8 sm:grid-cols-3">
        <a class="ui-card p-5 no-underline transition hover:-translate-y-0.5" href="{{ route('public.pages.show', ['slug' => 'applications']) }}">
            <h2 class="font-semibold">Applications</h2>
            <p class="ui-muted mt-2 text-sm">See the planned workspace modules.</p>
        </a>
        <a class="ui-card p-5 no-underline transition hover:-translate-y-0.5" href="{{ route('public.plans') }}">
            <h2 class="font-semibold">Membership plans</h2>
            <p class="ui-muted mt-2 text-sm">Compare database-backed plan prices and limits.</p>
        </a>
        <a class="ui-card p-5 no-underline transition hover:-translate-y-0.5" href="{{ route('public.pages.show', ['slug' => 'faq']) }}">
            <h2 class="font-semibold">Frequently asked questions</h2>
            <p class="ui-muted mt-2 text-sm">Understand what is available in this preview.</p>
        </a>
    </section>
@endsection

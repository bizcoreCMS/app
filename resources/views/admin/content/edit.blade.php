@extends ('layouts.app')

@section ('title', 'Edit '.$page->draft_title.' | BIZCORE Admin')

@section ('content')
    <main class="mx-auto max-w-4xl px-6 py-12">
        <a class="ui-muted text-sm font-semibold hover:text-inherit" href="{{ route('admin.content.index') }}">← All public content</a>
        <header class="mt-5">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-300">BIZCORE Admin · Content</p>
            <h1 class="mt-3 text-3xl font-bold">Edit {{ $page->draft_title }}</h1>
            <p class="ui-muted mt-2">Public URL: <span class="font-mono">/{{ $page->slug }}</span></p>
        </header>

        @if (session('status'))
            <x-ui.notification class="mt-6" type="success">{{ session('status') }}</x-ui.notification>
        @endif
        @if ($errors->any())
            <x-ui.notification class="mt-6" type="error">{{ $errors->first() }}</x-ui.notification>
        @endif

        @if ($page->is_legal)
            <x-ui.notification class="mt-6" type="warning">
                This is a legal page. It remains unpublished until a Super Admin replaces the draft text, confirms review, and publishes it.
            </x-ui.notification>
        @endif

        <x-ui.form class="mt-8" action="{{ route('admin.content.update', $page) }}" method="PUT">
            <x-ui.card class="grid gap-5 p-6">
                <h2 class="text-xl font-semibold">Page content</h2>
                <x-ui.field name="draft_title" id="draft-title" label="Page title">
                    <input class="ui-input px-3 py-2" id="draft-title" name="draft_title" type="text" value="{{ old('draft_title', $page->draft_title) }}" maxlength="160" required />
                </x-ui.field>
                <x-ui.field name="draft_content" id="draft-content" label="Body copy" hint="Plain text only. HTML is escaped on the public page. Separate paragraphs with a blank line.">
                    <textarea class="ui-input min-h-56 px-3 py-2" id="draft-content" name="draft_content" rows="12" maxlength="100000" required>{{ old('draft_content', $page->draft_content) }}</textarea>
                </x-ui.field>
            </x-ui.card>

            <x-ui.card class="mt-5 grid gap-5 p-6">
                <h2 class="text-xl font-semibold">Search and social metadata</h2>
                <x-ui.field name="draft_meta_title" id="draft-meta-title" label="SEO title">
                    <input class="ui-input px-3 py-2" id="draft-meta-title" name="draft_meta_title" type="text" value="{{ old('draft_meta_title', $page->draft_meta_title) }}" maxlength="160" required />
                </x-ui.field>
                <x-ui.field name="draft_meta_description" id="draft-meta-description" label="Meta description">
                    <textarea class="ui-input px-3 py-2" id="draft-meta-description" name="draft_meta_description" rows="3" maxlength="320">{{ old('draft_meta_description', $page->draft_meta_description) }}</textarea>
                </x-ui.field>
            </x-ui.card>

            <x-ui.card class="mt-5 grid gap-5 p-6">
                <h2 class="text-xl font-semibold">Navigation</h2>
                <x-ui.field name="navigation_label" id="navigation-label" label="Navigation label">
                    <input class="ui-input px-3 py-2" id="navigation-label" name="navigation_label" type="text" value="{{ old('navigation_label', $page->navigation_label) }}" maxlength="60" />
                </x-ui.field>
                <x-ui.field name="navigation_order" id="navigation-order" label="Navigation order">
                    <input class="ui-input px-3 py-2" id="navigation-order" name="navigation_order" type="number" min="0" max="65535" value="{{ old('navigation_order', $page->navigation_order) }}" required />
                </x-ui.field>
                <label class="ui-muted flex items-center gap-3">
                    <input name="show_in_navigation" type="checkbox" value="1" @checked(old('show_in_navigation', $page->show_in_navigation)) />
                    Show this published page in public navigation
                </label>
            </x-ui.card>

            <div class="mt-6 flex flex-wrap gap-3">
                <x-ui.button type="submit">Save draft</x-ui.button>
                <a class="ui-button ui-button--secondary" href="{{ route('admin.content.preview', $page) }}" target="_blank" rel="noopener">Preview draft</a>
                <a class="ui-button ui-button--ghost" href="{{ route('admin.content.index') }}">Cancel</a>
            </div>
        </x-ui.form>

        <section class="mt-8 flex flex-wrap items-center gap-3 border-t border-slate-700 pt-6">
            @if ($page->is_legal && ! $page->legal_reviewed_at && auth('admin')->user()?->hasAdminRole('super_admin'))
                <x-ui.form action="{{ route('admin.content.legal-review', $page) }}" method="POST">
                    <label class="ui-muted flex items-center gap-2">
                        <input name="owner_reviewed" type="checkbox" value="1" required />
                        I confirm the owner has reviewed this legal draft.
                    </label>
                    <x-ui.button type="submit" variant="secondary">Mark legal draft as owner-reviewed</x-ui.button>
                </x-ui.form>
            @endif

            @if (! $page->is_legal || $page->legal_reviewed_at)
                <x-ui.form action="{{ route('admin.content.publish', $page) }}" method="POST">
                    <x-ui.button type="submit" variant="primary">Publish draft</x-ui.button>
                </x-ui.form>
            @else
                <x-ui.button disabled type="button" variant="secondary">Publish after owner review</x-ui.button>
            @endif

            @if ($page->published_at)
                <x-ui.form action="{{ route('admin.content.unpublish', $page) }}" method="POST">
                    <x-ui.button type="submit" variant="danger">Unpublish page</x-ui.button>
                </x-ui.form>
            @endif
        </section>
    </main>
@endsection

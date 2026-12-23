@extends ('layouts.app')

@section ('title', 'Design system preview | BIZCORE')

@section ('content')
    <main class="mx-auto max-w-7xl px-4 pb-16 pt-24 sm:px-6 lg:px-8">
        <x-ui.navigation aria-label="Design system navigation">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <a
                    class="inline-flex items-center gap-3 font-bold text-inherit no-underline"
                    href="#top"
                >
                    <x-ui.app-icon icon="bi bi-grid-1x2-fill" tone="indigo" />
                    <span class="text-xl">BIZCORE</span>
                </a>
                <div class="flex items-center gap-4 text-sm font-semibold">
                    <a class="ui-muted hover:text-inherit" href="#components"
                        >Components</a
                    >
                    <a class="ui-muted hover:text-inherit" href="#accessibility"
                        >Accessibility</a
                    >
                </div>
            </div>
        </x-ui.navigation>

        <section class="mt-16 max-w-4xl" id="top">
            <x-ui.badge tone="accent">Design system preview</x-ui.badge>
            <h1 class="mt-5 text-5xl font-bold tracking-tight sm:text-6xl">
                Everything You Need. One Hub.
            </h1>
            <p class="ui-muted mt-5 max-w-2xl text-lg leading-8">A responsive, accessible foundation for BIZCORE. Choose a theme below; the system option follows your device preference.</p>
            <div class="mt-7 flex flex-wrap gap-3" id="themes">
                <x-ui.button data-theme-set="system">
                    Use system theme</x-ui.button
                >
                <x-ui.button variant="secondary" data-theme-set="light">
                    Light theme</x-ui.button
                >
                <x-ui.button variant="secondary" data-theme-set="dark">
                    Dark theme</x-ui.button
                >
                <x-ui.button
                    variant="ghost"
                    data-modal-open="accessibility-dialog"
                >
                    Accessibility notes
                </x-ui.button>
            </div>
            <p class="ui-subtle mt-4 text-sm">A manual theme choice is saved in this browser. Account-wide appearance settings will be added with the settings section.</p>
        </section>

        <x-ui.modal id="accessibility-dialog" title="Accessibility foundations">
            <p class="ui-muted">Components use semantic HTML, visible keyboard focus, reduced-motion support, and responsive layouts. Dialogs close with Escape; dropdowns use native keyboard behavior.</p>
        </x-ui.modal>

        <section
            class="mt-14 grid gap-6 lg:grid-cols-2"
            id="components"
            aria-labelledby="components-title"
        >
            <h2 class="sr-only" id="components-title">
                Shared component previews
            </h2>

            <x-ui.card class="p-6">
                <h2 class="text-xl font-bold">Navigation and app icons</h2>
                <p class="ui-muted mt-2">Rounded-square icons use white symbols and distinct tones.</p>
                <div
                    class="mt-5 flex flex-wrap gap-3"
                    aria-label="App icon color examples"
                >
                    <x-ui.app-icon icon="bi bi-stars" tone="violet" />
                    <x-ui.app-icon icon="bi bi-chat-dots" tone="cyan" />
                    <x-ui.app-icon icon="bi bi-calendar3" tone="emerald" />
                    <x-ui.app-icon icon="bi bi-folder2" tone="amber" />
                    <x-ui.app-icon icon="bi bi-file-earmark-text" tone="rose" />
                    <x-ui.app-icon icon="bi bi-grid" tone="blue" />
                </div>
                <div class="mt-5 flex flex-wrap items-center gap-3">
                    <x-ui.dropdown>
                        <x-slot:trigger>
                            Open example menu
                        </x-slot:trigger>
                        <a
                            class="block rounded-lg px-3 py-2 hover:bg-slate-800"
                            href="#components"
                            >Component previews</a
                        >
                        <a
                            class="block rounded-lg px-3 py-2 hover:bg-slate-800"
                            href="#accessibility"
                            >Accessibility notes</a
                        >
                    </x-ui.dropdown>
                    <x-ui.tooltip
                        text="This tooltip uses the browser's native, keyboard-accessible title behavior."
                    >
                        Tooltip example
                    </x-ui.tooltip>
                </div>
                <div class="mt-5 flex flex-wrap gap-2">
                    <x-ui.badge>Neutral</x-ui.badge>
                    <x-ui.badge tone="accent">Accent</x-ui.badge>
                    <x-ui.badge tone="success">Success</x-ui.badge>
                    <x-ui.badge tone="warning">Warning</x-ui.badge>
                    <x-ui.badge tone="danger">Error</x-ui.badge>
                </div>
            </x-ui.card>

            <x-ui.card class="p-6">
                <h2 class="text-xl font-bold">Buttons and notifications</h2>
                <p class="ui-muted mt-2">Button variants and status messages share accessible focus and contrast styles.</p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <x-ui.button size="sm" data-theme-set="system">
                        Small</x-ui.button
                    >
                    <x-ui.button variant="secondary">Secondary</x-ui.button>
                    <x-ui.button
                        variant="ghost"
                        data-modal-open="accessibility-dialog"
                    >
                        Open dialog</x-ui.button
                    >
                    <x-ui.button variant="danger" disabled>
                        Disabled</x-ui.button
                    >
                </div>
                <div class="mt-5 grid gap-3">
                    <x-ui.notification type="success">
                        Success messages use a live status
                        region.</x-ui.notification
                    >
                    <x-ui.notification type="error">
                        Errors use an assertive alert region.</x-ui.notification
                    >
                </div>
            </x-ui.card>

            <x-ui.card class="p-6">
                <h2 class="text-xl font-bold">Forms and feedback</h2>
                <p class="ui-muted mt-2">This disabled input is a component preview, not an account setting.</p>
                <x-ui.form
                    class="mt-5"
                    method="GET"
                    action="/"
                    aria-label="Disabled form component preview"
                >
                    <x-ui.field
                        name="example"
                        id="example-field"
                        label="Text field preview"
                        hint="Labels, helper text, and focus states are shared."
                    >
                        <input
                            class="ui-input px-3 py-2"
                            id="example-field"
                            name="example"
                            type="text"
                            placeholder="Disabled component preview"
                            disabled
                        />
                    </x-ui.field>
                    <x-ui.button type="submit" variant="secondary" disabled>
                        Form preview only</x-ui.button
                    >
                </x-ui.form>
                <div class="mt-5">
                    <x-ui.error>
                        Example validation error presentation.</x-ui.error
                    >
                </div>
            </x-ui.card>

            <x-ui.card class="p-6">
                <h2 class="text-xl font-bold">Tabs and loading</h2>
                <x-ui.tabs class="mt-4" label="Design system examples">
                    <x-slot:tabs>
                        <button
                            class="ui-tab"
                            id="tab-layout"
                            type="button"
                            role="tab"
                            aria-controls="panel-layout"
                            aria-selected="true"
                        >
                            Layout
                        </button>
                        <button
                            class="ui-tab"
                            id="tab-motion"
                            type="button"
                            role="tab"
                            aria-controls="panel-motion"
                            aria-selected="false"
                        >
                            Motion
                        </button>
                    </x-slot:tabs>
                    <section
                        class="ui-tab-panel"
                        id="panel-layout"
                        role="tabpanel"
                        aria-labelledby="tab-layout"
                        tabindex="0"
                    >
                        Responsive spacing keeps content readable across screen
                        sizes.
                    </section>
                    <section
                        class="ui-tab-panel"
                        id="panel-motion"
                        role="tabpanel"
                        aria-labelledby="tab-motion"
                        tabindex="0"
                        hidden
                    >
                        Animations respect the operating system's reduced-motion
                        preference.
                    </section>
                </x-ui.tabs>
                <div class="mt-5">
                    <x-ui.loading label="Loading state preview" />
                </div>
            </x-ui.card>

            <x-ui.card class="p-6 lg:col-span-2">
                <h2 class="text-xl font-bold">Tables and empty states</h2>
                <p class="ui-muted mt-2">Tables scroll horizontally on narrow screens. This example contains no sample records.</p>
                <div class="mt-5">
                    <x-ui.table caption="Empty component-preview table">
                        <x-slot:head>
                            <th scope="col">Collection</th>
                            <th scope="col">State</th>
                        </x-slot:head>
                        <tr>
                            <td colspan="2">
                                <x-ui.empty-state
                                    title="No demo records"
                                    description="This table intentionally contains no sample data."
                                />
                            </td>
                        </tr>
                    </x-ui.table>
                </div>
            </x-ui.card>
        </section>

        <x-ui.notification class="mt-8" id="accessibility" type="info">
            Focus a control with the keyboard to see the focus indicator. The UI
            adapts to light and dark themes and honors reduced-motion
            preferences.
        </x-ui.notification>

        <x-ui.card class="mt-6 p-6" x-data="{ open: false }">
            <h2 class="text-xl font-bold">Alpine.js readiness check</h2>
            <p class="ui-muted mt-2">This interaction verifies the existing Livewire-bundled Alpine setup.</p>
            <x-ui.button
                class="mt-4"
                variant="secondary"
                type="button"
                @click="open = !open"
            >
                Toggle Alpine.js
            </x-ui.button>
            <p
                class="mt-4 text-emerald-700"
                x-cloak
                x-show="open"
                x-transition
            >Alpine.js is responding.</p>
        </x-ui.card>
    </main>
@endsection

@extends ('layouts.app')

@section ('title', 'BIZCORE')

@section ('content')
    <main
        class="mx-auto flex min-h-screen max-w-4xl flex-col justify-center px-6 py-16"
    >
        <p class="mb-4 text-sm font-semibold uppercase tracking-[0.25em] text-cyan-300">Development preview</p>
        <h1 class="text-5xl font-bold tracking-tight sm:text-6xl">BIZCORE</h1>
        <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-300">The Laravel 13 development environment is running. This is the Part A preview; product features begin only after the owner confirms this page opens in Codespaces.</p>

        <section
            class="mt-10 max-w-xl rounded-2xl border border-slate-700 bg-slate-900 p-6"
            x-data="{ open: false }"
        >
            <h2 class="text-lg font-semibold">Frontend check</h2>
            <p class="mt-2 text-slate-300">Blade, Tailwind CSS, Vite, Livewire, Alpine.js, and Bootstrap Icons are ready.</p>
            <button
                class="mt-5 inline-flex items-center gap-2 rounded-lg bg-cyan-300 px-4 py-2 font-semibold text-slate-950 hover:bg-cyan-200"
                type="button"
                @click="open = !open"
            >
                <i class="bi bi-check-circle" aria-hidden="true"></i>
                Toggle Alpine.js
            </button>
            <p
                class="mt-4 text-emerald-300"
                x-cloak
                x-show="open"
                x-transition
            >Alpine.js is responding.</p>
        </section>
    </main>
@endsection

@extends ('layouts.app')

@section ('title', 'BIZCORE Admin')

@section ('content')
    <main class="mx-auto flex min-h-screen max-w-5xl flex-col gap-8 px-6 py-10">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-300">BIZCORE</p>
                <h1 class="mt-2 text-3xl font-bold">Admin portal</h1>
                <p class="mt-2 text-slate-300">Signed in as {{ auth('admin')->user()->name }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="rounded-lg border border-slate-600 px-4 py-2 hover:bg-slate-800"
                    type="submit"
                >
                    Sign out
                </button>
            </form>
        </header>

        <section class="rounded-2xl border border-slate-700 bg-slate-900 p-6">
            <h2 class="text-xl font-semibold">Administrator access</h2>
            <p class="mt-2 text-slate-300">Your access is controlled by your administrator role and its assigned permissions.</p>
            <p class="mt-4 text-sm text-slate-400">
                Assigned roles: {{ $adminRoles->pluck('name')->join(', ') ?: 'None' }}
            </p>
            <p class="mt-2 text-sm text-slate-400">Two-factor authentication is enabled for this session.</p>
            <div class="mt-5 flex flex-wrap gap-3">
                @can ('admin.roles.view')
                    <a
                        class="rounded-lg bg-cyan-300 px-4 py-2 font-semibold text-slate-950 hover:bg-cyan-200"
                        href="{{ route('admin.roles.index') }}"
                        >Roles and permissions</a
                    >
                @endcan
                @can ('admin.content.view')
                    <a
                        class="rounded-lg border border-slate-600 px-4 py-2 hover:bg-slate-800"
                        href="{{ route('admin.content.index') }}"
                        >Public content</a
                    >
                @endcan
                <a
                    class="rounded-lg border border-slate-600 px-4 py-2 hover:bg-slate-800"
                    href="{{ route('admin.two-factor.setup') }}"
                    >Two-factor settings</a
                >
            </div>
        </section>

        <p class="text-sm text-slate-400">Other administration sections will be added in their approved project steps. Unavailable metrics and services are not represented as working.</p>
    </main>
@endsection

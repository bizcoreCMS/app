@extends ('layouts.app')

@section ('title', 'Admin sign in | BIZCORE')

@section ('content')
    <main
        class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-6 py-12"
    >
        <a
            class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-300"
            href="{{ url('/') }}"
            >BIZCORE</a
        >
        <h1 class="mt-3 text-3xl font-bold">Admin sign in</h1>
        <p class="mt-2 text-slate-300">Administrator accounts only. Member accounts cannot sign in here.</p>

        @if (session('status'))
            <p class="mt-5 rounded-lg border border-emerald-700 bg-emerald-950 p-3 text-emerald-200" role="status">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <div
                class="mt-5 rounded-lg border border-rose-700 bg-rose-950 p-3 text-rose-200"
                role="alert"
            >
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form
            class="mt-6 space-y-5 rounded-2xl border border-slate-700 bg-slate-900 p-6"
            method="POST"
            action="{{ route('login.store') }}"
        >
            @csrf
            <div>
                <label
                    class="block text-sm font-medium text-slate-200"
                    for="email"
                    >Email</label
                >
                <input
                    class="mt-1 w-full rounded-lg border border-slate-600 bg-slate-950 px-3 py-2 text-slate-100"
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    required
                    autofocus
                />
            </div>
            <div>
                <label
                    class="block text-sm font-medium text-slate-200"
                    for="password"
                    >Password</label
                >
                <input
                    class="mt-1 w-full rounded-lg border border-slate-600 bg-slate-950 px-3 py-2 text-slate-100"
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    required
                />
            </div>
            <button
                class="w-full rounded-lg bg-cyan-300 px-4 py-2 font-semibold text-slate-950 hover:bg-cyan-200"
                type="submit"
            >
                Continue
            </button>
        </form>
    </main>
@endsection

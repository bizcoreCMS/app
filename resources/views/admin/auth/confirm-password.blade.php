@extends ('layouts.app')

@section ('title', 'Confirm password | BIZCORE')

@section ('content')
    <main
        class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-6 py-12"
    >
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-300">BIZCORE Admin</p>
        <h1 class="mt-3 text-3xl font-bold">Confirm your password</h1>
        <p class="mt-2 text-slate-300">Re-enter your password before changing administrator security settings.</p>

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
            action="{{ route('password.confirm.store') }}"
        >
            @csrf
            <label
                class="block text-sm font-medium text-slate-200"
                for="password"
                >Password</label
            >
            <input
                class="w-full rounded-lg border border-slate-600 bg-slate-950 px-3 py-2 text-slate-100"
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                required
                autofocus
            />
            <button
                class="w-full rounded-lg bg-cyan-300 px-4 py-2 font-semibold text-slate-950 hover:bg-cyan-200"
                type="submit"
            >
                Confirm password
            </button>
        </form>
    </main>
@endsection

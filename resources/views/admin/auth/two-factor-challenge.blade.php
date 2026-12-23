@extends ('layouts.app')

@section ('title', 'Two-factor verification | BIZCORE')

@section ('content')
    <main
        class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-6 py-12"
    >
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-300">BIZCORE Admin</p>
        <h1 class="mt-3 text-3xl font-bold">Verify your sign in</h1>
        <p class="mt-2 text-slate-300">Enter the current code from your authenticator app or use a recovery code.</p>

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
            class="mt-6 space-y-4 rounded-2xl border border-slate-700 bg-slate-900 p-6"
            method="POST"
            action="{{ route('two-factor.login.store') }}"
        >
            @csrf
            <label class="block text-sm font-medium text-slate-200" for="code"
                >Authenticator code</label
            >
            <input
                class="w-full rounded-lg border border-slate-600 bg-slate-950 px-3 py-2 text-slate-100"
                id="code"
                name="code"
                type="text"
                inputmode="numeric"
                autocomplete="one-time-code"
                required
                autofocus
            />
            <button
                class="w-full rounded-lg bg-cyan-300 px-4 py-2 font-semibold text-slate-950 hover:bg-cyan-200"
                type="submit"
            >
                Verify code
            </button>
        </form>

        <form
            class="mt-4 space-y-4 rounded-2xl border border-slate-700 bg-slate-900 p-6"
            method="POST"
            action="{{ route('two-factor.login.store') }}"
        >
            @csrf
            <label
                class="block text-sm font-medium text-slate-200"
                for="recovery_code"
                >Recovery code</label
            >
            <input
                class="w-full rounded-lg border border-slate-600 bg-slate-950 px-3 py-2 text-slate-100"
                id="recovery_code"
                name="recovery_code"
                type="text"
                autocomplete="off"
            />
            <button
                class="w-full rounded-lg border border-slate-600 px-4 py-2 font-semibold hover:bg-slate-800"
                type="submit"
            >
                Use recovery code
            </button>
        </form>
    </main>
@endsection

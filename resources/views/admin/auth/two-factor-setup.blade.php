@extends ('layouts.app')

@section ('title', 'Set up two-factor authentication | BIZCORE')

@section ('content')
    <main
        class="mx-auto flex min-h-screen max-w-2xl flex-col justify-center px-6 py-12"
    >
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-300">BIZCORE Admin</p>
        <h1 class="mt-3 text-3xl font-bold">
            Secure your administrator account
        </h1>
        <p class="mt-2 text-slate-300">Two-factor authentication is required before you can use the admin portal.</p>

        @if (session('status'))
            <p class="mt-5 rounded-lg border border-emerald-700 bg-emerald-950 p-3 text-emerald-200" role="status">
                @if ($showRecoveryCodes)
                    Two-factor authentication is confirmed. Save these recovery
                    codes somewhere secure; each code works only once.
                @else
                    {{ session('status') }}
                @endif
            </p>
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

        <section
            class="mt-6 rounded-2xl border border-slate-700 bg-slate-900 p-6"
        >
            @if ($twoFactorEnabled)
                <h2 class="text-xl font-semibold">
                    Two-factor authentication is active
                </h2>
                <p class="mt-2 text-slate-300">Your next admin sign in will require a current authenticator code or a recovery code.</p>

                @if ($showRecoveryCodes)
                    <ul
                        class="mt-4 grid gap-2 rounded-lg bg-slate-950 p-4 font-mono text-sm text-emerald-200 sm:grid-cols-2"
                    >
                        @foreach ($user->recoveryCodes() as $recoveryCode)
                            <li>{{ $recoveryCode }}</li>
                        @endforeach
                    </ul>
                @endif

                <a
                    class="mt-5 inline-block rounded-lg bg-cyan-300 px-4 py-2 font-semibold text-slate-950 hover:bg-cyan-200"
                    href="{{ route('admin.dashboard') }}"
                    >Continue to admin portal</a
                >
            @elseif ($user->two_factor_secret)
                <h2 class="text-xl font-semibold">Scan and confirm</h2>
                <p class="mt-2 text-slate-300">Scan this QR code with an authenticator app, then enter the six-digit code it displays.</p>
                <div class="mt-5 inline-block rounded-lg bg-white p-3">
                    {!! $user->twoFactorQrCodeSvg() !!}
                </div>

                <form
                    class="mt-6 space-y-4"
                    method="POST"
                    action="{{ route('two-factor.confirm') }}"
                >
                    @csrf
                    <label
                        class="block text-sm font-medium text-slate-200"
                        for="code"
                        >Authenticator code</label
                    >
                    <input
                        class="w-full rounded-lg border border-slate-600 bg-slate-950 px-3 py-2 text-slate-100 sm:max-w-xs"
                        id="code"
                        name="code"
                        type="text"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        required
                    />
                    <button
                        class="rounded-lg bg-cyan-300 px-4 py-2 font-semibold text-slate-950 hover:bg-cyan-200"
                        type="submit"
                    >
                        Confirm two-factor authentication
                    </button>
                </form>
            @else
                <h2 class="text-xl font-semibold">
                    Enable two-factor authentication
                </h2>
                <p class="mt-2 text-slate-300">You will need an authenticator app each time you sign in to the admin portal.</p>
                <form
                    class="mt-5"
                    method="POST"
                    action="{{ route('two-factor.enable') }}"
                >
                    @csrf
                    <button
                        class="rounded-lg bg-cyan-300 px-4 py-2 font-semibold text-slate-950 hover:bg-cyan-200"
                        type="submit"
                    >
                        Begin setup
                    </button>
                </form>
            @endif
        </section>
    </main>
@endsection

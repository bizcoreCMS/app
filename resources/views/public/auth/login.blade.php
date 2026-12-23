@extends ('layouts.public')

@section ('title', $metaTitle)

@section ('pageContent')
    <section class="mx-auto max-w-xl py-8">
        <x-ui.card class="p-6 sm:p-8">
            <x-ui.badge tone="accent">Member access</x-ui.badge>
            <h1 class="mt-5 text-3xl font-bold">Sign in to BIZCORE</h1>
            <p class="ui-muted mt-2">Member sign-in is separate from the administrator portal.</p>

            @if ($errors->any())
                <x-ui.notification class="mt-5" type="error">{{ $errors->first() }}</x-ui.notification>
            @endif

            <x-ui.form class="mt-6" action="{{ route('public.login.store') }}" method="POST">
                <x-ui.field name="email" id="login-email" label="Email address">
                    <input class="ui-input px-3 py-2" id="login-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus />
                </x-ui.field>
                <x-ui.field name="password" id="login-password" label="Password">
                    <input class="ui-input px-3 py-2" id="login-password" name="password" type="password" autocomplete="current-password" required />
                </x-ui.field>
                <x-ui.button class="w-full" type="submit">Sign in</x-ui.button>
            </x-ui.form>

            <p class="ui-muted mt-6 text-sm">
                Need an account?
                <a class="ui-link" href="{{ route('public.register') }}">Create one</a>
            </p>
        </x-ui.card>
    </section>
@endsection

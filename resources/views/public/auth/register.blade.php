@extends ('layouts.public')

@section ('title', $metaTitle)

@section ('pageContent')
    <section class="mx-auto max-w-xl py-8">
        <x-ui.card class="p-6 sm:p-8">
            <x-ui.badge tone="accent">Free Trial (30 days)</x-ui.badge>
            <h1 class="mt-5 text-3xl font-bold">Create your BIZCORE account</h1>
            <p class="ui-muted mt-2">A free trial starts when registration is available and your account is created.</p>

            @if ($errors->any())
                <x-ui.notification class="mt-5" type="error">{{ $errors->first() }}</x-ui.notification>
            @endif

            @if ($registrationEnabled)
                <x-ui.form class="mt-6" action="{{ route('public.register.store') }}" method="POST">
                    <x-ui.field name="name" id="register-name" label="Full name">
                        <input class="ui-input px-3 py-2" id="register-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required autofocus />
                    </x-ui.field>
                    <x-ui.field name="email" id="register-email" label="Email address">
                        <input class="ui-input px-3 py-2" id="register-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required />
                    </x-ui.field>
                    <x-ui.field name="password" id="register-password" label="Password">
                        <input class="ui-input px-3 py-2" id="register-password" name="password" type="password" autocomplete="new-password" required />
                    </x-ui.field>
                    <x-ui.field name="password_confirmation" id="register-password-confirmation" label="Confirm password">
                        <input class="ui-input px-3 py-2" id="register-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" required />
                    </x-ui.field>
                    <label class="ui-muted flex items-start gap-3 text-sm">
                        <input class="mt-1" name="terms" type="checkbox" value="1" required />
                        <span>I agree to the published <a class="ui-link" href="{{ $termsUrl }}">Terms of Service</a> and <a class="ui-link" href="{{ $privacyUrl }}">Privacy Policy</a>.</span>
                    </label>
                    <x-ui.button class="w-full" type="submit">Create account and start free trial</x-ui.button>
                </x-ui.form>
            @else
                <x-ui.notification class="mt-6" type="info">
                    Registration is paused until the owner reviews and publishes the Terms of Service and Privacy Policy. No account will be created before then.
                </x-ui.notification>
                <a class="ui-button ui-button--secondary mt-5" href="{{ route('public.plans') }}">Review membership plans</a>
            @endif

            <p class="ui-muted mt-6 text-sm">
                Already registered?
                <a class="ui-link" href="{{ route('public.login') }}">Sign in</a>
            </p>
        </x-ui.card>
    </section>
@endsection

@extends ('layouts.app')

@section ('content')
    <div class="flex min-h-screen flex-col">
        <x-public-navigation />
        <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-10 sm:px-6 lg:px-8">
            @yield ('pageContent')
        </main>
        <x-public-footer />
    </div>
@endsection

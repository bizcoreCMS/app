<!doctype html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    data-theme="light"
    data-theme-mode="system"
>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield ('title', $metaTitle ?? config('app.name', 'BIZCORE'))</title>
    @isset ($metaDescription)
        <meta name="description" content="{{ $metaDescription }}" />
    @endisset
    @isset ($canonicalUrl)
        <link rel="canonical" href="{{ $canonicalUrl }}" />
        <meta property="og:url" content="{{ $canonicalUrl }}" />
        <meta property="og:site_name" content="BIZCORE" />
        <meta property="og:type" content="{{ $openGraphType ?? 'website' }}" />
        <meta property="og:title" content="{{ $metaTitle ?? config('app.name', 'BIZCORE') }}" />
        @isset ($metaDescription)
            <meta property="og:description" content="{{ $metaDescription }}" />
        @endisset
    @endisset
    @isset ($robotsDirective)
        <meta name="robots" content="{{ $robotsDirective }}" />
    @endisset
    <script>
        (() => {
            const storedMode = localStorage.getItem('bizcore-theme');
            const mode = ['light', 'dark', 'system'].includes(storedMode)
                ? storedMode
                : 'system';
            const resolved =
                mode === 'system'
                    ? window.matchMedia('(prefers-color-scheme: dark)').matches
                        ? 'dark'
                        : 'light'
                    : mode;
            document.documentElement.dataset.themeMode = mode;
            document.documentElement.dataset.theme = resolved;
        })();
    </script>
    @vite (['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="ui-page min-h-screen antialiased">
    <div class="ui-theme-switcher">
        <label class="sr-only" for="bizcore-theme">Color theme</label>
        <select
            class="ui-input px-3 py-2 text-sm shadow-lg"
            id="bizcore-theme"
            data-theme-control
        >
            <option value="system">System theme</option>
            <option value="light">Light theme</option>
            <option value="dark">Dark theme</option>
        </select>
    </div>
    @yield ('content')
    @livewireScripts
</body>
</html>

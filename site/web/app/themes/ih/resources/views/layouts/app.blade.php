<!doctype html>
<html @php(language_attributes())>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <link rel="shortcut icon" href="/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
    <meta name="apple-mobile-web-app-title" content="IH site" />
    <link rel="manifest" href="/site.webmanifest" />
    <meta name="google-adsense-account" content="ca-pub-4293030634290716">
    @include('partials.gtaghead')
    @include('partials.adsense')
    @php(do_action('get_header'))
    @php(wp_head())

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body @php(body_class())>
    @php(wp_body_open())
    @include('partials.gtagbody')
    <div id="app">
        <a class="sr-only focus:not-sr-only" href="#main">
            {{ __('Skip to content', 'sage') }}
        </a>

        @include('sections.header')

        <main id="main" class="main pt-6">
            @yield('content')
        </main>

        @if (is_search() || is_404())
            @hasSection('sidebar')
                <aside class="sidebar landscape:w-1/4 lg:w-1/4 h-">
                    @yield('sidebar')
                </aside>
            @endif
            </aside>
        @endif

        @include('sections.footer')
    </div>

    @php(do_action('get_footer'))
    @php(wp_footer())
</body>

</html>

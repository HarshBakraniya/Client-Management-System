<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Clavio — @yield('title', 'Dashboard')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon-96x96.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#070d1e">
    <script>
        (function () {
                const theme = localStorage.getItem('theme') || 'dark';
                if (theme === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')
</head>
<body class="bg-[var(--bg-main)] text-[var(--text-body)] antialiased min-h-screen flex">

    @include('superadmin.partials.sidebar')

    <div class="flex-1 lg:pl-64 flex flex-col min-h-screen transition-all">

        @include('superadmin.partials.navbar')

        <main class="flex-1 pt-24 px-4 pb-4 sm:px-6 sm:pb-6 lg:px-8 lg:pb-8 max-w-7xl w-full mx-auto space-y-6">

            @yield('content')

            @if(session('success'))
                <div id="success-message" class="px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-600 dark:text-emerald-400 text-xs font-bold">
                    {{ session('success') }}
                </div>
            @endif
        </main>

        @include('superadmin.partials.footer')
    </div>

    <script>
        setTimeout(function () {
            const message = document.getElementById('success-message');

            if (message) {
                message.style.opacity = '0';

                setTimeout(function () {
                    message.remove();
                }, 200);
            }
        }, 2000);
    </script>
</body>
</html>

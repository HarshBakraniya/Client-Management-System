<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Clavio — @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css'], ['resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-[var(--bg-main)] text-[var(--text-body)] antialiased min-h-screen flex">

    @include('partials.sidebar')

    <div class="flex-1 lg:pl-64 flex flex-col min-h-screen transition-all">

        @include('partials.navbar')

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
            @if(session('success'))
                <div class="clavio-card p-4 rounded-xl text-sm text-emerald-600 border border-emerald-200 bg-emerald-50">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>

        @include('partials.footer')
    </div>

</body>
</html>

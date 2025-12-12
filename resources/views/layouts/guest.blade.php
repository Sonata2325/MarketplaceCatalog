<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Market Catalog</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Favicon -->
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script>
            (function(){
                try {
                    var t = localStorage.getItem('ui.theme');
                    var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    if (t === 'dark' || (!t && prefersDark)) document.documentElement.classList.add('dark');
                } catch(e) {}
            })();
        </script>
    </head>
    <body class="font-sans text-gray-900 dark:text-gray-100 antialiased bg-gray-100 dark:bg-surface-dark">
        <x-toast />
        <x-public-navbar />
        <main class="min-h-[calc(100vh-64px)] bg-gradient-to-br from-primary/5 via-secondary/5 to-accent/5 dark:from-gray-900 dark:via-gray-900 dark:to-gray-900 flex items-center">
            <div class="w-full">
                {{ $slot }}
            </div>
        </main>
    </body>
</html>

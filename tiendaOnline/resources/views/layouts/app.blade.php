<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Dashboard - Computer Warehouse')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-50 font-sans antialiased">

        <!-- Page Heading -->
        <header class="fixed w-full top-0 bg-slate-300 h-20 z-20">
                @yield('header')
        </header>
        <nav class="fixed w-full top-20 bg-slate-500 h-14 z-20">
            <div class="h-full w-full">
            </div>
        </nav>

        <!-- Page Content -->
        <main class="bg-slate-50" style="margin-top: calc(5rem + 3.5rem);">
            <div class="bg-slate-300 mx-auto h-fit" style="min-height: calc(100vh - 5rem - 3.5rem);">
                @yield('contenido')
            </div>
        </main>

        @stack('scripts')
    </body>
</html>

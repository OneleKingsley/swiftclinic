<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>SwiftClinic - {{ config('app.name', 'SwiftClinic') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Styles & Scripts -->
        <link rel="stylesheet" href="{{ asset('css/swiftclinic.css') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-slate-50 flex flex-col min-h-screen">
        @include('partials.navbar')

        <main class="flex-1 flex flex-col sm:justify-center items-center py-10 px-4">
            <div class="w-full sm:max-w-md px-6 py-6 bg-white shadow-md border border-slate-200 overflow-hidden sm:rounded-xl">
                {{ $slot }}
            </div>
        </main>

        @include('partials.footer')
    </body>
</html>
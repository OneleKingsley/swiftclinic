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
    <body>
        @include('partials.navbar')

        <main class="section">
            <div class="container">
                <div class="form-card">
                    {{ $slot }}
                </div>
            </div>
        </main>

        @include('partials.footer')
    </body>
</html>
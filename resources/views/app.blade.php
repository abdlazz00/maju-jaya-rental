<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ config('app.name', 'Maju Jaya Rental') }}</title>

        <!-- Meta SEO -->
        <meta name="description" content="Maju Jaya Rental - Sistem Informasi Rental Mobil">
        <meta name="theme-color" content="#facc15">

        <!-- Fonts preconnect -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <!-- Inertia -->
        @inertiaHead

        <!-- Vite Assets -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        @inertia
    </body>
</html>

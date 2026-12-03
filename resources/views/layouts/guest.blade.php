<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Absen Kita') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-stone-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-8 bg-gradient-to-br from-emerald-950 via-emerald-900 to-emerald-800">

            <a href="/" class="flex flex-col items-center">
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-700 text-2xl font-bold text-white shadow-lg">
                    AK
                </div>
                <span class="mt-3 text-2xl font-bold text-white">Absen Kita</span>
                <span class="text-sm text-emerald-200">Sistem Informasi Absensi Organisasi</span>
            </a>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-stone-50 shadow-xl overflow-hidden rounded-2xl">
                {{ $slot }}
            </div>

            <p class="mt-6 text-xs text-emerald-200">&copy; {{ date('Y') }} Absen Kita</p>
        </div>
    </body>
</html>
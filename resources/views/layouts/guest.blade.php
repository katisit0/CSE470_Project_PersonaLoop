<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-white">
    <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10">
        <a href="/" class="flex items-center gap-3 text-2xl font-bold">
            <x-application-logo class="h-12 w-12" />
            {{ config('app.name') }}
        </a>

        <div class="panel mt-6 w-full max-w-md px-6 py-6">
            {{ $slot }}
        </div>
    </div>
</body>
</html>

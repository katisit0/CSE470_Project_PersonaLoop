<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title') · @endif{{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-white">

    <!-- Parallax Background -->
    <div class="parallax-wrapper" aria-hidden="true">
        @for ($i = 0; $i < 10; $i++)
            <div class="box {{ $i % 2 === 0 ? 'box2' : '' }}"></div>
        @endfor
    </div>

    <div class="min-h-screen">
        @include('layouts.navigation')

        <main class="max-w-6xl mx-auto px-4 py-8 sm:px-6">
            @foreach (['success' => 'border-green-400 bg-green-900', 'error' => 'border-red-400 bg-red-900'] as $type => $colors)
                @if (session($type))
                    <p role="status" class="mb-6 rounded-lg border px-4 py-3 {{ $colors }}">{{ session($type) }}</p>
                @endif
            @endforeach

            @yield('content')
        </main>
    </div>

</body>
</html>

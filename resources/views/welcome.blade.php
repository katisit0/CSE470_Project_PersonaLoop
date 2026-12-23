<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="A habit tracker and journal that plays like a small game.">

    <title>{{ config('app.name') }} · Track your habits, one persona a day</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-white">
    <main class="min-h-screen max-w-4xl mx-auto flex flex-col items-center justify-center px-4 py-12 text-center">
        <x-application-logo class="h-20 w-20" />
        <h1 class="mt-6 text-4xl font-bold sm:text-5xl">{{ config('app.name') }}</h1>
        <p class="mt-4 max-w-xl text-lg text-gray-300">
            Pick the persona that matches your mood, finish two small quests, write a few lines about your day, and watch your streak grow.
        </p>

        <div class="mt-8 flex flex-wrap justify-center gap-3">
            @auth
                <a href="{{ route('dashboard') }}" class="btn">Open dashboard</a>
            @else
                <a href="{{ route('register') }}" class="btn">Create an account</a>
                <a href="{{ route('login') }}" class="btn-quiet">Log in</a>
            @endauth
        </div>

        <ul class="mt-12 flex flex-wrap justify-center gap-6">
            @foreach (['Happy', 'Sad', 'Angry', 'Relaxed', 'Energetic'] as $persona)
                <li class="text-sm text-gray-300">
                    <img src="{{ asset('images/'.strtolower($persona).'.png') }}" alt="" class="mb-2 h-20 w-20 rounded-full object-cover shadow-lg">
                    {{ $persona }}
                </li>
            @endforeach
        </ul>
    </main>
</body>
</html>

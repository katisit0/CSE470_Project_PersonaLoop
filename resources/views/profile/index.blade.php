@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<h1 class="sr-only">Profile</h1>

<div class="grid gap-6 lg:grid-cols-2">
    <section class="panel p-6">
        <h2 class="text-xl font-semibold">Progress</h2>
        <dl class="mt-4 grid grid-cols-2 gap-4 text-center">
            <div class="rounded-lg bg-night p-4">
                <dt class="text-sm text-gray-300">Streak</dt>
                <dd class="text-2xl font-bold">{{ $user->currentStreak() }} {{ Str::plural('day', $user->currentStreak()) }}</dd>
            </div>
            <div class="rounded-lg bg-night p-4">
                <dt class="text-sm text-gray-300">Total XP</dt>
                <dd class="text-2xl font-bold">{{ $user->xp }}</dd>
            </div>
        </dl>
        <p class="mt-4 text-sm text-gray-300">Choose a persona every day to keep your streak. Longer streaks earn more XP.</p>
    </section>

    <section class="panel p-6">
        <h2 class="text-xl font-semibold">Personas</h2>
        <ul class="mt-4 space-y-2">
            @forelse ($user->personas as $persona)
                <li class="flex items-center gap-3 rounded-lg bg-night p-3">
                    <img src="{{ asset($persona->image) }}" alt="" class="h-10 w-10 rounded-full object-cover">
                    <span class="font-semibold">{{ $persona->name }}</span>
                    <span class="ms-auto text-sm text-gray-300">Level {{ $persona->pivot->level }} · {{ $persona->pivot->bond_points }} bond points</span>
                </li>
            @empty
                <li class="text-gray-300">Choose a persona to start building a bond.</li>
            @endforelse
        </ul>
    </section>

    <section class="panel p-6 lg:col-span-2">
        <h2 class="text-xl font-semibold">Achievements</h2>
        <ul class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($user->achievements as $achievement)
                <li class="rounded-lg bg-night p-4">
                    <h3 class="font-semibold text-aqua">🏆 {{ $achievement->name }}</h3>
                    <p class="text-sm text-gray-300">{{ $achievement->description }}</p>
                    <p class="mt-1 text-xs text-gray-400">{{ Illuminate\Support\Carbon::parse($achievement->pivot->completed_at)->format('M j, Y') }}</p>
                </li>
            @empty
                <li class="text-gray-300">No achievements unlocked yet.</li>
            @endforelse
        </ul>
    </section>

    <div class="panel p-6">
        @include('profile.partials.update-profile-information-form')
    </div>

    <div class="panel p-6">
        @include('profile.partials.update-password-form')
    </div>

    <div class="panel p-6 lg:col-span-2">
        @include('profile.partials.delete-user-form')
    </div>
</div>
@endsection

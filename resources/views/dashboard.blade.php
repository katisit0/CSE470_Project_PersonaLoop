@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="sr-only">Dashboard</h1>

<dl class="grid grid-cols-2 gap-4 sm:gap-6">
    <div class="panel p-4 text-center">
        <dt class="text-sm text-gray-300">Streak</dt>
        <dd class="text-2xl font-bold">{{ $user->currentStreak() }} {{ Str::plural('day', $user->currentStreak()) }}</dd>
    </div>
    <div class="panel p-4 text-center">
        <dt class="text-sm text-gray-300">Total XP</dt>
        <dd class="text-2xl font-bold">{{ $user->xp }}</dd>
    </div>
</dl>

<div class="mt-6 grid gap-6 md:grid-cols-3">
    @if ($persona)
        <x-persona-card :persona="$persona">
            @php($bond = $user->userPersonas()->firstWhere('persona_id', $persona->id))
            <p class="mt-4 rounded-full bg-night px-4 py-1 text-sm">Level {{ $bond->level }} · {{ $bond->bond_points }} bond points</p>
        </x-persona-card>
    @else
        <div class="panel flex flex-col items-center justify-center p-6 text-center">
            <h2 class="text-xl font-semibold">Who are you today?</h2>
            <p class="mt-2 text-gray-300">Choose a persona to get today's quests and keep your streak going.</p>
            <a href="{{ route('persona.select') }}" class="btn mt-4">Choose a persona</a>
        </div>
    @endif

    <section class="panel p-6 md:col-span-2">
        <h2 class="text-xl font-semibold">Today's quests</h2>

        <ul class="mt-4 space-y-4">
            @forelse ($dailyQuests as $quest)
                <li class="flex flex-wrap items-center justify-between gap-3 rounded-lg bg-night p-4">
                    <div class="min-w-0 flex-1 basis-56">
                        <h3 class="font-semibold">{{ $quest->title }}</h3>
                        <p class="text-sm text-gray-300">{{ $quest->description }}</p>
                    </div>

                    @if ($quest->pivot->completed_at)
                        <span class="font-medium text-green-400">✔ Completed</span>
                    @else
                        <form method="POST" action="{{ route('quests.complete', $quest) }}">
                            @csrf
                            <button type="submit" class="btn">Complete · +{{ $quest->bondpoints_reward }}</button>
                        </form>
                    @endif
                </li>
            @empty
                <li class="text-gray-300">{{ $persona ? 'This persona has no quests yet.' : 'Your quests appear here once you have chosen a persona.' }}</li>
            @endforelse
        </ul>
    </section>

    <section class="panel flex flex-col items-start p-6 {{ $insight ? '' : 'md:col-span-3' }}">
        <h2 class="text-xl font-semibold">Journal</h2>
        <p class="mb-4 mt-2 text-gray-300">
            {{ $wroteJournalToday ? 'You have written today. Come back tomorrow!' : "Write about your day and earn ".App\Models\Journal::XP_REWARD.' XP.' }}
        </p>
        <a href="{{ route('journal.create') }}" class="mt-auto {{ $wroteJournalToday ? 'btn-quiet' : 'btn' }}">
            {{ $wroteJournalToday ? 'Read your journal' : 'Write now' }}
        </a>
    </section>

    @if ($insight)
        <section class="panel p-6 md:col-span-2">
            <h2 class="text-xl font-semibold">Insight of the day</h2>
            <p class="mt-2 font-serif text-lg italic text-gray-200">{{ $insight->message }}</p>
        </section>
    @endif
</div>
@endsection

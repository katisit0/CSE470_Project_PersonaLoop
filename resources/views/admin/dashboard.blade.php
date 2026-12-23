@extends('layouts.app')

@section('title', 'Admin')

@section('content')
<h1 class="mb-6 text-3xl font-bold">Admin</h1>

<div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
    @foreach ([
        'personas' => ['Personas', 'The moods users can choose from.'],
        'quests' => ['Quests', 'The small daily tasks of each persona.'],
        'insights' => ['Insights', 'The messages shown on the dashboard.'],
        'achievements' => ['Achievements', 'The goals users can unlock.'],
        'users' => ['Users', 'Add or remove accounts and appoint admins.'],
    ] as $section => [$title, $description])
        <a href="{{ route("admin.$section.index") }}" class="panel block p-6 transition hover:border-aqua">
            <h2 class="text-xl font-semibold text-aqua">{{ $title }}</h2>
            <p class="mt-1 text-gray-300">{{ $description }}</p>
        </a>
    @endforeach
</div>
@endsection

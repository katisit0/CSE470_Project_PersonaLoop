@extends('layouts.app')

@section('title', 'Choose a persona')

@section('content')
<div class="panel mb-8 p-6 text-center">
    @if ($selected)
        <h1 class="text-3xl font-bold">You are {{ $selected->name }} today</h1>
        <p class="mt-2 text-gray-300">You can choose again tomorrow.</p>
    @else
        <h1 class="text-3xl font-bold">Choose your persona</h1>
        <p class="mt-2 text-gray-300">Pick the one that matches how you feel. You can choose once a day.</p>
    @endif
</div>

<div class="flex flex-wrap justify-center gap-6">
    @foreach ($personas as $persona)
        <x-persona-card :persona="$persona" class="w-full sm:w-72 {{ $selected && ! $selected->is($persona) ? 'opacity-60' : '' }}">
            @if (! $selected)
                <form method="POST" action="{{ route('persona.select.store') }}" class="mt-4">
                    @csrf
                    <input type="hidden" name="persona_id" value="{{ $persona->id }}">
                    <button type="submit" class="btn">I'm {{ strtolower($persona->name) }}</button>
                </form>
            @elseif ($selected->is($persona))
                <p class="mt-4 font-medium text-green-400">✔ Today's persona</p>
            @endif
        </x-persona-card>
    @endforeach
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 mt-16">

    <!-- Today's Persona -->
    <div class="flex justify-center space-x-6">
        @if ($persona)
            <x-persona-card 
                :name="$persona->name ?? ''"
                :description="$persona->description ?? ''"
                :image="$persona->image ?? ''"
                :showActions="false"
            />
        @else
            <div class="text-center text-white bg-red-600 px-6 py-4 rounded shadow-lg">
                <h2 class="text-2xl font-semibold">No Persona Selected today</h2>
                <p class="mt-2">Please <a href="{{ route('persona.select') }}" class="underline font-medium">choose a persona</a> to begin your journey.</p>
            </div>
        @endif
    </div>

    <!-- Journal Card -->
    <div class="flex justify-center mt-10">
        <div class="w-96">
            <x-card 
                title="Write your Journal now!"
                description="View or write your past journal entries."
                image="{{ asset('images/journal.png') }}"
            >
                <a href="{{ route('journal.create') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-center text-white bg-[#004747] rounded-lg">
                    Go to Journal
                </a>
            </x-card>
        </div>
    </div>

    <!-- Insight of the Day -->
    @if($insight)
        <div class="flex justify-center mt-10">
            <div class="w-96">
                <x-card 
                    title="Insight of the Day"
                    :description="$insight->message"
                >
                </x-card>
            </div>
        </div>
    @endif

    <!-- Daily Quests -->
    @if($dailyQuests && $dailyQuests->count() > 0)
        <div class="flex flex-col items-center mt-10 space-y-4">
            @foreach($dailyQuests as $quest)
                <div class="w-96 mb-4 p-4 border rounded bg-gray-100">
                    <h2 class="font-semibold">{{ $quest->title }}</h2>
                    <p class="mb-2">{{ $quest->description }}</p>

                    @if(!$quest->pivot->completed_at)
                        <form method="POST" action="{{ route('quests.complete', $quest->id) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Mark as Completed
                            </button>
                        </form>
                    @else
                        <span class="text-green-600 font-medium">✔ Completed</span>
                    @endif
                </div>
            @endforeach
        </div>
    @endif




</div>
@endsection

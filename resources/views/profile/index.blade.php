@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8 space-y-6">

    @if ($errors->any())
        <div class="mb-4 font-medium text-sm text-white bg-[#002a46] p-4 rounded-lg">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="mb-4 font-medium text-sm text-white bg-[#002a46] p-4 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="p-4 sm:p-8 bg-[#002a46] shadow sm:rounded-lg text-white">
        <div class="max-w-xl mx-auto">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    <!-- Display the user's streak -->
    <div class="p-4 sm:p-8 bg-[#002a46] shadow sm:rounded-lg text-white">
        <div class="max-w-xl mx-auto">
            <h3 class="text-lg font-semibold mb-4">User Streak</h3>
            <p class="text-xl font-bold">
                Streak: {{ $user->streak_days ?? 0 }} days
            </p>
            <p class="text-sm text-gray-300 mt-2">
                Your streak counts how many consecutive days you have selected a persona. Keep it going to earn bonuses!
            </p>
        </div>
    </div>

    <!-- Display User XP -->
    <div class="p-4 sm:p-8 bg-[#002a46] shadow sm:rounded-lg text-white">
        <div class="max-w-xl mx-auto">
            <h3 class="text-lg font-semibold mb-2">Your XP</h3>
            <p class="text-xl font-bold">{{ $userXp }} XP</p>
            <p class="text-sm text-gray-300 mt-2">
                What is XP? XP is a measure of how much you've progressed in the app! You can earn XP by maintaining streaks and journaling. Reach higher XP to unlock achievements.
            </p>
        </div>
    </div>

    <!-- Personas -->
    <div class="p-4 sm:p-8 bg-[#002a46] shadow sm:rounded-lg text-white">
        <div class="max-w-xl mx-auto">
            <h2 class="text-xl font-bold mb-4">Personas</h2>
            @if($user->is_profile_public || auth()->id() === $user->id)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($user->personas as $persona)
                        <div class="bg-[#002a46] border border-[#00bcd4] rounded p-3 text-white">
                            <h3 class="font-bold">{{ $persona->name }}</h3>
                            <p>Level: {{ $persona->pivot->level ?? 1 }}</p>
                            <p>Bond Point: {{ $persona->pivot->bond_points ?? 1 }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p>Profile is private. Persona details are hidden.</p>
            @endif
            <p class="text-sm text-gray-300 mt-2">
                Level up your persona by earning bond points! You can earn bond points by selecting that persona and completing quests for that persona. Bond points are unique to each persona. Reach higher levels to unlock achievements.
            </p>
        </div>
    </div>

    <!-- Achievements -->
    <div class="p-4 sm:p-8 bg-[#002a46] shadow sm:rounded-lg text-white">
        <div class="max-w-xl mx-auto">
            <h2 class="text-xl font-bold mb-4">Achievements</h2>

            @if($user->achievements->isNotEmpty())
                <table class="w-full table-auto border-collapse border text-white rounded-lg overflow-hidden">
                    <thead>
                        <tr>
                            <th class="border px-4 py-2 text-left">Title</th>
                            <th class="border px-4 py-2 text-left">Description</th>
                            <th class="border px-4 py-2 text-left">Unlocked On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($user->achievements as $ach)
                            <tr>
                                <td class="border px-4 py-2">{{ $ach->name }}</td>
                                <td class="border px-4 py-2">{{ $ach->description }}</td>
                                <td class="border px-4 py-2">
                                    {{ $ach->pivot->completed_at ? \Carbon\Carbon::parse($ach->pivot->completed_at)->format('M d, Y') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-300">No achievements unlocked yet.</p>
            @endif
        </div>
    </div>


    <!-- Journals -->
    <div class="p-4 sm:p-8 bg-[#002a46] shadow sm:rounded-lg text-white">
        <div class="max-w-xl mx-auto">
            <h2 class="text-xl font-bold mb-4">Past Journals</h2>
            @if($pastJournals->isEmpty())
                <p>You have no past journals.</p>
            @else
                <div class="space-y-4">
                    @foreach ($pastJournals as $journal)
                        <div class="bg-[#002a46] p-4 rounded-lg shadow text-white border border-white">
                            <div class="text-sm text-gray-400 mb-2">
                                {{ $journal->created_at->format('F j, Y') }}
                            </div>
                            <div class="whitespace-pre-wrap">
                                {{ $journal->content }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Update Password -->
    <div class="p-4 sm:p-8 bg-[#002a46] shadow sm:rounded-lg text-white">
        <div class="max-w-xl mx-auto">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    <!-- Delete Account -->
    <div class="p-4 sm:p-8 bg-[#002a46] shadow sm:rounded-lg text-white">
        <div class="max-w-xl mx-auto">
            @include('profile.partials.delete-user-form')
        </div>
    </div>

</div>
@endsection

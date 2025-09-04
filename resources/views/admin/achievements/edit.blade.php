@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 ">
    <h1 class="text-2xl font-bold mb-4 text-white">Edit Achievement</h1>

    <form action="{{ route('admin.achievements.update', $achievement) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1 text-white">Name</label>
            <input type="text" name="name" class="border p-2 w-full" value="{{ $achievement->name }}" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1 text-white">Description</label>
            <textarea name="description" class="border p-2 w-full">{{ $achievement->description }}</textarea>
        </div>
        <div class="mb-4">
            <label class="block mb-1 text-white">Type</label>
            <select name="type" class="border p-2 w-full" required>
                <option value="xp" {{ $achievement->type=='xp'?'selected':'' }}>XP</option>
                <option value="quest" {{ $achievement->type=='quest'?'selected':'' }}>Quest</option>
                <option value="streak" {{ $achievement->type=='streak'?'selected':'' }}>Streak</option>
                <option value="journal" {{ $achievement->type=='journal'?'selected':'' }}>Journal</option>
                <option value="persona_lvl" {{ $achievement->type=='persona_lvl'?'selected':'' }}>Persona Level</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="block mb-1 text-white">XP Reward / Target</label>
            <input type="number" name="xp_reward" class="border p-2 w-full" value="{{ $achievement->xp_reward }}" min="0">
        </div>
        <div class="mb-4">
            <label class="block mb-1 text-white">Icon (optional)</label>
            <input type="text" name="icon" class="border p-2 w-full" value="{{ $achievement->icon }}">
        </div>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 text-white">
    <h1 class="text-2xl font-bold mb-4">Add Achievement</h1>

    <form action="{{ route('admin.achievements.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block mb-1">Name</label>
            <input type="text" name="name" class="border p-2 w-full" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1">Description</label>
            <textarea name="description" class="border p-2 w-full"></textarea>
        </div>
        <div class="mb-4">
            <label class="block mb-1">Type</label>
            <select name="type" class="border p-2 w-full" required>
                <option value="xp">XP</option>
                <option value="quest">Quest</option>
                <option value="streak">Streak</option>
                <option value="journal">Journal</option>
                <option value="persona_lvl">Persona Level</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="block mb-1">XP Reward / Target</label>
            <input type="number" name="xp_reward" class="border p-2 w-full" min="0">
        </div>
        <div class="mb-4">
            <label class="block mb-1">Icon (optional)</label>
            <input type="text" name="icon" class="border p-2 w-full">
        </div>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Create</button>
    </form>
</div>
@endsection

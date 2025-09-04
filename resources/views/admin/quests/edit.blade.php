@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 max-w-xl">
    <h1 class="text-2xl font-bold mb-4 text-white">Edit Quest</h1>

    <form action="{{ route('admin.quests.update', $quest) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block mb-1 text-white">Title</label>
            <input type="text" name="title" class="w-full border px-3 py-2 rounded" value="{{ old('title', $quest->title) }}">
        </div>

        <div>
            <label class="block mb-1 text-white">Description</label>
            <textarea name="description" class="w-full border px-3 py-2 rounded">{{ old('description', $quest->description) }}</textarea>
        </div>

        <div>
            <label class="block mb-1 text-white">Persona</label>
            <select name="persona_id" class="w-full border px-3 py-2 rounded">
                @foreach($personas as $persona)
                    <option value="{{ $persona->id }}" {{ old('persona_id', $quest->persona_id) == $persona->id ? 'selected' : '' }}>
                        {{ $persona->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex space-x-4">
            <div>
                <label class="block mb-1 text-white">Bond Points</label>
                <input type="number" name="bondpoints_reward" class="border px-3 py-2 rounded" value="{{ old('bondpoints_reward', $quest->bondpoints_reward) }}">
            </div>
        </div>


        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
    </form>
</div>
@endsection

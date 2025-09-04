@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 max-w-xl text-white">
    <h1 class="text-2xl font-bold mb-4">Add New Quest</h1>

    <form action="{{ route('admin.quests.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block mb-1">Title</label>
            <input type="text" name="title" class="w-full border px-3 py-2 rounded" value="{{ old('title') }}">
        </div>

        <div>
            <label class="block mb-1">Description</label>
            <textarea name="description" class="w-full border px-3 py-2 rounded">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block mb-1">Persona</label>
            <select name="persona_id" class="w-full border px-3 py-2 rounded text-black">
                @foreach($personas as $persona)
                    <option value="{{ $persona->id }}" {{ old('persona_id') == $persona->id ? 'selected' : '' }}>
                        {{ $persona->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex space-x-4">
            <div>
                <label class="block mb-1">Bond Points</label>
                <input type="number" name="bondpoints_reward" class="border px-3 py-2 rounded" value="{{ old('bondpoints_reward', 5) }}">
            </div>
        </div>

        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
    </form>
</div>
@endsection

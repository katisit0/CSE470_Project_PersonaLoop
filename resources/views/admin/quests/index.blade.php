@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-white">Quests</h1>
        <a href="{{ route('admin.quests.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Add Quest</a>
    </div>

    <table class="w-full table-auto border bg-white">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Title</th>
                <th class="border px-4 py-2">Persona</th>
                <th class="border px-4 py-2">Bond Points</th>
                <th class="border px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quests as $quest)
                <tr class="hover:bg-gray-50">
                    <td class="border px-4 py-2">{{ $quest->id }}</td>
                    <td class="border px-4 py-2">{{ $quest->title }}</td>
                    <td class="border px-4 py-2">{{ $quest->persona?->name ?? 'N/A' }}</td>
                    <td class="border px-4 py-2">{{ $quest->bondpoints_reward }}</td>
                    <td class="border px-4 py-2 flex space-x-2">
                        <a href="{{ route('admin.quests.edit', $quest) }}" class="px-2 py-1 bg-yellow-400 text-white rounded">Edit</a>
                        <form action="{{ route('admin.quests.destroy', $quest) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

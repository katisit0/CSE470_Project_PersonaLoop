@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4 text-white">Achievements</h1>

    <a href="{{ route('admin.achievements.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Add New Achievement</a>

    @if(session('success'))
        <div class="bg-green-200 p-2 mb-4">{{ session('success') }}</div>
    @endif

    <table class="w-full table-auto border bg-white">
        <thead>
            <tr class="bg-gray-200">
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Name</th>
                <th class="border px-4 py-2">Type</th>
                <th class="border px-4 py-2">XP Reward / Target</th>
                <th class="border px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($achievements as $achievement)
                <tr>
                    <td class="border px-4 py-2">{{ $achievement->id }}</td>
                    <td class="border px-4 py-2">{{ $achievement->name }}</td>
                    <td class="border px-4 py-2">{{ $achievement->type }}</td>
                    <td class="border px-4 py-2">{{ $achievement->xp_reward ?? '-' }}</td>
                    <td class="border px-4 py-2">
                        <a href="{{ route('admin.achievements.edit', $achievement) }}" class="text-blue-500 mr-2">Edit</a>
                        <form action="{{ route('admin.achievements.destroy', $achievement) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

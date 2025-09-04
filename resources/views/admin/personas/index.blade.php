@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 ">
    <h1 class="text-2xl font-bold mb-6 text-white">Manage Personas</h1>

    <a href="{{ route('admin.personas.create') }}" 
       class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block hover:bg-blue-600">
        + Add Persona
    </a>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border border-gray-200 bg-white">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Image</th>
                <th class="border px-4 py-2">Name</th>
                <th class="border px-4 py-2">Description</th>
                <th class="border px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($personas as $persona)
                <tr>
                    <td class="border px-4 py-2">{{ $persona->id }}</td>
                    <td class="border px-4 py-2">
                        @if($persona->image)
                            <img src="{{ asset($persona->image) }}" alt="Persona Image" class="h-12 w-12 object-cover rounded">
                        @else
                            <span class="text-gray-500">No image</span>
                        @endif
                    </td>
                    <td class="border px-4 py-2">{{ $persona->name }}</td>
                    <td class="border px-4 py-2">{{ $persona->description }}</td>
                    <td class="border px-4 py-2 space-x-2">
                        <a href="{{ route('admin.personas.edit', $persona) }}" 
                           class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Edit</a>
                        <form action="{{ route('admin.personas.destroy', $persona) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Are you sure you want to delete this persona?')" 
                                    class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center px-4 py-2 text-gray-500">No personas found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

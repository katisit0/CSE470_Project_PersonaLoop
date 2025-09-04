@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 text-white">
    <h1 class="text-2xl font-bold mb-6">Edit Persona</h1>

    <form action="{{ route('admin.personas.update', $persona) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block mb-1 font-medium">Name</label>
            <input type="text" name="name" value="{{ old('name', $persona->name) }}" 
                class="w-full border px-3 py-2 rounded" required>
        </div>

        <div>
            <label class="block mb-1 font-medium">Description</label>
            <textarea name="description" class="w-full border px-3 py-2 rounded">{{ old('description', $persona->description) }}</textarea>
        </div>

        <div>
            <label class="block mb-1 font-medium">Image</label>
            @if($persona->image)
                <div class="mb-2">
                    <img src="{{ asset($persona->image) }}" alt="Persona Image" class="h-24 rounded">
                </div>
            @endif
            <input type="file" name="image" class="w-full border px-3 py-2 rounded">
        </div>

        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Update</button>
    </form>

</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6 text-white">Add Persona</h1>

    <form action="{{ route('admin.personas.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="block mb-1 font-medium text-white">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" 
                class="w-full border px-3 py-2 rounded text-white placeholder-white" required>
        </div>

        <div>
            <label class="block mb-1 font-medium text-white">Description</label>
            <textarea name="description" class="w-full border px-3 py-2 rounded text-white placeholder-white">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block mb-1 font-medium text-white">Image</label>
            <input type="file" name="image" class="w-full border px-3 py-2 rounded text-white">
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Save</button>
    </form>
</div>
@endsection

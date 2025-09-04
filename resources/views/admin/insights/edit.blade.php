@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4 text-white">Edit Insight</h2>

    <form action="{{ route('admin.insights.update', $insight) }}" method="POST">
        @csrf
        @method('PUT')
        <textarea name="message" class="w-full border p-2 mb-4" required>{{ old('message', $insight->message) }}</textarea>

        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded">Update Insight</button>
        <a href="{{ route('admin.insights.index') }}" class="ml-2 text-white">Cancel</a>
    </form>
</div>
@endsection

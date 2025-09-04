@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 text-white">
    <h2 class="text-2xl font-bold mb-4">Add New Insight</h2>

    <form action="{{ route('admin.insights.store') }}" method="POST">
        @csrf
        <textarea name="message" class="w-full border p-2 mb-4" placeholder="Insight message" required>{{ old('message') }}</textarea>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Create Insight</button>
        <a href="{{ route('admin.insights.index') }}" class="ml-2 text-white-600">Cancel</a>
    </form>
</div>
@endsection

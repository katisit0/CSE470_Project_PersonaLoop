@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4 text-white">Insights</h2>
    <a href="{{ route('admin.insights.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Add New Insight</a>

    @if(session('success'))
        <div class="bg-green-200 p-2 mb-4">{{ session('success') }}</div>
    @endif

    <table class="w-full table-auto border bg-white">
    <thead>
        <tr class="bg-gray-200">
            <th class="border px-4 py-2">ID</th>
            <th class="border px-4 py-2">Message</th>
            <th class="border px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($insights as $insight)
        <tr>
            <td class="border px-4 py-2">{{ $insight->id }}</td>
            <td class="border px-4 py-2">{{ $insight->message }}</td>
            <td class="border px-4 py-2 space-x-2">
                <a href="{{ route('admin.insights.edit', $insight) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                <form action="{{ route('admin.insights.destroy', $insight) }}" method="POST" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-500 text-white px-2 py-1 rounded" onclick="return confirm('Delete this insight?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>


    <div class="mt-4">
        {{ $insights->links() }}
    </div>
</div>
@endsection

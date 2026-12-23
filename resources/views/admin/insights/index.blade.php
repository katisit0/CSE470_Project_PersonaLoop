@extends('layouts.app')

@section('title', 'Insights')

@section('content')
<x-admin.table title="Insights" :columns="['Message']" :create="route('admin.insights.create')">
    @foreach ($insights as $insight)
        <tr>
            <td>{{ $insight->message }}</td>
            <td>
                <div class="actions">
                    <a href="{{ route('admin.insights.edit', $insight) }}" class="btn-quiet">Edit</a>
                    <x-admin.delete-button :action="route('admin.insights.destroy', $insight)" :name="'this insight'" />
                </div>
            </td>
        </tr>
    @endforeach
</x-admin.table>

<div class="mt-4">{{ $insights->links() }}</div>
@endsection

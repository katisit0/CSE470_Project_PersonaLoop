@extends('layouts.app')

@section('title', 'Quests')

@section('content')
<x-admin.table title="Quests" :columns="['Title', 'Persona', 'Bond points']" :create="route('admin.quests.create')">
    @foreach ($quests as $quest)
        <tr>
            <td>{{ $quest->title }}</td>
            <td>{{ $quest->persona?->name ?? '-' }}</td>
            <td>{{ $quest->bondpoints_reward }}</td>
            <td>
                <div class="actions">
                    <a href="{{ route('admin.quests.edit', $quest) }}" class="btn-quiet">Edit</a>
                    <x-admin.delete-button :action="route('admin.quests.destroy', $quest)" :name="$quest->title" />
                </div>
            </td>
        </tr>
    @endforeach
</x-admin.table>
@endsection

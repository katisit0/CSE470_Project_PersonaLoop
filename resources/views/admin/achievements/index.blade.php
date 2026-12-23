@extends('layouts.app')

@section('title', 'Achievements')

@section('content')
<x-admin.table title="Achievements" :columns="['Name', 'Type', 'Target']" :create="route('admin.achievements.create')">
    @foreach ($achievements as $achievement)
        <tr>
            <td>{{ $achievement->name }}</td>
            <td>{{ App\Models\Achievement::TYPES[$achievement->type] ?? $achievement->type }}</td>
            <td>{{ $achievement->xp_reward ?? '-' }}</td>
            <td>
                <div class="actions">
                    <a href="{{ route('admin.achievements.edit', $achievement) }}" class="btn-quiet">Edit</a>
                    <x-admin.delete-button :action="route('admin.achievements.destroy', $achievement)" :name="$achievement->name" />
                </div>
            </td>
        </tr>
    @endforeach
</x-admin.table>
@endsection

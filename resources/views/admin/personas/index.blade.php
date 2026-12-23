@extends('layouts.app')

@section('title', 'Personas')

@section('content')
<x-admin.table title="Personas" :columns="['Image', 'Name', 'Description']" :create="route('admin.personas.create')">
    @foreach ($personas as $persona)
        <tr>
            <td>@if ($persona->image) <img src="{{ asset($persona->image) }}" alt="" class="h-12 w-12 min-w-12 rounded-full object-cover"> @endif</td>
            <td>{{ $persona->name }}</td>
            <td>{{ $persona->description }}</td>
            <td>
                <div class="actions">
                    <a href="{{ route('admin.personas.edit', $persona) }}" class="btn-quiet">Edit</a>
                    <x-admin.delete-button :action="route('admin.personas.destroy', $persona)" :name="$persona->name" />
                </div>
            </td>
        </tr>
    @endforeach
</x-admin.table>
@endsection

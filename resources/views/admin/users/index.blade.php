@extends('layouts.app')

@section('title', 'Users')

@section('content')
<x-admin.table title="Users" :columns="['Name', 'Email', 'Role']" :create="route('admin.users.create')">
    @foreach ($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ ucfirst($user->role) }}</td>
            <td>
                <div class="actions">
                    @unless ($user->isAdmin())
                        <form action="{{ route('admin.users.makeAdmin', $user) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-quiet">Make admin</button>
                        </form>
                    @endunless
                    <x-admin.delete-button :action="route('admin.users.destroy', $user)" :name="$user->name" />
                </div>
            </td>
        </tr>
    @endforeach
</x-admin.table>
@endsection

@extends('layouts.app')

@section('content')
<div class="container mx-auto max-w-md px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Add User</h1>

    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <div class="mb-4">
            <label>Name</label>
            <input type="text" name="name" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label>Email</label>
            <input type="email" name="email" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label>Password</label>
            <input type="password" name="password" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label>Role</label>
            <select name="role" class="w-full border px-3 py-2 rounded">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
        </div>


        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Add user')

@section('content')
<x-admin.form title="Add user" :action="route('admin.users.store')" :back="route('admin.users.index')">
    <x-admin.field name="name" label="Name" required />
    <x-admin.field name="email" label="Email" type="email" required />
    <x-admin.field name="password" label="Password" type="password" minlength="8" autocomplete="new-password" required />
    <x-admin.field name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" required />
    <x-admin.field name="role" label="Role" :options="['user' => 'User', 'admin' => 'Admin']" />
</x-admin.form>
@endsection

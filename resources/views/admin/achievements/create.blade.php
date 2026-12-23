@extends('layouts.app')

@section('title', 'Add achievement')

@section('content')
<x-admin.form title="Add achievement" :action="route('admin.achievements.store')" :back="route('admin.achievements.index')">
    <x-admin.field name="name" label="Name" required />
    <x-admin.field name="description" label="Description" type="textarea" />
    <x-admin.field name="type" label="Type" :options="App\Models\Achievement::TYPES" required />
    <x-admin.field name="xp_reward" label="Target" type="number" min="0" hint="The number to reach, for example 50 XP or a 3-day streak." />
    <x-admin.field name="icon" label="Icon (optional)" />
</x-admin.form>
@endsection

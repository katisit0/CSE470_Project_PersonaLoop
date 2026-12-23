@extends('layouts.app')

@section('title', 'Edit achievement')

@section('content')
<x-admin.form title="Edit achievement" :action="route('admin.achievements.update', $achievement)" method="PUT" :back="route('admin.achievements.index')">
    <x-admin.field name="name" label="Name" :value="$achievement->name" required />
    <x-admin.field name="description" label="Description" type="textarea" :value="$achievement->description" />
    <x-admin.field name="type" label="Type" :options="App\Models\Achievement::TYPES" :value="$achievement->type" required />
    <x-admin.field name="xp_reward" label="Target" type="number" min="0" :value="$achievement->xp_reward" hint="The number to reach, for example 50 XP or a 3-day streak." />
    <x-admin.field name="icon" label="Icon (optional)" :value="$achievement->icon" />
</x-admin.form>
@endsection

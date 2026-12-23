@extends('layouts.app')

@section('title', 'Edit quest')

@section('content')
<x-admin.form title="Edit quest" :action="route('admin.quests.update', $quest)" method="PUT" :back="route('admin.quests.index')">
    <x-admin.field name="title" label="Title" :value="$quest->title" required />
    <x-admin.field name="description" label="Description" type="textarea" :value="$quest->description" required />
    <x-admin.field name="persona_id" label="Persona" :options="$personas->pluck('name', 'id')" :value="$quest->persona_id" required />
    <x-admin.field name="bondpoints_reward" label="Bond points" type="number" min="0" :value="$quest->bondpoints_reward" required />
</x-admin.form>
@endsection

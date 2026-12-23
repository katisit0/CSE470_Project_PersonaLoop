@extends('layouts.app')

@section('title', 'Add quest')

@section('content')
<x-admin.form title="Add quest" :action="route('admin.quests.store')" :back="route('admin.quests.index')">
    <x-admin.field name="title" label="Title" required />
    <x-admin.field name="description" label="Description" type="textarea" required />
    <x-admin.field name="persona_id" label="Persona" :options="$personas->pluck('name', 'id')" required />
    <x-admin.field name="bondpoints_reward" label="Bond points" type="number" min="0" :value="5" required />
</x-admin.form>
@endsection

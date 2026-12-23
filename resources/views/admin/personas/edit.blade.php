@extends('layouts.app')

@section('title', 'Edit persona')

@section('content')
<x-admin.form title="Edit persona" :action="route('admin.personas.update', $persona)" method="PUT" :back="route('admin.personas.index')">
    <x-admin.field name="name" label="Name" :value="$persona->name" required />
    <x-admin.field name="description" label="Description" type="textarea" :value="$persona->description" required />
    <x-admin.field name="image" label="Image" type="file" accept="image/png,image/jpeg" hint="PNG or JPG, up to 2 MB." />
</x-admin.form>
@endsection

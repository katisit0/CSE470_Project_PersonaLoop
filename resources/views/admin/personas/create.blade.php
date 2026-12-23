@extends('layouts.app')

@section('title', 'Add persona')

@section('content')
<x-admin.form title="Add persona" :action="route('admin.personas.store')" :back="route('admin.personas.index')">
    <x-admin.field name="name" label="Name" required />
    <x-admin.field name="description" label="Description" type="textarea" required />
    <x-admin.field name="image" label="Image" type="file" accept="image/png,image/jpeg" hint="PNG or JPG, up to 2 MB." />
</x-admin.form>
@endsection

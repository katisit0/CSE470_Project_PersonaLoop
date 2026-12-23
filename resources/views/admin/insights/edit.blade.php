@extends('layouts.app')

@section('title', 'Edit insight')

@section('content')
<x-admin.form title="Edit insight" :action="route('admin.insights.update', $insight)" method="PUT" :back="route('admin.insights.index')">
    <x-admin.field name="message" label="Message" type="textarea" maxlength="1000" :value="$insight->message" required />
</x-admin.form>
@endsection

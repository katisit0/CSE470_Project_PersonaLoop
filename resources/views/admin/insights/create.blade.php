@extends('layouts.app')

@section('title', 'Add insight')

@section('content')
<x-admin.form title="Add insight" :action="route('admin.insights.store')" :back="route('admin.insights.index')">
    <x-admin.field name="message" label="Message" type="textarea" maxlength="1000" required />
</x-admin.form>
@endsection

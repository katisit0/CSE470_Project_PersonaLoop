@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4">Welcome, {{ auth()->user()->name }}!</h2>
    <p class="mb-4">You have admin access.</p>

    
</div>
@endsection

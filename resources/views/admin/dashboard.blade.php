@extends('layouts.app')

@section('content')
<div class="flex flex-col min-h-screen z ">
    <div class="container mx-auto px-4 py-8 flex-grow">
        <h1 class="text-3xl font-bold text-gray-800 mb-8 text-white">Admin Dashboard</h1>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <a href="{{ route('admin.achievements.index') }}" 
               class="block p-6 bg-white rounded-lg shadow-md hover:shadow-lg transition duration-300">
                <h2 class="text-xl font-semibold text-blue-600 mb-2">Manage Achievements</h2>
                <p class="text-gray-600">Create, edit, or remove user achievements.</p>
            </a>

            <a href="{{ route('admin.insights.index') }}" 
               class="block p-6 bg-white rounded-lg shadow-md hover:shadow-lg transition duration-300">
                <h2 class="text-xl font-semibold text-green-600 mb-2">Manage Insights</h2>
                <p class="text-gray-600">Add or edit daily insights for users.</p>
            </a>

            <a href="{{ route('admin.personas.index') }}" 
               class="block p-6 bg-white rounded-lg shadow-md hover:shadow-lg transition duration-300">
                <h2 class="text-xl font-semibold text-purple-600 mb-2">Manage Personas</h2>
                <p class="text-gray-600">Create and update personas available to users.</p>
            </a>

            <a href="{{ route('admin.quests.index') }}" 
               class="block p-6 bg-white rounded-lg shadow-md hover:shadow-lg transition duration-300">
                <h2 class="text-xl font-semibold text-red-600 mb-2">Manage Quests</h2>
                <p class="text-gray-600">Add, edit, and remove quests for users.</p>
            </a>

            <a href="{{ route('admin.users.index') }}" 
               class="block p-6 bg-white rounded-lg shadow-md hover:shadow-lg transition duration-300">
                <h2 class="text-xl font-semibold text-yellow-600 mb-2">Manage Users</h2>
                <p class="text-gray-600">Add, edit, and make admin from users.</p>
            </a>

        </div>
    </div>
</div>
@endsection

@props(['persona'])

<div {{ $attributes->merge(['class' => 'panel flex flex-col items-center p-6 text-center']) }}>
    <img src="{{ asset($persona->image) }}" alt="" class="mb-4 h-28 w-28 rounded-full object-cover shadow-lg">
    <h2 class="text-xl font-semibold">{{ $persona->name }}</h2>
    <p class="mt-1 text-gray-300">{{ $persona->description }}</p>

    {{ $slot }}
</div>

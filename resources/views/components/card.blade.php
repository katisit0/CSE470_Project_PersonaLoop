@props(['title' => 'Card Title', 'description' => 'Card description goes here.', 'image' => null])

<div {{ $attributes->merge(['class' => 'rounded-lg shadow-xl p-6 bg-[#002a46] border-2 border-[#00bcd4] ring-2 ring-offset-2 ring-offset-[#002a46] ring-[#002a46] text-white transition duration-300 hover:bg-[#00bcd4] hover:-translate-y-1 transform']) }}>
    @if($image)
        <figure class="px-6 pt-6">
            <img src="{{ $image }}" alt="{{ $title }}" class="rounded-xl shadow-lg mx-auto" />
        </figure>
    @endif

    <div class="card-body text-center mt-4">
        <h2 class="card-title text-xl font-semibold mb-2">{{ $title }}</h2>
        <p class="mb-4 font-serif italic">{{ $description }}</p>

        <div class="card-actions justify-center">
            {{ $slot }}
        </div>
    </div>
</div>

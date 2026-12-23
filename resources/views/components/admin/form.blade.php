@props(['title', 'action', 'back', 'method' => 'POST'])

<div class="panel mx-auto max-w-xl p-6">
    <h1 class="mb-6 text-2xl font-bold">{{ $title }}</h1>

    <form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method($method)

        {{ $slot }}

        <div class="flex gap-3">
            <button type="submit" class="btn">Save</button>
            <a href="{{ $back }}" class="btn-quiet">Cancel</a>
        </div>
    </form>
</div>

@props(['title', 'columns', 'create'])

<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-3xl font-bold">{{ $title }}</h1>
    <a href="{{ $create }}" class="btn">Add {{ strtolower(Str::singular($title)) }}</a>
</div>

<div class="panel overflow-x-auto">
    <table class="admin-table">
        <thead>
            <tr>
                @foreach ($columns as $column)
                    <th scope="col">{{ $column }}</th>
                @endforeach
                <th scope="col"><span class="sr-only">Actions</span></th>
            </tr>
        </thead>
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>

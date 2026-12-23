@extends('layouts.app')

@section('title', 'Journal')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <section class="panel p-6">
        <h1 class="text-2xl font-bold">Today's journal</h1>

        @if ($wroteToday)
            <p class="mt-2 text-gray-300">You have written today. Come back tomorrow!</p>
        @else
            <form method="POST" action="{{ route('journal.store') }}" class="mt-4">
                @csrf
                <label for="content" class="sr-only">Journal entry</label>
                <textarea id="content" name="content" rows="8" maxlength="10000" required
                    placeholder="Write about your day, your thoughts, or anything you like...">{{ old('content') }}</textarea>
                <x-input-error :messages="$errors->get('content')" class="mt-2" />

                <button type="submit" class="btn mt-4">Save and earn {{ App\Models\Journal::XP_REWARD }} XP</button>
            </form>
        @endif
    </section>

    <section class="panel p-6">
        <h2 class="text-xl font-semibold">Past entries</h2>

        <div class="mt-4 space-y-4">
            @forelse ($pastJournals as $journal)
                <article class="rounded-lg bg-night p-4">
                    <time datetime="{{ $journal->created_at->toDateString() }}" class="text-sm text-gray-400">{{ $journal->created_at->format('F j, Y') }}</time>
                    <p class="mt-1 whitespace-pre-wrap break-words">{{ $journal->content }}</p>
                </article>
            @empty
                <p class="text-gray-300">Nothing here yet. Write your first entry above.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection

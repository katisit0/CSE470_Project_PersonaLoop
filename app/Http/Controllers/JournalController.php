<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use App\Services\AchievementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class JournalController extends Controller
{
    public function create(Request $request): View
    {
        $journals = $request->user()->journals()->latest()->get();

        return view('journal.create', [
            'pastJournals' => $journals,
            'wroteToday' => $journals->contains(fn (Journal $journal) => $journal->created_at->isToday()),
        ]);
    }

    public function store(Request $request, AchievementService $achievements): RedirectResponse
    {
        $validated = $request->validate([
            'content' => 'required|string|max:10000',
        ]);

        $user = $request->user();

        if ($user->journals()->whereDate('created_at', today())->exists()) {
            return back()->with('error', 'You have already written a journal today.');
        }

        DB::transaction(function () use ($user, $validated, $achievements) {
            $user->journals()->create([
                'content' => $validated['content'],
                'xp_awarded' => Journal::XP_REWARD,
            ]);
            $user->increment('xp', Journal::XP_REWARD);

            $achievements->check($user, 'xp');
            $achievements->check($user, 'journal');
        });

        return redirect()->route('journal.create')
            ->with('success', 'Journal saved. You earned '.Journal::XP_REWARD.' XP!');
    }
}

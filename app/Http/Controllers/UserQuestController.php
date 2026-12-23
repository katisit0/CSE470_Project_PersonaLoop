<?php

namespace App\Http\Controllers;

use App\Models\Quest;
use App\Services\DailyQuestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserQuestController extends Controller
{
    public function complete(Request $request, Quest $quest, DailyQuestService $quests): RedirectResponse
    {
        if (! $quests->complete($request->user(), $quest)) {
            return back()->with('error', 'Quest not found or already completed.');
        }

        return back()->with('success', "Quest completed. You earned {$quest->bondpoints_reward} bond points!");
    }
}

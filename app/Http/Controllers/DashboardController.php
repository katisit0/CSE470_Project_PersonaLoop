<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Persona;
use App\Models\Insight;
use App\Http\Controllers\UserQuestController;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = now()->toDateString();

        // --- Get today's selected persona ---
        $persona = $user->selectedPersona();

        // --- Get user's XP ---
        $userXp = $user->xp ?? 0;

        // --- Insight of the Day ---
        if (session()->has('daily_insight_id_'.$today)) {
            $insightId = session()->get('daily_insight_id_'.$today);
            $insight = Insight::find($insightId);

            if (!$insight) {
                $insight = Insight::inRandomOrder()->first();
                if ($insight) session()->put('daily_insight_id_'.$today, $insight->id);
            }
        } else {
            $insight = Insight::inRandomOrder()->first();
            if ($insight) session()->put('daily_insight_id_'.$today, $insight->id);
        }

        // --- Assign daily quests if user has none today ---
        $existingQuests = $user->quests()
                               ->wherePivot('completed_at', null)
                               ->orWherePivot('completed_at', $today)
                               ->count();

        if ($existingQuests < 2 && $persona) {
            // Static method call since UserQuestController::assignDailyQuests is static
            UserQuestController::assignDailyQuests($user);
        }

        // --- Fetch daily quests for display ---
        $dailyQuests = $user->quests()
                            ->wherePivot('completed_at', null)
                            ->orWherePivot('completed_at', $today)
                            ->get();

        return view('dashboard', compact('persona', 'userXp', 'insight', 'dailyQuests'));
    }
}

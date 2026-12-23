<?php

namespace App\Http\Controllers;

use App\Models\Insight;
use App\Services\DailyQuestService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, DailyQuestService $quests): View
    {
        $user = $request->user();

        return view('dashboard', [
            'user' => $user,
            'persona' => $user->selectedPersona(),
            'insight' => $this->insightOfTheDay($request),
            'dailyQuests' => $quests->forToday($user),
            'wroteJournalToday' => $user->journals()->whereDate('created_at', today())->exists(),
        ]);
    }

    /**
     * A random insight that stays the same for the rest of the day.
     */
    private function insightOfTheDay(Request $request): ?Insight
    {
        $key = 'daily_insight_id_'.today()->toDateString();
        $insight = Insight::find($request->session()->get($key)) ?? Insight::inRandomOrder()->first();

        $request->session()->put($key, $insight?->id);

        return $insight;
    }
}

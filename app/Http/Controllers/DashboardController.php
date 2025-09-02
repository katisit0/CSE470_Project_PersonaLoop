<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\Persona;
use App\Models\UserPersona;
use App\Models\Insight;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get the persona selected *today*
        $persona = $user->selectedPersona();

        // Get the user's XP
        $userXp = $user->xp ?? 0;


        
        // --- Insight of the Day ---
        $today = now()->format('Y-m-d');

        if (session()->has('daily_insight_id_'.$today)) { //checking if theres already an insight in the session
            $insightId = session()->get('daily_insight_id_'.$today);
            $insight = Insight::find($insightId);

            if (!$insight) { //if not taile notun insight select and store it in session
                $insight = Insight::inRandomOrder()->first();
                if ($insight) {
                    session()->put('daily_insight_id_'.$today, $insight->id);
                }
            }
        } else { //if theres no session key for today
            $insight = Insight::inRandomOrder()->first();
            if ($insight) {
                session()->put('daily_insight_id_'.$today, $insight->id);
            }
        }


        return view('dashboard', compact('persona', 'userXp', 'insight'));
    }
}

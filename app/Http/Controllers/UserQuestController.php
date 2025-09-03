<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Quest;
use Carbon\Carbon;

class UserQuestController extends Controller
{
    public static function assignDailyQuests($user)
    {
        $today = Carbon::today()->toDateString();

        // Check if user already has 2 quests today
        $assignedTodayCount = $user->quests()
            ->wherePivot('completed_at', $today)
            ->count();

        if ($assignedTodayCount >= 2) {
            return;
        }

        $selectedPersona = $user->selectedPersona();
        if (!$selectedPersona) return;

        // Get quests for this persona not already assigned to the user
        $availableQuests = Quest::where('persona_id', $selectedPersona->id)
            ->whereDoesntHave('users', function($query) use ($user, $today) {
                $query->where('user_id', $user->id)
                    ->where('completed_at', $today);
            })
            ->inRandomOrder()
            ->limit(2 - $assignedTodayCount)
            ->get();

        foreach ($availableQuests as $quest) {
            $user->quests()->attach($quest->id, [
                'completed_at' => null,
                'bondpoints_earned' => 0,
            ]);
        }
    }


    public function complete($questId)
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();

        // Find the quest for this user
        $quest = $user->quests()
                    ->wherePivot('quest_id', $questId)
                    ->wherePivot('completed_at', null)
                    ->first();

        if (!$quest) {
            return back()->with('error', 'Quest not found or already completed.');
        }

        // Award bond points in user_quest pivot
        $bondpoints = $quest->bondpoints_reward;

        $user->quests()->updateExistingPivot($questId, [
            'completed_at' => $today,
            'bondpoints_earned' => $bondpoints,
        ]);

        // Also update bondpoints in user_persona
        $personaSelection = $user->personaSelections()
                                ->whereDate('created_at', $today)
                                ->first();

        if ($personaSelection) {
            // Update bondpoints on the user_persona record
            $selectedPersona = $user->selectedPersona();
            $userPersona = \App\Models\UserPersona::where('user_id', $user->id)
                                      ->where('persona_id', $selectedPersona->id)
                                      ->first();

            if ($userPersona) {
                $userPersona->bond_points += $bondpoints;
                $userPersona->save();

                app('App\Http\Controllers\PersonaLevelController')->checkAndLevelUp($user->id, $selectedPersona->id);
            }

            $achievementController = app('App\Http\Controllers\AchievementController');
            $achievementController->checkAchievements($user, 'persona_lvl');

        }

        return back()->with('success', 'Quest marked as completed! Bond points awarded.');
    }

}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserPersona;
use App\Models\Persona;
use App\Models\User;

class PersonaLevelController extends Controller
{
    // BP thresholds for leveling
    protected $levelThresholds = [
        1 => 0,
        2 => 10,
        3 => 50,
        4 => 100,
        5 => 150,
        6 => 200,
        7 => 250,
        8 => 300,
        9 => 350,
        10 => 400,
    ];

    /**
     * Check if a user_persona should level up
     *
     * @param int $userId
     * @param int $personaId
     */
    public function checkAndLevelUp($userId, $personaId)
    {
        // Fetch the user_persona record
        $userPersona = UserPersona::where('user_id', $userId)
                                  ->where('persona_id', $personaId)
                                  ->first();

        if (!$userPersona) {
            return;
        }

        $currentBP = $userPersona->bond_points ?? 0;
        $currentLevel = $userPersona->level ?? 1;

        // Determine new level based on BP thresholds
        $newLevel = $currentLevel;
        foreach ($this->levelThresholds as $level => $thresholdBP) {
            if ($currentBP >= $thresholdBP) {
                $newLevel = $level;
            }
        }

        // Update level if it has increased
        if ($newLevel > $currentLevel) {
            $userPersona->level = $newLevel;
            $userPersona->save();

            $user = $userPersona->user; // get the User model
            $achievementController = app('App\Http\Controllers\AchievementController');
            $achievementController->checkAchievements($user, 'persona_lvl');
        }
    }

}

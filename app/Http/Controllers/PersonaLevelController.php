<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserPersona;
use App\Models\Persona;
use App\Models\User; // for notifications, if needed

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

            // Trigger a notification for this user/persona
            $this->notifyUserLevelUp($userPersona->user_id, $userPersona->persona_id, $newLevel);
        }
    }

    /**
     * Notify user of persona level-up
     *
     * @param int $userId
     * @param int $personaId
     * @param int $newLevel
     */
    protected function notifyUserLevelUp($userId, $personaId, $newLevel)
    {
        // Placeholder: implement your notification logic here
        // Example: use Laravel notifications or in-app alert
        // $user = User::find($userId);
        // $persona = Persona::find($personaId);
        // $user->notify(new PersonaLevelUpNotification($persona, $newLevel));
    }
}

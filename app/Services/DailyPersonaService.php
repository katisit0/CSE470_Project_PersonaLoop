<?php

namespace App\Services;

use App\Models\Persona;
use App\Models\PersonaSelection;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DailyPersonaService
{
    private const BOND_POINTS = 10;

    private const BASE_XP = 10;

    /** Extra XP for each day the streak has lasted beyond the first. */
    private const STREAK_BONUS_XP = 2;

    public function __construct(
        private AchievementService $achievements,
        private BondService $bonds,
    ) {}

    /**
     * Record today's persona, then update the streak, XP and bond.
     */
    public function select(User $user, Persona $persona): PersonaSelection
    {
        return DB::transaction(function () use ($user, $persona) {
            $selection = $user->personaSelections()->create([
                'persona_id' => $persona->id,
                'selected_at' => today(),
                'bondpoints_earned' => self::BOND_POINTS,
            ]);

            $streak = $user->currentStreak();
            $xp = self::BASE_XP + ($streak - 1) * self::STREAK_BONUS_XP;

            $selection->update(['xp_earned' => $xp]);
            $user->update(['streak_days' => $streak]);
            $user->increment('xp', $xp);

            $this->bonds->award($user, $persona, self::BOND_POINTS)
                ->update(['date' => today(), 'last_selected_at' => now()]);

            $this->achievements->check($user, 'streak');
            $this->achievements->check($user, 'xp');

            return $selection;
        });
    }
}

<?php

namespace App\Services;

use App\Models\Persona;
use App\Models\User;
use App\Models\UserPersona;

class BondService
{
    /** Bond points needed to reach each level. */
    public const LEVELS = [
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

    public function __construct(private AchievementService $achievements) {}

    /**
     * Give the user bond points with a persona and level the persona up if it has earned enough.
     */
    public function award(User $user, Persona $persona, int $points): UserPersona
    {
        $bond = UserPersona::firstOrCreate(
            ['user_id' => $user->id, 'persona_id' => $persona->id],
            ['date' => today()],
        )->refresh();

        $bond->increment('bond_points', $points);

        $level = self::levelFor($bond->bond_points);

        if ($level > $bond->level) {
            $bond->update(['level' => $level]);
            $this->achievements->check($user, 'persona_lvl');
        }

        return $bond;
    }

    public static function levelFor(int $bondPoints): int
    {
        return array_key_last(array_filter(self::LEVELS, fn (int $needed) => $bondPoints >= $needed)) ?? 1;
    }
}

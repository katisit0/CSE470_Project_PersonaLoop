<?php

namespace App\Services;

use App\Models\Achievement;
use App\Models\User;

class AchievementService
{
    /** A quest achievement without a target is unlocked by completing this quest. */
    public const HYDRATION_QUEST = 'Drink a Glass of Water';

    /**
     * Unlock every achievement of the given type that the user has now reached.
     */
    public function check(User $user, string $type): void
    {
        $locked = Achievement::where('type', $type)
            ->whereDoesntHave('users', fn ($query) => $query->whereKey($user->id))
            ->get();

        if ($locked->isEmpty()) {
            return;
        }

        $progress = $this->progress($user, $type);

        foreach ($locked as $achievement) {
            $reached = $achievement->xp_reward === null
                ? $type === 'quest' && $this->hasCompletedHydrationQuest($user)
                : $progress >= $achievement->xp_reward;

            if ($reached) {
                $user->achievements()->syncWithoutDetaching([
                    $achievement->id => ['completed_at' => now()],
                ]);
            }
        }
    }

    private function progress(User $user, string $type): int
    {
        return match ($type) {
            'xp' => $user->xp,
            'streak' => $user->streak_days,
            'journal' => $user->journals()->count(),
            'persona_lvl' => (int) $user->userPersonas()->max('level'),
            'quest' => $user->quests()->wherePivotNotNull('completed_at')->count(),
        };
    }

    private function hasCompletedHydrationQuest(User $user): bool
    {
        return $user->quests()
            ->where('title', self::HYDRATION_QUEST)
            ->wherePivotNotNull('completed_at')
            ->exists();
    }
}

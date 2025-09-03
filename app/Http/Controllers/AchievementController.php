<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Achievement;
use Carbon\Carbon;

class AchievementController extends Controller
{
    /**
     * Main entry point to check achievements by type
     */
    public function checkAchievements(User $user, $type)
    {
        switch ($type) {
            case 'xp':
                $this->checkXpAchievements($user);
                break;
            case 'quest':
                $this->checkQuestAchievements($user);
                break;
            case 'streak':
                $this->checkStreakAchievements($user);
                break;
            case 'journal':
                $this->checkJournalAchievements($user);
                break;
            case 'persona_lvl':
                $this->checkPersonaLevelAchievements($user);
                break;
            default:
                return;
        }
    }

    /**
     * XP achievements: reach certain XP levels
     */
    protected function checkXpAchievements(User $user)
    {
        $achievements = Achievement::where('type', 'xp')
            ->whereDoesntHave('users', fn($q) => $q->where('user_id', $user->id))
            ->get();

        foreach ($achievements as $achievement) {
            // Example: target XP is stored in xp_reward for XP-type achievements
            // You can set xp_reward = 100, 200, 500 etc. in your achievements table
            if ($user->xp >= $achievement->xp_reward) {
                $this->unlockAchievement($user, $achievement);
            }
        }
    }

    /**
     * Quest achievements: complete certain quests
     */
    protected function checkQuestAchievements(User $user)
    {
        $achievements = Achievement::where('type', 'quest')
            ->whereDoesntHave('users', fn($q) => $q->where('user_id', $user->id))
            ->get();

        foreach ($achievements as $achievement) {
            // Example: unlock achievement for completing "Drinking Water" quest
            $completedDrinkingWaterQuest = $user->quests()
                ->where('name', 'Drink a Glass of Water') // Name of the quest in your quest table
                ->wherePivotNotNull('completed_at')
                ->exists();

            if ($completedDrinkingWaterQuest) {
                $this->unlockAchievement($user, $achievement);
            }
        }
    }

    /**
     * Streak achievements: reach certain streak numbers
     */
    protected function checkStreakAchievements(User $user)
    {
        $achievements = Achievement::where('type', 'streak')
            ->whereDoesntHave('users', fn($q) => $q->where('user_id', $user->id))
            ->get();

        foreach ($achievements as $achievement) {
            // Example: target streak is stored in xp_reward for streak-type achievements
            // e.g., 3 days, 7 days, 14 days
            if ($user->streak_days >= $achievement->xp_reward) {
                $this->unlockAchievement($user, $achievement);
            }
        }
    }

    /**
     * Journal achievements: complete a certain number of journals
     */
    protected function checkJournalAchievements(User $user)
    {
        $achievements = Achievement::where('type', 'journal')
            ->whereDoesntHave('users', fn($q) => $q->where('user_id', $user->id))
            ->get();

        foreach ($achievements as $achievement) {
            // Example: unlock after completing 5 journals
            $completedJournals = $user->journals()->count();

            if ($completedJournals >= $achievement->xp_reward) {
                $this->unlockAchievement($user, $achievement);
            }
        }
    }

    /**
     * Persona level achievements: reach certain persona levels
     */
    protected function checkPersonaLevelAchievements(User $user)
    {
        $achievements = Achievement::where('type', 'persona_lvl')
            ->whereDoesntHave('users', fn($q) => $q->where('user_id', $user->id))
            ->get();

        foreach ($achievements as $achievement) {
            // Example: target persona level stored in xp_reward
            // e.g., level 10, level 15 etc.
            $meetsLevel = $user->personas()
                ->wherePivot('level', '>=', $achievement->xp_reward)
                ->exists();

            if ($meetsLevel) {
                $this->unlockAchievement($user, $achievement);
            }
        }
    }

    /**
     * Unlock an achievement for the user and trigger notification
     */
    protected function unlockAchievement(User $user, Achievement $achievement)
    {
    
        $user->achievements()->attach($achievement->id, [
            'completed_at' => now()
        ]);
    }

}

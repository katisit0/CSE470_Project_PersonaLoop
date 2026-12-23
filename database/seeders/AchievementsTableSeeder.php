<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Seeder;

class AchievementsTableSeeder extends Seeder
{
    public function run()
    {
        $achievements = [
            // XP Achievements
            [
                'name' => 'Getting Started',
                'description' => 'Reach 50 XP',
                'type' => 'xp',
                'xp_reward' => 50,
                'icon' => 'mdi-star',
            ],
            [
                'name' => 'Intermediate',
                'description' => 'Reach 150 XP',
                'type' => 'xp',
                'xp_reward' => 150,
                'icon' => 'mdi-star-half',
            ],
            [
                'name' => 'Master',
                'description' => 'Reach 500 XP',
                'type' => 'xp',
                'xp_reward' => 500,
                'icon' => 'mdi-star-circle',
            ],

            // Quest Achievements
            [
                'name' => 'Hydration Hero',
                'description' => 'Complete the "Drink a Glass of Water" quest',
                'type' => 'quest',
                'xp_reward' => null,
                'icon' => 'mdi-water',
            ],

            // Streak Achievements
            [
                'name' => '3-Day Streak',
                'description' => 'Maintain a 3-day streak',
                'type' => 'streak',
                'xp_reward' => 3,
                'icon' => 'mdi-fire',
            ],
            [
                'name' => '7-Day Streak',
                'description' => 'Maintain a 7-day streak',
                'type' => 'streak',
                'xp_reward' => 7,
                'icon' => 'mdi-fire-circle',
            ],

            // Journal Achievements
            [
                'name' => '5 Journals Completed',
                'description' => 'Complete 5 journal entries',
                'type' => 'journal',
                'xp_reward' => 5,
                'icon' => 'mdi-book-open',
            ],
            [
                'name' => '10 Journals Completed',
                'description' => 'Complete 10 journal entries',
                'type' => 'journal',
                'xp_reward' => 10,
                'icon' => 'mdi-book-multiple',
            ],

            // Persona Level Achievements
            [
                'name' => 'Level 5 Persona',
                'description' => 'Reach level 5 with any persona',
                'type' => 'persona_lvl',
                'xp_reward' => 5,
                'icon' => 'mdi-account-star',
            ],
            [
                'name' => 'Level 10 Persona',
                'description' => 'Reach level 10 with any persona',
                'type' => 'persona_lvl',
                'xp_reward' => 10,
                'icon' => 'mdi-account-crown',
            ],
        ];

        foreach ($achievements as $achievement) {
            Achievement::updateOrCreate(
                ['name' => $achievement['name']],
                $achievement
            );
        }
    }
}

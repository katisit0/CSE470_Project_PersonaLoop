<?php

namespace Database\Seeders;

use App\Models\Journal;
use App\Models\Persona;
use App\Models\User;
use App\Services\AchievementService;
use App\Services\DailyPersonaService;
use App\Services\DailyQuestService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Two accounts to try the app with. The password of both is "password".
 */
class DemoSeeder extends Seeder
{
    private const DAYS = [
        ['Relaxed', 'Slow morning, long walk by the lake. Wrote a plan for the week and stuck to the first item.'],
        ['Energetic', 'Finished the database assignment early and still had energy for a workout.'],
        ['Happy', 'Met old friends for tea. We laughed so much that my face hurts.'],
        ['Sad', 'Missed the bus and the lab did not go well. Calling a friend helped more than I expected.'],
        ['Energetic', 'Back on track. Drank enough water for once and solved the bug from yesterday.'],
    ];

    public function run(
        DailyPersonaService $dailyPersona,
        DailyQuestService $dailyQuests,
        AchievementService $achievements,
    ): void {
        if (User::where('email', 'demo@example.com')->exists()) {
            return;
        }

        User::factory()->create(['name' => 'Admin', 'email' => 'admin@example.com', 'role' => 'admin']);
        $user = User::factory()->create(['name' => 'Demo User', 'email' => 'demo@example.com'])->refresh();

        // Play through the last five days, leaving today open for whoever logs in
        foreach (self::DAYS as $index => [$persona, $entry]) {
            Carbon::setTestNow(now()->startOfDay()->subDays(count(self::DAYS) - $index)->addHours(20));

            $dailyPersona->select($user, Persona::firstWhere('name', $persona));

            foreach ($dailyQuests->forToday($user) as $quest) {
                $dailyQuests->complete($user, $quest);
            }

            $user->journals()->create(['content' => $entry, 'xp_awarded' => Journal::XP_REWARD]);
            $user->increment('xp', Journal::XP_REWARD);
            $achievements->check($user, 'xp');
            $achievements->check($user, 'journal');

            Carbon::setTestNow();
        }
    }
}

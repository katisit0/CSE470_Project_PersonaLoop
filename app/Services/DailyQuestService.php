<?php

namespace App\Services;

use App\Models\Quest;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class DailyQuestService
{
    private const QUESTS_PER_DAY = 2;

    public function __construct(
        private AchievementService $achievements,
        private BondService $bonds,
    ) {}

    /**
     * Today's quests. They are picked at random from today's persona on the first visit of the day.
     *
     * @return Collection<int, Quest>
     */
    public function forToday(User $user): Collection
    {
        $persona = $user->selectedPersona();

        if ($persona && $this->assignedToday($user)->doesntExist()) {
            $picked = $persona->quests()->inRandomOrder()->limit(self::QUESTS_PER_DAY)->pluck('id');
            $user->quests()->attach($picked, ['assigned_date' => today()->toDateString()]);
        }

        return $this->assignedToday($user)->get();
    }

    /**
     * Complete one of today's quests and award its bond points.
     *
     * @return bool false if it is not one of today's open quests
     */
    public function complete(User $user, Quest $quest): bool
    {
        return DB::transaction(function () use ($user, $quest) {
            $updated = $this->assignedToday($user)
                ->wherePivotNull('completed_at')
                ->updateExistingPivot($quest->id, [
                    'completed_at' => today()->toDateString(),
                    'bondpoints_earned' => $quest->bondpoints_reward,
                ]);

            if (! $updated) {
                return false;
            }

            if ($quest->persona) {
                $this->bonds->award($user, $quest->persona, $quest->bondpoints_reward);
            }

            $this->achievements->check($user, 'quest');

            return true;
        });
    }

    private function assignedToday(User $user): BelongsToMany
    {
        return $user->quests()->wherePivot('assigned_date', today()->toDateString());
    }
}

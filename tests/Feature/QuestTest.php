<?php

namespace Tests\Feature;

use App\Models\Persona;
use App\Models\Quest;
use App\Models\User;
use App\Services\AchievementService;
use App\Services\DailyPersonaService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function userWithPersona(string $persona = 'Energetic'): User
    {
        $user = User::factory()->create()->refresh();
        app(DailyPersonaService::class)->select($user, Persona::firstWhere('name', $persona));

        return $user;
    }

    private function questsShownTo(User $user)
    {
        return $this->actingAs($user)->get('/dashboard')->assertOk()->viewData('dailyQuests');
    }

    public function test_no_quests_are_given_before_a_persona_is_chosen(): void
    {
        $this->assertCount(0, $this->questsShownTo(User::factory()->create()));
    }

    public function test_two_quests_of_the_persona_are_given_and_stay_the_same_all_day(): void
    {
        $user = $this->userWithPersona('Sad');

        $quests = $this->questsShownTo($user);

        $this->assertCount(2, $quests);
        $this->assertSame(['Sad'], $quests->pluck('persona.name')->unique()->all());
        $this->assertEquals($quests->modelKeys(), $this->questsShownTo($user)->modelKeys());
    }

    public function test_users_only_see_their_own_quests(): void
    {
        $other = $this->userWithPersona('Angry');
        foreach ($this->questsShownTo($other) as $quest) {
            $this->post("/quests/{$quest->id}/complete");
        }

        $quests = $this->questsShownTo($this->userWithPersona('Happy'));

        $this->assertCount(2, $quests);
        $this->assertSame(['Happy'], $quests->pluck('persona.name')->unique()->all());
    }

    public function test_unfinished_quests_do_not_pile_up(): void
    {
        $user = $this->userWithPersona('Sad');
        $this->questsShownTo($user);

        $this->travel(1)->days();
        app(DailyPersonaService::class)->select($user, Persona::firstWhere('name', 'Happy'));
        $quests = $this->questsShownTo($user);

        $this->assertCount(2, $quests);
        $this->assertSame(['Happy'], $quests->pluck('persona.name')->unique()->all());
    }

    public function test_completing_a_quest_gives_bond_points_once(): void
    {
        $user = $this->userWithPersona();
        $quest = $this->questsShownTo($user)->first();

        $this->post("/quests/{$quest->id}/complete")->assertSessionHas('success');
        $this->post("/quests/{$quest->id}/complete")->assertSessionHas('error');

        $this->assertSame(15, $user->userPersonas()->sole()->bond_points);
        $this->assertCount(2, $this->questsShownTo($user));
    }

    public function test_a_quest_that_was_not_assigned_cannot_be_completed(): void
    {
        $user = $this->userWithPersona();
        $quest = Quest::whereNotIn('id', $this->questsShownTo($user)->modelKeys())->first();

        $this->post("/quests/{$quest->id}/complete")->assertSessionHas('error');

        $this->assertSame(10, $user->userPersonas()->sole()->bond_points);
    }

    public function test_repeating_a_quest_on_another_day_keeps_its_history(): void
    {
        $user = $this->userWithPersona();
        $quest = $this->questsShownTo($user)->first();
        $this->post("/quests/{$quest->id}/complete");
        $firstDay = today()->toDateString();

        $this->travel(1)->days();
        $user->quests()->attach($quest, ['assigned_date' => today()->toDateString()]);
        $this->post("/quests/{$quest->id}/complete")->assertSessionHas('success');

        $this->assertSame(
            [$firstDay, today()->toDateString()],
            $user->quests()->whereKey($quest->id)->get()->pluck('pivot.completed_at')->sort()->values()->all(),
        );
    }

    public function test_drinking_water_unlocks_hydration_hero(): void
    {
        $user = $this->userWithPersona();
        $quest = Quest::firstWhere('title', AchievementService::HYDRATION_QUEST);
        $user->quests()->attach($quest, ['assigned_date' => today()->toDateString()]);

        $this->actingAs($user)->post("/quests/{$quest->id}/complete");

        $this->assertTrue($user->achievements()->where('name', 'Hydration Hero')->exists());
    }
}

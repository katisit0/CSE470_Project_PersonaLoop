<?php

namespace Tests\Feature;

use App\Models\Persona;
use App\Models\User;
use App\Services\BondService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PersonaSelectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function choose(User $user, string $persona)
    {
        return $this->actingAs($user)->post('/select-persona', [
            'persona_id' => Persona::firstWhere('name', $persona)->id,
        ]);
    }

    public function test_choosing_a_persona_gives_xp_and_bond_points(): void
    {
        $user = User::factory()->create();

        $this->choose($user, 'Happy')->assertRedirect('/dashboard')->assertSessionHas('success');

        $user->refresh();
        $bond = $user->userPersonas()->sole();
        $this->assertSame('Happy', $user->selectedPersona()->name);
        $this->assertSame([10, 1], [$user->xp, $user->streak_days]);
        $this->assertSame([10, 2], [$bond->bond_points, $bond->level]);
    }

    public function test_only_one_persona_can_be_chosen_per_day(): void
    {
        $user = User::factory()->create();

        $this->choose($user, 'Happy');
        $this->choose($user, 'Sad')->assertSessionHas('error');

        $this->assertSame('Happy', $user->selectedPersona()->name);
        $this->assertSame(10, $user->refresh()->xp);
    }

    public function test_a_streak_adds_bonus_xp_and_unlocks_an_achievement(): void
    {
        $user = User::factory()->create();

        foreach (['Happy', 'Sad', 'Happy'] as $persona) {
            $this->choose($user, $persona);
            $this->travel(1)->days();
        }

        $user->refresh();
        $this->assertSame(3, $user->streak_days);
        $this->assertSame(10 + 12 + 14, $user->xp);
        $this->assertTrue($user->achievements()->where('name', '3-Day Streak')->exists());
    }

    public function test_missing_a_day_resets_the_streak(): void
    {
        $user = User::factory()->create();

        $this->choose($user, 'Happy');
        $this->travel(1)->days();
        $this->assertSame(1, $user->currentStreak());

        $this->travel(1)->days();
        $this->assertSame(0, $user->currentStreak());

        $this->choose($user, 'Happy');
        $this->assertSame(1, $user->refresh()->streak_days);
    }

    public function test_reaching_level_five_unlocks_an_achievement(): void
    {
        $user = User::factory()->create();

        app(BondService::class)->award($user, Persona::first(), 149);
        $this->assertFalse($user->achievements()->where('name', 'Level 5 Persona')->exists());

        app(BondService::class)->award($user, Persona::first(), 1);
        $this->assertTrue($user->achievements()->where('name', 'Level 5 Persona')->exists());
    }
}

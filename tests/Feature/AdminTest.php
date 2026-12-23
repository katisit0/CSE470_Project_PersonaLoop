<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Insight;
use App\Models\Persona;
use App\Models\Quest;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::firstWhere('email', 'admin@example.com');
    }

    public function test_only_admins_can_open_the_admin_panel(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
        $this->actingAs($this->admin)->get('/admin')->assertOk();
    }

    public function test_every_admin_page_opens(): void
    {
        $this->actingAs($this->admin);

        foreach (['insights' => Insight::class, 'quests' => Quest::class, 'achievements' => Achievement::class, 'personas' => Persona::class] as $path => $model) {
            $this->get("/admin/$path")->assertOk();
            $this->get("/admin/$path/create")->assertOk();
            $this->get("/admin/$path/{$model::first()->id}/edit")->assertOk();
        }

        $this->get('/admin/users')->assertOk();
        $this->get('/admin/users/create')->assertOk();
    }

    public function test_a_quest_can_be_created_changed_and_deleted(): void
    {
        $this->actingAs($this->admin);
        $data = ['title' => 'Water a plant', 'description' => 'Any plant.', 'bondpoints_reward' => 7, 'persona_id' => Persona::first()->id];

        $this->post('/admin/quests', $data)->assertRedirect('/admin/quests');
        $quest = Quest::firstWhere('title', 'Water a plant');

        $this->put("/admin/quests/{$quest->id}", ['bondpoints_reward' => 9] + $data)->assertRedirect('/admin/quests');
        $this->assertSame(9, $quest->refresh()->bondpoints_reward);

        $this->delete("/admin/quests/{$quest->id}");
        $this->assertModelMissing($quest);
    }

    public function test_an_achievement_can_be_created_without_a_target(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/achievements', ['name' => 'Mystery', 'type' => 'quest', 'xp_reward' => null])
            ->assertRedirect('/admin/achievements');

        $this->assertDatabaseHas('achievements', ['name' => 'Mystery', 'xp_reward' => null]);
    }

    public function test_users_can_be_promoted_and_deleted_but_admins_cannot_delete_themselves(): void
    {
        $user = User::factory()->create();
        $this->actingAs($this->admin);

        $this->patch("/admin/users/{$user->id}/make-admin");
        $this->assertTrue($user->refresh()->isAdmin());

        $this->delete("/admin/users/{$user->id}");
        $this->assertModelMissing($user);

        $this->delete("/admin/users/{$this->admin->id}")->assertSessionHas('error');
        $this->assertModelExists($this->admin);
    }
}

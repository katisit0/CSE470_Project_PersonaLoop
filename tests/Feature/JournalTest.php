<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JournalTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_journal_gives_xp_once_per_day(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/journal', ['content' => 'A good day.'])->assertSessionHas('success');
        $this->post('/journal', ['content' => 'Again.'])->assertSessionHas('error');

        $this->assertSame(['A good day.'], $user->journals()->pluck('content')->all());
        $this->assertSame(15, $user->refresh()->xp);
        $this->get('/journal')->assertOk()->assertSee('A good day.');
    }

    public function test_an_empty_journal_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())->post('/journal', ['content' => ''])->assertSessionHasErrors('content');
    }

    public function test_journals_are_private(): void
    {
        User::factory()->create()->journals()->create(['content' => 'My secret']);

        $this->actingAs(User::factory()->create())->get('/journal')->assertDontSee('My secret');
    }

    public function test_five_journals_unlock_achievements(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::factory()->create();

        for ($day = 1; $day <= 5; $day++) {
            $this->actingAs($user)->post('/journal', ['content' => "Day $day"]);
            $this->travel(1)->days();
        }

        $this->assertEqualsCanonicalizing(
            ['Getting Started', '5 Journals Completed'],
            $user->achievements()->pluck('name')->all(),
        );
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeding_twice_changes_nothing(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::firstWhere('email', 'demo@example.com');
        $before = [$user->xp, $user->journals()->count(), User::count(), $user->currentStreak()];

        $this->seed(DatabaseSeeder::class);
        $user->refresh();

        $this->assertSame([145, 5, 2, 5], $before);
        $this->assertSame($before, [$user->xp, $user->journals()->count(), User::count(), $user->currentStreak()]);
        $this->assertNull($user->selectedPersona());
    }
}

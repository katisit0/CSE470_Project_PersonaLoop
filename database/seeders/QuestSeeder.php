<?php

namespace Database\Seeders;

use App\Models\Persona;
use App\Models\Quest;
use App\Services\AchievementService;
use Illuminate\Database\Seeder;

class QuestSeeder extends Seeder
{
    public function run(): void
    {
        $quests = [
            'Happy' => [
                'Sing a Happy Song' => 'Lift your mood by singing your favorite happy song.',
                'Compliment Someone' => 'Give a genuine compliment to someone around you.',
                'Dance for 5 Minutes' => 'Put on a happy song and dance for at least 5 minutes.',
                'Write a Gratitude Note' => 'Write down 3 things you are grateful for today.',
                'Share a Joke' => 'Make someone smile by sharing a funny joke.',
            ],
            'Sad' => [
                'Call a Friend' => 'Reach out to a friend and have a positive conversation.',
                'Watch a Funny Video' => 'Lift your mood by watching a short funny video.',
                'Go for a Short Walk' => 'Step outside and walk for at least 10 minutes.',
                'Write a Positive Note' => 'Write one positive thought about yourself today.',
                'Listen to Uplifting Music' => 'Play your favorite uplifting song to boost your mood.',
            ],
            'Angry' => [
                'Do Breathing Exercises' => 'Take 5 minutes to focus on deep breathing and calm down.',
                'Stretch for 5 Minutes' => 'Release tension by stretching your body.',
                'Write Down Your Feelings' => 'Journal what is making you angry to release negative energy.',
                'Take a Short Walk' => 'Go for a 10-minute walk to clear your mind.',
                'Listen to Calm Music' => 'Play soothing music to help relax your mood.',
            ],
            'Relaxed' => [
                'Meditate for 5 Minutes' => 'Relax your mind with a short meditation session.',
                'Read a Short Article' => 'Spend a few minutes reading something informative.',
                'Write a Positive Thought' => 'Jot down one uplifting thought about today.',
                'Plan Your Day' => 'Write down a short plan for your tasks to stay productive.',
                'Share a Fun Fact' => 'Tell someone an interesting fact to spark curiosity.',
            ],
            'Energetic' => [
                'Do a Quick Workout' => 'Do 5 minutes of light exercise to energize yourself.',
                AchievementService::HYDRATION_QUEST => 'Hydrate to maintain energy and alertness.',
                'Do 10 Jumping Jacks' => 'Quick exercise to boost energy.',
                'Try a Brain Teaser' => 'Solve a small puzzle to stimulate your mind.',
                'Listen to Upbeat Music' => 'Play energetic music to boost your mood and focus.',
            ],
        ];

        foreach ($quests as $persona => $personaQuests) {
            $personaId = Persona::where('name', $persona)->value('id');

            foreach ($personaQuests as $title => $description) {
                Quest::updateOrCreate(['title' => $title], [
                    'description' => $description,
                    'bondpoints_reward' => 5,
                    'persona_id' => $personaId,
                ]);
            }
        }
    }
}

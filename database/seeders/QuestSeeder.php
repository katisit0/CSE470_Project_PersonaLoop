<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quest;

class QuestSeeder extends Seeder
{
    public function run()
    {
        $quests = [
            // Happy Persona (id=1)
            ['title' => 'Sing a Happy Song', 'description' => 'Lift your mood by singing your favorite happy song.', 'bondpoints_reward' => 5, 'persona_id' => 1],
            ['title' => 'Compliment Someone', 'description' => 'Give a genuine compliment to someone around you.', 'bondpoints_reward' => 5, 'persona_id' => 1],
            ['title' => 'Dance for 5 Minutes', 'description' => 'Put on a happy song and dance for at least 5 minutes.', 'bondpoints_reward' => 5, 'persona_id' => 1],
            ['title' => 'Write a Gratitude Note', 'description' => 'Write down 3 things you are grateful for today.', 'bondpoints_reward' => 5, 'persona_id' => 1],
            ['title' => 'Share a Joke', 'description' => 'Make someone smile by sharing a funny joke.', 'bondpoints_reward' => 5, 'persona_id' => 1],

            // Sad Persona (id=2)
            ['title' => 'Call a Friend', 'description' => 'Reach out to a friend and have a positive conversation.', 'bondpoints_reward' => 5, 'persona_id' => 2],
            ['title' => 'Watch a Funny Video', 'description' => 'Lift your mood by watching a short funny video.', 'bondpoints_reward' => 5, 'persona_id' => 2],
            ['title' => 'Go for a Short Walk', 'description' => 'Step outside and walk for at least 10 minutes.', 'bondpoints_reward' => 5, 'persona_id' => 2],
            ['title' => 'Write a Positive Note', 'description' => 'Write one positive thought about yourself today.', 'bondpoints_reward' => 5, 'persona_id' => 2],
            ['title' => 'Listen to Uplifting Music', 'description' => 'Play your favorite uplifting song to boost your mood.', 'bondpoints_reward' => 5, 'persona_id' => 2],

            // Angry Persona (id=3)
            ['title' => 'Do Breathing Exercises', 'description' => 'Take 5 minutes to focus on deep breathing and calm down.', 'bondpoints_reward' => 5, 'persona_id' => 3],
            ['title' => 'Stretch for 5 Minutes', 'description' => 'Release tension by stretching your body.', 'bondpoints_reward' => 5, 'persona_id' => 3],
            ['title' => 'Write Down Your Feelings', 'description' => 'Journal what is making you angry to release negative energy.', 'bondpoints_reward' => 5, 'persona_id' => 3],
            ['title' => 'Take a Short Walk', 'description' => 'Go for a 10-minute walk to clear your mind.', 'bondpoints_reward' => 5, 'persona_id' => 3],
            ['title' => 'Listen to Calm Music', 'description' => 'Play soothing music to help relax your mood.', 'bondpoints_reward' => 5, 'persona_id' => 3],

            // Relaxed Persona (id=4)
            ['title' => 'Do a Quick Workout', 'description' => 'Do 5 minutes of light exercise to energize yourself.', 'bondpoints_reward' => 5, 'persona_id' => 4],
            ['title' => 'Drink a Glass of Water', 'description' => 'Hydrate to maintain energy and alertness.', 'bondpoints_reward' => 5, 'persona_id' => 4],
            ['title' => 'Plan Your Day', 'description' => 'Write down a short plan for your tasks to stay productive.', 'bondpoints_reward' => 5, 'persona_id' => 4],
            ['title' => 'Try a Brain Teaser', 'description' => 'Solve a small puzzle to stimulate your mind.', 'bondpoints_reward' => 5, 'persona_id' => 4],
            ['title' => 'Listen to Upbeat Music', 'description' => 'Play energetic music to boost your mood and focus.', 'bondpoints_reward' => 5, 'persona_id' => 4],

            // Energetic Persona (id=5)
            ['title' => 'Meditate for 5 Minutes', 'description' => 'Relax your mind with a short meditation session.', 'bondpoints_reward' => 5, 'persona_id' => 5],
            ['title' => 'Read a Short Article', 'description' => 'Spend a few minutes reading something informative.', 'bondpoints_reward' => 5, 'persona_id' => 5],
            ['title' => 'Write a Positive Thought', 'description' => 'Jot down one uplifting thought about today.', 'bondpoints_reward' => 5, 'persona_id' => 5],
            ['title' => 'Do 10 Jumping Jacks', 'description' => 'Quick exercise to boost energy.', 'bondpoints_reward' => 5, 'persona_id' => 5],
            ['title' => 'Share a Fun Fact', 'description' => 'Tell someone an interesting fact to spark curiosity.', 'bondpoints_reward' => 5, 'persona_id' => 5],
        ];

        foreach ($quests as $quest) {
            Quest::create($quest);
        }
    }
}

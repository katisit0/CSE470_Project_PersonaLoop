<?php

namespace Database\Seeders;

use App\Models\Insight;
use Illuminate\Database\Seeder;

class InsightSeeder extends Seeder
{
    public function run(): void
    {
        $insights = [
            'Believe in yourself; even the smallest steps can move mountains.',
            'Every day is a blank page in the story of your life. Take the pen in your hand, write boldly, and create moments that you will be proud of.',
            'With great power comes great responsibility. — Uncle Ben, Spider-Man',
            'Consistency beats intensity. Small, daily actions compound over time into remarkable results.',
            'Your mindset shapes your reality. Focus on solutions rather than problems, and watch how your perspective changes.',
            'Believe in the you that believes in yourself! — Kamina, Gurren Lagann',
            'Kindness is a ripple that spreads far beyond your reach. A small act of compassion today can create joy in ways you may never see.',
            'Failures are lessons in disguise. Each mistake is a teacher guiding you toward better choices next time.',
            'Gratitude turns ordinary moments into joy. Focus on what you have rather than what you lack.',
            'Dreams need action to come alive. Take steps every day, no matter how small, to turn your aspirations into reality.',
        ];

        foreach ($insights as $message) {
            Insight::firstOrCreate(['message' => $message]);
        }
    }
}

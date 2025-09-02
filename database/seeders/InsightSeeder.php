<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Insight;


class InsightSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $insights = [
        [
            'message' => 'Believe in yourself; even the smallest steps can move mountains. — Confucius',
        ],
        [
            'message' => 'Every day is a blank page in the story of your life. Take the pen in your hand, write boldly, and create moments that you will be proud of. — Ralph Waldo Emerson',
        ],
        [
            'message' => 'With great power comes great responsibility. — Uncle Ben',
        ],
        [
            'message' => 'Consistency beats intensity. Even small, daily actions compound over time to create remarkable results that effort alone cannot achieve. — James Clear',
        ],
        [
            'message' => 'Your mindset shapes your reality. Choose positivity, focus on solutions rather than problems, and watch how your perspective transforms your world. — Tony Robbins',
        ],
        [
            'message' => 'Believe in the you that believes in yourself! — Kamina, Gurren Lagann',
        ],
        [
            'message' => 'Kindness is a ripple that spreads far beyond your reach. A small act of compassion today can inspire change and create joy in ways you may never see. — Mahatma Gandhi',
        ],
        [
            'message' => 'Failures are lessons in disguise. Each mistake is a teacher guiding you toward wisdom, resilience, and the clarity to make better choices next time. — Oprah Winfrey',
        ],
        [
            'message' => 'Gratitude turns ordinary moments into joy. When you focus on what you have rather than what you lack, life becomes richer, fuller, and more meaningful. — Melody Beattie',
        ],
        [
            'message' => 'Dreams need action to come alive. Vision alone is not enough—take steps every day, no matter how small, to turn your aspirations into reality. — Les Brown',
        ],
    ];


        foreach ($insights as $insight) {
            Insight::create($insight);
        }
    }
}

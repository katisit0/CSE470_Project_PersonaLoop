<?php

namespace Database\Seeders;

use App\Models\Persona;
use Illuminate\Database\Seeder;

class PersonaSeeder extends Seeder
{
    public function run(): void
    {
        $personas = [
            'Happy' => 'A cheerful and optimistic persona.',
            'Sad' => 'A calm and reflective persona.',
            'Angry' => 'A fiery and intense persona.',
            'Relaxed' => 'A peaceful and easygoing persona.',
            'Energetic' => 'A lively and enthusiastic persona.',
        ];

        foreach ($personas as $name => $description) {
            Persona::updateOrCreate(['name' => $name], [
                'description' => $description,
                'image' => 'images/'.strtolower($name).'.png',
                'unlock_condition' => 'default',
            ]);
        }
    }
}

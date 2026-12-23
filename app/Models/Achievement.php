<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    public const TYPES = [
        'xp' => 'XP',
        'quest' => 'Quests',
        'streak' => 'Streak',
        'journal' => 'Journals',
        'persona_lvl' => 'Persona level',
    ];

    protected $fillable = [
        'name',
        'description',
        'icon',
        'type',
        'xp_reward',
    ];

    // Users who unlocked this achievement
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_achievements')
            ->withPivot('completed_at')
            ->withTimestamps();
    }
}

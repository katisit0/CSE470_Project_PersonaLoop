<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quest extends Model
{
    protected $fillable = [
        'title',
        'description',
        'bondpoints_reward',
        'is_daily',
        'persona_id',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    // A quest can be completed by many users
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_quest')
                    ->withPivot('completed_at')
                    ->withTimestamps();
    }
}

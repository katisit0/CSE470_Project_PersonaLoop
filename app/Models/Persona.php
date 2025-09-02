<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{

    protected $fillable = ['name', 'description', 'image', 'unlock_condition',];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_persona')
            ->withPivot('xp', 'level', 'is_unlocked', 'last_selected_at', 'bond_points')
            ->withTimestamps();
    }


    public function selections()
    {
        return $this->hasMany(PersonaSelection::class);
    }

    public function quests()
    {
        return $this->hasMany(Quest::class);
    }
}

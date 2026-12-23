<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{
    public const XP_REWARD = 15;

    protected $fillable = ['user_id', 'content', 'xp_awarded'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

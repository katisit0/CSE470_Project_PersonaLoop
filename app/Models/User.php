<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'xp',
        'is_profile_public',
        'streak_days',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_profile_public' => 'boolean',
        ];
    }

    // Every persona the user has bonded with, with its level and bond points
    public function personas()
    {
        return $this->belongsToMany(Persona::class, 'user_persona')
            ->withPivot('level', 'date', 'is_unlocked', 'last_selected_at', 'bond_points')
            ->withTimestamps();
    }

    public function userPersonas()
    {
        return $this->hasMany(UserPersona::class);
    }

    // One row per day on which the user chose a persona
    public function personaSelections()
    {
        return $this->hasMany(PersonaSelection::class);
    }

    public function selectedPersona(): ?Persona
    {
        return $this->personaSelections()
            ->whereDate('selected_at', today())
            ->with('persona')
            ->first()
            ?->persona;
    }

    /**
     * Number of days in a row with a chosen persona, up to today.
     * A streak stays alive until a whole day has been missed.
     */
    public function currentStreak(): int
    {
        $days = $this->personaSelections()->pluck('selected_at')
            ->map(fn ($date) => Carbon::parse($date)->toDateString())
            ->flip();

        $day = $days->has(today()->toDateString()) ? today() : today()->subDay();

        for ($streak = 0; $days->has($day->toDateString()); $streak++) {
            $day = $day->subDay();
        }

        return $streak;
    }

    public function journals()
    {
        return $this->hasMany(Journal::class);
    }

    public function achievements()
    {
        return $this->belongsToMany(Achievement::class, 'user_achievements')
            ->withTimestamps()
            ->withPivot('completed_at');
    }

    public function quests()
    {
        return $this->belongsToMany(Quest::class, 'user_quest')
            ->withPivot('assigned_date', 'completed_at', 'bondpoints_earned');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}

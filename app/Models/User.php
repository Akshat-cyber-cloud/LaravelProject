<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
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
        'role',
        'onboarding_completed',
        'grade',
        'preferred_language',
        'subject_interests',
        'diagnosed_difficulties',
        'learning_style',
        'attention_span_preference',
        'tech_comfort',
        'who_are_you',
        'domain',
        'xp',
        'streak',
        'level',
        'last_active_at',
        'active_theme',
        'unlocked_themes',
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
            'password' => 'hashed',
            'unlocked_themes' => 'array',
        ];
    }

    public function remedialPaths(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(RemedialPath::class);
    }
}

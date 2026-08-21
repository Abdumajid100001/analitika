<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'registration_status', 'study_language', 'school_id', 'approved_at', 'onboarding_seen', 'access_message'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function reports()
    {
        return $this->hasMany(LibraryReport::class);
    }

    public function libraryProfile()
    {
        return $this->hasOne(LibraryProfile::class);
    }

    public function libraryStatistic()
    {
        return $this->hasOne(LibraryStatistic::class);
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'approved_at' => 'datetime',
            'onboarding_seen' => 'boolean',
            'password' => 'hashed',
        ];
    }
}

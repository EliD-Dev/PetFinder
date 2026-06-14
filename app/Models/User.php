<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Jetstream\HasTeams;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasProfilePhoto;
    use HasTeams;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'phone',
        'bio',
        'address',
        'city',
        'profile_photo_path',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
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
            'is_admin' => 'boolean',
        ];
    }

    /**
     * Check if the user is an admin.
     */
    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    /**
     * Get user stats for dashboard.
     */
    public function getDashboardStats(): array
    {
        return [
            'total_reports' => $this->reports()->count(),
            'active_reports' => $this->reports()->where('status', 'active')->count(),
            'resolved_reports' => $this->reports()->where('status', 'resolved')->count(),
            'adoption_requests' => $this->adoptionRequests()->count(),
            'pending_adoptions' => $this->adoptionRequests()->where('status', 'pending')->count(),
            'animals_count' => $this->animals()->count(),
        ];
    }

    // ========== PetFinder Relationships ==========

    /**
     * Get the animals created by this user.
     */
    public function animals(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Animal::class);
    }

    /**
     * Get the reports created by this user.
     */
    public function reports(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Get the adoption requests made by this user.
     */
    public function adoptionRequests(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AdoptionRequest::class);
    }

    /**
     * Get the animals favorited by this user.
     */
    public function favoriteAnimals(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Animal::class, 'favorites')->withTimestamps();
    }

    /**
     * Get the shelters owned by this user.
     */
    public function shelters(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Shelter::class);
    }
}


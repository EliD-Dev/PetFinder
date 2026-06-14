<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdoptionRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'animal_id',
        'user_id',
        'status',
        'motivation',
        'living_situation',
        'has_garden',
        'has_other_pets',
        'other_pets_description',
        'has_children',
        'experience_with_animals',
        'housing_type',
        'landlord_agreement',
        'veterinarian_info',
        'admin_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'has_garden' => 'boolean',
        'has_other_pets' => 'boolean',
        'has_children' => 'boolean',
        'landlord_agreement' => 'boolean',
        'reviewed_at' => 'datetime',
    ];

    // ========== Relationships ==========

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // ========== Scopes ==========

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeReviewing($query)
    {
        return $query->where('status', 'reviewing');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeForAnimal($query, int $animalId)
    {
        return $query->where('animal_id', $animalId);
    }

    // ========== Accessors ==========

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'En attente',
            'reviewing' => 'En cours d\'examen',
            'approved' => 'Approuvee',
            'rejected' => 'Refusee',
            'cancelled' => 'Annulee',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'warning',
            'reviewing' => 'primary',
            'approved' => 'success',
            'rejected' => 'danger',
            'cancelled' => 'secondary',
            default => 'secondary',
        };
    }

    public function getHousingTypeLabelAttribute(): string
    {
        return match ($this->housing_type) {
            'apartment' => 'Appartement',
            'house' => 'Maison',
            'farm' => 'Ferme',
            default => $this->housing_type ?? 'Non specifie',
        };
    }

    // ========== Methods ==========

    public function approve(User $reviewer, ?string $notes = null): void
    {
        $this->update([
            'status' => 'approved',
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
            'admin_notes' => $notes,
        ]);

        // Mark animal as adopted
        $this->animal->update([
            'status' => 'adopted',
            'adopted_at' => now(),
        ]);
    }

    public function reject(User $reviewer, ?string $notes = null): void
    {
        $this->update([
            'status' => 'rejected',
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
            'admin_notes' => $notes,
        ]);
    }

    public function cancel(): void
    {
        $this->update(['status' => 'cancelled']);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }
}

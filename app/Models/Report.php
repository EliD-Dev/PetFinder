<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

class Report extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    /**
     * Get the indexable data array for the model.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'status' => $this->status,
            'city' => $this->city,
            'location_address' => $this->location_address,
        ];
    }

    protected $fillable = [
        'type',
        'status',
        'title',
        'description',
        'latitude',
        'longitude',
        'location_address',
        'city',
        'postal_code',
        'event_date',
        'contact_name',
        'contact_phone',
        'contact_email',
        'contact_public',
        'photos',
        'animal_id',
        'user_id',
        'matched_report_id',
        'resolved_at',
        'views_count',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'event_date' => 'datetime',
        'contact_public' => 'boolean',
        'photos' => 'array',
        'resolved_at' => 'datetime',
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

    public function matchedReport(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'matched_report_id');
    }

    // ========== Scopes ==========

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeLost($query)
    {
        return $query->where('type', 'lost');
    }

    public function scopeFound($query)
    {
        return $query->where('type', 'found');
    }

    public function scopeSighting($query)
    {
        return $query->where('type', 'sighting');
    }

    public function scopeNearby($query, float $latitude, float $longitude, float $radiusKm = 25)
    {
        $haversine = "(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))))";

        return $query->selectRaw("*, {$haversine} AS distance", [$latitude, $longitude, $latitude])
            ->whereRaw("{$haversine} <= ?", [$latitude, $longitude, $latitude, $radiusKm])
            ->orderBy('distance');
    }

    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('event_date', '>=', now()->subDays($days));
    }

    // ========== Accessors ==========

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'lost' => 'Animal perdu',
            'found' => 'Animal trouve',
            'sighting' => 'Signalement',
            default => $this->type,
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'active' => 'Actif',
            'resolved' => 'Resolu',
            'cancelled' => 'Annule',
            default => $this->status,
        };
    }

    public function getTypeColorAttribute(): string
    {
        return match ($this->type) {
            'lost' => 'danger',
            'found' => 'success',
            'sighting' => 'warning',
            default => 'secondary',
        };
    }

    // ========== Methods ==========

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function markAsResolved(): void
    {
        $this->update([
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);
    }

    public function matchWith(Report $report): void
    {
        $this->update(['matched_report_id' => $report->id]);
        $report->update(['matched_report_id' => $this->id]);
    }
}

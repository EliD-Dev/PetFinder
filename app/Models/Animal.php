<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Laravel\Scout\Searchable;

class Animal extends Model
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
            'name' => $this->name,
            'species' => $this->species,
            'breed' => $this->breed,
            'description' => $this->description,
            'gender' => $this->gender,
            'size' => $this->size,
            'status' => $this->status,
        ];
    }

    protected $fillable = [
        'name',
        'slug',
        'species',
        'breed',
        'gender',
        'age_category',
        'age_years',
        'age_months',
        'color',
        'size',
        'weight',
        'description',
        'distinctive_features',
        'status',
        'is_sterilized',
        'is_vaccinated',
        'is_microchipped',
        'microchip_number',
        'photos',
        'primary_photo',
        'latitude',
        'longitude',
        'location_description',
        'shelter_id',
        'user_id',
        'found_at',
        'lost_at',
        'adopted_at',
    ];

    protected $casts = [
        'photos' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_sterilized' => 'boolean',
        'is_vaccinated' => 'boolean',
        'is_microchipped' => 'boolean',
        'found_at' => 'datetime',
        'lost_at' => 'datetime',
        'adopted_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($animal) {
            if (empty($animal->slug)) {
                $animal->slug = Str::slug($animal->name ?: 'animal') . '-' . Str::random(6);
            }
        });
    }

    // ========== Relationships ==========

    public function shelter(): BelongsTo
    {
        return $this->belongsTo(Shelter::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function adoptionRequests(): HasMany
    {
        return $this->hasMany(AdoptionRequest::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    // ========== Scopes ==========

    public function scopeLost($query)
    {
        return $query->where('status', 'lost');
    }

    public function scopeFound($query)
    {
        return $query->where('status', 'found');
    }

    public function scopeAdoptable($query)
    {
        return $query->where('status', 'adoptable');
    }

    public function scopeBySpecies($query, string $species)
    {
        return $query->where('species', $species);
    }

    public function scopeNearby($query, float $latitude, float $longitude, float $radiusKm = 25)
    {
        $haversine = "(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))))";

        return $query->selectRaw("*, {$haversine} AS distance", [$latitude, $longitude, $latitude])
            ->whereRaw("{$haversine} <= ?", [$latitude, $longitude, $latitude, $radiusKm])
            ->orderBy('distance');
    }

    public function scopeSearch($query, string $term)
    {
        return $query->whereRaw("MATCH(name, description, breed, color) AGAINST(? IN NATURAL LANGUAGE MODE)", [$term]);
    }

    // ========== Accessors ==========

    public function getAgeDisplayAttribute(): string
    {
        $parts = [];
        if ($this->age_years) {
            $parts[] = $this->age_years . ' an' . ($this->age_years > 1 ? 's' : '');
        }
        if ($this->age_months) {
            $parts[] = $this->age_months . ' mois';
        }
        return implode(' et ', $parts) ?: 'Age inconnu';
    }

    public function getSpeciesLabelAttribute(): string
    {
        return match ($this->species) {
            'dog' => 'Chien',
            'cat' => 'Chat',
            'bird' => 'Oiseau',
            'rabbit' => 'Lapin',
            'rodent' => 'Rongeur',
            'reptile' => 'Reptile',
            default => 'Autre',
        };
    }

    public function getGenderLabelAttribute(): string
    {
        return match ($this->gender) {
            'male' => 'Male',
            'female' => 'Femelle',
            default => 'Inconnu',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'lost' => 'Perdu',
            'found' => 'Trouve',
            'adoptable' => 'A adopter',
            'adopted' => 'Adopte',
            'reunited' => 'Retrouve',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'lost' => 'danger',
            'found' => 'warning',
            'adoptable' => 'success',
            'adopted' => 'primary',
            'reunited' => 'success',
            default => 'secondary',
        };
    }

    public function getPrimaryPhotoUrlAttribute(): string
    {
        if ($this->primary_photo) {
            // Check if it's already an external URL
            if (str_starts_with($this->primary_photo, 'http://') || str_starts_with($this->primary_photo, 'https://')) {
                return $this->primary_photo;
            }
            return asset('storage/' . $this->primary_photo);
        }

        // Generate image based on species and color
        return $this->generatePlaceholderImage();
    }

    /**
     * Generate a placeholder image URL based on species and color
     */
    private function generatePlaceholderImage(): string
    {
        $species = $this->species ?? 'dog';
        $color = strtolower($this->color ?? '');
        $seed = $this->id ?? rand(1, 1000);

        // Map French colors to English for image search
        $colorMapping = [
            'noir' => 'black',
            'blanc' => 'white',
            'marron' => 'brown',
            'beige' => 'beige',
            'roux' => 'orange',
            'gris' => 'gray',
            'tigré' => 'tabby',
            'tricolore' => 'tricolor',
            'fauve' => 'fawn',
            'crème' => 'cream',
            'tacheté' => 'spotted',
            'noir et blanc' => 'black-white',
            'vert' => 'green',
            'jaune' => 'yellow',
            'bleu' => 'blue',
            'multicolore' => 'multicolor',
        ];

        $englishColor = $colorMapping[$color] ?? 'default';

        return $this->getImageForSpeciesAndColor($species, $englishColor, $seed);
    }

    /**
     * Get curated image URLs organized by species and color
     * Using reliable image services for each animal type
     */
    private function getImageForSpeciesAndColor(string $species, string $color, int $seed): string
    {
        // Curated placedog.net images by color (placedog is reliable)
        $dogImages = [
            'black' => [
                'https://placedog.net/600/400?id=1',
                'https://placedog.net/600/400?id=15',
                'https://placedog.net/600/400?id=45',
            ],
            'white' => [
                'https://placedog.net/600/400?id=3',
                'https://placedog.net/600/400?id=28',
                'https://placedog.net/600/400?id=67',
            ],
            'brown' => [
                'https://placedog.net/600/400?id=5',
                'https://placedog.net/600/400?id=12',
                'https://placedog.net/600/400?id=89',
            ],
            'beige' => [
                'https://placedog.net/600/400?id=7',
                'https://placedog.net/600/400?id=22',
            ],
            'fawn' => [
                'https://placedog.net/600/400?id=9',
                'https://placedog.net/600/400?id=33',
            ],
            'tricolor' => [
                'https://placedog.net/600/400?id=11',
                'https://placedog.net/600/400?id=44',
            ],
            'tabby' => [
                'https://placedog.net/600/400?id=13',
                'https://placedog.net/600/400?id=55',
            ],
            'gray' => [
                'https://placedog.net/600/400?id=17',
                'https://placedog.net/600/400?id=66',
            ],
            'default' => [
                'https://placedog.net/600/400?id=' . ($seed % 100 + 1),
            ],
        ];

        // Placecats.com for cats (reliable)
        $catImages = [
            'black' => [
                'https://placecats.com/600/400',
                'https://placecats.com/neo/600/400',
            ],
            'white' => [
                'https://placecats.com/millie/600/400',
                'https://placecats.com/bella/600/400',
            ],
            'gray' => [
                'https://placecats.com/neo_banana/600/400',
                'https://placecats.com/600/400',
            ],
            'orange' => [
                'https://placecats.com/poppy/600/400',
                'https://placecats.com/louie/600/400',
            ],
            'tabby' => [
                'https://placecats.com/millie_neo/600/400',
                'https://placecats.com/600/400',
            ],
            'tricolor' => [
                'https://placecats.com/bella/600/400',
                'https://placecats.com/600/400',
            ],
            'default' => [
                'https://placecats.com/600/400',
                'https://placecats.com/neo/600/400',
                'https://placecats.com/millie/600/400',
            ],
        ];

        if ($species === 'dog') {
            $images = $dogImages[$color] ?? $dogImages['default'];
            return $images[$seed % count($images)];
        }

        if ($species === 'cat') {
            $images = $catImages[$color] ?? $catImages['default'];
            return $images[$seed % count($images)];
        }

        // For other animals, use placehold.co with emoji and text (always clear what animal it is)
        return $this->getPlaceholderImageForAnimal($species, $color, $seed);
    }

    /**
     * Generate a placeholder image with emoji and text for animals without dedicated image services
     */
    private function getPlaceholderImageForAnimal(string $species, string $color, int $seed): string
    {
        // Animal config: emoji, French name, background colors for different coat colors
        $animalConfig = [
            'rabbit' => [
                'emoji' => '🐰',
                'name' => 'Lapin',
                'colors' => [
                    'white' => ['bg' => 'F5F5F5', 'fg' => '333333'],
                    'gray' => ['bg' => '9E9E9E', 'fg' => 'FFFFFF'],
                    'black' => ['bg' => '424242', 'fg' => 'FFFFFF'],
                    'brown' => ['bg' => '8D6E63', 'fg' => 'FFFFFF'],
                    'orange' => ['bg' => 'FF7043', 'fg' => 'FFFFFF'],
                    'spotted' => ['bg' => 'BCAAA4', 'fg' => '333333'],
                    'default' => ['bg' => 'FFCC80', 'fg' => '333333'],
                ],
            ],
            'bird' => [
                'emoji' => '🐦',
                'name' => 'Oiseau',
                'colors' => [
                    'green' => ['bg' => '81C784', 'fg' => 'FFFFFF'],
                    'yellow' => ['bg' => 'FFF176', 'fg' => '333333'],
                    'blue' => ['bg' => '64B5F6', 'fg' => 'FFFFFF'],
                    'gray' => ['bg' => '90A4AE', 'fg' => 'FFFFFF'],
                    'multicolor' => ['bg' => 'E91E63', 'fg' => 'FFFFFF'],
                    'default' => ['bg' => '81D4FA', 'fg' => '333333'],
                ],
            ],
            'reptile' => [
                'emoji' => '🦎',
                'name' => 'Reptile',
                'colors' => [
                    'green' => ['bg' => '66BB6A', 'fg' => 'FFFFFF'],
                    'brown' => ['bg' => '8D6E63', 'fg' => 'FFFFFF'],
                    'default' => ['bg' => 'A5D6A7', 'fg' => '333333'],
                ],
            ],
            'rodent' => [
                'emoji' => '🐹',
                'name' => 'Rongeur',
                'colors' => [
                    'white' => ['bg' => 'FAFAFA', 'fg' => '333333'],
                    'brown' => ['bg' => 'A1887F', 'fg' => 'FFFFFF'],
                    'gray' => ['bg' => '9E9E9E', 'fg' => 'FFFFFF'],
                    'default' => ['bg' => 'FFCC80', 'fg' => '333333'],
                ],
            ],
        ];

        $config = $animalConfig[$species] ?? [
            'emoji' => '🐾',
            'name' => 'Animal',
            'colors' => ['default' => ['bg' => 'E0E0E0', 'fg' => '333333']],
        ];

        $colorConfig = $config['colors'][$color] ?? $config['colors']['default'];
        $bg = $colorConfig['bg'];
        $fg = $colorConfig['fg'];
        $text = urlencode($config['emoji'] . ' ' . $config['name']);

        return "https://placehold.co/600x400/{$bg}/{$fg}?text={$text}&font=roboto";
    }
}

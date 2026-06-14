<?php

namespace App\Services;

use App\Models\Animal;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class AnimalService
{
    /**
     * Get paginated list of animals with optional filters.
     */
    public function getFilteredAnimals(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        $query = Animal::query()->with(['shelter', 'user']);

        if (!empty($filters['species'])) {
            $query->bySpecies($filters['species']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['gender'])) {
            $query->where('gender', $filters['gender']);
        }

        if (!empty($filters['size'])) {
            $query->where('size', $filters['size']);
        }

        if (!empty($filters['search'])) {
            $query->search($filters['search']);
        }

        if (!empty($filters['latitude']) && !empty($filters['longitude'])) {
            $radius = $filters['radius'] ?? 25;
            $query->nearby($filters['latitude'], $filters['longitude'], $radius);
        }

        if (!empty($filters['shelter_id'])) {
            $query->where('shelter_id', $filters['shelter_id']);
        }

        if (!empty($filters['city'])) {
            $city = $filters['city'];
            $query->where(function ($q) use ($city) {
                $q->where('location_description', 'LIKE', "%{$city}%")
                    ->orWhereHas('shelter', function ($sq) use ($city) {
                        $sq->where('city', 'LIKE', "%{$city}%");
                    });
            });
        }

        $sortField = $filters['sort'] ?? 'created_at';
        $sortDirection = $filters['direction'] ?? 'desc';
        $query->orderBy($sortField, $sortDirection);

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Create a new animal.
     */
    public function create(array $data): Animal
    {
        $data['slug'] = $this->generateUniqueSlug($data['name'] ?? 'animal');

        // Handle photo uploads
        if (isset($data['photos']) && is_array($data['photos'])) {
            $uploadedPhotos = [];
            foreach ($data['photos'] as $photo) {
                if ($photo instanceof \Illuminate\Http\UploadedFile) {
                    $path = $photo->store('animals', 'public');
                    $uploadedPhotos[] = $path;
                } elseif (is_string($photo) && !empty($photo)) {
                    // Already a path (from edit form)
                    $uploadedPhotos[] = $photo;
                }
            }
            $data['photos'] = $uploadedPhotos;
            $data['primary_photo'] = $uploadedPhotos[0] ?? null;
        }

        return Animal::create($data);
    }

    /**
     * Update an animal.
     */
    public function update(Animal $animal, array $data): Animal
    {
        // Handle photo uploads
        if (isset($data['photos']) && is_array($data['photos'])) {
            $uploadedPhotos = [];
            foreach ($data['photos'] as $photo) {
                if ($photo instanceof \Illuminate\Http\UploadedFile) {
                    $path = $photo->store('animals', 'public');
                    $uploadedPhotos[] = $path;
                } elseif (is_string($photo) && !empty($photo)) {
                    // Already a path (existing photo)
                    $uploadedPhotos[] = $photo;
                }
            }
            $data['photos'] = $uploadedPhotos;

            if (empty($data['primary_photo'])) {
                $data['primary_photo'] = $uploadedPhotos[0] ?? $animal->primary_photo;
            }
        }

        $animal->update($data);
        return $animal->fresh();
    }

    /**
     * Get animals available for adoption.
     */
    public function getAdoptableAnimals(int $limit = 8): Collection
    {
        return Animal::adoptable()
            ->with('shelter')
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get recently lost animals.
     */
    public function getRecentlyLostAnimals(int $limit = 6): Collection
    {
        return Animal::lost()
            ->where('lost_at', '>=', now()->subDays(30))
            ->latest('lost_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Get stats for dashboard.
     */
    public function getStats(): array
    {
        return [
            'total_animals' => Animal::count(),
            'lost_animals' => Animal::lost()->count(),
            'found_animals' => Animal::found()->count(),
            'adoptable_animals' => Animal::adoptable()->count(),
            'adopted_this_month' => Animal::where('status', 'adopted')
                ->where('adopted_at', '>=', now()->startOfMonth())
                ->count(),
            'reunited_this_month' => Animal::where('status', 'reunited')
                ->where('updated_at', '>=', now()->startOfMonth())
                ->count(),
        ];
    }

    /**
     * Find potential matches for a lost/found animal.
     */
    public function findPotentialMatches(Animal $animal, float $radiusKm = 10): Collection
    {
        $oppositeStatus = $animal->status === 'lost' ? 'found' : 'lost';

        return Animal::where('status', $oppositeStatus)
            ->where('species', $animal->species)
            ->when($animal->latitude && $animal->longitude, function ($query) use ($animal, $radiusKm) {
                $query->nearby($animal->latitude, $animal->longitude, $radiusKm);
            })
            ->when($animal->color, function ($query) use ($animal) {
                $query->where('color', 'LIKE', "%{$animal->color}%");
            })
            ->limit(10)
            ->get();
    }

    /**
     * Generate unique slug.
     */
    private function generateUniqueSlug(string $name): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug . '-' . Str::random(6);

        while (Animal::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . Str::random(6);
        }

        return $slug;
    }
}

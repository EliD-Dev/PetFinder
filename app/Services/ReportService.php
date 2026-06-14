<?php

namespace App\Services;

use App\Events\ReportCreated;
use App\Models\Report;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ReportService
{
    public function __construct(
        private readonly GeolocationService $geolocationService
    ) {
    }

    /**
     * Get paginated reports with filters.
     */
    public function getFilteredReports(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        $query = Report::query()->with(['animal', 'user']);

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        } else {
            $query->active();
        }

        if (!empty($filters['city'])) {
            $query->where('city', 'LIKE', "%{$filters['city']}%");
        }

        // Filter by species (via animal relationship)
        if (!empty($filters['species'])) {
            $query->whereHas('animal', function ($q) use ($filters) {
                $q->where('species', $filters['species']);
            });
        }

        // Search in title and description
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($filters['latitude']) && !empty($filters['longitude'])) {
            $radius = $filters['radius'] ?? 25;
            $query->nearby($filters['latitude'], $filters['longitude'], $radius);
        }

        if (!empty($filters['days'])) {
            $query->recent((int) $filters['days']);
        }

        $sortField = $filters['sort'] ?? 'event_date';
        $sortDirection = $filters['direction'] ?? 'desc';
        $query->orderBy($sortField, $sortDirection);

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Create a new report.
     */
    public function create(array $data, int $userId): Report
    {
        $data['user_id'] = $userId;

        // Handle photo uploads
        if (isset($data['photos']) && is_array($data['photos'])) {
            $photoPaths = [];
            foreach ($data['photos'] as $photo) {
                if ($photo instanceof \Illuminate\Http\UploadedFile) {
                    $path = $photo->store('reports', 'public');
                    $photoPaths[] = $path;
                }
            }
            $data['photos'] = !empty($photoPaths) ? $photoPaths : null;
        }

        // Reverse geocode if we have coordinates but no address
        if (!empty($data['latitude']) && !empty($data['longitude']) && empty($data['location_address'])) {
            $location = $this->geolocationService->reverseGeocode($data['latitude'], $data['longitude']);
            $data = array_merge($data, $location);
        }

        $report = Report::create($data);

        event(new ReportCreated($report));

        return $report;
    }

    /**
     * Update a report.
     */
    public function update(Report $report, array $data): Report
    {
        // Handle photos separately
        if (isset($data['photos']) && is_array($data['photos'])) {
            $newPhotos = [];
            foreach ($data['photos'] as $photo) {
                // Only process if it's an uploaded file
                if ($photo instanceof \Illuminate\Http\UploadedFile) {
                    $path = $photo->store('reports', 'public');
                    $newPhotos[] = $path;
                }
            }

            // Merge with existing photos
            $existingPhotos = $report->photos ?? [];
            // Filter out any invalid entries (arrays, empty values)
            $existingPhotos = array_filter($existingPhotos, fn($p) => is_string($p) && !empty($p));
            $data['photos'] = array_merge($existingPhotos, $newPhotos);
        } else {
            unset($data['photos']);
        }

        // Reverse geocode if coordinates changed
        if (!empty($data['latitude']) && !empty($data['longitude'])) {
            $location = $this->geolocationService->reverseGeocode($data['latitude'], $data['longitude']);
            $data = array_merge($data, $location);
        }

        $report->update($data);
        return $report->fresh();
    }

    /**
     * Get recent reports for map display.
     */
    public function getReportsForMap(int $days = 30, int $limit = 100): Collection
    {
        return Report::active()
            ->recent($days)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->select(['id', 'type', 'title', 'latitude', 'longitude', 'event_date', 'city'])
            ->limit($limit)
            ->get();
    }

    /**
     * Get reports near a location.
     */
    public function getNearbyReports(float $latitude, float $longitude, float $radiusKm = 10): Collection
    {
        return Report::active()
            ->nearby($latitude, $longitude, $radiusKm)
            ->with('animal')
            ->limit(20)
            ->get();
    }

    /**
     * Get stats for dashboard.
     */
    public function getStats(): array
    {
        return [
            'total_reports' => Report::count(),
            'active_lost' => Report::active()->lost()->count(),
            'active_found' => Report::active()->found()->count(),
            'resolved_this_month' => Report::where('status', 'resolved')
                ->where('resolved_at', '>=', now()->startOfMonth())
                ->count(),
        ];
    }

    /**
     * Find matching reports (lost matching found or vice versa).
     */
    public function findMatches(Report $report): Collection
    {
        $oppositeType = $report->type === 'lost' ? 'found' : 'lost';

        return Report::active()
            ->where('type', $oppositeType)
            ->nearby($report->latitude, $report->longitude, 5)
            ->recent(30)
            ->limit(10)
            ->get();
    }

    /**
     * Resolve a report.
     */
    public function resolve(Report $report): void
    {
        $report->markAsResolved();

        // If animal is attached, update its status
        if ($report->animal) {
            $newStatus = $report->type === 'lost' ? 'reunited' : 'adoptable';
            $report->animal->update(['status' => $newStatus]);
        }
    }
}

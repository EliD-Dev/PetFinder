<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeolocationService
{
    private const NOMINATIM_URL = 'https://nominatim.openstreetmap.org';

    /**
     * Reverse geocode coordinates to get address information.
     */
    public function reverseGeocode(float $latitude, float $longitude): array
    {
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'PetFinder/1.0 (contact@petfinder.local)',
            ])->get(self::NOMINATIM_URL . '/reverse', [
                        'lat' => $latitude,
                        'lon' => $longitude,
                        'format' => 'json',
                        'addressdetails' => 1,
                    ]);

            if ($response->successful()) {
                $data = $response->json();
                $address = $data['address'] ?? [];

                return [
                    'location_address' => $data['display_name'] ?? null,
                    'city' => $address['city'] ?? $address['town'] ?? $address['village'] ?? $address['municipality'] ?? null,
                    'postal_code' => $address['postcode'] ?? null,
                ];
            }
        } catch (\Exception $e) {
            report($e);
        }

        return [];
    }

    /**
     * Geocode an address to get coordinates.
     */
    public function geocode(string $address): ?array
    {
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'PetFinder/1.0 (contact@petfinder.local)',
            ])->get(self::NOMINATIM_URL . '/search', [
                        'q' => $address,
                        'format' => 'json',
                        'limit' => 1,
                    ]);

            if ($response->successful()) {
                $results = $response->json();
                if (!empty($results[0])) {
                    return [
                        'latitude' => (float) $results[0]['lat'],
                        'longitude' => (float) $results[0]['lon'],
                        'display_name' => $results[0]['display_name'],
                    ];
                }
            }
        } catch (\Exception $e) {
            report($e);
        }

        return null;
    }

    /**
     * Calculate distance between two points using Haversine formula.
     */
    public function calculateDistance(
        float $lat1,
        float $lon1,
        float $lat2,
        float $lon2
    ): float {
        $earthRadius = 6371; // km

        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($lonDelta / 2) * sin($lonDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c, 2);
    }

    /**
     * Format distance for display.
     */
    public function formatDistance(float $distanceKm): string
    {
        if ($distanceKm < 1) {
            return round($distanceKm * 1000) . ' m';
        }

        return round($distanceKm, 1) . ' km';
    }

    /**
     * Get bounding box for a given center and radius.
     */
    public function getBoundingBox(float $latitude, float $longitude, float $radiusKm): array
    {
        $latDelta = $radiusKm / 111.32; // 1 degree latitude ≈ 111.32 km
        $lonDelta = $radiusKm / (111.32 * cos(deg2rad($latitude)));

        return [
            'min_lat' => $latitude - $latDelta,
            'max_lat' => $latitude + $latDelta,
            'min_lon' => $longitude - $lonDelta,
            'max_lon' => $longitude + $lonDelta,
        ];
    }
}

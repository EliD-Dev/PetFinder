<?php

namespace Database\Factories;

use App\Models\Shelter;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Shelter>
 */
class ShelterFactory extends Factory
{
    protected $model = Shelter::class;

    /**
     * French cities for shelters
     */
    private array $cities = [
        ['city' => 'Paris', 'postal' => '75012', 'lat' => 48.8412, 'lng' => 2.3876],
        ['city' => 'Lyon', 'postal' => '69007', 'lat' => 45.7485, 'lng' => 4.8467],
        ['city' => 'Marseille', 'postal' => '13008', 'lat' => 43.2520, 'lng' => 5.3965],
        ['city' => 'Toulouse', 'postal' => '31400', 'lat' => 43.5763, 'lng' => 1.4022],
        ['city' => 'Nice', 'postal' => '06200', 'lat' => 43.7044, 'lng' => 7.2663],
        ['city' => 'Nantes', 'postal' => '44300', 'lat' => 47.2382, 'lng' => -1.5225],
        ['city' => 'Strasbourg', 'postal' => '67100', 'lat' => 48.5820, 'lng' => 7.7303],
        ['city' => 'Saint-Die-des-Vosges', 'postal' => '88100', 'lat' => 48.2833, 'lng' => 6.9500],
    ];

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $location = $this->faker->randomElement($this->cities);
        $name = $this->generateName($location['city']);
        $capacity = $this->faker->numberBetween(30, 200);

        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . Str::random(6),
            'description' => $this->generateDescription($name),
            'address' => $this->faker->streetAddress(),
            'city' => $location['city'],
            'postal_code' => $location['postal'],
            'country' => 'France',
            'latitude' => $location['lat'],
            'longitude' => $location['lng'],
            'phone' => $this->faker->phoneNumber(),
            'email' => Str::slug($name) . '@refuge.fr',
            'website' => $this->faker->optional(0.5)->url(),
            'capacity' => $capacity,
            'current_occupancy' => $this->faker->numberBetween((int) ($capacity * 0.3), (int) ($capacity * 0.9)),
            'is_active' => true,
        ];
    }

    /**
     * Generate a shelter name
     */
    private function generateName(string $city): string
    {
        $prefixes = ['Refuge', 'SPA', 'Association', 'Maison des animaux'];
        $prefix = $this->faker->randomElement($prefixes);
        return "{$prefix} {$city}";
    }

    /**
     * Generate description
     */
    private function generateDescription(string $name): string
    {
        $descriptions = [
            "{$name} accueille et soigne les animaux abandonnés en attente d'adoption.",
            "Structure dédiée à la protection animale, {$name} œuvre pour le bien-être de nos amis à quatre pattes.",
            "{$name} est un refuge associatif qui recueille chiens, chats et NAC dans le besoin.",
        ];
        return $this->faker->randomElement($descriptions);
    }

    /**
     * Assign to a user
     */
    public function forUser(User $user): static
    {
        return $this->state(fn(array $attributes) => [
            'user_id' => $user->id,
        ]);
    }
}

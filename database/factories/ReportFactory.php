<?php

namespace Database\Factories;

use App\Models\Animal;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Report>
 */
class ReportFactory extends Factory
{
    protected $model = Report::class;

    /**
     * French cities with coordinates
     */
    private array $cities = [
        ['city' => 'Paris', 'postal' => '75011', 'lat' => 48.8566, 'lng' => 2.3522],
        ['city' => 'Lyon', 'postal' => '69003', 'lat' => 45.7640, 'lng' => 4.8357],
        ['city' => 'Marseille', 'postal' => '13001', 'lat' => 43.2965, 'lng' => 5.3698],
        ['city' => 'Toulouse', 'postal' => '31000', 'lat' => 43.6047, 'lng' => 1.4442],
        ['city' => 'Nice', 'postal' => '06000', 'lat' => 43.7102, 'lng' => 7.2620],
        ['city' => 'Nantes', 'postal' => '44000', 'lat' => 47.2184, 'lng' => -1.5536],
        ['city' => 'Strasbourg', 'postal' => '67000', 'lat' => 48.5734, 'lng' => 7.7521],
        ['city' => 'Bordeaux', 'postal' => '33000', 'lat' => 44.8378, 'lng' => -0.5792],
        ['city' => 'Saint-Die-des-Vosges', 'postal' => '88100', 'lat' => 48.2833, 'lng' => 6.9500],
    ];

    /**
     * Temporary storage for animal data during factory creation
     */
    private ?Animal $linkedAnimal = null;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(['lost', 'found']);
        $location = $this->faker->randomElement($this->cities);

        return [
            'type' => $type,
            'status' => $this->faker->randomElement(['active', 'active', 'active', 'resolved']),
            'title' => $this->generateTitle($type, null, null),
            'description' => $this->generateDescription($type),
            'latitude' => $location['lat'] + $this->faker->randomFloat(4, -0.05, 0.05),
            'longitude' => $location['lng'] + $this->faker->randomFloat(4, -0.05, 0.05),
            'city' => $location['city'],
            'postal_code' => $location['postal'],
            'event_date' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'contact_name' => $this->faker->name(),
            'contact_phone' => $this->faker->optional(0.8)->phoneNumber(),
            'contact_email' => $this->faker->optional(0.6)->safeEmail(),
            'contact_public' => $this->faker->boolean(60),
        ];
    }

    /**
     * Generate a title based on type and animal data
     */
    private function generateTitle(string $type, ?string $species = null, ?string $color = null): string
    {
        // Map species codes to French labels
        $speciesLabels = [
            'dog' => 'Chien',
            'cat' => 'Chat',
            'rabbit' => 'Lapin',
            'bird' => 'Oiseau',
            'rodent' => 'Rongeur',
            'reptile' => 'Reptile',
        ];

        // If no species provided, use random (fallback for reports without animals)
        if ($species === null) {
            $speciesLabel = $this->faker->randomElement(['Chat', 'Chien', 'Lapin']);
        } else {
            $speciesLabel = $speciesLabels[$species] ?? 'Animal';
        }

        // If no color provided, use random
        if ($color === null) {
            $colors = ['noir', 'blanc', 'roux', 'gris', 'tigré', 'beige', 'tricolore'];
            $colorLabel = $this->faker->randomElement($colors);
        } else {
            $colorLabel = strtolower($color);
        }

        $city = $this->faker->city();

        if ($type === 'lost') {
            return "{$speciesLabel} {$colorLabel} perdu - {$city}";
        }
        return "{$speciesLabel} {$colorLabel} trouvé - {$city}";
    }

    /**
     * Generate a description based on type
     */
    private function generateDescription(string $type): string
    {
        if ($type === 'lost') {
            $descriptions = [
                "Mon animal a disparu depuis quelques jours. Il est très craintif, merci de ne pas essayer de l'attraper mais de me contacter.",
                "Nous recherchons désespérément notre compagnon qui s'est enfui pendant une promenade. Récompense offerte.",
                "Notre animal s'est échappé par la porte restée ouverte. Il porte un collier avec médaille.",
                "Perdu lors d'un déménagement, notre animal est très affectueux et répond à son nom.",
            ];
        } else {
            $descriptions = [
                "J'ai trouvé cet animal errant dans mon quartier. Il semble perdu et cherche son propriétaire.",
                "Animal trouvé ce matin près d'un parc. Il est en bonne santé et porte un collier.",
                "Un voisin a recueilli cet animal qui errait. Nous le gardons temporairement en attendant de retrouver son maître.",
                "Animal trouvé sans identification. Il est très gentil et sociable.",
            ];
        }
        return $this->faker->randomElement($descriptions);
    }

    /**
     * Create a lost report.
     */
    public function lost(): static
    {
        return $this->state(fn(array $attributes) => [
            'type' => 'lost',
            'description' => $this->generateDescription('lost'),
        ]);
    }

    /**
     * Create a found report.
     */
    public function found(): static
    {
        return $this->state(fn(array $attributes) => [
            'type' => 'found',
            'description' => $this->generateDescription('found'),
        ]);
    }

    /**
     * Link to an animal and generate matching title.
     */
    public function forAnimal(Animal $animal): static
    {
        return $this->state(function (array $attributes) use ($animal) {
            $type = $attributes['type'] ?? 'lost';
            return [
                'animal_id' => $animal->id,
                'title' => $this->generateTitle($type, $animal->species, $animal->color),
            ];
        });
    }

    /**
     * Assign to a user.
     */
    public function forUser(User $user): static
    {
        return $this->state(fn(array $attributes) => [
            'user_id' => $user->id,
            'contact_name' => $user->name,
            'contact_email' => $user->email,
        ]);
    }
}


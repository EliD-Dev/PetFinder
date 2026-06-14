<?php

namespace Database\Factories;

use App\Models\Animal;
use App\Models\Shelter;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Animal>
 */
class AnimalFactory extends Factory
{
    protected $model = Animal::class;

    /**
     * Species configuration with breeds
     */
    private array $speciesConfig = [
        'dog' => [
            'breeds' => ['Labrador', 'Berger Allemand', 'Golden Retriever', 'Bulldog', 'Beagle', 'Caniche', 'Rottweiler', 'Yorkshire', 'Boxer', 'Husky', 'Border Collie', 'Cavalier King Charles', 'Shih Tzu', 'Chihuahua', 'Cocker'],
            'colors' => ['Noir', 'Blanc', 'Marron', 'Beige', 'Noir et blanc', 'Tricolore', 'Fauve', 'Gris'],
            'sizes' => ['small', 'medium', 'large'],
        ],
        'cat' => [
            'breeds' => ['Europeen', 'Siamois', 'Persan', 'Maine Coon', 'British Shorthair', 'Bengal', 'Ragdoll', 'Chartreux', 'Abyssin', 'Sacre de Birmanie'],
            'colors' => ['Noir', 'Blanc', 'Roux', 'Tigre', 'Gris', 'Tricolore', 'Creme', 'Noir et blanc'],
            'sizes' => ['small', 'medium'],
        ],
        'rabbit' => [
            'breeds' => ['Nain belier', 'Angora', 'Rex', 'Geant des Flandres', 'Lapin nain', 'Tete de lion'],
            'colors' => ['Blanc', 'Gris', 'Noir', 'Roux', 'Tachete'],
            'sizes' => ['small', 'medium'],
        ],
        'bird' => [
            'breeds' => ['Perruche', 'Canari', 'Perroquet', 'Cacatoes', 'Inséparable', 'Calopsitte'],
            'colors' => ['Vert', 'Jaune', 'Bleu', 'Gris', 'Multicolore'],
            'sizes' => ['small'],
        ],
    ];

    /**
     * French cities with coordinates
     */
    private array $cities = [
        ['city' => 'Paris', 'lat' => 48.8566, 'lng' => 2.3522],
        ['city' => 'Lyon', 'lat' => 45.7640, 'lng' => 4.8357],
        ['city' => 'Marseille', 'lat' => 43.2965, 'lng' => 5.3698],
        ['city' => 'Toulouse', 'lat' => 43.6047, 'lng' => 1.4442],
        ['city' => 'Nice', 'lat' => 43.7102, 'lng' => 7.2620],
        ['city' => 'Nantes', 'lat' => 47.2184, 'lng' => -1.5536],
        ['city' => 'Strasbourg', 'lat' => 48.5734, 'lng' => 7.7521],
        ['city' => 'Bordeaux', 'lat' => 44.8378, 'lng' => -0.5792],
        ['city' => 'Lille', 'lat' => 50.6292, 'lng' => 3.0573],
        ['city' => 'Saint-Die-des-Vosges', 'lat' => 48.2833, 'lng' => 6.9500],
    ];

    /**
     * Male and female names
     */
    private array $maleNames = ['Max', 'Rocky', 'Buddy', 'Charlie', 'Oscar', 'Leo', 'Milo', 'Felix', 'Simba', 'Lucky', 'Rex', 'Bruno', 'Jack', 'Teddy', 'Gus'];
    private array $femaleNames = ['Luna', 'Bella', 'Mia', 'Nala', 'Cleo', 'Daisy', 'Lucy', 'Lola', 'Zoe', 'Ruby', 'Lily', 'Chloe', 'Sophie', 'Maya', 'Nina'];

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $species = $this->faker->randomElement(array_keys($this->speciesConfig));
        $config = $this->speciesConfig[$species];
        $gender = $this->faker->randomElement(['male', 'female']);
        $name = $gender === 'male'
            ? $this->faker->randomElement($this->maleNames)
            : $this->faker->randomElement($this->femaleNames);

        $ageYears = $this->faker->numberBetween(0, 12);
        $ageMonths = $ageYears === 0 ? $this->faker->numberBetween(2, 11) : $this->faker->numberBetween(0, 11);

        $location = $this->faker->randomElement($this->cities);

        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . Str::random(6),
            'species' => $species,
            'breed' => $this->faker->randomElement($config['breeds']),
            'gender' => $gender,
            'age_years' => $ageYears,
            'age_months' => $ageMonths,
            'color' => $this->faker->randomElement($config['colors']),
            'size' => $this->faker->randomElement($config['sizes']),
            'weight' => $this->faker->optional(0.7)->randomFloat(1, 1, 50),
            'description' => $this->generateDescription($species, $name, $gender),
            'distinctive_features' => $this->faker->optional(0.5)->sentence(),
            'status' => 'adoptable',
            'is_sterilized' => $this->faker->boolean(70),
            'is_vaccinated' => $this->faker->boolean(80),
            'is_microchipped' => $this->faker->boolean(60),
            'microchip_number' => $this->faker->optional(0.6)->numerify('###############'),
            // primary_photo is NOT set here - the Animal model will generate it dynamically
            // based on species and color using getPrimaryPhotoUrlAttribute()
            'latitude' => $location['lat'] + $this->faker->randomFloat(4, -0.1, 0.1),
            'longitude' => $location['lng'] + $this->faker->randomFloat(4, -0.1, 0.1),
            'location_description' => $location['city'],
        ];
    }

    /**
     * Generate a specific image URL based on species
     * Using reliable image services for each animal type
     */
    private function getSpecificImage(string $species, string $seed): string
    {
        // Use a consistent seed based on the name to get the same image for the same animal name
        $hash = md5($seed);
        $id = hexdec(substr($hash, 0, 5));

        return match ($species) {
            // PlaceDog - reliable dog image service
            'dog' => "https://placedog.net/600/400?id=" . ($id % 200 + 1),
            // TheCatAPI - using their public CDN images (no API key needed for static URLs)
            'cat' => $this->getCatImageUrl($id),
            // For other animals, use picsum with deterministic seeds
            'bird' => "https://picsum.photos/seed/bird{$id}/600/400",
            'rabbit' => "https://picsum.photos/seed/rabbit{$id}/600/400",
            'reptile' => "https://picsum.photos/seed/reptile{$id}/600/400",
            'rodent' => "https://picsum.photos/seed/rodent{$id}/600/400",
            default => "https://picsum.photos/seed/pet{$id}/600/400",
        };
    }

    /**
     * Get a reliable cat image URL
     * Using TheCatAPI CDN - these are publicly accessible cat images
     */
    private function getCatImageUrl(int $id): string
    {
        // List of reliable TheCatAPI image IDs (real cat photos from their CDN)
        $catImages = [
            'https://cdn2.thecatapi.com/images/0XYvRd7oD.jpg',
            'https://cdn2.thecatapi.com/images/MTY3ODIyMQ.jpg',
            'https://cdn2.thecatapi.com/images/MjA1NTcxOA.jpg',
            'https://cdn2.thecatapi.com/images/MTUxMjI1OA.jpg',
            'https://cdn2.thecatapi.com/images/MTgwNTY2NQ.jpg',
            'https://cdn2.thecatapi.com/images/MTk0NzUwNA.jpg',
            'https://cdn2.thecatapi.com/images/MTk4MTYxNg.jpg',
            'https://cdn2.thecatapi.com/images/MTU1MTY5OQ.jpg',
            'https://cdn2.thecatapi.com/images/bi1.jpg',
            'https://cdn2.thecatapi.com/images/ebv.jpg',
            'https://cdn2.thecatapi.com/images/d8c.jpg',
            'https://cdn2.thecatapi.com/images/dj7.jpg',
            'https://cdn2.thecatapi.com/images/e3b.jpg',
            'https://cdn2.thecatapi.com/images/a4i.jpg',
            'https://cdn2.thecatapi.com/images/9ve.jpg',
            'https://cdn2.thecatapi.com/images/MTUwMjA2Mw.jpg',
            'https://cdn2.thecatapi.com/images/MTUxMjI1NA.jpg',
            'https://cdn2.thecatapi.com/images/MTY5NTM0OQ.jpg',
            'https://cdn2.thecatapi.com/images/MjA0NzY0MA.jpg',
            'https://cdn2.thecatapi.com/images/MTczMTY3NQ.jpg',
        ];

        return $catImages[$id % count($catImages)];
    }

    /**
     * Generate a French description for the animal
     */
    private function generateDescription(string $species, string $name, string $gender): string
    {
        $he = $gender === 'male' ? 'Il' : 'Elle';
        $heLower = $gender === 'male' ? 'il' : 'elle';

        $personalities = [
            "{$name} est un compagnon adorable et affectueux. {$he} adore les câlins et les moments de jeu.",
            "{$name} est très sociable et s'entend bien avec les autres animaux. {$he} recherche une famille aimante.",
            "Très joueur et énergique, {$name} a besoin d'espace pour se dépenser. {$he} est parfait pour une famille active.",
            "{$name} est calme et posé, idéal pour la vie en appartement. {$he} apprécie les moments de tranquillité.",
            "Attachant et fidèle, {$name} sera un excellent compagnon. {$he} s'adapte facilement à son environnement.",
        ];

        return $this->faker->randomElement($personalities);
    }

    /**
     * Indicate that the animal is lost.
     */
    public function lost(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'lost',
            'lost_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ]);
    }

    /**
     * Indicate that the animal was found.
     */
    public function found(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'found',
            'found_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ]);
    }

    /**
     * Indicate that the animal is adoptable.
     */
    public function adoptable(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'adoptable',
        ]);
    }

    /**
     * Create a dog.
     */
    public function dog(): static
    {
        $config = $this->speciesConfig['dog'];
        return $this->state(fn(array $attributes) => [
            'species' => 'dog',
            'breed' => $this->faker->randomElement($config['breeds']),
            'color' => $this->faker->randomElement($config['colors']),
            'size' => $this->faker->randomElement($config['sizes']),
        ]);
    }

    /**
     * Create a cat.
     */
    public function cat(): static
    {
        $config = $this->speciesConfig['cat'];
        return $this->state(fn(array $attributes) => [
            'species' => 'cat',
            'breed' => $this->faker->randomElement($config['breeds']),
            'color' => $this->faker->randomElement($config['colors']),
            'size' => $this->faker->randomElement($config['sizes']),
        ]);
    }

    /**
     * Assign to a shelter.
     */
    public function forShelter(Shelter $shelter): static
    {
        return $this->state(fn(array $attributes) => [
            'shelter_id' => $shelter->id,
        ]);
    }

    /**
     * Assign to a user.
     */
    public function forUser(User $user): static
    {
        return $this->state(fn(array $attributes) => [
            'user_id' => $user->id,
        ]);
    }
}

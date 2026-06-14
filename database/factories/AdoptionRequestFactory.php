<?php

namespace Database\Factories;

use App\Models\AdoptionRequest;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AdoptionRequest>
 */
class AdoptionRequestFactory extends Factory
{
    protected $model = AdoptionRequest::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'status' => $this->faker->randomElement(['pending', 'pending', 'reviewing', 'approved', 'rejected']),
            'motivation' => $this->generateMotivation(),
            'living_situation' => $this->generateLivingSituation(),
            'has_garden' => $this->faker->boolean(40),
            'has_other_pets' => $this->faker->boolean(30),
            'other_pets_description' => $this->faker->optional(0.3)->sentence(),
            'has_children' => $this->faker->boolean(35),
            'experience_with_animals' => $this->generateExperience(),
            'housing_type' => $this->faker->randomElement(['apartment', 'house', 'farm']),
            'landlord_agreement' => $this->faker->boolean(70),
            'veterinarian_info' => $this->faker->optional(0.5)->company() . ' - ' . $this->faker->phoneNumber(),
        ];
    }

    /**
     * Generate a motivation text
     */
    private function generateMotivation(): string
    {
        $motivations = [
            "Nous recherchons un compagnon pour notre famille. Nous avons beaucoup d'amour à donner et un jardin spacieux.",
            "Je vis seul(e) et j'aimerais avoir un animal de compagnie pour m'accompagner au quotidien.",
            "Nos enfants rêvent d'un animal et nous sommes prêts à accueillir un nouveau membre dans notre famille.",
            "Après avoir perdu notre précédent compagnon, nous sommes prêts à ouvrir notre cœur à un nouvel animal.",
            "Je suis retraité(e) et j'ai beaucoup de temps à consacrer à un animal. Je recherche un compagnon calme.",
            "Nous avons une grande maison à la campagne, idéale pour accueillir un animal.",
        ];
        return $this->faker->randomElement($motivations);
    }

    /**
     * Generate a living situation description
     */
    private function generateLivingSituation(): string
    {
        $situations = [
            "Appartement de 80m² avec balcon, quartier calme avec parc à proximité.",
            "Maison avec jardin clos de 200m², idéal pour les animaux.",
            "Grand appartement en centre-ville, télétravail permettant une présence constante.",
            "Maison à la campagne avec terrain, autres animaux déjà présents.",
            "Duplex avec terrasse, quartier résidentiel proche d'espaces verts.",
        ];
        return $this->faker->randomElement($situations);
    }

    /**
     * Generate experience with animals
     */
    private function generateExperience(): string
    {
        $experiences = [
            "J'ai grandi avec des animaux et j'en ai toujours eu depuis l'enfance.",
            "C'est ma première adoption mais je me suis beaucoup documenté(e).",
            "J'ai eu plusieurs chiens/chats par le passé et je connais bien leurs besoins.",
            "Nous avons actuellement d'autres animaux et nous savons nous en occuper.",
            "Bénévole dans un refuge pendant 2 ans, très familier avec les soins aux animaux.",
        ];
        return $this->faker->randomElement($experiences);
    }

    /**
     * Set pending status
     */
    public function pending(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'pending',
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);
    }

    /**
     * Set approved status
     */
    public function approved(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'approved',
            'reviewed_at' => $this->faker->dateTimeBetween('-7 days', 'now'),
        ]);
    }

    /**
     * Set rejected status
     */
    public function rejected(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'rejected',
            'admin_notes' => 'Dossier incomplet ou critères non remplis.',
            'reviewed_at' => $this->faker->dateTimeBetween('-7 days', 'now'),
        ]);
    }

    /**
     * Link to an animal
     */
    public function forAnimal(Animal $animal): static
    {
        return $this->state(fn(array $attributes) => [
            'animal_id' => $animal->id,
        ]);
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

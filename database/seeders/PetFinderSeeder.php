<?php

namespace Database\Seeders;

use App\Models\AdoptionRequest;
use App\Models\Animal;
use App\Models\Report;
use App\Models\Shelter;
use App\Models\User;
use Illuminate\Database\Seeder;

class PetFinderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🐾 Starting PetFinder Seeder...');

        // ========== Create Admins ==========
        $this->command->info('Creating admin accounts...');

        $admin1 = User::factory()->create([
            'name' => 'Admin PetFinder',
            'email' => 'admin@petfinder.fr',
            'is_admin' => true,
        ]);

        $admin2 = User::factory()->create([
            'name' => 'Marie Admin',
            'email' => 'marie.admin@petfinder.fr',
            'is_admin' => true,
        ]);

        $admins = collect([$admin1, $admin2]);

        // ========== Create Regular Users ==========
        $this->command->info('Creating 50 regular users...');

        // Create one demo user with known credentials
        $demoUser = User::factory()->create([
            'name' => 'Jean Dupont',
            'email' => 'user@petfinder.fr',
            'is_admin' => false,
        ]);

        // Create 49 more random users
        $users = User::factory(49)->create(['is_admin' => false]);
        $allUsers = $users->push($demoUser);

        // ========== Create Shelters ==========
        $this->command->info('Creating shelters...');

        $shelters = Shelter::factory(5)->create([
            'user_id' => $admin1->id,
        ]);

        // ========== Create Animals ==========
        $this->command->info('Creating 110 animals...');

        // 70 Adoptable animals (in shelters)
        $this->command->info('  → 70 adoptable animals...');
        $adoptableAnimals = collect();

        foreach ($shelters as $shelter) {
            // 14 animals per shelter
            $animals = Animal::factory(14)
                ->adoptable()
                ->create([
                    'shelter_id' => $shelter->id,
                    'user_id' => $admin1->id,
                ]);
            $adoptableAnimals = $adoptableAnimals->merge($animals);
        }

        // 25 Lost animals
        $this->command->info('  → 25 lost animals...');
        $lostAnimals = collect();

        foreach ($allUsers->random(25) as $user) {
            $animal = Animal::factory()
                ->lost()
                ->create([
                    'user_id' => $user->id,
                ]);
            $lostAnimals->push($animal);
        }

        // 15 Found animals
        $this->command->info('  → 15 found animals...');
        $foundAnimals = collect();

        foreach ($allUsers->random(15) as $user) {
            $animal = Animal::factory()
                ->found()
                ->create([
                    'user_id' => $user->id,
                ]);
            $foundAnimals->push($animal);
        }

        // ========== Create Reports ==========
        $this->command->info('Creating reports...');

        // Lost reports (linked to lost animals)
        foreach ($lostAnimals as $animal) {
            Report::factory()
                ->lost()
                ->forAnimal($animal)  // This generates title from animal's species/color
                ->create([
                    'user_id' => $animal->user_id,
                    'latitude' => $animal->latitude,
                    'longitude' => $animal->longitude,
                ]);
        }

        // Found reports (linked to found animals)
        foreach ($foundAnimals as $animal) {
            Report::factory()
                ->found()
                ->forAnimal($animal)  // This generates title from animal's species/color
                ->create([
                    'user_id' => $animal->user_id,
                    'latitude' => $animal->latitude,
                    'longitude' => $animal->longitude,
                ]);
        }

        // ========== Create Adoption Requests ==========
        $this->command->info('Creating adoption requests...');

        // 30 adoption requests for adoptable animals
        $selectedAnimals = $adoptableAnimals->random(min(30, $adoptableAnimals->count()));

        foreach ($selectedAnimals as $animal) {
            // 1-3 requests per animal
            $requestCount = rand(1, 3);
            $requesters = $allUsers->random(min($requestCount, $allUsers->count()));

            foreach ($requesters as $requester) {
                AdoptionRequest::factory()
                    ->create([
                        'animal_id' => $animal->id,
                        'user_id' => $requester->id,
                        'reviewed_by' => rand(0, 1) ? $admins->random()->id : null,
                    ]);
            }
        }

        // ========== Summary ==========
        $this->command->newLine();
        $this->command->info('✅ PetFinder seeder completed successfully!');
        $this->command->newLine();
        $this->command->table(
            ['Type', 'Count'],
            [
                ['Admins', User::where('is_admin', true)->count()],
                ['Regular Users', User::where('is_admin', false)->count()],
                ['Shelters', Shelter::count()],
                ['Animals (Total)', Animal::count()],
                ['  → Adoptable', Animal::where('status', 'adoptable')->count()],
                ['  → Lost', Animal::where('status', 'lost')->count()],
                ['  → Found', Animal::where('status', 'found')->count()],
                ['Reports', Report::count()],
                ['Adoption Requests', AdoptionRequest::count()],
            ]
        );
        $this->command->newLine();
        $this->command->info('📧 Demo accounts:');
        $this->command->info('   Admin: admin@petfinder.fr / password');
        $this->command->info('   Admin: marie.admin@petfinder.fr / password');
        $this->command->info('   User:  user@petfinder.fr / password');
    }
}

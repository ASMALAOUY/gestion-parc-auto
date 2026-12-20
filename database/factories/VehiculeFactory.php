<?php

namespace Database\Factories;

use App\Models\Vehicule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicule>
 */
class VehiculeFactory extends Factory
{
    protected $model = Vehicule::class;

    public function definition(): array
    {
        $modeles = [
            'Renault' => ['Clio', 'Kangoo', 'Master'],
            'Dacia' => ['Logan', 'Sandero', 'Duster'],
            'Peugeot' => ['208', 'Partner', 'Boxer'],
            'Toyota' => ['Hilux', 'Corolla', 'Yaris'],
            'Ford' => ['Transit', 'Focus', 'Ranger'],
        ];

        $marque = fake()->randomElement(array_keys($modeles));

        return [
            'immatriculation' => strtoupper(fake()->unique()->bothify('??-###-??')),
            'marque' => $marque,
            'modele' => fake()->randomElement($modeles[$marque]),
            'kilometrage' => fake()->numberBetween(0, 200000),
            'etat' => 'disponible',
        ];
    }

    public function enMaintenance(): static
    {
        return $this->state(['etat' => 'en_maintenance']);
    }

    public function horsService(): static
    {
        return $this->state(['etat' => 'hors_service']);
    }
}

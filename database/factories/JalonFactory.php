<?php

namespace Database\Factories;

use App\Models\Jalon;
use App\Models\Projet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Jalon>
 */
class JalonFactory extends Factory
{
    protected $model = Jalon::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'projet_id' => Projet::factory(),
            'titre' => fake()->sentence(4),
            'echeance' => fake()->optional()->date(),
            'termine' => false,
        ];
    }

    public function termine(): static
    {
        return $this->state(fn () => ['termine' => true]);
    }
}

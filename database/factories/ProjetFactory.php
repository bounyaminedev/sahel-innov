<?php

namespace Database\Factories;

use App\Models\Domaine;
use App\Models\Projet;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Projet>
 */
class ProjetFactory extends Factory
{
    protected $model = Projet::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'porteur_id' => User::factory()->porteur(),
            'mentor_id' => null,
            'domaine_id' => Domaine::factory(),
            'titre' => fake()->sentence(4),
            'resume' => fake()->paragraph(),
            'equipe' => fake()->sentence(3),
            'statut' => Projet::STATUT_BROUILLON,
            'motif_rejet' => null,
            'image' => null,
            'document' => null,
        ];
    }

    public function soumis(): static
    {
        return $this->state(fn () => ['statut' => Projet::STATUT_SOUMIS]);
    }

    public function valide(): static
    {
        return $this->state(fn () => ['statut' => Projet::STATUT_VALIDE]);
    }

    public function rejete(): static
    {
        return $this->state(fn () => [
            'statut' => Projet::STATUT_REJETE,
            'motif_rejet' => fake()->sentence(),
        ]);
    }
}

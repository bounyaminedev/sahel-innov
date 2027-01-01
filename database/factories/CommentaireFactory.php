<?php

namespace Database\Factories;

use App\Models\Commentaire;
use App\Models\Jalon;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Commentaire>
 */
class CommentaireFactory extends Factory
{
    protected $model = Commentaire::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'jalon_id' => Jalon::factory(),
            'auteur_id' => User::factory()->mentor(),
            'contenu' => fake()->paragraph(),
        ];
    }
}

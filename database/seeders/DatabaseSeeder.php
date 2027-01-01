<?php

namespace Database\Seeders;

use App\Models\Domaine;
use App\Models\Projet;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = env('DEMO_PASSWORD');

        if (! is_string($password) || trim($password) === '') {
            if (app()->environment('production')) {
                throw new RuntimeException(
                    'La variable d’environnement DEMO_PASSWORD est obligatoire en production.'
                );
            }

            $password = 'demo-password';
        }

        User::updateOrCreate(
            ['email' => 'admin@example.test'],
            [
                'name' => 'Administrateur Démo',
                'password' => $password,
                'role' => User::ROLE_ADMINISTRATEUR,
            ],
        );

        $porteur = User::updateOrCreate(
            ['email' => 'porteur@example.test'],
            [
                'name' => 'Porteur Démo',
                'password' => $password,
                'role' => User::ROLE_PORTEUR,
            ],
        );

        User::updateOrCreate(
            ['email' => 'mentor@example.test'],
            [
                'name' => 'Mentor Démo',
                'password' => $password,
                'role' => User::ROLE_MENTOR,
            ],
        );

        $informatique = Domaine::firstOrCreate(['nom' => 'Informatique']);
        $energie = Domaine::firstOrCreate(['nom' => 'Énergie']);
        $agriculture = Domaine::firstOrCreate(['nom' => 'Agriculture']);

        $projets = [
            [
                'titre' => 'Application de gestion des déchets',
                'resume' => 'Une application web pour signaler et suivre la collecte des déchets dans le campus.',
                'equipe' => 'Étudiants en informatique de l\'ENSPM',
                'statut' => Projet::STATUT_BROUILLON,
                'motif_rejet' => null,
                'domaine_id' => $informatique->id,
            ],
            [
                'titre' => 'Mini-centrale solaire pour l\'ENSPM',
                'resume' => 'Dimensionnement d\'une installation solaire pour alimenter les salles de cours.',
                'equipe' => 'Étudiants en génie énergétique de l\'ENSPM',
                'statut' => Projet::STATUT_SOUMIS,
                'motif_rejet' => null,
                'domaine_id' => $energie->id,
            ],
            [
                'titre' => 'Irrigation intelligente des périmètres maraîchers',
                'resume' => 'Un système de suivi de l\'humidité du sol pour optimiser l\'arrosage des cultures.',
                'equipe' => 'Étudiants en agronomie et en électronique de l\'ENSPM',
                'statut' => Projet::STATUT_VALIDE,
                'motif_rejet' => null,
                'domaine_id' => $agriculture->id,
            ],
            [
                'titre' => 'Plateforme de covoiturage étudiant',
                'resume' => 'Une plateforme de mise en relation pour les déplacements entre étudiants.',
                'equipe' => 'Étudiants en informatique de l\'ENSPM',
                'statut' => Projet::STATUT_REJETE,
                'motif_rejet' => 'Le résumé est trop vague et l\'équipe n\'est pas précisée.',
                'domaine_id' => $informatique->id,
            ],
        ];

        foreach ($projets as $projet) {
            Projet::updateOrCreate(
                [
                    'porteur_id' => $porteur->id,
                    'titre' => $projet['titre'],
                ],
                [
                    'resume' => $projet['resume'],
                    'equipe' => $projet['equipe'],
                    'statut' => $projet['statut'],
                    'motif_rejet' => $projet['motif_rejet'],
                    'domaine_id' => $projet['domaine_id'],
                    'mentor_id' => null,
                    'image' => null,
                    'document' => null,
                ],
            );
        }
    }
}

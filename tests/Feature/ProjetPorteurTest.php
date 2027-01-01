<?php

namespace Tests\Feature;

use App\Models\Domaine;
use App\Models\Projet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests du parcours porteur (F03, RG03, RG04, RG05, RG06).
 *
 * Champs de `data-model.md` couverts : `Projet.titre`, `Projet.resume`, `Projet.equipe`,
 * `Projet.domaine_id`, `Projet.statut`, `Projet.motif_rejet`, `Projet.porteur_id`.
 */
class ProjetPorteurTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_porteur_cree_un_brouillon_avec_les_champs_forces(): void
    {
        $porteur = User::factory()->porteur()->create();
        $autrePorteur = User::factory()->porteur()->create();
        $mentor = User::factory()->mentor()->create();
        $domaine = Domaine::factory()->create();

        $response = $this->actingAs($porteur)->post(route('projets.store'), [
            'titre' => 'Application de gestion des déchets',
            'resume' => 'Une application pour suivre la collecte des déchets.',
            'equipe' => 'Étudiants en informatique',
            'domaine_id' => $domaine->id,
            'porteur_id' => $autrePorteur->id,
            'mentor_id' => $mentor->id,
            'statut' => Projet::STATUT_VALIDE,
            'motif_rejet' => 'Valeur ignorée',
        ]);

        $response->assertRedirect(route('projets.index'));
        $response->assertSessionHas('status');

        $projet = Projet::query()->firstOrFail();

        $this->assertSame($porteur->id, $projet->porteur_id);
        $this->assertSame($domaine->id, $projet->domaine_id);
        $this->assertSame('Application de gestion des déchets', $projet->titre);
        $this->assertSame(Projet::STATUT_BROUILLON, $projet->statut);
        $this->assertNull($projet->mentor_id);
        $this->assertNull($projet->motif_rejet);
    }

    public function test_creation_refuse_les_champs_obligatoires_manquants(): void
    {
        $porteur = User::factory()->porteur()->create();

        $response = $this->actingAs($porteur)
            ->from(route('projets.create'))
            ->post(route('projets.store'), []);

        $response->assertRedirect(route('projets.create'));
        $response->assertSessionHasErrors([
            'titre' => 'Le titre est obligatoire.',
            'resume' => 'Le résumé est obligatoire.',
            'equipe' => "L'équipe est obligatoire.",
            'domaine_id' => 'Le domaine est obligatoire.',
        ]);

        $this->assertDatabaseCount('projets', 0);
    }

    public function test_creation_refuse_un_titre_trop_long_et_un_domaine_inexistant(): void
    {
        $porteur = User::factory()->porteur()->create();

        $response = $this->actingAs($porteur)
            ->from(route('projets.create'))
            ->post(route('projets.store'), [
                'titre' => str_repeat('a', 201),
                'resume' => 'Résumé valide',
                'equipe' => 'Équipe valide',
                'domaine_id' => 999999,
            ]);

        $response->assertRedirect(route('projets.create'));
        $response->assertSessionHasErrors([
            'titre' => 'Le titre ne doit pas dépasser 200 caractères.',
            'domaine_id' => 'Le domaine sélectionné est invalide.',
        ]);

        $this->assertDatabaseCount('projets', 0);
    }

    public function test_modification_autorisee_en_brouillon(): void
    {
        $porteur = User::factory()->porteur()->create();
        $projet = $this->creerProjet($porteur);
        $nouveauDomaine = Domaine::factory()->create();

        $response = $this->actingAs($porteur)
            ->put(route('projets.update', $projet), [
                'titre' => 'Titre modifié',
                'resume' => 'Résumé modifié',
                'equipe' => 'Équipe modifiée',
                'domaine_id' => $nouveauDomaine->id,
            ]);

        $response->assertRedirect(route('projets.index'));
        $response->assertSessionHas('status');

        $projet->refresh();

        $this->assertSame('Titre modifié', $projet->titre);
        $this->assertSame('Résumé modifié', $projet->resume);
        $this->assertSame('Équipe modifiée', $projet->equipe);
        $this->assertSame($nouveauDomaine->id, $projet->domaine_id);
        $this->assertSame(Projet::STATUT_BROUILLON, $projet->statut);
    }

    public function test_modification_autorisee_en_rejete(): void
    {
        $porteur = User::factory()->porteur()->create();
        $projet = $this->creerProjet($porteur, [
            'statut' => Projet::STATUT_REJETE,
            'motif_rejet' => 'Le résumé est trop vague.',
        ]);

        $response = $this->actingAs($porteur)
            ->put(route('projets.update', $projet), [
                'titre' => 'Titre corrigé',
                'resume' => 'Résumé corrigé et précis.',
                'equipe' => 'Équipe complétée',
                'domaine_id' => $projet->domaine_id,
            ]);

        $response->assertRedirect(route('projets.index'));

        $projet->refresh();

        $this->assertSame('Titre corrigé', $projet->titre);
        $this->assertSame(Projet::STATUT_REJETE, $projet->statut);
        $this->assertSame('Le résumé est trop vague.', $projet->motif_rejet);
    }

    public function test_modification_refusee_pour_un_projet_soumis_ou_valide(): void
    {
        $porteur = User::factory()->porteur()->create();

        foreach ([Projet::STATUT_SOUMIS, Projet::STATUT_VALIDE] as $statut) {
            $projet = $this->creerProjet($porteur, ['statut' => $statut]);
            $titreInitial = $projet->titre;

            $this->actingAs($porteur)
                ->get(route('projets.edit', $projet))
                ->assertForbidden();

            $this->actingAs($porteur)
                ->put(route('projets.update', $projet), [
                    'titre' => 'Titre interdit',
                    'resume' => 'Résumé interdit',
                    'equipe' => 'Équipe interdite',
                    'domaine_id' => $projet->domaine_id,
                ])
                ->assertForbidden();

            $projet->refresh();

            $this->assertSame($titreInitial, $projet->titre);
            $this->assertSame($statut, $projet->statut);
        }
    }

    public function test_soumission_depuis_brouillon_et_rejete_efface_le_motif(): void
    {
        $porteur = User::factory()->porteur()->create();

        $brouillon = $this->creerProjet($porteur);
        $rejete = $this->creerProjet($porteur, [
            'statut' => Projet::STATUT_REJETE,
            'motif_rejet' => 'Motif de rejet à effacer.',
        ]);

        $this->actingAs($porteur)
            ->post(route('projets.soumettre', $brouillon))
            ->assertRedirect(route('projets.index'))
            ->assertSessionHas('status');

        $brouillon->refresh();

        $this->assertSame(Projet::STATUT_SOUMIS, $brouillon->statut);
        $this->assertNull($brouillon->motif_rejet);

        $this->actingAs($porteur)
            ->post(route('projets.soumettre', $rejete))
            ->assertRedirect(route('projets.index'))
            ->assertSessionHas('status');

        $rejete->refresh();

        $this->assertSame(Projet::STATUT_SOUMIS, $rejete->statut);
        $this->assertNull($rejete->motif_rejet);
    }

    public function test_soumission_refusee_pour_soumis_valide_ou_autre_porteur(): void
    {
        $porteur = User::factory()->porteur()->create();
        $autrePorteur = User::factory()->porteur()->create();

        $soumis = $this->creerProjet($porteur, ['statut' => Projet::STATUT_SOUMIS]);
        $valide = $this->creerProjet($porteur, ['statut' => Projet::STATUT_VALIDE]);

        $this->actingAs($porteur)
            ->post(route('projets.soumettre', $soumis))
            ->assertForbidden();

        $this->actingAs($porteur)
            ->post(route('projets.soumettre', $valide))
            ->assertForbidden();

        $brouillon = $this->creerProjet($porteur);

        $this->actingAs($autrePorteur)
            ->post(route('projets.soumettre', $brouillon))
            ->assertForbidden();

        $this->assertSame(Projet::STATUT_SOUMIS, $soumis->refresh()->statut);
        $this->assertSame(Projet::STATUT_VALIDE, $valide->refresh()->statut);
        $this->assertSame(Projet::STATUT_BROUILLON, $brouillon->refresh()->statut);
    }

    public function test_un_autre_porteur_ne_peut_pas_voir_modifier_ou_soumettre_le_projet(): void
    {
        $porteur = User::factory()->porteur()->create();
        $autrePorteur = User::factory()->porteur()->create();
        $projet = $this->creerProjet($porteur);
        $titreInitial = $projet->titre;

        $this->actingAs($autrePorteur)
            ->get(route('projets.show', $projet))
            ->assertForbidden();

        $this->actingAs($autrePorteur)
            ->get(route('projets.edit', $projet))
            ->assertForbidden();

        $this->actingAs($autrePorteur)
            ->put(route('projets.update', $projet), [
                'titre' => 'Titre interdit',
                'resume' => 'Résumé interdit',
                'equipe' => 'Équipe interdite',
                'domaine_id' => $projet->domaine_id,
            ])
            ->assertForbidden();

        $this->actingAs($autrePorteur)
            ->post(route('projets.soumettre', $projet))
            ->assertForbidden();

        $projet->refresh();

        $this->assertSame($titreInitial, $projet->titre);
        $this->assertSame(Projet::STATUT_BROUILLON, $projet->statut);
    }

    public function test_index_affiche_les_projets_du_porteur_avec_statut_et_motif(): void
    {
        $porteur = User::factory()->porteur()->create();
        $autrePorteur = User::factory()->porteur()->create();
        $domaine = Domaine::factory()->create(['nom' => 'Informatique']);

        $brouillon = $this->creerProjet($porteur, [
            'titre' => 'Projet brouillon',
            'domaine_id' => $domaine->id,
            'statut' => Projet::STATUT_BROUILLON,
        ]);
        $soumis = $this->creerProjet($porteur, [
            'titre' => 'Projet soumis',
            'domaine_id' => $domaine->id,
            'statut' => Projet::STATUT_SOUMIS,
        ]);
        $rejete = $this->creerProjet($porteur, [
            'titre' => 'Projet rejeté',
            'domaine_id' => $domaine->id,
            'statut' => Projet::STATUT_REJETE,
            'motif_rejet' => 'Le résumé manque de précision.',
        ]);
        $this->creerProjet($autrePorteur, ['titre' => 'Projet confidentiel']);

        $response = $this->actingAs($porteur)->get(route('projets.index'));

        $response->assertOk();
        $response->assertSee($brouillon->titre);
        $response->assertSee('Brouillon');
        $response->assertSee($soumis->titre);
        $response->assertSee('Soumis');
        $response->assertSee($rejete->titre);
        $response->assertSee('Rejeté');
        $response->assertSee('Le résumé manque de précision.');
        $response->assertSee('Informatique');
        $response->assertDontSee('Projet confidentiel');
    }

    public function test_index_est_pagine_par_dix_projets(): void
    {
        $porteur = User::factory()->porteur()->create();
        $domaine = Domaine::factory()->create();

        Projet::factory()->count(11)->create([
            'porteur_id' => $porteur->id,
            'domaine_id' => $domaine->id,
        ]);

        $this->actingAs($porteur)
            ->get(route('projets.index'))
            ->assertOk()
            ->assertViewHas('projets', function ($projets) {
                return $projets->perPage() === 10
                    && $projets->total() === 11
                    && $projets->count() === 10;
            });

        $this->actingAs($porteur)
            ->get(route('projets.index', ['page' => 2]))
            ->assertOk()
            ->assertViewHas('projets', function ($projets) {
                return $projets->count() === 1;
            });
    }

    public function test_detail_affiche_statut_motif_domaine_et_equipe(): void
    {
        $porteur = User::factory()->porteur()->create();
        $domaine = Domaine::factory()->create(['nom' => 'Énergie']);
        $projet = $this->creerProjet($porteur, [
            'titre' => 'Mini-centrale solaire',
            'resume' => 'Un résumé détaillé du projet.',
            'equipe' => 'Étudiants en génie énergétique',
            'domaine_id' => $domaine->id,
            'statut' => Projet::STATUT_REJETE,
            'motif_rejet' => 'Le dimensionnement doit être précisé.',
        ]);

        $response = $this->actingAs($porteur)
            ->get(route('projets.show', $projet));

        $response->assertOk();
        $response->assertSee('Mini-centrale solaire');
        $response->assertSee('Un résumé détaillé du projet.');
        $response->assertSee('Étudiants en génie énergétique');
        $response->assertSee('Énergie');
        $response->assertSee('Rejeté');
        $response->assertSee('Le dimensionnement doit être précisé.');
    }

    public function test_un_administrateur_peut_consulter_un_projet_sans_pouvoir_le_modifier(): void
    {
        $porteur = User::factory()->porteur()->create();
        $administrateur = User::factory()->administrateur()->create();
        $projet = $this->creerProjet($porteur, ['titre' => 'Projet à consulter']);

        $this->actingAs($administrateur)
            ->get(route('projets.show', $projet))
            ->assertOk()
            ->assertSee('Projet à consulter');

        $this->actingAs($administrateur)
            ->get(route('projets.edit', $projet))
            ->assertForbidden();

        $this->actingAs($administrateur)
            ->put(route('projets.update', $projet), [
                'titre' => 'Titre interdit',
                'resume' => 'Résumé interdit',
                'equipe' => 'Équipe interdite',
                'domaine_id' => $projet->domaine_id,
            ])
            ->assertForbidden();

        $this->actingAs($administrateur)
            ->post(route('projets.soumettre', $projet))
            ->assertForbidden();
    }

    public function test_creation_est_reservee_au_role_porteur(): void
    {
        $domaine = Domaine::factory()->create();

        foreach ([
            User::factory()->administrateur()->create(),
            User::factory()->mentor()->create(),
        ] as $utilisateur) {
            $this->actingAs($utilisateur)
                ->get(route('projets.create'))
                ->assertForbidden();

            $this->actingAs($utilisateur)
                ->post(route('projets.store'), [
                    'titre' => 'Titre interdit',
                    'resume' => 'Résumé interdit',
                    'equipe' => 'Équipe interdite',
                    'domaine_id' => $domaine->id,
                ])
                ->assertForbidden();
        }

        $this->assertDatabaseCount('projets', 0);
    }

    public function test_les_formulaires_de_creation_et_modification_sont_prepares(): void
    {
        $porteur = User::factory()->porteur()->create();
        $domaine = Domaine::factory()->create(['nom' => 'Agriculture']);
        $projet = $this->creerProjet($porteur, [
            'titre' => 'Projet initial',
            'resume' => 'Résumé initial',
            'equipe' => 'Équipe initiale',
            'domaine_id' => $domaine->id,
        ]);

        $this->actingAs($porteur)
            ->get(route('projets.create'))
            ->assertOk()
            ->assertSee('Agriculture')
            ->assertSee('Créer le projet');

        $this->actingAs($porteur)
            ->get(route('projets.edit', $projet))
            ->assertOk()
            ->assertSee('Projet initial')
            ->assertSee('Résumé initial')
            ->assertSee('Équipe initiale')
            ->assertSee('Agriculture')
            ->assertSee('name="_method"', false)
            ->assertSee('value="PUT"', false);
    }

    public function test_les_routes_projets_sont_protegees_pour_les_visiteurs(): void
    {
        $this->get(route('projets.index'))
            ->assertRedirect(route('connexion.create'));

        $this->post(route('projets.store'), [])
            ->assertRedirect(route('connexion.create'));

        $this->post(route('projets.soumettre', 1))
            ->assertRedirect(route('connexion.create'));
    }

    private function creerProjet(User $porteur, array $attributs = []): Projet
    {
        if (! array_key_exists('domaine_id', $attributs)) {
            $attributs['domaine_id'] = Domaine::factory()->create()->id;
        }

        return Projet::factory()->create(array_merge([
            'porteur_id' => $porteur->id,
        ], $attributs));
    }
}

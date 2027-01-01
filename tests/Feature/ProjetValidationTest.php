<?php

namespace Tests\Feature;

use App\Models\Domaine;
use App\Models\Projet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

/**
 * Tests du parcours d'administration des projets (F04, RG03, RG05, RG06, RG07).
 *
 * Champs de `data-model.md` couverts : `Projet.statut`, `Projet.motif_rejet`.
 */
class ProjetValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_administrateur_voit_uniquement_les_projets_soumis_avec_leurs_details(): void
    {
        $administrateur = User::factory()->administrateur()->create();
        $porteur = User::factory()->porteur()->create(['name' => 'Awa Diallo']);
        $domaine = Domaine::factory()->create(['nom' => 'Informatique']);

        $this->creerProjet([
            'porteur_id' => $porteur->id,
            'domaine_id' => $domaine->id,
            'titre' => 'Projet soumis visible',
            'resume' => 'Un résumé détaillé du projet soumis.',
            'equipe' => 'Équipe de trois étudiants.',
            'statut' => Projet::STATUT_SOUMIS,
        ]);
        $this->creerProjet([
            'titre' => 'Projet brouillon caché',
            'statut' => Projet::STATUT_BROUILLON,
        ]);
        $this->creerProjet([
            'titre' => 'Projet rejeté caché',
            'statut' => Projet::STATUT_REJETE,
            'motif_rejet' => 'Motif déjà traité.',
        ]);
        $this->creerProjet([
            'titre' => 'Projet validé caché',
            'statut' => Projet::STATUT_VALIDE,
        ]);

        $response = $this->actingAs($administrateur)
            ->get(route('admin.projets.index'));

        $response->assertOk();
        $response->assertSee('Projets soumis');
        $response->assertSee('Projet soumis visible');
        $response->assertSee('Awa Diallo');
        $response->assertSee('Informatique');
        $response->assertSee('Un résumé détaillé du projet soumis.');
        $response->assertSee('Équipe de trois étudiants.');
        $response->assertSee('Valider');
        $response->assertSee('Motif de rejet');
        $response->assertDontSee('Projet brouillon caché');
        $response->assertDontSee('Projet rejeté caché');
        $response->assertDontSee('Projet validé caché');
    }

    public function test_la_liste_des_projets_soumis_est_paginee_par_quinze(): void
    {
        $administrateur = User::factory()->administrateur()->create();
        $domaine = Domaine::factory()->create();

        for ($i = 1; $i <= 16; $i++) {
            Projet::factory()->soumis()->create([
                'titre' => sprintf('Projet soumis %02d', $i),
                'domaine_id' => $domaine->id,
            ]);
        }

        $this->actingAs($administrateur)
            ->get(route('admin.projets.index'))
            ->assertOk()
            ->assertViewHas('projets', function ($projets) {
                return $projets->perPage() === 15
                    && $projets->total() === 16
                    && $projets->count() === 15;
            });

        $this->actingAs($administrateur)
            ->get(route('admin.projets.index', ['page' => 2]))
            ->assertOk()
            ->assertViewHas('projets', function ($projets) {
                return $projets->count() === 1;
            });
    }

    public function test_l_administrateur_valide_un_projet_soumis(): void
    {
        $administrateur = User::factory()->administrateur()->create();
        $projet = Projet::factory()->soumis()->create();

        $response = $this->actingAs($administrateur)
            ->post(route('admin.projets.valider', $projet));

        $response->assertRedirect(route('admin.projets.index'));
        $response->assertSessionHas('status');

        $projet->refresh();

        $this->assertSame(Projet::STATUT_VALIDE, $projet->statut);
        $this->assertNull($projet->motif_rejet);
    }

    public function test_l_administrateur_rejette_un_projet_soumis_avec_un_motif(): void
    {
        $administrateur = User::factory()->administrateur()->create();
        $projet = Projet::factory()->soumis()->create();

        $response = $this->actingAs($administrateur)
            ->post(route('admin.projets.rejeter', $projet), [
                'motif_rejet' => '  Le résumé doit être plus précis.  ',
            ]);

        $response->assertRedirect(route('admin.projets.index'));
        $response->assertSessionHas('status');

        $projet->refresh();

        $this->assertSame(Projet::STATUT_REJETE, $projet->statut);
        $this->assertSame('Le résumé doit être plus précis.', $projet->motif_rejet);
    }

    public function test_le_rejet_sans_motif_ou_avec_un_motif_d_espaces_est_refuse(): void
    {
        $administrateur = User::factory()->administrateur()->create();
        $projet = Projet::factory()->soumis()->create();

        foreach ([[], ['motif_rejet' => '   '], ['motif_rejet' => " \n\t "]] as $donnees) {
            $response = $this->actingAs($administrateur)
                ->from(route('admin.projets.index'))
                ->post(route('admin.projets.rejeter', $projet), $donnees);

            $response->assertRedirect(route('admin.projets.index'));
            $response->assertSessionHasErrors('motif_rejet');

            $projet->refresh();

            $this->assertSame(Projet::STATUT_SOUMIS, $projet->statut);
            $this->assertNull($projet->motif_rejet);
        }
    }

    public function test_un_projet_rejete_est_corrige_puis_resoumis_et_revalide(): void
    {
        $administrateur = User::factory()->administrateur()->create();
        $porteur = User::factory()->porteur()->create();
        $domaine = Domaine::factory()->create();
        $projet = Projet::factory()->soumis()->create([
            'porteur_id' => $porteur->id,
            'domaine_id' => $domaine->id,
        ]);

        $this->actingAs($administrateur)
            ->post(route('admin.projets.rejeter', $projet), [
                'motif_rejet' => 'L’équipe doit être détaillée.',
            ])
            ->assertRedirect(route('admin.projets.index'));

        $projet->refresh();
        $this->assertSame(Projet::STATUT_REJETE, $projet->statut);

        $this->actingAs($porteur)
            ->get(route('projets.index'))
            ->assertOk()
            ->assertSee('Rejeté')
            ->assertSee('L’équipe doit être détaillée.');

        $this->actingAs($porteur)
            ->put(route('projets.update', $projet), [
                'titre' => 'Titre corrigé',
                'resume' => 'Résumé corrigé.',
                'equipe' => 'Équipe détaillée : trois étudiants en génie énergétique.',
                'domaine_id' => $domaine->id,
            ])
            ->assertRedirect(route('projets.index'));

        $projet->refresh();
        $this->assertSame(Projet::STATUT_REJETE, $projet->statut);
        $this->assertSame('L’équipe doit être détaillée.', $projet->motif_rejet);

        $this->actingAs($porteur)
            ->post(route('projets.soumettre', $projet))
            ->assertRedirect(route('projets.index'));

        $projet->refresh();
        $this->assertSame(Projet::STATUT_SOUMIS, $projet->statut);
        $this->assertNull($projet->motif_rejet);

        $this->actingAs($administrateur)
            ->get(route('admin.projets.index'))
            ->assertOk()
            ->assertSee('Titre corrigé');

        $this->actingAs($administrateur)
            ->post(route('admin.projets.valider', $projet))
            ->assertRedirect(route('admin.projets.index'));

        $projet->refresh();
        $this->assertSame(Projet::STATUT_VALIDE, $projet->statut);
    }

    public function test_un_projet_deja_traite_ne_peut_pas_etre_traite_a_nouveau(): void
    {
        $administrateur = User::factory()->administrateur()->create();

        foreach ([Projet::STATUT_BROUILLON, Projet::STATUT_VALIDE] as $statut) {
            $projet = $this->creerProjet(['statut' => $statut]);

            $this->actingAs($administrateur)
                ->post(route('admin.projets.valider', $projet))
                ->assertForbidden();

            $this->actingAs($administrateur)
                ->post(route('admin.projets.rejeter', $projet), [
                    'motif_rejet' => 'Motif interdit.',
                ])
                ->assertForbidden();
        }

        $rejete = $this->creerProjet([
            'statut' => Projet::STATUT_REJETE,
            'motif_rejet' => 'Motif existant.',
        ]);

        $this->actingAs($administrateur)
            ->post(route('admin.projets.valider', $rejete))
            ->assertForbidden();

        $this->actingAs($administrateur)
            ->post(route('admin.projets.rejeter', $rejete), [
                'motif_rejet' => 'Nouveau motif.',
            ])
            ->assertForbidden();

        $soumis = Projet::factory()->soumis()->create();

        $this->actingAs($administrateur)
            ->post(route('admin.projets.valider', $soumis))
            ->assertRedirect(route('admin.projets.index'));

        $this->actingAs($administrateur)
            ->post(route('admin.projets.valider', $soumis))
            ->assertForbidden();

        $this->actingAs($administrateur)
            ->post(route('admin.projets.rejeter', $soumis), [
                'motif_rejet' => 'Trop tard.',
            ])
            ->assertForbidden();

        $this->assertSame(Projet::STATUT_REJETE, $rejete->refresh()->statut);
        $this->assertSame(Projet::STATUT_VALIDE, $soumis->refresh()->statut);
    }

    public function test_les_routes_d_administration_sont_refusees_aux_porteurs_et_mentors(): void
    {
        $projet = Projet::factory()->soumis()->create();

        foreach ([
            User::factory()->porteur()->create(),
            User::factory()->mentor()->create(),
        ] as $utilisateur) {
            $this->actingAs($utilisateur)
                ->get(route('admin.projets.index'))
                ->assertForbidden();

            $this->actingAs($utilisateur)
                ->post(route('admin.projets.valider', $projet))
                ->assertForbidden();

            $this->actingAs($utilisateur)
                ->post(route('admin.projets.rejeter', $projet), [
                    'motif_rejet' => 'Motif interdit.',
                ])
                ->assertForbidden();
        }

        $projet->refresh();

        $this->assertSame(Projet::STATUT_SOUMIS, $projet->statut);
        $this->assertNull($projet->motif_rejet);
    }

    public function test_les_routes_d_administration_sont_protegees_pour_les_visiteurs(): void
    {
        $projet = Projet::factory()->soumis()->create();

        $this->get(route('admin.projets.index'))
            ->assertRedirect(route('connexion.create'));

        $this->post(route('admin.projets.valider', $projet))
            ->assertRedirect(route('connexion.create'));

        $this->post(route('admin.projets.rejeter', $projet), [
            'motif_rejet' => 'Motif interdit.',
        ])->assertRedirect(route('connexion.create'));

        $this->assertSame(Projet::STATUT_SOUMIS, $projet->refresh()->statut);
    }

    public function test_un_projet_valide_reste_prive_et_visible_par_l_administration_et_le_porteur(): void
    {
        $administrateur = User::factory()->administrateur()->create();
        $porteur = User::factory()->porteur()->create();
        $autrePorteur = User::factory()->porteur()->create();
        $mentor = User::factory()->mentor()->create();
        $projet = Projet::factory()->valide()->create([
            'porteur_id' => $porteur->id,
            'titre' => 'Projet validé confidentiel',
        ]);

        $this->actingAs($porteur)
            ->get(route('projets.index'))
            ->assertOk()
            ->assertSee('Projet validé confidentiel')
            ->assertSee('Validé');

        $this->actingAs($administrateur)
            ->get(route('projets.show', $projet))
            ->assertOk()
            ->assertSee('Projet validé confidentiel')
            ->assertSee('Validé');

        $this->actingAs($autrePorteur)
            ->get(route('projets.show', $projet))
            ->assertForbidden();

        $this->actingAs($mentor)
            ->get(route('projets.show', $projet))
            ->assertForbidden();

        Auth::logout();

        $this->get(route('projets.show', $projet))
            ->assertRedirect(route('connexion.create'));

        $this->get(route('accueil'))
            ->assertRedirect(route('connexion.create'));

        $this->get(route('connexion.create'))
            ->assertOk()
            ->assertDontSee('Projet validé confidentiel');

        $this->get(route('inscription.create'))
            ->assertOk()
            ->assertDontSee('Projet validé confidentiel');
    }

    private function creerProjet(array $attributs = []): Projet
    {
        if (! array_key_exists('domaine_id', $attributs)) {
            $attributs['domaine_id'] = Domaine::factory()->create()->id;
        }

        if (! array_key_exists('porteur_id', $attributs)) {
            $attributs['porteur_id'] = User::factory()->porteur()->create()->id;
        }

        return Projet::factory()->create($attributs);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Commentaire;
use App\Models\Domaine;
use App\Models\Jalon;
use App\Models\Projet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests de l'espace mentor et des commentaires (F07, RG09).
 *
 * Champs de `data-model.md` couverts : `Projet.mentor_id`, `Projet.statut`, `Jalon.projet_id`,
 * `Commentaire.jalon_id`, `Commentaire.auteur_id`, `Commentaire.contenu`.
 */
class CommentaireTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_mentor_voit_uniquement_ses_projets_valides_pagines_avec_des_liens_de_suivi(): void
    {
        $mentor = User::factory()->mentor()->create();
        $autreMentor = User::factory()->mentor()->create();
        $domaine = Domaine::factory()->create(['nom' => 'Énergie solaire']);

        $projets = collect();

        for ($i = 1; $i <= 11; $i++) {
            $projets->push(Projet::factory()->valide()->create([
                'mentor_id' => $mentor->id,
                'domaine_id' => $domaine->id,
                'titre' => sprintf('Projet encadré %02d', $i),
            ]));
        }

        Projet::factory()->valide()->create([
            'mentor_id' => $autreMentor->id,
            'titre' => 'Projet autre mentor',
        ]);
        Projet::factory()->create(['titre' => 'Projet brouillon caché']);
        Projet::factory()->soumis()->create(['titre' => 'Projet soumis caché']);
        Projet::factory()->rejete()->create(['titre' => 'Projet rejeté caché']);

        $this->actingAs($mentor)
            ->get(route('mentor.projets.index'))
            ->assertOk()
            ->assertSee('Mes projets')
            ->assertSee('Énergie solaire')
            ->assertSee('Projet encadré 11')
            ->assertSee(route('projets.suivi', $projets->last()), false)
            ->assertDontSee('Projet encadré 01')
            ->assertDontSee('Projet autre mentor')
            ->assertDontSee('Projet brouillon caché')
            ->assertDontSee('Projet soumis caché')
            ->assertDontSee('Projet rejeté caché')
            ->assertViewHas('projets', function ($projetsPage) {
                return $projetsPage->perPage() === 10
                    && $projetsPage->total() === 11
                    && $projetsPage->count() === 10;
            });

        $this->actingAs($mentor)
            ->get(route('mentor.projets.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Projet encadré 01')
            ->assertSee(route('projets.suivi', $projets->first()), false)
            ->assertDontSee('Projet encadré 11')
            ->assertViewHas('projets', function ($projetsPage) {
                return $projetsPage->count() === 1;
            });
    }

    public function test_le_mentor_sans_projet_attribue_voit_un_etat_vide(): void
    {
        $mentor = User::factory()->mentor()->create();
        $autreMentor = User::factory()->mentor()->create();

        Projet::factory()->valide()->create(['titre' => 'Projet sans mentor']);
        Projet::factory()->valide()->create([
            'mentor_id' => $autreMentor->id,
            'titre' => 'Projet attribué à quelqu’un d’autre',
        ]);

        $this->actingAs($mentor)
            ->get(route('mentor.projets.index'))
            ->assertOk()
            ->assertSee('Aucun projet ne vous est attribué pour le moment.')
            ->assertDontSee('Projet sans mentor')
            ->assertDontSee('Projet attribué à quelqu’un d’autre');
    }

    public function test_seul_un_mentor_accede_a_la_liste_et_un_visiteur_est_redirige(): void
    {
        $porteur = User::factory()->porteur()->create();
        $administrateur = User::factory()->administrateur()->create();

        $this->get(route('mentor.projets.index'))
            ->assertRedirect(route('connexion.create'));

        foreach ([$porteur, $administrateur] as $utilisateur) {
            $this->actingAs($utilisateur)
                ->get(route('mentor.projets.index'))
                ->assertForbidden();
        }
    }

    public function test_le_mentor_connecte_arrive_directement_sur_ses_projets_et_les_trouve_dans_la_navigation(): void
    {
        $mentor = User::factory()->mentor()->create([
            'name' => 'Mariam Traoré',
            'email' => 'mentor@example.test',
            'password' => 'motdepasse123',
        ]);

        Projet::factory()->valide()->create([
            'mentor_id' => $mentor->id,
            'titre' => 'Projet attribué au mentor',
        ]);

        $this->post(route('connexion.store'), [
            'email' => 'mentor@example.test',
            'password' => 'motdepasse123',
        ])->assertRedirect(route('mentor.projets.index'));

        $this->assertAuthenticatedAs($mentor);

        $this->get(route('mentor.projets.index'))
            ->assertOk()
            ->assertSee('Projet attribué au mentor')
            ->assertSee('href="'.route('mentor.projets.index').'"', false)
            ->assertSee('Mes projets')
            ->assertSee('Se déconnecter');

        $this->get(route('accueil'))
            ->assertRedirect(route('mentor.projets.index'));

        $this->get(route('connexion.create'))
            ->assertRedirect(route('mentor.projets.index'));
    }

    public function test_un_mentor_commentaire_un_jalon_et_le_commentaire_est_visible_dans_le_suivi(): void
    {
        $porteur = User::factory()->porteur()->create(['name' => 'Awa Diallo']);
        $mentor = User::factory()->mentor()->create(['name' => 'Ibrahim Traoré']);
        $administrateur = User::factory()->administrateur()->create();
        $projet = Projet::factory()->valide()->create([
            'porteur_id' => $porteur->id,
            'mentor_id' => $mentor->id,
            'titre' => 'Irrigation intelligente',
        ]);
        $jalon = Jalon::factory()->create([
            'projet_id' => $projet->id,
            'titre' => 'Prototype terrain',
        ]);

        $this->actingAs($mentor)
            ->get(route('projets.suivi', $projet))
            ->assertOk()
            ->assertSee('Aucun commentaire pour ce jalon.')
            ->assertSee(route('projets.jalons.commentaires.store', [$projet, $jalon]), false)
            ->assertSee('Ajouter un commentaire');

        $this->actingAs($mentor)
            ->post(route('projets.jalons.commentaires.store', [$projet, $jalon]), [
                'contenu' => '  Bonne avancée, poursuivez les tests terrain.  ',
            ])
            ->assertRedirect(route('projets.suivi', $projet).'#jalon-'.$jalon->id)
            ->assertSessionHas('status');

        $commentaire = Commentaire::query()->firstOrFail();

        $this->assertSame($jalon->id, $commentaire->jalon_id);
        $this->assertSame($mentor->id, $commentaire->auteur_id);
        $this->assertSame('Bonne avancée, poursuivez les tests terrain.', $commentaire->contenu);
        $this->assertNotNull($commentaire->created_at);

        $date = $commentaire->created_at->format('d/m/Y');

        foreach ([$mentor, $porteur, $administrateur] as $utilisateur) {
            $this->actingAs($utilisateur)
                ->get(route('projets.suivi', $projet))
                ->assertOk()
                ->assertSee('id="jalon-'.$jalon->id.'"', false)
                ->assertSee('Bonne avancée, poursuivez les tests terrain.')
                ->assertSee('Ibrahim Traoré')
                ->assertSee($date);
        }

        foreach ([$porteur, $administrateur] as $utilisateur) {
            $this->actingAs($utilisateur)
                ->get(route('projets.suivi', $projet))
                ->assertOk()
                ->assertDontSee(route('projets.jalons.commentaires.store', [$projet, $jalon]), false)
                ->assertDontSee('Ajouter un commentaire');
        }
    }

    public function test_un_commentaire_vide_ou_compose_uniquement_d_espaces_est_refuse(): void
    {
        $porteur = User::factory()->porteur()->create();
        $mentor = User::factory()->mentor()->create();
        $projet = Projet::factory()->valide()->create([
            'porteur_id' => $porteur->id,
            'mentor_id' => $mentor->id,
        ]);
        $jalon = Jalon::factory()->create(['projet_id' => $projet->id]);

        $this->actingAs($mentor)
            ->from(route('projets.suivi', $projet))
            ->post(route('projets.jalons.commentaires.store', [$projet, $jalon]), [])
            ->assertRedirect(route('projets.suivi', $projet))
            ->assertSessionHasErrors([
                'contenu' => 'Le commentaire est obligatoire.',
            ]);

        $this->actingAs($mentor)
            ->from(route('projets.suivi', $projet))
            ->post(route('projets.jalons.commentaires.store', [$projet, $jalon]), [
                'contenu' => '   ',
            ])
            ->assertRedirect(route('projets.suivi', $projet))
            ->assertSessionHasErrors('contenu');

        $this->assertDatabaseCount('commentaires', 0);
    }

    public function test_seuls_le_mentor_actuellement_attribue_peut_commenter(): void
    {
        $porteur = User::factory()->porteur()->create();
        $administrateur = User::factory()->administrateur()->create();
        $ancienMentor = User::factory()->mentor()->create();
        $mentorActuel = User::factory()->mentor()->create();
        $autreMentor = User::factory()->mentor()->create();
        $projet = Projet::factory()->valide()->create([
            'porteur_id' => $porteur->id,
            'mentor_id' => $ancienMentor->id,
        ]);
        $jalon = Jalon::factory()->create(['projet_id' => $projet->id]);

        $projet->update(['mentor_id' => $mentorActuel->id]);

        foreach ([$porteur, $administrateur, $autreMentor, $ancienMentor] as $utilisateur) {
            $this->actingAs($utilisateur)
                ->post(route('projets.jalons.commentaires.store', [$projet, $jalon]), [
                    'contenu' => 'Commentaire interdit',
                ])
                ->assertForbidden();
        }

        $this->assertDatabaseCount('commentaires', 0);

        $this->actingAs($mentorActuel)
            ->post(route('projets.jalons.commentaires.store', [$projet, $jalon]), [
                'contenu' => 'Commentaire autorisé',
            ])
            ->assertRedirect(route('projets.suivi', $projet).'#jalon-'.$jalon->id);

        $this->assertDatabaseHas('commentaires', [
            'jalon_id' => $jalon->id,
            'auteur_id' => $mentorActuel->id,
            'contenu' => 'Commentaire autorisé',
        ]);
    }

    public function test_un_mentor_ne_peut_pas_commenter_un_jalon_d_un_autre_projet(): void
    {
        $mentor = User::factory()->mentor()->create();
        $projetA = Projet::factory()->valide()->create(['mentor_id' => $mentor->id]);
        $projetB = Projet::factory()->valide()->create(['mentor_id' => $mentor->id]);
        $jalonB = Jalon::factory()->create(['projet_id' => $projetB->id]);

        $this->actingAs($mentor)
            ->post(route('projets.jalons.commentaires.store', [$projetA, $jalonB]), [
                'contenu' => 'Commentaire hors périmètre',
            ])
            ->assertNotFound();

        $this->assertDatabaseCount('commentaires', 0);
    }

    public function test_un_visiteur_est_redirige_vers_la_connexion_pour_commenter(): void
    {
        $mentor = User::factory()->mentor()->create();
        $projet = Projet::factory()->valide()->create(['mentor_id' => $mentor->id]);
        $jalon = Jalon::factory()->create(['projet_id' => $projet->id]);

        $this->post(route('projets.jalons.commentaires.store', [$projet, $jalon]), [
            'contenu' => 'Commentaire visiteur',
        ])->assertRedirect(route('connexion.create'));

        $this->assertDatabaseCount('commentaires', 0);
    }
}

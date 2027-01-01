<?php

namespace Tests\Feature;

use App\Models\Domaine;
use App\Models\Projet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

/**
 * Tests de l'attribution et du remplacement des mentors (F05, RG08).
 *
 * Champs de `data-model.md` couverts : `Projet.mentor_id`, `Projet.statut`, `User.role`.
 */
class MentoratTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_administrateur_voit_la_liste_paginee_des_projets_valides_et_des_mentors(): void
    {
        $administrateur = User::factory()->administrateur()->create();
        $porteur = User::factory()->porteur()->create(['name' => 'Awa Diallo']);
        $mentor = User::factory()->mentor()->create(['name' => 'Ibrahim Traoré']);
        $domaine = Domaine::factory()->create(['nom' => 'Agriculture']);

        for ($i = 1; $i <= 16; $i++) {
            Projet::factory()->valide()->create([
                'porteur_id' => $porteur->id,
                'domaine_id' => $domaine->id,
                'titre' => sprintf('Projet affecté %02d', $i),
            ]);
        }

        $projetAvecMentor = Projet::factory()->valide()->create([
            'porteur_id' => $porteur->id,
            'domaine_id' => $domaine->id,
            'mentor_id' => $mentor->id,
            'titre' => 'Projet déjà encadré',
        ]);

        $brouillon = Projet::factory()->create(['titre' => 'Projet brouillon caché']);
        $soumis = Projet::factory()->soumis()->create(['titre' => 'Projet soumis caché']);
        $rejete = Projet::factory()->rejete()->create(['titre' => 'Projet rejeté caché']);

        $response = $this->actingAs($administrateur)
            ->get(route('admin.projets.mentors.index'));

        $response->assertOk()
            ->assertSee('Attribution des mentors')
            ->assertSee('Awa Diallo')
            ->assertSee('Agriculture')
            ->assertSee('Ibrahim Traoré')
            ->assertSee('Aucun mentor')
            ->assertSee(route('admin.projets.mentor.update', $projetAvecMentor), false)
            ->assertSee('name="_method"', false)
            ->assertSee('value="PATCH"', false)
            ->assertDontSee($brouillon->titre)
            ->assertDontSee($soumis->titre)
            ->assertDontSee($rejete->titre)
            ->assertViewHas('projets', function ($projets) {
                return $projets->perPage() === 15
                    && $projets->total() === 17
                    && $projets->count() === 15;
            })
            ->assertViewHas('mentors', function ($mentors) use ($mentor) {
                return $mentors->contains('id', $mentor->id)
                    && $mentors->every(fn (User $compte) => $compte->isMentor());
            });

        $this->actingAs($administrateur)
            ->get(route('admin.projets.mentors.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Projet affecté 01')
            ->assertViewHas('projets', function ($projets) {
                return $projets->count() === 2;
            });
    }

    public function test_l_administrateur_attribue_puis_remplace_un_mentor(): void
    {
        $administrateur = User::factory()->administrateur()->create();
        $premierMentor = User::factory()->mentor()->create();
        $secondMentor = User::factory()->mentor()->create();
        $projet = Projet::factory()->valide()->create();

        $this->actingAs($administrateur)
            ->patch(route('admin.projets.mentor.update', $projet), [
                'mentor_id' => $premierMentor->id,
            ])
            ->assertRedirect(route('admin.projets.mentors.index'))
            ->assertSessionHas('status');

        $projet->refresh();

        $this->assertSame($premierMentor->id, $projet->mentor_id);
        $this->assertTrue(Gate::forUser($premierMentor)->allows('suivre', $projet));

        $this->actingAs($administrateur)
            ->patch(route('admin.projets.mentor.update', $projet), [
                'mentor_id' => $secondMentor->id,
            ])
            ->assertRedirect(route('admin.projets.mentors.index'))
            ->assertSessionHas('status');

        $projet->refresh();

        $this->assertSame($secondMentor->id, $projet->mentor_id);
        $this->assertFalse(Gate::forUser($premierMentor)->allows('suivre', $projet));
        $this->assertTrue(Gate::forUser($secondMentor)->allows('suivre', $projet));
    }

    public function test_l_attribution_refuse_un_compte_sans_role_mentor_ou_inexistant(): void
    {
        $administrateur = User::factory()->administrateur()->create();
        $porteur = User::factory()->porteur()->create();
        $projet = Projet::factory()->valide()->create();

        foreach ([$porteur->id, $administrateur->id, 999999] as $mentorId) {
            $this->actingAs($administrateur)
                ->from(route('admin.projets.mentors.index'))
                ->patch(route('admin.projets.mentor.update', $projet), [
                    'mentor_id' => $mentorId,
                ])
                ->assertRedirect(route('admin.projets.mentors.index'))
                ->assertSessionHasErrors([
                    'mentor_id' => 'Le mentor sélectionné est invalide.',
                ]);

            $this->assertNull($projet->refresh()->mentor_id);
        }

        $this->actingAs($administrateur)
            ->from(route('admin.projets.mentors.index'))
            ->patch(route('admin.projets.mentor.update', $projet), [])
            ->assertRedirect(route('admin.projets.mentors.index'))
            ->assertSessionHasErrors([
                'mentor_id' => 'Le mentor est obligatoire.',
            ]);

        $this->assertNull($projet->refresh()->mentor_id);
    }

    public function test_l_attribution_refuse_un_projet_non_valide(): void
    {
        $administrateur = User::factory()->administrateur()->create();
        $mentor = User::factory()->mentor()->create();

        $projets = [
            Projet::factory()->create(),
            Projet::factory()->soumis()->create(),
            Projet::factory()->rejete()->create(),
        ];

        foreach ($projets as $projet) {
            $this->actingAs($administrateur)
                ->patch(route('admin.projets.mentor.update', $projet), [
                    'mentor_id' => $mentor->id,
                ])
                ->assertForbidden();

            $this->assertNull($projet->refresh()->mentor_id);
        }
    }

    public function test_un_non_administrateur_ne_peut_pas_attribuer_un_mentor(): void
    {
        $porteur = User::factory()->porteur()->create();
        $mentor = User::factory()->mentor()->create();
        $autreMentor = User::factory()->mentor()->create();
        $projet = Projet::factory()->valide()->create([
            'porteur_id' => $porteur->id,
        ]);

        foreach ([$porteur, $mentor, $autreMentor] as $utilisateur) {
            $this->actingAs($utilisateur)
                ->get(route('admin.projets.mentors.index'))
                ->assertForbidden();

            $this->actingAs($utilisateur)
                ->patch(route('admin.projets.mentor.update', $projet), [
                    'mentor_id' => $mentor->id,
                ])
                ->assertForbidden();
        }

        $this->assertNull($projet->refresh()->mentor_id);
    }

    public function test_les_routes_d_attribution_sont_protegees_pour_les_visiteurs(): void
    {
        $mentor = User::factory()->mentor()->create();
        $projet = Projet::factory()->valide()->create();

        $this->get(route('admin.projets.mentors.index'))
            ->assertRedirect(route('connexion.create'));

        $this->patch(route('admin.projets.mentor.update', $projet), [
            'mentor_id' => $mentor->id,
        ])->assertRedirect(route('connexion.create'));

        $this->assertNull($projet->refresh()->mentor_id);
    }

    public function test_la_page_affiche_un_etat_vide_sans_projet_valide(): void
    {
        $administrateur = User::factory()->administrateur()->create();

        Projet::factory()->create(['titre' => 'Projet brouillon']);
        Projet::factory()->soumis()->create(['titre' => 'Projet soumis']);
        Projet::factory()->rejete()->create(['titre' => 'Projet rejeté']);

        $this->actingAs($administrateur)
            ->get(route('admin.projets.mentors.index'))
            ->assertOk()
            ->assertSee('Aucun projet validé à attribuer pour le moment.');
    }
}

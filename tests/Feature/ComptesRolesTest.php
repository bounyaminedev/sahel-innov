<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests de la gestion des comptes et des rôles (F02, RG02).
 *
 * Champ de `data-model.md` couvert : `User.role`.
 */
class ComptesRolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_administrateur_voit_la_liste_paginee_des_comptes(): void
    {
        $administrateur = User::factory()->administrateur()->create();

        User::factory()->porteur()->count(15)->create();

        $this->actingAs($administrateur)
            ->get(route('admin.comptes.index'))
            ->assertOk()
            ->assertSee('Comptes et rôles')
            ->assertSee('Affichage de')
            ->assertSee('Précédent')
            ->assertDontSee('Previous')
            ->assertDontSee('Showing')
            ->assertViewHas('comptes', function ($comptes) {
                return $comptes->perPage() === 15
                    && $comptes->total() === 16
                    && $comptes->count() === 15;
            });

        $this->actingAs($administrateur)
            ->get(route('admin.comptes.index', ['page' => 2]))
            ->assertOk()
            ->assertViewHas('comptes', function ($comptes) {
                return $comptes->count() === 1;
            });
    }

    public function test_la_navigation_administrateur_affiche_le_lien_de_gestion_des_comptes(): void
    {
        $administrateur = User::factory()->administrateur()->create();

        $this->actingAs($administrateur)
            ->get(route('admin.comptes.index'))
            ->assertOk()
            ->assertSee('Administration des projets')
            ->assertSee('Administration des comptes')
            ->assertSee(route('admin.comptes.index'));
    }

    public function test_la_navigation_ne_montre_pas_les_liens_d_administration_aux_non_administrateurs(): void
    {
        foreach ([
            User::factory()->porteur()->create(),
            User::factory()->mentor()->create(),
        ] as $utilisateur) {
            $this->actingAs($utilisateur)
                ->get(route('projets.index'))
                ->assertOk()
                ->assertDontSee('Administration des projets')
                ->assertDontSee('Administration des comptes');
        }
    }

    public function test_la_liste_des_comptes_affiche_nom_email_role_et_formulaire_de_changement(): void
    {
        $administrateur = User::factory()->administrateur()->create([
            'name' => 'Administratrice Test',
            'email' => 'administratrice@example.test',
        ]);
        $porteur = User::factory()->porteur()->create([
            'name' => 'Awa Diallo',
            'email' => 'awa@example.test',
        ]);
        $mentor = User::factory()->mentor()->create([
            'name' => 'Ibrahim Traoré',
            'email' => 'ibrahim@example.test',
        ]);

        $response = $this->actingAs($administrateur)
            ->get(route('admin.comptes.index'));

        $response->assertOk();
        $response->assertSee('Administratrice Test');
        $response->assertSee('administratrice@example.test');
        $response->assertSee('Awa Diallo');
        $response->assertSee('awa@example.test');
        $response->assertSee('Ibrahim Traoré');
        $response->assertSee('ibrahim@example.test');

        $response->assertSee('Administrateur');
        $response->assertSee('Porteur');
        $response->assertSee('Mentor');

        $response->assertSee(route('admin.comptes.role.update', $porteur));
        $response->assertSee(route('admin.comptes.role.update', $mentor));
        $response->assertSee('name="_method"', false);
        $response->assertSee('value="PATCH"', false);
    }

    public function test_l_administrateur_change_le_role_d_un_compte_vers_mentor_puis_administrateur(): void
    {
        $administrateur = User::factory()->administrateur()->create();
        $compte = User::factory()->porteur()->create();

        $response = $this->actingAs($administrateur)
            ->patch(route('admin.comptes.role.update', $compte), [
                'role' => User::ROLE_MENTOR,
            ]);

        $response->assertRedirect(route('admin.comptes.index'));
        $response->assertSessionHas('status');
        $this->assertSame(User::ROLE_MENTOR, $compte->refresh()->role);

        $response = $this->actingAs($administrateur)
            ->patch(route('admin.comptes.role.update', $compte), [
                'role' => User::ROLE_ADMINISTRATEUR,
            ]);

        $response->assertRedirect(route('admin.comptes.index'));
        $response->assertSessionHas('status');
        $this->assertSame(User::ROLE_ADMINISTRATEUR, $compte->refresh()->role);
    }

    public function test_le_changement_de_role_refuse_un_role_absent_ou_invalide(): void
    {
        $administrateur = User::factory()->administrateur()->create();
        $compte = User::factory()->porteur()->create();

        $this->actingAs($administrateur)
            ->from(route('admin.comptes.index'))
            ->patch(route('admin.comptes.role.update', $compte), [])
            ->assertRedirect(route('admin.comptes.index'))
            ->assertSessionHasErrors([
                'role' => 'Le rôle est obligatoire.',
            ]);

        $this->actingAs($administrateur)
            ->from(route('admin.comptes.index'))
            ->patch(route('admin.comptes.role.update', $compte), [
                'role' => 'super-administrateur',
            ])
            ->assertRedirect(route('admin.comptes.index'))
            ->assertSessionHasErrors([
                'role' => 'Le rôle sélectionné est invalide.',
            ]);

        $this->assertSame(User::ROLE_PORTEUR, $compte->refresh()->role);
    }

    public function test_l_administrateur_ne_peut_pas_modifier_son_propre_role(): void
    {
        $administrateur = User::factory()->administrateur()->create();

        $this->actingAs($administrateur)
            ->patch(route('admin.comptes.role.update', $administrateur), [
                'role' => User::ROLE_PORTEUR,
            ])
            ->assertForbidden();

        $this->assertSame(User::ROLE_ADMINISTRATEUR, $administrateur->refresh()->role);

        $this->actingAs($administrateur)
            ->get(route('admin.comptes.index'))
            ->assertOk()
            ->assertDontSee(route('admin.comptes.role.update', $administrateur));
    }

    public function test_les_porteurs_et_mentors_ne_peuvent_pas_gerer_les_comptes(): void
    {
        $cible = User::factory()->porteur()->create();

        foreach ([
            User::factory()->porteur()->create(),
            User::factory()->mentor()->create(),
        ] as $utilisateur) {
            $this->actingAs($utilisateur)
                ->get(route('admin.comptes.index'))
                ->assertForbidden();

            $this->actingAs($utilisateur)
                ->patch(route('admin.comptes.role.update', $cible), [
                    'role' => User::ROLE_ADMINISTRATEUR,
                ])
                ->assertForbidden();
        }

        $this->assertSame(User::ROLE_PORTEUR, $cible->refresh()->role);
    }

    public function test_les_routes_de_gestion_des_comptes_sont_protegees_pour_les_visiteurs(): void
    {
        $compte = User::factory()->porteur()->create();

        $this->get(route('admin.comptes.index'))
            ->assertRedirect(route('connexion.create'));

        $this->patch(route('admin.comptes.role.update', $compte), [
            'role' => User::ROLE_ADMINISTRATEUR,
        ])->assertRedirect(route('connexion.create'));

        $this->assertSame(User::ROLE_PORTEUR, $compte->refresh()->role);
    }

    public function test_une_inscription_publique_attribue_toujours_le_role_porteur(): void
    {
        $response = $this->post(route('inscription.store'), [
            'name' => 'Amina Diallo',
            'email' => 'amina@example.test',
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
            'role' => User::ROLE_ADMINISTRATEUR,
        ]);

        $response->assertRedirect('/projets');

        $compte = User::query()->where('email', 'amina@example.test')->firstOrFail();

        $this->assertSame(User::ROLE_PORTEUR, $compte->role);
    }
}

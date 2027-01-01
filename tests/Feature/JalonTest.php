<?php

namespace Tests\Feature;

use App\Models\Jalon;
use App\Models\Projet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests de la gestion des jalons d'un projet validé (F06, RG09, RG10).
 *
 * Champs de `data-model.md` couverts : `Jalon.projet_id`, `Jalon.titre`, `Jalon.echeance`,
 * `Jalon.termine`, `Projet.statut`, `Projet.porteur_id`.
 */
class JalonTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_porteur_ajoute_un_jalon_non_termine_avec_echeance_facultative(): void
    {
        $porteur = User::factory()->porteur()->create();
        $projet = Projet::factory()->valide()->create([
            'porteur_id' => $porteur->id,
        ]);

        $this->actingAs($porteur)
            ->post(route('projets.jalons.store', $projet), [
                'titre' => '  Rédiger le cahier des charges  ',
                'echeance' => '2027-02-15',
                'termine' => true,
            ])
            ->assertRedirect(route('projets.suivi', $projet))
            ->assertSessionHas('status');

        $jalon = Jalon::query()->firstOrFail();

        $this->assertSame($projet->id, $jalon->projet_id);
        $this->assertSame('Rédiger le cahier des charges', $jalon->titre);
        $this->assertSame('2027-02-15', $jalon->echeance?->format('Y-m-d'));
        $this->assertFalse($jalon->termine);

        $this->actingAs($porteur)
            ->post(route('projets.jalons.store', $projet), [
                'titre' => 'Préparer la démonstration',
            ])
            ->assertRedirect(route('projets.suivi', $projet))
            ->assertSessionHas('status');

        $secondJalon = Jalon::query()
            ->where('titre', 'Préparer la démonstration')
            ->firstOrFail();

        $this->assertNull($secondJalon->echeance);
        $this->assertFalse($secondJalon->termine);
    }

    public function test_l_ajout_refuse_un_titre_vide_trop_long_ou_une_echeance_invalide(): void
    {
        $porteur = User::factory()->porteur()->create();
        $projet = Projet::factory()->valide()->create([
            'porteur_id' => $porteur->id,
        ]);

        $this->actingAs($porteur)
            ->from(route('projets.suivi', $projet))
            ->post(route('projets.jalons.store', $projet), [])
            ->assertRedirect(route('projets.suivi', $projet))
            ->assertSessionHasErrors([
                'titre' => 'Le titre du jalon est obligatoire.',
            ]);

        $this->actingAs($porteur)
            ->from(route('projets.suivi', $projet))
            ->post(route('projets.jalons.store', $projet), [
                'titre' => '   ',
            ])
            ->assertRedirect(route('projets.suivi', $projet))
            ->assertSessionHasErrors('titre');

        $this->actingAs($porteur)
            ->from(route('projets.suivi', $projet))
            ->post(route('projets.jalons.store', $projet), [
                'titre' => str_repeat('a', 201),
            ])
            ->assertRedirect(route('projets.suivi', $projet))
            ->assertSessionHasErrors([
                'titre' => 'Le titre du jalon ne doit pas dépasser 200 caractères.',
            ]);

        $this->actingAs($porteur)
            ->from(route('projets.suivi', $projet))
            ->post(route('projets.jalons.store', $projet), [
                'titre' => 'Titre valide',
                'echeance' => 'date-invalide',
            ])
            ->assertRedirect(route('projets.suivi', $projet))
            ->assertSessionHasErrors([
                'echeance' => "L'échéance doit être une date valide.",
            ]);

        $this->assertDatabaseCount('jalons', 0);
    }

    public function test_le_porteur_modifie_le_titre_et_l_echeance_sans_modifier_termine(): void
    {
        $porteur = User::factory()->porteur()->create();
        $projet = Projet::factory()->valide()->create([
            'porteur_id' => $porteur->id,
        ]);
        $jalon = Jalon::factory()->create([
            'projet_id' => $projet->id,
            'titre' => 'Ancien titre',
            'echeance' => '2027-01-10',
            'termine' => false,
        ]);

        $this->actingAs($porteur)
            ->put(route('projets.jalons.update', [$projet, $jalon]), [
                'titre' => '  Nouveau titre  ',
                'echeance' => '2027-03-20',
                'termine' => true,
            ])
            ->assertRedirect(route('projets.suivi', $projet))
            ->assertSessionHas('status');

        $jalon->refresh();

        $this->assertSame('Nouveau titre', $jalon->titre);
        $this->assertSame('2027-03-20', $jalon->echeance?->format('Y-m-d'));
        $this->assertFalse($jalon->termine);
    }

    public function test_la_modification_refuse_un_titre_vide_et_une_echeance_invalide(): void
    {
        $porteur = User::factory()->porteur()->create();
        $projet = Projet::factory()->valide()->create([
            'porteur_id' => $porteur->id,
        ]);
        $jalon = Jalon::factory()->create([
            'projet_id' => $projet->id,
            'titre' => 'Titre initial',
        ]);

        $this->actingAs($porteur)
            ->from(route('projets.suivi', $projet))
            ->put(route('projets.jalons.update', [$projet, $jalon]), [
                'titre' => ' ',
                'echeance' => 'pas-une-date',
            ])
            ->assertRedirect(route('projets.suivi', $projet))
            ->assertSessionHasErrors(['titre', 'echeance']);

        $this->assertSame('Titre initial', $jalon->refresh()->titre);
    }

    public function test_le_porteur_bascule_un_jalon_termine_puis_non_termine(): void
    {
        $porteur = User::factory()->porteur()->create();
        $projet = Projet::factory()->valide()->create([
            'porteur_id' => $porteur->id,
        ]);
        $jalon = Jalon::factory()->create([
            'projet_id' => $projet->id,
            'termine' => false,
        ]);

        $this->actingAs($porteur)
            ->patch(route('projets.jalons.terminer', [$projet, $jalon]))
            ->assertRedirect(route('projets.suivi', $projet))
            ->assertSessionHas('status');

        $this->assertTrue($jalon->refresh()->termine);

        $this->actingAs($porteur)
            ->patch(route('projets.jalons.terminer', [$projet, $jalon]))
            ->assertRedirect(route('projets.suivi', $projet))
            ->assertSessionHas('status');

        $this->assertFalse($jalon->refresh()->termine);
    }

    public function test_le_suivi_affiche_les_jalons_et_l_avancement_avec_une_barre_accessible(): void
    {
        $porteur = User::factory()->porteur()->create();
        $projet = Projet::factory()->valide()->create([
            'porteur_id' => $porteur->id,
        ]);

        $this->actingAs($porteur)
            ->get(route('projets.suivi', $projet))
            ->assertOk()
            ->assertSee('0 %')
            ->assertSee('Aucun jalon n’est défini pour ce projet.')
            ->assertSee('role="progressbar"', false)
            ->assertSee('aria-valuenow="0"', false);

        Jalon::factory()->create([
            'projet_id' => $projet->id,
            'titre' => 'Jalon un',
            'termine' => true,
        ]);
        Jalon::factory()->create([
            'projet_id' => $projet->id,
            'titre' => 'Jalon deux',
            'termine' => false,
        ]);
        Jalon::factory()->create([
            'projet_id' => $projet->id,
            'titre' => 'Jalon trois',
            'termine' => false,
        ]);

        $this->actingAs($porteur)
            ->get(route('projets.suivi', $projet))
            ->assertOk()
            ->assertSee('Jalon un')
            ->assertSee('Jalon deux')
            ->assertSee('Jalon trois')
            ->assertSee('33 %')
            ->assertSee('aria-valuenow="33"', false);

        Jalon::query()
            ->where('projet_id', $projet->id)
            ->update(['termine' => true]);

        $this->actingAs($porteur)
            ->get(route('projets.suivi', $projet))
            ->assertOk()
            ->assertSee('100 %')
            ->assertSee('aria-valuenow="100"', false);
    }

    public function test_un_autre_role_ou_un_autre_porteur_ne_peut_pas_gerer_les_jalons(): void
    {
        $porteur = User::factory()->porteur()->create();
        $autrePorteur = User::factory()->porteur()->create();
        $mentor = User::factory()->mentor()->create();
        $administrateur = User::factory()->administrateur()->create();
        $projet = Projet::factory()->valide()->create([
            'porteur_id' => $porteur->id,
            'mentor_id' => $mentor->id,
        ]);
        $jalon = Jalon::factory()->create([
            'projet_id' => $projet->id,
            'titre' => 'Jalon protégé',
            'termine' => false,
        ]);

        foreach ([$autrePorteur, $mentor, $administrateur] as $utilisateur) {
            $this->actingAs($utilisateur)
                ->post(route('projets.jalons.store', $projet), [
                    'titre' => 'Jalon interdit',
                ])
                ->assertForbidden();

            $this->actingAs($utilisateur)
                ->put(route('projets.jalons.update', [$projet, $jalon]), [
                    'titre' => 'Titre interdit',
                ])
                ->assertForbidden();

            $this->actingAs($utilisateur)
                ->patch(route('projets.jalons.terminer', [$projet, $jalon]))
                ->assertForbidden();
        }

        $this->assertDatabaseCount('jalons', 1);
        $this->assertSame('Jalon protégé', $jalon->refresh()->titre);
        $this->assertFalse($jalon->termine);
    }

    public function test_les_jalons_sont_refuses_sur_un_projet_non_valide(): void
    {
        $porteur = User::factory()->porteur()->create();

        $projets = [
            Projet::factory()->create(['porteur_id' => $porteur->id]),
            Projet::factory()->soumis()->create(['porteur_id' => $porteur->id]),
            Projet::factory()->rejete()->create(['porteur_id' => $porteur->id]),
        ];

        foreach ($projets as $projet) {
            $this->actingAs($porteur)
                ->post(route('projets.jalons.store', $projet), [
                    'titre' => 'Jalon interdit',
                ])
                ->assertForbidden();

            $jalon = Jalon::factory()->create([
                'projet_id' => $projet->id,
                'titre' => 'Jalon existant',
            ]);

            $this->actingAs($porteur)
                ->put(route('projets.jalons.update', [$projet, $jalon]), [
                    'titre' => 'Titre interdit',
                ])
                ->assertForbidden();

            $this->actingAs($porteur)
                ->patch(route('projets.jalons.terminer', [$projet, $jalon]))
                ->assertForbidden();
        }

        $this->assertDatabaseCount('jalons', 3);
        $this->assertDatabaseMissing('jalons', ['titre' => 'Jalon interdit']);
    }

    public function test_un_jalon_ne_peut_pas_etre_manipule_via_un_autre_projet(): void
    {
        $porteur = User::factory()->porteur()->create();
        $projetA = Projet::factory()->valide()->create([
            'porteur_id' => $porteur->id,
        ]);
        $projetB = Projet::factory()->valide()->create([
            'porteur_id' => $porteur->id,
        ]);
        $jalonB = Jalon::factory()->create([
            'projet_id' => $projetB->id,
            'titre' => 'Jalon du projet B',
            'termine' => false,
        ]);

        $this->actingAs($porteur)
            ->put(route('projets.jalons.update', [$projetA, $jalonB]), [
                'titre' => 'Titre modifié depuis A',
            ])
            ->assertNotFound();

        $this->actingAs($porteur)
            ->patch(route('projets.jalons.terminer', [$projetA, $jalonB]))
            ->assertNotFound();

        $this->assertSame('Jalon du projet B', $jalonB->refresh()->titre);
        $this->assertFalse($jalonB->termine);
    }
}

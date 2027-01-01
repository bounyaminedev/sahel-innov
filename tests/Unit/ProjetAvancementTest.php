<?php

namespace Tests\Unit;

use App\Models\Jalon;
use App\Models\Projet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Tests du calcul d'avancement d'un projet (F06, RG10).
 *
 * Champs de `data-model.md` couverts : `Projet.statut`, `Jalon.termine`.
 */
class ProjetAvancementTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_projet_sans_jalon_a_un_avancement_de_zero_pourcent(): void
    {
        $projet = Projet::factory()->valide()->create();

        $this->assertSame(0, $projet->avancement());
    }

    public function test_l_avancement_est_arrondi_a_l_entier_le_plus_proche(): void
    {
        $projet = Projet::factory()->valide()->create();

        Jalon::factory()->termine()->create(['projet_id' => $projet->id]);
        Jalon::factory()->create(['projet_id' => $projet->id]);
        Jalon::factory()->create(['projet_id' => $projet->id]);

        $this->assertSame(33, $projet->fresh()->avancement());

        Jalon::query()
            ->where('projet_id', $projet->id)
            ->where('termine', false)
            ->firstOrFail()
            ->update(['termine' => true]);

        $this->assertSame(67, $projet->fresh()->avancement());
    }

    public function test_l_avancement_gere_la_moitie_et_les_cent_pourcents(): void
    {
        $projet = Projet::factory()->valide()->create();

        $premier = Jalon::factory()->termine()->create(['projet_id' => $projet->id]);
        $second = Jalon::factory()->create(['projet_id' => $projet->id]);

        $this->assertSame(50, $projet->fresh()->avancement());

        $second->update(['termine' => true]);

        $this->assertSame(100, $projet->fresh()->avancement());
    }

    public function test_l_avancement_utilise_la_relation_chargee_et_n_est_pas_stocke(): void
    {
        $this->assertFalse(Schema::hasColumn('projets', 'avancement'));

        $projet = Projet::factory()->valide()->create();

        Jalon::factory()->termine()->create(['projet_id' => $projet->id]);
        Jalon::factory()->create(['projet_id' => $projet->id]);

        $projet->load('jalons');

        $this->assertSame(50, $projet->avancement());
    }
}

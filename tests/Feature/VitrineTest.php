<?php

namespace Tests\Feature;

use App\Models\Domaine;
use App\Models\Projet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests de la vitrine publique (F08, RG07, RG11).
 *
 * Champs de `data-model.md` couverts : `Projet.statut`, `Projet.titre`, `Projet.resume`,
 * `Projet.equipe`, `Projet.domaine_id`, `Domaine.nom`, `User.email`, `User.telephone`.
 */
class VitrineTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_vitrine_est_publique_et_n_affiche_que_les_projets_valides(): void
    {
        $domaine = Domaine::factory()->create(['nom' => 'Agriculture']);
        $porteur = User::factory()->porteur()->create([
            'name' => 'Awa Diallo',
            'email' => 'porteur.prive@example.test',
            'telephone' => '+223 70 00 00 01',
        ]);

        Projet::factory()->valide()->create([
            'porteur_id' => $porteur->id,
            'domaine_id' => $domaine->id,
            'titre' => 'Projet validé affiché',
            'resume' => 'Résumé du projet validé.',
        ]);
        $brouillon = Projet::factory()->create(['titre' => 'Projet brouillon caché']);
        $soumis = Projet::factory()->soumis()->create(['titre' => 'Projet soumis caché']);
        $rejete = Projet::factory()->rejete()->create(['titre' => 'Projet rejeté caché']);

        $response = $this->get(route('vitrine.index'));

        $response->assertOk()
            ->assertSee('Projet validé affiché')
            ->assertSee('Résumé du projet validé.')
            ->assertSee('Agriculture')
            ->assertDontSee($brouillon->titre)
            ->assertDontSee($soumis->titre)
            ->assertDontSee($rejete->titre)
            ->assertDontSee('porteur.prive@example.test')
            ->assertDontSee('+223 70 00 00 01')
            ->assertDontSee('Awa Diallo');
    }

    public function test_la_recherche_est_partielle_insensible_a_la_casse_sur_titre_resume_et_equipe(): void
    {
        $projetTitre = Projet::factory()->valide()->create([
            'titre' => 'Irrigation intelligente',
            'resume' => 'Résumé sans mot clé particulier.',
            'equipe' => 'Équipe de projet.',
        ]);
        $projetResume = Projet::factory()->valide()->create([
            'titre' => 'Projet solaire',
            'resume' => 'Capteurs connectés pour le suivi.',
            'equipe' => 'Équipe de projet.',
        ]);
        $projetEquipe = Projet::factory()->valide()->create([
            'titre' => 'Projet eau',
            'resume' => 'Résumé sans mot clé particulier.',
            'equipe' => 'Ingénieurs agronomes de l’ENSPM',
        ]);

        $cas = [
            ['terme' => '  IRRIGATION  ', 'visible' => $projetTitre->titre],
            ['terme' => 'CAPTEURS', 'visible' => $projetResume->titre],
            ['terme' => 'agronomes', 'visible' => $projetEquipe->titre],
        ];

        foreach ($cas as $casRecherche) {
            $response = $this->get(route('vitrine.index', [
                'recherche' => $casRecherche['terme'],
            ]));

            $response->assertOk()->assertSee($casRecherche['visible']);

            foreach ([$projetTitre, $projetResume, $projetEquipe] as $projet) {
                if ($projet->titre !== $casRecherche['visible']) {
                    $response->assertDontSee($projet->titre);
                }
            }
        }
    }

    public function test_le_filtre_par_domaine_se_combine_avec_la_recherche(): void
    {
        $agriculture = Domaine::factory()->create(['nom' => 'Agriculture']);
        $energie = Domaine::factory()->create(['nom' => 'Énergie']);

        Projet::factory()->valide()->create([
            'domaine_id' => $agriculture->id,
            'titre' => 'Projet agriculture durable',
        ]);
        Projet::factory()->valide()->create([
            'domaine_id' => $energie->id,
            'titre' => 'Projet énergie solaire',
        ]);

        $this->get(route('vitrine.index', ['domaine' => $agriculture->id]))
            ->assertOk()
            ->assertSee('Projet agriculture durable')
            ->assertDontSee('Projet énergie solaire');

        $this->get(route('vitrine.index', [
            'recherche' => 'Projet',
            'domaine' => $agriculture->id,
        ]))
            ->assertOk()
            ->assertSee('Projet agriculture durable')
            ->assertDontSee('Projet énergie solaire');

        $this->get(route('vitrine.index', ['domaine' => 999999]))
            ->assertOk()
            ->assertSee('Aucun projet ne correspond à votre recherche.');

        $this->get(route('vitrine.index', ['domaine' => 'domaine-invalide']))
            ->assertOk()
            ->assertSee('Aucun projet ne correspond à votre recherche.');
    }

    public function test_la_vitrine_est_paginee_par_neuf_et_conserve_les_criteres(): void
    {
        $domaine = Domaine::factory()->create();

        for ($i = 1; $i <= 10; $i++) {
            Projet::factory()->valide()->create([
                'domaine_id' => $domaine->id,
                'titre' => sprintf('Projet paginé %02d', $i),
            ]);
        }

        $parametres = [
            'recherche' => 'Projet',
            'domaine' => $domaine->id,
        ];

        $responsePage1 = $this->get(route('vitrine.index', $parametres));
        $responsePage1->assertOk();

        $page1 = $responsePage1->viewData('projets');

        $this->assertSame(9, $page1->perPage());
        $this->assertSame(10, $page1->total());
        $this->assertSame(9, $page1->count());
        $this->assertStringContainsString('recherche=Projet', $page1->url(2));
        $this->assertStringContainsString('domaine='.$domaine->id, $page1->url(2));

        $responsePage2 = $this->get(route('vitrine.index', $parametres + ['page' => 2]));
        $responsePage2->assertOk();

        $page2 = $responsePage2->viewData('projets');

        $this->assertSame(1, $page2->count());
        $this->assertCount(
            10,
            array_unique(array_merge($page1->pluck('titre')->all(), $page2->pluck('titre')->all())),
        );
    }

    public function test_la_fiche_publique_affiche_les_informations_publiques_sans_coordonnees(): void
    {
        $domaine = Domaine::factory()->create(['nom' => 'Énergie']);
        $porteur = User::factory()->porteur()->create([
            'name' => 'Moussa Traoré',
            'email' => 'moussa.prive@example.test',
            'telephone' => '+223 76 12 34 56',
        ]);
        $projet = Projet::factory()->valide()->create([
            'porteur_id' => $porteur->id,
            'domaine_id' => $domaine->id,
            'titre' => 'Mini-centrale solaire',
            'resume' => 'Dimensionnement d’une installation solaire pour les salles de cours.',
            'equipe' => 'Étudiants en génie énergétique de l’ENSPM',
        ]);

        $this->get(route('vitrine.show', $projet))
            ->assertOk()
            ->assertSee('Mini-centrale solaire')
            ->assertSee('Dimensionnement d’une installation solaire pour les salles de cours.')
            ->assertSee('Étudiants en génie énergétique de l’ENSPM')
            ->assertSee('Énergie')
            ->assertDontSee('Moussa Traoré')
            ->assertDontSee('moussa.prive@example.test')
            ->assertDontSee('+223 76 12 34 56')
            ->assertDontSee('Jalons')
            ->assertDontSee('Commentaires')
            ->assertDontSee('Avancement');
    }

    public function test_la_fiche_publique_refuse_les_projets_non_valides_et_inexistants(): void
    {
        $brouillon = Projet::factory()->create();
        $soumis = Projet::factory()->soumis()->create();
        $rejete = Projet::factory()->rejete()->create();

        foreach ([$brouillon, $soumis, $rejete] as $projet) {
            $this->get(route('vitrine.show', $projet))->assertNotFound();
        }

        $this->get(route('vitrine.show', 999999))->assertNotFound();
    }

    public function test_la_vitrine_affiche_des_etats_vides_explicites(): void
    {
        $this->get(route('vitrine.index'))
            ->assertOk()
            ->assertSee('Aucun projet validé n’est disponible pour le moment.');

        Projet::factory()->valide()->create(['titre' => 'Projet présent']);

        $this->get(route('vitrine.index', ['recherche' => 'introuvable']))
            ->assertOk()
            ->assertSee('Aucun projet ne correspond à votre recherche.')
            ->assertDontSee('Projet présent');
    }
}

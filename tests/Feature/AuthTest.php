<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Tests du parcours d'authentification (F01, RG01, RG02).
 *
 * Champs de `data-model.md` couverts : `User.name`, `User.email`, `User.password`, `User.role`.
 */
class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_les_formulaires_publics_sont_accessibles_en_francais(): void
    {
        $this->get(route('inscription.create'))
            ->assertOk()
            ->assertSee('Créer un compte')
            ->assertSee('Nom')
            ->assertSee('Adresse e-mail')
            ->assertSee('Mot de passe')
            ->assertSee('Confirmer le mot de passe');

        $this->get(route('connexion.create'))
            ->assertOk()
            ->assertSee('Connexion')
            ->assertSee('Adresse e-mail')
            ->assertSee('Mot de passe')
            ->assertSee('Se souvenir de moi');
    }

    public function test_accueil_redirige_selon_l_etat_de_connexion(): void
    {
        $this->get(route('accueil'))->assertRedirect(route('connexion.create'));

        $utilisateur = User::factory()->create();

        $this->actingAs($utilisateur)
            ->get(route('accueil'))
            ->assertRedirect('/projets');
    }

    public function test_inscription_valide_cree_un_porteur_et_connecte_l_utilisateur(): void
    {
        $response = $this->post(route('inscription.store'), [
            'name' => 'Amina Diallo',
            'email' => 'Amina@Example.Test',
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
            'role' => User::ROLE_ADMINISTRATEUR,
        ]);

        $response->assertRedirect('/projets');

        $utilisateur = User::query()->where('email', 'amina@example.test')->firstOrFail();

        $this->assertAuthenticatedAs($utilisateur);
        $this->assertSame('Amina Diallo', $utilisateur->name);
        $this->assertSame('amina@example.test', $utilisateur->email);
        $this->assertSame(User::ROLE_PORTEUR, $utilisateur->role);
        $this->assertTrue(Hash::check('motdepasse123', $utilisateur->password));
        $this->assertDatabaseCount('users', 1);
    }

    public function test_inscription_refuse_un_email_deja_utilise_meme_avec_une_autre_casse(): void
    {
        User::factory()->porteur()->create([
            'email' => 'amina@example.test',
        ]);

        $response = $this->from(route('inscription.create'))
            ->post(route('inscription.store'), [
                'name' => 'Amina Bis',
                'email' => 'AMINA@EXAMPLE.TEST',
                'password' => 'motdepasse123',
                'password_confirmation' => 'motdepasse123',
            ]);

        $response->assertRedirect(route('inscription.create'));
        $response->assertSessionHasErrors([
            'email' => 'Cette adresse e-mail est déjà utilisée.',
        ]);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_inscription_refuse_les_champs_invalides(): void
    {
        $response = $this->from(route('inscription.create'))
            ->post(route('inscription.store'), [
                'name' => str_repeat('a', 151),
                'email' => 'pas-un-email',
                'password' => 'court',
                'password_confirmation' => 'different',
            ]);

        $response->assertRedirect(route('inscription.create'));
        $response->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_inscription_refuse_les_champs_obligatoires_manquants(): void
    {
        $response = $this->from(route('inscription.create'))
            ->post(route('inscription.store'), []);

        $response->assertRedirect(route('inscription.create'));
        $response->assertSessionHasErrors([
            'name' => 'Le nom est obligatoire.',
            'email' => "L'adresse e-mail est obligatoire.",
            'password' => 'Le mot de passe est obligatoire.',
        ]);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_connexion_valide_connecte_l_utilisateur_et_normalise_l_email(): void
    {
        $utilisateur = User::factory()->porteur()->create([
            'email' => 'porteur@example.test',
            'password' => 'motdepasse123',
        ]);

        $response = $this->post(route('connexion.store'), [
            'email' => 'PORTEUR@EXAMPLE.TEST',
            'password' => 'motdepasse123',
        ]);

        $response->assertRedirect('/projets');
        $this->assertAuthenticatedAs($utilisateur);
    }

    public function test_connexion_invalide_affiche_un_message_generique_sans_connecter(): void
    {
        User::factory()->porteur()->create([
            'email' => 'porteur@example.test',
            'password' => 'motdepasse123',
        ]);

        $response = $this->from(route('connexion.create'))
            ->post(route('connexion.store'), [
                'email' => 'porteur@example.test',
                'password' => 'mauvais-mot-de-passe',
            ]);

        $response->assertRedirect(route('connexion.create'));
        $response->assertSessionHasErrors([
            'email' => 'Ces identifiants ne correspondent à aucun compte.',
        ]);
        $this->assertGuest();

        $response = $this->from(route('connexion.create'))
            ->post(route('connexion.store'), [
                'email' => 'inconnu@example.test',
                'password' => 'motdepasse123',
            ]);

        $response->assertRedirect(route('connexion.create'));
        $response->assertSessionHasErrors([
            'email' => 'Ces identifiants ne correspondent à aucun compte.',
        ]);
        $this->assertGuest();
    }

    public function test_deconnexion_invalide_la_session_et_redirige_vers_la_connexion(): void
    {
        $utilisateur = User::factory()->create();

        $this->actingAs($utilisateur);

        $response = $this->post(route('deconnexion'));

        $response->assertRedirect(route('connexion.create'));
        $this->assertGuest();
    }

    public function test_un_visiteur_est_redirige_vers_la_connexion_sur_une_route_protegee(): void
    {
        $this->post(route('deconnexion'))
            ->assertRedirect(route('connexion.create'));

        $this->assertGuest();
    }

    public function test_un_utilisateur_connecte_ne_peut_pas_acceder_aux_formulaires_publics(): void
    {
        $utilisateur = User::factory()->create();

        $this->actingAs($utilisateur)->get(route('inscription.create'))
            ->assertRedirect('/projets');

        $this->actingAs($utilisateur)->get(route('connexion.create'))
            ->assertRedirect('/projets');
    }

    public function test_la_connexion_est_limitee_apres_cinq_echecs_par_minute(): void
    {
        User::factory()->porteur()->create([
            'email' => 'limite@example.test',
            'password' => 'motdepasse123',
        ]);

        for ($tentative = 0; $tentative < 5; $tentative++) {
            $this->from(route('connexion.create'))
                ->post(route('connexion.store'), [
                    'email' => 'limite@example.test',
                    'password' => 'mauvais-mot-de-passe',
                ])
                ->assertRedirect(route('connexion.create'));
        }

        $response = $this->from(route('connexion.create'))
            ->post(route('connexion.store'), [
                'email' => 'LIMITE@EXAMPLE.TEST',
                'password' => 'motdepasse123',
            ]);

        $response->assertRedirect(route('connexion.create'));
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Trop de tentatives', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_l_inscription_est_limitee_apres_dix_tentatives_par_minute(): void
    {
        for ($tentative = 0; $tentative < 10; $tentative++) {
            $this->post(route('inscription.store'), [])
                ->assertStatus(302);
        }

        $response = $this->post(route('inscription.store'), []);

        $response->assertStatus(429);
        $response->assertHeader('Retry-After');
        $response->assertSee('Trop de tentatives');
    }
}

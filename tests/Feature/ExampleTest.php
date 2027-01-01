<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_la_page_d_accueil_redirige_vers_la_connexion(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/connexion');
    }
}

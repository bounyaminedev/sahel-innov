<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (! app()->environment('testing')) {
            $this->fail("Les tests doivent s'exécuter dans l'environnement testing.");
        }

        $connection = config('database.default');
        $database = config("database.connections.{$connection}.database");

        if ($connection !== 'pgsql') {
            $this->fail('Les tests doivent utiliser la connexion PostgreSQL.');
        }

        if ($database === 'sahel_innov') {
            $this->fail('Les tests ne doivent jamais cibler la base principale sahel_innov.');
        }
    }
}

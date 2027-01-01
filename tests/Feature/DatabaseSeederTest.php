<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        $this->setDemoPassword(null);
        $this->app['env'] = 'testing';

        parent::tearDown();
    }

    public function test_le_seeder_exige_demo_password_en_production(): void
    {
        $this->setDemoPassword(null);
        $this->app['env'] = 'production';

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('DEMO_PASSWORD');

        $this->app->make(DatabaseSeeder::class)->run();
    }

    public function test_le_seeder_refuse_un_demo_password_vide_en_production(): void
    {
        $this->setDemoPassword('   ');
        $this->app['env'] = 'production';

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('DEMO_PASSWORD');

        $this->app->make(DatabaseSeeder::class)->run();
    }

    public function test_le_seeder_utilise_demo_password_en_production(): void
    {
        $this->setDemoPassword('mot-de-passe-de-demonstration');
        $this->app['env'] = 'production';

        $this->app->make(DatabaseSeeder::class)->run();

        $administrateur = User::query()->where('email', 'admin@example.test')->firstOrFail();

        $this->assertTrue(Hash::check('mot-de-passe-de-demonstration', $administrateur->password));
        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('domaines', 3);
        $this->assertDatabaseCount('projets', 4);
    }

    private function setDemoPassword(?string $password): void
    {
        if ($password === null) {
            putenv('DEMO_PASSWORD');
            unset($_ENV['DEMO_PASSWORD'], $_SERVER['DEMO_PASSWORD']);

            return;
        }

        putenv('DEMO_PASSWORD='.$password);
        $_ENV['DEMO_PASSWORD'] = $password;
        $_SERVER['DEMO_PASSWORD'] = $password;
    }
}

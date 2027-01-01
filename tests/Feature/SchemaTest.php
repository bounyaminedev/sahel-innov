<?php

namespace Tests\Feature;

use App\Models\Projet;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_les_six_tables_metier_existent(): void
    {
        foreach ([
            'users',
            'domaines',
            'projets',
            'jalons',
            'commentaires',
            'demandes_contact',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "La table {$table} est absente.");
        }
    }

    public function test_la_table_users_reproduit_le_schema_de_reference(): void
    {
        $this->assertTrue(Schema::hasColumns('users', [
            'id',
            'name',
            'email',
            'password',
            'telephone',
            'role',
            'remember_token',
            'created_at',
            'updated_at',
        ]));

        $this->assertFalse(Schema::hasColumn('users', 'email_verified_at'));

        $id = DB::table('users')->insertGetId([
            'name' => 'Alice',
            'email' => 'alice@example.test',
            'password' => 'hashed-password',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $user = DB::table('users')->where('id', $id)->first();

        $this->assertSame('porteur', $user->role);
        $this->assertNull($user->telephone);

        $index = DB::selectOne(
            "SELECT indexdef FROM pg_indexes WHERE schemaname = current_schema() AND indexname = 'users_email_unique'"
        );

        $this->assertNotNull($index);
        $this->assertStringContainsString('lower', strtolower($index->indexdef));

        $constraint = DB::selectOne(
            "SELECT conname FROM pg_constraint WHERE conname = 'users_role_check'"
        );

        $this->assertNotNull($constraint);
    }

    public function test_un_email_en_double_casse_est_refuse(): void
    {
        DB::table('users')->insert([
            'name' => 'Alice',
            'email' => 'Alice@Example.Test',
            'password' => 'hashed-password',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->expectException(QueryException::class);

        DB::table('users')->insert([
            'name' => 'Alice bis',
            'email' => 'alice@example.test',
            'password' => 'hashed-password',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_un_role_invalide_est_refuse(): void
    {
        $this->expectException(QueryException::class);

        DB::table('users')->insert([
            'name' => 'Role invalide',
            'email' => 'invalide@example.test',
            'password' => 'hashed-password',
            'role' => 'invite',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_les_contraintes_et_index_des_projets_sont_presents(): void
    {
        $indexes = collect(DB::select(
            "SELECT indexname FROM pg_indexes WHERE schemaname = current_schema() AND tablename = 'projets'"
        ))->pluck('indexname')->all();

        foreach (['projets_porteur_idx', 'projets_mentor_idx', 'projets_filtre_idx'] as $index) {
            $this->assertContains($index, $indexes);
        }

        $constraints = collect(DB::select(
            "SELECT conname FROM pg_constraint WHERE conname IN ('projets_statut_check', 'rejet_motive', 'mentor_si_valide')"
        ))->pluck('conname')->all();

        foreach (['projets_statut_check', 'rejet_motive', 'mentor_si_valide'] as $constraint) {
            $this->assertContains($constraint, $constraints);
        }

        $projet = Projet::factory()->create();

        $this->assertSame('brouillon', $projet->statut);
        $this->assertDatabaseHas('projets', [
            'id' => $projet->id,
            'statut' => 'brouillon',
        ]);
    }

    public function test_un_rejet_sans_motif_est_refuse(): void
    {
        $this->expectException(QueryException::class);

        Projet::factory()->create([
            'statut' => Projet::STATUT_REJETE,
            'motif_rejet' => '   ',
        ]);
    }

    public function test_un_mentor_est_interdit_sur_un_projet_non_valide(): void
    {
        $mentor = User::factory()->mentor()->create();

        $this->expectException(QueryException::class);

        Projet::factory()->create([
            'statut' => Projet::STATUT_BROUILLON,
            'mentor_id' => $mentor->id,
        ]);
    }
}

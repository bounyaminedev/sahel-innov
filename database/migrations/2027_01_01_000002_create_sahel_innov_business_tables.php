<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('domaines', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100)->unique();
            $table->timestamps();
        });

        Schema::create('projets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('porteur_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('mentor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('domaine_id')->constrained('domaines')->restrictOnDelete();
            $table->string('titre', 200);
            $table->text('resume');
            $table->text('equipe');
            $table->string('statut', 20)->default('brouillon');
            $table->text('motif_rejet')->nullable();
            $table->string('image', 255)->nullable();
            $table->string('document', 255)->nullable();
            $table->timestamps();

            $table->index('porteur_id', 'projets_porteur_idx');
            $table->index('mentor_id', 'projets_mentor_idx');
            $table->index(['statut', 'domaine_id'], 'projets_filtre_idx');
        });

        DB::statement("ALTER TABLE projets ADD CONSTRAINT projets_statut_check CHECK (statut IN ('brouillon', 'soumis', 'valide', 'rejete'))");
        DB::statement("ALTER TABLE projets ADD CONSTRAINT rejet_motive CHECK (statut <> 'rejete' OR NULLIF(TRIM(motif_rejet), '') IS NOT NULL)");
        DB::statement("ALTER TABLE projets ADD CONSTRAINT mentor_si_valide CHECK (mentor_id IS NULL OR statut = 'valide')");

        Schema::create('jalons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('projet_id')->constrained('projets')->cascadeOnDelete();
            $table->string('titre', 200);
            $table->date('echeance')->nullable();
            $table->boolean('termine')->default(false);
            $table->timestamps();

            $table->index('projet_id', 'jalons_projet_idx');
        });

        Schema::create('commentaires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jalon_id')->constrained('jalons')->cascadeOnDelete();
            $table->foreignId('auteur_id')->constrained('users')->restrictOnDelete();
            $table->text('contenu');
            $table->timestamps();

            $table->index('jalon_id', 'commentaires_jalon_idx');
        });

        Schema::create('demandes_contact', function (Blueprint $table) {
            $table->id();
            $table->foreignId('projet_id')->constrained('projets')->cascadeOnDelete();
            $table->string('nom', 150);
            $table->string('email', 255);
            $table->text('message');
            $table->timestamps();

            $table->index('projet_id', 'demandes_projet_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes_contact');
        Schema::dropIfExists('commentaires');
        Schema::dropIfExists('jalons');
        Schema::dropIfExists('projets');
        Schema::dropIfExists('domaines');
    }
};

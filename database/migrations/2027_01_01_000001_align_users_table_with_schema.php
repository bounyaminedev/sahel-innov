<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name', 150)->change();
            $table->dropColumn('email_verified_at');
            $table->string('telephone', 30)->nullable();
            $table->string('role', 20)->default('porteur');
        });

        DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_email_unique');
        DB::statement('DROP INDEX IF EXISTS users_email_unique');
        DB::statement('CREATE UNIQUE INDEX users_email_unique ON users (LOWER(email))');
        DB::statement("ALTER TABLE users ADD CONSTRAINT users_role_check CHECK (role IN ('porteur', 'mentor', 'administrateur'))");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check');
        DB::statement('DROP INDEX IF EXISTS users_email_unique');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['telephone', 'role']);
            $table->timestamp('email_verified_at')->nullable();
            $table->string('name')->change();
        });

        DB::statement('ALTER TABLE users ADD CONSTRAINT users_email_unique UNIQUE (email)');
    }
};

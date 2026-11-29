<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropUnique('members_division_jabatan_unique');
        });

        // Satu Ketua untuk setiap divisi.
        DB::statement("
            CREATE UNIQUE INDEX members_division_ketua_unique
            ON members (division_id)
            WHERE jabatan = 'ketua'
        ");

        // Satu Wakil untuk setiap divisi.
        DB::statement("
            CREATE UNIQUE INDEX members_division_wakil_unique
            ON members (division_id)
            WHERE jabatan = 'wakil'
        ");
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS members_division_ketua_unique');
        DB::statement('DROP INDEX IF EXISTS members_division_wakil_unique');

        Schema::table('members', function (Blueprint $table) {
            $table->unique(
                ['division_id', 'jabatan'],
                'members_division_jabatan_unique'
            );
        });
    }
};

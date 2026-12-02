
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Satu Ketua untuk setiap divisi.
        DB::statement("
            CREATE UNIQUE INDEX members_division_ketua_unique
            ON members (division_id)
            WHERE division_id IS NOT NULL
            AND jabatan = 'ketua'
        ");

        // Satu Wakil untuk setiap divisi.
        DB::statement("
            CREATE UNIQUE INDEX members_division_wakil_unique
            ON members (division_id)
            WHERE division_id IS NOT NULL
            AND jabatan = 'wakil'
        ");

        // Satu orang untuk setiap jabatan organisasi.
        // Pengurus lainnya boleh lebih dari satu.
        DB::statement("
            CREATE UNIQUE INDEX members_global_jabatan_unique
            ON members (jabatan)
            WHERE division_id IS NULL
            AND jabatan != 'pengurus_lainnya'
        ");
    }

    public function down(): void
    {
        DB::statement(
            'DROP INDEX IF EXISTS members_global_jabatan_unique'
        );

        DB::statement(
            'DROP INDEX IF EXISTS members_division_wakil_unique'
        );

        DB::statement(
            'DROP INDEX IF EXISTS members_division_ketua_unique'
        );
    }
};

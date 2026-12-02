<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('DROP INDEX IF EXISTS members_global_jabatan_unique');

        DB::statement("
            CREATE UNIQUE INDEX members_global_jabatan_unique
            ON members (jabatan)
            WHERE division_id IS NULL
            AND jabatan IN (
                'penasihat',
                'pembina',
                'ketua_karang_taruna',
                'wakil_ketua',
                'sekretaris_1',
                'sekretaris_2',
                'bendahara_1',
                'bendahara_2'
            )
        ");
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS members_global_jabatan_unique');

        DB::statement("
            CREATE UNIQUE INDEX members_global_jabatan_unique
            ON members (jabatan)
            WHERE division_id IS NULL
            AND jabatan != 'pengurus_lainnya'
        ");
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();

            $table->string('nama_lengkap');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('jenis_kelamin', 20);
            $table->text('alamat');
            $table->string('nomor_whatsapp', 20);

            $table->string('status')->default('menunggu');
            $table->text('catatan_admin')->nullable();

            // Terhubung dengan anggota jika pendaftaran diterima.
            $table->foreignId('member_id')
                ->nullable()
                ->unique()
                ->constrained('members')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tahap 2 — Implementasi database fitur pemesanan (booking):
     * tabel pemesanan menyimpan pesanan alat berat yang dibuat pelanggan.
     */
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pelanggan_id')->constrained('pelanggan')->cascadeOnDelete();
            $t->foreignId('alat_id')->constrained('alat_berat');
            $t->string('nama_pemesan', 100);
            $t->char('nik', 16);
            $t->string('foto_ktp', 255)->nullable();
            $t->string('alamat_proyek', 255);
            $t->date('tgl_pemesanan');
            $t->date('tgl_mulai');
            $t->unsignedInteger('durasi_hari');
            $t->unsignedBigInteger('total_harga');
            $t->string('status_pesanan', 30)->default('Menunggu ACC');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};

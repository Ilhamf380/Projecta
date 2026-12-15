<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tahap 1 — Implementasi database:
     * tabel untuk registrasi & login (pelanggan, admin, reset_sandi)
     * dan e-katalog alat berat (alat_berat).
     */
    public function up(): void
    {
        Schema::create('pelanggan', function (Blueprint $t) {
            $t->id();
            $t->string('nama_lengkap', 100);
            $t->string('email', 100)->unique();
            $t->string('no_whatsapp', 20);
            $t->string('perusahaan', 100)->nullable();
            $t->string('alamat', 255)->nullable();
            $t->string('password');
            $t->timestamps();
        });

        Schema::create('admin', function (Blueprint $t) {
            $t->id();
            $t->string('nama_lengkap', 100);
            $t->string('email', 100)->unique();
            $t->string('id_perusahaan', 50);
            $t->string('no_whatsapp', 20);
            $t->string('password');
            $t->string('status_verifikasi', 30)->default('Menunggu Verifikasi');
            $t->timestamps();
        });

        Schema::create('alat_berat', function (Blueprint $t) {
            $t->id();
            $t->string('nama_alat', 100);
            $t->string('kategori', 50);
            $t->text('spesifikasi')->nullable();
            $t->unsignedInteger('harga_sewa_per_hari');
            $t->unsignedInteger('stok')->default(0);
            $t->string('status_ketersediaan', 30)->default('Tersedia');
            $t->string('gambar', 255)->nullable();
            $t->timestamps();
        });

        Schema::create('reset_sandi', function (Blueprint $t) {
            $t->id();
            $t->string('email', 100);
            $t->string('role', 20);
            $t->string('token_hash', 64);
            $t->timestamp('created_at')->nullable();
            $t->index(['email', 'role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reset_sandi');
        Schema::dropIfExists('alat_berat');
        Schema::dropIfExists('admin');
        Schema::dropIfExists('pelanggan');
    }
};

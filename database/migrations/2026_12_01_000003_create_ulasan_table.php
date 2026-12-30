<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tahap 3 — Implementasi ulasan dan rating:
     * tabel ulasan untuk menyimpan ulasan dan bintang rating
     * pelanggan terhadap pesanan yang telah selesai.
     */
    public function up(): void
    {
        Schema::create('ulasan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pelanggan_id')->constrained('pelanggan')->cascadeOnDelete();
            $t->foreignId('pemesanan_id')->constrained('pemesanan')->cascadeOnDelete();
            $t->unsignedInteger('rating')->comment('1 sampai 5 bintang');
            $t->text('ulasan')->nullable();
            $t->timestamps();

            $t->unique(['pelanggan_id', 'pemesanan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan');
    }
};

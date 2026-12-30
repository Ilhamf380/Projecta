<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tahap 3 — Implementasi pembayaran dan QR code:
     * menambahkan kolom status pembayaran, bukti pembayaran,
     * dan tanggal pembayaran pada tabel pemesanan.
     */
    public function up(): void
    {
        Schema::table('pemesanan', function (Blueprint $t) {
            $t->string('status_pembayaran', 30)
                ->default('belum_dibayar')
                ->after('status_pesanan');
            $t->string('bukti_pembayaran', 255)
                ->nullable()
                ->after('status_pembayaran');
            $t->timestamp('tanggal_pembayaran')
                ->nullable()
                ->after('bukti_pembayaran');
        });
    }

    public function down(): void
    {
        Schema::table('pemesanan', function (Blueprint $t) {
            $t->dropColumn(['status_pembayaran', 'bukti_pembayaran', 'tanggal_pembayaran']);
        });
    }
};

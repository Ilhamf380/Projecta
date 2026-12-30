<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tahap 3 — pembayaran QR Midtrans:
     * menyimpan order_id transaksi Midtrans agar status pembayaran
     * dapat dicocokkan lewat webhook / pengecekan status.
     */
    public function up(): void
    {
        Schema::table('pemesanan', function (Blueprint $t) {
            $t->string('midtrans_order_id', 60)
                ->nullable()
                ->after('tanggal_pembayaran');
        });
    }

    public function down(): void
    {
        Schema::table('pemesanan', function (Blueprint $t) {
            $t->dropColumn('midtrans_order_id');
        });
    }
};

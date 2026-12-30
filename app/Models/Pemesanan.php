<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';

    public const MENUNGGU = 'Menunggu ACC';
    public const DISETUJUI = 'Disetujui';
    public const DITOLAK = 'Ditolak';
    public const SELESAI = 'Selesai';

    public const BAYAR_BELUM = 'belum_dibayar';
    public const BAYAR_MENUNGGU = 'menunggu_verifikasi';
    public const BAYAR_LUNAS = 'dibayar';
    public const BAYAR_GAGAL = 'gagal';

    protected $fillable = [
        'pelanggan_id', 'alat_id', 'nama_pemesan', 'nik', 'foto_ktp', 'alamat_proyek',
        'tgl_pemesanan', 'tgl_mulai', 'durasi_hari', 'total_harga', 'status_pesanan',
        'status_pembayaran', 'bukti_pembayaran', 'tanggal_pembayaran', 'midtrans_order_id',
    ];

    protected $casts = [
        'tgl_pemesanan' => 'date',
        'tgl_mulai' => 'date',
        'durasi_hari' => 'integer',
        'total_harga' => 'integer',
        'tanggal_pembayaran' => 'datetime',
    ];

    protected $appends = ['kode_pesanan'];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function alat()
    {
        return $this->belongsTo(AlatBerat::class, 'alat_id');
    }

    public function ulasan()
    {
        return $this->hasOne(Ulasan::class, 'pemesanan_id');
    }

    public static function hitungTotal(int $hargaPerHari, int $durasiHari): int
    {
        return $hargaPerHari * $durasiHari;
    }

    public function getKodePesananAttribute(): string
    {
        return 'ORD-' . str_pad((string) $this->id, 3, '0', STR_PAD_LEFT);
    }
}

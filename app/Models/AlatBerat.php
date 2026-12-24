<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlatBerat extends Model
{
    protected $table = 'alat_berat';

    protected $fillable = [
        'nama_alat', 'kategori', 'spesifikasi', 'harga_sewa_per_hari', 'stok', 'status_ketersediaan', 'gambar',
    ];

    protected $casts = [
        'harga_sewa_per_hari' => 'integer',
        'stok' => 'integer',
    ];

    public function tersedia(): bool
    {
        return $this->stok > 0;
    }

    public function bisaDipesan(): bool
    {
        return $this->tersedia() && $this->status_ketersediaan === 'Tersedia';
    }
}

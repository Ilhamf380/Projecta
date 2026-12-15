<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admin';

    public const MENUNGGU = 'Menunggu Verifikasi';
    public const TERVERIFIKASI = 'Terverifikasi';

    protected $fillable = [
        'nama_lengkap', 'email', 'id_perusahaan', 'no_whatsapp', 'password', 'status_verifikasi',
    ];

    protected $hidden = ['password'];

    public function sudahTerverifikasi(): bool
    {
        return $this->status_verifikasi === self::TERVERIFIKASI;
    }
}

<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;

class VerifikasiAdmin extends Command
{
    protected $signature = 'admin:verifikasi {email : Email kantor milik akun admin}';

    protected $description = 'Memverifikasi akun admin yang baru mendaftar agar dapat masuk ke dasbor';

    public function handle(): int
    {
        $email = $this->argument('email');
        $admin = Admin::where('email', $email)->first();

        if (!$admin) {
            $this->error("Akun admin dengan email {$email} tidak ditemukan.");

            return self::FAILURE;
        }

        if ($admin->sudahTerverifikasi()) {
            $this->info("Akun admin {$email} sudah terverifikasi.");

            return self::SUCCESS;
        }

        $admin->update(['status_verifikasi' => Admin::TERVERIFIKASI]);
        $this->info("Akun admin {$admin->nama_lengkap} ({$email}) berhasil diverifikasi.");

        return self::SUCCESS;
    }
}

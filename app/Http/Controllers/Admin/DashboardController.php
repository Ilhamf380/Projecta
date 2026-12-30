<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AlatBerat;

class DashboardController extends Controller
{
    public function index()
    {
        $admin = Admin::find(session('admin_id'));

        // Pastikan data sesi masih valid sebelum menampilkan dasbor.
        if (!$admin) {
            return redirect()->route('admin.masuk.form')
                ->with('error', 'Sesi admin tidak ditemukan. Silakan masuk kembali.');
        }

        $alat = AlatBerat::orderBy('id')->get();

        $ringkasan = [
            'jenis' => $alat->count(),
            'unit' => (int) $alat->sum('stok'),
            'siap' => $alat->where('stok', '>', 0)->count(),
        ];

        // Tahapan pengembangan aplikasi (sesuai rencana kerja).
        $tahapan = [
            ['nama' => 'Database, registrasi, login, dan e-katalog', 'status' => 'Selesai'],
            ['nama' => 'Pemesanan (booking) dan riwayat pesanan', 'status' => 'Selesai'],
            ['nama' => 'Persetujuan pesanan (ACC/Tolak) dan kode QR', 'status' => 'Selesai'],
            ['nama' => 'Ulasan dan rating', 'status' => 'Selesai'],
            ['nama' => 'CRUD alat berat admin', 'status' => 'Selesai'],
            ['nama' => 'Pengujian fitur (white box & black box)', 'status' => 'Rencana'],
        ];

        return view('admin.beranda', compact('admin', 'alat', 'ringkasan', 'tahapan'));
    }
}

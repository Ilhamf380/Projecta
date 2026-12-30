<?php

namespace App\Http\Controllers;

use App\Models\AlatBerat;
use App\Models\Pelanggan;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PesananController extends Controller
{
    private function milikSaya(Pemesanan $pesanan): void
    {
        abort_unless((int) $pesanan->pelanggan_id === (int) session('pelanggan_id'), 403);
    }

    public function form(AlatBerat $alat)
    {
        if (!$alat->bisaDipesan()) {
            return redirect()->route('pelanggan.beranda')
                ->with('error', $alat->nama_alat . ' sedang tidak tersedia. Silakan pilih alat lain.');
        }

        $pelanggan = Pelanggan::findOrFail(session('pelanggan_id'));

        return view('pelanggan.pesan', compact('alat', 'pelanggan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'alat_id' => 'required|exists:alat_berat,id',
            'nama_pemesan' => 'required|string|max:100',
            'nik' => ['required', 'regex:/^\d{16}$/'],
            'foto_ktp' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'alamat_proyek' => 'required|string|max:255',
            'tgl_mulai' => 'required|date_format:Y-m-d|after_or_equal:today',
            'durasi_hari' => 'required|integer|min:1|max:365',
        ], [
            'alat_id.required' => 'Alat berat wajib dipilih.',
            'alat_id.exists' => 'Alat berat tidak ditemukan.',
            'nama_pemesan.required' => 'Nama lengkap pemesan wajib diisi.',
            'nama_pemesan.max' => 'Nama lengkap pemesan maksimal 100 karakter.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.regex' => 'NIK harus terdiri dari 16 digit angka.',
            'foto_ktp.required' => 'Foto KTP wajib diunggah.',
            'foto_ktp.file' => 'Foto KTP tidak valid.',
            'foto_ktp.mimes' => 'Foto KTP harus berformat JPG atau PNG.',
            'foto_ktp.max' => 'Ukuran foto KTP maksimal 2 MB.',
            'alamat_proyek.required' => 'Alamat lokasi proyek wajib diisi.',
            'alamat_proyek.max' => 'Alamat lokasi proyek maksimal 255 karakter.',
            'tgl_mulai.required' => 'Tanggal mulai sewa wajib diisi.',
            'tgl_mulai.date_format' => 'Format tanggal mulai sewa harus YYYY-MM-DD.',
            'tgl_mulai.after_or_equal' => 'Tanggal mulai sewa tidak boleh sebelum hari ini.',
            'durasi_hari.required' => 'Durasi sewa wajib diisi.',
            'durasi_hari.integer' => 'Durasi sewa harus berupa angka bulat (hari).',
            'durasi_hari.min' => 'Durasi sewa minimal 1 hari.',
            'durasi_hari.max' => 'Durasi sewa maksimal 365 hari.',
        ]);

        // Foto KTP disimpan di disk privat (storage/app/private/ktp), bukan di public,
        // agar hanya dapat diakses oleh pemilik pesanan lewat route ber-otorisasi.
        $foto = $request->file('foto_ktp')->store('ktp', 'local');

        $pesanan = DB::transaction(function () use ($data, $foto) {
            $alat = AlatBerat::lockForUpdate()->findOrFail($data['alat_id']);
            if (!$alat->bisaDipesan()) {
                return null;
            }

            return Pemesanan::create([
                'pelanggan_id' => session('pelanggan_id'),
                'alat_id' => $alat->id,
                'nama_pemesan' => $data['nama_pemesan'],
                'nik' => $data['nik'],
                'foto_ktp' => $foto,
                'alamat_proyek' => $data['alamat_proyek'],
                'tgl_pemesanan' => now()->toDateString(),
                'tgl_mulai' => $data['tgl_mulai'],
                'durasi_hari' => $data['durasi_hari'],
                'total_harga' => Pemesanan::hitungTotal($alat->harga_sewa_per_hari, (int) $data['durasi_hari']),
                'status_pesanan' => Pemesanan::MENUNGGU,
            ]);
        });

        if (!$pesanan) {
            Storage::disk('local')->delete($foto);

            return redirect()->route('pelanggan.beranda')
                ->with('error', 'Alat berat sedang tidak tersedia. Silakan pilih alat lain.');
        }

        return redirect()->route('pesanan.index')
            ->with('sukses', 'Pesanan ' . $pesanan->kode_pesanan . ' berhasil dikirim dan menunggu ACC admin.');
    }

    public function index()
    {
        // Pesanan yang sudah selesai hanya ditampilkan di halaman Riwayat.
        $pesanan = Pemesanan::with('alat')
            ->where('pelanggan_id', session('pelanggan_id'))
            ->where('status_pesanan', '!=', Pemesanan::SELESAI)
            ->latest('id')
            ->get();

        return view('pelanggan.pesanan', compact('pesanan'));
    }

    public function detail(Pemesanan $pesanan)
    {
        $this->milikSaya($pesanan);
        $pesanan->load('alat');

        return view('pelanggan.pesanan-detail', compact('pesanan'));
    }

    public function ktp(Pemesanan $pesanan)
    {
        $this->milikSaya($pesanan);

        abort_unless($pesanan->foto_ktp && Storage::disk('local')->exists($pesanan->foto_ktp), 404);

        return Storage::disk('local')->response($pesanan->foto_ktp, null, [
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    public function riwayat()
    {
        $pesanan = Pemesanan::with('alat')
            ->where('pelanggan_id', session('pelanggan_id'))
            ->where('status_pesanan', Pemesanan::SELESAI)
            ->latest('tgl_mulai')
            ->get();

        return view('pelanggan.riwayat', compact('pesanan'));
    }
}

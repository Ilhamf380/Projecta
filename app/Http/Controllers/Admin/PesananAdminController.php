<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PesananAdminController extends Controller
{
    public function index()
    {
        $pesanan = Pemesanan::with(['pelanggan', 'alat'])->latest('id')->get();

        return view('admin.pesanan', compact('pesanan'));
    }

    public function acc(Request $request, Pemesanan $pesanan)
    {
        if ($pesanan->status_pesanan !== Pemesanan::MENUNGGU) {
            return back()->with('error', 'Pesanan sudah diproses.');
        }

        $pesanan->update(['status_pesanan' => Pemesanan::DISETUJUI]);

        return back()->with('sukses', 'Pesanan ' . $pesanan->kode_pesanan . ' disetujui.');
    }

    public function tolak(Request $request, Pemesanan $pesanan)
    {
        if ($pesanan->status_pesanan !== Pemesanan::MENUNGGU) {
            return back()->with('error', 'Pesanan sudah diproses.');
        }

        $pesanan->update(['status_pesanan' => Pemesanan::DITOLAK]);

        return back()->with('sukses', 'Pesanan ' . $pesanan->kode_pesanan . ' ditolak.');
    }

    public function verifikasiPembayaran(Request $request, Pemesanan $pesanan)
    {
        if ($pesanan->status_pesanan !== Pemesanan::DISETUJUI) {
            return back()->with('error', 'Pesanan belum disetujui.');
        }

        if ($pesanan->status_pembayaran !== Pemesanan::BAYAR_MENUNGGU) {
            return back()->with('error', 'Tidak ada pembayaran yang menunggu verifikasi.');
        }

        if (!$pesanan->bukti_pembayaran) {
            return back()->with('error', 'Pelanggan belum mengunggah bukti pembayaran.');
        }

        $pesanan->update([
            'status_pembayaran' => Pemesanan::BAYAR_LUNAS,
            'tanggal_pembayaran' => now(),
        ]);

        return back()->with('sukses', 'Pembayaran pesanan ' . $pesanan->kode_pesanan . ' dikonfirmasi lunas.');
    }

    public function tolakPembayaran(Request $request, Pemesanan $pesanan)
    {
        if ($pesanan->status_pesanan !== Pemesanan::DISETUJUI) {
            return back()->with('error', 'Pesanan belum disetujui.');
        }

        if ($pesanan->status_pembayaran !== Pemesanan::BAYAR_MENUNGGU) {
            return back()->with('error', 'Tidak ada pembayaran yang menunggu verifikasi.');
        }

        $pesanan->update(['status_pembayaran' => Pemesanan::BAYAR_GAGAL]);

        return back()->with('sukses', 'Bukti pembayaran pesanan ' . $pesanan->kode_pesanan . ' ditolak.');
    }

    public function selesai(Request $request, Pemesanan $pesanan)
    {
        if ($pesanan->status_pesanan !== Pemesanan::DISETUJUI) {
            return back()->with('error', 'Hanya pesanan yang sudah disetujui yang dapat diselesaikan.');
        }

        if ($pesanan->status_pembayaran !== Pemesanan::BAYAR_LUNAS) {
            return back()->with('error', 'Pesanan belum dibayar. Konfirmasi pembayaran terlebih dahulu.');
        }

        $pesanan->update(['status_pesanan' => Pemesanan::SELESAI]);

        return back()->with('sukses', 'Pesanan ' . $pesanan->kode_pesanan . ' ditandai selesai.');
    }
}

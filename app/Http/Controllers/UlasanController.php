<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'pemesanan_id' => 'required|exists:pemesanan,id',
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'nullable|string|max:500',
        ]);

        $pesanan = Pemesanan::where('id', $data['pemesanan_id'])
            ->where('pelanggan_id', session('pelanggan_id'))
            ->where('status_pesanan', Pemesanan::SELESAI)
            ->first();

        if (!$pesanan) {
            return back()->with('error', 'Pesanan tidak ditemukan atau belum selesai.');
        }

        if (Ulasan::where('pelanggan_id', session('pelanggan_id'))
            ->where('pemesanan_id', $data['pemesanan_id'])
            ->exists()) {
            return back()->with('error', 'Anda sudah memberi ulasan pada pesanan ini.');
        }

        Ulasan::create([
            'pelanggan_id' => session('pelanggan_id'),
            'pemesanan_id' => $data['pemesanan_id'],
            'rating' => $data['rating'],
            'ulasan' => $data['ulasan'],
        ]);

        return back()->with('sukses', 'Terima kasih telah memberi ulasan.');
    }
}

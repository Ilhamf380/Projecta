<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlatBerat;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class AlatAdminController extends Controller
{
    public function index()
    {
        $alat = AlatBerat::latest('id')->get();
        return view('admin.alat.index', compact('alat'));
    }

    public function create()
    {
        return view('admin.alat.form', ['alat' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_alat' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'spesifikasi' => 'nullable|string',
            'harga_sewa_per_hari' => 'required|integer|min:1',
            'stok' => 'required|integer|min:0',
            'status_ketersediaan' => 'required|in:Tersedia,Tidak Tersedia',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('alat', 'public');
        }

        AlatBerat::create($data);
        return redirect()->route('admin.alat.index')->with('sukses', 'Alat berat berhasil ditambahkan.');
    }

    public function edit(AlatBerat $alat)
    {
        return view('admin.alat.form', compact('alat'));
    }

    public function update(Request $request, AlatBerat $alat)
    {
        $data = $request->validate([
            'nama_alat' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'spesifikasi' => 'nullable|string',
            'harga_sewa_per_hari' => 'required|integer|min:1',
            'stok' => 'required|integer|min:0',
            'status_ketersediaan' => 'required|in:Tersedia,Tidak Tersedia',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('alat', 'public');
        }

        $alat->update($data);
        return redirect()->route('admin.alat.index')->with('sukses', 'Alat berat berhasil diupdate.');
    }

    public function destroy(AlatBerat $alat)
    {
        try {
            $alat->delete();
        } catch (QueryException $e) {
            return redirect()->route('admin.alat.index')
                ->with('error', 'Alat berat tidak dapat dihapus karena sudah memiliki data pemesanan.');
        }

        return redirect()->route('admin.alat.index')->with('sukses', 'Alat berat berhasil dihapus.');
    }
}

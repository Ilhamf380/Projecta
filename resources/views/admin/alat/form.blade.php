@extends('layouts.app')

@section('judul', $alat?->nama_alat ?? 'Tambah Alat Berat')

@section('konten')
    <div class="kepala-halaman">
        <h1 class="judul-halaman">{{ $alat ? 'Ubah' : 'Tambah' }} Alat Berat</h1>
    </div>

    <form action="{{ $alat ? route('admin.alat.update', $alat) : route('admin.alat.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($alat) @method('PUT') @endif

        <div class="form-grup">
            <label>Nama Alat Berat</label>
            <input type="text" name="nama_alat" value="{{ old('nama_alat', $alat?->nama_alat ?? '') }}" class="kontrol" required>
        </div>

        <div class="form-grup">
            <label>Kategori</label>
            <input type="text" name="kategori" value="{{ old('kategori', $alat?->kategori ?? '') }}" class="kontrol" placeholder="Contoh: Penggalian" required>
        </div>

        <div class="form-grup">
            <label>Spesifikasi</label>
            <textarea name="spesifikasi" class="kontrol" rows="3">{{ old('spesifikasi', $alat?->spesifikasi ?? '') }}</textarea>
        </div>

        <div class="baris-dua">
            <div class="form-grup">
                <label>Harga Sewa per Hari</label>
                <input type="number" name="harga_sewa_per_hari" value="{{ old('harga_sewa_per_hari', $alat?->harga_sewa_per_hari ?? '') }}" class="kontrol" required>
            </div>
            <div class="form-grup">
                <label>Stok</label>
                <input type="number" name="stok" value="{{ old('stok', $alat?->stok ?? '') }}" class="kontrol" required>
            </div>
        </div>

        <div class="form-grup">
            <label>Status Ketersediaan</label>
            <select name="status_ketersediaan" class="kontrol" required>
                <option value="Tersedia" {{ (old('status_ketersediaan', $alat?->status_ketersediaan ?? 'Tersedia') === 'Tersedia') ? 'selected' : '' }}>Tersedia</option>
                <option value="Tidak Tersedia" {{ (old('status_ketersediaan', $alat?->status_ketersediaan ?? 'Tersedia') === 'Tidak Tersedia') ? 'selected' : '' }}>Tidak Tersedia</option>
            </select>
        </div>

        <div class="form-grup">
            <label>Gambar Alat</label>
            <input type="file" name="gambar" accept="image/*">
            @if ($alat && $alat->gambar)
                <p class="sub">Gambar saat ini: <img src="{{ asset('storage/' . $alat->gambar) }}" style="height:60px"></p>
            @endif
        </div>

        <div class="form-kaki">
            <a href="{{ route('admin.alat.index') }}" class="tombol">Batal</a>
            <button type="submit" class="tombol tombol-kuning">{{ $alat ? 'Update' : 'Simpan' }}</button>
        </div>
    </form>
@endsection

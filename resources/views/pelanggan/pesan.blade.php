@extends('layouts.app')

@section('judul', 'Formulir Pemesanan')
@section('kelas_body', 'halaman-form')

@section('konten')
    <div class="kepala-form">
        <h1>Formulir pemesanan</h1>
        <a href="{{ route('pelanggan.beranda') }}" class="tombol tombol-bulat" title="Tutup formulir" aria-label="Tutup formulir">
            <x-ikon nama="x" :ukuran="18"/>
        </a>
    </div>

    <div class="panel panel-form">
        <form action="{{ route('pesanan.store') }}" method="POST" enctype="multipart/form-data" novalidate
              data-form-pesanan data-harga="{{ $alat->harga_sewa_per_hari }}">
            @csrf
            <input type="hidden" name="alat_id" value="{{ $alat->id }}">

            <div class="form-atas">
                <div class="form-kepala">
                    <span class="ikon-kotak"><x-ikon nama="excavator" :ukuran="22"/></span>
                    <span class="alat-label">{{ $alat->nama_alat }}</span>
                </div>
                <div class="form-judul-mobile">
                    <div>
                        <h2>Formulir pemesanan</h2>
                        <span class="alat-label">{{ $alat->nama_alat }}</span>
                    </div>
                    <a href="{{ route('pelanggan.beranda') }}" class="tombol-bulat form-tutup-mobile" title="Tutup" aria-label="Tutup formulir">
                        <x-ikon nama="x" :ukuran="17"/>
                    </a>
                </div>
            </div>

            <div class="form-isi">
                <div class="kolom">
                    <h3>Identitas pemesan</h3>

                    <div class="form-grup">
                        <label for="nama_pemesan">Nama lengkap pemesan</label>
                        <input type="text" id="nama_pemesan" name="nama_pemesan"
                               value="{{ old('nama_pemesan', $pelanggan->nama_lengkap) }}"
                               class="kontrol @error('nama_pemesan') isian-salah @enderror"
                               placeholder="Masukkan nama lengkap pemesan" autocomplete="name" required>
                        @error('nama_pemesan')<span class="pesan-salah">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-grup">
                        <label for="nik">Nomor Induk Kependudukan (NIK)</label>
                        <div class="kontrol-ikon">
                            <x-ikon nama="card" :ukuran="18"/>
                            <input type="text" id="nik" name="nik" value="{{ old('nik') }}"
                                   class="kontrol @error('nik') isian-salah @enderror"
                                   placeholder="Masukkan 16 digit NIK" inputmode="numeric" maxlength="16"
                                   autocomplete="off" required>
                        </div>
                        @error('nik')<span class="pesan-salah">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-grup">
                        <label for="foto_ktp">Unggah foto KTP</label>
                        <label class="unggah-ktp @error('foto_ktp') isian-salah @enderror" data-unggah>
                            <input type="file" id="foto_ktp" name="foto_ktp" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>
                            <x-ikon nama="upload" :ukuran="26"/>
                            <span data-unggah-teks>Pilih foto KTP <strong>(JPG atau PNG)</strong></span>
                        </label>
                        @error('foto_ktp')<span class="pesan-salah">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="kolom">
                    <h3>Lokasi dan waktu sewa</h3>

                    <div class="form-grup">
                        <label for="alamat_proyek">Alamat lokasi proyek</label>
                        <div class="kontrol-ikon">
                            <x-ikon nama="location" :ukuran="18" class="ikon-atas"/>
                            <textarea id="alamat_proyek" name="alamat_proyek" rows="3"
                                      class="kontrol @error('alamat_proyek') isian-salah @enderror"
                                      placeholder="Masukkan alamat lengkap proyek" required>{{ old('alamat_proyek') }}</textarea>
                        </div>
                        @error('alamat_proyek')<span class="pesan-salah">{{ $message }}</span>@enderror
                    </div>

                    <div class="baris-dua">
                        <div class="form-grup">
                            <label for="tgl_mulai">Tanggal mulai sewa</label>
                            <div class="kontrol-ikon">
                                <x-ikon nama="calendar" :ukuran="18"/>
                                <input type="date" id="tgl_mulai" name="tgl_mulai" value="{{ old('tgl_mulai') }}"
                                       min="{{ now()->toDateString() }}"
                                       class="kontrol @error('tgl_mulai') isian-salah @enderror" required>
                            </div>
                            @error('tgl_mulai')<span class="pesan-salah">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-grup">
                            <label for="durasi_hari">Durasi sewa (hari)</label>
                            <input type="number" id="durasi_hari" name="durasi_hari" value="{{ old('durasi_hari') }}"
                                   class="kontrol @error('durasi_hari') isian-salah @enderror"
                                   placeholder="Jumlah hari" min="1" max="365" inputmode="numeric" required>
                            @error('durasi_hari')<span class="pesan-salah">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-kaki">
                <div class="info-harga">
                    Harga sewa <strong>{{ \App\Support\Format::rupiah($alat->harga_sewa_per_hari) }}</strong> / hari
                    <span data-total-pesanan></span>
                </div>
                <button type="submit" class="tombol tombol-kuning">Kirim pemesanan</button>
            </div>
        </form>
    </div>
@endsection

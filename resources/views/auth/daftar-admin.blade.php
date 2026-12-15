@extends('layouts.auth')

@section('judul', 'Daftar Admin')
@section('sisi_judul', 'Kelola layanan dan operasional perusahaan.')
@section('sisi_label', 'AKUN ADMIN')
@section('kembali_teks', 'Kembali')
@section('kelas_isi', 'lebar')

@section('konten')
    <h1 class="judul-auth">Daftar akun admin</h1>
    <p class="sub-auth">Daftarkan akun untuk mengelola perusahaan Anda. Akses admin memerlukan verifikasi.</p>

    <form action="{{ route('admin.daftar') }}" method="POST" novalidate>
        @csrf

        <div class="baris-grid">
            <div class="form-grup">
                <label for="nama_lengkap">Nama lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                       class="kontrol @error('nama_lengkap') isian-salah @enderror"
                       placeholder="Masukkan nama lengkap" autocomplete="name" required>
                @error('nama_lengkap')<span class="pesan-salah">{{ $message }}</span>@enderror
            </div>

            <div class="form-grup">
                <label for="email">Email kantor</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="kontrol @error('email') isian-salah @enderror"
                       placeholder="nama@perusahaan.com" autocomplete="email" required>
                @error('email')<span class="pesan-salah">{{ $message }}</span>@enderror
            </div>

            <div class="form-grup">
                <label for="id_perusahaan">ID perusahaan</label>
                <input type="text" id="id_perusahaan" name="id_perusahaan" value="{{ old('id_perusahaan') }}"
                       class="kontrol @error('id_perusahaan') isian-salah @enderror"
                       placeholder="Masukkan ID perusahaan" required>
                @error('id_perusahaan')<span class="pesan-salah">{{ $message }}</span>@enderror
            </div>

            <div class="form-grup">
                <label for="no_whatsapp">Nomor WhatsApp</label>
                <input type="tel" id="no_whatsapp" name="no_whatsapp" value="{{ old('no_whatsapp') }}"
                       class="kontrol @error('no_whatsapp') isian-salah @enderror"
                       placeholder="Masukkan nomor WhatsApp" autocomplete="tel" required>
                @error('no_whatsapp')<span class="pesan-salah">{{ $message }}</span>@enderror
            </div>

            <div class="form-grup">
                <label for="password">Kata sandi</label>
                <div class="bungkus-sandi">
                    <input type="password" id="password" name="password"
                           class="kontrol @error('password') isian-salah @enderror"
                           placeholder="Buat kata sandi" autocomplete="new-password" required>
                    <button type="button" class="tombol-mata" data-sandi="password" aria-label="Tampilkan kata sandi">
                        <span data-ikon="mata"><x-ikon nama="eye" :ukuran="19"/></span>
                        <span data-ikon="mata-tutup" style="display:none"><x-ikon nama="eye-off" :ukuran="19"/></span>
                    </button>
                </div>
                @error('password')
                    <span class="pesan-salah">{{ $message }}</span>
                @else
                    <span class="petunjuk">Minimal 8 karakter.</span>
                @enderror
            </div>

            <div class="form-grup">
                <label for="password_confirmation">Konfirmasi kata sandi</label>
                <div class="bungkus-sandi">
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="kontrol" placeholder="Ulangi kata sandi" autocomplete="new-password" required>
                    <button type="button" class="tombol-mata" data-sandi="password_confirmation" aria-label="Tampilkan kata sandi">
                        <span data-ikon="mata"><x-ikon nama="eye" :ukuran="19"/></span>
                        <span data-ikon="mata-tutup" style="display:none"><x-ikon nama="eye-off" :ukuran="19"/></span>
                    </button>
                </div>
            </div>
        </div>

        <div class="info-kotak">
            <x-ikon nama="shield" :ukuran="18"/>
            <span>Akses admin memerlukan verifikasi perusahaan. Anda dapat masuk setelah akun disetujui oleh pengelola.</span>
        </div>

        <button type="submit" class="tombol tombol-kuning tombol-blok">Ajukan akun admin</button>

        <p class="teks-bawah-auth">
            Sudah punya akun? <a href="{{ route('admin.masuk.form') }}">Masuk</a>
        </p>
    </form>
@endsection

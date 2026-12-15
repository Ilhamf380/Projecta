@extends('layouts.auth')

@section('judul', 'Daftar Pelanggan')
@section('sisi_judul', 'Akses layanan dan akun pelanggan.')
@section('sisi_label', 'AKUN PELANGGAN')
@section('kembali_teks', 'Kembali')
@section('kelas_isi', 'lebar')

@section('konten')
    <h1 class="judul-auth">Daftar akun pelanggan</h1>
    <p class="sub-auth">Lengkapi data pribadi Anda untuk membuat akun pelanggan PROJEKTA.</p>

    <form action="{{ route('pelanggan.daftar') }}" method="POST" novalidate>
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
                <label for="no_whatsapp">Nomor WhatsApp</label>
                <input type="tel" id="no_whatsapp" name="no_whatsapp" value="{{ old('no_whatsapp') }}"
                       class="kontrol @error('no_whatsapp') isian-salah @enderror"
                       placeholder="08xxxxxxxxxx" autocomplete="tel" required>
                @error('no_whatsapp')<span class="pesan-salah">{{ $message }}</span>@enderror
            </div>

            <div class="form-grup span-2">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="kontrol @error('email') isian-salah @enderror"
                       placeholder="nama@email.com" autocomplete="email" required>
                @error('email')<span class="pesan-salah">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="baris-grid">
            <div class="form-grup">
                <label for="password">Kata sandi</label>
                <div class="bungkus-sandi">
                    <input type="password" id="password" name="password"
                           class="kontrol @error('password') isian-salah @enderror"
                           placeholder="••••••••" autocomplete="new-password" required>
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
                           class="kontrol" placeholder="••••••••" autocomplete="new-password" required>
                    <button type="button" class="tombol-mata" data-sandi="password_confirmation" aria-label="Tampilkan kata sandi">
                        <span data-ikon="mata"><x-ikon nama="eye" :ukuran="19"/></span>
                        <span data-ikon="mata-tutup" style="display:none"><x-ikon nama="eye-off" :ukuran="19"/></span>
                    </button>
                </div>
            </div>
        </div>

        <label class="centang-setuju">
            <input type="checkbox" name="setuju" value="1" @checked(old('setuju')) required>
            <span>Saya menyetujui <strong>Syarat &amp; Ketentuan</strong> dan <strong>Kebijakan Privasi</strong> PROJEKTA.</span>
        </label>
        @error('setuju')<span class="pesan-salah" style="margin:-12px 0 14px;display:block">{{ $message }}</span>@enderror

        <button type="submit" class="tombol tombol-kuning tombol-blok">Buat akun pelanggan</button>

        <p class="teks-bawah-auth">
            Sudah punya akun? <a href="{{ route('pelanggan.masuk.form') }}">Masuk</a>
        </p>
    </form>
@endsection

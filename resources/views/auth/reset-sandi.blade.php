@extends('layouts.auth')

@php
    $admin = $role === 'admin';
    $prefix = $admin ? 'admin' : 'pelanggan';
@endphp

@section('judul', 'Atur Ulang Kata Sandi')
@section('sisi_judul', $admin ? 'Kelola layanan dan operasional perusahaan.' : 'Akses layanan dan akun pelanggan.')
@section('sisi_label', $admin ? 'AKUN ADMIN' : 'AKUN PELANGGAN')
@section('kembali_teks', 'Kembali ke halaman masuk')
@section('kembali_url', route($prefix . '.masuk.form'))

@section('konten')
    <h1 class="judul-auth">Atur ulang kata sandi</h1>
    <p class="sub-auth">
        Buat kata sandi baru untuk akun <strong style="color:#e2e8f0">{{ $email }}</strong>. Minimal 8 karakter.
    </p>

    <form action="{{ route('reset.proses', $token) }}" method="POST" novalidate>
        @csrf
        <input type="hidden" name="role" value="{{ $role }}">
        <input type="hidden" name="email" value="{{ $email }}">

        <div class="form-grup">
            <label for="password">Kata sandi baru</label>
            <div class="bungkus-sandi">
                <input type="password" id="password" name="password"
                       class="kontrol @error('password') isian-salah @enderror"
                       placeholder="••••••••" autocomplete="new-password" autofocus required>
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
            <label for="password_confirmation">Konfirmasi kata sandi baru</label>
            <div class="bungkus-sandi">
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="kontrol" placeholder="••••••••" autocomplete="new-password" required>
                <button type="button" class="tombol-mata" data-sandi="password_confirmation" aria-label="Tampilkan kata sandi">
                    <span data-ikon="mata"><x-ikon nama="eye" :ukuran="19"/></span>
                    <span data-ikon="mata-tutup" style="display:none"><x-ikon nama="eye-off" :ukuran="19"/></span>
                </button>
            </div>
        </div>

        <button type="submit" class="tombol tombol-kuning tombol-blok">Simpan kata sandi baru</button>

        <a href="{{ route($prefix . '.masuk.form') }}" class="tautan-kembali-bawah">Kembali ke halaman masuk</a>
    </form>
@endsection

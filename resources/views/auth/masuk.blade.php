@extends('layouts.auth')

@php
    $admin = $role === 'admin';
    $prefix = $admin ? 'admin' : 'pelanggan';
@endphp

@section('judul', $admin ? 'Masuk Admin' : 'Masuk Pelanggan')
@section('sisi_judul', $admin ? 'Kelola layanan dan operasional perusahaan.' : 'Akses layanan dan akun pelanggan.')
@section('sisi_label', $admin ? 'AKUN ADMIN' : 'AKUN PELANGGAN')
@section('kembali_teks', 'Kembali ke pilihan peran')

@section('konten')
    <h1 class="judul-auth">{{ $admin ? 'Masuk sebagai admin' : 'Masuk sebagai pelanggan' }}</h1>
    <p class="sub-auth">
        {{ $admin ? 'Masuk untuk mengelola layanan dan operasional perusahaan.' : 'Masuk untuk mengakses layanan dan akun pelanggan PROJEKTA.' }}
    </p>

    <form action="{{ route($prefix . '.masuk') }}" method="POST" novalidate>
        @csrf

        <div class="form-grup">
            <label for="email">{{ $admin ? 'Email kantor' : 'Email' }}</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   class="kontrol @error('email') isian-salah @enderror"
                   placeholder="{{ $admin ? 'nama@perusahaan.com' : 'nama@email.com' }}"
                   autocomplete="email" autofocus required>
            @error('email')
                <span class="pesan-salah">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-grup">
            <label for="password">Kata sandi</label>
            <div class="bungkus-sandi">
                <input type="password" id="password" name="password"
                       class="kontrol @error('password') isian-salah @enderror"
                       placeholder="••••••••" autocomplete="current-password" required>
                <button type="button" class="tombol-mata" data-sandi="password" aria-label="Tampilkan kata sandi">
                    <span data-ikon="mata"><x-ikon nama="eye" :ukuran="19"/></span>
                    <span data-ikon="mata-tutup" style="display:none"><x-ikon nama="eye-off" :ukuran="19"/></span>
                </button>
            </div>
            @error('password')
                <span class="pesan-salah">{{ $message }}</span>
            @enderror
        </div>

        <div class="baris-antara">
            <a href="{{ route($prefix . '.lupa.form') }}" class="tautan-kecil">Lupa sandi?</a>
        </div>

        <button type="submit" class="tombol tombol-kuning tombol-blok">
            {{ $admin ? 'Masuk sebagai admin' : 'Masuk' }}
        </button>

        <p class="teks-bawah-auth">
            Belum punya akun?
            <a href="{{ route($prefix . '.daftar.form') }}">{{ $admin ? 'Buat akun admin' : 'Buat akun baru' }}</a>
        </p>

        @if ($admin)
            <hr class="garis-pemisah-auth">
            <p class="catatan-admin">Akses khusus admin terverifikasi oleh perusahaan.</p>
        @endif
    </form>
@endsection

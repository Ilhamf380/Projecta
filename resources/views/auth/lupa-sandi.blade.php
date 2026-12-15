@extends('layouts.auth')

@php
    $admin = $role === 'admin';
    $prefix = $admin ? 'admin' : 'pelanggan';
@endphp

@section('judul', $admin ? 'Lupa Sandi Admin' : 'Lupa Sandi Pelanggan')
@section('sisi_judul', $admin ? 'Kelola layanan dan operasional perusahaan.' : 'Akses layanan dan akun pelanggan.')
@section('sisi_label', $admin ? 'AKUN ADMIN' : 'AKUN PELANGGAN')
@section('kembali_teks', 'Kembali ke halaman masuk')
@section('kembali_url', route($prefix . '.masuk.form'))

@section('pesan_sendiri', '1')

@section('konten')
    <h1 class="judul-auth">{{ $admin ? 'Lupa sandi admin?' : 'Lupa sandi pelanggan?' }}</h1>
    <p class="sub-auth">
        @if ($admin)
            Masukkan email kantor yang terdaftar di akun admin. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.
        @else
            Masukkan email yang terdaftar di akun pelanggan. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.
        @endif
    </p>

    @if (session('tautan_reset'))
        <div class="pesan pesan-sukses">
            {{ session('sukses') }}
        </div>
        <div class="kotak-tautan">
            <strong>Tautan Pemulihan (mode lokal — tanpa email)</strong>
            Karena server ini tidak mengirim email, gunakan tautan berikut untuk mengatur ulang kata sandi akun
            <em>{{ session('email_terkirim') }}</em>:
            <div style="margin-top:8px">
                <a href="{{ session('tautan_reset') }}">{{ session('tautan_reset') }}</a>
            </div>
        </div>
    @endif

    <form action="{{ route($prefix . '.lupa') }}" method="POST" novalidate style="margin-top: {{ session('tautan_reset') ? '18px' : '0' }}">
        @csrf

        <div class="form-grup">
            <label for="email">{{ $admin ? 'Email kantor' : 'Email' }}</label>
            <input type="email" id="email" name="email" value="{{ old('email', session('email_terkirim')) }}"
                   class="kontrol @error('email') isian-salah @enderror"
                   placeholder="{{ $admin ? 'nama@perusahaan.com' : 'nama@email.com' }}"
                   autocomplete="email" autofocus required>
            @error('email')
                <span class="pesan-salah">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="tombol tombol-kuning tombol-blok">Kirim tautan pemulihan</button>

        <a href="{{ route($prefix . '.masuk.form') }}" class="tautan-kembali-bawah">Kembali ke halaman masuk</a>

        @if ($admin)
            <hr class="garis-pemisah-auth">
            <p class="catatan-admin">
                Tidak punya akses ke email kantor? Hubungi pengelola untuk membantu memulihkan akses akun Admin Anda.
            </p>
        @endif
    </form>
@endsection

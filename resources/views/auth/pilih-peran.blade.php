@extends('layouts.auth')

@section('judul', 'Pilih Peran')
@section('sisi_judul', 'Akses layanan dan akun pelanggan.')
@section('sisi_label', 'PELANGGAN / ADMIN')

@section('tanpa_kembali', '1')
@section('atas_kiri')
    <span class="label-atas">Selamat datang di PROJEKTA</span>
@endsection

@section('konten')
    <h1 class="judul-auth">Pilih peran Anda</h1>
    <p class="sub-auth">Pilih peran Anda untuk melanjutkan.</p>

    <div class="daftar-peran">
        <a href="{{ route('pelanggan.masuk.form') }}" class="kartu-peran utama">
            <span class="ikon-peran"><x-ikon nama="user" :ukuran="20"/></span>
            <span class="teks-peran">
                <strong>Pelanggan</strong>
                <small>Akses layanan dan akun pelanggan</small>
            </span>
            <span class="chevron"><x-ikon nama="chevron-right" :ukuran="18"/></span>
        </a>

        <a href="{{ route('admin.masuk.form') }}" class="kartu-peran">
            <span class="ikon-peran"><x-ikon nama="shield" :ukuran="20"/></span>
            <span class="teks-peran">
                <strong>Admin</strong>
                <small>Kelola layanan dan operasional perusahaan</small>
            </span>
            <span class="chevron"><x-ikon nama="chevron-right" :ukuran="18"/></span>
        </a>
    </div>
@endsection

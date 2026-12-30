@php
    $adalahAdmin = (bool) session('admin_id');
    $namaTampil = $adalahAdmin ? session('nama_admin', 'Admin') : session('nama', 'Pelanggan');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'PROJEKTA') | PROJEKTA</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-projekta-ikon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-projekta-ikon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/projekta.css') }}?v=7">
    <script src="{{ asset('js/projekta.js') }}?v=7" defer></script>
</head>
<body class="halaman-app {{ $adalahAdmin ? 'peran-admin' : 'peran-pelanggan' }} @yield('kelas_body')">
<div class="shell">
    <aside class="sidebar">
        <a href="{{ $adalahAdmin ? route('admin.beranda') : route('pelanggan.beranda') }}" class="brand-side" aria-label="PROJEKTA — Manajemen Proyek &amp; Aset">
            <span class="brand-logo">
                <img src="{{ asset('images/logo-projekta.png') }}" alt="Logo PROJEKTA — Manajemen Proyek &amp; Aset">
            </span>
        </a>

        <div class="sidebar-label">{{ $adalahAdmin ? 'RUANG ADMIN' : 'RUANG PELANGGAN' }}</div>

        <nav class="sidebar-nav">
            @if ($adalahAdmin)
                <a href="{{ route('admin.beranda') }}" class="nav-item {{ request()->routeIs('admin.beranda') ? 'aktif' : '' }}">
                    <x-ikon nama="home" :ukuran="19"/> <span>Beranda</span>
                </a>
                <a href="{{ route('admin.pesanan.index') }}" class="nav-item {{ request()->routeIs('admin.pesanan.index') ? 'aktif' : '' }}">
                    <x-ikon nama="file" :ukuran="19"/> <span>Kelola Pesanan</span>
                </a>
                <a href="{{ route('admin.alat.index') }}" class="nav-item {{ request()->routeIs('admin.alat.index') ? 'aktif' : '' }}">
                    <x-ikon nama="box" :ukuran="19"/> <span>Kelola Alat</span>
                </a>
            @else
                <a href="{{ route('pelanggan.beranda') }}" class="nav-item {{ request()->routeIs('pelanggan.beranda', 'pesanan.form') ? 'aktif' : '' }}">
                    <x-ikon nama="home" :ukuran="19"/> <span>Beranda</span>
                </a>
                <a href="{{ route('pesanan.index') }}" class="nav-item {{ request()->routeIs('pesanan.index', 'pesanan.detail') ? 'aktif' : '' }}">
                    <x-ikon nama="file" :ukuran="19"/> <span>Pesanan Saya</span>
                </a>
                <a href="{{ route('riwayat') }}" class="nav-item {{ request()->routeIs('riwayat') ? 'aktif' : '' }}">
                    <x-ikon nama="history" :ukuran="19"/> <span>Riwayat</span>
                </a>
            @endif
        </nav>

        <div class="sidebar-user">
            @if ($adalahAdmin)
                <span class="sidebar-avatar admin"><x-ikon nama="shield" :ukuran="18"/></span>
                <span class="sidebar-user-teks">
                    <strong>{{ $namaTampil }}</strong>
                    <small>Operasional perusahaan</small>
                </span>
            @else
                <span class="sidebar-avatar"><x-ikon nama="user" :ukuran="18"/></span>
                <span class="sidebar-user-teks">
                    <strong>{{ $namaTampil }}</strong>
                    <small>Pelanggan</small>
                </span>
            @endif
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <div class="topbar-teks">
                @if ($adalahAdmin)
                    <small>Dasbor admin</small>
                    <strong>Ringkasan</strong>
                @else
                    <small>Selamat datang,</small>
                    <strong>{{ $namaTampil }}</strong>
                @endif
            </div>
            <form action="{{ route('keluar') }}" method="POST" class="form-keluar">
                @csrf
                <button type="submit" class="tombol-keluar" title="Keluar">
                    <x-ikon nama="logout" :ukuran="19"/>
                    <span>Keluar</span>
                </button>
            </form>
        </header>

        <main class="konten">
            @if (session('sukses'))
                <div class="pesan pesan-sukses">{{ session('sukses') }}</div>
            @endif
            @if (session('error'))
                <div class="pesan pesan-error">{{ session('error') }}</div>
            @endif
            @yield('konten')
        </main>
    </div>
</div>

<nav class="bottom-nav" style="grid-template-columns: repeat(3, 1fr)">
    @if ($adalahAdmin)
        <a href="{{ route('admin.beranda') }}" class="{{ request()->routeIs('admin.beranda') ? 'aktif' : '' }}">
            <x-ikon nama="home" :ukuran="22"/><span>Beranda</span>
        </a>
        <a href="{{ route('admin.pesanan.index') }}" class="{{ request()->routeIs('admin.pesanan.*') ? 'aktif' : '' }}">
            <x-ikon nama="file" :ukuran="22"/><span>Pesanan</span>
        </a>
        <a href="{{ route('admin.alat.index') }}" class="{{ request()->routeIs('admin.alat.*') ? 'aktif' : '' }}">
            <x-ikon nama="box" :ukuran="22"/><span>Alat</span>
        </a>
    @else
        <a href="{{ route('pelanggan.beranda') }}" class="{{ request()->routeIs('pelanggan.beranda', 'pesanan.form') ? 'aktif' : '' }}">
            <x-ikon nama="home" :ukuran="22"/><span>Beranda</span>
        </a>
        <a href="{{ route('pesanan.index') }}" class="{{ request()->routeIs('pesanan.index', 'pesanan.detail') ? 'aktif' : '' }}">
            <x-ikon nama="file" :ukuran="22"/><span>Pesanan</span>
        </a>
        <a href="{{ route('riwayat') }}" class="{{ request()->routeIs('riwayat') ? 'aktif' : '' }}">
            <x-ikon nama="history" :ukuran="22"/><span>Riwayat</span>
        </a>
    @endif
</nav>
</body>
</html>

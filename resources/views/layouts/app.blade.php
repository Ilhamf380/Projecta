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
    <link rel="stylesheet" href="{{ asset('css/projekta.css') }}?v=3">
    <script src="{{ asset('js/projekta.js') }}?v=3" defer></script>
</head>
<body class="halaman-app {{ $adalahAdmin ? 'peran-admin' : 'peran-pelanggan' }} @yield('kelas_body')">
<div class="shell">
    <aside class="sidebar">
        <a href="{{ $adalahAdmin ? route('admin.beranda') : route('pelanggan.beranda') }}" class="brand-side">
            <span class="brand-logo"><x-ikon nama="excavator" :ukuran="24"/></span>
            <span class="brand-teks">
                <strong>PROJEKTA</strong>
                <small>SISTEM MANAJEMEN PERUSAHAAN</small>
            </span>
        </a>

        <div class="sidebar-label">{{ $adalahAdmin ? 'RUANG ADMIN' : 'RUANG PELANGGAN' }}</div>

        <nav class="sidebar-nav">
            @if ($adalahAdmin)
                <a href="{{ route('admin.beranda') }}" class="nav-item {{ request()->routeIs('admin.beranda') ? 'aktif' : '' }}">
                    <x-ikon nama="home" :ukuran="19"/> <span>Beranda</span>
                </a>
            @else
                <a href="{{ route('pelanggan.beranda') }}" class="nav-item {{ request()->routeIs('pelanggan.beranda') ? 'aktif' : '' }}">
                    <x-ikon nama="home" :ukuran="19"/> <span>Beranda</span>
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

<nav class="bottom-nav" style="grid-template-columns: 1fr">
    @if ($adalahAdmin)
        <a href="{{ route('admin.beranda') }}" class="{{ request()->routeIs('admin.beranda') ? 'aktif' : '' }}">
            <x-ikon nama="home" :ukuran="22"/><span>Beranda</span>
        </a>
    @else
        <a href="{{ route('pelanggan.beranda') }}" class="{{ request()->routeIs('pelanggan.beranda') ? 'aktif' : '' }}">
            <x-ikon nama="home" :ukuran="22"/><span>Beranda</span>
        </a>
    @endif
</nav>
</body>
</html>

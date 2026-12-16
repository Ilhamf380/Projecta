<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'PROJEKTA') | PROJEKTA</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-projekta-ikon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-projekta-ikon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/projekta.css') }}?v=5">
    <script src="{{ asset('js/projekta.js') }}?v=5" defer></script>
</head>
<body class="halaman-auth">
<div class="auth">
    <aside class="auth-side">
        <a href="{{ route('pilih.peran') }}" class="brand-auth" aria-label="PROJEKTA â€” Manajemen Proyek &amp; Aset">
            <span class="brand-logo">
                <img src="{{ asset('images/logo-projekta.png') }}" alt="Logo PROJEKTA â€” Manajemen Proyek &amp; Aset">
            </span>
        </a>

        <div class="auth-side-tengah">
            <div class="auth-side-ikon"><x-ikon nama="excavator" :ukuran="32"/></div>
            <h2>@yield('sisi_judul', 'Akses layanan dan akun pelanggan.')</h2>
            <span class="auth-garis"></span>
        </div>

        <div class="auth-side-kaki">
            <span>@yield('sisi_label', 'PELANGGAN / ADMIN')</span>
            <span>MANAJEMEN PROYEK &amp; ASET</span>
        </div>
    </aside>

    <main class="auth-main">
        <div class="auth-atas">
            @hasSection('tanpa_kembali')
                @yield('atas_kiri')
            @else
                <a class="auth-kembali" href="@yield('kembali_url', route('pilih.peran'))">
                    <span class="panah-bulatan"><x-ikon nama="arrow-left" :ukuran="16"/></span>
                    <span>@yield('kembali_teks', 'Kembali')</span>
                </a>
            @endif
        </div>

        <div class="auth-isi @yield('kelas_isi')">
            <div class="brand-mobile">
                <span class="brand-logo">
                    <img src="{{ asset('images/logo-projekta.png') }}" alt="Logo PROJEKTA â€” Manajemen Proyek &amp; Aset">
                </span>
            </div>

            @if (session('error'))
                <div class="pesan pesan-error">{{ session('error') }}</div>
            @endif
            @if (session('sukses') && !session('tautan_reset') && !View::hasSection('pesan_sendiri'))
                <div class="pesan pesan-sukses">{{ session('sukses') }}</div>
            @endif

            @yield('konten')
        </div>
    </main>
</div>
</body>
</html>

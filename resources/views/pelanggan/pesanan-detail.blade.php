@extends('layouts.app')

@section('judul', 'Detail ' . $pesanan->kode_pesanan)

@section('konten')
    <div class="kepala-halaman">
        <div>
            <a href="{{ route('pesanan.index') }}" class="auth-kembali" style="margin-bottom:10px;display:inline-flex">
                <x-ikon nama="arrow-left" :ukuran="16"/> Kembali ke Pesanan Saya
            </a>
            <h1 class="judul-halaman" style="margin-top:8px">
                {{ $pesanan->kode_pesanan }}
                <x-lencana-status :status="$pesanan->status_pesanan"/>
            </h1>
        </div>
    </div>

    <div class="detail-grid">
        <section class="panel panel-isi">
            <div class="sel-alat" style="gap:14px;margin-bottom:6px">
                <span class="thumb-alat besar"><x-ikon nama="excavator" :ukuran="28"/></span>
                <div>
                    <h2>{{ $pesanan->alat->nama_alat }}</h2>
                    <p class="sub" style="margin:2px 0 0">{{ $pesanan->alat->kategori }}</p>
                </div>
            </div>

            <div class="daftar-info">
                <div class="item">
                    <small>Nama pemesan</small>
                    <strong>{{ $pesanan->nama_pemesan }}</strong>
                </div>
                <div class="item">
                    <small>NIK</small>
                    <strong>{{ $pesanan->nik }}</strong>
                </div>
                <div class="item">
                    <small>Tanggal pemesanan</small>
                    <strong>{{ \App\Support\Format::tanggal($pesanan->tgl_pemesanan) }}</strong>
                </div>
                <div class="item">
                    <small>Tanggal mulai sewa</small>
                    <strong>{{ \App\Support\Format::tanggal($pesanan->tgl_mulai) }}</strong>
                </div>
                <div class="item">
                    <small>Durasi sewa</small>
                    <strong>{{ $pesanan->durasi_hari }} hari</strong>
                </div>
                <div class="item">
                    <small>Total harga</small>
                    <strong style="color: var(--accent); font-size: 16px">{{ \App\Support\Format::rupiah($pesanan->total_harga) }}</strong>
                </div>
                <div class="item" style="grid-column: 1 / -1">
                    <small>Alamat lokasi proyek</small>
                    <strong>{{ $pesanan->alamat_proyek }}</strong>
                </div>
                @if ($pesanan->foto_ktp)
                    <div class="item" style="grid-column: 1 / -1">
                        <small>Foto KTP</small>
                        <a href="{{ route('pesanan.ktp', $pesanan) }}" target="_blank" rel="noopener" style="font-weight:600">
                            Lihat foto KTP yang diunggah
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <section class="panel panel-isi">
            @if ($pesanan->status_pesanan === \App\Models\Pemesanan::MENUNGGU)
                <h2>Menunggu verifikasi admin</h2>
                <p class="sub">Pesanan Anda sudah dikirim.</p>
                <div class="info-kotak">
                    <x-ikon nama="clock" :ukuran="18"/>
                    <span>Admin akan memeriksa data pemesan dan ketersediaan alat. Status pesanan akan diperbarui setelah admin melakukan verifikasi.</span>
                </div>
            @elseif ($pesanan->status_pesanan === \App\Models\Pemesanan::DITOLAK)
                <h2>Pesanan ditolak</h2>
                <p class="sub">Admin tidak dapat menyetujui pesanan ini.</p>
                <div class="pesan pesan-error" style="margin-bottom:0">
                    Pesanan {{ $pesanan->kode_pesanan }} ditolak. Silakan pilih alat lain atau hubungi admin perusahaan untuk informasi lebih lanjut.
                </div>
            @elseif ($pesanan->status_pesanan === \App\Models\Pemesanan::DISETUJUI)
                <h2>Pesanan disetujui</h2>
                <p class="sub">Admin telah menyetujui pesanan ini.</p>
                <div class="info-kotak">
                    <x-ikon nama="check" :ukuran="18"/>
                    <span>Pesanan {{ $pesanan->kode_pesanan }} telah disetujui. Silakan hubungi admin perusahaan untuk informasi selanjutnya.</span>
                </div>
            @else
                <h2>Pesanan selesai</h2>
                <p class="sub">Masa sewa untuk pesanan ini telah berakhir.</p>
                <div class="info-kotak">
                    <x-ikon nama="check" :ukuran="18"/>
                    <span>Terima kasih telah menggunakan layanan PROJEKTA.</span>
                </div>
            @endif
        </section>
    </div>
@endsection

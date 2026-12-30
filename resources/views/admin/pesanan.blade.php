@extends('layouts.app')

@section('judul', 'Kelola Pesanan')

@section('konten')
    <div class="kepala-halaman">
        <h1 class="judul-halaman">Kelola Pesanan Pelanggan</h1>
    </div>

    @if ($pesanan->isEmpty())
        <div class="panel kosong">
            <strong>Belum ada pesanan</strong>
        </div>
    @else
        <div class="tabel-pesanan tabel-admin">
            <div class="tabel-kepala">
                <span>Nomor pesanan</span>
                <span>Pelanggan</span>
                <span>Alat berat</span>
                <span>Status pesanan</span>
                <span>Status pembayaran</span>
                <span>Total harga</span>
                <span>Aksi</span>
            </div>

            @foreach ($pesanan as $p)
                @php
                    $lencanaPesanan = match ($p->status_pesanan) {
                        \App\Models\Pemesanan::MENUNGGU => 'lencana-menunggu',
                        \App\Models\Pemesanan::DISETUJUI => 'lencana-disetujui',
                        \App\Models\Pemesanan::DITOLAK => 'lencana-ditolak',
                        default => 'lencana-selesai',
                    };
                    $lencanaBayar = match ($p->status_pembayaran) {
                        \App\Models\Pemesanan::BAYAR_LUNAS => 'lencana-selesai',
                        \App\Models\Pemesanan::BAYAR_GAGAL => 'lencana-ditolak',
                        default => 'lencana-menunggu',
                    };
                    $labelBayar = match ($p->status_pembayaran) {
                        \App\Models\Pemesanan::BAYAR_BELUM => 'Belum dibayar',
                        \App\Models\Pemesanan::BAYAR_MENUNGGU => 'Menunggu verifikasi',
                        \App\Models\Pemesanan::BAYAR_LUNAS => 'Dibayar',
                        \App\Models\Pemesanan::BAYAR_GAGAL => 'Gagal',
                        default => $p->status_pembayaran,
                    };
                @endphp
                <div class="baris-pesanan">
                    <div class="sel-kode">
                        <span class="label-admin">Pesanan</span>
                        <strong>{{ $p->kode_pesanan }}</strong>
                    </div>
                    <div class="sel-admin-isi">
                        <span class="label-admin">Pelanggan</span>
                        {{ $p->pelanggan->nama_lengkap ?? '-' }}
                    </div>
                    <div class="sel-admin-isi">
                        <span class="label-admin">Alat</span>
                        {{ $p->alat->nama_alat ?? '-' }}
                    </div>
                    <div class="sel-admin-isi">
                        <span class="label-admin">Status pesanan</span>
                        <span class="lencana {{ $lencanaPesanan }}">{{ $p->status_pesanan }}</span>
                    </div>
                    <div class="sel-admin-isi">
                        <span class="label-admin">Pembayaran</span>
                        <span class="lencana {{ $lencanaBayar }}">{{ $labelBayar }}</span>
                        @if ($p->bukti_pembayaran)
                            <a href="{{ asset('storage/' . $p->bukti_pembayaran) }}" target="_blank" rel="noopener" class="tautan-bukti">Lihat bukti</a>
                        @endif
                        @if ($p->tanggal_pembayaran)
                            <small class="sub tanggal-bayar">{{ \App\Support\Format::tanggal($p->tanggal_pembayaran) }}</small>
                        @endif
                    </div>
                    <div class="sel-admin-isi">
                        <span class="label-admin">Total harga</span>
                        {{ \App\Support\Format::rupiah($p->total_harga) }}
                    </div>
                    <div class="sel-aksi">
                        @if ($p->status_pesanan === \App\Models\Pemesanan::MENUNGGU)
                            <form action="{{ route('admin.pesanan.acc', $p) }}" method="POST">
                                @csrf
                                <button class="tombol tombol-kuning" style="padding:6px 12px">ACC</button>
                            </form>
                            <form action="{{ route('admin.pesanan.tolak', $p) }}" method="POST">
                                @csrf
                                <button class="tombol tombol-merah" style="padding:6px 12px">Tolak</button>
                            </form>
                        @elseif ($p->status_pesanan === \App\Models\Pemesanan::DISETUJUI)
                            @if ($p->status_pembayaran === \App\Models\Pemesanan::BAYAR_MENUNGGU && $p->bukti_pembayaran)
                                <form action="{{ route('admin.pesanan.verifikasi-pembayaran', $p) }}" method="POST">
                                    @csrf
                                    <button class="tombol tombol-kuning" style="padding:6px 12px">Verifikasi Bayar</button>
                                </form>
                                <form action="{{ route('admin.pesanan.tolak-pembayaran', $p) }}" method="POST">
                                    @csrf
                                    <button class="tombol tombol-merah" style="padding:6px 12px">Tolak Bukti</button>
                                </form>
                            @elseif ($p->status_pembayaran === \App\Models\Pemesanan::BAYAR_LUNAS)
                                <form action="{{ route('admin.pesanan.selesai', $p) }}" method="POST">
                                    @csrf
                                    <button class="tombol tombol-kuning" style="padding:6px 12px">Tandai Selesai</button>
                                </form>
                            @else
                                <span class="lencana lencana-netral">Menunggu pembayaran pelanggan</span>
                            @endif
                        @elseif ($p->status_pesanan === \App\Models\Pemesanan::SELESAI)
                            <span class="lencana lencana-selesai">Selesai</span>
                        @else
                            <span class="lencana lencana-ditolak">Ditolak</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection

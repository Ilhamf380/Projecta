@extends('layouts.app')

@section('judul', 'Pesanan Saya')

@section('konten')
    <div class="kepala-halaman">
        <h1 class="judul-halaman">Pesanan Saya</h1>
    </div>

    @if ($pesanan->isEmpty())
        <div class="panel kosong">
            <strong>Belum ada pesanan aktif</strong>
            Pilih alat berat di katalog, lalu kirim formulir pemesanan. Pesanan yang sudah selesai dapat dilihat di menu Riwayat.
            <div style="margin-top:16px">
                <a href="{{ route('pelanggan.beranda') }}" class="tombol tombol-kuning">Lihat katalog</a>
            </div>
        </div>
    @else
        <div class="tabel-pesanan">
            <div class="tabel-kepala">
                <span>Nomor pesanan</span>
                <span>Alat berat</span>
                <span>Status</span>
                <span>Total harga</span>
            </div>

            @foreach ($pesanan as $p)
                <div class="baris-pesanan">
                    <div class="sel-kode">
                        <a href="{{ route('pesanan.detail', $p) }}" class="kode-pesanan">{{ $p->kode_pesanan }}</a>
                    </div>

                    <div class="sel-alat">
                        <span class="thumb-alat"><x-ikon nama="excavator" :ukuran="22"/></span>
                        <div>
                            <a href="{{ route('pesanan.detail', $p) }}">{{ $p->alat->nama_alat }}</a>
                            <span class="tautan-detail">
                                {{ \App\Support\Format::tanggal($p->tgl_mulai) }} &middot; {{ $p->durasi_hari }} hari
                            </span>
                        </div>
                    </div>

                    <div class="sel-status">
                        <x-lencana-status :status="$p->status_pesanan"/>
                    </div>

                    <div class="sel-pembayaran">
                        <small class="label-sel-mobile">Total harga</small>
                        <strong style="color: var(--accent); font-size: 14px">
                            {{ \App\Support\Format::rupiah($p->total_harga) }}
                        </strong>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection

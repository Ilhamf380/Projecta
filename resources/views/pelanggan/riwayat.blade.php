@extends('layouts.app')

@section('judul', 'Riwayat Pemesanan')

@section('konten')
    <div class="kepala-halaman">
        <h1 class="judul-halaman">Riwayat Pemesanan</h1>
    </div>

    @if ($pesanan->isEmpty())
        <div class="panel kosong">
            <strong>Belum ada riwayat pemesanan</strong>
            Pesanan yang sudah selesai akan tercatat di sini.
        </div>
    @else
        <div class="tabel-pesanan">
            <div class="tabel-kepala">
                <span>Nomor pesanan</span>
                <span>Alat berat</span>
                <span>Tanggal</span>
                <span>Status</span>
            </div>

            @foreach ($pesanan as $p)
                @php $tgl = \App\Support\Format::tanggal($p->tgl_mulai); @endphp
                <div class="baris-pesanan riwayat baris-riwayat-p">
                    <div class="sel-kode">
                        <a href="{{ route('pesanan.detail', $p) }}" class="kode-pesanan" data-tanggal="{{ $tgl }}">{{ $p->kode_pesanan }}</a>
                    </div>

                    <div class="sel-alat">
                        <span class="thumb-alat"><x-ikon nama="excavator" :ukuran="22"/></span>
                        <div>
                            <a href="{{ route('pesanan.detail', $p) }}">{{ $p->alat->nama_alat }}</a>
                            <span class="tautan-detail">Lihat detail pesanan</span>
                        </div>
                    </div>

                    <div class="tanggal-sel">{{ $tgl }}</div>

                    <div class="sel-status">
                        <x-lencana-status :status="$p->status_pesanan"/>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection

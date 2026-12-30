@extends('layouts.app')

@section('judul', 'Pembayaran QR Code')

@section('konten')
    <div class="kepala-halaman">
        <h1 class="judul-halaman">Pembayaran QR Code</h1>
    </div>

    <div class="panel panel-isi" style="max-width:600px;margin:0 auto">
        <p class="sub">Total: <strong>{{ \App\Support\Format::rupiah($pesanan->total_harga) }}</strong></p>
        <p class="sub">Order: {{ $orderId }}</p>
        <p class="sub">Pesanan: {{ $pesanan->kode_pesanan }} — {{ $pesanan->alat->nama_alat }}</p>

        @if ($redirectUrl)
            <div style="text-align:center;margin:30px 0">
                <a href="{{ $redirectUrl }}" class="tombol tombol-kuning" style="padding:15px 40px;font-size:18px">
                    Lanjutkan ke Pembayaran QRIS Midtrans
                </a>
                <p class="sub" style="margin-top:12px">Halaman Midtrans akan menampilkan kode QR QRIS untuk dipindai.</p>
            </div>
        @else
            <div class="pesan pesan-error">Gagal memuat halaman pembayaran. Silakan kembali dan coba lagi.</div>
        @endif

        <a href="{{ route('pesanan.detail', $pesanan) }}" class="tombol">Kembali ke Detail Pesanan</a>
    </div>
@endsection

@extends('layouts.app')
@section('judul', 'Pembayaran Berhasil')
@section('konten')
    <div class="kepala-halaman"><h1 class="judul-halaman">Pembayaran Berhasil</h1></div>
    <div class="panel panel-isi" style="text-align:center;max-width:500px;margin:0 auto">
        <h2>✅ Pembayaran Berhasil</h2>
        <p>Pesanan {{ $pesanan->kode_pesanan }} telah dibayar.</p>
        <a href="{{ route('pesanan.index') }}" class="tombol tombol-kuning">Kembali ke Pesanan Saya</a>
    </div>
@endsection
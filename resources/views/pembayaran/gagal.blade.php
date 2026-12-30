@extends('layouts.app')
@section('judul', 'Pembayaran Gagal')
@section('konten')
    <div class="kepala-halaman"><h1 class="judul-halaman">Pembayaran Gagal</h1></div>
    <div class="panel panel-isi" style="text-align:center;max-width:500px;margin:0 auto">
        <h2>❌ Pembayaran Gagal</h2>
        <p>{{ $status ?? 'Transaksi tidak berhasil.' }}</p>
        <a href="{{ route('pesanan.index') }}" class="tombol tombol-merah">Coba Lagi</a>
    </div>
@endsection
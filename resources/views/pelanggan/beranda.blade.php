@extends('layouts.app')

@section('judul', 'Katalog Alat Berat')

@section('konten')
    <div class="kepala-halaman">
        <h1 class="judul-halaman">Katalog Alat Berat</h1>
    </div>

    @if ($alat->isEmpty())
        <div class="panel kosong">
            <strong>Belum ada alat berat</strong>
            Admin belum menambahkan data alat berat. Silakan kembali lagi nanti.
        </div>
    @else
        <div class="grid-alat">
            @foreach ($alat as $a)
                <article class="kartu-alat">
                    <div class="kartu-media">
                        @if ($a->gambar)
                            <img src="{{ asset('storage/' . $a->gambar) }}" alt="{{ $a->nama_alat }}"
                                 style="width:100%;height:100%;object-fit:cover">
                        @else
                            <x-ikon nama="excavator" :ukuran="66"/>
                        @endif
                    </div>

                    <div class="kartu-isi">
                        <div class="kartu-meta">
                            <span class="kartu-kategori">{{ $a->kategori }}</span>
                            <span class="lencana-stok {{ $a->stok > 0 ? '' : 'habis' }}">
                                {{ $a->stok > 0 ? 'Stok: ' . $a->stok : 'Stok habis' }}
                            </span>
                        </div>

                        <h3>{{ $a->nama_alat }}</h3>

                        <p class="kartu-harga">
                            <strong>{{ \App\Support\Format::rupiah($a->harga_sewa_per_hari) }}</strong>
                            <span>/ hari</span>
                        </p>

                        @if ($a->spesifikasi)
                            <p class="spesifikasi">{{ $a->spesifikasi }}</p>
                        @endif
                    </div>

                    <div class="kartu-aksi">
                        @if ($a->bisaDipesan())
                            <a href="{{ route('pesanan.form', $a) }}" class="tombol tombol-kuning">Pesan</a>
                        @else
                            <span class="tombol tombol-kuning nonaktif" title="Alat sedang tidak tersedia">Pesan</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection

@extends('layouts.app')

@section('judul', 'Kelola Alat Berat')

@section('konten')
    <div class="kepala-halaman" style="display:flex;justify-content:space-between;align-items:center">
        <h1 class="judul-halaman">Kelola Alat Berat</h1>
        <a href="{{ route('admin.alat.create') }}" class="tombol tombol-kuning">+ Tambah Alat</a>
    </div>

    @if (session('sukses'))
        <div class="pesan pesan-sukses">{{ session('sukses') }}</div>
    @endif

    @if ($alat->isEmpty())
        <div class="panel kosong">
            <strong>Belum ada alat berat</strong>
            Tambah alat berat pertama kali melalui tombol di atas.
        </div>
    @else
        <div class="grid-alat">
            @foreach ($alat as $a)
                <article class="kartu-alat">
                    <div class="kartu-media">
                        @if ($a->gambar)
                            <img src="{{ asset('storage/' . $a->gambar) }}" alt="{{ $a->nama_alat }}" style="width:100%;height:100%;object-fit:cover">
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
                        <p class="kartu-harga"><strong>{{ \App\Support\Format::rupiah($a->harga_sewa_per_hari) }}</strong> <span>/ hari</span></p>
                        @if ($a->spesifikasi)
                            <p class="spesifikasi">{{ $a->spesifikasi }}</p>
                        @endif
                    </div>
                    <div class="kartu-aksi">
                        <a href="{{ route('admin.alat.edit', $a) }}" class="tombol tombol-kuning" style="padding:6px 12px;font-size:14px">Ubah</a>
                        <form action="{{ route('admin.alat.destroy', $a) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button class="tombol tombol-merah" style="padding:6px 12px;font-size:14px" onclick="return confirm('Yakin ingin menghapus alat ini?')">Hapus</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection

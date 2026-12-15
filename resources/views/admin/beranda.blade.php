@extends('layouts.app')

@section('judul', 'Dasbor Admin')

@section('konten')
    <div class="kepala-halaman">
        <h1 class="judul-halaman">Dasbor Admin</h1>
    </div>

    <div class="panel panel-isi" style="margin-bottom:20px">
        <h2>Selamat datang, {{ $admin->nama_lengkap }}</h2>
        <p class="sub">Akun admin Anda sudah terverifikasi dan siap digunakan.</p>

        <div class="daftar-info" style="margin-top:0">
            <div class="item">
                <small>Email kantor</small>
                <strong>{{ $admin->email }}</strong>
            </div>
            <div class="item">
                <small>ID perusahaan</small>
                <strong>{{ $admin->id_perusahaan }}</strong>
            </div>
            <div class="item">
                <small>Nomor WhatsApp</small>
                <strong>{{ $admin->no_whatsapp }}</strong>
            </div>
            <div class="item">
                <small>Status akun</small>
                <strong><span class="lencana lencana-lunas">{{ $admin->status_verifikasi }}</span></strong>
            </div>
        </div>
    </div>

    <div class="grid-ringkas kolom-3">
        <div class="kartu-ringkas">
            <small>Jenis alat berat</small>
            <strong>{{ $ringkasan['jenis'] }}</strong>
        </div>
        <div class="kartu-ringkas">
            <small>Total unit tersedia</small>
            <strong class="kuning">{{ $ringkasan['unit'] }}</strong>
        </div>
        <div class="kartu-ringkas">
            <small>Alat siap disewa</small>
            <strong>{{ $ringkasan['siap'] }}</strong>
        </div>
    </div>

    <h2 class="judul-bagian">Katalog alat berat</h2>

    @if ($alat->isEmpty())
        <div class="panel kosong">
            <strong>Belum ada alat berat</strong>
            Data alat berat yang ditambahkan akan tampil di sini.
        </div>
    @else
        <div class="tabel-alat">
            <div class="baris-alat kepala">
                <div>Alat berat</div>
                <div>Kategori</div>
                <div class="kol-harga">Harga / hari</div>
                <div class="kol-aksi">Stok</div>
            </div>

            @foreach ($alat as $a)
                <div class="baris-alat">
                    <div class="kol-alat">
                        <span class="thumb-alat">
                            <x-ikon nama="excavator" :ukuran="20"/>
                        </span>
                        <div>
                            <strong>{{ $a->nama_alat }}</strong>
                            <small>{{ $a->kategori }}</small>
                        </div>
                    </div>
                    <div class="kol-kategori">{{ $a->kategori }}</div>
                    <div class="kol-harga">{{ \App\Support\Format::rupiah($a->harga_sewa_per_hari) }}</div>
                    <div class="kol-aksi">
                        <span class="lencana {{ $a->stok > 0 ? 'lencana-lunas' : 'lencana-ditolak' }}">
                            {{ $a->stok }} unit
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <h2 class="judul-bagian">Tahap pengembangan</h2>

    <div class="panel panel-isi">
        <ol class="daftar-tahap">
            @foreach ($tahapan as $i => $t)
                <li class="{{ $t['status'] === 'Selesai' ? 'selesai' : '' }}">
                    <span class="tahap-nomor">{{ $i + 1 }}</span>
                    <div class="tahap-teks">
                        <strong>{{ $t['nama'] }}</strong>
                        <small>Tahap {{ $i + 1 }}</small>
                    </div>
                    <span class="lencana {{ $t['status'] === 'Selesai' ? 'lencana-lunas' : ($t['status'] === 'Berikutnya' ? 'lencana-menunggu' : 'lencana-netral') }}">
                        {{ $t['status'] }}
                    </span>
                </li>
            @endforeach
        </ol>
    </div>
@endsection

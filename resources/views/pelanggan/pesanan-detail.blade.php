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

        @if ($pesanan->status_pesanan === \App\Models\Pemesanan::DISETUJUI)
            @php
                $lencanaBayar = match ($pesanan->status_pembayaran) {
                    \App\Models\Pemesanan::BAYAR_LUNAS => 'lencana-selesai',
                    \App\Models\Pemesanan::BAYAR_GAGAL => 'lencana-ditolak',
                    default => 'lencana-menunggu',
                };
                $labelBayar = match ($pesanan->status_pembayaran) {
                    \App\Models\Pemesanan::BAYAR_BELUM => 'Belum dibayar',
                    \App\Models\Pemesanan::BAYAR_MENUNGGU => 'Menunggu verifikasi',
                    \App\Models\Pemesanan::BAYAR_LUNAS => 'Dibayar',
                    \App\Models\Pemesanan::BAYAR_GAGAL => 'Gagal',
                    default => $pesanan->status_pembayaran,
                };
            @endphp
            <section class="panel panel-isi">
                <h2>Pembayaran</h2>
                <p class="sub">Status pembayaran: <span class="lencana {{ $lencanaBayar }}">{{ $labelBayar }}</span></p>

                @if ($pesanan->status_pembayaran === \App\Models\Pemesanan::BAYAR_LUNAS)
                    <div class="info-kotak">
                        <x-ikon nama="check" :ukuran="18"/>
                        <span>Pembayaran sebesar {{ \App\Support\Format::rupiah($pesanan->total_harga) }} sudah diterima. Terima kasih.</span>
                    </div>
                @else
                    <p class="sub">
                        Bayar total {{ \App\Support\Format::rupiah($pesanan->total_harga) }} dengan kode QR Midtrans,
                        atau unggah bukti transfer manual.
                    </p>

                    @if ($pesanan->status_pembayaran === \App\Models\Pemesanan::BAYAR_MENUNGGU && $pesanan->bukti_pembayaran)
                        <div class="info-kotak">
                            <x-ikon nama="clock" :ukuran="18"/>
                            <span>Bukti pembayaran sedang menunggu verifikasi admin.</span>
                        </div>
                    @endif

                    <a href="{{ route('pembayaran.buat', $pesanan) }}" class="tombol tombol-kuning" style="display:inline-flex;justify-content:center;min-height:44px;margin-bottom:16px">
                        Bayar dengan QR Code
                    </a>

                    <form action="{{ route('pembayaran.bukti', $pesanan) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-grup">
                            <label>Atau unggah bukti transfer manual (foto)</label>
                            <input type="file" name="bukti" accept="image/*" class="kontrol" required>
                        </div>
                        <button type="submit" class="tombol">Kirim Bukti Pembayaran</button>
                    </form>
                @endif
            </section>
        @endif

        @if ($pesanan->status_pesanan === \App\Models\Pemesanan::SELESAI && !$pesanan->ulasan)
            <section class="panel panel-isi">
                <h2>Ulasan &amp; Rating</h2>
                <p class="sub">Berikan ulasan untuk pesanan ini.</p>
                <form action="{{ route('ulasan.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="pemesanan_id" value="{{ $pesanan->id }}">
                    <div class="form-grup">
                        <label>Rating (1-5 bintang)</label>
                        <select name="rating" class="kontrol" required>
                            <option value="5">5 bintang</option>
                            <option value="4">4 bintang</option>
                            <option value="3">3 bintang</option>
                            <option value="2">2 bintang</option>
                            <option value="1">1 bintang</option>
                        </select>
                    </div>
                    <div class="form-grup">
                        <label>Ulasan</label>
                        <textarea name="ulasan" class="kontrol" rows="3" placeholder="Tulis pengalaman Anda..."></textarea>
                    </div>
                    <button type="submit" class="tombol tombol-kuning">Kirim Ulasan</button>
                </form>
            </section>
        @endif

    </div>
@endsection

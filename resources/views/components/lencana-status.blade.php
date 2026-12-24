@props(['status'])

@php
    $peta = [
        'Menunggu ACC' => ['kelas' => 'lencana-menunggu', 'ikon' => 'clock'],
        'Disetujui' => ['kelas' => 'lencana-disetujui', 'ikon' => 'check'],
        'Ditolak' => ['kelas' => 'lencana-ditolak', 'ikon' => 'x'],
        'Selesai' => ['kelas' => 'lencana-selesai', 'ikon' => 'check'],
        'Menunggu Verifikasi' => ['kelas' => 'lencana-menunggu', 'ikon' => 'clock'],
        'Lunas' => ['kelas' => 'lencana-lunas', 'ikon' => 'check'],
    ];
    $gaya = $peta[$status] ?? ['kelas' => 'lencana-netral', 'ikon' => 'clock'];
@endphp
<span {{ $attributes->merge(['class' => 'lencana ' . $gaya['kelas']]) }}>
    <x-ikon :nama="$gaya['ikon']" :ukuran="13"/>{{ $status }}
</span>

<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Carbon as IlluminateCarbon;

class Format
{
    private const BULAN = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
        7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    public static function rupiah(int|float|null $angka): string
    {
        return 'Rp ' . number_format((float) ($angka ?? 0), 0, ',', '.');
    }

    public static function tanggal(Carbon|IlluminateCarbon|string|null $tanggal): string
    {
        if (!$tanggal) {
            return '-';
        }
        $d = $tanggal instanceof Carbon || $tanggal instanceof IlluminateCarbon
            ? $tanggal
            : Carbon::parse($tanggal);

        return $d->day . ' ' . self::BULAN[(int) $d->month] . ' ' . $d->year;
    }

    public static function tanggalAtauHariIni(Carbon|IlluminateCarbon|string|null $tanggal): string
    {
        if (!$tanggal) {
            return '-';
        }
        $d = $tanggal instanceof Carbon || $tanggal instanceof IlluminateCarbon
            ? $tanggal
            : Carbon::parse($tanggal);

        return $d->isToday() ? 'Hari ini' : self::tanggal($d);
    }
}

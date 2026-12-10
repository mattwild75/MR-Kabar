<?php

namespace App\Support;

/**
 * Memecah satu sel kolom nama OPD menjadi nama-nama yang disebutnya.
 *
 * Sebagian kolom memuat SATU nama, sebagian lagi DAFTAR: beberapa baris,
 * kadang berawalan "> " (pemilih kotak centang), kadang satu nama per baris
 * indikator. Pemeriksaan rujukan pertama sempat membaca seluruh daftar
 * sebagai satu nama lalu melaporkan 250 baris "yatim" yang sebenarnya utuh.
 * Penanda kosong lama ("Tidak Ada Data", "-") dibuang. Nama yang berulang
 * dalam satu sel hanya dihitung sekali.
 */
class SebutanOpd
{
    public const PENANDA_KOSONG = 'tidak ada data';

    /** @return list<string> */
    public static function pecah(?string $sel): array
    {
        $bersih = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) $sel) ?: [] as $satu) {
            $satu = trim(preg_replace('/^\s*>\s*/', '', $satu) ?? '');
            if ($satu === '' || $satu === '-' || mb_strtolower($satu) === self::PENANDA_KOSONG) {
                continue;
            }
            if (! in_array($satu, $bersih, true)) {
                $bersih[] = $satu;
            }
        }

        return $bersih;
    }
}

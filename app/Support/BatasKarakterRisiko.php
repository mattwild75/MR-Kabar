<?php

namespace App\Support;

use Closure;

/**
 * Batas panjang isian teks bebas yang kolomnya varchar di tabel risiko
 * tbl_irs_pemda, tbl_irs_pd, dan tbl_iro_pd.
 *
 * Kolom lain di formulir IRS/IRO bertipe text, atau varchar yang nilainya
 * sudah dibatasi pilihan (C / UC, TRIWULAN, tahun) atau diisi sistem
 * (TINGKAT RISIKO, NOMOR URUT RISIKO). Pemilik memutuskan 10 Desember 2026:
 * kolom tetap varchar(255), pengisi diberi peringatan saat ketikannya
 * mencapai batas. Angka di sini dikirim ke formulir (prop batasKarakter) dan
 * dipakai validasi, sehingga peringatan di layar dan penolakan di server
 * memakai batas yang sama. BatasKarakterIrsIroTest mencocokkannya dengan
 * skema basis data.
 */
final class BatasKarakterRisiko
{
    /** @var array<string, int> */
    public const KOLOM = [
        'KATEGORI PROYEKSI RTP' => 255,
        'KATEGORI EXISTING CONTROL AKTUAL' => 255,
    ];

    /**
     * Aturan validasi kolom: boleh kosong, string, dan tidak melebihi batas.
     * Pesannya menyebut panjang isian supaya pengisi tahu berapa yang harus
     * diringkas. Panjang dihitung per karakter (mb_strlen), sama dengan cara
     * MySQL menghitung varchar utf8mb4.
     *
     * @return list<string|Closure>
     */
    public static function aturan(string $kolom): array
    {
        $batas = self::KOLOM[$kolom];

        return ['nullable', 'string', function (string $atribut, mixed $nilai, Closure $gagal) use ($batas): void {
            if (! is_string($nilai)) {
                return;
            }
            $panjang = mb_strlen($nilai);
            if ($panjang > $batas) {
                $gagal('Isian terlalu panjang: paling banyak '.$batas.' karakter, isian ini '.$panjang
                    .' karakter. Ringkas lalu simpan lagi; isian lain tetap utuh.');
            }
        }];
    }
}

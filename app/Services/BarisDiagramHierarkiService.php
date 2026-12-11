<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Baris tabel gabungan yang menjadi bahan diagram hierarki (KRS IRS Pemda,
 * KRS IRS PD, KRO IRO PD), menurut tahun yang dipilih di laman visualisasi.
 *
 * Dulu pemilih tahun menyaring SELURUH baris menurut tahun risiko, sehingga
 * node KRS/KRO yang belum terikat risiko pada tahun itu ikut hilang — diagram
 * 2026 hanya memuat tiga Misi. Sejak 11 Desember 2026 (permintaan pemilik)
 * kerangkanya tetap utuh dan hanya node RISIKO yang disaring per tahun, supaya
 * terlihat KRS/KRO mana yang belum terikat risiko dan OPD penanggung jawab
 * mana menurun dari Misi yang mana.
 *
 * KRS Pemda dan KRS PD berlaku lima tahunan, jadi seluruh kerangkanya tampil
 * untuk tahun mana pun. KRO disusun tahunan mengikuti Renja: hanya KRO tahun
 * itu (dan yang tahunnya kosong) yang tampil, supaya Kegiatan Renja tahun lain
 * tidak tercampur.
 */
class BarisDiagramHierarkiService
{
    /**
     * @param  string|null  $kolomTahunKerangka  kolom tahun milik kerangka
     *                                           (hanya KRO), null bila kerangka berlaku lintas tahun
     * @return Collection<int, \stdClass>
     */
    public function baris(string $tabel, mixed $tahun, ?string $kolomTahunKerangka = null): Collection
    {
        $query = DB::table($tabel);
        $tahun = trim((string) $tahun);
        if ($tahun === '') {
            return $query->get();
        }

        if ($kolomTahunKerangka !== null) {
            $query->where(fn ($q) => $q->whereNull($kolomTahunKerangka)
                ->orWhere($kolomTahunKerangka, '')
                ->orWhere($kolomTahunKerangka, $tahun));
        }

        // Risiko tahun lain dilepas dari barisnya: pembangun diagram hanya
        // membuat node risiko bila URAIAN_RISIKO terisi, sedangkan node
        // kerangka di atasnya tetap terbentuk.
        return $query->get()->map(function ($baris) use ($tahun) {
            if (trim((string) $baris->TAHUN_DINILAI_RISIKO) !== $tahun) {
                $baris->URAIAN_RISIKO = null;
            }

            return $baris;
        });
    }
}

<?php

namespace App\Services;

use App\Models\CeeJawaban;
use App\Models\CeeKelemahanDokumen;
use App\Models\CeeUnsur;

/**
 * Aturan simpulan CEE (Lampiran 5 Perdep PPKD 4/2019), satu rumah untuk
 * Form Input (CeeFormController), Form Cetak (CetakCeeController), dan seeder
 * contoh — temuan audit R-16. Sebelumnya aturan yang sama ditulis ulang di
 * tiap tempat itu.
 *
 *  - Form 1a: simpulan satu pertanyaan "Memadai" bila modus jawabannya 3 atau
 *    4, "Kurang Memadai" bila 1 atau 2. Modus seri diambil yang tertinggi.
 *  - Simpulan survei persepsi satu sub unsur "Memadai" hanya bila SEMUA
 *    pertanyaan yang sudah dijawab memadai; tanpa jawaban, belum ada simpulan.
 *  - Hasil reviu dokumen (1b) satu sub unsur "Kurang Memadai" bila ada
 *    kelemahan yang diklasifikasikan ke sub unsur itu.
 *  - Form 1c kolom (g): bila kedua sumber itu bertentangan, simpulannya
 *    ditarik lewat pendalaman atau professional judgement dan Penjelasan
 *    wajib tertulis. Tanpa survei, tidak ada yang dipertentangkan.
 */
class CeeSimpulanService
{
    public const MEMADAI = 'Memadai';

    public const KURANG_MEMADAI = 'Kurang Memadai';

    /** Nilai yang paling sering muncul; bila seri, yang tertinggi (paling ke arah "Setuju"). */
    public function modus(array $nilai): ?int
    {
        if (empty($nilai)) {
            return null;
        }
        $counts = array_count_values($nilai);
        arsort($counts);
        $maxCount = reset($counts);
        $candidates = array_keys(array_filter($counts, fn ($c) => $c === $maxCount));

        return max($candidates);
    }

    /** Simpulan satu pertanyaan 1a dari modusnya. */
    public function simpulanPertanyaan(?int $modus): ?string
    {
        return $modus !== null ? ($modus >= 3 ? self::MEMADAI : self::KURANG_MEMADAI) : null;
    }

    /**
     * Simpulan survei persepsi satu sub unsur dari simpulan pertanyaannya
     * (null = pertanyaan belum dijawab, diabaikan).
     *
     * @param  iterable<?string>  $simpulanPertanyaan
     */
    public function simpulanSurvei(iterable $simpulanPertanyaan): ?string
    {
        $list = collect($simpulanPertanyaan)->filter();

        return $list->isEmpty()
            ? null
            : ($list->contains(self::KURANG_MEMADAI) ? self::KURANG_MEMADAI : self::MEMADAI);
    }

    /** Hasil reviu dokumen satu sub unsur dari jumlah kelemahannya di 1b. */
    public function hasilDokumen(int $jumlahKelemahan): string
    {
        return $jumlahKelemahan === 0 ? self::MEMADAI : self::KURANG_MEMADAI;
    }

    /** Apakah survei persepsi dan reviu dokumen satu sub unsur bertentangan. */
    public function bertentangan(?string $simpulanSurvei, int $jumlahKelemahan): bool
    {
        if ($simpulanSurvei === null) {
            return false;
        }

        return $simpulanSurvei !== $this->hasilDokumen($jumlahKelemahan);
    }

    /**
     * Rekap 1a satu OPD dan tahun: per pertanyaan daftar responden, modus,
     * dan simpulannya.
     *
     * @return array{per_pertanyaan: array<int, array{responden: mixed, modus: ?int, simpulan: ?string}>}
     */
    public function rekap1a(int $opdId, int $tahun): array
    {
        $jawaban = CeeJawaban::where('opd_id', $opdId)
            ->where('tahun_penilaian', $tahun)
            ->get()
            ->groupBy('cee_pertanyaan_id');

        $perPertanyaan = [];
        foreach ($jawaban as $pertanyaanId => $rows) {
            $modus = $this->modus($rows->pluck('nilai')->all());
            $perPertanyaan[$pertanyaanId] = [
                'responden' => $rows->map(fn ($r) => [
                    'nama' => $r->responden_nama,
                    'jabatan' => $r->responden_jabatan,
                    'nilai' => $r->nilai,
                ])->values(),
                'modus' => $modus,
                'simpulan' => $this->simpulanPertanyaan($modus),
            ];
        }

        return ['per_pertanyaan' => $perPertanyaan];
    }

    /**
     * Peta cee_unsur_id => apakah kedua sumbernya bertentangan, untuk satu
     * OPD dan tahun. Dihitung dari data terkini — dipakai store1c() untuk
     * mewajibkan Penjelasan, jadi tidak boleh bergantung pada kiriman peramban.
     *
     * @return array<int, bool>
     */
    public function petaBertentangan(int $opdId, int $tahun): array
    {
        $rekap1a = $this->rekap1a($opdId, $tahun)['per_pertanyaan'];
        $kelemahan1b = CeeKelemahanDokumen::where('opd_id', $opdId)
            ->where('tahun_penilaian', $tahun)
            ->get();

        return CeeUnsur::with('pertanyaan')->get()
            ->mapWithKeys(function ($unsur) use ($rekap1a, $kelemahan1b) {
                $survei = $this->simpulanSurvei(
                    $unsur->pertanyaan->map(fn ($p) => $rekap1a[$p->id]['simpulan'] ?? null)
                );

                return [$unsur->id => $this->bertentangan(
                    $survei,
                    $kelemahan1b->where('cee_unsur_id', $unsur->id)->count()
                )];
            })
            ->all();
    }
}

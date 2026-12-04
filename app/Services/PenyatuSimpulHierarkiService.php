<?php

namespace App\Services;

use App\Console\Commands\PeriksaHierarki;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Menyatukan simpul hierarki KRS PD/KRO PD yang pecah karena tulisannya berbeda
 * di sebagian baris, yaitu yang dilaporkan `hierarki:periksa`: awalan penomoran
 * ("1.1 ...", "Program 1: ..."), beda kapital, atau beda spasi.
 *
 * Simpul dibandingkan seperti pemeriksa: per OPD pemilik, per induk, dengan
 * PeriksaHierarki::kunci(), lintas tahun. Tulisan yang dipakai:
 *   - Sasaran Renstra (KRO): yang sama persis dengan Sasaran Strategis PD milik
 *     OPD itu di KRS, agar III_a tetap tersambung ke II_a;
 *   - selainnya: tulisan tanpa awalan penomoran; bila masih lebih dari satu,
 *     yang dipakai paling banyak baris (nomenklatur APBK hasil seeding).
 * Risiko yang merujuk teks lama ikut diganti (IRS lewat Sasaran, IRO lewat
 * Kegiatan, pada OPD yang sama) supaya tautannya tidak putus.
 *
 * Aturan ini ditetapkan migrasi 2026_11_28_000004 dan dipakai ulang oleh
 * penyelarasan RPJMD V13. Layanan ini tidak membangun ulang tabel gabungan dan
 * tidak menulis log aktivitas; keduanya tugas pemanggil.
 */
class PenyatuSimpulHierarkiService
{
    /** @var array<string, int> */
    private array $hitung = [];

    /**
     * @param  list<array{0: string, 1: string, 2: string|null}>  $simpul  [tabel, kolom, kolom induk], diproses berurutan
     * @return array<string, int> jumlah baris yang tulisannya diganti, per "tabel.kolom"
     */
    public function satukan(array $simpul): array
    {
        $this->hitung = [];

        DB::transaction(function () use ($simpul) {
            foreach ($simpul as [$tabel, $kolom, $induk]) {
                $kelompok = $this->baris($tabel, $kolom, $induk)
                    ->groupBy(fn ($r) => $r->opd.'|'.PeriksaHierarki::kunci((string) $r->induk).'|'.PeriksaHierarki::kunci((string) $r->teks))
                    ->filter(fn ($g) => $g->pluck('teks')->map(fn ($t) => trim($t))->unique()->count() > 1);

                foreach ($kelompok as $g) {
                    $varian = $g->groupBy(fn ($r) => trim($r->teks))->map(fn (Collection $sama) => $sama->count());
                    $opd = (int) $g->first()->opd;

                    $pilih = null;
                    if ($tabel === 'tbl_kro_pd' && $kolom === 'SASARAN RENSTRA') {
                        $pilih = collect($this->sasaranKrs($opd))->first(fn ($s) => $varian->has($s));
                    }
                    if ($pilih === null) {
                        $calon = $varian->filter(fn ($n, $t) => ! $this->berawalanNomor((string) $t));
                        $calon = $calon->isEmpty() ? $varian : $calon;
                        $pilih = (string) $calon->sortKeys()->sortDesc()->keys()->first();
                    }

                    foreach ($g as $r) {
                        $lama = trim($r->teks);
                        if ($lama === $pilih) {
                            continue;
                        }
                        DB::table($tabel)->where('id', $r->id)->update([$kolom => $pilih, 'updated_at' => now()]);
                        $this->hitung["{$tabel}.{$kolom}"] = ($this->hitung["{$tabel}.{$kolom}"] ?? 0) + 1;
                        $this->ikutkanRisiko($tabel, $kolom, $opd, $r->teks, $pilih);
                    }
                }
            }
        });

        return $this->hitung;
    }

    private function berawalanNomor(string $teks): bool
    {
        return (bool) preg_match('/^\s*((visi|misi|tujuan|sasaran|program|kegiatan)\s*\d*\s*[:.]|\d+(\.\d+)*\s*[:.)]?\s)/iu', $teks);
    }

    /**
     * Baris hidup yang kolomnya terisi: id, teks, induk (teks kolom induk, atau '' bila tanpa induk),
     * dan opd (opd_id akun pemilik, 0 bila tidak ada).
     *
     * @return Collection<int, \stdClass>
     */
    private function baris(string $tabel, string $kolom, ?string $induk): Collection
    {
        return DB::table("{$tabel} as t")
            ->leftJoin('users as u', 'u.id', '=', 't.user_id')
            ->whereNull('t.deleted_at')
            ->whereNotNull("t.{$kolom}")
            ->where("t.{$kolom}", '<>', '')
            ->select(['t.id', "t.{$kolom} as teks", DB::raw($induk ? "t.`{$induk}` as induk" : "'' as induk"), DB::raw('COALESCE(u.opd_id, 0) as opd')])
            ->get();
    }

    /** @return list<string> Sasaran Strategis PD milik satu OPD di KRS PD */
    private function sasaranKrs(int $opd): array
    {
        return DB::table('tbl_krs_pd as t')->join('users as u', 'u.id', '=', 't.user_id')
            ->where('u.opd_id', $opd)->whereNull('t.deleted_at')
            ->pluck('t.SASARAN STRATEGIS PD')->map(fn ($s) => trim((string) $s))->filter()->unique()->values()->all();
    }

    /** Teks rujukan di risiko dan di KRO ikut diganti, hanya pada OPD yang sama. */
    private function ikutkanRisiko(string $tabel, string $kolom, int $opd, string $lama, string $baru): void
    {
        $rujukan = match ("{$tabel}.{$kolom}") {
            'tbl_krs_pd.SASARAN STRATEGIS PD' => [['tbl_irs_pd', 'SASARAN RENSTRA'], ['tbl_kro_pd', 'SASARAN RENSTRA']],
            'tbl_kro_pd.KEGIATAN PD' => [['tbl_iro_pd', 'KEGIATAN PD']],
            default => [],
        };
        if ($opd === 0) {
            return;
        }
        $pemilik = DB::table('users')->where('opd_id', $opd)->pluck('id');
        foreach ($rujukan as [$t, $k]) {
            $n = DB::table($t)->whereIn('user_id', $pemilik)->where($k, $lama)->update([$k => $baru, 'updated_at' => now()]);
            if ($n > 0) {
                $this->hitung["{$t}.{$k}"] = ($this->hitung["{$t}.{$k}"] ?? 0) + $n;
            }
        }
    }
}

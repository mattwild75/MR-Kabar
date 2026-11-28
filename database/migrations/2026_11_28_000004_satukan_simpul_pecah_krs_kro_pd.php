<?php

use App\Console\Commands\PeriksaHierarki;
use App\Services\KroIroPdSyncService;
use App\Services\KrsIrsPdSyncService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Menyatukan simpul hierarki yang pecah di KRS PD dan KRO PD (dilaporkan
 * `hierarki:periksa`) sesudah seeding konteks Renstra/P-Renja 28 November
 * 2026: baris lama isian PIC berpenomoran ("1.1 ...", "Program 1: ...") atau
 * beda kapital/spasi berdampingan dengan baris hasil seeding.
 *
 * Simpul dibandingkan seperti pemeriksa: per OPD pemilik, per induk, dengan
 * PeriksaHierarki::kunci(). Tulisan yang dipakai:
 *   - Sasaran Renstra (KRO): yang sama persis dengan Sasaran Strategis PD
 *     milik OPD itu di KRS, agar III_a tetap tersambung ke II_a;
 *   - selainnya: tulisan tanpa awalan penomoran; bila masih lebih dari satu,
 *     yang dipakai paling banyak baris (nomenklatur APBK hasil seeding).
 * Risiko yang merujuk teks lama ikut diganti (IRS lewat Sasaran, IRO lewat
 * Kegiatan, pada OPD yang sama) supaya tautannya tidak putus.
 */
return new class extends Migration
{
    private const SIMPUL = [
        ['tbl_krs_pd', 'SASARAN STRATEGIS PD', 'TUJUAN STRATEGIS PD'],
        ['tbl_krs_pd', 'PROGRAM PD', 'SASARAN STRATEGIS PD'],
        ['tbl_krs_pd', 'KEGIATAN PD', 'PROGRAM PD'],
        ['tbl_kro_pd', 'SASARAN RENSTRA', null],
        ['tbl_kro_pd', 'KEGIATAN PD', 'PROGRAM PD'],
    ];

    private array $hitung = [];

    private function berawalanNomor(string $teks): bool
    {
        return (bool) preg_match('/^\s*((visi|misi|tujuan|sasaran|program|kegiatan)\s*\d*\s*[:.]|\d+(\.\d+)*\s*[:.)]?\s)/iu', $teks);
    }

    /** @return Collection<int, object{id:int, teks:string, induk:string, opd:int}> */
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

    private function sasaranKrs(int $opd): array
    {
        return DB::table('tbl_krs_pd as t')->join('users as u', 'u.id', '=', 't.user_id')
            ->where('u.opd_id', $opd)->whereNull('t.deleted_at')
            ->pluck('t.SASARAN STRATEGIS PD')->map(fn ($s) => trim((string) $s))->filter()->unique()->values()->all();
    }

    public function up(): void
    {
        DB::transaction(function () {
            foreach (self::SIMPUL as [$tabel, $kolom, $induk]) {
                $kelompok = $this->baris($tabel, $kolom, $induk)
                    ->groupBy(fn ($r) => $r->opd.'|'.PeriksaHierarki::kunci((string) $r->induk).'|'.PeriksaHierarki::kunci((string) $r->teks))
                    ->filter(fn ($g) => $g->pluck('teks')->map(fn ($t) => trim($t))->unique()->count() > 1);

                foreach ($kelompok as $g) {
                    $varian = $g->groupBy(fn ($r) => trim($r->teks))->map->count();
                    $opd = (int) $g->first()->opd;

                    $pilih = null;
                    if ($tabel === 'tbl_kro_pd' && $kolom === 'SASARAN RENSTRA') {
                        $pilih = collect($this->sasaranKrs($opd))->first(fn ($s) => $varian->has($s));
                    }
                    if ($pilih === null) {
                        $calon = $varian->filter(fn ($n, $t) => ! $this->berawalanNomor($t));
                        $calon = $calon->isEmpty() ? $varian : $calon;
                        $pilih = $calon->sortKeys()->sortDesc()->keys()->first();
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

        activity('global')->withProperties($this->hitung)
            ->log('Simpul hierarki pecah KRS PD dan KRO PD disatukan (sesudah seeding Renstra/P-Renja 2026)');

        app(KrsIrsPdSyncService::class)->syncNow();
        app(KroIroPdSyncService::class)->syncNow();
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

    public function down(): void
    {
        // Sengaja tidak dibalik: teks lama tercatat di cadangan harian.
    }
};

<?php

use App\Services\KroIroPdSyncService;
use App\Services\KrsIrsPdSyncService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Program Non-Prioritas di KRS PD (periode 2025-2029) dan KRO PD (tahun 2026)
 * mengikuti klasifikasi I_a KRS Pemda — keputusan pemilik 28 November 2026.
 *
 * Program yang di tbl_krs_pemda hanya muncul tanpa Sasaran RPJMD (non-
 * prioritas) dilepas dari sasarannya: di KRS PD kolom Sasaran RPJMD, Tujuan,
 * dan Sasaran PD beserta indikatornya dikosongkan; di KRO PD kolom Sasaran
 * Renstra dikosongkan. Halaman lalu menampilkannya di kelompok "Program
 * Non-Prioritas". Program yang tidak ada di daftar Pemda tidak diubah.
 *
 * Sasaran PD yang SEMUA programnya non-prioritas akan hilang dari pohon II_a
 * beserta indikator Renstra-nya. Untuk itu ditambahkan satu baris penanda per
 * Sasaran tersebut: Tujuan dan Sasaran beserta indikatornya, tanpa Program.
 *
 * KRO PD 2025 (penilaian tahun lalu) sengaja tidak disentuh.
 */
return new class extends Migration
{
    private const KOLOM_SASARAN = [
        'SASARAN RPJMD',
        'TUJUAN STRATEGIS PD', 'IK TUJUAN STRATEGIS PD', 'BASELINE IK TUJUAN STRATEGIS PD', 'TARGET IK TUJUAN STRATEGIS PD', 'SATUAN IK TUJUAN STRATEGIS PD',
        'SASARAN STRATEGIS PD', 'IK SASARAN STRATEGIS PD', 'BASELINE IK SASARAN STRATEGIS PD', 'TARGET IK SASARAN STRATEGIS PD', 'SATUAN IK SASARAN STRATEGIS PD',
    ];

    private function kunci(?string $teks): string
    {
        $teks = preg_replace('/^(?:[A-Za-z]+\s+){1,3}\d+(?:\.\d+)*\s*:\s*/s', '', trim((string) $teks)) ?? '';

        return mb_strtolower(trim(preg_replace('/\s+/u', ' ', $teks) ?? ''));
    }

    private function kosong(?string $teks): bool
    {
        return in_array(trim((string) $teks), ['', '-', 'Tidak Ada Data'], true);
    }

    public function up(): void
    {
        $prioritas = [];
        $nonPrioritas = [];
        foreach (DB::table('tbl_krs_pemda')->whereNull('deleted_at')->get(['SASARAN RPJMD', 'PROGRAM PRIORITAS']) as $r) {
            $k = $this->kunci($r->{'PROGRAM PRIORITAS'});
            if ($k === '') {
                continue;
            }
            if ($this->kosong($r->{'SASARAN RPJMD'})) {
                $nonPrioritas[$k] = true;
            } else {
                $prioritas[$k] = true;
            }
        }
        // Program yang di Pemda prioritas di satu sasaran tetap dianggap prioritas.
        $nonPrioritas = array_diff_key($nonPrioritas, $prioritas);
        if ($nonPrioritas === []) {
            return;
        }

        $hitung = ['krs_non_prioritas' => 0, 'krs_penanda_sasaran' => 0, 'kro_non_prioritas' => 0];

        DB::transaction(function () use ($nonPrioritas, &$hitung) {
            // ── KRS PD 2025-2029 ──
            $baris = DB::table('tbl_krs_pd')->whereNull('deleted_at')
                ->where('PERIODE PENILAIAN', '2025-2029')->orderBy('id')->get();

            $kelompok = [];
            foreach ($baris as $r) {
                if ($this->kosong($r->{'SASARAN RPJMD'})) {
                    continue;
                }
                $kelompok[$r->user_id.'|'.$this->kunci($r->{'TUJUAN STRATEGIS PD'}).'|'.$this->kunci($r->{'SASARAN STRATEGIS PD'})][] = $r;
            }

            $sekarang = now();
            foreach ($kelompok as $isi) {
                $np = array_filter($isi, fn ($r) => isset($nonPrioritas[$this->kunci($r->{'PROGRAM PD'})]));
                if ($np === []) {
                    continue;
                }
                if (count($np) === count($isi)) {
                    $contoh = $isi[0];
                    $penanda = [
                        'user_id' => $contoh->user_id,
                        'PERIODE PENILAIAN' => $contoh->{'PERIODE PENILAIAN'},
                        'OPD PENANGGUNG JAWAB KEGIATAN' => $contoh->{'OPD PENANGGUNG JAWAB KEGIATAN'},
                        'created_at' => $sekarang,
                        'updated_at' => $sekarang,
                    ];
                    foreach (self::KOLOM_SASARAN as $kolom) {
                        $penanda[$kolom] = $contoh->{$kolom};
                    }
                    DB::table('tbl_krs_pd')->insert($penanda);
                    $hitung['krs_penanda_sasaran']++;
                }
                DB::table('tbl_krs_pd')->whereIn('id', array_map(fn ($r) => $r->id, $np))
                    ->update(array_fill_keys(self::KOLOM_SASARAN, null) + ['updated_at' => $sekarang]);
                $hitung['krs_non_prioritas'] += count($np);
            }

            // ── KRO PD 2026 ──
            $idKro = DB::table('tbl_kro_pd')->whereNull('deleted_at')->where('TAHUN PENILAIAN', '2026')
                ->get(['id', 'PROGRAM PD', 'SASARAN RENSTRA'])
                ->filter(fn ($r) => ! $this->kosong($r->{'SASARAN RENSTRA'}) && isset($nonPrioritas[$this->kunci($r->{'PROGRAM PD'})]))
                ->pluck('id')->all();
            foreach (array_chunk($idKro, 500) as $potong) {
                DB::table('tbl_kro_pd')->whereIn('id', $potong)->update(['SASARAN RENSTRA' => null, 'updated_at' => $sekarang]);
            }
            $hitung['kro_non_prioritas'] = count($idKro);
        });

        activity('global')->withProperties($hitung)
            ->log('Program Non-Prioritas KRS PD 2025-2029 dan KRO PD 2026 disamakan dengan I_a KRS Pemda');

        app(KrsIrsPdSyncService::class)->syncNow();
        app(KroIroPdSyncService::class)->syncNow();
    }

    public function down(): void
    {
        // Sengaja tidak dibalik: sasaran asal tiap baris tercatat di cadangan
        // harian sebelum migrasi ini, bukan di sini.
    }
};

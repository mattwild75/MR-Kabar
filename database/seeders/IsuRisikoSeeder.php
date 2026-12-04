<?php

namespace Database\Seeders;

use App\Models\Opd;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data awal "Isu, Masalah & Kejadian" dari database/seeders/data/isu_risiko.php
 * (disusun scripts/isu_risiko/susun_isu.py dari kajian MR Kabar Perfectioning):
 * isu daftar panjang RPJMD untuk I_a, permasalahan Renstra dan kejadian yang
 * diberitakan untuk II_a, isu operasional P-Renja 2026 untuk III_a.
 *
 * Hanya menambah dan aman diulang: butir dikenali dari tingkat + OPD + sumber +
 * uraian, termasuk yang sudah dihapus ke Data Terhapus (tidak dihidupkan lagi).
 * Butir untuk OPD yang belum terdaftar di tabel opd dilewati.
 */
class IsuRisikoSeeder extends Seeder
{
    public function run(): void
    {
        $data = require database_path('seeders/data/isu_risiko.php');
        $opd = Opd::pluck('id', 'nama')->mapWithKeys(fn ($id, $nama) => [mb_strtoupper(trim($nama)) => $id])->all();

        $kunci = fn ($tingkat, $opdId, $sumber, $uraian) => $tingkat.'|'.($opdId ?? '-').'|'.$sumber.'|'.md5(mb_strtolower(trim($uraian)));
        $ada = [];
        foreach (DB::table('isu_risiko')->get(['tingkat', 'opd_id', 'sumber', 'uraian']) as $r) {
            $ada[$kunci($r->tingkat, $r->opd_id, $r->sumber, $r->uraian)] = true;
        }

        $sekarang = now();
        $baru = [];
        $lewat = 0;
        foreach ($data as $b) {
            $opdId = null;
            if (! empty($b['opd'])) {
                $opdId = $opd[mb_strtoupper($b['opd'])] ?? null;
                if ($opdId === null) {
                    $lewat++;

                    continue;
                }
            }
            $k = $kunci($b['tingkat'], $opdId, $b['sumber'], $b['uraian']);
            if (isset($ada[$k])) {
                continue;
            }
            $ada[$k] = true;
            $baru[] = [
                'tingkat' => $b['tingkat'], 'opd_id' => $opdId, 'periode' => $b['periode'] ?? null, 'tahun' => $b['tahun'] ?? null,
                'jenis' => $b['jenis'], 'sumber' => $b['sumber'], 'uraian' => $b['uraian'], 'rujukan' => $b['rujukan'] ?? null,
                'keterangan' => $b['keterangan'] ?? null, 'tautan' => $b['tautan'] ?? null, 'tanggal' => $b['tanggal'] ?? null,
                'sudah_jadi_risiko' => false, 'created_at' => $sekarang, 'updated_at' => $sekarang,
            ];
        }
        DB::transaction(function () use ($baru) {
            foreach (array_chunk($baru, 200) as $potong) {
                DB::table('isu_risiko')->insert($potong);
            }
        });
        $this->command?->info(sprintf('Isu risiko: +%d butir, %d dilewati (OPD belum terdaftar).', count($baru), $lewat));
    }
}

<?php

use App\Services\KroIroPdSyncService;
use App\Services\KrsIrsPdSyncService;
use App\Services\PenyatuSimpulHierarkiService;
use Illuminate\Database\Migrations\Migration;

/**
 * Menyatukan simpul hierarki yang pecah di KRS PD dan KRO PD (dilaporkan
 * `hierarki:periksa`) sesudah seeding konteks Renstra/P-Renja 28 November
 * 2026: baris lama isian PIC berpenomoran ("1.1 ...", "Program 1: ...") atau
 * beda kapital/spasi berdampingan dengan baris hasil seeding.
 *
 * Aturan pemilihan tulisannya ada di PenyatuSimpulHierarkiService (dipindah
 * dari berkas ini pada 4 Desember 2026 tanpa mengubah perilakunya, karena
 * penyelarasan RPJMD V13 memakai aturan yang sama).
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

    public function up(): void
    {
        $hitung = app(PenyatuSimpulHierarkiService::class)->satukan(self::SIMPUL);

        activity('global')->withProperties($hitung)
            ->log('Simpul hierarki pecah KRS PD dan KRO PD disatukan (sesudah seeding Renstra/P-Renja 2026)');

        app(KrsIrsPdSyncService::class)->syncNow();
        app(KroIroPdSyncService::class)->syncNow();
    }

    public function down(): void
    {
        // Sengaja tidak dibalik: teks lama tercatat di cadangan harian.
    }
};

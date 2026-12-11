<?php

namespace Tests\Feature;

use App\Services\BarisDiagramHierarkiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Diagram hierarki per tahun dulu menyaring SELURUH baris tabel gabungan
 * menurut tahun risiko, sehingga node KRS/KRO yang belum terikat risiko pada
 * tahun itu ikut hilang (diagram 2026 hanya memuat tiga Misi). Sejak
 * 11 Desember 2026 kerangkanya tetap utuh dan hanya node risiko yang
 * disaring; kerangka KRO mengikuti tahun Renja-nya.
 */
class KerangkaDiagramHierarkiPerTahunTest extends TestCase
{
    use RefreshDatabase;

    private function layanan(): BarisDiagramHierarkiService
    {
        return app(BarisDiagramHierarkiService::class);
    }

    public function test_kerangka_krs_tetap_utuh_dan_risiko_tahun_lain_dilepas(): void
    {
        DB::table('tbl_krs_irs_pemda')->insert([
            ['VISI' => 'Visi', 'MISI' => 'Misi 1', 'URAIAN_RISIKO' => 'Risiko 2025', 'TAHUN_DINILAI_RISIKO' => 2025],
            ['VISI' => 'Visi', 'MISI' => 'Misi 2', 'URAIAN_RISIKO' => null, 'TAHUN_DINILAI_RISIKO' => null],
            ['VISI' => 'Visi', 'MISI' => 'Misi 3', 'URAIAN_RISIKO' => 'Risiko 2026', 'TAHUN_DINILAI_RISIKO' => 2026],
        ]);

        $baris = $this->layanan()->baris('tbl_krs_irs_pemda', '2026');

        $this->assertSame(['Misi 1', 'Misi 2', 'Misi 3'], $baris->pluck('MISI')->sort()->values()->all());
        $this->assertSame(['Risiko 2026'], $baris->pluck('URAIAN_RISIKO')->filter()->values()->all());
    }

    public function test_tanpa_tahun_semua_risiko_tetap_ada(): void
    {
        DB::table('tbl_krs_irs_pd')->insert([
            ['VISI' => 'Visi', 'URAIAN_RISIKO' => 'Risiko 2025', 'TAHUN_DINILAI_RISIKO' => '2025'],
            ['VISI' => 'Visi', 'URAIAN_RISIKO' => 'Risiko 2026', 'TAHUN_DINILAI_RISIKO' => '2026'],
        ]);

        $this->assertCount(2, $this->layanan()->baris('tbl_krs_irs_pd', null)->pluck('URAIAN_RISIKO')->filter());
    }

    /** KRO tahunan: Kegiatan Renja tahun lain tidak ikut tampil. */
    public function test_kerangka_kro_mengikuti_tahun_renja(): void
    {
        DB::table('tbl_kro_iro_pd')->insert([
            ['VISI' => 'Visi', 'KEGIATAN_PD' => 'Kegiatan 2025', 'TAHUN_PENILAIAN_KRO' => '2025', 'URAIAN_RISIKO' => 'Risiko', 'TAHUN_DINILAI_RISIKO' => '2025'],
            ['VISI' => 'Visi', 'KEGIATAN_PD' => 'Kegiatan 2026', 'TAHUN_PENILAIAN_KRO' => '2026', 'URAIAN_RISIKO' => null, 'TAHUN_DINILAI_RISIKO' => null],
            ['VISI' => 'Visi', 'KEGIATAN_PD' => 'Kegiatan tanpa tahun', 'TAHUN_PENILAIAN_KRO' => null, 'URAIAN_RISIKO' => null, 'TAHUN_DINILAI_RISIKO' => null],
        ]);

        $kegiatan = $this->layanan()->baris('tbl_kro_iro_pd', '2026', 'TAHUN_PENILAIAN_KRO')->pluck('KEGIATAN_PD')->sort()->values()->all();

        $this->assertSame(['Kegiatan 2026', 'Kegiatan tanpa tahun'], $kegiatan);
    }
}

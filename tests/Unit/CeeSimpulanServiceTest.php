<?php

namespace Tests\Unit;

use App\Services\CeeSimpulanService;
use PHPUnit\Framework\TestCase;

/**
 * Aturan simpulan CEE (Lampiran 5 Perdep PPKD 4/2019) yang kini satu rumah
 * untuk Form Input, Form Cetak, dan seeder contoh — temuan audit R-16.
 */
class CeeSimpulanServiceTest extends TestCase
{
    private CeeSimpulanService $aturan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->aturan = new CeeSimpulanService;
    }

    public function test_modus_seri_diambil_yang_tertinggi(): void
    {
        $this->assertSame(4, $this->aturan->modus([1, 4, 4, 1]));
        $this->assertSame(3, $this->aturan->modus([2, 3]));
        $this->assertSame(2, $this->aturan->modus([2, 2, 3]));
        $this->assertNull($this->aturan->modus([]));
    }

    public function test_simpulan_pertanyaan_memadai_bila_modus_tiga_atau_empat(): void
    {
        $this->assertSame('Memadai', $this->aturan->simpulanPertanyaan(3));
        $this->assertSame('Kurang Memadai', $this->aturan->simpulanPertanyaan(2));
        $this->assertNull($this->aturan->simpulanPertanyaan(null));
    }

    public function test_survei_sub_unsur_memadai_hanya_bila_semua_pertanyaan_memadai(): void
    {
        $this->assertSame('Memadai', $this->aturan->simpulanSurvei(['Memadai', null, 'Memadai']));
        $this->assertSame('Kurang Memadai', $this->aturan->simpulanSurvei(['Memadai', 'Kurang Memadai']));
        $this->assertNull($this->aturan->simpulanSurvei([null, null]));
    }

    public function test_pertentangan_survei_dan_reviu_dokumen(): void
    {
        $this->assertSame('Memadai', $this->aturan->hasilDokumen(0));
        $this->assertSame('Kurang Memadai', $this->aturan->hasilDokumen(2));

        $this->assertTrue($this->aturan->bertentangan('Memadai', 1));
        $this->assertTrue($this->aturan->bertentangan('Kurang Memadai', 0));
        $this->assertFalse($this->aturan->bertentangan('Kurang Memadai', 3));
        // Tanpa survei tidak ada yang dipertentangkan.
        $this->assertFalse($this->aturan->bertentangan(null, 5));
    }
}

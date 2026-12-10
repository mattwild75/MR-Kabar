<?php

namespace Tests\Feature;

use App\Models\RiskImpactCriteria;
use App\Models\RiskLikelihoodCriteria;
use Database\Seeders\RiskReferenceDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Batas kriteria dampak dan kemungkinan tidak boleh tumpang tindih atau
 * berlubang: satu keadaan masuk tepat satu level (perbaikan 10 Desember 2026).
 */
class BatasKriteriaRisikoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RiskReferenceDataSeeder::class);
    }

    private function dampak(int $level, string $kolom): string
    {
        return (string) RiskImpactCriteria::where('level', $level)->value($kolom);
    }

    private function kemungkinan(int $level, string $kolom): string
    {
        return (string) RiskLikelihoodCriteria::where('level', $level)->value($kolom);
    }

    public function test_keluhan_tiga_kali_masuk_level_satu_saja(): void
    {
        $this->assertStringContainsString('≤ 3 Kali', $this->dampak(1, 'penurunan_reputasi'));
        $this->assertStringContainsString('> 3 Kali', $this->dampak(2, 'penurunan_reputasi'));
    }

    public function test_batas_kerugian_dan_kinerja_tidak_berlubang_atau_bertumpang(): void
    {
        $this->assertSame('≤ Rp 10.000.000', $this->dampak(1, 'kerugian_negara'));
        $this->assertStringContainsString('kurang dari 100%', $this->dampak(2, 'penurunan_kinerja'));
        $this->assertStringContainsString('≤ 25%', $this->dampak(5, 'penurunan_kinerja'));
    }

    public function test_probabilitas_dan_frekuensi_tidak_bertumpang(): void
    {
        $this->assertStringStartsWith('Terjadi Diatas 10%', $this->kemungkinan(3, 'probabilitas'));
        $this->assertStringStartsWith('Terjadi Diatas 20%', $this->kemungkinan(4, 'probabilitas'));
        foreach ([2, 3, 4] as $level) {
            $this->assertStringNotContainsString('Kurang', $this->kemungkinan($level, 'frekuensi'));
        }
    }
}

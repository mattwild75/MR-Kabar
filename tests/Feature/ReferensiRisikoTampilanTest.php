<?php

namespace Tests\Feature;

use App\Models\Opd;
use App\Models\RiskImpactCriteria;
use App\Models\RiskLevel;
use App\Models\RiskLikelihoodCriteria;
use App\Models\User;
use App\Services\DasborService;
use Database\Seeders\RiskReferenceDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Tampilan yang dulu memakai salinan tetap dari Keterangan Pendukung kini
 * membaca tabelnya langsung (12 Desember 2026): label level di cetak Risiko
 * 100 Program Bupati, label sumbu Peta Risiko MR Fraud, matriks dan level di
 * Panduan, serta ambang dan warna grafik tren Dashboard.
 */
class ReferensiRisikoTampilanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RiskReferenceDataSeeder::class);
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::findOrCreate('admin'));

        return $admin;
    }

    public function test_cetak_program_bupati_menerima_level_risiko_dari_keterangan_pendukung(): void
    {
        RiskLevel::where('skala_min', '<=', 17)->where('skala_max', '>=', 17)->update(['label' => 'Tinggi Sekali']);

        $props = $this->actingAs($this->admin())->get('/program-bupati-risiko/cetak')->assertOk()->viewData('page')['props'];

        $this->assertContains('Tinggi Sekali', array_column($props['riskLevels'], 'label'));
        $this->assertSame(['label', 'skala_min', 'skala_max'], array_keys($props['riskLevels'][0]));
    }

    public function test_peta_risiko_fraud_memakai_label_kriteria(): void
    {
        RiskImpactCriteria::where('level', 3)->update(['label' => 'Dampak Tengah']);
        RiskLikelihoodCriteria::where('level', 5)->update(['nama' => 'Pasti Sekali']);
        $pic = User::factory()->create(['opd_id' => Opd::create(['nama' => 'DINAS UJI'])->id]);

        $props = $this->actingAs($pic)->get('/fraud/peta-risiko')->assertOk()->viewData('page')['props'];

        $this->assertCount(5, $props['labelDampak']);
        $this->assertSame('Dampak Tengah', $props['labelDampak'][2]);
        $this->assertSame('Pasti Sekali', $props['labelKemungkinan'][4]);
    }

    public function test_panduan_menerima_matriks_dan_level_yang_berlaku(): void
    {
        RiskLevel::where('skala_min', 1)->update(['label' => 'Amat Rendah']);

        foreach ([$this->actingAs($this->admin())->get('/panduan'), $this->get('/panduan-publik')] as $jawaban) {
            $ref = $jawaban->assertOk()->viewData('page')['props']['riskReference'];
            $this->assertArrayHasKey('matriksRisiko', $ref);
            $this->assertContains('Amat Rendah', array_column($ref['riskLevels'], 'label'));
        }
    }

    public function test_tren_dashboard_mengikuti_dua_level_teratas(): void
    {
        $seri = app(DasborService::class)->seriTrenTahunan();

        $teratas = RiskLevel::orderByDesc('skala_min')->take(2)->get();
        $this->assertSame(['sangat_tinggi', 'tinggi'], array_column($seri, 'kunci'));
        $this->assertSame($teratas->pluck('label')->all(), array_column($seri, 'label'));
        $this->assertSame($teratas->pluck('warna_class')->all(), array_column($seri, 'warna_class'));
    }
}

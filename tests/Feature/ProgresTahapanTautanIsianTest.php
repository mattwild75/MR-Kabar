<?php

namespace Tests\Feature;

use App\Models\IroPd;
use App\Models\Opd;
use App\Models\PengaturanPemda;
use App\Models\User;
use App\Services\DasborService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Widget "Progres Tahapan per UPR": tiap tahap, selesai maupun belum,
 * mengarah ke isian yang dimaksud — tabel tempat risiko OPD itu benar-benar
 * ada (bukan selalu IRS PD), baris yang masih kurang tersorot, dan OPD serta
 * tahun ikut terbawa.
 */
class ProgresTahapanTautanIsianTest extends TestCase
{
    use RefreshDatabase;

    private const TAHUN = 2026;

    private function tahap(Opd $opd): array
    {
        $baris = app(DasborService::class)->buildProgresTahapan(self::TAHUN, $opd->id, 16)[0];

        return collect($baris['tahap'])->keyBy('nama')->all();
    }

    public function test_tautan_mengikuti_tabel_risiko_opd_dan_menyorot_baris_yang_kurang(): void
    {
        PengaturanPemda::create(['tahun_penilaian' => self::TAHUN]);
        $opd = Opd::create(['nama' => 'Dinas Uji']);
        $pic = User::factory()->create(['opd_id' => $opd->id]);
        $risiko = IroPd::create(['user_id' => $pic->id, 'URAIAN RISIKO' => 'Risiko operasional', 'TAHUN DINILAI RISIKO' => '2026']);

        $tahap = $this->tahap($opd);
        $q = "opd_id={$opd->id}&tahun=".self::TAHUN;

        $this->assertTrue($tahap['Identifikasi Risiko']['selesai']);
        $this->assertSame("/iro_pd?{$q}", $tahap['Identifikasi Risiko']['url']);
        $this->assertFalse($tahap['Analisis (Skala Dampak/Kemungkinan)']['selesai']);
        $this->assertSame(
            "/iro_pd?highlight_id={$risiko->id}&tahun=2026&opd_id={$opd->id}",
            $tahap['Analisis (Skala Dampak/Kemungkinan)']['url'],
        );
        $this->assertSame("/cee/1a?{$q}", $tahap['CEE (1a-1c)']['url']);
        $this->assertSame("/monitoring-evaluasi/8-9?{$q}", $tahap['Monitoring RTP (8-9)']['url']);
    }

    public function test_tahap_selesai_membuka_tabel_isiannya(): void
    {
        PengaturanPemda::create(['tahun_penilaian' => self::TAHUN]);
        $opd = Opd::create(['nama' => 'Dinas Uji']);
        $pic = User::factory()->create(['opd_id' => $opd->id]);
        IroPd::create([
            'user_id' => $pic->id, 'URAIAN RISIKO' => 'Risiko operasional', 'TAHUN DINILAI RISIKO' => '2026',
            'SKALA DAMPAK' => 2, 'SKALA KEMUNGKINAN' => 2, 'SKALA RISIKO' => 4,
        ]);

        $tahap = $this->tahap($opd);

        $this->assertTrue($tahap['Analisis (Skala Dampak/Kemungkinan)']['selesai']);
        $this->assertSame(
            "/iro_pd?opd_id={$opd->id}&tahun=".self::TAHUN,
            $tahap['Analisis (Skala Dampak/Kemungkinan)']['url'],
        );
    }
}

<?php

namespace Tests\Feature;

use App\Support\CatatanDeployTerakhir;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/**
 * Kartu "Deploy terakhir" membaca catatan yang lebih baru antara deploy lewat
 * tombol (cache) dan deploy dari terminal (berkas tulisan deploy-mrkabar.sh).
 */
class CatatanDeployTerakhirTest extends TestCase
{
    private string $berkas;

    protected function setUp(): void
    {
        parent::setUp();
        $this->berkas = storage_path(CatatanDeployTerakhir::BERKAS);
        @unlink($this->berkas);
        Cache::forget('deploy_terakhir');
    }

    protected function tearDown(): void
    {
        @unlink($this->berkas);
        parent::tearDown();
    }

    private function tulisBerkas(string $waktu, bool $sukses = true): void
    {
        file_put_contents($this->berkas, json_encode(['waktu' => $waktu, 'sukses' => $sukses, 'log' => 'selesai: abc', 'oleh' => 'mrkabar']));
    }

    public function test_tanpa_catatan_apa_pun_hasilnya_kosong(): void
    {
        $this->assertNull(CatatanDeployTerakhir::baca());
    }

    public function test_deploy_dari_terminal_yang_lebih_baru_menang(): void
    {
        Cache::forever('deploy_terakhir', ['waktu' => '2026-11-13 10:00:00', 'sukses' => true, 'log' => 'lama', 'oleh' => 'Admin']);
        $this->tulisBerkas('2026-12-10 21:43:50');

        $d = CatatanDeployTerakhir::baca();
        $this->assertSame('2026-12-10 21:43:50', $d['waktu']);
        $this->assertSame('mrkabar', $d['oleh']);
    }

    public function test_deploy_lewat_tombol_memakai_nama_penekan(): void
    {
        $this->tulisBerkas('2026-12-10 21:43:50');
        Cache::forever('deploy_terakhir', ['waktu' => '2026-12-10 21:43:50', 'sukses' => true, 'log' => 'x', 'oleh' => 'Admin']);

        $this->assertSame('Admin', CatatanDeployTerakhir::baca()['oleh']);
    }

    public function test_deploy_gagal_dari_terminal_tercatat_gagal(): void
    {
        $this->tulisBerkas('2026-12-10 21:43:50', false);

        $this->assertFalse(CatatanDeployTerakhir::baca()['sukses']);
    }
}

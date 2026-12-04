<?php

namespace Tests\Unit;

use App\Support\PembersihHotVite;
use PHPUnit\Framework\TestCase;

/**
 * Temuan 3 dan 4 Desember 2026: public/hot yang tertinggal dari `npm run dev`
 * yang dimatikan paksa membuat seluruh halaman mrkabar.test putih.
 *
 * Diuji dengan soket TCP sungguhan, bukan tiruan: server "hidup" adalah port
 * yang benar-benar mendengarkan, server "mati" adalah port yang baru saja
 * dilepas sehingga tidak ada yang mendengarkannya.
 */
class PembersihHotViteTest extends TestCase
{
    private string $berkasHot;

    protected function setUp(): void
    {
        parent::setUp();
        $this->berkasHot = tempnam(sys_get_temp_dir(), 'hot');
    }

    protected function tearDown(): void
    {
        if (is_file($this->berkasHot)) {
            unlink($this->berkasHot);
        }
        parent::tearDown();
    }

    /** Port lokal yang pasti tidak sedang didengarkan siapa pun. */
    private function portMati(): int
    {
        $server = stream_socket_server('tcp://127.0.0.1:0');
        $port = (int) substr(strrchr((string) stream_socket_get_name($server, false), ':'), 1);
        fclose($server);

        return $port;
    }

    public function test_hot_basi_dihapus_bila_server_dev_mati(): void
    {
        file_put_contents($this->berkasHot, 'https://127.0.0.1:'.$this->portMati());

        $this->assertTrue(PembersihHotVite::bersihkanBilaBasi($this->berkasHot, 0.2));
        $this->assertFileDoesNotExist($this->berkasHot);
    }

    public function test_hot_dipertahankan_bila_server_dev_hidup(): void
    {
        $server = stream_socket_server('tcp://127.0.0.1:0');
        $alamat = (string) stream_socket_get_name($server, false);
        file_put_contents($this->berkasHot, 'http://'.$alamat);

        try {
            $this->assertFalse(PembersihHotVite::bersihkanBilaBasi($this->berkasHot, 0.2));
            $this->assertFileExists($this->berkasHot);
        } finally {
            fclose($server);
        }
    }

    public function test_isi_hot_yang_bukan_alamat_dianggap_basi(): void
    {
        file_put_contents($this->berkasHot, 'bukan alamat server');

        $this->assertTrue(PembersihHotVite::bersihkanBilaBasi($this->berkasHot, 0.2));
        $this->assertFileDoesNotExist($this->berkasHot);
    }

    public function test_tanpa_berkas_hot_tidak_ada_yang_dilakukan(): void
    {
        unlink($this->berkasHot);

        $this->assertFalse(PembersihHotVite::bersihkanBilaBasi($this->berkasHot, 0.2));
    }
}

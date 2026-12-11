<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\CadanganDriveService;
use App\Services\CadanganService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Mockery\MockInterface;
use Random\Engine\Mt19937;
use Random\Randomizer;
use Spatie\Permission\Models\Role;
use Tests\TestCase;
use ZipArchive;

/**
 * Penjaga temuan 11 Desember 2026: pemulihan lewat halaman Backup kehabisan
 * memori untuk basis data sebesar produksi.
 *
 * Keempat jalur pulih (Impor, Pulihkan dari Drive, Pulihkan versi, checkout
 * tag) dulu memuat SQL utuh ke memori tiga kali — isi zip, salinannya dari
 * berkas sementara, dan daftar pernyataan. Diukur pada dump lokal 47,5 MB:
 * tambahan 145 MB, lewat dari batas PHP-FPM 128M; SQL produksi waktu itu
 * 151,5 MB. Kini SQL dikeluarkan dari zip per potongan, lalu dipecah dan
 * dijalankan per pernyataan: tambahannya sekitar 10 MB, ditentukan oleh
 * pernyataan terpanjang, bukan oleh besar basis data.
 *
 * Yang dijaga di sini:
 * - pemecah bertahap menghasilkan pernyataan yang sama persis dengan pemecah
 *   lama di ukuran potongan berapa pun — cara baca boleh berubah, apa yang
 *   dijalankan tidak;
 * - memori tambahan tidak tumbuh mengikuti besar berkas;
 * - zip yang salah tetap ditolak dengan pesan yang sama, dan berkas
 *   sementara selalu dibuang, termasuk saat kunci operasi sedang dipegang.
 */
class PemulihanBertahapTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Awalan jalur semua berkas milik satu uji.
     *
     * Berkasnya ditaruh langsung di storage/framework/testing, tanpa folder
     * sendiri. Di Windows pemindai virus memegang zip yang baru dibuat
     * beberapa detik, sehingga folder yang berisi zip tidak dapat dihapus
     * tepat sesudah ujinya dan tertinggal kosong. Terbukti 12 Desember 2026:
     * membuat zip lalu menunggu 0,7 detik, tanpa permintaan apa pun, sudah
     * cukup. Berkas yang dihapus tetap hilang sendiri begitu pemindai
     * melepasnya; folder tidak.
     */
    private string $awalan = '';

    protected function setUp(): void
    {
        parent::setUp();

        File::ensureDirectoryExists(storage_path('framework/testing'));
        $this->awalan = storage_path('framework/testing/pulih-bertahap-'.bin2hex(random_bytes(6)));
    }

    protected function tearDown(): void
    {
        File::delete(glob($this->awalan.'-*') ?: []);

        parent::tearDown();
    }

    // --- pemecah pernyataan ------------------------------------------------

    public function test_pemecah_bertahap_sama_persis_dengan_pemecah_lama_di_potongan_berapa_pun(): void
    {
        $kasus = [
            "SELECT 1;\nSELECT 2;",
            <<<'SQL'
            INSERT INTO `t` VALUES ('a;b'),('c\'d;'),('e''f;');
            SELECT 3
            SQL,
            'INSERT INTO `t` VALUES ("x;y"),("p""q;");',
            "--\n-- Table structure for table `t`\n--\n\nDROP TABLE IF EXISTS `t`;\nCREATE TABLE `t` (id int);",
            "SELECT 1; -- komentar; dengan titik koma\nSELECT 2;",
            "/*!40101 SET NAMES utf8mb4 */;\n/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS */;",
            "SELECT 5-3;SELECT a--b\n;SELECT 'x--y';",
            <<<'SQL'
            INSERT INTO t VALUES ('diakhiri garis miring \\');SELECT '\
            SQL,
            "SELECT 'tidak ditutup; sampai akhir",
            "  ;  ; \n\t;",
            "SELECT 1;\r\nSELECT 2;\r\n",
            <<<'SQL'
            INSERT INTO `t` VALUES ('baris\nbaru','tab\t','nol\0'),(NULL,'');
            SQL,
            "SELECT 'a';-",
            "SELECT 'a'-",
            'SELECT "\'";SELECT \'"\';',
            "USE `mrkabar`;\nCREATE DATABASE x;\nSELECT 1;",
            '',
        ];

        foreach ($kasus as $sql) {
            $harapan = $this->pemecahLama($sql);
            foreach ([1, 2, 3, 5, 8, 13, CadanganService::UKURAN_POTONGAN] as $potongan) {
                $this->assertSame($harapan, $this->pecah($sql, $potongan), 'potongan '.$potongan.' untuk '.json_encode($sql));
            }
        }

        // Inti pemecah sadar-kutip, ditulis terang: titik koma di dalam kutip
        // bukan pemisah, dengan cara escape apa pun.
        $this->assertSame(
            [
                <<<'SQL'
                INSERT INTO `t` VALUES ('a;b'),('c\'d;'),('e''f;')
                SQL,
                'SELECT 3',
            ],
            $this->pecah($kasus[1], 1),
        );
    }

    public function test_pecahan_acak_tetap_sama_dengan_pemecah_lama(): void
    {
        // Mesin acak sendiri berbenih tetap: hasilnya sama di tiap putaran dan
        // tidak mengganggu mt_rand() yang dipakai uji lain.
        $acak = new Randomizer(new Mt19937(20261212));
        $huruf = ['a', 'b', ';', "'", '"', '\\', '-', "\n", ' ', '/', '*', '#', '`', "\r"];

        for ($n = 0; $n < 400; $n++) {
            $sql = '';
            for ($k = $acak->getInt(0, 60); $k > 0; $k--) {
                $sql .= $huruf[$acak->getInt(0, count($huruf) - 1)];
            }

            $this->assertSame($this->pemecahLama($sql), $this->pecah($sql, $acak->getInt(1, 9)), json_encode($sql));
        }
    }

    public function test_memori_tambahan_tidak_tumbuh_mengikuti_besar_berkas(): void
    {
        config(['backup.backup.password' => 'sandi-uji']);

        // Sekitar 24 MB SQL. Cara lama menambah memori sedikitnya dua kali
        // besar itu (isi zip ditambah salinannya dari berkas); cara baru
        // cukup beberapa MB.
        $sumber = $this->awalan.'-besar.sql';
        $tulis = fopen($sumber, 'wb');
        $baris = 0;
        while (ftell($tulis) < 24 * 1048576) {
            $baris++;
            fwrite($tulis, "INSERT INTO `risiko` VALUES ({$baris},'uraian; dengan titik koma\\nbaris baru','kutip ''ganda'' dan \\' miring','".str_repeat('x', 900)."');\n");
        }
        fclose($tulis);

        $zipPath = $this->awalan.'-besar.zip';
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($zipPath, ZipArchive::CREATE) === true);
        $zip->setPassword('sandi-uji');
        $zip->addFile($sumber, 'db-dumps/mysql-mrkabar.sql');
        $zip->setEncryptionName('db-dumps/mysql-mrkabar.sql', ZipArchive::EM_AES_256);
        $this->assertTrue($zip->close());
        File::delete($sumber);

        $layanan = app(CadanganService::class);
        gc_collect_cycles();
        $awal = memory_get_usage();
        memory_reset_peak_usage();

        $sqlPath = $layanan->keluarkanSqlDariZip($zipPath, $this->awalan.'-keluar.sql');
        $jumlah = iterator_count($layanan->pernyataanDariBerkas($sqlPath));

        $tambahan = memory_get_peak_usage() - $awal;

        $this->assertSame($baris, $jumlah);
        $this->assertGreaterThanOrEqual(24 * 1048576, filesize($sqlPath));
        $this->assertLessThan(
            8 * 1048576,
            $tambahan,
            sprintf('memori tambahan %.1f MB untuk SQL %.1f MB', $tambahan / 1048576, filesize($sqlPath) / 1048576),
        );
    }

    // --- mengeluarkan SQL dari zip -----------------------------------------

    public function test_zip_yang_bukan_cadangan_ditolak_dengan_pesan_lama_tanpa_meninggalkan_berkas(): void
    {
        config(['backup.backup.password' => null]);
        $layanan = app(CadanganService::class);

        $bukanZip = $this->awalan.'-bukan.zip';
        File::put($bukanZip, 'bukan zip sama sekali');

        $kasus = [
            'File zip tidak valid atau rusak.' => $bukanZip,
            'Zip berisi lebih dari satu file .sql' => $this->buatZip(['a.sql' => 'SELECT 1;', 'b.sql' => 'SELECT 2;']),
            'Zip tidak berisi file .sql' => $this->buatZip(['catatan.txt' => 'bukan dump']),
            'Gagal membaca isi dump SQL dari zip.' => $this->buatZip(['db-dumps/mysql-mrkabar.sql' => " \n\t\r\n "]),
        ];

        foreach ($kasus as $pesan => $zipPath) {
            $tujuan = $this->awalan.'-hasil.sql';
            try {
                $layanan->keluarkanSqlDariZip($zipPath, $tujuan);
                $this->fail('Seharusnya ditolak: '.$pesan);
            } catch (\RuntimeException $e) {
                $this->assertStringContainsString($pesan, $e->getMessage());
            }
            $this->assertFileDoesNotExist($tujuan);
        }
    }

    // --- jalur halaman Backup ----------------------------------------------

    public function test_impor_menyerahkan_berkas_sql_ke_pemulihan_lalu_membuangnya(): void
    {
        config(['backup.backup.password' => null]);
        $zipPath = $this->buatZip(['db-dumps/mysql-mrkabar.sql' => "SELECT 1;\n"]);

        $diserahkan = null;
        $this->partialMock(CadanganService::class, function (MockInterface $mock) use (&$diserahkan) {
            $mock->shouldReceive('timpaDatabaseDariBerkasSql')->once()
                ->andReturnUsing(function (string $sqlPath, string $namaSumber) use (&$diserahkan) {
                    $diserahkan = $sqlPath;
                    $this->assertSame("SELECT 1;\n", File::get($sqlPath));
                    $this->assertSame('cadangan-uji.zip', $namaSumber);

                    return ['sukses' => true, 'pesan' => 'Database berhasil dipulihkan dari cadangan-uji.zip.'];
                });
        });

        $this->actingAs($this->superAdmin())
            ->post('/backup/import', ['backup_file' => new UploadedFile($zipPath, 'cadangan-uji.zip', 'application/zip', null, true)])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertNotNull($diserahkan);
        $this->assertFileDoesNotExist($diserahkan);
    }

    public function test_impor_saat_kunci_dipegang_operasi_lain_tidak_meninggalkan_berkas(): void
    {
        config(['backup.backup.password' => null]);
        $zipPath = $this->buatZip(['db-dumps/mysql-mrkabar.sql' => "SELECT 1;\n"]);
        $sebelum = $this->berkasSementara();

        $kunci = Cache::lock('backup-operation-lock', 600);
        $this->assertTrue($kunci->get());

        try {
            $this->actingAs($this->superAdmin())
                ->post('/backup/import', ['backup_file' => new UploadedFile($zipPath, 'cadangan-uji.zip', 'application/zip', null, true)])
                ->assertStatus(409);
        } finally {
            $kunci->release();
        }

        $this->assertSame($sebelum, $this->berkasSementara());
    }

    public function test_pulihkan_dari_drive_membuang_zip_unduhan_dan_berkas_sqlnya(): void
    {
        config(['backup.backup.password' => null]);
        $zipPath = $this->buatZip(['db-dumps/mysql-mrkabar.sql' => "SELECT 2;\n"]);

        $unduhan = null;
        $this->mock(CadanganDriveService::class, function (MockInterface $mock) use ($zipPath, &$unduhan) {
            $mock->shouldReceive('unduh')->once()
                ->andReturnUsing(function (string $idBerkas, string $tujuan) use ($zipPath, &$unduhan) {
                    $this->assertSame('abcdefghijkl', $idBerkas);
                    $unduhan = $tujuan;
                    File::copy($zipPath, $tujuan);
                });
        });

        $diserahkan = null;
        $this->partialMock(CadanganService::class, function (MockInterface $mock) use (&$diserahkan) {
            $mock->shouldReceive('timpaDatabaseDariBerkasSql')->once()
                ->andReturnUsing(function (string $sqlPath, string $namaSumber) use (&$diserahkan) {
                    $diserahkan = $sqlPath;
                    $this->assertSame("SELECT 2;\n", File::get($sqlPath));
                    $this->assertSame('cadangan Google Drive abcdefghijkl', $namaSumber);

                    return ['sukses' => true, 'pesan' => 'Database berhasil dipulihkan dari cadangan Google Drive abcdefghijkl.'];
                });
        });

        $this->actingAs($this->superAdmin())
            ->post('/backup/drive/abcdefghijkl/pulihkan', ['konfirmasi' => 'TIMPA'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertNotNull($unduhan);
        $this->assertNotNull($diserahkan);
        $this->assertFileDoesNotExist($unduhan);
        $this->assertFileDoesNotExist($diserahkan);
    }

    // --- pembantu ----------------------------------------------------------

    /** @return array<int, string> */
    private function pecah(string $sql, int $potongan): array
    {
        $jalur = $this->awalan.'-pecah.sql';
        File::put($jalur, $sql);

        return iterator_to_array(app(CadanganService::class)->pernyataanDariBerkas($jalur, $potongan), false);
    }

    /** @param  array<string, string>  $isi  nama entri => isi */
    private function buatZip(array $isi): string
    {
        $jalur = $this->awalan.'-cadangan-'.bin2hex(random_bytes(4)).'.zip';
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($jalur, ZipArchive::CREATE) === true);
        foreach ($isi as $nama => $teks) {
            $zip->addFromString($nama, $teks);
        }
        $this->assertTrue($zip->close());

        return $jalur;
    }

    private function superAdmin(): User
    {
        foreach (['admin', 'super-admin', 'user'] as $nama) {
            Role::findOrCreate($nama, 'web');
        }
        $u = User::factory()->create();
        $u->assignRole('super-admin');

        return $u;
    }

    /** @return array<int, string> berkas pulih-*.sql di folder sementara aplikasi */
    private function berkasSementara(): array
    {
        return glob(storage_path('app/private/pulih-*.sql')) ?: [];
    }

    /**
     * Pemecah lama — CadanganService::splitSqlStatements() yang dipakai
     * sampai 12 Desember 2026 — disalin apa adanya sebagai pembanding. Jangan
     * "diperbaiki": gunanya justru membekukan perilaku lama.
     *
     * @return array<int, string>
     */
    private function pemecahLama(string $sql): array
    {
        $statements = [];
        $current = '';
        $length = strlen($sql);
        $inString = null; // null | "'" | '"' — kutip yang sedang aktif
        $inLineComment = false;

        for ($i = 0; $i < $length; $i++) {
            $char = $sql[$i];
            $next = $i + 1 < $length ? $sql[$i + 1] : '';

            if ($inLineComment) {
                $current .= $char;
                if ($char === "\n") {
                    $inLineComment = false;
                }

                continue;
            }

            if ($inString !== null) {
                $current .= $char;
                if ($char === '\\' && $next !== '') {
                    // Escape backslash — ikutkan karakter berikutnya apa
                    // adanya supaya tidak salah dianggap penutup quote.
                    $current .= $next;
                    $i++;

                    continue;
                }
                if ($char === $inString) {
                    // Quote ganda ('' atau "") = escaped quote literal,
                    // bukan penutup — cek karakter berikutnya.
                    if ($next === $inString) {
                        $current .= $next;
                        $i++;

                        continue;
                    }
                    $inString = null;
                }

                continue;
            }

            if ($char === "'" || $char === '"') {
                $inString = $char;
                $current .= $char;

                continue;
            }

            if ($char === '-' && $next === '-') {
                $inLineComment = true;
                $current .= $char;

                continue;
            }

            if ($char === ';') {
                $trimmed = trim($current);
                if ($trimmed !== '' && ! str_starts_with($trimmed, '--')) {
                    $statements[] = $trimmed;
                }
                $current = '';

                continue;
            }

            $current .= $char;
        }

        $trimmed = trim($current);
        if ($trimmed !== '' && ! str_starts_with($trimmed, '--')) {
            $statements[] = $trimmed;
        }

        return $statements;
    }
}

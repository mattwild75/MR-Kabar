<?php

namespace Tests\Feature;

use App\Models\KroPd;
use App\Models\KrsPd;
use App\Models\Opd;
use App\Models\User;
use Database\Seeders\KonteksRenstraPrenja2026Seeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Konteks Risiko PD dari Renstra 2025-2029 (KRS PD) dan P-Renja 2026 (KRO PD).
 *
 * Yang dijaga: baris dimiliki akun PIC OPD-nya (opd_id dan hak lihat diturunkan
 * dari pemilik), seeder hanya menambah dan tidak menghidupkan kembali baris yang
 * sudah dihapus OPD, KRO tersambung ke sasaran KRS yang sama, dan isian berbaris
 * (banyak indikator dalam satu sel) tetap sejajar karena Form Cetak 2a membacanya
 * per baris.
 */
class KonteksRenstraPrenja2026Test extends TestCase
{
    use RefreshDatabase;

    private const OPD = 'INSPEKTORAT';

    /** @return array<string, mixed> */
    private function data(): array
    {
        return json_decode(
            (string) file_get_contents(database_path(KonteksRenstraPrenja2026Seeder::BERKAS)),
            true,
            flags: JSON_THROW_ON_ERROR,
        );
    }

    /** Jumlah subkegiatan (= baris) satu bagian pohon. */
    private function jumlahDaun(array $simpul): int
    {
        if (isset($simpul['sub'])) {
            return count($simpul['sub']);
        }
        $n = 0;
        foreach (['sasaran', 'program', 'kegiatan'] as $anak) {
            foreach ($simpul[$anak] ?? [] as $s) {
                $n += $this->jumlahDaun($s);
            }
        }

        return $n;
    }

    private function siapkanOpd(): User
    {
        $opd = Opd::create(['nama' => self::OPD]);
        // Akun lain dengan opd_id sama dibuat lebih dulu: pemilik tetap akun PIC_.
        User::factory()->create(['opd_id' => $opd->id, 'username' => 'staf_inspektorat']);

        return User::factory()->create(['opd_id' => $opd->id, 'username' => 'PIC_INSPEKTORAT']);
    }

    public function test_baris_masuk_untuk_opd_berakun_dan_dimiliki_akun_pic(): void
    {
        $pic = $this->siapkanOpd();
        $isi = $this->data()['opd'][self::OPD];

        $this->seed(KonteksRenstraPrenja2026Seeder::class);

        $harapKrs = array_sum(array_map(fn ($t) => $this->jumlahDaun($t), $isi['krs']));
        $harapKro = array_sum(array_map(fn ($s) => $this->jumlahDaun($s), $isi['kro']));
        $this->assertGreaterThan(0, $harapKrs);
        $this->assertGreaterThan(0, $harapKro);

        $this->assertSame($harapKrs, KrsPd::where('OPD PENANGGUNG JAWAB KEGIATAN', self::OPD)->count());
        $this->assertSame($harapKro, KroPd::where('OPD PENANGGUNG JAWAB KEGIATAN', self::OPD)->count());
        $this->assertSame(0, KrsPd::where('user_id', '!=', $pic->id)->count(), 'Semua baris milik akun PIC.');
        $this->assertSame(0, KroPd::where('user_id', '!=', $pic->id)->count());
        $this->assertSame($harapKrs, KrsPd::where('PERIODE PENILAIAN', '2025-2029')->count());
        $this->assertSame($harapKro, KroPd::where('TAHUN PENILAIAN', '2026')->count());

        // OPD lain tidak punya akun di basis data uji: tidak ada satu baris pun untuknya.
        $this->assertSame(0, KrsPd::where('OPD PENANGGUNG JAWAB KEGIATAN', '!=', self::OPD)->count());
    }

    public function test_dijalankan_ulang_tidak_menggandakan_dan_tidak_menghidupkan_yang_dihapus(): void
    {
        $this->siapkanOpd();
        $this->seed(KonteksRenstraPrenja2026Seeder::class);
        $krs = KrsPd::count();
        $kro = KroPd::count();

        KrsPd::query()->first()->delete();
        KroPd::query()->first()->delete();
        $this->seed(KonteksRenstraPrenja2026Seeder::class);

        $this->assertSame($krs - 1, KrsPd::count());
        $this->assertSame($kro - 1, KroPd::count());
        $this->assertSame($krs, KrsPd::withTrashed()->count());
        $this->assertSame($kro, KroPd::withTrashed()->count());
    }

    public function test_sasaran_renstra_kro_ada_di_sasaran_strategis_krs_opd_yang_sama(): void
    {
        foreach ($this->data()['opd'] as $opd => $isi) {
            if (empty($isi['krs']) || empty($isi['kro'])) {
                continue;
            }
            $sasaranKrs = [];
            foreach ($isi['krs'] as $t) {
                foreach ($t['sasaran'] as $s) {
                    $sasaranKrs[mb_strtolower($s['teks'])] = true;
                }
            }
            foreach ($isi['kro'] as $s) {
                $this->assertArrayHasKey(mb_strtolower($s['sasaran_renstra']), $sasaranKrs, "{$opd}: {$s['sasaran_renstra']}");
            }
        }
    }

    public function test_isian_berbaris_tetap_sejajar_dengan_indikatornya(): void
    {
        $periksa = function (array $n, string $di) {
            $baris = substr_count($n['ik'], "\n") + 1;
            foreach (['baseline', 'target', 'satuan'] as $k) {
                if ($n[$k] !== '') {
                    $this->assertSame($baris, substr_count($n[$k], "\n") + 1, "{$di} kolom {$k}");
                }
            }
        };

        foreach ($this->data()['opd'] as $opd => $isi) {
            foreach ($isi['krs'] ?? [] as $t) {
                $periksa($t['tujuan'], "{$opd} tujuan");
                foreach ($t['sasaran'] as $s) {
                    $periksa($s, "{$opd} sasaran {$s['teks']}");
                }
            }
        }
    }

    public function test_sasaran_rpjmd_memakai_rumusan_resmi_krs_pemda(): void
    {
        $resmi = [];
        foreach (require database_path('seeders/data/krs_pemda_rpjmd.php') as $baris) {
            $resmi[(string) ($baris['SASARAN RPJMD'] ?? '')] = true;
        }

        foreach ($this->data()['opd'] as $opd => $isi) {
            foreach ($isi['krs'] ?? [] as $t) {
                $this->assertArrayHasKey($t['sasaran_rpjmd'], $resmi, "{$opd}: {$t['sasaran_rpjmd']}");
            }
        }
    }
}

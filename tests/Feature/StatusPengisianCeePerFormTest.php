<?php

namespace Tests\Feature;

use App\Models\CeeJawaban;
use App\Models\CeeKelemahanDokumen;
use App\Models\CeePertanyaan;
use App\Models\CeeRtp;
use App\Models\CeeSimpulan;
use App\Models\CeeUnsur;
use App\Models\Opd;
use App\Models\PengaturanPemda;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Penanda status OPD (bulat putih/kuning/hijau) di Form Input CEE diukur
 * dari isian form yang sedang dibuka, bukan selalu dari simpulan 1c.
 */
class StatusPengisianCeePerFormTest extends TestCase
{
    use RefreshDatabase;

    private const TAHUN = 2026;

    private Opd $opdA;

    private Opd $opdB;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Role::findOrCreate('admin', 'web');
        PengaturanPemda::create(['tahun_penilaian' => self::TAHUN]);
        $this->admin = User::factory()->create(['opd_id' => null]);
        $this->admin->assignRole('admin');

        $this->opdA = Opd::create(['nama' => 'Dinas A']);
        $this->opdB = Opd::create(['nama' => 'Dinas B']);
        $y = CeeUnsur::create(['kode' => 'Y', 'nama' => 'Unsur Y', 'urutan' => 1]);
        $z = CeeUnsur::create(['kode' => 'Z', 'nama' => 'Unsur Z', 'urutan' => 2]);
        $p1 = CeePertanyaan::create(['cee_unsur_id' => $y->id, 'pertanyaan' => 'P1', 'urutan' => 1, 'aktif' => true]);
        $p2 = CeePertanyaan::create(['cee_unsur_id' => $z->id, 'pertanyaan' => 'P2', 'urutan' => 1, 'aktif' => true]);

        $jawab = fn (Opd $opd, CeePertanyaan $p) => CeeJawaban::create([
            'opd_id' => $opd->id, 'tahun_penilaian' => self::TAHUN, 'cee_pertanyaan_id' => $p->id,
            'responden_nama' => 'Ani', 'responden_jabatan' => 'Staf', 'nilai' => 3,
        ]);
        // A: kuesioner lengkap tetapi 1c baru 1 dari 2 unsur. B: kuesioner separuh.
        $jawab($this->opdA, $p1);
        $jawab($this->opdA, $p2);
        $jawab($this->opdB, $p1);

        CeeKelemahanDokumen::create([
            'opd_id' => $this->opdB->id, 'tahun_penilaian' => self::TAHUN, 'cee_unsur_id' => $z->id,
            'sumber_data' => 'LHP', 'uraian_kelemahan' => 'Kelemahan', 'pengisi_nama' => 'PIC', 'pengisi_jabatan' => 'Staf',
        ]);

        $simpul = fn (Opd $opd, CeeUnsur $u, string $hasil) => CeeSimpulan::create([
            'opd_id' => $opd->id, 'tahun_penilaian' => self::TAHUN, 'cee_unsur_id' => $u->id,
            'simpulan' => $hasil, 'penyusun_nama' => 'PIC', 'penyusun_jabatan' => 'Staf',
        ]);
        $simpul($this->opdA, $y, 'Memadai');
        $simpul($this->opdB, $y, 'Memadai');
        $simpul($this->opdB, $z, 'Kurang Memadai');

        CeeRtp::create([
            'opd_id' => $this->opdB->id, 'tahun_penilaian' => self::TAHUN, 'cee_unsur_id' => $z->id,
            'kondisi_kurang_memadai' => 'Kondisi', 'rencana_tindak_pengendalian' => 'RTP',
        ]);
    }

    private function statusOpd(string $form, Opd $opd): array
    {
        $hasil = null;
        $this->actingAs($this->admin)
            ->get("/cee/{$form}?opd_id={$opd->id}&tahun=".self::TAHUN)
            ->assertOk()
            ->assertInertia(function (Assert $page) use (&$hasil, $opd) {
                $hasil = $page->toArray()['props']['opdStatus'][$opd->id];
            });

        return [$hasil['sudah_mulai'], $hasil['lengkap']];
    }

    public function test_form_1a_diukur_dari_kuesioner(): void
    {
        $this->assertSame([true, true], $this->statusOpd('1a', $this->opdA));
        $this->assertSame([true, false], $this->statusOpd('1a', $this->opdB));
    }

    public function test_form_1b_diukur_dari_kelemahan_dokumen(): void
    {
        $this->assertSame([false, false], $this->statusOpd('1b', $this->opdA));
        $this->assertSame([true, true], $this->statusOpd('1b', $this->opdB));
    }

    public function test_form_1c_diukur_dari_simpulan(): void
    {
        $this->assertSame([true, false], $this->statusOpd('1c', $this->opdA));
        $this->assertSame([true, true], $this->statusOpd('1c', $this->opdB));
    }

    public function test_form_1d_diukur_dari_rtp_unsur_kurang_memadai(): void
    {
        $this->assertSame([false, false], $this->statusOpd('1d', $this->opdA));
        $this->assertSame([true, true], $this->statusOpd('1d', $this->opdB));
    }
}

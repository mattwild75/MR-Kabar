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
 * Widget CEE (Form 1a-1d) pada Dasbor.
 *
 * Yang dijaga: angka tiap form dihitung dengan aturan yang sama dengan
 * halaman CEE (pertanyaan nonaktif dan jawaban terhapus tidak ikut, RTP hanya
 * dihitung untuk unsur Kurang Memadai), dan PIC hanya melihat angka OPD-nya
 * sendiri.
 */
class DasborWidgetCeeTest extends TestCase
{
    use RefreshDatabase;

    private const TAHUN = 2026;

    private Opd $opdA;

    private Opd $opdB;

    private CeeUnsur $unsurY;

    private CeeUnsur $unsurZ;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['admin', 'super-admin', 'user'] as $nama) {
            Role::findOrCreate($nama, 'web');
        }
        PengaturanPemda::create(['tahun_penilaian' => self::TAHUN]);

        $this->opdA = Opd::create(['nama' => 'Dinas Kesehatan']);
        $this->opdB = Opd::create(['nama' => 'Dinas Pendidikan']);
        $this->unsurY = CeeUnsur::create(['kode' => 'Y', 'nama' => 'Unsur Y', 'urutan' => 1]);
        $this->unsurZ = CeeUnsur::create(['kode' => 'Z', 'nama' => 'Unsur Z', 'urutan' => 2]);

        $p1 = CeePertanyaan::create(['cee_unsur_id' => $this->unsurY->id, 'pertanyaan' => 'P1', 'urutan' => 1, 'aktif' => true]);
        $p2 = CeePertanyaan::create(['cee_unsur_id' => $this->unsurZ->id, 'pertanyaan' => 'P2', 'urutan' => 1, 'aktif' => true]);
        $nonaktif = CeePertanyaan::create(['cee_unsur_id' => $this->unsurY->id, 'pertanyaan' => 'P3', 'urutan' => 2, 'aktif' => false]);

        $jawab = fn (Opd $opd, string $nama, CeePertanyaan $p, int $nilai) => CeeJawaban::create([
            'opd_id' => $opd->id, 'tahun_penilaian' => self::TAHUN, 'cee_pertanyaan_id' => $p->id,
            'responden_nama' => $nama, 'responden_jabatan' => 'Staf', 'nilai' => $nilai,
        ]);
        $jawab($this->opdA, 'Ani', $p1, 4);
        $jawab($this->opdA, 'Ani', $p2, 2);
        $jawab($this->opdA, 'Ani', $nonaktif, 1);
        $jawab($this->opdA, 'Budi', $p1, 3);
        $jawab($this->opdA, 'Budi', $p2, 1);
        $jawab($this->opdB, 'Cici', $p1, 4);
        $jawab($this->opdB, 'Dodi', $p1, 1)->delete();

        foreach ([1, 2] as $i) {
            CeeKelemahanDokumen::create([
                'opd_id' => $this->opdA->id, 'tahun_penilaian' => self::TAHUN, 'cee_unsur_id' => $this->unsurZ->id,
                'sumber_data' => 'LHP', 'uraian_kelemahan' => "Kelemahan {$i}", 'pengisi_nama' => 'PIC', 'pengisi_jabatan' => 'Staf',
            ]);
        }

        $simpul = fn (CeeUnsur $u, string $hasil) => CeeSimpulan::create([
            'opd_id' => $this->opdA->id, 'tahun_penilaian' => self::TAHUN, 'cee_unsur_id' => $u->id,
            'simpulan' => $hasil, 'penyusun_nama' => 'PIC', 'penyusun_jabatan' => 'Staf',
        ]);
        $simpul($this->unsurY, 'Memadai');
        $simpul($this->unsurZ, 'Kurang Memadai');

        $rtp = fn (CeeUnsur $u, ?int $realisasi) => CeeRtp::create([
            'opd_id' => $this->opdA->id, 'tahun_penilaian' => self::TAHUN, 'cee_unsur_id' => $u->id,
            'kondisi_kurang_memadai' => 'Kondisi', 'rencana_tindak_pengendalian' => 'RTP', 'tahun_realisasi_penyelesaian' => $realisasi,
        ]);
        $rtp($this->unsurZ, 2026);
        // Tertinggal dari simpulan lama: unsur Y kini Memadai, jadi tidak dihitung.
        $rtp($this->unsurY, null);
    }

    public function test_admin_melihat_ringkasan_cee_seluruh_opd(): void
    {
        $admin = User::factory()->create(['opd_id' => null]);
        $admin->assignRole('admin');

        $this->actingAs($admin)->get('/dashboard?tahun='.self::TAHUN)->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('ringkasanCee.opd_total', Opd::count())
                ->where('ringkasanCee.total_unsur', 2)
                ->where('ringkasanCee.ringkasan.responden', 3)
                ->where('ringkasanCee.ringkasan.opd_kuesioner', 2)
                // Jawaban aktif: 4, 2, 3, 1 (OPD A) dan 4 (OPD B): 3 dari 5 setuju.
                ->where('ringkasanCee.ringkasan.persen_setuju', 60)
                ->where('ringkasanCee.ringkasan.kelemahan', 2)
                ->where('ringkasanCee.ringkasan.opd_kelemahan', 1)
                ->where('ringkasanCee.ringkasan.opd_simpulan_lengkap', 1)
                ->where('ringkasanCee.ringkasan.unsur_kurang_memadai', 1)
                ->where('ringkasanCee.ringkasan.rtp_tersusun', 1)
                ->where('ringkasanCee.ringkasan.rtp_baris', 1)
                ->where('ringkasanCee.ringkasan.rtp_terealisasi', 1)
                ->where('ringkasanCee.unsur.0.kode', 'Y')
                ->where('ringkasanCee.unsur.0.jawaban', [0, 0, 1, 2])
                ->where('ringkasanCee.unsur.0.memadai', 1)
                ->where('ringkasanCee.unsur.0.rtp_tersusun', 0)
                ->where('ringkasanCee.unsur.1.jawaban', [1, 1, 0, 0])
                ->where('ringkasanCee.unsur.1.kelemahan', 2)
                ->where('ringkasanCee.unsur.1.kurang_memadai', 1)
                ->where('ringkasanCee.unsur.1.belum', Opd::count() - 1)
                ->where('ringkasanCee.unsur.1.rtp_tersusun', 1));
    }

    public function test_pic_hanya_melihat_angka_opd_sendiri(): void
    {
        $pic = User::factory()->create(['opd_id' => $this->opdB->id]);
        $pic->assignRole('user');

        $this->actingAs($pic)->get('/dashboard?tahun='.self::TAHUN)->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('ringkasanCee.opd_total', 1)
                ->where('ringkasanCee.ringkasan.responden', 1)
                ->where('ringkasanCee.ringkasan.persen_setuju', 100)
                ->where('ringkasanCee.ringkasan.kelemahan', 0)
                ->where('ringkasanCee.ringkasan.unsur_disimpulkan', 0)
                ->where('ringkasanCee.ringkasan.rtp_baris', 0)
                ->where('ringkasanCee.unsur.0.jawaban', [0, 0, 0, 1])
                ->where('ringkasanCee.unsur.1.jawaban', [0, 0, 0, 0])
                ->where('ringkasanCee.unsur.1.belum', 1));
    }

    public function test_nama_responden_tidak_ikut_terkirim(): void
    {
        $admin = User::factory()->create(['opd_id' => null]);
        $admin->assignRole('admin');

        $isi = $this->actingAs($admin)->get('/dashboard?tahun='.self::TAHUN)->assertOk()->getContent();

        $this->assertStringNotContainsString('Budi', $isi);
        $this->assertStringNotContainsString('Cici', $isi);
    }
}

<?php

namespace Tests\Feature;

use App\Models\IsuRisiko;
use App\Models\LaporanKejadianRisiko;
use App\Models\Opd;
use App\Models\User;
use App\Services\IsuRisikoService;
use Database\Seeders\IsuRisikoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Daftar "Isu, Masalah & Kejadian" di I_a/II_a/III_a (keputusan pemilik 4 Desember 2026):
 * PIC hanya melihat dan mengelola butir OPD-nya, admin melihat semua; Lapor Kejadian masuk
 * hanya sesudah diverifikasi, tanpa identitas pelapor.
 */
class IsuRisikoTest extends TestCase
{
    use RefreshDatabase;

    private Opd $opdA;

    private Opd $opdB;

    private User $admin;

    private User $picA;

    protected function setUp(): void
    {
        parent::setUp();
        // Migrasi pengisi sudah memasukkan isu RPJMD; tiap tes mulai dari tabel kosong.
        DB::table('isu_risiko')->delete();
        foreach (['admin', 'super-admin', 'user'] as $peran) {
            Role::findOrCreate($peran, 'web');
        }
        $this->opdA = Opd::create(['nama' => 'DINAS A']);
        $this->opdB = Opd::create(['nama' => 'DINAS B']);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
        $this->picA = User::factory()->create(['opd_id' => $this->opdA->id]);
        $this->picA->assignRole('user');
    }

    private function isu(string $tingkat, ?int $opdId, string $sumber = 'renstra'): IsuRisiko
    {
        return IsuRisiko::create([
            'tingkat' => $tingkat, 'opd_id' => $opdId, 'periode' => $tingkat === 'kro' ? null : '2025-2029',
            'tahun' => $tingkat === 'kro' ? 2026 : null, 'jenis' => 'permasalahan', 'sumber' => $sumber, 'uraian' => "Isu {$tingkat} {$opdId}",
        ]);
    }

    public function test_pic_hanya_melihat_isu_opd_sendiri_dan_isu_pemda_umum(): void
    {
        $this->isu('pd', $this->opdA->id);
        $this->isu('pd', $this->opdB->id);
        $this->isu('pemda', null, 'rpjmd');
        $this->isu('pemda', $this->opdB->id);
        $layanan = app(IsuRisikoService::class);

        $this->assertSame([$this->opdA->id], array_column($layanan->daftar($this->picA, 'pd')['butir'], 'opd_id'));
        $this->assertSame([null], array_column($layanan->daftar($this->picA, 'pemda')['butir'], 'opd_id'));
        $this->assertCount(2, $layanan->daftar($this->admin, 'pd')['butir']);
        $this->assertSame([$this->opdB->id], array_column($layanan->daftar($this->admin, 'pd', $this->opdB->id)['butir'], 'opd_id'));
    }

    public function test_pic_menambah_isu_selalu_atas_opd_sendiri(): void
    {
        $this->actingAs($this->picA)->post('/krs_pd/isu-risiko', [
            'jenis' => 'potensi', 'sumber' => 'input_sendiri', 'uraian' => 'Potensi keterlambatan pengadaan', 'opd_id' => $this->opdB->id,
        ])->assertRedirect();

        $isu = IsuRisiko::sole();
        $this->assertSame('pd', $isu->tingkat);
        $this->assertSame($this->opdA->id, $isu->opd_id);
        $this->assertSame('2025-2029', $isu->periode);
    }

    public function test_pic_tidak_dapat_memilih_sumber_lapor_kejadian(): void
    {
        $this->actingAs($this->picA)->post('/kro_pd/isu-risiko', [
            'jenis' => 'kejadian', 'sumber' => 'lapor_kejadian', 'uraian' => 'Kejadian karangan',
        ])->assertSessionHasErrors('sumber');
        $this->assertSame(0, IsuRisiko::count());
    }

    public function test_pic_tidak_dapat_mengubah_atau_menghapus_isu_opd_lain_dan_isu_umum(): void
    {
        $lain = $this->isu('pd', $this->opdB->id);
        $umum = $this->isu('pemda', null, 'rpjmd');
        $isian = ['jenis' => 'permasalahan', 'sumber' => 'renstra', 'uraian' => 'Diubah'];

        $this->actingAs($this->picA)->put("/krs_pd/isu-risiko/{$lain->id}", $isian)->assertForbidden();
        $this->actingAs($this->picA)->delete("/krs_pd/isu-risiko/{$lain->id}")->assertForbidden();
        $this->actingAs($this->picA)->put("/krs_pemda/isu-risiko/{$umum->id}", $isian)->assertForbidden();
        $this->assertSame('Isu pd '.$this->opdB->id, $lain->fresh()->uraian);
    }

    public function test_pic_mengubah_dan_menghapus_isu_sendiri_ke_data_terhapus(): void
    {
        $milik = $this->isu('kro', $this->opdA->id, 'renja');

        $this->actingAs($this->picA)->put("/kro_pd/isu-risiko/{$milik->id}", [
            'jenis' => 'permasalahan', 'sumber' => 'renja', 'uraian' => 'Masalah diperbarui', 'sudah_jadi_risiko' => true,
        ])->assertRedirect();
        $this->assertSame('Masalah diperbarui', $milik->fresh()->uraian);
        $this->assertTrue($milik->fresh()->sudah_jadi_risiko);
        $this->assertSame(2026, $milik->fresh()->tahun);

        $this->actingAs($this->picA)->delete("/kro_pd/isu-risiko/{$milik->id}")->assertRedirect();
        $this->assertSoftDeleted('isu_risiko', ['id' => $milik->id]);
    }

    public function test_jenjang_di_rute_harus_sama_dengan_jenjang_isu(): void
    {
        $isu = $this->isu('pd', $this->opdA->id);
        $this->actingAs($this->admin)->delete("/kro_pd/isu-risiko/{$isu->id}")->assertNotFound();
    }

    public function test_admin_meneruskan_laporan_terverifikasi_tanpa_identitas_pelapor(): void
    {
        $laporan = LaporanKejadianRisiko::create([
            'nama_lengkap' => 'Pelapor Rahasia', 'email' => 'pelapor@contoh.test', 'no_hp' => '0812000000',
            'opd_id' => $this->opdA->id, 'kejadian' => 'Atap kelas runtuh', 'waktu_kejadian' => '2026-11-20',
            'tempat' => 'SD Negeri 1', 'pemicu' => 'Hujan deras', 'status' => 'baru',
        ]);

        $this->actingAs($this->admin)->post("/lapor-kejadian/rekap/{$laporan->id}/teruskan-isu")->assertSessionHasErrors('laporan');
        $this->assertSame(0, IsuRisiko::count());

        $laporan->update(['status' => 'diverifikasi']);
        $this->actingAs($this->picA)->post("/lapor-kejadian/rekap/{$laporan->id}/teruskan-isu")->assertForbidden();
        $this->actingAs($this->admin)->post("/lapor-kejadian/rekap/{$laporan->id}/teruskan-isu")->assertRedirect();
        $this->actingAs($this->admin)->post("/lapor-kejadian/rekap/{$laporan->id}/teruskan-isu")->assertRedirect();

        $isu = IsuRisiko::sole();
        $this->assertSame(['pd', 'kejadian', 'lapor_kejadian', $this->opdA->id], [$isu->tingkat, $isu->jenis, $isu->sumber, $isu->opd_id]);
        $this->assertStringContainsString('Atap kelas runtuh', $isu->uraian);
        $teks = json_encode($isu->toArray());
        $this->assertStringNotContainsString('Pelapor Rahasia', $teks);
        $this->assertStringNotContainsString('pelapor@contoh.test', $teks);
        $this->assertStringNotContainsString('0812000000', $teks);
        // Butir dari Lapor Kejadian tidak bisa diubah PIC.
        $this->assertFalse(app(IsuRisikoService::class)->bolehUbah($this->picA, $isu));
    }

    public function test_seeder_mengisi_data_awal_dan_aman_diulang(): void
    {
        DB::table('isu_risiko')->delete();
        (new IsuRisikoSeeder)->run();
        $sekali = IsuRisiko::count();
        (new IsuRisikoSeeder)->run();

        $this->assertSame($sekali, IsuRisiko::count());
        // Tanpa OPD resmi di tabel opd, hanya 46 isu RPJMD tingkat Pemda yang masuk.
        $this->assertSame(46, IsuRisiko::where('tingkat', 'pemda')->where('sumber', 'rpjmd')->count());
    }
}

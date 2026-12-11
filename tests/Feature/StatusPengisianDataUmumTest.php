<?php

namespace Tests\Feature;

use App\Models\DataUmum;
use App\Models\Opd;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Panel "Lihat status pengisian seluruh OPD" di laman Data Umum: Admin
 * melihat Lengkap/Proses/Belum isi per OPD untuk tahun terpilih.
 */
class StatusPengisianDataUmumTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        Role::findOrCreate('admin', 'web');
        $u = User::factory()->create();
        $u->assignRole('admin');

        return $u;
    }

    private function isianLengkap(): array
    {
        return [
            'nama_dinas_opd' => 'DINAS KESEHATAN', 'nama_urusan' => 'Urusan', 'nama_kepala_dinas' => 'Kepala',
            'jabatan_kepala_dinas' => 'Kepala Dinas', 'nip_kepala_dinas' => '1', 'nama_pic' => 'PIC', 'jabatan_pic' => 'Analis',
            'nip_pic' => '2', 'tempat_pembuatan' => 'Meulaboh', 'tanggal_pembuatan' => '2026-12-11',
            'penandatangan' => [['jabatan' => 'Sekretaris', 'nama' => 'A', 'nip' => '3']],
        ];
    }

    public function test_admin_melihat_status_lengkap_proses_dan_belum_isi(): void
    {
        $lengkap = Opd::create(['nama' => 'DINAS KESEHATAN']);
        $proses = Opd::create(['nama' => 'DINAS SOSIAL']);
        $belum = Opd::create(['nama' => 'DINAS PANGAN']);
        $tanpaAkun = Opd::create(['nama' => 'DINAS PERTANAHAN']);

        $picLengkap = User::factory()->create(['opd_id' => $lengkap->id]);
        $picProses = User::factory()->create(['opd_id' => $proses->id]);
        User::factory()->create(['opd_id' => $belum->id]);

        DataUmum::create(['user_id' => $picLengkap->id, 'tahun_penilaian' => '2026', ...$this->isianLengkap()]);
        DataUmum::create(['user_id' => $picProses->id, 'tahun_penilaian' => '2026', 'nama_dinas_opd' => 'DINAS SOSIAL']);
        // Tahun lain tidak ikut dihitung.
        DataUmum::create(['user_id' => $picLengkap->id, 'tahun_penilaian' => '2025']);

        $this->actingAs($this->admin())->get('/data-umum?tahun=2026')->assertOk()->assertInertia(fn ($page) => $page
            ->where('opdId', null)
            ->where("opdStatus.{$lengkap->id}.lengkap", true)
            ->where("opdStatus.{$lengkap->id}.keterangan", '11/11 isian')
            ->where("opdStatus.{$proses->id}.sudah_mulai", true)
            ->where("opdStatus.{$proses->id}.lengkap", false)
            ->where("opdStatus.{$belum->id}.sudah_mulai", false)
            ->where("opdStatus.{$belum->id}.keterangan", 'belum disimpan')
            ->where("opdStatus.{$tanpaAkun->id}.keterangan", 'belum ada akun PIC'));

        $this->actingAs($this->admin())->get('/data-umum?tahun=2025')->assertOk()->assertInertia(fn ($page) => $page
            ->where("opdStatus.{$lengkap->id}.sudah_mulai", true)
            ->where("opdStatus.{$lengkap->id}.lengkap", false));
    }

    public function test_pic_biasa_tidak_menerima_status_seluruh_opd(): void
    {
        $opd = Opd::create(['nama' => 'DINAS KESEHATAN']);
        $pic = User::factory()->create(['opd_id' => $opd->id]);

        $this->actingAs($pic)->get('/data-umum?tahun=2026')->assertOk()->assertInertia(fn ($page) => $page
            ->where('opdStatus', []));
    }
}

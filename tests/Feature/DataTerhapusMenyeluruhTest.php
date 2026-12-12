<?php

namespace Tests\Feature;

use App\Http\Controllers\TrashController;
use App\Models\FraudRisiko;
use App\Models\IrsPd;
use App\Models\Opd;
use App\Models\ProgramBupatiRisiko;
use App\Models\ProgramPembangunanBupati;
use App\Models\RiskJenis;
use App\Models\User;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Semua data yang dihapus sementara wajib bisa dipulihkan dari menu Data
 * Terhapus, dan data Settings serta Users tidak lagi terhapus permanen
 * (pemeriksaan menyeluruh 12 Desember 2026).
 */
class DataTerhapusMenyeluruhTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Model ber-SoftDeletes yang memang tidak punya tab sendiri, beserta
     * alasannya. Model baru yang tidak ada di sini wajib didaftarkan di
     * TrashController::types() (atau di Data Terhapus modulnya sendiri).
     */
    private const DIKECUALIKAN = [
        'MonitoringRtp' => 'ikut terhapus dan pulih bersama risiko induknya',
        'PencatatanKejadianRisiko' => 'ikut terhapus dan pulih bersama risiko induknya',
        'LaporanNarasi' => 'tidak punya tombol hapus',
        'PkptPeriode' => 'tidak punya tombol hapus',
        'PkptEvaluasiRisiko' => 'ditimpa ulang oleh perhitungan, tidak dihapus pengguna',
        'PkptFaktorRisiko' => 'ditimpa ulang oleh perhitungan, tidak dihapus pengguna',
        'PkptKematanganMr' => 'ditimpa ulang oleh perhitungan, tidak dihapus pengguna',
        'Employee' => 'punya Data Terhapus sendiri',
        'Lhp' => 'punya Data Terhapus sendiri',
        'Rpp' => 'punya Data Terhapus sendiri',
    ];

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (['super-admin', 'admin', 'user'] as $peran) {
            Role::firstOrCreate(['name' => $peran]);
        }
        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
    }

    /** @return array<string, array<string, mixed>> */
    private function jenisTerdaftar(): array
    {
        return (fn () => $this->types())->call(new TrashController);
    }

    public function test_setiap_model_hapus_sementara_punya_tempat_pemulihan(): void
    {
        $terdaftar = collect($this->jenisTerdaftar())->pluck('model')->map(fn ($m) => class_basename($m))->all();

        $tanpaTempat = [];
        foreach (glob(app_path('Models/{,*/}*.php'), GLOB_BRACE) as $berkas) {
            $isi = (string) file_get_contents($berkas);
            if (! preg_match('/^namespace\s+([^;]+);/m', $isi, $ns) || ! preg_match('/^class\s+(\w+)/m', $isi, $kelas)) {
                continue;
            }
            $fqcn = $ns[1].'\\'.$kelas[1];
            if (! class_exists($fqcn) || ! in_array(SoftDeletes::class, class_uses_recursive($fqcn), true)) {
                continue;
            }
            if (! in_array($kelas[1], $terdaftar, true) && ! isset(self::DIKECUALIKAN[$kelas[1]])) {
                $tanpaTempat[] = $kelas[1];
            }
        }

        $this->assertSame([], $tanpaTempat, 'Data ini dihapus sementara tetapi tidak bisa dipulihkan dari menu Data Terhapus.');
    }

    public function test_register_mr_fraud_yang_dihapus_dapat_dipulihkan_pemiliknya(): void
    {
        $opd = Opd::create(['nama' => 'Dinas Uji']);
        $pic = User::factory()->create(['opd_id' => $opd->id]);
        $pic->assignRole('user');
        $risiko = FraudRisiko::create(['user_id' => $pic->id, 'opd_id' => $opd->id, 'tahun_penilaian' => 2026, 'nama_risiko' => 'Mark-up harga pengadaan']);

        $this->actingAs($pic)->delete(route('fraud.destroy', $risiko))->assertRedirect();
        $this->assertSoftDeleted($risiko);

        $this->actingAs($pic)->get('/trash?type=fraud_risiko')
            ->assertInertia(fn ($p) => $p->where('rows.0.title', 'Mark-up harga pengadaan'));

        $this->actingAs($pic)->put("/trash/fraud_risiko/{$risiko->id}/restore")->assertRedirect();
        $this->assertNotSoftDeleted($risiko);
    }

    public function test_program_bupati_terhapus_sementara_bersama_kaitannya_dan_pulih_bersama(): void
    {
        $program = ProgramPembangunanBupati::create(['nomor' => 7, 'program_pembangunan' => 'Ambulan Gratis', 'perangkat_daerah' => 'Dinas Kesehatan', 'misi_urutan' => 2]);
        $kaitanAktif = ProgramBupatiRisiko::create(['program_pembangunan_bupati_id' => $program->id, 'risiko_tipe' => 'irs_pd', 'risiko_id' => 1]);
        $kaitanLama = ProgramBupatiRisiko::create(['program_pembangunan_bupati_id' => $program->id, 'risiko_tipe' => 'irs_pd', 'risiko_id' => 2]);
        $this->travel(-1)->days();
        $kaitanLama->delete();
        $this->travelBack();

        $this->actingAs($this->admin)->delete(route('keterangan-pendukung.program-pembangunan.destroy', $program))
            ->assertSessionHas('success', fn ($p) => str_contains($p, 'Data Terhapus') && str_contains($p, '1 kaitan risiko'));

        $this->assertSoftDeleted($program);
        $this->assertSoftDeleted($kaitanAktif);

        $this->actingAs($this->admin)->put("/trash/program_pembangunan/{$program->id}/restore")->assertRedirect();
        $this->assertNotSoftDeleted($program);
        $this->assertNotSoftDeleted($kaitanAktif);
        $this->assertSoftDeleted($kaitanLama, [], null, 'Kaitan yang dihapus lebih dulu tetap di Data Terhapus.');
    }

    public function test_jenis_risiko_yang_masih_dipakai_ditolak_dihapus_dan_yang_tidak_dipakai_masuk_data_terhapus(): void
    {
        $dipakai = RiskJenis::create(['kode' => '35', 'nama' => 'Pembinaan dan Pengawasan', 'urutan' => 1]);
        $bebas = RiskJenis::create(['kode' => '99', 'nama' => 'Contoh', 'urutan' => 2]);
        IrsPd::create(['user_id' => $this->admin->id, 'URAIAN RISIKO' => 'R', 'JENIS RISIKO' => '35 - Pembinaan dan Pengawasan']);

        $this->actingAs($this->admin)->delete(route('keterangan-pendukung.jenis-risiko.destroy', $dipakai))
            ->assertSessionHas('error', fn ($p) => str_contains($p, 'masih dipakai 1 risiko'));
        $this->assertNotSoftDeleted($dipakai);

        $this->actingAs($this->admin)->delete(route('keterangan-pendukung.jenis-risiko.destroy', $bebas))->assertSessionHas('success');
        $this->assertSoftDeleted($bebas);

        // Kode yang sama ditolak dengan petunjuk ke Data Terhapus, bukan galat basis data.
        $this->actingAs($this->admin)->post(route('keterangan-pendukung.jenis-risiko.store'), ['kode' => '99', 'nama' => 'Baru'])
            ->assertSessionHasErrors(['kode' => 'Kode ini sudah dipakai, termasuk oleh data di menu Data Terhapus. Bila yang dimaksud data lama, pulihkan dari sana.']);

        $this->actingAs($this->admin)->put("/trash/jenis_risiko/{$bebas->id}/restore")->assertRedirect();
        $this->assertNotSoftDeleted($bebas);
    }

    public function test_user_terhapus_tidak_bisa_masuk_dan_dapat_dipulihkan_admin(): void
    {
        $pic = User::factory()->create(['username' => 'PIC_UJI', 'password' => 'rahasia-uji-123']);
        $pic->assignRole('user');

        $this->actingAs($this->admin)->delete(route('users.destroy', $pic))->assertRedirect();
        $this->assertSoftDeleted($pic);
        Auth::logout();
        $this->assertFalse(Auth::attempt(['username' => 'PIC_UJI', 'password' => 'rahasia-uji-123']));

        $this->actingAs($this->admin)->get('/trash?type=users')
            ->assertInertia(fn ($p) => $p->where('rows.0.title', $pic->name));

        $this->actingAs($this->admin)->put("/trash/users/{$pic->id}/restore")->assertRedirect();
        Auth::logout();
        $this->assertTrue(Auth::attempt(['username' => 'PIC_UJI', 'password' => 'rahasia-uji-123']));
    }

    public function test_admin_tidak_melihat_super_admin_yang_terhapus(): void
    {
        $super = User::factory()->create();
        $super->assignRole('super-admin');
        $super->delete();

        $this->actingAs($this->admin)->get('/trash?type=users')->assertInertia(fn ($p) => $p->where('rows', []));
        $this->actingAs($this->admin)->put("/trash/users/{$super->id}/restore")->assertNotFound();

        $penguasa = User::factory()->create();
        $penguasa->assignRole('super-admin');
        $this->actingAs($penguasa)->get('/trash?type=users')->assertInertia(fn ($p) => $p->has('rows', 1));
    }
}

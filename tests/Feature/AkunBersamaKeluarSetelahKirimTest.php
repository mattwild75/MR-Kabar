<?php

namespace Tests\Feature;

use App\Models\CeeJawaban;
use App\Models\CeePertanyaan;
use App\Models\CeeUnsur;
use App\Models\LaporanKecurangan;
use App\Models\LaporanKejadianRisiko;
use App\Models\Opd;
use App\Models\SettingApp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Akun bersama CEE_Survey dan LAPOR keluar otomatis begitu kirimannya
 * tersimpan, supaya orang berikutnya di perangkat yang sama tidak mewarisi
 * sesinya. Akun pribadi tidak ikut dikeluarkan. Nomor tiket laporan
 * kecurangan harus tetap sampai ke pelapor walau sesinya sudah berganti.
 */
class AkunBersamaKeluarSetelahKirimTest extends TestCase
{
    use RefreshDatabase;

    private function akun(string $peran): User
    {
        foreach (['admin', 'super-admin', 'user', $peran] as $nama) {
            Role::findOrCreate($nama, 'web');
        }
        $user = User::factory()->create(['opd_id' => null]);
        $user->assignRole($peran);

        return $user;
    }

    /** @return array<string, mixed> */
    private function isianCee(): array
    {
        $opd = Opd::create(['nama' => 'DINAS UJI']);
        $unsur = CeeUnsur::firstOrCreate(['kode' => 'Z'], ['nama' => 'Unsur Uji', 'urutan' => 99]);
        $tanya = CeePertanyaan::create(['cee_unsur_id' => $unsur->id, 'pertanyaan' => 'Uji?', 'urutan' => 1]);

        return ['opd_id' => $opd->id, 'tahun' => 2026, 'anonim' => true, 'jawaban' => [$tanya->id => 3]];
    }

    /** @return array<string, mixed> */
    private function laporanKejadian(): array
    {
        return [
            'nama_lengkap' => 'Warga Meulaboh',
            'kejadian' => 'Genset puskesmas mati saat pelayanan',
            'waktu_kejadian' => '2026-12-09 09:00',
        ];
    }

    public function test_akun_survei_cee_keluar_setelah_kuesioner_tersimpan(): void
    {
        $akun = $this->akun('cee-survey');

        $this->actingAs($akun)->post('/cee/1a', $this->isianCee())
            ->assertRedirect('/terima-kasih/cee')
            ->assertSessionHas('success');

        $this->assertGuest();
        $this->assertSame(1, CeeJawaban::count());
    }

    public function test_kiriman_cee_yang_ditolak_tidak_mengeluarkan_akun(): void
    {
        $akun = $this->akun('cee-survey');

        // Tanpa anonim, nama dan jabatan wajib: responden harus tetap di
        // formulirnya untuk memperbaiki isian, bukan terlempar keluar.
        $this->actingAs($akun)->post('/cee/1a', ['anonim' => false] + $this->isianCee())
            ->assertSessionHasErrors(['responden_nama']);

        $this->assertAuthenticatedAs($akun);
    }

    public function test_akun_pribadi_tetap_masuk_setelah_mengisi_kuesioner(): void
    {
        $admin = $this->akun('admin');
        $isian = $this->isianCee();

        $this->actingAs($admin)->post('/cee/1a', $isian)
            ->assertRedirect(route('cee.form1a', ['opd_id' => $isian['opd_id'], 'tahun' => 2026]));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_akun_lapor_keluar_setelah_laporan_kejadian_terkirim(): void
    {
        $akun = $this->akun('lapor-risiko');

        $this->actingAs($akun)->post('/lapor-kejadian', $this->laporanKejadian())
            ->assertRedirect('/terima-kasih/lapor')
            ->assertSessionHas('success');

        $this->assertGuest();
        $this->assertSame(1, LaporanKejadianRisiko::count());
    }

    public function test_akun_lapor_keluar_dan_tiket_kecurangan_ikut_pindah(): void
    {
        $akun = $this->akun('lapor-risiko');

        $this->actingAs($akun)->post('/lapor-kecurangan', [
            'mode_pelapor' => 'anonim_penuh',
            'uraian_kejadian' => 'Pungutan tanpa kuitansi di loket pelayanan',
        ])->assertRedirect('/terima-kasih/lapor')->assertSessionHas('tiketBaru');

        $this->assertGuest();
        $this->assertSame(LaporanKecurangan::first()->nomor_tiket, session('tiketBaru')['nomor_tiket']);
    }

    public function test_akun_pribadi_tetap_masuk_setelah_melapor(): void
    {
        $pic = $this->akun('user');

        $this->actingAs($pic)->from('/lapor-kejadian')->post('/lapor-kejadian', $this->laporanKejadian())
            ->assertRedirect('/lapor-kejadian');

        $this->assertAuthenticatedAs($pic);
    }

    public function test_halaman_terima_kasih_menampilkan_tiket_tanpa_setting_dan_rute(): void
    {
        // Lihat PropHalamanPublikTest: cache statis SettingApp wajib dikosongkan.
        SettingApp::clearCached();
        SettingApp::create(['nama_app' => 'MR KABAR', 'contact_email' => 'rahasia-super-admin@contoh.test']);
        SettingApp::clearCached();

        $respons = $this->withSession(['tiketBaru' => ['nomor_tiket' => 'FRA-2026-0001', 'kode_akses' => 'ABCD1234']])
            ->get('/terima-kasih/lapor')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('terima-kasih/Index')
                ->where('jenis', 'lapor')
                ->where('flash.tiketBaru.nomor_tiket', 'FRA-2026-0001')
                ->where('setting', null));

        $this->assertStringNotContainsString('rahasia-super-admin@contoh.test', $respons->getContent());
        $this->assertStringNotContainsString('roles.destroy', $respons->getContent());
    }

    public function test_jenis_yang_tidak_dikenal_tidak_ditemukan(): void
    {
        $this->get('/terima-kasih/lainnya')->assertNotFound();
    }
}

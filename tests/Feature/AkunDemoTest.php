<?php

namespace Tests\Feature;

use App\Models\IrsPemda;
use App\Models\Opd;
use App\Models\User;
use App\Services\AkunDemoService;
use App\Support\GalatKirimanFormulir;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Akun demo DEMO_MRKABAR (10 Desember 2026): menu dan tampilan PIC dengan
 * data OPD Inspektorat, tanpa ERPIKA, dan tidak satu pun isiannya tersimpan.
 *
 * Yang dijaga:
 *   1. Akun dibuat sebagai PIC Inspektorat bertanda `demo`, kata sandinya
 *      acak, dan pembuatan ulang tidak menimpa kata sandi yang diatur Admin.
 *   2. Kiriman formulir ditolak sebagai galat formulir (onError), bukan
 *      redirect yang dianggap berhasil, dan datanya tidak berubah.
 *   3. Draf ke sistem, profil, dan kata sandi ditolak; keluar tetap bisa.
 *   4. ERPIKA tertutup; PIC biasa tetap bisa menyimpan.
 */
class AkunDemoTest extends TestCase
{
    use RefreshDatabase;

    private const KEPALA_INERTIA = ['X-Inertia' => 'true', 'X-Requested-With' => 'XMLHttpRequest'];

    private function akunDemo(): User
    {
        Opd::create(['nama' => 'DINAS UJI']);
        $inspektorat = Opd::create(['nama' => 'INSPEKTORAT']);
        $akun = app(AkunDemoService::class)->pastikanAda();
        $this->assertNotNull($akun);
        $this->assertSame($inspektorat->id, $akun->opd_id);

        return $akun;
    }

    public function test_akun_demo_dibuat_sebagai_pic_inspektorat_bertanda_demo(): void
    {
        $akun = $this->akunDemo();

        $this->assertSame(AkunDemoService::USERNAME, $akun->username);
        $this->assertTrue($akun->hasRole('user'));
        $this->assertTrue($akun->isDemo());
        $this->assertFalse($akun->isViewerOnly());
        $this->assertFalse($akun->canViewAllOpd());

        // Pembuatan ulang tidak menimpa kata sandi yang sudah diatur Admin.
        $akun->update(['password' => 'SandiUjiAdmin123']);
        app(AkunDemoService::class)->pastikanAda();
        $this->assertTrue(Hash::check('SandiUjiAdmin123', (string) $akun->fresh()->password));
        $this->assertSame(1, User::where('username', AkunDemoService::USERNAME)->count());
        $this->assertSame(['demo', 'user'], $akun->fresh()->getRoleNames()->sort()->values()->all());
    }

    public function test_tanpa_opd_inspektorat_akun_tidak_dibuat(): void
    {
        $this->assertNull(app(AkunDemoService::class)->pastikanAda());
        $this->assertSame(0, User::where('username', AkunDemoService::USERNAME)->count());
    }

    public function test_demo_membuka_formulir_pic_dengan_tanda_demo(): void
    {
        $this->actingAs($this->akunDemo())->get('/irs_pemda')->assertOk()->assertInertia(fn (Assert $halaman) => $halaman
            ->component('irs/Index')
            ->where('auth.isDemo', true)
            ->where('auth.isViewer', false));
    }

    public function test_simpan_formulir_ditolak_sebagai_galat_formulir(): void
    {
        $demo = $this->akunDemo();

        $jawab = $this->actingAs($demo)->from('/irs_pemda')->withHeaders(self::KEPALA_INERTIA)
            ->post('/irs_pemda', ['URAIAN RISIKO' => 'Percobaan peserta bimtek']);

        $jawab->assertRedirect('/irs_pemda');
        $jawab->assertSessionHasErrors([GalatKirimanFormulir::KUNCI_UMUM]);
        $this->assertStringContainsString('akun demo', session('errors')->getBag('default')->first(GalatKirimanFormulir::KUNCI_UMUM));
        $this->assertSame(0, IrsPemda::count());

        $baris = IrsPemda::create(['URAIAN RISIKO' => 'Risiko Inspektorat', 'user_id' => $demo->id]);
        $this->actingAs($demo)->from('/irs_pemda')->withHeaders(self::KEPALA_INERTIA)
            ->delete('/irs_pemda/'.$baris->id)->assertStatus(303)->assertSessionHasErrors([GalatKirimanFormulir::KUNCI_UMUM]);
        $this->assertNotSoftDeleted($baris);
    }

    public function test_draf_sistem_profil_dan_kata_sandi_ditolak_keluar_tetap_bisa(): void
    {
        $demo = $this->akunDemo();

        $this->actingAs($demo)->putJson('/draf-formulir/irs-pemda-baru', ['data' => ['URAIAN RISIKO' => 'x']])
            ->assertStatus(403);
        $this->assertDatabaseCount('draf_formulir', 0);

        $this->actingAs($demo)->from('/settings/password')->put('/settings/password', [
            'current_password' => 'apa saja',
            'password' => 'SandiBaru12345',
            'password_confirmation' => 'SandiBaru12345',
        ])->assertSessionHas('error', 'Akun demo dipakai bersama, jadi profil dan kata sandinya hanya dapat diubah oleh Admin.');

        $this->actingAs($demo)->from('/settings/profile')->patch('/settings/profile', ['name' => 'Diganti'])
            ->assertSessionHas('error');
        $this->assertSame('Akun Demo MR Kabar', $demo->fresh()->name);

        $this->actingAs($demo)->post('/logout')->assertRedirect();
        $this->assertGuest();
    }

    public function test_erpika_tertutup_dan_pic_biasa_tetap_menyimpan(): void
    {
        $demo = $this->akunDemo();
        $this->actingAs($demo)->get('/erpika/pegawai')->assertRedirect('/dashboard');

        $pic = User::factory()->create(['opd_id' => $demo->opd_id]);
        $pic->assignRole(Role::findOrCreate('user', 'web'));
        $this->actingAs($pic)->post('/irs_pemda', [
            'URAIAN RISIKO' => 'Risiko milik PIC sungguhan',
            'SKALA DAMPAK INHEREN' => '3',
            'SKALA KEMUNGKINAN INHEREN' => '3',
            'TAHUN DINILAI RISIKO' => '2026',
        ])->assertSessionHasNoErrors();
        $this->assertSame(1, IrsPemda::count());
    }

    public function test_kiriman_inertia_peninjau_juga_kembali_sebagai_galat_formulir(): void
    {
        $vip = User::factory()->create();
        $vip->assignRole(Role::findOrCreate('eksekutif', 'web'));

        $this->actingAs($vip)->from('/irs_pemda')->withHeaders(self::KEPALA_INERTIA)
            ->post('/irs_pemda', ['URAIAN RISIKO' => 'x'])
            ->assertRedirect('/irs_pemda')
            ->assertSessionHasErrors([GalatKirimanFormulir::KUNCI_UMUM])
            ->assertSessionHas('error', 'Akun peninjau hanya dapat melihat data. Perubahan data tidak diizinkan.');
        $this->assertSame(0, IrsPemda::count());
    }
}

<?php

namespace Tests\Feature;

use App\Models\SettingApp;
use App\Models\User;
use App\Notifications\PeringatanServer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Isian Settings > App Settings berlaku di seluruh aplikasi (12 Desember 2026):
 * Nama Aplikasi, Deskripsi, dan Logo dipakai juga di halaman publik, surel,
 * halaman status, halaman galat, dan Kebijakan Privasi — bukan hanya sidebar
 * dan halaman login seperti sebelumnya.
 */
class AppSettingsMenyeluruhTest extends TestCase
{
    use RefreshDatabase;

    private function setelan(): SettingApp
    {
        return SettingApp::create([
            'nama_app' => 'SIRISK DAERAH',
            'deskripsi' => 'Manajemen Risiko Kabupaten Contoh',
            'logo' => 'logo/contoh.png',
            'seo' => ['description' => 'Deskripsi mesin pencari dari App Settings'],
            'contact_email' => 'rahasia@example.com',
        ]);
    }

    public function test_nama_dari_app_settings_menggantikan_app_name_di_konfigurasi(): void
    {
        $this->setelan();

        SettingApp::terapkanNamaKeKonfigurasi();

        $this->assertSame('SIRISK DAERAH', config('app.name'));
        $surel = (new PeringatanServer('Disk hampir penuh', 'Sisa 5%'))->toMail(User::factory()->make());
        $this->assertSame('[SIRISK DAERAH] Disk hampir penuh', $surel->subject);
    }

    public function test_tanpa_setelan_app_name_tetap_dipakai(): void
    {
        config(['app.name' => 'DARI ENV']);

        SettingApp::terapkanNamaKeKonfigurasi();

        $this->assertSame('DARI ENV', config('app.name'));
        $this->assertSame(['nama' => 'DARI ENV', 'deskripsi' => null, 'logo' => null], SettingApp::identitas());
    }

    public function test_halaman_publik_menerima_identitas_tanpa_setelan_lengkap(): void
    {
        $this->setelan();

        $halaman = $this->get('/panduan-publik')->assertOk();
        $props = $halaman->viewData('page')['props'];

        $this->assertNull($props['setting'], 'Baris setelan lengkap (berisi surel kontak) tetap tidak dikirim ke halaman publik.');
        $this->assertSame(['nama' => 'SIRISK DAERAH', 'deskripsi' => 'Manajemen Risiko Kabupaten Contoh', 'logo' => '/storage/logo/contoh.png'], $props['identitas']);
        $this->assertSame('SIRISK DAERAH', $props['name']);

        $html = $halaman->getContent();
        $this->assertStringContainsString('Deskripsi mesin pencari dari App Settings', $html);
        $this->assertStringContainsString('<meta property="og:site_name" content="SIRISK DAERAH">', $html);
        $this->assertStringNotContainsString('rahasia@example.com', $html);
    }

    public function test_halaman_dalam_menerima_identitas_yang_sama(): void
    {
        $this->setelan();
        $admin = User::factory()->create();
        $admin->assignRole(Role::findOrCreate('admin'));

        $props = $this->actingAs($admin)->get('/panduan')->assertOk()->viewData('page')['props'];

        $this->assertSame('SIRISK DAERAH', $props['identitas']['nama']);
        $this->assertSame('SIRISK DAERAH', $props['setting']['nama_app']);
    }

    public function test_status_dan_kebijakan_privasi_memakai_nama_dari_konfigurasi(): void
    {
        config(['app.name' => 'SIRISK DAERAH']);

        $this->getJson('/status')->assertJsonPath('aplikasi', 'SIRISK DAERAH');
        $this->get('/kebijakan-privasi')->assertOk()
            ->assertSee('Kebijakan Privasi SIRISK DAERAH')
            ->assertDontSee('MR KABAR');
    }
}

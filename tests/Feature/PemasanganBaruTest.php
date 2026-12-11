<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Opd;
use App\Models\User;
use Database\Seeders\CeeSeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\LaporanKejadianSeeder;
use Database\Seeders\PicOpdSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Pemasangan baru dari GitHub harus langsung dapat dipakai, tanpa tinker.
 *
 * Empat celah yang ditemukan saat menyiapkan panduan adopsi untuk kabupaten
 * lain (11 Desember 2026), semuanya tidak bersuara:
 *
 * 1. Tidak ada seeder yang membuat peran super-admin, dan akun awal berperan
 *    admin. Permissions, Roles, Menu Manager, Backup, dan Audit Logs tidak
 *    dapat dibuka siapa pun sampai peran itu dibuat lewat tinker.
 * 2. MenuSeeder mengunci menu Hirarki dan ketiga diagramnya dengan izin modul
 *    lain, sehingga PIC dan peninjau tidak pernah melihatnya — padahal di
 *    induk barisnya terbuka.
 * 3. PicOpdSeeder melewati empat OPD karena di induk mereka punya akun lama,
 *    juga di basis data yang akun lamanya tidak pernah ada. Keempat OPD itu
 *    tidak pernah memperoleh akun PIC.
 * 4. Seeder akun bersama membaca env() langsung, yang kosong begitu
 *    konfigurasi di-cache — akunnya lalu bersandi acak dan QR memantul.
 *
 * DatabaseSeeder makan belasan detik per jalan, jadi uji yang memakainya
 * sengaja digabung; uji PicOpdSeeder dan akun bersama tidak memerlukannya.
 */
class PemasanganBaruTest extends TestCase
{
    use RefreshDatabase;

    public function test_pemasangan_baru_membuat_super_admin_awal_dan_membuka_menu_hirarki(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Satu akun awal, berperan HANYA super-admin, tidak terikat OPD.
        $this->assertNotNull(Role::where('name', 'super-admin')->first(), 'Peran super-admin harus dibuat seeder');
        $this->assertSame(1, User::count(), 'Pemasangan baru hanya membuat satu akun');
        $awal = User::firstOrFail();
        $this->assertSame('superadmin', $awal->username);
        $this->assertSame(['super-admin'], $awal->getRoleNames()->all(), 'Akun awal hanya berperan super-admin');
        $this->assertNull($awal->opd_id, 'Super-admin tidak terikat OPD');

        // Area khusus super-admin terbuka tanpa penyetelan apa pun.
        foreach (['/roles', '/permissions', '/menus'] as $jalur) {
            $this->actingAs($awal)->get($jalur)->assertOk();
        }

        // Menu Hirarki dan ketiga diagramnya terbuka bagi peran umum.
        $hirarki = Menu::where('title', 'Hirarki')->firstOrFail();
        $this->assertNull($hirarki->permission_name, 'Menu Hirarki tidak boleh dikunci izin');
        foreach (['/krs_irs_pemda_visualisasi', '/krs_irs_pd_visualisasi', '/kro_iro_pd_visualisasi'] as $rute) {
            $menu = Menu::where('route', $rute)->firstOrFail();
            $this->assertNull($menu->permission_name, "Menu {$rute} tidak boleh dikunci izin");
            $this->assertSame($hirarki->id, $menu->parent_id, "Menu {$rute} harus berada di bawah Hirarki");
        }
        $pic = User::factory()->create();
        $pic->assignRole('user');
        $this->actingAs($pic)->get('/krs_irs_pemda_visualisasi')->assertOk();

        // Masuk pertama super-admin dipantulkan ke pemasangan dua faktor.
        config(['mrkabar.dua_faktor.peran_wajib' => ['super-admin']]);
        $this->actingAs($awal)->get('/dashboard')->assertRedirect(route('profile.edit'));
        config(['mrkabar.dua_faktor.peran_wajib' => []]);

        // Diulang tidak menggandakan akun maupun peran.
        $jumlahAkun = User::count();
        $this->seed(DatabaseSeeder::class);
        $this->assertSame($jumlahAkun, User::count(), 'Seeder diulang tidak boleh menambah akun');
        $this->assertSame(1, User::role('super-admin')->count());
        $this->assertSame(1, Role::where('name', 'super-admin')->count());
    }

    public function test_pic_dibuat_untuk_opd_yang_akun_lamanya_tidak_ada(): void
    {
        $inspektorat = Opd::create(['nama' => 'INSPEKTORAT']);
        $sosial = Opd::create(['nama' => 'DINAS SOSIAL']);
        $perhubungan = Opd::create(['nama' => 'DINAS PERHUBUNGAN']);

        $this->seed(PicOpdSeeder::class);

        foreach ([
            'PIC_INSPEKTORAT' => $inspektorat,
            'PIC_DINAS_SOSIAL' => $sosial,
            'PIC_DINAS_PERHUBUNGAN' => $perhubungan,
        ] as $username => $opd) {
            $akun = User::where('username', $username)->first();
            $this->assertNotNull($akun, "Akun {$username} harus dibuat");
            $this->assertSame($opd->id, $akun->opd_id);
            $this->assertTrue($akun->hasRole('user'));
        }
    }

    public function test_pic_tidak_dibuat_ganda_bila_akun_lamanya_ada(): void
    {
        $lama = User::factory()->create(['username' => 'PIC_Inspektorat', 'opd_id' => null]);
        $inspektorat = Opd::create(['nama' => 'INSPEKTORAT']);

        $this->seed(PicOpdSeeder::class);
        $jumlah = User::count();
        $this->seed(PicOpdSeeder::class);

        // Kolasi username tidak membedakan huruf besar-kecil, jadi pencarian
        // PIC_INSPEKTORAT juga menemukan PIC_Inspektorat: yang boleh ada
        // hanya akun lama itu sendiri.
        $this->assertSame(
            [$lama->id],
            User::where('username', 'PIC_INSPEKTORAT')->pluck('id')->all(),
            'Akun lama harus dipakai, bukan dibuatkan baru'
        );
        $this->assertSame($inspektorat->id, $lama->fresh()->opd_id, 'OPD akun lama harus terisi');
        $this->assertSame($jumlah, User::count(), 'Seeder diulang tidak boleh menambah akun');
    }

    public function test_akun_bersama_memakai_sandi_dari_konfigurasi(): void
    {
        config([
            'mrkabar.akun_bersama.lapor' => 'sandi-uji-lapor-1234',
            'mrkabar.akun_bersama.cee_survey' => 'sandi-uji-cee-5678',
        ]);

        $this->seed(LaporanKejadianSeeder::class);
        $this->seed(CeeSeeder::class);

        $this->assertTrue(Hash::check('sandi-uji-lapor-1234', User::where('username', 'LAPOR')->firstOrFail()->password));
        $this->assertTrue(Hash::check('sandi-uji-cee-5678', User::where('username', 'CEE_Survey')->firstOrFail()->password));
    }
}

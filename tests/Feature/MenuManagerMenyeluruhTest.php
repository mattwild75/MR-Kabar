<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\User;
use App\Services\MenuPenggunaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Isian Settings > Menu Manager berlaku di seluruh aplikasi (12 Desember 2026).
 *
 * - Daftar putih akun bersama CEE_Survey dan LAPOR dicocokkan lewat RUTE menu,
 *   bukan judulnya: mengganti judul di Menu Manager dulu diam-diam
 *   menghilangkan menu itu dari akun bersama.
 * - Pencarian Ctrl+K hanya menampilkan menu yang tampil di sidebar pengguna;
 *   dulu tabel menu dibaca tanpa memeriksa izin.
 */
class MenuManagerMenyeluruhTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['admin', 'super-admin', 'user', 'cee-survey', 'lapor-risiko'] as $peran) {
            Role::findOrCreate($peran, 'web');
        }

        // Mulai dari tabel kosong: migrasi ikut memasang beberapa menu.
        Menu::query()->delete();
        $urut = 0;
        $menu = function (string $judul, ?string $rute, ?Menu $induk = null, ?string $izin = null) use (&$urut) {
            return Menu::create([
                'title' => $judul, 'route' => $rute ?? '#', 'icon' => 'Circle',
                'parent_id' => $induk?->id, 'order' => ++$urut, 'permission_name' => $izin,
            ]);
        };

        $menu('Dashboard', '/dashboard');
        $formInput = $menu('Form Input', null);
        $menu('Data Umum', '/data-umum', $formInput);
        $cee = $menu('CEE', null, $formInput);
        $menu('1a_Kuesioner CEE', '/cee/1a', $cee);
        $menu('Kelola Pertanyaan CEE', '/cee/pertanyaan', $cee);
        $risiko = $menu('Risiko', null, $formInput);
        $menu('Identifikasi Risiko Strategis Pemda', '/irs_pemda', $risiko);
        $utilities = $menu('Utilities', null);
        $menu('Lapor Kejadian Risiko', '/lapor-kejadian', $utilities);
        $menu('Rekap Laporan Kejadian', '/lapor-kejadian/rekap', $utilities);
        Permission::findOrCreate('users.kelola', 'web');
        $menu('User Management', '/users', $utilities, 'users.kelola');
    }

    /** @return list<string> judul menu bertingkat, mis. "Form Input > CEE > 1a_Kuesioner CEE" */
    private function jejak(Collection $pohon, string $awalan = ''): array
    {
        $hasil = [];
        foreach ($pohon as $m) {
            $hasil[] = $awalan.$m->title;
            array_push($hasil, ...$this->jejak($m->children ?? collect(), $awalan.$m->title.' > '));
        }

        return $hasil;
    }

    private function akun(string $peran): User
    {
        $u = User::factory()->create();
        $u->assignRole($peran);

        return $u;
    }

    public function test_akun_bersama_tetap_melihat_menunya_walau_judulnya_diganti(): void
    {
        Menu::where('route', '/data-umum')->update(['title' => 'Identitas Kertas Kerja']);
        Menu::where('route', '/cee/1a')->update(['title' => 'Kuesioner Lingkungan Pengendalian']);
        Menu::where('route', '/lapor-kejadian')->update(['title' => 'Laporkan Kejadian']);
        Menu::where('title', 'Utilities')->update(['title' => 'Layanan']);

        $layanan = app(MenuPenggunaService::class);

        $this->assertSame([
            'Dashboard',
            'Form Input',
            'Form Input > Identitas Kertas Kerja',
            'Form Input > CEE',
            'Form Input > CEE > Kuesioner Lingkungan Pengendalian',
        ], $this->jejak($layanan->pohon($this->akun('cee-survey'))));

        $this->assertSame([
            'Dashboard',
            'Layanan',
            'Layanan > Laporkan Kejadian',
        ], $this->jejak($layanan->pohon($this->akun('lapor-risiko'))));

        // Admin tetap melihat Kelola Pertanyaan CEE dan menu berizin yang dimilikinya.
        $admin = $this->akun('admin');
        $admin->givePermissionTo('users.kelola');
        $jejakAdmin = $this->jejak($layanan->pohon($admin));
        $this->assertContains('Form Input > CEE > Kelola Pertanyaan CEE', $jejakAdmin);
        $this->assertContains('Layanan > User Management', $jejakAdmin);

        // PIC biasa: tanpa Kelola Pertanyaan CEE dan tanpa menu berizin.
        $jejakPic = $this->jejak($layanan->pohon(User::factory()->create()));
        $this->assertNotContains('Form Input > CEE > Kelola Pertanyaan CEE', $jejakPic);
        $this->assertNotContains('Layanan > User Management', $jejakPic);
        $this->assertContains('Form Input > Risiko > Identifikasi Risiko Strategis Pemda', $jejakPic);
    }

    public function test_sidebar_memakai_judul_dari_menu_manager(): void
    {
        Menu::where('route', '/dashboard')->update(['title' => 'Beranda Risiko']);

        $menus = $this->actingAs($this->akun('admin'))->get('/panduan')->assertOk()
            ->viewData('page')['props']['menus'];

        $this->assertSame('Beranda Risiko', $menus[0]['title']);
    }

    public function test_pencarian_menu_mengikuti_izin_dan_daftar_putih_akun_bersama(): void
    {
        $cariMenu = fn (User $u, string $q) => collect(collect(
            $this->actingAs($u)->getJson('/pencarian?q='.urlencode($q))->assertOk()->json('kelompok')
        )->firstWhere('judul', 'Menu')['butir'] ?? [])->pluck('url')->all();

        // Menu berizin tidak muncul bagi yang tidak berhak.
        $this->assertSame([], $cariMenu(User::factory()->create(), 'user management'));
        $admin = $this->akun('admin');
        $admin->givePermissionTo('users.kelola');
        $this->assertSame(['/users'], $cariMenu($admin, 'user management'));

        // Judul baru dari Menu Manager langsung dapat dicari.
        Menu::where('route', '/data-umum')->update(['title' => 'Identitas Kertas Kerja']);
        $this->assertSame(['/data-umum'], $cariMenu(User::factory()->create(), 'kertas kerja'));

        // Akun bersama memang tidak dapat membuka /pencarian (ditolak
        // RestrictCeeSurveyRole/RestrictLaporRisikoRole); daftar menu yang
        // dipakai pencarian untuk mereka tetap hanya daftar putihnya.
        $daun = fn (string $peran) => app(MenuPenggunaService::class)->daun($this->akun($peran))->pluck('route')->all();
        $this->assertSame(['/dashboard', '/data-umum', '/cee/1a'], $daun('cee-survey'));
        $this->assertSame(['/dashboard', '/lapor-kejadian'], $daun('lapor-risiko'));
    }
}

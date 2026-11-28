<?php

namespace Tests\Feature;

use App\Models\Opd;
use App\Models\User;
use App\Services\CetakSemuaFormService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Form Cetak > Semua Form: daftar form yang dipakai halaman untuk merakit
 * pratinjau dan unduhan, serta penguncian OPD untuk PIC.
 */
class CetakSemuaFormTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Halaman mengambil PDF tiap form dari `{path}/pdf`. Kalau satu rute Form
     * Cetak berganti alamat tanpa daftar ini ikut diganti, unduhannya gagal
     * di tengah — uji ini yang menangkapnya lebih dulu.
     */
    public function test_setiap_form_punya_halaman_cetak_dan_rute_pdf(): void
    {
        foreach (CetakSemuaFormService::FORM as $kode => $form) {
            foreach ([$form['path'], $form['path'].'/pdf'] as $alamat) {
                $rute = Route::getRoutes()->match(Request::create($alamat, 'GET'));
                $this->assertNotSame('', $rute->getActionName(), "Form {$kode}: {$alamat}");
            }
        }
    }

    public function test_periode_laporan_memakai_nama_parameter_halaman_cetaknya(): void
    {
        $daftar = collect(app(CetakSemuaFormService::class)->daftar())->keyBy('kode');

        $this->assertSame(['triwulan', 'triwulan'], [$daftar['12']['periode'], $daftar['12']['parameterPeriode']]);
        $this->assertSame(['triwulan', 'triwulan'], [$daftar['13']['periode'], $daftar['13']['parameterPeriode']]);
        // Laporan 14 per semester, dan halaman cetaknya menamai parameternya 'periode'.
        $this->assertSame(['semester', 'periode'], [$daftar['14']['periode'], $daftar['14']['parameterPeriode']]);
        $this->assertNull($daftar['4']['periode']);
    }

    public function test_pic_selalu_terkunci_ke_opd_sendiri(): void
    {
        Role::findOrCreate('user', 'web');
        $opdA = Opd::create(['nama' => 'DINAS UJI A']);
        $opdB = Opd::create(['nama' => 'DINAS UJI B']);
        $pic = User::factory()->create(['opd_id' => $opdA->id]);
        $pic->assignRole('user');

        $this->actingAs($pic)->get("/cetak/semua-form?opd_id={$opdB->id}&tahun=2026")
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $p) => $p->component('cetak/SemuaForm')
                ->where('opdId', $opdA->id)
                ->where('bolehTanpaOpd', false)
                ->has('opdOptions', 1)
                ->has('forms', 21)
                ->has('triwulanOptions', 4));
    }
}

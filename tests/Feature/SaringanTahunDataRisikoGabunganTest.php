<?php

namespace Tests\Feature;

use App\Models\IroPd;
use App\Models\IrsPd;
use App\Models\IrsPemda;
use App\Models\Opd;
use App\Models\PengaturanPemda;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Laman Data Risiko (IRS dan IRO) dulu hanya bisa disaring per perangkat
 * daerah, sehingga risiko semua tahun tampil bercampur, padahal ketiga laman
 * Form Input aslinya sudah disekat Tahun Dinilai Risiko. Pemilik memutuskan
 * (11 Desember 2026) laman gabungan ikut disekat, dengan bawaan Tahun Aktif.
 */
class SaringanTahunDataRisikoGabunganTest extends TestCase
{
    use RefreshDatabase;

    private function siapkan(): User
    {
        PengaturanPemda::current()->update(['tahun_penilaian' => 2026]);

        $opd = Opd::create(['nama' => 'DINAS UJI']);
        $admin = User::factory()->create(['opd_id' => $opd->id]);
        $admin->assignRole(Role::findOrCreate('admin', 'web'));

        foreach ([IrsPemda::class, IrsPd::class, IroPd::class] as $model) {
            foreach (['2025', '2026', '2026'] as $tahun) {
                $model::create([
                    'URAIAN RISIKO' => "Risiko {$tahun}",
                    'TAHUN DINILAI RISIKO' => $tahun,
                    'ENTITAS PD YANG MENILAI' => 'DINAS UJI',
                    'user_id' => $admin->id,
                ]);
            }
        }

        return $admin;
    }

    public function test_bawaan_hanya_tahun_aktif(): void
    {
        $admin = $this->siapkan();

        $this->actingAs($admin)->get('/data-risiko-gabungan')->assertOk()
            ->assertInertia(fn (Assert $p) => $p
                ->where('tahun', 2026)
                ->where('tahunOptions', [2026, 2025])
                ->has('irsPemda', 2)->has('irsPd', 2)->has('iroPd', 2));
    }

    public function test_tahun_lain_dan_semua_tahun(): void
    {
        $admin = $this->siapkan();

        $this->actingAs($admin)->get('/data-risiko-gabungan?tahun=2025')
            ->assertInertia(fn (Assert $p) => $p->where('tahun', 2025)
                ->has('irsPemda', 1)->has('irsPd', 1)->has('iroPd', 1));

        $this->actingAs($admin)->get('/data-risiko-gabungan?tahun=semua')
            ->assertInertia(fn (Assert $p) => $p->where('tahun', null)
                ->has('irsPemda', 3)->has('irsPd', 3)->has('iroPd', 3));
    }

    /** Nomor urut tetap sama dengan laman Form Input aslinya: dihitung per tahun. */
    public function test_nomor_urut_tidak_berubah_karena_saringan(): void
    {
        $admin = $this->siapkan();

        $this->actingAs($admin)->get('/data-risiko-gabungan?tahun=2025')
            ->assertInertia(fn (Assert $p) => $p->where('irsPemda.0.no', '01'));
        $this->actingAs($admin)->get('/data-risiko-gabungan')
            ->assertInertia(fn (Assert $p) => $p->where('irsPemda.0.no', '01')->where('irsPemda.1.no', '02'));
    }
}

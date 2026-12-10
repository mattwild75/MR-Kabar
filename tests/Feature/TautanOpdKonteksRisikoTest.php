<?php

namespace Tests\Feature;

use App\Models\KroPd;
use App\Models\KrsPd;
use App\Models\KrsPemda;
use App\Models\Opd;
use App\Models\User;
use App\Services\RujukanOpdService;
use App\Support\SebutanOpd;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Temuan R-08: kolom nama OPD di tabel konteks risiko kini punya tautan
 * ber-kunci asing ke tabel `opd` (krs_pemda_opd, krs_pd_opd, kro_pd_opd),
 * tanpa mengganti kolom namanya sendiri.
 */
class TautanOpdKonteksRisikoTest extends TestCase
{
    use RefreshDatabase;

    public function test_sel_daftar_dipecah_dan_penanda_kosong_dibuang(): void
    {
        $this->assertSame(['DINAS A', 'DINAS B'], SebutanOpd::pecah("> DINAS A\r\n> DINAS B\n\nDINAS A\n-\n> Tidak Ada Data"));
        $this->assertSame([], SebutanOpd::pecah(null));
    }

    public function test_menyimpan_baris_menautkan_setiap_nama_ke_opd(): void
    {
        $a = Opd::create(['nama' => 'DINAS A']);
        $b = Opd::create(['nama' => 'DINAS B']);

        $baris = KrsPemda::create([
            'PROGRAM PRIORITAS' => 'Program P1',
            'OPD PENANGGUNGJAWAB PROGRAM' => "DINAS A\nDINAS B",
            'OPD IK PROGRAM' => 'dinas a',
        ]);

        $tautan = DB::table('krs_pemda_opd')->where('baris_id', $baris->id)->orderBy('id')->get();
        // Urutan kolom mengikuti RujukanOpdService::TAUTAN (OPD IK PROGRAM lebih dulu).
        $this->assertSame([$a->id, $a->id, $b->id], $tautan->pluck('opd_id')->map(fn ($v) => (int) $v)->all());

        // Disunting: tautan lama diganti, bukan ditumpuk.
        $baris->update(['OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS B', 'OPD IK PROGRAM' => null]);
        $this->assertSame([$b->id], DB::table('krs_pemda_opd')->where('baris_id', $baris->id)->pluck('opd_id')->map(fn ($v) => (int) $v)->all());
    }

    public function test_opd_baru_dari_isian_ikut_tertaut_dan_baris_pd_juga(): void
    {
        $pic = User::factory()->create();
        // OpdSyncObserver membuat OPD yang belum terdaftar; tautan dipasang sesudahnya.
        $krs = KrsPd::create(['user_id' => $pic->id, 'PROGRAM PD' => 'P', 'OPD PENANGGUNG JAWAB KEGIATAN' => 'DINAS BARU']);
        $kro = KroPd::create(['user_id' => $pic->id, 'PROGRAM PD' => 'P', 'OPD PENANGGUNG JAWAB KEGIATAN' => 'DINAS BARU']);

        $id = Opd::where('nama', 'DINAS BARU')->value('id');
        $this->assertNotNull($id);
        $this->assertSame($id, (int) DB::table('krs_pd_opd')->where('baris_id', $krs->id)->value('opd_id'));
        $this->assertSame($id, (int) DB::table('kro_pd_opd')->where('baris_id', $kro->id)->value('opd_id'));
    }

    public function test_bangun_ulang_menangkap_tulisan_lewat_kueri_dan_melaporkan_nama_asing(): void
    {
        Opd::create(['nama' => 'DINAS A']);
        // Penulisan yang melewati model (migrasi, penyelaras) tidak memicu observer.
        DB::table('tbl_krs_pemda')->insert(['PROGRAM PRIORITAS' => 'P', 'OPD PENANGGUNGJAWAB PROGRAM' => "DINAS A\nDINAS SALAH KETIK"]);

        $ringkas = app(RujukanOpdService::class)->bangunUlang();

        $this->assertSame(['tautan' => 2, 'tidak_dikenal' => 1], $ringkas['krs_pemda_opd']);
        $asing = app(RujukanOpdService::class)->tidakDikenal();
        $this->assertCount(1, $asing);
        $this->assertSame('DINAS SALAH KETIK', $asing[0]->nama_tertulis);

        $this->artisan('rujukan:periksa')->expectsOutputToContain('1 nama tidak dikenal');
    }

    public function test_opd_yang_masih_dirujuk_tidak_bisa_dihapus(): void
    {
        $opd = Opd::create(['nama' => 'DINAS A']);
        $bebas = Opd::create(['nama' => 'DINAS TANPA RUJUKAN']);
        KrsPemda::create(['PROGRAM PRIORITAS' => 'P', 'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS A']);

        // Basis data sendiri yang menolak.
        try {
            DB::table('opd')->where('id', $opd->id)->delete();
            $this->fail('Kunci asing seharusnya menolak penghapusan OPD yang masih dirujuk.');
        } catch (QueryException) {
            $this->assertTrue(Opd::whereKey($opd->id)->exists());
        }

        // Lewat halaman: ditolak dengan pesan, bukan galat.
        $admin = User::factory()->create();
        $admin->assignRole(Role::findOrCreate('admin'));
        $this->actingAs($admin)->delete(route('keterangan-pendukung.opd.destroy', $opd))
            ->assertSessionHas('error');
        $this->assertTrue(Opd::whereKey($opd->id)->exists());

        $this->actingAs($admin)->delete(route('keterangan-pendukung.opd.destroy', $bebas))
            ->assertSessionHas('success');
        $this->assertFalse(Opd::whereKey($bebas->id)->exists());
    }

    public function test_awalan_kotak_centang_tidak_melahirkan_opd_palsu(): void
    {
        Opd::create(['nama' => 'DINAS A']);
        $baris = KrsPemda::create(['PROGRAM PRIORITAS' => 'P', 'OPD PENANGGUNGJAWAB PROGRAM' => "> DINAS A\n> DINAS BARU\n> Tidak Ada Data"]);

        $this->assertSame(['DINAS A', 'DINAS BARU'], Opd::orderBy('id')->pluck('nama')->all());
        $this->assertSame(0, DB::table('krs_pemda_opd')->where('baris_id', $baris->id)->whereNull('opd_id')->count());
    }

    public function test_hapus_permanen_baris_ikut_menghapus_tautannya(): void
    {
        Opd::create(['nama' => 'DINAS A']);
        $baris = KrsPemda::create(['PROGRAM PRIORITAS' => 'P', 'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS A']);

        $baris->delete();
        // Terhapus-lunak: tautan tetap, supaya pemulihan tidak kehilangannya.
        $this->assertSame(1, DB::table('krs_pemda_opd')->count());

        $baris->forceDelete();
        $this->assertSame(0, DB::table('krs_pemda_opd')->count());
    }
}

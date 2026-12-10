<?php

namespace Tests\Feature;

use App\Models\KroPd;
use App\Models\KrsPd;
use App\Models\KrsPemda;
use App\Models\Opd;
use App\Models\User;
use App\Services\HierarkiRisikoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Temuan R-09: hierarki disimpan sebagai teks berulang, jadi isian baru yang
 * hanya beda huruf besar-kecil, spasi, atau label nomor dari simpul yang sudah
 * ada dulu berdiri sebagai simpul kedua. Kini teks seperti itu disamakan ke
 * tulisan yang sudah tersimpan sebelum disimpan — data lama tidak disentuh.
 */
class SimpulTidakPecahDiTitikMasukTest extends TestCase
{
    use RefreshDatabase;

    private HierarkiRisikoService $hierarki;

    protected function setUp(): void
    {
        parent::setUp();
        $this->hierarki = app(HierarkiRisikoService::class);
    }

    private function pic(string $opd): User
    {
        return User::factory()->create(['opd_id' => Opd::create(['nama' => $opd])->id]);
    }

    public function test_isian_i_a_yang_beda_tulisan_disamakan_ke_simpul_yang_ada(): void
    {
        KrsPemda::create(['VISI' => 'Visi', 'MISI' => 'Mewujudkan Tata Kelola Yang Baik', 'SASARAN RPJMD' => 'Sasaran A', 'PROGRAM PRIORITAS' => 'Program P1']);

        [$data, $disamakan] = $this->hierarki->samakanTeksSimpul('krs_pemda', [
            'VISI' => 'Visi',
            'MISI' => 'Misi 3 : mewujudkan  tata kelola yang baik',
            'SASARAN RPJMD' => 'Sasaran Baru',
            'PROGRAM PRIORITAS' => 'Program P2',
        ]);

        $this->assertSame('Mewujudkan Tata Kelola Yang Baik', $data['MISI']);
        // Yang sudah persis sama, atau yang memang baru, tidak diubah.
        $this->assertSame('Visi', $data['VISI']);
        $this->assertSame('Sasaran Baru', $data['SASARAN RPJMD']);
        $this->assertCount(1, $disamakan);
        $this->assertStringContainsString('disamakan dengan', $this->hierarki->pesanPenyamaan($disamakan));
        $this->assertSame('', $this->hierarki->pesanPenyamaan([]));
    }

    public function test_tulisan_tertua_dipakai_dan_baris_yang_sedang_disunting_tidak_dihitung(): void
    {
        $lama = KrsPemda::create(['SASARAN RPJMD' => 'Sasaran Gizi', 'PROGRAM PRIORITAS' => 'P1']);
        KrsPemda::create(['SASARAN RPJMD' => 'SASARAN GIZI', 'PROGRAM PRIORITAS' => 'P2']);

        [$data] = $this->hierarki->samakanTeksSimpul('krs_pemda', ['SASARAN RPJMD' => 'sasaran gizi']);
        $this->assertSame('Sasaran Gizi', $data['SASARAN RPJMD']);

        // Menyunting baris tertua: pembandingnya hanya baris lain.
        [$data] = $this->hierarki->samakanTeksSimpul('krs_pemda', ['SASARAN RPJMD' => 'sasaran gizi'], null, $lama->id);
        $this->assertSame('SASARAN GIZI', $data['SASARAN RPJMD']);
    }

    public function test_ii_a_dan_iii_a_hanya_membandingkan_dengan_opd_sendiri(): void
    {
        $a = $this->pic('DINAS A');
        $b = $this->pic('DINAS B');
        KrsPd::create(['user_id' => $a->id, 'PROGRAM PD' => 'Program Kesehatan Masyarakat', 'SUBKEGIATAN PD' => 'S1']);
        KroPd::create(['user_id' => $a->id, 'PROGRAM PD' => 'Program X', 'KEGIATAN PD' => 'Kegiatan Penyuluhan']);

        [$milikA] = $this->hierarki->samakanTeksSimpul('krs_pd', ['PROGRAM PD' => 'program kesehatan masyarakat'], $a->id);
        [$milikB] = $this->hierarki->samakanTeksSimpul('krs_pd', ['PROGRAM PD' => 'program kesehatan masyarakat'], $b->id);
        [$kroA] = $this->hierarki->samakanTeksSimpul('kro_pd', ['KEGIATAN PD' => 'KEGIATAN PENYULUHAN'], $a->id);

        $this->assertSame('Program Kesehatan Masyarakat', $milikA['PROGRAM PD']);
        // OPD lain menomori dan menulis kegiatannya sendiri: tidak ikut disamakan.
        $this->assertSame('program kesehatan masyarakat', $milikB['PROGRAM PD']);
        $this->assertSame('Kegiatan Penyuluhan', $kroA['KEGIATAN PD']);
    }

    public function test_simpan_lewat_form_ii_a_tidak_memecah_simpul(): void
    {
        $pic = $this->pic('DINAS A');
        KrsPd::create(['user_id' => $pic->id, 'PROGRAM PD' => 'Program Kesehatan Masyarakat', 'SUBKEGIATAN PD' => 'S1', 'OPD PENANGGUNG JAWAB KEGIATAN' => 'DINAS A']);

        $this->actingAs($pic)->post(route('krs_pd.store'), [
            'PROGRAM PD' => 'PROGRAM KESEHATAN MASYARAKAT ',
            'SUBKEGIATAN PD' => 'S2',
            'OPD PENANGGUNG JAWAB KEGIATAN' => 'DINAS A',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertSame(['Program Kesehatan Masyarakat'], KrsPd::distinct()->pluck('PROGRAM PD')->all());
        $this->assertSame(2, KrsPd::count());
    }
}

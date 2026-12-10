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
 * Temuan R-16: aturan hierarki I_a / II_a / III_a dipindah dari tiga
 * controller kembar ke satu HierarkiRisikoService. Keluaran pohonnya sudah
 * dibuktikan identik byte-per-byte saat pemindahan; tes ini menjaga jalur
 * TULIS yang tidak tampak di prop halaman.
 */
class HierarkiRisikoServiceTest extends TestCase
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

    public function test_pohon_i_a_memisahkan_prioritas_dan_menggabungkan_non_prioritas(): void
    {
        KrsPemda::create(['VISI' => 'Visi', 'MISI' => 'Misi 1 : Misi A', 'TUJUAN RPJMD' => 'Tujuan A', 'SASARAN RPJMD' => 'Sasaran A', 'PROGRAM PRIORITAS' => 'Program P1', 'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS A']);
        KrsPemda::create(['VISI' => 'Visi', 'MISI' => 'Misi A', 'TUJUAN RPJMD' => 'Tujuan A', 'SASARAN RPJMD' => 'Sasaran A', 'PROGRAM PRIORITAS' => 'Program P2', 'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS A']);
        KrsPemda::create(['SASARAN RPJMD' => '', 'PROGRAM PRIORITAS' => 'Program Penunjang', 'IK PROGRAM' => 'IK 1', 'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS A']);
        KrsPemda::create(['SASARAN RPJMD' => 'Tidak Ada Data', 'PROGRAM PRIORITAS' => 'Program Penunjang', 'IK PROGRAM' => 'IK 1', 'OPD PENANGGUNGJAWAB PROGRAM' => "DINAS B\nDINAS A"]);

        $pohon = $this->hierarki->pohonKrsPemda(KrsPemda::orderBy('id')->get());

        $this->assertCount(2, $pohon);
        // Label lama "Misi 1 : " dibuang sehingga dua baris jatuh ke satu Misi.
        $this->assertCount(1, $pohon[0]['misis']);
        $this->assertSame(['1.1.1.1', '1.1.1.2'], array_column($pohon[0]['misis'][0]['tujuans'][0]['sasarans'][0]['programs'], 'kode'));

        $np = $pohon[1];
        $this->assertSame('NP.1', $np['kode']);
        $this->assertSame(['DINAS A', 'DINAS B'], $np['opd_daftar']);
        $this->assertSame('IK 1', $np['ik_program']);
    }

    public function test_kartu_non_prioritas_i_a_disimpan_sebagai_himpunan_baris(): void
    {
        $a = KrsPemda::create(['SASARAN RPJMD' => '', 'PROGRAM PRIORITAS' => 'Program Penunjang', 'IK PROGRAM' => 'IK 1', 'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS A']);
        KrsPemda::create(['SASARAN RPJMD' => '', 'PROGRAM PRIORITAS' => 'Program Penunjang', 'IK PROGRAM' => 'IK 1', 'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS A']);
        KrsPemda::create(['SASARAN RPJMD' => '', 'PROGRAM PRIORITAS' => 'Program Penunjang', 'IK PROGRAM' => 'IK 1', 'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS C']);

        $ringkas = $this->hierarki->selaraskanProgramNonPrioritas($a, [
            'SASARAN RPJMD' => '',
            'PROGRAM PRIORITAS' => 'Program Penunjang',
            'IK PROGRAM' => 'IK 1',
            'OPD PENANGGUNGJAWAB PROGRAM' => "DINAS A\nDINAS B",
        ]);

        $this->assertNotNull($ringkas);
        // A dipertahankan (id sama), rangkap A dan C dihapus-lunak, B dibuat.
        $sisa = KrsPemda::orderBy('id')->get();
        $this->assertSame(['DINAS A', 'DINAS B'], $sisa->pluck('OPD PENANGGUNGJAWAB PROGRAM')->all());
        $this->assertSame($a->id, $sisa->first()->id);
        $this->assertSame(2, KrsPemda::onlyTrashed()->count());

        // Baris tunggal biasa bukan kartu gabungan: pemanggil menyimpan sendiri.
        $this->assertNull($this->hierarki->selaraskanProgramNonPrioritas($a, [
            'SASARAN RPJMD' => '', 'PROGRAM PRIORITAS' => 'Program Penunjang',
            'IK PROGRAM' => 'IK 1', 'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS A',
        ]));
    }

    public function test_simpul_non_prioritas_tidak_menyentuh_program_prioritas_bernama_sama(): void
    {
        $pic = $this->pic('DINAS A');
        $lain = $this->pic('DINAS B');
        $prioritas = KrsPd::create(['user_id' => $pic->id, 'SASARAN RPJMD' => 'Sasaran A', 'PROGRAM PD' => 'Program X', 'SUBKEGIATAN PD' => 'Sub 1']);
        $np = KrsPd::create(['user_id' => $pic->id, 'SASARAN RPJMD' => '', 'PROGRAM PD' => 'Program X', 'SUBKEGIATAN PD' => 'Sub 2']);
        $milikLain = KrsPd::create(['user_id' => $lain->id, 'SASARAN RPJMD' => '', 'PROGRAM PD' => 'Program X', 'SUBKEGIATAN PD' => 'Sub 3']);

        $baris = $this->hierarki->barisSimpul('krs_pd', 'program_np', ['PROGRAM PD' => 'Program X'], $pic->id);
        $this->assertSame([$np->id], $baris->pluck('id')->values()->all());

        $this->hierarki->perbaruiSimpul('krs_pd', 'program_np', $baris, ['PROGRAM PD' => ' Program Y ', 'IK PROGRAM PD' => 'IK']);
        $this->assertSame('Program Y', $np->fresh()->{'PROGRAM PD'});
        $this->assertSame('Program X', $prioritas->fresh()->{'PROGRAM PD'});
        $this->assertSame('Program X', $milikLain->fresh()->{'PROGRAM PD'});
    }

    public function test_hapus_simpul_satu_batch_dan_pemeriksa_izin_dipanggil(): void
    {
        $pic = $this->pic('DINAS A');
        KroPd::create(['user_id' => $pic->id, 'SASARAN RENSTRA' => 'Sasaran R', 'PROGRAM PD' => 'Program X', 'KEGIATAN PD' => 'Keg 1', 'SUBKEGIATAN PD' => 'Sub 1']);
        KroPd::create(['user_id' => $pic->id, 'SASARAN RENSTRA' => 'Sasaran R', 'PROGRAM PD' => 'Program X', 'KEGIATAN PD' => 'Keg 2', 'SUBKEGIATAN PD' => 'Sub 2']);

        $baris = $this->hierarki->barisSimpul('kro_pd', 'program', ['SASARAN RENSTRA' => 'Sasaran R', 'PROGRAM PD' => 'Program X']);
        $diperiksa = 0;
        $this->hierarki->hapusSimpul($baris, function () use (&$diperiksa) {
            $diperiksa++;
        });

        $this->assertSame(2, $diperiksa);
        $this->assertSame(0, KroPd::count());
        $this->assertSame(1, KroPd::onlyTrashed()->distinct()->count('delete_batch'));
    }

    public function test_ambil_data_dari_krs_pd_tidak_menggandakan_dan_hanya_milik_sendiri(): void
    {
        $pic = $this->pic('DINAS A');
        $lain = $this->pic('DINAS B');
        KrsPd::create(['user_id' => $pic->id, 'SASARAN STRATEGIS PD' => 'Sasaran S', 'PROGRAM PD' => 'Program X', 'KEGIATAN PD' => 'Keg', 'SUBKEGIATAN PD' => 'Sub 1', 'IK SUBKEGIATAN PD' => 'IK Sub', 'OPD PENANGGUNG JAWAB KEGIATAN' => 'DINAS A']);
        KrsPd::create(['user_id' => $lain->id, 'SASARAN STRATEGIS PD' => 'Sasaran S', 'PROGRAM PD' => 'Program X', 'KEGIATAN PD' => 'Keg', 'SUBKEGIATAN PD' => 'Sub 9']);

        $this->assertSame(1, $this->hierarki->ambilDariKrsPd($pic, false));
        $this->assertSame(0, $this->hierarki->ambilDariKrsPd($pic, false));

        $baru = KroPd::sole();
        $this->assertSame('Sasaran S', $baru->{'SASARAN RENSTRA'});
        $this->assertSame('IK Sub', $baru->{'IK SUBKEGIATAN PD'});
        $this->assertSame('DINAS A', $baru->{'OPD PENANGGUNG JAWAB KEGIATAN'});
        $this->assertSame($pic->id, (int) $baru->user_id);
    }

    public function test_peta_program_mengambil_kemunculan_pertama_dan_mengabaikan_sentinel(): void
    {
        KrsPemda::create(['SASARAN RPJMD' => 'S', 'PROGRAM PRIORITAS' => 'Program Stunting dan Gizi', 'IK PROGRAM' => 'IK pertama']);
        KrsPemda::create(['SASARAN RPJMD' => 'S', 'PROGRAM PRIORITAS' => 'Program Stunting Dan Gizi', 'IK PROGRAM' => 'IK kedua']);
        KrsPemda::create(['SASARAN RPJMD' => 'S', 'PROGRAM PRIORITAS' => 'Tidak Ada Data', 'IK PROGRAM' => 'x']);

        $peta = $this->hierarki->petaProgram1a();

        $this->assertSame(['program stunting dan gizi'], array_keys($peta));
        $this->assertSame('IK pertama', $peta['program stunting dan gizi']['ik']);
    }
}

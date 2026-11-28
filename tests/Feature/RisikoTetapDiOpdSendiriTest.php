<?php

namespace Tests\Feature;

use App\Models\Opd;
use App\Models\User;
use App\Services\KroIroPdSyncService;
use App\Services\KrsIrsPdSyncService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Tabel gabungan KRS-IRS PD dan KRO-IRO PD menempelkan risiko ke baris
 * konteks lewat TEKS: Sasaran untuk IRS, Kegiatan untuk IRO. Teks itu banyak
 * yang sama persis antar OPD — Sasaran "Meningkatnya akuntabilitas kinerja dan
 * keuangan" dipakai 33 OPD dalam Renstra 2025-2029, Kegiatan penunjang seperti
 * "Administrasi Keuangan Perangkat Daerah" dipakai semua OPD.
 *
 * Dulu risiko satu OPD ikut menempel ke baris OPD lain yang teksnya sama, dan
 * karena `opd_id` baris gabungan diambil dari baris konteksnya, PIC OPD lain
 * itu ikut melihatnya. Baris KRO juga mengambil Tujuan/Sasaran dari baris KRS
 * PERTAMA yang teksnya sama, milik OPD mana pun.
 *
 * Yang harus tetap benar:
 *   1. Risiko IRS hanya menempel ke KRS OPD pemilik risikonya.
 *   2. Risiko IRO hanya menempel ke KRO OPD pemilik risikonya.
 *   3. Baris KRO mengambil Tujuan/Sasaran dari KRS OPD-nya sendiri.
 *   4. Dua OPD yang Sasarannya berkode sama tidak berbagi nomor program.
 *   5. Bila OPD pemilik risiko tak diketahui, pencocokan kembali ke teks saja.
 *   6. Risiko IRO hanya menempel ke KRO tahun yang sama dengan tahun risiko
 *      itu dinilai: risiko 2025 tidak pindah ke Kegiatan bernama sama di KRO 2026.
 */
class RisikoTetapDiOpdSendiriTest extends TestCase
{
    use RefreshDatabase;

    private const SASARAN = 'Meningkatnya akuntabilitas kinerja dan keuangan';

    private const KEGIATAN = 'Administrasi Keuangan Perangkat Daerah';

    protected function setUp(): void
    {
        parent::setUp();

        // Induk Pemda yang sudah berkode, seperti hasil KrsIrsSyncService pada
        // data sungguhan — dari sinilah kode Tujuan/Sasaran PD bermula.
        DB::table('tbl_krs_irs_pemda')->insert([
            'VISI' => 'Visi',
            'MISI' => 'Misi 5 : Misi uji',
            'TUJUAN_RPJMD' => 'Tujuan 5.1 : Tujuan RPJMD uji',
            'SASARAN_RPJMD' => 'Sasaran 5.1.1 : Meningkatkan Kualitas Layanan Pemerintah',
        ]);
    }

    private function pic(string $opd): User
    {
        return User::factory()->create(['opd_id' => Opd::create(['nama' => $opd])->id]);
    }

    private function krs(User $pemilik, string $tujuan): void
    {
        DB::table('tbl_krs_pd')->insert([
            'user_id' => $pemilik->id,
            'PERIODE PENILAIAN' => '2025-2029',
            'SASARAN RPJMD' => 'Meningkatkan Kualitas Layanan Pemerintah',
            'TUJUAN STRATEGIS PD' => $tujuan,
            'SASARAN STRATEGIS PD' => self::SASARAN,
            'PROGRAM PD' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
            'KEGIATAN PD' => self::KEGIATAN,
            'SUBKEGIATAN PD' => 'Penyediaan Gaji dan Tunjangan ASN',
            'OPD PENANGGUNG JAWAB KEGIATAN' => $pemilik->opd->nama,
        ]);
    }

    private function kro(User $pemilik, string $program = 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota', string $tahun = '2026'): void
    {
        DB::table('tbl_kro_pd')->insert([
            'user_id' => $pemilik->id,
            'TAHUN PENILAIAN' => $tahun,
            'SASARAN RENSTRA' => self::SASARAN,
            'PROGRAM PD' => $program,
            'KEGIATAN PD' => self::KEGIATAN,
            'SUBKEGIATAN PD' => 'Penyediaan Gaji dan Tunjangan ASN',
            'OPD PENANGGUNG JAWAB KEGIATAN' => $pemilik->opd->nama,
        ]);
    }

    private function risiko(string $tabel, User $pemilik, string $uraian, ?string $tahun = null): void
    {
        DB::table($tabel)->insert([
            'user_id' => $pemilik->id,
            'TAHUN DINILAI RISIKO' => $tahun,
            $tabel === 'tbl_irs_pd' ? 'SASARAN RENSTRA' : 'KEGIATAN PD' => $tabel === 'tbl_irs_pd' ? self::SASARAN : self::KEGIATAN,
            'URAIAN RISIKO' => $uraian,
        ]);
    }

    /** @return array<string, list<string|null>> nama OPD baris gabungan => uraian risiko yang menempel */
    private function risikoPerOpd(string $tabel): array
    {
        $hasil = [];
        foreach (DB::table($tabel)->orderBy('id')->get() as $baris) {
            $hasil[$baris->OPD_PENANGGUNGJAWAB_KEGIATAN][] = $baris->URAIAN_RISIKO;
        }

        return $hasil;
    }

    public function test_risiko_irs_tidak_menempel_ke_sasaran_bertulisan_sama_milik_opd_lain(): void
    {
        $dkp = $this->pic('DINAS KELAUTAN DAN PERIKANAN');
        $dprk = $this->pic('SEKRETARIAT DPRK');
        $this->krs($dkp, 'Tujuan DKP');
        $this->krs($dprk, 'Tujuan DPRK');
        $this->risiko('tbl_irs_pd', $dkp, 'Risiko milik DKP');

        app(KrsIrsPdSyncService::class)->syncNow();

        $this->assertSame([
            'DINAS KELAUTAN DAN PERIKANAN' => ['Risiko milik DKP'],
            'SEKRETARIAT DPRK' => [null],
        ], $this->risikoPerOpd('tbl_krs_irs_pd'));
    }

    public function test_risiko_iro_tidak_menempel_ke_kegiatan_bertulisan_sama_milik_opd_lain(): void
    {
        $dkp = $this->pic('DINAS KELAUTAN DAN PERIKANAN');
        $dprk = $this->pic('SEKRETARIAT DPRK');
        $this->kro($dkp);
        $this->kro($dprk);
        $this->risiko('tbl_iro_pd', $dkp, 'Risiko milik DKP');
        $this->risiko('tbl_iro_pd', $dprk, 'Risiko milik DPRK');

        app(KroIroPdSyncService::class)->syncNow();

        $this->assertSame([
            'DINAS KELAUTAN DAN PERIKANAN' => ['Risiko milik DKP'],
            'SEKRETARIAT DPRK' => ['Risiko milik DPRK'],
        ], $this->risikoPerOpd('tbl_kro_iro_pd'));
    }

    public function test_kro_mengambil_tujuan_dan_sasaran_dari_krs_opd_sendiri(): void
    {
        $dkp = $this->pic('DINAS KELAUTAN DAN PERIKANAN');
        $dprk = $this->pic('SEKRETARIAT DPRK');
        // Baris KRS DKP lebih dulu: dulu itulah yang dipakai untuk semua OPD.
        $this->krs($dkp, 'Tujuan DKP');
        $this->krs($dprk, 'Tujuan DPRK');
        $this->kro($dprk);

        app(KrsIrsPdSyncService::class)->syncNow();
        app(KroIroPdSyncService::class)->syncNow();

        $krsDprk = DB::table('tbl_krs_irs_pd')->where('opd_id', $dprk->opd_id)->first();
        $kro = DB::table('tbl_kro_iro_pd')->first();

        $this->assertSame($krsDprk->TUJUAN_STRATEGIS_PD, $kro->TUJUAN_STRATEGIS_PD);
        $this->assertSame($krsDprk->SASARAN_STRATEGIS_PD, $kro->SASARAN_STRATEGIS_PD);
        $this->assertStringEndsWith(': Tujuan DPRK', $kro->TUJUAN_STRATEGIS_PD);

        preg_match('/^Sasaran\s+([\d.]+)\s*:/', $krsDprk->SASARAN_STRATEGIS_PD, $kode);
        $this->assertStringStartsWith("Program {$kode[1]}.", $kro->PROGRAM_PD, 'kode program harus menurun dari Sasaran OPD sendiri');
    }

    public function test_dua_opd_dengan_kode_sasaran_sama_tidak_berbagi_nomor_program(): void
    {
        $dkp = $this->pic('DINAS KELAUTAN DAN PERIKANAN');
        $dprk = $this->pic('SEKRETARIAT DPRK');
        // Tujuan dan Sasaran bertulisan sama: hierarki KRS menyatukannya ke
        // satu kode, jadi kedua baris KRO menurun dari kode Sasaran yang sama.
        $this->krs($dkp, 'Tujuan Bersama');
        $this->krs($dprk, 'Tujuan Bersama');
        $this->kro($dkp, 'Program Satu');
        $this->kro($dprk, 'Program Dua');

        app(KrsIrsPdSyncService::class)->syncNow();
        app(KroIroPdSyncService::class)->syncNow();

        $kode = DB::table('tbl_kro_iro_pd')->orderBy('id')->pluck('PROGRAM_PD')
            ->map(fn ($label) => preg_replace('/\s*:.*$/s', '', $label))
            ->all();

        $this->assertCount(2, array_unique($kode), 'dua program berbeda tidak boleh bernomor sama: '.implode(', ', $kode));
    }

    public function test_risiko_tanpa_opd_pemilik_tetap_dicocokkan_lewat_teks(): void
    {
        $dkp = $this->pic('DINAS KELAUTAN DAN PERIKANAN');
        $superAdmin = User::factory()->create(['opd_id' => null]);
        $this->krs($dkp, 'Tujuan DKP');
        $this->risiko('tbl_irs_pd', $superAdmin, 'Risiko isian Super Admin');

        app(KrsIrsPdSyncService::class)->syncNow();

        $this->assertSame([
            'DINAS KELAUTAN DAN PERIKANAN' => ['Risiko isian Super Admin'],
        ], $this->risikoPerOpd('tbl_krs_irs_pd'));
    }

    public function test_risiko_iro_hanya_menempel_ke_kro_tahun_yang_sama(): void
    {
        $dkp = $this->pic('DINAS KELAUTAN DAN PERIKANAN');
        $this->kro($dkp, 'Program 2025', '2025');
        $this->kro($dkp, 'Program 2026', '2026');
        $this->risiko('tbl_iro_pd', $dkp, 'Risiko dinilai 2025', '2025');

        app(KroIroPdSyncService::class)->syncNow();

        $perProgram = DB::table('tbl_kro_iro_pd')->orderBy('id')->get()
            ->mapWithKeys(fn ($b) => [preg_replace('/^.*:\s*/', '', $b->PROGRAM_PD) => $b->URAIAN_RISIKO])
            ->all();

        $this->assertSame(['Program 2025' => 'Risiko dinilai 2025', 'Program 2026' => null], $perProgram);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Opd;
use App\Models\User;
use App\Services\PenyelarasRpjmdService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Penyelarasan 1a KRS Pemda dengan RPJMD versi final V13 (keputusan pemilik
 * 4 Desember 2026) beserta rantainya: teks sasaran di risiko dan PKPT, baris 1a
 * yang dipakai ulang/ditambah/dihapus lunak, serta KRS PD dan KRO PD yang
 * mengikuti penggolongan prioritas baru (aturan 28 November 2026).
 */
class PenyelarasanRpjmdV13Test extends TestCase
{
    use RefreshDatabase;

    private const LAMA = 'Meningkatkan Kesehatan Masyarakat';

    private const BARU = 'Meningkatnya Kesehatan Masyarakat';

    private const OPD = 'DINAS KESEHATAN';

    /** @return array<string, string|null> */
    private function baris1a(?string $sasaran, ?string $program, ?string $ik, ?string $target = null): array
    {
        return [
            'SASARAN RPJMD' => $sasaran, 'PERIODE PENILAIAN' => '2025-2029', 'PROGRAM PRIORITAS' => $program,
            'IK PROGRAM' => $ik, 'TARGET IK PROGRAM' => $target, 'OPD PENANGGUNGJAWAB PROGRAM' => $program ? self::OPD : null,
        ];
    }

    /** @return array<string, mixed> */
    private function barisPd(int $user, string $program, ?string $sasaranRpjmd, ?string $tujuanPd, ?string $sasaranPd, string $kegiatan = 'Kegiatan', string $sub = 'Sub'): array
    {
        return [
            'user_id' => $user, 'PERIODE PENILAIAN' => '2025-2029', 'OPD PENANGGUNG JAWAB KEGIATAN' => self::OPD,
            'SASARAN RPJMD' => $sasaranRpjmd, 'TUJUAN STRATEGIS PD' => $tujuanPd, 'SASARAN STRATEGIS PD' => $sasaranPd,
            'PROGRAM PD' => $program, 'KEGIATAN PD' => $kegiatan, 'SUBKEGIATAN PD' => $sub,
        ];
    }

    public function test_seluruh_rantai_mengikuti_rpjmd_v13(): void
    {
        $pic = User::factory()->create(['opd_id' => Opd::create(['nama' => self::OPD])->id]);

        $idA = DB::table('tbl_krs_pemda')->insertGetId($this->baris1a(self::LAMA, 'Program A', 'Indikator A1', '70'));
        $idB = DB::table('tbl_krs_pemda')->insertGetId($this->baris1a(null, 'Program B', 'Indikator B1'));
        $idC = DB::table('tbl_krs_pemda')->insertGetId($this->baris1a(self::LAMA, 'Program C', 'Indikator C1'));
        $idD = DB::table('tbl_krs_pemda')->insertGetId($this->baris1a(self::LAMA, 'Program D', 'Indikator D1'));
        $idS = DB::table('tbl_krs_pemda')->insertGetId($this->baris1a(self::LAMA, null, null));

        DB::table('tbl_irs_pemda')->insert(['SASARAN RPJMD' => self::LAMA, 'URAIAN RISIKO' => 'Risiko pemda']);
        $periode = DB::table('pkpt_periode')->insertGetId(['tahun_pkpt' => 2026, 'tahun_dasar_risiko' => 2025]);
        $areaA = DB::table('pkpt_area_pengawasan')->insertGetId(['periode_id' => $periode, 'kelompok' => 'program_prioritas', 'nama' => 'Program A', 'tujuan_sasaran' => self::LAMA, 'krs_pemda_id' => $idA]);
        $areaB = DB::table('pkpt_area_pengawasan')->insertGetId(['periode_id' => $periode, 'kelompok' => 'program_prioritas', 'nama' => 'Program B', 'krs_pemda_id' => $idB]);
        $areaD = DB::table('pkpt_area_pengawasan')->insertGetId(['periode_id' => $periode, 'kelompok' => 'program_prioritas', 'nama' => 'Program D', 'krs_pemda_id' => $idD]);

        // KRS PD: Program C menempel di dua Sasaran PD; di SPD2 ia satu-satunya program.
        $c1 = DB::table('tbl_krs_pd')->insertGetId($this->barisPd($pic->id, 'Program C', self::LAMA, 'TPD1', 'SPD1'));
        $a1 = DB::table('tbl_krs_pd')->insertGetId($this->barisPd($pic->id, 'Program A', self::LAMA, 'TPD1', 'SPD1'));
        $c2 = DB::table('tbl_krs_pd')->insertGetId($this->barisPd($pic->id, 'Program C', self::LAMA, 'TPD2', 'SPD2'));
        // Program B dulu dilepas (non-prioritas) dan Sasaran PD-nya dijaga baris penanda.
        $b1 = DB::table('tbl_krs_pd')->insertGetId($this->barisPd($pic->id, 'Program B', null, null, null, 'Kegiatan B', 'Sub B'));
        $penanda = DB::table('tbl_krs_pd')->insertGetId(['user_id' => $pic->id, 'PERIODE PENILAIAN' => '2025-2029',
            'SASARAN RPJMD' => self::LAMA, 'TUJUAN STRATEGIS PD' => 'Tujuan PD Tiga', 'SASARAN STRATEGIS PD' => 'Sasaran PD Tiga']);
        $kroC = DB::table('tbl_kro_pd')->insertGetId(['user_id' => $pic->id, 'TAHUN PENILAIAN' => '2026', 'SASARAN RENSTRA' => 'SPD1', 'PROGRAM PD' => 'Program C', 'KEGIATAN PD' => 'Kegiatan', 'SUBKEGIATAN PD' => 'Sub']);
        $kroB = DB::table('tbl_kro_pd')->insertGetId(['user_id' => $pic->id, 'TAHUN PENILAIAN' => '2026', 'SASARAN RENSTRA' => null, 'PROGRAM PD' => 'Program B', 'KEGIATAN PD' => 'Kegiatan B', 'SUBKEGIATAN PD' => 'Sub B']);
        // KRO 2025 isian OPD: Sasaran berpenomoran dan Program beda kapital. Sesudah baris 2026
        // disambung, keduanya bertemu di simpul yang sama dan harus disatukan.
        $kro2025 = DB::table('tbl_kro_pd')->insertGetId(['user_id' => $pic->id, 'TAHUN PENILAIAN' => '2025', 'SASARAN RENSTRA' => '1.2 Sasaran PD Tiga', 'PROGRAM PD' => 'PROGRAM B', 'KEGIATAN PD' => 'Kegiatan B', 'SUBKEGIATAN PD' => 'Sub B']);

        // Urutan naskah berbeda dari urutan baris lama: Program E sisip sesudah A.
        $target = [
            $this->baris1a(self::BARU, 'Program A', 'Indikator A1', '80'),
            $this->baris1a(self::BARU, 'Program E', 'Indikator E1'),
            $this->baris1a(self::BARU, 'Program B', 'Indikator B1'),
            $this->baris1a(null, 'Program C', 'Indikator C1'),
        ];
        $konteks = ['opd' => [self::OPD => [
            'krs' => [[
                'sasaran_rpjmd' => self::LAMA,
                'tujuan' => ['teks' => 'Tujuan PD Tiga', 'ik' => 'IK Tujuan', 'baseline' => '1', 'target' => '2', 'satuan' => 'Persen'],
                'sasaran' => [['teks' => 'Sasaran PD Tiga', 'ik' => 'IK Sasaran', 'baseline' => '3', 'target' => '4', 'satuan' => 'Persen',
                    'program' => [['teks' => 'Program B', 'kegiatan' => [['teks' => 'Kegiatan B', 'sub' => [['teks' => 'Sub B']]]]]]]],
            ]],
            'kro' => [['sasaran_renstra' => 'sasaran pd tiga', 'program' => [['teks' => 'Program B', 'kegiatan' => [['teks' => 'Kegiatan B', 'sub' => [['teks' => 'Sub B']]]]]]]],
        ]]];

        $hitung = app(PenyelarasRpjmdService::class)->selaraskan($target, [self::LAMA => self::BARU], $konteks);

        // 1a: baris target menempati ID hidup menurut urutan naskah (kode hierarki diberikan menurut
        // urutan ID); ID hidup yang tidak terpakai dihapus lunak.
        $hidup = DB::table('tbl_krs_pemda')->whereNull('deleted_at')->orderBy('id')->get();
        $this->assertSame([$idA, $idB, $idC, $idD], $hidup->pluck('id')->map(fn ($id) => (int) $id)->all());
        $this->assertSame(['Program A', 'Program E', 'Program B', 'Program C'], $hidup->pluck('PROGRAM PRIORITAS')->all());
        $this->assertSame([self::BARU, self::BARU, self::BARU, null], $hidup->pluck('SASARAN RPJMD')->all());
        $this->assertSame('80', $hidup->first()->{'TARGET IK PROGRAM'});
        $this->assertNotNull(DB::table('tbl_krs_pemda')->find($idS)->deleted_at);
        $this->assertSame(['Sasaran 1.1.1 : '.self::BARU], DB::table('tbl_krs_irs_pemda')
            ->where('SASARAN_RPJMD', 'like', 'Sasaran %')->distinct()->pluck('SASARAN_RPJMD')->all());

        // Rujukan: risiko dan salinan sasaran PKPT ikut; area PKPT mengikuti programnya ke ID barunya,
        // dan dilepas bila programnya tidak ada lagi.
        $this->assertSame(self::BARU, DB::table('tbl_irs_pemda')->value('SASARAN RPJMD'));
        $this->assertSame($idA, (int) DB::table('pkpt_area_pengawasan')->find($areaA)->krs_pemda_id);
        $this->assertSame(self::BARU, DB::table('pkpt_area_pengawasan')->find($areaA)->tujuan_sasaran);
        $this->assertSame($idC, (int) DB::table('pkpt_area_pengawasan')->find($areaB)->krs_pemda_id);
        $this->assertNull(DB::table('pkpt_area_pengawasan')->find($areaD)->krs_pemda_id);

        // KRS PD: Program C dilepas; SPD2 dijaga baris penanda baru; SPD1 tidak perlu penanda.
        $this->assertNull(DB::table('tbl_krs_pd')->find($c1)->{'SASARAN STRATEGIS PD'});
        $this->assertNull(DB::table('tbl_krs_pd')->find($c2)->{'SASARAN RPJMD'});
        $this->assertSame(self::BARU, DB::table('tbl_krs_pd')->find($a1)->{'SASARAN RPJMD'});
        $this->assertSame(1, DB::table('tbl_krs_pd')->whereNull('deleted_at')->whereNull('PROGRAM PD')->where('SASARAN STRATEGIS PD', 'SPD2')->count());
        $this->assertSame(0, DB::table('tbl_krs_pd')->whereNull('deleted_at')->whereNull('PROGRAM PD')->where('SASARAN STRATEGIS PD', 'SPD1')->count());

        // KRS PD: Program B disambung kembali dari Renstra asal; penandanya tidak diperlukan lagi.
        $b = DB::table('tbl_krs_pd')->find($b1);
        $this->assertSame(self::BARU, $b->{'SASARAN RPJMD'});
        $this->assertSame('Sasaran PD Tiga', $b->{'SASARAN STRATEGIS PD'});
        $this->assertSame('IK Tujuan', $b->{'IK TUJUAN STRATEGIS PD'});
        $this->assertNotNull(DB::table('tbl_krs_pd')->find($penanda)->deleted_at);

        // KRO PD 2026: C dilepas, B disambung dengan tulisan Sasaran PD yang dipakai OPD itu.
        $this->assertNull(DB::table('tbl_kro_pd')->find($kroC)->{'SASARAN RENSTRA'});
        $this->assertSame('Sasaran PD Tiga', DB::table('tbl_kro_pd')->find($kroB)->{'SASARAN RENSTRA'});

        // Simpul lintas tahun disatukan: Sasaran Renstra mengikuti tulisan KRS, Program satu tulisan.
        $this->assertSame('Sasaran PD Tiga', DB::table('tbl_kro_pd')->find($kro2025)->{'SASARAN RENSTRA'});
        $this->assertSame(1, DB::table('tbl_kro_pd')->whereIn('id', [$kroB, $kro2025])->pluck('PROGRAM PD')->unique()->count());
        $this->assertSame(1, $hitung['simpul_disatukan:tbl_kro_pd.SASARAN RENSTRA']);
        $this->artisan('hierarki:periksa', ['--tabel' => 'tbl_kro_pd'])->assertSuccessful();
        $this->artisan('hierarki:periksa', ['--tabel' => 'tbl_krs_pd'])->assertSuccessful();

        $this->assertSame(1, $hitung['program_jadi_non_prioritas']);
        $this->assertSame(1, $hitung['program_jadi_prioritas']);
        $this->assertSame(0, $hitung['krs_pemda_ditambah']);
        $this->assertSame(1, $hitung['krs_pemda_dihapus_lunak']);
        $this->assertSame([1, 1, 1], [$hitung['pkpt_rujukan_tetap'], $hitung['pkpt_rujukan_dipindah'], $hitung['pkpt_rujukan_dikosongkan']]);
    }

    public function test_tanpa_data_lama_tidak_mengubah_apa_pun(): void
    {
        (require database_path('migrations/2026_12_04_000001_selaraskan_krs_pemda_dengan_rpjmd_v13.php'))->up();

        $this->assertSame(0, DB::table('tbl_krs_pemda')->count());
    }
}

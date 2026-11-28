<?php

namespace Tests\Feature;

use App\Models\Opd;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Program Non-Prioritas KRS PD 2025-2029 dan KRO PD 2026 mengikuti I_a KRS
 * Pemda (migrasi 2026_11_28_000003). Sasaran yang semua programnya
 * non-prioritas tetap tampil lewat satu baris penanda tanpa Program.
 */
class ProgramNonPrioritasPdTest extends TestCase
{
    use RefreshDatabase;

    private function jalankanMigrasi(): void
    {
        (require database_path('migrations/2026_11_28_000003_program_non_prioritas_pd_ikut_pemda.php'))->up();
    }

    private function krs(User $pic, string $sasaran, string $program): void
    {
        DB::table('tbl_krs_pd')->insert([
            'user_id' => $pic->id,
            'PERIODE PENILAIAN' => '2025-2029',
            'SASARAN RPJMD' => 'Meningkatkan Kesehatan Masyarakat',
            'TUJUAN STRATEGIS PD' => 'Tujuan Dinkes',
            'SASARAN STRATEGIS PD' => $sasaran,
            'IK SASARAN STRATEGIS PD' => "IK {$sasaran}",
            'PROGRAM PD' => $program,
            'KEGIATAN PD' => 'Kegiatan',
            'SUBKEGIATAN PD' => 'Sub',
            'OPD PENANGGUNG JAWAB KEGIATAN' => 'DINAS KESEHATAN',
        ]);
    }

    public function test_program_non_prioritas_pemda_dilepas_dan_sasarannya_tetap_tampil(): void
    {
        DB::table('tbl_krs_pemda')->insert([
            ['SASARAN RPJMD' => 'Meningkatkan Kesehatan Masyarakat', 'PROGRAM PRIORITAS' => 'Program Pemenuhan Upaya Kesehatan'],
            ['SASARAN RPJMD' => null, 'PROGRAM PRIORITAS' => 'Program Peningkatan Kapasitas Sumber Daya Manusia Kesehatan'],
        ]);
        $pic = User::factory()->create(['opd_id' => Opd::create(['nama' => 'DINAS KESEHATAN'])->id]);

        $this->krs($pic, 'Sasaran Campuran', 'Program Pemenuhan Upaya Kesehatan');
        $this->krs($pic, 'Sasaran Campuran', 'Program Peningkatan Kapasitas Sumber Daya Manusia Kesehatan');
        $this->krs($pic, 'Sasaran SDM', 'Program Peningkatan Kapasitas Sumber Daya Manusia Kesehatan');
        DB::table('tbl_kro_pd')->insert([
            'user_id' => $pic->id, 'TAHUN PENILAIAN' => '2026', 'SASARAN RENSTRA' => 'Sasaran SDM',
            'PROGRAM PD' => 'PROGRAM PENINGKATAN KAPASITAS SUMBER DAYA MANUSIA KESEHATAN', 'KEGIATAN PD' => 'Kegiatan',
        ]);

        $this->jalankanMigrasi();

        // Prioritas tetap di bawah sasarannya; non-prioritas kehilangan Sasaran RPJMD.
        $this->assertSame('Sasaran Campuran', DB::table('tbl_krs_pd')->where('PROGRAM PD', 'Program Pemenuhan Upaya Kesehatan')->value('SASARAN STRATEGIS PD'));
        $this->assertSame(2, DB::table('tbl_krs_pd')->where('PROGRAM PD', 'like', '%Sumber Daya Manusia%')->whereNull('SASARAN RPJMD')->count());

        // Sasaran SDM kehilangan semua programnya -> satu baris penanda, beserta indikatornya.
        $penanda = DB::table('tbl_krs_pd')->whereNull('PROGRAM PD')->get();
        $this->assertCount(1, $penanda);
        $this->assertSame('Sasaran SDM', $penanda[0]->{'SASARAN STRATEGIS PD'});
        $this->assertSame('IK Sasaran SDM', $penanda[0]->{'IK SASARAN STRATEGIS PD'});

        // KRO 2026 ikut non-prioritas (nama dicocokkan tanpa beda kapital).
        $this->assertNull(DB::table('tbl_kro_pd')->value('SASARAN RENSTRA'));

        // Tabel gabungan: penanda tetap membawa Sasaran, tanpa label Program.
        $gabungan = DB::table('tbl_krs_irs_pd')->whereNull('PROGRAM_PD')->first();
        $this->assertNotNull($gabungan);
        $this->assertStringEndsWith(': Sasaran SDM', $gabungan->SASARAN_STRATEGIS_PD);
    }
}

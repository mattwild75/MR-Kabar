<?php

namespace Tests\Feature;

use App\Models\Opd;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Migrasi 2026_11_28_000004 menyatukan simpul KRS PD/KRO PD yang pecah antara
 * baris lama berpenomoran dan baris hasil seeding, tanpa memutus tautan
 * risiko yang merujuk teks lamanya.
 */
class SimpulPecahKrsKroPdTest extends TestCase
{
    use RefreshDatabase;

    public function test_awalan_nomor_dibuang_dan_risiko_ikut_pindah(): void
    {
        $pic = User::factory()->create(['opd_id' => Opd::create(['nama' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG'])->id]);
        $lain = User::factory()->create(['opd_id' => Opd::create(['nama' => 'DINAS LAIN'])->id]);

        DB::table('tbl_krs_pd')->insert([
            ['user_id' => $pic->id, 'SASARAN STRATEGIS PD' => 'Meningkatnya Kemantapan Jalan', 'PROGRAM PD' => 'Program Jalan'],
        ]);
        DB::table('tbl_kro_pd')->insert([
            ['user_id' => $pic->id, 'TAHUN PENILAIAN' => '2025', 'SASARAN RENSTRA' => 'meningkatnya kemantapan jalan', 'PROGRAM PD' => 'Program Jalan', 'KEGIATAN PD' => '9.1 Penyelenggaraan Jalan Kabupaten/Kota'],
            ['user_id' => $pic->id, 'TAHUN PENILAIAN' => '2026', 'SASARAN RENSTRA' => 'Meningkatnya Kemantapan Jalan', 'PROGRAM PD' => 'Program Jalan', 'KEGIATAN PD' => 'Penyelenggaraan Jalan Kabupaten/Kota'],
        ]);
        DB::table('tbl_iro_pd')->insert([
            ['user_id' => $pic->id, 'TAHUN DINILAI RISIKO' => '2025', 'KEGIATAN PD' => '9.1 Penyelenggaraan Jalan Kabupaten/Kota', 'URAIAN RISIKO' => 'Risiko PUPR'],
            ['user_id' => $lain->id, 'TAHUN DINILAI RISIKO' => '2025', 'KEGIATAN PD' => '9.1 Penyelenggaraan Jalan Kabupaten/Kota', 'URAIAN RISIKO' => 'Risiko OPD lain'],
        ]);

        (require database_path('migrations/2026_11_28_000004_satukan_simpul_pecah_krs_kro_pd.php'))->up();

        $this->assertSame(['Penyelenggaraan Jalan Kabupaten/Kota'], DB::table('tbl_kro_pd')->distinct()->pluck('KEGIATAN PD')->all());
        // Sasaran Renstra mengikuti tulisan Sasaran Strategis PD di KRS.
        $this->assertSame(['Meningkatnya Kemantapan Jalan'], DB::table('tbl_kro_pd')->distinct()->pluck('SASARAN RENSTRA')->all());
        // Risiko OPD yang sama ikut; risiko OPD lain tidak disentuh.
        $this->assertSame('Penyelenggaraan Jalan Kabupaten/Kota', DB::table('tbl_iro_pd')->where('URAIAN RISIKO', 'Risiko PUPR')->value('KEGIATAN PD'));
        $this->assertSame('9.1 Penyelenggaraan Jalan Kabupaten/Kota', DB::table('tbl_iro_pd')->where('URAIAN RISIKO', 'Risiko OPD lain')->value('KEGIATAN PD'));

        $this->artisan('hierarki:periksa', ['--tabel' => 'tbl_kro_pd'])->assertSuccessful();
    }
}

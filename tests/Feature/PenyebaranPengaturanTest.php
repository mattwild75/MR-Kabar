<?php

namespace Tests\Feature;

use App\Http\Controllers\Concerns\GeneratesKodeRisiko;
use App\Models\IroPd;
use App\Models\IrsPd;
use App\Models\IrsPemda;
use App\Models\KrsPemda;
use App\Models\MonitoringRtp;
use App\Models\Opd;
use App\Models\RiskEntitasPenilai;
use App\Models\RiskJenis;
use App\Models\RiskMatrixCell;
use App\Models\User;
use Database\Seeders\RiskReferenceDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Isian Settings > Keterangan Pendukung menyebar ke salinan yang tersimpan di
 * data (PenyebarPengaturanService, 12 Desember 2026).
 *
 * Sebelumnya mengganti nama OPD, Jenis Risiko, Entitas Penilai, atau sel
 * Matriks Analisis Risiko hanya mengubah tabel referensinya. Baris risiko yang
 * sudah diisi tetap menyimpan teks dan skala lama: nama OPD lama di konteks
 * risiko, Kode Risiko yang hilang dari cetakan karena entitasnya tidak dikenal
 * lagi, dan skala yang tidak sesuai matriks yang berlaku.
 */
class PenyebaranPengaturanTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::findOrCreate('admin'));

        return $admin;
    }

    public function test_ganti_nama_opd_menyebar_ke_semua_salinan_namanya(): void
    {
        $opd = Opd::create(['nama' => 'Dinas Lama']);
        Opd::create(['nama' => 'Dinas Lain']);
        $pic = User::factory()->create(['opd_id' => $opd->id]);

        $krs = KrsPemda::create(['PROGRAM PRIORITAS' => 'P', 'OPD PENANGGUNGJAWAB PROGRAM' => "> Dinas Lama\n> Dinas Lain"]);
        $irs = IrsPd::create(['user_id' => $pic->id, 'URAIAN RISIKO' => 'R1', 'UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN' => '  dinas  lama ']);
        $mirip = IrsPd::create(['user_id' => $pic->id, 'URAIAN RISIKO' => 'R2', 'UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN' => 'Dinas Lama Sekali']);
        $dataUmum = DB::table('data_umum')->insertGetId(['nama_dinas_opd' => 'Dinas Lama']);
        $program = DB::table('program_pembangunan_bupati')->insertGetId([
            'misi_urutan' => 1, 'nomor' => 1, 'program_pembangunan' => 'Program 1', 'perangkat_daerah' => 'Dinas Lain, Dinas Lama',
        ]);

        $this->actingAs($this->admin())
            ->put(route('keterangan-pendukung.opd.update', $opd), ['nama' => 'Dinas Baru'])
            ->assertSessionHas('success', fn (string $pesan) => str_contains($pesan, 'Nama OPD diganti di seluruh data: 4 isian.'));

        // Daftar satu nama per baris: awalan "> " dan pemisahnya tetap.
        $this->assertSame("> Dinas Baru\n> Dinas Lain", $krs->fresh()->{'OPD PENANGGUNGJAWAB PROGRAM'});
        $this->assertSame('Dinas Baru', $irs->fresh()->{'UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN'});
        // Nama yang hanya mirip tidak disentuh — tidak ada tebakan.
        $this->assertSame('Dinas Lama Sekali', $mirip->fresh()->{'UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN'});
        $this->assertSame('Dinas Baru', DB::table('data_umum')->where('id', $dataUmum)->value('nama_dinas_opd'));
        $this->assertSame('Dinas Lain, Dinas Baru', DB::table('program_pembangunan_bupati')->where('id', $program)->value('perangkat_daerah'));

        // Tautan OPD baris konteks tetap menunjuk OPD yang sama.
        $this->assertSame($opd->id, (int) DB::table('krs_pemda_opd')->where('baris_id', $krs->id)->orderBy('id')->value('opd_id'));

        $catatan = Activity::where('description', 'like', 'Disebarkan: nama OPD%')->first();
        $this->assertNotNull($catatan, 'Penyebaran wajib meninggalkan satu catatan di Audit Logs.');
        $this->assertSame('Dinas Lama', $catatan->properties['dari']);
        $this->assertSame('Dinas Baru', $catatan->properties['menjadi']);
    }

    public function test_ganti_nama_jenis_risiko_menyebar_ke_register_dan_kodenya_wajib_unik(): void
    {
        $jenis = RiskJenis::create(['kode' => '30', 'nama' => 'Perdagangan', 'urutan' => 1]);
        RiskJenis::create(['kode' => '31', 'nama' => 'Perindustrian', 'urutan' => 2]);
        $pic = User::factory()->create();
        $a = IrsPemda::create(['user_id' => $pic->id, 'URAIAN RISIKO' => 'A', 'JENIS RISIKO' => '30 - Perdagangan']);
        $b = IroPd::create(['user_id' => $pic->id, 'URAIAN RISIKO' => 'B', 'JENIS RISIKO' => '030 -  perdagangan']);
        $lain = IrsPd::create(['user_id' => $pic->id, 'URAIAN RISIKO' => 'C', 'JENIS RISIKO' => '31 - Perindustrian']);

        $admin = $this->admin();
        $this->actingAs($admin)
            ->put(route('keterangan-pendukung.jenis-risiko.update', $jenis), ['kode' => '30', 'nama' => 'Perdagangan dan Industri', 'urutan' => 1])
            ->assertSessionHas('success', fn (string $pesan) => str_contains($pesan, '2 isian'));

        $this->assertSame('30 - Perdagangan dan Industri', $a->fresh()->{'JENIS RISIKO'});
        $this->assertSame('30 - Perdagangan dan Industri', $b->fresh()->{'JENIS RISIKO'});
        $this->assertSame('31 - Perindustrian', $lain->fresh()->{'JENIS RISIKO'});

        // Dua jenis berkode sama membuat Kode Risiko dan pencocokan bermakna ganda.
        $this->actingAs($admin)
            ->post(route('keterangan-pendukung.jenis-risiko.store'), ['kode' => '31', 'nama' => 'Ganda'])
            ->assertSessionHasErrors('kode');
        $this->actingAs($admin)
            ->put(route('keterangan-pendukung.jenis-risiko.update', $jenis), ['kode' => '31', 'nama' => 'Perdagangan dan Industri'])
            ->assertSessionHasErrors('kode');
    }

    public function test_ganti_nama_entitas_penilai_menjaga_kode_risiko_tetap_terbentuk(): void
    {
        $entitas = RiskEntitasPenilai::create(['nama' => 'INSPEKTORAT', 'urutan' => 30]);
        $pic = User::factory()->create();
        $risiko = IrsPd::create(['user_id' => $pic->id, 'URAIAN RISIKO' => 'R', 'ENTITAS PD YANG MENILAI' => 'Inspektorat']);

        $this->actingAs($this->admin())
            ->put(route('keterangan-pendukung.entitas-penilai.update', $entitas), ['nama' => 'INSPEKTORAT KABUPATEN', 'urutan' => 30])
            ->assertSessionHas('success');

        $tersimpan = $risiko->fresh()->{'ENTITAS PD YANG MENILAI'};
        $this->assertSame('INSPEKTORAT KABUPATEN', $tersimpan);

        $pembentuk = new class
        {
            use GeneratesKodeRisiko;

            public function kode(string $entitas): ?string
            {
                return $this->generateKodeRisiko('RSO', '2026', '37 - Keuangan', $entitas, '01');
            }
        };
        $this->assertSame('RSO.26.37.30.01', $pembentuk->kode($tersimpan));
        // Tanpa penyebaran, nama lama tidak dikenal lagi dan Kode Risiko hilang.
        $this->assertNull($pembentuk->kode('Inspektorat'));
    }

    public function test_ubah_sel_matriks_menghitung_ulang_semua_skala_tersimpan(): void
    {
        $this->seed(RiskReferenceDataSeeder::class);
        $pic = User::factory()->create();
        $opd = Opd::create(['nama' => 'Dinas Uji']);

        // Dampak 4 x Kemungkinan 3 bernilai 17 menurut Perdep.
        $risiko = IrsPd::create([
            'user_id' => $pic->id, 'URAIAN RISIKO' => 'R',
            'SKALA DAMPAK' => 4, 'SKALA KEMUNGKINAN' => 3, 'SKALA RISIKO' => 17, 'SKALA PRIORITAS' => 9,
            'SKALA DAMPAK INHEREN' => 4, 'SKALA KEMUNGKINAN INHEREN' => 3, 'SKALA RISIKO INHEREN' => 17,
            'SKALA DAMPAK TARGET' => 2, 'SKALA KEMUNGKINAN TARGET' => 2, 'SKALA RISIKO TARGET' => 7,
        ]);
        $tidakTerdampak = IrsPemda::create([
            'user_id' => $pic->id, 'URAIAN RISIKO' => 'S',
            'SKALA DAMPAK' => 5, 'SKALA KEMUNGKINAN' => 1, 'SKALA RISIKO' => 20, 'SKALA PRIORITAS' => 6,
        ]);
        $monitoring = MonitoringRtp::create([
            'opd_id' => $opd->id, 'rtp_sumber_id' => $risiko->id, 'rtp_sumber_tipe' => 'irs_pd', 'tahun_penilaian' => 2026,
            'skala_dampak_aktual' => 4, 'skala_kemungkinan_aktual' => 3, 'skala_risiko_aktual' => 17,
        ]);

        $sel = RiskMatrixCell::where('dampak', 4)->where('kemungkinan', 3)->firstOrFail();
        $this->actingAs($this->admin())
            ->put(route('keterangan-pendukung.matriks.update', $sel), ['skala_risiko' => 18, 'warna_class' => $sel->warna_class])
            ->assertSessionHas('success', fn (string $pesan) => str_contains($pesan, 'Skala risiko dihitung ulang dari Matriks Analisis Risiko'));

        $risiko->refresh();
        $this->assertSame(18, (int) $risiko->{'SKALA RISIKO'});
        $this->assertSame(8, (int) $risiko->{'SKALA PRIORITAS'}, 'Skala Prioritas = 26 - Skala Risiko.');
        $this->assertSame(18, (int) $risiko->{'SKALA RISIKO INHEREN'});
        $this->assertSame(7, (int) $risiko->{'SKALA RISIKO TARGET'}, 'Sel lain tidak berubah.');
        $this->assertSame(20, (int) $tidakTerdampak->fresh()->{'SKALA RISIKO'});
        $this->assertSame(18, (int) $monitoring->fresh()->skala_risiko_aktual);

        // Pemeriksaan sesudahnya bersih.
        $this->artisan('pengaturan:periksa')->expectsOutputToContain('0')->assertSuccessful();
    }

    public function test_pemeriksaan_melaporkan_isian_yang_tidak_cocok_tanpa_mengubahnya(): void
    {
        $this->seed(RiskReferenceDataSeeder::class);
        $pic = User::factory()->create();
        $risiko = IrsPd::create([
            'user_id' => $pic->id, 'URAIAN RISIKO' => 'R', 'JENIS RISIKO' => '999 - Jenis Hilang',
            'SKALA DAMPAK' => 4, 'SKALA KEMUNGKINAN' => 3, 'SKALA RISIKO' => 12,
        ]);

        $this->artisan('pengaturan:periksa')
            ->expectsOutputToContain('999 - Jenis Hilang')
            ->assertFailed();
        $this->assertSame(12, (int) $risiko->fresh()->{'SKALA RISIKO'}, 'Tanpa --terapkan tidak ada yang diubah.');

        // Skala diselaraskan, tetapi jenis yang tidak dikenal masih tersisa:
        // pemeriksaan mingguan tetap melaporkannya sebagai belum sehat.
        $this->artisan('pengaturan:periksa', ['--terapkan' => true])->assertFailed();
        $this->assertSame(17, (int) $risiko->fresh()->{'SKALA RISIKO'});
        $this->assertSame('999 - Jenis Hilang', $risiko->fresh()->{'JENIS RISIKO'}, 'Teks yang tidak dikenal diputuskan manusia, bukan ditebak.');
    }
}

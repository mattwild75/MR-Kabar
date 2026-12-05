<?php

namespace Tests\Feature;

use App\Models\CeeKelemahanDokumen;
use App\Models\CeeUnsur;
use App\Models\IrsPd;
use App\Models\MonitoringRtp;
use App\Models\Opd;
use App\Models\User;
use App\Services\SuntingCetakService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Sunting langsung di pratinjau Form Cetak: menulis ke data asal, hanya
 * kolom yang diizinkan, dan hanya oleh yang berhak atas barisnya.
 */
class SuntingPratinjauCetakTest extends TestCase
{
    use RefreshDatabase;

    /** @return array{0: Opd, 1: Opd, 2: User, 3: User} */
    private function siapkan(): array
    {
        foreach (['user', 'admin', 'eksekutif'] as $peran) {
            Role::findOrCreate($peran, 'web');
        }
        $opdA = Opd::create(['nama' => 'DINAS UJI A']);
        $opdB = Opd::create(['nama' => 'DINAS UJI B']);
        $picA = User::factory()->create(['opd_id' => $opdA->id]);
        $picA->assignRole('user');
        $picB = User::factory()->create(['opd_id' => $opdB->id]);
        $picB->assignRole('user');

        return [$opdA, $opdB, $picA, $picB];
    }

    private function monitoring(Opd $opd): MonitoringRtp
    {
        return MonitoringRtp::create([
            'rtp_sumber_tipe' => 'irs_pd',
            'rtp_sumber_id' => 1,
            'opd_id' => $opd->id,
            'tahun_penilaian' => 2026,
            'media_komunikasi' => 'Rapat',
        ]);
    }

    public function test_pic_menyunting_monitoring_opd_sendiri(): void
    {
        [$opdA, , $picA] = $this->siapkan();
        $m = $this->monitoring($opdA);

        $this->actingAs($picA)->post('/cetak/sunting', [
            'sumber' => 'monitoring_rtp', 'id' => $m->id, 'kolom' => 'media_komunikasi', 'nilai' => 'Surat edaran',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame('Surat edaran', $m->fresh()->media_komunikasi);
    }

    public function test_triwulan_menyimpan_kode_dan_tahun_pasangannya(): void
    {
        [$opdA, , $picA] = $this->siapkan();
        $m = $this->monitoring($opdA);

        $this->actingAs($picA)->post('/cetak/sunting', [
            'sumber' => 'monitoring_rtp', 'id' => $m->id, 'kolom' => 'triwulan_rencana_komunikasi', 'nilai' => 'III', 'tahun' => '2026',
        ])->assertSessionHasNoErrors();

        $segar = $m->fresh();
        $this->assertSame('III', $segar->triwulan_rencana_komunikasi);
        $this->assertSame(2026, (int) $segar->tahun_rencana_komunikasi);

        $this->actingAs($picA)->post('/cetak/sunting', [
            'sumber' => 'monitoring_rtp', 'id' => $m->id, 'kolom' => 'triwulan_rencana_komunikasi', 'nilai' => 'V', 'tahun' => '2026',
        ])->assertSessionHasErrors('nilai');
    }

    public function test_pic_tidak_dapat_menyunting_data_opd_lain(): void
    {
        [$opdA, , , $picB] = $this->siapkan();
        $m = $this->monitoring($opdA);

        $this->actingAs($picB)->post('/cetak/sunting', [
            'sumber' => 'monitoring_rtp', 'id' => $m->id, 'kolom' => 'media_komunikasi', 'nilai' => 'Disusupi',
        ])->assertForbidden();

        $this->assertSame('Rapat', $m->fresh()->media_komunikasi);
    }

    public function test_kolom_hitungan_tidak_dapat_disunting(): void
    {
        [$opdA, , $picA] = $this->siapkan();
        $m = $this->monitoring($opdA);

        $this->actingAs($picA)->post('/cetak/sunting', [
            'sumber' => 'monitoring_rtp', 'id' => $m->id, 'kolom' => 'skala_risiko_aktual', 'nilai' => '1',
        ])->assertSessionHasErrors('kolom');

        $this->actingAs($picA)->post('/cetak/sunting', [
            'sumber' => 'monitoring_rtp', 'id' => $m->id, 'kolom' => 'opd_id', 'nilai' => '999',
        ])->assertSessionHasErrors('kolom');

        $this->assertSame($opdA->id, $m->fresh()->opd_id);
    }

    public function test_sumber_tidak_dikenal_ditolak(): void
    {
        [, , $picA] = $this->siapkan();

        $this->actingAs($picA)->post('/cetak/sunting', [
            'sumber' => 'users', 'id' => $picA->id, 'kolom' => 'name', 'nilai' => 'x',
        ])->assertNotFound();
    }

    public function test_risiko_hanya_disunting_pemiliknya_dan_kategori_rtp_dijaga(): void
    {
        [, , $picA, $picB] = $this->siapkan();
        $risiko = IrsPd::create([
            'user_id' => $picA->id,
            'URAIAN RISIKO' => 'Keterlambatan penyaluran DAK fisik',
            'RENCANA TINDAK PENGENDALIAN' => 'Abate (rapat koordinasi bulanan); Mitigate (asuransi)',
            'TAHUN DINILAI RISIKO' => '2026',
        ]);

        $this->actingAs($picB)->post('/cetak/sunting', [
            'sumber' => 'irs_pd', 'id' => $risiko->id, 'kolom' => 'URAIAN RISIKO', 'nilai' => 'Diubah orang lain',
        ])->assertForbidden();

        $this->actingAs($picA)->post('/cetak/sunting', [
            'sumber' => 'irs_pd', 'id' => $risiko->id, 'kolom' => 'RENCANA TINDAK PENGENDALIAN',
            'nilai' => 'Abate (rapat koordinasi mingguan); Mitigate (asuransi)',
        ])->assertSessionHasNoErrors();
        $this->assertSame('Abate (rapat koordinasi mingguan); Mitigate (asuransi)', $risiko->fresh()->{'RENCANA TINDAK PENGENDALIAN'});

        // Mengganti kategori ikut mengubah skala target: harus lewat Form Input.
        $this->actingAs($picA)->post('/cetak/sunting', [
            'sumber' => 'irs_pd', 'id' => $risiko->id, 'kolom' => 'RENCANA TINDAK PENGENDALIAN',
            'nilai' => 'Avoid (hentikan kegiatan)',
        ])->assertSessionHasErrors('nilai');

        $this->actingAs($picA)->post('/cetak/sunting', [
            'sumber' => 'irs_pd', 'id' => $risiko->id, 'kolom' => 'SKALA RISIKO', 'nilai' => '1',
        ])->assertSessionHasErrors('kolom');

        $this->actingAs($picA)->post('/cetak/sunting', [
            'sumber' => 'irs_pd', 'id' => $risiko->id, 'kolom' => 'URAIAN RISIKO', 'nilai' => '  ',
        ])->assertSessionHasErrors('nilai');
    }

    public function test_peninjau_tidak_dapat_menyunting(): void
    {
        [$opdA] = $this->siapkan();
        $m = $this->monitoring($opdA);
        $eksekutif = User::factory()->create(['opd_id' => null]);
        $eksekutif->assignRole('eksekutif');

        $respons = $this->actingAs($eksekutif)->post('/cetak/sunting', [
            'sumber' => 'monitoring_rtp', 'id' => $m->id, 'kolom' => 'media_komunikasi', 'nilai' => 'x',
        ]);

        $this->assertContains($respons->status(), [302, 403]);
        $this->assertSame('Rapat', $m->fresh()->media_komunikasi);
    }

    public function test_kerangka_kategori_menghormati_kurung_bersarang(): void
    {
        $this->assertSame(['Abate', 'Mitigate'], SuntingCetakService::kerangkaKategori('Abate (rapat (bulanan); evaluasi); Mitigate (asuransi)'));
        $this->assertSame(['Men - Int'], SuntingCetakService::kerangkaKategori('Men - Int (SDM kurang)'));
        $this->assertSame([], SuntingCetakService::kerangkaKategori('teks bebas'));
    }

    public function test_uraian_kelemahan_cee_disunting_hanya_oleh_opd_pemiliknya(): void
    {
        [$opdA, , $picA, $picB] = $this->siapkan();
        $unsur = CeeUnsur::create(['kode' => 'A', 'nama' => 'Penegakan Integritas', 'urutan' => 1]);
        $kelemahan = CeeKelemahanDokumen::create([
            'opd_id' => $opdA->id, 'tahun_penilaian' => 2026, 'cee_unsur_id' => $unsur->id,
            'sumber_data' => 'Laporan Hasil Pemeriksaan', 'uraian_kelemahan' => 'Kode etik belum disosialisasikan.',
            'pengisi_nama' => 'Pengisi Uji', 'pengisi_jabatan' => 'Auditor',
        ]);

        $this->actingAs($picB)->post('/cetak/sunting', [
            'sumber' => 'cee_kelemahan', 'id' => $kelemahan->id, 'kolom' => 'uraian_kelemahan', 'nilai' => 'x',
        ])->assertForbidden();

        $this->actingAs($picA)->post('/cetak/sunting', [
            'sumber' => 'cee_kelemahan', 'id' => $kelemahan->id, 'kolom' => 'uraian_kelemahan', 'nilai' => 'Kode etik belum ditandatangani.',
        ])->assertSessionHasNoErrors();
        $this->assertSame('Kode etik belum ditandatangani.', $kelemahan->fresh()->uraian_kelemahan);

        // Sumber data menjadi pengelompokan baris Form 1b: tidak dari pratinjau.
        $this->actingAs($picA)->post('/cetak/sunting', [
            'sumber' => 'cee_kelemahan', 'id' => $kelemahan->id, 'kolom' => 'sumber_data', 'nilai' => 'Lain',
        ])->assertSessionHasErrors('kolom');
    }

    public function test_cetak_8_mengirim_id_baris_untuk_sunting(): void
    {
        [$opdA, , $picA] = $this->siapkan();
        $risiko = IrsPd::create([
            'user_id' => $picA->id,
            'URAIAN RISIKO' => 'Risiko uji',
            'RENCANA TINDAK PENGENDALIAN' => 'Abate (rapat)',
            'TAHUN DINILAI RISIKO' => '2026',
        ]);
        $m = MonitoringRtp::create([
            'rtp_sumber_tipe' => 'irs_pd', 'rtp_sumber_id' => $risiko->id,
            'opd_id' => $opdA->id, 'tahun_penilaian' => 2026, 'media_komunikasi' => 'Rapat',
        ]);

        $this->actingAs($picA)->get("/cetak/monitoring-evaluasi/8?opd_id={$opdA->id}&tahun=2026")
            ->assertOk()
            ->assertInertia(fn ($p) => $p->component('monitoring-evaluasi/cetak/Cetak8')
                ->where('rows.0.id', $m->id)
                ->where('rows.0.sumber_tipe', 'irs_pd')
                ->where('rows.0.sumber_id', $risiko->id));
    }
}

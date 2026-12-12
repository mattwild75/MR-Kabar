<?php

namespace Tests\Feature;

use App\Models\DrafFormulir;
use App\Models\User;
use App\Services\DrafFormulirService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Draf formulir IRS Pemda, IRS PD, dan IRO PD di sistem. Keputusan pemilik
 * 10 Desember 2026, setelah isian IRS Pemda PIC BPKD hilang ketika
 * penyimpanannya galat: apa pun yang terketik atau terklik wajib tersimpan
 * sebagai draf, supaya tidak perlu mengisi ulang.
 *
 * Yang dijaga:
 *   1. Draf kembali PERSIS seperti diketik: isian kosong tetap teks kosong
 *      (bukan null) dan spasi di tepi tidak terpangkas.
 *   2. Draf hanya milik pengisinya; pengguna lain tidak bisa membacanya.
 *   3. Hanya kunci formulir yang terdaftar yang diterima; tamu ditolak.
 *   4. Draf dihapus setelah tersimpan; draf usang dibersihkan.
 *   5. Draf kebesaran dan isi yang bukan isian formulir ditolak.
 *   6. Jam draf mengikuti jam ketik di perangkat, tanpa bergeser zona waktu,
 *      kecuali jam itu melompat jauh ke depan.
 */
class DrafFormulirIrsIroTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, string> */
    private function isian(): array
    {
        return [
            'URAIAN RISIKO' => '  Keterlambatan realisasi belanja modal  ',
            'KATEGORI PROYEKSI RTP' => '',
            'SKALA DAMPAK INHEREN' => '3',
        ];
    }

    public function test_draf_kembali_persis_seperti_diketik(): void
    {
        $pic = User::factory()->create();

        $this->actingAs($pic)
            ->putJson('/draf-formulir/irs-pemda-baru', ['data' => $this->isian(), 'waktu' => '2026-12-10T03:04:05.000Z'])
            ->assertOk()
            ->assertJsonPath('waktu', '2026-12-10T10:04:05+07:00');

        $jawab = $this->actingAs($pic)->getJson('/draf-formulir/irs-pemda-baru')->assertOk();

        $this->assertSame($this->isian(), $jawab->json('data'));
        $this->assertSame('2026-12-10T10:04:05+07:00', $jawab->json('waktu'));
    }

    public function test_simpan_ulang_menimpa_draf_yang_sama(): void
    {
        $pic = User::factory()->create();

        $this->actingAs($pic)->putJson('/draf-formulir/iro-pd-12', ['data' => ['URAIAN RISIKO' => 'pertama']])->assertOk();
        $this->actingAs($pic)->putJson('/draf-formulir/iro-pd-12', ['data' => ['URAIAN RISIKO' => 'kedua']])->assertOk();

        $this->assertSame(1, DrafFormulir::where('user_id', $pic->id)->count());
        $this->actingAs($pic)->getJson('/draf-formulir/iro-pd-12')->assertJsonPath('data.URAIAN RISIKO', 'kedua');
    }

    public function test_draf_hanya_terbaca_oleh_pengisinya(): void
    {
        $pic = User::factory()->create();
        $lain = User::factory()->create();

        $this->actingAs($pic)->putJson('/draf-formulir/irs-pd-baru', ['data' => $this->isian()])->assertOk();

        $this->actingAs($lain)->getJson('/draf-formulir/irs-pd-baru')
            ->assertOk()
            ->assertJsonPath('data', null);
        // Menghapus "draf yang sama" atas nama orang lain tidak menyentuh draf pengisinya.
        $this->actingAs($lain)->deleteJson('/draf-formulir/irs-pd-baru')->assertOk();
        $this->assertSame(1, DrafFormulir::where('user_id', $pic->id)->count());
    }

    public function test_hanya_kunci_formulir_irs_iro_dan_pengguna_masuk_yang_diterima(): void
    {
        $this->putJson('/draf-formulir/irs-pemda-baru', ['data' => $this->isian()])->assertUnauthorized();
        $this->getJson('/draf-formulir/irs-pemda-baru')->assertUnauthorized();

        $pic = User::factory()->create();
        foreach (['rpp-baru', 'irs-pemda-', 'irs-pemda-abc', 'rpp-1', 'irs-pemda-baru-1', 'cee-1e-1', 'krs-pd-1-2-3-4'] as $kunci) {
            $this->actingAs($pic)->putJson('/draf-formulir/'.$kunci, ['data' => $this->isian()])->assertNotFound();
        }

        $this->assertSame(0, DrafFormulir::count());

        // Sejak 12 Desember 2026 formulir panjang lain ikut menyimpan draf di sistem.
        foreach (['krs-pd-baru', 'cee-1a-12-2026', 'monitoring-89-5', 'data-umum-3-2026', 'laporan-11-4-2026'] as $kunci) {
            $this->actingAs($pic)->putJson('/draf-formulir/'.$kunci, ['data' => $this->isian()])->assertOk();
        }
        $this->assertSame(5, DrafFormulir::count());
    }

    public function test_draf_dihapus_setelah_isian_tersimpan(): void
    {
        $pic = User::factory()->create();
        $this->actingAs($pic)->putJson('/draf-formulir/irs-pemda-7', ['data' => $this->isian()])->assertOk();

        $this->actingAs($pic)->deleteJson('/draf-formulir/irs-pemda-7')->assertOk();

        $this->assertSame(0, DrafFormulir::count());
        $this->actingAs($pic)->getJson('/draf-formulir/irs-pemda-7')->assertJsonPath('data', null);
    }

    public function test_draf_usang_dibersihkan_saat_menyimpan_draf_lain(): void
    {
        $pic = User::factory()->create();
        $usang = DrafFormulir::create(['user_id' => $pic->id, 'kunci' => 'irs-pd-3', 'data' => $this->isian()]);
        $usang->timestamps = false;
        $usang->forceFill(['updated_at' => now()->subDays(DrafFormulirService::MASA_SIMPAN_HARI + 1)])->save();

        $this->actingAs($pic)->putJson('/draf-formulir/irs-pd-baru', ['data' => $this->isian()])->assertOk();

        $this->assertNull(DrafFormulir::find($usang->id));
        $this->assertSame(['irs-pd-baru'], DrafFormulir::pluck('kunci')->all());
    }

    public function test_draf_kebesaran_atau_bukan_isian_formulir_ditolak(): void
    {
        $pic = User::factory()->create();

        $this->actingAs($pic)
            ->putJson('/draf-formulir/irs-pemda-baru', ['data' => ['URAIAN RISIKO' => str_repeat('x', DrafFormulirService::BATAS_BYTE)]])
            ->assertUnprocessable();
        $this->actingAs($pic)->putJson('/draf-formulir/irs-pemda-baru', ['data' => ['a', 'b']])->assertUnprocessable();
        $this->actingAs($pic)->putJson('/draf-formulir/irs-pemda-baru', ['data' => []])->assertUnprocessable();
        $this->actingAs($pic)->putJson('/draf-formulir/irs-pemda-baru', ['bukan' => 'draf'])->assertUnprocessable();

        $this->assertSame(0, DrafFormulir::count());
    }

    public function test_jam_perangkat_yang_melompat_ke_depan_diganti_jam_server(): void
    {
        $pic = User::factory()->create();
        $this->travelTo('2026-12-10 10:00:00');

        $this->actingAs($pic)
            ->putJson('/draf-formulir/irs-pemda-baru', ['data' => $this->isian(), 'waktu' => '2027-06-01T00:00:00Z'])
            ->assertOk()
            ->assertJsonPath('waktu', '2026-12-10T10:00:00+07:00');
    }
}

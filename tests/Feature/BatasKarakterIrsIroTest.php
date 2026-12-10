<?php

namespace Tests\Feature;

use App\Models\IrsPemda;
use App\Models\User;
use App\Support\BatasKarakterRisiko;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Keputusan pemilik 10 Desember 2026 atas temuan PIC BPKD: kolom isian bebas
 * varchar(255) di IRS/IRO tetap 255 karakter, pengisi diberi pop-up saat
 * ketikannya mencapai batas (CategorizedTextarea), dan server menolak isian
 * yang lebih panjang dengan pesan yang menyebut panjangnya.
 *
 * Yang dijaga:
 *   1. Angka di BatasKarakterRisiko sama dengan panjang kolom di skema.
 *   2. Kolom varchar lain di tiga tabel tidak bisa diisi teks bebas dari
 *      formulir. Kolom varchar baru wajib digolongkan di sini.
 *   3. Isian 256 karakter ditolak validasi di ketiga formulir, 255 lolos.
 *   4. Halaman mengirim batas ke formulir lewat prop batasKarakter.
 */
class BatasKarakterIrsIroTest extends TestCase
{
    use RefreshDatabase;

    private const TABEL = ['tbl_irs_pemda', 'tbl_irs_pd', 'tbl_iro_pd'];

    /**
     * Kolom varchar yang nilainya tidak diketik bebas: dibatasi pilihan
     * (Rule::in, digits:4), diisi sistem, atau tidak ada di formulir.
     */
    private const VARCHAR_TERKENDALI = [
        'TINGKAT RISIKO',
        'TAHUN DINILAI RISIKO',
        'NOMOR URUT RISIKO',
        'C / UC',
        'TARGET WAKTU PENYELESAIAN',
        'TRIWULAN',
        'delete_batch',
    ];

    /** @return array<string, array{0: string}> */
    public static function rute(): array
    {
        return ['irs pemda' => ['/irs_pemda'], 'irs pd' => ['/irs_pd'], 'iro pd' => ['/iro_pd']];
    }

    public function test_batas_sama_dengan_panjang_kolom_di_skema(): void
    {
        foreach (self::TABEL as $tabel) {
            $kolom = collect(Schema::getColumns($tabel))->keyBy('name');
            foreach (BatasKarakterRisiko::KOLOM as $nama => $batas) {
                $this->assertTrue($kolom->has($nama), "$tabel tidak punya kolom $nama");
                $this->assertSame("varchar($batas)", strtolower((string) $kolom[$nama]['type']), "$tabel.$nama");
            }
        }
    }

    public function test_kolom_varchar_lain_tidak_diisi_teks_bebas(): void
    {
        foreach (self::TABEL as $tabel) {
            foreach (Schema::getColumns($tabel) as $info) {
                if (! str_starts_with(strtolower((string) $info['type']), 'varchar')) {
                    continue;
                }
                $this->assertTrue(
                    isset(BatasKarakterRisiko::KOLOM[$info['name']]) || in_array($info['name'], self::VARCHAR_TERKENDALI, true),
                    "$tabel.{$info['name']} bertipe {$info['type']} belum digolongkan: masukkan ke BatasKarakterRisiko::KOLOM "
                    .'bila diketik bebas di formulir, atau ke VARCHAR_TERKENDALI bila nilainya dibatasi.'
                );
            }
        }
    }

    #[DataProvider('rute')]
    public function test_isian_lebih_dari_batas_ditolak_dengan_pesan_panjangnya(string $rute): void
    {
        $pic = User::factory()->create();

        $jawab = $this->actingAs($pic)->from($rute)->post($rute, [
            'URAIAN RISIKO' => 'Realisasi belanja modal terlambat',
            'KATEGORI PROYEKSI RTP' => 'KE ('.str_repeat('a', 251).')',
        ]);

        $jawab->assertRedirect($rute);
        $jawab->assertSessionHasErrors(['KATEGORI PROYEKSI RTP']);
        $this->assertStringContainsString(
            'paling banyak 255 karakter, isian ini 256 karakter',
            session('errors')->getBag('default')->first('KATEGORI PROYEKSI RTP')
        );
    }

    public function test_tepat_255_karakter_tersimpan_dan_256_tidak_mengubah_baris(): void
    {
        $pic = User::factory()->create();
        // Huruf beraksen dihitung satu karakter, sama seperti MySQL utf8mb4.
        $isian = 'KE ('.str_repeat('é', 250).')';
        $this->assertSame(255, mb_strlen($isian));

        $this->actingAs($pic)->post('/irs_pemda', [
            'URAIAN RISIKO' => 'Realisasi belanja modal terlambat',
            'SKALA DAMPAK INHEREN' => '3',
            'SKALA KEMUNGKINAN INHEREN' => '3',
            'TAHUN DINILAI RISIKO' => '2026',
            'KATEGORI PROYEKSI RTP' => $isian,
        ])->assertSessionHasNoErrors()->assertRedirect();

        $baris = IrsPemda::firstOrFail();
        $this->assertSame($isian, $baris->{'KATEGORI PROYEKSI RTP'});

        $this->actingAs($pic)->from('/irs_pemda')->put('/irs_pemda/'.$baris->id, [
            'URAIAN RISIKO' => 'Uraian baru',
            'KATEGORI PROYEKSI RTP' => $isian.'x',
        ])->assertSessionHasErrors(['KATEGORI PROYEKSI RTP']);

        $this->assertSame('Realisasi belanja modal terlambat', $baris->fresh()->{'URAIAN RISIKO'});
    }

    public function test_halaman_mengirim_batas_ke_formulir(): void
    {
        $admin = User::factory()->create(['opd_id' => null]);
        $admin->assignRole(Role::findOrCreate('super-admin', 'web'));

        foreach (['/irs_pemda' => 'irs/Index', '/irs_pd' => 'irs_pd/Index', '/iro_pd' => 'iro_pd/Index'] as $rute => $komponen) {
            $this->actingAs($admin)->get($rute)->assertOk()->assertInertia(fn (Assert $halaman) => $halaman
                ->component($komponen)
                ->where('batasKarakter', BatasKarakterRisiko::KOLOM));
        }
    }
}

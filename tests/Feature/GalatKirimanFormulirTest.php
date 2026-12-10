<?php

namespace Tests\Feature;

use App\Models\IrsPemda;
use App\Models\User;
use App\Support\GalatKirimanFormulir;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

/**
 * Temuan PIC BPKD 8-9 Desember 2026: menyimpan IRS Pemda gagal dengan galat
 * server karena "Kategori Proyeksi Efektivitas RTP" lebih dari 255 karakter
 * (kolom varchar(255), validasi hanya "string"). Inertia memproses halaman
 * galat sebagai kunjungan berhasil, jadi dialog tertutup, draf terhapus, dan
 * muncul "Data berhasil ditambahkan" padahal tidak ada yang tersimpan.
 *
 * Yang dijaga:
 *   1. Kiriman formulir Inertia yang galat di server kembali ke formulirnya
 *      dengan pesan galat (onError terpanggil, isian tetap utuh), bukan
 *      halaman galat.
 *   2. Isian kepanjangan diberi pesan di bawah kolomnya sendiri, lengkap
 *      dengan batas dan panjang isian, dan tidak ada yang tersimpan.
 *   3. Sesi kedaluwarsa (419) juga kembali ke formulir sebagai galat.
 *   4. Permintaan baca (GET) dan kiriman bukan Inertia tidak berubah.
 *
 * Sejak 10 Desember 2026 formulir IRS/IRO menolak isian kepanjangan lewat
 * validasi (BatasKarakterRisiko, diuji di BatasKarakterIrsIroTest). Jalur
 * galat basis data di sini tetap dijaga untuk kolom yang belum divalidasi
 * panjangnya, memakai rute uji yang menulis langsung ke tabel.
 */
class GalatKirimanFormulirTest extends TestCase
{
    use RefreshDatabase;

    private const KEPALA_INERTIA = ['X-Inertia' => 'true', 'X-Requested-With' => 'XMLHttpRequest'];

    protected function setUp(): void
    {
        parent::setUp();
        // Halaman galat pengembang (debug) sengaja dibiarkan untuk >= 500.
        config(['app.debug' => false]);
    }

    /** Rute uji yang menulis ke tbl_irs_pemda tanpa validasi panjang. */
    private function ruteTulisLangsung(): void
    {
        Route::middleware('web')->match(['post', 'put'], '/uji-kolom-kepanjangan', function (Request $request) {
            DB::table('tbl_irs_pemda')->insert([
                'URAIAN RISIKO' => 'Uji tulis langsung',
                'KATEGORI PROYEKSI RTP' => $request->input('KATEGORI PROYEKSI RTP'),
            ]);

            return back();
        });
    }

    private function kategori(int $panjang): string
    {
        return 'KE ('.str_repeat('a', $panjang - 5).')';
    }

    public function test_isian_kepanjangan_kembali_ke_formulir_dengan_pesan_di_kolomnya(): void
    {
        $this->ruteTulisLangsung();
        $pic = User::factory()->create();

        $jawab = $this->actingAs($pic)->from('/irs_pemda')->withHeaders(self::KEPALA_INERTIA)
            ->post('/uji-kolom-kepanjangan', ['KATEGORI PROYEKSI RTP' => $this->kategori(300)]);

        $jawab->assertRedirect('/irs_pemda');
        $jawab->assertSessionHasErrors(['KATEGORI PROYEKSI RTP', GalatKirimanFormulir::KUNCI_UMUM]);
        $galat = session('errors')->getBag('default');
        $this->assertStringContainsString('paling banyak 255 karakter, isian ini 300 karakter', $galat->first('KATEGORI PROYEKSI RTP'));
        $this->assertStringContainsString('KATEGORI PROYEKSI RTP', $galat->first(GalatKirimanFormulir::KUNCI_UMUM));
        $this->assertSame(0, IrsPemda::count());
    }

    public function test_kiriman_put_kepanjangan_kembali_dengan_303(): void
    {
        $this->ruteTulisLangsung();
        $pic = User::factory()->create();

        $jawab = $this->actingAs($pic)->from('/irs_pemda')->withHeaders(self::KEPALA_INERTIA)
            ->put('/uji-kolom-kepanjangan', ['KATEGORI PROYEKSI RTP' => $this->kategori(256)]);

        $jawab->assertStatus(303);
        $jawab->assertSessionHasErrors(['KATEGORI PROYEKSI RTP', GalatKirimanFormulir::KUNCI_UMUM]);
        $this->assertSame(0, IrsPemda::count());
    }

    public function test_hapus_data_yang_sudah_tidak_ada_dijawab_303(): void
    {
        // Pengikatan rute gagal sebelum HandleInertiaRequests, jadi 303-nya
        // harus diberikan sendiri; dengan 302 peramban mengulang DELETE.
        $pic = User::factory()->create();

        $jawab = $this->actingAs($pic)->from('/irs_pemda')->withHeaders(self::KEPALA_INERTIA)
            ->delete('/irs_pemda/999999');

        $jawab->assertStatus(303);
        $jawab->assertRedirect('/irs_pemda');
        $this->assertStringContainsString('sudah tidak ada', session('errors')->getBag('default')->first(GalatKirimanFormulir::KUNCI_UMUM));
    }

    public function test_galat_server_lain_kembali_ke_formulir_dengan_pesan_umum(): void
    {
        Route::middleware('web')->post('/uji-galat-kiriman', fn () => throw new RuntimeException('rusak'));
        $pic = User::factory()->create();

        $jawab = $this->actingAs($pic)->from('/irs_pd')->withHeaders(self::KEPALA_INERTIA)
            ->post('/uji-galat-kiriman', ['URAIAN RISIKO' => 'apa saja']);

        $jawab->assertRedirect('/irs_pd');
        $jawab->assertSessionHasErrors([GalatKirimanFormulir::KUNCI_UMUM]);
        $this->assertStringContainsString('Isian Anda masih utuh', session('errors')->getBag('default')->first(GalatKirimanFormulir::KUNCI_UMUM));
    }

    public function test_sesi_kedaluwarsa_kembali_ke_formulir_sebagai_galat(): void
    {
        Route::middleware('web')->post('/uji-sesi-habis', fn () => abort(419));
        $pic = User::factory()->create();

        $jawab = $this->actingAs($pic)->from('/iro_pd')->withHeaders(self::KEPALA_INERTIA)
            ->post('/uji-sesi-habis');

        $jawab->assertRedirect('/iro_pd');
        $jawab->assertSessionHasErrors([GalatKirimanFormulir::KUNCI_UMUM]);
        $jawab->assertSessionHas('error', 'Sesi Anda sudah kedaluwarsa, silakan ulangi.');
    }

    public function test_kiriman_bukan_inertia_dan_permintaan_baca_tidak_berubah(): void
    {
        Route::middleware('web')->post('/uji-galat-kiriman', fn () => throw new RuntimeException('rusak'));
        $pic = User::factory()->create();

        // Kiriman biasa (bukan Inertia) tetap mendapat halaman galat 500.
        $this->actingAs($pic)->from('/irs_pd')->post('/uji-galat-kiriman')->assertStatus(500);

        $kiriman = function (string $metode, bool $inertia, bool $sesi = true): Request {
            $r = Request::create('/irs_pemda', $metode, server: $inertia ? ['HTTP_X_INERTIA' => 'true'] : []);
            if ($sesi) {
                $r->setLaravelSession(app('session.store'));
            }

            return $r;
        };

        $this->assertTrue(GalatKirimanFormulir::berlaku($kiriman('POST', true), 500));
        $this->assertTrue(GalatKirimanFormulir::berlaku($kiriman('PUT', true), 403));
        $this->assertTrue(GalatKirimanFormulir::berlaku($kiriman('DELETE', true), 404));
        $this->assertTrue(GalatKirimanFormulir::berlaku($kiriman('PATCH', true), 419));
        $this->assertTrue(GalatKirimanFormulir::berlaku($kiriman('POST', true), 429));
        $this->assertFalse(GalatKirimanFormulir::berlaku($kiriman('GET', true), 500));
        $this->assertFalse(GalatKirimanFormulir::berlaku($kiriman('POST', false), 500));
        $this->assertFalse(GalatKirimanFormulir::berlaku($kiriman('POST', true, false), 500));
        $this->assertFalse(GalatKirimanFormulir::berlaku($kiriman('POST', true), 422));
    }
}

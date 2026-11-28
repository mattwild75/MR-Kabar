<?php

namespace Tests\Feature;

use App\Models\Opd;
use App\Models\User;
use App\Services\CetakSemuaFormService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use setasign\Fpdi\Fpdi;
use setasign\Fpdi\PdfParser\StreamReader;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Form Cetak > Semua Form: pemilihan form, alamat cetak per OPD/tahun,
 * penguncian OPD untuk PIC, dan penyatuan beberapa PDF menjadi satu.
 */
class CetakSemuaFormTest extends TestCase
{
    use RefreshDatabase;

    private function layanan(): CetakSemuaFormService
    {
        return app(CetakSemuaFormService::class);
    }

    public function test_form_per_opd_dibuang_bila_opd_belum_dipilih_dan_urutan_mengikuti_menu(): void
    {
        $this->assertSame(['2a', '7', 'struktur'], $this->layanan()->saring(['struktur', '1a', '7', '2a', 'asal'], null));
        $this->assertSame(['1a', '2a', '7', 'struktur'], $this->layanan()->saring(['struktur', '1a', '7', '2a'], 5));
    }

    public function test_alamat_hanya_membawa_opd_untuk_form_yang_memakainya(): void
    {
        $this->assertSame('/cetak/cee/1a?opd_id=5&tahun=2026', $this->layanan()->alamat('1a', 5, 2026));
        $this->assertSame('/cetak/risiko/2a?tahun=2026', $this->layanan()->alamat('2a', 5, 2026));
        $this->assertSame('/cetak/risiko/7?tahun=2026', $this->layanan()->alamat('7', null, 2026));
        $this->assertSame('/cetak/laporan/1?opd_id=5&tahun=2026', $this->layanan()->alamat('11', 5, 2026));
    }

    public function test_beberapa_pdf_disatukan_dengan_arah_halaman_asal(): void
    {
        $buat = function (string $arah, int $halaman): string {
            $pdf = new \FPDF($arah, 'mm', 'A4');
            for ($i = 0; $i < $halaman; $i++) {
                $pdf->AddPage();
            }

            return $pdf->Output('S');
        };

        $hasil = $this->layanan()->satukan([$buat('P', 2), $buat('L', 1)]);

        $baca = new Fpdi;
        $this->assertSame(3, $baca->setSourceFile(StreamReader::createByString($hasil)));
        $this->assertSame('P', $baca->getTemplateSize($baca->importPage(1))['orientation']);
        $this->assertSame('L', $baca->getTemplateSize($baca->importPage(3))['orientation']);
    }

    public function test_pic_selalu_terkunci_ke_opd_sendiri(): void
    {
        Role::findOrCreate('user', 'web');
        $opdA = Opd::create(['nama' => 'DINAS UJI A']);
        $opdB = Opd::create(['nama' => 'DINAS UJI B']);
        $pic = User::factory()->create(['opd_id' => $opdA->id]);
        $pic->assignRole('user');

        $this->actingAs($pic)->get("/cetak/semua-form?opd_id={$opdB->id}&tahun=2026")
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $p) => $p->component('cetak/SemuaForm')
                ->where('opdId', $opdA->id)
                ->where('bolehTanpaOpd', false)
                ->has('opdOptions', 1)
                ->has('forms', 21));
    }

    public function test_tanpa_form_terpilih_ditolak(): void
    {
        Role::findOrCreate('admin', 'web');
        $admin = User::factory()->create(['opd_id' => null]);
        $admin->assignRole('admin');

        // Form 1a perlu OPD; tanpa OPD tidak ada yang tersisa untuk dicetak.
        $this->actingAs($admin)->get('/cetak/semua-form/pdf?opd_id=&tahun=2026&form=1a')->assertStatus(422);
    }
}

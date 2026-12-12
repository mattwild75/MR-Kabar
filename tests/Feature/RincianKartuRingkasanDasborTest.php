<?php

namespace Tests\Feature;

use App\Models\IroPd;
use App\Models\IrsPd;
use App\Models\IrsPemda;
use App\Models\MonitoringRtp;
use App\Models\Opd;
use App\Models\PencatatanKejadianRisiko;
use App\Models\PengaturanPemda;
use App\Models\RiskLevel;
use App\Models\User;
use App\Services\DasborService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Empat kartu Ringkasan di Dashboard dapat diklik (12 Desember 2026), dan
 * panel rinciannya diisi DasborService::buildRincianRingkasan().
 *
 * Yang dijaga di sini: angka di panel selalu cocok dengan angka kartunya,
 * urutannya menaruh yang perlu ditindaklanjuti lebih dulu, tautannya membawa
 * OPD dan tahun yang benar, dan PIC hanya melihat perangkat daerahnya sendiri.
 */
class RincianKartuRingkasanDasborTest extends TestCase
{
    use RefreshDatabase;

    private const TAHUN = 2026;

    private Opd $alpha;

    private Opd $beta;

    private Opd $gamma;

    private Opd $delta;

    private User $picAlpha;

    /** Risiko Strategis OPD Alpha, skala 20, satu-satunya yang sudah dipantau. */
    private IrsPd $risikoDipantau;

    protected function setUp(): void
    {
        parent::setUp();

        PengaturanPemda::create(['tahun_penilaian' => self::TAHUN]);
        foreach ([
            ['Sangat Tinggi', 20, 25, 'bg-red-500 text-white', 1, true],
            ['Tinggi', 16, 19, 'bg-orange-400 text-white', 2, true],
            ['Sedang', 11, 15, 'bg-yellow-300 text-black', 3, false],
            ['Rendah', 6, 10, 'bg-green-400 text-black', 4, false],
            ['Sangat Rendah', 1, 5, 'bg-sky-400 text-white', 5, false],
        ] as [$label, $min, $max, $warna, $urutan, $melampaui]) {
            RiskLevel::create([
                'label' => $label, 'skala_min' => $min, 'skala_max' => $max,
                'warna_class' => $warna, 'urutan' => $urutan, 'melampaui_selera' => $melampaui,
            ]);
        }

        $this->alpha = Opd::create(['nama' => 'Dinas Alpha']);
        $this->beta = Opd::create(['nama' => 'Badan Beta']);
        $this->gamma = Opd::create(['nama' => 'Kantor Gamma']);
        $this->delta = Opd::create(['nama' => 'Dinas Delta']);

        $this->picAlpha = User::factory()->create(['opd_id' => $this->alpha->id]);
        $picBeta = User::factory()->create(['opd_id' => $this->beta->id]);
        $picDelta = User::factory()->create(['opd_id' => $this->delta->id]);

        $baris = fn (User $pic, array $isi) => ['user_id' => $pic->id, 'TAHUN DINILAI RISIKO' => (string) self::TAHUN, ...$isi];

        // Alpha: tiga risiko — Sangat Tinggi ber-RTP dan dipantau, Tinggi tanpa
        // RTP dengan target yang masih di luar selera, dan satu belum dianalisis.
        $this->risikoDipantau = IrsPd::create($baris($this->picAlpha, [
            'URAIAN RISIKO' => 'Dana hibah tidak tepat sasaran',
            'SKALA DAMPAK' => 5, 'SKALA KEMUNGKINAN' => 4, 'SKALA RISIKO' => 20, 'SKALA RISIKO TARGET' => 9,
            'RENCANA TINDAK PENGENDALIAN' => 'Mitigate (pelatihan verifikator); Abate (SOP verifikasi)',
        ]));
        IroPd::create($baris($this->picAlpha, [
            'URAIAN RISIKO' => 'Laporan pertanggungjawaban terlambat',
            'SKALA DAMPAK' => 4, 'SKALA KEMUNGKINAN' => 4, 'SKALA RISIKO' => 16, 'SKALA RISIKO TARGET' => 18,
        ]));
        IroPd::create($baris($this->picAlpha, ['URAIAN RISIKO' => 'Aset belum dicatat']));

        // Beta: satu risiko Strategis Pemda (Sedang) dan satu Strategis OPD
        // (Tinggi, RTP tanpa target), ditambah baris kosong yang tidak dihitung.
        IrsPemda::create($baris($picBeta, [
            'URAIAN RISIKO' => 'Target PAD tidak tercapai',
            'SKALA DAMPAK' => 3, 'SKALA KEMUNGKINAN' => 3, 'SKALA RISIKO' => 12,
            'RENCANA TINDAK PENGENDALIAN' => 'Abate (intensifikasi pajak)',
        ]));
        IrsPd::create($baris($picBeta, [
            'URAIAN RISIKO' => 'Data kepegawaian tidak mutakhir',
            'SKALA DAMPAK' => 4, 'SKALA KEMUNGKINAN' => 5, 'SKALA RISIKO' => 17,
            'RENCANA TINDAK PENGENDALIAN' => 'Accept',
        ]));
        IrsPd::create($baris($picBeta, ['URAIAN RISIKO' => '   ']));

        // Delta: satu risiko rendah, baru melapor Form 10.
        $risikoDelta = IroPd::create($baris($picDelta, [
            'URAIAN RISIKO' => 'Kendaraan dinas rusak',
            'SKALA DAMPAK' => 1, 'SKALA KEMUNGKINAN' => 2, 'SKALA RISIKO' => 4,
        ]));

        // Tahun lalu: Strategis OPD 2, Operasional OPD 1, Strategis Pemda 0.
        foreach ([[IrsPd::class, $this->picAlpha], [IrsPd::class, $this->picAlpha], [IroPd::class, $picBeta]] as $i => [$model, $pic]) {
            $model::create(['user_id' => $pic->id, 'TAHUN DINILAI RISIKO' => (string) (self::TAHUN - 1), 'URAIAN RISIKO' => "Risiko lama {$i}", 'SKALA RISIKO' => 18]);
        }

        // Alpha lengkap (Form 8-9 dan Form 10), Delta sebagian (Form 10 saja),
        // Beta belum, Gamma tidak punya risiko.
        MonitoringRtp::create([
            'rtp_sumber_tipe' => 'irs_pd', 'rtp_sumber_id' => $this->risikoDipantau->id,
            'opd_id' => $this->alpha->id, 'tahun_penilaian' => self::TAHUN, 'media_komunikasi' => 'Rapat',
        ]);
        PencatatanKejadianRisiko::create([
            'risiko_tipe' => 'irs_pd', 'risiko_id' => $this->risikoDipantau->id,
            'opd_id' => $this->alpha->id, 'tahun_penilaian' => self::TAHUN,
        ]);
        PencatatanKejadianRisiko::create([
            'risiko_tipe' => 'iro_pd', 'risiko_id' => $risikoDelta->id,
            'opd_id' => $this->delta->id, 'tahun_penilaian' => self::TAHUN,
        ]);
    }

    /** @return array{0: array<string, mixed>, 1: array<string, mixed>} [ringkasan kartu, rincian panel] */
    private function hitung(?int $opdId): array
    {
        $dasbor = app(DasborService::class);
        $rows = $dasbor->rowsForTahun(self::TAHUN, $opdId);
        $kepatuhan = $dasbor->buildKepatuhan(self::TAHUN, $opdId, $dasbor->opdIdsWithRiskRows(self::TAHUN, $opdId));
        $ambang = $dasbor->riskRef->ambangSeleraRisiko();

        return [
            $dasbor->buildRingkasan($rows, $ambang, $kepatuhan),
            $dasbor->buildRincianRingkasan($rows, $kepatuhan, self::TAHUN, $opdId),
        ];
    }

    public function test_angka_di_panel_selalu_cocok_dengan_angka_kartunya(): void
    {
        [$kartu, $rincian] = $this->hitung(null);

        $this->assertSame(6, $kartu['total_risiko']);
        $this->assertSame($kartu['total_risiko'], array_sum(array_column($rincian['total']['tingkat'], 'jumlah')));
        $this->assertSame($kartu['total_risiko'], array_sum(array_column($rincian['total']['opd'], 'jumlah')));
        $this->assertSame(
            $kartu['total_risiko'],
            array_sum(array_column($rincian['total']['level'], 'jumlah')) + $rincian['total']['belum_dianalisis'],
        );

        $this->assertSame(3, $kartu['risiko_prioritas']);
        $this->assertCount($kartu['risiko_prioritas'], $rincian['prioritas']['risiko']);
        $this->assertSame(2, $kartu['rtp_tersusun']);
        $this->assertSame($kartu['rtp_tersusun'], collect($rincian['prioritas']['risiko'])->where('rtp_terisi', true)->count());

        $this->assertSame(1, $kartu['opd_patuh']);
        $this->assertSame(3, $kartu['total_opd_wajib']);
        $this->assertSame($kartu['opd_patuh'], collect($rincian['kepatuhan'])->where('status', 'lengkap')->count());
        $this->assertSame($kartu['total_opd_wajib'], collect($rincian['kepatuhan'])->where('status', '!=', 'n/a')->count());
    }

    public function test_panel_total_memecah_per_tingkatan_level_dan_perangkat_daerah(): void
    {
        [, $rincian] = $this->hitung(null);
        $total = $rincian['total'];

        $this->assertSame([
            ['tingkat' => 'Strategis Pemda', 'jumlah' => 1, 'tahun_lalu' => 0, 'url' => '/irs_pemda?tahun=2026'],
            ['tingkat' => 'Strategis OPD', 'jumlah' => 2, 'tahun_lalu' => 2, 'url' => '/irs_pd?tahun=2026'],
            ['tingkat' => 'Operasional OPD', 'jumlah' => 3, 'tahun_lalu' => 1, 'url' => '/iro_pd?tahun=2026'],
        ], $total['tingkat']);

        $this->assertSame(
            ['Sangat Tinggi' => 1, 'Tinggi' => 2, 'Sedang' => 1, 'Rendah' => 0, 'Sangat Rendah' => 1],
            collect($total['level'])->pluck('jumlah', 'label')->all(),
        );
        $this->assertSame(1, $total['belum_dianalisis']);

        // Terbanyak di atas; risiko Strategis Pemda dihitung pada OPD penyusunnya.
        $this->assertSame(['Dinas Alpha', 'Badan Beta', 'Dinas Delta'], array_column($total['opd'], 'opd_nama'));
        $this->assertSame(
            ['opd_id' => $this->alpha->id, 'opd_nama' => 'Dinas Alpha', 'jumlah' => 3, 'prioritas' => 2, 'belum_dianalisis' => 1,
                'url' => "/data-risiko-gabungan?tahun=2026&opd_id={$this->alpha->id}"],
            $total['opd'][0],
        );

        $this->assertSame(
            [['opd_id' => $this->gamma->id, 'opd_nama' => 'Kantor Gamma', 'url' => "/irs_pd?opd_id={$this->gamma->id}&tahun=2026"]],
            $total['opd_belum'],
        );
        $this->assertSame('/data-risiko-gabungan?tahun=2026', $total['url']);
    }

    public function test_daftar_prioritas_memuat_target_respon_dan_status_pemantauan(): void
    {
        [, $rincian] = $this->hitung(null);
        $risiko = $rincian['prioritas']['risiko'];

        $this->assertSame(16, $rincian['prioritas']['ambang']);
        $this->assertSame([20, 17, 16], array_column($risiko, 'skala_risiko'));

        $this->assertSame('Dana hibah tidak tepat sasaran', $risiko[0]['uraian_risiko']);
        $this->assertSame(9, $risiko[0]['skala_target']);
        $this->assertTrue($risiko[0]['target_dalam_selera']);
        $this->assertTrue($risiko[0]['rtp_terisi']);
        $this->assertSame(['Mitigate', 'Abate'], $risiko[0]['respon']);
        $this->assertTrue($risiko[0]['dipantau']);
        $this->assertSame("/irs_pd?highlight_id={$this->risikoDipantau->id}&tahun=2026", $risiko[0]['url']);

        $this->assertSame('Badan Beta', $risiko[1]['opd_nama']);
        $this->assertSame('Badan Beta', $risiko[1]['opd_penyusun']);
        $this->assertNull($risiko[1]['skala_target']);
        $this->assertNull($risiko[1]['target_dalam_selera']);
        $this->assertSame(['Accept'], $risiko[1]['respon']);
        $this->assertFalse($risiko[1]['dipantau']);

        $this->assertFalse($risiko[2]['rtp_terisi']);
        $this->assertSame([], $risiko[2]['respon']);
        $this->assertSame(18, $risiko[2]['skala_target']);
        $this->assertFalse($risiko[2]['target_dalam_selera']);
    }

    /**
     * Ditemukan saat memeriksa produksi: panel Total menghitung risiko
     * Strategis Pemda pada OPD penyusunnya, sedangkan sebaran di panel
     * Prioritas dan RTP memakai label "Pemerintah Kabupaten", sehingga jumlah
     * per OPD di dua panel berbeda. Kini keduanya memakai OPD penyusun;
     * labelnya tetap dikirim untuk teks baris.
     */
    public function test_risiko_strategis_pemda_dikelompokkan_pada_perangkat_daerah_penyusunnya(): void
    {
        IrsPemda::create([
            'user_id' => User::where('opd_id', $this->delta->id)->value('id'),
            'TAHUN DINILAI RISIKO' => (string) self::TAHUN,
            'URAIAN RISIKO' => 'Inflasi daerah melonjak',
            'SKALA DAMPAK' => 5, 'SKALA KEMUNGKINAN' => 5, 'SKALA RISIKO' => 25,
            'RENCANA TINDAK PENGENDALIAN' => 'Share/Transfer (asuransi aset daerah)',
        ]);

        [, $rincian] = $this->hitung(null);
        $teratas = $rincian['prioritas']['risiko'][0];

        $this->assertSame('Strategis Pemda', $teratas['tipe']);
        $this->assertSame(PengaturanPemda::current()->pemerintah_kabkota ?: 'Pemerintah Kabupaten Aceh Barat', $teratas['opd_nama']);
        $this->assertSame('Dinas Delta', $teratas['opd_penyusun']);
        $this->assertSame(['Share/Transfer'], $teratas['respon']);

        $delta = collect($rincian['total']['opd'])->firstWhere('opd_nama', 'Dinas Delta');
        $this->assertSame(1, $delta['prioritas']);
        $this->assertSame(1, collect($rincian['prioritas']['risiko'])->where('opd_penyusun', 'Dinas Delta')->count());
    }

    public function test_kepatuhan_menaruh_yang_belum_lapor_paling_atas_dengan_tautan_formnya(): void
    {
        [, $rincian] = $this->hitung(null);
        $kepatuhan = $rincian['kepatuhan'];

        $this->assertSame(['Badan Beta', 'Dinas Delta', 'Dinas Alpha', 'Kantor Gamma'], array_column($kepatuhan, 'opd_nama'));
        $this->assertSame(['belum', 'sebagian', 'lengkap', 'n/a'], array_column($kepatuhan, 'status'));
        $this->assertSame([2, 1, 3, 0], array_column($kepatuhan, 'risiko'));

        $alpha = $kepatuhan[2];
        $this->assertEquals(1, $alpha['monitoring_terisi']);
        $this->assertEquals(1, $alpha['pencatatan_terisi']);
        $this->assertSame("/monitoring-evaluasi/8-9?opd_id={$this->alpha->id}&tahun=2026", $alpha['url_monitoring']);
        $this->assertSame("/monitoring-evaluasi/10?opd_id={$this->alpha->id}&tahun=2026", $alpha['url_pencatatan']);
    }

    public function test_admin_menerima_rincian_seluruh_opd_di_halaman_dashboard(): void
    {
        foreach (['admin', 'super-admin', 'user'] as $peran) {
            Role::findOrCreate($peran, 'web');
        }
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)->get('/dashboard?tahun=2026')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $p) => $p->component('dashboard')
                ->has('rincianRingkasan.total.opd', 3)
                ->where('rincianRingkasan.total.opd_belum.0.opd_nama', 'Kantor Gamma')
                ->has('rincianRingkasan.prioritas.risiko', 3)
                ->has('rincianRingkasan.kepatuhan', 4));
    }

    public function test_pic_hanya_melihat_rincian_perangkat_daerahnya_sendiri(): void
    {
        Role::findOrCreate('user', 'web');
        $this->picAlpha->assignRole('user');

        $this->actingAs($this->picAlpha)->get('/dashboard?tahun=2026')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $p) => $p->component('dashboard')
                ->has('rincianRingkasan.total.opd', 1)
                ->where('rincianRingkasan.total.opd.0.opd_nama', 'Dinas Alpha')
                ->where('rincianRingkasan.total.opd_belum', [])
                ->where('rincianRingkasan.total.url', "/data-risiko-gabungan?tahun=2026&opd_id={$this->alpha->id}")
                ->where('rincianRingkasan.total.tingkat.1.url', "/irs_pd?tahun=2026&opd_id={$this->alpha->id}")
                ->has('rincianRingkasan.prioritas.risiko', 2)
                ->where('rincianRingkasan.prioritas.risiko.0.opd_nama', 'Dinas Alpha')
                ->where('rincianRingkasan.prioritas.risiko.1.opd_nama', 'Dinas Alpha')
                ->has('rincianRingkasan.kepatuhan', 1)
                ->where('rincianRingkasan.kepatuhan.0.opd_nama', 'Dinas Alpha'));
    }
}

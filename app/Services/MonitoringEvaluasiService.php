<?php

namespace App\Services;

use App\Models\CeeRtp;
use App\Models\IroPd;
use App\Models\IrsPd;
use App\Models\IrsPemda;
use App\Models\MonitoringRtp;
use App\Models\PencatatanKejadianRisiko;
use App\Support\SafeUpsert;

/**
 * Aturan Monitoring dan Evaluasi — Lampiran 5 Form 8, 9, dan 10 Perdep PPKD
 * No.4/2019. Dipindah apa adanya dari MonitoringEvaluasiController (temuan
 * audit R-16, 11 Desember 2026): pengumpulan RTP dan risiko dari keempat
 * sumber, pemasangan baris monitoring/pencatatan yang sudah ada, hitung
 * Skala Risiko Aktual, dan penyimpanannya. Controller tinggal memvalidasi,
 * memeriksa akses OPD, dan merender.
 */
class MonitoringEvaluasiService
{
    public function __construct(
        private RiskReferenceDataService $riskRef,
        private RtpKemiripanService $kemiripan,
    ) {}

    /** Peta tipe RTP/risiko polimorfik ke kelas model sumbernya. */
    public const RISK_MODELS = [
        'irs_pemda' => IrsPemda::class,
        'irs_pd' => IrsPd::class,
        'iro_pd' => IroPd::class,
        'cee_rtp' => CeeRtp::class,
    ];

    /**
     * Cegah IDOR: pastikan baris risiko/RTP yg dirujuk (tipe+id) benar2
     * MILIK opd_id yg dikirim di request — validasi 'exists' saja tidak
     * mengecek keterkaitan sumber<->opd, jadi PIC bisa menyisipkan id risiko
     * OPD lain di bawah opd_id-nya sendiri. Sama semangat dgn
     * RiskEvidenceController::findRowOrFail(). CeeRtp py opd_id langsung;
     * IRS/IRO py kepemilikan lewat user->opd_id.
     */
    public function pastikanSumberMilikOpd(string $tipe, int $id, int $opdId): void
    {
        $modelClass = self::RISK_MODELS[$tipe] ?? null;
        if ($modelClass === null) {
            abort(404, 'Jenis data tidak dikenal.');
        }

        if ($modelClass === CeeRtp::class) {
            $ownerOpdId = CeeRtp::whereKey($id)->value('opd_id');
        } else {
            $row = $modelClass::with('user')->find($id);
            $ownerOpdId = $row?->user?->opd_id;
        }

        if ($ownerOpdId === null || (int) $ownerOpdId !== $opdId) {
            abort(403, 'Data yang dirujuk bukan milik OPD tersebut.');
        }
    }

    /**
     * Kumpulkan seluruh RTP dari 4 sumber sekaligus, digabung jadi satu
     * daftar dgn label "Kegiatan Pengendalian yang Dibutuhkan" (kolom b
     * Form 8/9) yg diproyeksi live dari tiap sumber. $opdId null berarti
     * LINTAS-OPD (hanya boleh dipanggil utk admin/super-admin, lihat
     * form89()); $tahun null berarti LINTAS-TAHUN — monitoring memang bisa
     * dilakukan utk RTP yg target pelaksanaannya tahun depan/lebih, jadi
     * "belum pilih tahun" seharusnya menampilkan RIWAYAT semua tahun, bukan
     * dikosongkan. opd_nama & tahun disertakan per-baris supaya frontend
     * bisa menampilkan asal baris saat tampilan lintas-OPD/lintas-tahun.
     */
    public function rtpGabungan(?int $opdId, ?int $tahun): array
    {
        $daftar = [];

        $scopeOpd = fn ($q) => $opdId ? $q->where('opd_id', $opdId) : $q;

        $irsPemda = IrsPemda::whereHas('user', fn ($q) => $scopeOpd($q))
            ->when($tahun, fn ($q) => $q->where('TAHUN DINILAI RISIKO', (string) $tahun))
            ->whereNotNull('RENCANA TINDAK PENGENDALIAN')
            ->where('RENCANA TINDAK PENGENDALIAN', '!=', '')
            ->with('user.opd')
            ->orderBy('id')
            ->get();
        foreach ($irsPemda as $r) {
            $daftar[] = [
                'tipe' => 'irs_pemda',
                'id' => $r->id,
                'label' => $r->{'RENCANA TINDAK PENGENDALIAN'},
                'konteks' => 'Risiko Strategis Pemda: '.$r->{'URAIAN RISIKO'},
                'opd_id' => $r->user?->opd_id,
                'opd_nama' => $r->user?->opd?->nama,
                'tahun' => $this->toIntOrNull($r->{'TAHUN DINILAI RISIKO'}),
                'skala_dampak' => $r->{'SKALA DAMPAK'},
                'skala_kemungkinan' => $r->{'SKALA KEMUNGKINAN'},
                'skala_dampak_inheren' => $r->{'SKALA DAMPAK INHEREN'},
                'skala_kemungkinan_inheren' => $r->{'SKALA KEMUNGKINAN INHEREN'},
                'skala_dampak_target' => $r->{'SKALA DAMPAK TARGET'},
                'skala_kemungkinan_target' => $r->{'SKALA KEMUNGKINAN TARGET'},
            ];
        }

        $irsPd = IrsPd::whereHas('user', fn ($q) => $scopeOpd($q))
            ->when($tahun, fn ($q) => $q->where('TAHUN DINILAI RISIKO', (string) $tahun))
            ->whereNotNull('RENCANA TINDAK PENGENDALIAN')
            ->where('RENCANA TINDAK PENGENDALIAN', '!=', '')
            ->with('user.opd')
            ->orderBy('id')
            ->get();
        foreach ($irsPd as $r) {
            $daftar[] = [
                'tipe' => 'irs_pd',
                'id' => $r->id,
                'label' => $r->{'RENCANA TINDAK PENGENDALIAN'},
                'konteks' => 'Risiko Strategis OPD: '.$r->{'URAIAN RISIKO'},
                'opd_id' => $r->user?->opd_id,
                'opd_nama' => $r->user?->opd?->nama,
                'tahun' => $this->toIntOrNull($r->{'TAHUN DINILAI RISIKO'}),
                'skala_dampak' => $r->{'SKALA DAMPAK'},
                'skala_kemungkinan' => $r->{'SKALA KEMUNGKINAN'},
                'skala_dampak_inheren' => $r->{'SKALA DAMPAK INHEREN'},
                'skala_kemungkinan_inheren' => $r->{'SKALA KEMUNGKINAN INHEREN'},
                'skala_dampak_target' => $r->{'SKALA DAMPAK TARGET'},
                'skala_kemungkinan_target' => $r->{'SKALA KEMUNGKINAN TARGET'},
            ];
        }

        $iroPd = IroPd::whereHas('user', fn ($q) => $scopeOpd($q))
            ->when($tahun, fn ($q) => $q->where('TAHUN DINILAI RISIKO', (string) $tahun))
            ->whereNotNull('RENCANA TINDAK PENGENDALIAN')
            ->where('RENCANA TINDAK PENGENDALIAN', '!=', '')
            ->with('user.opd')
            ->orderBy('id')
            ->get();
        foreach ($iroPd as $r) {
            $daftar[] = [
                'tipe' => 'iro_pd',
                'id' => $r->id,
                'label' => $r->{'RENCANA TINDAK PENGENDALIAN'},
                'konteks' => 'Risiko Operasional OPD: '.$r->{'URAIAN RISIKO'},
                'opd_id' => $r->user?->opd_id,
                'opd_nama' => $r->user?->opd?->nama,
                'tahun' => $this->toIntOrNull($r->{'TAHUN DINILAI RISIKO'}),
                'skala_dampak' => $r->{'SKALA DAMPAK'},
                'skala_kemungkinan' => $r->{'SKALA KEMUNGKINAN'},
                'skala_dampak_inheren' => $r->{'SKALA DAMPAK INHEREN'},
                'skala_kemungkinan_inheren' => $r->{'SKALA KEMUNGKINAN INHEREN'},
                'skala_dampak_target' => $r->{'SKALA DAMPAK TARGET'},
                'skala_kemungkinan_target' => $r->{'SKALA KEMUNGKINAN TARGET'},
            ];
        }

        $ceeRtp = CeeRtp::with(['unsur', 'opd'])
            ->when($opdId, fn ($q) => $q->where('opd_id', $opdId))
            ->when($tahun, fn ($q) => $q->where('tahun_penilaian', $tahun))
            ->whereNotNull('rencana_tindak_pengendalian')
            ->where('rencana_tindak_pengendalian', '!=', '')
            ->orderBy('id')
            ->get();
        foreach ($ceeRtp as $r) {
            $daftar[] = [
                'tipe' => 'cee_rtp',
                'id' => $r->id,
                'label' => $r->rencana_tindak_pengendalian,
                'konteks' => 'RTP atas CEE ('.($r->unsur?->kode ?? '-').'. '.($r->unsur?->nama ?? '-').'): '.$r->kondisi_kurang_memadai,
                'opd_id' => $r->opd_id,
                'opd_nama' => $r->opd?->nama,
                'tahun' => $r->tahun_penilaian,
                // CEE tidak punya skala risiko (bukan penilaian risiko) —
                // Skala Aktual di Form 9 tidak relevan utk sumber ini.
                'skala_dampak' => null,
                'skala_kemungkinan' => null,
                'skala_dampak_inheren' => null,
                'skala_kemungkinan_inheren' => null,
                'skala_dampak_target' => null,
                'skala_kemungkinan_target' => null,
            ];
        }

        // RTP terbaru dulu (Tahun Dinilai Risiko tertinggi) — monitoring bisa
        // dilakukan atas RTP yg target pelaksanaannya tahun depan/lebih,
        // jadi urutan ini relevan terutama saat tampilan lintas-tahun.
        usort($daftar, fn ($a, $b) => ($b['tahun'] ?? 0) <=> ($a['tahun'] ?? 0));

        return $daftar;
    }

    /** Kolom TAHUN DINILAI RISIKO kadang berisi teks kosong/non-digit. */
    private function toIntOrNull($value): ?int
    {
        $value = trim((string) $value);

        return ctype_digit($value) ? (int) $value : null;
    }

    /**
     * Baris Form 8 & 9: RTP gabungan, ditandai kemiripannya, dipasangkan
     * dengan baris monitoring yang sudah ada.
     *
     * @return list<array<string, mixed>>
     */
    public function barisForm89(?int $opdId, ?int $tahun, bool $isAdmin): array
    {
        $rtpGabungan = ($opdId || $isAdmin) ? $this->rtpGabungan($opdId, $tahun) : [];

        // Perdep meminta dokumen RTP akhir diselaraskan agar tidak duplikatif:
        // RTP dari CEE dan RTP dari register risiko bisa merumuskan kebutuhan
        // pengendalian yang sama, lalu satu pekerjaan dipantau dua kali dan
        // capaiannya terhitung ganda. Di sini hanya ditandai — lihat
        // RtpKemiripanService.
        $rtpGabungan = $this->kemiripan->tandai($rtpGabungan);

        // unique(rtp_sumber_tipe, rtp_sumber_id) TANPA tahun_penilaian —
        // satu RTP sumber cuma py SATU baris monitoring sepanjang waktu
        // (kolom tahun_penilaian di MonitoringRtp cuma mencatat tahun submit
        // terakhir, bukan bagian dari identitas unik). Jadi key lookup tetap
        // "tipe:id" sama seperti sebelumnya, TIDAK boleh disertai tahun —
        // kalau opd_id di-scope (bukan lintas-OPD), filter tahun_penilaian
        // di sini justru bisa menyembunyikan monitoring yg sudah pernah
        // diisi tahun lalu utk RTP yg sama; dibiarkan tanpa filter tahun
        // supaya monitoring_id/isFilled tetap akurat apa pun tahun yg
        // sedang ditampilkan.
        $existingQuery = MonitoringRtp::query();
        if ($opdId) {
            $existingQuery->where('opd_id', $opdId);
        }
        $existing = ($opdId || $isAdmin)
            ? $existingQuery->get()->keyBy(fn ($m) => $m->rtp_sumber_tipe.':'.$m->rtp_sumber_id)
            : collect();

        $rows = collect($rtpGabungan)->map(function ($rtp) use ($existing) {
            $key = $rtp['tipe'].':'.$rtp['id'];
            $monitoring = $existing->get($key);

            return [
                'rtp_sumber_tipe' => $rtp['tipe'],
                'rtp_sumber_id' => $rtp['id'],
                'label' => $rtp['label'],
                'konteks' => $rtp['konteks'],
                'opd_id' => $rtp['opd_id'],
                'opd_nama' => $rtp['opd_nama'],
                'tahun' => $rtp['tahun'],
                'kemiripan' => $rtp['kemiripan'] ?? [],
                'monitoring_id' => $monitoring?->id,
                'media_komunikasi' => $monitoring?->media_komunikasi,
                'penyedia_informasi' => $monitoring?->penyedia_informasi,
                'penerima_informasi' => $monitoring?->penerima_informasi,
                'triwulan_rencana_komunikasi' => $monitoring?->triwulan_rencana_komunikasi,
                'tahun_rencana_komunikasi' => $monitoring?->tahun_rencana_komunikasi,
                'realisasi_waktu_komunikasi' => $monitoring?->realisasi_waktu_komunikasi,
                'keterangan_komunikasi' => $monitoring?->keterangan_komunikasi,
                'metode_pemantauan' => $monitoring?->metode_pemantauan,
                'penanggung_jawab_pemantauan' => $monitoring?->penanggung_jawab_pemantauan,
                'triwulan_rencana_pemantauan' => $monitoring?->triwulan_rencana_pemantauan,
                'tahun_rencana_pemantauan' => $monitoring?->tahun_rencana_pemantauan,
                'uji_coba_triwulan' => $monitoring?->uji_coba_triwulan,
                'uji_coba_tahun' => $monitoring?->uji_coba_tahun,
                'uji_coba_hasil' => $monitoring?->uji_coba_hasil,
                'realisasi_waktu_pemantauan' => $monitoring?->realisasi_waktu_pemantauan,
                'keterangan_pemantauan' => $monitoring?->keterangan_pemantauan,
                // Basis hitung Skala Aktual — arah reduksi (K/D) ditentukan
                // dari kategori RESPON RISIKO pada `label` (RENCANA TINDAK
                // PENGENDALIAN, sudah ada di atas). D default = Dampak
                // Residual, K default = K Inheren, null utk sumber cee_rtp
                // (tidak py skala risiko sama sekali). Inheren/Residual/
                // Target diteruskan APA ADANYA (read-only) utk dipakai
                // matriks "Isi Nilai Risiko Aktual" — hanya titik Aktual yg
                // bisa diedit di sana, 3 lainnya sekadar tampil sbg konteks.
                'skala_dampak' => $rtp['skala_dampak'],
                'skala_kemungkinan' => $rtp['skala_kemungkinan'],
                'skala_dampak_inheren' => $rtp['skala_dampak_inheren'],
                'skala_kemungkinan_inheren' => $rtp['skala_kemungkinan_inheren'],
                'skala_dampak_target' => $rtp['skala_dampak_target'],
                'skala_kemungkinan_target' => $rtp['skala_kemungkinan_target'],
                'kategori_existing_control_aktual' => $monitoring?->kategori_existing_control_aktual,
                'skala_dampak_aktual' => $monitoring?->skala_dampak_aktual,
                'skala_kemungkinan_aktual' => $monitoring?->skala_kemungkinan_aktual,
                'skala_risiko_aktual' => $monitoring?->skala_risiko_aktual,
            ];
        })->values()->all();

        return $rows;
    }

    /**
     * Skala D/K Inheren + Dampak Residual dari RTP sumber (irs_pemda/
     * irs_pd/iro_pd) — basis hitung Skala Aktual, sama pola persis dgn
     * hitungKemungkinanTerkendali() di RiskReferenceDataService (K basis =
     * Inheren, D basis = Residual/current). cee_rtp tidak py skala risiko
     * sama sekali -> null (Skala Aktual tidak berlaku utk sumber ini).
     */
    private function skalaBasisDariSumber(string $tipe, int $id): array
    {
        $modelClass = self::RISK_MODELS[$tipe] ?? null;
        if ($modelClass === null || $modelClass === CeeRtp::class) {
            return ['dampak' => null, 'dampak_inheren' => null, 'kemungkinan_inheren' => null, 'rtp' => null];
        }

        $row = $modelClass::find($id);

        return [
            'dampak' => $row?->{'SKALA DAMPAK'},
            'dampak_inheren' => $row?->{'SKALA DAMPAK INHEREN'},
            'kemungkinan_inheren' => $row?->{'SKALA KEMUNGKINAN INHEREN'},
            'rtp' => $row?->{'RENCANA TINDAK PENGENDALIAN'},
        ];
    }

    /**
     * Skala Aktual dari isian Form 9.
     *
     * @param  array<string, mixed>  $data
     * @return array{0: mixed, 1: mixed, 2: mixed} dampak, kemungkinan, skala risiko aktual
     */
    public function hitungSkalaAktual(array $data): array
    {
        // Hitung Skala Risiko Aktual dari kategori (jika diisi) — arah
        // reduksi (K, D, atau keduanya) ditentukan dari RESPON RISIKO pada
        // RTP sumber (Avoid/Abate -> K, Mitigate/Share-Transfer -> D),
        // sesuai prinsip COSO ERM (kontrol preventif vs mitigatif/
        // pengalihan) — sama logika dgn Skala Target di
        // RiskReferenceDataService::hitungSemuaSkala(). Sumbu yg tidak
        // ditekan: K fallback ke K Inheren, D fallback ke D Residual
        // (bukan D Inheren, supaya Aktual tidak tampak lebih buruk dari
        // kondisi sekarang kalau D Inheren jauh lebih tinggi).
        $kategoriAktual = $this->riskRef->ekstrakKategoriKontrol($data['kategori_existing_control_aktual'] ?? null);
        $skalaRisikoAktual = null;
        $dampakAktual = $data['skala_dampak_aktual'] ?? null;
        $kemungkinanAktual = $data['skala_kemungkinan_aktual'] ?? null;

        if ($kategoriAktual !== null || $dampakAktual || $kemungkinanAktual) {
            $basis = $this->skalaBasisDariSumber($data['rtp_sumber_tipe'], (int) $data['rtp_sumber_id']);
            $arah = $this->riskRef->arahReduksiRtp($basis['rtp']);

            $dampakAktual = $dampakAktual ?: (
                $kategoriAktual !== null && $arah['dampak']
                    ? ($this->riskRef->hitungDampakTerkendali($basis['dampak_inheren'], $kategoriAktual) ?? $basis['dampak'])
                    : $basis['dampak']
            );
            $kemungkinanAktual = $kemungkinanAktual ?: (
                $kategoriAktual !== null && $arah['kemungkinan']
                    ? ($this->riskRef->hitungKemungkinanTerkendali($basis['kemungkinan_inheren'], $kategoriAktual) ?? $basis['kemungkinan_inheren'])
                    : $basis['kemungkinan_inheren']
            );
            $skalaRisikoAktual = $this->riskRef->hitungSkala($dampakAktual ?: null, $kemungkinanAktual ?: null)['skala_risiko'];
        }

        return [$dampakAktual, $kemungkinanAktual, $skalaRisikoAktual];
    }

    /**
     * Simpan satu baris monitoring RTP (Form 8 & 9). Kuncinya (rtp_sumber_tipe,
     * rtp_sumber_id) — satu RTP sumber cuma punya SATU baris monitoring,
     * disimpan/diedit lewat endpoint yang sama.
     *
     * @param  array<string, mixed>  $data
     */
    public function simpanMonitoring(array $data, int $penggunaId): void
    {
        [$dampakAktual, $kemungkinanAktual, $skalaRisikoAktual] = $this->hitungSkalaAktual($data);

        // withTrashed()->firstOrNew() (bukan updateOrCreate biasa) — baris
        // Monitoring bisa sudah soft-deleted mengikuti RTP sumbernya yang
        // sempat dihapus lalu di-restore (lihat CascadeSoftDeletesToMonitoring).
        // updateOrCreate() query default MENGECUALIKAN trashed, jadi akan
        // membuat baris DUPLIKAT (rtp_sumber_tipe, rtp_sumber_id) yang sama
        // alih-alih menemukan & memulihkan baris lama.
        // Dibungkus SafeUpsert krn firstOrNew()+save() di bawah ini SELECT
        // dulu baru INSERT: dua staf OPD yang sama menyimpan monitoring RTP
        // yang sama bersamaan akan menabrak monitoring_rtp_sumber_unique.
        SafeUpsert::run(function () use ($data, $penggunaId, $dampakAktual, $kemungkinanAktual, $skalaRisikoAktual) {
            $monitoring = MonitoringRtp::withTrashed()->firstOrNew([
                'rtp_sumber_tipe' => $data['rtp_sumber_tipe'],
                'rtp_sumber_id' => $data['rtp_sumber_id'],
            ]);
            if ($monitoring->trashed()) {
                $monitoring->restore();
            }
            $monitoring->fill([
                'opd_id' => $data['opd_id'],
                'tahun_penilaian' => $data['tahun'],
                'media_komunikasi' => $data['media_komunikasi'] ?? null,
                'penyedia_informasi' => $data['penyedia_informasi'] ?? null,
                'penerima_informasi' => $data['penerima_informasi'] ?? null,
                'triwulan_rencana_komunikasi' => $data['triwulan_rencana_komunikasi'] ?? null,
                'tahun_rencana_komunikasi' => $data['tahun_rencana_komunikasi'] ?? null,
                'realisasi_waktu_komunikasi' => $data['realisasi_waktu_komunikasi'] ?? null,
                'keterangan_komunikasi' => $data['keterangan_komunikasi'] ?? null,
                'metode_pemantauan' => $data['metode_pemantauan'] ?? null,
                'penanggung_jawab_pemantauan' => $data['penanggung_jawab_pemantauan'] ?? null,
                'triwulan_rencana_pemantauan' => $data['triwulan_rencana_pemantauan'] ?? null,
                'tahun_rencana_pemantauan' => $data['tahun_rencana_pemantauan'] ?? null,
                'uji_coba_triwulan' => $data['uji_coba_triwulan'] ?? null,
                'uji_coba_tahun' => $data['uji_coba_tahun'] ?? null,
                'uji_coba_hasil' => $data['uji_coba_hasil'] ?? null,
                'realisasi_waktu_pemantauan' => $data['realisasi_waktu_pemantauan'] ?? null,
                'keterangan_pemantauan' => $data['keterangan_pemantauan'] ?? null,
                'kategori_existing_control_aktual' => $data['kategori_existing_control_aktual'] ?? null,
                'skala_dampak_aktual' => $dampakAktual ?: null,
                'skala_kemungkinan_aktual' => $kemungkinanAktual ?: null,
                'skala_risiko_aktual' => $skalaRisikoAktual,
                'submitted_by' => $penggunaId,
            ])->save();
        });
    }

    /**
     * $opdId null = LINTAS-OPD (hanya boleh dipanggil utk admin/super-admin,
     * lihat form10()); $tahun null = LINTAS-TAHUN. Sama pola dgn
     * rtpGabungan() — opd_id/opd_nama/tahun disertakan per-baris supaya
     * frontend bisa menampilkan asal baris saat tampilan lintas.
     */
    public function risikoGabungan(?int $opdId, ?int $tahun): array
    {
        $daftar = [];

        $scopeOpd = fn ($q) => $opdId ? $q->where('opd_id', $opdId) : $q;

        $irsPemda = IrsPemda::whereHas('user', fn ($q) => $scopeOpd($q))
            ->when($tahun, fn ($q) => $q->where('TAHUN DINILAI RISIKO', (string) $tahun))
            ->where('URAIAN RISIKO', '!=', '')
            ->whereNotNull('URAIAN RISIKO')
            ->with('user.opd')
            ->orderBy('id')
            ->get();
        foreach ($irsPemda as $r) {
            $daftar[] = [
                'tipe' => 'irs_pemda',
                'id' => $r->id,
                'label' => $r->{'URAIAN RISIKO'},
                'konteks' => 'Risiko Strategis Pemda',
                'opd_id' => $r->user?->opd_id,
                'opd_nama' => $r->user?->opd?->nama,
                'tahun' => $this->toIntOrNull($r->{'TAHUN DINILAI RISIKO'}),
            ];
        }

        $irsPd = IrsPd::whereHas('user', fn ($q) => $scopeOpd($q))
            ->when($tahun, fn ($q) => $q->where('TAHUN DINILAI RISIKO', (string) $tahun))
            ->where('URAIAN RISIKO', '!=', '')
            ->whereNotNull('URAIAN RISIKO')
            ->with('user.opd')
            ->orderBy('id')
            ->get();
        foreach ($irsPd as $r) {
            $daftar[] = [
                'tipe' => 'irs_pd',
                'id' => $r->id,
                'label' => $r->{'URAIAN RISIKO'},
                'konteks' => 'Risiko Strategis OPD',
                'opd_id' => $r->user?->opd_id,
                'opd_nama' => $r->user?->opd?->nama,
                'tahun' => $this->toIntOrNull($r->{'TAHUN DINILAI RISIKO'}),
            ];
        }

        $iroPd = IroPd::whereHas('user', fn ($q) => $scopeOpd($q))
            ->when($tahun, fn ($q) => $q->where('TAHUN DINILAI RISIKO', (string) $tahun))
            ->where('URAIAN RISIKO', '!=', '')
            ->whereNotNull('URAIAN RISIKO')
            ->with('user.opd')
            ->orderBy('id')
            ->get();
        foreach ($iroPd as $r) {
            $daftar[] = [
                'tipe' => 'iro_pd',
                'id' => $r->id,
                'label' => $r->{'URAIAN RISIKO'},
                'konteks' => 'Risiko Operasional OPD',
                'opd_id' => $r->user?->opd_id,
                'opd_nama' => $r->user?->opd?->nama,
                'tahun' => $this->toIntOrNull($r->{'TAHUN DINILAI RISIKO'}),
            ];
        }

        // Risiko terbaru dulu (Tahun Dinilai Risiko tertinggi) — sama
        // alasannya dgn rtpGabungan(): monitoring/pencatatan kejadian bisa
        // relevan lintas-tahun.
        usort($daftar, fn ($a, $b) => ($b['tahun'] ?? 0) <=> ($a['tahun'] ?? 0));

        return $daftar;
    }

    /**
     * Baris Form 10: risiko gabungan dipasangkan dengan pencatatan kejadian
     * yang sudah ada.
     *
     * @return list<array<string, mixed>>
     */
    public function barisForm10(?int $opdId, ?int $tahun, bool $isAdmin): array
    {
        $risikoGabungan = ($opdId || $isAdmin) ? $this->risikoGabungan($opdId, $tahun) : [];

        // BEDA dari monitoring_rtp: unique constraint pencatatan_kejadian_risiko
        // MENYERTAKAN tahun_penilaian (risiko yg sama bisa dicatat kejadian
        // BEDA di tahun berbeda — satu risiko sumber bisa py BEBERAPA baris
        // pencatatan). Saat tahun spesifik dipilih, filter ketat ke tahun itu
        // (perilaku asli, 1 baris per risiko). Saat "Semua Tahun" ($tahun
        // null), ambil pencatatan TERBARU per risiko (bukan sembarang) utk
        // representasi status "sudah dicatat"/prefill form — konsisten dgn
        // urutan "terbaru dulu" yg dipakai risikoGabungan().
        $existingQuery = PencatatanKejadianRisiko::query();
        if ($opdId) {
            $existingQuery->where('opd_id', $opdId);
        }
        if ($tahun) {
            $existingQuery->where('tahun_penilaian', $tahun);
        }
        // orderBy ASCENDING (bukan desc) — Collection::keyBy() menyimpan
        // baris TERAKHIR yg diproses per key (menimpa, bukan mengabaikan
        // duplikat pertama), jadi utk mendapatkan pencatatan tahun TERBESAR
        // per risiko, baris itu justru harus diproses PALING AKHIR.
        $existing = ($opdId || $isAdmin)
            ? $existingQuery->orderBy('tahun_penilaian')->get()
                ->keyBy(fn ($p) => $p->risiko_tipe.':'.$p->risiko_id)
            : collect();

        $rows = collect($risikoGabungan)->map(function ($risiko) use ($existing) {
            $key = $risiko['tipe'].':'.$risiko['id'];
            $pencatatan = $existing->get($key);

            return [
                'risiko_tipe' => $risiko['tipe'],
                'risiko_id' => $risiko['id'],
                'label' => $risiko['label'],
                'konteks' => $risiko['konteks'],
                'opd_id' => $risiko['opd_id'],
                'opd_nama' => $risiko['opd_nama'],
                'tahun' => $risiko['tahun'],
                'pencatatan_id' => $pencatatan?->id,
                'laporan_kejadian_id' => $pencatatan?->laporan_kejadian_id,
                'tanggal_terjadi' => $pencatatan?->tanggal_terjadi?->format('Y-m-d'),
                'sebab_saat_kejadian' => $pencatatan?->sebab_saat_kejadian,
                'dampak_saat_kejadian' => $pencatatan?->dampak_saat_kejadian,
                'keterangan_kejadian' => $pencatatan?->keterangan_kejadian,
                'triwulan_rencana_rtp' => $pencatatan?->triwulan_rencana_rtp,
                'tahun_rencana_rtp' => $pencatatan?->tahun_rencana_rtp,
                'realisasi_pelaksanaan_rtp' => $pencatatan?->realisasi_pelaksanaan_rtp,
                'keterangan_rtp' => $pencatatan?->keterangan_rtp,
            ];
        })->values()->all();

        return $rows;
    }

    /**
     * Simpan satu pencatatan kejadian risiko (Form 10).
     *
     * @param  array<string, mixed>  $data
     */
    public function simpanPencatatan(array $data, int $penggunaId): void
    {
        // withTrashed() — sama alasan seperti storeOrUpdate89(): baris ini
        // bisa sudah soft-deleted mengikuti risiko sumbernya yang sempat
        // dihapus lalu di-restore (CascadeSoftDeletesToMonitoring). Query
        // updateOrCreate() default mengecualikan trashed, jadi bisa berakhir
        // duplikat (risiko_tipe, risiko_id, tahun_penilaian) alih-alih
        // menemukan & memulihkan baris lama.
        // Dibungkus SafeUpsert dgn alasan yg sama spt storeOrUpdate89():
        // SELECT lalu INSERT, di atas tabel berindeks unik.
        SafeUpsert::run(function () use ($data, $penggunaId) {
            $existing = PencatatanKejadianRisiko::withTrashed()
                ->where('risiko_tipe', $data['risiko_tipe'])
                ->where('risiko_id', $data['risiko_id'])
                ->where('tahun_penilaian', $data['tahun'])
                ->first();

            $pencatatan = $existing ?? new PencatatanKejadianRisiko;
            if ($pencatatan->trashed()) {
                $pencatatan->restore();
            }
            $pencatatan->fill([
                'risiko_tipe' => $data['risiko_tipe'],
                'risiko_id' => $data['risiko_id'],
                'tahun_penilaian' => $data['tahun'],
                'opd_id' => $data['opd_id'],
                // Jangan timpa laporan_kejadian_id yg sudah tertaut jadi null
                // hanya krn request penyimpanan RUTIN (edit biasa) tidak
                // mengirim field ini — field ini HANYA terisi via alur
                // "Catat ke Form 10" (prefill_laporan_kejadian_id di URL),
                // sekali tertaut harus tetap tertaut di edit2 berikutnya.
                'laporan_kejadian_id' => $data['laporan_kejadian_id'] ?? $existing?->laporan_kejadian_id,
                'tanggal_terjadi' => $data['tanggal_terjadi'] ?? null,
                'sebab_saat_kejadian' => $data['sebab_saat_kejadian'] ?? null,
                'dampak_saat_kejadian' => $data['dampak_saat_kejadian'] ?? null,
                'keterangan_kejadian' => $data['keterangan_kejadian'] ?? null,
                'triwulan_rencana_rtp' => $data['triwulan_rencana_rtp'] ?? null,
                'tahun_rencana_rtp' => $data['tahun_rencana_rtp'] ?? null,
                'realisasi_pelaksanaan_rtp' => $data['realisasi_pelaksanaan_rtp'] ?? null,
                'keterangan_rtp' => $data['keterangan_rtp'] ?? null,
                'submitted_by' => $penggunaId,
            ])->save();
        });
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MembatasiAksesOpd;
use App\Models\LaporanKejadianRisiko;
use App\Models\Opd;
use App\Models\RtpKemiripanDiabaikan;
use App\Services\MonitoringEvaluasiService;
use App\Services\RiskReferenceDataService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

/**
 * Form Input "Monitoring dan Evaluasi" — Lampiran 5 Form 8, 9 & 10 Perdep
 * PPKD No.4/2019, menu BARU di antara "Form Input" dan "Form Cetak" (dari
 * Tahap 4 & 5 Bab III: Informasi & Komunikasi, dan Pemantauan).
 *
 * - Form 8 & 9: berbagi basis data SAMA (satu baris RTP = satu baris di
 *   kedua form sekaligus, lihat MonitoringRtp) — RTP sumbernya proyeksi
 *   LIVE dari 4 tempat: IrsPemda/IrsPd/IroPd ('RENCANA TINDAK
 *   PENGENDALIAN', RTP atas risiko) & CeeRtp ('rencana_tindak_pengendalian',
 *   RTP atas CEE/Form 1d). Form 8 = Rencana & Realisasi Pengkomunikasian,
 *   Form 9 = Rencana & Realisasi Pemantauan.
 * - Form 10: Pencatatan Kejadian Risiko & Pelaksanaan RTP — basisnya
 *   RISIKO (bukan RTP), proyeksi LIVE dari IrsPemda/IrsPd/IroPd. BEDA dari
 *   fitur "Lapor Kejadian Risiko" (laporan insiden publik via QR) — ini
 *   kertas kerja resmi UPR, per-OPD, wajib pilih OPD sama seperti CEE.
 */
class MonitoringEvaluasiController extends Controller
{
    use MembatasiAksesOpd;

    public const TRIWULAN_OPTIONS = ['I', 'II', 'III', 'IV'];

    public const TRIWULAN_LABELS = [
        'I' => 'Triwulan I (Januari/Februari/Maret)',
        'II' => 'Triwulan II (April/Mei/Juni)',
        'III' => 'Triwulan III (Juli/Agustus/September)',
        'IV' => 'Triwulan IV (Oktober/November/Desember)',
    ];

    public function __construct(
        private RiskReferenceDataService $riskRef,
        private MonitoringEvaluasiService $monitoring,
    ) {}

    private function opdOptions(Request $request)
    {
        $user = $request->user();
        if ($user->opd_id && ! $user->canViewAllOpd()) {
            return Opd::where('id', $user->opd_id)->get(['id', 'nama']);
        }

        return Opd::orderBy('nama')->get(['id', 'nama']);
    }

    /**
     * PIC biasa hanya boleh akses Monitoring & Evaluasi OPD miliknya sendiri.
     *
     * Dulu berkas ini menyalin pemeriksaan CeeFormController — termasuk
     * menyalin bentuk IDOR-nya. Sekarang keduanya memanggil penjaga yang sama.
     */
    private function ensureOpdAccess(Request $request, ?int $opdId): void
    {
        $this->tolakOpdLain(
            $request,
            $opdId,
            'Anda hanya dapat mengakses Monitoring & Evaluasi untuk OPD Anda sendiri.',
        );
    }

    public function form89(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->canViewAllOpd();

        // Admin/super-admin: opd_id null = LINTAS-OPD (sesuai request query,
        // termasuk sengaja dikosongkan). PIC biasa: SELALU terkunci ke
        // OPD-nya sendiri, tidak pernah null — beda dari CEE/form lain yg
        // mewajibkan pilih OPD dulu, monitoring RTP defaultnya langsung
        // tampil (baik utk PIC maupun admin) krn tujuannya justru melihat
        // riwayat tanpa perlu klik apa pun dulu.
        $opdId = $isAdmin ? ($request->integer('opd_id') ?: null) : $user->opd_id;
        $this->ensureOpdAccess($request, $opdId);

        // tahun TIDAK di-fallback ke tahun_penilaian aktif — biarkan null
        // ("Semua Tahun") kalau user belum memilih, supaya default landing
        // langsung menampilkan riwayat RTP lintas-tahun (2 lines of defense:
        // PIC tetap lingkup OPD sendiri, hanya admin yg juga lintas-OPD).
        $tahun = $request->filled('tahun') ? $request->integer('tahun') : null;

        $rows = $this->monitoring->barisForm89($opdId, $tahun, $isAdmin);

        return Inertia::render('monitoring-evaluasi/Form89', [
            'opdOptions' => $this->opdOptions($request),
            'opdId' => $opdId,
            'tahun' => $tahun,
            'isAdmin' => $isAdmin,
            'triwulanOptions' => self::TRIWULAN_OPTIONS,
            'triwulanLabels' => self::TRIWULAN_LABELS,
            'rows' => $rows,
            // Dipakai dialog "Isi Nilai Risiko Aktual" (matriks 5x5) — sama
            // data referensi dgn IRS/IRO. kriteriaDampak/kriteriaKemungkinan
            // disertakan juga (bukan cuma matriksRisiko) supaya popover info
            // Dampak/Kemungkinan di RiskMatrixPickerDialog bisa dipakai sama
            // persis seperti di IRS/IRO, bukan cuma di Form89.
            'riskReference' => collect($this->riskRef->referenceDialogPayload())
                ->only(['matriksRisiko', 'kriteriaDampak', 'kriteriaKemungkinan'])
                ->all(),
        ]);
    }

    /**
     * Tandai satu pasangan RTP sebagai sudah diperiksa dan memang berbeda,
     * sehingga lencana kemiripannya tidak muncul lagi.
     *
     * Kedua RTP wajib milik OPD yang sama dengan OPD yang boleh diakses
     * pengguna — tanpa itu, siapa pun yang bisa membuka Monitoring dapat
     * membungkam peringatan atas RTP OPD lain hanya dengan menebak id-nya.
     */
    public function abaikanKemiripan(Request $request)
    {
        $data = $request->validate([
            'opd_id' => ['required', 'integer', 'exists:opd,id'],
            'tipe_a' => ['required', Rule::in(array_keys(MonitoringEvaluasiService::RISK_MODELS))],
            'id_a' => ['required', 'integer'],
            'tipe_b' => ['required', Rule::in(array_keys(MonitoringEvaluasiService::RISK_MODELS))],
            'id_b' => ['required', 'integer'],
            'alasan' => ['nullable', 'string', 'max:500'],
        ]);

        $opdId = (int) $data['opd_id'];
        $this->ensureOpdAccess($request, $opdId);
        $this->monitoring->pastikanSumberMilikOpd($data['tipe_a'], (int) $data['id_a'], $opdId);
        $this->monitoring->pastikanSumberMilikOpd($data['tipe_b'], (int) $data['id_b'], $opdId);

        if ($data['tipe_a'] === $data['tipe_b'] && (int) $data['id_a'] === (int) $data['id_b']) {
            return back()->with('error', 'Kedua RTP yang dirujuk sama, tidak ada yang perlu diperiksa.');
        }

        [$tipeA, $idA, $tipeB, $idB] = RtpKemiripanDiabaikan::bakukan(
            $data['tipe_a'],
            (int) $data['id_a'],
            $data['tipe_b'],
            (int) $data['id_b'],
        );

        RtpKemiripanDiabaikan::updateOrCreate(
            ['tipe_a' => $tipeA, 'id_a' => $idA, 'tipe_b' => $tipeB, 'id_b' => $idB],
            ['diabaikan_oleh' => $request->user()->id, 'alasan' => $data['alasan'] ?? null],
        );

        return back()->with('success', 'Pasangan RTP ditandai sudah diperiksa dan memang berbeda.');
    }

    private function monitoringValidationRules(): array
    {
        return [
            'rtp_sumber_tipe' => ['required', Rule::in(['irs_pemda', 'irs_pd', 'iro_pd', 'cee_rtp'])],
            'rtp_sumber_id' => ['required', 'integer'],
            'opd_id' => ['required', 'exists:opd,id'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'media_komunikasi' => ['nullable', 'string', 'max:255'],
            'penyedia_informasi' => ['nullable', 'string', 'max:255'],
            'penerima_informasi' => ['nullable', 'string', 'max:255'],
            'triwulan_rencana_komunikasi' => ['nullable', Rule::in(self::TRIWULAN_OPTIONS)],
            'tahun_rencana_komunikasi' => ['nullable', 'integer', 'digits:4'],
            'realisasi_waktu_komunikasi' => ['nullable', 'string', 'max:255'],
            'keterangan_komunikasi' => ['nullable', 'string'],
            'metode_pemantauan' => ['nullable', 'string', 'max:255'],
            'penanggung_jawab_pemantauan' => ['nullable', 'string', 'max:255'],
            'triwulan_rencana_pemantauan' => ['nullable', Rule::in(self::TRIWULAN_OPTIONS)],
            'tahun_rencana_pemantauan' => ['nullable', 'integer', 'digits:4'],
            // Uji coba penerapan pengendalian — langkah ke-4 dari enam langkah
            // membangun infrastruktur pengendalian pada Perdep halaman
            // berlabel 76. Hasilnya menjadi dasar langkah ke-5, menyempurnakan
            // rancangan sebelum pengendalian ditetapkan berlaku.
            'uji_coba_triwulan' => ['nullable', Rule::in(self::TRIWULAN_OPTIONS)],
            'uji_coba_tahun' => ['nullable', 'integer', 'digits:4'],
            'uji_coba_hasil' => ['nullable', 'string'],
            'realisasi_waktu_pemantauan' => ['nullable', 'string', 'max:255'],
            'keterangan_pemantauan' => ['nullable', 'string'],
            // Skala Aktual (hasil re-assessment risiko saat monitoring) —
            // dipindah dari form input IRS/IRO ke sini krn levelnya per-RTP,
            // bukan per-risiko. Kategori tersimpan format CategorizedTextarea
            // "KODE (uraian)", kode-nya diekstrak & skala dihitung di
            // storeOrUpdate89() (sama pola dgn RiskReferenceDataService).
            'kategori_existing_control_aktual' => ['nullable', 'string'],
            'skala_dampak_aktual' => ['nullable', 'integer', 'min:1', 'max:5'],
            'skala_kemungkinan_aktual' => ['nullable', 'integer', 'min:1', 'max:5'],
        ];
    }

    public function storeOrUpdate89(Request $request)
    {
        $data = $request->validate($this->monitoringValidationRules());

        $this->ensureOpdAccess($request, (int) $data['opd_id']);
        $this->monitoring->pastikanSumberMilikOpd($data['rtp_sumber_tipe'], (int) $data['rtp_sumber_id'], (int) $data['opd_id']);

        $this->monitoring->simpanMonitoring($data, $request->user()->id);

        return back()->with('success', 'Monitoring RTP berhasil disimpan.');
    }

    // ── Form 10: Pencatatan Kejadian Risiko & Pelaksanaan RTP ────────────

    public function form10(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->canViewAllOpd();

        // Sama pola dgn form89(): admin boleh lintas-OPD (opd_id null =
        // "Semua OPD"), PIC biasa selalu terkunci ke OPD-nya sendiri.
        $opdId = $isAdmin ? ($request->integer('opd_id') ?: null) : $user->opd_id;
        $this->ensureOpdAccess($request, $opdId);

        // tahun TIDAK di-fallback ke tahun_penilaian aktif — null ("Semua
        // Tahun") berarti tampilkan riwayat lintas-tahun sbg default.
        $tahun = $request->filled('tahun') ? $request->integer('tahun') : null;

        $rows = $this->monitoring->barisForm10($opdId, $tahun, $isAdmin);

        return Inertia::render('monitoring-evaluasi/Form10', [
            'opdOptions' => $this->opdOptions($request),
            'opdId' => $opdId,
            'tahun' => $tahun,
            'isAdmin' => $isAdmin,
            'triwulanOptions' => self::TRIWULAN_OPTIONS,
            'triwulanLabels' => self::TRIWULAN_LABELS,
            'rows' => $rows,
            // Prefill dari tombol "Catat ke Form 10" (halaman Rekap Lapor
            // Kejadian) — murni informasi UI (auto-scroll/expand/isi kartu
            // terkait), request simpan tetap lewat storeOrUpdate10() biasa.
            // null kalau halaman dibuka langsung (bukan dari tombol itu).
            'prefill' => $request->filled('prefill_risiko_tipe') ? [
                'risiko_tipe' => $request->string('prefill_risiko_tipe')->toString(),
                'risiko_id' => $request->integer('prefill_risiko_id'),
                'tanggal_terjadi' => $request->string('prefill_tanggal_terjadi')->toString() ?: null,
                'sebab' => $request->string('prefill_sebab')->toString() ?: null,
                'dampak' => $request->string('prefill_dampak')->toString() ?: null,
                'laporan_kejadian_id' => $request->integer('prefill_laporan_kejadian_id') ?: null,
            ] : null,
        ]);
    }

    private function pencatatanValidationRules(): array
    {
        return [
            'risiko_tipe' => ['required', Rule::in(['irs_pemda', 'irs_pd', 'iro_pd'])],
            'risiko_id' => ['required', 'integer'],
            'opd_id' => ['required', 'exists:opd,id'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'laporan_kejadian_id' => ['nullable', 'exists:laporan_kejadian_risiko,id'],
            'tanggal_terjadi' => ['nullable', 'date'],
            'sebab_saat_kejadian' => ['nullable', 'string'],
            'dampak_saat_kejadian' => ['nullable', 'string'],
            'keterangan_kejadian' => ['nullable', 'string'],
            'triwulan_rencana_rtp' => ['nullable', Rule::in(self::TRIWULAN_OPTIONS)],
            'tahun_rencana_rtp' => ['nullable', 'integer', 'digits:4'],
            'realisasi_pelaksanaan_rtp' => ['nullable', 'string', 'max:255'],
            'keterangan_rtp' => ['nullable', 'string'],
        ];
    }

    public function storeOrUpdate10(Request $request)
    {
        $data = $request->validate($this->pencatatanValidationRules());

        $this->ensureOpdAccess($request, (int) $data['opd_id']);
        $this->monitoring->pastikanSumberMilikOpd($data['risiko_tipe'], (int) $data['risiko_id'], (int) $data['opd_id']);

        // #11: laporan_kejadian_id (kalau ada) jg wajib milik OPD yg sama —
        // cegah menautkan laporan warga OPD lain ke Form 10 OPD ini.
        if (! empty($data['laporan_kejadian_id'])) {
            $laporanOpdId = LaporanKejadianRisiko::whereKey($data['laporan_kejadian_id'])->value('opd_id');
            if ($laporanOpdId === null || (int) $laporanOpdId !== (int) $data['opd_id']) {
                abort(403, 'Laporan kejadian yang dirujuk bukan milik OPD tersebut.');
            }
        }

        $this->monitoring->simpanPencatatan($data, $request->user()->id);

        return back()->with('success', 'Pencatatan Kejadian Risiko berhasil disimpan.');
    }
}

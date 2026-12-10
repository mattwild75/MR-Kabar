<?php

namespace App\Services;

use App\Models\CeeRtp;
use App\Models\CeeSimpulan;
use App\Models\CeeUnsur;
use App\Models\IroPd;
use App\Models\IrsPd;
use App\Models\IrsPemda;
use App\Models\LaporanNarasi;
use App\Models\MonitoringRtp;
use App\Models\Opd;
use App\Models\PencatatanKejadianRisiko;
use App\Models\StrukturPengelolaRisiko;
use App\Support\SafeUpsert;
use Illuminate\Support\Collection;

/**
 * Perakitan isi Form Cetak Laporan 11 sampai 14 (Bab IV Pelaporan dan
 * Lampiran 7 Perdep PPKD No.4/2019): templat narasi bawaan, ringkasan
 * risiko, baris monitoring dan kejadian per triwulan, rekap kepatuhan, dan
 * progres tujuh tahapan per OPD. Dipindah apa adanya dari
 * CetakLaporanController (temuan audit R-16, 11 Desember 2026); controller
 * tinggal memeriksa akses, merender, dan membuat PDF.
 */
class CetakLaporanService
{
    // ── Template default narasi (auto-generate, bisa diedit manual) ──────

    public function defaultTemplate(string $key, string $pemerintahKabkota, int $tahun, ?string $triwulan = null): string
    {
        // Kolom periode dipakai bersama tiga bentuk: triwulan (I sampai IV)
        // untuk Laporan 12 dan 13, serta semester (S1/S2) atau TAHUNAN untuk
        // Laporan 14. Tanpa pembedaan ini, laporan Komite akan berbunyi
        // "Triwulan S1 Tahun 2026".
        $periodeLabel = match (true) {
            $triwulan === null => "Tahun {$tahun}",
            $triwulan === 'TAHUNAN' => "Tahun {$tahun}",
            $triwulan === 'S1' => "Semester I Tahun {$tahun}",
            $triwulan === 'S2' => "Semester II Tahun {$tahun}",
            default => "Triwulan {$triwulan} Tahun {$tahun}",
        };

        return match ($key) {
            'latar_belakang' => "Dalam rangka mendukung akuntabilitas pengelolaan risiko sesuai Peraturan Deputi Bidang Pengawasan Penyelenggaraan Keuangan Daerah Nomor 4 Tahun 2019 tentang Pedoman Pengelolaan Risiko pada Pemerintah Daerah, {$pemerintahKabkota} menyusun laporan pengelolaan risiko periode {$periodeLabel} sebagai bentuk pertanggungjawaban penyelenggaraan Sistem Pengendalian Intern Pemerintah.",
            'dasar_hukum' => "1. Peraturan Pemerintah Nomor 60 Tahun 2008 tentang Sistem Pengendalian Intern Pemerintah;\n2. Peraturan Deputi Bidang Pengawasan Penyelenggaraan Keuangan Daerah Nomor 4 Tahun 2019 tentang Pedoman Pengelolaan Risiko pada Pemerintah Daerah;\n3. Peraturan Kepala Daerah tentang Penyelenggaraan Sistem Pengendalian Intern Pemerintah pada {$pemerintahKabkota}.",
            'maksud_tujuan' => 'Laporan ini disusun dengan maksud dan tujuan memberikan gambaran pelaksanaan pengelolaan risiko, termasuk identifikasi, analisis, dan rencana tindak pengendalian (RTP) atas risiko yang teridentifikasi, sebagai bahan evaluasi dan pengambilan keputusan bagi pimpinan.',
            'ruang_lingkup' => "Ruang lingkup laporan ini meliputi risiko strategis Pemerintah Daerah, risiko strategis Perangkat Daerah, dan risiko operasional Perangkat Daerah yang telah diidentifikasi dan dinilai pada {$periodeLabel}.",
            'penutup' => "Demikian laporan ini disusun sebagai bahan evaluasi penyelenggaraan pengelolaan risiko {$pemerintahKabkota} periode {$periodeLabel}, dengan harapan dapat menjadi dasar perbaikan berkelanjutan pengelolaan risiko pada periode berikutnya.",
            'kondisi_lingkungan_pengendalian' => 'Bagian ini berisi hasil penilaian awal dan hasil survei Control Environment Evaluation (CEE), yang selanjutnya disimpulkan kondisi lingkungan pengendalian urusan wajib/pilihan pada pemerintah daerah.',
            'rencana_perbaikan_lingkungan' => 'Bagian ini berisi strategi yang akan dilakukan guna memperbaiki lingkungan pengendalian yang mendukung penciptaan budaya pengelolaan risiko di pemerintah daerah.',
            'rancangan_informasi_komunikasi' => 'Bagian ini berisi rancangan informasi dan komunikasi yang dibutuhkan agar pihak-pihak yang terlibat dalam pengendalian mengetahui keberadaan dan menjalankan pengendalian sesuai yang diinginkan.',
            'rancangan_pemantauan' => 'Bagian ini berisi mekanisme pemantauan yang akan dijalankan untuk memastikan bahwa risiko dapat dipantau keterjadiannya dan pengendalian yang telah dirancang dilaksanakan dan berjalan efektif.',
            'rencana_kegiatan' => "Bagian ini berisi kegiatan-kegiatan pengendalian terhadap risiko yang direncanakan pada periode {$periodeLabel}, termasuk pemutakhiran risiko dan RTP dari periode sebelumnya.",
            'realisasi_kegiatan' => "Bagian ini berisi kegiatan-kegiatan pengendalian terhadap risiko yang dilaksanakan pada periode {$periodeLabel} beserta uraian mengenai kesenjangan (gap) antara rencana dan realisasinya.",
            'hambatan_pelaksanaan' => 'Bagian ini berisi uraian dan analisis hal-hal yang menjadi kendala atau hambatan dalam pelaksanaan kegiatan pengendalian, atau hal-hal yang menyebabkan terjadinya kesenjangan antara rencana dan realisasi kegiatan pengelolaan risiko.',
            'monitoring_risiko_rtp' => "Bagian ini berisi hasil monitoring atas pengomunikasian risiko dan RTP, keterjadian risiko, pelaksanaan RTP, dan kegiatan pemantauan RTP pada {$periodeLabel}.",
            'hasil_pembinaan' => "Bagian ini berisi uraian hasil kegiatan pembinaan terhadap pengelolaan risiko {$pemerintahKabkota} kepada Unit Pemilik Risiko pada {$periodeLabel} — meliputi sosialisasi, bimbingan, supervisi, dan pelatihan — serta hasil fasilitasi dalam memandu pelaksanaan langkah demi langkah proses penilaian risiko maupun pemutakhiran risiko dan RTP.",
            'rekomendasi_feedback' => 'Bagian ini berisi rekomendasi, saran, ataupun umpan balik atas kendala dan hambatan yang dilaporkan oleh Unit Pemilik Risiko, serta rekomendasi strategis maupun teknis dari hasil pemantauan kegiatan pengendalian.',
            default => '',
        };
    }

    public function narasiRow(?LaporanNarasi $narasi, array $keys, string $pemerintahKabkota, int $tahun, ?string $triwulan): array
    {
        $result = [];
        foreach ($keys as $key) {
            $result[$key] = $narasi?->{$key} ?: $this->defaultTemplate($key, $pemerintahKabkota, $tahun, $triwulan);
        }

        return $result;
    }

    /**
     * Simpan narasi satu laporan.
     *
     * @param  array<string, mixed>  $data
     */
    public function simpanNarasi(string $jenis, ?int $opdId, int $tahun, ?string $triwulan, array $data, int $penggunaId): void
    {
        // Narasi laporan berindeks unik (jenis, opd, tahun, triwulan) — dua
        // orang yang menyimpan narasi laporan yang sama bersamaan tidak boleh
        // membuat salah satunya kena galat kunci ganda.
        SafeUpsert::run(fn () => LaporanNarasi::updateOrCreate(
            ['jenis_laporan' => $jenis, 'opd_id' => $opdId, 'tahun_penilaian' => $tahun, 'triwulan' => $triwulan],
            [...$data, 'submitted_by' => $penggunaId],
        ));
    }

    /** Ringkasan hasil identifikasi & analisis risiko (jumlah per tingkat + jumlah prioritas) — dasar bagian III Laporan 11, TANPA menyalin data (proyeksi live). */
    public function ringkasanRisiko(?int $opdId, int $tahun): array
    {
        $ambangTinggi = app(RiskReferenceDataService::class)->ambangSeleraRisiko();

        $hitung = function (string $modelClass) use ($opdId, $tahun) {
            // Filter OPD didorong ke SQL (tak ada penomoran kode risiko yg
            // bergantung pada set penuh di sini — cuma hitung jumlah).
            $rows = $modelClass::when(
                $opdId,
                fn ($q) => $q->whereHas('user', fn ($u) => $u->where('opd_id', $opdId)),
                fn ($q) => $q->whereHas('user'),
            )
                ->where('TAHUN DINILAI RISIKO', (string) $tahun)
                ->with('user')
                ->get()
                ->filter(fn ($r) => trim((string) $r->{'URAIAN RISIKO'}) !== '');

            return [
                'jumlah' => $rows->count(),
                'prioritas' => $rows->filter(fn ($r) => app(RiskReferenceDataService::class)->adalahRisikoPrioritas($r->{'SKALA RISIKO'} ?? null))->count(),
            ];
        };

        return [
            'strategis_pemda' => $hitung(IrsPemda::class),
            'strategis_opd' => $hitung(IrsPd::class),
            'operasional_opd' => $hitung(IroPd::class),
        ];
    }

    /** Proyeksi live baris MonitoringRtp (Form 8/9) yg rencana komunikasi/pemantauannya jatuh di triwulan terpilih — sama query dasar dgn CetakMonitoringEvaluasiController::monitoringRows(), difilter tambahan by triwulan. */
    public function monitoringRowsForTriwulan(?int $opdId, int $tahun, string $triwulan)
    {
        $query = MonitoringRtp::where('tahun_penilaian', $tahun)
            ->where(fn ($q) => $q->where('triwulan_rencana_komunikasi', $triwulan)->orWhere('triwulan_rencana_pemantauan', $triwulan));

        if ($opdId) {
            $query->where('opd_id', $opdId);
        }

        $rows = $query->with('opd')->orderBy('id')->get();

        $irsPemdaIds = $rows->where('rtp_sumber_tipe', 'irs_pemda')->pluck('rtp_sumber_id');
        $irsPdIds = $rows->where('rtp_sumber_tipe', 'irs_pd')->pluck('rtp_sumber_id');
        $iroPdIds = $rows->where('rtp_sumber_tipe', 'iro_pd')->pluck('rtp_sumber_id');
        $ceeRtpIds = $rows->where('rtp_sumber_tipe', 'cee_rtp')->pluck('rtp_sumber_id');

        $irsPemdaMap = IrsPemda::whereIn('id', $irsPemdaIds)->get()->keyBy('id');
        $irsPdMap = IrsPd::whereIn('id', $irsPdIds)->get()->keyBy('id');
        $iroPdMap = IroPd::whereIn('id', $iroPdIds)->get()->keyBy('id');
        $ceeRtpMap = CeeRtp::whereIn('id', $ceeRtpIds)->get()->keyBy('id');

        return $rows->map(function ($m) use ($irsPemdaMap, $irsPdMap, $iroPdMap, $ceeRtpMap, $triwulan) {
            $sumber = match ($m->rtp_sumber_tipe) {
                'irs_pemda' => $irsPemdaMap[$m->rtp_sumber_id] ?? null,
                'irs_pd' => $irsPdMap[$m->rtp_sumber_id] ?? null,
                'iro_pd' => $iroPdMap[$m->rtp_sumber_id] ?? null,
                'cee_rtp' => $ceeRtpMap[$m->rtp_sumber_id] ?? null,
                default => null,
            };

            $kegiatanPengendalian = $m->rtp_sumber_tipe === 'cee_rtp'
                ? $sumber?->rencana_tindak_pengendalian
                : $sumber?->{'RENCANA TINDAK PENGENDALIAN'};

            return [
                'opd_nama' => $m->opd?->nama,
                'kegiatan_pengendalian' => $kegiatanPengendalian,
                'rencana_komunikasi' => $m->triwulan_rencana_komunikasi === $triwulan ? $m->media_komunikasi : null,
                'realisasi_komunikasi' => $m->realisasi_waktu_komunikasi,
                'rencana_pemantauan' => $m->triwulan_rencana_pemantauan === $triwulan ? $m->metode_pemantauan : null,
                'realisasi_pemantauan' => $m->realisasi_waktu_pemantauan,
            ];
        })->filter(fn ($r) => $r['kegiatan_pengendalian'] !== null)->values();
    }

    /** Proyeksi live baris PencatatanKejadianRisiko (Form 10) yg rencana RTP-nya jatuh di triwulan terpilih. */
    public function kejadianRowsForTriwulan(?int $opdId, int $tahun, string $triwulan)
    {
        $query = PencatatanKejadianRisiko::where('tahun_penilaian', $tahun)
            ->where('triwulan_rencana_rtp', $triwulan);

        if ($opdId) {
            $query->where('opd_id', $opdId);
        }

        $rows = $query->with('opd')->orderBy('tanggal_terjadi')->get();

        $irsPemdaIds = $rows->where('risiko_tipe', 'irs_pemda')->pluck('risiko_id');
        $irsPdIds = $rows->where('risiko_tipe', 'irs_pd')->pluck('risiko_id');
        $iroPdIds = $rows->where('risiko_tipe', 'iro_pd')->pluck('risiko_id');

        $irsPemdaMap = IrsPemda::whereIn('id', $irsPemdaIds)->get()->keyBy('id');
        $irsPdMap = IrsPd::whereIn('id', $irsPdIds)->get()->keyBy('id');
        $iroPdMap = IroPd::whereIn('id', $iroPdIds)->get()->keyBy('id');

        return $rows->map(function ($p) use ($irsPemdaMap, $irsPdMap, $iroPdMap) {
            $sumber = match ($p->risiko_tipe) {
                'irs_pemda' => $irsPemdaMap[$p->risiko_id] ?? null,
                'irs_pd' => $irsPdMap[$p->risiko_id] ?? null,
                'iro_pd' => $iroPdMap[$p->risiko_id] ?? null,
                default => null,
            };

            return [
                'opd_nama' => $p->opd?->nama,
                'uraian_risiko' => $sumber?->{'URAIAN RISIKO'},
                'tanggal_terjadi' => $p->tanggal_terjadi?->locale('id')->translatedFormat('d F Y'),
                'realisasi_rtp' => $p->realisasi_pelaksanaan_rtp,
            ];
        })->filter(fn ($r) => $r['uraian_risiko'] !== null)->values();
    }

    /** Rekap kepatuhan lintas-OPD per triwulan — sama semangat dgn DashboardController::buildKepatuhan(), tapi difilter per triwulan (bukan kumulatif tahunan) utk keperluan Laporan Pemantauan. */
    public function rekapKepatuhanOpd(int $tahun, string $triwulan)
    {
        $opds = Opd::orderBy('nama')->get();

        $monitoringOpdIds = MonitoringRtp::where('tahun_penilaian', $tahun)
            ->where(fn ($q) => $q->where('triwulan_rencana_komunikasi', $triwulan)->orWhere('triwulan_rencana_pemantauan', $triwulan))
            ->pluck('opd_id')->unique();

        $kejadianOpdIds = PencatatanKejadianRisiko::where('tahun_penilaian', $tahun)
            ->where('triwulan_rencana_rtp', $triwulan)
            ->pluck('opd_id')->unique();

        return $opds->map(function ($opd) use ($monitoringOpdIds, $kejadianOpdIds) {
            $adaMonitoring = $monitoringOpdIds->contains($opd->id);
            $adaKejadian = $kejadianOpdIds->contains($opd->id);

            return [
                'opd_nama' => $opd->nama,
                'status' => $adaMonitoring && $adaKejadian ? 'lengkap' : (($adaMonitoring || $adaKejadian) ? 'sebagian' : 'belum'),
            ];
        })->values();
    }

    /**
     * Progres 7 tahapan per OPD (CEE, Identifikasi Risiko, Analisis, RTP
     * Risiko Prioritas, RTP CEE, Monitoring RTP, Pencatatan Kejadian) — SAMA
     * PERSIS logikanya dgn DashboardController::buildProgresTahapan(), TAPI
     * dihitung ulang di sini (bukan memanggil controller lain) krn scoping
     * time-nya beda: Monitoring RTP & Pencatatan Kejadian di sini DIBATASI
     * ke $triwulan yg sedang dilihat (konsisten dgn rekapKepatuhanOpd() di
     * atas), sementara Dashboard menghitung kumulatif satu tahun penuh
     * lintas-triwulan. Ditampilkan sbg bar 7-segmen horizontal (bukan
     * popover vertikal spt di Dashboard) krn kolom "Status Progress" di
     * tabel cetak butuh format ringkas sekali-pandang, realtime dari data
     * yg sama (bukan snapshot tersimpan).
     *
     * $opdId: null = SEMUA OPD (Form 13/kompilasi Pemda Form 12), diisi =
     * HANYA OPD itu (Form 12 per-OPD, 1 baris/1 bar saja).
     */
    public function tahapanRealtimeOpd(int $tahun, string $triwulan, ?int $opdId = null): array
    {
        $opds = $opdId ? Opd::where('id', $opdId)->get() : Opd::orderBy('nama')->get();
        $totalUnsurCee = CeeUnsur::count();
        $ambangTinggi = app(RiskReferenceDataService::class)->ambangSeleraRisiko();

        $ceeSimpulanCounts = CeeSimpulan::where('tahun_penilaian', $tahun)
            ->selectRaw('opd_id, count(*) as jumlah')
            ->groupBy('opd_id')->pluck('jumlah', 'opd_id');
        $ceeKurangMemadaiOpd = CeeSimpulan::where('tahun_penilaian', $tahun)
            ->where('simpulan', 'Kurang Memadai')->pluck('opd_id')->unique();
        $ceeRtpOpd = CeeRtp::where('tahun_penilaian', $tahun)->pluck('opd_id')->unique();

        $kolomRisiko = ['id', 'user_id', 'SKALA DAMPAK', 'SKALA RISIKO', 'RENCANA TINDAK PENGENDALIAN'];
        $rowsSemuaOpd = collect()
            ->concat(IrsPemda::where('TAHUN DINILAI RISIKO', (string) $tahun)->with('user:id,opd_id')->select($kolomRisiko)->get())
            ->concat(IrsPd::where('TAHUN DINILAI RISIKO', (string) $tahun)->with('user:id,opd_id')->select($kolomRisiko)->get())
            ->concat(IroPd::where('TAHUN DINILAI RISIKO', (string) $tahun)->with('user:id,opd_id')->select($kolomRisiko)->get())
            ->map(fn ($r) => [
                'opd_id' => $r->user?->opd_id,
                'skala_dampak' => $r->{'SKALA DAMPAK'},
                'skala_risiko' => $r->{'SKALA RISIKO'} !== null ? (int) $r->{'SKALA RISIKO'} : null,
                'rencana_tindak_pengendalian' => $r->{'RENCANA TINDAK PENGENDALIAN'},
            ]);

        $risikoTeridentifikasiOpd = $rowsSemuaOpd->pluck('opd_id')->filter()->unique();
        $skalaTerisiOpd = $rowsSemuaOpd->filter(fn ($r) => $r['skala_dampak'] !== null)->pluck('opd_id')->filter()->unique();

        $rtpRisikoLengkapOpd = $rowsSemuaOpd
            ->filter(fn ($r) => $r['opd_id'] !== null)
            ->groupBy('opd_id')
            ->filter(function ($g) {
                $prioritas = $g->filter(fn ($r) => app(RiskReferenceDataService::class)->adalahRisikoPrioritas($r['skala_risiko'] ?? null));

                return $prioritas->every(fn ($r) => trim((string) ($r['rencana_tindak_pengendalian'] ?? '')) !== '');
            })
            ->keys();

        // Monitoring RTP & Pencatatan Kejadian DIBATASI ke $triwulan yg
        // sedang dilihat laporan ini — beda dari Dashboard yg kumulatif
        // satu tahun (lihat komentar method).
        $monitoringOpd = MonitoringRtp::where('tahun_penilaian', $tahun)
            ->where(fn ($q) => $q->where('triwulan_rencana_komunikasi', $triwulan)->orWhere('triwulan_rencana_pemantauan', $triwulan))
            ->pluck('opd_id')->unique();
        $pencatatanOpd = PencatatanKejadianRisiko::where('tahun_penilaian', $tahun)
            ->where('triwulan_rencana_rtp', $triwulan)
            ->pluck('opd_id')->unique();

        return $opds->map(function ($opd) use (
            $ceeSimpulanCounts, $totalUnsurCee, $ceeKurangMemadaiOpd, $ceeRtpOpd,
            $risikoTeridentifikasiOpd, $skalaTerisiOpd, $rtpRisikoLengkapOpd, $monitoringOpd, $pencatatanOpd
        ) {
            $jumlahSimpulan = $ceeSimpulanCounts[$opd->id] ?? 0;
            $ceeSelesai = $totalUnsurCee > 0 && $jumlahSimpulan >= $totalUnsurCee;
            $butuhRtpCee = $ceeKurangMemadaiOpd->contains($opd->id);

            $tahap = [
                ['nama' => 'CEE (1a-1c)', 'selesai' => $ceeSelesai],
                ['nama' => 'Identifikasi Risiko', 'selesai' => $risikoTeridentifikasiOpd->contains($opd->id)],
                ['nama' => 'Analisis (Skala Dampak/Kemungkinan)', 'selesai' => $skalaTerisiOpd->contains($opd->id)],
                ['nama' => 'RTP Risiko Prioritas', 'selesai' => $rtpRisikoLengkapOpd->contains($opd->id)],
                ['nama' => 'RTP CEE (1d)', 'selesai' => $ceeSelesai && (! $butuhRtpCee || $ceeRtpOpd->contains($opd->id))],
                ['nama' => 'Monitoring RTP (8-9)', 'selesai' => $monitoringOpd->contains($opd->id)],
                ['nama' => 'Pencatatan Kejadian (10)', 'selesai' => $pencatatanOpd->contains($opd->id)],
            ];

            return [
                'opd_nama' => $opd->nama,
                'tahap' => $tahap,
            ];
        })->values()->all();
    }

    /**
     * Penanda tangan Laporan 14 dari susunan Komite di Struktur Pengelolaan
     * Risiko tahun berjalan.
     *
     * @return Collection<int, array{nama: mixed, jabatan: mixed}>
     */
    public function komite(int $tahun): Collection
    {
        return StrukturPengelolaRisiko::where('tahun', $tahun)
            ->where('peran', 'komite')
            ->orderBy('urutan')
            ->get(['nama', 'jabatan'])
            ->map(fn ($k) => ['nama' => $k->nama, 'jabatan' => $k->jabatan])
            ->values();
    }
}

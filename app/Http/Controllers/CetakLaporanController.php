<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SharesCetakContext;
use App\Models\DataUmum;
use App\Models\LaporanNarasi;
use App\Models\Opd;
use App\Models\PengaturanPemda;
use App\Services\CetakLaporanService;
use App\Services\PdfPrintService;
use Illuminate\Http\Request;
use Inertia\Inertia;

/**
 * Form Cetak > Laporan — Form 11 (Laporan Pelaksanaan Penilaian Risiko),
 * Form 12 (Laporan Berkala Pengelolaan Risiko), Form 13 (Laporan
 * Pemantauan Unit Kepatuhan), sesuai Bab IV Pelaporan & Lampiran 7 Perdep
 * PPKD No.4/2019 — 3 jenis laporan naratif berjenjang yang SEBELUMNYA tidak
 * direpresentasikan sama sekali di aplikasi (dashboard hanya menampilkan
 * proxy angka kepatuhan, bukan dokumen laporan formal).
 *
 * Bagian narasi (Latar Belakang, Dasar Hukum, Rencana/Realisasi, Hambatan,
 * dst) disimpan di LaporanNarasi, auto-diisi template default saat pertama
 * dibuka lalu bisa diedit & disimpan pengguna. Bagian data terstruktur
 * (daftar risiko, RTP, monitoring) SELALU diproyeksi live dari tabel yg
 * sudah ada — TIDAK disalin, sama prinsip dgn Form 6/7/8/9/10.
 */
class CetakLaporanController extends Controller
{
    use SharesCetakContext;

    // pengaturan() & dataUmumForInertia() dipindah ke trait SharesCetakContext.

    public function __construct(private CetakLaporanService $laporan) {}

    /** Sama pola dgn CetakMonitoringEvaluasiController — PIC hanya boleh akses OPD sendiri, Admin/Super Admin bebas (termasuk opd_id null = level Pemda). */
    private function ensureOpdAccess(Request $request, ?int $opdId): void
    {
        $this->ensureOpdAccessWith($request, $opdId, 'Anda hanya dapat mengakses Form Cetak Laporan untuk OPD Anda sendiri.');
    }

    private function opdOptions(Request $request)
    {
        $user = $request->user();
        if ($user->opd_id && ! $user->canViewAllOpd()) {
            return Opd::where('id', $user->opd_id)->get(['id', 'nama']);
        }

        return Opd::orderBy('nama')->get(['id', 'nama']);
    }

    private function canEditLaporan(Request $request): bool
    {
        return $request->user()->canViewAllOpd();
    }

    private function simpanNarasi(Request $request, string $jenis, array $allowedKeys): void
    {
        $opdId = $request->integer('opd_id') ?: null;
        $this->ensureOpdAccess($request, $opdId);

        // Laporan 13 dan 14 SELALU tingkat Pemda — bukan milik satu OPD —
        // jadi hanya Admin/Super Admin yang boleh mengubah narasinya, walau
        // semua Pengguna boleh membacanya.
        if (! $request->user()->canViewAllOpd() && in_array($jenis, ['pemantauan_kepatuhan', 'pembinaan_komite'], true)) {
            abort(403, 'Hanya Admin/Super Admin yang dapat mengubah laporan tingkat Pemerintah Daerah.');
        }

        $tahun = $request->integer('tahun');
        // Kolom `triwulan` sesungguhnya penanda PERIODE apa pun bentuknya —
        // Laporan 14 memakainya untuk semester (lihat
        // LaporanNarasi::PERIODE_KOMITE), dan mengirimkannya dengan nama
        // 'periode' supaya halamannya tidak berbohong kepada pengisinya.
        $triwulan = $request->string('periode')->toString()
            ?: ($request->string('triwulan')->toString() ?: null);

        $data = $request->validate(array_fill_keys($allowedKeys, ['nullable', 'string']));
        $this->laporan->simpanNarasi($jenis, $opdId, $tahun, $triwulan, $data, $request->user()->id);
    }

    // ── Form 11: Laporan Pelaksanaan Penilaian Risiko ────────────────────

    private const NARASI_KEYS_1 = [
        'latar_belakang', 'dasar_hukum', 'maksud_tujuan', 'ruang_lingkup',
        'kondisi_lingkungan_pengendalian', 'rencana_perbaikan_lingkungan',
        'rancangan_informasi_komunikasi', 'rancangan_pemantauan', 'penutup',
    ];

    public function cetak1(Request $request)
    {
        $opdId = $request->has('opd_id') ? $request->integer('opd_id') ?: null : $request->user()->opd_id;
        $this->ensureOpdAccess($request, $opdId);
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $opd = $opdId ? Opd::find($opdId) : null;
        $pengaturan = $this->pengaturan();
        $pemerintahKabkota = $pengaturan->pemerintah_kabkota ?: 'Pemerintah Kabupaten Aceh Barat';
        $dataUmum = DataUmum::forOpdAndTahun($opdId, $tahun);

        $narasi = LaporanNarasi::forKey('pelaksanaan_penilaian', $opdId, $tahun, null);

        return Inertia::render('laporan/cetak/Cetak1', [
            'opdOptions' => $this->opdOptions($request),
            'opd' => $opd,
            'tahun' => $tahun,
            'periode' => $pengaturan->periode_penilaian,
            'pemerintahKabkota' => $pemerintahKabkota,
            'dataUmum' => $this->dataUmumForInertia($dataUmum),
            'ringkasanRisiko' => $this->laporan->ringkasanRisiko($opdId, $tahun),
            'canEdit' => true,
            'narasi' => $this->laporan->narasiRow($narasi, self::NARASI_KEYS_1, $pemerintahKabkota, $tahun, null),
        ]);
    }

    public function simpanNarasi1(Request $request)
    {
        $this->simpanNarasi($request, 'pelaksanaan_penilaian', self::NARASI_KEYS_1);

        return back();
    }

    public function pdf1(Request $request)
    {
        $opdId = $request->has('opd_id') ? $request->integer('opd_id') ?: null : $request->user()->opd_id;
        $this->ensureOpdAccess($request, $opdId);
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $label = $opdId ? Opd::findOrFail($opdId)->nama : 'Pemda';

        $url = url('/cetak/laporan/1?'.http_build_query(['opd_id' => $opdId, 'tahun' => $tahun]));

        return PdfPrintService::downloadFromUrl($request, $url, "Form-11-Laporan-Pelaksanaan-Penilaian-Risiko-{$label}-{$tahun}");
    }

    // ── Form 12: Laporan Berkala Pengelolaan Risiko (per Triwulan) ───────

    private const NARASI_KEYS_2 = [
        'latar_belakang', 'dasar_hukum', 'maksud_tujuan', 'ruang_lingkup',
        'rencana_kegiatan', 'realisasi_kegiatan', 'hambatan_pelaksanaan',
        'monitoring_risiko_rtp', 'penutup',
    ];

    public function cetak2(Request $request)
    {
        $opdId = $request->has('opd_id') ? $request->integer('opd_id') ?: null : $request->user()->opd_id;
        $this->ensureOpdAccess($request, $opdId);
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $triwulan = $request->string('triwulan')->toString() ?: 'I';
        $opd = $opdId ? Opd::find($opdId) : null;
        $pengaturan = $this->pengaturan();
        $pemerintahKabkota = $pengaturan->pemerintah_kabkota ?: 'Pemerintah Kabupaten Aceh Barat';
        $dataUmum = DataUmum::forOpdAndTahun($opdId, $tahun);

        $narasi = LaporanNarasi::forKey('berkala_pengelolaan', $opdId, $tahun, $triwulan);

        return Inertia::render('laporan/cetak/Cetak2', [
            'opdOptions' => $this->opdOptions($request),
            'opd' => $opd,
            'tahun' => $tahun,
            'triwulan' => $triwulan,
            'periode' => $pengaturan->periode_penilaian,
            'pemerintahKabkota' => $pemerintahKabkota,
            'dataUmum' => $this->dataUmumForInertia($dataUmum),
            'monitoringRows' => $this->laporan->monitoringRowsForTriwulan($opdId, $tahun, $triwulan),
            'kejadianRows' => $this->laporan->kejadianRowsForTriwulan($opdId, $tahun, $triwulan),
            'tahapanRealtime' => $this->laporan->tahapanRealtimeOpd($tahun, $triwulan, $opdId),
            'canEdit' => true,
            'narasi' => $this->laporan->narasiRow($narasi, self::NARASI_KEYS_2, $pemerintahKabkota, $tahun, $triwulan),
        ]);
    }

    public function simpanNarasi2(Request $request)
    {
        $this->simpanNarasi($request, 'berkala_pengelolaan', self::NARASI_KEYS_2);

        return back();
    }

    public function pdf2(Request $request)
    {
        $opdId = $request->has('opd_id') ? $request->integer('opd_id') ?: null : $request->user()->opd_id;
        $this->ensureOpdAccess($request, $opdId);
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $triwulan = $request->string('triwulan')->toString() ?: 'I';
        $label = $opdId ? Opd::findOrFail($opdId)->nama : 'Pemda';

        $url = url('/cetak/laporan/2?'.http_build_query(['opd_id' => $opdId, 'tahun' => $tahun, 'triwulan' => $triwulan]));

        return PdfPrintService::downloadFromUrl($request, $url, "Form-12-Laporan-Triwulan-{$triwulan}-Pengelolaan-Risiko-{$label}-{$tahun}");
    }

    // ── Form 13: Laporan Pemantauan Unit Kepatuhan (SELALU level Pemda) ──

    private const NARASI_KEYS_3 = [
        'latar_belakang', 'dasar_hukum', 'maksud_tujuan', 'ruang_lingkup',
        'rencana_kegiatan', 'realisasi_kegiatan', 'hambatan_pelaksanaan',
        'rekomendasi_feedback', 'penutup',
    ];

    public function cetak3(Request $request)
    {
        // SELALU level Pemda — semua user (termasuk PIC OPD biasa) boleh
        // melihat (transparansi lintas-OPD), TIDAK ada ensureOpdAccess()
        // krn tidak ada opd_id yg discope. Hanya Admin/Super Admin yg boleh
        // MENGUBAH narasi (lihat simpanNarasi3() & prop canEdit).
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $triwulan = $request->string('triwulan')->toString() ?: 'I';
        $pengaturan = $this->pengaturan();
        $pemerintahKabkota = $pengaturan->pemerintah_kabkota ?: 'Pemerintah Kabupaten Aceh Barat';
        $dataUmum = DataUmum::forOpdAndTahun(null, $tahun);

        $narasi = LaporanNarasi::forKey('pemantauan_kepatuhan', null, $tahun, $triwulan);

        return Inertia::render('laporan/cetak/Cetak3', [
            'tahun' => $tahun,
            'triwulan' => $triwulan,
            'periode' => $pengaturan->periode_penilaian,
            'pemerintahKabkota' => $pemerintahKabkota,
            'dataUmum' => $this->dataUmumForInertia($dataUmum),
            'rekapKepatuhan' => $this->laporan->rekapKepatuhanOpd($tahun, $triwulan),
            'tahapanRealtime' => $this->laporan->tahapanRealtimeOpd($tahun, $triwulan),
            'canEdit' => $this->canEditLaporan($request),
            'narasi' => $this->laporan->narasiRow($narasi, self::NARASI_KEYS_3, $pemerintahKabkota, $tahun, $triwulan),
        ]);
    }

    public function simpanNarasi3(Request $request)
    {
        $this->simpanNarasi($request, 'pemantauan_kepatuhan', self::NARASI_KEYS_3);

        return back();
    }

    public function pdf3(Request $request)
    {
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $triwulan = $request->string('triwulan')->toString() ?: 'I';

        $url = url('/cetak/laporan/3?'.http_build_query(['tahun' => $tahun, 'triwulan' => $triwulan]));

        return PdfPrintService::downloadFromUrl($request, $url, "Form-13-Laporan-Pemantauan-Triwulan-{$triwulan}-{$tahun}");
    }

    // ── Form 14: Laporan Pembinaan Komite Pengelolaan Risiko ─────────────
    //
    // Perdep PPKD 4/2019 halaman berlabel 148 menyebut tugas ketiga Komite
    // Pengelolaan Risiko: "Membuat laporan semesteran dan tahunan kegiatan
    // pembinaan pengelolaan risiko yang disampaikan kepada Kepala Daerah cq
    // Sekretaris Daerah". Outline-nya ada di halaman berlabel 148 sampai 149,
    // berisi empat bagian: A Rencana dan Realisasi Kegiatan, B Hambatan
    // Pelaksanaan Kegiatan, C Hasil Pembinaan Terhadap Pengelolaan Risiko
    // Pemerintah Daerah, dan D Rekomendasi/Feedback bagi UPR.
    //
    // SEMESTERAN, bukan triwulanan seperti Laporan 12 dan 13 — lihat
    // LaporanNarasi::PERIODE_KOMITE.
    //
    // Seluruhnya naratif: aplikasi tidak merekam kegiatan pembinaan
    // (sosialisasi, bimbingan, supervisi, pelatihan) sebagai data, jadi tidak
    // ada yang bisa diproyeksi live seperti pada Laporan 11 sampai 13.
    // Membuat-buat angka dari data lain justru akan menyesatkan pembacanya.
    private const NARASI_KEYS_4 = [
        'latar_belakang', 'dasar_hukum', 'maksud_tujuan', 'ruang_lingkup',
        'rencana_kegiatan', 'realisasi_kegiatan', 'hambatan_pelaksanaan',
        'hasil_pembinaan', 'rekomendasi_feedback', 'penutup',
    ];

    private function periodeKomite(Request $request): string
    {
        $periode = $request->string('periode')->toString() ?: 'S1';

        return in_array($periode, LaporanNarasi::PERIODE_KOMITE, true) ? $periode : 'S1';
    }

    public function cetak4(Request $request)
    {
        // SELALU tingkat Pemda, sama pola dengan cetak3(): semua Pengguna
        // boleh melihat, hanya Admin/Super Admin yang boleh mengubah.
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $periode = $this->periodeKomite($request);
        $pengaturan = $this->pengaturan();
        $pemerintahKabkota = $pengaturan->pemerintah_kabkota ?: 'Pemerintah Kabupaten Aceh Barat';

        $narasi = LaporanNarasi::forKey('pembinaan_komite', null, $tahun, $periode);

        return Inertia::render('laporan/cetak/Cetak4', [
            'tahun' => $tahun,
            'periode' => $periode,
            'periodeOptions' => LaporanNarasi::PERIODE_KOMITE_LABEL,
            'pemerintahKabkota' => $pemerintahKabkota,
            'dataUmum' => $this->dataUmumForInertia(DataUmum::forOpdAndTahun(null, $tahun)),
            'canEdit' => $this->canEditLaporan($request),
            'narasi' => $this->laporan->narasiRow($narasi, self::NARASI_KEYS_4, $pemerintahKabkota, $tahun, $periode),
            // Penanda tangan diambil dari susunan Komite yang direkam pada
            // Struktur Pengelolaan Risiko tahun berjalan — inilah gunanya
            // struktur itu disimpan sebagai data. Kalau belum direkam,
            // halaman jatuh ke Kepala Daerah seperti Laporan 13.
            'komite' => $this->laporan->komite($tahun),
        ]);
    }

    public function simpanNarasi4(Request $request)
    {
        $this->simpanNarasi($request, 'pembinaan_komite', self::NARASI_KEYS_4);

        return back();
    }

    public function pdf4(Request $request)
    {
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $periode = $this->periodeKomite($request);

        $url = url('/cetak/laporan/4?'.http_build_query(['tahun' => $tahun, 'periode' => $periode]));

        return PdfPrintService::downloadFromUrl($request, $url, "Form-14-Laporan-Pembinaan-Komite-{$periode}-{$tahun}");
    }
}

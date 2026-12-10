<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SharesCetakContext;
use App\Models\DataUmum;
use App\Models\Opd;
use App\Models\PengaturanPemda;
use App\Services\CetakRisikoService;
use App\Services\PdfPrintService;
use App\Support\NomenklaturUrusanOpd;
use Illuminate\Http\Request;
use Inertia\Inertia;

/**
 * Form Cetak Risiko — 2a (Penetapan Konteks Risiko Strategis Pemda),
 * 2b (Penetapan Konteks Risiko Strategis OPD), 2c (Penetapan Konteks
 * Risiko Operasional OPD), sesuai Form_I_a, Form_II_a, Form_III_a Perdep
 * PPKD No.4/2019 — HANYA blok penetapan konteks (Visi/Misi/Tujuan/Sasaran/
 * IKU/Program + tanda tangan), TIDAK memuat tabel identifikasi risiko
 * (itu ranahnya Form_I_b/II_b/III_b, cetakan terpisah). Cetak ukuran A4
 * portrait. Read-only — datanya sama dgn yg diisi lewat Form Input KRS
 * Pemda/KRS PD/KRO PD.
 */
class CetakRisikoController extends Controller
{
    use SharesCetakContext;

    public function __construct(private CetakRisikoService $cetak) {}

    /**
     * PIC biasa (role 'user', punya opd_id) hanya melihat OPD miliknya
     * sendiri di dropdown — akun bersama & Admin/Super Admin (opd_id null /
     * role admin) tetap melihat semua OPD.
     */
    private function opdOptions(Request $request)
    {
        $user = $request->user();
        if ($user->opd_id && ! $user->canViewAllOpd()) {
            return Opd::where('id', $user->opd_id)->get(['id', 'nama']);
        }

        return Opd::orderBy('nama')->get(['id', 'nama']);
    }

    /**
     * PIC biasa (punya opd_id) hanya boleh cetak/unduh Risiko OPD miliknya
     * sendiri. Akun Admin/Super Admin tidak dibatasi.
     */
    private function ensureOpdAccess(Request $request, ?int $opdId): void
    {
        $this->ensureOpdAccessWith($request, $opdId, 'Anda hanya dapat mengakses Risiko untuk OPD Anda sendiri.');
    }

    public function cetak2a(Request $request)
    {
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $konteks = $this->cetak->buildKonteksPemda($tahun);
        $pengaturan = $this->pengaturan();
        $pemerintahKabkota = $pengaturan->pemerintah_kabkota ?: 'Pemerintah Kabupaten Aceh Barat';
        // dataUmum: sumber tempat/tanggal/jabatan Kepala Daerah utk blok TTD
        // utama (Bupati) — tetap 1 baris representatif Pemda-wide (bukan
        // per-OPD, beda dgn 'pic_list' di buildKonteksPemda() yg memang
        // sengaja multi-baris utk daftar PIC per-OPD di bawah TTD Bupati).
        $dataUmum = $this->cetak->dataUmumForOpd(null, $tahun);

        return Inertia::render('risiko/cetak/Cetak2a', [
            'tahun' => $tahun,
            'periode' => $pengaturan->periode_penilaian,
            'konteks' => $konteks,
            'pemerintahKabkota' => $pemerintahKabkota,
            'sumberData' => $this->cetak->sumberDataPemda($pemerintahKabkota, $pengaturan->periode_penilaian, $this->cetak->dokumenSumber($dataUmum, 'dokumen_sumber_rsp')),
            'dataUmum' => $this->dataUmumForInertia($dataUmum),
        ]);
    }

    /**
     * Cetak PDF via Browsershot (screenshot Chromium dari halaman React
     * preview /cetak/risiko/2a yg sama persis) — BUKAN DomPDF lagi. Lihat
     * PdfPrintService utk penjelasan lengkap kenapa: DomPDF adalah mesin
     * render terpisah dgn banyak keterbatasan CSS yg bikin hasil cetak tak
     * pernah 100% identik dgn tampilan web, meski sudah berkali-kali
     * dipatch. Screenshot langsung dari halaman yg sama menjamin
     * kesesuaian visual, krn memang browser yg sama yg dipakai user utk
     * melihatnya sendiri.
     */
    public function pdf2a(Request $request)
    {
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $url = url("/cetak/risiko/2a?tahun={$tahun}");

        return PdfPrintService::downloadFromUrl($request, $url, "Form-2a-Konteks-Strategis-Pemda-{$tahun}");
    }

    public function cetak2b(Request $request)
    {
        $opdId = $request->integer('opd_id') ?: $request->user()->opd_id;
        $this->ensureOpdAccess($request, $opdId);
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $opd = $opdId ? Opd::find($opdId) : null;
        $pengaturan = $this->pengaturan();

        $konteks = $opd ? $this->cetak->buildKonteksPd($opd->nama, $tahun) : null;
        $dataUmum = $this->cetak->dataUmumForOpd($opdId, $tahun);

        return Inertia::render('risiko/cetak/Cetak2b', [
            'opdOptions' => $this->opdOptions($request),
            'opd' => $opd,
            'tahun' => $tahun,
            'periode' => $pengaturan->periode_penilaian,
            'konteks' => $konteks,
            'pemerintahKabkota' => $pengaturan->pemerintah_kabkota ?: 'Pemerintah Kabupaten Aceh Barat',
            'sumberData' => $opd ? $this->cetak->sumberDataRenstra($opd->nama, $pengaturan->periode_penilaian, $this->cetak->dokumenSumber($dataUmum, 'dokumen_sumber_rso')) : null,
            'urusanPemerintahan' => NomenklaturUrusanOpd::untukCetak($dataUmum?->nama_urusan, $dataUmum?->nama_sub_urusan, $opd?->nama),
            'dataUmum' => $this->dataUmumForInertia($dataUmum),
        ]);
    }

    public function pdf2b(Request $request)
    {
        // Fallback ke opd_id milik user (BUKAN null) kalau tidak dikirim di
        // query string — konsisten dgn cetak2b(), supaya PIC yg mengakses
        // URL unduh PDF ini langsung (tanpa lewat tombol di halaman
        // preview, yg SELALU menyertakan opd_id eksplisit) tidak 404.
        $opdId = $request->integer('opd_id') ?: $request->user()->opd_id;
        $this->ensureOpdAccess($request, $opdId);
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $opd = $opdId ? Opd::findOrFail($opdId) : abort(404);

        $url = url("/cetak/risiko/2b?opd_id={$opdId}&tahun={$tahun}");

        return PdfPrintService::downloadFromUrl($request, $url, "Form-2b-Konteks-Strategis-OPD-{$opd->nama}-{$tahun}");
    }

    public function cetak2c(Request $request)
    {
        $opdId = $request->integer('opd_id') ?: $request->user()->opd_id;
        $this->ensureOpdAccess($request, $opdId);
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $opd = $opdId ? Opd::find($opdId) : null;
        $pengaturan = $this->pengaturan();

        $konteks = $opd ? $this->cetak->buildKonteksRo($opd->nama, $tahun) : null;
        $dataUmum = $this->cetak->dataUmumForOpd($opdId, $tahun);

        return Inertia::render('risiko/cetak/Cetak2c', [
            'opdOptions' => $this->opdOptions($request),
            'opd' => $opd,
            'tahun' => $tahun,
            'periode' => $pengaturan->periode_penilaian,
            'konteks' => $konteks,
            'pemerintahKabkota' => $pengaturan->pemerintah_kabkota ?: 'Pemerintah Kabupaten Aceh Barat',
            'sumberData' => $opd ? $this->cetak->sumberDataRenja($opd->nama, $tahun, $this->cetak->dokumenSumber($dataUmum, 'dokumen_sumber_roo')) : null,
            'urusanPemerintahan' => NomenklaturUrusanOpd::untukCetak($dataUmum?->nama_urusan, $dataUmum?->nama_sub_urusan, $opd?->nama),
            'dataUmum' => $this->dataUmumForInertia($dataUmum),
        ]);
    }

    public function pdf2c(Request $request)
    {
        // Fallback ke opd_id milik user (BUKAN null) kalau tidak dikirim di
        // query string — konsisten dgn cetak2c().
        $opdId = $request->integer('opd_id') ?: $request->user()->opd_id;
        $this->ensureOpdAccess($request, $opdId);
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $opd = $opdId ? Opd::findOrFail($opdId) : abort(404);

        $url = url("/cetak/risiko/2c?opd_id={$opdId}&tahun={$tahun}");

        return PdfPrintService::downloadFromUrl($request, $url, "Form-2c-Konteks-Operasional-OPD-{$opd->nama}-{$tahun}");
    }

    /**
     * PIC biasa (punya opd_id, bukan Admin/Super Admin) hanya melihat baris
     * Risiko Strategis Pemda yg DIISI OLEH OPD-nya sendiri di Form 3a —
     * Admin/Super Admin tetap melihat seluruh Pemda (semua OPD digabung),
     * sama pola dgn CetakHasilAnalisisController::scopedOpdId().
     */
    private function scopedOpdIdPemda(Request $request): ?int
    {
        $user = $request->user();
        if ($user->canViewAllOpd()) {
            return null;
        }

        return $user->opd_id;
    }

    public function cetak3a(Request $request)
    {
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $opdId = $this->scopedOpdIdPemda($request);
        // Admin/Super Admin (lintas OPD) boleh mempersempit ke satu OPD lewat
        // ?opd_id=, sama dengan Form 7; tanpa opd_id tetap seluruh OPD. PIC
        // biasa tetap terkunci ke OPD akunnya.
        if ($opdId === null && $request->filled('opd_id')) {
            $opdId = $request->integer('opd_id');
        }
        $identifikasi = $this->cetak->buildIdentifikasiPemda($tahun, $opdId);
        $pengaturan = $this->pengaturan();
        $pemerintahKabkota = $pengaturan->pemerintah_kabkota ?: 'Pemerintah Kabupaten Aceh Barat';
        $dataUmum = $this->cetak->dataUmumForOpd(null, $tahun);

        return Inertia::render('risiko/cetak/Cetak3a', [
            'tahun' => $tahun,
            'periode' => $pengaturan->periode_penilaian,
            'identifikasi' => $identifikasi,
            // Visi ditampilkan sbg baris info tersendiri di atas tabel
            // (SAMA seperti Form 2a, lihat Cetak2a.tsx <Baris label="Visi">)
            // — TIDAK bernomor, krn 1 Pemda hanya py 1 Visi.
            'visi' => $this->cetak->buildKonteksPemda($tahun)['visi'] ?? null,
            'pemerintahKabkota' => $pemerintahKabkota,
            'sumberData' => $this->cetak->sumberDataPemda($pemerintahKabkota, $pengaturan->periode_penilaian, $this->cetak->dokumenSumber($dataUmum, 'dokumen_sumber_rsp')),
            'dataUmum' => $this->dataUmumForInertia($dataUmum),
            'isScopedToOwnOpd' => $opdId !== null,
        ]);
    }

    public function pdf3a(Request $request)
    {
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $opdId = $this->scopedOpdIdPemda($request) === null && $request->filled('opd_id') ? $request->integer('opd_id') : null;
        $url = url("/cetak/risiko/3a?tahun={$tahun}".($opdId ? "&opd_id={$opdId}" : ''));

        return PdfPrintService::downloadFromUrl($request, $url, "Form-3a-Identifikasi-Risiko-Strategis-Pemda-{$tahun}");
    }

    public function cetak3b(Request $request)
    {
        $opdId = $request->integer('opd_id') ?: $request->user()->opd_id;
        $this->ensureOpdAccess($request, $opdId);
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $opd = $opdId ? Opd::find($opdId) : null;
        $pengaturan = $this->pengaturan();

        $identifikasi = $opd ? $this->cetak->buildIdentifikasiPd($opd->id, $opd->nama, $tahun) : null;
        $dataUmum = $this->cetak->dataUmumForOpd($opdId, $tahun);

        return Inertia::render('risiko/cetak/Cetak3b', [
            'opdOptions' => $this->opdOptions($request),
            'opd' => $opd,
            'tahun' => $tahun,
            'periode' => $pengaturan->periode_penilaian,
            'identifikasi' => $identifikasi,
            'pemerintahKabkota' => $pengaturan->pemerintah_kabkota ?: 'Pemerintah Kabupaten Aceh Barat',
            'sumberData' => $opd ? $this->cetak->sumberDataRenstra($opd->nama, $pengaturan->periode_penilaian, $this->cetak->dokumenSumber($dataUmum, 'dokumen_sumber_rso')) : null,
            'urusanPemerintahan' => NomenklaturUrusanOpd::untukCetak($dataUmum?->nama_urusan, $dataUmum?->nama_sub_urusan, $opd?->nama),
            'dataUmum' => $this->dataUmumForInertia($dataUmum),
        ]);
    }

    public function pdf3b(Request $request)
    {
        // Fallback ke opd_id milik user (BUKAN null) kalau tidak dikirim di
        // query string — konsisten dgn cetak3b().
        $opdId = $request->integer('opd_id') ?: $request->user()->opd_id;
        $this->ensureOpdAccess($request, $opdId);
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $opd = $opdId ? Opd::findOrFail($opdId) : abort(404);

        $url = url("/cetak/risiko/3b?opd_id={$opdId}&tahun={$tahun}");

        return PdfPrintService::downloadFromUrl($request, $url, "Form-3b-Identifikasi-Risiko-Strategis-OPD-{$opd->nama}-{$tahun}");
    }

    public function cetak3c(Request $request)
    {
        $opdId = $request->integer('opd_id') ?: $request->user()->opd_id;
        $this->ensureOpdAccess($request, $opdId);
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $opd = $opdId ? Opd::find($opdId) : null;
        $pengaturan = $this->pengaturan();

        $identifikasi = $opd ? $this->cetak->buildIdentifikasiRo($opd->id, $opd->nama, $tahun) : null;
        $dataUmum = $this->cetak->dataUmumForOpd($opdId, $tahun);

        return Inertia::render('risiko/cetak/Cetak3c', [
            'opdOptions' => $this->opdOptions($request),
            'opd' => $opd,
            'tahun' => $tahun,
            'periode' => $pengaturan->periode_penilaian,
            'identifikasi' => $identifikasi,
            'pemerintahKabkota' => $pengaturan->pemerintah_kabkota ?: 'Pemerintah Kabupaten Aceh Barat',
            'sumberData' => $opd ? $this->cetak->sumberDataRenja($opd->nama, $tahun, $this->cetak->dokumenSumber($dataUmum, 'dokumen_sumber_roo')) : null,
            'urusanPemerintahan' => NomenklaturUrusanOpd::untukCetak($dataUmum?->nama_urusan, $dataUmum?->nama_sub_urusan, $opd?->nama),
            'dataUmum' => $this->dataUmumForInertia($dataUmum),
        ]);
    }

    public function pdf3c(Request $request)
    {
        // Fallback ke opd_id milik user (BUKAN null) kalau tidak dikirim di
        // query string — konsisten dgn cetak3c().
        $opdId = $request->integer('opd_id') ?: $request->user()->opd_id;
        $this->ensureOpdAccess($request, $opdId);
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $opd = $opdId ? Opd::findOrFail($opdId) : abort(404);

        $url = url("/cetak/risiko/3c?opd_id={$opdId}&tahun={$tahun}");

        return PdfPrintService::downloadFromUrl($request, $url, "Form-3c-Identifikasi-Risiko-Operasional-OPD-{$opd->nama}-{$tahun}");
    }

    /**
     * Edit manual tempat/tanggal/jabatan/nama penandatangan langsung dari
     * halaman Form Cetak (2a/2b/2c) — disimpan PERMANEN ke Data Umum
     * terkait (bukan cuma override sekali-pakai utk PDF ybs), sesuai
     * keputusan: satu sumber data, supaya ikut terbawa ke pencetakan
     * berikutnya & halaman Data Umum. Field yg bisa diedit dibedakan per
     * level: Form 2a (Pemda) -> nama/jabatan Kepala Daerah; Form 2b/2c
     * (OPD) -> nama/jabatan/NIP Kepala Dinas. Tempat & tanggal sama utk
     * ketiganya.
     */
    /**
     * Edit TTD (Bupati/Kepala Dinas) dari halaman Form Cetak — route-model-
     * binding {dataUmum} sudah mengikat ke BARIS TAHUN YG BENAR (bukan sadar
     * tahun via kode di sini), krn `dataUmum.id` yg dikirim frontend berasal
     * dari `dataUmumForOpd($opdId, $tahun)` di request cetak yg sama (sudah
     * tahun-scoped sejak DataUmum jadi per-tahun) — jadi update ini otomatis
     * mengenai baris tahun yg sedang dicetak, tidak perlu param $tahun
     * tambahan di sini.
     */
    public function updateTtd(Request $request, DataUmum $dataUmum)
    {
        $user = $request->user();
        $isAdmin = $user->canViewAllOpd();
        $sameOpd = $user->opd_id && $dataUmum->user?->opd_id === $user->opd_id;

        if (! $isAdmin && $dataUmum->user_id !== $user->id && ! $sameOpd) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah penanda tangan ini.');
        }

        $validated = $request->validate([
            'tempat_pembuatan' => ['nullable', 'string', 'max:255'],
            'tanggal_pembuatan' => ['nullable', 'date'],
            'nama_kepala_daerah' => ['nullable', 'string', 'max:255'],
            'jabatan_kepala_daerah' => ['nullable', 'string', 'max:255'],
            'nama_kepala_dinas' => ['nullable', 'string', 'max:255'],
            'jabatan_kepala_dinas' => ['nullable', 'string', 'max:255'],
            'nip_kepala_dinas' => ['nullable', 'string', 'max:100'],
        ]);

        $dataUmum->update($validated);

        return back()->with('success', 'Penanda tangan berhasil disimpan.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ArahanPenilaianRisiko;
use App\Models\ArahanTahapan;
use App\Models\KrsPemda;
use App\Models\Opd;
use App\Models\ProgramPembangunanBupati;
use App\Models\RiskEntitasPenilai;
use App\Models\RiskImpactCriteria;
use App\Models\RiskJenis;
use App\Models\RiskLevel;
use App\Models\RiskLikelihoodCriteria;
use App\Models\RiskMatrixCell;
use App\Services\PenyebarPengaturanService;
use App\Services\RujukanOpdService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

/**
 * CRUD utk 7 kategori data referensi risiko (Settings > Keterangan
 * Pendukung) — dulu hardcoded di kode (irs-reference-data.ts + duplikasi
 * 3x di IrsPemda/IrsPd/IroPd Controller), sekarang tabel DB yang bisa
 * diedit Admin/Super Admin tanpa perlu deploy ulang kode.
 *
 * OPD (tabel `opd`) TIDAK dikelola di sini krn sudah lama jadi tabel
 * sendiri — cukup List/Create/Update/Delete sederhana lewat method
 * opd() di bawah, menyatu dgn 7 tab yg sama di frontend.
 *
 * Akses dibatasi lewat menu permission 'keterangan-pendukung-view' (fail
 * kalau bukan admin/super-admin — HANYA role tsb yg diberi permission ini
 * di RolePermissionSeeder, sesuai pola app-settings-view/menu-view dkk).
 */
class KeteranganPendukungController extends Controller
{
    /**
     * Pesan aturan unik. Pemeriksaannya ikut menghitung baris di Data Terhapus
     * (kunci unik basis data tidak mengenal hapus sementara), jadi beri tahu
     * Admin ke mana mencarinya.
     */
    private const PESAN_UNIK = [
        'kode.unique' => 'Kode ini sudah dipakai, termasuk oleh data di menu Data Terhapus. Bila yang dimaksud data lama, pulihkan dari sana.',
        'nama.unique' => 'Nama ini sudah dipakai, termasuk oleh data di menu Data Terhapus. Bila yang dimaksud data lama, pulihkan dari sana.',
        'urutan.unique' => 'Urutan ini sudah dipakai, termasuk oleh data di menu Data Terhapus. Bila yang dimaksud data lama, pulihkan dari sana.',
        'nomor.unique' => 'Nomor ini sudah dipakai, termasuk oleh data di menu Data Terhapus. Bila yang dimaksud data lama, pulihkan dari sana.',
    ];

    /**
     * Lapis kedua di luar permission_name menu — semua method CRUD di
     * controller ini SEBELUMNYA tidak punya pengecekan role sama sekali,
     * murni bergantung pada middleware menu.permission (permission
     * "keterangan-pendukung-view"). Ditambahkan di sini sbg defense-in-
     * depth, konsisten dgn pola TrashController/RiskExcelController: kalau
     * permission menu suatu saat ke-assign keliru ke role lain lewat UI
     * Role Management, endpoint tulis tetap tertutup bagi non-admin.
     */
    /**
     * Ringkasan penyebaran ke data tersimpan (PenyebarPengaturanService) untuk
     * ditempelkan di pesan sukses, mis. " Nama OPD diganti di seluruh data:
     * 37 isian." Kosong bila tidak ada isian lain yang ikut berubah.
     */
    private function pesanPenyebaran(): string
    {
        $ringkasan = app(PenyebarPengaturanService::class)->ringkasanTerakhir();

        return $ringkasan !== null ? ' '.$ringkasan : '';
    }

    private function ensureAdmin(): void
    {
        if (! auth()->user()?->canViewAllOpd()) {
            abort(403, 'Hanya Admin/Super Admin yang dapat mengelola Keterangan Pendukung.');
        }
    }

    public function index(Request $request)
    {
        $this->ensureAdmin();

        $tab = $request->string('tab', 'kriteria_dampak')->toString();

        return Inertia::render('keterangan-pendukung/Index', [
            'tab' => $tab,
            'kriteriaDampak' => RiskImpactCriteria::orderBy('level')->get(),
            'kriteriaKemungkinan' => RiskLikelihoodCriteria::orderBy('level')->get(),
            'matrixCells' => RiskMatrixCell::orderBy('dampak')->orderBy('kemungkinan')->get(),
            'riskLevels' => RiskLevel::orderBy('urutan')->get(),
            'jenisRisiko' => RiskJenis::orderBy('urutan')->get(),
            'entitasPenilai' => RiskEntitasPenilai::orderBy('urutan')->get(),
            'opdList' => Opd::orderBy('nama')->get(),
            'programPembangunan' => ProgramPembangunanBupati::orderBy('nomor')->get(),
            'visiMisiPemda' => $this->visiMisiPerMisi(),
            'seleraRisiko' => $this->ringkasanSeleraRisiko(),
            'arahanPenilaian' => ArahanPenilaianRisiko::with('tahapan')
                ->orderByDesc('tahun_mulai')
                ->orderBy('jenis')
                ->get(),
            'jenisArahanLabel' => ArahanPenilaianRisiko::JENIS_LABEL,
        ]);
    }

    // ── Arahan dan Kebijakan Penilaian Risiko ────────────────────────
    //
    // Perdep PPKD 4/2019 Lampiran 3 dan 4 memuat contoh Surat Edaran Kepala
    // Daerah yang menetapkan kapan penilaian risiko dilakukan. Yang direkam di
    // sini adalah isi arahan itu, dan tahapannya menjadi sumber data jadwal
    // pada Dasbor — supaya jadwal yang ditagihkan kepada OPD benar-benar yang
    // ditetapkan Bupati, bukan karangan aplikasi.

    private function aturanArahan(): array
    {
        return [
            'jenis' => ['required', Rule::in(ArahanPenilaianRisiko::JENIS)],
            'tahun_mulai' => ['required', 'integer', 'digits:4', 'min:2000', 'max:2100'],
            'tahun_selesai' => ['required', 'integer', 'digits:4', 'min:2000', 'max:2100', 'gte:tahun_mulai'],
            'nomor_se' => ['nullable', 'string', 'max:255'],
            'tanggal_se' => ['nullable', 'date'],
            'dasar_hukum' => ['nullable', 'string'],
            'catatan' => ['nullable', 'string'],
            'status' => ['required', Rule::in(ArahanPenilaianRisiko::STATUS)],
        ];
    }

    public function storeArahan(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate($this->aturanArahan());

        ArahanPenilaianRisiko::create($data + ['ditetapkan_oleh' => $request->user()->id]);

        return back()->with('success', 'Arahan Penilaian Risiko berhasil ditambahkan.');
    }

    public function updateArahan(Request $request, ArahanPenilaianRisiko $arahan)
    {
        $this->ensureAdmin();
        $data = $request->validate($this->aturanArahan());

        $arahan->update($data);

        return back()->with('success', 'Arahan Penilaian Risiko berhasil diperbarui.');
    }

    public function destroyArahan(ArahanPenilaianRisiko $arahan)
    {
        $this->ensureAdmin();
        $arahan->delete();

        return back()->with('success', 'Arahan Penilaian Risiko berhasil dihapus.');
    }

    private function aturanTahapan(): array
    {
        return [
            'urutan' => ['nullable', 'integer', 'min:0', 'max:999'],
            'tahapan' => ['required', 'string', 'max:255'],
            'dokumen_pemicu' => ['nullable', 'string', 'max:255'],
            'tanggal_mulai' => ['nullable', 'date'],
            // Tenggat yang mendahului tanggal mulai akan membuat tahapan itu
            // selamanya berkeadaan "terlambat" sejak hari pertama.
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'pelaksana' => ['nullable', 'string', 'max:255'],
            'keluaran' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function storeTahapan(Request $request, ArahanPenilaianRisiko $arahan)
    {
        $this->ensureAdmin();
        $data = $request->validate($this->aturanTahapan());

        // Urutan yang tidak diisi ditaruh paling belakang, bukan di 0 — kalau
        // di 0, tahapan baru akan melompat ke atas dan mengacak urutan yang
        // sudah disusun Admin.
        $data['urutan'] = $data['urutan'] ?? ((int) $arahan->tahapan()->max('urutan') + 1);

        $arahan->tahapan()->create($data);

        return back()->with('success', 'Tahapan berhasil ditambahkan.');
    }

    public function updateTahapan(Request $request, ArahanTahapan $tahapan)
    {
        $this->ensureAdmin();
        $data = $request->validate($this->aturanTahapan());
        $data['urutan'] = $data['urutan'] ?? $tahapan->urutan;

        $tahapan->update($data);

        return back()->with('success', 'Tahapan berhasil diperbarui.');
    }

    public function destroyTahapan(ArahanTahapan $tahapan)
    {
        $this->ensureAdmin();
        $tahapan->delete();

        return back()->with('success', 'Tahapan dipindahkan ke Data Terhapus.');
    }

    /**
     * Keadaan Selera Risiko yang berlaku, diturunkan dari penanda
     * `melampaui_selera` pada tiap Level Risiko.
     *
     * Dikirim sebagai satu bagian tersendiri — bukan dibiarkan dihitung ulang
     * di frontend — supaya tab Matriks dan tab Level Risiko menggambarkan
     * batas yang sama persis, dan sama pula dengan yang dipakai server saat
     * menetapkan Risiko Prioritas.
     */
    private function ringkasanSeleraRisiko(): array
    {
        $levels = RiskLevel::orderBy('urutan')->get();
        $melampaui = $levels->where('melampaui_selera', true);

        return [
            // Skala terkecil yang sudah di luar selera. Null berarti belum ada
            // level yang ditandai, sehingga garis batas tidak digambar sama
            // sekali alih-alih digambar di tempat yang menyesatkan.
            'ambang' => $melampaui->min('skala_min'),
            'label_melampaui' => $melampaui->pluck('label')->values()->all(),
            // Level tertinggi yang MASIH di dalam selera — dipakai kalimat
            // "Selera Risiko: sampai dengan tingkat <ini>".
            'batas_diterima' => $levels->where('melampaui_selera', false)->sortByDesc('skala_max')->first()?->label,
        ];
    }

    /**
     * Ambil teks Visi (1, sama utk semua) & Misi (per misi_urutan 1-7)
     * LIVE dari tbl_krs_pemda (kolom VISI/MISI gaya #1 SPASI DAN KAPITAL,
     * diisi manual di Form Input I_a KRS Pemda) — BUKAN disalin ulang ke
     * program_pembangunan_bupati, supaya tab "100 Program Pembangunan
     * Bupati" selalu menampilkan Visi/Misi yang SAMA PERSIS dgn yg
     * tersimpan di KRS Pemda, otomatis ikut berubah kalau diedit di sana.
     * Satu representative row per misi_urutan cukup diambil (bukan
     * agregasi banyak baris) krn teks VISI/MISI identik utk seluruh baris
     * dalam satu Misi yang sama.
     *
     * @return array{visi: string|null, misi: array<int, string|null>}
     */
    private function visiMisiPerMisi(): array
    {
        $visi = KrsPemda::whereNotNull('VISI')->where('VISI', '!=', '')->value('VISI');

        $misiPerUrutan = [];
        for ($urutan = 1; $urutan <= 7; $urutan++) {
            $misiPerUrutan[$urutan] = KrsPemda::where('MISI', 'like', "Misi {$urutan} :%")->value('MISI');
        }

        return ['visi' => $visi, 'misi' => $misiPerUrutan];
    }

    // ── Kriteria Dampak ──────────────────────────────────────────────
    public function updateImpactCriteria(Request $request, RiskImpactCriteria $criteria)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'label' => ['nullable', 'string', 'max:255'],
            'kerugian_negara' => ['nullable', 'string'],
            'penurunan_reputasi' => ['nullable', 'string'],
            'penurunan_kinerja' => ['nullable', 'string'],
            'gangguan_pelayanan' => ['nullable', 'string'],
            'tuntutan_hukum' => ['nullable', 'string'],
        ]);

        $criteria->update($data);

        return back()->with('success', 'Kriteria Dampak berhasil diperbarui.');
    }

    // ── Kriteria Kemungkinan ─────────────────────────────────────────
    public function updateLikelihoodCriteria(Request $request, RiskLikelihoodCriteria $criteria)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'probabilitas' => ['nullable', 'string'],
            'frekuensi' => ['nullable', 'string'],
            'toleransi' => ['nullable', 'string'],
        ]);

        $criteria->update($data);

        return back()->with('success', 'Kriteria Kemungkinan berhasil diperbarui.');
    }

    // ── Matriks Analisis Risiko (per-sel: skala + warna) ────────────
    public function updateMatrixCell(Request $request, RiskMatrixCell $cell)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'skala_risiko' => ['required', 'integer', 'min:1', 'max:25'],
            'warna_class' => ['required', 'string', 'max:100'],
        ]);

        $cell->update($data);

        return back()->with('success', 'Sel matriks berhasil diperbarui.'.$this->pesanPenyebaran());
    }

    // ── Tabel Level Risiko ───────────────────────────────────────────
    public function updateRiskLevel(Request $request, RiskLevel $level)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'skala_min' => ['required', 'integer', 'min:1', 'max:25'],
            'skala_max' => ['required', 'integer', 'min:1', 'max:25', 'gte:skala_min'],
            'warna_class' => ['required', 'string', 'max:100'],
            'urutan' => ['nullable', 'integer'],
            'melampaui_selera' => ['nullable', 'boolean'],
        ]);

        // Checkbox yang tidak dicentang tidak terkirim sama sekali oleh
        // peramban, jadi ketiadaannya harus dibaca sebagai "false" — kalau
        // dibiarkan hilang dari $data, penanda yang dilepas tidak akan pernah
        // tersimpan dan seleranya seolah tidak bisa diturunkan.
        $data['melampaui_selera'] = (bool) ($data['melampaui_selera'] ?? false);

        $level->update($data);

        return back()->with('success', 'Level Risiko berhasil diperbarui.');
    }

    // ── Jenis Risiko ─────────────────────────────────────────────────
    public function storeJenisRisiko(Request $request)
    {
        $this->ensureAdmin();

        // Kode wajib unik: kode itulah yang dipakai mencocokkan Jenis Risiko
        // di register dan menjadi bagian Kode Risiko.
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:10', Rule::unique('risk_jenis', 'kode')],
            'nama' => ['required', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer'],
        ], self::PESAN_UNIK);

        RiskJenis::create($data);

        return back()->with('success', 'Jenis Risiko berhasil ditambahkan.');
    }

    public function updateJenisRisiko(Request $request, RiskJenis $jenis)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:10', Rule::unique('risk_jenis', 'kode')->ignore($jenis->id)],
            'nama' => ['required', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer'],
        ], self::PESAN_UNIK);

        $jenis->update($data);

        return back()->with('success', 'Jenis Risiko berhasil diperbarui.'.$this->pesanPenyebaran());
    }

    public function destroyJenisRisiko(RiskJenis $jenis)
    {
        $this->ensureAdmin();

        $dipakai = app(PenyebarPengaturanService::class)->pemakaianJenis($jenis->label);
        if ($dipakai > 0) {
            return back()->with('error', "Jenis Risiko {$jenis->label} masih dipakai {$dipakai} risiko (termasuk yang ada di Data Terhapus), jadi tidak bisa dihapus. Ganti dulu jenis pada risiko-risiko itu, atau ubah kode/nama jenis ini.");
        }

        $jenis->delete();

        return back()->with('success', 'Jenis Risiko dipindahkan ke Data Terhapus.');
    }

    // ── Entitas Penilai Risiko ───────────────────────────────────────
    public function storeEntitasPenilai(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255', Rule::unique('risk_entitas_penilai', 'nama')],
            'urutan' => ['nullable', 'integer', Rule::unique('risk_entitas_penilai', 'urutan')],
        ], self::PESAN_UNIK);

        RiskEntitasPenilai::create($data);

        return back()->with('success', 'Entitas Penilai Risiko berhasil ditambahkan.');
    }

    public function updateEntitasPenilai(Request $request, RiskEntitasPenilai $entitas)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255', Rule::unique('risk_entitas_penilai', 'nama')->ignore($entitas->id)],
            'urutan' => ['nullable', 'integer', Rule::unique('risk_entitas_penilai', 'urutan')->ignore($entitas->id)],
        ], self::PESAN_UNIK);

        $entitas->update($data);

        return back()->with('success', 'Entitas Penilai Risiko berhasil diperbarui.'.$this->pesanPenyebaran());
    }

    public function destroyEntitasPenilai(RiskEntitasPenilai $entitas)
    {
        $this->ensureAdmin();

        $dipakai = app(PenyebarPengaturanService::class)->pemakaianEntitas($entitas->nama);
        if ($dipakai > 0) {
            return back()->with('error', "Entitas Penilai {$entitas->nama} masih dipakai {$dipakai} risiko (termasuk yang ada di Data Terhapus), jadi tidak bisa dihapus. Ganti dulu entitas pada risiko-risiko itu, atau ganti nama entitas ini.");
        }

        $entitas->delete();

        return back()->with('success', 'Entitas Penilai Risiko dipindahkan ke Data Terhapus.');
    }

    // ── Tabel OPD (tabel `opd`, sudah ada sejak awal — cuma dilengkapi CRUD) ──
    public function storeOpd(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255', Rule::unique('opd', 'nama')],
        ]);

        Opd::create($data);

        return back()->with('success', 'OPD berhasil ditambahkan.');
    }

    public function updateOpd(Request $request, Opd $opd)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255', Rule::unique('opd', 'nama')->ignore($opd->id)],
        ]);

        $opd->update($data);

        return back()->with('success', 'OPD berhasil diperbarui.'.$this->pesanPenyebaran());
    }

    public function destroyOpd(Opd $opd)
    {
        $this->ensureAdmin();

        // OPD yang masih disebut di konteks risiko (I_a, II_a, III_a) ditahan
        // oleh kunci asing tautan OPD (temuan R-08); beri tahu, jangan galat.
        $dirujuk = app(RujukanOpdService::class)->jumlahRujukan($opd->id);
        if ($dirujuk > 0) {
            return back()->with('error', "OPD {$opd->nama} masih disebut di {$dirujuk} baris konteks risiko, jadi tidak bisa dihapus. Ubah dulu isian OPD di baris-baris itu, atau ganti nama OPD ini.");
        }

        $opd->delete();

        return back()->with('success', 'OPD berhasil dihapus.');
    }

    // ── Program Pembangunan Bupati (Tabel 3.7 RPJM 2025-2029) ────────
    public function storeProgramPembangunan(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'nomor' => ['required', 'integer', 'min:1', Rule::unique('program_pembangunan_bupati', 'nomor')],
            'program_pembangunan' => ['required', 'string'],
            'branding' => ['nullable', 'string', 'max:255'],
            'perangkat_daerah' => ['required', 'string', 'max:255'],
            'misi_urutan' => ['required', 'integer', 'min:1', 'max:7'],
        ], self::PESAN_UNIK);

        ProgramPembangunanBupati::create($data);

        return back()->with('success', 'Program Pembangunan berhasil ditambahkan.');
    }

    public function updateProgramPembangunan(Request $request, ProgramPembangunanBupati $program)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'nomor' => ['required', 'integer', 'min:1', Rule::unique('program_pembangunan_bupati', 'nomor')->ignore($program->id)],
            'program_pembangunan' => ['required', 'string'],
            'branding' => ['nullable', 'string', 'max:255'],
            'perangkat_daerah' => ['required', 'string', 'max:255'],
            'misi_urutan' => ['required', 'integer', 'min:1', 'max:7'],
        ], self::PESAN_UNIK);

        $program->update($data);

        return back()->with('success', 'Program Pembangunan berhasil diperbarui.');
    }

    public function destroyProgramPembangunan(ProgramPembangunanBupati $program)
    {
        $this->ensureAdmin();

        $kaitan = $program->risikoTerkait()->count();
        $program->delete();

        return back()->with('success', 'Program Pembangunan dipindahkan ke Data Terhapus'
            .($kaitan > 0 ? ", bersama {$kaitan} kaitan risikonya. Memulihkannya ikut memulihkan kaitan itu." : '.'));
    }
}

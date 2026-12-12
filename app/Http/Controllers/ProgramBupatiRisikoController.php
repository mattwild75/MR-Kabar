<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SharesCetakContext;
use App\Models\DataUmum;
use App\Models\PengaturanPemda;
use App\Models\ProgramBupatiRisiko;
use App\Models\ProgramBupatiRisikoUsulan;
use App\Models\ProgramPembangunanBupati;
use App\Services\PdfPrintService;
use App\Services\ProgramBupatiRisikoService;
use App\Services\RiskReferenceDataService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

/**
 * Halaman "Miscellaneous > Risiko 100 Program Bupati" — untuk tiap 100
 * Program Pembangunan Bupati (Tabel 3.7 RPJM 2025-2029), tampilkan risiko
 * teridentifikasi tahun 2025 (IRS Pemda/IRS PD/IRO PD) yang secara nyata
 * dapat mengganggu pencapaian program tsb. Klik satu risiko mengarahkan ke
 * halaman IRS/IRO asalnya dengan baris tersorot (?highlight_id=, sama pola
 * dgn DashboardController).
 *
 * EDITABLE lewat UI (tambah/lepas kaitan risiko per program) — pemetaan
 * AWAL diisi lewat ProgramBupatiRisikoSeeder (analisis satu kali per
 * periode RPJM), tapi bisa dikoreksi/dilengkapi kapan saja lewat halaman
 * ini.
 *
 * MENAMBAH kaitan terbuka untuk semua user yang login, termasuk PIC OPD —
 * ini keputusan eksplisit user: halaman ini informasi read-mostly, dan PIC
 * yang paling tahu risiko OPD-nya sendiri.
 *
 * MELEPAS kaitan dibatasi Admin & Super Admin sejak 29 Juli 2026, atas
 * permintaan user setelah melihat tombol hapus muncul di akun PIC. Semula
 * ikut terbuka seperti tambah, tapi sifatnya berbeda: satu klik
 * menghilangkan hasil analisis yang dipakai seluruh Pemda dan ikut tercetak
 * untuk Bupati, sementara kaitan yang keliru masih bisa ditinjau dan
 * dikoreksi belakangan. Hapus kaitan = SOFT DELETE (lihat migrasi
 * 2026_07_27_160237_add_soft_deletes_to_program_bupati_risiko_table),
 * konsisten dgn konvensi hapus data risiko lain di aplikasi ini.
 */
class ProgramBupatiRisikoController extends Controller
{
    use SharesCetakContext;

    public function __construct(
        private readonly RiskReferenceDataService $riskRef,
        private readonly ProgramBupatiRisikoService $program,
    ) {}

    public function index()
    {
        return Inertia::render('program-bupati-risiko/Index', [
            'programs' => $this->program->dataProgram(),
            'riskLevels' => $this->riskRef->riskLevelsOrdered(),
            'totalRisikoTerpetakan' => $this->program->totalRisikoTerpetakan(),
            'visiMisiPemda' => $this->program->visiMisiPerMisi(),
            // Dipakai frontend utk menyembunyikan tombol hapus. Ini MURNI
            // kosmetik — penjaga sesungguhnya ada di destroyRisiko().
            'bolehHapus' => $this->bolehMengelolaKaitan(),
            // Admin menerima SEMUA usulan (daftar tinjauannya); PIC hanya
            // usulannya sendiri, supaya barisnya bisa ditandai "menunggu
            // persetujuan" dan tidak diusulkan dua kali.
            'usulan' => $this->program->usulanMenunggu(
                $this->bolehMengelolaKaitan() ? false : request()->user()?->id,
            ),
        ]);
    }

    /**
     * Hanya Admin & Super Admin yang boleh MENERAPKAN perubahan kaitan
     * risiko pada program Bupati secara langsung, baik menambah maupun
     * melepas.
     *
     * PIC OPD tidak ditolak, melainkan dialihkan menjadi usulan yang
     * menunggu keputusan (lihat catatUsulan) — halaman ini menghasilkan
     * dokumen tingkat Pemda yang ikut dicetak untuk Bupati, jadi
     * perubahannya perlu diputuskan satu pintu. Fungsi yang sama juga
     * menjadi penjaga setujuiUsulan() dan tolakUsulan().
     */
    private function bolehMengelolaKaitan(): bool
    {
        return (bool) request()->user()?->hasAnyRole(['admin', 'super-admin']);
    }

    /**
     * Form Cetak "Risiko 100 Program Bupati" (Miscellaneous > Risiko 100
     * Program Bupati_Cetak) — SAMA data dgn halaman interaktif (lihat
     * buildProgramData()), dikelompokkan per Misi (1-7) sama pola dgn
     * ProgramPembangunanTab di Keterangan Pendukung & halaman index() di
     * sini. TIDAK terikat 1 OPD (Pemda-wide, lintas seluruh 100 program) —
     * sama level dgn Cetak3.tsx/Form 13, jadi TIDAK ada ensureOpdAccess()
     * & DataUmum diambil forOpdAndTahun(null, ...) (Bupati sbg penandatangan
     * tunggal, bukan Kepala OPD manapun).
     */
    public function cetak(Request $request)
    {
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;
        $pengaturan = $this->pengaturan();
        $pemerintahKabkota = $pengaturan->pemerintah_kabkota ?: 'Pemerintah Kabupaten Aceh Barat';
        $dataUmum = DataUmum::forOpdAndTahun(null, $tahun);

        return Inertia::render('program-bupati-risiko/cetak/Cetak', [
            'tahun' => $tahun,
            'periode' => $pengaturan->periode_penilaian,
            'pemerintahKabkota' => $pemerintahKabkota,
            'dataUmum' => $this->dataUmumForInertia($dataUmum),
            'programs' => $this->program->dataProgram(),
            'totalRisikoTerpetakan' => $this->program->totalRisikoTerpetakan(),
            'visiMisiPemda' => $this->program->visiMisiPerMisi(),
            // Teks level di samping angka skala dibaca dari tabel Level Risiko
            // (Keterangan Pendukung), sama dengan Dashboard dan Form Cetak lain.
            'riskLevels' => $this->riskRef->riskLevelsOrdered()->map->only(['label', 'skala_min', 'skala_max'])->values(),
        ]);
    }

    public function pdf(Request $request)
    {
        $tahun = $request->integer('tahun') ?: (int) PengaturanPemda::current()->tahun_penilaian;

        $url = url('/program-bupati-risiko/cetak?'.http_build_query(['tahun' => $tahun]));

        return PdfPrintService::downloadFromUrl($request, $url, "Risiko-100-Program-Bupati-{$tahun}");
    }

    /**
     * Cari risiko (IRS Pemda/PD, IRO PD) utk dikaitkan ke sebuah program —
     * dipakai combobox pencarian di dialog "Tambah Kaitan Risiko". Sama
     * pola dgn LaporanKejadianController::searchRisiko(), TANPA batas
     * tahun (beda dari halaman index yg fokus 2025) supaya PIC tetap bisa
     * mengaitkan risiko tahun lain kalau memang relevan.
     */
    public function searchRisiko(Request $request)
    {
        $query = $request->string('q')->toString();

        if (mb_strlen($query) < 2) {
            return response()->json([]);
        }

        // PIC hanya boleh mengusulkan risiko dari register miliknya sendiri,
        // jadi pencariannya pun dibatasi ke sana — kalau tidak, mereka melihat
        // pilihan yang pasti ditolak begitu dikirim.
        $hanyaMilik = $this->bolehMengelolaKaitan() ? null : $request->user()->id;

        return response()->json($this->program->cariRisiko($query, $hanyaMilik));
    }

    /** Tambah satu kaitan risiko ke program — idempoten lewat unique constraint (program, tipe, id). */
    public function storeRisiko(Request $request, ProgramPembangunanBupati $program)
    {
        $validated = $request->validate([
            'risiko_tipe' => ['required', Rule::in(array_keys(ProgramBupatiRisikoService::RISIKO_MODELS))],
            'risiko_id' => ['required', 'integer'],
        ]);

        $modelClass = ProgramBupatiRisikoService::RISIKO_MODELS[$validated['risiko_tipe']];
        $risiko = $modelClass::find($validated['risiko_id']);
        if (! $risiko) {
            abort(422, 'Risiko yang dipilih tidak ditemukan.');
        }

        // PIC OPD mengusulkan, tidak menerapkan langsung.
        if (! $this->bolehMengelolaKaitan()) {
            $this->pastikanRisikoMilikSendiri($request, $risiko);

            return $this->catatUsulan($request, $program, $validated['risiko_tipe'], (int) $validated['risiko_id'], 'tambah');
        }

        $this->program->kaitkan($program->id, $validated['risiko_tipe'], (int) $validated['risiko_id']);

        return back()->with('success', 'Kaitan risiko berhasil ditambahkan.');
    }

    /** Lepas satu kaitan risiko dari program — SOFT DELETE, bisa dipulihkan lewat /trash. */
    public function destroyRisiko(Request $request, ProgramBupatiRisiko $pivot)
    {
        // Sebelumnya endpoint ini TIDAK memeriksa apa pun: siapa saja yang
        // login, termasuk 49 akun PIC OPD, bisa melepas kaitan risiko mana
        // pun dari program Bupati mana pun. Menyembunyikan tombolnya saja
        // tidak cukup — alamatnya tetap bisa dipanggil langsung.
        if (! $this->bolehMengelolaKaitan()) {
            $risiko = $pivot->risiko();
            if (! $risiko) {
                abort(422, 'Baris risiko yang dikaitkan tidak ditemukan.');
            }
            $this->pastikanRisikoMilikSendiri($request, $risiko);

            return $this->catatUsulan(
                $request,
                $pivot->program,
                $pivot->risiko_tipe,
                (int) $pivot->risiko_id,
                'lepas',
            );
        }

        $pivot->delete();

        return back()->with('success', 'Kaitan risiko berhasil dihapus.');
    }

    /**
     * PIC hanya boleh mengusulkan atas risiko dari REGISTER MILIKNYA SENDIRI.
     *
     * Kepemilikan dibaca dari kolom user_id, definisi yang sama persis dipakai
     * halaman register risiko saat menyaring daftar untuk PIC (lihat
     * IrsPdController::index) dan RiskOwnershipPolicy. Sengaja bukan
     * pencocokan teks nama OPD: kolom "UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN"
     * berisi teks bebas yang ejaannya bisa berbeda-beda, jadi memakainya
     * sebagai dasar izin berarti izin ikut berubah kalau ada yang mengoreksi
     * ketikan.
     */
    private function pastikanRisikoMilikSendiri(Request $request, Model $risiko): void
    {
        if ($risiko->user_id !== $request->user()->id) {
            abort(403, 'Anda hanya dapat mengusulkan risiko dari register milik OPD Anda sendiri.');
        }
    }

    /** Catat usulan PIC (lihat ProgramBupatiRisikoService::ajukanUsulan) dan beri pesan yang sesuai. */
    private function catatUsulan(Request $request, ProgramPembangunanBupati $program, string $tipe, int $risikoId, string $aksi)
    {
        if (! $this->program->ajukanUsulan($program->id, $tipe, $risikoId, $aksi, $request->user()->id)) {
            return back()->with('success', 'Usulan ini sudah terkirim dan masih menunggu persetujuan Admin.');
        }

        return back()->with(
            'success',
            $aksi === 'tambah'
                ? 'Usulan penambahan kaitan risiko terkirim — menunggu persetujuan Admin.'
                : 'Usulan pelepasan kaitan risiko terkirim — menunggu persetujuan Admin.',
        );
    }

    /** Setujui usulan PIC lalu terapkan perubahannya. Admin & Super Admin saja. */
    public function setujuiUsulan(Request $request, ProgramBupatiRisikoUsulan $usulan)
    {
        $this->pastikanBolehMeninjau($usulan);

        $this->program->setujuiUsulan($usulan, $request->user()->id);

        return back()->with('success', 'Usulan disetujui dan sudah diterapkan.');
    }

    /** Tolak usulan PIC. Admin & Super Admin saja. */
    public function tolakUsulan(Request $request, ProgramBupatiRisikoUsulan $usulan)
    {
        $this->pastikanBolehMeninjau($usulan);

        $data = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->program->tolakUsulan($usulan, $request->user()->id, $data['rejection_reason'] ?? null);

        return back()->with('success', 'Usulan ditolak.');
    }

    private function pastikanBolehMeninjau(ProgramBupatiRisikoUsulan $usulan): void
    {
        if (! $this->bolehMengelolaKaitan()) {
            abort(403, 'Hanya Admin atau Super Admin yang dapat memutuskan usulan kaitan risiko.');
        }

        if ($usulan->status !== 'pending') {
            abort(422, 'Usulan ini sudah pernah diputuskan.');
        }
    }
}

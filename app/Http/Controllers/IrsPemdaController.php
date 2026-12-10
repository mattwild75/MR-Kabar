<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AppendsProgramBupatiTag;
use App\Http\Controllers\Concerns\GeneratesKodeRisiko;
use App\Http\Controllers\Concerns\HasOpdFillStatus;
use App\Http\Controllers\Concerns\MemeriksaTabelTersedia;
use App\Http\Controllers\Concerns\MenyaringPeriodePenilaian;
use App\Models\IrsPemda;
use App\Models\KrsPemda;
use App\Models\Opd;
use App\Models\PengaturanPemda;
use App\Services\KrsIrsSyncService;
use App\Services\RiskReferenceDataService;
use App\Support\BatasKarakterRisiko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class IrsPemdaController extends Controller
{
    use AppendsProgramBupatiTag;
    use GeneratesKodeRisiko;
    use HasOpdFillStatus;
    use MemeriksaTabelTersedia;
    use MenyaringPeriodePenilaian;

    public function __construct(private readonly RiskReferenceDataService $riskRef) {}

    // "NOMOR URUT RISIKO" sengaja tidak ada di FIELDS — nilainya selalu
    // dihitung ulang otomatis oleh withNomorUrut() setiap render (meniru
    // FillAllNumbers pada VBA), bukan diinput manual lewat form.
    // "TINGKAT RISIKO" juga tidak ada di FIELDS — nilainya TETAP untuk
    // seluruh halaman ini ("Risiko Strategis Pemda"), diisi otomatis di
    // store()/update(), bukan pilihan yang diketik/dipilih user. Cuma ada
    // 3 kemungkinan Tingkat Risiko di seluruh aplikasi (Risiko Strategis
    // Pemda/OPD, Risiko Operasional OPD) dan masing-masing sudah pasti
    // sesuai levelnya sendiri — lihat TINGKAT_RISIKO_VALUE.
    private const FIELDS = [
        'SASARAN RPJMD',
        'URAIAN RISIKO',
        'TAHUN DINILAI RISIKO',
        'JENIS RISIKO',
        'ENTITAS PD YANG MENILAI',
        'PEMILIK RISIKO',
        'URAIAN PENYEBAB RISIKO',
        'SUMBER SEBAB RISIKO',
        'C / UC',
        'URAIAN DAMPAK RISIKO',
        'PIHAK YANG TERKENA DAMPAK RISIKO',
        'URAIAN PENGENDALIAN YANG SUDAH ADA',
        'KATEGORI EXISTING CONTROL',
        'CELAH PENGENDALIAN',
        'RENCANA TINDAK PENGENDALIAN',
        'UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN',
        'PENANGGUNG JAWAB PENGENDALIAN',
        'TRIWULAN',
        'TAHUN TARGET PENYELESAIAN',
    ];

    /**
     * Nilai tetap TINGKAT RISIKO untuk halaman ini — I_b_IRS_Pemda selalu
     * "Risiko Strategis Pemda", tidak pernah nilai lain.
     */
    public const TINGKAT_RISIKO_VALUE = 'Risiko Strategis Pemda';

    /**
     * Pengganti "TARGET WAKTU PENYELESAIAN" (dulu teks bebas seperti
     * "Desember 2026"/"Triwulan III 2026" — tidak konsisten dan sempat
     * salah bertipe integer di tbl_krs_irs_pemda sehingga nilainya selalu
     * hilang saat disalin ke tabel derived). TRIWULAN sekarang dropdown
     * tetap (disimpan sebagai angka romawi "I".."IV", keterangan bulan
     * hanya label tampilan — lihat TRIWULAN_LABELS), TAHUN TARGET
     * PENYELESAIAN diisi bebas sebagai angka.
     */
    public const TRIWULAN_OPTIONS = ['I', 'II', 'III', 'IV'];

    public const TRIWULAN_LABELS = [
        'I' => 'Triwulan I (Januari/Februari/Maret)',
        'II' => 'Triwulan II (April/Mei/Juni)',
        'III' => 'Triwulan III (Juli/Agustus/September)',
        'IV' => 'Triwulan IV (Oktober/November/Desember)',
    ];

    /**
     * Hitung semua skala turunan (Residual/Prioritas, Inheren, Target,
     * Aktual) + invariant antar-skor — logika lengkap dipusatkan di
     * RiskReferenceDataService::hitungSemuaSkala() (sebelumnya duplikat
     * byte-identical 3x di IrsPemda/IrsPd/IroPdController).
     */
    private function withCalculatedScales(array $data): array
    {
        return $this->riskRef->hitungSemuaSkala($data);
    }

    /**
     * Menghitung ulang "Nomor Urut Risiko" — komponen terakhir Kode Risiko
     * [PREFIX].[TAHUN].[JENIS].[ENTITAS].[NOMOR_URUT]. AWALNYA meniru
     * FillAllNumbers pada VBA (reset per kelompok Sasaran RPJMD), TAPI itu
     * menyebabkan Kode Risiko bisa DUPLIKAT antar-Sasaran berbeda yg
     * kebetulan sama Tahun+Jenis+Entitas-nya (ditemukan saat membangun
     * Form 4/5 Cetak yg menampilkan lintas-Sasaran sekaligus). Sekarang
     * di-reset per kombinasi (Tahun, Jenis, Entitas Penilai) — lihat
     * GeneratesKodeRisiko::nomorUrutFor(), dipakai bersama Form Cetak
     * 3/4/5 supaya kode risiko konsisten di semua tempat. Dihitung ulang
     * setiap kali data ditampilkan (bukan disimpan statis di DB) supaya
     * selalu konsisten walau ada baris yang ditambah/diedit/dihapus — beda
     * dari Excel yang butuh event listener manual per perubahan sel, di
     * sini cukup satu passthrough sebelum
     * render.
     */
    private function withNomorUrut($rows)
    {
        $nomorUrutMap = $this->nomorUrutFor($rows);

        foreach ($rows as $row) {
            $row->{'NOMOR URUT RISIKO'} = $nomorUrutMap[$row->id] ?? null;
        }

        return $rows;
    }

    public function index(Request $request)
    {
        $isAdmin = auth()->user()?->canViewAllOpd() ?? false;
        // Daftar disekat Tahun Penilaian. Sebelumnya seluruh tahun tampil
        // berdampingan padahal kepala halaman menulis satu tahun saja, dan itu
        // menyesatkan siapa pun yang mengira daftarnya sudah tersaring.
        $tahun = $this->tahunTerpilih($request);

        // Baris hanya ditampilkan ke pemiliknya sendiri, kecuali admin/
        // super-admin yang melihat semua — konsisten dengan pembatasan
        // edit/hapus di RiskOwnershipPolicy (baris tanpa user_id juga
        // hanya terlihat oleh admin).
        $query = IrsPemda::orderBy('id');
        if (! $isAdmin) {
            $query->where('user_id', auth()->id());
        }
        $this->saringTahun($query, $tahun, 'TAHUN DINILAI RISIKO');
        // Perangkat daerah sebuah baris diambil dari AKUN pemiliknya, bukan
        // dari kolom teks di dalam barisnya. Kolom seperti "ENTITAS PD YANG
        // MENILAI" diisi bebas dan ejaannya berbeda-beda antar pengisi,
        // sehingga tidak bisa dipercaya sebagai dasar penyaringan.
        $opdId = $this->opdTerpilih($request);
        $this->saringOpdPemilik($query, $opdId);
        $rows = $this->withNomorUrut($query->get());

        // Penanda "(P{nomor})" utk risiko yg dikaitkan ke salah satu 100
        // Program Pembangunan Bupati — lihat AppendsProgramBupatiTag,
        // murni penanda internal tanpa penjelasan apapun di frontend.
        $programBupatiMap = $this->programBupatiNomorMap('irs_pemda');
        foreach ($rows as $row) {
            $row->{'URAIAN RISIKO'} = $this->withProgramBupatiTag($row->{'URAIAN RISIKO'}, $row->id, $programBupatiMap);
        }

        // Daftar Sasaran RPJMD yang sudah ada di tbl_krs_pemda,
        // dipakai sebagai pilihan combobox supaya Sasaran yang dirujuk IRS
        // konsisten dengan data KRS_Pemda (bukan diketik ulang bebas).
        $sasaranOptions = KrsPemda::query()
            ->pluck('SASARAN RPJMD')
            ->map(fn ($v) => trim((string) $v))
            ->filter(fn ($v) => $v !== '' && $v !== '-' && $v !== 'Tidak Ada Data')
            ->map(function ($v) {
                $pos = strrpos($v, ':');

                return $pos !== false ? trim(substr($v, $pos + 1)) : $v;
            })
            ->unique()
            ->values();

        $fieldOptions = [];
        foreach (self::FIELDS as $field) {
            $fieldOptions[$field] = $rows
                ->pluck($field)
                ->map(fn ($v) => trim((string) $v))
                ->filter(fn ($v) => $v !== '')
                ->unique()
                ->values()
                ->all();
        }
        $fieldOptions['SASARAN RPJMD'] = $sasaranOptions->all();

        return Inertia::render('irs/Index', [
            'rows' => $rows,
            'fieldOptions' => $fieldOptions,
            'opdOptions' => Opd::orderBy('nama')->pluck('nama'),
            'opdList' => $isAdmin ? Opd::orderBy('nama')->get(['id', 'nama']) : [],
            'opdFillStatus' => $isAdmin ? $this->opdFillStatusByColumn(IrsPemda::class, 'ENTITAS PD YANG MENILAI') : [],
            'jenisRisikoOptions' => $this->riskRef->jenisRisikoOptions(),
            'entitasPenilaiOptions' => $this->riskRef->entitasPenilaiOptions(),
            'riskReference' => $this->riskRef->referenceDialogPayload(),
            'triwulanOptions' => self::TRIWULAN_OPTIONS,
            'triwulanLabels' => self::TRIWULAN_LABELS,
            'sasaranRpjmdKodes' => $this->sasaranRpjmdKodes(),
            'currentUserId' => auth()->id(),
            'isAdmin' => $isAdmin,
            'currentUserOpdNama' => $isAdmin ? null : auth()->user()?->opd?->nama,
            'tahunAktif' => PengaturanPemda::current()->tahun_penilaian,
            'tahun' => $tahun,
            'opdId' => $opdId,
            'opdSaringanOptions' => $this->opdOptions($request),
            'tahunOptions' => $this->tahunOptions(IrsPemda::class, 'TAHUN DINILAI RISIKO'),
            'batasKarakter' => BatasKarakterRisiko::KOLOM,
        ]);
    }

    /**
     * Peta deskripsi bersih (tanpa label) Sasaran RPJMD -> kode asli-nya
     * (mis. "1.1.1"), diambil dari tbl_krs_irs_pemda yang sudah diregenerasi
     * KrsIrsSyncService dengan SASARAN_RPJMD berlabel kode lengkap. Dipakai
     * FRONTEND SAJA untuk menampilkan "Kode: 1.1.1" read-only di atas form
     * Sasaran RPJMD — value yang tersimpan di tbl_irs_pemda tetap teks
     * bersih tanpa kode, tidak diubah oleh mapping ini.
     */
    private function sasaranRpjmdKodes(): array
    {
        if (! $this->tabelTersedia('tbl_krs_irs_pemda')) {
            return [];
        }

        $kodes = [];
        foreach (DB::table('tbl_krs_irs_pemda')->distinct()->pluck('SASARAN_RPJMD') as $labeled) {
            $labeled = (string) $labeled;
            if (preg_match('/^Sasaran\s+([\d.]+)\s*:\s*(.*)$/s', $labeled, $matches)) {
                $kodes[trim($matches[2])] = $matches[1];
            }
        }

        return $kodes;
    }

    private function validated(Request $request): array
    {
        $rules = [];
        $attributes = [];
        foreach (self::FIELDS as $field) {
            $rules[$field] = ['nullable', 'string'];
            $attributes[$field] = $field;
        }
        $rules['URAIAN RISIKO'] = ['required', 'string'];
        // SKALA DAMPAK/KEMUNGKINAN (Residual) & Inheren SAMA-SAMA nullable
        // di sini — form "Apakah sudah ada Existing Control?" -> "Tidak"
        // hanya mengisi Inheren, bukan Residual. Kewajiban "minimal satu
        // pasang wajib terisi" ditegakkan di
        // RiskReferenceDataService::hitungSemuaSkala() (Skenario A/B).
        $rules['SKALA DAMPAK'] = ['nullable', 'integer', 'min:1', 'max:5'];
        $rules['SKALA KEMUNGKINAN'] = ['nullable', 'integer', 'min:1', 'max:5'];
        $rules['SKALA DAMPAK INHEREN'] = ['nullable', 'integer', 'min:1', 'max:5'];
        $rules['SKALA KEMUNGKINAN INHEREN'] = ['nullable', 'integer', 'min:1', 'max:5'];
        // Skor Target (proyeksi RTP) & Aktual (hasil monitoring) — semua
        // opsional; kategori tersimpan format CategorizedTextarea
        // "KODE (uraian)" jadi divalidasi sbg string bebas, kode-nya
        // diekstrak & dihitung di hitungSemuaSkala().
        $rules['KATEGORI PROYEKSI RTP'] = BatasKarakterRisiko::aturan('KATEGORI PROYEKSI RTP');
        $rules['SKALA DAMPAK TARGET'] = ['nullable', 'integer', 'min:1', 'max:5'];
        $rules['SKALA KEMUNGKINAN TARGET'] = ['nullable', 'integer', 'min:1', 'max:5'];
        $rules['KATEGORI EXISTING CONTROL AKTUAL'] = BatasKarakterRisiko::aturan('KATEGORI EXISTING CONTROL AKTUAL');
        $rules['SKALA DAMPAK AKTUAL'] = ['nullable', 'integer', 'min:1', 'max:5'];
        $rules['SKALA KEMUNGKINAN AKTUAL'] = ['nullable', 'integer', 'min:1', 'max:5'];
        // Tersimpan bare "C"/"UC" (CategorizedTextarea dgn hideUraian, tanpa
        // uraian tambahan) — sebelumnya cuma dibatasi UI, backend menerima
        // string bebas apa pun. Ditemukan lewat audit kepatuhan Perdep
        // 2026-07-26: field ini WAJIB salah satu dari 2 nilai baku
        // (Controllable/Uncontrollable), bukan teks bebas.
        $rules['C / UC'] = ['nullable', Rule::in(['C', 'UC'])];
        $rules['TRIWULAN'] = ['nullable', Rule::in(self::TRIWULAN_OPTIONS)];
        $rules['TAHUN TARGET PENYELESAIAN'] = ['nullable', 'integer', 'digits:4'];
        // PIC BEBAS memilih tahun baris ini — lihat IrsPdController::validated().
        $rules['TAHUN DINILAI RISIKO'] = ['nullable', 'digits:4', 'integer', 'min:2000', 'max:2100'];

        return $request->validate($rules, [], $attributes);
    }

    public function store(Request $request, KrsIrsSyncService $sync)
    {
        $data = $this->withCalculatedScales($this->validated($request));
        $data['TINGKAT RISIKO'] = self::TINGKAT_RISIKO_VALUE;
        // Fallback ke Tahun Aktif Pemda HANYA kalau PIC tidak mengisi
        // sendiri — lihat IrsPdController::store() untuk alasannya.
        if (empty($data['TAHUN DINILAI RISIKO'])) {
            $data['TAHUN DINILAI RISIKO'] = PengaturanPemda::current()->tahun_penilaian;
        }
        $data['user_id'] = $request->user()->id;
        $baris = IrsPemda::create($data);
        $sync->sync();

        return redirect()->route('irs_pemda.index')->with('success', 'Data berhasil ditambahkan.')
            ->with('createdRiskId', $baris->id);
    }

    public function update(Request $request, IrsPemda $irs_pemda, KrsIrsSyncService $sync)
    {
        $this->authorize('update', $irs_pemda);

        $data = $this->withCalculatedScales($this->validated($request));
        $data['TINGKAT RISIKO'] = self::TINGKAT_RISIKO_VALUE;
        $irs_pemda->update($data);
        $sync->sync();

        return redirect()->route('irs_pemda.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(IrsPemda $irs_pemda, KrsIrsSyncService $sync)
    {
        $this->authorize('delete', $irs_pemda);

        $irs_pemda->delete();
        $sync->sync();

        return redirect()->route('irs_pemda.index')->with('success', 'Data berhasil dihapus.');
    }
}

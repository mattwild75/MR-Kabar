<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AppendsProgramBupatiTag;
use App\Http\Controllers\Concerns\GeneratesKodeRisiko;
use App\Http\Controllers\Concerns\HasOpdFillStatus;
use App\Http\Controllers\Concerns\MemeriksaTabelTersedia;
use App\Http\Controllers\Concerns\MenyaringPeriodePenilaian;
use App\Models\IroPd;
use App\Models\KroPd;
use App\Models\Opd;
use App\Models\PengaturanPemda;
use App\Services\KroIroPdSyncService;
use App\Services\RiskReferenceDataService;
use App\Support\BatasKarakterRisiko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class IroPdController extends Controller
{
    use AppendsProgramBupatiTag;
    use GeneratesKodeRisiko;
    use HasOpdFillStatus;
    use MemeriksaTabelTersedia;
    use MenyaringPeriodePenilaian;

    public function __construct(private readonly RiskReferenceDataService $riskRef) {}

    // "NOMOR URUT RISIKO" sengaja tidak ada di FIELDS — nilainya selalu
    // dihitung ulang otomatis oleh withNomorUrut() setiap render, sama
    // seperti IrsPdController. "TINGKAT RISIKO" juga tidak ada di FIELDS
    // — nilainya TETAP "Risiko Operasional OPD" untuk seluruh halaman
    // ini, diisi otomatis di store()/update() — lihat TINGKAT_RISIKO_VALUE.
    private const FIELDS = [
        'KEGIATAN PD',
        'URAIAN RISIKO',
        'TAHUN DINILAI RISIKO',
        'JENIS RISIKO',
        'ENTITAS PD YANG MENILAI',
        'TAHAP',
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
     * Nilai tetap TINGKAT RISIKO untuk halaman ini — III_b_IRO_PD selalu
     * "Risiko Operasional OPD", tidak pernah nilai lain.
     */
    public const TINGKAT_RISIKO_VALUE = 'Risiko Operasional OPD';

    /**
     * Sama seperti IrsPemdaController::TRIWULAN_OPTIONS — pengganti
     * "TARGET WAKTU PENYELESAIAN" yang dulu teks bebas.
     */
    public const TRIWULAN_OPTIONS = ['I', 'II', 'III', 'IV'];

    public const TRIWULAN_LABELS = [
        'I' => 'Triwulan I (Januari/Februari/Maret)',
        'II' => 'Triwulan II (April/Mei/Juni)',
        'III' => 'Triwulan III (Juli/Agustus/September)',
        'IV' => 'Triwulan IV (Oktober/November/Desember)',
    ];

    /**
     * Tahapan pelaksanaan Kegiatan tempat risiko bisa muncul — awalnya
     * hanya 5 tahap dari VBA asli sheet III_b_IRO_PD (istilah generik ala
     * proyek: Perencanaan, Pengadaan, Pelaksanaan, Monitoring, Pelaporan),
     * DIPERLUAS jadi 8 tahap mengikuti siklus pengelolaan keuangan daerah
     * yg lebih baku (PP 12/2019 & Permendagri 77/2020: Perencanaan ->
     * Penganggaran -> Pelaksanaan -> Penatausahaan -> Pertanggungjawaban/
     * Pelaporan), + Pengawasan (pemeriksaan/audit APIP, Line of Defense
     * ke-3) sbg tahap terpisah dari Pemantauan dan Evaluasi (self-
     * monitoring internal OPD) — bukan istilah baku eksplisit dari Perdep
     * PPKD No.4/2019 (Perdep tidak menetapkan daftar tertutup Tahap
     * Kegiatan), tapi selaras dgn semangatnya (identifikasi risiko per-
     * tahapan pelaksanaan Kegiatan Renja OPD).
     */
    public const TAHAP_OPTIONS = [
        'Perencanaan',
        'Penganggaran',
        'Pengadaan',
        'Pelaksanaan',
        'Penatausahaan',
        'Pemantauan dan Evaluasi',
        'Pengawasan',
        'Pertanggungjawaban / Pelaporan',
    ];

    /**
     * Hitung semua skala turunan (Residual/Prioritas, Inheren, Target,
     * Aktual) + invariant antar-skor — logika lengkap dipusatkan di
     * RiskReferenceDataService::hitungSemuaSkala(), sama dgn
     * IrsPemdaController/IrsPdController.
     */
    private function withCalculatedScales(array $data): array
    {
        return $this->riskRef->hitungSemuaSkala($data);
    }

    /**
     * Menghitung ulang "Nomor Urut Risiko" per kelompok Kegiatan PD — sama
     * seperti IrsPdController::withNomorUrut() tapi dikelompokkan per
     * Kegiatan (bukan Sasaran), karena basis risiko operasional (sesuai
     * Perdep PPKD No.4/2019) adalah Kegiatan pada Renja OPD.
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
        // edit/hapus di RiskOwnershipPolicy.
        $query = IroPd::orderBy('id');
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
        $programBupatiMap = $this->programBupatiNomorMap('iro_pd');
        foreach ($rows as $row) {
            $row->{'URAIAN RISIKO'} = $this->withProgramBupatiTag($row->{'URAIAN RISIKO'}, $row->id, $programBupatiMap);
        }

        // Daftar Kegiatan PD yang sudah ada di tbl_kro_pd, dipakai sebagai
        // pilihan combobox supaya Kegiatan yang dirujuk IRO_PD konsisten
        // dengan data KRO_PD (bukan diketik ulang bebas). Ikut dibatasi ke
        // milik sendiri supaya PIC tidak bisa merujuk Kegiatan milik OPD
        // lain.
        $kegiatanQuery = KroPd::query();
        if (! $isAdmin) {
            $kegiatanQuery->where('user_id', auth()->id());
        }
        $kegiatanOptions = $kegiatanQuery
            ->pluck('KEGIATAN PD')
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
        $fieldOptions['KEGIATAN PD'] = $kegiatanOptions->all();
        $fieldOptions['TAHAP'] = self::TAHAP_OPTIONS;

        return Inertia::render('iro_pd/Index', [
            'rows' => $rows,
            'fieldOptions' => $fieldOptions,
            'opdOptions' => Opd::orderBy('nama')->pluck('nama'),
            'opdList' => $isAdmin ? Opd::orderBy('nama')->get(['id', 'nama']) : [],
            'opdFillStatus' => $isAdmin ? $this->opdFillStatusByColumn(IroPd::class, 'ENTITAS PD YANG MENILAI') : [],
            'jenisRisikoOptions' => $this->riskRef->jenisRisikoOptions(),
            'entitasPenilaiOptions' => $this->riskRef->entitasPenilaiOptions(),
            'riskReference' => $this->riskRef->referenceDialogPayload(),
            'tahapOptions' => self::TAHAP_OPTIONS,
            'triwulanOptions' => self::TRIWULAN_OPTIONS,
            'triwulanLabels' => self::TRIWULAN_LABELS,
            'kegiatanKodes' => $this->kegiatanKodes(),
            'currentUserId' => auth()->id(),
            'currentUserOpdNama' => $isAdmin ? null : auth()->user()?->opd?->nama,
            'isAdmin' => $isAdmin,
            'tahunAktif' => PengaturanPemda::current()->tahun_penilaian,
            'tahun' => $tahun,
            'opdId' => $opdId,
            'opdSaringanOptions' => $this->opdOptions($request),
            'tahunOptions' => $this->tahunOptions(IroPd::class, 'TAHUN DINILAI RISIKO'),
            'batasKarakter' => BatasKarakterRisiko::KOLOM,
        ]);
    }

    /**
     * Sama seperti IrsPdController::sasaranRenstraKodes() — peta deskripsi
     * bersih Kegiatan PD -> kode asli-nya (mis. "1.1.1.1.1.1.1"), dari
     * tbl_kro_iro_pd. Dipakai FRONTEND SAJA untuk label "Kode: ..." di
     * form, tidak mengubah value yang tersimpan di tbl_iro_pd.
     */
    private function kegiatanKodes(): array
    {
        if (! $this->tabelTersedia('tbl_kro_iro_pd')) {
            return [];
        }

        $kodes = [];
        foreach (DB::table('tbl_kro_iro_pd')->distinct()->pluck('KEGIATAN_PD') as $labeled) {
            $labeled = (string) $labeled;
            if (preg_match('/^Kegiatan\s+([\d.]+)\s*:\s*(.*)$/s', $labeled, $matches)) {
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
        // Lihat komentar IrsPemdaController::validated() — Residual &
        // Inheren sama-sama nullable, minimal satu pasang ditegakkan di
        // RiskReferenceDataService::hitungSemuaSkala().
        $rules['SKALA DAMPAK'] = ['nullable', 'integer', 'min:1', 'max:5'];
        $rules['SKALA KEMUNGKINAN'] = ['nullable', 'integer', 'min:1', 'max:5'];
        $rules['SKALA DAMPAK INHEREN'] = ['nullable', 'integer', 'min:1', 'max:5'];
        $rules['SKALA KEMUNGKINAN INHEREN'] = ['nullable', 'integer', 'min:1', 'max:5'];
        // Skor Target & Aktual — sama pola dgn IrsPemdaController::validated().
        $rules['KATEGORI PROYEKSI RTP'] = BatasKarakterRisiko::aturan('KATEGORI PROYEKSI RTP');
        $rules['SKALA DAMPAK TARGET'] = ['nullable', 'integer', 'min:1', 'max:5'];
        $rules['SKALA KEMUNGKINAN TARGET'] = ['nullable', 'integer', 'min:1', 'max:5'];
        $rules['KATEGORI EXISTING CONTROL AKTUAL'] = BatasKarakterRisiko::aturan('KATEGORI EXISTING CONTROL AKTUAL');
        $rules['SKALA DAMPAK AKTUAL'] = ['nullable', 'integer', 'min:1', 'max:5'];
        $rules['SKALA KEMUNGKINAN AKTUAL'] = ['nullable', 'integer', 'min:1', 'max:5'];
        // Tersimpan bare "C"/"UC" (CategorizedTextarea dgn hideUraian) —
        // ditemukan lewat audit kepatuhan Perdep 2026-07-26: field ini
        // WAJIB salah satu dari 2 nilai baku, bukan teks bebas.
        $rules['C / UC'] = ['nullable', Rule::in(['C', 'UC'])];
        $rules['TRIWULAN'] = ['nullable', Rule::in(self::TRIWULAN_OPTIONS)];
        $rules['TAHUN TARGET PENYELESAIAN'] = ['nullable', 'integer', 'digits:4'];
        // PIC BEBAS memilih tahun baris ini — lihat IrsPdController::validated().
        $rules['TAHUN DINILAI RISIKO'] = ['nullable', 'digits:4', 'integer', 'min:2000', 'max:2100'];

        return $request->validate($rules, [], $attributes);
    }

    public function store(Request $request, KroIroPdSyncService $sync)
    {
        $data = $this->withCalculatedScales($this->validated($request));
        $data['TINGKAT RISIKO'] = self::TINGKAT_RISIKO_VALUE;
        // Fallback ke Tahun Aktif Pemda HANYA kalau PIC tidak mengisi
        // sendiri — lihat IrsPdController::store() untuk alasannya.
        if (empty($data['TAHUN DINILAI RISIKO'])) {
            $data['TAHUN DINILAI RISIKO'] = PengaturanPemda::current()->tahun_penilaian;
        }
        $data['user_id'] = $request->user()->id;
        $baris = IroPd::create($data);
        $sync->sync();

        return redirect()->route('iro_pd.index')->with('success', 'Data berhasil ditambahkan.')
            ->with('createdRiskId', $baris->id);
    }

    public function update(Request $request, IroPd $iro_pd, KroIroPdSyncService $sync)
    {
        $this->authorize('update', $iro_pd);

        $data = $this->withCalculatedScales($this->validated($request));
        $data['TINGKAT RISIKO'] = self::TINGKAT_RISIKO_VALUE;
        $iro_pd->update($data);
        $sync->sync();

        return redirect()->route('iro_pd.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(IroPd $iro_pd, KroIroPdSyncService $sync)
    {
        $this->authorize('delete', $iro_pd);

        $iro_pd->delete();
        $sync->sync();

        return redirect()->route('iro_pd.index')->with('success', 'Data berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AppendsProgramBupatiTag;
use App\Http\Controllers\Concerns\GeneratesKodeRisiko;
use App\Http\Controllers\Concerns\HasOpdFillStatus;
use App\Http\Controllers\Concerns\MenyaringPeriodePenilaian;
use App\Models\IroPd;
use App\Models\IrsPd;
use App\Models\IrsPemda;
use App\Models\Opd;
use App\Models\RiskLevel;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;

/**
 * Halaman gabungan READ-ONLY (Form Input > Risiko > Data Risiko (IRS dan
 * IRO)) — menampilkan ketiga tabel Identifikasi Risiko (I_b_IRS_Pemda,
 * II_b_IRS_PD, III_b_IRO_PD) SEKALIGUS dalam satu halaman dgn pencarian
 * per-tabel, TANPA form tambah/edit/hapus (murni cara cepat melihat &
 * menemukan baris lintas ketiga tingkat, lalu klik "Lihat Data" utk pindah
 * ke halaman Form Input aslinya dan mengedit di sana). Admin/Super Admin
 * melihat SEMUA OPD, PIC biasa hanya baris miliknya sendiri (opd_id akun
 * login) — sama pola scoping dgn CetakHasilAnalisisController::
 * scopedOpdId()/buildAnalisisRisiko(), BUKAN pola $isAdmin+where('user_id')
 * polos di IrsPemdaController/IrsPdController/IroPdController, krn di sini
 * scoping-nya per-OPD (opd_id), bukan per-baris-user pembuat.
 */
class DataRisikoGabunganController extends Controller
{
    use AppendsProgramBupatiTag;
    use GeneratesKodeRisiko;
    use HasOpdFillStatus;
    use MenyaringPeriodePenilaian;

    /** Field `risiko_tipe` (program_bupati_risiko) per model — dipakai buildSection() utk penanda "(P{nomor})". */
    private const RISIKO_TIPE_BY_MODEL = [
        IrsPemda::class => 'irs_pemda',
        IrsPd::class => 'irs_pd',
        IroPd::class => 'iro_pd',
    ];

    /**
     * Kolom yg dibutuhkan tabel gabungan ini (kolom "Aksi" cukup butuh
     * `id` utk redirect ?highlight_id=) — dibatasi spy transfer data lebih
     * ringan drpd select() semua kolom spt Index() masing2 controller asli
     * (yg butuh semua kolom krn ada form edit inline, tidak relevan di sini).
     */
    private const KOLOM_UMUM = [
        'id', 'user_id', 'URAIAN RISIKO', 'TAHUN DINILAI RISIKO', 'JENIS RISIKO',
        'ENTITAS PD YANG MENILAI', 'PEMILIK RISIKO', 'SKALA RISIKO', 'SKALA PRIORITAS',
        'RENCANA TINDAK PENGENDALIAN', 'PENANGGUNG JAWAB PENGENDALIAN',
        'UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN',
    ];

    /**
     * PIC biasa (role 'user') hanya melihat baris milik OPD-nya sendiri
     * (opd_id akun login) — Admin/Super Admin null (tidak dibatasi), sama
     * persis CetakHasilAnalisisController::scopedOpdId().
     */
    private function scopedOpdId(): ?int
    {
        $user = auth()->user();
        if (! $user || $user->canViewAllOpd()) {
            return null;
        }

        return $user->opd_id;
    }

    /**
     * Ambil & proyeksikan satu tabel (IrsPemda/IrsPd/IroPd) ke array baris
     * seragam siap-tampil, termasuk "No" (nomor urut, dihitung dari SELURUH
     * data dulu sebelum discope $opdId — sama alasan dgn
     * CetakHasilAnalisisController::buildAnalisisRisiko(), supaya nomor
     * urut yg tampil ke PIC tetap konsisten dgn Form Input aslinya, bukan
     * angka lain krn basis penghitungan beda) dan kolom pengelompokan
     * ($groupField: "SASARAN RPJMD"/"SASARAN RENSTRA"/"KEGIATAN PD").
     */
    /**
     * Perangkat daerah yang SEDANG DIPILIH lewat penyaring di halaman —
     * berbeda dari scopedOpdId(), yang membatasi apa yang boleh dilihat.
     *
     * Keduanya bekerja berlapis: yang berhak melihat lintas perangkat daerah
     * boleh menyempitkan pandangannya sendiri, sedangkan PIC biasa sudah
     * terkunci pada perangkat daerahnya dan penyaring ini tidak pernah
     * dikirimkan kepadanya.
     */
    private function opdSaringan(Request $request): ?int
    {
        return $this->opdTerpilih($request) ?? $this->scopedOpdId();
    }

    private function buildSection(string $modelClass, string $groupField, ?int $opdId, ?int $tahun): Collection
    {
        $rows = $modelClass::whereHas('user')
            ->select([...self::KOLOM_UMUM, $groupField])
            ->with(['user:id,opd_id', 'user.opd:id,nama'])
            ->orderBy('id')
            ->get()
            ->filter(fn ($r) => trim((string) $r->{'URAIAN RISIKO'}) !== '');

        $nomorUrut = $this->nomorUrutFor($rows);

        // Penanda "(P{nomor})" utk risiko yg dikaitkan ke salah satu 100
        // Program Pembangunan Bupati — lihat AppendsProgramBupatiTag, murni
        // penanda internal tanpa penjelasan apapun di frontend.
        $programBupatiMap = $this->programBupatiNomorMap(self::RISIKO_TIPE_BY_MODEL[$modelClass]);

        // Tahun disaring SESUDAH nomor urut dihitung. Nomor urut sudah
        // dikelompokkan per tahun (lihat nomorUrutFor), jadi nomornya tetap
        // sama dengan yang tampil di laman Form Input aslinya.
        return $rows
            ->filter(fn ($r) => ! $opdId || $r->user?->opd_id === $opdId)
            ->filter(fn ($r) => $tahun === null || (int) trim((string) $r->{'TAHUN DINILAI RISIKO'}) === $tahun)
            ->map(fn ($r) => [
                'id' => $r->id,
                'no' => $nomorUrut[$r->id] ?? null,
                'kelompok' => $r->{$groupField},
                'uraian_risiko' => $this->withProgramBupatiTag($r->{'URAIAN RISIKO'}, $r->id, $programBupatiMap),
                'tahun' => $r->{'TAHUN DINILAI RISIKO'},
                'jenis_risiko' => $r->{'JENIS RISIKO'},
                'entitas_penilai' => $r->{'ENTITAS PD YANG MENILAI'},
                'pemilik_risiko' => $r->{'PEMILIK RISIKO'},
                'skala_risiko' => $r->{'SKALA RISIKO'},
                'skala_prioritas' => $r->{'SKALA PRIORITAS'},
                'rtp' => $r->{'RENCANA TINDAK PENGENDALIAN'},
                'penanggung_jawab_pengendalian' => $r->{'PENANGGUNG JAWAB PENGENDALIAN'},
                'unit_opd_penanggung_jawab' => $r->{'UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN'},
                'opd_nama' => $r->user?->opd?->nama,
            ])
            ->sortBy(fn ($r) => [$r['opd_nama'] ?? '', $r['kelompok'] ?? '', $r['no'] ?? ''])
            ->values();
    }

    public function index(Request $request)
    {
        $isAdmin = auth()->user()?->canViewAllOpd() ?? false;
        $opdDipilih = $this->opdTerpilih($request);
        $opdId = $this->opdSaringan($request);
        // Bawaannya Tahun Aktif, sama dengan ketiga laman Form Input aslinya
        // (keputusan pemilik 11 Des 2026); "semua" menampilkan seluruh tahun.
        $tahun = $this->tahunTerpilih($request);

        return Inertia::render('risiko/DataRisikoGabungan', [
            // Perangkat daerah yang sedang dipilih di penyaring. Daftar
            // pilihannya tidak dikirim ulang di sini — halaman ini sudah
            // menerima `opdList` untuk panel status pengisian, dan mengirim
            // 49 baris yang sama dua kali hanya menambah muatan.
            'opdId' => $opdDipilih,
            // Nama perangkat daerah yang dibawa widget Ranking Eksposur Risiko
            // dari Dasbor lewat `?opd=`.
            //
            // Dikirim sebagai prop, BUKAN dibaca frontend dari
            // window.location: perpindahannya lewat Inertia, dan pada saat
            // komponen ini terpasang alamat peramban kadang masih alamat yang
            // lama, sehingga saringannya diam-diam tidak jalan. Prop selalu
            // tiba bersama halamannya, baik lewat kunjungan Inertia maupun
            // saat alamatnya dibuka langsung.
            'opdTerpilih' => $request->query('opd'),
            'tahun' => $tahun,
            // Gabungan tahun yang ada di ketiga tabel.
            'tahunOptions' => collect([
                ...$this->tahunOptions(IrsPemda::class, 'TAHUN DINILAI RISIKO'),
                ...$this->tahunOptions(IrsPd::class, 'TAHUN DINILAI RISIKO'),
                ...$this->tahunOptions(IroPd::class, 'TAHUN DINILAI RISIKO'),
            ])->unique()->sortDesc()->values()->all(),
            'irsPemda' => $this->buildSection(IrsPemda::class, 'SASARAN RPJMD', $opdId, $tahun),
            'irsPd' => $this->buildSection(IrsPd::class, 'SASARAN RENSTRA', $opdId, $tahun),
            'iroPd' => $this->buildSection(IroPd::class, 'KEGIATAN PD', $opdId, $tahun),
            // Terkunci pada perangkat daerahnya sendiri — DIHITUNG DARI HAK
            // AKSES, bukan dari $opdId, yang kini juga bisa terisi karena
            // admin menyempitkan pandangannya sendiri lewat penyaring.
            'isScopedToOwnOpd' => $this->scopedOpdId() !== null,
            'riskLevels' => RiskLevel::orderBy('urutan')->get(['label', 'skala_min', 'skala_max', 'warna_class']),
            // Panel "Lihat status pengisian seluruh OPD" — sama pola dgn
            // Index() masing2 controller asli (IrsPemdaController dkk),
            // hanya terlihat utk Admin/Super Admin, satu panel per tabel
            // (basisnya kolom "ENTITAS PD YANG MENILAI" tabel ybs, BUKAN
            // opd_id akun PIC yg login — lihat komentar HasOpdFillStatus).
            'opdList' => $isAdmin ? Opd::orderBy('nama')->get(['id', 'nama']) : [],
            'opdFillStatus' => $isAdmin ? [
                'irsPemda' => $this->opdFillStatusByColumn(IrsPemda::class, 'ENTITAS PD YANG MENILAI'),
                'irsPd' => $this->opdFillStatusByColumn(IrsPd::class, 'ENTITAS PD YANG MENILAI'),
                'iroPd' => $this->opdFillStatusByColumn(IroPd::class, 'ENTITAS PD YANG MENILAI'),
            ] : [],
        ]);
    }
}

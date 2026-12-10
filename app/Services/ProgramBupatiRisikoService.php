<?php

namespace App\Services;

use App\Http\Controllers\Concerns\GeneratesKodeRisiko;
use App\Models\IroPd;
use App\Models\IrsPd;
use App\Models\IrsPemda;
use App\Models\KrsPemda;
use App\Models\ProgramBupatiRisiko;
use App\Models\ProgramBupatiRisikoUsulan;
use App\Models\ProgramPembangunanBupati;
use App\Models\User;
use App\Notifications\ProgramBupatiUsulanReviewed;
use App\Notifications\ProgramBupatiUsulanSubmitted;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

/**
 * Aturan "Risiko 100 Program Bupati": perakitan data 100 program beserta
 * risiko terkaitnya (kode risiko, skala, badge program lain), pencarian
 * risiko, pengaitan dan pelepasan, serta alur usulan PIC dan keputusannya.
 * Dipindah apa adanya dari ProgramBupatiRisikoController (temuan audit R-16,
 * 11 Desember 2026); controller tinggal memeriksa izin, memvalidasi, dan
 * merender.
 */
class ProgramBupatiRisikoService
{
    use GeneratesKodeRisiko;

    public function __construct(private readonly RiskReferenceDataService $riskRef) {}

    private const URL_INDEX_BY_TIPE = [
        'irs_pemda' => '/irs_pemda',
        'irs_pd' => '/irs_pd',
        'iro_pd' => '/iro_pd',
    ];

    public const RISIKO_MODELS = [
        'irs_pemda' => IrsPemda::class,
        'irs_pd' => IrsPd::class,
        'iro_pd' => IroPd::class,
    ];

    /**
     * Prefix Kode Risiko [PREFIX].[TAHUN].[JENIS].[ENTITAS].[NOMOR_URUT] per
     * tipe — SAMA PERSIS dgn DashboardController::collectRiskRows() (RSP/
     * RSO/ROO), supaya kode yg tampil di halaman ini identik dgn yg tercetak
     * di Form Cetak & terlihat di Form Input.
     */
    private const PREFIX_KODE_BY_TIPE = [
        'irs_pemda' => 'RSP',
        'irs_pd' => 'RSO',
        'iro_pd' => 'ROO',
    ];

    /**
     * Bentuk data 100 program + risiko terkait siap-tampil (kode risiko,
     * skala, badge "program lain") — SATU sumber kebenaran dipakai bersama
     * index() (halaman interaktif) dan cetak()/pdf() (Form Cetak baru),
     * supaya kedua tampilan selalu identik datanya (bukan 2 implementasi yg
     * bisa saling menyimpang).
     */
    public function dataProgram(): Collection
    {
        $programs = ProgramPembangunanBupati::with('risikoTerkait')->orderBy('nomor')->get();

        // Batch-lookup risiko per tipe (whereIn, BUKAN query 1x per baris
        // di dalam loop) — sama pola dgn LaporanKejadianController::index()
        // utk hindari N+1 atas total ratusan baris pivot.
        $idsByTipe = ['irs_pemda' => [], 'irs_pd' => [], 'iro_pd' => []];
        foreach ($programs as $program) {
            foreach ($program->risikoTerkait as $pivot) {
                $idsByTipe[$pivot->risiko_tipe][] = $pivot->risiko_id;
            }
        }

        // Nomor urut Kode Risiko HARUS dihitung dari SELURUH baris tabel per
        // tipe (lintas-OPD, bukan cuma yg terpetakan ke Program Bupati) —
        // sama pola dgn DashboardController::collectRiskRows() — supaya
        // hasilnya identik dgn nomor urut yg tampil di Form Input/Form
        // Cetak utk risiko yg sama. Kalau nomor urut dihitung ulang HANYA
        // dari subset baris yg terpetakan di sini, angkanya akan salah
        // (reset per grup jadi beda krn banyak baris "tetangga" hilang).
        // Kolom dibatasi ke yg benar2 dipakai nomorUrutFor()/
        // generateKodeRisiko()/output di bawah (bukan SELECT * penuh) —
        // sebelumnya menarik SEMUA kolom dari 3 tabel risiko sekaligus
        // (bisa ribuan baris) hanya utk hitung nomor urut & 5 kolom output,
        // pemborosan memori PHP yg signifikan (temuan audit performa).
        $kolomRisiko = [
            'id', 'TAHUN DINILAI RISIKO', 'JENIS RISIKO', 'ENTITAS PD YANG MENILAI',
            'URAIAN RISIKO', 'UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN', 'SKALA RISIKO',
        ];
        $risikoByTipe = [];
        $nomorUrutByTipe = [];
        foreach (self::RISIKO_MODELS as $tipe => $modelClass) {
            $semuaBarisTipeIni = $modelClass::orderBy('id')->get($kolomRisiko);
            $nomorUrutByTipe[$tipe] = $this->nomorUrutFor($semuaBarisTipeIni);
            $risikoByTipe[$tipe] = $semuaBarisTipeIni
                ->whereIn('id', array_unique($idsByTipe[$tipe]))
                ->keyBy('id');
        }

        // Ambang "Tinggi" dipakai badge visual saja (bukan filter) — ambil
        // dari RiskLevel (di-cache di service) spy konsisten dgn definisi
        // Level Risiko yg bisa diedit Admin (Settings > Keterangan
        // Pendukung), BUKAN hardcode 16.
        $ambangTinggi = $this->riskRef->ambangSeleraRisiko();

        // Peta "risiko (tipe+id) -> daftar {nomor program, pivot_id}" utk
        // SEMUA program yg mengaitkannya, TERMASUK program yg sedang
        // ditampilkan sendiri (bukan cuma "yg lain") — supaya badge "N
        // program yang sama" bisa dipakai utk cycle bolak-balik lewat
        // SEMUA titik kaitan termasuk balik ke dirinya sendiri (mis. Program
        // #1 -> #5 -> #9 -> #1 -> ...), sesuai permintaan user. pivot_id
        // disertakan supaya JS tahu persis baris DOM mana yg harus disorot.
        $programSemuaByRisikoKey = [];
        foreach ($programs as $program) {
            foreach ($program->risikoTerkait as $pivot) {
                $key = "{$pivot->risiko_tipe}#{$pivot->risiko_id}";
                $programSemuaByRisikoKey[$key][] = ['nomor' => $program->nomor, 'pivot_id' => $pivot->id];
            }
        }

        $data = $programs->map(function (ProgramPembangunanBupati $program) use ($risikoByTipe, $nomorUrutByTipe, $programSemuaByRisikoKey) {
            $risikoRows = $program->risikoTerkait
                ->map(function (ProgramBupatiRisiko $pivot) use ($risikoByTipe, $nomorUrutByTipe, $programSemuaByRisikoKey) {
                    $risiko = $risikoByTipe[$pivot->risiko_tipe][$pivot->risiko_id] ?? null;
                    if (! $risiko) {
                        return null; // Risiko sumber sudah dihapus — lewati diam-diam.
                    }

                    $key = "{$pivot->risiko_tipe}#{$pivot->risiko_id}";
                    $programSemua = collect($programSemuaByRisikoKey[$key] ?? [])
                        ->sortBy('nomor')
                        ->values();

                    $nomorUrut = $nomorUrutByTipe[$pivot->risiko_tipe][$risiko->id] ?? null;
                    $kodeRisiko = $this->generateKodeRisiko(
                        self::PREFIX_KODE_BY_TIPE[$pivot->risiko_tipe],
                        $risiko->{'TAHUN DINILAI RISIKO'},
                        $risiko->{'JENIS RISIKO'},
                        $risiko->{'ENTITAS PD YANG MENILAI'},
                        $nomorUrut,
                    );

                    return [
                        'pivot_id' => $pivot->id,
                        'tipe' => $pivot->risiko_tipe,
                        'id' => $pivot->risiko_id,
                        'kode_risiko' => $kodeRisiko,
                        'uraian_risiko' => (string) $risiko->{'URAIAN RISIKO'},
                        // Dikirim supaya kotak pencarian di halaman ini bisa
                        // menemukan program lewat OPD Penanggung Jawab
                        // Pengendalian pada risiko yg dikaitkan, BUKAN cuma
                        // OPD Perangkat Daerah milik program itu sendiri
                        // (dua hal ini bisa beda — program #1 misalnya milik
                        // "BADAN PENGELOLAAN KEUANGAN DAERAH" tapi salah satu
                        // risikonya justru dikendalikan "DINAS KESEHATAN").
                        'opd_penanggung_jawab' => $risiko->{'UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN'} ?? null,
                        'skala_risiko' => $risiko->{'SKALA RISIKO'} !== null ? (int) $risiko->{'SKALA RISIKO'} : null,
                        // `tahun` WAJIB ikut: halaman tujuan menyekat daftarnya
                        // per Tahun Penilaian dan tanpa ini membuka pada Tahun
                        // Aktif, sehingga risiko tahun lain tidak ikut termuat
                        // dan yang terlihat hanya "Tidak ada data".
                        'url' => self::URL_INDEX_BY_TIPE[$pivot->risiko_tipe]
                            ."?highlight_id={$pivot->risiko_id}&tahun="
                            .(trim((string) $risiko->{'TAHUN DINILAI RISIKO'}) ?: 'semua'),
                        'program_semua' => $programSemua,
                    ];
                })
                ->filter()
                ->sortByDesc('skala_risiko')
                ->values();

            return [
                'id' => $program->id,
                'nomor' => $program->nomor,
                'program_pembangunan' => $program->program_pembangunan,
                'branding' => $program->branding,
                'perangkat_daerah' => $program->perangkat_daerah,
                'misi_urutan' => $program->misi_urutan,
                'jumlah_risiko' => $risikoRows->count(),
                'jumlah_risiko_prioritas' => $risikoRows->filter(fn ($r) => app(RiskReferenceDataService::class)->adalahRisikoPrioritas($r['skala_risiko'] ?? null))->count(),
                'risiko' => $risikoRows,
            ];
        });

        return $data;
    }

    /**
     * Usulan yang masih menunggu keputusan. $hanyaMilik false = semua
     * usulan (Admin); selain itu hanya usulan pengguna itu (PIC).
     *
     * @return list<array<string, mixed>>
     */
    public function usulanMenunggu(int|false|null $hanyaMilik): array
    {
        return ProgramBupatiRisikoUsulan::with(['program:id,nomor,program_pembangunan', 'user:id,name'])
            ->where('status', 'pending')
            ->when($hanyaMilik !== false, fn ($q) => $q->where('user_id', $hanyaMilik))
            ->orderBy('created_at')
            ->get()
            ->map(fn (ProgramBupatiRisikoUsulan $u) => [
                'id' => $u->id,
                'aksi' => $u->aksi,
                'program_id' => $u->program_pembangunan_bupati_id,
                'program_nomor' => $u->program?->nomor,
                'program_nama' => $u->program?->program_pembangunan,
                'risiko_tipe' => $u->risiko_tipe,
                'risiko_id' => $u->risiko_id,
                'uraian_risiko' => $u->risiko()?->{'URAIAN RISIKO'},
                'pengusul' => $u->user?->name,
                'diusulkan_pada' => $u->created_at?->toDateTimeString(),
            ])
            ->values()
            ->all();
    }

    /**
     * Cari risiko untuk dikaitkan. $hanyaMilik diisi id pengguna bila hanya
     * boleh register miliknya sendiri.
     *
     * @return list<array<string, mixed>>
     */
    public function cariRisiko(string $query, ?int $hanyaMilik): array
    {
        $results = [];
        foreach (self::RISIKO_MODELS as $tipe => $modelClass) {
            $rows = $modelClass::where(function ($q) use ($query) {
                $q->where('URAIAN RISIKO', 'like', "%{$query}%")
                    ->orWhere('UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN', 'like', "%{$query}%")
                    ->orWhereHas('user.opd', fn ($uq) => $uq->where('nama', 'like', "%{$query}%"));
            })
                ->when($hanyaMilik !== null, fn ($q) => $q->where('user_id', $hanyaMilik))
                ->limit(10)
                ->get();

            foreach ($rows as $row) {
                $results[] = [
                    'tipe' => $tipe,
                    'id' => $row->id,
                    'uraian_risiko' => $row->{'URAIAN RISIKO'},
                    'skala_risiko' => $row->{'SKALA RISIKO'} !== null ? (int) $row->{'SKALA RISIKO'} : null,
                    'opd' => $row->{'UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN'} ?? null,
                    'tahun' => $row->{'TAHUN DINILAI RISIKO'} ?? null,
                ];
            }
        }

        return array_slice($results, 0, 20);
    }

    /**
     * Kaitkan risiko ke program — dipakai jalur langsung (Admin) maupun saat
     * usulan PIC disetujui, supaya keduanya menempuh logika yang sama persis.
     *
     * withTrashed: kalau kaitan ini PERNAH ada lalu di-soft-delete, pulihkan
     * baris lama alih-alih membuat baris duplikat baru (unique constraint
     * program+tipe+id tidak mengizinkan insert baru di atas baris yg
     * soft-deleted tapi masih ada di tabel).
     */
    public function kaitkan(int $programId, string $tipe, int $risikoId): void
    {
        $existing = ProgramBupatiRisiko::withTrashed()
            ->where('program_pembangunan_bupati_id', $programId)
            ->where('risiko_tipe', $tipe)
            ->where('risiko_id', $risikoId)
            ->first();

        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();
            }

            return;
        }

        ProgramBupatiRisiko::create([
            'program_pembangunan_bupati_id' => $programId,
            'risiko_tipe' => $tipe,
            'risiko_id' => $risikoId,
        ]);
    }

    /** Lepas satu kaitan (soft delete) menurut program, tipe, dan id risiko. */
    public function lepaskan(int $programId, string $tipe, int $risikoId): void
    {
        ProgramBupatiRisiko::where('program_pembangunan_bupati_id', $programId)
            ->where('risiko_tipe', $tipe)
            ->where('risiko_id', $risikoId)
            ->delete();
    }

    /**
     * Simpan usulan PIC lalu beri tahu para Admin. Mengembalikan false bila
     * usulan yang sama masih menunggu keputusan — tombol yang ditekan dua
     * kali tidak boleh membuat dua antrean tinjauan untuk hal yang sama.
     */
    public function ajukanUsulan(int $programId, string $tipe, int $risikoId, string $aksi, int $penggunaId): bool
    {
        $kunci = [
            'program_pembangunan_bupati_id' => $programId,
            'risiko_tipe' => $tipe,
            'risiko_id' => $risikoId,
            'aksi' => $aksi,
        ];

        if (ProgramBupatiRisikoUsulan::where($kunci)->where('status', 'pending')->exists()) {
            return false;
        }

        $usulan = ProgramBupatiRisikoUsulan::create($kunci + [
            'user_id' => $penggunaId,
            'status' => 'pending',
        ]);

        Notification::send(
            User::role(['admin', 'super-admin'])->get(),
            new ProgramBupatiUsulanSubmitted($usulan->load('program', 'user')),
        );

        return true;
    }

    /** Setujui usulan lalu terapkan perubahannya, dan beri tahu pengusul. */
    public function setujuiUsulan(ProgramBupatiRisikoUsulan $usulan, int $peninjauId): void
    {
        if ($usulan->aksi === 'tambah') {
            $this->kaitkan($usulan->program_pembangunan_bupati_id, $usulan->risiko_tipe, (int) $usulan->risiko_id);
        } else {
            $this->lepaskan($usulan->program_pembangunan_bupati_id, $usulan->risiko_tipe, (int) $usulan->risiko_id);
        }

        $usulan->update([
            'status' => 'approved',
            'reviewed_by' => $peninjauId,
            'reviewed_at' => now(),
        ]);

        $usulan->user?->notify(new ProgramBupatiUsulanReviewed($usulan->load('program', 'peninjau')));
    }

    /** Tolak usulan, dan beri tahu pengusul. */
    public function tolakUsulan(ProgramBupatiRisikoUsulan $usulan, int $peninjauId, ?string $alasan): void
    {
        $usulan->update([
            'status' => 'rejected',
            'reviewed_by' => $peninjauId,
            'reviewed_at' => now(),
            'rejection_reason' => $alasan,
        ]);

        $usulan->user?->notify(new ProgramBupatiUsulanReviewed($usulan->load('program', 'peninjau')));
    }

    /** Total baris risiko unik (lintas tipe) yg PALING TIDAK punya 1 kaitan program — utk ringkasan header halaman. */
    public function totalRisikoTerpetakan(): int
    {
        // count() SQL-level langsung (bukan get()->count() yg menarik semua
        // baris distinct ke PHP hanya utk dihitung ulang) — temuan audit
        // performa.
        return ProgramBupatiRisiko::query()
            ->select('risiko_tipe', 'risiko_id')
            ->distinct()
            ->count();
    }

    /**
     * Ambil teks Visi (1, sama utk semua) & Misi (per misi_urutan 1-7)
     * LIVE dari tbl_krs_pemda (kolom VISI/MISI) — SAMA PERSIS dgn
     * KeteranganPendukungController::visiMisiPerMisi(), diduplikasi
     * (bukan diekstrak ke trait/service bersama) krn cuma 2 pemakai &
     * duplikasi kecil ini lebih mudah dibaca drpd abstraksi dini.
     *
     * @return array{visi: string|null, misi: array<int, string|null>}
     */
    public function visiMisiPerMisi(): array
    {
        $visi = KrsPemda::whereNotNull('VISI')->where('VISI', '!=', '')->value('VISI');

        $misiPerUrutan = [];
        for ($urutan = 1; $urutan <= 7; $urutan++) {
            $misiPerUrutan[$urutan] = KrsPemda::where('MISI', 'like', "Misi {$urutan} :%")->value('MISI');
        }

        return ['visi' => $visi, 'misi' => $misiPerUrutan];
    }
}

<?php

namespace App\Services;

use App\Http\Controllers\Concerns\GeneratesKodeRisiko;
use App\Models\ArahanPenilaianRisiko;
use App\Models\CeeJawaban;
use App\Models\CeeKelemahanDokumen;
use App\Models\CeeRtp;
use App\Models\CeeSimpulan;
use App\Models\CeeUnsur;
use App\Models\IroPd;
use App\Models\IrsPd;
use App\Models\IrsPemda;
use App\Models\LaporanKejadianRisiko;
use App\Models\MonitoringRtp;
use App\Models\Opd;
use App\Models\PencatatanKejadianRisiko;
use App\Models\PengaturanPemda;
use App\Models\RiskMatrixCell;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;

/**
 * Pembangun data Dashboard MR Kabar — HANYA widget yang berdasar langsung pada Perdep PPKD
 * No.4/2019 (bukan katalog widget generik), dikonfirmasi user setelah audit
 * gap data. Enam seksi:
 * 1. Ringkasan (Bab III Tahap 2 & 3, Bab IV Pelaporan)
 * 2. Analisis & Peta Risiko — Matriks 5x5 (Bab II.D), Progres Tahapan (Bab III),
 *    Lingkungan Pengendalian CEE Form 1a-1d (Bab III Tahap 1)
 * 3. Distribusi Risiko — per Tingkat (Form 2a/2b/2c), per Kategori (Jenis Risiko),
 *    Inheren vs Residual (Pasal 1 angka 10 — Sisa Risiko)
 * 4. Prioritas & Tren — Daftar Risiko Prioritas (Form 5), Tren Skala Risiko per Tahun
 * 5. Kinerja UPR — Ranking Eksposur per OPD, Log Kejadian Risiko (Form 10 + Lapor Kejadian)
 * 6. Kepatuhan & Aktivitas — Kepatuhan Form 8/9/10 per OPD (Bab IV), Activity Feed
 *
 * Semua widget di-scope sama seperti halaman lain di app: PIC biasa (role
 * 'user'/'admin-instansi', punya opd_id) hanya melihat data OPD-nya sendiri;
 * Admin/Super Admin melihat lintas-OPD — penyaringnya (`scopedOpdId`) tetap di
 * DashboardController, karena hanya itu yang menyentuh Request.
 *
 * DIPISAHKAN DARI CONTROLLER 12 September 2026 (temuan audit R-16). Semua
 * `build*()` adalah fungsi murni dari koleksi baris + tahun/OPD; tidak satu pun
 * menyentuh Request atau auth(). Controller kini hanya merangkai. Dua controller
 * lain masih menyalin sebagian logika ini (CetakLaporanController::
 * buildProgresTahapan, ProgramBupatiRisikoController::collectRiskRows) —
 * irisan berikutnya adalah membuat keduanya memanggil layanan ini.
 */
class DasborService
{
    use GeneratesKodeRisiko;

    /**
     * Cache baris risiko per-tahun (array<int, Collection>) — collectRiskRows()
     * dipanggil puluhan kali per request (2 tren berbasis loop 5-tahun + widget
     * lain), tiap kali re-query 3 tabel penuh. Memoize per tahun+opd supaya
     * query 3 tabel cuma jalan sekali per kombinasi tahun/opd. Key: "tahun:opd".
     */
    protected array $rowsCache = [];

    /** Cache khusus skalaRowsForTren() — sama pola $rowsCache, key "tahun:opd". */
    protected array $skalaRowsCache = [];

    public function __construct(public readonly RiskReferenceDataService $riskRef) {}

    /** Aksesor memoized ke collectRiskRows() — semua widget lewat sini. */
    public function rowsForTahun(int $tahun, ?int $opdId): Collection
    {
        $key = $tahun.':'.($opdId ?? 'all');

        return $this->rowsCache[$key] ??= $this->collectRiskRows($tahun, $opdId);
    }

    public function pengaturan(): PengaturanPemda
    {
        return PengaturanPemda::current();
    }

    /** Tahun-tahun yang punya minimal 1 baris risiko, utk selector — fallback ke tahun aktif kalau kosong. */
    public function tahunOptions(?int $opdId): array
    {
        $query = fn ($model) => $opdId
            ? $model::whereHas('user', fn ($q) => $q->where('opd_id', $opdId))
            : $model::query();

        $tahuns = $query(IrsPemda::class)->pluck('TAHUN DINILAI RISIKO')
            ->concat($query(IrsPd::class)->pluck('TAHUN DINILAI RISIKO'))
            ->concat($query(IroPd::class)->pluck('TAHUN DINILAI RISIKO'))
            ->filter()
            ->map(fn ($t) => (int) $t)
            ->unique()
            ->sortDesc()
            ->values()
            ->all();

        // Tahun Penilaian yang sedang aktif SELALU ikut, sekalipun belum ada
        // satu pun baris risiko untuknya.
        //
        // Tanpa ini, pemilih tahun di Dasbor tampil KOSONG pada pergantian
        // tahun: nilainya 2026, sedangkan daftarnya baru berisi 2025, dan
        // kotak pilihan yang nilainya tidak ada di daftar tidak menampilkan
        // apa pun — bahkan tulisan bantuannya pun tidak. Pemakainya melihat
        // kotak kosong dan tidak tahu Dasbor sedang menampilkan tahun berapa.
        // Ditemukan saat audit antarmuka PASS 6: kotak itu juga jadi satu-
        // satunya kontrol di halaman yang tidak punya nama terbaca.
        $aktif = (int) $this->pengaturan()->tahun_penilaian;
        if ($aktif && ! in_array($aktif, $tahuns, true)) {
            $tahuns[] = $aktif;
            rsort($tahuns);
        }

        return $tahuns ?: [$aktif];
    }

    /**
     * Kumpulkan SELURUH baris risiko (3 tingkat) utk tahun+opd terpilih,
     * jadi satu Collection array asosiatif seragam — dipakai bersama oleh
     * hampir semua widget supaya query ke 3 tabel cuma dijalankan SEKALI
     * per request (bukan per-widget), sama semangat dgn buildAnalisisRisiko()
     * di CetakHasilAnalisisController.
     */
    private function collectRiskRows(int $tahun, ?int $opdId): Collection
    {
        $namaPemda = $this->pengaturan()->pemerintah_kabkota ?: 'Pemerintah Kabupaten Aceh Barat';

        // Prefix Kode Risiko [PREFIX].[TAHUN].[JENIS].[ENTITAS].[NOMOR_URUT]
        // sesuai TINGKAT_RISIKO_VALUE masing2 controller data — SAMA PERSIS
        // dgn yg dipakai CetakHasilAnalisisController (Form 4/5)/
        // CetakRisikoController (Form 3), supaya kode risiko yg tampil di
        // Dashboard identik dgn yg tercetak di Form Cetak.
        // Skala Aktual (hasil monitoring) tersimpan PER-RTP di monitoring_rtp
        // (satu risiko bisa py >1 RTP masing2 dinilai efektivitasnya
        // sendiri), bukan kolom di tabel risiko — lihat migrasi
        // 2026_07_22_010000. Diambil SEKALI di sini (bukan N+1 per baris),
        // di-keyBy "rtp_sumber_tipe:rtp_sumber_id", grouped ambil skala
        // risiko aktual TERTINGGI (worst-case/conservative — kalau salah
        // satu RTP risiko itu gagal, itu yg merepresentasikan risiko
        // keseluruhan, bukan disamarkan rata-rata dgn RTP lain yg berhasil).
        // Ter-scope tahun_penilaian — sebelumnya query ini menyapu SELURUH
        // riwayat monitoring_rtp lintas-tahun tanpa filter, padahal baris
        // risiko yg dipetakan (di bawah) juga sudah per-tahun; tanpa scope
        // ini tabel akan di-full-scan setiap Dashboard dibuka dan makin berat
        // seiring riwayat monitoring bertambah tahun ke tahun.
        $skalaAktualMax = MonitoringRtp::where('tahun_penilaian', $tahun)
            ->whereNotNull('skala_risiko_aktual')
            ->get(['rtp_sumber_tipe', 'rtp_sumber_id', 'skala_risiko_aktual'])
            ->groupBy(fn ($m) => $m->rtp_sumber_tipe.':'.$m->rtp_sumber_id)
            ->map(fn ($g) => $g->max('skala_risiko_aktual'));

        $map = function ($rows, string $tingkat, string $prefixKode, ?string $opdLabelDefault = null) use ($opdId, $skalaAktualMax) {
            // Nomor urut kode risiko dihitung dari SELURUH baris tingkat ini
            // (lintas-OPD) supaya identik dgn yg tercetak di Form Cetak, BARU
            // difilter ke OPD terpilih — filter tidak boleh didorong ke SQL
            // di sini krn akan mengubah penomoran (lihat nomorUrutFor()).
            $nomorUrut = $this->nomorUrutFor($rows);
            $rtpSumberTipe = self::RTP_SUMBER_TIPE_BY_TIPE[$tingkat] ?? null;

            return $rows
                ->filter(fn ($r) => ! $opdId || $r->user?->opd_id === $opdId)
                ->map(fn ($r) => [
                    'id' => $r->id,
                    'tipe' => $tingkat,
                    'opd_id' => $r->user?->opd_id,
                    'opd_nama' => $opdLabelDefault ?? ($r->user?->opd?->nama ?? '-'),
                    // Nama OPD pemilik SEBENARNYA (PIC penyusun) — dipakai widget yg
                    // di-group per opd_id (Ranking Eksposur), BEDA dari opd_nama di
                    // atas yg utk Strategis Pemda sengaja dilabeli nama Pemda (bukan
                    // OPD penyusun) supaya tabel Prioritas menampilkan level yg benar.
                    'owner_opd_nama' => $r->user?->opd?->nama ?? '-',
                    'kode_risiko' => $this->generateKodeRisiko(
                        $prefixKode,
                        $r->{'TAHUN DINILAI RISIKO'},
                        $r->{'JENIS RISIKO'},
                        $r->{'ENTITAS PD YANG MENILAI'},
                        $nomorUrut[$r->id] ?? null,
                    ),
                    'skala_dampak' => $r->{'SKALA DAMPAK'} ? (int) $r->{'SKALA DAMPAK'} : null,
                    'skala_kemungkinan' => $r->{'SKALA KEMUNGKINAN'} ? (int) $r->{'SKALA KEMUNGKINAN'} : null,
                    'skala_risiko' => $r->{'SKALA RISIKO'} ? (int) $r->{'SKALA RISIKO'} : null,
                    'skala_dampak_inheren' => $r->{'SKALA DAMPAK INHEREN'} ? (int) $r->{'SKALA DAMPAK INHEREN'} : null,
                    'skala_kemungkinan_inheren' => $r->{'SKALA KEMUNGKINAN INHEREN'} ? (int) $r->{'SKALA KEMUNGKINAN INHEREN'} : null,
                    'skala_risiko_inheren' => $r->{'SKALA RISIKO INHEREN'} ? (int) $r->{'SKALA RISIKO INHEREN'} : null,
                    'skala_risiko_target' => $r->{'SKALA RISIKO TARGET'} ? (int) $r->{'SKALA RISIKO TARGET'} : null,
                    'skala_risiko_aktual' => $rtpSumberTipe ? $skalaAktualMax->get("{$rtpSumberTipe}:{$r->id}") : null,
                    'jenis_risiko' => $r->{'JENIS RISIKO'},
                    // Dipakai urlKeBarisRisiko() supaya tautan "Buka Daftar"
                    // membuka halaman pada tahun baris ini.
                    'tahun' => $r->{'TAHUN DINILAI RISIKO'},
                    'uraian_risiko' => $r->{'URAIAN RISIKO'},
                    'uraian_penyebab' => $r->{'URAIAN PENYEBAB RISIKO'},
                    'rencana_tindak_pengendalian' => $r->{'RENCANA TINDAK PENGENDALIAN'},
                ]);
        };

        // Batasi kolom ke yg benar2 dipakai $map()/nomorUrutFor() saja
        // (bukan SELECT *) — 'user_id' WAJIB ada supaya eager-load user.opd
        // tetap jalan. Ke-3 tabel berbagi skema kolom risiko yg sama.
        $kolom = [
            'id', 'user_id',
            'TAHUN DINILAI RISIKO', 'JENIS RISIKO', 'ENTITAS PD YANG MENILAI',
            'SKALA DAMPAK', 'SKALA KEMUNGKINAN', 'SKALA RISIKO',
            'SKALA DAMPAK INHEREN', 'SKALA KEMUNGKINAN INHEREN', 'SKALA RISIKO INHEREN',
            'SKALA DAMPAK TARGET', 'SKALA KEMUNGKINAN TARGET', 'SKALA RISIKO TARGET',
            'URAIAN RISIKO', 'URAIAN PENYEBAB RISIKO', 'RENCANA TINDAK PENGENDALIAN',
        ];

        $strategisPemda = IrsPemda::whereHas('user')
            ->where('TAHUN DINILAI RISIKO', (string) $tahun)
            ->with('user.opd')
            ->select($kolom)
            ->get()
            ->filter(fn ($r) => trim((string) $r->{'URAIAN RISIKO'}) !== '');

        $strategisOpd = IrsPd::whereHas('user')
            ->where('TAHUN DINILAI RISIKO', (string) $tahun)
            ->with('user.opd')
            ->select($kolom)
            ->get()
            ->filter(fn ($r) => trim((string) $r->{'URAIAN RISIKO'}) !== '');

        $operasionalOpd = IroPd::whereHas('user')
            ->where('TAHUN DINILAI RISIKO', (string) $tahun)
            ->with('user.opd')
            ->select($kolom)
            ->get()
            ->filter(fn ($r) => trim((string) $r->{'URAIAN RISIKO'}) !== '');

        return $map($strategisPemda, 'Strategis Pemda', 'RSP', $namaPemda)
            ->concat($map($strategisOpd, 'Strategis OPD', 'RSO'))
            ->concat($map($operasionalOpd, 'Operasional OPD', 'ROO'))
            ->values();
    }

    /**
     * Set opd_id yg py minimal 1 baris risiko (identifikasi, tahap manapun)
     * di tahun ybs — dipakai buildKepatuhan() utk membedakan OPD yg memang
     * BELUM melapor (py risiko tapi Form 8/9/10 kosong) dari OPD yg TIDAK
     * PUNYA risiko sama sekali di tahun itu (status 'belum lapor' salah/
     * menyesatkan utk kasus kedua — seharusnya N/A, bukan pelanggaran
     * kepatuhan).
     */
    public function opdIdsWithRiskRows(int $tahun, ?int $opdId): Collection
    {
        $query = fn ($model) => $opdId
            ? $model::whereHas('user', fn ($q) => $q->where('opd_id', $opdId))
            : $model::query();

        return $query(IrsPemda::class)->where('TAHUN DINILAI RISIKO', (string) $tahun)
            ->whereHas('user')->with('user')->get()->pluck('user.opd_id')
            ->concat($query(IrsPd::class)->where('TAHUN DINILAI RISIKO', (string) $tahun)
                ->whereHas('user')->with('user')->get()->pluck('user.opd_id'))
            ->concat($query(IroPd::class)->where('TAHUN DINILAI RISIKO', (string) $tahun)
                ->whereHas('user')->with('user')->get()->pluck('user.opd_id'))
            ->filter()
            ->unique();
    }

    // ── Seksi 1: Ringkasan ───────────────────────────────────────────────

    public function buildRingkasan(Collection $rows, int $ambangTinggi, array $kepatuhan): array
    {
        $prioritas = $rows->filter(fn ($r) => $this->riskRef->adalahRisikoPrioritas($r['skala_risiko'] ?? null));

        // RTP tersusun: risiko prioritas yg field RTP-nya (IRS/IRO ATAU
        // sudah dilengkapi di MonitoringRtp) sudah terisi.
        $rtpTerisi = $prioritas->filter(fn ($r) => trim((string) ($r['rencana_tindak_pengendalian'] ?? '')) !== '')->count();

        // OPD 'n/a' (tidak py risiko teridentifikasi tahun ini) dikecualikan
        // dari basis "wajib" — bukan target kepatuhan yg nyata.
        $totalOpdWajib = collect($kepatuhan)->where('status', '!=', 'n/a')->count();
        $opdPatuh = collect($kepatuhan)->where('status', 'lengkap')->count();

        return [
            'total_risiko' => $rows->count(),
            'risiko_prioritas' => $prioritas->count(),
            'rtp_tersusun' => $rtpTerisi,
            'rtp_dibutuhkan' => $prioritas->count(),
            'opd_patuh' => $opdPatuh,
            'total_opd_wajib' => $totalOpdWajib,
        ];
    }

    /**
     * Angka tahun sebelumnya untuk dua kartu ringkasan (total risiko dan
     * risiko prioritas), supaya dashboard bisa menunjukkan arah perubahan.
     * Membaca kolom skala saja lewat skalaRowsForTren() (cache per tahun),
     * bukan seluruh baris risiko. Null bila tahun lalu memang kosong.
     */
    public function buildPembanding(int $tahun, ?int $opdId, int $ambangTinggi): ?array
    {
        $rows = $this->skalaRowsForTren($tahun - 1, $opdId);
        if ($rows->isEmpty()) {
            return null;
        }

        return [
            'tahun' => $tahun - 1,
            'total_risiko' => $rows->count(),
            'risiko_prioritas' => $rows->filter(fn ($r) => $this->riskRef->adalahRisikoPrioritas($r['skala_risiko'] ?? null))->count(),
        ];
    }

    // ── Seksi 1b: Rincian empat kartu Ringkasan ──────────────────────────

    /**
     * Isi panel yang terbuka saat salah satu dari empat kartu Ringkasan
     * diklik (12 Desember 2026). Tiap panel menjawab pertanyaan lanjutan dari
     * angkanya: dari mana angka itu, siapa yang belum, dan ke mana harus
     * pergi untuk melengkapinya.
     *
     * Semuanya diturunkan dari baris dan hitungan yang SAMA dengan kartunya
     * ($rows dan $kepatuhan yang juga dipakai buildRingkasan()), sehingga
     * jumlah di panel selalu cocok dengan angka di kartu. Kartu "Risiko
     * Prioritas" dan "RTP Selesai Disusun" berbagi satu daftar risiko
     * prioritas; tampilannya yang mengelompokkan dengan cara berbeda.
     *
     * @param  Collection<int, array<string, mixed>>  $rows  baris risiko tahun dan OPD terpilih (rowsForTahun)
     * @param  array<int, array<string, mixed>>  $kepatuhan  hasil buildKepatuhan() untuk tahun dan OPD yang sama
     * @return array{total: array<string, mixed>, prioritas: array<string, mixed>, kepatuhan: list<array<string, mixed>>}
     */
    public function buildRincianRingkasan(Collection $rows, array $kepatuhan, int $tahun, ?int $opdId): array
    {
        return [
            'total' => $this->rincianTotalRisiko($rows, $tahun, $opdId),
            'prioritas' => $this->rincianRisikoPrioritas($rows, $tahun),
            'kepatuhan' => $this->rincianKepatuhan($rows, $kepatuhan, $tahun),
        ];
    }

    /**
     * Kartu "Total Risiko Teridentifikasi": sebaran per tingkatan (dengan
     * angka tahun lalu, supaya selisih di kartu terbaca asalnya), per level
     * risiko, per perangkat daerah pemilik, dan — hanya pada lingkup "Semua
     * OPD" — perangkat daerah yang belum mengidentifikasi satu risiko pun.
     *
     * Perangkat daerah dihitung menurut akun penyusunnya (owner_opd_nama),
     * sama dengan widget Ranking Eksposur, bukan label "Pemerintah Kabupaten"
     * yang dipasang pada risiko Strategis Pemda.
     *
     * @param  Collection<int, array<string, mixed>>  $rows
     * @return array<string, mixed>
     */
    private function rincianTotalRisiko(Collection $rows, int $tahun, ?int $opdId): array
    {
        $saringOpd = $opdId ? "&opd_id={$opdId}" : '';

        // Sumber yang sama dengan buildPembanding(), jadi jumlah per tingkat
        // tahun lalu selalu berjumlah sama dengan angka "vs tahun lalu".
        $lalu = $this->skalaRowsForTren($tahun - 1, $opdId);
        $tipeDariSumber = array_flip(self::RTP_SUMBER_TIPE_BY_TIPE);
        $laluPerTingkat = $lalu->countBy(fn ($r) => $tipeDariSumber[$r['rtp_sumber_tipe']] ?? '');

        $tingkat = collect(self::URL_INDEX_BY_TIPE)->map(fn ($url, $tipe) => [
            'tingkat' => $tipe,
            'jumlah' => $rows->where('tipe', $tipe)->count(),
            'tahun_lalu' => $lalu->isEmpty() ? null : (int) ($laluPerTingkat[$tipe] ?? 0),
            'url' => "{$url}?tahun={$tahun}{$saringOpd}",
        ])->values()->all();

        $level = $this->riskRef->riskLevelsOrdered()->map(fn ($l) => [
            'label' => $l->label,
            'warna_class' => $l->warna_class,
            'jumlah' => $rows->filter(fn ($r) => $r['skala_risiko'] !== null
                && $r['skala_risiko'] >= $l->skala_min && $r['skala_risiko'] <= $l->skala_max)->count(),
        ])->values()->all();

        $opd = $rows->groupBy(fn ($r) => (int) ($r['opd_id'] ?? 0))
            ->map(fn ($g, $id) => [
                'opd_id' => $id ?: null,
                'opd_nama' => $g->first()['owner_opd_nama'],
                'jumlah' => $g->count(),
                'prioritas' => $g->filter(fn ($r) => $this->riskRef->adalahRisikoPrioritas($r['skala_risiko'] ?? null))->count(),
                'belum_dianalisis' => $g->whereNull('skala_risiko')->count(),
                'url' => "/data-risiko-gabungan?tahun={$tahun}".($id ? "&opd_id={$id}" : ''),
            ])
            ->sortBy([['jumlah', 'desc'], ['opd_nama', 'asc']])
            ->values()
            ->all();

        $opdBerisiko = $rows->pluck('opd_id')->filter()->unique()->flip();
        $opdBelum = $opdId ? [] : Opd::orderBy('nama')->get(['id', 'nama'])
            ->reject(fn ($o) => $opdBerisiko->has($o->id))
            ->map(fn ($o) => [
                'opd_id' => $o->id,
                'opd_nama' => $o->nama,
                // Identifikasi perangkat daerah dimulai dari IRS PD.
                'url' => "/irs_pd?opd_id={$o->id}&tahun={$tahun}",
            ])
            ->values()
            ->all();

        return [
            'tingkat' => $tingkat,
            'level' => $level,
            'belum_dianalisis' => $rows->whereNull('skala_risiko')->count(),
            'opd' => $opd,
            'opd_belum' => $opdBelum,
            'url' => "/data-risiko-gabungan?tahun={$tahun}{$saringOpd}",
        ];
    }

    /**
     * Daftar risiko prioritas untuk kartu "Risiko Prioritas" dan "RTP
     * Selesai Disusun". "RTP terisi" memakai aturan yang sama persis dengan
     * buildRingkasan() — kolom RENCANA TINDAK PENGENDALIAN tidak kosong —
     * supaya jumlahnya cocok dengan angka di kartu.
     *
     * Ditambah tiga hal yang tidak ada di widget Daftar Risiko Prioritas:
     * Skala Risiko Target beserta apakah target itu sudah di dalam Selera
     * Risiko, respon AAMSA yang tertulis di RTP-nya, dan apakah RTP-nya sudah
     * mulai dipantau di Form 8-9 tahun ini.
     *
     * @param  Collection<int, array<string, mixed>>  $rows
     * @return array{ambang: int, risiko: list<array<string, mixed>>}
     */
    private function rincianRisikoPrioritas(Collection $rows, int $tahun): array
    {
        $dipantau = MonitoringRtp::where('tahun_penilaian', $tahun)
            ->whereIn('rtp_sumber_tipe', array_values(self::RTP_SUMBER_TIPE_BY_TIPE))
            ->get(['rtp_sumber_tipe', 'rtp_sumber_id'])
            ->map(fn ($m) => $m->rtp_sumber_tipe.':'.$m->rtp_sumber_id)
            ->flip();

        $risiko = $rows
            ->filter(fn ($r) => $this->riskRef->adalahRisikoPrioritas($r['skala_risiko'] ?? null))
            ->sortBy([['skala_risiko', 'desc'], ['opd_nama', 'asc']])
            ->map(function ($r) use ($dipantau) {
                $rtp = trim((string) ($r['rencana_tindak_pengendalian'] ?? ''));
                $target = $r['skala_risiko_target'];

                return [
                    'id' => $r['id'],
                    'tipe' => $r['tipe'],
                    // Label pada Form Cetak (nama Pemda untuk Strategis Pemda)…
                    'opd_nama' => $r['opd_nama'],
                    // …dan perangkat daerah penyusunnya, dasar pengelompokan per
                    // OPD di panel — sama dengan rincianTotalRisiko() dan
                    // kepatuhan, supaya jumlah per OPD sama di semua panel.
                    'opd_penyusun' => $r['owner_opd_nama'],
                    'kode_risiko' => $r['kode_risiko'],
                    'uraian_risiko' => $r['uraian_risiko'],
                    'skala_risiko' => $r['skala_risiko'],
                    'skala_target' => $target,
                    'target_dalam_selera' => $target === null ? null : ! $this->riskRef->adalahRisikoPrioritas($target),
                    'rtp_terisi' => $rtp !== '',
                    'respon' => array_column($this->kategoriRespon($rtp), 'kategori'),
                    'dipantau' => $dipantau->has((self::RTP_SUMBER_TIPE_BY_TIPE[$r['tipe']] ?? '').':'.$r['id']),
                    'url' => $this->urlKeBarisRisiko($r['tipe'], $r['id'], $r['tahun'] ?? null),
                ];
            })
            ->values()
            ->all();

        return ['ambang' => $this->riskRef->ambangSeleraRisiko(), 'risiko' => $risiko];
    }

    /**
     * Kartu "Kepatuhan Pelaporan": status tiap perangkat daerah dari
     * buildKepatuhan() — yang juga menjadi dasar angka kartunya — ditambah
     * jumlah risikonya dan tautan langsung ke Form 8-9 dan Form 10 perangkat
     * daerah itu. Urutannya yang perlu ditindaklanjuti lebih dulu: belum,
     * sebagian, lengkap, lalu yang tidak wajib.
     *
     * @param  Collection<int, array<string, mixed>>  $rows
     * @param  array<int, array<string, mixed>>  $kepatuhan
     * @return list<array<string, mixed>>
     */
    private function rincianKepatuhan(Collection $rows, array $kepatuhan, int $tahun): array
    {
        $risikoPerOpd = $rows->countBy(fn ($r) => (int) ($r['opd_id'] ?? 0));
        $urutan = ['belum' => 0, 'sebagian' => 1, 'lengkap' => 2, 'n/a' => 3];

        return collect($kepatuhan)
            ->map(fn ($k) => [
                ...$k,
                'risiko' => (int) ($risikoPerOpd[$k['opd_id']] ?? 0),
                'url_monitoring' => "/monitoring-evaluasi/8-9?opd_id={$k['opd_id']}&tahun={$tahun}",
                'url_pencatatan' => "/monitoring-evaluasi/10?opd_id={$k['opd_id']}&tahun={$tahun}",
            ])
            ->sortBy([
                fn ($a, $b) => ($urutan[$a['status']] ?? 9) <=> ($urutan[$b['status']] ?? 9),
                fn ($a, $b) => strcmp((string) $a['opd_nama'], (string) $b['opd_nama']),
            ])
            ->values()
            ->all();
    }

    // ── Seksi 2.1: Matriks Risiko 5x5 ────────────────────────────────────

    /**
     * Jumlah risiko per sel (dampak x kemungkinan) HANYA — skala_risiko &
     * warna_class TIDAK dihitung ulang di sini (dulu FE hitung sendiri
     * dampak*kemungkinan sbg skala, salah: matriks Perdep BUKAN tabel
     * perkalian murni, mis. dampak=2,kemungkinan=3 -> skala 10, bukan 6).
     * Sumber tunggal kebenaran utk skala & warna tiap sel adalah
     * RiskMatrixCell (dikonfigurasi di /keterangan-pendukung, lihat
     * buildMatrixCells()) — dashboard WAJIB ikut tabel itu, bukan
     * menghitung independen, supaya warna Peta Risiko konsisten dgn
     * keterangan pendukung.
     */
    public function buildMatriks(Collection $rows): array
    {
        $cells = [];
        for ($kemungkinan = 1; $kemungkinan <= 5; $kemungkinan++) {
            for ($dampak = 1; $dampak <= 5; $dampak++) {
                $cells["{$kemungkinan}-{$dampak}"] = $rows
                    ->filter(fn ($r) => $r['skala_dampak'] === $dampak && $r['skala_kemungkinan'] === $kemungkinan)
                    ->count();
            }
        }

        return $cells;
    }

    /**
     * Daftar ringkas risiko per sel matriks (dipakai popover hover + dialog
     * rincian di FE) — TERPISAH dari buildMatriks() (jumlah saja) supaya
     * kontrak lama tidak berubah. Field dibatasi ke yg relevan ditampilkan,
     * bukan seluruh baris IRS/IRO.
     */
    public function buildMatriksDetail(Collection $rows): array
    {
        $cells = [];
        for ($kemungkinan = 1; $kemungkinan <= 5; $kemungkinan++) {
            for ($dampak = 1; $dampak <= 5; $dampak++) {
                $cells["{$kemungkinan}-{$dampak}"] = $rows
                    ->filter(fn ($r) => $r['skala_dampak'] === $dampak && $r['skala_kemungkinan'] === $kemungkinan)
                    ->map(fn ($r) => [
                        'id' => $r['id'],
                        'tipe' => $r['tipe'],
                        'opd_nama' => $r['owner_opd_nama'],
                        'uraian_risiko' => $r['uraian_risiko'],
                        'rtp_terisi' => trim((string) ($r['rencana_tindak_pengendalian'] ?? '')) !== '',
                        'url' => $this->urlKeBarisRisiko($r['tipe'], $r['id'], $r['tahun'] ?? null),
                    ])
                    ->values()
                    ->all();
            }
        }

        return $cells;
    }

    /**
     * URL ke halaman index IRS/IRO dgn ?highlight_id={id} — begitu halaman
     * dimuat, baris risiko itu langsung di-scroll & disorot (ring oranye,
     * sama tampilan dgn hasil pencarian teks), TANPA pengguna perlu
     * mengetik apapun di kolom pencarian. Lihat highlightRow() di
     * use-row-search.ts.
     *
     * `?tahun=` WAJIB ikut, dan bukan sekadar kerapian. Halaman index menyekat
     * daftarnya per Tahun Penilaian, dan tanpa parameter ini ia membuka pada
     * Tahun Aktif — sementara risiko yang diklik di dasbor bisa saja tahun
     * lain. Kalau tahunnya tidak cocok, barisnya TIDAK IKUT TERMUAT sama
     * sekali: highlightRow() mencari baris yang tidak ada, dan yang dilihat
     * pengguna adalah "Tidak ada data" — tanpa galat, tanpa petunjuk bahwa
     * yang salah cuma penyaring tahunnya. Terjadi 10 September 2026 pada
     * risiko 2025 yang diklik saat Tahun Aktif 2026.
     */
    private function urlKeBarisRisiko(string $tipe, int $id, string|int|null $tahun = null): string
    {
        $base = self::URL_INDEX_BY_TIPE[$tipe] ?? '/irs_pemda';

        $tahun = trim((string) $tahun);

        // Tanpa tahun yang diketahui, "semua" lebih baik daripada menebak:
        // barisnya pasti termuat, dan pengguna tetap bisa menyaring sendiri.
        $tahun = $tahun === '' ? 'semua' : $tahun;

        return "{$base}?highlight_id={$id}&tahun={$tahun}";
    }

    /**
     * Tujuan klik tahap risiko di widget Progres Tahapan per UPR.
     * $belum: baris yg masih kurang — bila ada, langsung ke baris itu
     * (tersorot). Selain itu ke tabel yg memuat baris $relevan (atau baris
     * apa pun milik OPD), urutan pilihan IRS PD, IRO PD, IRS Pemda.
     *
     * @param  Collection<int, array<string, mixed>>  $rowsOpd
     */
    private function urlTahapRisiko(Collection $rowsOpd, int $opdId, int $tahun, ?callable $belum = null, ?callable $relevan = null): string
    {
        if ($belum) {
            $baris = $rowsOpd->first($belum);
            if ($baris) {
                return $this->urlKeBarisRisiko($baris['tipe'], (int) $baris['id'], $baris['tahun'])."&opd_id={$opdId}";
            }
        }

        $kandidat = $relevan ? $rowsOpd->filter($relevan) : collect();
        $tipeAda = ($kandidat->isNotEmpty() ? $kandidat : $rowsOpd)->pluck('tipe')->unique();
        $tipe = collect(['Strategis OPD', 'Operasional OPD', 'Strategis Pemda'])
            ->first(fn ($t) => $tipeAda->contains($t)) ?? 'Strategis OPD';

        return self::URL_INDEX_BY_TIPE[$tipe]."?opd_id={$opdId}&tahun={$tahun}";
    }

    /** Skala & warna resmi tiap sel matriks, dari RiskMatrixCell (lihat buildMatriks()). */
    public function buildMatrixCells(): array
    {
        return RiskMatrixCell::all()
            ->map(fn ($c) => [
                'dampak' => $c->dampak,
                'kemungkinan' => $c->kemungkinan,
                'skala_risiko' => $c->skala_risiko,
                'warna_class' => $c->warna_class,
            ])
            ->values()
            ->all();
    }

    // ── Seksi 2.2: Progres Tahapan per UPR ───────────────────────────────

    /**
     * 7 tahap standar per OPD, sesuai alur Form Input aplikasi (representasi
     * praktis dari Lampiran 5 Perdep — CEE dulu, baru Identifikasi->Analisis
     * ->RTP->Pemantauan): CEE 1a, CEE 1c (simpulan), IRS/IRO (identifikasi
     * risiko) terisi, Skala Dampak/Kemungkinan terisi (analisis), RTP
     * risiko tersusun utk SELURUH risiko prioritas (skala >= ambang
     * Tinggi — BEDA dari widget Ringkasan "RTP Selesai Disusun" yg
     * persentase, tahap ini biner: lengkap HANYA jika semua risiko
     * prioritas OPD sudah py RTP, bukan sebagian), 1d RTP CEE (kalau ada
     * unsur Kurang Memadai), Form 8/9/10 (monitoring+evaluasi) dilengkapi.
     * Tahap "Konteks (KRS/KRO)" SENGAJA tidak dijadikan tahap terpisah —
     * KRS/KRO tidak py status "lengkap/belum" yg jelas beda dari IRS/IRO
     * (keduanya diisi di form yg sama).
     */
    public function buildProgresTahapan(int $tahun, ?int $opdId, int $ambangTinggi): array
    {
        $opds = $opdId ? Opd::where('id', $opdId)->get() : Opd::orderBy('nama')->get();
        $totalUnsurCee = CeeUnsur::count();

        $ceeSimpulanCounts = CeeSimpulan::where('tahun_penilaian', $tahun)
            ->selectRaw('opd_id, count(*) as jumlah')
            ->groupBy('opd_id')->pluck('jumlah', 'opd_id');
        $ceeKurangMemadaiOpd = CeeSimpulan::where('tahun_penilaian', $tahun)
            ->where('simpulan', 'Kurang Memadai')->pluck('opd_id')->unique();
        $ceeRtpOpd = CeeRtp::where('tahun_penilaian', $tahun)->pluck('opd_id')->unique();

        // $opdId (bukan hardcode null) — supaya PIC non-admin memakai cache
        // rowsForTahun yg sama dgn widget lain di index() (kunci "$tahun:
        // $opdId"), bukan memaksa query all-OPD terpisah tiap render.
        $rowsSemuaOpd = $this->rowsForTahun($tahun, $opdId);

        // risikoTeridentifikasiOpd/skalaTerisiOpd diturunkan dari
        // $rowsSemuaOpd (cache yg sama dipakai widget Ringkasan/Matriks dkk)
        // — SEBELUMNYA method ini menjalankan 6 query Eloquent terpisah
        // (IrsPemda/IrsPd/IroPd x 2, sekali polos + sekali whereNotNull
        // SKALA DAMPAK) ke 3 tabel yg PERSIS SAMA sudah di-fetch&map oleh
        // collectRiskRows() di baris rowsForTahun() di atas. Query-query itu
        // redundan: baris+opd_id+skala_dampak yg dibutuhkan di sini sudah
        // tersedia di collection ini, tidak perlu ke DB lagi.
        $risikoTeridentifikasiOpd = $rowsSemuaOpd->pluck('opd_id')->filter()->unique();
        $skalaTerisiOpd = $rowsSemuaOpd
            ->filter(fn ($r) => $r['skala_dampak'] !== null)
            ->pluck('opd_id')->filter()->unique();

        $monitoringOpd = MonitoringRtp::where('tahun_penilaian', $tahun)->pluck('opd_id')->unique();
        $pencatatanOpd = PencatatanKejadianRisiko::where('tahun_penilaian', $tahun)->pluck('opd_id')->unique();

        // OPD yg SEMUA risiko prioritasnya (skala >= ambang Tinggi) sudah
        // py 'RENCANA TINDAK PENGENDALIAN' terisi — sebelumnya tahap ini
        // TIDAK ADA sama sekali (celah: OPD bisa tampil 6/6 "Selesai" di
        // widget ini padahal masih py risiko prioritas tanpa RTP, hanya
        // ketahuan dari widget Ringkasan "RTP Selesai Disusun" yg terpisah).
        // $ambangTinggi diterima sbg parameter (bukan query ulang RiskLevel
        // di sini) — index() sudah menghitungnya sekali & meneruskannya,
        // menghindari 1 query kecil redundan tiap render Dashboard.
        $ambangTinggiTahapan = $ambangTinggi;
        $rtpRisikoLengkapOpd = $rowsSemuaOpd
            ->filter(fn ($r) => $r['opd_id'] !== null)
            ->groupBy('opd_id')
            ->filter(function ($g) {
                $prioritas = $g->filter(fn ($r) => $this->riskRef->adalahRisikoPrioritas($r['skala_risiko'] ?? null));

                return $prioritas->every(fn ($r) => trim((string) ($r['rencana_tindak_pengendalian'] ?? '')) !== '');
            })
            ->keys();

        $rowsPerOpd = $rowsSemuaOpd->filter(fn ($r) => $r['opd_id'] !== null)->groupBy('opd_id');
        $prioritasTanpaRtp = fn ($r) => $this->riskRef->adalahRisikoPrioritas($r['skala_risiko'] ?? null)
            && trim((string) ($r['rencana_tindak_pengendalian'] ?? '')) === '';
        $prioritas = fn ($r) => $this->riskRef->adalahRisikoPrioritas($r['skala_risiko'] ?? null);

        return $opds->map(function ($opd) use (
            $tahun, $rowsPerOpd, $prioritasTanpaRtp, $prioritas,
            $ceeSimpulanCounts, $totalUnsurCee, $ceeKurangMemadaiOpd, $ceeRtpOpd,
            $risikoTeridentifikasiOpd, $skalaTerisiOpd, $rtpRisikoLengkapOpd, $monitoringOpd, $pencatatanOpd
        ) {
            $jumlahSimpulan = $ceeSimpulanCounts[$opd->id] ?? 0;
            $ceeSelesai = $totalUnsurCee > 0 && $jumlahSimpulan >= $totalUnsurCee;
            $butuhRtpCee = $ceeKurangMemadaiOpd->contains($opd->id);

            // Tiap tahap py 'url' tujuan (di-query ?opd_id=&tahun= supaya
            // Admin/Super Admin diarahkan ke OPD & tahun yg benar). Tahap
            // yg SUDAH selesai membuka isiannya (mis. CEE -> simpulan 1c),
            // tahap yg belum membuka tempat melengkapinya. Tahap risiko
            // diarahkan ke tabel tempat risiko OPD itu benar-benar ada
            // (IRS Pemda / IRS PD / IRO PD), dan bila ada baris yg masih
            // kurang, langsung ke baris itu (tersorot).
            $rowsOpd = $rowsPerOpd->get($opd->id, collect());
            $q = "opd_id={$opd->id}&tahun={$tahun}";
            $selesaiAnalisis = $skalaTerisiOpd->contains($opd->id);
            $selesaiRtp = $rtpRisikoLengkapOpd->contains($opd->id);
            $selesaiRtpCee = $ceeSelesai && (! $butuhRtpCee || $ceeRtpOpd->contains($opd->id));

            $tahap = [
                ['nama' => 'CEE (1a-1c)', 'selesai' => $ceeSelesai, 'url' => ($ceeSelesai || $jumlahSimpulan > 0 ? '/cee/1c?' : '/cee/1a?').$q],
                ['nama' => 'Identifikasi Risiko', 'selesai' => $risikoTeridentifikasiOpd->contains($opd->id), 'url' => $this->urlTahapRisiko($rowsOpd, $opd->id, $tahun)],
                ['nama' => 'Analisis (Skala Dampak/Kemungkinan)', 'selesai' => $selesaiAnalisis, 'url' => $this->urlTahapRisiko(
                    $rowsOpd, $opd->id, $tahun,
                    $selesaiAnalisis ? null : fn ($r) => $r['skala_dampak'] === null,
                    fn ($r) => $r['skala_dampak'] !== null,
                )],
                ['nama' => 'RTP Risiko Prioritas', 'selesai' => $selesaiRtp, 'url' => $this->urlTahapRisiko(
                    $rowsOpd, $opd->id, $tahun,
                    $selesaiRtp ? null : $prioritasTanpaRtp,
                    $prioritas,
                )],
                // "Tidak butuh RTP CEE" HANYA valid kalau CEE-nya sendiri
                // sudah selesai dinilai — kalau CEE belum dikerjakan sama
                // sekali, statusnya belum bisa ditentukan (BUKAN otomatis
                // "tidak butuh"). Tanpa guard $ceeSelesai ini, OPD yg belum
                // mulai CEE sama sekali keliru dapat 1 tahap gratis di sini.
                ['nama' => 'RTP CEE (1d)', 'selesai' => $selesaiRtpCee, 'url' => "/cee/1d?{$q}"],
                ['nama' => 'Monitoring RTP (8-9)', 'selesai' => $monitoringOpd->contains($opd->id), 'url' => "/monitoring-evaluasi/8-9?{$q}"],
                ['nama' => 'Pencatatan Kejadian (10)', 'selesai' => $pencatatanOpd->contains($opd->id), 'url' => "/monitoring-evaluasi/10?{$q}"],
            ];

            $selesai = collect($tahap)->where('selesai', true)->count();
            $total = count($tahap);

            return [
                'opd_id' => $opd->id,
                'opd_nama' => $opd->nama,
                'tahap_selesai' => $selesai,
                'total_tahap' => $total,
                'persen' => $total > 0 ? round(($selesai / $total) * 100) : 0,
                'lengkap' => $selesai >= $total,
                'label_tahap_saat_ini' => collect($tahap)->where('selesai', false)->pluck('nama')->first() ?? 'Selesai',
                'tahap' => $tahap,
            ];
        })->sortByDesc('persen')->values()->all();
    }

    // ── Seksi 2.3: Lingkungan Pengendalian (CEE 1a-1d) ───────────────────

    /**
     * Ringkasan CEE (Bab III Tahap 1; Lampiran Form 1a-1d) untuk tahun dan
     * OPD terpilih: berapa yang sudah mengisi tiap form, lalu per unsur
     * sebaran jawaban kuesioner, jumlah kelemahan dokumen, simpulan, dan RTP
     * atas unsur yang Kurang Memadai.
     *
     * Aturannya sama dengan halaman CEE dan widget Progres Tahapan: 1c
     * lengkap bila semua unsur sudah disimpulkan, dan RTP (1d) hanya
     * dibutuhkan unsur yang simpulan 1c-nya "Kurang Memadai". Jawaban 1a
     * dihitung dari pertanyaan aktif saja, sama dengan yang tampil di halaman
     * 1a. Nama responden tidak ikut dikirim; widget ini hanya memuat hitungan.
     *
     * Dalam lingkup "Semua OPD", angka simpulan dan RTP per unsur adalah
     * jumlah OPD; dalam lingkup satu OPD, nilainya 0 atau 1.
     *
     * @return array{opd_total: int, total_unsur: int, ringkasan: array<string, int|null>, unsur: list<array<string, mixed>>}
     */
    public function buildRingkasanCee(int $tahun, ?int $opdId): array
    {
        $unsurs = CeeUnsur::orderBy('urutan')->get(['id', 'kode', 'nama']);
        $totalUnsur = $unsurs->count();
        $opdTotal = $opdId ? 1 : Opd::count();

        // 1a. Nama responden unik per OPD dan tahun (indeks
        // cee_jawaban_responden_unique), jadi jumlah responden dihitung per OPD.
        $respondenPerOpd = CeeJawaban::where('tahun_penilaian', $tahun)
            ->when($opdId, fn ($q) => $q->where('opd_id', $opdId))
            ->selectRaw('opd_id, count(distinct responden_nama) as jumlah')
            ->groupBy('opd_id')
            ->pluck('jumlah', 'opd_id');

        $jawaban = CeeJawaban::query()
            ->join('cee_pertanyaan', 'cee_pertanyaan.id', '=', 'cee_jawaban.cee_pertanyaan_id')
            ->where('cee_pertanyaan.aktif', true)
            ->where('cee_jawaban.tahun_penilaian', $tahun)
            ->when($opdId, fn ($q) => $q->where('cee_jawaban.opd_id', $opdId))
            ->selectRaw('cee_pertanyaan.cee_unsur_id as unsur_id, cee_jawaban.nilai as nilai, count(*) as jumlah')
            ->groupBy('cee_pertanyaan.cee_unsur_id', 'cee_jawaban.nilai')
            ->toBase()
            ->get();

        // 1b
        $kelemahan = CeeKelemahanDokumen::where('tahun_penilaian', $tahun)
            ->when($opdId, fn ($q) => $q->where('opd_id', $opdId))
            ->get(['opd_id', 'cee_unsur_id']);

        // 1c
        $simpulan = CeeSimpulan::where('tahun_penilaian', $tahun)
            ->when($opdId, fn ($q) => $q->where('opd_id', $opdId))
            ->get(['opd_id', 'cee_unsur_id', 'simpulan']);
        $kurang = $simpulan->where('simpulan', 'Kurang Memadai');
        $pasanganKurang = $kurang->map(fn ($s) => $s->opd_id.':'.$s->cee_unsur_id)->flip();

        // 1d. Hanya RTP untuk unsur yang memang Kurang Memadai; baris yang
        // tertinggal setelah simpulannya berubah menjadi Memadai tidak
        // dihitung sebagai pemenuhan.
        $rtp = CeeRtp::where('tahun_penilaian', $tahun)
            ->when($opdId, fn ($q) => $q->where('opd_id', $opdId))
            ->get(['opd_id', 'cee_unsur_id', 'tahun_realisasi_penyelesaian'])
            ->filter(fn ($r) => $pasanganKurang->has($r->opd_id.':'.$r->cee_unsur_id));

        $unsur = $unsurs->map(function ($u) use ($jawaban, $kelemahan, $simpulan, $rtp, $opdTotal) {
            $sebaran = $jawaban->where('unsur_id', $u->id)->pluck('jumlah', 'nilai');
            $s = $simpulan->where('cee_unsur_id', $u->id);
            $memadai = $s->where('simpulan', 'Memadai')->count();
            $kurangMemadai = $s->where('simpulan', 'Kurang Memadai')->count();

            return [
                'id' => $u->id,
                'kode' => $u->kode,
                'nama' => $u->nama,
                // Urutan skala Form 1a: 1 Sangat Tidak Setuju .. 4 Sangat Setuju.
                'jawaban' => array_map(fn ($nilai) => (int) ($sebaran[$nilai] ?? 0), [1, 2, 3, 4]),
                'kelemahan' => $kelemahan->where('cee_unsur_id', $u->id)->count(),
                'memadai' => $memadai,
                'kurang_memadai' => $kurangMemadai,
                'belum' => max(0, $opdTotal - $memadai - $kurangMemadai),
                'rtp_tersusun' => $rtp->where('cee_unsur_id', $u->id)->pluck('opd_id')->unique()->count(),
            ];
        })->values()->all();

        $totalJawaban = (int) $jawaban->sum('jumlah');
        $setuju = (int) $jawaban->whereIn('nilai', [3, 4])->sum('jumlah');
        $simpulanPerOpd = $simpulan->countBy('opd_id');

        return [
            'opd_total' => $opdTotal,
            'total_unsur' => $totalUnsur,
            'ringkasan' => [
                'responden' => (int) $respondenPerOpd->sum(),
                'opd_kuesioner' => $respondenPerOpd->filter()->count(),
                'persen_setuju' => $totalJawaban > 0 ? (int) round($setuju / $totalJawaban * 100) : null,
                'kelemahan' => $kelemahan->count(),
                'opd_kelemahan' => $kelemahan->pluck('opd_id')->unique()->count(),
                'unsur_kelemahan' => $kelemahan->pluck('cee_unsur_id')->unique()->count(),
                'opd_simpulan_lengkap' => $totalUnsur > 0 ? $simpulanPerOpd->filter(fn ($n) => $n >= $totalUnsur)->count() : 0,
                'unsur_disimpulkan' => $simpulan->count(),
                'unsur_kurang_memadai' => $kurang->count(),
                'rtp_tersusun' => $rtp->map(fn ($r) => $r->opd_id.':'.$r->cee_unsur_id)->unique()->count(),
                'rtp_baris' => $rtp->count(),
                'rtp_terealisasi' => $rtp->filter(fn ($r) => filled($r->tahun_realisasi_penyelesaian))->count(),
            ],
            'unsur' => $unsur,
        ];
    }

    // ── Seksi 3.1: Distribusi per Tingkatan ──────────────────────────────

    public function buildDistribusiTingkat(Collection $rows): array
    {
        return $rows->groupBy('tipe')->map(fn ($g, $tipe) => ['tingkat' => $tipe, 'jumlah' => $g->count()])->values()->all();
    }

    // ── Seksi 3.2: Distribusi per Kategori (Jenis Risiko) ────────────────

    // Halaman index per tingkat risiko — dipakai FE utk dialog rincian
    // risiko yg diklik dari daftar per kategori (list biasa, sama pola dgn
    // buildMatriksDetail()).
    private const URL_INDEX_BY_TIPE = [
        'Strategis Pemda' => '/irs_pemda',
        'Strategis OPD' => '/irs_pd',
        'Operasional OPD' => '/iro_pd',
    ];

    /** Label 'tipe' (dipakai widget) -> rtp_sumber_tipe (dipakai MonitoringRtp) — lihat lookupSkalaAktual(). */
    private const RTP_SUMBER_TIPE_BY_TIPE = [
        'Strategis Pemda' => 'irs_pemda',
        'Strategis OPD' => 'irs_pd',
        'Operasional OPD' => 'iro_pd',
    ];

    public function buildDistribusiKategori(Collection $rows): array
    {
        return $rows
            ->filter(fn ($r) => ! empty($r['jenis_risiko']))
            ->groupBy('jenis_risiko')
            ->map(fn ($g, $jenis) => [
                'kategori' => $jenis,
                'jumlah' => $g->count(),
                'risiko' => $g->map(fn ($r) => [
                    'id' => $r['id'],
                    'tipe' => $r['tipe'],
                    'opd_nama' => $r['owner_opd_nama'],
                    'uraian_risiko' => $r['uraian_risiko'],
                    'skala_risiko' => $r['skala_risiko'],
                    'rtp_terisi' => trim((string) ($r['rencana_tindak_pengendalian'] ?? '')) !== '',
                    'url' => $this->urlKeBarisRisiko($r['tipe'], $r['id'], $r['tahun'] ?? null),
                ])->values()->all(),
            ])
            ->sortByDesc('jumlah')
            ->values()
            ->take(10)
            ->all();
    }

    // ── Seksi 3.2b: Distribusi per Penyebab Risiko (7M+1E / PESTLE) ─────

    /** Kategori penyebab resmi — sama dengan lib/irs-reference-data.ts. */
    private const PENYEBAB_INTERNAL = ['Men', 'Machine', 'Method', 'Material', 'Money', 'Management', 'Measurement', 'Environment'];

    private const PENYEBAB_EKSTERNAL = ['Political', 'Economic', 'Social', 'Technological', 'Legal', 'Environmental'];

    /** Ejaan lama yang sudah tersimpan di data (lihat PENYEBAB_KATEGORI_ALIASES di FE). */
    private const PENYEBAB_ALIAS = ['Man' => 'Men'];

    /**
     * Kategori penyebab yang tertulis di "URAIAN PENYEBAB RISIKO", yang
     * disimpan form sebagai "Method - Int (uraian); Political - Eks (uraian)".
     * Satu risiko dihitung sekali per kategori walau kategori itu ditulis
     * dua kali. Kategori di luar daftar resmi diabaikan.
     *
     * @return list<array{kategori: string, kelompok: string}>
     */
    public function kategoriPenyebab(?string $uraian): array
    {
        $hasil = [];
        foreach (preg_split('/;/', (string) $uraian) ?: [] as $bagian) {
            if (! preg_match('/^\s*([A-Za-z]+)\s*-\s*(Int|Eks)\b\s*(.*)$/is', $bagian, $m)) {
                continue;
            }
            $nama = ucfirst(strtolower($m[1]));
            $nama = self::PENYEBAB_ALIAS[$nama] ?? $nama;
            $internal = strtolower($m[2]) === 'int';
            if (! in_array($nama, $internal ? self::PENYEBAB_INTERNAL : self::PENYEBAB_EKSTERNAL, true)) {
                continue;
            }
            // Uraian di dalam kurung: "Method - Int (uraian)" -> "uraian".
            $teks = trim((string) preg_replace('/^\((.*)\)$/s', '$1', trim($m[3])));
            $hasil[$nama] ??= ['kategori' => $nama, 'kelompok' => $internal ? 'Internal' : 'Eksternal', 'uraian' => []];
            if ($teks !== '') {
                $hasil[$nama]['uraian'][] = $teks;
            }
        }

        return array_values($hasil);
    }

    /**
     * Sebaran risiko per kategori penyebab — bentuk sama dengan
     * buildDistribusiKategori() supaya dialog daftar risikonya dipakai
     * bersama. Label memuat kelompoknya (mis. "Method (Internal)"). Semua
     * kategori yang terisi ditampilkan, paling banyak 14.
     */
    public function buildDistribusiPenyebab(Collection $rows): array
    {
        $kelompok = [];
        $tanpaKategori = [];
        foreach ($rows as $r) {
            $kategori = $this->kategoriPenyebab($r['uraian_penyebab'] ?? null);
            if ($kategori === []) {
                $teks = trim((string) ($r['uraian_penyebab'] ?? ''));
                $tanpaKategori[] = ['r' => $r, 'rincian' => $teks === '' ? [] : [$teks]];
            }
            foreach ($kategori as $k) {
                $label = "{$k['kategori']} ({$k['kelompok']})";
                $kelompok[$label]['kelompok'] = $k['kelompok'];
                // Hanya uraian penyebab kategori INI, bukan seluruh isian.
                $kelompok[$label]['rows'][] = ['r' => $r, 'rincian' => $k['uraian']];
            }
        }

        $hasil = collect($kelompok)->sortByDesc(fn ($g) => count($g['rows']));
        // Penyebab yang ditulis bebas tanpa kategori 7M+1E/PESTLE (data lama)
        // atau kosong — ditaruh paling bawah supaya jumlahnya tetap terlihat
        // dan PIC bisa membuka risikonya untuk dilengkapi.
        if ($tanpaKategori !== []) {
            $hasil->put('Belum dikategorikan', ['kelompok' => 'Belum', 'rows' => $tanpaKategori]);
        }

        return $hasil
            ->map(fn ($g, $label) => [
                'kategori' => $label,
                'kelompok' => $g['kelompok'],
                'satuan' => 'penyebab',
                'jumlah' => count($g['rows']),
                'risiko' => $this->daftarRisikoRincian($g['rows']),
            ])
            ->values()
            ->all();
    }

    // ── Seksi 3.2c: Distribusi per Respon Risiko RTP (AAMSA) ───────────────

    /** Respon risiko resmi — sama dengan RESPON_RISIKO_KATEGORI di FE. */
    private const RESPON_RISIKO = ['Avoid', 'Abate', 'Mitigate', 'Share/Transfer', 'Accept'];

    /**
     * Respon AAMSA yang tertulis di "RENCANA TINDAK PENGENDALIAN", disimpan
     * form sebagai "Abate (uraian); Mitigate (uraian)". Dipecah per titik koma
     * di luar kurung — uraian boleh berisi kurung sendiri — sama seperti
     * parseSegments() di components/ui/rtp-category-text.tsx.
     *
     * @return list<array{kategori: string, uraian: list<string>}>
     */
    public function kategoriRespon(?string $rtp): array
    {
        $bagian = [];
        $kedalaman = 0;
        $kini = '';
        foreach (mb_str_split(trim((string) $rtp)) as $ch) {
            if ($ch === '(') {
                $kedalaman++;
            } elseif ($ch === ')') {
                $kedalaman--;
            }
            if ($ch === ';' && $kedalaman === 0) {
                $bagian[] = trim($kini);
                $kini = '';

                continue;
            }
            $kini .= $ch;
        }
        $bagian[] = trim($kini);

        $hasil = [];
        foreach ($bagian as $b) {
            foreach (self::RESPON_RISIKO as $k) {
                $awal = "{$k} (";
                if ($b === $k) {
                    $hasil[$k] ??= ['kategori' => $k, 'uraian' => []];
                } elseif (str_starts_with($b, $awal) && str_ends_with($b, ')')) {
                    $hasil[$k] ??= ['kategori' => $k, 'uraian' => []];
                    $teks = trim(substr($b, strlen($awal), -1));
                    if ($teks !== '') {
                        $hasil[$k]['uraian'][] = $teks;
                    }
                }
            }
        }

        return array_values($hasil);
    }

    /**
     * Sebaran risiko per respon AAMSA pada RTP-nya — bentuk sama dengan
     * buildDistribusiPenyebab(). Urutan batang tetap A-A-M-S-A (bukan
     * menurut jumlah) supaya mudah dibandingkan antar tahun; disusul RTP yang
     * ditulis bebas tanpa respon, lalu risiko yang belum punya RTP.
     */
    public function buildDistribusiRespon(Collection $rows): array
    {
        $kelompok = array_fill_keys(self::RESPON_RISIKO, []);
        $tanpaKategori = [];
        $tanpaRtp = [];
        foreach ($rows as $r) {
            $teks = trim((string) ($r['rencana_tindak_pengendalian'] ?? ''));
            if ($teks === '' || $teks === '-') {
                $tanpaRtp[] = ['r' => $r, 'rincian' => []];

                continue;
            }
            $respon = $this->kategoriRespon($teks);
            if ($respon === []) {
                $tanpaKategori[] = ['r' => $r, 'rincian' => [$teks]];
            }
            foreach ($respon as $k) {
                $kelompok[$k['kategori']][] = ['r' => $r, 'rincian' => $k['uraian']];
            }
        }
        $kelompok = array_filter($kelompok);
        if ($tanpaKategori !== []) {
            $kelompok['Belum dikategorikan'] = $tanpaKategori;
        }
        if ($tanpaRtp !== []) {
            $kelompok['Belum ada RTP'] = $tanpaRtp;
        }

        return collect($kelompok)
            ->map(fn ($isi, $label) => [
                'kategori' => $label,
                'kelompok' => $label,
                'satuan' => 'respon',
                'jumlah' => count($isi),
                'risiko' => $this->daftarRisikoRincian($isi),
            ])
            ->values()
            ->all();
    }

    /** Daftar risiko untuk dialog widget, beserta rincian teks per risiko. */
    private function daftarRisikoRincian(array $isi): array
    {
        return collect($isi)->map(fn ($x) => [
            'id' => $x['r']['id'],
            'tipe' => $x['r']['tipe'],
            'opd_nama' => $x['r']['owner_opd_nama'],
            'uraian_risiko' => $x['r']['uraian_risiko'],
            'rincian' => $x['rincian'],
            'skala_risiko' => $x['r']['skala_risiko'],
            'rtp_terisi' => trim((string) ($x['r']['rencana_tindak_pengendalian'] ?? '')) !== '',
            'url' => $this->urlKeBarisRisiko($x['r']['tipe'], $x['r']['id'], $x['r']['tahun'] ?? null),
        ])->values()->all();
    }

    // ── Seksi 3.3: Inheren vs Residual ───────────────────────────────────

    /**
     * Hanya baris yg skala inherennya SUDAH diisi PIC (opsional) — lihat
     * migrasi kolom inheren. SELURUH baris yg memenuhi syarat ditampilkan
     * (bukan dipotong ->take(N)) — chart-nya scrollable di FE supaya tidak
     * ada data yg tersembunyi tanpa keterangan. Diurut DESC berdasarkan gap
     * (skala_inheren - skala_residual) — gap terbesar di atas berarti
     * pengendalian PALING efektif menurunkan risiko, jadi widget ini
     * langsung terbaca sbg "ranking efektivitas pengendalian", bukan
     * sekadar daftar risiko.
     *
     * skala_target/skala_aktual DISERTAKAN (bisa null, opsional) supaya
     * widget menampilkan siklus PENUH 4-skor COSO ERM (inherent -> residual
     * -> target/appetite -> monitoring reassessment), bukan cuma 2 titik
     * pertama — Target = sasaran ditetapkan di Form Input Risiko, Aktual =
     * hasil monitoring RTP (nilai TERTINGGI/worst-case antar RTP risiko
     * ini, lihat lookupSkalaAktual di collectRiskRows()).
     */
    public function buildInherenResidual(Collection $rows): array
    {
        return $rows
            ->filter(fn ($r) => $r['skala_risiko_inheren'] !== null && $r['skala_risiko'] !== null)
            ->map(fn ($r) => [
                'id' => $r['id'],
                'tipe' => $r['tipe'],
                'opd_nama' => $r['owner_opd_nama'],
                'kode_risiko' => $r['kode_risiko'],
                'uraian_risiko' => Str::limit($r['uraian_risiko'], 60),
                'skala_inheren' => $r['skala_risiko_inheren'],
                'skala_residual' => $r['skala_risiko'],
                'skala_target' => $r['skala_risiko_target'],
                'skala_aktual' => $r['skala_risiko_aktual'],
                'rtp_terisi' => trim((string) ($r['rencana_tindak_pengendalian'] ?? '')) !== '',
                'url' => $this->urlKeBarisRisiko($r['tipe'], $r['id'], $r['tahun'] ?? null),
            ])
            ->sortByDesc(fn ($r) => $r['skala_inheren'] - $r['skala_residual'])
            ->values()
            ->all();
    }

    // ── Seksi 4.1: Daftar Risiko Prioritas ───────────────────────────────

    /**
     * SELURUH risiko prioritas ditampilkan (bukan dipotong ->take(8)) —
     * list-nya scrollable di FE, sama pola dgn buildInherenResidual(),
     * supaya tidak ada risiko prioritas yg tersembunyi tanpa keterangan.
     */
    public function buildRisikoPrioritas(Collection $rows, int $ambangTinggi): array
    {
        return $rows
            ->filter(fn ($r) => $this->riskRef->adalahRisikoPrioritas($r['skala_risiko'] ?? null))
            ->sortByDesc('skala_risiko')
            ->map(fn ($r) => [
                'id' => $r['id'],
                'tipe' => $r['tipe'],
                'opd_nama' => $r['opd_nama'],
                'kode_risiko' => $r['kode_risiko'],
                'uraian_risiko' => $r['uraian_risiko'],
                'skala_risiko' => $r['skala_risiko'],
                'rtp_status' => trim((string) ($r['rencana_tindak_pengendalian'] ?? '')) !== '' ? 'RTP Tersusun' : 'Belum RTP',
                'rtp_terisi' => trim((string) ($r['rencana_tindak_pengendalian'] ?? '')) !== '',
                'url' => $this->urlKeBarisRisiko($r['tipe'], $r['id'], $r['tahun'] ?? null),
            ])
            ->values()
            ->all();
    }

    // ── Seksi 4.2: Tren Skala Risiko per Tahun ───────────────────────────

    /**
     * Tren TAHUNAN (bukan triwulanan) — TRIWULAN pada IRS/IRO berarti
     * target penyelesaian RTP, bukan waktu penilaian, jadi tidak representatif
     * dipakai sbg sumbu tren "kapan risiko dinilai". TAHUN DINILAI RISIKO
     * adalah satu2nya dimensi waktu yg konsisten across 3 tabel utk tren ini.
     */
    /**
     * Angka skala mentah (BUKAN kode_risiko/nomor_urut) utk 1 tahun, dari
     * ketiga tabel risiko — dipakai KHUSUS oleh 2 widget tren 5-tahun
     * (buildTrenTahunan/buildTrenEfektivitasPengendalian), yg cuma butuh
     * angka agregat, TIDAK butuh kode_risiko per baris (beda dari widget
     * lain yg lewat rowsForTahun()/collectRiskRows(), yg WAJIB menghitung
     * nomorUrutFor() lintas-OPD dulu spy kode_risiko konsisten dgn Form
     * Cetak). Query SELECT kolom skala saja (tanpa eager-load user.opd,
     * tanpa proyeksi kode_risiko) — jauh lebih ringan drpd rowsForTahun()
     * utk kebutuhan tren yg cuma menghitung/rata-rata skala, ditemukan
     * lewat audit performa 2026-07-26 (Dashboard mulai terasa lambat).
     */
    private function skalaRowsForTren(int $tahun, ?int $opdId): Collection
    {
        $key = $tahun.':'.($opdId ?? 'all');
        if (isset($this->skalaRowsCache[$key])) {
            return $this->skalaRowsCache[$key];
        }

        $kolom = ['id', 'user_id', 'URAIAN RISIKO', 'SKALA RISIKO', 'SKALA RISIKO INHEREN', 'SKALA RISIKO TARGET'];

        $scopeOpd = fn ($q) => $opdId ? $q->whereHas('user', fn ($u) => $u->where('opd_id', $opdId)) : $q;

        $ambil = fn (string $model, string $rtpSumberTipe) => $scopeOpd($model::where('TAHUN DINILAI RISIKO', (string) $tahun))
            ->select($kolom)
            ->get()
            ->filter(fn ($r) => trim((string) $r->{'URAIAN RISIKO'}) !== '')
            ->map(fn ($r) => [
                'id' => $r->id,
                'rtp_sumber_tipe' => $rtpSumberTipe,
                'skala_risiko' => $r->{'SKALA RISIKO'} ? (int) $r->{'SKALA RISIKO'} : null,
                'skala_risiko_inheren' => $r->{'SKALA RISIKO INHEREN'} ? (int) $r->{'SKALA RISIKO INHEREN'} : null,
                'skala_risiko_target' => $r->{'SKALA RISIKO TARGET'} ? (int) $r->{'SKALA RISIKO TARGET'} : null,
            ]);

        $rows = $ambil(IrsPemda::class, 'irs_pemda')
            ->concat($ambil(IrsPd::class, 'irs_pd'))
            ->concat($ambil(IroPd::class, 'iro_pd'));

        // Skala Aktual (monitoring_rtp) — sama pola worst-case/max dgn
        // collectRiskRows(), tapi HANYA utk id yg relevan tahun ini
        // (bukan seluruh tabel monitoring_rtp tahun tsb).
        $ids = $rows->groupBy('rtp_sumber_tipe')->map(fn ($g) => $g->pluck('id'));
        $skalaAktualMax = MonitoringRtp::where('tahun_penilaian', $tahun)
            ->whereNotNull('skala_risiko_aktual')
            ->where(function ($q) use ($ids) {
                foreach ($ids as $tipe => $idList) {
                    $q->orWhere(fn ($qq) => $qq->where('rtp_sumber_tipe', $tipe)->whereIn('rtp_sumber_id', $idList));
                }
            })
            ->get(['rtp_sumber_tipe', 'rtp_sumber_id', 'skala_risiko_aktual'])
            ->groupBy(fn ($m) => $m->rtp_sumber_tipe.':'.$m->rtp_sumber_id)
            ->map(fn ($g) => $g->max('skala_risiko_aktual'));

        return $this->skalaRowsCache[$key] = $rows->map(fn ($r) => [
            ...$r,
            'skala_risiko_aktual' => $skalaAktualMax->get("{$r['rtp_sumber_tipe']}:{$r['id']}"),
        ])->values();
    }

    public function buildTrenTahunan(?int $opdId, int $tahunAktif): array
    {
        $tahunList = range($tahunAktif - 4, $tahunAktif);
        // Dua level teratas tabel Level Risiko (rentang tertinggi). Dulu dicari
        // lewat label "Sangat Tinggi"/"Tinggi", sehingga level yang diganti
        // namanya di Keterangan Pendukung diam-diam jatuh ke angka cadangan.
        $teratas = $this->duaLevelTeratas();
        $ambangSangatTinggi = $teratas->get(0)?->skala_min ?? 20;
        $ambangTinggi = $teratas->get(1)?->skala_min ?? 16;

        return collect($tahunList)->map(function ($tahun) use ($opdId, $ambangSangatTinggi, $ambangTinggi) {
            $rows = $this->skalaRowsForTren($tahun, $opdId);

            return [
                'tahun' => $tahun,
                'sangat_tinggi' => $rows->filter(fn ($r) => ($r['skala_risiko'] ?? 0) >= $ambangSangatTinggi)->count(),
                'tinggi' => $rows->filter(fn ($r) => ($r['skala_risiko'] ?? 0) >= $ambangTinggi && ($r['skala_risiko'] ?? 0) < $ambangSangatTinggi)->count(),
            ];
        })->values()->all();
    }

    /**
     * Nama dan warna dua deret grafik Tren Level Risiko, dari dua level
     * teratas tabel Level Risiko — kunci datanya tetap 'sangat_tinggi' dan
     * 'tinggi' (lihat buildTrenTahunan()).
     *
     * @return list<array{kunci: string, label: string, warna_class: ?string}>
     */
    public function seriTrenTahunan(): array
    {
        $teratas = $this->duaLevelTeratas();

        return [
            ['kunci' => 'sangat_tinggi', 'label' => $teratas->get(0)?->label ?? 'Sangat Tinggi', 'warna_class' => $teratas->get(0)?->warna_class],
            ['kunci' => 'tinggi', 'label' => $teratas->get(1)?->label ?? 'Tinggi', 'warna_class' => $teratas->get(1)?->warna_class],
        ];
    }

    private function duaLevelTeratas(): Collection
    {
        return $this->riskRef->riskLevelsOrdered()->sortByDesc('skala_min')->values();
    }

    /**
     * OPD Ambang gap dianggap "signifikan" (pengendalian benar2 berdampak,
     * bukan cuma tercatat di kertas) — selisih skala_inheren - skala_residual
     * >= ambang ini. 5 dipilih krn skala minimum yg mungkin (band terendah
     * ke band berikutnya pada matriks 5x5 Perdep, lihat RiskMatrixCell)
     * umumnya beda >=4-5 poin; nilai ini murni ambang tampilan dashboard,
     * bukan ketentuan Perdep — bisa disesuaikan tanpa mengubah data.
     */
    private const GAP_SIGNIFIKAN_MINIMAL = 5;

    /**
     * Tren efektivitas pengendalian per tahun — 2 ukuran saling melengkapi:
     * 'rata_rata_gap' (BESARAN: seberapa besar rata2 penurunan skala risiko
     * dari Inheren ke Sisa Risiko) dan 'persen_gap_signifikan' (CAKUPAN:
     * berapa persen risiko yg gap-nya >= GAP_SIGNIFIKAN_MINIMAL, bukan
     * cuma didongkrak segelintir risiko besar). HANYA risiko yg py kedua
     * skala terisi yg dihitung (sama basis dgn buildInherenResidual()) —
     * risiko yg blm py Skala Inheren tidak bisa dinilai efektivitasnya.
     *
     * 'rata_rata_deviasi_target' — metrik BARU pelengkap siklus 4-skor COSO
     * ERM (Review Risk & Performance): seberapa jauh Aktual (hasil nyata
     * monitoring) MELESET dari Target (sasaran RTP yg direncanakan) —
     * Aktual - Target, RATA-RATA dari risiko yg SUDAH py keduanya terisi.
     * Positif = RTP rata2 tidak seefektif rencana (insight utama); negatif/
     * nol = RTP rata2 mencapai atau melampaui target. HANYA dihitung dari
     * subset risiko yg py Target DAN Aktual sekaligus (biasanya subset
     * lebih kecil dari total_dinilai, krn Aktual baru terisi belakangan
     * saat monitoring Form 9 berjalan) — 'total_dinilai_target_aktual'
     * dilaporkan terpisah supaya FE bisa menandai kalau sampelnya kecil.
     */
    public function buildTrenEfektivitasPengendalian(?int $opdId, int $tahunAktif): array
    {
        $tahunList = range($tahunAktif - 4, $tahunAktif);

        return collect($tahunList)->map(function ($tahun) use ($opdId) {
            $rows = $this->skalaRowsForTren($tahun, $opdId)
                ->filter(fn ($r) => $r['skala_risiko_inheren'] !== null && $r['skala_risiko'] !== null);

            $totalDinilai = $rows->count();
            $gapSignifikanCount = $rows->filter(fn ($r) => ($r['skala_risiko_inheren'] - $r['skala_risiko']) >= self::GAP_SIGNIFIKAN_MINIMAL)->count();

            $rowsTargetAktual = $rows->filter(fn ($r) => $r['skala_risiko_target'] !== null && $r['skala_risiko_aktual'] !== null);
            $totalTargetAktual = $rowsTargetAktual->count();

            return [
                'tahun' => $tahun,
                'rata_rata_gap' => $totalDinilai > 0
                    ? round($rows->avg(fn ($r) => $r['skala_risiko_inheren'] - $r['skala_risiko']), 1)
                    : null,
                'persen_gap_signifikan' => $totalDinilai > 0 ? round(($gapSignifikanCount / $totalDinilai) * 100, 2) : null,
                'total_dinilai' => $totalDinilai,
                'rata_rata_deviasi_target' => $totalTargetAktual > 0
                    ? round($rowsTargetAktual->avg(fn ($r) => $r['skala_risiko_aktual'] - $r['skala_risiko_target']), 1)
                    : null,
                'total_dinilai_target_aktual' => $totalTargetAktual,
            ];
        })->values()->all();
    }

    // ── Seksi 5.1: Ranking Eksposur per OPD (Admin/Super Admin saja) ─────

    /**
     * OPD dgn risiko teridentifikasi < ambang ini ditandai 'sampel_kecil'
     * (BUKAN dikecualikan) — skor_rata_rata dari 1-2 baris risiko gampang
     * menyesatkan (mis. 1 risiko skala 25 -> rata2 25, "terlihat" lebih
     * berisiko dari OPD dgn 30 risiko rata2 18 yg sebenarnya eksposur
     * total-nya jauh lebih besar). Frontend menampilkan badge peringatan,
     * bukan menyembunyikan barisnya. Sejak skor_total (Σ skala) jadi dasar
     * urutan utama, flag ini kurang relevan utk sort (OPD sampel kecil
     * otomatis py skor_total kecil), tapi tetap dipertahankan sbg info —
     * skor_rata_rata rendah/tinggi dari sampel kecil tetap patut diberi
     * catatan kehati-hatian saat dibaca manusia.
     */
    private const RANKING_SAMPEL_MINIMAL = 5;

    /**
     * Dasar urutan: skor_total = Σ skala_risiko seluruh baris risiko OPD
     * (bukan rata-rata) — supaya OPD dgn BANYAK risiko sedang (eksposur
     * total besar) tidak kalah prioritas dari OPD ber-1-2 risiko tinggi
     * tapi eksposur totalnya kecil. Relevan sbg salah satu input penyusunan
     * PKPT berbasis risiko: total eksposur mencerminkan seberapa besar
     * "beban risiko" yg ditanggung OPD tsb secara keseluruhan, bukan cuma
     * seberapa parah risiko terburuknya. skor_rata_rata & risiko_tinggi
     * tetap disertakan sbg info pendamping (bukan dasar urutan lagi).
     */
    public function buildRankingOpd(int $tahun): array
    {
        $rows = $this->rowsForTahun($tahun, null);
        $ambangTinggi = $this->riskRef->ambangSeleraRisiko();

        return $rows
            ->filter(fn ($r) => $r['opd_id'] !== null)
            ->groupBy('opd_id')
            ->map(function ($g, $opdId) {
                return [
                    'opd_id' => (int) $opdId,
                    'opd_nama' => $g->first()['owner_opd_nama'],
                    'total_risiko' => $g->count(),
                    'risiko_tinggi' => $g->filter(fn ($r) => $this->riskRef->adalahRisikoPrioritas($r['skala_risiko'] ?? null))->count(),
                    // Σ skala_risiko — baris tanpa skala terisi (null,
                    // belum dianalisis) dihitung 0, tidak menambah eksposur
                    // (bukan dikecualikan dari grup, supaya total_risiko
                    // tetap menghitung SEMUA baris teridentifikasi).
                    'skor_total' => (int) $g->sum(fn ($r) => $r['skala_risiko'] ?? 0),
                    // avg() bisa null kalau SEMUA baris grup ini belum py
                    // skala_risiko terisi (baru sebatas identifikasi, belum
                    // dianalisis) — round(null) deprecated di PHP 8.4.
                    'skor_rata_rata' => $g->avg('skala_risiko') !== null ? round($g->avg('skala_risiko'), 1) : null,
                    'sampel_kecil' => $g->count() < self::RANKING_SAMPEL_MINIMAL,
                ];
            })
            // Urutkan murni berdasar skor_total tertinggi — skor ini SUDAH
            // otomatis merefleksikan jumlah & keparahan risiko sekaligus
            // (OPD sampel kecil dgn 1 risiko skala 25 -> skor_total 25, kalah
            // dari OPD 30 risiko rata2 18 -> skor_total 540), jadi tidak lagi
            // butuh sort 2 tingkat (grup sampel_kecil dulu) spt sebelumnya.
            // TIDAK dipotong ->take(10) — widget ini relevan sbg salah satu
            // dasar penyusunan PKPT berbasis risiko, yg butuh SELURUH OPD
            // terurut (bukan hanya 10 teratas) supaya bisa jadi basis
            // prioritas objek audit tahunan yg lengkap.
            ->sortByDesc('skor_total')
            ->values()
            ->all();
    }

    // ── Seksi 5.2: Log Kejadian Risiko ────────────────────────────────────

    /**
     * Gabungan Form 10 (kertas kerja resmi) + Lapor Kejadian Risiko
     * (laporan publik), diurutkan waktu terbaru — DEDUP via
     * laporan_kejadian_id: laporan warga yg sudah "naik status" jadi Form
     * 10 (lihat jembatan Lapor Risiko <-> Form 10, PencatatanKejadianRisiko
     * ::laporan_kejadian_id) HANYA muncul SEKALI sbg entri Form 10, bukan
     * dobel (dulu kejadian nyata yg sama bisa muncul 2x tanpa keterkaitan
     * apa pun antara kedua entrinya).
     *
     * SELURUH kejadian dikembalikan (bukan ->take(10)) — field 'kategori'
     * ('warga' vs 'internal') dipakai FE utk filter toggle, list-nya
     * scrollable, sama pola dgn buildRisikoPrioritas()/buildInherenResidual().
     * Membatasi 10 gabungan sebelumnya bisa bikin salah satu kategori
     * tampil kosong/sedikit hanya krn kalah bersaing masuk 10 besar
     * gabungan, bukan krn datanya memang sedikit.
     */
    public function buildLogKejadian(?int $opdId): array
    {
        $pencatatan = PencatatanKejadianRisiko::with('opd')
            ->whereNotNull('tanggal_terjadi')
            ->when($opdId, fn ($q) => $q->where('opd_id', $opdId))
            ->orderByDesc('tanggal_terjadi')
            ->get()
            ->map(fn ($p) => [
                'sumber' => $p->laporan_kejadian_id ? 'Form 10 (dari Laporan Warga)' : 'Form 10',
                'kategori' => $p->laporan_kejadian_id ? 'warga' : 'internal',
                'tanggal' => $p->tanggal_terjadi?->format('Y-m-d'),
                'opd_nama' => $p->opd?->nama ?? '-',
                'uraian' => Str::limit($p->dampak_saat_kejadian ?? $p->sebab_saat_kejadian ?? '-', 80),
            ]);

        $laporanIdsSudahDicatat = PencatatanKejadianRisiko::whereNotNull('laporan_kejadian_id')
            ->pluck('laporan_kejadian_id');

        $laporan = LaporanKejadianRisiko::with('opd')
            ->whereNotIn('id', $laporanIdsSudahDicatat)
            ->when($opdId, fn ($q) => $q->where('opd_id', $opdId))
            ->orderByDesc('waktu_kejadian')
            ->get()
            ->map(fn ($l) => [
                'sumber' => 'Lapor Kejadian',
                'kategori' => 'warga',
                'tanggal' => $l->waktu_kejadian?->format('Y-m-d'),
                'opd_nama' => $l->opd?->nama ?? '-',
                'uraian' => Str::limit($l->kejadian, 80),
                'status' => $l->status,
            ]);

        return $pencatatan->concat($laporan)
            ->sortByDesc('tanggal')
            ->values()
            ->all();
    }

    /**
     * Jadwal penyelenggaraan penilaian Risiko untuk tahun berjalan.
     *
     * Dibaca dari Arahan dan Kebijakan Penilaian Risiko yang DITETAPKAN Bupati
     * (lihat ArahanPenilaianRisiko) — bukan dikarang aplikasi. Perdep PPKD
     * 4/2019 Lampiran 3 dan 4 memuat contoh Surat Edaran yang menetapkan
     * tahapan beserta tenggatnya; di sinilah tahapan itu ditagihkan.
     *
     * Arahan berstatus draf sengaja tidak terbaca (lihat scope berlakuPada),
     * sebab menagih OPD atas sesuatu yang belum ditetapkan Bupati sama saja
     * dengan mengarang jadwal.
     *
     * TIDAK di-scope per-OPD: arahan berlaku bagi seluruh Pemerintah Kabupaten
     * Aceh Barat, jadi PIC dan Admin melihat tenggat yang sama persis.
     */
    public function buildJadwalPenilaian(int $tahun): array
    {
        $arahan = ArahanPenilaianRisiko::berlakuPada($tahun)
            ->with('tahapan')
            // Arahan 1 tahunan didahulukan atas yang 5 tahunan: yang tahunan
            // memuat tanggal konkret, sedangkan yang lima tahunan biasanya
            // hanya kerangka periodenya.
            ->orderByRaw("CASE WHEN jenis = '1_tahunan' THEN 0 ELSE 1 END")
            ->orderByDesc('tahun_mulai')
            ->get();

        $sekarang = now();

        return $arahan->map(fn ($a) => [
            'id' => $a->id,
            'jenis' => $a->jenis,
            'jenis_label' => ArahanPenilaianRisiko::JENIS_LABEL[$a->jenis] ?? $a->jenis,
            'tahun_mulai' => $a->tahun_mulai,
            'tahun_selesai' => $a->tahun_selesai,
            'nomor_se' => $a->nomor_se,
            'tanggal_se' => $a->tanggal_se?->toDateString(),
            'catatan' => $a->catatan,
            'tahapan' => $a->tahapan->map(fn ($t) => [
                'id' => $t->id,
                'tahapan' => $t->tahapan,
                'dokumen_pemicu' => $t->dokumen_pemicu,
                'tanggal_mulai' => $t->tanggal_mulai?->toDateString(),
                'tanggal_selesai' => $t->tanggal_selesai?->toDateString(),
                'pelaksana' => $t->pelaksana,
                'keluaran' => $t->keluaran,
                'keadaan' => $t->keadaan($sekarang),
            ])->values()->all(),
        ])->values()->all();
    }

    // ── Seksi 6.1: Kepatuhan Form 8/9/10 per OPD ─────────────────────────

    /**
     * "Lengkap" = OPD sudah punya RTP prioritas & seluruhnya sudah
     * dilengkapi Form 8/9 (MonitoringRtp) DAN sudah ada minimal 1 baris
     * Form 10 (PencatatanKejadianRisiko) utk tahun ybs — proxy realistis
     * dari kelengkapan data existing (Perdep tidak punya kolom
     * due_date/submitted_at eksplisit utk dibandingkan).
     */
    public function buildKepatuhan(int $tahun, ?int $opdId, Collection $opdIdsWithRiskRows): array
    {
        $opds = $opdId ? Opd::where('id', $opdId)->get() : Opd::orderBy('nama')->get();

        $monitoringCounts = MonitoringRtp::where('tahun_penilaian', $tahun)
            ->selectRaw('opd_id, count(*) as jumlah')->groupBy('opd_id')->pluck('jumlah', 'opd_id');
        $pencatatanCounts = PencatatanKejadianRisiko::where('tahun_penilaian', $tahun)
            ->selectRaw('opd_id, count(*) as jumlah')->groupBy('opd_id')->pluck('jumlah', 'opd_id');

        return $opds->map(function ($opd) use ($monitoringCounts, $pencatatanCounts, $opdIdsWithRiskRows) {
            $adaMonitoring = ($monitoringCounts[$opd->id] ?? 0) > 0;
            $adaPencatatan = ($pencatatanCounts[$opd->id] ?? 0) > 0;

            // OPD tanpa risiko teridentifikasi sama sekali di tahun ini
            // tidak punya kewajiban Form 8/9/10 utk dinilai — N/A, bukan
            // 'belum' (yg menyiratkan pelanggaran kepatuhan yg tidak nyata).
            if (! $opdIdsWithRiskRows->contains($opd->id)) {
                $status = 'n/a';
            } else {
                $status = $adaMonitoring && $adaPencatatan ? 'lengkap' : (($adaMonitoring || $adaPencatatan) ? 'sebagian' : 'belum');
            }

            return [
                'opd_id' => $opd->id,
                'opd_nama' => $opd->nama,
                'status' => $status,
                'monitoring_terisi' => $monitoringCounts[$opd->id] ?? 0,
                'pencatatan_terisi' => $pencatatanCounts[$opd->id] ?? 0,
            ];
        })->values()->all();
    }

    // ── Seksi 6.2: Activity Feed ──────────────────────────────────────────

    /**
     * PIC biasa hanya lihat aktivitas yg causer-nya diri sendiri ATAU
     * causer dari OPD yg sama (scoped) — Admin/Super Admin lihat semua,
     * sama filosofi kepemilikan data dgn seluruh app.
     *
     * Dibatasi 200 terbaru (BUKAN seluruh 1900+ baris activity_log — tabel
     * ini tumbuh terus & tidak ada batas alami sprt risiko/OPD) supaya FE
     * tetap ringan; cukup luas utk filter user/aksi/jenis data yg wajar
     * dipakai sehari-hari. List-nya scrollable di FE, sama pola dgn widget
     * lain, TIDAK dipotong tanpa keterangan.
     */
    private const ACTIVITY_FEED_LIMIT = 200;

    public function buildActivityFeed(?int $opdId, bool $isAdmin): array
    {
        $query = Activity::with('causer')->latest()->limit(self::ACTIVITY_FEED_LIMIT);

        if (! $isAdmin && $opdId) {
            $userIdsSameOpd = User::where('opd_id', $opdId)->pluck('id');
            $query->whereIn('causer_id', $userIdsSameOpd)->where('causer_type', User::class);
        }

        return $query->get()->map(function ($a) {
            // description Spatie berformat "{aksi} {Model}" (mis. "updated
            // IrsPemda") — pecah kata pertama sbg jenis aksi utk filter FE,
            // sisanya (subjek) sudah tersedia dari class_basename terpisah.
            preg_match('/^(\w+)/', $a->description ?? '', $m);

            return [
                'deskripsi' => $a->description,
                'aksi' => $m[1] ?? null,
                'causer_nama' => $a->causer?->name ?? $a->causer?->username ?? 'Sistem',
                'subjek' => class_basename($a->subject_type ?? ''),
                'waktu' => $a->created_at?->diffForHumans(),
                'waktu_iso' => $a->created_at?->toIso8601String(),
            ];
        })->values()->all();
    }
}

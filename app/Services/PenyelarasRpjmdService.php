<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Menyelaraskan 1a KRS Pemda dengan RPJMD versi final (versi 13) beserta semua
 * yang bergantung padanya. Keputusan pemilik 4 Desember 2026: "RPJM V13 versi
 * final, selaraskan seluruhnya", termasuk KRS PD/KRO PD semua OPD mengikuti
 * penggolongan prioritas yang baru (aturan 28 November 2026).
 *
 * Urutannya:
 *  1. Teks Sasaran RPJMD lama diganti teks V13 di setiap rujukannya: risiko
 *     IRS Pemda, KRS PD, dan salinan di area pengawasan PKPT.
 *  2. Baris 1a disamakan dengan baris target menurut urutannya: baris target
 *     ke-i menempati ID hidup terkecil ke-i, sisanya ditambah di belakang, dan
 *     ID hidup yang tidak terpakai dihapus lunak ke Data Terhapus. Rujukan
 *     PKPT dipindah ke baris pertama program yang sama, atau dikosongkan bila
 *     programnya tidak ada lagi di RPJMD.
 *  3. KRS PD 2025-2029 dan KRO PD 2026 mengikuti penggolongan baru. Program
 *     yang menjadi non-prioritas dilepas dari sasarannya, dengan baris penanda
 *     bila seluruh program satu Sasaran PD terlepas (sama seperti migrasi
 *     2026_11_28_000003). Program yang menjadi prioritas disambung kembali dari
 *     data Renstra/P-Renja asal (konteks2026.json), memakai tulisan Tujuan dan
 *     Sasaran PD yang sudah dipakai OPD itu supaya simpulnya tidak pecah. Baris
 *     penanda yang tidak diperlukan lagi dihapus lunak.
 *  4. Simpul yang tetap pecah lintas tahun disatukan dengan aturan migrasi
 *     2026_11_28_000004 (PenyatuSimpulHierarkiService). Contohnya Sasaran
 *     Renstra KRO 2025 isian OPD yang berpenomoran ("1.2 Teratasinya ...")
 *     berdampingan dengan baris 2026 yang baru disambung.
 *  5. Tabel gabungan dibangun ulang, tidak ditambal (aturan keras #6).
 *
 * Penulisan memakai query builder tanpa observer per baris; satu entri log
 * aktivitas merangkum seluruh perubahan.
 */
class PenyelarasRpjmdService
{
    /** Kolom 1a KRS Pemda yang disamakan dengan baris target. */
    public const KOLOM_1A = [
        'VISI', 'MISI', 'TUJUAN RPJMD', 'IK TUJUAN RPJMD', 'BASELINE IK TUJUAN RPJMD', 'TARGET IK TUJUAN RPJMD',
        'SATUAN IK TUJUAN RPJMD', 'OPD IK TUJUAN RPJMD', 'SASARAN RPJMD', 'IK SASARAN RPJMD', 'BASELINE IK SASARAN RPJMD',
        'TARGET IK SASARAN RPJMD', 'SATUAN IK SASARAN RPJMD', 'PERIODE PENILAIAN', 'OPD IK SASARAN RPJMD',
        'PROGRAM PRIORITAS', 'OUTCOME PROGRAM PRIORITAS', 'IK PROGRAM', 'BASELINE IK PROGRAM', 'TARGET IK PROGRAM',
        'SATUAN IK PROGRAM', 'OPD IK PROGRAM', 'OPD PENANGGUNGJAWAB PROGRAM',
    ];

    /** Kolom KRS PD yang dikosongkan saat program dilepas dari sasarannya (aturan 28 November 2026). */
    public const KOLOM_SASARAN_PD = [
        'SASARAN RPJMD',
        'TUJUAN STRATEGIS PD', 'IK TUJUAN STRATEGIS PD', 'BASELINE IK TUJUAN STRATEGIS PD', 'TARGET IK TUJUAN STRATEGIS PD', 'SATUAN IK TUJUAN STRATEGIS PD',
        'SASARAN STRATEGIS PD', 'IK SASARAN STRATEGIS PD', 'BASELINE IK SASARAN STRATEGIS PD', 'TARGET IK SASARAN STRATEGIS PD', 'SATUAN IK SASARAN STRATEGIS PD',
    ];

    private const KOLOM_OPD_PD = 'OPD PENANGGUNG JAWAB KEGIATAN';

    /**
     * Simpul yang disatukan sesudah penyambungan: daftar migrasi 2026_11_28_000004 ditambah
     * Program PD di KRO, yang kini bisa bertemu tulisan lain di bawah Sasaran Renstra yang sama.
     * Induk lebih dulu daripada anaknya.
     */
    private const SIMPUL = [
        ['tbl_krs_pd', 'SASARAN STRATEGIS PD', 'TUJUAN STRATEGIS PD'],
        ['tbl_krs_pd', 'PROGRAM PD', 'SASARAN STRATEGIS PD'],
        ['tbl_krs_pd', 'KEGIATAN PD', 'PROGRAM PD'],
        ['tbl_kro_pd', 'SASARAN RENSTRA', null],
        ['tbl_kro_pd', 'PROGRAM PD', 'SASARAN RENSTRA'],
        ['tbl_kro_pd', 'KEGIATAN PD', 'PROGRAM PD'],
    ];

    /** @var array<string, int> */
    private array $hitung = [];

    /**
     * @param  list<array<string, string|null>>  $target  baris 1a target (database/seeders/data/krs_pemda_rpjmd.php)
     * @param  array<string, string>  $petaSasaran  teks Sasaran RPJMD lama => teks V13
     * @param  array<string, mixed>|null  $konteksPd  isi konteks2026.json; null = penyambungan kembali dilewati
     * @return array<string, int>
     */
    public function selaraskan(array $target, array $petaSasaran, ?array $konteksPd): array
    {
        $this->hitung = [];
        $peta = $this->petaKunci($petaSasaran);

        DB::transaction(function () use ($target, $peta, $konteksPd) {
            $lama = $this->golongan(DB::table('tbl_krs_pemda')->whereNull('deleted_at')
                ->get(['SASARAN RPJMD', 'PROGRAM PRIORITAS'])->map(fn ($r) => (array) $r)->all());

            $this->gantiTeksSasaran($peta);
            $this->samakan1a($target);

            $baru = $this->golongan($target);
            $jadiNon = array_intersect_key($lama['prioritas'], $baru['non']);
            $jadiPrioritas = array_intersect_key($lama['non'], $baru['prioritas']);
            $this->hitung['program_jadi_non_prioritas'] = count($jadiNon);
            $this->hitung['program_jadi_prioritas'] = count($jadiPrioritas);

            $this->lepaskanPd($jadiNon);
            if ($konteksPd !== null) {
                $this->sambungkanPd($jadiPrioritas, $peta, $konteksPd);
            }

            foreach (app(PenyatuSimpulHierarkiService::class)->satukan(self::SIMPUL) as $kolom => $n) {
                $this->hitung["simpul_disatukan:{$kolom}"] = $n;
            }
        });

        app(KrsIrsSyncService::class)->syncNow();
        app(KrsIrsPdSyncService::class)->syncNow();
        app(KroIroPdSyncService::class)->syncNow();

        activity('global')->withProperties($this->hitung)
            ->log('1a KRS Pemda diselaraskan dengan RPJMD versi final V13; KRS PD/KRO PD mengikuti penggolongan prioritas yang baru');

        return $this->hitung;
    }

    // ───────────────────────────────────────────── kunci pencocokan

    /** Kunci teks seperti migrasi 2026_11_28_000003: tanpa awalan penomoran, huruf kecil, spasi tunggal. */
    public static function kunci(?string $teks): string
    {
        $teks = preg_replace('/^(?:[A-Za-z]+\s+){1,3}\d+(?:\.\d+)*\s*:\s*/s', '', trim((string) $teks)) ?? '';

        return mb_strtolower(trim(preg_replace('/\s+/u', ' ', $teks) ?? ''));
    }

    /** Kunci rapat: hanya huruf dan angka, untuk nama program/indikator yang terbelah berbeda. */
    private static function rapat(?string $teks): string
    {
        return preg_replace('/[^a-z0-9]/', '', mb_strtolower((string) $teks)) ?? '';
    }

    private static function kosong(?string $teks): bool
    {
        return in_array(trim((string) $teks), ['', '-', 'Tidak Ada Data'], true);
    }

    /**
     * @param  array<string, string>  $petaSasaran
     * @return array<string, string> kunci teks lama => teks baru
     */
    private function petaKunci(array $petaSasaran): array
    {
        $peta = [];
        foreach ($petaSasaran as $lama => $baru) {
            $peta[self::kunci($lama)] = $baru;
        }

        return $peta;
    }

    /**
     * Penggolongan program seperti aturan 28 November: prioritas bila muncul dengan Sasaran
     * RPJMD di 1a; non-prioritas bila hanya muncul tanpa Sasaran.
     *
     * @param  list<array<string, mixed>>  $baris
     * @return array{prioritas: array<string, true>, non: array<string, true>}
     */
    private function golongan(array $baris): array
    {
        $prioritas = [];
        $non = [];
        foreach ($baris as $r) {
            $k = self::kunci((string) ($r['PROGRAM PRIORITAS'] ?? ''));
            if ($k === '') {
                continue;
            }
            if (self::kosong((string) ($r['SASARAN RPJMD'] ?? ''))) {
                $non[$k] = true;
            } else {
                $prioritas[$k] = true;
            }
        }

        return ['prioritas' => $prioritas, 'non' => array_diff_key($non, $prioritas)];
    }

    // ───────────────────────────────────────────── 1. teks sasaran

    /** @param  array<string, string>  $peta */
    private function gantiTeksSasaran(array $peta): void
    {
        $sasaran = [
            ['tbl_irs_pemda', 'SASARAN RPJMD'],
            ['tbl_krs_pd', 'SASARAN RPJMD'],
            ['pkpt_area_pengawasan', 'tujuan_sasaran'],
        ];
        foreach ($sasaran as [$tabel, $kolom]) {
            $n = 0;
            foreach (DB::table($tabel)->whereNotNull($kolom)->distinct()->pluck($kolom) as $nilai) {
                $baru = $peta[self::kunci((string) $nilai)] ?? null;
                if ($baru !== null && $nilai !== $baru) {
                    $n += DB::table($tabel)->where($kolom, $nilai)->update([$kolom => $baru, 'updated_at' => now()]);
                }
            }
            $this->hitung["teks_sasaran_{$tabel}"] = $n;
        }
    }

    // ───────────────────────────────────────────── 2. baris 1a

    /**
     * Kode hierarki 1a dan turunannya ("Misi 1", "Sasaran 1.1.1") diberikan menurut urutan ID
     * (KrsIrsSyncService::buildLabeledHierarchy, HierarkiRisikoService). Supaya penomorannya sama
     * dengan naskah, baris target ke-i menempati ID hidup terkecil ke-i, sisanya ditambah di
     * belakang, dan ID hidup yang tidak terpakai dihapus lunak.
     *
     * Ditolak: memakai ulang baris lama per program supaya ID tiap program tetap. Urutan ID jadi
     * acak terhadap naskah, dan pada data 4 Desember 2026 hanya 1 dari 36 kode Sasaran yang
     * tetap sama dengan V13.
     *
     * @param  list<array<string, string|null>>  $target
     */
    private function samakan1a(array $target): void
    {
        $lama = DB::table('tbl_krs_pemda')->whereNull('deleted_at')->orderBy('id')->get()
            ->map(fn ($r) => (array) $r)->values()->all();
        $sekarang = now();

        $diubah = 0;
        foreach ($lama as $i => $r) {
            if (! isset($target[$i])) {
                break;
            }
            $ubah = [];
            foreach (self::KOLOM_1A as $kolom) {
                $baru = $this->nilai($target[$i][$kolom] ?? null);
                if ($this->nilai($r[$kolom] ?? null) !== $baru) {
                    $ubah[$kolom] = $baru;
                }
            }
            if ($ubah !== []) {
                DB::table('tbl_krs_pemda')->where('id', $r['id'])->update($ubah + ['updated_at' => $sekarang]);
                $diubah++;
            }
        }

        // INSERT beberapa baris sekaligus memberi ID berurutan, jadi urutan target tetap terjaga.
        $tambah = [];
        foreach (array_slice($target, count($lama)) as $t) {
            $baris = ['created_at' => $sekarang, 'updated_at' => $sekarang];
            foreach (self::KOLOM_1A as $kolom) {
                $baris[$kolom] = $this->nilai($t[$kolom] ?? null);
            }
            $tambah[] = $baris;
        }
        foreach (array_chunk($tambah, 200) as $potong) {
            DB::table('tbl_krs_pemda')->insert($potong);
        }

        $hapus = array_map(fn (array $r) => (int) $r['id'], array_slice($lama, count($target)));
        if ($hapus !== []) {
            DB::table('tbl_krs_pemda')->whereIn('id', $hapus)->update(['deleted_at' => $sekarang, 'updated_at' => $sekarang]);
        }

        $this->hitung['krs_pemda_diubah'] = $diubah;
        $this->hitung['krs_pemda_ditambah'] = count($tambah);
        $this->hitung['krs_pemda_dihapus_lunak'] = count($hapus);

        $this->pindahkanRujukanPkpt($lama);
    }

    /**
     * Isi baris 1a berpindah ID, jadi rujukan area PKPT ke baris yang tadinya hidup dipindah ke
     * baris pertama program yang sama (pada OPD yang sama bila ada), sama dengan cara PKPT menarik
     * Program Prioritas: baris pertama tiap program. Dikosongkan bila programnya tidak ada lagi.
     *
     * @param  list<array<string, mixed>>  $lama  baris hidup sebelum disamakan
     */
    private function pindahkanRujukanPkpt(array $lama): void
    {
        $this->hitung['pkpt_rujukan_tetap'] = 0;
        $this->hitung['pkpt_rujukan_dipindah'] = 0;
        $this->hitung['pkpt_rujukan_dikosongkan'] = 0;
        if ($lama === []) {
            return;
        }

        $isiLama = [];
        foreach ($lama as $r) {
            $isiLama[(int) $r['id']] = [
                self::rapat((string) ($r['PROGRAM PRIORITAS'] ?? '')),
                self::rapat((string) ($r['OPD PENANGGUNGJAWAB PROGRAM'] ?? '')),
            ];
        }
        $perProgramOpd = [];
        $perProgram = [];
        foreach (DB::table('tbl_krs_pemda')->whereNull('deleted_at')->orderBy('id')
            ->get(['id', 'PROGRAM PRIORITAS', 'OPD PENANGGUNGJAWAB PROGRAM']) as $r) {
            $program = self::rapat((string) $r->{'PROGRAM PRIORITAS'});
            if ($program !== '') {
                $perProgramOpd[$program.'|'.self::rapat((string) $r->{'OPD PENANGGUNGJAWAB PROGRAM'})] ??= (int) $r->id;
                $perProgram[$program] ??= (int) $r->id;
            }
        }

        $area = DB::table('pkpt_area_pengawasan')->whereIn('krs_pemda_id', array_keys($isiLama))->get(['id', 'krs_pemda_id']);
        foreach ($area as $a) {
            [$program, $opd] = $isiLama[(int) $a->krs_pemda_id] ?? ['', ''];
            $tujuan = $program === '' ? null : ($perProgramOpd["{$program}|{$opd}"] ?? $perProgram[$program] ?? null);
            if ($tujuan === (int) $a->krs_pemda_id) {
                $this->hitung['pkpt_rujukan_tetap']++;

                continue;
            }
            DB::table('pkpt_area_pengawasan')->where('id', $a->id)->update(['krs_pemda_id' => $tujuan, 'updated_at' => now()]);
            $this->hitung[$tujuan === null ? 'pkpt_rujukan_dikosongkan' : 'pkpt_rujukan_dipindah']++;
        }
    }

    private function nilai(mixed $isi): ?string
    {
        $isi = $isi === null ? '' : trim((string) $isi);

        return $isi === '' ? null : $isi;
    }

    // ───────────────────────────────────────────── 3a. melepas program yang menjadi non-prioritas

    /** @param  array<string, true>  $jadiNon */
    private function lepaskanPd(array $jadiNon): void
    {
        $this->hitung['krs_pd_dilepas'] = 0;
        $this->hitung['krs_pd_penanda_ditambah'] = 0;
        $this->hitung['kro_pd_dilepas'] = 0;
        if ($jadiNon === []) {
            return;
        }
        $sekarang = now();

        $kelompok = [];
        foreach (DB::table('tbl_krs_pd')->whereNull('deleted_at')->where('PERIODE PENILAIAN', '2025-2029')->orderBy('id')->get() as $r) {
            if (self::kosong($r->{'SASARAN RPJMD'})) {
                continue;
            }
            $kelompok[$r->user_id.'|'.self::kunci($r->{'TUJUAN STRATEGIS PD'}).'|'.self::kunci($r->{'SASARAN STRATEGIS PD'})][] = $r;
        }
        foreach ($kelompok as $isi) {
            $lepas = array_filter($isi, fn ($r) => isset($jadiNon[self::kunci($r->{'PROGRAM PD'})]));
            if ($lepas === []) {
                continue;
            }
            if (count($lepas) === count($isi)) {
                $contoh = $isi[0];
                $penanda = [
                    'user_id' => $contoh->user_id,
                    'PERIODE PENILAIAN' => $contoh->{'PERIODE PENILAIAN'},
                    self::KOLOM_OPD_PD => $contoh->{self::KOLOM_OPD_PD},
                    'created_at' => $sekarang,
                    'updated_at' => $sekarang,
                ];
                foreach (self::KOLOM_SASARAN_PD as $kolom) {
                    $penanda[$kolom] = $contoh->{$kolom};
                }
                DB::table('tbl_krs_pd')->insert($penanda);
                $this->hitung['krs_pd_penanda_ditambah']++;
            }
            foreach (array_chunk(array_map(fn ($r) => $r->id, $lepas), 500) as $potong) {
                DB::table('tbl_krs_pd')->whereIn('id', $potong)
                    ->update(array_fill_keys(self::KOLOM_SASARAN_PD, null) + ['updated_at' => $sekarang]);
            }
            $this->hitung['krs_pd_dilepas'] += count($lepas);
        }

        $idKro = DB::table('tbl_kro_pd')->whereNull('deleted_at')->where('TAHUN PENILAIAN', '2026')
            ->get(['id', 'PROGRAM PD', 'SASARAN RENSTRA'])
            ->filter(fn ($r) => ! self::kosong($r->{'SASARAN RENSTRA'}) && isset($jadiNon[self::kunci($r->{'PROGRAM PD'})]))
            ->pluck('id')->all();
        foreach (array_chunk($idKro, 500) as $potong) {
            DB::table('tbl_kro_pd')->whereIn('id', $potong)->update(['SASARAN RENSTRA' => null, 'updated_at' => $sekarang]);
        }
        $this->hitung['kro_pd_dilepas'] = count($idKro);
    }

    // ───────────────────────────────────────────── 3b. menyambung kembali program yang menjadi prioritas

    /**
     * @param  array<string, true>  $jadiPrioritas
     * @param  array<string, string>  $peta
     * @param  array<string, mixed>  $konteks
     */
    private function sambungkanPd(array $jadiPrioritas, array $peta, array $konteks): void
    {
        $this->hitung['krs_pd_disambung'] = 0;
        $this->hitung['krs_pd_tanpa_asal'] = 0;
        $this->hitung['krs_pd_penanda_dihapus'] = 0;
        $this->hitung['kro_pd_disambung'] = 0;
        $this->hitung['kro_pd_tanpa_asal'] = 0;
        if ($jadiPrioritas === []) {
            return;
        }
        [$asalKrs, $asalKro] = $this->indeksAsal($konteks);
        $sekarang = now();

        $baris = DB::table('tbl_krs_pd as k')->leftJoin('users as u', 'u.id', '=', 'k.user_id')->leftJoin('opd as o', 'o.id', '=', 'u.opd_id')
            ->whereNull('k.deleted_at')->where('k.PERIODE PENILAIAN', '2025-2029')
            ->select('k.*', 'o.nama as opd_pemilik')->orderBy('k.id')->get();

        // Tulisan Tujuan/Sasaran PD yang sudah dipakai tiap pemilik, supaya simpul tidak pecah.
        $tulisan = [];
        foreach ($baris as $r) {
            foreach (['TUJUAN STRATEGIS PD', 'SASARAN STRATEGIS PD'] as $kolom) {
                $t = trim((string) $r->{$kolom});
                if ($t !== '') {
                    $tulisan[$r->user_id][$kolom][self::kunci($t)][$t] = ($tulisan[$r->user_id][$kolom][self::kunci($t)][$t] ?? 0) + 1;
                }
            }
        }
        $pakaiTulisan = function (int $user, string $kolom, ?string $teks) use (&$tulisan): ?string {
            $teks = $this->nilai($teks);
            if ($teks === null) {
                return null;
            }
            $varian = $tulisan[$user][$kolom][self::kunci($teks)] ?? [];
            if ($varian === []) {
                return $teks;
            }
            arsort($varian);

            return (string) array_key_first($varian);
        };

        $disambung = [];
        foreach ($baris as $r) {
            if (! isset($jadiPrioritas[self::kunci($r->{'PROGRAM PD'})]) || ! self::kosong($r->{'SASARAN RPJMD'})
                || ! self::kosong($r->{'SASARAN STRATEGIS PD'})) {
                continue;
            }
            $asal = $this->cariAsal($asalKrs, $r);
            if ($asal === null) {
                $this->hitung['krs_pd_tanpa_asal']++;

                continue;
            }
            [$tujuan, $sasaran, $sasaranRpjmd] = $asal;
            $user = (int) $r->user_id;
            $nilai = [
                'SASARAN RPJMD' => $peta[self::kunci($sasaranRpjmd)] ?? $this->nilai($sasaranRpjmd),
                'TUJUAN STRATEGIS PD' => $pakaiTulisan($user, 'TUJUAN STRATEGIS PD', $tujuan['teks'] ?? null),
                'IK TUJUAN STRATEGIS PD' => $this->nilai($tujuan['ik'] ?? null),
                'BASELINE IK TUJUAN STRATEGIS PD' => $this->nilai($tujuan['baseline'] ?? null),
                'TARGET IK TUJUAN STRATEGIS PD' => $this->nilai($tujuan['target'] ?? null),
                'SATUAN IK TUJUAN STRATEGIS PD' => $this->nilai($tujuan['satuan'] ?? null),
                'SASARAN STRATEGIS PD' => $pakaiTulisan($user, 'SASARAN STRATEGIS PD', $sasaran['teks'] ?? null),
                'IK SASARAN STRATEGIS PD' => $this->nilai($sasaran['ik'] ?? null),
                'BASELINE IK SASARAN STRATEGIS PD' => $this->nilai($sasaran['baseline'] ?? null),
                'TARGET IK SASARAN STRATEGIS PD' => $this->nilai($sasaran['target'] ?? null),
                'SATUAN IK SASARAN STRATEGIS PD' => $this->nilai($sasaran['satuan'] ?? null),
            ];
            DB::table('tbl_krs_pd')->where('id', $r->id)->update($nilai + ['updated_at' => $sekarang]);
            $disambung[$user.'|'.self::kunci($nilai['TUJUAN STRATEGIS PD']).'|'.self::kunci($nilai['SASARAN STRATEGIS PD'])] = true;
            $this->hitung['krs_pd_disambung']++;
        }

        // Baris penanda (Sasaran PD tanpa program) tidak diperlukan lagi bila sasarannya kembali berprogram.
        foreach ($baris as $r) {
            if (trim((string) $r->{'PROGRAM PD'}) !== '' || self::kosong($r->{'SASARAN STRATEGIS PD'})) {
                continue;
            }
            if (isset($disambung[$r->user_id.'|'.self::kunci($r->{'TUJUAN STRATEGIS PD'}).'|'.self::kunci($r->{'SASARAN STRATEGIS PD'})])) {
                DB::table('tbl_krs_pd')->where('id', $r->id)->update(['deleted_at' => $sekarang, 'updated_at' => $sekarang]);
                $this->hitung['krs_pd_penanda_dihapus']++;
            }
        }

        $kro = DB::table('tbl_kro_pd as k')->leftJoin('users as u', 'u.id', '=', 'k.user_id')->leftJoin('opd as o', 'o.id', '=', 'u.opd_id')
            ->whereNull('k.deleted_at')->where('k.TAHUN PENILAIAN', '2026')
            ->select('k.id', 'k.user_id', 'k.PROGRAM PD', 'k.KEGIATAN PD', 'k.SUBKEGIATAN PD', 'k.SASARAN RENSTRA', 'k.'.self::KOLOM_OPD_PD, 'o.nama as opd_pemilik')
            ->get();
        foreach ($kro as $r) {
            if (! isset($jadiPrioritas[self::kunci($r->{'PROGRAM PD'})]) || ! self::kosong($r->{'SASARAN RENSTRA'})) {
                continue;
            }
            $asal = $this->cariAsal($asalKro, $r);
            if ($asal === null) {
                $this->hitung['kro_pd_tanpa_asal']++;

                continue;
            }
            DB::table('tbl_kro_pd')->where('id', $r->id)->update([
                'SASARAN RENSTRA' => $pakaiTulisan((int) $r->user_id, 'SASARAN STRATEGIS PD', $asal),
                'updated_at' => $sekarang,
            ]);
            $this->hitung['kro_pd_disambung']++;
        }
    }

    /**
     * Rantai asal satu baris PD: kunci paling rinci lebih dulu (program, kegiatan, subkegiatan), dengan
     * nama OPD di kolom baris lalu nama OPD akun pemiliknya, karena baris isian OPD bisa berejaan lain.
     *
     * @template T
     *
     * @param  array<string, T>  $indeks
     * @return T|null
     */
    private function cariAsal(array $indeks, object $r): mixed
    {
        $program = self::kunci($r->{'PROGRAM PD'});
        $kegiatan = self::kunci($r->{'KEGIATAN PD'});
        $sub = self::kunci($r->{'SUBKEGIATAN PD'});
        $opdCalon = array_unique(array_filter([self::rapat($r->{self::KOLOM_OPD_PD}), self::rapat($r->opd_pemilik)]));
        foreach (["|{$program}|{$kegiatan}|{$sub}", "|{$program}|{$kegiatan}", "|{$program}"] as $ekor) {
            foreach ($opdCalon as $opd) {
                if (isset($indeks[$opd.$ekor])) {
                    return $indeks[$opd.$ekor];
                }
            }
        }

        return null;
    }

    /**
     * Indeks rantai asal dari konteks2026.json: opd|program|kegiatan|subkegiatan, lalu yang lebih longgar
     * bila tidak mendua.
     *
     * @param  array<string, mixed>  $konteks
     * @return array{0: array<string, array{0: array<string, mixed>, 1: array<string, mixed>, 2: string}>, 1: array<string, string>}
     */
    private function indeksAsal(array $konteks): array
    {
        $krs = [];
        $kro = [];
        $mendua = [];
        foreach ((array) ($konteks['opd'] ?? []) as $namaOpd => $isi) {
            $opd = self::rapat((string) $namaOpd);
            foreach ((array) ($isi['krs'] ?? []) as $tujuan) {
                foreach ((array) ($tujuan['sasaran'] ?? []) as $sasaran) {
                    foreach ((array) ($sasaran['program'] ?? []) as $program) {
                        $p = self::kunci((string) ($program['teks'] ?? ''));
                        foreach ((array) ($program['kegiatan'] ?? []) as $kegiatan) {
                            $k = self::kunci((string) ($kegiatan['teks'] ?? ''));
                            $nilai = [(array) $tujuan['tujuan'], (array) $sasaran, (string) ($tujuan['sasaran_rpjmd'] ?? '')];
                            foreach ((array) ($kegiatan['sub'] ?? []) as $sub) {
                                $krs["{$opd}|{$p}|{$k}|".self::kunci((string) ($sub['teks'] ?? ''))] ??= $nilai;
                            }
                            $this->catatLonggar($krs, $mendua, "{$opd}|{$p}|{$k}", $nilai);
                            $this->catatLonggar($krs, $mendua, "{$opd}|{$p}", $nilai);
                        }
                    }
                }
            }
            foreach ((array) ($isi['kro'] ?? []) as $sasaran) {
                $s = (string) ($sasaran['sasaran_renstra'] ?? '');
                foreach ((array) ($sasaran['program'] ?? []) as $program) {
                    $p = self::kunci((string) ($program['teks'] ?? ''));
                    foreach ((array) ($program['kegiatan'] ?? []) as $kegiatan) {
                        $k = self::kunci((string) ($kegiatan['teks'] ?? ''));
                        foreach ((array) ($kegiatan['sub'] ?? []) as $sub) {
                            $kro["{$opd}|{$p}|{$k}|".self::kunci((string) ($sub['teks'] ?? ''))] ??= $s;
                        }
                        $this->catatLonggar($kro, $mendua, "kro:{$opd}|{$p}|{$k}", $s, "{$opd}|{$p}|{$k}");
                        $this->catatLonggar($kro, $mendua, "kro:{$opd}|{$p}", $s, "{$opd}|{$p}");
                    }
                }
            }
        }

        return [$krs, $kro];
    }

    /**
     * Kunci longgar hanya dipakai bila semua rantainya menunjuk sasaran yang sama.
     *
     * @param  array<string, mixed>  $indeks
     * @param  array<string, true>  $mendua
     */
    private function catatLonggar(array &$indeks, array &$mendua, string $tanda, mixed $nilai, ?string $kunci = null): void
    {
        $kunci ??= $tanda;
        if (isset($mendua[$tanda])) {
            return;
        }
        if (! array_key_exists($kunci, $indeks)) {
            $indeks[$kunci] = $nilai;

            return;
        }
        if (json_encode($indeks[$kunci]) !== json_encode($nilai)) {
            unset($indeks[$kunci]);
            $mendua[$tanda] = true;
        }
    }
}

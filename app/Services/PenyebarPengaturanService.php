<?php

namespace App\Services;

use App\Models\RiskMatrixCell;
use App\Support\SebutanOpd;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Menyebarkan perubahan isian Settings > Keterangan Pendukung ke data yang
 * sudah tersimpan, supaya satu isian pengaturan benar-benar mengubah seluruh
 * aplikasi.
 *
 * Sebagian besar referensi sudah dibaca langsung tiap kali dipakai (rentang
 * dan warna Level Risiko, urutan Entitas Penilai, kriteria). Yang tidak ikut
 * berubah dengan sendirinya adalah SALINAN yang tersimpan di baris data saat
 * diisi:
 *
 * - nama OPD, ditulis sebagai teks di kolom konteks risiko (I_a, II_a, III_a),
 *   kolom Unit/OPD Penanggung Jawab Pengendalian, Data Umum, 100 Program
 *   Bupati, dan area pengawasan PKPT;
 * - "kode - nama" Jenis Risiko dan nama Entitas Penilai di tiap baris risiko
 *   (dua-duanya bahan Kode Risiko: nama entitas yang tidak dikenal lagi
 *   membuat Kode Risiko hilang dari cetakan);
 * - Skala Risiko, Skala Prioritas, Skala Inheren, Skala Target, dan Skala
 *   Aktual, yang dibaca dari Matriks Analisis Risiko saat baris disimpan.
 *
 * Dipanggil PenyebarPengaturanObserver setiap kali baris referensinya diubah,
 * dari mana pun asalnya. Penulisan memakai query builder supaya tidak memicu
 * observer per baris; sebagai gantinya satu catatan ringkas masuk Audit Logs,
 * dan tabel turunan (tabel gabungan) serta tautan OPD dibangun ulang sekali.
 *
 * Pencocokan teks tidak membedakan huruf besar-kecil dan mengabaikan spasi di
 * tepi, sama seperti RujukanOpdService. Teks yang tidak persis sama (mis.
 * singkatan "BKPSDM") sengaja tidak disentuh — tidak ada tebakan.
 */
class PenyebarPengaturanService
{
    /** Register risiko yang menyimpan salinan Jenis, Entitas, OPD, dan skala. */
    public const REGISTER = ['tbl_irs_pemda', 'tbl_irs_pd', 'tbl_iro_pd'];

    /**
     * Kolom nama OPD di luar konteks risiko, menurut bentuk isinya:
     * 'tunggal' satu nama per sel, 'koma' daftar dipisah koma. Kolom konteks
     * risiko (daftar satu nama per baris) diambil dari RujukanOpdService::TAUTAN
     * supaya daftarnya hanya ada di satu tempat.
     */
    private const KOLOM_OPD_LAIN = [
        'tunggal' => [
            'tbl_irs_pemda' => ['UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN'],
            'tbl_irs_pd' => ['UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN'],
            'tbl_iro_pd' => ['UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN'],
            'data_umum' => ['nama_dinas_opd'],
            'kuis_video_hasil' => ['opd_nama'],
        ],
        'koma' => [
            'program_pembangunan_bupati' => ['perangkat_daerah'],
            'pkpt_area_pengawasan' => ['opd_pendukung'],
        ],
    ];

    /** Pasangan kolom Dampak/Kemungkinan -> kolom skala yang dihitung dari matriks. */
    private const PASANGAN_SKALA = [
        ['SKALA DAMPAK', 'SKALA KEMUNGKINAN', 'SKALA RISIKO'],
        ['SKALA DAMPAK INHEREN', 'SKALA KEMUNGKINAN INHEREN', 'SKALA RISIKO INHEREN'],
        ['SKALA DAMPAK TARGET', 'SKALA KEMUNGKINAN TARGET', 'SKALA RISIKO TARGET'],
        ['SKALA DAMPAK AKTUAL', 'SKALA KEMUNGKINAN AKTUAL', 'SKALA RISIKO AKTUAL'],
    ];

    /** @var array<string, list<string>> */
    private array $kolomTabel = [];

    /** Kalimat ringkas penyebaran terakhir, untuk pesan sukses ke Admin. */
    private ?string $ringkasanTerakhir = null;

    public function __construct(
        private readonly RiskReferenceDataService $riskRef,
        private readonly RujukanOpdService $rujukan,
    ) {}

    // ─── Nama OPD ────────────────────────────────────────────────────────

    /**
     * Ganti nama OPD lama dengan yang baru di semua kolom yang menyimpannya.
     *
     * @return array<string, int> "tabel.kolom" => jumlah baris yang berubah
     */
    public function namaOpdBerubah(string $lama, string $baru): array
    {
        $kunci = self::kunci($lama);
        if ($kunci === '' || $kunci === self::kunci($baru) && trim($lama) === trim($baru)) {
            return [];
        }

        $hasil = [];
        DB::transaction(function () use ($kunci, $baru, &$hasil) {
            foreach ($this->kolomKonteks() as $tabel => $kolomList) {
                foreach ($kolomList as $kolom) {
                    $hasil["{$tabel}.{$kolom}"] = $this->gantiTeks($tabel, $kolom, 'baris', $kunci, $baru);
                }
            }
            foreach (self::KOLOM_OPD_LAIN as $bentuk => $daftar) {
                foreach ($daftar as $tabel => $kolomList) {
                    foreach ($kolomList as $kolom) {
                        $hasil["{$tabel}.{$kolom}"] = $this->gantiTeks($tabel, $kolom, $bentuk, $kunci, $baru);
                    }
                }
            }
        });
        $hasil = array_filter($hasil);

        // Tautan OPD selalu dibangun ulang: nama yang tadinya tidak dikenali
        // bisa jadi baru cocok sesudah penggantian nama ini.
        $this->rujukan->bangunUlang();
        $this->selesai($hasil, 'nama OPD diganti di seluruh data', ['dari' => $lama, 'menjadi' => $baru]);

        return $hasil;
    }

    // ─── Jenis Risiko & Entitas Penilai ──────────────────────────────────

    /**
     * Ganti "kode - nama" Jenis Risiko lama dengan yang baru di register risiko.
     *
     * @return array<string, int>
     */
    public function jenisRisikoBerubah(string $labelLama, string $labelBaru): array
    {
        return $this->gantiDiRegister('JENIS RISIKO', self::kunciJenis($labelLama), $labelBaru, fn (string $v) => self::kunciJenis($v),
            'Jenis Risiko diganti di seluruh register risiko', ['dari' => $labelLama, 'menjadi' => $labelBaru]);
    }

    /**
     * Ganti nama Entitas Penilai lama dengan yang baru di register risiko.
     *
     * @return array<string, int>
     */
    public function entitasPenilaiBerubah(string $lama, string $baru): array
    {
        return $this->gantiDiRegister('ENTITAS PD YANG MENILAI', self::kunci($lama), $baru, fn (string $v) => self::kunci($v),
            'Entitas Penilai diganti di seluruh register risiko', ['dari' => $lama, 'menjadi' => $baru]);
    }

    /**
     * @param  callable(string): string  $kunciDari
     * @param  array<string, mixed>  $keterangan
     * @return array<string, int>
     */
    private function gantiDiRegister(string $kolom, string $kunciLama, string $baru, callable $kunciDari, string $judul, array $keterangan): array
    {
        if ($kunciLama === '') {
            return [];
        }

        $hasil = [];
        DB::transaction(function () use ($kolom, $kunciLama, $baru, $kunciDari, &$hasil) {
            foreach (self::REGISTER as $tabel) {
                if (! $this->adaKolom($tabel, $kolom)) {
                    continue;
                }
                $jumlah = 0;
                DB::table($tabel)->select(['id', $kolom])->whereNotNull($kolom)
                    ->chunkById(500, function ($rows) use ($tabel, $kolom, $kunciLama, $baru, $kunciDari, &$jumlah) {
                        foreach ($rows as $r) {
                            $asli = (string) $r->{$kolom};
                            if ($asli !== $baru && $kunciDari($asli) === $kunciLama) {
                                DB::table($tabel)->where('id', $r->id)->update([$kolom => $baru] + $this->stempel($tabel));
                                $jumlah++;
                            }
                        }
                    });
                $hasil["{$tabel}.{$kolom}"] = $jumlah;
            }
        });
        $hasil = array_filter($hasil);
        $this->selesai($hasil, $judul, $keterangan);

        return $hasil;
    }

    // ─── Matriks Analisis Risiko ─────────────────────────────────────────

    /**
     * Hitung ulang semua skala yang tersimpan dari matriks yang berlaku
     * sekarang: Skala Risiko (+ Prioritas = 26 - skala), Inheren, Target, dan
     * Aktual di register risiko, serta Skala Risiko Aktual di Monitoring RTP.
     * Dampak dan Kemungkinan tidak disentuh — yang berubah hanya angka hasil
     * baca matriksnya.
     *
     * Dengan $terapkan = false hanya menghitung selisihnya (untuk pemeriksaan).
     *
     * @return array{perubahan: array<string, int>, contoh: list<string>}
     */
    public function selaraskanSkala(bool $terapkan = true): array
    {
        // Baca matriks segar. Pengamat dipanggil pada peristiwa "updated",
        // sebelum tembolok matriks dikosongkan oleh peristiwa "saved" model.
        Cache::forget(RiskMatrixCell::CACHE_KEY);
        $matriks = $this->riskRef->skalaRisikoMatrix();
        $baca = fn ($d, $k): ?int => ($d && $k && isset($matriks[(int) $d][(int) $k])) ? (int) $matriks[(int) $d][(int) $k] : null;

        $perubahan = [];
        $contoh = [];
        $kerjakan = function () use ($baca, $terapkan, &$perubahan, &$contoh) {
            foreach (self::REGISTER as $tabel) {
                $kolom = array_merge(['id', 'SKALA PRIORITAS'], ...self::PASANGAN_SKALA);
                DB::table($tabel)->select($kolom)
                    ->chunkById(500, function ($rows) use ($tabel, $baca, $terapkan, &$perubahan, &$contoh) {
                        foreach ($rows as $r) {
                            $ubah = [];
                            foreach (self::PASANGAN_SKALA as [$d, $k, $s]) {
                                $seharusnya = $baca($r->{$d}, $r->{$k});
                                if ($seharusnya !== null && (int) $r->{$s} !== $seharusnya) {
                                    $ubah[$s] = $seharusnya;
                                }
                            }
                            $skala = $ubah['SKALA RISIKO'] ?? ($r->{'SKALA RISIKO'} !== null ? (int) $r->{'SKALA RISIKO'} : null);
                            if ($skala !== null && $baca($r->{'SKALA DAMPAK'}, $r->{'SKALA KEMUNGKINAN'}) !== null) {
                                $prioritas = $this->riskRef->skalaPrioritas($skala);
                                if ((int) $r->{'SKALA PRIORITAS'} !== $prioritas) {
                                    $ubah['SKALA PRIORITAS'] = $prioritas;
                                }
                            }
                            if ($ubah === []) {
                                continue;
                            }
                            foreach ($ubah as $s => $nilai) {
                                $perubahan["{$tabel}.{$s}"] = ($perubahan["{$tabel}.{$s}"] ?? 0) + 1;
                                if (count($contoh) < 10) {
                                    $contoh[] = "{$tabel} #{$r->id} {$s}: ".($r->{$s} ?? '-')." -> {$nilai}";
                                }
                            }
                            if ($terapkan) {
                                DB::table($tabel)->where('id', $r->id)->update($ubah + $this->stempel($tabel));
                            }
                        }
                    });
            }

            if (Schema::hasTable('monitoring_rtp')) {
                DB::table('monitoring_rtp')->select(['id', 'skala_dampak_aktual', 'skala_kemungkinan_aktual', 'skala_risiko_aktual'])
                    ->chunkById(500, function ($rows) use ($baca, $terapkan, &$perubahan, &$contoh) {
                        foreach ($rows as $r) {
                            $seharusnya = $baca($r->skala_dampak_aktual, $r->skala_kemungkinan_aktual);
                            if ($seharusnya === null || (int) $r->skala_risiko_aktual === $seharusnya) {
                                continue;
                            }
                            $perubahan['monitoring_rtp.skala_risiko_aktual'] = ($perubahan['monitoring_rtp.skala_risiko_aktual'] ?? 0) + 1;
                            if (count($contoh) < 10) {
                                $contoh[] = "monitoring_rtp #{$r->id} skala_risiko_aktual: ".($r->skala_risiko_aktual ?? '-')." -> {$seharusnya}";
                            }
                            if ($terapkan) {
                                DB::table('monitoring_rtp')->where('id', $r->id)->update(['skala_risiko_aktual' => $seharusnya] + $this->stempel('monitoring_rtp'));
                            }
                        }
                    });
            }
        };

        if ($terapkan) {
            DB::transaction($kerjakan);
            $this->selesai($perubahan, 'skala risiko dihitung ulang dari Matriks Analisis Risiko', []);
        } else {
            $kerjakan();
        }

        return ['perubahan' => $perubahan, 'contoh' => $contoh];
    }

    // ─── Pemeriksaan (pengaturan:periksa) ────────────────────────────────

    /**
     * Isian tersimpan yang tidak cocok lagi dengan Keterangan Pendukung.
     * Hanya membaca. Skala yang meleset dapat diselaraskan otomatis; teks yang
     * tidak dikenal harus diputuskan manusia, jadi hanya dilaporkan.
     *
     * @return array{skala: array{perubahan: array<string, int>, contoh: list<string>}, jenis_tak_dikenal: array<string, int>, entitas_tak_dikenal: array<string, int>, opd_tak_dikenal: array<string, int>}
     */
    public function periksa(): array
    {
        $jenis = DB::table('risk_jenis')->whereNull('deleted_at')->get(['kode', 'nama'])
            ->mapWithKeys(fn ($j) => [self::kunciJenis($j->kode.' - '.$j->nama) => true])->all();
        $entitas = DB::table('risk_entitas_penilai')->whereNull('deleted_at')->pluck('nama')
            ->mapWithKeys(fn ($n) => [self::kunci((string) $n) => true])->all();
        $opd = DB::table('opd')->pluck('nama')
            ->mapWithKeys(fn ($n) => [self::kunci((string) $n) => true])->all();

        $jenisAsing = [];
        $entitasAsing = [];
        foreach (self::REGISTER as $tabel) {
            foreach (DB::table($tabel)->select(['JENIS RISIKO', 'ENTITAS PD YANG MENILAI'])->cursor() as $r) {
                $j = trim((string) $r->{'JENIS RISIKO'});
                if ($j !== '' && ! isset($jenis[self::kunciJenis($j)])) {
                    $jenisAsing["{$tabel}: {$j}"] = ($jenisAsing["{$tabel}: {$j}"] ?? 0) + 1;
                }
                $e = trim((string) $r->{'ENTITAS PD YANG MENILAI'});
                if ($e !== '' && ! isset($entitas[self::kunci($e)])) {
                    $entitasAsing["{$tabel}: {$e}"] = ($entitasAsing["{$tabel}: {$e}"] ?? 0) + 1;
                }
            }
        }

        $opdAsing = [];
        foreach ($this->kolomKonteks() as $tabel => $kolomList) {
            foreach ($kolomList as $kolom) {
                foreach (DB::table($tabel)->whereNotNull($kolom)->pluck($kolom) as $sel) {
                    foreach (SebutanOpd::pecah((string) $sel) as $nama) {
                        if (! isset($opd[self::kunci($nama)])) {
                            $opdAsing["{$tabel}.{$kolom}: {$nama}"] = ($opdAsing["{$tabel}.{$kolom}: {$nama}"] ?? 0) + 1;
                        }
                    }
                }
            }
        }

        return [
            'skala' => $this->selaraskanSkala(false),
            'jenis_tak_dikenal' => $jenisAsing,
            'entitas_tak_dikenal' => $entitasAsing,
            'opd_tak_dikenal' => $opdAsing,
        ];
    }

    /**
     * Jumlah baris register risiko (termasuk yang ada di Data Terhapus) yang
     * memakai Jenis Risiko ini. Dipakai untuk menolak penghapusan jenis yang
     * masih dipakai, seperti OPD.
     */
    public function pemakaianJenis(string $label): int
    {
        return $this->hitungPemakaian('JENIS RISIKO', self::kunciJenis($label), fn (string $v) => self::kunciJenis($v));
    }

    /** Sama seperti pemakaianJenis(), untuk Entitas Penilai. */
    public function pemakaianEntitas(string $nama): int
    {
        return $this->hitungPemakaian('ENTITAS PD YANG MENILAI', self::kunci($nama), fn (string $v) => self::kunci($v));
    }

    /** @param  callable(string): string  $kunciDari */
    private function hitungPemakaian(string $kolom, string $kunci, callable $kunciDari): int
    {
        if ($kunci === '') {
            return 0;
        }

        $jumlah = 0;
        foreach (self::REGISTER as $tabel) {
            if (! $this->adaKolom($tabel, $kolom)) {
                continue;
            }
            foreach (DB::table($tabel)->whereNotNull($kolom)->distinct()->pluck($kolom) as $isi) {
                if ($kunciDari((string) $isi) === $kunci) {
                    $jumlah += DB::table($tabel)->where($kolom, $isi)->count();
                }
            }
        }

        return $jumlah;
    }

    // ─── Bantuan ─────────────────────────────────────────────────────────

    /** Kunci pencocokan teks: huruf kecil, spasi tunggal, tanpa spasi tepi. */
    public static function kunci(?string $teks): string
    {
        return mb_strtolower(trim(preg_replace('/\s+/u', ' ', (string) $teks) ?? ''));
    }

    /** Kunci "kode - nama" Jenis Risiko: kode sebagai angka, nama seperti kunci(). */
    public static function kunciJenis(?string $teks): string
    {
        if (preg_match('/^\s*(\d+)\s*-\s*(.*?)\s*$/su', (string) $teks, $m)) {
            return ((int) $m[1]).' - '.self::kunci($m[2]);
        }

        return self::kunci($teks);
    }

    /** Kolom konteks risiko (daftar nama OPD satu per baris), per nama tabel. @return array<string, list<string>> */
    private function kolomKonteks(): array
    {
        $hasil = [];
        foreach (RujukanOpdService::TAUTAN as $model => [, $kolomList]) {
            $hasil[(new $model)->getTable()] = $kolomList;
        }

        return $hasil;
    }

    /** Ganti nama OPD di satu kolom; mengembalikan jumlah baris yang berubah. */
    private function gantiTeks(string $tabel, string $kolom, string $bentuk, string $kunci, string $baru): int
    {
        if (! $this->adaKolom($tabel, $kolom)) {
            return 0;
        }

        // Saringan kasar di basis data dulu: tiap kata nama lama harus muncul,
        // berurutan, dengan apa pun di antaranya (spasi ganda, ganti baris).
        // Kecocokan sebenarnya diputuskan per bagian di bawah.
        $kata = array_map(fn ($k) => str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $k), explode(' ', $kunci));
        $pola = '%'.implode('%', $kata).'%';

        $jumlah = 0;
        DB::table($tabel)->select(['id', $kolom])
            ->whereRaw('LOWER('.DB::getQueryGrammar()->wrap($kolom).') LIKE ?', [$pola])
            ->chunkById(500, function ($rows) use ($tabel, $kolom, $bentuk, $kunci, $baru, &$jumlah) {
                foreach ($rows as $r) {
                    $asli = (string) $r->{$kolom};
                    $hasil = match ($bentuk) {
                        'baris' => self::gantiPerBagian($asli, '/(\r\n|\r|\n)/', $kunci, $baru, true),
                        'koma' => self::gantiPerBagian($asli, '/(,)/', $kunci, $baru, false),
                        default => self::kunci($asli) === $kunci ? $baru : $asli,
                    };
                    if ($hasil !== $asli) {
                        DB::table($tabel)->where('id', $r->id)->update([$kolom => $hasil] + $this->stempel($tabel));
                        $jumlah++;
                    }
                }
            });

        return $jumlah;
    }

    /**
     * Ganti bagian yang sama dengan $kunci di dalam daftar, pemisah dan spasi
     * tepinya dibiarkan apa adanya. $awalanPanah: baris boleh berawalan "> "
     * (bekas pemilih kotak centang, lihat SebutanOpd).
     */
    public static function gantiPerBagian(string $sel, string $polaPemisah, string $kunci, string $baru, bool $awalanPanah): string
    {
        $bagian = preg_split($polaPemisah, $sel, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$sel];
        $polaIsi = $awalanPanah ? '/^(\s*(?:>\s*)?)(.*?)(\s*)$/su' : '/^(\s*)(.*?)(\s*)$/su';
        foreach ($bagian as $i => $satu) {
            if ($i % 2 === 1) {
                continue; // pemisahnya sendiri
            }
            if (preg_match($polaIsi, $satu, $m) && $m[2] !== '' && self::kunci($m[2]) === $kunci) {
                $bagian[$i] = $m[1].$baru.$m[3];
            }
        }

        return implode('', $bagian);
    }

    /** updated_at ikut diperbarui bila tabelnya punya, supaya tembolok ringkasan ikut basi. @return array<string, mixed> */
    private function stempel(string $tabel): array
    {
        return $this->adaKolom($tabel, 'updated_at') ? ['updated_at' => now()] : [];
    }

    private function adaKolom(string $tabel, string $kolom): bool
    {
        if (! isset($this->kolomTabel[$tabel])) {
            $this->kolomTabel[$tabel] = Schema::hasTable($tabel) ? Schema::getColumnListing($tabel) : [];
        }

        return in_array($kolom, $this->kolomTabel[$tabel], true);
    }

    /**
     * Ringkasan penyebaran terakhir dalam permintaan ini, mis. "Nama OPD
     * diganti di seluruh data: 37 isian." Null bila tidak ada yang berubah.
     * Layanan ini didaftarkan tunggal (singleton), jadi controller yang
     * memicu perubahan dapat membacanya sesudah model disimpan.
     */
    public function ringkasanTerakhir(): ?string
    {
        return $this->ringkasanTerakhir;
    }

    /**
     * Sesudah data berubah: bangun ulang tabel gabungan (antrean belakang
     * layar, seperti simpan Form Input) dan tinggalkan satu catatan di Audit
     * Logs berisi apa yang berubah dan berapa baris.
     *
     * @param  array<string, int>  $perubahan
     * @param  array<string, mixed>  $keterangan
     */
    private function selesai(array $perubahan, string $judul, array $keterangan): void
    {
        if ($perubahan === []) {
            return;
        }

        $this->ringkasanTerakhir = ucfirst($judul).': '.array_sum($perubahan).' isian.';

        app(KrsIrsSyncService::class)->sync();
        app(KrsIrsPdSyncService::class)->sync();
        app(KroIroPdSyncService::class)->sync();

        activity('global')
            ->causedBy(Auth::user())
            ->withProperties($keterangan + ['baris_berubah' => $perubahan])
            ->log('Disebarkan: '.$judul.' ('.array_sum($perubahan).' isian)');
    }
}

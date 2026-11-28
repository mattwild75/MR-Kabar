<?php

namespace Database\Seeders;

use App\Models\Opd;
use App\Models\User;
use App\Services\KroIroPdSyncService;
use App\Services\KrsIrsPdSyncService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Konteks Risiko Perangkat Daerah dari dokumen perencanaan resmi:
 *  - KRS PD (Form II_a, periode 2025-2029) dari Renstra PD 2025-2029: tujuan,
 *    sasaran, indikator, kondisi awal, dan target akhir periode (2029), diturunkan
 *    sampai subkegiatan menurut nomenklatur APBK 2026;
 *  - KRO PD (Form III_a, tahun 2026) dari P-Renja PD 2026: program, kegiatan, dan
 *    subkegiatan beserta indikator dan target 2026.
 *
 * Datanya database/seeders/data/konteks2026.json, disusun dari berkas Renstra dan
 * P-Renja per OPD oleh scripts/konteks2026/susun.py (cara dan keputusannya di
 * docs/KONTEKS_RENSTRA_PRENJA_2026.md). Dokumen sumbernya tidak ikut ke repo.
 *
 * Aturan:
 *  - Hanya menambah. Rantai yang sudah ada (tujuan sampai subkegiatan, tanpa beda
 *    huruf besar-kecil dan spasi) tidak ditambah lagi, termasuk yang sudah dihapus
 *    ke Data Terhapus, supaya aman dijalankan ulang dan baris yang sengaja dihapus
 *    OPD tidak hidup kembali.
 *  - Pemilik baris adalah akun PIC OPD: opd_id dan hak lihat baris diturunkan dari
 *    pemiliknya (MemetakanPemilikKeOpd, temuan R-08). OPD tanpa akun dilewati.
 *  - Disisipkan massal tanpa observer per baris. Sekitar tiga ribu entri "created
 *    KrsPd" hanya akan menenggelamkan Audit Logs; gantinya satu entri ringkasan.
 *    Nama OPD-nya sudah terdaftar di tabel opd, jadi OpdSyncObserver tidak perlu.
 *  - Tabel gabungan dibangun ulang sesudahnya, tidak ditambal (aturan keras #6).
 */
class KonteksRenstraPrenja2026Seeder extends Seeder
{
    public const BERKAS = 'seeders/data/konteks2026.json';

    private const KOLOM_OPD = 'OPD PENANGGUNG JAWAB KEGIATAN';

    /** Kolom pembentuk rantai KRS PD untuk mengenali baris yang sudah ada. */
    private const RANTAI_KRS = [
        'PERIODE PENILAIAN', self::KOLOM_OPD, 'TUJUAN STRATEGIS PD', 'SASARAN STRATEGIS PD',
        'PROGRAM PD', 'KEGIATAN PD', 'SUBKEGIATAN PD',
    ];

    /** Kolom pembentuk rantai KRO PD untuk mengenali baris yang sudah ada. */
    private const RANTAI_KRO = [
        'TAHUN PENILAIAN', self::KOLOM_OPD, 'SASARAN RENSTRA', 'PROGRAM PD', 'KEGIATAN PD', 'SUBKEGIATAN PD',
    ];

    /** @var array{krs: int, kro: int, lewat_krs: int, lewat_kro: int, opd_tanpa_akun: list<string>} */
    private array $hitung = ['krs' => 0, 'kro' => 0, 'lewat_krs' => 0, 'lewat_kro' => 0, 'opd_tanpa_akun' => []];

    public function run(): void
    {
        $data = json_decode((string) file_get_contents(database_path(self::BERKAS)), true, flags: JSON_THROW_ON_ERROR);

        $adaKrs = $this->rantaiAda('tbl_krs_pd', self::RANTAI_KRS);
        $adaKro = $this->rantaiAda('tbl_kro_pd', self::RANTAI_KRO);
        $krs = [];
        $kro = [];

        foreach ($data['opd'] as $namaOpd => $isi) {
            $pemilik = $this->pemilik($namaOpd);
            if ($pemilik === null) {
                $this->hitung['opd_tanpa_akun'][] = $namaOpd;
                $this->command?->warn("OPD '{$namaOpd}' tidak punya akun PIC, dilewati.");

                continue;
            }

            foreach ($isi['krs'] ?? [] as $tujuan) {
                foreach ($this->barisKrs($data['periode'], $namaOpd, $pemilik, $tujuan) as $baris) {
                    $kunci = $this->kunci($baris, self::RANTAI_KRS);
                    if (isset($adaKrs[$kunci])) {
                        $this->hitung['lewat_krs']++;

                        continue;
                    }
                    $adaKrs[$kunci] = true;
                    $krs[] = $baris;
                }
            }

            foreach ($isi['kro'] ?? [] as $sasaran) {
                foreach ($this->barisKro($data['tahun'], $namaOpd, $pemilik, $sasaran) as $baris) {
                    $kunci = $this->kunci($baris, self::RANTAI_KRO);
                    if (isset($adaKro[$kunci])) {
                        $this->hitung['lewat_kro']++;

                        continue;
                    }
                    $adaKro[$kunci] = true;
                    $kro[] = $baris;
                }
            }
        }

        DB::transaction(function () use ($krs, $kro) {
            foreach (array_chunk($krs, 300) as $potong) {
                DB::table('tbl_krs_pd')->insert($potong);
            }
            foreach (array_chunk($kro, 300) as $potong) {
                DB::table('tbl_kro_pd')->insert($potong);
            }
        });
        $this->hitung['krs'] = count($krs);
        $this->hitung['kro'] = count($kro);

        if ($krs !== []) {
            app(KrsIrsPdSyncService::class)->syncNow();
        }
        if ($kro !== []) {
            app(KroIroPdSyncService::class)->syncNow();
        }

        if ($krs !== [] || $kro !== []) {
            activity('global')
                ->withProperties($this->hitung)
                ->log("Konteks Risiko PD dari Renstra 2025-2029 dan P-Renja 2026: {$this->hitung['krs']} baris KRS PD, {$this->hitung['kro']} baris KRO PD");
        }

        $this->command?->info(sprintf(
            'KRS PD +%d (sudah ada %d), KRO PD +%d (sudah ada %d), OPD tanpa akun %d.',
            $this->hitung['krs'], $this->hitung['lewat_krs'], $this->hitung['kro'], $this->hitung['lewat_kro'],
            count($this->hitung['opd_tanpa_akun']),
        ));
    }

    /** @return array{krs: int, kro: int, lewat_krs: int, lewat_kro: int, opd_tanpa_akun: list<string>} */
    public function hasil(): array
    {
        return $this->hitung;
    }

    /**
     * Akun PIC OPD: pengguna dengan opd_id OPD itu, utamakan akun berawalan PIC_.
     */
    private function pemilik(string $namaOpd): ?int
    {
        $opd = Opd::where('nama', $namaOpd)->first();
        if ($opd === null) {
            return null;
        }

        $user = User::where('opd_id', $opd->id)
            ->orderByRaw("CASE WHEN username LIKE 'PIC\\_%' THEN 0 ELSE 1 END")
            ->orderBy('id')
            ->first();

        return $user?->id;
    }

    /**
     * @param  array<string, mixed>  $tujuan
     * @return list<array<string, mixed>>
     */
    private function barisKrs(string $periode, string $namaOpd, int $pemilik, array $tujuan): array
    {
        $baris = [];
        foreach ($tujuan['sasaran'] as $sasaran) {
            foreach ($sasaran['program'] as $program) {
                foreach ($program['kegiatan'] as $kegiatan) {
                    foreach ($kegiatan['sub'] as $sub) {
                        $baris[] = $this->cap($pemilik, [
                            'PERIODE PENILAIAN' => $periode,
                            'SASARAN RPJMD' => $tujuan['sasaran_rpjmd'],
                            ...$this->tingkat('TUJUAN STRATEGIS PD', $tujuan['tujuan']),
                            ...$this->tingkat('SASARAN STRATEGIS PD', $sasaran),
                            ...$this->tingkat('PROGRAM PD', $program),
                            ...$this->tingkat('KEGIATAN PD', $kegiatan),
                            ...$this->tingkat('SUBKEGIATAN PD', $sub),
                            self::KOLOM_OPD => $namaOpd,
                        ]);
                    }
                }
            }
        }

        return $baris;
    }

    /**
     * @param  array<string, mixed>  $sasaran
     * @return list<array<string, mixed>>
     */
    private function barisKro(string $tahun, string $namaOpd, int $pemilik, array $sasaran): array
    {
        $baris = [];
        foreach ($sasaran['program'] as $program) {
            foreach ($program['kegiatan'] as $kegiatan) {
                foreach ($kegiatan['sub'] as $sub) {
                    $baris[] = $this->cap($pemilik, [
                        'TAHUN PENILAIAN' => $tahun,
                        'SASARAN RENSTRA' => $sasaran['sasaran_renstra'],
                        ...$this->tingkat('PROGRAM PD', $program),
                        ...$this->tingkat('KEGIATAN PD', $kegiatan),
                        ...$this->tingkat('SUBKEGIATAN PD', $sub),
                        self::KOLOM_OPD => $namaOpd,
                    ]);
                }
            }
        }

        return $baris;
    }

    /**
     * Lima kolom satu tingkat: nama, indikator, baseline, target, satuan.
     *
     * @param  array<string, mixed>  $node
     * @return array<string, string>
     */
    private function tingkat(string $kolom, array $node): array
    {
        return [
            $kolom => $node['teks'],
            "IK {$kolom}" => $node['ik'],
            "BASELINE IK {$kolom}" => $node['baseline'],
            "TARGET IK {$kolom}" => $node['target'],
            "SATUAN IK {$kolom}" => $node['satuan'],
        ];
    }

    /**
     * Isian kosong disimpan NULL, sama seperti isian formulir (ConvertEmptyStringsToNull).
     *
     * @param  array<string, mixed>  $nilai
     * @return array<string, mixed>
     */
    private function cap(int $pemilik, array $nilai): array
    {
        $baris = ['user_id' => $pemilik];
        foreach ($nilai as $kolom => $isi) {
            $baris[$kolom] = is_string($isi) && trim($isi) === '' ? null : $isi;
        }
        $baris['created_at'] = now();
        $baris['updated_at'] = now();

        return $baris;
    }

    /**
     * @param  list<string>  $kolom
     * @return array<string, true>
     */
    private function rantaiAda(string $tabel, array $kolom): array
    {
        $ada = [];
        DB::table($tabel)->select($kolom)->orderBy('id')->chunk(1000, function ($daftar) use (&$ada, $kolom) {
            foreach ($daftar as $baris) {
                $ada[$this->kunci((array) $baris, $kolom)] = true;
            }
        });

        return $ada;
    }

    /**
     * @param  array<string, mixed>  $baris
     * @param  list<string>  $kolom
     */
    private function kunci(array $baris, array $kolom): string
    {
        return implode('|', array_map(
            fn ($k) => mb_strtolower(trim((string) preg_replace('/\s+/u', ' ', (string) ($baris[$k] ?? '')))),
            $kolom,
        ));
    }
}

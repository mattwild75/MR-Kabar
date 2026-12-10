<?php

namespace App\Services;

use App\Models\KroPd;
use App\Models\KrsPd;
use App\Models\KrsPemda;
use App\Models\User;
use App\Support\TextNormalizer;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Aturan hierarki kertas kerja konteks risiko: I_a KRS Pemda, II_a KRS PD,
 * dan III_a KRO PD (temuan audit R-16).
 *
 * Ketiganya dulu hidup sebagai tiga salinan di KrsPemdaController,
 * KrsPdController, dan KroPdController — perbaikan di satu tempat harus
 * diingat untuk dua tempat lain, dan beberapa kali terlupa. Di sini satu
 * rumah untuk:
 *
 *  - membangun pohon dari tabel datar (penomoran, pemisahan prioritas dan
 *    non-prioritas, penggabungan kartu program non-prioritas I_a);
 *  - daftar saran isian dan peta isi otomatis Program dari tingkat di atasnya;
 *  - mencari, menyunting, dan menghapus seluruh baris pembentuk satu simpul;
 *  - menyelaraskan himpunan baris program non-prioritas I_a dengan kartunya;
 *  - Ambil Data III_a dari II_a.
 *
 * Kode hierarki tidak disimpan: ia diberikan menurut urutan baris (urutan ID),
 * sama dengan KrsIrsSyncService / KrsIrsPdSyncService / KroIroPdSyncService.
 * Keluaran pohon di sini dibandingkan byte-per-byte dengan keluaran controller
 * lama saat pemindahannya (10 Desember 2026).
 */
class HierarkiRisikoService
{
    /** Kolom isian I_a KRS Pemda, urut seperti form dan Lampiran Perdep. */
    public const KOLOM_KRS_PEMDA = [
        'VISI',
        'MISI',
        'TUJUAN RPJMD',
        'IK TUJUAN RPJMD',
        'BASELINE IK TUJUAN RPJMD',
        'TARGET IK TUJUAN RPJMD',
        'SATUAN IK TUJUAN RPJMD',
        'OPD IK TUJUAN RPJMD',
        'SASARAN RPJMD',
        'IK SASARAN RPJMD',
        'BASELINE IK SASARAN RPJMD',
        'TARGET IK SASARAN RPJMD',
        'SATUAN IK SASARAN RPJMD',
        'OPD IK SASARAN RPJMD',
        'PROGRAM PRIORITAS',
        'OUTCOME PROGRAM PRIORITAS',
        'IK PROGRAM',
        'BASELINE IK PROGRAM',
        'TARGET IK PROGRAM',
        'SATUAN IK PROGRAM',
        'OPD IK PROGRAM',
        'OPD PENANGGUNGJAWAB PROGRAM',
    ];

    /** Kolom isian II_a KRS PD. */
    public const KOLOM_KRS_PD = [
        'SASARAN RPJMD',
        'TUJUAN STRATEGIS PD',
        'IK TUJUAN STRATEGIS PD',
        'BASELINE IK TUJUAN STRATEGIS PD',
        'TARGET IK TUJUAN STRATEGIS PD',
        'SATUAN IK TUJUAN STRATEGIS PD',
        'SASARAN STRATEGIS PD',
        'IK SASARAN STRATEGIS PD',
        'BASELINE IK SASARAN STRATEGIS PD',
        'TARGET IK SASARAN STRATEGIS PD',
        'SATUAN IK SASARAN STRATEGIS PD',
        'PROGRAM PD',
        'IK PROGRAM PD',
        'BASELINE IK PROGRAM PD',
        'TARGET IK PROGRAM PD',
        'SATUAN IK PROGRAM PD',
        'KEGIATAN PD',
        'IK KEGIATAN PD',
        'BASELINE IK KEGIATAN PD',
        'TARGET IK KEGIATAN PD',
        'SATUAN IK KEGIATAN PD',
        'SUBKEGIATAN PD',
        'IK SUBKEGIATAN PD',
        'BASELINE IK SUBKEGIATAN PD',
        'TARGET IK SUBKEGIATAN PD',
        'SATUAN IK SUBKEGIATAN PD',
        'OPD PENANGGUNG JAWAB KEGIATAN',
    ];

    /** Kolom isian III_a KRO PD. */
    public const KOLOM_KRO_PD = [
        'SASARAN RENSTRA',
        'PROGRAM PD',
        'IK PROGRAM PD',
        'BASELINE IK PROGRAM PD',
        'TARGET IK PROGRAM PD',
        'SATUAN IK PROGRAM PD',
        'KEGIATAN PD',
        'IK KEGIATAN PD',
        'BASELINE IK KEGIATAN PD',
        'TARGET IK KEGIATAN PD',
        'SATUAN IK KEGIATAN PD',
        'SUBKEGIATAN PD',
        'IK SUBKEGIATAN PD',
        'BASELINE IK SUBKEGIATAN PD',
        'TARGET IK SUBKEGIATAN PD',
        'SATUAN IK SUBKEGIATAN PD',
        'OPD PENANGGUNG JAWAB KEGIATAN',
    ];

    /**
     * Per kertas kerja: model, kolom akar (penentu prioritas), kolom isian,
     * kolom milik tiap simpul non-daun, dan kolom pengenal simpul.
     *
     * "kolom simpul" — meng-edit sebuah simpul hanya mengubah kolom-kolom ini
     * di SELURUH baris pembentuknya; kolom tingkat lain tidak disentuh.
     *
     * "kolom pengenal" — teks simpul itu sendiri + seluruh leluhurnya, supaya
     * tidak keliru mengubah simpul lain yang kebetulan bertuliskan sama di
     * cabang berbeda. Varian "_np" = NON-PRIORITAS: tidak menurun dari akar,
     * jadi dikenali HANYA dari Program (+Kegiatan), dan barisnya disyaratkan
     * non-prioritas supaya tak keliru kena program prioritas bernama sama.
     *
     * Akar II_a (SASARAN RPJMD) dan III_a (SASARAN RENSTRA) sengaja tidak
     * punya kolom simpul: keduanya rujukan yang dipilih lewat daftar, bukan
     * simpul yang disunting.
     */
    private const KERTAS = [
        'krs_pemda' => [
            'model' => KrsPemda::class,
            'akar' => 'SASARAN RPJMD',
            'kolom' => self::KOLOM_KRS_PEMDA,
            'simpul' => [
                'visi' => ['VISI'],
                'misi' => ['MISI'],
                'tujuan' => [
                    'TUJUAN RPJMD', 'IK TUJUAN RPJMD', 'BASELINE IK TUJUAN RPJMD',
                    'TARGET IK TUJUAN RPJMD', 'SATUAN IK TUJUAN RPJMD', 'OPD IK TUJUAN RPJMD',
                ],
                'sasaran' => [
                    'SASARAN RPJMD', 'IK SASARAN RPJMD', 'BASELINE IK SASARAN RPJMD',
                    'TARGET IK SASARAN RPJMD', 'SATUAN IK SASARAN RPJMD', 'OPD IK SASARAN RPJMD',
                ],
            ],
            'pengenal' => [
                'visi' => ['VISI'],
                'misi' => ['VISI', 'MISI'],
                'tujuan' => ['VISI', 'MISI', 'TUJUAN RPJMD'],
                'sasaran' => ['VISI', 'MISI', 'TUJUAN RPJMD', 'SASARAN RPJMD'],
            ],
        ],
        'krs_pd' => [
            'model' => KrsPd::class,
            'akar' => 'SASARAN RPJMD',
            'kolom' => self::KOLOM_KRS_PD,
            'simpul' => [
                'tujuan' => [
                    'TUJUAN STRATEGIS PD', 'IK TUJUAN STRATEGIS PD', 'BASELINE IK TUJUAN STRATEGIS PD',
                    'TARGET IK TUJUAN STRATEGIS PD', 'SATUAN IK TUJUAN STRATEGIS PD',
                ],
                'sasaran' => [
                    'SASARAN STRATEGIS PD', 'IK SASARAN STRATEGIS PD', 'BASELINE IK SASARAN STRATEGIS PD',
                    'TARGET IK SASARAN STRATEGIS PD', 'SATUAN IK SASARAN STRATEGIS PD',
                ],
                'program' => [
                    'PROGRAM PD', 'IK PROGRAM PD', 'BASELINE IK PROGRAM PD',
                    'TARGET IK PROGRAM PD', 'SATUAN IK PROGRAM PD',
                ],
                'kegiatan' => [
                    'KEGIATAN PD', 'IK KEGIATAN PD', 'BASELINE IK KEGIATAN PD',
                    'TARGET IK KEGIATAN PD', 'SATUAN IK KEGIATAN PD',
                ],
            ],
            'pengenal' => [
                'tujuan' => ['SASARAN RPJMD', 'TUJUAN STRATEGIS PD'],
                'sasaran' => ['SASARAN RPJMD', 'TUJUAN STRATEGIS PD', 'SASARAN STRATEGIS PD'],
                'program' => ['SASARAN RPJMD', 'TUJUAN STRATEGIS PD', 'SASARAN STRATEGIS PD', 'PROGRAM PD'],
                'kegiatan' => ['SASARAN RPJMD', 'TUJUAN STRATEGIS PD', 'SASARAN STRATEGIS PD', 'PROGRAM PD', 'KEGIATAN PD'],
                'program_np' => ['PROGRAM PD'],
                'kegiatan_np' => ['PROGRAM PD', 'KEGIATAN PD'],
            ],
        ],
        'kro_pd' => [
            'model' => KroPd::class,
            'akar' => 'SASARAN RENSTRA',
            'kolom' => self::KOLOM_KRO_PD,
            'simpul' => [
                'program' => [
                    'PROGRAM PD', 'IK PROGRAM PD', 'BASELINE IK PROGRAM PD',
                    'TARGET IK PROGRAM PD', 'SATUAN IK PROGRAM PD',
                ],
                'kegiatan' => [
                    'KEGIATAN PD', 'IK KEGIATAN PD', 'BASELINE IK KEGIATAN PD',
                    'TARGET IK KEGIATAN PD', 'SATUAN IK KEGIATAN PD',
                ],
            ],
            'pengenal' => [
                'program' => ['SASARAN RENSTRA', 'PROGRAM PD'],
                'kegiatan' => ['SASARAN RENSTRA', 'PROGRAM PD', 'KEGIATAN PD'],
                'program_np' => ['PROGRAM PD'],
                'kegiatan_np' => ['PROGRAM PD', 'KEGIATAN PD'],
            ],
        ],
    ];

    /** Nilai yang dibaca sebagai "kosong" — termasuk sentinel data lama. */
    private const KOSONG = ['', '-', 'Tidak Ada Data'];

    /* ------------------------------------------------------------------ */
    /*  Teks */
    /* ------------------------------------------------------------------ */

    /**
     * Membuang label lama (mis. "Misi 1 : ", "IK Tujuan 2.3 : ") dari data
     * yang dulu diproses FormatHierarchy versi VBA. Hanya memotong bila awal
     * teks benar-benar berpola label — teks asli yang kebetulan memuat ":"
     * tidak dirusak. Lihat TextNormalizer::removeLabel().
     */
    public function bersihkan(string $nilai): string
    {
        return TextNormalizer::removeLabel($nilai);
    }

    /**
     * Kunci pencocokan: label dibuang, spasi dirapikan, huruf kecil — supaya
     * beda kapitalisasi ("Stunting dan" vs "Stunting Dan") tidak memecah
     * rujukan. Selaras dengan matchKey() di layanan sinkronisasi.
     */
    public function kunci(string $nilai): string
    {
        return TextNormalizer::matchKey($nilai);
    }

    private function kosong(string $nilai): bool
    {
        return in_array($nilai, self::KOSONG, true);
    }

    /**
     * Prioritas bila menurun dari akarnya (kolom akar terisi nyata). Cek
     * "-"/"Tidak Ada Data" dipertahankan untuk membaca data lama yang masih
     * menyimpan sentinel.
     */
    private function prioritas(object $baris, string $kolomAkar): bool
    {
        return ! $this->kosong($this->bersihkan((string) $baris->{$kolomAkar}));
    }

    /**
     * Nilai bersih seluruh kolom isian satu baris, untuk "raw" pada simpul
     * daun — kolom OPD dipangkas saja (tanpa buang label) karena memuat
     * daftar nama, bukan teks berlabel.
     *
     * @param  list<string>  $kolom
     * @param  list<string>  $kolomOpd
     */
    private function mentah(object $baris, array $kolom, array $kolomOpd): object
    {
        return (object) array_combine(
            $kolom,
            array_map(fn ($f) => in_array($f, $kolomOpd, true)
                ? trim((string) $baris->{$f})
                : $this->bersihkan((string) $baris->{$f}), $kolom)
        );
    }

    /* ------------------------------------------------------------------ */
    /*  Pohon I_a KRS Pemda */
    /* ------------------------------------------------------------------ */

    /**
     * Visi -> Misi -> Tujuan -> Sasaran -> Program dari tabel datar. Baris
     * sumber tidak terurut per Misi, jadi tiap tingkat di-dedup berdasarkan
     * NILAI TEKS-nya (bukan "berubah dari baris sebelumnya"). Nomor kode
     * mengikuti urutan kemunculan pertama. Program tidak di-dedup: satu baris
     * = satu Program, membawa id aslinya.
     *
     * Program tanpa Sasaran RPJMD (non-prioritas) menjadi simpul teratas
     * tersendiri sejajar Visi — lihat pohonNonPrioritasKrsPemda().
     *
     * @param  iterable<object>  $baris
     */
    public function pohonKrsPemda(iterable $baris): array
    {
        $visis = [];
        $visiIndex = [];
        $misiIndex = [];
        $tujuanIndex = [];
        $sasaranIndex = [];

        $nextVisiNo = 1;
        $nextMisiNo = 1;

        $prioritasRows = [];
        $nonPrioritasRows = [];
        foreach ($baris as $row) {
            if ($this->prioritas($row, 'SASARAN RPJMD')) {
                $prioritasRows[] = $row;
            } else {
                $nonPrioritasRows[] = $row;
            }
        }

        foreach ($prioritasRows as $row) {
            $visiVal = $this->bersihkan((string) $row->VISI);
            $misiVal = $this->bersihkan((string) $row->MISI);
            $tujuanVal = $this->bersihkan((string) $row->{'TUJUAN RPJMD'});
            $sasaranVal = $this->bersihkan((string) $row->{'SASARAN RPJMD'});
            $programVal = $this->bersihkan((string) $row->{'PROGRAM PRIORITAS'});

            if (! isset($visiIndex[$visiVal])) {
                $visiNo = $nextVisiNo++;
                $visiIndex[$visiVal] = $visiNo;
                $visis[$visiNo] = [
                    'id' => $visiNo,
                    'deskripsi' => $visiVal,
                    'misis' => [],
                ];
            }
            $visiNo = $visiIndex[$visiVal];
            $misis = &$visis[$visiNo]['misis'];

            // Di-scope per Visi, bukan global — dua Misi dari Visi berbeda
            // yang bertuliskan sama tidak boleh digabung jadi satu simpul.
            $misiKey = $visiNo.'|'.$misiVal;
            if (! isset($misiIndex[$misiKey])) {
                $misiNo = $nextMisiNo++;
                $misiIndex[$misiKey] = $misiNo;
                $misis[$misiNo] = [
                    'id' => $misiNo,
                    'kode' => (string) $misiNo,
                    'deskripsi' => $misiVal,
                    'tujuans' => [],
                    '_nextTujuanNo' => 1,
                ];
            }
            $misiNo = $misiIndex[$misiKey];

            $tujuanKey = $misiNo.'|'.$tujuanVal;
            if (! isset($tujuanIndex[$tujuanKey])) {
                $tujuanNo = $misis[$misiNo]['_nextTujuanNo']++;
                $tujuanIndex[$tujuanKey] = $tujuanNo;
                $tujuanKode = "{$misiNo}.{$tujuanNo}";
                $misis[$misiNo]['tujuans'][$tujuanNo] = [
                    'id' => $tujuanKode,
                    'kode' => $tujuanKode,
                    'deskripsi' => $tujuanVal,
                    'ik_tujuan' => $this->bersihkan((string) $row->{'IK TUJUAN RPJMD'}),
                    'baseline_ik_tujuan' => $this->bersihkan((string) $row->{'BASELINE IK TUJUAN RPJMD'}),
                    'target_ik_tujuan' => $this->bersihkan((string) $row->{'TARGET IK TUJUAN RPJMD'}),
                    'satuan_ik_tujuan' => $this->bersihkan((string) $row->{'SATUAN IK TUJUAN RPJMD'}),
                    'opd_ik_tujuan' => $this->bersihkan((string) $row->{'OPD IK TUJUAN RPJMD'}),
                    'sasarans' => [],
                    '_nextSasaranNo' => 1,
                ];
            }
            $tujuanNo = $tujuanIndex[$tujuanKey];

            $sasaranKey = $misiNo.'|'.$tujuanNo.'|'.$sasaranVal;
            if (! isset($sasaranIndex[$sasaranKey])) {
                $sasaranNo = $misis[$misiNo]['tujuans'][$tujuanNo]['_nextSasaranNo']++;
                $sasaranIndex[$sasaranKey] = $sasaranNo;
                $sasaranKode = "{$misiNo}.{$tujuanNo}.{$sasaranNo}";
                $misis[$misiNo]['tujuans'][$tujuanNo]['sasarans'][$sasaranNo] = [
                    'id' => $sasaranKode,
                    'kode' => $sasaranKode,
                    'deskripsi' => $sasaranVal,
                    'ik_sasaran' => $this->bersihkan((string) $row->{'IK SASARAN RPJMD'}),
                    'baseline_ik_sasaran' => $this->bersihkan((string) $row->{'BASELINE IK SASARAN RPJMD'}),
                    'target_ik_sasaran' => $this->bersihkan((string) $row->{'TARGET IK SASARAN RPJMD'}),
                    'satuan_ik_sasaran' => $this->bersihkan((string) $row->{'SATUAN IK SASARAN RPJMD'}),
                    'opd_ik_sasaran' => $this->bersihkan((string) $row->{'OPD IK SASARAN RPJMD'}),
                    'programs' => [],
                ];
            }
            $sasaranNo = $sasaranIndex[$sasaranKey];

            $programNo = count($misis[$misiNo]['tujuans'][$tujuanNo]['sasarans'][$sasaranNo]['programs']) + 1;
            $programKode = "{$misiNo}.{$tujuanNo}.{$sasaranNo}.{$programNo}";
            $misis[$misiNo]['tujuans'][$tujuanNo]['sasarans'][$sasaranNo]['programs'][] = [
                'id' => $row->id,
                'kode' => $programKode,
                'nama' => $programVal,
                'is_prioritas' => true,
                'outcome' => $this->bersihkan((string) $row->{'OUTCOME PROGRAM PRIORITAS'}),
                'ik_program' => $this->bersihkan((string) $row->{'IK PROGRAM'}),
                'baseline_ik_program' => $this->bersihkan((string) $row->{'BASELINE IK PROGRAM'}),
                'target_ik_program' => $this->bersihkan((string) $row->{'TARGET IK PROGRAM'}),
                'satuan_ik_program' => $this->bersihkan((string) $row->{'SATUAN IK PROGRAM'}),
                'opd_penanggungjawab' => trim((string) $row->{'OPD PENANGGUNGJAWAB PROGRAM'}),
                'raw' => (object) [
                    'VISI' => $this->bersihkan((string) $row->VISI),
                    'MISI' => $misiVal,
                    'TUJUAN RPJMD' => $tujuanVal,
                    'IK TUJUAN RPJMD' => $this->bersihkan((string) $row->{'IK TUJUAN RPJMD'}),
                    'BASELINE IK TUJUAN RPJMD' => $this->bersihkan((string) $row->{'BASELINE IK TUJUAN RPJMD'}),
                    'TARGET IK TUJUAN RPJMD' => $this->bersihkan((string) $row->{'TARGET IK TUJUAN RPJMD'}),
                    'SATUAN IK TUJUAN RPJMD' => $this->bersihkan((string) $row->{'SATUAN IK TUJUAN RPJMD'}),
                    'SASARAN RPJMD' => $sasaranVal,
                    'IK SASARAN RPJMD' => $this->bersihkan((string) $row->{'IK SASARAN RPJMD'}),
                    'BASELINE IK SASARAN RPJMD' => $this->bersihkan((string) $row->{'BASELINE IK SASARAN RPJMD'}),
                    'TARGET IK SASARAN RPJMD' => $this->bersihkan((string) $row->{'TARGET IK SASARAN RPJMD'}),
                    'SATUAN IK SASARAN RPJMD' => $this->bersihkan((string) $row->{'SATUAN IK SASARAN RPJMD'}),
                    'PROGRAM PRIORITAS' => $programVal,
                    'OUTCOME PROGRAM PRIORITAS' => $this->bersihkan((string) $row->{'OUTCOME PROGRAM PRIORITAS'}),
                    'IK PROGRAM' => $this->bersihkan((string) $row->{'IK PROGRAM'}),
                    'BASELINE IK PROGRAM' => $this->bersihkan((string) $row->{'BASELINE IK PROGRAM'}),
                    'TARGET IK PROGRAM' => $this->bersihkan((string) $row->{'TARGET IK PROGRAM'}),
                    'SATUAN IK PROGRAM' => $this->bersihkan((string) $row->{'SATUAN IK PROGRAM'}),
                    'OPD PENANGGUNGJAWAB PROGRAM' => trim((string) $row->{'OPD PENANGGUNGJAWAB PROGRAM'}),
                ],
            ];
        }
        unset($misis);

        $tree = $this->rapikanVisi($visis);
        foreach ($this->pohonNonPrioritasKrsPemda($nonPrioritasRows) as $node) {
            $tree[] = $node;
        }

        return $tree;
    }

    /**
     * Program non-prioritas I_a: satu simpul = SATU PROGRAM UNIK, bukan satu
     * baris dan bukan satu pasangan program-perangkat daerah.
     *
     * Program non-prioritas lazim dipakai puluhan perangkat daerah ("Program
     * Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota" tercatat pada 50
     * perangkat daerah). Yang digabung adalah PERANGKAT DAERAHNYA, dikumpulkan
     * per indikator; indikator dengan baseline/target/satuan berbeda otomatis
     * dipecah karena kuncinya memuat ketiga nilai itu. Satu sel OPD bisa
     * memuat banyak nama dipisah baris baru (pemilih kotak centang).
     *
     * @param  list<object>  $rows
     */
    private function pohonNonPrioritasKrsPemda(array $rows): array
    {
        $nodes = [];
        $programIndex = [];
        $nextNo = 1;
        $indikator = [];   // program => [kunci indikator => data + daftar OPD]
        $kolomOpd = ['OPD PENANGGUNGJAWAB PROGRAM', 'OPD IK TUJUAN RPJMD', 'OPD IK SASARAN RPJMD', 'OPD IK PROGRAM'];

        foreach ($rows as $row) {
            $programVal = $this->bersihkan((string) $row->{'PROGRAM PRIORITAS'});
            $opdVal = trim((string) $row->{'OPD PENANGGUNGJAWAB PROGRAM'});

            if (! isset($programIndex[$programVal])) {
                $no = $nextNo++;
                $programIndex[$programVal] = count($nodes);
                $indikator[$programVal] = [];

                $nodes[] = [
                    'id' => $row->id,
                    'kode' => "NP.{$no}",
                    'nama' => $programVal,
                    'is_prioritas' => false,
                    'is_non_prioritas' => true,
                    'outcome' => $this->bersihkan((string) $row->{'OUTCOME PROGRAM PRIORITAS'}),
                    'ik_program' => '',
                    'baseline_ik_program' => '',
                    'target_ik_program' => '',
                    'satuan_ik_program' => '',
                    'opd_penanggungjawab' => '',
                    'raw' => $this->mentah($row, self::KOLOM_KRS_PEMDA, $kolomOpd),
                ];
            }

            $ik = $this->bersihkan((string) $row->{'IK PROGRAM'});
            $baseline = $this->bersihkan((string) $row->{'BASELINE IK PROGRAM'});
            $target = $this->bersihkan((string) $row->{'TARGET IK PROGRAM'});
            $satuan = $this->bersihkan((string) $row->{'SATUAN IK PROGRAM'});
            $kunci = $ik.'|'.$baseline.'|'.$target.'|'.$satuan;

            if (! isset($indikator[$programVal][$kunci])) {
                $indikator[$programVal][$kunci] = [
                    'ik' => $ik,
                    'baseline' => $baseline,
                    'target' => $target,
                    'satuan' => $satuan,
                    'opd' => [],
                ];
            }
            foreach (preg_split('/\r?\n/', $opdVal) as $satu) {
                $satu = trim($satu);
                if ($satu === '' || $satu === '-' || mb_strtolower($satu) === 'tidak ada data') {
                    continue;
                }
                if (! in_array($satu, $indikator[$programVal][$kunci]['opd'], true)) {
                    $indikator[$programVal][$kunci]['opd'][] = $satu;
                }
            }
        }

        // Tiap indikator satu baris pada tabel IK; pengampunya pada baris yang
        // sama dipisah koma (IkInfo menggambar dengan whitespace-pre-line).
        foreach ($indikator as $programVal => $daftar) {
            $i = $programIndex[$programVal];
            $semuaOpd = [];
            foreach (['ik', 'baseline', 'target', 'satuan'] as $bagian) {
                $nodes[$i][
                    $bagian === 'ik' ? 'ik_program' : "{$bagian}_ik_program"
                ] = implode("\n", array_column($daftar, $bagian));
            }
            $nodes[$i]['opd_penanggungjawab'] = implode("\n", array_map(
                fn ($d) => implode(', ', $d['opd']),
                $daftar,
            ));
            foreach ($daftar as $d) {
                foreach ($d['opd'] as $o) {
                    $semuaOpd[$o] = true;
                }
            }
            // Daftar ringkas tanpa pengulangan untuk lencana di kepala kartu.
            $nodes[$i]['opd_daftar'] = array_keys($semuaOpd);
        }

        return $nodes;
    }

    /* ------------------------------------------------------------------ */
    /*  Pohon II_a KRS PD dan III_a KRO PD */
    /* ------------------------------------------------------------------ */

    /**
     * Sasaran RPJMD (rujukan) -> Tujuan PD -> Sasaran PD -> Program ->
     * Kegiatan -> SubKegiatan. Kode turunan memakai KODE ASLI Sasaran RPJMD
     * dari I_a sebagai awalan (mis. Tujuan PD "1.1.1.1"), supaya rantai
     * penomoran utuh dari Misi sampai SubKegiatan.
     *
     * @param  iterable<object>  $baris
     * @param  array<string, string>  $kodeSasaranRpjmd  kunci() -> kode
     */
    public function pohonKrsPd(iterable $baris, array $kodeSasaranRpjmd = []): array
    {
        $sasaranRpjmds = [];
        $sasaranRpjmdIndex = [];
        $tujuanIndex = [];
        $sasaranPdIndex = [];
        $programIndex = [];
        $kegiatanIndex = [];

        $prioritasRows = [];
        $nonPrioritasRows = [];
        foreach ($baris as $row) {
            if ($this->prioritas($row, 'SASARAN RPJMD')) {
                $prioritasRows[] = $row;
            } else {
                $nonPrioritasRows[] = $row;
            }
        }

        foreach ($prioritasRows as $row) {
            $sasaranRpjmdVal = $this->bersihkan((string) $row->{'SASARAN RPJMD'});
            $tujuanVal = $this->bersihkan((string) $row->{'TUJUAN STRATEGIS PD'});
            $sasaranPdVal = $this->bersihkan((string) $row->{'SASARAN STRATEGIS PD'});
            $programVal = $this->bersihkan((string) $row->{'PROGRAM PD'});
            $kegiatanVal = $this->bersihkan((string) $row->{'KEGIATAN PD'});
            $subkegiatanVal = $this->bersihkan((string) $row->{'SUBKEGIATAN PD'});

            // Dedup akar memakai kunci ternormalisasi, konsisten dengan
            // penentuan kodenya — kalau per teks mentah, dua baris yang cuma
            // beda kapitalisasi mendapat kode sama tapi dianggap dua simpul,
            // dan yang kedua menimpa yang pertama (simpul yatim).
            $sasaranRpjmdMk = $this->kunci($sasaranRpjmdVal);
            $sasaranRpjmdKode = $kodeSasaranRpjmd[$sasaranRpjmdMk] ?? $sasaranRpjmdVal;

            if (! isset($sasaranRpjmdIndex[$sasaranRpjmdMk])) {
                $sasaranRpjmdIndex[$sasaranRpjmdMk] = true;
                $sasaranRpjmds[$sasaranRpjmdKode] = [
                    'id' => $sasaranRpjmdKode,
                    'kode' => $sasaranRpjmdKode,
                    'deskripsi' => $sasaranRpjmdVal,
                    'tujuans' => [],
                    '_nextTujuanNo' => 1,
                ];
            }
            $sasaranRpjmdNo = $sasaranRpjmdKode;
            $sasaranRpjmd = &$sasaranRpjmds[$sasaranRpjmdNo];

            $tujuanKey = $sasaranRpjmdNo.'|'.$tujuanVal;
            if (! isset($tujuanIndex[$tujuanKey])) {
                $tujuanNo = $sasaranRpjmd['_nextTujuanNo']++;
                $tujuanIndex[$tujuanKey] = $tujuanNo;
                $tujuanKode = "{$sasaranRpjmdNo}.{$tujuanNo}";
                $sasaranRpjmd['tujuans'][$tujuanNo] = [
                    'id' => $tujuanKode,
                    'kode' => $tujuanKode,
                    'deskripsi' => $tujuanVal,
                    'ik_tujuan' => $this->bersihkan((string) $row->{'IK TUJUAN STRATEGIS PD'}),
                    'baseline_ik_tujuan' => $this->bersihkan((string) $row->{'BASELINE IK TUJUAN STRATEGIS PD'}),
                    'target_ik_tujuan' => $this->bersihkan((string) $row->{'TARGET IK TUJUAN STRATEGIS PD'}),
                    'satuan_ik_tujuan' => $this->bersihkan((string) $row->{'SATUAN IK TUJUAN STRATEGIS PD'}),
                    'sasarans' => [],
                    '_nextSasaranNo' => 1,
                ];
            }
            $tujuanNo = $tujuanIndex[$tujuanKey];

            $sasaranPdKey = $sasaranRpjmdNo.'|'.$tujuanNo.'|'.$sasaranPdVal;
            if (! isset($sasaranPdIndex[$sasaranPdKey])) {
                $sasaranPdNo = $sasaranRpjmd['tujuans'][$tujuanNo]['_nextSasaranNo']++;
                $sasaranPdIndex[$sasaranPdKey] = $sasaranPdNo;
                $sasaranPdKode = "{$sasaranRpjmdNo}.{$tujuanNo}.{$sasaranPdNo}";
                $sasaranRpjmd['tujuans'][$tujuanNo]['sasarans'][$sasaranPdNo] = [
                    'id' => $sasaranPdKode,
                    'kode' => $sasaranPdKode,
                    'deskripsi' => $sasaranPdVal,
                    'ik_sasaran' => $this->bersihkan((string) $row->{'IK SASARAN STRATEGIS PD'}),
                    'baseline_ik_sasaran' => $this->bersihkan((string) $row->{'BASELINE IK SASARAN STRATEGIS PD'}),
                    'target_ik_sasaran' => $this->bersihkan((string) $row->{'TARGET IK SASARAN STRATEGIS PD'}),
                    'satuan_ik_sasaran' => $this->bersihkan((string) $row->{'SATUAN IK SASARAN STRATEGIS PD'}),
                    'programs' => [],
                    '_nextProgramNo' => 1,
                ];
            }
            $sasaranPdNo = $sasaranPdIndex[$sasaranPdKey];

            // Baris penanda Sasaran tanpa Program: Sasaran yang semua
            // programnya non-prioritas tetap tampil dengan indikatornya
            // (migrasi 2026_11_28_000003), tanpa kotak program kosong.
            if ($programVal === '') {
                continue;
            }

            $programKey = $sasaranRpjmdNo.'|'.$tujuanNo.'|'.$sasaranPdNo.'|'.$programVal;
            if (! isset($programIndex[$programKey])) {
                $programNo = $sasaranRpjmd['tujuans'][$tujuanNo]['sasarans'][$sasaranPdNo]['_nextProgramNo']++;
                $programIndex[$programKey] = $programNo;
                $programKode = "{$sasaranRpjmdNo}.{$tujuanNo}.{$sasaranPdNo}.{$programNo}";
                $sasaranRpjmd['tujuans'][$tujuanNo]['sasarans'][$sasaranPdNo]['programs'][$programNo] = [
                    'id' => $programKode,
                    'kode' => $programKode,
                    'deskripsi' => $programVal,
                    'is_prioritas' => true,
                    'ik_program' => $this->bersihkan((string) $row->{'IK PROGRAM PD'}),
                    'baseline_ik_program' => $this->bersihkan((string) $row->{'BASELINE IK PROGRAM PD'}),
                    'target_ik_program' => $this->bersihkan((string) $row->{'TARGET IK PROGRAM PD'}),
                    'satuan_ik_program' => $this->bersihkan((string) $row->{'SATUAN IK PROGRAM PD'}),
                    'kegiatans' => [],
                    '_nextKegiatanNo' => 1,
                ];
            }
            $programNo = $programIndex[$programKey];
            // Dihitung ulang tiap baris: bila urutan barisnya selang-seling,
            // kode sisa baris sebelumnya tidak boleh terpakai.
            $programKode = "{$sasaranRpjmdNo}.{$tujuanNo}.{$sasaranPdNo}.{$programNo}";

            $kegiatanKey = $programKey.'|'.$kegiatanVal;
            if (! isset($kegiatanIndex[$kegiatanKey])) {
                $kegiatanNo = $sasaranRpjmd['tujuans'][$tujuanNo]['sasarans'][$sasaranPdNo]['programs'][$programNo]['_nextKegiatanNo']++;
                $kegiatanIndex[$kegiatanKey] = $kegiatanNo;
                $kegiatanKode = "{$programKode}.{$kegiatanNo}";
                $sasaranRpjmd['tujuans'][$tujuanNo]['sasarans'][$sasaranPdNo]['programs'][$programNo]['kegiatans'][$kegiatanNo] = $this->simpulKegiatan($row, $kegiatanKode, $kegiatanVal);
            }
            $kegiatanNo = $kegiatanIndex[$kegiatanKey];
            $kegiatanKode = "{$programKode}.{$kegiatanNo}";

            $subkegiatanNo = count($sasaranRpjmd['tujuans'][$tujuanNo]['sasarans'][$sasaranPdNo]['programs'][$programNo]['kegiatans'][$kegiatanNo]['subkegiatans']) + 1;
            $sasaranRpjmd['tujuans'][$tujuanNo]['sasarans'][$sasaranPdNo]['programs'][$programNo]['kegiatans'][$kegiatanNo]['subkegiatans'][] = $this->simpulSubkegiatan($row, "{$kegiatanKode}.{$subkegiatanNo}", $subkegiatanVal, self::KOLOM_KRS_PD);
        }
        unset($sasaranRpjmd);

        $tree = $this->rapikanSasaranRpjmd($sasaranRpjmds);
        foreach ($this->pohonNonPrioritasPd($nonPrioritasRows, self::KOLOM_KRS_PD) as $node) {
            $tree[] = $node;
        }

        return $tree;
    }

    /**
     * Sasaran Renstra (rujukan) -> Program -> Kegiatan -> SubKegiatan; satu
     * tingkat lebih sedikit dari II_a karena Tujuan/Sasaran Strategis PD sudah
     * dirujuk lewat Sasaran Renstra. Kode akar memakai kode asli Sasaran
     * Strategis PD dari tabel gabungan II_b (mis. "1.1.1.1").
     *
     * @param  iterable<object>  $baris
     * @param  array<string, string>  $kodeSasaranRenstra  kunci() -> kode
     */
    public function pohonKroPd(iterable $baris, array $kodeSasaranRenstra = []): array
    {
        $sasaranRenstras = [];
        $sasaranRenstraIndex = [];
        $programIndex = [];
        $kegiatanIndex = [];

        $prioritasRows = [];
        $nonPrioritasRows = [];
        foreach ($baris as $row) {
            if ($this->prioritas($row, 'SASARAN RENSTRA')) {
                $prioritasRows[] = $row;
            } else {
                $nonPrioritasRows[] = $row;
            }
        }

        foreach ($prioritasRows as $row) {
            $sasaranRenstraVal = $this->bersihkan((string) $row->{'SASARAN RENSTRA'});
            $programVal = $this->bersihkan((string) $row->{'PROGRAM PD'});
            $kegiatanVal = $this->bersihkan((string) $row->{'KEGIATAN PD'});
            $subkegiatanVal = $this->bersihkan((string) $row->{'SUBKEGIATAN PD'});

            $sasaranRenstraMk = $this->kunci($sasaranRenstraVal);
            $sasaranRenstraKode = $kodeSasaranRenstra[$sasaranRenstraMk] ?? $sasaranRenstraVal;
            if (! isset($sasaranRenstraIndex[$sasaranRenstraMk])) {
                $sasaranRenstraIndex[$sasaranRenstraMk] = true;
                $sasaranRenstras[$sasaranRenstraKode] = [
                    'id' => $sasaranRenstraKode,
                    'kode' => $sasaranRenstraKode,
                    'deskripsi' => $sasaranRenstraVal,
                    'programs' => [],
                    '_nextProgramNo' => 1,
                ];
            }
            $sasaranRenstraNo = $sasaranRenstraKode;
            $sasaranRenstra = &$sasaranRenstras[$sasaranRenstraNo];

            $programKey = $sasaranRenstraNo.'|'.$programVal;
            if (! isset($programIndex[$programKey])) {
                $programNo = $sasaranRenstra['_nextProgramNo']++;
                $programIndex[$programKey] = $programNo;
                $programKode = "{$sasaranRenstraNo}.{$programNo}";
                $sasaranRenstra['programs'][$programNo] = [
                    'id' => $programKode,
                    'kode' => $programKode,
                    'deskripsi' => $programVal,
                    'is_prioritas' => true,
                    'ik_program' => $this->bersihkan((string) $row->{'IK PROGRAM PD'}),
                    'baseline_ik_program' => $this->bersihkan((string) $row->{'BASELINE IK PROGRAM PD'}),
                    'target_ik_program' => $this->bersihkan((string) $row->{'TARGET IK PROGRAM PD'}),
                    'satuan_ik_program' => $this->bersihkan((string) $row->{'SATUAN IK PROGRAM PD'}),
                    'kegiatans' => [],
                    '_nextKegiatanNo' => 1,
                ];
            }
            $programNo = $programIndex[$programKey];

            // Catatan: kode Kegiatan di sini disusun ulang dari nomor, tetapi
            // kode SubKegiatan memakai $kegiatanKode dari saat Kegiatan itu
            // DIBUAT. Bila baris sebuah Kegiatan selang-seling dengan Kegiatan
            // lain, SubKegiatan berikutnya mewarisi kode Kegiatan terakhir
            // yang dibuat — perilaku lama yang sengaja dipertahankan di
            // pemindahan ini (refactor tidak boleh mengubah keluaran); II_a
            // sudah membetulkannya dengan menghitung ulang tiap baris.
            $kegiatanKey = $programKey.'|'.$kegiatanVal;
            if (! isset($kegiatanIndex[$kegiatanKey])) {
                $kegiatanNo = $sasaranRenstra['programs'][$programNo]['_nextKegiatanNo']++;
                $kegiatanIndex[$kegiatanKey] = $kegiatanNo;
                $kegiatanKode = "{$sasaranRenstraNo}.{$programNo}.{$kegiatanNo}";
                $sasaranRenstra['programs'][$programNo]['kegiatans'][$kegiatanNo] = $this->simpulKegiatan($row, $kegiatanKode, $kegiatanVal);
            }
            $kegiatanNo = $kegiatanIndex[$kegiatanKey];

            $subkegiatanNo = count($sasaranRenstra['programs'][$programNo]['kegiatans'][$kegiatanNo]['subkegiatans']) + 1;
            $sasaranRenstra['programs'][$programNo]['kegiatans'][$kegiatanNo]['subkegiatans'][] = $this->simpulSubkegiatan($row, "{$kegiatanKode}.{$subkegiatanNo}", $subkegiatanVal, self::KOLOM_KRO_PD);
        }
        unset($sasaranRenstra);

        $tree = $this->rapikanSasaranRenstra($sasaranRenstras);
        foreach ($this->pohonNonPrioritasPd($nonPrioritasRows, self::KOLOM_KRO_PD) as $node) {
            $tree[] = $node;
        }

        return $tree;
    }

    private function simpulKegiatan(object $row, string $kode, string $deskripsi): array
    {
        return [
            'id' => $kode,
            'kode' => $kode,
            'deskripsi' => $deskripsi,
            'ik_kegiatan' => $this->bersihkan((string) $row->{'IK KEGIATAN PD'}),
            'baseline_ik_kegiatan' => $this->bersihkan((string) $row->{'BASELINE IK KEGIATAN PD'}),
            'target_ik_kegiatan' => $this->bersihkan((string) $row->{'TARGET IK KEGIATAN PD'}),
            'satuan_ik_kegiatan' => $this->bersihkan((string) $row->{'SATUAN IK KEGIATAN PD'}),
            'subkegiatans' => [],
        ];
    }

    /**
     * SubKegiatan = unit terkecil (satu baris = satu SubKegiatan), tidak
     * di-dedup, membawa id baris asli untuk sunting/hapus.
     *
     * @param  list<string>  $kolom
     */
    private function simpulSubkegiatan(object $row, string $kode, string $nama, array $kolom): array
    {
        return [
            'id' => $row->id,
            'user_id' => $row->user_id,
            'kode' => $kode,
            'nama' => $nama,
            'ik_subkegiatan' => $this->bersihkan((string) $row->{'IK SUBKEGIATAN PD'}),
            'baseline_ik_subkegiatan' => $this->bersihkan((string) $row->{'BASELINE IK SUBKEGIATAN PD'}),
            'target_ik_subkegiatan' => $this->bersihkan((string) $row->{'TARGET IK SUBKEGIATAN PD'}),
            'satuan_ik_subkegiatan' => $this->bersihkan((string) $row->{'SATUAN IK SUBKEGIATAN PD'}),
            'opd_penanggungjawab' => trim((string) $row->{'OPD PENANGGUNG JAWAB KEGIATAN'}),
            'raw' => $this->mentah($row, $kolom, ['OPD PENANGGUNG JAWAB KEGIATAN']),
        ];
    }

    /** Buang penghitung sementara dan rapikan indeks pohon I_a. */
    private function rapikanVisi(array $visis): array
    {
        foreach ($visis as &$visi) {
            foreach ($visi['misis'] as &$m) {
                unset($m['_nextTujuanNo']);
                foreach ($m['tujuans'] as &$t) {
                    unset($t['_nextSasaranNo']);
                    foreach ($t['sasarans'] as &$s) {
                        $s['programs'] = array_values($s['programs']);
                    }
                    unset($s);
                    $t['sasarans'] = array_values($t['sasarans']);
                }
                unset($t);
                $m['tujuans'] = array_values($m['tujuans']);
            }
            unset($m);
            $visi['misis'] = array_values($visi['misis']);
        }
        unset($visi);

        return array_values($visis);
    }

    /** Buang penghitung sementara dan rapikan indeks pohon II_a. */
    private function rapikanSasaranRpjmd(array $sasaranRpjmds): array
    {
        foreach ($sasaranRpjmds as &$sr) {
            unset($sr['_nextTujuanNo']);
            foreach ($sr['tujuans'] as &$t) {
                unset($t['_nextSasaranNo']);
                foreach ($t['sasarans'] as &$s) {
                    unset($s['_nextProgramNo']);
                    $s['programs'] = $this->rapikanProgram($s['programs']);
                }
                unset($s);
                $t['sasarans'] = array_values($t['sasarans']);
            }
            unset($t);
            $sr['tujuans'] = array_values($sr['tujuans']);
        }
        unset($sr);

        return array_values($sasaranRpjmds);
    }

    /** Buang penghitung sementara dan rapikan indeks pohon III_a. */
    private function rapikanSasaranRenstra(array $sasaranRenstras): array
    {
        foreach ($sasaranRenstras as &$sr) {
            unset($sr['_nextProgramNo']);
            $sr['programs'] = $this->rapikanProgram($sr['programs']);
        }
        unset($sr);

        return array_values($sasaranRenstras);
    }

    /** Buang penghitung sementara dan rapikan indeks Program -> Kegiatan -> SubKegiatan. */
    private function rapikanProgram(array $programs): array
    {
        foreach ($programs as &$p) {
            unset($p['_nextKegiatanNo']);
            foreach ($p['kegiatans'] as &$k) {
                $k['subkegiatans'] = array_values($k['subkegiatans']);
            }
            unset($k);
            $p['kegiatans'] = array_values($p['kegiatans']);
        }
        unset($p);

        return array_values($programs);
    }

    /**
     * Program non-prioritas II_a/III_a: tiap program berdiri sendiri sejajar
     * akarnya, berstruktur Program -> Kegiatan -> SubKegiatan seperti program
     * prioritas, berkode "NP.x". OPD penanggung jawab unik dari seluruh
     * SubKegiatannya dikumpulkan untuk lencana di kartu program.
     *
     * @param  list<object>  $rows
     * @param  list<string>  $kolom
     */
    private function pohonNonPrioritasPd(array $rows, array $kolom): array
    {
        $programs = [];
        $programIndex = [];
        $kegiatanIndex = [];
        $nextProgramNo = 1;

        foreach ($rows as $row) {
            $programVal = $this->bersihkan((string) $row->{'PROGRAM PD'});
            $kegiatanVal = $this->bersihkan((string) $row->{'KEGIATAN PD'});
            $subkegiatanVal = $this->bersihkan((string) $row->{'SUBKEGIATAN PD'});

            if (! isset($programIndex[$programVal])) {
                $programNo = $nextProgramNo++;
                $programIndex[$programVal] = $programNo;
                $programKode = "NP.{$programNo}";
                $programs[$programNo] = [
                    'id' => $programKode,
                    'kode' => $programKode,
                    'deskripsi' => $programVal,
                    'is_prioritas' => false,
                    'ik_program' => $this->bersihkan((string) $row->{'IK PROGRAM PD'}),
                    'baseline_ik_program' => $this->bersihkan((string) $row->{'BASELINE IK PROGRAM PD'}),
                    'target_ik_program' => $this->bersihkan((string) $row->{'TARGET IK PROGRAM PD'}),
                    'satuan_ik_program' => $this->bersihkan((string) $row->{'SATUAN IK PROGRAM PD'}),
                    'kegiatans' => [],
                    '_nextKegiatanNo' => 1,
                ];
            }
            $programNo = $programIndex[$programVal];
            $programKode = $programs[$programNo]['kode'];

            $kegiatanKey = $programNo.'|'.$kegiatanVal;
            if (! isset($kegiatanIndex[$kegiatanKey])) {
                $kegiatanNo = $programs[$programNo]['_nextKegiatanNo']++;
                $kegiatanIndex[$kegiatanKey] = $kegiatanNo;
                $programs[$programNo]['kegiatans'][$kegiatanNo] = $this->simpulKegiatan($row, "{$programKode}.{$kegiatanNo}", $kegiatanVal);
            }
            $kegiatanNo = $kegiatanIndex[$kegiatanKey];
            $kegiatanKode = $programs[$programNo]['kegiatans'][$kegiatanNo]['kode'];

            $subNo = count($programs[$programNo]['kegiatans'][$kegiatanNo]['subkegiatans']) + 1;
            $programs[$programNo]['kegiatans'][$kegiatanNo]['subkegiatans'][] = $this->simpulSubkegiatan($row, "{$kegiatanKode}.{$subNo}", $subkegiatanVal, $kolom);
        }

        $nodes = [];
        foreach ($programs as $p) {
            unset($p['_nextKegiatanNo']);
            $opds = [];
            foreach ($p['kegiatans'] as &$k) {
                $k['subkegiatans'] = array_values($k['subkegiatans']);
                foreach ($k['subkegiatans'] as $sk) {
                    foreach (preg_split('/\r\n|\r|\n/', (string) $sk['opd_penanggungjawab']) as $o) {
                        $o = trim($o);
                        if ($o !== '' && ! in_array($o, $opds, true)) {
                            $opds[] = $o;
                        }
                    }
                }
            }
            unset($k);
            $p['kegiatans'] = array_values($p['kegiatans']);
            $p['opd_penanggungjawab'] = implode("\n", $opds);
            $p['is_non_prioritas'] = true;
            $nodes[] = $p;
        }

        return $nodes;
    }

    /* ------------------------------------------------------------------ */
    /*  Saran isian, rujukan, dan isi otomatis */
    /* ------------------------------------------------------------------ */

    /**
     * Nilai unik per kolom isian, untuk saran ketik pada form tambah/sunting —
     * supaya pengguna memilih teks yang sudah ada alih-alih mengetik variasi.
     *
     * @param  Collection<int, covariant Model>  $baris
     * @param  list<string>  $kolom
     * @return array<string, list<string>>
     */
    public function opsiIsian(Collection $baris, array $kolom): array
    {
        $options = [];
        foreach ($kolom as $field) {
            $options[$field] = $baris
                ->pluck($field)
                ->map(fn ($v) => $this->bersihkan((string) $v))
                ->filter(fn ($v) => ! $this->kosong($v))
                ->unique()
                ->values()
                ->all();
        }

        return $options;
    }

    /**
     * Pilihan rujukan bersih dari satu kolom (Sasaran RPJMD dari I_a untuk
     * II_a; Sasaran Strategis PD dari II_a untuk III_a).
     *
     * @return Collection<int, string>
     */
    public function opsiRujukan(Builder $query, string $kolom): Collection
    {
        return $query
            ->pluck($kolom)
            ->map(fn ($v) => $this->bersihkan((string) $v))
            ->filter(fn ($v) => ! $this->kosong($v))
            ->unique()
            ->values();
    }

    /**
     * Peta Program -> IK/Baseline/Target/Satuan dari tingkat di atasnya,
     * sumber isi otomatis Program pada form (I_a untuk II_a, II_a untuk
     * III_a). Kunci = kunci() teks program; bila satu program muncul lebih
     * dari sekali, dipakai kemunculan pertama.
     *
     * @param  iterable<object>  $baris
     * @return array<string, array{label: string, ik: string, baseline: string, target: string, satuan: string}>
     */
    public function petaProgram(iterable $baris, string $kolomProgram, string $akhiran = ''): array
    {
        $map = [];
        foreach ($baris as $row) {
            $program = $this->bersihkan((string) $row->{$kolomProgram});
            $key = $this->kunci($program);
            if ($this->kosong($program) || isset($map[$key])) {
                continue;
            }
            $map[$key] = [
                'label' => $program,
                'ik' => $this->bersihkan((string) $row->{'IK PROGRAM'.$akhiran}),
                'baseline' => $this->bersihkan((string) $row->{'BASELINE IK PROGRAM'.$akhiran}),
                'target' => $this->bersihkan((string) $row->{'TARGET IK PROGRAM'.$akhiran}),
                'satuan' => $this->bersihkan((string) $row->{'SATUAN IK PROGRAM'.$akhiran}),
            ];
        }

        return $map;
    }

    /** Peta Program Prioritas I_a untuk isi otomatis form II_a. */
    public function petaProgram1a(): array
    {
        return $this->petaProgram(KrsPemda::all(), 'PROGRAM PRIORITAS');
    }

    /** Peta Program PD II_a untuk isi otomatis form III_a (non-admin: miliknya saja). */
    public function petaProgram2a(?int $hanyaMilik): array
    {
        $query = KrsPd::query();
        if ($hanyaMilik !== null) {
            $query->where('user_id', $hanyaMilik);
        }

        return $this->petaProgram($query->get(), 'PROGRAM PD', ' PD');
    }

    /**
     * Saran Program PD: nilai yang sudah ada ditambah nama asli program dari
     * peta isi otomatis (bukan kuncinya yang sudah huruf kecil).
     *
     * @param  list<string>  $ada
     */
    public function gabungSaranProgram(array $ada, array $peta): array
    {
        return array_values(array_unique(array_merge(
            $ada,
            array_map(fn ($e) => $e['label'], $peta),
        )));
    }

    /**
     * Peta Sasaran RPJMD (kunci) -> kode aslinya (mis. "1.1.1") dari tabel
     * gabungan I_b, dasar penomoran turunan II_a.
     *
     * @return array<string, string>
     */
    public function kodeSasaranRpjmd(): array
    {
        return $this->kodeDariGabungan('tbl_krs_irs_pemda', 'SASARAN_RPJMD');
    }

    /**
     * Peta Sasaran Strategis PD (kunci) -> kode aslinya (mis. "1.1.1.1") dari
     * tabel gabungan II_b — tbl_krs_pd sendiri menyimpan teks polos tanpa
     * kode — dasar penomoran akar III_a.
     *
     * @return array<string, string>
     */
    public function kodeSasaranRenstra(): array
    {
        return $this->kodeDariGabungan('tbl_krs_irs_pd', 'SASARAN_STRATEGIS_PD');
    }

    /** @return array<string, string> */
    private function kodeDariGabungan(string $tabel, string $kolom): array
    {
        // Ingatan sama dengan trait MemeriksaTabelTersedia (kunci cache yang
        // sama), supaya information_schema tidak ditanya tiap permintaan.
        $ada = Cache::rememberForever('skema.tabel-ada.'.$tabel, fn () => Schema::hasTable($tabel));
        if (! $ada) {
            return [];
        }

        $kodes = [];
        foreach (DB::table($tabel)->distinct()->pluck($kolom) as $labeled) {
            $labeled = (string) $labeled;
            if (preg_match('/^Sasaran\s+([\d.]+)\s*:\s*(.*)$/s', $labeled, $matches)) {
                $kodes[$this->kunci($matches[2])] = $matches[1];
            }
        }

        return $kodes;
    }

    /* ------------------------------------------------------------------ */
    /*  Simpul: cari, sunting, hapus */
    /* ------------------------------------------------------------------ */

    /** True bila $tingkat dikenal untuk dicari/dihapus pada kertas ini. */
    public function tingkatDikenal(string $kertas, string $tingkat): bool
    {
        return isset(self::KERTAS[$kertas]['pengenal'][$tingkat]);
    }

    /**
     * Kolom milik sebuah tingkat simpul. Tingkat "_np" memakai kolom yang sama
     * dengan tingkat prioritasnya.
     *
     * @return list<string>
     */
    public function kolomSimpul(string $kertas, string $tingkat): array
    {
        $tingkat = preg_replace('/_np$/', '', $tingkat);

        return self::KERTAS[$kertas]['simpul'][$tingkat];
    }

    /**
     * SEMUA baris pembentuk sebuah simpul — tabelnya datar (kolom tingkat
     * atas diulang di tiap baris di bawahnya), jadi satu simpul = banyak
     * baris. Dicocokkan pada teks TER-BERSIH di kedua sisi karena pohon
     * mengirim teks tanpa label.
     *
     * @param  array<string, mixed>  $cocok  nilai LAMA per kolom pengenal
     * @param  int|null  $hanyaMilik  id pengguna bila bukan admin
     * @return Collection<int, covariant Model>
     */
    public function barisSimpul(string $kertas, string $tingkat, array $cocok, ?int $hanyaMilik = null): Collection
    {
        $k = self::KERTAS[$kertas];
        $query = $k['model']::orderBy('id');
        if ($hanyaMilik !== null) {
            $query->where('user_id', $hanyaMilik);
        }

        $kolomPengenal = $k['pengenal'][$tingkat];
        $np = str_ends_with($tingkat, '_np');

        return $query->get()->filter(function ($row) use ($kolomPengenal, $cocok, $np, $k) {
            if ($np && $this->prioritas($row, $k['akar'])) {
                return false;
            }
            foreach ($kolomPengenal as $f) {
                if ($this->bersihkan((string) $row->{$f}) !== $this->bersihkan((string) ($cocok[$f] ?? ''))) {
                    return false;
                }
            }

            return true;
        });
    }

    /**
     * Ubah kolom milik tingkat itu di seluruh baris simpul sekaligus, supaya
     * simpulnya tidak pecah dua di pohon. $periksa dipanggil per baris
     * sebelum diubah (pemeriksaan izin pemilik baris).
     *
     * @param  Collection<int, covariant Model>  $baris
     * @param  array<string, mixed>  $nilai
     */
    public function perbaruiSimpul(string $kertas, string $tingkat, Collection $baris, array $nilai, ?Closure $periksa = null): void
    {
        $update = [];
        foreach ($this->kolomSimpul($kertas, $tingkat) as $f) {
            $update[$f] = trim((string) ($nilai[$f] ?? ''));
        }

        foreach ($baris as $row) {
            if ($periksa) {
                $periksa($row);
            }
            $row->update($update);
        }
    }

    /**
     * Hapus-lunak seluruh baris simpul dengan SATU batch UUID, supaya di
     * Data Terhapus bisa dipulihkan sekelompok.
     *
     * @param  Collection<int, covariant Model>  $baris
     */
    public function hapusSimpul(Collection $baris, ?Closure $periksa = null): void
    {
        $batch = (string) Str::uuid();
        foreach ($baris as $row) {
            if ($periksa) {
                $periksa($row);
            }
            $row->forceFill(['delete_batch' => $batch])->save();
            $row->delete();
        }
    }

    /* ------------------------------------------------------------------ */
    /*  Penjaga simpul pecah di titik masuk (temuan audit R-09) */
    /* ------------------------------------------------------------------ */

    /** Kolom teks simpul non-daun yang mengelompokkan baris di pohon. */
    private const KOLOM_TEKS_SIMPUL = [
        'krs_pemda' => ['VISI', 'MISI', 'TUJUAN RPJMD', 'SASARAN RPJMD', 'PROGRAM PRIORITAS'],
        'krs_pd' => ['SASARAN RPJMD', 'TUJUAN STRATEGIS PD', 'SASARAN STRATEGIS PD', 'PROGRAM PD', 'KEGIATAN PD'],
        'kro_pd' => ['SASARAN RENSTRA', 'PROGRAM PD', 'KEGIATAN PD'],
    ];

    /** Kunci kertas kerja untuk sebuah kelas model, atau null bila bukan tabel hierarki. */
    public function kertasUntukModel(string $model): ?string
    {
        foreach (self::KERTAS as $kertas => $k) {
            if ($k['model'] === $model) {
                return $kertas;
            }
        }

        return null;
    }

    /**
     * Hierarki disimpan sebagai teks yang diulang di tiap baris, dan pohon
     * mengelompokkan baris menurut teks PERSIS. Isian baru yang hanya beda
     * huruf besar-kecil, spasi, atau label nomor ("Misi 6 : ...") dari simpul
     * yang sudah ada akan berdiri sebagai simpul kedua — simpulnya pecah tanpa
     * peringatan (R-09). Di sini teks seperti itu disamakan ke tulisan yang
     * SUDAH ADA sebelum disimpan.
     *
     * Bila tulisan persisnya sudah ada, tidak ada yang diubah. Bila belum,
     * dipilih tulisan setara yang paling dulu tersimpan (id terkecil), bukan
     * suara terbanyak: yang disamakan hanya isian baru dan ia mengikuti data
     * yang sudah ada — tidak ada data lama yang ditulis ulang. Lingkup
     * pembandingnya seluruh kabupaten untuk I_a (satu hierarki RPJMD), dan
     * perangkat daerah pemilik baris untuk II_a/III_a, karena tiap OPD
     * menomori kegiatannya sendiri (lihat hierarki:periksa).
     *
     * @param  array<string, mixed>  $data
     * @return array{0: array<string, mixed>, 1: list<string>} data yang sudah disamakan, dan uraian penyamaannya
     */
    public function samakanTeksSimpul(string $kertas, array $data, ?int $pemilik = null, ?int $kecualiId = null): array
    {
        $model = self::KERTAS[$kertas]['model'];
        $disamakan = [];

        foreach (self::KOLOM_TEKS_SIMPUL[$kertas] as $kolom) {
            $nilai = trim((string) ($data[$kolom] ?? ''));
            if ($this->kosong($nilai)) {
                continue;
            }
            $kunci = $this->kunci($nilai);

            $query = $model::query()
                ->whereNotNull($kolom)
                ->selectRaw('`'.$kolom.'` as teks, MIN(id) as pertama')
                ->groupBy($kolom)
                ->orderBy('pertama');
            if ($kecualiId !== null) {
                $query->where('id', '!=', $kecualiId);
            }
            if ($kertas !== 'krs_pemda') {
                $this->lingkupOpd($query, $pemilik);
            }

            $setara = $query->toBase()->get()
                ->map(fn ($r) => trim((string) $r->teks))
                ->filter(fn ($t) => $this->kunci($t) === $kunci)
                ->values();
            if ($setara->isEmpty() || $setara->contains($nilai)) {
                continue;
            }

            $data[$kolom] = $setara->first();
            $disamakan[] = "{$kolom} \"{$nilai}\" disamakan dengan \"{$setara->first()}\"";
        }

        return [$data, $disamakan];
    }

    /**
     * Batasi ke baris milik perangkat daerah yang sama dengan $pemilik.
     *
     * @param  Builder<covariant Model>  $query
     */
    private function lingkupOpd(Builder $query, ?int $pemilik): void
    {
        if ($pemilik === null) {
            return;
        }
        $opdId = User::whereKey($pemilik)->value('opd_id');
        if ($opdId) {
            $query->whereIn('user_id', User::where('opd_id', $opdId)->select('id'));
        } else {
            $query->where('user_id', $pemilik);
        }
    }

    /**
     * Kalimat penyerta untuk pesan sukses bila ada teks yang disamakan.
     *
     * @param  list<string>  $disamakan
     */
    public function pesanPenyamaan(array $disamakan): string
    {
        return $disamakan
            ? ' Supaya simpul tidak pecah, '.implode('; ', $disamakan).'.'
            : '';
    }

    /* ------------------------------------------------------------------ */
    /*  Kartu program non-prioritas I_a */
    /* ------------------------------------------------------------------ */

    /**
     * Menyelaraskan HIMPUNAN baris sebuah program non-prioritas I_a dengan
     * isi kartunya. Kartu itu gabungan — satu baris tabel = satu pasangan
     * indikator dan perangkat daerah, sedangkan kartunya menampilkan semuanya
     * sekaligus. Disimpan sebagai satu baris biasa, seluruh daftar menumpuk ke
     * satu sel sementara baris lain tetap ada, dan datanya rangkap.
     *
     *  - pasangan yang sudah ada dipertahankan beserta id-nya (jejak audit
     *    menempel pada id), hanya kolom penyertanya diperbarui;
     *  - pasangan baru dibuatkan barisnya;
     *  - pasangan yang hilang dari kartu, dan rangkap data lama, dihapus-lunak.
     *
     * Mengembalikan null bila baris ini BUKAN kartu gabungan — pemanggilnya
     * lalu menyimpan seperti biasa. Selain itu mengembalikan ringkasan.
     *
     * @param  array<string, mixed>  $data
     */
    public function selaraskanProgramNonPrioritas(KrsPemda $baris, array $data): ?string
    {
        $pecah = fn ($v) => array_values(array_filter(
            array_map('trim', preg_split('/\r?\n/', (string) $v)),
            fn ($s) => $s !== '',
        ));

        $sasaran = trim($this->bersihkan((string) ($data['SASARAN RPJMD'] ?? '')));
        $program = trim((string) ($data['PROGRAM PRIORITAS'] ?? ''));
        $opd = array_values(array_unique($pecah($data['OPD PENANGGUNGJAWAB PROGRAM'] ?? '')));
        $ik = $pecah($data['IK PROGRAM'] ?? '');

        // Baris prioritas punya rantai Visi sampai Sasaran sendiri dan tidak
        // pernah digabung, jadi disimpan seperti biasa.
        $kartuGabungan = count($opd) > 1 || count($ik) > 1;
        if (! $this->kosong($sasaran) || $program === '' || ! $kartuGabungan) {
            return null;
        }

        $baseline = $pecah($data['BASELINE IK PROGRAM'] ?? '');
        $target = $pecah($data['TARGET IK PROGRAM'] ?? '');
        $satuan = $pecah($data['SATUAN IK PROGRAM'] ?? '');

        // Indikator dan nilai penyertanya berpasangan menurut URUTAN baris;
        // yang kurang dikosongkan, bukan meminjam nilai indikator lain.
        $indikator = [];
        foreach ($ik as $i => $nama) {
            $indikator[] = [
                'IK PROGRAM' => $nama,
                'BASELINE IK PROGRAM' => $baseline[$i] ?? '',
                'TARGET IK PROGRAM' => $target[$i] ?? '',
                'SATUAN IK PROGRAM' => $satuan[$i] ?? '',
            ];
        }
        if (! $indikator) {
            $indikator[] = ['IK PROGRAM' => '', 'BASELINE IK PROGRAM' => '',
                'TARGET IK PROGRAM' => '', 'SATUAN IK PROGRAM' => ''];
        }

        $kunci = fn (array $n, string $o) => implode('|', [
            $n['IK PROGRAM'], $n['BASELINE IK PROGRAM'], $n['TARGET IK PROGRAM'],
            $n['SATUAN IK PROGRAM'], $o,
        ]);

        $bersama = [
            'MISI' => $data['MISI'] ?? '',
            'OUTCOME PROGRAM PRIORITAS' => $data['OUTCOME PROGRAM PRIORITAS'] ?? '',
            'PERIODE PENILAIAN' => $baris->{'PERIODE PENILAIAN'},
        ];

        $dibuat = 0;
        $dihapus = 0;
        DB::transaction(function () use ($program, $indikator, $opd, $kunci, $bersama, &$dibuat, &$dihapus) {
            // Syarat non-prioritas dikurung sendiri: tanpa kurung, orWhere-nya
            // lepas dari syarat nama program dan menyapu program lain.
            $adaSekarang = KrsPemda::where('PROGRAM PRIORITAS', $program)
                ->where(fn ($q) => $q
                    ->whereIn('SASARAN RPJMD', self::KOSONG)
                    ->orWhereNull('SASARAN RPJMD'))
                ->get();

            // Tiap kunci menampung DAFTAR baris: data lama bisa memuat dua
            // baris berpasangan sama, dan yang tertimpa di peta satu-baris
            // tidak pernah diperiksa sehingga rangkapnya lolos.
            $peta = [];
            foreach ($adaSekarang as $r) {
                $peta[$kunci([
                    'IK PROGRAM' => trim((string) $r->{'IK PROGRAM'}),
                    'BASELINE IK PROGRAM' => trim((string) $r->{'BASELINE IK PROGRAM'}),
                    'TARGET IK PROGRAM' => trim((string) $r->{'TARGET IK PROGRAM'}),
                    'SATUAN IK PROGRAM' => trim((string) $r->{'SATUAN IK PROGRAM'}),
                ], trim((string) $r->{'OPD PENANGGUNGJAWAB PROGRAM'}))][] = $r;
            }

            $diinginkan = [];
            foreach ($indikator as $n) {
                foreach ($opd as $o) {
                    $k = $kunci($n, $o);
                    $diinginkan[$k] = true;
                    if (isset($peta[$k])) {
                        $simpan = array_shift($peta[$k]);
                        $simpan->update($bersama);
                        foreach ($peta[$k] as $rangkap) {
                            $rangkap->delete();
                            $dihapus++;
                        }
                        $peta[$k] = [];

                        continue;
                    }
                    KrsPemda::create(array_merge($bersama, $n, [
                        'SASARAN RPJMD' => '',
                        'PROGRAM PRIORITAS' => $program,
                        'OPD IK PROGRAM' => $o,
                        'OPD PENANGGUNGJAWAB PROGRAM' => $o,
                    ]));
                    $dibuat++;
                }
            }

            foreach ($peta as $k => $sisa) {
                if (isset($diinginkan[$k])) {
                    continue;
                }
                foreach ($sisa as $r) {
                    $r->delete();   // hapus-lunak, masih bisa dipulihkan
                    $dihapus++;
                }
            }
        });

        $jumlah = count($indikator) * count($opd);

        return 'Program ini diampu '.count($opd).' perangkat daerah dengan '
            .count($indikator).' indikator, tersimpan sebagai '.$jumlah.' baris'
            .($dibuat ? " ({$dibuat} baru".($dihapus ? ", {$dihapus} dihapus)" : ')') : ($dihapus ? " ({$dihapus} dihapus)" : ''))
            .'.';
    }

    /* ------------------------------------------------------------------ */
    /*  Ambil Data III_a dari II_a */
    /* ------------------------------------------------------------------ */

    /**
     * Impor massal baris II_a ke III_a: struktur Program/Kegiatan/SubKegiatan
     * keduanya identik (dasar dokumennya saja yang beda: Renja/RKA vs
     * Renstra). SASARAN STRATEGIS PD menjadi SASARAN RENSTRA; kolom lain
     * bernama sama di kedua tabel.
     *
     * Hanya baris yang BELUM punya padanan (Sasaran Renstra, Program,
     * Kegiatan, SubKegiatan) yang diimpor, supaya klik ulang tidak
     * menggandakan. Sumber dan pemeriksa rangkap dibatasi ke milik pengguna
     * sendiri kecuali admin. Mengembalikan jumlah baris yang diimpor.
     */
    public function ambilDariKrsPd(User $pengguna, bool $semuaOpd): int
    {
        $krsPdQuery = KrsPd::orderBy('id');
        $kroPdQuery = KroPd::query();
        if (! $semuaOpd) {
            $krsPdQuery->where('user_id', $pengguna->id);
            $kroPdQuery->where('user_id', $pengguna->id);
        }

        $existingKeys = [];
        foreach ($kroPdQuery->get() as $row) {
            $existingKeys[implode('||', [
                $this->bersihkan((string) $row->{'SASARAN RENSTRA'}),
                $this->bersihkan((string) $row->{'PROGRAM PD'}),
                $this->bersihkan((string) $row->{'KEGIATAN PD'}),
                $this->bersihkan((string) $row->{'SUBKEGIATAN PD'}),
            ])] = true;
        }

        $kolomSalin = array_values(array_diff(self::KOLOM_KRO_PD, ['SASARAN RENSTRA']));

        $imported = 0;
        foreach ($krsPdQuery->get() as $krsPd) {
            $key = implode('||', [
                $this->bersihkan((string) $krsPd->{'SASARAN STRATEGIS PD'}),
                $this->bersihkan((string) $krsPd->{'PROGRAM PD'}),
                $this->bersihkan((string) $krsPd->{'KEGIATAN PD'}),
                $this->bersihkan((string) $krsPd->{'SUBKEGIATAN PD'}),
            ]);

            if (isset($existingKeys[$key])) {
                continue;
            }

            $isi = ['SASARAN RENSTRA' => $krsPd->{'SASARAN STRATEGIS PD'}];
            foreach ($kolomSalin as $f) {
                $isi[$f] = $krsPd->{$f};
            }
            $isi['user_id'] = $pengguna->id;
            KroPd::create($isi);

            $existingKeys[$key] = true;
            $imported++;
        }

        return $imported;
    }
}

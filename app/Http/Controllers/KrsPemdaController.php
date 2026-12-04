<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MenyaringPeriodePenilaian;
use App\Models\KrsPemda;
use App\Models\Opd;
use App\Services\IsuRisikoService;
use App\Services\KrsIrsSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;

class KrsPemdaController extends Controller
{
    use MenyaringPeriodePenilaian;

    private const FIELDS = [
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

    /**
     * Membuang label lama (mis. "Misi 1 : ", "IK Tujuan 2.3 : ") dari data yang
     * sudah diproses FormatHierarchy versi VBA sebelumnya, supaya kode hierarki
     * bisa dihitung ulang dan ditampilkan tanpa duplikasi label.
     *
     * Hanya memotong jika awal string benar-benar berpola label VBA (satu atau
     * dua kata diikuti nomor "X" atau "X.X.X..." lalu ":"), bukan sekadar
     * "ambil teks setelah ':' terakhir" — pendekatan lama itu merusak konten
     * asli yang kebetulan mengandung tanda titik dua di dalamnya (mis. teks
     * Misi/Sasaran yang memang punya ":" sebagai bagian dari kalimat), karena
     * bagian sebelum ":" tersebut akan hilang permanen.
     */
    private function removeLabel(string $value): string
    {
        $value = trim($value);
        if ($value === '') {
            return '';
        }

        if (preg_match('/^(?:[A-Za-z]+\s+){1,3}\d+(?:\.\d+)*\s*:\s*(.*)$/s', $value, $matches)) {
            return trim($matches[1]);
        }

        return $value;
    }

    /**
     * Membangun hierarki Visi -> Misi -> Tujuan -> Sasaran -> Program dari
     * tabel flat. Baris sumber tidak terurut per Misi (baris Misi 1/2/3/...
     * berselang-seling karena mengikuti urutan Sasaran, bukan Misi), jadi
     * setiap level di-dedup berdasarkan NILAI TEKS-nya sendiri (bukan
     * "berubah dari baris sebelumnya") agar teks yang sama selalu menjadi
     * satu node walau muncul di baris yang tidak berurutan. Nomor kode
     * (mis. "2.1.3") mengikuti
     * urutan kemunculan pertama tiap nilai unik. Program tidak di-dedup:
     * setiap baris tabel = satu Program, membawa row id asli untuk keperluan
     * edit/hapus.
     */
    /**
     * PROGRAM PRIORITAS bila menurun dari Sasaran RPJMD (kolom "SASARAN RPJMD"
     * terisi nyata, sesuai Tabel 3.5 RPJMD). Bila kosong →
     * NON-PRIORITAS: program berdiri sendiri sebagai node top-level (sejajar
     * Visi), tanpa rantai Visi→Misi→Tujuan→Sasaran di atasnya.
     *
     * Cek "-"/"Tidak Ada Data" dipertahankan sbg fallback baca data LAMA —
     * field kosong sekarang disimpan null/'' apa adanya (tanpa sentinel),
     * tapi baris yg ditulis sebelum perubahan ini masih mengandung sentinel
     * lama sampai dinormalisasi.
     */
    private function isPrioritas($row): bool
    {
        $val = $this->removeLabel((string) $row->{'SASARAN RPJMD'});

        return $val !== '' && $val !== '-' && $val !== 'Tidak Ada Data';
    }

    private function buildHierarchy($rows): array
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
        foreach ($rows as $row) {
            if ($this->isPrioritas($row)) {
                $prioritasRows[] = $row;
            } else {
                $nonPrioritasRows[] = $row;
            }
        }

        foreach ($prioritasRows as $row) {
            $visiVal = $this->removeLabel((string) $row->VISI);
            $misiVal = $this->removeLabel((string) $row->MISI);
            $tujuanVal = $this->removeLabel((string) $row->{'TUJUAN RPJMD'});
            $sasaranVal = $this->removeLabel((string) $row->{'SASARAN RPJMD'});
            $programVal = $this->removeLabel((string) $row->{'PROGRAM PRIORITAS'});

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

            // Di-scope per Visi (kunci "$visiNo|$misiVal"), bukan global —
            // supaya dua Misi dari Visi berbeda yang kebetulan bertuliskan
            // sama (mis. sama-sama kosong / "Tidak Ada Data") tidak keliru
            // digabung jadi satu node yang menaungi Tujuan/Sasaran/Program
            // dari kedua Visi sekaligus.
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
                    'ik_tujuan' => $this->removeLabel((string) $row->{'IK TUJUAN RPJMD'}),
                    'baseline_ik_tujuan' => $this->removeLabel((string) $row->{'BASELINE IK TUJUAN RPJMD'}),
                    'target_ik_tujuan' => $this->removeLabel((string) $row->{'TARGET IK TUJUAN RPJMD'}),
                    'satuan_ik_tujuan' => $this->removeLabel((string) $row->{'SATUAN IK TUJUAN RPJMD'}),
                    'opd_ik_tujuan' => $this->removeLabel((string) $row->{'OPD IK TUJUAN RPJMD'}),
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
                    'ik_sasaran' => $this->removeLabel((string) $row->{'IK SASARAN RPJMD'}),
                    'baseline_ik_sasaran' => $this->removeLabel((string) $row->{'BASELINE IK SASARAN RPJMD'}),
                    'target_ik_sasaran' => $this->removeLabel((string) $row->{'TARGET IK SASARAN RPJMD'}),
                    'satuan_ik_sasaran' => $this->removeLabel((string) $row->{'SATUAN IK SASARAN RPJMD'}),
                    'opd_ik_sasaran' => $this->removeLabel((string) $row->{'OPD IK SASARAN RPJMD'}),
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
                'outcome' => $this->removeLabel((string) $row->{'OUTCOME PROGRAM PRIORITAS'}),
                'ik_program' => $this->removeLabel((string) $row->{'IK PROGRAM'}),
                'baseline_ik_program' => $this->removeLabel((string) $row->{'BASELINE IK PROGRAM'}),
                'target_ik_program' => $this->removeLabel((string) $row->{'TARGET IK PROGRAM'}),
                'satuan_ik_program' => $this->removeLabel((string) $row->{'SATUAN IK PROGRAM'}),
                'opd_penanggungjawab' => trim((string) $row->{'OPD PENANGGUNGJAWAB PROGRAM'}),
                'raw' => (object) [
                    'VISI' => $this->removeLabel((string) $row->VISI),
                    'MISI' => $misiVal,
                    'TUJUAN RPJMD' => $tujuanVal,
                    'IK TUJUAN RPJMD' => $this->removeLabel((string) $row->{'IK TUJUAN RPJMD'}),
                    'BASELINE IK TUJUAN RPJMD' => $this->removeLabel((string) $row->{'BASELINE IK TUJUAN RPJMD'}),
                    'TARGET IK TUJUAN RPJMD' => $this->removeLabel((string) $row->{'TARGET IK TUJUAN RPJMD'}),
                    'SATUAN IK TUJUAN RPJMD' => $this->removeLabel((string) $row->{'SATUAN IK TUJUAN RPJMD'}),
                    'SASARAN RPJMD' => $sasaranVal,
                    'IK SASARAN RPJMD' => $this->removeLabel((string) $row->{'IK SASARAN RPJMD'}),
                    'BASELINE IK SASARAN RPJMD' => $this->removeLabel((string) $row->{'BASELINE IK SASARAN RPJMD'}),
                    'TARGET IK SASARAN RPJMD' => $this->removeLabel((string) $row->{'TARGET IK SASARAN RPJMD'}),
                    'SATUAN IK SASARAN RPJMD' => $this->removeLabel((string) $row->{'SATUAN IK SASARAN RPJMD'}),
                    'PROGRAM PRIORITAS' => $programVal,
                    'OUTCOME PROGRAM PRIORITAS' => $this->removeLabel((string) $row->{'OUTCOME PROGRAM PRIORITAS'}),
                    'IK PROGRAM' => $this->removeLabel((string) $row->{'IK PROGRAM'}),
                    'BASELINE IK PROGRAM' => $this->removeLabel((string) $row->{'BASELINE IK PROGRAM'}),
                    'TARGET IK PROGRAM' => $this->removeLabel((string) $row->{'TARGET IK PROGRAM'}),
                    'SATUAN IK PROGRAM' => $this->removeLabel((string) $row->{'SATUAN IK PROGRAM'}),
                    'OPD PENANGGUNGJAWAB PROGRAM' => trim((string) $row->{'OPD PENANGGUNGJAWAB PROGRAM'}),
                ],
            ];
        }
        unset($misis);

        $reindexMisis = function (array $misis) {
            foreach ($misis as &$m) {
                unset($m['_nextTujuanNo']);
                foreach ($m['tujuans'] as &$t) {
                    unset($t['_nextSasaranNo']);
                    foreach ($t['sasarans'] as &$s) {
                        $s['programs'] = array_values($s['programs']);
                    }
                    $t['sasarans'] = array_values($t['sasarans']);
                }
                $m['tujuans'] = array_values($m['tujuans']);
            }

            return array_values($misis);
        };

        foreach ($visis as &$visi) {
            $visi['misis'] = $reindexMisis($visi['misis']);
        }
        unset($visi);

        $tree = array_values($visis);

        // Program non-prioritas (tanpa Sasaran RPJMD) jadi node top-level
        // tersendiri, sejajar dengan Visi — semua program tampil 1 level.
        foreach ($this->buildNonPrioritasNodes($nonPrioritasRows) as $node) {
            $tree[] = $node;
        }

        return $tree;
    }

    /**
     * Daftar node PROGRAM non-prioritas (tanpa rantai Visi/Misi/Tujuan/Sasaran
     * di atasnya). Di 1a, Program adalah leaf, jadi tiap program non-prioritas
     * langsung menjadi node top-level dengan kode "NP.x", is_prioritas=false &
     * is_non_prioritas=true. Membawa OPD penanggung jawab (termasuk Kecamatan
     * dari Tabel 4.1).
     */
    private function buildNonPrioritasNodes($rows): array
    {
        $nodes = [];
        $programIndex = [];
        $nextNo = 1;

        // Satu node = SATU PROGRAM UNIK, bukan satu baris dan bukan pula satu
        // pasangan program-perangkat-daerah.
        //
        // Program non-prioritas lazim dipakai bersama oleh puluhan perangkat
        // daerah: "Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota"
        // saja tercatat pada 50 perangkat daerah dengan dua indikator yang
        // sama. Menampilkannya sebagai lima puluh kartu berjudul sama hanya
        // membuat daftarnya panjang tanpa menambah keterangan apa pun.
        //
        // Jadi yang digabung adalah PERANGKAT DAERAHNYA, dikumpulkan per
        // indikator. Aman digabung karena sudah diperiksa: dari 98 pasangan
        // program+indikator, TIDAK ADA SATU PUN yang baseline, target, atau
        // satuannya berbeda antar perangkat daerah — jadi tidak ada keterangan
        // yang hilang. Kalau kelak ada yang berbeda, indikatornya otomatis
        // dipecah jadi baris tersendiri, karena kuncinya memuat ketiga nilai
        // itu.
        $indikator = [];   // program => [kunci indikator => data + daftar OPD]

        foreach ($rows as $row) {
            $programVal = $this->removeLabel((string) $row->{'PROGRAM PRIORITAS'});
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
                    'outcome' => $this->removeLabel((string) $row->{'OUTCOME PROGRAM PRIORITAS'}),
                    'ik_program' => '',
                    'baseline_ik_program' => '',
                    'target_ik_program' => '',
                    'satuan_ik_program' => '',
                    'opd_penanggungjawab' => '',
                    'raw' => (object) array_combine(
                        self::FIELDS,
                        array_map(fn ($f) => in_array($f, ['OPD PENANGGUNGJAWAB PROGRAM', 'OPD IK TUJUAN RPJMD', 'OPD IK SASARAN RPJMD', 'OPD IK PROGRAM'], true)
                            ? trim((string) $row->{$f})
                            : $this->removeLabel((string) $row->{$f}), self::FIELDS)
                    ),
                ];
            }

            $ik = $this->removeLabel((string) $row->{'IK PROGRAM'});
            $baseline = $this->removeLabel((string) $row->{'BASELINE IK PROGRAM'});
            $target = $this->removeLabel((string) $row->{'TARGET IK PROGRAM'});
            $satuan = $this->removeLabel((string) $row->{'SATUAN IK PROGRAM'});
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
            // Satu sel bisa memuat BANYAK nama, dipisah baris baru — begitulah
            // pemilih kotak centang menyimpannya sejak kolom ini tidak lagi
            // diketik bebas. Kalau selnya diambil apa adanya sebagai satu
            // nama, seluruh isinya tampil sebagai satu lencana raksasa berisi
            // 49 nama beruntun.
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

        // Rakit isinya: tiap indikator jadi satu baris pada tabel IK, dan
        // perangkat daerah pengampunya ditulis pada baris yang sama, dipisah
        // koma. Antar indikator dipisah baris baru — komponen IkInfo
        // menggambarnya dengan `whitespace-pre-line` sehingga baseline,
        // target, satuan, dan daftar perangkat daerahnya tetap sejajar.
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
            // Daftar ringkas tanpa pengulangan, dipakai lencana di kepala
            // kartu. Dipisahkan dari `opd_penanggungjawab` yang sengaja
            // sejajar-indikator dan karena itu bisa memuat nama yang sama
            // berkali-kali.
            $nodes[$i]['opd_daftar'] = array_keys($semuaOpd);
        }

        return $nodes;
    }

    public function index(Request $request)
    {
        // KRS Pemda menurunkan RPJMD, yang berlaku lima tahunan - jadi yang
        // menyekatnya Periode Penilaian, bukan tahun.
        $periode = $this->periodeTerpilih($request);

        // I_a TIDAK punya user_id: ia satu kertas kerja tingkat Pemda yang
        // sama bagi semua, diturunkan dari RPJMD. Jadi penyaring perangkat
        // daerahnya bekerja pada kolom nama penanggung jawab indikator dan
        // program - satu baris bisa menyebut beberapa perangkat daerah
        // sekaligus, dan barisnya tampil kalau salah satunya cocok.
        $opdId = $this->opdTerpilih($request);
        $query = $this->saringPeriode(KrsPemda::orderBy('id'), $periode);
        $this->saringOpdLewatNama($query, $opdId, [
            'OPD IK TUJUAN RPJMD',
            'OPD IK SASARAN RPJMD',
            'OPD IK PROGRAM',
            'OPD PENANGGUNGJAWAB PROGRAM',
        ]);
        $rows = $query->get();

        return Inertia::render('krs/Index', [
            'isuRisiko' => app(IsuRisikoService::class)->daftar($request->user(), 'pemda', $opdId, $periode),
            'periode' => $periode,
            'opdId' => $opdId,
            'opdSaringanOptions' => $this->opdOptions($request),
            'periodeOptions' => $this->periodeOptions(KrsPemda::class),
            'visis' => $this->buildHierarchy($rows),
            'opdOptions' => Opd::orderBy('nama')->pluck('nama'),
            'fieldOptions' => $this->distinctFieldOptions($rows),
            'isAdmin' => auth()->user()?->canViewAllOpd() ?? false,
        ]);
    }

    /**
     * Nilai unik per kolom, dipakai sebagai daftar saran autocomplete pada
     * form tambah/edit — supaya pengguna bisa memilih teks yang sudah ada
     * alih-alih mengetik ulang variasi yang berbeda.
     */
    private function distinctFieldOptions($rows): array
    {
        $options = [];
        foreach (self::FIELDS as $field) {
            $options[$field] = $rows
                ->pluck($field)
                ->map(fn ($v) => $this->removeLabel((string) $v))
                ->filter(fn ($v) => $v !== '' && $v !== '-' && $v !== 'Tidak Ada Data')
                ->unique()
                ->values()
                ->all();
        }

        return $options;
    }

    private function validated(Request $request): array
    {
        $rules = [];
        $attributes = [];
        foreach (self::FIELDS as $field) {
            $rules[$field] = ['nullable', 'string'];
            $attributes[$field] = $field;
        }
        // Program adalah unit terkecil hierarki (1 baris tabel = 1 Program),
        // jadi wajib diisi agar tidak muncul node kosong tanpa label di tree.
        $rules['PROGRAM PRIORITAS'] = ['required', 'string'];
        $rules['OPD PENANGGUNGJAWAB PROGRAM'] = ['required', 'string'];
        $attributes['OPD PENANGGUNGJAWAB PROGRAM'] = 'OPD Penanggung Jawab Program';

        return $request->validate($rules, [], $attributes);
    }

    /**
     * Kolom kosong dibiarkan kosong apa adanya — TIDAK diisi sentinel
     * apa pun ("Tidak Ada Data", "-", dst). Sebelumnya fungsi ini mengisi
     * kolom kosong dengan sentinel meniru FillBlanks VBA, tapi itulah akar
     * bug yang membuat data RPJMD asli (yg sempat gagal ter-mapping saat
     * impor Excel) tertimpa permanen jadi "Tidak Ada Data" — sentinel tidak
     * bisa dibedakan lagi dari "memang kosong by design" pada iterasi
     * ekspor/impor berikutnya. Fungsi dipertahankan (bukan dihapus) supaya
     * pemanggilnya tidak perlu diubah, tapi sekarang sekadar pass-through.
     */
    private function fillBlanks(array $data): array
    {
        return $data;
    }

    /**
     * Menyelaraskan baris-baris sebuah program non-prioritas dengan isi kartu.
     *
     * Kartu program non-prioritas adalah gabungan: satu baris tabel menampung
     * SATU pasangan indikator dan perangkat daerah, sedangkan kartunya
     * menampilkan seluruh indikator dan seluruh pengampunya sekaligus. Kalau
     * penyimpanannya diperlakukan sebagai penyuntingan satu baris biasa,
     * seluruh daftar menumpuk ke dalam satu sel sementara baris-baris lain
     * tetap ada — datanya jadi rangkap, dan tiap penyimpanan berikutnya
     * menambah rangkapnya lagi.
     *
     * Jadi yang dilakukan di sini bukan menyunting satu baris, melainkan
     * menyamakan HIMPUNAN baris program itu dengan isi kartunya:
     *
     *   - pasangan yang sudah ada dipertahankan beserta id-nya, hanya kolom
     *     penyertanya yang diperbarui;
     *   - pasangan baru dibuatkan barisnya;
     *   - pasangan yang hilang dari kartu dihapus-lunak, bukan dihapus permanen,
     *     sehingga masih bisa dipulihkan lewat Data Terhapus.
     *
     * Mempertahankan id yang sudah ada penting: jejak audit menempel pada id,
     * dan membuat ulang seluruh baris akan memutus riwayat perubahannya.
     *
     * Mengembalikan null bila baris ini BUKAN kartu gabungan — pemanggilnya lalu
     * menyimpan seperti biasa.
     */
    private function selaraskanBarisNonPrioritas(KrsPemda $baris, array $data): ?string
    {
        $pecah = fn ($v) => array_values(array_filter(
            array_map('trim', preg_split('/\r?\n/', (string) $v)),
            fn ($s) => $s !== '',
        ));

        $sasaran = trim($this->removeLabel((string) ($data['SASARAN RPJMD'] ?? '')));
        $program = trim((string) ($data['PROGRAM PRIORITAS'] ?? ''));
        $opd = array_values(array_unique($pecah($data['OPD PENANGGUNGJAWAB PROGRAM'] ?? '')));
        $ik = $pecah($data['IK PROGRAM'] ?? '');

        // Hanya berlaku untuk program non-prioritas yang memang digabung.
        // Baris prioritas punya rantai Visi sampai Sasaran sendiri dan tidak
        // pernah digabung, jadi disimpan seperti biasa.
        $nonPrioritas = in_array($sasaran, ['', '-', 'Tidak Ada Data'], true);
        $kartuGabungan = count($opd) > 1 || count($ik) > 1;
        if (! $nonPrioritas || $program === '' || ! $kartuGabungan) {
            return null;
        }

        $baseline = $pecah($data['BASELINE IK PROGRAM'] ?? '');
        $target = $pecah($data['TARGET IK PROGRAM'] ?? '');
        $satuan = $pecah($data['SATUAN IK PROGRAM'] ?? '');

        // Indikator dan nilai penyertanya berpasangan menurut URUTAN baris.
        // Kalau salah satu kolom lebih pendek, sisanya dikosongkan — lebih baik
        // kosong daripada mengambil nilai milik indikator lain.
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

        // Kolom yang sama untuk seluruh baris program ini.
        $bersama = [
            'MISI' => $data['MISI'] ?? '',
            'OUTCOME PROGRAM PRIORITAS' => $data['OUTCOME PROGRAM PRIORITAS'] ?? '',
            'PERIODE PENILAIAN' => $baris->{'PERIODE PENILAIAN'},
        ];

        $dibuat = 0;
        $dihapus = 0;
        DB::transaction(function () use ($program, $indikator, $opd, $kunci, $bersama, &$dibuat, &$dihapus) {
            // Syarat "non-prioritas" dikurung sendiri: tanpa kurung, orWhere-nya
            // lepas dari syarat nama program dan menyapu baris program lain.
            $adaSekarang = KrsPemda::where('PROGRAM PRIORITAS', $program)
                ->where(fn ($q) => $q
                    ->whereIn('SASARAN RPJMD', ['', '-', 'Tidak Ada Data'])
                    ->orWhereNull('SASARAN RPJMD'))
                ->get();

            // Tiap kunci menampung DAFTAR baris, bukan satu baris.
            //
            // Data lama bisa memuat dua baris berpasangan sama — dan kalau
            // petanya hanya menyimpan satu, yang tertimpa tidak pernah
            // diperiksa sehingga rangkapnya lolos. Yang pertama dipertahankan
            // beserta id dan jejak auditnya; sisanya dihapus-lunak.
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
                        // Yang pertama dipertahankan, rangkapnya dibuang.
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

    /**
     * KRS_Pemda (I_a) lintas-OPD/RPJMD — bukan milik satu PIC, jadi
     * dibatasi per-ROLE (admin/super-admin saja), bukan row-level seperti
     * IRS_Pemda/KRS_PD/IRS_PD/KRO_PD/IRO_PD (lihat RiskOwnershipPolicy).
     */
    private function ensureCanManage(Request $request): void
    {
        if (! $request->user()->canViewAllOpd()) {
            abort(403, 'Hanya Admin/Super Admin yang dapat mengelola data Risiko Strategis Pemda.');
        }
    }

    public function store(Request $request, KrsIrsSyncService $sync)
    {
        $this->ensureCanManage($request);

        $data = $this->fillBlanks($this->validated($request));
        // Baris baru masuk ke periode yang sedang dilihat; kalau sedang
        // melihat seluruh periode, dipakai periode dari Data Umum.
        $data['PERIODE PENILAIAN'] = $this->periodeTerpilih($request)
            ?: $this->periodeBawaan($request);
        KrsPemda::create($data);
        $sync->sync();

        return redirect()->route('krs_pemda.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function update(Request $request, KrsPemda $krs_pemda, KrsIrsSyncService $sync)
    {
        $this->ensureCanManage($request);

        $data = $this->fillBlanks($this->validated($request));

        // Kartu program non-prioritas menggabungkan banyak baris — satu baris
        // per pasangan indikator dan perangkat daerah. Menyimpannya sebagai
        // satu baris akan menumpuk seluruh daftar ke dalam satu sel dan
        // meninggalkan baris lain apa adanya, sehingga datanya rangkap.
        $ringkas = $this->selaraskanBarisNonPrioritas($krs_pemda, $data);
        if ($ringkas === null) {
            $krs_pemda->update($data);
        }
        $sync->sync();

        return redirect()->route('krs_pemda.index')
            ->with('success', 'Data berhasil diperbarui.'.($ringkas ? ' '.$ringkas : ''));
    }

    /**
     * Kolom yang "dimiliki" tiap level non-leaf. Meng-edit sebuah node hanya
     * mengubah kolom-kolom ini di SELURUH baris yang membentuk node tsb —
     * kolom level lain (parent & anak) tidak disentuh.
     */
    private const NODE_LEVEL_FIELDS = [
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
    ];

    /**
     * Kolom rantai-atas yang dipakai untuk MENGIDENTIFIKASI baris milik sebuah
     * node (dicocokkan dengan nilai LAMA yang dikirim dari tree). Sengaja
     * memakai teks node itu sendiri + seluruh ancestornya agar tidak keliru
     * mengubah node lain yang kebetulan bertuliskan sama di cabang berbeda.
     */
    private const NODE_MATCH_FIELDS = [
        'visi' => ['VISI'],
        'misi' => ['VISI', 'MISI'],
        'tujuan' => ['VISI', 'MISI', 'TUJUAN RPJMD'],
        'sasaran' => ['VISI', 'MISI', 'TUJUAN RPJMD', 'SASARAN RPJMD'],
    ];

    /**
     * Meng-edit SATU node non-leaf (Visi/Misi/Tujuan/Sasaran) secara utuh:
     * karena tabel ini flat (1 baris = 1 program, kolom level atas DIULANG di
     * tiap baris di bawahnya), meng-update hanya satu baris akan memecah node
     * jadi dua di tree. Method ini mencari SEMUA baris yang membentuk node
     * (cocok pada teks node + seluruh ancestornya) lalu meng-update kolom milik
     * level itu di semua baris tersebut sekaligus.
     */
    public function updateNode(Request $request, KrsIrsSyncService $sync)
    {
        $this->ensureCanManage($request);

        $level = (string) $request->input('level');
        if (! isset(self::NODE_LEVEL_FIELDS[$level])) {
            abort(422, 'Level node tidak dikenal.');
        }

        $match = (array) $request->input('match', []);   // nilai LAMA per kolom identifikasi
        $values = (array) $request->input('values', []); // nilai BARU per kolom level

        // Nilai level baru wajib ada (kolom utama level tidak boleh kosong,
        // mis. teks Sasaran) supaya node tidak jadi tak berlabel.
        $primaryField = self::NODE_LEVEL_FIELDS[$level][0];
        if (trim((string) ($values[$primaryField] ?? '')) === '') {
            return back()->withErrors([$primaryField => "{$primaryField} tidak boleh kosong."]);
        }

        // Cari baris yang cocok: bandingkan nilai TER-NORMALISASI (removeLabel)
        // dengan nilai lama yang dikirim tree — tree memang mengirim teks yang
        // sudah bersih label, jadi harus disamakan di kedua sisi.
        $matchFields = self::NODE_MATCH_FIELDS[$level];
        $rows = KrsPemda::orderBy('id')->get()->filter(function ($row) use ($matchFields, $match) {
            foreach ($matchFields as $f) {
                if ($this->removeLabel((string) $row->{$f}) !== $this->removeLabel((string) ($match[$f] ?? ''))) {
                    return false;
                }
            }

            return true;
        });

        if ($rows->isEmpty()) {
            return back()->withErrors(['node' => 'Node tidak ditemukan (mungkin sudah berubah). Muat ulang halaman.']);
        }

        // Hanya kolom milik level ini yang di-update — di semua baris node.
        $update = [];
        foreach (self::NODE_LEVEL_FIELDS[$level] as $f) {
            $update[$f] = trim((string) ($values[$f] ?? ''));
        }

        foreach ($rows as $row) {
            $row->update($update);
        }
        $sync->sync();

        return redirect()->route('krs_pemda.index')->with('success', 'Node berhasil diperbarui.');
    }

    /**
     * Menghapus SATU node non-leaf (Visi/Misi/Tujuan/Sasaran) beserta SELURUH
     * baris/anak di bawahnya — kebalikan updateNode. Karena tabel flat, satu
     * node non-leaf tersusun dari banyak baris; semua baris yang cocok pada
     * teks node + ancestornya dihapus sekaligus.
     */
    public function deleteNode(Request $request, KrsIrsSyncService $sync)
    {
        $this->ensureCanManage($request);

        $level = (string) $request->input('level');
        if (! isset(self::NODE_MATCH_FIELDS[$level])) {
            abort(422, 'Level node tidak dikenal.');
        }

        $match = (array) $request->input('match', []);
        $matchFields = self::NODE_MATCH_FIELDS[$level];
        $rows = KrsPemda::orderBy('id')->get()->filter(function ($row) use ($matchFields, $match) {
            foreach ($matchFields as $f) {
                if ($this->removeLabel((string) $row->{$f}) !== $this->removeLabel((string) ($match[$f] ?? ''))) {
                    return false;
                }
            }

            return true;
        });

        if ($rows->isEmpty()) {
            return back()->withErrors(['node' => 'Node tidak ditemukan (mungkin sudah berubah). Muat ulang halaman.']);
        }

        // Satu batch UUID untuk seluruh baris → bisa dipulihkan sekelompok.
        $batch = (string) Str::uuid();
        foreach ($rows as $row) {
            $row->forceFill(['delete_batch' => $batch])->save();
            $row->delete();
        }
        $sync->sync();

        return redirect()->route('krs_pemda.index')->with('success', 'Node beserta seluruh isinya berhasil dihapus.');
    }

    public function destroy(Request $request, KrsPemda $krs_pemda, KrsIrsSyncService $sync)
    {
        $this->ensureCanManage($request);

        $krs_pemda->delete();
        $sync->sync();

        return redirect()->route('krs_pemda.index')->with('success', 'Data berhasil dihapus.');
    }
}

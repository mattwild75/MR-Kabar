<?php

namespace App\Services;

use App\Models\CeeKelemahanDokumen;
use App\Models\CeeRtp;
use App\Models\CeeSimpulan;
use App\Models\IroPd;
use App\Models\IrsPd;
use App\Models\IrsPemda;
use App\Models\MonitoringRtp;
use App\Models\PencatatanKejadianRisiko;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

/**
 * Penyuntingan langsung dari pratinjau Form Cetak.
 *
 * Setiap sel yang dapat disunting di halaman cetak menunjuk satu kolom pada
 * satu baris data sumber (bukan salinan cetakan): mengubahnya di pratinjau
 * sama dengan mengubahnya lewat Form Input. Karena itu yang boleh disunting
 * hanya kolom yang tercantum di DAFTAR di bawah. Kolom hasil hitung (skala,
 * kode risiko, kode hierarki, kategori existing control yang menentukan skala
 * residual) sengaja tidak dicantumkan, supaya angka di cetakan tidak bisa
 * berbeda dari aturan perhitungannya.
 *
 * Tabel risiko IRS/IRO adalah sumber tabel gabungan KRS/KRO; setelah
 * menyimpan, tabel turunannya dibangun ulang lewat layanan sinkronnya
 * (tidak pernah ditambal langsung).
 */
class SuntingCetakService
{
    /** Kode triwulan yang sah, sama dengan form input. */
    public const TRIWULAN = ['I', 'II', 'III', 'IV'];

    /**
     * sumber => [model, akses, sinkron, kolom].
     *
     * akses 'pemilik': RiskOwnershipPolicy (pemilik baris atau admin), sama
     * dengan tombol Ubah di Form Input. akses 'opd': kolom opd_id baris,
     * diperiksa dengan MembatasiAksesOpd di controller.
     *
     * Jenis kolom:
     *  - teks      : teks bebas (batas panjang opsional)
     *  - berkategori: teks "Kategori (uraian); Kategori (uraian)" — uraian
     *                boleh diubah, susunan kategorinya tidak (kategori ikut
     *                menentukan skala target, jadi diubah lewat Form Input)
     *  - tanggal   : tanggal (Y-m-d)
     *  - triwulan  : kode triwulan + kolom tahun pasangannya
     *
     * @var array<string, array{model: class-string<Model>, akses: string, sinkron: class-string|null, kolom: array<string, array<string, mixed>>}>
     */
    public const DAFTAR = [
        'irs_pemda' => [
            'model' => IrsPemda::class,
            'akses' => 'pemilik',
            'sinkron' => KrsIrsSyncService::class,
            'kolom' => self::KOLOM_RISIKO,
        ],
        'irs_pd' => [
            'model' => IrsPd::class,
            'akses' => 'pemilik',
            'sinkron' => KrsIrsPdSyncService::class,
            'kolom' => self::KOLOM_RISIKO,
        ],
        'iro_pd' => [
            'model' => IroPd::class,
            'akses' => 'pemilik',
            'sinkron' => KroIroPdSyncService::class,
            'kolom' => self::KOLOM_RISIKO,
        ],
        'cee_rtp' => [
            'model' => CeeRtp::class,
            'akses' => 'opd',
            'sinkron' => null,
            'kolom' => [
                'kondisi_kurang_memadai' => ['jenis' => 'teks'],
                'rencana_tindak_pengendalian' => ['jenis' => 'teks'],
                'penanggung_jawab' => ['jenis' => 'teks', 'maks' => 255],
                'triwulan_target' => ['jenis' => 'triwulan', 'tahun' => 'tahun_target_penyelesaian'],
                'triwulan_realisasi' => ['jenis' => 'triwulan', 'tahun' => 'tahun_realisasi_penyelesaian'],
            ],
        ],
        // CEE Form 1b: sumber data tidak disunting di sini karena menjadi
        // pengelompokan baris cetakan.
        'cee_kelemahan' => [
            'model' => CeeKelemahanDokumen::class,
            'akses' => 'opd',
            'sinkron' => null,
            'kolom' => [
                'uraian_kelemahan' => ['jenis' => 'teks', 'wajib' => true],
            ],
        ],
        // CEE Form 1c: simpulan (Memadai/Kurang Memadai) mengikuti aturan
        // simpulan CEE dan tetap lewat Form Input; penjelasannya bebas.
        'cee_simpulan' => [
            'model' => CeeSimpulan::class,
            'akses' => 'opd',
            'sinkron' => null,
            'kolom' => [
                'penjelasan' => ['jenis' => 'teks'],
            ],
        ],
        'monitoring_rtp' => [
            'model' => MonitoringRtp::class,
            'akses' => 'opd',
            'sinkron' => null,
            'kolom' => [
                'media_komunikasi' => ['jenis' => 'teks', 'maks' => 255],
                'penyedia_informasi' => ['jenis' => 'teks', 'maks' => 255],
                'penerima_informasi' => ['jenis' => 'teks', 'maks' => 255],
                'triwulan_rencana_komunikasi' => ['jenis' => 'triwulan', 'tahun' => 'tahun_rencana_komunikasi'],
                'realisasi_waktu_komunikasi' => ['jenis' => 'teks', 'maks' => 255],
                'keterangan_komunikasi' => ['jenis' => 'teks'],
                'metode_pemantauan' => ['jenis' => 'teks', 'maks' => 255],
                'penanggung_jawab_pemantauan' => ['jenis' => 'teks', 'maks' => 255],
                'triwulan_rencana_pemantauan' => ['jenis' => 'triwulan', 'tahun' => 'tahun_rencana_pemantauan'],
                'realisasi_waktu_pemantauan' => ['jenis' => 'teks', 'maks' => 255],
                'keterangan_pemantauan' => ['jenis' => 'teks'],
            ],
        ],
        'pencatatan_kejadian' => [
            'model' => PencatatanKejadianRisiko::class,
            'akses' => 'opd',
            'sinkron' => null,
            'kolom' => [
                'tanggal_terjadi' => ['jenis' => 'tanggal'],
                'sebab_saat_kejadian' => ['jenis' => 'teks'],
                'dampak_saat_kejadian' => ['jenis' => 'teks'],
                'keterangan_kejadian' => ['jenis' => 'teks'],
                'triwulan_rencana_rtp' => ['jenis' => 'triwulan', 'tahun' => 'tahun_rencana_rtp'],
                'realisasi_pelaksanaan_rtp' => ['jenis' => 'teks', 'maks' => 255],
                'keterangan_rtp' => ['jenis' => 'teks'],
            ],
        ],
    ];

    /**
     * Kolom teks tabel risiko yang tampil di Form Cetak. Skala, kode, tahun,
     * C/UC, dan KATEGORI EXISTING CONTROL tidak ada di sini (lihat docblock
     * kelas).
     */
    private const KOLOM_RISIKO = [
        'URAIAN RISIKO' => ['jenis' => 'teks', 'wajib' => true],
        'PEMILIK RISIKO' => ['jenis' => 'teks'],
        'URAIAN PENYEBAB RISIKO' => ['jenis' => 'berkategori'],
        'SUMBER SEBAB RISIKO' => ['jenis' => 'berkategori'],
        'URAIAN DAMPAK RISIKO' => ['jenis' => 'teks'],
        'PIHAK YANG TERKENA DAMPAK RISIKO' => ['jenis' => 'teks'],
        'URAIAN PENGENDALIAN YANG SUDAH ADA' => ['jenis' => 'teks'],
        'CELAH PENGENDALIAN' => ['jenis' => 'teks'],
        'RENCANA TINDAK PENGENDALIAN' => ['jenis' => 'berkategori'],
        'UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN' => ['jenis' => 'teks'],
        'PENANGGUNG JAWAB PENGENDALIAN' => ['jenis' => 'teks'],
        'TRIWULAN' => ['jenis' => 'triwulan', 'tahun' => 'TAHUN TARGET PENYELESAIAN'],
    ];

    /** Baris sumber, atau 404 bila sumber/baris tidak dikenal. */
    public function rekaman(string $sumber, int $id): Model
    {
        $definisi = self::DAFTAR[$sumber] ?? abort(404, 'Jenis data tidak dikenal.');

        return $definisi['model']::query()->findOrFail($id);
    }

    /** 'pemilik' atau 'opd' — cara controller memeriksa hak ubah baris ini. */
    public function jenisAkses(string $sumber): string
    {
        return self::DAFTAR[$sumber]['akses'];
    }

    /**
     * Simpan satu sel. $nilai untuk jenis triwulan adalah kode triwulan,
     * $tahun tahun pasangannya. Lewat Eloquent supaya log aktivitas mencatat
     * nilai lama dan baru.
     */
    public function simpan(Model $rekaman, string $sumber, string $kolom, ?string $nilai, ?string $tahun = null): void
    {
        $definisi = self::DAFTAR[$sumber]['kolom'][$kolom] ?? null;
        if ($definisi === null) {
            throw ValidationException::withMessages(['kolom' => 'Kolom ini tidak dapat disunting dari pratinjau cetak.']);
        }

        $nilai = $nilai === null ? null : trim(str_replace("\r\n", "\n", $nilai));
        $nilai = $nilai === '' ? null : $nilai;

        $perubahan = match ($definisi['jenis']) {
            'teks' => [$kolom => $this->teks($nilai, $definisi)],
            'berkategori' => [$kolom => $this->berkategori($nilai, $rekaman->getAttribute($kolom), $definisi)],
            'tanggal' => [$kolom => $this->tanggal($nilai)],
            'triwulan' => $this->triwulan($kolom, $definisi['tahun'], $nilai, $tahun),
        };

        $rekaman->fill($perubahan);
        if (! $rekaman->isDirty()) {
            return;
        }
        $rekaman->save();

        if ($kelasSinkron = self::DAFTAR[$sumber]['sinkron']) {
            app($kelasSinkron)->sync();
        }
    }

    /** @param array<string, mixed> $definisi */
    private function teks(?string $nilai, array $definisi): ?string
    {
        if ($nilai === null && ($definisi['wajib'] ?? false)) {
            throw ValidationException::withMessages(['nilai' => 'Isian ini wajib diisi.']);
        }
        if ($nilai !== null && isset($definisi['maks']) && mb_strlen($nilai) > $definisi['maks']) {
            throw ValidationException::withMessages(['nilai' => "Isian paling panjang {$definisi['maks']} karakter."]);
        }

        return $nilai;
    }

    /** @param array<string, mixed> $definisi */
    private function berkategori(?string $nilai, mixed $lama, array $definisi): ?string
    {
        $nilai = $this->teks($nilai, $definisi);

        if (self::kerangkaKategori((string) $lama) !== self::kerangkaKategori((string) $nilai)) {
            throw ValidationException::withMessages([
                'nilai' => 'Susunan kategori (mis. "Abate (...)") tidak dapat diubah dari pratinjau karena ikut '
                    .'menentukan skala. Ubah uraian di dalam kurung saja, atau ubah kategorinya lewat Form Input.',
            ]);
        }

        return $nilai;
    }

    private function tanggal(?string $nilai): ?string
    {
        if ($nilai === null) {
            return null;
        }
        $tanggal = \DateTimeImmutable::createFromFormat('!Y-m-d', $nilai);
        if (! $tanggal || $tanggal->format('Y-m-d') !== $nilai) {
            throw ValidationException::withMessages(['nilai' => 'Tanggal tidak sah.']);
        }

        return $nilai;
    }

    /** @return array<string, mixed> */
    private function triwulan(string $kolom, string $kolomTahun, ?string $nilai, ?string $tahun): array
    {
        if ($nilai !== null && ! in_array($nilai, self::TRIWULAN, true)) {
            throw ValidationException::withMessages(['nilai' => 'Triwulan harus I, II, III, atau IV.']);
        }
        $tahun = $tahun === null ? null : trim($tahun);
        if ($tahun !== null && $tahun !== '' && ! preg_match('/^\d{4}$/', $tahun)) {
            throw ValidationException::withMessages(['tahun' => 'Tahun harus empat angka.']);
        }

        return [$kolom => $nilai, $kolomTahun => ($tahun === null || $tahun === '') ? null : (int) $tahun];
    }

    /**
     * Daftar kategori tingkat teratas dari teks "Kat (uraian); Kat (uraian)".
     * Teks tanpa pola itu menghasilkan daftar kosong. Kurung bersarang di
     * dalam uraian dihormati, sama dengan pemecah di rtp-category-text.tsx.
     *
     * @return list<string>
     */
    public static function kerangkaKategori(string $teks): array
    {
        $bagian = [];
        $kedalaman = 0;
        $kini = '';
        foreach (mb_str_split(trim($teks)) as $huruf) {
            if ($huruf === '(') {
                $kedalaman++;
            } elseif ($huruf === ')') {
                $kedalaman--;
            }
            if ($huruf === ';' && $kedalaman === 0) {
                $bagian[] = trim($kini);
                $kini = '';

                continue;
            }
            $kini .= $huruf;
        }
        $bagian[] = trim($kini);

        $kategori = [];
        foreach ($bagian as $potong) {
            if (preg_match('/^([^()]+?)\s*\(.*\)$/su', $potong, $m)) {
                $kategori[] = trim($m[1]);
            }
        }

        return $kategori;
    }
}

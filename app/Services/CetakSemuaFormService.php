<?php

namespace App\Services;

/**
 * Menu Form Cetak > Semua Form: satu tempat untuk memilih beberapa Form Cetak
 * sekaligus dan mengunduhnya sebagai SATU berkas PDF.
 *
 * Layanan ini hanya memegang DAFTAR form: judul, kelompok, alamat halaman
 * cetak, kebutuhan OPD, dan periode laporannya. PDF tiap form diambil
 * peramban satu per satu dari tombol unduh per form yang sudah ada
 * (`{path}/pdf`), lalu disatukan di peramban.
 *
 * Kenapa tidak disatukan di server: satu permintaan yang mencetak seluruh 21
 * form terukur melewati batas waktu server web (504 sesudah 60 detik di
 * lokal; produksi 3 form 7,7 detik, jadi 21 form sekitar satu menit).
 * Permintaan per form selesai dalam hitungan detik, tidak pernah mendekati
 * batas itu, dan sekaligus memberi kemajuan yang bisa ditampilkan.
 *
 * Kebutuhan OPD tiap form:
 *   - 'wajib'    : form per perangkat daerah; tanpa OPD terpilih tidak dicetak.
 *   - 'pemda'    : form tingkat Pemerintah Daerah; pilihan OPD diabaikan.
 *   - 'opsional' : tanpa OPD berarti tingkat Pemda, dengan OPD berarti OPD itu.
 */
class CetakSemuaFormService
{
    /** @var array<array-key, array{judul: string, kelompok: string, path: string, opd: string}> */
    public const FORM = [
        '1a' => ['judul' => '1a_Rekapitulasi Kuesioner', 'kelompok' => 'CEE', 'path' => '/cetak/cee/1a', 'opd' => 'wajib'],
        '1b' => ['judul' => '1b_CEE Berdasarkan Dokumen', 'kelompok' => 'CEE', 'path' => '/cetak/cee/1b', 'opd' => 'wajib'],
        '1c' => ['judul' => '1c_Simpulan Survei Persepsi', 'kelompok' => 'CEE', 'path' => '/cetak/cee/1c', 'opd' => 'wajib'],
        '2a' => ['judul' => '2a_Konteks Risiko Strategis Pemda', 'kelompok' => 'Penetapan Konteks Risiko', 'path' => '/cetak/risiko/2a', 'opd' => 'pemda'],
        '2b' => ['judul' => '2b_Konteks Risiko Strategis OPD', 'kelompok' => 'Penetapan Konteks Risiko', 'path' => '/cetak/risiko/2b', 'opd' => 'wajib'],
        '2c' => ['judul' => '2c_Konteks Risiko Operasional OPD', 'kelompok' => 'Penetapan Konteks Risiko', 'path' => '/cetak/risiko/2c', 'opd' => 'wajib'],
        '3a' => ['judul' => '3a_Identifikasi Risiko Strategis Pemda', 'kelompok' => 'Identifikasi Risiko', 'path' => '/cetak/risiko/3a', 'opd' => 'opsional'],
        '3b' => ['judul' => '3b_Identifikasi Risiko Strategis OPD', 'kelompok' => 'Identifikasi Risiko', 'path' => '/cetak/risiko/3b', 'opd' => 'wajib'],
        '3c' => ['judul' => '3c_Identifikasi Risiko Operasional OPD', 'kelompok' => 'Identifikasi Risiko', 'path' => '/cetak/risiko/3c', 'opd' => 'wajib'],
        '4' => ['judul' => '4_Hasil Analisis Risiko', 'kelompok' => 'Hasil Analisis Risiko', 'path' => '/cetak/risiko/4', 'opd' => 'opsional'],
        '5' => ['judul' => '5_Daftar Risiko Prioritas', 'kelompok' => 'Hasil Analisis Risiko', 'path' => '/cetak/risiko/5', 'opd' => 'opsional'],
        '6' => ['judul' => '6_RTP atas CEE', 'kelompok' => 'RTP', 'path' => '/cetak/risiko/6', 'opd' => 'wajib'],
        '7' => ['judul' => '7_RTP atas Hasil Identifikasi Risiko', 'kelompok' => 'RTP', 'path' => '/cetak/risiko/7', 'opd' => 'opsional'],
        '8' => ['judul' => '8_Rencana & Realisasi Pengkomunikasian', 'kelompok' => 'Monitoring & Evaluasi', 'path' => '/cetak/monitoring-evaluasi/8', 'opd' => 'wajib'],
        '9' => ['judul' => '9_Rencana & Realisasi Pemantauan', 'kelompok' => 'Monitoring & Evaluasi', 'path' => '/cetak/monitoring-evaluasi/9', 'opd' => 'wajib'],
        '10' => ['judul' => '10_Pencatatan Kejadian Risiko', 'kelompok' => 'Monitoring & Evaluasi', 'path' => '/cetak/monitoring-evaluasi/10', 'opd' => 'wajib'],
        '11' => ['judul' => '11_Laporan Pelaksanaan Penilaian Risiko', 'kelompok' => 'Laporan', 'path' => '/cetak/laporan/1', 'opd' => 'opsional'],
        '12' => ['judul' => '12_Laporan Berkala Pengelolaan Risiko', 'kelompok' => 'Laporan', 'path' => '/cetak/laporan/2', 'opd' => 'opsional'],
        '13' => ['judul' => '13_Laporan Pemantauan Unit Kepatuhan', 'kelompok' => 'Laporan', 'path' => '/cetak/laporan/3', 'opd' => 'pemda'],
        '14' => ['judul' => '14_Laporan Pembinaan Komite Pengelolaan Risiko', 'kelompok' => 'Laporan', 'path' => '/cetak/laporan/4', 'opd' => 'pemda'],
        'struktur' => ['judul' => 'Struktur Pengelolaan Risiko', 'kelompok' => 'Struktur Pengelolaan Risiko', 'path' => '/cetak/struktur-pengelolaan-risiko', 'opd' => 'pemda'],
    ];

    /**
     * Laporan yang dicetak per periode: [pilihan di halaman, nama parameter di
     * halaman cetaknya]. Laporan 12 dan 13 per triwulan; Laporan 14 per
     * semester atau tahunan dan menamai parameternya 'periode'.
     */
    public const PERIODE_FORM = [
        '12' => ['triwulan', 'triwulan'],
        '13' => ['triwulan', 'triwulan'],
        '14' => ['semester', 'periode'],
    ];

    public const TRIWULAN = ['I' => 'Triwulan I', 'II' => 'Triwulan II', 'III' => 'Triwulan III', 'IV' => 'Triwulan IV'];

    /**
     * Daftar form untuk halaman, urut seperti menu Form Cetak.
     *
     * Halaman merakit alamat tiap form dari sini: `opd_id` hanya untuk form
     * yang memakainya, dan periode dikirim dengan nama parameter halaman
     * cetaknya (`parameterPeriode`). PDF-nya di `{path}/pdf` dengan kueri yang
     * sama.
     */
    public function daftar(): array
    {
        return collect(self::FORM)
            ->map(fn ($f, $kode) => [
                'kode' => (string) $kode,
                ...$f,
                'periode' => self::PERIODE_FORM[$kode][0] ?? null,
                'parameterPeriode' => self::PERIODE_FORM[$kode][1] ?? null,
            ])
            ->values()
            ->all();
    }
}

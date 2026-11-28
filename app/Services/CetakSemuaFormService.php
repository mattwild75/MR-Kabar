<?php

namespace App\Services;

use setasign\Fpdi\Fpdi;
use setasign\Fpdi\PdfParser\StreamReader;

/**
 * Menu Form Cetak > Semua Form: satu tempat untuk memilih beberapa Form Cetak
 * sekaligus dan mengunduhnya sebagai SATU berkas PDF.
 *
 * Tiap form tetap dicetak dari halamannya sendiri (preset Browsershot di
 * PdfPrintService), jadi isinya identik dengan unduhan per form. Layanan ini
 * hanya tahu (1) daftar form beserta kebutuhan OPD-nya, (2) alamat cetak tiap
 * form untuk OPD dan tahun terpilih, dan (3) cara menyatukan berkas-berkasnya.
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
        '3a' => ['judul' => '3a_Identifikasi Risiko Strategis Pemda', 'kelompok' => 'Identifikasi Risiko', 'path' => '/cetak/risiko/3a', 'opd' => 'pemda'],
        '3b' => ['judul' => '3b_Identifikasi Risiko Strategis OPD', 'kelompok' => 'Identifikasi Risiko', 'path' => '/cetak/risiko/3b', 'opd' => 'wajib'],
        '3c' => ['judul' => '3c_Identifikasi Risiko Operasional OPD', 'kelompok' => 'Identifikasi Risiko', 'path' => '/cetak/risiko/3c', 'opd' => 'wajib'],
        '4' => ['judul' => '4_Hasil Analisis Risiko', 'kelompok' => 'Hasil Analisis Risiko', 'path' => '/cetak/risiko/4', 'opd' => 'pemda'],
        '5' => ['judul' => '5_Daftar Risiko Prioritas', 'kelompok' => 'Hasil Analisis Risiko', 'path' => '/cetak/risiko/5', 'opd' => 'pemda'],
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

    /** Daftar form untuk halaman, urut seperti menu Form Cetak. */
    public function daftar(): array
    {
        return collect(self::FORM)
            ->map(fn ($f, $kode) => ['kode' => (string) $kode, ...$f])
            ->values()
            ->all();
    }

    /**
     * Kode form terpilih yang memang dapat dicetak, dalam urutan menu.
     *
     * Kode yang tidak dikenal dibuang, begitu pula form 'wajib' OPD bila OPD
     * belum dipilih — halaman cetaknya tidak berisi apa pun tanpa OPD.
     *
     * @param  array<int, string>  $kode
     * @return array<int, string>
     */
    public function saring(array $kode, ?int $opdId): array
    {
        return collect(array_keys(self::FORM))
            ->map(fn ($k) => (string) $k)
            ->filter(fn ($k) => in_array($k, $kode, true))
            ->filter(fn ($k) => $opdId !== null || self::FORM[$k]['opd'] !== 'wajib')
            ->values()
            ->all();
    }

    /** Alamat relatif halaman cetak satu form untuk OPD dan tahun terpilih. */
    public function alamat(string $kode, ?int $opdId, int $tahun): string
    {
        $form = self::FORM[$kode];
        $query = ['tahun' => $tahun];
        if ($opdId !== null && $form['opd'] !== 'pemda') {
            $query = ['opd_id' => $opdId, ...$query];
        }

        return $form['path'].'?'.http_build_query($query);
    }

    /**
     * Satukan beberapa berkas PDF menjadi satu, halaman demi halaman.
     *
     * Ukuran dan arah tiap halaman diambil dari berkas asalnya, sehingga form
     * tegak dan form mendatar tetap seperti cetakan per form.
     *
     * @param  array<int, string>  $berkas  Isi biner tiap PDF, berurutan.
     */
    public function satukan(array $berkas): string
    {
        $pdf = new Fpdi;
        $pdf->SetAutoPageBreak(false);

        foreach ($berkas as $isi) {
            $jumlah = $pdf->setSourceFile(StreamReader::createByString($isi));
            for ($i = 1; $i <= $jumlah; $i++) {
                $templat = $pdf->importPage($i);
                $ukuran = $pdf->getTemplateSize($templat);
                $pdf->AddPage($ukuran['orientation'], [$ukuran['width'], $ukuran['height']]);
                $pdf->useTemplate($templat);
            }
        }

        return $pdf->Output('S');
    }
}

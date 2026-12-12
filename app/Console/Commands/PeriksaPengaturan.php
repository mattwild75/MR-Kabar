<?php

namespace App\Console\Commands;

use App\Services\PenyebarPengaturanService;
use Illuminate\Console\Command;

/**
 * Memeriksa apakah isian yang tersimpan di data masih cocok dengan Settings >
 * Keterangan Pendukung.
 *
 * Sejak Desember 2026 setiap perubahan Keterangan Pendukung langsung disebarkan
 * ke data (PenyebarPengaturanObserver). Perintah ini untuk data yang lebih tua
 * dari itu, atau yang ditulis melewati model (migrasi, impor langsung):
 *
 * - skala yang tidak sama dengan hasil baca Matriks Analisis Risiko — dapat
 *   diselaraskan dengan --terapkan;
 * - Jenis Risiko, Entitas Penilai, dan nama OPD yang tidak ada di daftarnya —
 *   hanya dilaporkan, karena pilihan penggantinya keputusan manusia.
 *
 * Tanpa --terapkan perintah ini hanya membaca. Kode keluarnya gagal (1) bila
 * masih ada selisih, sehingga pemeriksaan mingguan di routes/console.php
 * melaporkannya di halaman Backup.
 *
 *   php artisan pengaturan:periksa
 *   php artisan pengaturan:periksa --terapkan
 */
class PeriksaPengaturan extends Command
{
    protected $signature = 'pengaturan:periksa {--terapkan : Selaraskan skala yang meleset dari Matriks Analisis Risiko}';

    protected $description = 'Memeriksa kecocokan data dengan Keterangan Pendukung (skala, jenis risiko, entitas penilai, nama OPD)';

    public function handle(PenyebarPengaturanService $penyebar): int
    {
        $hasil = $penyebar->periksa();
        $skala = $hasil['skala']['perubahan'];

        $this->line('Skala yang tidak sama dengan Matriks Analisis Risiko: '.array_sum($skala));
        foreach ($skala as $kolom => $n) {
            $this->line("  {$kolom}: {$n}");
        }
        foreach ($hasil['skala']['contoh'] as $contoh) {
            $this->line("    contoh {$contoh}");
        }

        foreach (['jenis_tak_dikenal' => 'Jenis Risiko yang tidak ada di daftar', 'entitas_tak_dikenal' => 'Entitas Penilai yang tidak ada di daftar', 'opd_tak_dikenal' => 'Nama OPD konteks risiko yang tidak ada di daftar OPD'] as $kunci => $judul) {
            $this->line($judul.': '.array_sum($hasil[$kunci]));
            foreach ($hasil[$kunci] as $isi => $n) {
                $this->line("  {$isi} ({$n} baris)");
            }
        }

        $sisaSkala = array_sum($skala);
        if ($this->option('terapkan') && $skala !== []) {
            $diubah = $penyebar->selaraskanSkala()['perubahan'];
            $this->info('Diselaraskan: '.array_sum($diubah).' isian skala.');
            $sisaSkala = 0;
        }

        $sisa = $sisaSkala
            + array_sum($hasil['jenis_tak_dikenal'])
            + array_sum($hasil['entitas_tak_dikenal'])
            + array_sum($hasil['opd_tak_dikenal']);

        if ($sisa > 0) {
            $this->warn("Masih ada {$sisa} isian yang tidak cocok dengan Keterangan Pendukung.");

            return self::FAILURE;
        }

        $this->info('Semua isian cocok dengan Keterangan Pendukung.');

        return self::SUCCESS;
    }
}

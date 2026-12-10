<?php

namespace App\Console\Commands;

use App\Services\CadanganService;
use Illuminate\Console\Command;

/**
 * Cadangan basis data sesaat sebelum deploy — dipanggil deploy-mrkabar.sh
 * saat skrip itu dijalankan langsung dari terminal server.
 *
 * Deploy lewat tombol di halaman Backup sudah membuat cadangan ini sendiri
 * (BackupController::gitPull) sebelum memanggil skrip; deploy dari terminal
 * sebelumnya tidak, sehingga bila migrasinya merusak data, cadangan terdekat
 * untuk Cara C di docs/PEMULIHAN_RILIS.md bisa berumur hampir sehari (cron
 * 01:00). Kode keluar bukan 0 menghentikan deploy: tanpa cadangan, deploy
 * tidak dilanjutkan.
 */
class CadanganSebelumDeploy extends Command
{
    protected $signature = 'cadangan:sebelum-deploy';

    protected $description = 'Buat cadangan basis data sebelum deploy dari terminal';

    public function handle(CadanganService $cadangan): int
    {
        try {
            $jalur = $cadangan->denganKunci(fn () => $cadangan->buatCadanganDb());
        } catch (\Throwable $e) {
            $this->error('Cadangan gagal, deploy dihentikan: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->line('cadangan sebelum deploy: '.basename($jalur));

        return self::SUCCESS;
    }
}

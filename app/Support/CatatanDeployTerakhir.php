<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * Catatan deploy terakhir untuk kartu Deploy di halaman Backup dan butir
 * "Deploy terakhir" di Kesehatan Server.
 *
 * Ada dua sumber, dan yang lebih baru yang dipakai:
 * - cache `deploy_terakhir`, ditulis BackupController::gitPull saat deploy
 *   lewat tombol (memuat nama pengguna yang menekan tombol);
 * - berkas storage/app/deploy-terakhir.json, ditulis skrip
 *   deploy-mrkabar.sh sendiri di akhir setiap jalannya, termasuk saat
 *   dijalankan langsung dari terminal server.
 *
 * Sebelumnya hanya cache yang dibaca, sehingga deploy dari terminal tidak
 * pernah tercatat dan kartu tertahan di deploy tombol terakhir (13 November
 * 2026) walau server sudah berkali-kali diperbarui sesudahnya.
 */
class CatatanDeployTerakhir
{
    public const BERKAS = 'app/deploy-terakhir.json';

    /** @return array{waktu:string, sukses:bool, log:string, oleh:?string}|null */
    public static function baca(): ?array
    {
        $dariTombol = Cache::get('deploy_terakhir');
        $dariSkrip = self::bacaBerkas();

        if (! $dariSkrip) {
            return $dariTombol ?: null;
        }
        if (! $dariTombol) {
            return $dariSkrip;
        }

        // Deploy lewat tombol juga menjalankan skrip, dan cache-nya ditulis
        // sesudah skrip selesai: bila waktunya sama atau lebih baru, catatan
        // tombol yang dipakai karena memuat nama penekan tombol.
        return strcmp((string) $dariTombol['waktu'], (string) $dariSkrip['waktu']) >= 0 ? $dariTombol : $dariSkrip;
    }

    /** @return array{waktu:string, sukses:bool, log:string, oleh:?string}|null */
    private static function bacaBerkas(): ?array
    {
        $jalur = storage_path(self::BERKAS);
        if (! is_file($jalur)) {
            return null;
        }
        $isi = json_decode((string) @file_get_contents($jalur), true);
        if (! is_array($isi) || ! isset($isi['waktu'])) {
            return null;
        }

        return [
            'waktu' => (string) $isi['waktu'],
            'sukses' => (bool) ($isi['sukses'] ?? false),
            'log' => (string) ($isi['log'] ?? ''),
            'oleh' => isset($isi['oleh']) ? (string) $isi['oleh'] : null,
        ];
    }
}

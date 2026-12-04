<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

/*
 * Ekspor bahan dari basis data aplikasi untuk penyusunan 1a: daftar OPD resmi dan
 * 1a KRS Pemda yang sedang berlaku. Hanya membaca.
 *
 * Pemakaian (dari akar repo):
 *     php scripts/rpjmd_v13/ekspor_aplikasi.php
 *
 * Keluaran: scripts/rpjmd_v13/sumber/app.json
 *
 * Penyusunan 4 Desember 2026 memakai keadaan SEBELUM migrasi
 * 2026_12_04_000001 (1a lama, 372 baris). Menjalankannya sesudah migrasi
 * menghasilkan 1a yang sudah selaras, sehingga peta teks sasaran lama
 * tidak bisa dibentuk ulang dari situ.
 */

require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$db = DB::connection();
$keluaran = [
    'opd' => $db->table('opd')->orderBy('id')->pluck('nama'),
    'krs_pemda' => $db->table('tbl_krs_pemda')->whereNull('deleted_at')->orderBy('id')->get()
        ->map(function ($r) {
            $r = (array) $r;
            unset($r['created_at'], $r['updated_at'], $r['deleted_at'], $r['delete_batch']);

            return $r;
        }),
];

$folder = __DIR__.'/sumber';
if (! is_dir($folder)) {
    mkdir($folder, 0777, true);
}
file_put_contents($folder.'/app.json', json_encode($keluaran, JSON_UNESCAPED_UNICODE));
echo 'basis data: '.$db->getDatabaseName().' | opd: '.count($keluaran['opd']).' | 1a KRS Pemda: '.count($keluaran['krs_pemda'])." baris\n";

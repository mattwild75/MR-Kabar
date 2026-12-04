<?php

use Database\Seeders\IsuRisikoSeeder;
use Illuminate\Database\Migrations\Migration;

/**
 * Data awal "Isu, Masalah & Kejadian" (lihat IsuRisikoSeeder). Lewat migrasi
 * karena deploy produksi hanya menjalankan `migrate`. Seeder-nya hanya menambah
 * dan aman diulang; di pemasangan yang tabel opd-nya masih kosong, hanya butir
 * RPJMD tingkat Pemda yang masuk.
 */
return new class extends Migration
{
    public function up(): void
    {
        (new IsuRisikoSeeder)->run();
    }

    public function down(): void
    {
        // Tidak dicabut otomatis: hapus lewat halaman (masuk Data Terhapus) bila perlu.
    }
};

<?php

use Database\Seeders\KonteksRenstraPrenja2026Seeder;
use Illuminate\Database\Migrations\Migration;

/**
 * Konteks Risiko Perangkat Daerah dari Renstra PD 2025-2029 (KRS PD, Form II_a) dan
 * P-Renja PD 2026 (KRO PD, Form III_a) — lihat KonteksRenstraPrenja2026Seeder.
 *
 * Lewat migrasi karena deploy produksi hanya menjalankan `migrate`. Seeder-nya hanya
 * menambah dan aman diulang; di pemasangan yang belum punya akun PIC OPD tidak ada
 * baris yang ditambahkan.
 */
return new class extends Migration
{
    public function up(): void
    {
        (new KonteksRenstraPrenja2026Seeder)->run();
    }

    public function down(): void
    {
        // Data konteks tidak dicabut otomatis: bila perlu, hapus lewat halaman KRS/KRO PD
        // (masuk Data Terhapus) supaya tetap ada jejak dan bisa dipulihkan.
    }
};

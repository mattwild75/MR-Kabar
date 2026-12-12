<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Hapus sementara (soft delete) akun pengguna, Desember 2026.
 *
 * Sengaja bertanggal paling awal, tepat sesudah tabel users dibuat: beberapa
 * migrasi lama memakai model User (yang kini ber-SoftDeletes), dan pada
 * pemasangan baru kueri mereka membutuhkan kolom deleted_at. Di basis data
 * yang sudah berjalan, migrasi ini tetap dijalankan sebagai migrasi tertunda.
 * Data Settings yang lain ada di 2026_12_13_000001.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'deleted_at')) {
            Schema::table('users', fn (Blueprint $t) => $t->softDeletes());
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'deleted_at')) {
            Schema::table('users', fn (Blueprint $t) => $t->dropSoftDeletes());
        }
    }
};

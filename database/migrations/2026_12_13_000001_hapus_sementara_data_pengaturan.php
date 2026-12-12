<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Hapus sementara (soft delete) untuk data Settings dan akun pengguna.
 *
 * Sampai Desember 2026 Program Pembangunan Bupati, Jenis Risiko, Entitas
 * Penilai, Tahapan Arahan, dan Users terhapus permanen. Untuk Program Bupati
 * akibatnya paling berat: kunci asing cascade ikut menghapus permanen semua
 * kaitan risikonya. Kolom akun pengguna ada di 0001_01_01_000003. Aturan aplikasi "penghapusan itu soft delete" (CLAUDE.md
 * aturan #8) kini berlaku juga di sini; datanya masuk menu Data Terhapus.
 */
return new class extends Migration
{
    private const TABEL = ['risk_jenis', 'risk_entitas_penilai', 'program_pembangunan_bupati', 'arahan_tahapan'];

    public function up(): void
    {
        foreach (self::TABEL as $tabel) {
            if (Schema::hasTable($tabel) && ! Schema::hasColumn($tabel, 'deleted_at')) {
                Schema::table($tabel, fn (Blueprint $t) => $t->softDeletes());
            }
        }
    }

    public function down(): void
    {
        foreach (self::TABEL as $tabel) {
            if (Schema::hasTable($tabel) && Schema::hasColumn($tabel, 'deleted_at')) {
                Schema::table($tabel, fn (Blueprint $t) => $t->dropSoftDeletes());
            }
        }
    }
};

<?php

use App\Services\KroIroPdSyncService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tahun Penilaian KRO ikut disimpan di tabel gabungan KRO IRO PD.
 *
 * Diagram hierarki KRO_IRO_PD per tahun kini menampilkan SELURUH Kegiatan
 * KRO tahun itu, termasuk yang belum terikat risiko (permintaan pemilik
 * 11 Desember 2026). KRO disusun tahunan mengikuti Renja, jadi Kegiatan KRO
 * 2025 tidak boleh ikut tampil di diagram 2026 — dan untuk itu tabel gabungan
 * harus tahu tahun KRO tiap barisnya, bukan hanya tahun risikonya.
 *
 * Kolomnya diletakkan SEBELUM URAIAN_RISIKO: diagram membaca semua kolom
 * sesudah URAIAN_RISIKO sebagai atribut risiko.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tbl_kro_iro_pd') || Schema::hasColumn('tbl_kro_iro_pd', 'TAHUN_PENILAIAN_KRO')) {
            return;
        }

        Schema::table('tbl_kro_iro_pd', function (Blueprint $table) {
            $table->string('TAHUN_PENILAIAN_KRO', 10)->nullable()->after('OPD_PENANGGUNGJAWAB_KEGIATAN');
        });

        // Tabel gabungan dibangun ulang, bukan ditambal (aturan keras #6).
        app(KroIroPdSyncService::class)->syncNow();
    }

    public function down(): void
    {
        if (Schema::hasColumn('tbl_kro_iro_pd', 'TAHUN_PENILAIAN_KRO')) {
            Schema::table('tbl_kro_iro_pd', function (Blueprint $table) {
                $table->dropColumn('TAHUN_PENILAIAN_KRO');
            });
        }
    }
};

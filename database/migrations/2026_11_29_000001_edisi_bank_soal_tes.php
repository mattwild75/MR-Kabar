<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Edisi bank soal pre-test/post-test.
 *
 * Bank soal berganti dari 20 menjadi 25 butir per tes (29 November 2026),
 * dengan nomor yang bergeser. Supaya hasil pelatihan yang sudah berjalan
 * tetap dinilai dengan soalnya sendiri, setiap sesi yang dimulai terkunci
 * pada satu edisi bank soal (tes_sesi.edisi_soal). Mengimpor bank soal saat
 * edisi aktif sudah dipakai sesi membuat edisi baru; kunci yang dikoreksi
 * lewat Kelola tetap memperbaiki nilai setiap sesi yang memakai soal itu.
 *
 * Bank soal yang ada sekarang menjadi edisi 1, dan sesi yang sudah berjalan
 * atau selesai dikunci padanya.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tes_soal', function (Blueprint $table) {
            $table->unsignedSmallInteger('edisi')->default(1)->after('id');
        });
        Schema::table('tes_soal', function (Blueprint $table) {
            $table->unique(['edisi', 'jenis', 'nomor']);
            $table->dropUnique(['jenis', 'nomor']);
        });

        Schema::table('tes_sesi', function (Blueprint $table) {
            $table->unsignedSmallInteger('edisi_soal')->nullable()->after('status');
        });
        DB::table('tes_sesi')->whereIn('status', ['berjalan', 'selesai'])->update(['edisi_soal' => 1]);
    }

    public function down(): void
    {
        // Hanya edisi terakhir tiap jenis yang bisa kembali ke bentuk lama
        // (satu soal per jenis dan nomor).
        foreach (['pre', 'post'] as $jenis) {
            $akhir = DB::table('tes_soal')->where('jenis', $jenis)->max('edisi');
            if ($akhir !== null) {
                DB::table('tes_soal')->where('jenis', $jenis)->where('edisi', '<>', $akhir)->delete();
            }
        }

        Schema::table('tes_sesi', function (Blueprint $table) {
            $table->dropColumn('edisi_soal');
        });
        Schema::table('tes_soal', function (Blueprint $table) {
            $table->unique(['jenis', 'nomor']);
            $table->dropUnique(['edisi', 'jenis', 'nomor']);
        });
        Schema::table('tes_soal', function (Blueprint $table) {
            $table->dropColumn('edisi');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Daftar "Isu, Masalah & Kejadian" yang menjadi bahan identifikasi risiko di
 * I_a KRS Pemda, II_a KRS PD, dan III_a KRO PD: isu strategis dan permasalahan
 * dari RPJMD/Renstra/Renja, kejadian dari pemberitaan dan Lapor Kejadian yang
 * sudah diverifikasi, serta isian sendiri. Lihat IsuRisikoService.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('isu_risiko', function (Blueprint $table) {
            $table->id();
            $table->string('tingkat', 10)->index();          // pemda | pd | kro
            $table->foreignId('opd_id')->nullable()->constrained('opd')->nullOnDelete();
            $table->string('periode', 20)->nullable();        // pemda dan pd: periode Renstra/RPJMD
            $table->unsignedSmallInteger('tahun')->nullable(); // kro: tahun Renja
            $table->string('jenis', 20);                      // isu_strategis | permasalahan | kejadian | potensi
            $table->string('sumber', 20);                     // rpjmd | renstra | renja | media | lapor_kejadian | input_sendiri
            $table->text('uraian');
            $table->string('rujukan', 500)->nullable();       // sasaran, kegiatan, aspek, atau kategori
            $table->text('keterangan')->nullable();           // dokumen dan halaman, nama media
            $table->string('tautan', 1000)->nullable();
            $table->date('tanggal')->nullable();
            $table->boolean('sudah_jadi_risiko')->default(false);
            $table->foreignId('laporan_kejadian_id')->nullable()->unique()
                ->constrained('laporan_kejadian_risiko')->nullOnDelete();
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['tingkat', 'opd_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('isu_risiko');
    }
};

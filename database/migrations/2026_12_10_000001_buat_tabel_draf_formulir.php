<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Draf formulir yang disimpan di server (keputusan pemilik 10 Desember 2026,
 * setelah isian IRS Pemda milik PIC BPKD hilang ketika penyimpanannya galat):
 * apa pun yang terketik atau terklik di formulir IRS Pemda, IRS PD, dan IRO PD
 * ikut tersimpan sebagai draf, sehingga tidak perlu mengisi ulang. Satu baris
 * per pengguna per formulir (kunci, mis. "irs-pd-baru" atau "iro-pd-12").
 * Dihapus begitu isiannya tersimpan; draf yang tidak disentuh 30 hari
 * dibersihkan (lihat DrafFormulirService dan docs/RETENSI_DATA.md).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('draf_formulir', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kunci', 60);
            $table->longText('data');
            // Jam ketikan terakhir menurut perangkat pengisi. Dibandingkan
            // dengan jam draf di peramban (juga jam perangkat) untuk memilih
            // draf yang lebih baru tanpa terganggu selisih jam server.
            $table->timestamp('diketik_pada')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'kunci']);
            $table->index('updated_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('draf_formulir');
    }
};

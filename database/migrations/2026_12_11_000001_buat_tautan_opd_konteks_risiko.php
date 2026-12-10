<?php

use App\Services\RujukanOpdService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Temuan audit R-08: tautan ber-kunci asing dari kolom nama OPD di
 * tbl_krs_pemda, tbl_krs_pd, tbl_kro_pd ke tabel `opd`. Kolom nama aslinya
 * tidak disentuh — lihat RujukanOpdService.
 */
return new class extends Migration
{
    private const TABEL = [
        'krs_pemda_opd' => 'tbl_krs_pemda',
        'krs_pd_opd' => 'tbl_krs_pd',
        'kro_pd_opd' => 'tbl_kro_pd',
    ];

    public function up(): void
    {
        foreach (self::TABEL as $tautan => $sumber) {
            if (Schema::hasTable($tautan)) {
                continue;
            }
            Schema::create($tautan, function (Blueprint $table) use ($sumber) {
                $table->id();
                $table->foreignId('baris_id')->constrained($sumber)->cascadeOnDelete();
                $table->string('kolom', 64);
                $table->string('nama_tertulis');
                // Kosong = nama tidak ada di daftar OPD resmi (dilaporkan
                // rujukan:periksa). OPD yang masih dirujuk tidak bisa dihapus.
                $table->foreignId('opd_id')->nullable()->constrained('opd')->restrictOnDelete();
                $table->index(['opd_id', 'kolom']);
            });
        }

        app(RujukanOpdService::class)->bangunUlang();
    }

    public function down(): void
    {
        foreach (array_keys(self::TABEL) as $tautan) {
            Schema::dropIfExists($tautan);
        }
    }
};

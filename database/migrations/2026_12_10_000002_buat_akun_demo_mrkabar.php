<?php

use App\Services\AkunDemoService;
use Illuminate\Database\Migrations\Migration;

/**
 * Akun demo DEMO_MRKABAR (lihat AkunDemoService). Lewat migrasi supaya ikut
 * terpasang saat Deploy dari GitHub di produksi. Kata sandinya acak dan
 * diatur Admin lewat User Management; tidak ada kata sandi di repositori.
 */
return new class extends Migration
{
    public function up(): void
    {
        app(AkunDemoService::class)->pastikanAda();
    }

    public function down(): void
    {
        // Akun dibiarkan: hapus lewat User Management bila tidak dipakai lagi.
    }
};

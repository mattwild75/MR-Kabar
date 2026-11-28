<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Menu Form Cetak > Semua Form (/cetak/semua-form), paling atas di dalam
 * Form Cetak, di atas CEE.
 *
 * Lewat migrasi, bukan hanya MenuSeeder, karena deploy produksi menjalankan
 * `migrate` saja. Urutan anak Form Cetak yang sudah ada tidak diubah: menu
 * baru diberi urutan 0, sementara CEE berurutan 1.
 */
return new class extends Migration
{
    public function up(): void
    {
        $induk = DB::table('menus')->whereNull('parent_id')->where('title', 'Form Cetak')->value('id');
        if ($induk === null || DB::table('menus')->where('route', '/cetak/semua-form')->exists()) {
            return;
        }

        DB::table('menus')->insert([
            'title' => 'Semua Form',
            'icon' => 'FileStack',
            'route' => '/cetak/semua-form',
            'parent_id' => $induk,
            'order' => 0,
            'permission_name' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('menus')->where('route', '/cetak/semua-form')->delete();
    }
};

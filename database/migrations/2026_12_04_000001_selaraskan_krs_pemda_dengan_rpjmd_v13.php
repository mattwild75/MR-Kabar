<?php

use App\Services\PenyelarasRpjmdService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * 1a KRS Pemda diselaraskan dengan RPJMD Kabupaten Aceh Barat 2025-2029 versi
 * final (versi 13). Keputusan pemilik 4 Desember 2026: "RPJM V13 versi final
 * fixed, selaraskan seluruhnya", termasuk KRS PD dan KRO PD semua OPD yang
 * mengikuti penggolongan prioritas baru (aturan 28 November 2026).
 *
 * Isi target ada di database/seeders/data/krs_pemda_rpjmd.php (juga sumber
 * seeder 1a), peta teks sasaran lama ke V13 di rpjmd_v13_peta_sasaran.php, dan
 * rantai Renstra/P-Renja asal untuk menyambung kembali di konteks2026.json.
 * Logikanya di PenyelarasRpjmdService; alasan dan angkanya di
 * docs/RPJMD_V13_SELARAS.md.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Pemasangan baru: 1a masih kosong dan diisi seeder dari berkas data yang sama.
        if (! DB::table('tbl_krs_pemda')->whereNull('deleted_at')->exists()) {
            return;
        }

        $target = require database_path('seeders/data/krs_pemda_rpjmd.php');
        $peta = require database_path('seeders/data/rpjmd_v13_peta_sasaran.php');
        $berkasKonteks = database_path('seeders/data/konteks2026.json');
        $konteks = is_file($berkasKonteks)
            ? json_decode((string) file_get_contents($berkasKonteks), true, flags: JSON_THROW_ON_ERROR)
            : null;

        app(PenyelarasRpjmdService::class)->selaraskan(array_values($target), $peta, $konteks);
    }

    public function down(): void
    {
        // Sengaja tidak dibalik: keadaan sebelumnya ada di cadangan basis data
        // yang dibuat otomatis sebelum deploy, dan baris 1a lama di Data Terhapus.
    }
};

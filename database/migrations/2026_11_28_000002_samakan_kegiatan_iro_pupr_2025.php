<?php

use App\Models\IroPd;
use App\Services\KroIroPdSyncService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Sepuluh risiko IRO 2025 Dinas PUPR menulis nama Kegiatan lengkap menurut
 * nomenklatur, sedangkan KRO PD 2025 PUPR memakai nama ringkas bernomor sama
 * (mis. "1.1 Pengelolaan dan Pengembangan Sistem Penyediaan Air Minum (SPAM)
 * di Daerah Kabupaten/Kota" lawan "1.1 Penyediaan Sistem Penyediaan Air Minum
 * (SPAM)"). Karena teksnya beda, risiko itu tidak tampil di tabel gabungan
 * KRO-IRO PD. Nama Kegiatan di risiko disamakan dengan KRO-nya.
 *
 * Hanya baris yang pemiliknya PUPR, dinilai 2025, dan teks lamanya persis
 * yang diubah — dan hanya bila nama tujuannya memang ada di KRO PD 2025 PUPR.
 * Diubah lewat model agar tiap perubahan tercatat di log audit.
 */
return new class extends Migration
{
    private const OPD = 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG';

    private const PADANAN = [
        '1.1 Pengelolaan dan Pengembangan Sistem Penyediaan Air Minum (SPAM) di Daerah Kabupaten/Kota' => '1.1 Penyediaan Sistem Penyediaan Air Minum (SPAM)',
        '2.1 Pengembangan Sistem dan Pengelolaan Persampahan di Daerah Kabupaten/Kota' => '2.1 Pengelolaan Persampahan',
        '3.1 Pengelolaan dan Pengembangan Sistem Air Limbah Domestik dalam Daerah Kabupaten/Kota' => '3.1 Pengelolaan Air Limbah Domestik',
        '4.1 Pengelolaan dan Pengembangan Sistem Drainase yang Terhubung Langsung dengan Sungai dalam Daerah Kabupaten/Kota' => '4.1 Pengelolaan Sistem Drainase',
        '5.1 Penyelenggaraan Bangunan Gedung di Wilayah Daerah Kabupaten/Kota, Pemberian Izin Mendirikan Bangunan (IMB) dan Sertifikat Laik Fungsi Bangunan Gedung' => '5.1 Penyelenggaraan Bangunan Gedung / IMB / SLF',
        '6.1 Penyelenggaraan Penataan Bangunan dan Lingkungannya di Daerah Kabupaten/Kota' => '6.1 Penataan Bangunan dan Lingkungan',
        '7.1 Penetapan Rencana Tata Ruang Wilayah (RTRW) dan Rencana Rinci Tata Ruang (RRTR) Kabupaten/Kota' => '7.1 Penyelenggaraan RTRW / RRTR',
        '8.1 Penyelenggaraan Pelatihan Tenaga Terampil Konstruksi' => '8.1 Pelatihan Tenaga Terampil Konstruksi',
        '10.1 Pengelolaan SDA dan Bangunan Pengaman Pantai pada Wilayah Sungai (WS) dalam 1 (Satu) Daerah Kabupaten/Kota' => '10.1 Pengelolaan SDA / Bangunan Pengaman Pantai',
        '11.1 Tersedianya infrastruktur irigasi yang berfungsi dengan baik' => '11.1 Pengelolaan Jaringan Irigasi',
    ];

    public function up(): void
    {
        $opdId = DB::table('opd')->where('nama', self::OPD)->value('id');
        if ($opdId === null) {
            return;
        }

        $pemilik = DB::table('users')->where('opd_id', $opdId)->pluck('id');

        $kegiatanKro = DB::table('tbl_kro_pd')
            ->whereIn('user_id', $pemilik)
            ->where('TAHUN PENILAIAN', '2025')
            ->whereNull('deleted_at')
            ->pluck('KEGIATAN PD')
            ->map(fn ($k) => trim((string) $k))
            ->all();

        $diubah = 0;
        foreach (self::PADANAN as $lama => $baru) {
            if (! in_array($baru, $kegiatanKro, true)) {
                continue;
            }

            IroPd::whereIn('user_id', $pemilik)
                ->where('TAHUN DINILAI RISIKO', '2025')
                ->where('KEGIATAN PD', $lama)
                ->get()
                ->each(function (IroPd $risiko) use ($baru, &$diubah) {
                    $risiko->update(['KEGIATAN PD' => $baru]);
                    $diubah++;
                });
        }

        if ($diubah > 0) {
            app(KroIroPdSyncService::class)->syncNow();
        }
    }

    public function down(): void
    {
        // Sengaja tidak dibalik: nama lama tidak cocok dengan KRO mana pun.
        // Bila perlu, riwayat nilai lamanya ada di log audit.
    }
};

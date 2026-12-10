<?php

namespace App\Services;

use App\Models\Opd;
use App\Models\User;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/**
 * Akun demo DEMO_MRKABAR: tampilan dan menu persis akun PIC (peran `user`),
 * memakai data OPD Inspektorat, tetapi tidak dapat mengubah apa pun.
 *
 * Diminta pemilik 9-10 Desember 2026 untuk memperagakan aplikasi tanpa
 * ERPIKA. Pilihan yang diambil karena poin keputusannya belum dijawab:
 *
 * - OPD sungguhan (Inspektorat), bukan OPD fiktif: OPD fiktif menggeser
 *   jumlah OPD dan semua angka "dari 49 OPD" di dasbor dan cetakan.
 * - Baca-saja: semua penyimpanan ditolak ViewerReadOnly dengan pesan akun
 *   demo, jadi data Inspektorat tidak tercemar isian percobaan. Formulir
 *   tetap bisa diisi untuk latihan.
 * - Penandanya peran `demo` di samping `user`, sehingga menu dan pembatasan
 *   OPD sama dengan PIC. ERPIKA tertutup karena peran `user` tidak
 *   memilikinya.
 *
 * Kata sandi TIDAK ada di repositori (repositori publik). Saat pertama dibuat
 * diisi acak, lalu Admin mengaturnya lewat User Management.
 */
final class AkunDemoService
{
    public const USERNAME = 'DEMO_MRKABAR';

    public const PERAN = 'demo';

    public const NAMA_OPD = 'INSPEKTORAT';

    /**
     * Buat akun demo bila belum ada, atau rapikan peran dan OPD-nya bila sudah
     * ada. Kata sandi yang sudah diatur Admin tidak disentuh. Null bila OPD
     * Inspektorat tidak ditemukan (mis. basis data uji yang masih kosong).
     */
    public function pastikanAda(): ?User
    {
        $opd = Opd::query()->whereRaw('UPPER(TRIM(nama)) = ?', [self::NAMA_OPD])->first();
        if ($opd === null) {
            return null;
        }

        $akun = User::query()->firstOrNew(['username' => self::USERNAME]);
        if (! $akun->exists) {
            // Tidak dapat dipakai masuk sampai Admin mengatur kata sandinya.
            $akun->password = Str::random(48);
        }
        $akun->name = 'Akun Demo MR Kabar';
        $akun->email = 'demo@mrkabar.local';
        $akun->opd_id = $opd->id;
        $akun->save();

        $akun->syncRoles([Role::findOrCreate('user', 'web'), Role::findOrCreate(self::PERAN, 'web')]);

        return $akun;
    }
}

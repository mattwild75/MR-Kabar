<?php

namespace App\Support;

/**
 * Penjaga "halaman putih" di lingkungan pengembangan lokal.
 *
 * `npm run dev` menulis public/hot berisi alamat server dev Vite dan
 * menghapusnya lagi saat berhenti dengan wajar. Bila prosesnya dimatikan paksa
 * (terminal ditutup, VS Code dimuat ulang, laptop tidur), berkas itu
 * tertinggal. Direktif @vite lalu memuat skrip dari server yang sudah mati,
 * sehingga setiap halaman tampil putih kosong tanpa pesan galat (terjadi
 * 3 dan 4 Desember 2026 di mrkabar.test).
 *
 * Kelas ini memeriksa apakah server yang ditunjuk public/hot benar-benar
 * menjawab. Bila tidak, berkasnya dihapus supaya Laravel kembali memakai hasil
 * `npm run build` di public/build. Begitu `npm run dev` dijalankan lagi, Vite
 * menulis ulang berkas itu sendiri. Hanya dipanggil di lingkungan local
 * (lihat AppServiceProvider), sebab produksi tidak pernah memakai server dev.
 */
final class PembersihHotVite
{
    /**
     * Hapus berkas hot bila server dev yang ditunjuknya tidak menjawab.
     *
     * @return bool true bila berkas basi ditemukan dan dihapus
     */
    public static function bersihkanBilaBasi(string $berkasHot, float $batasDetik = 0.3): bool
    {
        if (! is_file($berkasHot)) {
            return false;
        }

        $alamat = trim((string) self::tanpaPeringatan(fn () => file_get_contents($berkasHot)));

        if (self::serverMenjawab($alamat, $batasDetik)) {
            return false;
        }

        return self::tanpaPeringatan(fn () => unlink($berkasHot));
    }

    /**
     * Server dev dianggap hidup bila port-nya menerima sambungan TCP.
     *
     * Alamat loopback dicoba lebih dulu karena server dev selalu berjalan di
     * laptop ini dan sambungan ke sana tidak perlu menerjemahkan nama; nama
     * host dari berkas (mis. mrkabar.test) dicoba terakhir. Isi berkas yang
     * bukan alamat lengkap dianggap basi: @vite juga tidak bisa memakainya.
     */
    private static function serverMenjawab(string $alamat, float $batasDetik): bool
    {
        $bagian = parse_url($alamat);

        if (! is_array($bagian) || ! isset($bagian['host']) || $bagian['host'] === '') {
            return false;
        }

        $port = $bagian['port'] ?? (($bagian['scheme'] ?? 'http') === 'https' ? 443 : 80);

        foreach (array_unique(['127.0.0.1', '[::1]', $bagian['host']]) as $host) {
            $soket = self::tanpaPeringatan(
                fn () => stream_socket_client("tcp://{$host}:{$port}", $kode, $pesan, $batasDetik)
            );

            if (is_resource($soket)) {
                fclose($soket);

                return true;
            }
        }

        return false;
    }

    /**
     * Jalankan kerja berkas/soket tanpa membiarkan peringatan PHP keluar.
     *
     * Sambungan yang ditolak memang hasil yang diharapkan, bukan galat.
     * Operator @ tidak cukup: penangan galat global (Laravel atau PHPUnit)
     * tetap dipanggil dan bisa melaporkannya, jadi dipasang penangan sementara
     * yang menelan peringatan lalu dilepas lagi.
     *
     * @template T
     *
     * @param  callable(): T  $kerja
     * @return T
     */
    private static function tanpaPeringatan(callable $kerja): mixed
    {
        set_error_handler(static fn (): bool => true);

        try {
            return $kerja();
        } finally {
            restore_error_handler();
        }
    }
}

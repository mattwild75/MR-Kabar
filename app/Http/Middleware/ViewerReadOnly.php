<?php

namespace App\Http\Middleware;

use App\Support\GalatKirimanFormulir;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Penjaga tunggal untuk peran `eksekutif`: boleh melihat SELURUH data, tidak
 * boleh mengubah apa pun. Akun demo (peran `demo`, lihat AkunDemoService)
 * ikut dijaga di sini: tampilannya PIC, tetapi tidak satu pun isiannya
 * tersimpan.
 *
 * Sengaja ditegakkan di SATU titik (seluruh metode yang mengubah state
 * ditolak), bukan dengan menyunting pengecekan peran di 40-an controller.
 * Alasannya: kalau aturannya tersebar, satu controller baru yang lupa
 * memeriksa langsung membocorkan hak tulis. Di sini, fitur apa pun yang
 * ditambahkan kemudian otomatis ikut terkunci tanpa perlu diingat.
 *
 * Yang tetap diizinkan hanya hal yang menyangkut sesi — tanpa ini pengguna
 * eksekutif tidak bisa keluar dari aplikasi atau menandai notifikasinya
 * terbaca.
 */
class ViewerReadOnly
{
    /** Metode HTTP yang mengubah state. */
    private const WRITE_METHODS = ['POST', 'PUT', 'PATCH', 'DELETE'];

    /**
     * Route yang tetap boleh diakses meski metodenya menulis. Dicocokkan
     * dengan NAMA route, bukan URL, supaya tidak ikut berubah kalau
     * prefix URL-nya diubah.
     */
    private const ALLOWED_ROUTES = [
        'logout',
        'session.extend',
        'notifications.read',
        'notifications.read-all',
        // Peserta pre-test/post-test: identitasnya bukan akun login, jadi
        // akun peninjau yang kebetulan masih login di ponselnya tidak boleh
        // menghalangi jawaban.
        'edukasi.tes.masuk',
        'edukasi.tes.biodata',
        'edukasi.tes.jawab',
        'edukasi.tes.denyut',
        'edukasi.tes.lupakan',
    ];

    /**
     * Pengaturan akun sendiri. Dulu ikut diizinkan dgn alasan "toh akunnya
     * sendiri" — alasan itu tidak berlaku di sini: peran eksekutif hanya
     * dipegang SATU akun (mrkabarvip) yang dipakai bergantian oleh banyak
     * pejabat. Satu orang yang mengganti kata sandinya mengunci semua yang
     * lain sekaligus, dan mengganti emailnya membuka jalan ambil alih lewat
     * "lupa kata sandi". Pengelolaannya dikembalikan ke Admin.
     */
    private const ACCOUNT_ROUTES = [
        'password.update',
        'profile.update',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! ($user->isViewerOnly() || $user->isDemo())) {
            return $next($request);
        }

        if (! in_array($request->method(), self::WRITE_METHODS, true)) {
            return $next($request);
        }

        $rute = $request->route()?->getName();

        if (in_array($rute, self::ALLOWED_ROUTES, true)) {
            return $next($request);
        }

        // Peran apip menumpang penjaga yang sama, tetapi hak tulisnya memang
        // ada — hanya terbatas pada modul PKPT. Dikecualikan di sini, di satu
        // titik yang sama, supaya tidak lahir penjaga kedua yang harus
        // diingat setiap kali ada rute baru.
        if ($user->isApip() && str_starts_with((string) $rute, 'pkpt.')) {
            return $next($request);
        }

        $akunSendiri = in_array($rute, self::ACCOUNT_ROUTES, true);
        $pesan = match (true) {
            $user->isDemo() => $akunSendiri
                ? 'Akun demo dipakai bersama, jadi profil dan kata sandinya hanya dapat diubah oleh Admin.'
                : 'Ini akun demo: isian tidak disimpan. Silakan mencoba formulir dan menu lain; data '.config('app.name').' tidak berubah.',
            $akunSendiri => $user->isApip()
                ? 'Profil dan kata sandi akun APIP hanya dapat diubah oleh Admin.'
                : 'Akun peninjau dipakai bersama, jadi profil dan kata sandinya hanya dapat diubah oleh Admin.',
            $user->isApip() => 'Akun APIP hanya dapat mengubah data pada menu PKPT Berbasis Risiko. '
                .'Data risiko milik Perangkat Daerah diubah oleh pemilik risikonya sendiri.',
            default => 'Akun peninjau hanya dapat melihat data. Perubahan data tidak diizinkan.',
        };

        if ($request->expectsJson()) {
            return response()->json(['message' => $pesan], 403);
        }

        $kembali = back()->with('error', $pesan);

        // Kiriman formulir Inertia dijawab sebagai galat formulir: onError
        // yang terpanggil, jadi dialog tetap terbuka dan isian tidak dianggap
        // tersimpan. Tanpa ini Inertia memproses redirect balik sebagai
        // keberhasilan dan formulir akun demo menampilkan "berhasil".
        return $request->header('X-Inertia') !== null
            ? $kembali->withErrors([GalatKirimanFormulir::KUNCI_UMUM => $pesan])
            : $kembali;
    }
}

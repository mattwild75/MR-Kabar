<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SettingApp extends Model
{
    protected $table = 'settingapp';

    /**
     * Kolom setelan ketiga video. Hanya kolom ini yang boleh dikirim ke halaman
     * publik /edukasi; kolom lain (mis. contact_email) tidak.
     */
    public const KOLOM_VIDEO = [
        'edu_video_enabled',
        'edu_video_path',
        'edu_video_subtitle_path',
        'edu_video_gain_narration',
        'edu_video_gain_music',
        'edu_video_gain_sfx',
        'edu_video_subtitle_enabled',
        'edu_video_subtitle_size',
        'tutorial_video_enabled',
        'tutorial_video_path',
        'tutorial_video_subtitle_path',
        'tutorial_video_gain_narration',
        'tutorial_video_gain_music',
        'tutorial_video_gain_sfx',
        'tutorial_video_subtitle_enabled',
        'tutorial_video_subtitle_size',
        'kecurangan_video_enabled',
        'kecurangan_video_path',
        'kecurangan_video_subtitle_path',
        'kecurangan_video_gain_narration',
        'kecurangan_video_gain_music',
        'kecurangan_video_gain_sfx',
        'kecurangan_video_subtitle_enabled',
        'kecurangan_video_subtitle_size',
    ];

    protected $fillable = [
        'nama_app',
        'deskripsi',
        'logo',
        'logo_bg',
        'favicon',
        'login_splash_enabled',
        'login_splash_video',
        'login_splash_muted',
        'login_splash_volume',
        'edu_video_enabled',
        'edu_video_path',
        'edu_video_subtitle_path',
        'edu_video_gain_narration',
        'edu_video_gain_music',
        'edu_video_gain_sfx',
        'edu_video_subtitle_enabled',
        'edu_video_subtitle_size',
        'tutorial_video_enabled',
        'tutorial_video_path',
        'tutorial_video_subtitle_path',
        'tutorial_video_gain_narration',
        'tutorial_video_gain_music',
        'tutorial_video_gain_sfx',
        'tutorial_video_subtitle_enabled',
        'tutorial_video_subtitle_size',
        'kecurangan_video_enabled',
        'kecurangan_video_path',
        'kecurangan_video_subtitle_path',
        'kecurangan_video_gain_narration',
        'kecurangan_video_gain_music',
        'kecurangan_video_gain_sfx',
        'kecurangan_video_subtitle_enabled',
        'kecurangan_video_subtitle_size',
        'warna',
        'seo',
        'contact_email',
        'contact_email_secondary',
        'footer_credit',
        'git_sync_enabled',
    ];

    protected $casts = [
        'seo' => 'array',
        'git_sync_enabled' => 'boolean',
        'login_splash_enabled' => 'boolean',
        'login_splash_muted' => 'boolean',
        'login_splash_volume' => 'integer',
        'edu_video_enabled' => 'boolean',
        'edu_video_gain_narration' => 'integer',
        'edu_video_gain_music' => 'integer',
        'edu_video_gain_sfx' => 'integer',
        'edu_video_subtitle_enabled' => 'boolean',
        'edu_video_subtitle_size' => 'integer',
        'tutorial_video_enabled' => 'boolean',
        'tutorial_video_gain_narration' => 'integer',
        'tutorial_video_gain_music' => 'integer',
        'tutorial_video_gain_sfx' => 'integer',
        'tutorial_video_subtitle_enabled' => 'boolean',
        'tutorial_video_subtitle_size' => 'integer',
        'kecurangan_video_enabled' => 'boolean',
        'kecurangan_video_gain_narration' => 'integer',
        'kecurangan_video_gain_music' => 'integer',
        'kecurangan_video_gain_sfx' => 'integer',
        'kecurangan_video_subtitle_enabled' => 'boolean',
        'kecurangan_video_subtitle_size' => 'integer',
    ];

    /**
     * Ingatan sebaris ini, agar baris setting tidak dikueri berulang kali
     * dalam satu permintaan.
     *
     * Karena properti STATIS, umurnya mengikuti umur proses PHP, bukan umur
     * permintaan. Pada PHP-FPM biasa keduanya kebetulan sama panjang, jadi
     * tidak pernah terasa. Dua tempat yang tidak sama panjang:
     *
     *   - Pengujian. Seluruh rangkaian berjalan dalam SATU proses, jadi
     *     setelan yang disimpan satu uji terbawa ke uji berikutnya. Temuan
     *     R-21 audit: satu uji gagal di rangkaian penuh tetapi lulus kalau
     *     dijalankan sendiri — gejala yang paling mudah disalahartikan
     *     sebagai uji yang "kadang-kadang rewel".
     *   - Octane, seandainya kelak dipakai. Prosesnya hidup terus, jadi
     *     setelan basi akan disajikan sampai prosesnya dimatikan.
     *
     * Pembatalannya karena itu dipasang pada peristiwa model (lihat
     * booted()), bukan diserahkan pada ingatan penulis kode untuk memanggil
     * clearCached() di tiap tempat yang menyimpan. Sebelumnya hanya dua
     * tempat yang memanggilnya; jalur ketiga yang lupa memanggil tidak akan
     * memberi gejala apa pun sampai ada yang mengaudit.
     */
    protected static ?SettingApp $cached = null;

    protected static bool $cachedResolved = false;

    protected static function booted(): void
    {
        static::saved(static fn () => static::clearCached());
        static::deleted(static fn () => static::clearCached());
    }

    public static function cached(): ?SettingApp
    {
        if (! static::$cachedResolved) {
            static::$cached = static::first();
            static::$cachedResolved = true;
        }

        return static::$cached;
    }

    public static function clearCached(): void
    {
        static::$cached = null;
        static::$cachedResolved = false;
    }

    /**
     * Nama Aplikasi di App Settings menggantikan APP_NAME dari .env bagi
     * semua yang membaca config('app.name') saat berjalan: templat surel dan
     * notifikasi, penerbit kode dua faktor, halaman galat, halaman status.
     * Dipanggil sekali saat aplikasi menyala (AppServiceProvider::boot).
     *
     * Nama cookie sesi, awalan tembolok, dan nama folder cadangan TIDAK ikut
     * berubah: ketiganya dibaca langsung dari .env ketika konfigurasi dimuat,
     * sebelum ini berjalan. Itu disengaja — mengganti nama aplikasi tidak
     * boleh mengeluarkan semua pengguna atau memutus cadangan lama.
     *
     * Basis data yang belum siap (pemasangan baru sebelum migrasi, CI sebelum
     * .env dibuat) tidak boleh menggagalkan artisan, jadi galatnya ditelan
     * dan APP_NAME tetap dipakai.
     */
    public static function terapkanNamaKeKonfigurasi(): void
    {
        try {
            $nama = trim((string) static::cached()?->nama_app);
        } catch (\Throwable) {
            static::clearCached();

            return;
        }

        if ($nama !== '') {
            config(['app.name' => $nama]);
        }
    }

    /** Nama aplikasi dari App Settings; APP_NAME di .env bila belum diisi. */
    public static function namaAplikasi(): string
    {
        $nama = trim((string) static::cached()?->nama_app);

        return $nama !== '' ? $nama : (string) config('app.name', 'MR Kabar');
    }

    /**
     * Identitas aplikasi yang boleh tampil di halaman mana pun, termasuk
     * halaman publik yang sengaja tidak menerima baris setelan lengkap
     * (lihat HandleInertiaRequests): nama, deskripsi, dan alamat logo saja.
     * Surel kontak dan kolom lain tidak ikut.
     *
     * @return array{nama: string, deskripsi: ?string, logo: ?string}
     */
    public static function identitas(): array
    {
        $setting = static::cached();
        $deskripsi = trim((string) $setting?->deskripsi);
        $logo = trim((string) $setting?->logo);

        return [
            'nama' => static::namaAplikasi(),
            'deskripsi' => $deskripsi !== '' ? $deskripsi : null,
            'logo' => $logo !== '' ? '/storage/'.ltrim($logo, '/') : null,
        ];
    }
}

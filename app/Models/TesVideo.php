<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Video film pendek pre-test atau post-test beserta titik berhentinya, satu
 * per soal.
 *
 * Dua sumber, unggahan didahulukan:
 * - unggahan lewat halaman Kelola: penyimpanan privat
 *   (storage/app/private/tes-video), diputar hanya untuk admin dan
 *   super-admin;
 * - film BAWAAN aplikasi (BAWAAN di bawah): public/video, ikut repositori
 *   lewat Git LFS. Atas keputusan pemilik (21 Nov 2026) film tes boleh
 *   publik karena tes ini bersifat edukasi, bukan penilaian bersertifikat.
 *   Film tidak memuat kunci jawaban; pembahasan hanya tampil langsung di
 *   layar tayang.
 */
class TesVideo extends Model
{
    protected $table = 'tes_video';

    protected $fillable = ['jenis', 'berkas', 'isyarat'];

    protected $casts = ['isyarat' => 'array'];

    /**
     * Film bawaan v2 (25 soal, animasi paper cut, 29 November 2026; sumber
     * naskah & render di video-tes/v2 yang tidak ikut repositori). Titik
     * berhenti = detik tengah frame kartu soal yang sudah diam, dari
     * video-tes/v2/<film>/isyarat.txt. Naikkan "versi" setiap kali berkasnya
     * diganti supaya peramban tidak memakai salinan lama.
     *
     * @var array<string, array{berkas: string, versi: string, isyarat: list<float>}>
     */
    public const BAWAAN = [
        'pre' => [
            'berkas' => 'video/tes-pre-sebelum-lepas-tali.mp4',
            'versi' => '2026-11-29-v2',
            'isyarat' => [100.98, 118.12, 139.18, 165.05, 191.25, 220.18, 236.32, 250.95, 272.22, 289.62, 319.82, 347.42, 364.12,
                383.38, 402.92, 433.45, 453.22, 472.38, 499.22, 518.18, 551.82, 576.68, 593.52, 618.48, 638.05],
        ],
        'post' => [
            'berkas' => 'video/tes-post-pulang-membawa-peta.mp4',
            'versi' => '2026-11-29-v2',
            'isyarat' => [77.08, 92.98, 105.68, 129.48, 148.62, 173.72, 192.18, 210.08, 230.12, 249.58, 273.62, 295.15, 309.92,
                329.95, 346.95, 378.18, 397.52, 411.32, 433.98, 456.05, 482.75, 503.95, 519.82, 542.05, 561.58],
        ],
    ];

    /**
     * Video yang dipakai layar tayang untuk satu jenis tes: unggahan bila ada,
     * kalau tidak film bawaan bila berkasnya benar-benar tersedia (bukan
     * penunjuk Git LFS yang belum diunduh).
     *
     * Bila $jumlahSoal diberikan, video yang jumlah titik berhentinya berbeda
     * dilewati (mis. film 25 soal untuk sesi lama yang memakai bank 20 soal):
     * layar tayang lalu memakai sumber berikutnya, atau kartu soal.
     *
     * @return array{url: string, isyarat: list<float>, sumber: string, diperbarui: string|null}|null
     */
    public static function untuk(string $jenis, ?int $jumlahSoal = null): ?array
    {
        $cocok = fn (array $titik) => $jumlahSoal === null || count($titik) === $jumlahSoal;

        $video = self::where('jenis', $jenis)->first();
        $titik = array_values(array_map('floatval', $video->isyarat ?? []));
        if ($video?->berkas && $cocok($titik)) {
            return [
                'url' => '/edukasi/kelola/video/'.$jenis.'/putar?v='.$video->updated_at?->timestamp,
                'isyarat' => $titik,
                'sumber' => 'unggahan',
                'diperbarui' => $video->updated_at?->toIso8601String(),
            ];
        }

        $bawaan = self::BAWAAN[$jenis] ?? null;
        if ($bawaan === null || ! $cocok($bawaan['isyarat'])) {
            return null;
        }
        $jalur = public_path($bawaan['berkas']);
        if (! is_file($jalur) || filesize($jalur) < 1_000_000) {
            return null;
        }

        return [
            'url' => '/'.$bawaan['berkas'].'?v='.$bawaan['versi'],
            'isyarat' => $bawaan['isyarat'],
            'sumber' => 'bawaan',
            'diperbarui' => null,
        ];
    }
}

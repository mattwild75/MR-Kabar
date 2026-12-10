<?php

namespace App\Services;

use Illuminate\Support\Facades\Process;

/**
 * Perintah git yang dijalankan halaman Backup: daftar tag, commit dan push,
 * deploy, mundur ke tag, dan menandai versi. Dipindah apa adanya dari
 * BackupController (temuan audit R-16, 11 Desember 2026).
 *
 * Kembalian null berarti berhasil; teks berarti gagal dan isinya keluaran
 * git yang dipakai controller untuk pesan galat. Urutan pengaman — kunci
 * cadangan, cadangan basis data lebih dulu, pemeriksaan GitHub — sengaja
 * tetap di controller supaya terbaca di satu tempat.
 */
class OperasiGitService
{
    /** Skrip deploy milik root di server produksi (docs/server/deploy-mrkabar.sh). */
    public const SKRIP_DEPLOY = '/usr/local/bin/deploy-mrkabar.sh';

    /**
     * Daftar tag git yang ada di repo lokal server ini (mis. v1.0.0,
     * v1.0.1) — dipakai dropdown "Checkout ke Versi Tag" di halaman
     * Backup. Diurutkan versi terbaru dulu (`--sort=-v:refname`, git native
     * semver-aware sort, bukan sort string biasa supaya v1.0.10 tidak
     * muncul sebelum v1.0.2). Tidak melempar error kalau git tidak
     * tersedia/bukan repo — cukup kembalikan array kosong supaya halaman
     * Backup tetap bisa dibuka.
     *
     * @return list<string>
     */
    public function daftarTag(): array
    {
        $result = Process::timeout(15)->run([
            'git', '-C', base_path(), 'tag', '-l', '--sort=-v:refname',
        ]);

        if (! $result->successful()) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode("\n", $result->output()))));
    }

    /** Skrip deploy root tersedia (server produksi, bukan laptop pengembang). */
    public function adaSkripDeploy(): bool
    {
        return PHP_OS_FAMILY !== 'Windows' && is_file(self::SKRIP_DEPLOY);
    }

    /**
     * Commit seluruh perubahan lalu push ke origin. "nothing to commit"
     * bukan kegagalan — lanjut ke push seperti biasa.
     */
    public function commitDanPush(string $message): ?string
    {
        $base = base_path();
        $steps = [
            ['git', '-C', $base, 'add', '-A'],
            ['git', '-C', $base, 'commit', '-m', $message, '--allow-empty-message'],
            ['git', '-C', $base, 'push', 'origin', 'HEAD'],
        ];

        foreach ($steps as $cmd) {
            $result = Process::timeout(120)->run($cmd);

            if (! $result->successful() && ! str_contains($result->errorOutput(), 'nothing to commit')) {
                return trim($result->errorOutput() ?: $result->output());
            }
        }

        return null;
    }

    /**
     * Jalankan deploy: skrip root bila ada, selain itu cukup git pull
     * (lokal adalah sumber kode, bukan tujuan deploy).
     *
     * @return array{sukses: bool, log: string}
     */
    public function jalankanDeploy(): array
    {
        if ($this->adaSkripDeploy()) {
            $result = Process::timeout(900)->run(['sudo', '-n', self::SKRIP_DEPLOY]);
        } else {
            $result = Process::timeout(120)->run(['git', '-C', base_path(), 'pull', '--tags', 'origin', 'HEAD']);
        }

        return [
            'sukses' => $result->successful(),
            'log' => trim($result->output()."\n".$result->errorOutput()),
        ];
    }

    /** `git reset --hard <tag>` — destruktif, lihat BackupController::checkoutTag(). */
    public function resetKeTag(string $tag): ?string
    {
        $result = Process::timeout(60)->run(['git', '-C', base_path(), 'reset', '--hard', $tag]);

        return $result->successful() ? null : trim($result->errorOutput() ?: $result->output());
    }

    /**
     * Pastikan tidak ada perubahan yang tertinggal di luar versi. "nothing to
     * commit" bukan kegagalan — working tree memang sudah bersih.
     */
    public function commitSemua(string $pesanCommit): ?string
    {
        $base = base_path();
        foreach ([['git', '-C', $base, 'add', '-A'], ['git', '-C', $base, 'commit', '-m', $pesanCommit]] as $cmd) {
            $hasil = Process::timeout(120)->run($cmd);
            if (! $hasil->successful() && ! str_contains($hasil->output().$hasil->errorOutput(), 'nothing to commit')) {
                return trim($hasil->errorOutput() ?: $hasil->output());
            }
        }

        return null;
    }

    /**
     * Tag beranotasi (bukan tag ringan) supaya pembuatnya, waktunya, dan
     * catatannya ikut tersimpan di dalam objek tag itu sendiri.
     */
    public function buatTag(string $tag, string $anotasi): ?string
    {
        $hasil = Process::timeout(60)->run(['git', '-C', base_path(), 'tag', '-a', $tag, '-m', $anotasi]);

        return $hasil->successful() ? null : trim($hasil->errorOutput() ?: $hasil->output());
    }

    public function hapusTag(string $tag): void
    {
        Process::timeout(60)->run(['git', '-C', base_path(), 'tag', '-d', $tag]);
    }

    public function pushDenganTag(): ?string
    {
        $hasil = Process::timeout(180)->run(['git', '-C', base_path(), 'push', '--follow-tags', 'origin', 'HEAD']);

        return $hasil->successful() ? null : trim($hasil->errorOutput() ?: $hasil->output());
    }
}

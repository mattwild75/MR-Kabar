<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

/**
 * Isi halaman Backup: daftar berkas cadangan (beserta versi yang isinya
 * sama), daftar versi dan snapshot-nya, detak penjadwal, dan hasil
 * pemeriksaan keutuhan mingguan. Dipindah apa adanya dari BackupController
 * (temuan audit R-16, 11 Desember 2026).
 */
class PanelCadanganService
{
    public function __construct(
        private readonly VersiSnapshotService $versi,
        private readonly CadanganService $cadangan,
        private readonly OperasiGitService $git,
    ) {}

    /**
     * Berkas cadangan .zip, terbaru dulu.
     *
     * @return Collection<int, array{name: string, size: int|bool, last_modified: int|bool, download_url: string, versi: mixed}>
     */
    public function daftarCadangan(): Collection
    {
        $realPath = $this->cadangan->folderCadangan();

        $files = File::exists($realPath) ? File::files($realPath) : [];

        // Sidik jari tiap snapshot versi, dipakai mengenali backup harian yang
        // isinya ternyata sama persis dengan snapshot sebuah versi (memang
        // demikian tepat setelah "Tandai Versi", karena keduanya berasal dari
        // satu dump yang sama). Tanpa penandaan ini operator melihat sederet
        // berkas bertanggal tanpa tahu mana yang bersejarah.
        $sidikVersi = collect($this->versi->manifes())
            ->filter(fn ($baris) => ! empty($baris['sidik_jari']))
            ->mapWithKeys(fn ($baris) => [$baris['sidik_jari'] => $baris['tag']]);

        $backups = collect($files)
            ->filter(fn ($file) => $file->getExtension() === 'zip')
            ->map(fn ($file) => [
                'name' => $file->getFilename(),
                'size' => $file->getSize(),
                'last_modified' => $file->getMTime(),
                'download_url' => route('backup.download', ['file' => $file->getFilename()]),
                'versi' => $sidikVersi->get(hash_file('sha256', $file->getPathname())),
            ])
            ->sortByDesc('last_modified')
            ->values();

        return $backups;
    }

    /**
     * Daftar versi yang punya snapshot database, digabung dengan tag git yang
     * ada di repo tetapi BELUM punya snapshot. Tag tanpa snapshot sengaja
     * tetap ditampilkan dan diberi tanda — itulah tag lama yang dibuat sebelum
     * fitur ini ada, dan operator perlu tahu bahwa rollback ke sana hanya akan
     * memundurkan kode tanpa data yang sepadan.
     */
    public function daftarVersi(): array
    {
        $manifes = collect($this->versi->manifes())->keyBy('tag');

        return collect($this->git->daftarTag())
            ->map(function (string $tag) use ($manifes) {
                $catatan = $manifes->get($tag);

                return [
                    'tag' => $tag,
                    'commit' => $catatan['commit'] ?? null,
                    'dibuat' => $catatan['dibuat'] ?? null,
                    'ukuran' => $catatan['ukuran'] ?? null,
                    'migrasi_terakhir' => $catatan['migrasi_terakhir'] ?? null,
                    'jumlah_migrasi' => $catatan['jumlah_migrasi'] ?? null,
                    'cacah_tabel' => $catatan['cacah_tabel'] ?? null,
                    'catatan' => $catatan['catatan'] ?? null,
                    'ada_snapshot' => $this->versi->snapshotAda($tag),
                    'unduh_url' => route('backup.versi.unduh', ['tag' => $tag]),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Keadaan penjadwal tugas berkala, dibaca dari detak yang ditulis tiap
     * menit di routes/console.php.
     *
     * Ditaruh di halaman Backup karena di sinilah pemeliharaan server
     * dilihat, dan halaman ini sudah khusus super-admin. Toleransinya satu
     * jam, jauh di atas selang satu menit — supaya server yang sesaat sibuk
     * atau baru saja di-restart tidak langsung dituduh mati penjadwalnya.
     */
    public function statusPenjadwal(): array
    {
        $detak = Cache::get('penjadwal_detak_terakhir');

        return [
            'terakhir' => $detak ? Carbon::createFromTimestamp($detak)->toDateTimeString() : null,
            'menitLalu' => $detak ? (int) Carbon::createFromTimestamp($detak)->diffInMinutes(now(), true) : null,
            'sehat' => $detak !== null && Carbon::createFromTimestamp($detak)->greaterThan(now()->subHour()),
        ];
    }

    /**
     * Hasil pemeriksaan keutuhan data mingguan (lihat routes/console.php).
     *
     * Tiga pemeriksaan — rujukan OPD, hierarki, dan volume halaman — masing
     * masing menjawab satu temuan audit yang gejalanya TIDAK terlihat oleh
     * pengguna. Karena itu hasilnya harus punya tempat untuk ditampilkan;
     * pemeriksaan yang jalan tiap Senin tetapi tak pernah dibaca sama tidak
     * berguna dengan pemeriksaan yang tak pernah jalan.
     *
     * Kembali array kosong kalau belum pernah ada tik mingguan yang lewat —
     * halaman Backup menampilkannya sebagai "belum pernah diperiksa", bukan
     * sebagai sehat.
     *
     * @return array<int, array{judul: string, sehat: bool, terakhir: string, hariLalu: int}>
     */
    public function statusPemeriksaan(): array
    {
        return collect(Cache::get('pemeriksaan_keutuhan', []))
            ->map(fn (array $h) => [
                'judul' => $h['judul'],
                'sehat' => $h['sehat'],
                'terakhir' => Carbon::createFromTimestamp($h['waktu'])->toDateTimeString(),
                'hariLalu' => (int) Carbon::createFromTimestamp($h['waktu'])->diffInDays(now(), true),
            ])
            ->sortBy('judul')
            ->values()
            ->all();
    }
}

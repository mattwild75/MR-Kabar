<?php

namespace App\Http\Controllers;

use App\Models\SettingApp;
use App\Services\CadanganService;
use App\Services\KesehatanServerService;
use App\Services\OperasiGitService;
use App\Services\PanelCadanganService;
use App\Services\PemeriksaanGitService;
use App\Services\PeringatanServerService;
use App\Services\VersiSnapshotService;
use App\Support\CatatanDeployTerakhir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;

class BackupController extends Controller
{
    public function __construct(
        private readonly VersiSnapshotService $versi,
        private readonly CadanganService $cadangan,
        private readonly CadanganDriveController $drive,
        private readonly OperasiGitService $git,
        private readonly PanelCadanganService $panel,
    ) {}

    /**
     * Lapis kedua di luar permission_name menu — backup database (dump
     * PENUH seluruh tabel termasuk hash password semua user) dan push kode
     * ke GitHub dianggap aksi paling sensitif di aplikasi ini, jadi dikunci
     * ke role super-admin secara eksplisit di kode, tidak hanya bergantung
     * pada assignment permission "backup-view" yang bisa diubah kapan saja
     * lewat UI Permission Management (admin biasa TIDAK dapat mengubah
     * permission dirinya sendiri untuk lolos cek ini). Sama pola dengan
     * AuditLogController.
     */
    private function ensureSuperAdmin(): void
    {
        if (! auth()->user()?->hasRole('super-admin')) {
            abort(403, 'Backup database & push GitHub hanya dapat diakses oleh Super Admin.');
        }
    }

    /**
     * Git Push/Pull menjalankan perintah git SUNGGUHAN di server ini, memakai
     * kredensial git/SSH yang TERPASANG DI SERVER ITU SENDIRI (bukan milik
     * aplikasi) — jadi siapa pun instansi yang meng-clone/fork aplikasi ini
     * dan menjalankannya di server mereka sendiri otomatis punya remote
     * `origin` yang (sesaat setelah clone) masih menunjuk ke repository asal
     * developer template. Tanpa pengaman ini, super-admin DI LINGKUNGAN
     * MEREKA bisa memicu git push/pull yang — kalau server mereka kebetulan
     * masih menyimpan kredensial git developer asal (skenario deploy yang
     * ceroboh) — bisa menyentuh repository developer asal, bukan repo
     * mereka sendiri.
     *
     * Perbaikannya BUKAN memblokir berdasarkan URL remote (repo pemilik asli
     * & repo instansi lain sama-sama bisa punya origin URL apa saja,
     * termasuk sama persis tepat setelah clone) — tapi mewajibkan toggle
     * aktivasi tersendiri (kolom `git_sync_enabled` di settingapp, DEFAULT
     * FALSE) yang HANYA bisa dinyalakan oleh Super Admin lewat halaman
     * Backup itu sendiri (lihat toggleGitSync()). Setiap instalasi baru —
     * termasuk hasil clone/fork oleh siapa pun — SELALU mulai dengan toggle
     * ini mati, sehingga fitur Git Push/Pull nonaktif sampai Super Admin di
     * server itu SENDIRI yang menyalakannya secara sadar. Dipilih simpan di
     * database (bukan file .env) supaya bisa diaktifkan dari UI tanpa
     * aplikasi perlu izin tulis ke file .env server (yang perizinannya
     * berbeda-beda antar hosting dan berisiko merusak .env kalau ditulis
     * otomatis dari kode).
     */
    private function ensureGitSyncEnabled(): void
    {
        if (! SettingApp::cached()?->git_sync_enabled) {
            abort(403, 'Fitur Git Push/Pull belum diaktifkan di server ini. Nyalakan toggle "Aktifkan Git Push/Pull" di halaman Backup ini untuk mengaktifkannya di lingkungan Anda sendiri.');
        }
    }

    /**
     * Nyalakan/matikan toggle Git Sync — hanya efek pada baris `settingapp`
     * server INI, tidak menyentuh file .env maupun kredensial git apa pun.
     */
    public function toggleGitSync(Request $request)
    {
        $this->ensureSuperAdmin();

        $data = $request->validate(['enabled' => ['required', 'boolean']]);

        $setting = SettingApp::firstOrNew();
        $setting->git_sync_enabled = $data['enabled'];
        $setting->save();
        SettingApp::clearCached();

        return redirect()->back()->with(
            'success',
            $data['enabled']
                ? 'Fitur Git Push/Pull diaktifkan untuk server ini.'
                : 'Fitur Git Push/Pull dinonaktifkan untuk server ini.'
        );
    }

    public function index()
    {
        $this->ensureSuperAdmin();

        return Inertia::render('backup/Index', [
            'backups' => $this->panel->daftarCadangan(),
            'canPushGit' => true,
            'gitSyncEnabled' => (bool) SettingApp::cached()?->git_sync_enabled,
            'gitTags' => $this->git->daftarTag(),
            'penjadwal' => $this->panel->statusPenjadwal(),
            'kesehatan' => Cache::get('kesehatan_server_terakhir'),
            'pemeriksaan' => $this->panel->statusPemeriksaan(),
            'versi' => $this->panel->daftarVersi(),
            'commitSekarang' => $this->versi->commitSekarang(),
            'drive' => $this->drive->ringkasan(),
            'deployTerakhir' => CatatanDeployTerakhir::baca(),
            'adaSkripDeploy' => $this->git->adaSkripDeploy(),
            'arsipTerkunci' => $this->cadangan->arsipTerkunci(),
        ]);
    }

    /**
     * Satu tombol, dua langkah: (1) backup database — TETAP LOKAL saja,
     * TIDAK PERNAH ikut ke GitHub (storage/app/private/.gitignore = "*"
     * mengabaikan seluruh isi folder itu, termasuk file .sql/.zip backup);
     * (2) push kode terbaru ke remote git (BUKAN deploy — arahnya searah
     * dari server/lokal INI ke GitHub, tidak menyentuh server produksi
     * manapun). Hanya admin/super-admin — mengirim seluruh riwayat kode ke
     * internet adalah aksi sensitif.
     */
    public function gitPush(Request $request, PemeriksaanGitService $periksa)
    {
        $this->ensureSuperAdmin();
        $this->ensureGitSyncEnabled();

        return $this->cadangan->denganKunci(function () use ($request, $periksa) {
            // Pengaman: jangan mendorong bila GitHub sudah lebih maju atau
            // riwayatnya bercabang — push akan ditolak git, atau lebih buruk,
            // menimpa pekerjaan yang masuk dari tempat lain.
            $halangan = $periksa->halanganPush($periksa->periksa());
            if ($halangan !== []) {
                return redirect()->back()->with('error', 'Push ditolak: '.$halangan[0]);
            }

            // Langkah 1: backup database dulu — kalau ini gagal, batalkan push
            // supaya tidak ada snapshot kode tanpa cadangan data yg sepadan.
            try {
                $this->cadangan->buatCadanganDb();
            } catch (\Throwable $e) {
                return redirect()->back()->with('error', 'Backup database gagal, push dibatalkan: '.$e->getMessage());
            }

            // Langkah 2: commit + push kode.
            $message = trim((string) $request->input('message')) ?: 'Backup kode via aplikasi — '.now()->toDateTimeString();

            $galat = $this->git->commitDanPush($message);
            if ($galat !== null) {
                return redirect()->back()->with('error', 'Backup database berhasil, tapi git push gagal: '.$galat);
            }

            return redirect()->back()->with('success', 'Backup database (lokal) & push kode ke GitHub berhasil.');
        });
    }

    public function run()
    {
        $this->ensureSuperAdmin();

        return $this->cadangan->denganKunci(function () {
            $this->cadangan->buatCadanganDb();

            return redirect()->back()->with('success', 'Backup berhasil dibuat.');
        });
    }

    public function download($file)
    {
        $this->ensureSuperAdmin();

        $file = basename($file);
        if (! str_ends_with($file, '.zip')) {
            abort(404, 'File tidak ditemukan.');
        }

        $path = $this->cadangan->folderCadangan().'/'.$file;

        if (! file_exists($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return response()->download($path);
    }

    public function delete($file)
    {
        $this->ensureSuperAdmin();

        $file = basename($file);
        if (! str_ends_with($file, '.zip')) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }

        $path = $this->cadangan->folderCadangan().'/'.$file;

        if (! file_exists($path)) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }

        unlink($path);

        return redirect()->back()->with('success', 'Backup berhasil dihapus.');
    }

    /**
     * Deploy dari GitHub — satu tombol untuk seluruh langkah yang membuat
     * kode baru benar-benar hidup: pull, migrasi, build tampilan, optimize,
     * reload PHP-FPM. Didahului backup database (kode yang masuk bisa
     * membawa migrasi yang mengubah skema).
     *
     * Di server produksi langkah-langkah itu ada di skrip milik root
     * (/usr/local/bin/deploy-mrkabar.sh, salinannya di docs/server/) yang
     * boleh dijalankan www-data lewat satu baris sudoers tanpa argumen —
     * karena repo di server milik root dan reload PHP-FPM butuh root. Di
     * lingkungan tanpa skrip itu (laptop pengembang) yang dijalankan hanya
     * `git pull`, sebab lokal adalah sumber kode, bukan tujuan deploy.
     *
     * Bukan deploy ke server lain: yang berubah adalah server tempat tombol
     * ini diklik. Log langkah terakhir disimpan di cache dan tampil di
     * halaman Backup.
     */
    /**
     * Pemeriksaan keadaan repo sebelum Deploy/Pull/Push — dipanggil kartu
     * Deploy saat halaman dibuka supaya tombolnya mati lebih dulu bila ada
     * halangan. Pengaman sebenarnya ada di gitPull()/gitPush() yang
     * mengulang pemeriksaan ini di server sebelum menyentuh apa pun.
     */
    /** Jalankan pemeriksaan kesehatan server sekarang (kartu Kesehatan Server). */
    public function periksaKesehatan(KesehatanServerService $kesehatan)
    {
        $this->ensureSuperAdmin();
        Cache::forever('kesehatan_server_terakhir', $kesehatan->potret());

        return redirect()->back()->with('success', 'Kesehatan server diperiksa.');
    }

    public function gitPeriksa(PemeriksaanGitService $periksa)
    {
        $this->ensureSuperAdmin();
        $this->ensureGitSyncEnabled();

        return response()->json($periksa->periksa());
    }

    public function gitPull(Request $request, PemeriksaanGitService $periksa)
    {
        $this->ensureSuperAdmin();
        $this->ensureGitSyncEnabled();

        return $this->cadangan->denganKunci(function () use ($periksa) {
            // Pengaman: kode di server ini harus persis sama dengan commit
            // GitHub yang menjadi dasarnya. Perbedaan apa pun menghentikan
            // deploy sebelum backup dan sebelum git pull — tidak ada paksa.
            $hasil = $periksa->periksa();
            if ($hasil['halangan'] !== []) {
                Cache::forever('deploy_terakhir', [
                    'waktu' => now()->toDateTimeString(),
                    'sukses' => false,
                    'log' => 'DEPLOY DITOLAK - kode server ini berbeda dari GitHub:'.PHP_EOL.'- '.implode(PHP_EOL.'- ', $hasil['halangan'])
                        .($hasil['berubah'] !== [] ? PHP_EOL.PHP_EOL.'Berkas yang berbeda:'.PHP_EOL.implode(PHP_EOL, $hasil['berubah']) : ''),
                    'oleh' => auth()->user()?->name,
                ]);

                app(PeringatanServerService::class)->kirim('deploy-ditolak', 'Deploy ditolak: kode server berbeda dari GitHub', $hasil['halangan'][0], $hasil['halangan'], '/backup', 1);

                return redirect()->back()->with('error', 'Deploy ditolak: '.$hasil['halangan'][0].' Rapikan repo di server lewat terminal sampai pemeriksaan bersih.');
            }

            try {
                $this->cadangan->buatCadanganDb();
            } catch (\Throwable $e) {
                return redirect()->back()->with('error', 'Backup database gagal, deploy dibatalkan: '.$e->getMessage());
            }

            ['sukses' => $sukses, 'log' => $log] = $this->git->jalankanDeploy();
            Cache::forever('deploy_terakhir', [
                'waktu' => now()->toDateTimeString(),
                'sukses' => $sukses,
                'log' => mb_substr($log, -4000),
                'oleh' => auth()->user()?->name,
            ]);

            if (! $sukses) {
                return redirect()->back()->with('error', 'Deploy gagal — lihat log di kartu Deploy. Backup sebelum deploy tersimpan di daftar backup.');
            }

            return redirect()->back()->with('success', 'Deploy selesai: '.(collect(explode('
', $log))->last() ?: 'kode ditarik').'. Backup sebelum deploy tersimpan di daftar backup.');
        });
    }

    /**
     * Checkout kode ke tag versi tertentu (mis. "v1.0.0") — jalur rollback
     * resmi utk fitur yg gagal/tidak sesuai setelah dirilis (lihat
     * dokumentasi versioning di README/plan: setiap fitur besar ditandai
     * tag v-x.y.z sebelum & sesudah dikerjakan). BUKAN git pull biasa:
     * `git pull origin HEAD` di gitPull() cuma menyamakan ke HEAD branch
     * aktif, tidak bisa "mundur" ke versi lama begitu ada commit baru di
     * atasnya — checkout ke tag inilah satu-satunya cara mundur dari UI.
     *
     * Destruktif: pakai `git reset --hard <tag>` (BUKAN `git checkout
     * <tag>` yang meninggalkan repo dalam kondisi "detached HEAD" yang
     * membingungkan operator awam) — SEMUA perubahan lokal yg belum
     * di-commit di server ini AKAN HILANG, dan riwayat branch di server
     * ini akan mundur/berbeda dari remote sampai di-push ulang. Karena itu:
     * (1) wajib ketik ulang nama tag persis (frontend, dobel dgn backend),
     * (2) backup database PENUH dulu sebelum checkout — kode versi lama
     * kadang butuh skema kolom yg beda dari migrasi yg sudah jalan
     * sekarang, jadi checkout kode SENDIRIAN tanpa cadangan data berisiko
     * bikin aplikasi crash total kalau skema tidak cocok.
     */
    public function checkoutTag(Request $request)
    {
        $this->ensureSuperAdmin();
        $this->ensureGitSyncEnabled();

        $data = $request->validate([
            'tag' => ['required', 'string', 'max:100'],
            'pulihkan_database' => ['nullable', 'boolean'],
        ]);

        $availableTags = $this->git->daftarTag();
        if (! in_array($data['tag'], $availableTags, true)) {
            return redirect()->back()->with('error', 'Tag "'.$data['tag'].'" tidak ditemukan di repository ini.');
        }

        return $this->cadangan->denganKunci(function () use ($data) {
            try {
                $this->cadangan->buatCadanganDb();
            } catch (\Throwable $e) {
                return redirect()->back()->with('error', 'Backup database gagal, checkout tag dibatalkan: '.$e->getMessage());
            }

            $galat = $this->git->resetKeTag($data['tag']);
            if ($galat !== null) {
                return redirect()->back()->with('error', 'Checkout ke tag "'.$data['tag'].'" gagal: '.$galat);
            }

            // Kode sudah mundur. Kalau operator memilih memulihkan datanya
            // sekalian DAN versi itu memang punya snapshot, lakukan sekarang
            // juga di dalam kunci yang sama — jeda antara "kode sudah versi
            // lama" dan "database masih versi baru" adalah keadaan yang bisa
            // membuat aplikasi crash, jadi jangan dibiarkan menganga menunggu
            // klik berikutnya.
            $pesan = 'Kode server berhasil dikembalikan ke versi '.$data['tag'].'. Backup database sebelum checkout tersimpan di daftar backup.';

            if (! empty($data['pulihkan_database'])) {
                if (! $this->versi->snapshotAda($data['tag'])) {
                    return redirect()->back()->with(
                        'warning',
                        $pesan.' Database TIDAK dipulihkan karena versi ini belum punya snapshot — '
                        .'tag tersebut dibuat sebelum fitur snapshot versi ada. Jalankan migrasi/rebuild secara manual bila skema tidak cocok.'
                    );
                }

                if (! $this->versi->snapshotUtuh($data['tag'])) {
                    return redirect()->back()->with(
                        'error',
                        $pesan.' Database TIDAK dipulihkan karena berkas snapshot versi ini rusak '
                        .'(sidik jarinya tidak lagi sama dengan saat direkam). Database sekarang sengaja dibiarkan apa adanya.'
                    );
                }

                try {
                    $sqlPath = $this->cadangan->keluarkanSqlDariZip($this->versi->berkasSnapshot($data['tag']));
                } catch (\RuntimeException $e) {
                    return redirect()->back()->with('error', $pesan.' Database TIDAK dipulihkan: '.$e->getMessage());
                }

                return $this->timpaDatabase($sqlPath, 'snapshot versi '.$data['tag']);
            }

            $selisih = $this->versi->selisihMigrasi($data['tag']);
            if ($selisih !== null && ! $selisih['sepadan']) {
                $pesan .= ' PERHATIAN: database saat ini punya '.$selisih['sekarang'].' migrasi, sedangkan versi '
                    .$data['tag'].' tercatat '.$selisih['tag'].' migrasi — skemanya tidak sepadan dengan kode ini. '
                    .'Pulihkan database dari snapshot versi tersebut, atau sesuaikan skema secara manual.';
            } else {
                $pesan .= ' Jalankan migrasi/rebuild jika perlu menyesuaikan skema database dengan versi kode ini.';
            }

            return redirect()->back()->with('success', $pesan);
        });
    }

    /**
     * Tandai keadaan sekarang sebagai satu versi: commit perubahan, buat tag
     * git, lalu rekam snapshot database yang sepadan dengannya.
     *
     * Inilah satu-satunya jalan resmi membuat tag di aplikasi ini, dan
     * sengaja dibuat sebagai satu tombol — bukan tiga langkah terpisah —
     * karena tag yang dibuat manual lewat terminal tidak akan punya snapshot,
     * dan tag tanpa snapshot tidak bisa dirollback dengan aman.
     *
     * Urutannya dipilih supaya kegagalan di tengah tidak meninggalkan sisa:
     * commit dulu (masih bisa diperbaiki), lalu tag, lalu snapshot. Kalau
     * snapshot gagal, tag yang baru dibuat DIHAPUS lagi — lebih baik tidak ada
     * versi sama sekali daripada ada versi yang mengaku punya cadangan padahal
     * tidak.
     */
    public function tandaiVersi(Request $request)
    {
        $this->ensureSuperAdmin();

        $data = $request->validate([
            'tag' => ['required', 'string', 'max:100', 'regex:'.VersiSnapshotService::POLA_TAG],
            'catatan' => ['nullable', 'string', 'max:500'],
            'push' => ['nullable', 'boolean'],
        ], [
            'tag.regex' => 'Nama versi harus berbentuk v<angka>.<angka>.<angka>, misalnya v1.0.4.',
        ]);

        if (in_array($data['tag'], $this->git->daftarTag(), true)) {
            return redirect()->back()->with(
                'error',
                'Versi '.$data['tag'].' sudah ada. Memindahkan tag yang sudah dipublikasikan akan membuat '
                .'salinan orang lain berisi kode berbeda dengan nama versi yang sama — pakai nomor versi berikutnya.'
            );
        }

        $wajibPush = (bool) ($data['push'] ?? false);
        if ($wajibPush) {
            $this->ensureGitSyncEnabled();
        }

        return $this->cadangan->denganKunci(function () use ($data, $wajibPush) {
            $pesanCommit = 'Tandai versi '.$data['tag'].($data['catatan'] ? ' — '.$data['catatan'] : '');

            // Langkah 1: pastikan tidak ada perubahan yang tertinggal di luar
            // versi ini. "nothing to commit" bukan kegagalan — artinya working
            // tree memang sudah bersih dan tag akan menunjuk HEAD apa adanya.
            $galat = $this->git->commitSemua($pesanCommit);
            if ($galat !== null) {
                return redirect()->back()->with('error', 'Gagal menyimpan perubahan sebelum menandai versi: '.$galat);
            }

            // Langkah 2: buat tag beranotasi (bukan tag ringan) supaya
            // pembuatnya, waktunya, dan catatannya ikut tersimpan di dalam
            // objek tag itu sendiri, bukan cuma di manifes aplikasi.
            $anotasi = $data['catatan'] ?: 'Versi '.$data['tag'];
            $galat = $this->git->buatTag($data['tag'], $anotasi);
            if ($galat !== null) {
                return redirect()->back()->with('error', 'Gagal membuat tag '.$data['tag'].': '.$galat);
            }

            // Langkah 3: snapshot database. Gagal di sini berarti tag dibatalkan.
            try {
                $catatan = $this->versi->rekam($data['tag'], $this->cadangan->folderCadangan(), $data['catatan'] ?? null);
                $this->cadangan->simpanHanyaTerbaru();
            } catch (\Throwable $e) {
                $this->git->hapusTag($data['tag']);

                return redirect()->back()->with(
                    'error',
                    'Snapshot database gagal, tag '.$data['tag'].' dibatalkan supaya tidak ada versi tanpa cadangan data: '.$e->getMessage()
                );
            }

            $pesan = 'Versi '.$data['tag'].' ditandai, berikut snapshot database '
                .round($catatan['ukuran'] / 1024).' KB pada '.$catatan['jumlah_migrasi'].' migrasi.';

            if ($wajibPush) {
                $galat = $this->git->pushDenganTag();
                if ($galat !== null) {
                    return redirect()->back()->with(
                        'warning',
                        $pesan.' Tetapi push ke GitHub gagal: '.$galat
                        .' — versi tetap tersimpan di lokal dan bisa di-push ulang.'
                    );
                }
                $pesan .= ' Kode dan tag sudah di-push ke GitHub (snapshot database TIDAK ikut, tetap di lokal).';
            }

            return redirect()->back()->with('success', $pesan);
        });
    }

    /**
     * Unduh snapshot database milik satu versi, supaya bisa dipulihkan sendiri
     * lewat menu Import — jalur manual yang diminta tetap ada di samping
     * pemulihan otomatis saat checkout tag.
     */
    public function unduhVersi(string $tag)
    {
        $this->ensureSuperAdmin();

        if (! $this->versi->tagSah($tag) || ! $this->versi->snapshotAda($tag)) {
            abort(404, 'Snapshot untuk versi ini tidak ditemukan.');
        }

        return response()->download($this->versi->berkasSnapshot($tag), $tag.'.zip');
    }

    /**
     * Pulihkan database ke snapshot milik satu versi TANPA menyentuh kode.
     * Dipakai ketika kode sudah terlanjur mundur lewat jalur lain, atau ketika
     * operator hanya ingin mengembalikan data ke titik itu.
     */
    public function pulihkanVersi(Request $request, string $tag)
    {
        $this->ensureSuperAdmin();

        if (! $this->versi->tagSah($tag) || ! $this->versi->snapshotAda($tag)) {
            return redirect()->back()->with('error', 'Snapshot untuk versi '.$tag.' tidak ditemukan.');
        }

        // Ketik ulang nama versi — pengaman yang sama dengan checkout tag,
        // karena akibatnya sama-sama menimpa dan tidak bisa dibatalkan.
        $data = $request->validate(['konfirmasi' => ['required', 'string']]);
        if ($data['konfirmasi'] !== $tag) {
            return redirect()->back()->with('error', 'Konfirmasi tidak cocok — ketik nama versi persis seperti tertulis.');
        }

        if (! $this->versi->snapshotUtuh($tag)) {
            return redirect()->back()->with(
                'error',
                'Berkas snapshot versi '.$tag.' rusak (sidik jarinya tidak lagi sama dengan saat direkam). '
                .'Database sengaja dibiarkan apa adanya.'
            );
        }

        try {
            $sqlPath = $this->cadangan->keluarkanSqlDariZip($this->versi->berkasSnapshot($tag));
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        try {
            return $this->cadangan->denganKunci(fn () => $this->timpaDatabase($sqlPath, 'snapshot versi '.$tag));
        } finally {
            // Bila kunci sedang dipegang operasi lain, timpaDatabase() tidak
            // pernah terpanggil — berkas sementaranya tetap harus dibuang.
            File::delete($sqlPath);
        }
    }

    /**
     * Impor (restore) database dari file backup .zip yang diupload —
     * TIMPA TOTAL: seluruh tabel database saat ini di-drop lalu diganti
     * isi dump SQL dari dalam zip. Ini aksi paling destruktif di halaman
     * ini, jadi: (1) hanya menerima zip hasil "Create Backup"/"Backup &
     * Push" aplikasi ini sendiri (harus berisi tepat satu file .sql di
     * root zip — format yang dihasilkan Spatie Backup --only-db), (2)
     * SELALU backup database saat ini dulu sebelum menimpa apa pun, jadi
     * kalau operator salah upload file, masih ada snapshot "sebelum
     * import" utk dipulihkan lewat Download di daftar backup.
     */
    public function importDatabase(Request $request)
    {
        $this->ensureSuperAdmin();

        $request->validate([
            'backup_file' => ['required', 'file', 'mimes:zip', 'max:512000'], // 500MB
        ]);

        $uploaded = $request->file('backup_file');

        try {
            $sqlPath = $this->cadangan->keluarkanSqlDariZip($uploaded->getRealPath());
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        try {
            return $this->cadangan->denganKunci(function () use ($uploaded, $sqlPath) {
                return $this->timpaDatabase($sqlPath, $uploaded->getClientOriginalName());
            });
        } finally {
            // Bila kunci sedang dipegang operasi lain, timpaDatabase() tidak
            // pernah terpanggil — berkas sementaranya tetap harus dibuang.
            File::delete($sqlPath);
        }
    }

    /**
     * Timpa database dari berkas SQL hasil keluarkanSqlDariZip() lalu ubah
     * hasilnya menjadi redirect. Berkas sementara itu dibuang di sini, apa
     * pun hasilnya. WAJIB dipanggil dari dalam denganKunci().
     */
    private function timpaDatabase(string $sqlPath, string $namaSumber)
    {
        try {
            $hasil = $this->cadangan->timpaDatabaseDariBerkasSql($sqlPath, $namaSumber);
        } finally {
            File::delete($sqlPath);
        }

        return redirect()->back()->with($hasil['sukses'] ? 'success' : 'error', $hasil['pesan']);
    }
}

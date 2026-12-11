<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use ZipArchive;

/**
 * Membuat dan memulihkan cadangan basis data — inti dari halaman Backup.
 *
 * Dipisahkan dari BackupController 12 September 2026 (temuan audit R-16)
 * karena kini ada dua pemanggil: halaman Backup dan pengunggah Google Drive
 * (CadanganDriveController + perintah terjadwal). Semua yang menyentuh berkas
 * zip, sandi arsip, dan PDO ada di sini; controller tinggal mengubah hasilnya
 * menjadi redirect.
 *
 * Arsip yang dihasilkan `backup:run` terkunci AES-256 bila
 * BACKUP_ARCHIVE_PASSWORD terisi (config/backup.php) — wajib di produksi,
 * karena dump-nya memuat seluruh tabel termasuk hash sandi semua pengguna.
 */
class CadanganService
{
    /**
     * Besar satu potongan baca saat menyalin SQL dari zip dan saat memecahnya
     * menjadi pernyataan. Memori yang dipakai pemulihan kira-kira beberapa
     * kali angka ini ditambah pernyataan terpanjang di dalam dump, berapa pun
     * besar basis datanya.
     */
    public const UKURAN_POTONGAN = 1_048_576;

    /**
     * Batas waktu PHP selama pemulihan, sama dengan umur kunci operasi
     * cadangan di denganKunci(). Lihat longgarkanBatasWaktu().
     */
    private const BATAS_WAKTU_PULIH_DETIK = 600;

    /**
     * Folder cadangan Spatie: 'private/<APP_NAME>'. Nama folder mengikuti
     * APP_NAME (config backup.backup.name), jadi setelah APP_NAME berubah,
     * cadangan lama tertinggal di folder nama lama.
     */
    public function folderCadangan(): string
    {
        // Saat pengujian, folder cadangan dipisah: pengujian pemulihan membuat
        // cadangan pengaman dari basis data UJI, dan simpanHanyaTerbaru()
        // sesudahnya akan menghapus cadangan sungguhan bila folder yang
        // dipakai sama (terjadi 13 September 2026).
        if (app()->runningUnitTests()) {
            return storage_path('framework/testing/cadangan');
        }

        return storage_path('app/private/'.config('backup.backup.name', 'Laravel'));
    }

    /**
     * Dump basis data (hanya DB, tanpa berkas) lalu sisakan satu berkas
     * terbaru. Mengembalikan jalur zip yang baru dibuat.
     */
    public function buatCadanganDb(): string
    {
        Artisan::call('backup:run', ['--only-db' => true]);
        $this->simpanHanyaTerbaru();

        $terbaru = $this->berkasTerbaru();
        if ($terbaru === null) {
            throw new \RuntimeException('backup:run selesai tetapi tidak ada berkas zip di '.$this->folderCadangan());
        }

        return $terbaru;
    }

    /** Jalur zip cadangan paling baru, null bila belum ada. */
    public function berkasTerbaru(): ?string
    {
        $folder = $this->folderCadangan();
        if (! File::exists($folder)) {
            return null;
        }

        $zip = collect(File::files($folder))
            ->filter(fn ($file) => $file->getExtension() === 'zip')
            ->sortByDesc(fn ($file) => $file->getMTime())
            ->first();

        return $zip?->getPathname();
    }

    /** Arsip zip yang dibuat sekarang terkunci sandi atau tidak. */
    public function arsipTerkunci(): bool
    {
        return filled(config('backup.backup.password'));
    }

    /**
     * Kunci bersama untuk SEMUA aksi yang menulis ke folder backup dan/atau
     * working directory git (run/gitPush/gitPull/importDatabase/unggah ke Drive) — tanpa
     * ini, dua super-admin yang mengklik aksi berbeda hampir bersamaan bisa
     * saling menghapus snapshot penyelamat satu sama lain lewat
     * keepOnlyLatestBackup() (dipanggil dari 3 method berbeda), atau
     * menjalankan restore PDO paralel yang saling bentrok DROP/CREATE TABLE
     * pada tabel yang sama. Timeout 10 menit cukup longgar utk backup+push
     * database besar sambil tetap mencegah lock macet permanen kalau
     * request sebelumnya crash tanpa sempat release.
     */
    public function denganKunci(callable $callback)
    {
        $lock = Cache::lock('backup-operation-lock', 600);

        if (! $lock->get()) {
            abort(409, 'Sedang ada operasi backup/restore/git lain yang berjalan. Coba lagi sebentar.');
        }

        try {
            return $callback();
        } finally {
            $lock->release();
        }
    }

    /**
     * Hapus semua backup KECUALI yang paling baru — dipanggil setelah tiap
     * backup:run supaya daftar backup tidak menumpuk & membingungkan.
     * Selalu maksimal 1 file backup tersimpan setiap saat.
     */
    public function simpanHanyaTerbaru(): void
    {
        $realPath = $this->folderCadangan();
        if (! File::exists($realPath)) {
            return;
        }

        $zips = collect(File::files($realPath))
            ->filter(fn ($file) => $file->getExtension() === 'zip')
            ->sortByDesc(fn ($file) => $file->getMTime())
            ->values();

        $zips->skip(1)->each(fn ($file) => File::delete($file->getPathname()));
    }

    /**
     * Keluarkan satu-satunya berkas .sql dari dalam zip cadangan ke sebuah
     * berkas, sepotong demi sepotong, lalu kembalikan jalurnya.
     *
     * Dipakai bersama oleh keempat jalur pulih di halaman Backup (Impor,
     * Pulihkan dari Drive, Pulihkan versi, checkout tag) dan oleh
     * cadangan:uji-pulih, karena semuanya membaca format zip yang sama persis
     * — hasil Spatie Backup `--only-db`. Menolak zip berisi lebih dari satu
     * .sql adalah pengaman sengaja: backup PENUH (berisi kode project) juga
     * berekstensi .zip dan kalau lolos akan dijalankan sebagai dump, merusak
     * database.
     *
     * Sampai 12 Desember 2026 isinya diambil utuh sebagai string
     * (sqlDariZip()), lalu dibaca ulang dan dipecah sekaligus — SQL yang sama
     * tiga kali di memori. SQL produksi waktu itu sekitar 151,5 MB sedangkan
     * PHP-FPM dibatasi 128M, sehingga keempat jalur pulih lewat web gagal
     * sebelum basis data disentuh. Kini isinya disalin per potongan.
     *
     * Berkas hasilnya milik pemanggil: wajib dihapus sesudah dipakai.
     *
     * @param  string|null  $tujuan  jalur berkas hasil; kosong = berkas baru di storage/app/private
     * @return string jalur berkas .sql hasil pengeluaran
     *
     * @throws \RuntimeException dengan pesan yang sudah layak ditampilkan
     */
    public function keluarkanSqlDariZip(string $zipPath, ?string $tujuan = null): string
    {
        $zip = new ZipArchive;
        if ($zip->open($zipPath) !== true) {
            throw new \RuntimeException('File zip tidak valid atau rusak.');
        }

        try {
            // Cadangan yang dibuat sejak 12 September 2026 terkunci AES-256
            // (BACKUP_ARCHIVE_PASSWORD). Tanpa sandi ini isinya tidak terbaca
            // — bukan galat yang jelas. Zip lama tanpa kunci tidak terganggu.
            if (filled(config('backup.backup.password'))) {
                $zip->setPassword((string) config('backup.backup.password'));
            }

            $sqlEntryName = null;
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = (string) $zip->getNameIndex($i);
                if (str_ends_with(strtolower($name), '.sql')) {
                    if ($sqlEntryName !== null) {
                        throw new \RuntimeException('Zip berisi lebih dari satu file .sql — format tidak dikenali.');
                    }
                    $sqlEntryName = $name;
                }
            }

            if ($sqlEntryName === null) {
                throw new \RuntimeException('Zip tidak berisi file .sql — pastikan ini file backup database yang benar.');
            }

            $tujuan ??= storage_path('app/private/pulih-'.bin2hex(random_bytes(8)).'.sql');
            File::ensureDirectoryExists(dirname($tujuan));

            if (! $this->salinIsiZip($zip, $sqlEntryName, $tujuan)) {
                File::delete($tujuan);

                throw new \RuntimeException(
                    'Gagal membaca isi dump SQL dari zip'
                    .(filled(config('backup.backup.password')) ? ' — bila zip ini terkunci, pastikan BACKUP_ARCHIVE_PASSWORD sama dengan saat cadangan dibuat.' : '.')
                );
            }
        } finally {
            $zip->close();
        }

        return $tujuan;
    }

    /**
     * Salin satu entri zip ke berkas, per potongan.
     *
     * Mengembalikan false untuk dua keadaan yang dulu sama-sama ditolak
     * sqlDariZip(): entri tidak terbaca (sandi salah, arsip rusak, isi
     * terpotong) dan entri yang isinya hanya spasi. Gagal MENULIS berkas
     * tujuan bukan salah zip-nya, jadi dilempar dengan pesannya sendiri.
     */
    private function salinIsiZip(ZipArchive $zip, string $entri, string $tujuan): bool
    {
        $stat = $zip->statName($entri);

        // Sandi salah pada entri AES sudah ketahuan di sini (getStream()
        // mengembalikan false). Kerusakan isi baru ketahuan di akhir
        // pembacaan: libzip memeriksa CRC atau kode otentikasi AES-nya, dan
        // PHP melaporkannya sebagai peringatan "Zip stream error" yang oleh
        // Laravel diubah menjadi pengecualian.
        try {
            $masuk = $zip->getStream($entri);
        } catch (\Throwable) {
            return false;
        }
        if ($masuk === false) {
            return false;
        }

        $keluar = @fopen($tujuan, 'wb');
        if ($keluar === false) {
            fclose($masuk);

            throw new \RuntimeException('Berkas sementara untuk isi cadangan tidak dapat dibuat: '.$tujuan);
        }

        stream_set_chunk_size($masuk, self::UKURAN_POTONGAN);
        $tersalin = 0;
        $berisi = false;

        try {
            while (! feof($masuk)) {
                try {
                    $potongan = fread($masuk, self::UKURAN_POTONGAN);
                } catch (\Throwable) {
                    return false;
                }
                if ($potongan === false) {
                    return false;
                }
                if ($potongan === '') {
                    break;
                }

                // Sama dengan trim($isi) === '' pada cara lama: berisi bila
                // ada satu saja bait di luar spasi, tab, baris baru, NUL.
                $berisi = $berisi || strspn($potongan, " \t\n\r\0\x0B") < strlen($potongan);

                if (@fwrite($keluar, $potongan) !== strlen($potongan)) {
                    throw new \RuntimeException('Isi cadangan gagal ditulis ke '.$tujuan.' — periksa ruang disk server.');
                }
                $tersalin += strlen($potongan);
            }
        } finally {
            fclose($masuk);
            fclose($keluar);
        }

        return $berisi && ($stat === false || $tersalin === $stat['size']);
    }

    /**
     * Timpa seluruh database dengan isi satu berkas dump SQL, didahului
     * backup pengaman atas keadaan sekarang.
     *
     * Berkasnya dibaca sepotong demi sepotong (lihat pernyataanDariBerkas())
     * dan tetap milik pemanggil — tidak dihapus di sini.
     *
     * WAJIB dipanggil dari dalam denganKunci().
     *
     * @return array{sukses: bool, pesan: string}
     */
    public function timpaDatabaseDariBerkasSql(string $sqlPath, string $namaSumber): array
    {
        $this->longgarkanBatasWaktu();

        // Safety net: backup kondisi SEKARANG dulu sebelum ditimpa — kalau
        // gagal, batalkan sepenuhnya (sama prinsipnya dengan urutan di
        // gitPush()).
        try {
            $this->buatCadanganDb();
        } catch (\Throwable $e) {
            return ['sukses' => false, 'pesan' => 'Backup pengaman sebelum menimpa database gagal, proses dibatalkan: '.$e->getMessage()];
        }

        try {
            $failedStatements = $this->restoreFromSqlFile($sqlPath);
        } catch (\Throwable $e) {
            return ['sukses' => false, 'pesan' => 'Pemulihan database gagal total: '.$e->getMessage().' — database mungkin dalam kondisi tidak konsisten. '
                .'SEGERA pulihkan dari backup pengaman di daftar backup (dibuat tepat sebelum proses ini).'];
        }

        // Smoke-test: pastikan tabel inti benar-benar terisi setelah
        // restore, bukan cuma "tidak melempar exception". DDL MySQL
        // auto-commit per statement dan tidak bisa di-rollback — kalau
        // satu statement di tengah gagal (mis. data mengandung ";\n"
        // yang salah displit jadi 2 statement), sisa tabel setelahnya
        // tidak akan pernah dibuat ulang, tapi loop di
        // restoreFromSqlFile() tetap lanjut sampai akhir tanpa
        // melempar exception. Smoke-test ini yang mendeteksi hasil
        // restore rusak sebelum terlanjur dilaporkan "berhasil".
        $missingTables = [];
        foreach (['users', 'menus'] as $table) {
            if (! Schema::hasTable($table)) {
                $missingTables[] = $table;
            }
        }

        if (! empty($missingTables) || DB::table('users')->count() === 0) {
            return ['sukses' => false, 'pesan' => 'Pemulihan selesai TAPI database hasilnya tampak tidak lengkap (tabel inti kosong/hilang: '
                .(empty($missingTables) ? 'users' : implode(', ', $missingTables))
                .'). Kemungkinan ada statement SQL yang gagal di tengah proses. '
                .'SEGERA pulihkan dari backup pengaman di daftar backup (dibuat tepat sebelum proses ini) via menu Import lagi.'];
        }

        $message = 'Database berhasil dipulihkan dari '.$namaSumber.'. Backup kondisi sebelumnya tersimpan di daftar backup.';
        if ($failedStatements > 0) {
            $message .= " Peringatan: {$failedStatements} statement SQL dilewati karena error (lihat log) — periksa data hasil pemulihan.";
        }

        return ['sukses' => true, 'pesan' => $message];
    }

    /**
     * Pemulihan basis data sebesar produksi memakan puluhan detik (uji pulih
     * 1 Desember 2026: sekitar 25 detik untuk 102 tabel dan 69.018 baris).
     * Batas waktu PHP bawaan 30 detik tidak boleh memutusnya di tengah,
     * karena DDL MySQL tidak bisa dibatalkan; batas barunya disamakan dengan
     * umur kunci operasi cadangan. Di baris perintah batasnya memang tidak ada
     * (0) dan dibiarkan begitu.
     *
     * Pemulihan juga diteruskan sampai selesai walau peramban ditutup di
     * tengah jalan, dengan alasan yang sama.
     */
    private function longgarkanBatasWaktu(): void
    {
        if ((int) ini_get('max_execution_time') > 0) {
            set_time_limit(self::BATAS_WAKTU_PULIH_DETIK);
        }

        ignore_user_abort(true);
    }

    /**
     * Jalankan dump SQL langsung lewat PDO (koneksi Laravel yang sudah
     * ada) — TIDAK memanggil binary `mysql` CLI eksternal. Environment
     * dev/prod aplikasi ini (Laravel Herd di Windows) tidak selalu punya
     * `mysql.exe` di PATH; percobaan sebelumnya via Process::run(['mysql',
     * ...]) gagal SENYAP (proses drop-tabel manual sudah kadung jalan
     * duluan, lalu restore-nya sendiri gagal karena binary tidak
     * ditemukan) dan meninggalkan database KOSONG TOTAL tanpa rollback —
     * insiden nyata, bukan risiko teoretis. Drop tabel manual terpisah
     * SENGAJA DIHAPUS di sini: dump Spatie sudah menyertakan
     * `DROP TABLE IF EXISTS` persis sebelum tiap `CREATE TABLE`, jadi drop
     * & re-create terjadi tabel-per-tabel dalam satu urutan statement yang
     * sama — tidak ada lagi jeda "semua tabel sudah didrop, belum ada yang
     * dibuat ulang" seperti pola lama.
     *
     * Return: jumlah statement yang GAGAL dieksekusi (dicatat ke log,
     * bukan diam) — dipakai pemanggil utk memberi peringatan eksplisit
     * alih-alih melaporkan "berhasil" begitu saja meski ada baris yg gagal.
     * DDL MySQL auto-commit per statement & tidak bisa di-rollback, jadi
     * satu statement gagal tidak membatalkan statement lain yg sudah
     * jalan — loop sengaja TETAP LANJUT ke statement berikutnya (drop satu
     * tabel yang gagal dibuat ulang lebih baik daripada seluruh restore
     * berhenti di tengah dgn separuh tabel hilang total).
     *
     * Pernyataannya dibaca dan dijalankan satu per satu langsung dari berkas
     * (pernyataanDariBerkas()), tidak dikumpulkan seluruhnya lebih dulu —
     * alasannya di keluarkanSqlDariZip().
     */
    private function restoreFromSqlFile(string $sqlPath): int
    {
        $pdo = DB::connection()->getPdo();
        $pdo->exec('SET FOREIGN_KEY_CHECKS=0');

        $failed = 0;
        try {
            foreach ($this->pernyataanDariBerkas($sqlPath) as $statement) {
                if ($this->memindahkanBasisData($statement)) {
                    continue;
                }

                try {
                    $pdo->exec($statement);
                } catch (\Throwable $e) {
                    $failed++;
                    Log::error('CadanganService::restoreFromSqlFile — statement gagal', [
                        'error' => $e->getMessage(),
                        'statement_preview' => substr($statement, 0, 200),
                    ]);
                }
            }
        } finally {
            $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
        }

        return $failed;
    }

    /**
     * Membuang pernyataan yang MEMINDAHKAN sasaran pemulihan.
     *
     * `mysqldump --databases` menyisipkan `USE \`mrkabar\`;` dan
     * `CREATE DATABASE ...` ke dalam dumpnya. Keduanya dijalankan apa adanya
     * oleh PDO, dan `USE` MEMINDAHKAN koneksi ke basis data yang namanya
     * tertulis di dalam berkas — bukan basis data yang sedang dipakai
     * aplikasi ini.
     *
     * Selama aplikasinya cuma satu, akibatnya tidak terasa: namanya kebetulan
     * sama. Yang berbahaya adalah pemasangan kedua — salinan uji coba atau
     * staging yang menunjuk basis data lain. Mengimpor cadangan produksi di
     * sana akan menimpa PRODUKSI, dari dalam aplikasi, lewat tombol yang
     * tampak aman. Persis kejadian yang menghapus 914 baris pada 17 Agustus
     * 2026 lewat baris perintah; jalur tombol Impor masih terbuka sesudahnya.
     *
     * Penyaringnya di sini, bukan di pernyataanDariBerkas(), supaya pemecahan
     * pernyataan tetap satu-satunya urusan pemecah itu.
     *
     * @param  array<int, string>  $statements
     * @return array<int, string>
     */
    public function tanpaPerpindahanBasisData(array $statements): array
    {
        return array_values(array_filter(
            $statements,
            fn (string $s) => ! $this->memindahkanBasisData($s),
        ));
    }

    /**
     * Aturan yang sama dengan tanpaPerpindahanBasisData(), untuk satu
     * pernyataan — dipakai saat berkas dibaca bertahap dan daftar lengkapnya
     * memang tidak pernah ada.
     */
    public function memindahkanBasisData(string $statement): bool
    {
        return preg_match(
            '/^(USE\s|CREATE\s+DATABASE\b|CREATE\s+SCHEMA\b)/i',
            $this->tanpaKomentarDepan($statement),
        ) === 1;
    }

    /**
     * Membuang komentar dan spasi di depan sebuah pernyataan SQL.
     *
     * Dump sungguhan menaruh blok komentar tepat sebelum pernyataannya:
     *
     *     --
     *     -- Current Database: `mrkabar`
     *     --
     *
     *     USE `mrkabar`
     *
     * Tanpa dibuang lebih dulu, pemeriksaan "apakah pernyataan ini diawali
     * USE" akan melihat tanda hubung, bukan kata USE-nya. Ditulis sebagai
     * perulangan biasa, bukan satu regex besar: yang dicari cuma awalannya,
     * dan regex yang harus mengurus dua bentuk komentar sekaligus lebih mudah
     * salah daripada dibaca.
     */
    private function tanpaKomentarDepan(string $s): string
    {
        $sisa = ltrim($s);

        while ($sisa !== '') {
            if (str_starts_with($sisa, '--')) {
                $akhir = strpos($sisa, "\n");
                $sisa = $akhir === false ? '' : ltrim(substr($sisa, $akhir + 1));

                continue;
            }

            if (str_starts_with($sisa, '/*')) {
                $akhir = strpos($sisa, '*/');
                $sisa = $akhir === false ? '' : ltrim(substr($sisa, $akhir + 2));

                continue;
            }

            break;
        }

        return $sisa;
    }

    /**
     * Pecah berkas dump SQL menjadi pernyataan satu per satu, sambil membaca
     * berkasnya sepotong demi sepotong. Memori yang dipakai sebesar satu
     * potongan ditambah pernyataan yang sedang dikumpulkan, berapa pun besar
     * berkasnya.
     *
     * Pemecahnya sadar-kutip — BUKAN regex naif berbasis ";\n" seperti versi
     * awalnya. mysqldump membungkus SEMUA nilai teks dalam kutip tunggal (dgn
     * escaping `\'` dan `''`), tapi field-field risiko di aplikasi ini (URAIAN
     * RISIKO, RENCANA TINDAK PENGENDALIAN, dst) adalah `text` panjang yang
     * bisa memuat APA SAJA termasuk pola literal ";\n" di dalam nilainya —
     * regex itu memotong statement INSERT di tengah string, menghasilkan 2
     * "statement" yang keduanya SQL tidak valid. Pemecah ini melacak keadaan
     * di-dalam-kutip dan di-dalam-komentar supaya titik koma di DALAM string
     * literal tidak dianggap pemisah.
     *
     * Aturannya sengaja SAMA PERSIS dengan pemecah lama yang memuat seluruh
     * dump sebagai string (splitSqlStatements(), dipakai sampai 12 Desember
     * 2026), termasuk keterbatasannya: hanya kutip tunggal dan ganda yang
     * dilacak (backtick dan komentar blok tidak); "--" di luar kutip membuka
     * komentar sampai akhir baris; dan pernyataan yang sesudah di-trim
     * diawali "--" dibuang utuh. Aturan terakhir itu ikut membuang DROP TABLE
     * yang didahului blok komentar mysqldump. Dump Spatie dibuat dengan
     * --skip-comments sehingga tidak terkena; dump cron yang diuji
     * cadangan:uji-pulih terkena tetapi tidak bermasalah, karena tabel basis
     * data uji sudah dikosongkan lebih dulu. Mengubahnya berarti mengubah apa
     * yang dijalankan saat pemulihan — keputusan tersendiri, bukan bagian dari
     * cara membaca. PemulihanBertahapTest membandingkan hasilnya dengan
     * pemecah lama.
     *
     * Yang butuh perhatian di tepi potongan hanya pengintipan satu karakter
     * sesudahnya: "-" di luar kutip, serta garis miring terbalik dan kutip
     * penutup di dalam kutip. Karakter seperti itu di ujung potongan ditahan,
     * lalu diproses bersama potongan berikutnya.
     *
     * @return \Generator<int, string, mixed, void>
     *
     * @throws \RuntimeException bila berkasnya tidak dapat dibuka atau dibaca
     */
    public function pernyataanDariBerkas(string $sqlPath, int $ukuranPotongan = self::UKURAN_POTONGAN): \Generator
    {
        $berkas = @fopen($sqlPath, 'rb');
        if ($berkas === false) {
            throw new \RuntimeException('Berkas SQL tidak dapat dibuka: '.$sqlPath);
        }

        $sekarang = '';         // pernyataan yang sedang dikumpulkan
        $kutip = null;          // null | "'" | '"' — kutip yang sedang terbuka
        $dalamKomentar = false; // sesudah "--" sampai akhir baris
        $tahan = '';            // karakter ujung potongan yang menunggu karakter sesudahnya

        try {
            do {
                $baca = fread($berkas, max(1, $ukuranPotongan));
                if ($baca === false) {
                    throw new \RuntimeException('Berkas SQL gagal dibaca: '.$sqlPath);
                }
                $habis = $baca === '' || feof($berkas);
                $isi = $tahan.$baca;
                $tahan = '';
                $panjang = strlen($isi);
                $i = 0;

                while ($i < $panjang) {
                    if ($dalamKomentar) {
                        $akhirBaris = strpos($isi, "\n", $i);
                        if ($akhirBaris === false) {
                            $sekarang .= substr($isi, $i);
                            $i = $panjang;

                            continue;
                        }
                        $sekarang .= substr($isi, $i, $akhirBaris - $i + 1);
                        $i = $akhirBaris + 1;
                        $dalamKomentar = false;

                        continue;
                    }

                    // Lompati sekaligus semua karakter biasa sampai karakter
                    // yang mengubah keadaan.
                    $lompat = strcspn($isi, $kutip === null ? "'\";-" : $kutip.'\\', $i);
                    if ($lompat > 0) {
                        $sekarang .= substr($isi, $i, $lompat);
                        $i += $lompat;
                        if ($i >= $panjang) {
                            continue;
                        }
                    }

                    $char = $isi[$i];

                    if ($kutip === null && $char === ';') {
                        $rapi = trim($sekarang);
                        $sekarang = '';
                        $i++;
                        if ($rapi !== '' && ! str_starts_with($rapi, '--')) {
                            yield $rapi;
                        }

                        continue;
                    }

                    if ($kutip === null && ($char === "'" || $char === '"')) {
                        $kutip = $char;
                        $sekarang .= $char;
                        $i++;

                        continue;
                    }

                    // Tersisa tiga keadaan yang perlu karakter sesudahnya: "-"
                    // di luar kutip, serta "\" dan kutip di dalam kutip.
                    if ($i + 1 >= $panjang && ! $habis) {
                        $tahan = $char;
                        $i = $panjang;

                        continue;
                    }
                    $next = $i + 1 < $panjang ? $isi[$i + 1] : '';
                    $sekarang .= $char;

                    if ($kutip === null) {
                        // $char === '-': "--" membuka komentar sampai akhir baris.
                        $dalamKomentar = $next === '-';
                        $i++;
                    } elseif ($char === '\\') {
                        // Escape — ikutkan karakter berikutnya apa adanya
                        // supaya tidak salah dianggap penutup kutip.
                        $sekarang .= $next;
                        $i += $next === '' ? 1 : 2;
                    } elseif ($next === $kutip) {
                        // Kutip ganda ('' atau "") = kutip literal, bukan penutup.
                        $sekarang .= $next;
                        $i += 2;
                    } else {
                        $kutip = null;
                        $i++;
                    }
                }
            } while (! $habis);
        } finally {
            fclose($berkas);
        }

        $rapi = trim($sekarang);
        if ($rapi !== '' && ! str_starts_with($rapi, '--')) {
            yield $rapi;
        }
    }
}

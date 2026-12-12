<?php

namespace App\Providers;

use App\Models\ArahanPenilaianRisiko;
use App\Models\ArahanTahapan;
use App\Models\CeeJawaban;
use App\Models\CeeRtp;
use App\Models\CeeSimpulan;
use App\Models\IroPd;
use App\Models\IrsPd;
use App\Models\IrsPemda;
use App\Models\KroPd;
use App\Models\KrsPd;
use App\Models\KrsPemda;
use App\Models\LaporanKejadianRisiko;
use App\Models\MediaFolder;
use App\Models\Menu;
use App\Models\MonitoringRtp;
use App\Models\Opd;
use App\Models\PencatatanKejadianRisiko;
use App\Models\ProgramPembangunanBupati;
use App\Models\RiskEntitasPenilai;
use App\Models\RiskImpactCriteria;
use App\Models\RiskJenis;
use App\Models\RiskLevel;
use App\Models\RiskLikelihoodCriteria;
use App\Models\RiskMatrixCell;
use App\Models\SettingApp;
use App\Models\User;
use App\Observers\GlobalActivityLogger;
use App\Observers\OpdSyncObserver;
use App\Observers\PenyebarPengaturanObserver;
use App\Observers\RujukanOpdObserver;
use App\Observers\UserFolderObserver;
use App\Services\PenyebarPengaturanService;
use App\Support\PembersihHotVite;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Tunggal per permintaan: pengamat yang menyebarkan perubahan dan
        // controller yang menampilkan ringkasannya memakai objek yang sama.
        $this->app->singleton(PenyebarPengaturanService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Paksa seluruh URL yang digenerate Laravel (route(), asset(), dll)
        // memakai https di luar lingkungan local — tanpa ini, aplikasi di
        // balik reverse proxy/SSL termination bisa menghasilkan link http
        // campuran (mixed content) meski diakses lewat https.
        if (config('app.env') !== 'local' || str_contains(config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Lokal saja: public/hot yang tertinggal dari `npm run dev` yang
        // dimatikan paksa membuat seluruh halaman putih. Berkas itu dihapus
        // bila server dev Vite yang ditunjuknya tidak menjawab, sehingga
        // halaman kembali memakai hasil `npm run build`.
        if ($this->app->environment('local') && ! $this->app->runningInConsole()) {
            PembersihHotVite::bersihkanBilaBasi(public_path('hot'));
        }

        // Aturan sandi baku untuk SANDI BARU (ganti sandi, reset, akun baru):
        // minimal 10 karakter dengan huruf dan angka. Sandi yang sudah ada
        // tidak dipaksa berubah. Di produksi juga ditolak bila pernah bocor
        // (basis Have I Been Pwned; hanya potongan hash yang dikirim).
        Password::defaults(fn () => app()->isProduction()
            ? Password::min(10)->letters()->numbers()->uncompromised()
            : Password::min(10)->letters()->numbers());

        User::observe(GlobalActivityLogger::class);
        Role::observe(GlobalActivityLogger::class);
        Permission::observe(GlobalActivityLogger::class);
        Menu::observe(GlobalActivityLogger::class);
        SettingApp::observe(GlobalActivityLogger::class);
        KrsPemda::observe(GlobalActivityLogger::class);
        IrsPemda::observe(GlobalActivityLogger::class);
        KrsPd::observe(GlobalActivityLogger::class);
        IrsPd::observe(GlobalActivityLogger::class);
        KroPd::observe(GlobalActivityLogger::class);
        IroPd::observe(GlobalActivityLogger::class);
        Opd::observe(GlobalActivityLogger::class);
        MediaFolder::observe(GlobalActivityLogger::class);
        // Widget "Aktivitas Terbaru" Dashboard butuh CEE & Form 6-10 ikut
        // tercatat — sebelumnya cuma model lama (KRS/IRS/IRO/User/dst) yang
        // di-observe, sehingga perubahan RTP/CEE/kejadian risiko tidak
        // pernah muncul di activity_log.
        CeeJawaban::observe(GlobalActivityLogger::class);
        CeeSimpulan::observe(GlobalActivityLogger::class);
        CeeRtp::observe(GlobalActivityLogger::class);
        MonitoringRtp::observe(GlobalActivityLogger::class);
        PencatatanKejadianRisiko::observe(GlobalActivityLogger::class);
        LaporanKejadianRisiko::observe(GlobalActivityLogger::class);
        User::observe(UserFolderObserver::class);
        KrsPemda::observe(OpdSyncObserver::class);
        KrsPd::observe(OpdSyncObserver::class);
        KroPd::observe(OpdSyncObserver::class);
        // Sesudah OpdSyncObserver: tautan kunci asing ke `opd` (temuan R-08).
        KrsPemda::observe(RujukanOpdObserver::class);
        KrsPd::observe(RujukanOpdObserver::class);
        KroPd::observe(RujukanOpdObserver::class);

        // Isian Settings > Keterangan Pendukung ikut tercatat di Audit Logs —
        // sebelumnya perubahan matriks, level, jenis, entitas, kriteria,
        // program, dan arahan tidak meninggalkan jejak sama sekali.
        foreach ([RiskLevel::class, RiskMatrixCell::class, RiskJenis::class, RiskEntitasPenilai::class,
            RiskImpactCriteria::class, RiskLikelihoodCriteria::class, ProgramPembangunanBupati::class,
            ArahanPenilaianRisiko::class, ArahanTahapan::class] as $referensi) {
            $referensi::observe(GlobalActivityLogger::class);
        }
        // ...dan perubahannya disebarkan ke salinan yang tersimpan di data
        // (nama OPD, Jenis Risiko, Entitas Penilai, skala dari matriks).
        Opd::observe(PenyebarPengaturanObserver::class);
        RiskJenis::observe(PenyebarPengaturanObserver::class);
        RiskEntitasPenilai::observe(PenyebarPengaturanObserver::class);
        RiskMatrixCell::observe(PenyebarPengaturanObserver::class);

        // Nama Aplikasi di App Settings menggantikan APP_NAME bagi pembaca
        // config('app.name'): surel, notifikasi, penerbit dua faktor.
        SettingApp::terapkanNamaKeKonfigurasi();
        $this->daftarkanBatasLaju();
    }

    /**
     * Batas laju untuk rute yang dipakai AKUN BERSAMA (LAPOR & CEE_Survey,
     * kredensialnya sengaja disebar lewat QR code).
     *
     * Batas bawaan Laravel mengunci kuota pada ID pengguna kalau sudah login.
     * Untuk akun bersama itu keliru: kuota satu akun dipakai beramai-ramai,
     * sehingga sepuluh pelapor yang mengirim laporan pada menit yang sama
     * saling menghabiskan jatah dan sebagian ditolak 429 — padahal tidak ada
     * yang menyalahgunakan apa pun. Terukur sebelum perbaikan: dari 12 orang
     * yang masuk lewat QR secara bersamaan, hanya 10 yang lolos, dan pada
     * rute CEE tidak ada satu pun yang lolos.
     *
     * Kuncinya dipindah ke ID SESI (satu orang = satu sesi, walau akunnya
     * sama), dengan batas per-IP sebagai pagar kedua supaya perlindungan
     * terhadap penyalahgunaan massal dari satu sumber tidak hilang.
     */
    private function daftarkanBatasLaju(): void
    {
        // Masuk lewat QR hanya membuat sesi. Di sini sesi BELUM ada saat
        // permintaannya tiba, jadi tidak bisa dikunci per sesi — dikunci per
        // IP, dinaikkan supaya satu ruangan sosialisasi yang memindai QR
        // bersama-sama tidak saling menghalangi. 300 (dulu 60): seluruh
        // pegawai satu kantor yang membuka tautan survei CEE lewat Wi-Fi
        // kantor tampil sebagai SATU alamat IP. Tiap kunjungan hanya membuat
        // satu sesi, jadi 5 permintaan per detik dari satu sumber masih
        // ringan, sementara banjir dari satu sumber tetap terbendung.
        RateLimiter::for('qr-login', fn (Request $r) => Limit::perMinute(300)->by($r->ip()));

        // Halaman publik tanpa login (/edukasi). Sama alasannya: satu aula
        // atau satu kantor berbagi satu IP. Halamannya hanya 6-7 KB dan video
        // baru diunduh ketika diputar, jadi 300 per menit per IP tidak
        // membebani server.
        RateLimiter::for('halaman-publik', fn (Request $r) => Limit::perMinute(300)->by($r->ip()));

        // Peserta pre-test/post-test: dikunci per SESI (satu ponsel = satu
        // sesi), pagar per IP-nya sangat longgar karena seluruh aula berbagi
        // satu IP. Pemakaian normal satu ponsel: denyut 6 kali per menit dan
        // satu-dua jawaban; bila berkas status usang, ponsel membaca status
        // lewat aplikasi tiap 2 detik (30 per menit).
        RateLimiter::for('tes-peserta', fn (Request $r) => [
            Limit::perMinute(120)->by('tes:'.$r->session()->getId()),
            Limit::perMinute(6000)->by('tes-ip:'.$r->ip()),
        ]);

        RateLimiter::for('lapor-submit', fn (Request $r) => [
            Limit::perMinute(10)->by($r->session()->getId()),
            Limit::perMinute(60)->by($r->ip()),
        ]);

        // Pencarian risiko dipanggil sambil pengguna mengetik, jadi jatahnya
        // jauh lebih longgar daripada pengiriman laporan.
        RateLimiter::for('lapor-cari', fn (Request $r) => [
            Limit::perMinute(30)->by($r->session()->getId()),
            Limit::perMinute(200)->by($r->ip()),
        ]);

        // Pemeriksaan nomor tiket + KODE AKSES laporan kecurangan. Jatahnya
        // paling ketat di berkas ini, dan itu disengaja: endpoint lain menerima
        // data, endpoint ini MEMERIKSA RAHASIA. Tanpa batas yang ketat, kode
        // akses delapan huruf bisa ditebak berurutan — dan yang terbuka
        // bukan sekadar sebuah baris, melainkan utas seorang pelapor anonim.
        RateLimiter::for('lapor-tiket', fn (Request $r) => [
            Limit::perMinute(5)->by($r->session()->getId()),
            Limit::perMinute(20)->by($r->ip()),
        ]);

        // Draf formulir IRS/IRO di server: hook useDrafFormulir mengirim paling
        // sering sekali per 3 detik selama orang mengetik (20 per menit), jadi
        // 120 per menit per pengguna cukup longgar tanpa membuka banjir.
        RateLimiter::for('draf-formulir', fn (Request $r) => Limit::perMinute(120)->by('draf:'.($r->user()?->id ?? $r->ip())));
    }
}

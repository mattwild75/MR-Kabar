<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Auth\CeeSurveyQrLoginController;
use App\Http\Controllers\Auth\DuaFaktorTantanganController;
use App\Http\Controllers\Auth\LaporQrLoginController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\CadanganDriveController;
use App\Http\Controllers\CeeFormController;
use App\Http\Controllers\CeePertanyaanController;
use App\Http\Controllers\CetakCeeController;
use App\Http\Controllers\CetakHasilAnalisisController;
use App\Http\Controllers\CetakLaporanController;
use App\Http\Controllers\CetakMonitoringEvaluasiController;
use App\Http\Controllers\CetakRisikoController;
use App\Http\Controllers\CetakRtpController;
use App\Http\Controllers\CetakSemuaFormController;
use App\Http\Controllers\CetakStrukturPengelolaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataRisikoGabunganController;
use App\Http\Controllers\DataUmumController;
use App\Http\Controllers\DrafFormulirController;
use App\Http\Controllers\Edukasi\TesHasilController;
use App\Http\Controllers\Edukasi\TesKelolaController;
use App\Http\Controllers\Edukasi\TesPesertaController;
use App\Http\Controllers\Edukasi\TesTayangController;
use App\Http\Controllers\Erpika\AnalisisController;
use App\Http\Controllers\Erpika\AnevaController;
use App\Http\Controllers\Erpika\DataTerhapusController;
use App\Http\Controllers\Erpika\KendaliMutuController;
use App\Http\Controllers\Erpika\LhpController;
use App\Http\Controllers\Erpika\PegawaiController;
use App\Http\Controllers\Erpika\SuratTugasController;
use App\Http\Controllers\FraudRisikoController;
use App\Http\Controllers\GraphifyController;
use App\Http\Controllers\IroPdController;
use App\Http\Controllers\IrsPdController;
use App\Http\Controllers\IrsPemdaController;
use App\Http\Controllers\IsuRisikoController;
use App\Http\Controllers\KaeresController;
use App\Http\Controllers\KaeresPdController;
use App\Http\Controllers\KaeresRoController;
use App\Http\Controllers\KeteranganPendukungController;
use App\Http\Controllers\KroPdController;
use App\Http\Controllers\KrsPdController;
use App\Http\Controllers\KrsPemdaController;
use App\Http\Controllers\KrsPicExcelController;
use App\Http\Controllers\LaporanKecuranganController;
use App\Http\Controllers\LaporanKejadianController;
use App\Http\Controllers\MediaDownloadController;
use App\Http\Controllers\MediaFolderController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MonitoringEvaluasiController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PanduanController;
use App\Http\Controllers\PencarianController;
use App\Http\Controllers\PenyimpananController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProgramBupatiRisikoController;
use App\Http\Controllers\RiskEvidenceController;
use App\Http\Controllers\RiskExcelController;
use App\Http\Controllers\RiwayatBarisController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RppController;
use App\Http\Controllers\RppPengaturanController;
use App\Http\Controllers\RppPrintController;
use App\Http\Controllers\SessionStatusController;
use App\Http\Controllers\SettingAppController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\SuntingCetakController;
use App\Http\Controllers\TahunAktifController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\TroubleshootReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserFileController;
use App\Models\SettingApp;
use App\Models\TesPelatihan;
use App\Services\DrafFormulirService;
use App\Services\RiskReferenceDataService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
})->name('home');

// Kebijakan privasi publik, wajib untuk menerbitkan aplikasi OAuth Google
// (cadangan ke Google Drive) ke status "In production".
Route::view('/kebijakan-privasi', 'kebijakan-privasi')->name('kebijakan-privasi');

// Auto-login sekali klik ke akun bersama LAPOR — dipakai QR code di
// /panduan, harus DI LUAR grup 'auth' karena diakses SEBELUM login.
Route::get('/login/lapor-kejadian', LaporQrLoginController::class)
    ->middleware('throttle:qr-login')
    ->name('login.lapor-kejadian');

// Auto-login sekali klik ke akun bersama CEE_Survey — sama pola dgn LAPOR
// di atas, dipakai QR code di /panduan.
Route::get('/login/cee-survey', CeeSurveyQrLoginController::class)
    ->middleware('throttle:qr-login')
    ->name('login.cee-survey');

// Tujuan akun bersama (CEE_Survey, LAPOR) sesudah kirimannya tersimpan: sesinya
// sudah diakhiri (lihat MengakhiriSesiAkunBersama), jadi halaman ini terbuka
// tanpa login. Ia hanya membaca flash sekali jalan, termasuk nomor tiket dan
// kode akses laporan kecurangan. Seperti /panduan-publik, `setting` dan daftar
// rute Ziggy tidak dikirim ke sini.
Route::get('/terima-kasih/{jenis}', fn (string $jenis) => Inertia::render('terima-kasih/Index', ['jenis' => $jenis]))
    ->whereIn('jenis', ['cee', 'lapor'])
    ->middleware('throttle:halaman-publik')
    ->name('terima-kasih');

// Versi PUBLIK halaman Panduan — TANPA login, diakses siapa saja (link
// "Apa itu MR Kabar / Manajemen Risiko?" di form login). SENGAJA di luar
// middleware 'auth' & 'menu.permission', dan SENGAJA TIDAK memakai
// controller/query DB apa pun — cukup render komponen React statis
// (Panduan/Public.tsx), berbagi konten SECTIONS yang sama persis dengan
// /panduan versi login (Panduan/Index.tsx), supaya update konten di satu
// tempat otomatis tercermin di kedua halaman.
//
// CATATAN KEAMANAN: route ini TIDAK membocorkan data internal apa pun —
// tidak ada query DB, tidak ada Inertia shared props berbasis user/menu
// (halaman ini TIDAK dibungkus AppLayout yg butuh data login), dan 2 QR
// code di dalamnya (LaporQrCode/CeeSurveyQrCode) sudah didesain dari awal
// utk dipindai publik tanpa kredensial (lihat komentar masing2 komponen).
// SELURUH fitur lain (Dashboard, Form Input/Cetak, Access/Settings/
// Utilities, dst) TETAP terkunci di dalam grup middleware ['auth',
// 'menu.permission'] di bawah — tidak ada perubahan apa pun ke situ.
// robots.txt dan sitemap.xml dibuat dari APP_URL, bukan berkas statis — berkas
// statis lama masih menunjuk mrkabar.test setelah go-live, sehingga Google tidak
// pernah mendapat alamat yang benar. Hanya halaman publik yang boleh
// diindeks; selebihnya di balik login (dan dilarang di sini sekadar penegasan).
// Status publik ringkas (tanpa data): untuk pemantau luar dan pengelola.
Route::get('/status', StatusController::class)->name('status');

Route::get('/robots.txt', function () {
    $isi = implode('
', [
        'User-agent: *',
        'Allow: /panduan-publik',
        'Allow: /edukasi',
        'Allow: /login',
        'Disallow: /',
        '',
        'Sitemap: '.url('/sitemap.xml'),
        '',
    ]);

    return response($isi, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->name('robots');

Route::get('/sitemap.xml', function () {
    $url = fn (string $path, string $prio) => '  <url><loc>'.e(url($path)).'</loc><changefreq>monthly</changefreq><priority>'.$prio.'</priority></url>';
    $isi = '<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
'
        .$url('/panduan-publik', '1.0').'
'.$url('/edukasi', '0.9').'
'.$url('/login', '0.5').'
</urlset>
';

    return response($isi, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');

Route::get('/panduan-publik', function () {
    return Inertia::render('panduan/Public', [
        // Dua keterangan yang hanya muncul pada versi CETAK halaman ini. Sebuah
        // PDF berpindah tangan lepas dari halaman asalnya, jadi ia harus
        // menyebut sendiri dari mana dan kapan ia diambil.
        'dicetakPada' => now()->locale('id')->translatedFormat('j F Y'),
        'sumberUrl' => url('/panduan-publik'),
        // Matriks, Level Risiko, dan label Dampak/Kemungkinan yang digambarkan
        // Panduan: isian Keterangan Pendukung yang berlaku (bukan data pribadi).
        'riskReference' => app(RiskReferenceDataService::class)->referenceDialogPayload(),
    ]);
})->name('panduan.public');

// Halaman tonton video PUBLIK — tanpa login, tautannya dibagikan ke seluruh
// ASN dan pemangku kepentingan Pemkab Aceh Barat. Urutan: video edukasi
// manajemen risiko, video edukasi dugaan kecurangan, video tutorial.
//
// CATATAN KEAMANAN: tidak ada query selain baris pengaturan aplikasi, dan
// dari baris itu HANYA kolom setelan video yang dikirim (lihat
// SettingApp::KOLOM_VIDEO). Baris lengkapnya memuat contact_email, jadi
// HandleInertiaRequests sengaja tidak membagikan `setting` ke rute ini.
// Berkas videonya sendiri memang sudah publik (public/video, disajikan
// langsung oleh server web).
//
// Pengguna yang SUDAH login (menu "Video Edukasi" di sidebar) melihat
// halaman yang sama di dalam tata letak aplikasi, jadi baginya `setting` dan
// daftar rute dikirim seperti halaman lain — tidak ada yang baru terbuka,
// karena keduanya memang sudah ia terima di setiap halaman aplikasi.
Route::get('/edukasi', function (Request $request) {
    $user = $request->user();
    if (! $user) {
        return Inertia::render('edukasi/Index', [
            'setting' => SettingApp::cached()?->only(SettingApp::KOLOM_VIDEO),
        ]);
    }

    // Panel Pemandu pre-test/post-test, hanya untuk admin dan super-admin.
    $panel = $user->hasAnyRole(['admin', 'super-admin'])
        ? TesPelatihan::with(['sesi' => fn ($q) => $q->withCount([
            'peserta as jumlah_peserta' => fn ($p) => $p->whereNotNull('biodata_pada')->whereNull('dikeluarkan_pada'),
        ])])->orderByDesc('tanggal')->orderByDesc('id')->limit(5)->get()->map(fn (TesPelatihan $p) => [
            'id' => $p->id,
            'nama' => $p->nama,
            'tanggal' => $p->tanggal?->toDateString(),
            'sesi' => $p->sesi->sortBy(fn ($s) => $s->jenis === 'pre' ? 0 : 1)->values()->map(fn ($s) => [
                'id' => $s->id, 'jenis' => $s->jenis, 'label' => $s->labelJenis(), 'status' => $s->status, 'jumlah_peserta' => (int) $s->jumlah_peserta,
            ]),
        ])
        : null;

    return Inertia::render('edukasi/Index', ['panelPemandu' => $panel]);
})->middleware('throttle:halaman-publik')->name('edukasi');

// Pre-test dan post-test langsung, halaman PESERTA (tanpa login). Ponsel
// peserta hanya menerima nomor soal dan tombol A-D; soalnya dibaca bersama di
// layar proyektor. Pembatasnya per SESI peserta, karena satu aula berbagi
// satu IP (lihat pembatas tes-peserta di AppServiceProvider).
Route::prefix('edukasi/tes')->name('edukasi.tes.')->controller(TesPesertaController::class)->group(function () {
    Route::get('/', 'halaman')->middleware('throttle:halaman-publik')->name('halaman');
    Route::post('masuk', 'masuk')->middleware('throttle:halaman-publik')->name('masuk');
    Route::post('biodata', 'biodata')->middleware('throttle:tes-peserta')->name('biodata');
    Route::post('jawab', 'jawab')->middleware('throttle:tes-peserta')->name('jawab');
    Route::post('denyut', 'denyut')->middleware('throttle:tes-peserta')->name('denyut');
    Route::get('status', 'status')->middleware('throttle:tes-peserta')->name('status');
    Route::post('lupakan', 'lupakan')->middleware('throttle:tes-peserta')->name('lupakan');
});

// Panduan versi PDF — juga tanpa login, karena gunanya memang dibagikan
// kepada orang yang belum tentu punya akun: sosialisasi, rapat, arsip luring.
//
// Dicetak dari /panduan-publik di atas, bukan dari berkas PDF yang disimpan,
// supaya isinya tidak pernah tertinggal dari halaman webnya.
//
// Dibatasi lajunya, dan pembatas itu BUKAN sekadar kehati-hatian: tiap
// permintaan menjalankan satu Chromium tersendiri selama puluhan detik.
// PdfPrintService memang sudah menolak permintaan yang bertumpuk lewat
// kuncinya, tetapi kunci itu melindungi mesin cetaknya, bukan pintunya.
Route::get('/panduan-publik/pdf', [PanduanController::class, 'pdf'])
    ->middleware('throttle:6,1')
    ->name('panduan.public.pdf');

// Layar tantangan dua faktor. SENGAJA di luar grup 'menu.permission':
// pengguna yang sampai ke sini belum boleh menyentuh apa pun, dan
// memeriksanya terhadap izin menu justru bisa memantulkannya ke tempat lain
// sebelum tahap kedua terlampaui. Middleware WajibDuaFaktor sendiri sudah
// mengizinkan jalur ini apa adanya supaya pemantulannya tidak berputar.
Route::middleware('auth')->group(function () {
    Route::get('dua-faktor', [DuaFaktorTantanganController::class, 'tampil'])->name('dua-faktor.tampil');
    Route::post('dua-faktor', [DuaFaktorTantanganController::class, 'kirim'])
        ->middleware('throttle:6,1')
        ->name('dua-faktor.kirim');
    Route::post('dua-faktor/batal', [DuaFaktorTantanganController::class, 'batal'])->name('dua-faktor.batal');
});

// Draf formulir IRS Pemda, IRS PD, dan IRO PD di server (DrafFormulirService):
// hanya milik pengguna yang masuk, jadi tidak lewat izin menu. Kunci di luar
// pola formulir IRS/IRO langsung 404.
Route::middleware(['auth', 'throttle:draf-formulir'])->prefix('draf-formulir')->name('draf-formulir.')
    ->controller(DrafFormulirController::class)->group(function () {
        Route::get('{kunci}', 'show')->where('kunci', DrafFormulirService::POLA_KUNCI)->name('show');
        Route::put('{kunci}', 'simpan')->where('kunci', DrafFormulirService::POLA_KUNCI)->name('simpan');
        Route::delete('{kunci}', 'hapus')->where('kunci', DrafFormulirService::POLA_KUNCI)->name('hapus');
    });

Route::middleware(['auth', 'menu.permission'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pre-test dan post-test: kelola, layar tayang, pantau langsung, hasil.
    // Rute ini lolos menu.permission (menu /edukasi terbuka), jadi penjaga
    // sesungguhnya ada di controller: hanya admin dan super-admin.
    Route::prefix('edukasi')->name('edukasi.')->group(function () {
        Route::get('kelola', [TesKelolaController::class, 'index'])->name('kelola');
        Route::post('kelola/pelatihan', [TesKelolaController::class, 'simpanPelatihan'])->name('kelola.pelatihan.simpan');
        Route::put('kelola/pelatihan/{pelatihan}', [TesKelolaController::class, 'ubahPelatihan'])->name('kelola.pelatihan.ubah');
        Route::delete('kelola/pelatihan/{pelatihan}', [TesKelolaController::class, 'hapusPelatihan'])->name('kelola.pelatihan.hapus');
        Route::post('kelola/sesi/{sesi}/atur', [TesKelolaController::class, 'aturSesi'])->name('kelola.sesi.atur');
        Route::post('kelola/soal/impor', [TesKelolaController::class, 'imporSoal'])->name('kelola.soal.impor');
        Route::get('kelola/soal/ekspor', [TesKelolaController::class, 'eksporSoal'])->name('kelola.soal.ekspor');
        Route::put('kelola/soal/{soal}', [TesKelolaController::class, 'ubahSoal'])->name('kelola.soal.ubah');
        Route::post('kelola/video/{jenis}', [TesKelolaController::class, 'simpanVideo'])->whereIn('jenis', ['pre', 'post'])->name('kelola.video.simpan');
        Route::delete('kelola/video/{jenis}', [TesKelolaController::class, 'hapusVideo'])->whereIn('jenis', ['pre', 'post'])->name('kelola.video.hapus');
        Route::get('kelola/video/{jenis}/putar', [TesKelolaController::class, 'putarVideo'])->whereIn('jenis', ['pre', 'post'])->name('kelola.video.putar');

        Route::get('tayang/{sesi}', [TesTayangController::class, 'tayang'])->name('tayang');
        Route::post('tayang/{sesi}/aksi', [TesTayangController::class, 'aksi'])->name('tayang.aksi');
        Route::get('tayang/{sesi}/statistik', [TesTayangController::class, 'statistik'])->name('tayang.statistik');
        Route::post('tayang/{sesi}/peserta/{peserta}/keluarkan', [TesTayangController::class, 'keluarkan'])->name('tayang.keluarkan');
        Route::get('pantau/{sesi}', [TesTayangController::class, 'pantau'])->name('pantau');

        Route::get('hasil/{pelatihan}', [TesHasilController::class, 'hasil'])->name('hasil');
        Route::get('hasil/{pelatihan}/excel', [TesHasilController::class, 'excel'])->name('hasil.excel');
        Route::get('hasil/{pelatihan}/cetak', [TesHasilController::class, 'cetak'])->name('hasil.cetak');
        Route::get('hasil/{pelatihan}/pdf', [TesHasilController::class, 'pdf'])->name('hasil.pdf');
    });
    // Pencarian global Ctrl+K — hasil disekat per pengguna di dalam controllernya.
    Route::get('pencarian', PencarianController::class)->name('pencarian');
    // Riwayat perubahan satu baris (dari activity_log), untuk dialog Riwayat di tabel.
    Route::get('riwayat/{jenis}/{id}', RiwayatBarisController::class)->whereNumber('id')->name('riwayat.baris');

    // Halaman panduan/dokumentasi statis (5W1H manajemen risiko Pemda +
    // cara pakai MR Kabar) — tidak ada data dinamis dari DB, cukup render
    // komponen React langsung. Fail-open (permission_name null di menu)
    // krn ditujukan utk SEMUA pengguna termasuk akun CEE_Survey.
    Route::get('panduan', [PanduanController::class, 'index'])->name('panduan');
    // Rekap jawabannya hanya dikirim kepada yang boleh melihat seluruh OPD;
    // pengisiannya terbuka bagi setiap pengguna yang sudah masuk.
    Route::post('panduan/kuis', [PanduanController::class, 'simpanKuis'])->name('panduan.kuis');

    // Ditanyai berkala oleh SessionTimeoutWarning: sisa waktu sesi menurut
    // server. Batasnya sendiri ada di `config('session.max_lifetime')`, dibaca
    // bersama oleh ForceLogoutAfterMaxDuration dan SessionStatusController.
    Route::get('session-status', [SessionStatusController::class, 'show'])->name('session.status');
    Route::post('session-extend', [SessionStatusController::class, 'extend'])->name('session.extend');

    // ->except(['show']) — controller resource ini tidak punya method show(),
    // jadi rute {resource}/{id} tidak didaftarkan agar tidak menghasilkan
    // route mati yang melempar error saat diakses.
    Route::resource('roles', RoleController::class)->except(['show']);
    Route::resource('menus', MenuController::class)->except(['show']);
    Route::post('menus/reorder', [MenuController::class, 'reorder'])->name('menus.reorder');
    Route::resource('permissions', PermissionController::class)->except(['show']);
    Route::resource('users', UserController::class)->except(['show']);
    Route::put('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::get('/settingsapp', [SettingAppController::class, 'edit'])->name('setting.edit');
    Route::post('/settingsapp', [SettingAppController::class, 'update'])->name('setting.update');

    // Settings > Keterangan Pendukung — CRUD 7 kategori data referensi
    // risiko (Kriteria Dampak/Kemungkinan, Matriks, Level Risiko, Jenis
    // Risiko, Entitas Penilai, OPD) yang dulu hardcoded di kode.
    Route::get('/keterangan-pendukung', [KeteranganPendukungController::class, 'index'])->name('keterangan-pendukung.index');
    Route::put('/keterangan-pendukung/kriteria-dampak/{criteria}', [KeteranganPendukungController::class, 'updateImpactCriteria'])->name('keterangan-pendukung.kriteria-dampak.update');
    Route::put('/keterangan-pendukung/kriteria-kemungkinan/{criteria}', [KeteranganPendukungController::class, 'updateLikelihoodCriteria'])->name('keterangan-pendukung.kriteria-kemungkinan.update');
    Route::put('/keterangan-pendukung/matriks/{cell}', [KeteranganPendukungController::class, 'updateMatrixCell'])->name('keterangan-pendukung.matriks.update');
    Route::put('/keterangan-pendukung/level-risiko/{level}', [KeteranganPendukungController::class, 'updateRiskLevel'])->name('keterangan-pendukung.level-risiko.update');
    Route::post('/keterangan-pendukung/jenis-risiko', [KeteranganPendukungController::class, 'storeJenisRisiko'])->name('keterangan-pendukung.jenis-risiko.store');
    Route::put('/keterangan-pendukung/jenis-risiko/{jenis}', [KeteranganPendukungController::class, 'updateJenisRisiko'])->name('keterangan-pendukung.jenis-risiko.update');
    Route::delete('/keterangan-pendukung/jenis-risiko/{jenis}', [KeteranganPendukungController::class, 'destroyJenisRisiko'])->name('keterangan-pendukung.jenis-risiko.destroy');
    Route::post('/keterangan-pendukung/entitas-penilai', [KeteranganPendukungController::class, 'storeEntitasPenilai'])->name('keterangan-pendukung.entitas-penilai.store');
    Route::put('/keterangan-pendukung/entitas-penilai/{entitas}', [KeteranganPendukungController::class, 'updateEntitasPenilai'])->name('keterangan-pendukung.entitas-penilai.update');
    Route::delete('/keterangan-pendukung/entitas-penilai/{entitas}', [KeteranganPendukungController::class, 'destroyEntitasPenilai'])->name('keterangan-pendukung.entitas-penilai.destroy');
    Route::post('/keterangan-pendukung/opd', [KeteranganPendukungController::class, 'storeOpd'])->name('keterangan-pendukung.opd.store');
    Route::put('/keterangan-pendukung/opd/{opd}', [KeteranganPendukungController::class, 'updateOpd'])->name('keterangan-pendukung.opd.update');
    Route::delete('/keterangan-pendukung/opd/{opd}', [KeteranganPendukungController::class, 'destroyOpd'])->name('keterangan-pendukung.opd.destroy');
    // Arahan dan Kebijakan Penilaian Risiko (Perdep Lampiran 3 & 4) — tahapan
    // yang direkam di sini menjadi sumber data jadwal pada Dasbor.
    Route::post('/keterangan-pendukung/arahan', [KeteranganPendukungController::class, 'storeArahan'])->name('keterangan-pendukung.arahan.store');
    Route::put('/keterangan-pendukung/arahan/{arahan}', [KeteranganPendukungController::class, 'updateArahan'])->name('keterangan-pendukung.arahan.update');
    Route::delete('/keterangan-pendukung/arahan/{arahan}', [KeteranganPendukungController::class, 'destroyArahan'])->name('keterangan-pendukung.arahan.destroy');
    Route::post('/keterangan-pendukung/arahan/{arahan}/tahapan', [KeteranganPendukungController::class, 'storeTahapan'])->name('keterangan-pendukung.tahapan.store');
    Route::put('/keterangan-pendukung/tahapan/{tahapan}', [KeteranganPendukungController::class, 'updateTahapan'])->name('keterangan-pendukung.tahapan.update');
    Route::delete('/keterangan-pendukung/tahapan/{tahapan}', [KeteranganPendukungController::class, 'destroyTahapan'])->name('keterangan-pendukung.tahapan.destroy');
    Route::post('/keterangan-pendukung/program-pembangunan', [KeteranganPendukungController::class, 'storeProgramPembangunan'])->name('keterangan-pendukung.program-pembangunan.store');
    Route::put('/keterangan-pendukung/program-pembangunan/{program}', [KeteranganPendukungController::class, 'updateProgramPembangunan'])->name('keterangan-pendukung.program-pembangunan.update');
    Route::delete('/keterangan-pendukung/program-pembangunan/{program}', [KeteranganPendukungController::class, 'destroyProgramPembangunan'])->name('keterangan-pendukung.program-pembangunan.destroy');

    // Miscellaneous > Risiko 100 Program Bupati — lihat
    // ProgramBupatiRisikoController utk penjelasan lengkap.
    Route::get('/program-bupati-risiko', [ProgramBupatiRisikoController::class, 'index'])->name('program-bupati-risiko.index');
    Route::get('/program-bupati-risiko/cari-risiko', [ProgramBupatiRisikoController::class, 'searchRisiko'])->name('program-bupati-risiko.cari-risiko');
    Route::post('/program-bupati-risiko/{program}/risiko', [ProgramBupatiRisikoController::class, 'storeRisiko'])->name('program-bupati-risiko.risiko.store');
    Route::delete('/program-bupati-risiko/risiko/{pivot}', [ProgramBupatiRisikoController::class, 'destroyRisiko'])->name('program-bupati-risiko.risiko.destroy');
    // Keputusan atas usulan PIC — dijaga di controller (Admin/Super Admin).
    Route::post('/program-bupati-risiko/usulan/{usulan}/setujui', [ProgramBupatiRisikoController::class, 'setujuiUsulan'])->name('program-bupati-risiko.usulan.setujui');
    Route::post('/program-bupati-risiko/usulan/{usulan}/tolak', [ProgramBupatiRisikoController::class, 'tolakUsulan'])->name('program-bupati-risiko.usulan.tolak');
    Route::get('/program-bupati-risiko/cetak', [ProgramBupatiRisikoController::class, 'cetak'])->name('program-bupati-risiko.cetak');
    Route::get('/program-bupati-risiko/cetak/pdf', [ProgramBupatiRisikoController::class, 'pdf'])->name('program-bupati-risiko.cetak.pdf');

    // Miscellaneous > MR Fraud — Penilaian Risiko Kecurangan (Fraud Risk
    // Assessment). Dasar: Perdep BPKP Bidang Investigasi No. 1 Tahun 2019 dan
    // Perbup Aceh Barat No. 6 Tahun 2025. Empat halaman pengisian memandang
    // SATU tabel dari tiga tahap; lihat FraudRisikoController.
    Route::get('/fraud/identifikasi', [FraudRisikoController::class, 'identifikasi'])->name('fraud.identifikasi');
    Route::get('/fraud/analisis', [FraudRisikoController::class, 'analisis'])->name('fraud.analisis');
    Route::get('/fraud/rtp', [FraudRisikoController::class, 'rtp'])->name('fraud.rtp');
    Route::get('/fraud/register', [FraudRisikoController::class, 'register'])->name('fraud.register');
    Route::get('/fraud/peta-risiko', [FraudRisikoController::class, 'peta'])->name('fraud.peta');
    Route::get('/fraud/kamus', [FraudRisikoController::class, 'kamus'])->name('fraud.kamus');
    Route::get('/fraud/cetak', [FraudRisikoController::class, 'cetak'])->name('fraud.cetak');
    Route::get('/fraud/cetak/pdf', [FraudRisikoController::class, 'pdf'])->name('fraud.cetak.pdf');
    Route::get('/fraud/rekap-lapor', [LaporanKecuranganController::class, 'index'])->name('fraud.rekap-lapor');
    Route::put('/fraud/rekap-lapor/{laporanKecurangan}/status', [LaporanKecuranganController::class, 'updateStatus'])->name('fraud.rekap-lapor.status');
    Route::delete('/fraud/rekap-lapor/{laporanKecurangan}', [LaporanKecuranganController::class, 'destroy'])->name('fraud.rekap-lapor.destroy');

    // Penerimaan laporan dugaan kecurangan dari publik. Throttle-nya sama
    // dengan lapor kejadian risiko: keduanya dikirim lewat akun bersama LAPOR
    // yang kredensialnya dipegang publik lewat QR code.
    Route::post('/lapor-kecurangan', [LaporanKecuranganController::class, 'store'])
        ->middleware('throttle:lapor-submit')
        ->name('lapor-kecurangan.store');

    // Cek status laporan lewat nomor tiket + kode akses. Inilah yang membuat
    // laporan anonim tidak putus: pelapor kembali membaca perkembangan dan
    // menjawab pertanyaan penindaklanjut tanpa menyebut siapa dirinya.
    //
    // Throttle-nya lebih ketat daripada pengiriman laporan, dan itu penting:
    // keduanya menerima tebakan berulang, tetapi endpoint ini memeriksa KODE
    // AKSES — tanpa batas laju, kodenya bisa ditebak berurutan.
    Route::post('/lapor-kecurangan/status', [LaporanKecuranganController::class, 'cekStatus'])
        ->middleware('throttle:lapor-tiket')
        ->name('lapor-kecurangan.status');
    Route::post('/lapor-kecurangan/balas', [LaporanKecuranganController::class, 'balasTiket'])
        ->middleware('throttle:lapor-tiket')
        ->name('lapor-kecurangan.balas');

    Route::post('/fraud/rekap-lapor/{laporanKecurangan}/tanya', [LaporanKecuranganController::class, 'tanya'])
        ->name('fraud.rekap-lapor.tanya');

    // Unduhan berkas bukti laporan kecurangan. Terpisah dari media.download
    // karena penjagaannya berbeda: yang ini bukan milik seorang pengguna,
    // melainkan milik LAPORAN, dan hanya penindaklanjut yang boleh membukanya.
    Route::get('/fraud/rekap-lapor/{laporanKecurangan}/bukti/{media}', [LaporanKecuranganController::class, 'unduhBukti'])
        ->name('fraud.rekap-lapor.bukti');
    Route::post('/fraud', [FraudRisikoController::class, 'store'])->name('fraud.store');
    Route::put('/fraud/{fraudRisiko}', [FraudRisikoController::class, 'update'])->name('fraud.update');
    Route::delete('/fraud/{fraudRisiko}', [FraudRisikoController::class, 'destroy'])->name('fraud.destroy');

    // Miscellaneous > ERPIKA > Perencanaan — modul Rencana Program Pengawasan
    // (RPP), dipindahkan dari proyek ERPIKA (Herd/erpika) 12 September 2026.
    // Input RPP (CRUD) dan Cetak RPP (rekap + PDF) memakai prefix berbeda
    // (/rpp vs /rpp-cetak) supaya izin menunya bisa dibedakan per prefix.
    // Cetaknya lewat Browsershot dari halaman pratinjau React — bukan dompdf
    // seperti di asalnya — mengikuti aturan seluruh Form Cetak MR Kabar.
    Route::resource('rpp', RppController::class)->except(['show']);
    Route::get('/rpp-cetak/tata-naskah/preview', [RppPrintController::class, 'previewTataNaskah'])->name('rpp-cetak.tata-naskah.preview');
    Route::get('/rpp-cetak/tata-naskah', [RppPrintController::class, 'tataNaskah'])->name('rpp-cetak.tata-naskah');
    Route::get('/rpp-cetak/pengantar/suntingan/{token}', [RppPrintController::class, 'pengantarSuntingan'])->name('rpp-cetak.pengantar.suntingan');
    Route::get('/rpp-cetak/{rpp}/tata-naskah/preview', [RppPrintController::class, 'previewTataNaskah'])->name('rpp-cetak.rpp.tata-naskah.preview');
    Route::get('/rpp-cetak/{rpp}/tata-naskah', [RppPrintController::class, 'tataNaskah'])->name('rpp-cetak.rpp.tata-naskah');
    Route::match(['get', 'post'], '/rpp-cetak/{rpp}/pengantar/word', [RppPrintController::class, 'pengantarWord'])->name('rpp-cetak.pengantar.word');
    Route::post('/rpp-cetak/{rpp}/pengantar/pdf-suntingan', [RppPrintController::class, 'pengantarPdfSuntingan'])->name('rpp-cetak.pengantar.pdf-suntingan');
    Route::get('/rpp-cetak/{rpp}/tabel/preview', [RppPrintController::class, 'previewTabel'])->name('rpp-cetak.tabel.preview');
    Route::get('/rpp-cetak/{rpp}/pengantar/preview', [RppPrintController::class, 'previewPengantar'])->name('rpp-cetak.pengantar.preview');
    Route::get('/rpp-cetak/{rpp}/tabel', [RppPrintController::class, 'tabel'])->name('rpp-cetak.tabel');
    Route::get('/rpp-cetak/{rpp}/tabel/excel', [RppPrintController::class, 'excel'])->name('rpp-cetak.tabel.excel');
    Route::get('/rpp-cetak/{rpp}/pengantar', [RppPrintController::class, 'pengantar'])->name('rpp-cetak.pengantar');
    // Pengaturan RPP (tarif, Inspektur penanda tangan) + daftar pegawai —
    // admin saja. Prefix sendiri supaya izin menunya terpisah dari Input/Cetak.
    Route::get('/rpp-pengaturan', [RppPengaturanController::class, 'index'])->name('rpp-pengaturan.index');
    Route::put('/rpp-pengaturan', [RppPengaturanController::class, 'updateSetting'])->name('rpp-pengaturan.update');

    // ERPIKA > Pegawai — daftar pegawai Inspektorat, milik seluruh ERPIKA.
    // Segala yang eksklusif ERPIKA memakai prefix /erpika dan hidup hanya di
    // bawah menu ERPIKA (arahan 12 September 2026).
    // ERPIKA > RPP Analisis dan Evaluasi — realisasi tiap ST (data yang sama dengan RPP Perencanaan).
    Route::get('/erpika/aneva', [AnevaController::class, 'index'])->name('erpika.aneva.index');
    Route::get('/erpika/aneva/cetak/preview', [AnevaController::class, 'previewCetak'])->name('erpika.aneva.cetak.preview');
    Route::get('/erpika/aneva/cetak', [AnevaController::class, 'cetak'])->name('erpika.aneva.cetak');
    Route::get('/erpika/aneva/cetak/excel', [AnevaController::class, 'excel'])->name('erpika.aneva.cetak.excel');
    Route::put('/erpika/aneva/{penugasan}', [AnevaController::class, 'simpanLaporan'])->name('erpika.aneva.simpan');
    // ERPIKA > AREP — pelaksanaan penugasan sesudah RPP terbit. Dua submenu:
    // Surat Tugas (ST/SP/Pernyataan) dan Kendali Mutu (30 formulir KMA +
    // Keputusan Inspektur). Datanya ditarik dari RPP Perencanaan; cetak PDF
    // lewat Browsershot dari pratinjau React, Word/Excel lewat service.
    Route::get('/erpika/arep', fn () => redirect()->route('erpika.arep.surat-tugas.index'))->name('erpika.arep');
    Route::prefix('erpika/arep/surat-tugas')->name('erpika.arep.surat-tugas.')->group(function () {
        Route::get('/', [SuratTugasController::class, 'index'])->name('index');
        Route::get('/suntingan/{token}', [SuratTugasController::class, 'suntingan'])->name('suntingan');
        Route::get('/{penugasan}/preview', [SuratTugasController::class, 'preview'])->name('preview');
        Route::get('/{penugasan}/pdf', [SuratTugasController::class, 'pdf'])->name('pdf');
        Route::get('/{penugasan}/word', [SuratTugasController::class, 'word'])->name('word');
        Route::post('/{penugasan}/pdf-suntingan', [SuratTugasController::class, 'pdfSuntingan'])->name('pdf-suntingan');
        Route::post('/{penugasan}/word-suntingan', [SuratTugasController::class, 'wordSuntingan'])->name('word-suntingan');
    });
    Route::prefix('erpika/arep/kendali-mutu')->name('erpika.arep.kendali-mutu.')->group(function () {
        Route::get('/', [KendaliMutuController::class, 'index'])->name('index');
        Route::get('/keputusan/preview', [KendaliMutuController::class, 'keputusanPreview'])->name('keputusan.preview');
        Route::get('/keputusan/pdf', [KendaliMutuController::class, 'keputusanPdf'])->name('keputusan.pdf');
        Route::get('/keputusan/word', [KendaliMutuController::class, 'keputusanWord'])->name('keputusan.word');
        Route::get('/suntingan/{token}', [KendaliMutuController::class, 'suntingan'])->name('suntingan');
        Route::get('/contoh/{no}', [KendaliMutuController::class, 'contoh'])->whereNumber('no')->name('contoh');
        Route::get('/{penugasan}/preview', [KendaliMutuController::class, 'preview'])->name('preview');
        Route::get('/{penugasan}/pdf', [KendaliMutuController::class, 'pdf'])->name('pdf');
        Route::get('/{penugasan}/excel', [KendaliMutuController::class, 'excel'])->name('excel');
        Route::post('/{penugasan}/pdf-suntingan', [KendaliMutuController::class, 'pdfSuntingan'])->name('pdf-suntingan');
        Route::post('/{penugasan}/excel-suntingan', [KendaliMutuController::class, 'excelSuntingan'])->name('excel-suntingan');
    });
    // ERPIKA > Laporan Penugasan > Database LHP — manajemen LHP (pindahan SimHPPemda).
    // '/buat' didaftarkan sebelum '/{lhp}' agar tidak tertangkap route model binding.
    Route::prefix('erpika/laporan-penugasan/database-lhp')->name('erpika.lhp.')->group(function () {
        Route::get('/', [LhpController::class, 'index'])->name('index');
        Route::get('/buat', [LhpController::class, 'create'])->name('create');
        Route::post('/', [LhpController::class, 'store'])->name('store');
        // Cetak matriks (mengikuti berkas "matriks LHP ... .XLS" SimHP): pratinjau
        // React (Browsershot → PDF) dan unduhan Excel. Didaftarkan sebelum '/{lhp}'.
        Route::get('/{lhp}/cetak/preview', [LhpController::class, 'cetakPreview'])->name('cetak.preview');
        Route::get('/{lhp}/cetak', [LhpController::class, 'cetakPdf'])->name('cetak');
        Route::get('/{lhp}/excel', [LhpController::class, 'excel'])->name('excel');
        Route::get('/{lhp}', [LhpController::class, 'show'])->name('show');
        Route::get('/{lhp}/sunting', [LhpController::class, 'edit'])->name('edit');
        Route::put('/{lhp}', [LhpController::class, 'update'])->name('update');
        Route::delete('/{lhp}', [LhpController::class, 'destroy'])->name('destroy');
    });
    // ERPIKA > Data Terhapus — soft delete milik ERPIKA sendiri (dokumen RPP, pegawai).
    Route::get('/erpika/data-terhapus', [DataTerhapusController::class, 'index'])->name('erpika.data-terhapus.index');
    Route::put('/erpika/data-terhapus/{type}/{id}/restore', [DataTerhapusController::class, 'restore'])->name('erpika.data-terhapus.restore');
    Route::delete('/erpika/data-terhapus/{type}/{id}', [DataTerhapusController::class, 'forceDelete'])->name('erpika.data-terhapus.force-delete');
    // Tampilan turunan (hanya membaca): pemeriksaan keutuhan, kalender, beban kerja.
    Route::get('/erpika/pemeriksaan', [AnalisisController::class, 'pemeriksaan'])->name('erpika.pemeriksaan');
    Route::get('/erpika/kalender', [AnalisisController::class, 'kalender'])->name('erpika.kalender');
    Route::get('/erpika/beban-kerja', [AnalisisController::class, 'bebanKerja'])->name('erpika.beban-kerja');
    Route::get('/erpika/pegawai', [PegawaiController::class, 'index'])->name('erpika.pegawai.index');
    Route::get('/erpika/pegawai/{employee}/ringkasan', [PegawaiController::class, 'ringkasan'])->name('erpika.pegawai.ringkasan');
    Route::get('/erpika/pegawai/{employee}/kalender', [PegawaiController::class, 'kalender'])->name('erpika.pegawai.kalender');
    Route::post('/erpika/pegawai', [PegawaiController::class, 'store'])->name('erpika.pegawai.store');
    Route::put('/erpika/pegawai/{employee}', [PegawaiController::class, 'update'])->name('erpika.pegawai.update');
    Route::delete('/erpika/pegawai/{employee}', [PegawaiController::class, 'destroy'])->name('erpika.pegawai.destroy');

    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');

    // Data Terhapus (soft delete) — daftar + pulihkan + hapus permanen.
    Route::get('/trash', [TrashController::class, 'index'])->name('trash.index');
    Route::put('/trash/{type}/{id}/restore', [TrashController::class, 'restore'])->name('trash.restore');
    // Pulihkan sekelompok (semua baris satu operasi hapus-node).
    Route::put('/trash/{type}/batch/{batch}/restore', [TrashController::class, 'restoreBatch'])->name('trash.restore-batch');
    Route::delete('/trash/{type}/{id}', [TrashController::class, 'forceDelete'])->name('trash.force-delete');

    // Troubleshoot. Halaman rekapan (/troubleshoot) punya menu ber-permission
    // 'troubleshoot-view' → dicek CheckMenuPermission (admin/super-admin).
    // Form kirim laporan dipisah ke path lain (/troubleshoot-report) yang TIDAK
    // match prefix menu /troubleshoot — sebab CheckMenuPermission mencocokkan
    // per-PATH tanpa peduli method, jadi kalau store memakai POST /troubleshoot
    // ia akan ikut terkena cek 'troubleshoot-view' dan memblokir user biasa
    // yang seharusnya boleh melapor. update-status & destroy sengaja tetap di
    // bawah /troubleshoot (memang khusus admin) + dikunci lagi di controller.
    Route::get('/troubleshoot', [TroubleshootReportController::class, 'index'])->name('troubleshoot.index');
    Route::post('/troubleshoot-report', [TroubleshootReportController::class, 'store'])->name('troubleshoot.store');
    Route::put('/troubleshoot/{troubleshoot}/status', [TroubleshootReportController::class, 'updateStatus'])->name('troubleshoot.update-status');
    Route::delete('/troubleshoot/{troubleshoot}', [TroubleshootReportController::class, 'destroy'])->name('troubleshoot.destroy');

    // Lapor Kejadian Risiko. Form (/lapor-kejadian) & rekap
    // (/lapor-kejadian/rekap) sengaja path terpisah — sama alasan dgn
    // troubleshoot di atas: CheckMenuPermission cocok per-prefix. Menu
    // rekap fail-open di CheckMenuPermission (permission_name kosong,
    // lihat MenuSeeder) — visibilitas SEBENARNYA (admin/super-admin lihat
    // semua, PIC OPD hanya opd_id miliknya) ditegakkan di
    // LaporanKejadianController::index()/ensureCanManage(), bukan lewat
    // permission menu. Form tetap terbuka utk siapa saja yg login
    // (termasuk akun bersama LAPOR).
    Route::get('/lapor-kejadian', [LaporanKejadianController::class, 'create'])->name('lapor-kejadian.create');
    Route::get('/lapor-kejadian/video-kecurangan', [LaporanKejadianController::class, 'videoKecurangan'])->name('lapor-kejadian.video-kecurangan');
    // Throttle: endpoint pencarian ini bisa diakses akun bersama LAPOR
    // (publik lewat QR code, bukan akun personal) — tanpa batas laju,
    // siapa pun yang memegang kredensial publik itu bisa scraping seluruh
    // isi kolom URAIAN RISIKO/PENYEBAB/OPD dari IRS/IRO secara berulang.
    Route::get('/lapor-kejadian/cari-risiko', [LaporanKejadianController::class, 'searchRisiko'])
        ->middleware('throttle:lapor-cari')
        ->name('lapor-kejadian.search-risiko');
    // Throttle: endpoint submit publik yg sama (akun bersama LAPOR via QR),
    // batasi laju submit spam/DoS tanpa mengubah alur/validasi pelaporan.
    Route::post('/lapor-kejadian', [LaporanKejadianController::class, 'store'])
        ->middleware('throttle:lapor-submit')
        ->name('lapor-kejadian.store');
    Route::get('/lapor-kejadian/rekap', [LaporanKejadianController::class, 'index'])->name('lapor-kejadian.index');
    Route::get('/lapor-kejadian/rekap/{laporanKejadianRisiko}/bukti/{media}', [LaporanKejadianController::class, 'unduhBukti'])->name('lapor-kejadian.bukti');
    Route::put('/lapor-kejadian/rekap/{laporanKejadian}/status', [LaporanKejadianController::class, 'updateStatus'])->name('lapor-kejadian.update-status');
    Route::put('/lapor-kejadian/rekap/{laporanKejadian}/opd', [LaporanKejadianController::class, 'updateOpd'])->name('lapor-kejadian.update-opd');
    Route::put('/lapor-kejadian/rekap/{laporanKejadian}/risiko-terdaftar', [LaporanKejadianController::class, 'updateRisikoTerdaftar'])->name('lapor-kejadian.update-risiko-terdaftar');
    Route::delete('/lapor-kejadian/rekap/{laporanKejadian}', [LaporanKejadianController::class, 'destroy'])->name('lapor-kejadian.destroy');
    Route::post('/lapor-kejadian/rekap/{laporanKejadian}/teruskan-isu', [IsuRisikoController::class, 'teruskan'])->name('lapor-kejadian.teruskan-isu');

    // Utilities > Storage — pemakaian disk dan penghapusan berkas yang aman
    // (Super Admin, dijaga di controller). Path-nya /penyimpanan, BUKAN
    // /storage: di produksi public/storage adalah symlink ke storage/app/public,
    // sehingga nginx menjawab /storage sebagai folder (403) sebelum sampai
    // ke Laravel.
    Route::get('/penyimpanan', [PenyimpananController::class, 'index'])->name('storage.index');
    Route::delete('/penyimpanan', [PenyimpananController::class, 'hapus'])->name('storage.hapus');

    // Utilities > Graphify — peta pengetahuan seluruh aplikasi. Menu ber-izin
    // 'graphify-view' (admin); controller menolak peran selain admin/super-admin.
    Route::get('/graphify', [GraphifyController::class, 'index'])->name('graphify.index');
    Route::get('/graphify/data', [GraphifyController::class, 'data'])->name('graphify.data');
    Route::post('/graphify/bangun', [GraphifyController::class, 'bangun'])->name('graphify.bangun');
    Route::get('/graphify/unduh/{jenis}', [GraphifyController::class, 'unduh'])->whereIn('jenis', ['json', 'laporan'])->name('graphify.unduh');
    Route::post('/penyimpanan/bersihkan-cache', [PenyimpananController::class, 'bersihkanCache'])->name('storage.bersihkan-cache');

    Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
    Route::post('/backup/run', [BackupController::class, 'run'])->name('backup.run');
    Route::get('/backup/download/{file}', [BackupController::class, 'download'])->name('backup.download');
    Route::delete('/backup/delete/{file}', [BackupController::class, 'delete'])->name('backup.delete');
    Route::post('/backup/git-push', [BackupController::class, 'gitPush'])->name('backup.git-push');
    Route::post('/backup/git-pull', [BackupController::class, 'gitPull'])->name('backup.git-pull');
    Route::get('/backup/git-periksa', [BackupController::class, 'gitPeriksa'])->name('backup.git-periksa');
    Route::post('/backup/kesehatan', [BackupController::class, 'periksaKesehatan'])->name('backup.kesehatan');
    Route::post('/backup/git-checkout-tag', [BackupController::class, 'checkoutTag'])->name('backup.git-checkout-tag');
    Route::post('/backup/git-sync-toggle', [BackupController::class, 'toggleGitSync'])->name('backup.git-sync-toggle');
    Route::post('/backup/import', [BackupController::class, 'importDatabase'])->name('backup.import');

    // Cadangan ke Google Drive — akun Google milik instansi, lihat CadanganDriveController.
    Route::post('/backup/drive/kredensial', [CadanganDriveController::class, 'simpanKredensial'])->name('backup.drive.kredensial');
    Route::get('/backup/drive/tautkan', [CadanganDriveController::class, 'tautkan'])->name('backup.drive.tautkan');
    Route::get('/backup/drive/callback', [CadanganDriveController::class, 'callback'])->name('backup.drive.callback');
    Route::post('/backup/drive/putus', [CadanganDriveController::class, 'putus'])->name('backup.drive.putus');
    Route::post('/backup/drive/unggah', [CadanganDriveController::class, 'unggah'])->name('backup.drive.unggah');
    Route::post('/backup/drive/{idBerkas}/pulihkan', [CadanganDriveController::class, 'pulihkan'])->name('backup.drive.pulihkan');
    Route::delete('/backup/drive/{idBerkas}', [CadanganDriveController::class, 'hapus'])->name('backup.drive.hapus');
    // Versi = tag git yang dipasangkan dengan snapshot database sepadan.
    // Snapshot-nya TIDAK PERNAH ikut ke GitHub (storage/app/private diabaikan
    // git), jadi hasil clone selalu berdatabase kosong untuk diisi sendiri.
    Route::post('/backup/versi', [BackupController::class, 'tandaiVersi'])->name('backup.versi.tandai');
    Route::get('/backup/versi/{tag}/unduh', [BackupController::class, 'unduhVersi'])->name('backup.versi.unduh');
    Route::post('/backup/versi/{tag}/pulihkan', [BackupController::class, 'pulihkanVersi'])->name('backup.versi.pulihkan');
    Route::get('/backup/excel', [RiskExcelController::class, 'index'])->name('backup.excel.index');
    Route::get('/backup/excel/export', [RiskExcelController::class, 'export'])->name('backup.excel.export');
    Route::get('/backup/excel/template', [RiskExcelController::class, 'template'])->name('backup.excel.template');
    Route::post('/backup/excel/import', [RiskExcelController::class, 'import'])->name('backup.excel.import');
    Route::post('/backup/excel/import-requests/{importRequest}/approve', [RiskExcelController::class, 'approve'])->name('backup.excel.import-requests.approve');
    Route::post('/backup/excel/import-requests/{importRequest}/reject', [RiskExcelController::class, 'reject'])->name('backup.excel.import-requests.reject');

    // Ekspor/Impor KRS Pemda + KRS PD + KRO PD (PIC OPD) — lihat
    // KrsPicExcelController utk pembeda lengkap dgn /backup/excel di atas.
    Route::get('/krs-excel', [KrsPicExcelController::class, 'index'])->name('krs-excel.index');
    Route::get('/krs-excel/export', [KrsPicExcelController::class, 'export'])->name('krs-excel.export');
    Route::get('/krs-excel/template', [KrsPicExcelController::class, 'template'])->name('krs-excel.template');
    Route::post('/krs-excel/import', [KrsPicExcelController::class, 'import'])->name('krs-excel.import');
    Route::post('/krs-excel/import-requests/{importRequest}/approve', [KrsPicExcelController::class, 'approve'])->name('krs-excel.import-requests.approve');
    Route::post('/krs-excel/import-requests/{importRequest}/reject', [KrsPicExcelController::class, 'reject'])->name('krs-excel.import-requests.reject');

    // Notifikasi in-app (lonceng kanan atas) — dipakai seluruh user, lihat
    // NotificationController.
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::get('/files', [UserFileController::class, 'index'])->name('files.index');
    Route::post('/files', [UserFileController::class, 'store'])->name('files.store');
    Route::delete('/files/{id}', [UserFileController::class, 'destroy'])->name('files.destroy');
    // Approval upload Folder Umum — admin/super-admin saja (ditegakkan di controller).
    Route::post('/files/{id}/approve', [UserFileController::class, 'approve'])->name('files.approve');
    Route::post('/files/{id}/reject', [UserFileController::class, 'reject'])->name('files.reject');
    // MediaFolderController hanya mengimplementasikan index/store/destroy.
    // 'index' sengaja TIDAK didaftarkan — method-nya sudah dihapus dari
    // MediaFolderController (digantikan UserFileController::index()),
    // mendaftarkannya akan melempar BadMethodCallException bila diakses.
    Route::resource('media', MediaFolderController::class)->only(['store', 'destroy']);
    // Data Umum per-PIC (header identitas + penanda tangan) untuk Form Cetak.
    Route::get('data-umum', [DataUmumController::class, 'index'])->name('data-umum.index');
    Route::post('data-umum', [DataUmumController::class, 'store'])->name('data-umum.store');

    // Tahun Penilaian aktif Pemda (sumber tunggal) — diubah dari kontrol
    // "Tahun Aktif" di halaman Data Umum/IRS_Pemda/IRS_PD/IRO_PD.
    Route::post('tahun-aktif', [TahunAktifController::class, 'update'])->name('tahun-aktif.update');

    // CEE (Control Environment Evaluation) — Lampiran 5 Form 1a/1b/1c Perdep
    // PPKD No.4/2019. Form Input dipakai akun bersama CEE_Survey (role
    // 'cee-survey', dibatasi RestrictCeeSurveyRole) atau admin/super-admin.
    Route::get('cee/1a', [CeeFormController::class, 'form1a'])->name('cee.form1a');
    Route::post('cee/1a', [CeeFormController::class, 'store1a'])->name('cee.form1a.store');
    Route::get('cee/1a/responden', [CeeFormController::class, 'jawabanResponden1a'])->name('cee.form1a.responden');
    Route::delete('cee/1a', [CeeFormController::class, 'destroy1a'])->name('cee.form1a.destroy');
    Route::get('cee/1b', [CeeFormController::class, 'form1b'])->name('cee.form1b');
    Route::post('cee/1b', [CeeFormController::class, 'store1b'])->name('cee.form1b.store');
    Route::put('cee/1b/{kelemahan}', [CeeFormController::class, 'update1b'])->name('cee.form1b.update');
    Route::delete('cee/1b/{kelemahan}', [CeeFormController::class, 'destroy1b'])->name('cee.form1b.destroy');
    Route::get('cee/1c', [CeeFormController::class, 'form1c'])->name('cee.form1c');
    Route::post('cee/1c', [CeeFormController::class, 'store1c'])->name('cee.form1c.store');
    Route::put('cee/1c/{simpulan}', [CeeFormController::class, 'update1c'])->name('cee.form1c.update');
    Route::delete('cee/1c/{simpulan}', [CeeFormController::class, 'destroy1c'])->name('cee.form1c.destroy');
    Route::get('cee/1d', [CeeFormController::class, 'form1d'])->name('cee.form1d');
    Route::post('cee/1d', [CeeFormController::class, 'store1d'])->name('cee.form1d.store');
    Route::put('cee/1d/{rtp}', [CeeFormController::class, 'update1d'])->name('cee.form1d.update');
    Route::delete('cee/1d/{rtp}', [CeeFormController::class, 'destroy1d'])->name('cee.form1d.destroy');

    // Kelola redaksi pertanyaan kuesioner CEE — admin/super-admin saja.
    Route::get('cee/pertanyaan', [CeePertanyaanController::class, 'index'])->name('cee.pertanyaan.index');
    Route::post('cee/pertanyaan', [CeePertanyaanController::class, 'store'])->name('cee.pertanyaan.store');
    Route::put('cee/pertanyaan/{pertanyaan}', [CeePertanyaanController::class, 'update'])->name('cee.pertanyaan.update');
    Route::delete('cee/pertanyaan/{pertanyaan}', [CeePertanyaanController::class, 'destroy'])->name('cee.pertanyaan.destroy');

    // Form Monitoring dan Evaluasi — Lampiran 5 Form 8/9/10 Perdep PPKD
    // No.4/2019, menu BARU di antara Form Input & Form Cetak. Form 8/9
    // berbagi endpoint simpan yg sama (satu RTP sumber = satu baris
    // MonitoringRtp, lihat MonitoringEvaluasiController::rtpGabungan()).
    Route::get('monitoring-evaluasi/8-9', [MonitoringEvaluasiController::class, 'form89'])->name('monitoring-evaluasi.form89');
    Route::post('monitoring-evaluasi/8-9', [MonitoringEvaluasiController::class, 'storeOrUpdate89'])->name('monitoring-evaluasi.form89.store');
    // Penyelarasan RTP agar tidak duplikatif (Perdep): kemiripan hanya
    // ditandai, dan pasangan yang sudah diperiksa manusia ditutup lewat sini.
    Route::post('monitoring-evaluasi/kemiripan/abaikan', [MonitoringEvaluasiController::class, 'abaikanKemiripan'])->name('monitoring-evaluasi.kemiripan.abaikan');
    Route::get('monitoring-evaluasi/10', [MonitoringEvaluasiController::class, 'form10'])->name('monitoring-evaluasi.form10');
    Route::post('monitoring-evaluasi/10', [MonitoringEvaluasiController::class, 'storeOrUpdate10'])->name('monitoring-evaluasi.form10.store');

    // Form Cetak > Semua Form: pratinjau tiap form; PDF tiap form diambil
    // dari rute /pdf masing-masing dan disatukan di peramban.
    Route::get('cetak/semua-form', [CetakSemuaFormController::class, 'index'])->name('cetak.semua.index');

    // Form Cetak CEE 1a/1b/1c (A4, read-only).
    Route::get('cetak/cee/1a', [CetakCeeController::class, 'cetak1a'])->name('cetak.cee.1a');
    Route::get('cetak/cee/1b', [CetakCeeController::class, 'cetak1b'])->name('cetak.cee.1b');
    Route::get('cetak/cee/1c', [CetakCeeController::class, 'cetak1c'])->name('cetak.cee.1c');
    Route::get('cetak/cee/1a/pdf', [CetakCeeController::class, 'pdf1a'])->name('cetak.cee.1a.pdf');
    Route::get('cetak/cee/1b/pdf', [CetakCeeController::class, 'pdf1b'])->name('cetak.cee.1b.pdf');
    Route::get('cetak/cee/1c/pdf', [CetakCeeController::class, 'pdf1c'])->name('cetak.cee.1c.pdf');

    // Form Cetak Risiko 2a/2b/2c — Penetapan Konteks Risiko (Strategis
    // Pemda / Strategis OPD / Operasional OPD), sesuai Form_I_a/I_b,
    // Form_II_a/I_b, Form_III_a/I_b Perdep PPKD No.4/2019 (A4, read-only).
    Route::get('cetak/risiko/2a', [CetakRisikoController::class, 'cetak2a'])->name('cetak.risiko.2a');
    Route::get('cetak/risiko/2b', [CetakRisikoController::class, 'cetak2b'])->name('cetak.risiko.2b');
    Route::get('cetak/risiko/2c', [CetakRisikoController::class, 'cetak2c'])->name('cetak.risiko.2c');
    Route::get('cetak/risiko/2a/pdf', [CetakRisikoController::class, 'pdf2a'])->name('cetak.risiko.2a.pdf');
    Route::get('cetak/risiko/2b/pdf', [CetakRisikoController::class, 'pdf2b'])->name('cetak.risiko.2b.pdf');
    Route::get('cetak/risiko/2c/pdf', [CetakRisikoController::class, 'pdf2c'])->name('cetak.risiko.2c.pdf');

    // Form Cetak Risiko 3a/3b/3c — Identifikasi Risiko (Strategis Pemda /
    // Strategis OPD / Operasional OPD), sesuai Lampiran 5 Form 3a/3b/3c
    // Perdep PPKD No.4/2019 (A4 landscape, read-only, TANPA blok TTD).
    Route::get('cetak/risiko/3a', [CetakRisikoController::class, 'cetak3a'])->name('cetak.risiko.3a');
    Route::get('cetak/risiko/3b', [CetakRisikoController::class, 'cetak3b'])->name('cetak.risiko.3b');
    Route::get('cetak/risiko/3c', [CetakRisikoController::class, 'cetak3c'])->name('cetak.risiko.3c');
    Route::get('cetak/risiko/3a/pdf', [CetakRisikoController::class, 'pdf3a'])->name('cetak.risiko.3a.pdf');
    Route::get('cetak/risiko/3b/pdf', [CetakRisikoController::class, 'pdf3b'])->name('cetak.risiko.3b.pdf');
    Route::get('cetak/risiko/3c/pdf', [CetakRisikoController::class, 'pdf3c'])->name('cetak.risiko.3c.pdf');

    // Form Cetak Risiko 4/5 — Hasil Analisis Risiko & Daftar Risiko
    // Prioritas, sesuai Lampiran 5 Form 4 & Form 5 Perdep PPKD No.4/2019 —
    // BEDA dari 2/3: menggabungkan SELURUH tingkat risiko (Strategis Pemda
    // + semua OPD) dalam satu halaman, TIDAK dibatasi per-OPD (lihat
    // CetakHasilAnalisisController).
    Route::get('cetak/risiko/4', [CetakHasilAnalisisController::class, 'cetak4'])->name('cetak.risiko.4');
    Route::get('cetak/risiko/4/pdf', [CetakHasilAnalisisController::class, 'pdf4'])->name('cetak.risiko.4.pdf');
    Route::get('cetak/risiko/5', [CetakHasilAnalisisController::class, 'cetak5'])->name('cetak.risiko.5');
    Route::get('cetak/risiko/5/pdf', [CetakHasilAnalisisController::class, 'pdf5'])->name('cetak.risiko.5.pdf');

    // Form Cetak Risiko 6/7 — RTP, sesuai Lampiran 5 Form 6 & Form 7 Perdep
    // PPKD No.4/2019. Form 6 (RTP atas CEE) PER-OPD spt Form 2/3 (wajib
    // opd_id); Form 7 (RTP atas Hasil Identifikasi Risiko) lintas-OPD spt
    // Form 4/5 (lihat CetakRtpController).
    Route::get('cetak/risiko/6', [CetakRtpController::class, 'cetak6'])->name('cetak.risiko.6');
    Route::get('cetak/risiko/6/pdf', [CetakRtpController::class, 'pdf6'])->name('cetak.risiko.6.pdf');
    Route::get('cetak/risiko/7', [CetakRtpController::class, 'cetak7'])->name('cetak.risiko.7');
    Route::get('cetak/risiko/7/pdf', [CetakRtpController::class, 'pdf7'])->name('cetak.risiko.7.pdf');

    // Form Cetak Monitoring & Evaluasi 8/9/10 — sesuai Lampiran 5 Perdep
    // PPKD No.4/2019, PER-OPD spt Form 6 (lihat CetakMonitoringEvaluasiController).
    // Struktur pengelolaan Risiko (Perdep Lampiran 2) — halaman cetak
    // sekaligus tempat menyuntingnya. Susunannya tersimpan sebagai data supaya
    // dapat dirujuk aplikasi, bukan sekadar naskah yang dicetak.
    Route::get('cetak/struktur-pengelolaan-risiko', [CetakStrukturPengelolaController::class, 'index'])->name('cetak.struktur.index');
    Route::get('cetak/struktur-pengelolaan-risiko/pdf', [CetakStrukturPengelolaController::class, 'pdf'])->name('cetak.struktur.pdf');
    Route::post('cetak/struktur-pengelolaan-risiko', [CetakStrukturPengelolaController::class, 'store'])->name('cetak.struktur.store');
    Route::post('cetak/struktur-pengelolaan-risiko/salin', [CetakStrukturPengelolaController::class, 'salinDariTahunLalu'])->name('cetak.struktur.salin');
    Route::put('cetak/struktur-pengelolaan-risiko/{struktur}', [CetakStrukturPengelolaController::class, 'update'])->name('cetak.struktur.update');
    Route::delete('cetak/struktur-pengelolaan-risiko/{struktur}', [CetakStrukturPengelolaController::class, 'destroy'])->name('cetak.struktur.destroy');
    Route::get('cetak/monitoring-evaluasi/8', [CetakMonitoringEvaluasiController::class, 'cetak8'])->name('cetak.monev.8');
    Route::get('cetak/monitoring-evaluasi/8/pdf', [CetakMonitoringEvaluasiController::class, 'pdf8'])->name('cetak.monev.8.pdf');
    Route::get('cetak/monitoring-evaluasi/9', [CetakMonitoringEvaluasiController::class, 'cetak9'])->name('cetak.monev.9');
    Route::get('cetak/monitoring-evaluasi/9/pdf', [CetakMonitoringEvaluasiController::class, 'pdf9'])->name('cetak.monev.9.pdf');
    Route::get('cetak/monitoring-evaluasi/10', [CetakMonitoringEvaluasiController::class, 'cetak10'])->name('cetak.monev.10');
    Route::get('cetak/monitoring-evaluasi/10/pdf', [CetakMonitoringEvaluasiController::class, 'pdf10'])->name('cetak.monev.10.pdf');

    // Form Cetak Laporan 11/12/13 — Bab IV Pelaporan & Lampiran 7 Perdep
    // PPKD No.4/2019 (lihat CetakLaporanController).
    Route::get('cetak/laporan/1', [CetakLaporanController::class, 'cetak1'])->name('cetak.laporan.1');
    Route::get('cetak/laporan/1/pdf', [CetakLaporanController::class, 'pdf1'])->name('cetak.laporan.1.pdf');
    Route::post('cetak/laporan/1/narasi', [CetakLaporanController::class, 'simpanNarasi1'])->name('cetak.laporan.1.narasi');
    Route::get('cetak/laporan/2', [CetakLaporanController::class, 'cetak2'])->name('cetak.laporan.2');
    Route::get('cetak/laporan/2/pdf', [CetakLaporanController::class, 'pdf2'])->name('cetak.laporan.2.pdf');
    Route::post('cetak/laporan/2/narasi', [CetakLaporanController::class, 'simpanNarasi2'])->name('cetak.laporan.2.narasi');
    Route::get('cetak/laporan/3', [CetakLaporanController::class, 'cetak3'])->name('cetak.laporan.3');
    Route::get('cetak/laporan/3/pdf', [CetakLaporanController::class, 'pdf3'])->name('cetak.laporan.3.pdf');
    Route::post('cetak/laporan/3/narasi', [CetakLaporanController::class, 'simpanNarasi3'])->name('cetak.laporan.3.narasi');
    // Laporan 14 — pembinaan Komite Pengelolaan Risiko, SEMESTERAN dan
    // tahunan sesuai tugas ketiga Komite pada Perdep halaman berlabel 148.
    Route::get('cetak/laporan/4', [CetakLaporanController::class, 'cetak4'])->name('cetak.laporan.4');
    Route::get('cetak/laporan/4/pdf', [CetakLaporanController::class, 'pdf4'])->name('cetak.laporan.4.pdf');
    Route::post('cetak/laporan/4/narasi', [CetakLaporanController::class, 'simpanNarasi4'])->name('cetak.laporan.4.narasi');

    // Sunting langsung dari pratinjau Form Cetak: satu sel = satu kolom data
    // asal (lihat SuntingCetakService untuk kolom yang boleh disunting).
    Route::post('cetak/sunting', [SuntingCetakController::class, 'simpan'])->name('cetak.sunting');

    // Edit manual isian TTD (tempat/tanggal/jabatan/nama) langsung dari
    // halaman Form Cetak — menyimpan permanen ke Data Umum terkait.
    Route::patch('cetak/risiko/ttd/{dataUmum}', [CetakRisikoController::class, 'updateTtd'])->name('cetak.risiko.ttd.update');
    // Edit kolom penandatangan[] (Sekretaris/Kepala Bidang dkk) langsung dari
    // Form Cetak 6/7 — dua arah dgn menu Data Umum (lihat DataUmumController).
    Route::patch('data-umum/{dataUmum}/penandatangan', [DataUmumController::class, 'updatePenandatangan'])->name('data-umum.penandatangan.update');

    Route::get('krs_irs_pemda', [KaeresController::class, 'index'])->name('krs_irs_pemda.index');
    Route::get('krs_irs_pemda_visualisasi', [KaeresController::class, 'visualization'])->name('krs_irs_pemda.visualization');
    Route::get('krs_irs_pemda_visualisasi/embed', [KaeresController::class, 'visualizationEmbed'])->name('krs_irs_pemda.visualization.embed');
    Route::get('krs_pemda', [KrsPemdaController::class, 'index'])->name('krs_pemda.index');
    Route::post('krs_pemda', [KrsPemdaController::class, 'store'])->name('krs_pemda.store');
    Route::put('krs_pemda/{krs_pemda}', [KrsPemdaController::class, 'update'])->name('krs_pemda.update');
    // Edit satu NODE non-leaf (Visi/Misi/Tujuan/Sasaran) sekaligus: meng-update
    // SELURUH baris flat yang membentuk node itu, bukan satu baris — supaya node
    // tidak pecah jadi dua saat teksnya diubah.
    Route::put('krs_pemda_node/update', [KrsPemdaController::class, 'updateNode'])->name('krs_pemda.update_node');
    // Hapus satu NODE non-leaf beserta SELURUH baris/anak di bawahnya.
    Route::delete('krs_pemda_node/delete', [KrsPemdaController::class, 'deleteNode'])->name('krs_pemda.delete_node');
    Route::delete('krs_pemda/{krs_pemda}', [KrsPemdaController::class, 'destroy'])->name('krs_pemda.destroy');
    Route::post('krs_pemda/isu-risiko', [IsuRisikoController::class, 'store'])->defaults('tingkat', 'pemda')->name('krs_pemda.isu-risiko.store');
    Route::put('krs_pemda/isu-risiko/{isuRisiko}', [IsuRisikoController::class, 'update'])->defaults('tingkat', 'pemda')->name('krs_pemda.isu-risiko.update');
    Route::delete('krs_pemda/isu-risiko/{isuRisiko}', [IsuRisikoController::class, 'destroy'])->defaults('tingkat', 'pemda')->name('krs_pemda.isu-risiko.destroy');
    Route::get('irs_pemda', [IrsPemdaController::class, 'index'])->name('irs_pemda.index');
    Route::post('irs_pemda', [IrsPemdaController::class, 'store'])->name('irs_pemda.store');
    Route::put('irs_pemda/{irs_pemda}', [IrsPemdaController::class, 'update'])->name('irs_pemda.update');
    Route::delete('irs_pemda/{irs_pemda}', [IrsPemdaController::class, 'destroy'])->name('irs_pemda.destroy');

    // Risiko Strategis PD (Perangkat Daerah) — analog Risiko Strategis
    // Pemda, dasarnya Renstra OPD (bukan RPJMD), dengan hierarki lebih
    // dalam (Kegiatan, SubKegiatan) di bawah Program.
    Route::get('krs_irs_pd', [KaeresPdController::class, 'index'])->name('krs_irs_pd.index');
    Route::get('krs_irs_pd_visualisasi', [KaeresPdController::class, 'visualization'])->name('krs_irs_pd.visualization');
    Route::get('krs_irs_pd_visualisasi/embed', [KaeresPdController::class, 'visualizationEmbed'])->name('krs_irs_pd.visualization.embed');
    Route::get('krs_pd', [KrsPdController::class, 'index'])->name('krs_pd.index');
    Route::post('krs_pd', [KrsPdController::class, 'store'])->name('krs_pd.store');
    Route::put('krs_pd/{krs_pd}', [KrsPdController::class, 'update'])->name('krs_pd.update');
    Route::put('krs_pd_node/update', [KrsPdController::class, 'updateNode'])->name('krs_pd.update_node');
    Route::delete('krs_pd_node/delete', [KrsPdController::class, 'deleteNode'])->name('krs_pd.delete_node');
    Route::delete('krs_pd/{krs_pd}', [KrsPdController::class, 'destroy'])->name('krs_pd.destroy');
    Route::post('krs_pd/isu-risiko', [IsuRisikoController::class, 'store'])->defaults('tingkat', 'pd')->name('krs_pd.isu-risiko.store');
    Route::put('krs_pd/isu-risiko/{isuRisiko}', [IsuRisikoController::class, 'update'])->defaults('tingkat', 'pd')->name('krs_pd.isu-risiko.update');
    Route::delete('krs_pd/isu-risiko/{isuRisiko}', [IsuRisikoController::class, 'destroy'])->defaults('tingkat', 'pd')->name('krs_pd.isu-risiko.destroy');
    Route::get('irs_pd', [IrsPdController::class, 'index'])->name('irs_pd.index');
    Route::post('irs_pd', [IrsPdController::class, 'store'])->name('irs_pd.store');
    Route::put('irs_pd/{irs_pd}', [IrsPdController::class, 'update'])->name('irs_pd.update');
    Route::delete('irs_pd/{irs_pd}', [IrsPdController::class, 'destroy'])->name('irs_pd.destroy');

    // Risiko Operasional PD (Level III) — analog Risiko Strategis PD, dasarnya
    // Renja/RKA Perangkat Daerah (bukan Renstra), dengan hierarki KRO_PD tetap
    // berakar ke Sasaran Renstra (dari KRS_PD). IRO_PD merujuk ke Kegiatan PD
    // (bukan Sasaran/SubKegiatan) sesuai Perdep PPKD No.4/2019 BPKP.
    Route::get('kro_iro_pd', [KaeresRoController::class, 'index'])->name('kro_iro_pd.index');
    Route::get('kro_iro_pd_visualisasi', [KaeresRoController::class, 'visualization'])->name('kro_iro_pd.visualization');
    Route::get('kro_iro_pd_visualisasi/embed', [KaeresRoController::class, 'visualizationEmbed'])->name('kro_iro_pd.visualization.embed');
    Route::get('kro_pd', [KroPdController::class, 'index'])->name('kro_pd.index');
    Route::post('kro_pd', [KroPdController::class, 'store'])->name('kro_pd.store');
    Route::put('kro_pd/{kro_pd}', [KroPdController::class, 'update'])->name('kro_pd.update');
    Route::put('kro_pd_node/update', [KroPdController::class, 'updateNode'])->name('kro_pd.update_node');
    Route::delete('kro_pd_node/delete', [KroPdController::class, 'deleteNode'])->name('kro_pd.delete_node');
    Route::delete('kro_pd/{kro_pd}', [KroPdController::class, 'destroy'])->name('kro_pd.destroy');
    Route::post('kro_pd/import-from-krs-pd', [KroPdController::class, 'importFromKrsPd'])->name('kro_pd.import_from_krs_pd');
    Route::post('kro_pd/isu-risiko', [IsuRisikoController::class, 'store'])->defaults('tingkat', 'kro')->name('kro_pd.isu-risiko.store');
    Route::put('kro_pd/isu-risiko/{isuRisiko}', [IsuRisikoController::class, 'update'])->defaults('tingkat', 'kro')->name('kro_pd.isu-risiko.update');
    Route::delete('kro_pd/isu-risiko/{isuRisiko}', [IsuRisikoController::class, 'destroy'])->defaults('tingkat', 'kro')->name('kro_pd.isu-risiko.destroy');
    Route::get('iro_pd', [IroPdController::class, 'index'])->name('iro_pd.index');
    Route::post('iro_pd', [IroPdController::class, 'store'])->name('iro_pd.store');
    Route::put('iro_pd/{iro_pd}', [IroPdController::class, 'update'])->name('iro_pd.update');
    Route::delete('iro_pd/{iro_pd}', [IroPdController::class, 'destroy'])->name('iro_pd.destroy');
    Route::get('data-risiko-gabungan', [DataRisikoGabunganController::class, 'index'])->name('data_risiko_gabungan.index');

    // Satu-satunya jalur mengunduh/melihat ISI file media (File Manager &
    // Bukti Dukung Risiko) — disk MEDIA_DISK='local' (privat, tidak
    // ter-mount ke /storage publik), lihat MediaDownloadController utk
    // alasan keamanan lengkap.
    Route::get('media/{media}/download', MediaDownloadController::class)->name('media.download');

    // Bukti dukung existing control (IRS Pemda/IRS PD/IRO PD) — file
    // tersimpan lewat media User yg sama dgn Utilities > File Manager.
    Route::get('risk-evidence/{type}/{id}', [RiskEvidenceController::class, 'index'])->name('risk-evidence.index');
    Route::post('risk-evidence/{type}/{id}', [RiskEvidenceController::class, 'store'])->name('risk-evidence.store');
    Route::delete('risk-evidence/{type}/{id}/{mediaId}', [RiskEvidenceController::class, 'destroy'])->name('risk-evidence.destroy');
});

// PKPT Berbasis Risiko (Miscellaneous > PKPT Berbasis Risiko) — berkas rute
// terpisah. Modul itu sengaja tidak mengubah berkas MR Kabar mana pun; baris
// ini satu-satunya sentuhan yang dibutuhkannya di sini.
require __DIR__.'/pkpt.php';

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

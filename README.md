# MR Kabar

**Digitalisasi Manajemen Risiko Sektor Publik** — aplikasi web untuk mendukung pengelolaan risiko pemerintah daerah sesuai **Peraturan Deputi Bidang Pengawasan Penyelenggaraan Keuangan Daerah (PPKD) BPKP No. 4 Tahun 2019** tentang Pedoman Pengelolaan Risiko pada Pemerintah Daerah.

> *"Risiko TerKabar, Daerah Terjaga"*

---

## Tentang MR Kabar

Sebelum MR Kabar, proses identifikasi risiko strategis maupun operasional di lingkungan Perangkat Daerah (OPD) biasanya dikerjakan lewat berkas Excel/Word terpisah per OPD — rawan hilang, sulit direkap lintas-OPD, dan tanpa jejak audit yang jelas siapa mengisi apa dan kapan.

MR Kabar menggantikan proses manual tersebut dengan aplikasi web terpusat yang:

- Menstandarkan struktur data sesuai Perdep PPKD No. 4/2019 (field wajib, kode risiko, alur 5 tahap proses pengelolaan risiko).
- Menjaga keterkaitan hierarkis **Visi → Misi → Tujuan → Sasaran → Program/Kegiatan → Risiko** secara otomatis.
- Merekam siapa mengisi/mengubah apa dan kapan (audit trail), termasuk histori hapus/pulihkan data (soft delete).
- Menghasilkan visualisasi hierarki (diagram pohon) dan laporan cetak siap tanda tangan.
- Membatasi akses data sesuai kepemilikan OPD — setiap PIC hanya melihat/mengelola data OPD-nya sendiri.

Aplikasi ini mencakup tiga tingkatan risiko sesuai Perdep PPKD: **Risiko Strategis Pemda**, **Risiko Strategis Perangkat Daerah**, dan **Risiko Operasional Perangkat Daerah** — beserta penilaian **Lingkungan Pengendalian (CEE / Control Environment Evaluation)** yang menjadi fondasi sebelum penilaian risiko itu sendiri.

---

## Fitur Utama

### Manajemen Risiko (sesuai Perdep PPKD No. 4/2019)
- **KRS/IRS Pemda** — Kertas Rencana Strategis & Identifikasi Risiko tingkat Pemerintah Daerah.
- **KRS/IRS Perangkat Daerah** — untuk risiko strategis tingkat OPD (Renstra).
- **KRO/IRO Perangkat Daerah** — untuk risiko operasional tingkat Kegiatan (Renja/RKA), dengan opsi impor struktur langsung dari data KRS PD.
- **Data Risiko (IRS dan IRO) — Gabungan** — satu halaman read-only yang menampilkan ketiga tabel Identifikasi Risiko (Strategis Pemda/PD, Operasional PD) sekaligus, dengan pencarian lintas-tabel, pemilih Tahun Dinilai Risiko (bawaan Tahun Aktif), dan tombol "Lihat Data" langsung ke Form Input aslinya.
- **Klasifikasi Sumber Penyebab Risiko** — kategori Internal (7M+1E: Man/Machine/Method/Material/Money/Management/Measurement/Environment) dan Eksternal (PESTLE: Political/Economic/Social/Technological/Legal/Environmental), dengan badge warna berbeda per kategori di form input maupun laporan cetak.
- **Visualisasi Hierarki** — diagram pohon interaktif yang menggabungkan struktur rencana strategis dengan risiko yang tertaut di setiap levelnya. Saat sebuah tahun dipilih, kerangka KRS/KRO tetap tampil utuh dan hanya node risiko yang disaring, sehingga terlihat bagian rencana mana yang belum terikat risiko; kerangka KRO mengikuti tahun Renja-nya. Kotak diagram setinggi layar dan halamannya dapat digulir.
- **Isu, Masalah & Kejadian** — panel di samping pencarian I_a/II_a/III_a berisi bahan identifikasi risiko per OPD.
- **Draf formulir risiko di sistem** — isian IRS/IRO tidak hilang bila penyimpanan gagal.
- **Perhitungan otomatis** Skala Risiko dan Prioritas dari matriks analisis risiko 5×5. Skala dibaca dari tabel peringkat 1–25, **bukan hasil perkalian** kedua sumbu — mengikuti Perdep yang membobot Dampak lebih berat daripada Kemungkinan (Dampak 5 × Kemungkinan 1 = 20, sedangkan Dampak 1 × Kemungkinan 5 = 9). Termasuk siklus 4-skor (Inheren → Residual → Target → Aktual).
- **Batas Selera Risiko pada Peta Risiko** — garis putus-putus bertangga yang memisahkan sel di dalam dan di luar selera. Letaknya diturunkan dari penanda level risiko di Keterangan Pendukung, sehingga bergeser sendiri saat seleranya diubah; bentuknya bertangga, bukan lurus, karena mengikuti peringkat 1–25 yang tidak simetris.
- **Penyaring Periode dan Tahun Penilaian** — KRS Pemda dan KRS PD disekat **Periode Penilaian** (mengikuti RPJMD/Renstra yang lima tahunan), KRO PD dan seluruh formulir risiko disekat **Tahun Penilaian** (mengikuti Renja/DPA yang tahunan). Keduanya terpisah dari Tahun Aktif, sehingga membaca tahun lalu tidak mengubah tahun berjalan bagi perangkat daerah lain.
- **Penyaring Perangkat Daerah** pada seluruh halaman konteks dan risiko, disaring di server berdasarkan pemilik barisnya — bukan pencocokan teks, yang ejaannya berbeda-beda antar pengisi.
- **Struktur kode risiko otomatis** mengikuti format `[JENIS].[TAHUN].[URUSAN].[OPD].[NOMOR URUT]`.
- **Form Monitoring & Evaluasi** — pencatatan rencana/realisasi pengkomunikasian dan pemantauan atas Rencana Tindak Pengendalian (Form 8/9), serta pencatatan kejadian risiko nyata di lapangan (Form 10).
- **Sunting di pratinjau cetak** — sel Form 1b, 1c, 3a–3c, dan 4–10 dapat disunting langsung di pratinjau dan tersimpan ke data asalnya; kolom hitungan tetap terkunci.
- **Form Cetak Laporan Berjenjang** — Laporan Pelaksanaan Penilaian Risiko, Laporan Berkala Pengelolaan Risiko per triwulan, dan Laporan Pemantauan Unit Kepatuhan (Form 11/12/13), sesuai Bab IV Pelaporan Perdep.

### Risiko 100 Program Bupati
- Memetakan risiko yang teridentifikasi (IRS Pemda/IRS PD/IRO PD) terhadap 100 Program Pembangunan Bupati (Tabel 3.7 RPJM), dikelompokkan per Misi RPJMD.
- Visi & Misi diambil langsung (live) dari data KRS Pemda — tidak diduplikasi manual.
- Deteksi risiko yang mengganggu lebih dari satu program sekaligus, dengan navigasi cepat lompat-dan-sorot antar-program.
- Kaitan risiko-program dapat ditambah/dilepas langsung dari halaman ini (soft delete, dapat dipulihkan), serta versi cetak/PDF siap tanda tangan Bupati.

### CEE (Control Environment Evaluation)
- Kuesioner persepsi 8 unsur lingkungan pengendalian (37 pertanyaan baku, skala 1–4, multi-responden dengan perhitungan modus otomatis).
- Pencatatan temuan kelemahan berdasarkan reviu dokumen (LHP, dsb).
- Simpulan akhir per unsur, siap dicetak sebagai laporan PDF bertanda tangan. Cetak 1a tetap A4 tegak: lebih dari 12 responden dipecah per blok.
- Responden boleh anonim; status pengisian tiap OPD diukur per form, dan widget CEE di Dashboard merangkum 1a–1d per unsur.

### Lapor Kejadian Risiko
- Form pelaporan publik (dapat diakses via QR code) untuk melaporkan kejadian risiko yang sedang/telah terjadi di lapangan.
- Dua mode: mengaitkan ke risiko yang sudah terdaftar, atau melaporkan kejadian baru.
- Notifikasi otomatis ke PIC OPD terkait dan Admin/Super Admin, dengan alur tindak lanjut (Baru → Diverifikasi → Ditindaklanjuti → Selesai).

### Manajemen Pengguna & Akses
- Role & permission berjenjang (Spatie Laravel Permission) — Admin, Super Admin, PIC per-OPD, dan akun bersama untuk pengisian kolaboratif (CEE, Lapor Kejadian Risiko).
- **Peran Peninjau (eksekutif)** untuk pimpinan/pemangku kepentingan: melihat seluruh data lintas-OPD persis seperti Admin, tetapi tidak dapat menambah/mengubah/menghapus apa pun. Larangan menulis ditegakkan satu middleware global, sehingga fitur baru otomatis ikut terkunci tanpa perlu didaftarkan satu per satu. Area khusus Super Admin (Permissions, Roles, Menu Manager, Backup DB, Audit Log) tetap tertutup.
- Menu dinamis berbasis role dengan drag-and-drop pengaturan urutan/nesting. Sidebar biru tua dengan kartu berbeda per tingkat menu, sorot kuning saat kursor di atas menu, latar kuning untuk halaman yang terbuka, dan kotak Cari menu (Ctrl + K) di puncaknya.
- **Data Umum** per OPD dengan panel status pengisian seluruh OPD (Lengkap, Proses, Belum isi) untuk Admin.
- **Akun demo** hanya-baca dan akun bersama (CEE_Survey, LAPOR) yang keluar otomatis setelah mengirim.
- Kepemilikan data per-OPD — data risiko satu OPD tidak terlihat/dapat diubah OPD lain.

### Utilitas Pendukung
- **File Manager** — folder pribadi per pengguna + Folder Umum (berbagi lintas-OPD) dengan alur persetujuan unggahan.
- **Data Terhapus (Trash)** — semua penghapusan data risiko bersifat *soft delete*, dapat dipulihkan kapan saja.
- **Audit Log** — jejak aktivitas pengguna di seluruh aplikasi.
- **Backup Database** — otomatis & manual, dengan pembersihan backup lama terjadwal.
- **Form Cetak** — dokumen siap tanda tangan (PDF) untuk CEE maupun laporan risiko, dihasilkan lewat Browsershot (rendering Chromium dari komponen React yang sama dengan tampilan web).
- **Panduan Aplikasi** — dokumentasi interaktif lengkap dengan diagram alur, tabel, dan visualisasi struktur, termasuk versi publik yang bisa diakses siapa saja tanpa login lewat halaman Masuk.
- **Video Edukasi** — tiga video yang juga dapat ditonton tanpa login di halaman publik /edukasi: "Berlayar dengan Peta Risiko" (±18 menit, animasi paper cut, lima tahap Perdep PPKD No.4/2019), "Bunyikan Lonceng" (±14 menit, mengenali dan melaporkan dugaan kecurangan), dan tutorial aplikasi (±40 menit, 13 bab). Daftar bab dapat diklik, subtitle dapat dimatikan, dan berkas MP4 lengkap dapat diunduh untuk sosialisasi luring. Narasi, musik, dan efek suara diatur keseimbangannya dari App Settings tanpa render ulang.
- **Pre-Test dan Post-Test** — 25 soal per tes dengan film layar tayang, jawaban lewat ponsel peserta, dan analisis hasil.

---

## Tampilan Aplikasi

| Dashboard — ringkasan & jadwal penilaian | Dashboard — Peta Risiko & batas Selera Risiko |
| --- | --- |
| ![Dashboard Light](screenshots/dashboard-light.png) | ![Dashboard Dark](screenshots/dashboard-dark.png) |

Sebagian besar widget Dasbor dapat ditelusuri: sel Peta Risiko membuka daftar risiko di dalamnya lalu rincian tiap risiko, batang Progres Tahapan membuka rincian tujuh tahap sampai tautan ke formulir yang belum terisi, dan baris Ranking Eksposur membuka Data Risiko gabungan milik perangkat daerah tersebut.

| Identifikasi Risiko (IRS Pemda) | Panduan Aplikasi |
| --- | --- |
| ![IRS Pemda](screenshots/irs-pemda.png) | ![Panduan](screenshots/panduan.png) |

**Form Cetak** (dokumen siap tanda tangan, dihasilkan via Browsershot)

![Form Cetak](screenshots/form-cetak.png)

**Lapor Kejadian Risiko** (form pelaporan publik via QR code, dengan klasifikasi penyebab 7M+1E)

![Lapor Kejadian Risiko](screenshots/lapor-kejadian.png)

**Visualisasi Hierarki** (diagram pohon interaktif Visi → Misi → Tujuan → Sasaran → Program → Risiko)

![Visualisasi Hierarki](screenshots/visualisasi-hierarki.png)

**Risiko 100 Program Bupati** (peta risiko terhadap 100 Program Pembangunan Bupati, dikelompokkan per Misi RPJMD)

![Risiko 100 Program Bupati](screenshots/program-bupati-risiko.png)

---

## Tech Stack

| Area              | Teknologi                                  |
| ----------------- | ------------------------------------------- |
| Backend           | Laravel 12 (PHP 8.2+)                       |
| Frontend          | React 19 + Inertia.js + TypeScript          |
| UI Components     | ShadCN UI + TailwindCSS                     |
| Kontrol Akses     | Spatie Laravel Permission                   |
| Manajemen File     | Spatie Media Library                        |
| PDF/Cetak         | Browsershot (Puppeteer/Chromium)            |
| Database          | MySQL / MariaDB                             |

---

## Instalasi (Pengembangan Lokal)

Pengembangan lokal memakai **Laravel Herd** (PHP 8.4) dengan MySQL, bukan
`php artisan serve`. Pasang Git LFS lebih dulu (`git lfs install`, sekali per
komputer) supaya berkas video ikut terunduh.

```bash
# Clone ke dalam folder situs Herd (bawaan: %USERPROFILE%\Herd)
git clone https://github.com/mattwild75/MR-Kabar.git mrkabar
cd mrkabar

# Backend
composer install
cp .env.example .env
php artisan key:generate

# Isi di .env: APP_URL=https://mrkabar.test, kredensial database,
# LAPOR_ACCOUNT_PASSWORD dan CEE_SURVEY_ACCOUNT_PASSWORD, lalu:
php artisan migrate --seed
php artisan db:seed --class=CeeSeeder
php artisan db:seed --class=LaporanKejadianSeeder

# Frontend
npm install
npm run build   # atau `npm run dev` untuk mode pengembangan
```

Di Herd, folder `mrkabar` otomatis tersaji sebagai `mrkabar.test`; aktifkan
**Secure** pada situs itu supaya terbuka lewat `https://mrkabar.test`, sama
dengan `APP_URL`.

> **Akun pertama:** `migrate --seed` pada basis data kosong membuat satu akun
> `superadmin` (peran super-admin) dengan sandi sementara yang dicetak **satu
> kali** di terminal. Catat, masuk, lalu ganti sandinya. Super-admin wajib
> memasang dua faktor pada masuk pertama (lihat [docs/DUA_FAKTOR.md](docs/DUA_FAKTOR.md)).
> `CeeSeeder` dan `LaporanKejadianSeeder` membuat akun bersama `CEE_Survey` dan
> `LAPOR` yang dipakai lewat QR code; sandinya diambil dari `.env` saat akun
> dibuat.

> **Halaman putih di lokal:** `npm run dev` menulis `public/hot` berisi alamat server dev Vite dan menghapusnya saat berhenti dengan wajar. Bila prosesnya dimatikan paksa (terminal ditutup, editor dimuat ulang), berkas itu tertinggal dan setiap halaman tampil putih. Di lingkungan `local`, aplikasi memeriksa server yang ditunjuk `public/hot` dan menghapus berkas itu bila server tidak menjawab (`App\Support\PembersihHotVite`), sehingga halaman kembali memakai hasil `npm run build`. Jalankan `npm run build` sesekali supaya hasil build tidak tertinggal dari kode.

> **Catatan keamanan:** file `.env` tidak disertakan dalam repository (lihat `.gitignore`). Isi setiap variabel kredensial (database, mail, dsb.) sesuai lingkungan Anda sendiri — jangan pernah meng-commit `.env` yang berisi kredensial nyata.

---

## Pemasangan di Server (Live)

Langkah di atas hanya untuk pengembangan lokal. Pemasangan ke server sungguhan
punya beberapa syarat yang tidak muncul di lokal — Git LFS untuk berkas video,
cron untuk penjadwal tugas berkala, Chromium untuk cetak PDF, dan sandi akun
bersama yang harus sinkron antara `.env` dan basis data.

| Dokumen | Isinya |
|---|---|
| [docs/CHECKLIST_GO_LIVE.md](docs/CHECKLIST_GO_LIVE.md) | Urutan pemasangan, langkah tiap deploy, dan lima pemeriksaan sesudahnya |
| [docs/PENJADWAL_SERVER.md](docs/PENJADWAL_SERVER.md) | Memasang cron / Task Scheduler untuk `schedule:run` |
| [docs/PANDUAN_LIVE_WORKER.md](docs/PANDUAN_LIVE_WORKER.md) | Demo lewat tunnel & mengaktifkan queue worker |

---

## Lisensi

Proyek internal untuk mendukung pengelolaan risiko sektor publik. Hubungi pengelola repository untuk pertanyaan terkait penggunaan atau kontribusi.

---

Dikembangkan untuk mendukung implementasi manajemen risiko pemerintah daerah sesuai Perdep PPKD No. 4 Tahun 2019.

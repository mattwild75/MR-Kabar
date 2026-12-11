# Autentikasi Dua Faktor

Lapisan kedua saat masuk untuk akun berakses tertinggi: selain kata sandi,
diminta enam angka yang berubah tiap 30 detik dari aplikasi pengotentikasi di
ponsel (Google Authenticator, Authy, atau yang sejenis).

## Siapa yang wajib

Bakunya hanya peran `super-admin`. Daftarnya dibaca
[`config/mrkabar.php`](../config/mrkabar.php) pada `dua_faktor.peran_wajib`
dari `DUA_FAKTOR_PERAN_WAJIB` di `.env`, dipisah koma; bila kunci itu tidak
ada, berlaku `super-admin`.

Sampai 13 November 2026 `admin` ikut wajib. Kewajibannya dilepas karena akun
`admin` belum dipegang orang tertentu, sehingga belum ada ponsel yang bisa
memegang kodenya. Begitu pemegangnya ditetapkan, nyalakan lagi:

```env
DUA_FAKTOR_PERAN_WAJIB=super-admin,admin
```

lalu `php artisan optimize` supaya nilai barunya terbaca. Periksa isinya
sesudah mengubah: satu salah ketik nama peran membuat peran itu lolos dari
lapisan kedua tanpa pesan galat apa pun.

```bash
php artisan tinker --execute='echo implode(",", config("mrkabar.dua_faktor.peran_wajib")).PHP_EOL;'
```

Pada pemasangan baru, akun pertama yang dibuat `db:seed` (username
`superadmin`) sudah berperan `super-admin`, sehingga ia dipantulkan ke halaman
pemasangan dua faktor pada masuk pertama.

Peran yang tidak tercantum — PIC perangkat daerah, peninjau, akun bersama
LAPOR dan CEE_Survey, dan `admin` selama belum dinyalakan lagi — tidak
terkena. Mereka boleh memasangnya sendiri kalau mau, dan boleh mencabutnya
sendiri; yang wajib tidak boleh mencabut sendiri.

## Kenapa TOTP, bukan SMS

Tidak ada yang dikirim ke ponsel. Tak ada pulsa, tak ada jaringan, tak ada
nomor yang bisa dibajak lewat penggantian kartu. Ponsel dalam mode pesawat
pun tetap menghasilkan kode yang benar, karena satu-satunya bahan yang
dibutuhkan adalah kunci rahasia dan jam.

## Cara memasang

Halaman **Pengaturan Profil** (`/settings/profile`), bagian *Autentikasi Dua
Faktor*. Akun berperan wajib yang belum memasangnya akan dipantulkan ke sana
setiap kali mencoba membuka menu lain.

1. Tekan **Aktifkan** — kode QR muncul. Kuncinya **belum** tersimpan di
   server pada tahap ini.
2. Pindai QR-nya dengan aplikasi pengotentikasi. Kalau kamera bermasalah,
   kunci teksnya tercetak di sebelah QR dan bisa diketik manual.
3. Ketik enam angka yang muncul, tekan **Sahkan dan aktifkan**.
4. **Sepuluh kode pemulihan ditampilkan. Cetak atau catat sekarang.**

Langkah 4 bukan formalitas — baca bagian berikutnya.

## Kode pemulihan

Sepuluh kode sekali pakai, ditampilkan **satu kali** tepat sesudah pemasangan.
Sesudah itu ia tersimpan terenkripsi dan tidak ada jalan menampilkannya lagi
selain membuat yang baru, yang menghanguskan seluruh kode lama.

Simpan **terpisah dari ponsel**. Lembar kode yang terselip di sarung ponsel
yang sama tidak menolong apa pun saat ponselnya tertinggal di angkutan umum.

Tiap kode hangus begitu dipakai. Sisanya terlihat di halaman Pengaturan
Profil; kalau tinggal dua, buat yang baru.

## Kalau ponsel DAN kode pemulihannya hilang

Jalan keluar terakhir, dijalankan dari baris perintah **di mesin server**:

```bash
php artisan duafaktor:matikan <username>
php artisan duafaktor:matikan <username> --paksa   # tanpa bertanya konfirmasi
```

Di server produksi jalankan sebagai pengguna web server dari folder aplikasi:
`cd /var/www/mrkabar && sudo -u www-data php artisan duafaktor:matikan <username>`.

Sesudah itu akunnya bisa masuk dengan sandi saja. **Segera pasang kembali**
begitu pemiliknya punya ponsel pengganti.

### Kenapa perintah ini tidak melemahkan apa pun

Super Admin di aplikasi ini cuma satu, dan tidak ada siapa pun di atasnya yang
bisa membukakan. Tanpa perintah ini, ponsel yang hilang berarti akun yang
hilang selamanya — beserta seluruh data kabupaten di belakangnya.

Dan ia hanya bisa dijalankan dari mesin server. Siapa pun yang sampai ke sana
sudah bisa membaca basis datanya langsung, mengganti sandi lewat tinker, atau
menyalin seluruh isinya. Lapisan kedua tidak pernah dimaksudkan menahan orang
yang sudah memegang mesinnya.

Setiap pemakaiannya dicatat ke `storage/logs/laravel.log` dengan tingkat
`WARNING`, lengkap dengan username dan perannya.

## Yang perlu diketahui pengelola server

- **Kunci dan kode pemulihan dienkripsi** dengan `APP_KEY`. Cadangan basis
  data dikirim ke Google Drive tiap hari (`cadangan:drive`) dan disimpan di
  server oleh cron root, jadi ia berpindah ke tempat yang tidak sepenuhnya
  kita kuasai; kalau dumpnya bocor, yang terbaca cuma teks acak.
- **Karena itu `APP_KEY` tidak boleh berganti.** Mengganti `APP_KEY` membuat
  seluruh kunci 2FA yang tersimpan tidak dapat dibaca lagi, dan tiap akun yang
  memakainya harus dibuka lewat `duafaktor:matikan` lalu dipasang ulang.
- **Jam server harus benar.** Toleransinya 90 detik (satu periode sebelum dan
  sesudah). Jam yang meleset lebih dari itu membuat semua kode ditolak, dan
  gejalanya persis seperti "2FA-nya rusak".
- Percobaan dibatasi **5 kali per akun per alamat IP**, ditahan 5 menit.

## Berkas terkait

| Berkas | Isinya |
|---|---|
| [`app/Services/DuaFaktorService.php`](../app/Services/DuaFaktorService.php) | pembuatan kunci, pemeriksaan kode, kode pemulihan |
| [`app/Http/Middleware/WajibDuaFaktor.php`](../app/Http/Middleware/WajibDuaFaktor.php) | penjaga global: menahan sampai tahap kedua terlampaui |
| [`app/Http/Controllers/Auth/DuaFaktorTantanganController.php`](../app/Http/Controllers/Auth/DuaFaktorTantanganController.php) | layar tantangan saat masuk |
| [`app/Http/Controllers/Settings/DuaFaktorController.php`](../app/Http/Controllers/Settings/DuaFaktorController.php) | pemasangan dan pencabutan dari Pengaturan Profil |
| [`app/Console/Commands/MatikanDuaFaktor.php`](../app/Console/Commands/MatikanDuaFaktor.php) | jalan keluar lewat baris perintah |
| [`tests/Feature/DuaFaktorTest.php`](../tests/Feature/DuaFaktorTest.php) | 16 uji penjaga |

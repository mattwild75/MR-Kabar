# 1a KRS Pemda diselaraskan dengan RPJMD versi final (V13)

Keputusan pemilik, 4 Desember 2026: RPJMD Kabupaten Aceh Barat 2025-2029
**versi 13 adalah versi final**, dan aplikasi diselaraskan seluruhnya dengan
versi itu. KRS PD dan KRO PD semua OPD ikut penggolongan program prioritas yang
baru ("ikut penuh"). Berkas di JDIH (Qanun 8/2025) adalah versi 11 yang lebih
awal dan tidak dipakai.

## Sumber dan konvensi

| Bagian 1a | Sumber di V13 | Catatan |
| --- | --- | --- |
| Tujuan, Sasaran (teks dan kode) | Tabel 3.1, hlm 304-310 | 16 tujuan, 36 sasaran |
| Indikator tujuan dan sasaran | Tabel 3.3, hlm 318-330 | hlm 311-317 salinan persis 318-324; target = tahun 2029, baseline = kondisi awal |
| Program prioritas per sasaran | Tabel 3.5, hlm 332-350 | outcome dan perangkat daerah ikut |
| Indikator program, program non-prioritas | Tabel 4.1, hlm 630-705 | target = kondisi akhir 2030; program 4.1 yang tidak ada di 3.5 = non-prioritas, Sasaran kosong |

- Satu baris = satu indikator program pada satu perangkat daerah. Program
  prioritas yang menurunkan beberapa Sasaran menempati baris di tiap Sasaran.
  Hasilnya 462 baris: 180 baris prioritas (67 program), 282 non-prioritas.
- **Ejaan Tujuan dan Sasaran** mengikuti ejaan mayoritas di Tabel 3.1, 3.3, dan
  3.5, termasuk salah ketik naskah: "Keleslestarian" (tujuan 5.2), "Kehdupan"
  (sasaran 3.2.2), "Tranparansi" (sasaran 2.1.1). Sengaja tidak dibetulkan:
  1a harus sama dengan dokumennya. Betulkan sesudah naskahnya dibetulkan.
- **Nama program** memakai nomenklatur yang sudah dipakai 1a dan KRS PD bila V13
  hanya berbeda tipis, misalnya "(PHA)" lawan "(IPHA)" di V13, supaya
  penggolongan tetap tersambung ke baris PD. Satu-satunya program yang benar-benar
  baru: Program Pengembangan Sistem dan Pengelolaan Persampahan Regional.
- Nama perangkat daerah dikanonkan ke daftar OPD resmi. Bagian di Sekretariat
  Daerah yang ditulis naskah sebagai pengampu indikator ("Bagian Organisasi
  Setdakab", "Bagian Hukum Setdakab", dan seterusnya; 7 indikator) dicatat
  sebagai SEKRETARIAT DAERAH. Perangkat daerah yang memang kosong di naskah
  ditulis "Tidak Ada Data" (6 indikator, antara lain tingkat kemiskinan, IPM,
  dan pertumbuhan ekonomi).

Penyusunannya ada di `scripts/rpjmd_v13/` (cara menjalankan di README-nya).
Hasilnya `database/seeders/data/krs_pemda_rpjmd.php` (juga sumber
`KrsPemdaRpjmdSeeder`) dan `database/seeders/data/rpjmd_v13_peta_sasaran.php`
(37 teks Sasaran lama ke teks V13). Kedua berkas itu dihasilkan ulang dari PDF
V13 dan basis data sebelum migrasi, dan hasilnya identik byte demi byte
(diperiksa 4 Desember 2026).

## Penerapan pada data berjalan

Migrasi `2026_12_04_000001_selaraskan_krs_pemda_dengan_rpjmd_v13` memanggil
`PenyelarasRpjmdService`, dalam satu transaksi:

1. Teks Sasaran lama diganti teks V13 di IRS Pemda, KRS PD, dan salinan teks di
   area pengawasan PKPT.
2. Baris 1a disamakan menurut urutan naskah: baris target ke-i menempati ID
   hidup terkecil ke-i, sisanya ditambah di belakang, dan ID hidup yang tidak
   terpakai dihapus lunak. Urutan ini penting karena kode "Misi 1", "Tujuan
   1.1", "Sasaran 1.1.1" di 1a, II_a, tabel gabungan, dan Cetak 1a diberikan
   menurut urutan ID. Rujukan PKPT dipindah ke baris pertama program yang sama
   (pada OPD yang sama bila ada), seperti cara PKPT menarik Program Prioritas,
   atau dikosongkan bila programnya tidak ada lagi di RPJMD.
3. KRS PD 2025-2029 dan KRO PD 2026 mengikuti penggolongan baru dengan aturan
   28 November 2026 (lihat `KONTEKS_RENSTRA_PRENJA_2026.md`). Program yang
   menjadi prioritas disambung kembali dari rantai Renstra/P-Renja asal
   (`konteks2026.json`), memakai tulisan Tujuan dan Sasaran PD yang sudah dipakai
   OPD itu. Baris penanda yang tidak diperlukan lagi dihapus lunak.
4. Simpul yang sesudah itu pecah lintas tahun disatukan
   `PenyatuSimpulHierarkiService`, dengan aturan migrasi 2026_11_28_000004
   ditambah simpul Program pada KRO.
5. Tabel gabungan dibangun ulang, dan satu entri log aktivitas merangkum angkanya.

Angka pada data lokal (4 Desember 2026):

| Bagian | Angka |
| --- | --- |
| 1a KRS Pemda | 372 baris diisi ulang menurut urutan naskah, 90 ditambah, 0 dihapus lunak; kini 462 baris |
| Kode hierarki | 36 dari 36 kode Sasaran sama dengan kode V13 (sebelumnya 31 dari 37) |
| Program berganti golongan | 34 menjadi prioritas, 25 menjadi non-prioritas |
| Teks Sasaran diganti | IRS Pemda 4, KRS PD 1.495, PKPT 51 |
| Rujukan PKPT (151) | 2 tetap, 147 dipindah ke ID baru programnya, 2 dikosongkan |
| KRS PD | 1.358 baris dilepas (62 baris penanda baru), 192 disambung kembali, 15 penanda dihapus, 2 tanpa asal |
| KRO PD 2026 | 825 baris dilepas, 68 disambung kembali |
| Simpul disatukan | Sasaran Renstra KRO 14, Program KRO 9, Program KRS PD 5 |

Sebagian besar baris yang dilepas adalah Program Penunjang Urusan Pemerintahan
Daerah: di V13 program ini tidak lagi menjadi program prioritas sasaran mana pun.

**Menjadi prioritas (34):** Informasi dan Komunikasi Publik; Pelestarian dan
Pengelolaan Cagar Budaya; Pemasaran Pariwisata; Pemberdayaan dan Peningkatan
Keluarga Sejahtera (KS); Pemberdayaan UMKM; Pembinaan Keluarga Berencana (KB);
Pembinaan Perpustakaan; Pemenuhan Hak Anak (PHA); Penanganan Kerawanan Pangan;
Penataan Bangunan dan Lingkungannya; Penataan Desa; Pengarusutamaan Gender dan
Pemberdayaan Perempuan; Pengawasan Keamanan Pangan; Pengelolaan Sistem Data
Gender dan Anak; Pengelolaan Sumber Daya Ekonomi untuk Kedaulatan dan Kemandirian
Pangan; Pengembangan Ekspor; Pengembangan Kapasitas Kepramukaan; Pengembangan
Kurikulum; Pengembangan Sumber Daya Pariwisata dan Ekonomi Kreatif; Pengendalian
Penduduk; Peningkatan Daya Tarik Destinasi Pariwisata; Peningkatan Kapasitas SDM
Kesehatan; Peningkatan Ketenteraman dan Ketertiban Umum; Peningkatan Kualitas
Keluarga; Peningkatan Sarana Distribusi Perdagangan; Penyelenggaraan Penataan
Ruang; Penyelenggaraan Pengawasan; Penyelenggaraan Persandian untuk Pengamanan
Informasi; Perencanaan, Pengendalian dan Evaluasi Pembangunan Daerah; Perumahan
dan Kawasan Permukiman Kumuh; Rehabilitasi Sosial; Riset dan Inovasi Daerah;
Sediaan Farmasi, Alat Kesehatan dan Makanan Minuman; Stabilisasi Harga Barang
Kebutuhan Pokok dan Barang Penting.

**Menjadi non-prioritas (25):** Administrasi Pemerintahan Desa; Pelatihan Kerja
dan Produktivitas Tenaga Kerja; Pemberdayaan dan Perlindungan Koperasi;
Pemberdayaan Lembaga Kemasyarakatan, Lembaga Adat dan Masyarakat Hukum Adat;
Pembinaan dan Pengawasan Izin Lingkungan dan Izin PPLH; Penanganan Pengaduan
Lingkungan Hidup; Pendidikan dan Latihan Perkoperasian; Pendidikan Dayah;
Pengelolaan dan Pengembangan Sistem Air Limbah; Pengelolaan dan Pengembangan
Sistem Drainase; Pengelolaan Keanekaragaman Hayati; Pengembangan Iklim Penanaman
Modal; Pengembangan Kesenian Tradisional; Pengendalian B3 dan Limbah B3;
Pengendalian dan Penanggulangan Bencana Pertanian; Penghargaan Lingkungan Hidup
untuk Masyarakat; Pengolahan dan Pemasaran Hasil Perikanan; Peningkatan Kerja
Sama Desa; Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota; Penyelenggaraan
Jalan; Penyelenggaraan Statistik Sektoral; Perencanaan dan Pembangunan Industri;
Perencanaan Lingkungan Hidup; Perlindungan dan Jaminan Sosial; Promosi Penanaman
Modal.

## Perlu diketahui

- **Dua rujukan PKPT dikosongkan** karena programnya tidak ada di V13: Program
  Pelayanan Izin Usaha Simpan Pinjam dan Program Pengelolaan Permuseuman. Nama
  area pengawasannya tetap; tautan ke 1a yang kosong.
  **Disambungkan 10 Desember 2026** (migrasi `2026_12_10_000005`): Simpan
  Pinjam ke "Program Penilaian Kesehatan KSP/USP Koperasi" (non-prioritas,
  jadi Sasarannya tetap isian lama), Permuseuman ke "Program Pelestarian dan
  Pengelolaan Cagar Budaya".
- **Dua baris KRS PD tidak bisa disambung kembali**: programnya tidak ada di
  Renstra OPD itu dalam `konteks2026.json`. Keduanya baris isian OPD sendiri:
  BLUD RSUD Cut Nyak Dhien (Program Peningkatan Kapasitas SDM Kesehatan) dan
  Dinas Pangan (Program Pengelolaan Sumber Daya Ekonomi untuk Kedaulatan dan
  Kemandirian Pangan). Keduanya tetap di kelompok non-prioritas sampai PIC
  mengaitkannya ke Sasaran PD.
  **Disambungkan 10 Desember 2026** (migrasi yang sama): rantai Sasaran
  RPJMD, Tujuan, dan Sasaran PD disalin dari baris lain OPD yang sama — RSUD
  ke "Terpenuhinya Mutu Pelayanan Kesehatan sesuai Standar Nasional dan
  Akreditasi Rumah Sakit", Dinas Pangan ke "Meningkatnya Ketersediaan Pangan
  yang Berkualitas".
- Program yang sama sekali tidak ada di 1a tidak diubah, sesuai aturan
  28 November. KRO PD 2025 tidak digolongkan ulang; hanya tulisannya yang
  diseragamkan bila bertemu simpul 2026 yang sama (awalan "1.2 " dibuang, atau
  kapital Program).
- `hierarki:periksa` tidak menangkap simpul yang hanya berbeda kapital karena
  `GROUP BY` MySQL tidak membedakan kapital. Penyatu simpul membandingkan per
  baris, jadi menangkapnya.
- **Pemasangan baru:** migrasi ini tidak berbuat apa-apa bila 1a masih kosong.
  `KrsPemdaRpjmdSeeder` mengisi 1a dari berkas data yang sama, dan
  `sasaran_rpjmd` di `konteks2026.json` sudah memakai rumusan V13. Penggolongan
  non-prioritas KRS PD/KRO PD pada pemasangan baru tetap belum otomatis, sama
  seperti sejak 28 November.

## Ditolak

- Mengikuti berkas JDIH (V11): pemilik menetapkan V13.
- Memakai ulang baris lama per program supaya ID tiap program tetap: urutan ID
  jadi acak terhadap naskah, dan hanya 1 dari 36 kode Sasaran yang tetap sama
  dengan V13 (Misi 2 naskah tampil sebagai Misi 4, dan seterusnya). Sempat
  dijalankan di lokal, lalu dibatalkan dari cadangan.
- Menghapus lunak seluruh 1a lalu mengisi baris baru: Data Terhapus penuh 372
  baris salinan, padahal isinya sama-sama tergantikan.
- Membetulkan salah ketik naskah di 1a: 1a harus sama dengan dokumennya.
- Hanya 1a Pemda yang berubah (KRS PD tidak ikut): pemilik memilih ikut penuh.

## Memeriksa

Kode Sasaran di halaman I_a (dan kolom `SASARAN_RPJMD` di `tbl_krs_irs_pemda`)
harus sama dengan kode di naskah, dari 1.1.1 "Meningkatnya Kesehatan Masyarakat"
sampai 7.2.1 "Meningkatnya Prestasi Pemuda". Lalu:

```bash
php artisan hierarki:periksa     # "Tidak ada simpul yang pecah."
php artisan rujukan:periksa      # "Seluruh rujukan OPD utuh."
php artisan test --filter='PenyelarasanRpjmdV13Test|SimpulPecahKrsKroPdTest|KonteksRenstraPrenja2026Test'
```

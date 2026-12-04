# Konteks Risiko PD dari Renstra 2025-2029 dan P-Renja 2026

Isian awal **KRS PD** (Form II_a, periode `2025-2029`) dan **KRO PD** (Form III_a,
tahun `2026`) untuk seluruh perangkat daerah, diambil dari dokumen perencanaan
resmi yang dikumpulkan Bappeda. Masuk ke basis data lewat
`KonteksRenstraPrenja2026Seeder`, dijalankan migrasi
`2026_11_28_000001_isi_konteks_renstra_prenja_2026`.

## Sumber

| Bagian | Dokumen | Cakupan |
| --- | --- | --- |
| Tujuan, sasaran, indikator, kondisi awal, target 2029 | Renstra PD 2025-2029, tabel "Teknik Merumuskan Tujuan dan Sasaran" (Tabel 3.1) | 48 OPD; Sekretariat Baitul Mal belum punya Renstra |
| Program, kegiatan, subkegiatan (nama dan kode) | Penjabaran APBK 2026 Perubahan Keempat | semua subkegiatan OPD yang punya Renstra |
| Indikator dan target 2026 | P-Renja PD 2026, tabel rencana program/kegiatan/subkegiatan (kolom sesudah perubahan) | 33 OPD yang menyerahkan P-Renja |

Dokumen sumber (PDF, xlsx) tidak masuk repo. Yang masuk hanya hasil susunannya:
`database/seeders/data/konteks2026.json`.

## Keputusan

- **Baseline** = kondisi awal yang tertulis di dokumen (kolom Baseline bila ada,
  kalau tidak kolom 2025). **Target KRS** = target akhir periode, kolom 2029.
- **Indikator berganda** dalam satu tujuan/sasaran disimpan berbaris (satu
  indikator per baris), sejajar dengan baseline, target, dan satuannya — cara
  yang sama dibaca Form Cetak 2a.
- **Sasaran RPJMD** memakai rumusan resmi dari 1a (KRS Pemda), termasuk ejaan
  aslinya. Rumusan dokumen yang berbeda dipadankan di `PADANAN_RPJMD`
  (`scripts/konteks2026/susun.py`). Bila dokumen mengaitkan beberapa Sasaran
  RPJMD, dipakai yang pertama.
- **KRS di bawah sasaran**: program sampai subkegiatan diturunkan dari APBK 2026,
  karena tabel program Renstra 5 tahunan tidak seragam dan banyak yang tidak
  terbaca. Indikatornya diambil dari P-Renja bila ada; **target 2029
  dikosongkan** untuk dilengkapi OPD.
- **Program ke sasaran**: program penunjang ke sasaran akuntabilitas; program
  lain menurut kemiripan kata, lalu dikoreksi per OPD (`peta_program.json` di
  folder kerja, sebagian sampai tingkat kegiatan bila satu program melayani dua
  sasaran). Sasaran tanpa program di APBK 2026 tidak muncul di KRS PD.
- **KRO PD**: hanya subkegiatan yang ada di APBK 2026; `SASARAN RENSTRA` sama
  persis dengan sasaran KRS, sehingga III_a tersambung ke II_a.
- **Pemilik baris** adalah akun PIC OPD (opd_id dan hak lihat diturunkan dari
  pemilik). Seeder hanya menambah; rantai yang sudah ada, termasuk yang sudah
  dihapus ke Data Terhapus, tidak ditambah lagi.

## Cara membaca dokumen

Tabel tujuan/sasaran Renstra dibaca satu per satu dari gambar halaman (format
antar-OPD terlalu beragam untuk diurai otomatis dengan andal). P-Renja diurai
otomatis — berjangkar kode rekening (`prenja.py`) atau berjangkar nama APBK
(`prenja_tabel.py`) — lalu dibersihkan; tiga P-Renja hasil pindaian (Setda,
BPKD, Dinas Perhubungan) ditranskripsi dari gambar (`prenja_manual.py`).
Penyusunan akhir: `python -I scripts/konteks2026/susun.py`.

## Tabel gabungan: risiko tetap di OPD sendiri

Seeding ini membuka bug lama di `KrsIrsPdSyncService` dan `KroIroPdSyncService`:
risiko ditempelkan ke baris konteks hanya lewat teks Sasaran (IRS) atau
Kegiatan (IRO). Teks itu banyak yang sama antar OPD, sehingga risiko satu OPD
ikut menempel ke baris OPD lain dan terlihat oleh PIC OPD lain itu; baris KRO
juga mengambil Tujuan/Sasaran dari baris KRS pertama bertulisan sama, milik OPD
mana pun. Diukur pada data lokal: tanpa perbaikan, 904 baris KRS-IRS dan 1.053
baris KRO-IRO berisi risiko OPD lain, 792 baris KRO bersilsilah OPD lain.
Sebelum seeding pun sudah ada 10 dan 5 baris salah tempel (Disdukcapil dan
kecamatan, Sekretariat DPRK, DKP).

Sekarang pencocokan di dalam OPD yang sama (`MemetakanPemilikKeOpd::opdSejalan`);
bila OPD salah satu pihak tak diketahui, kembali ke teks saja. Akibatnya
risiko yang Kegiatan-nya tidak ada di KRO OPD-nya sendiri tidak tampil di tabel
gabungan (tetap ada di IRO PD) — dulu tampil, tetapi di bawah OPD yang salah.
Penjaganya `tests/Feature/RisikoTetapDiOpdSendiriTest.php`.

Pencocokan KRO-IRO juga memperhatikan tahun: risiko hanya menempel ke Kegiatan
pada KRO yang `TAHUN PENILAIAN`-nya sama dengan `TAHUN DINILAI RISIKO` (tahun
kosong tidak dibedakan). Tanpa itu, 11 risiko 2025 menempel ke Kegiatan KRO
2026 hasil seeding ini. Sepuluh risiko IRO 2025 Dinas PUPR yang menulis nama
Kegiatan lengkap (KRO-nya memakai nama ringkas bernomor sama) disamakan oleh
migrasi 2026_11_28_000002.

Keadaan sesudahnya (data lokal, 28 Nov 2026): 25 risiko IRO 2025 tidak tampil
di tabel gabungan KRO-IRO karena Kegiatannya tidak ada di KRO PD 2025 OPD-nya
sendiri — 14 tidak ada di KRO tahun mana pun (Dinkes 5, DKP 5, Dinsos 3, BPKD
1), 11 hanya ada di KRO 2026 (BPKD 4, Dinkes 3, BKPSDM 2, Disnakertrans 1,
Inspektorat 1). Perbaikannya oleh PIC: menambah Kegiatan itu ke KRO PD 2025.
Nama Kegiatan risiko sengaja tidak diganti ke Kegiatan lain, karena itu
memindahkan risiko ke Kegiatan yang salah.

## Program Non-Prioritas mengikuti KRS Pemda

Keputusan pemilik 28 Nov 2026 (migrasi 2026_11_28_000003): program yang di
I_a KRS Pemda hanya tercatat tanpa Sasaran RPJMD menjadi non-prioritas juga di
KRS PD 2025-2029 dan KRO PD 2026 — sasarannya dikosongkan, halaman
menampilkannya di kelompok "Program Non-Prioritas". Program yang tidak ada di
daftar Pemda (mis. Fasilitasi Bantuan Hukum, Dukungan Tugas dan Fungsi DPRK)
tetap di bawah sasaran. KRO PD 2025 tidak disentuh.

Sasaran yang semua programnya non-prioritas (75 pasang Tujuan-Sasaran per
OPD) diberi satu baris penanda tanpa Program supaya Tujuan, Sasaran, dan
indikator Renstra-nya tetap tampil di II_a dan tabel gabungan. Ditolak:
membiarkannya hilang dari pohon (B) dan mengecualikan sasaran itu dari
klasifikasi Pemda (C). Cetak 2a, seperti Cetak 1a Pemda, tidak memuat program
non-prioritas. Data lokal: 550 baris KRS dan 238 baris KRO menjadi
non-prioritas.

## Simpul pecah disatukan

Sesudah seeding, `hierarki:periksa` melaporkan simpul pecah antara baris lama
isian PIC (berpenomoran "1.1 ...", "Program 1: ...", atau beda kapital) dan
baris hasil seeding. Migrasi 2026_11_28_000004 menyatukannya per OPD:
tulisan tanpa nomor, lalu yang paling banyak dipakai (nomenklatur APBK);
Sasaran Renstra KRO mengikuti tulisan Sasaran KRS OPD-nya. Risiko IRS/IRO
yang merujuk teks lama pada OPD yang sama ikut diganti, jadi tautannya utuh.
Aturannya sejak 4 Desember 2026 ada di `PenyatuSimpulHierarkiService`.

## Penggolongan ulang oleh RPJMD versi final (4 Desember 2026)

1a KRS Pemda diselaraskan dengan RPJMD V13 (`docs/RPJMD_V13_SELARAS.md`).
Penggolongan program di KRS PD dan KRO PD mengikuti 1a yang baru dengan aturan
di atas: program yang menjadi non-prioritas dilepas, dan yang menjadi prioritas
disambung kembali dari rantai asalnya di `konteks2026.json`. Teks
`sasaran_rpjmd` di berkas itu ikut diganti ke rumusan V13, supaya seeder tetap
memakai rumusan resmi 1a.

## Yang belum

- Indikator/target sebagian kecil subkegiatan P-Renja kosong karena tidak
  terbaca atau memang kosong di dokumen; OPD melengkapinya di halaman KRO PD.
- 16 OPD belum menyerahkan P-Renja 2026, sehingga KRO PD-nya belum terisi.

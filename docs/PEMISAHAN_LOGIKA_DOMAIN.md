# Pemisahan Logika Domain dari Controller (temuan audit R-16)

Diukur 11 September 2026. Dokumen ini bukan rencana muluk — ia daftar urutan
kerja yang bisa dicicil satu controller per rilis, masing-masing dengan tes
yang sudah ada sebagai jaring pengaman.

## Keadaan sekarang

| Ukuran | Nilai |
| --- | --- |
| Jumlah controller | 80 |
| Total baris controller | 21.390 |
| Layanan (`app/Services`) yang sudah ada | 13 |

Dua belas controller terberat menampung **hampir separuh** seluruh baris:

| Controller | Baris | Yang sebenarnya ada di dalamnya |
| --- | ---: | --- |
| ~~CetakRisikoController~~ | ~~1.174~~ → 355 | **SELESAI 10 Des 2026** — lihat butir 3 |
| ~~DashboardController~~ | ~~1.082~~ → 103 | **SELESAI 12 Sep 2026** — 16 pembangun widget kini di `DasborService` (1.006 baris) |
| ~~BackupController~~ | ~~748~~ → 583 | **SELESAI 11 Des 2026** — perintah git ke `OperasiGitService`, isi halaman ke `PanelCadanganService`; urutan pengaman (kunci, cadangan dulu, pemeriksaan GitHub) sengaja tetap di controller |
| CeeFormController | ~~949~~ → 859 | **aturan simpulan SELESAI 10 Des 2026** — lihat butir 4; sisanya penyimpanan form |
| ~~KrsPemdaController~~ | ~~818~~ → 185 | **SELESAI 10 Des 2026** — lihat butir 1 di bawah |
| ~~MonitoringEvaluasiController~~ | ~~809~~ → 288 | **SELESAI 11 Des 2026** — `MonitoringEvaluasiService` |
| ~~KrsPdController~~ | ~~787~~ → 187 | **SELESAI 10 Des 2026** |
| ~~KroPdController~~ | ~~772~~ → 200 | **SELESAI 10 Des 2026** |
| Pkpt/CetakPkptController | 644 | sebagian sudah di `PkptPerhitunganService` |
| ~~CetakLaporanController~~ | ~~609~~ → 316 | **SELESAI 11 Des 2026** — `CetakLaporanService` |
| ~~ProgramBupatiRisikoController~~ | ~~594~~ → 270 | **SELESAI 11 Des 2026** — `ProgramBupatiRisikoService` |
| KaeresRoController | 482 | — |

## Yang sudah benar, dan menjadi contoh

Modul yang dibangun sesudah audit **tidak** mengulangi polanya:

- **MR Fraud**: besaran/level risiko ada di model (`FraudRisiko::besaran()`),
  bukan di controller; pembersih metadata foto adalah layanan
  (`PembersihMetadataGambar`); penurunan `opd_id` adalah trait bersama
  (`MemetakanPemilikKeOpd`) yang dipakai tiga layanan sinkronisasi.
- **Penjaga akses OPD** sudah tunggal (`MembatasiAksesOpd`) — temuan R-10.
- **PKPT**: perhitungan di `PkptPerhitunganService`, kesiapan di
  `PkptKesiapanService`.

Pola yang dipakai: controller menerima permintaan, memvalidasi, memanggil
satu layanan, dan mengembalikan tampilan. Aturan bisnis hidup di layanan atau
model, dan diuji di sana.

## Urutan yang disarankan, dan alasannya

Bukan dari yang terbesar, tapi dari yang **paling sering berubah dan paling
banyak duplikatnya** — di situ pemisahan langsung mengurangi pekerjaan:

1. ~~**KrsPemda / KrsPd / KroPd**~~ — **selesai 10 Desember 2026.** Pohon
   I_a/II_a/III_a, saran isian, peta isi otomatis Program, cari/sunting/hapus
   simpul, penyelarasan kartu program non-prioritas I_a, dan Ambil Data III_a
   pindah ke satu `HierarkiRisikoService`; pembersih label dan kunci
   pencocokan memakai `TextNormalizer` yang sudah ada. Tiga controller dari
   2.395 menjadi 572 baris; yang tinggal di sana hanya validasi, penyaringan
   akses, dan izin per baris (`$this->authorize`, diteruskan ke layanan
   sebagai pemeriksa). Diverifikasi: JSON prop Inertia `/krs_pemda`,
   `/krs_pd`, `/kro_pd` (tanpa saringan, `opd_id=5`, `tahun=semua`) untuk
   admin dan PIC identik byte-per-byte sebelum/sesudah (12 kombinasi, ±26 MB);
   jalur tulis dijaga `HierarkiRisikoServiceTest`. Satu keanehan lama sengaja
   DIPERTAHANKAN karena refactor tidak boleh mengubah keluaran: di III_a kode
   SubKegiatan memakai kode Kegiatan yang terakhir *dibuat*, sehingga bila
   baris dua Kegiatan berselang-seling, SubKegiatan berikutnya mewarisi kode
   Kegiatan lain (II_a sudah membetulkannya). Pembetulannya rilis tersendiri.
2. ~~**DashboardController**~~ — **selesai 12 September 2026.** 16 `build*()`
   pindah ke `DasborService`; controller tinggal 103 baris (`scopedOpdId` dan
   perangkaian). Diverifikasi: 325 tes lulus, dan JSON prop Inertia
   `/dashboard` untuk tiga kombinasi tahun/OPD identik byte-per-byte
   sebelum/sesudah. Irisan berikutnya: `CetakLaporanController::
   buildProgresTahapan` dan `ProgramBupatiRisikoController::collectRiskRows`
   masih menyalin logika yang sama — buat keduanya memanggil layanan ini.
3. ~~**CetakRisikoController**~~ — **selesai 10 Desember 2026.** Perakitan
   Penetapan Konteks 2a-2c dan Identifikasi Risiko 3a-3c (pengelompokan,
   penomoran, penanda bold, indikator, kode risiko, Sumber Data, Data Umum
   per OPD/tahun) pindah apa adanya ke `CetakRisikoService` (868 baris);
   controller tinggal akses OPD, render, PDF, dan simpan tanda tangan (355
   baris). Diverifikasi: JSON prop 76 halaman (2a/3a seluruh Pemda dan per
   OPD, 2b/2c/3b/3c untuk empat OPD, tahun 2025 dan 2026) identik
   byte-per-byte sebelum/sesudah.
4. ~~**CeeFormController**~~ — **aturan simpulan selesai 10 Desember 2026.**
   Modus, simpulan pertanyaan, simpulan survei sub unsur, hasil reviu
   dokumen, dan pertentangannya kini di `CeeSimpulanService`, dipakai
   `CeeFormController`, `CetakCeeController` (yang menyimpan salinan kedua),
   dan bagian hasil-dokumen/pertentangan seeder contoh. Diverifikasi: prop
   `/cee/1a`–`/cee/1d` dan `/cetak/cee/1a`–`1c` untuk dua OPD dengan data
   uji yang memuat modus seri, pertanyaan tanpa jawaban, kelemahan, dan
   simpulan tersimpan, identik byte-per-byte sebelum/sesudah. Yang sengaja
   belum disamakan: seeder contoh menurunkan "hasil survei" dari RATA-RATA
   nilai skenario (≥ 2,5), bukan modus per pertanyaan — itu data contoh,
   bukan aturan aplikasi; menyamakannya mengubah isi data contoh, jadi rilis
   tersendiri bila diperlukan.

5. ~~**MonitoringEvaluasi, CetakLaporan, ProgramBupatiRisiko, Backup**~~ —
   **selesai 11 Desember 2026.** Masing-masing ke satu layanan
   (`MonitoringEvaluasiService`, `CetakLaporanService`,
   `ProgramBupatiRisikoService`, serta `OperasiGitService` +
   `PanelCadanganService` untuk Backup), dipindah apa adanya. Diverifikasi:
   JSON prop 51 kombinasi halaman (Form 8-9 dan 10, Cetak Laporan 11-14,
   Risiko 100 Program Bupati, pencarian risiko, Backup; sebagai super-admin,
   admin, dan PIC) identik byte-per-byte sebelum/sesudah. Karena data
   monitoring, kejadian, dan RTP CEE di lokal kosong, perekamnya memasang data
   uji (258 monitoring, 86 kejadian, 9 RTP CEE, id dan waktu tetap) di dalam
   transaksi yang dibatalkan sesudahnya. Relasi model Program Bupati kini
   bertipe generik, sehingga 48 entri baseline PHPStan yang basi ikut hilang.

Sisanya menyusul dengan pola yang sama. Satu controller per rilis, tes lulus
sebelum dan sesudah, tidak ada perubahan perilaku yang disengaja di rilis
yang sama dengan pemisahannya.

## Cara mengukur kemajuannya

```bash
find app/Http/Controllers -name "*.php" -exec cat {} + | wc -l   # turun tiap rilis
ls app/Services | wc -l                                          # naik
```

Angka awal: **21.390** baris controller, **13** layanan.

| Tanggal | Baris controller | Layanan | Catatan |
| --- | ---: | ---: | --- |
| 11 Sep 2026 | 21.390 | 13 | awal |
| 12 Sep 2026 | 20.948 | 14 | DashboardController → DasborService (−979); sementara itu masuk modul RPP/ERPIKA (+~1.100) |
| 10 Des 2026 | 23.010 | 38 | KrsPemda/KrsPd/KroPd → HierarkiRisikoService (−1.819); kenaikan sejak September dari modul ERPIKA, AREP, PKPT, MR Fraud |
| 11 Des 2026 | 22.058 | 40 | + CeeSimpulanService, CetakRisikoService (CetakRisiko −835, CeeForm/CetakCee −~140) |
| 11 Des 2026 (sore) | 20.773 | 54 | + MonitoringEvaluasi/CetakLaporan/ProgramBupatiRisiko/Backup ke lima layanan (−1.303); RujukanOpdService dari R-08 |

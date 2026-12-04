# Penyusunan 1a KRS Pemda dari RPJMD versi final (V13)

Skrip yang menghasilkan `database/seeders/data/krs_pemda_rpjmd.php` dan
`database/seeders/data/rpjmd_v13_peta_sasaran.php`. Alasan, konvensi, dan
penerapannya pada data berjalan ada di `docs/RPJMD_V13_SELARAS.md`.

Masukannya naskah PDF RPJMD Kabupaten Aceh Barat 2025-2029 versi 13 (tidak ikut
ke repo) dan 1a yang sedang berlaku di basis data. Hasil antara ditulis ke
`sumber/` di folder ini (diabaikan git).

Butuh Python 3 dengan PyMuPDF (`fitz`), dan PHP aplikasi ini untuk langkah 2.
Jalankan dari akar repo, berurutan:

```bash
python -I scripts/rpjmd_v13/ekstrak_v13.py "<RPJMD V13.pdf>"    # tabel 3.1, 3.3, 3.5, 4.1
php scripts/rpjmd_v13/ekspor_aplikasi.php                         # daftar OPD dan 1a yang berlaku
python -I scripts/rpjmd_v13/v13_tabel33.py                        # indikator tujuan dan sasaran
python -I scripts/rpjmd_v13/v13_tabel35.py                        # program prioritas per sasaran
python -I scripts/rpjmd_v13/v13_tabel41.py                        # indikator program, program non-prioritas
python -I scripts/rpjmd_v13/bangun_1a_v13.py "<RPJMD V13.pdf>"   # baris target 1a dan peta sasaran
python -I scripts/rpjmd_v13/tulis_php.py                          # tulis kedua berkas data
```

`selaras_umum.py` dipakai bersama oleh langkah-langkah di atas: kanonisasi nama
OPD, blok indikator, dan pemetaan teks Sasaran lama ke kode V13 (empat teks
dipetakan dengan tangan di `PETA_SASARAN_KHUSUS`).

Penyusunan 4 Desember 2026 memakai 1a **sebelum** migrasi
2026_12_04_000001. Dari PDF yang sama dan basis data keadaan itu, langkah di atas
menghasilkan kedua berkas data persis sama byte demi byte. Sesudah migrasi, 1a
sudah selaras, jadi peta Sasaran lama tidak bisa dibentuk ulang. Bila naskah
direvisi lagi, jalankan ulang dari keadaan basis data saat itu, lalu buat
migrasi baru untuk menerapkannya (pola: `PenyelarasRpjmdService`).

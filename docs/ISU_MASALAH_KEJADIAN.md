# Isu, Masalah & Kejadian di I_a, II_a, dan III_a

Panel buka-tutup **"Isu, Masalah & Kejadian"** di samping tombol Cari pada
halaman I_a KRS Pemda, II_a KRS PD, dan III_a KRO PD. Isinya bahan untuk
mengidentifikasi risiko: apa yang sudah menjadi isu, masalah yang tercatat di
dokumen perencanaan, kejadian yang sudah terjadi, dan potensi risiko. Diminta
pemilik pada 4 Desember 2026.

## Isi tiap butir

| Kolom | Isi |
| --- | --- |
| Jenis | Isu strategis, Permasalahan, Kejadian (sudah terjadi), Potensi risiko |
| Sumber | RPJMD, Renstra, Renja, Media, Lapor Kejadian, Input sendiri |
| Uraian, rujukan | Rujukan berisi sasaran, kegiatan, aspek, atau kategori |
| Keterangan, tanggal, tautan | Dokumen dan halamannya, nama media, alamat berita |
| Sudah dijadikan risiko | Tanda bahwa butir sudah dituangkan ke register |

Jenjangnya sesuai halaman: **Pemda** (isu strategis daerah), **PD** (isu
strategis perangkat daerah), dan **KRO** (isu operasional tingkat kegiatan,
dari Renja; bukan isu strategis).

## Akses (keputusan pemilik)

- **PIC** melihat dan mengelola butir OPD-nya sendiri. Di I_a, PIC juga melihat
  isu RPJMD yang berlaku untuk seluruh daerah (tanpa OPD), tetapi tidak bisa
  mengubahnya.
- **Admin dan super-admin** melihat semua butir sesuai penyaring OPD di
  halaman, dan bisa mengelola semuanya. Peran lintas OPD lain (APIP,
  eksekutif) hanya melihat.
- Butir PIC selalu tercatat atas OPD akunnya. PIC tidak bisa memilih sumber
  "Lapor Kejadian".
- Hapus berarti pindah ke Data Terhapus.

## Lapor Kejadian

Laporan masuk hanya bila admin menekan **"Teruskan ke daftar isu"** di rekap
Lapor Kejadian, dan hanya untuk laporan yang statusnya sudah bukan "baru".
Identitas pelapor (nama, surel, HP) tidak ikut. Jenjangnya mengikuti risiko
terdaftar laporan (IRS Pemda ke Pemda, IRO PD ke KRO), selain itu PD. Butir
dari Lapor Kejadian tidak bisa diubah PIC.

## Data awal

Disusun `scripts/isu_risiko/susun_isu.py` dari bahan kajian MR Kabar
Perfectioning, ditulis ke `database/seeders/data/isu_risiko.php`, dan dimuat
`IsuRisikoSeeder` lewat migrasi `2026_12_05_000002`:

| Jenjang | Sumber | Butir |
| --- | --- | --- |
| Pemda | RPJMD versi final, isu daftar panjang Bab II (yang lolos ambang = isu strategis) | 46 |
| PD | Permasalahan Renstra 2025-2029, 44 OPD (diurai otomatis, dibersihkan) | 353 |
| PD | Kejadian yang diberitakan 2025-2026, 20 OPD, tanpa nama orang | 28 |
| KRO | Isu operasional P-Renja 2026, 30 OPD (dikurasi tangan dari Bab II) | 118 |

Belum ada: Renstra Dinkes dan DPPKUKM, serta P-Renja Setdakab dan BPKD (pindaian),
dan P-Renja Perkim (tidak memuat uraian isu). Butir Renstra diurai otomatis,
jadi sebagian kalimatnya kurang rapi; OPD bisa memperbaikinya langsung.

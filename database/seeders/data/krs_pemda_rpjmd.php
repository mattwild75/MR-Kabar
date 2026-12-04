<?php

/**
 * Isi lengkap 1a KRS Pemda, diturunkan dari RPJMD Kabupaten Aceh Barat
 * 2025-2029 VERSI FINAL (versi 13), ditegaskan pemilik pada 4 Desember 2026:
 *
 *   Tabel 3.1/3.3  Tujuan, Sasaran, dan indikatornya. Target = tahun 2029.
 *   Tabel 3.5      Program Prioritas per Sasaran, outcome, perangkat daerah.
 *   Tabel 4.1      Indikator program (target = kondisi akhir RPJM 2030) dan
 *                  program non-prioritas, yaitu program 4.1 yang tidak ada di
 *                  3.5, dengan Sasaran dikosongkan.
 *
 * Satu baris = satu pasangan indikator program dan perangkat daerah. Program
 * prioritas yang menurunkan beberapa Sasaran menempati baris di tiap Sasaran.
 *
 * Teks Tujuan dan Sasaran mengikuti V13 apa adanya (ejaan mayoritas pada
 * Tabel 3.1, 3.3, dan 3.5, termasuk salah ketik naskah seperti "Kehdupan").
 * Nama program mengikuti nomenklatur yang sudah dipakai 1a dan KRS PD bila V13
 * hanya berbeda tipis, supaya penggolongan prioritas tetap tersambung.
 *
 * DIHASILKAN oleh scripts/rpjmd_v13 dari naskah V13 (naskahnya tidak ikut ke
 * repo). Jangan disunting dengan tangan: perbaiki lewat aplikasi atau ulangi
 * penyusunannya, lalu hasilkan ulang berkas ini. Penyelarasan basis data yang
 * sudah berjalan dilakukan migrasi 2026_12_04_000001.
 *
 * @return array<int, array<string, string>>
 */

return [
    0 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Pemenuhan Upaya Kesehatan Perorangan dan Upaya Kesehatan Masyarakat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kesehatan Perorangan dan Masyarakat',
        'IK PROGRAM' => 'Cakupan Penerima Pemeriksaan Kesehatan Gratis (PKG)',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '70,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    1 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Pemenuhan Upaya Kesehatan Perorangan dan Upaya Kesehatan Masyarakat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kesehatan Perorangan dan Masyarakat',
        'IK PROGRAM' => 'Cakupan Imunisasi Bayi Lengkap',
        'BASELINE IK PROGRAM' => '23,48',
        'TARGET IK PROGRAM' => '55,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    2 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Pemenuhan Upaya Kesehatan Perorangan dan Upaya Kesehatan Masyarakat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kesehatan Perorangan dan Masyarakat',
        'IK PROGRAM' => 'Angka Keberhasilan Pengobatan TB',
        'BASELINE IK PROGRAM' => '67,00',
        'TARGET IK PROGRAM' => '90,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    3 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Pemenuhan Upaya Kesehatan Perorangan dan Upaya Kesehatan Masyarakat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kesehatan Perorangan dan Masyarakat',
        'IK PROGRAM' => 'Cakupan Penemuan Kasus TB',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '90,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    4 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Pemenuhan Upaya Kesehatan Perorangan dan Upaya Kesehatan Masyarakat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kesehatan Perorangan dan Masyarakat',
        'IK PROGRAM' => 'Persentase Penderita Hipertensi yang Mendapatkan Pelayanan Kesehatan sesuai Standar',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '55,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    5 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Pemenuhan Upaya Kesehatan Perorangan dan Upaya Kesehatan Masyarakat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kesehatan Perorangan dan Masyarakat',
        'IK PROGRAM' => 'Persentase Lanjut Usia yang Mendiri',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '85,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    6 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Pemenuhan Upaya Kesehatan Perorangan dan Upaya Kesehatan Masyarakat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kesehatan Perorangan dan Masyarakat',
        'IK PROGRAM' => 'Persentase Merokok Penduduk Usia 10-21 Tahun',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '8,40',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    7 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Kapasitas Sumber Daya Manusia Kesehatan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Mutu dan Distribusi Tenaga Kesehatan',
        'IK PROGRAM' => 'Rasio Dokter Spesialis Terhadap Populasi',
        'BASELINE IK PROGRAM' => '0,193',
        'TARGET IK PROGRAM' => '0,207',
        'SATUAN IK PROGRAM' => 'Rasio',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    8 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Kapasitas Sumber Daya Manusia Kesehatan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Mutu dan Distribusi Tenaga Kesehatan',
        'IK PROGRAM' => 'Rasio Dokter Terhadap Populasi',
        'BASELINE IK PROGRAM' => '0,035',
        'TARGET IK PROGRAM' => '0,038',
        'SATUAN IK PROGRAM' => 'Rasio',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    9 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Kapasitas Sumber Daya Manusia Kesehatan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Mutu dan Distribusi Tenaga Kesehatan',
        'IK PROGRAM' => 'Rasio Dokter Gigi Terhadap Populasi',
        'BASELINE IK PROGRAM' => '0,072',
        'TARGET IK PROGRAM' => '0,082',
        'SATUAN IK PROGRAM' => 'Rasio',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    10 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Kapasitas Sumber Daya Manusia Kesehatan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Mutu dan Distribusi Tenaga Kesehatan',
        'IK PROGRAM' => 'Rasio Perawat Terhadap Populasi',
        'BASELINE IK PROGRAM' => '0,003',
        'TARGET IK PROGRAM' => '0,003',
        'SATUAN IK PROGRAM' => 'Rasio',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    11 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Kapasitas Sumber Daya Manusia Kesehatan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Mutu dan Distribusi Tenaga Kesehatan',
        'IK PROGRAM' => 'Rasio Bidan Terhadap Populasi',
        'BASELINE IK PROGRAM' => '0,004',
        'TARGET IK PROGRAM' => '0,004',
        'SATUAN IK PROGRAM' => 'Rasio',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    12 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Kapasitas Sumber Daya Manusia Kesehatan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Mutu dan Distribusi Tenaga Kesehatan',
        'IK PROGRAM' => 'Rasio Tenaga Apoteker Terhadap Populasi',
        'BASELINE IK PROGRAM' => '0,063',
        'TARGET IK PROGRAM' => '0,072',
        'SATUAN IK PROGRAM' => 'Rasio',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    13 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Kapasitas Sumber Daya Manusia Kesehatan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Mutu dan Distribusi Tenaga Kesehatan',
        'IK PROGRAM' => 'Rasio Nutrisionis Terhadap Populasi',
        'BASELINE IK PROGRAM' => '0,534',
        'TARGET IK PROGRAM' => '0,587',
        'SATUAN IK PROGRAM' => 'Rasio',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    14 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Kapasitas Sumber Daya Manusia Kesehatan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Mutu dan Distribusi Tenaga Kesehatan',
        'IK PROGRAM' => 'Rasio Ahli Teknologi Laboratorium Medik (ATLM) Terhadap Populasi',
        'BASELINE IK PROGRAM' => '0,284',
        'TARGET IK PROGRAM' => '0,303',
        'SATUAN IK PROGRAM' => 'Rasio',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    15 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Kapasitas Sumber Daya Manusia Kesehatan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Mutu dan Distribusi Tenaga Kesehatan',
        'IK PROGRAM' => 'Rasio Tenaga Kesehatan Masyarakat Terhadap Populasi',
        'BASELINE IK PROGRAM' => '0,020',
        'TARGET IK PROGRAM' => '0,022',
        'SATUAN IK PROGRAM' => 'Rasio',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    16 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Kapasitas Sumber Daya Manusia Kesehatan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Mutu dan Distribusi Tenaga Kesehatan',
        'IK PROGRAM' => 'Rasio Tenaga Sanitarian Terhadap Populasi',
        'BASELINE IK PROGRAM' => '0,018',
        'TARGET IK PROGRAM' => '0,020',
        'SATUAN IK PROGRAM' => 'Rasio',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    17 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Kapasitas Sumber Daya Manusia Kesehatan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Mutu dan Distribusi Tenaga Kesehatan',
        'IK PROGRAM' => 'Persentase Puskesmas dengan Sumberdaya Manusia Kesehatan (SDMK) Sesuai Standar',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    18 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Sediaan Farmasi, Alat Kesehatan dan Makanan Minuman',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas dan Distribusi Sediaan Farmasi, Alat Kesehatan, dan Makanan Minuman',
        'IK PROGRAM' => 'Persentase Fasilitas Pelayanan Kesehatan dengan Perbekalan Kesehatan Sesuai Standar',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '95',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    19 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Sediaan Farmasi, Alat Kesehatan dan Makanan Minuman',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas dan Distribusi Sediaan Farmasi, Alat Kesehatan, dan Makanan Minuman',
        'IK PROGRAM' => 'Persentase Pangan IRT Aman dan Bermutu',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '75',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    20 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Sediaan Farmasi, Alat Kesehatan dan Makanan Minuman',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas dan Distribusi Sediaan Farmasi, Alat Kesehatan, dan Makanan Minuman',
        'IK PROGRAM' => 'Persentase Sarana Produksi IRTP yang Memenuhi Ketentuan',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '75',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    21 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Sediaan Farmasi, Alat Kesehatan dan Makanan Minuman',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas dan Distribusi Sediaan Farmasi, Alat Kesehatan, dan Makanan Minuman',
        'IK PROGRAM' => 'Persentase Apotek dan Toko Obat yang Mampu Memelihara Persyaratan Perizinan',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '93',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    22 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Kesehatan Masyarakat',
        'IK SASARAN RPJMD' => 'Angka Kematian Ibu (per 100.000 Kelahiran Hidup)
Prevalensi Stunting pada Balita
Insidensi Tuberkulosis (per 100.000 Penduduk)
Cakupan Kepesertaan Jaminan Kesehatan Nasional (JKN)
Angka Kematian Bayi (AKB) per 1000 Kelahiran Hidup
Usia Harapan Hidup (UHH)',
        'BASELINE IK SASARAN RPJMD' => '112
25,6
N/A
100
14
72,03',
        'TARGET IK SASARAN RPJMD' => '85
14,50
333
100
4
73,54',
        'SATUAN IK SASARAN RPJMD' => 'Angka
Persen
Kasus
Persen
Angka
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN
DINAS KESEHATAN',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan Masyarakat Bidang Kesehatan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Pemberdayaan Masyarakat Bidang Kesehatan',
        'IK PROGRAM' => 'Proporsi Penduduk dengan Aktivitas Fisik Cukup',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '80',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    23 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Pendidikan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Anak Usia Sekolah',
        'IK PROGRAM' => 'Angka Partisipasi Sekolah (7-15 Tahun)',
        'BASELINE IK PROGRAM' => '98,65',
        'TARGET IK PROGRAM' => '99,58',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    24 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Pendidikan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Anak Usia Sekolah',
        'IK PROGRAM' => 'Angka Partisipasi Sekolah (5-6 Tahun)',
        'BASELINE IK PROGRAM' => '88,15',
        'TARGET IK PROGRAM' => '96,12',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    25 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Pendidikan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Anak Usia Sekolah',
        'IK PROGRAM' => 'Angka Partisipasi Sekolah (7- 18 Tahun) kesetaraan',
        'BASELINE IK PROGRAM' => '45,79',
        'TARGET IK PROGRAM' => '74,23',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    26 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Pendidikan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Anak Usia Sekolah',
        'IK PROGRAM' => 'Persentase Anak Usia 4- 18 Tahun Penyandang Disabilitas yang Berpartisipasi dalam Pendidikan Khusus (APS)',
        'BASELINE IK PROGRAM' => '65,37',
        'TARGET IK PROGRAM' => '70,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    27 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Pendidikan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Anak Usia Sekolah',
        'IK PROGRAM' => 'Persentase PAUD yang Terakreditasi',
        'BASELINE IK PROGRAM' => '72,00',
        'TARGET IK PROGRAM' => '88,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    28 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Pendidikan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Anak Usia Sekolah',
        'IK PROGRAM' => 'Indeks Iklim keamanan Satuan Pendidikan SD',
        'BASELINE IK PROGRAM' => '68,21',
        'TARGET IK PROGRAM' => '80,00',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    29 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Pendidikan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Anak Usia Sekolah',
        'IK PROGRAM' => 'Indeks Iklim keamanan Satuan Pendidikan SMP',
        'BASELINE IK PROGRAM' => '68,98',
        'TARGET IK PROGRAM' => '80,00',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    30 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Pendidikan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Anak Usia Sekolah',
        'IK PROGRAM' => 'Indeks Iklim kebhinekaan Satuan Pendidikan SD',
        'BASELINE IK PROGRAM' => '63,96',
        'TARGET IK PROGRAM' => '80,00',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    31 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Pendidikan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Anak Usia Sekolah',
        'IK PROGRAM' => 'Indeks Iklim kebhinekaan Satuan Pendidikan SMP',
        'BASELINE IK PROGRAM' => '68,53',
        'TARGET IK PROGRAM' => '80,00',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    32 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Pendidikan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Anak Usia Sekolah',
        'IK PROGRAM' => 'Indeks Iklim Inklusivitas Satuan Pendidikan SD',
        'BASELINE IK PROGRAM' => '53,53',
        'TARGET IK PROGRAM' => '70,00',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    33 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Pendidikan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Anak Usia Sekolah',
        'IK PROGRAM' => 'Indeks Iklim Inklusivitas Satuan Pendidikan SMP',
        'BASELINE IK PROGRAM' => '56,24',
        'TARGET IK PROGRAM' => '70,00',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    34 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Pendidikan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Anak Usia Sekolah',
        'IK PROGRAM' => 'Persentase SD yang Terakreditasi',
        'BASELINE IK PROGRAM' => '13,48',
        'TARGET IK PROGRAM' => '73,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    35 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Pendidikan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Anak Usia Sekolah',
        'IK PROGRAM' => 'Persentase SMP yang Terakreditasi',
        'BASELINE IK PROGRAM' => '19,39',
        'TARGET IK PROGRAM' => '70,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    36 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Kurikulum',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kurikulum Pendidikan',
        'IK PROGRAM' => 'Persentase Satuan Pendidikan yang Mengembangkan Kurikulum Muatan Lokal',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '70',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    37 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pendidik dan Tenaga Kependidikan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Mutu dan Distribusi Pendidik dan Tenaga Kependidikan',
        'IK PROGRAM' => 'Indeks Pemerataan Guru',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '70',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    38 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pendidik dan Tenaga Kependidikan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Mutu dan Distribusi Pendidik dan Tenaga Kependidikan',
        'IK PROGRAM' => 'Persentase Pendidik yang Memiliki Ijazah Diploma Empat (D- IV) atau Sarjana (S1) Bidang Pendidikan Anak Usia Dini, Kependidikan Lain atau Psikologi.',
        'BASELINE IK PROGRAM' => '74,95',
        'TARGET IK PROGRAM' => '87',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    39 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pendidik dan Tenaga Kependidikan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Mutu dan Distribusi Pendidik dan Tenaga Kependidikan',
        'IK PROGRAM' => 'Persentase Pendidik yang Memiliki Sertifikat Pendidik Jenjang SD',
        'BASELINE IK PROGRAM' => '48,54',
        'TARGET IK PROGRAM' => '75',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    40 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pendidik dan Tenaga Kependidikan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Mutu dan Distribusi Pendidik dan Tenaga Kependidikan',
        'IK PROGRAM' => 'Persentase Pendidik yang Memiliki Sertifikat Pendidik Jenjang SMP',
        'BASELINE IK PROGRAM' => '46,04',
        'TARGET IK PROGRAM' => '75',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    41 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pembinaan Perpustakaan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Layanan Perpustakaan Sesuai Standar Nasional Perpustakaan',
        'IK PROGRAM' => 'Persentase Peningkatan Jumlah Pengunjung Perpustakaan Kabupaten Per Tahun',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '25',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERPUSTAKAAN DAN KEARSIPAN',
    ],
    42 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pembinaan Perpustakaan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Layanan Perpustakaan Sesuai Standar Nasional Perpustakaan',
        'IK PROGRAM' => 'Rasio Ketercukupan Koleksi Perpustakaan dengan Penduduk',
        'BASELINE IK PROGRAM' => '0,32',
        'TARGET IK PROGRAM' => '0,57',
        'SATUAN IK PROGRAM' => 'Rasio',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERPUSTAKAAN DAN KEARSIPAN',
    ],
    43 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Pendidikan yang Berkualitas dan Inklusif',
        'IK SASARAN RPJMD' => 'Jumlah Lulusan SMP yang Memiliki Kemampuan Bahasa Inggris dengan Score TOEFL Minimal 350
Rapor Mutu Pendidikan
Skor literasi SD/ Skor Kemampuan Literasi SD
Skor Numerasi SD /Skor Kemampuan Numerasi SD
Skor literasi SMP/ Skor Kemampuan Literasi SMP
Skor Numerasi SMP/ Skor Kemampuan Numerasi SMP
Indeks Pembangunan Literasi Masyarakat
Proporsi Penduduk Berusia 15 Tahun ke Atas yang Berkualifikasi Pendidikan Tinggi (%) Diploma/Sarjana/Magister/Doktor
Persentase Lulusan Pendidikan Menengah dan Tinggi yang Bekerja
Harapan Lama Sekolah
Rata-Rata Lama Sekolah Penduduk Usia diatas 15 Tahun',
        'BASELINE IK SASARAN RPJMD' => 'N/A
62,80
44,00
41,47
59,40
55,72
55,37
N/A
N/A
14,93
9,99',
        'TARGET IK SASARAN RPJMD' => '65,00
72,55
56,50
55,97
64,90
63,22
70,57
51,50
63,00
15,03
10,26',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen
Indeks
Persen
Persen
Tahun
Tahun',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PERPUSTAKAAN DAN KEARSIPAN
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Penempatan Tenaga Kerja',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Penempatan Tenaga Kerja',
        'IK PROGRAM' => 'Persentase Pencari Kerja yang Terdaftar dan Mendapatkan Pekerjaan',
        'BASELINE IK PROGRAM' => '18,40',
        'TARGET IK PROGRAM' => '30',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS TRANSMIGRASI DAN TENAGA KERJA',
    ],
    44 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Memperluas Perlindungan Sosial bagi Masyarakat',
        'IK SASARAN RPJMD' => 'Persentase Belanja Pemerintah untuk Perlindungan Sosial
Persentase Belanja CSR untuk Perlindungan Sosial',
        'BASELINE IK SASARAN RPJMD' => 'N/A
0,35',
        'TARGET IK SASARAN RPJMD' => '0,05
0,90',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS TRANSMIGRASI DAN TENAGA KERJA
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'PROGRAM PRIORITAS' => 'Program Hubungan Industrial',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pekerja Indonesia yang Terindungi',
        'IK PROGRAM' => 'Persentase Penyelesaian Masalah Ketenagakerjaan',
        'BASELINE IK PROGRAM' => '76,92',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS TRANSMIGRASI DAN TENAGA KERJA',
    ],
    45 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Memperluas Perlindungan Sosial bagi Masyarakat',
        'IK SASARAN RPJMD' => 'Persentase Belanja Pemerintah untuk Perlindungan Sosial
Persentase Belanja CSR untuk Perlindungan Sosial',
        'BASELINE IK SASARAN RPJMD' => 'N/A
0,35',
        'TARGET IK SASARAN RPJMD' => '0,05
0,90',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS TRANSMIGRASI DAN TENAGA KERJA
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'PROGRAM PRIORITAS' => 'Program Koordinasi dan Sinkronisasi Perencanaan Pembangunan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Perencanaan Pembangunan Bidang Pemerintahan dan Pembangunan Manusia',
        'IK PROGRAM' => 'Persentase Keselarasan RKPD dengan Renja PD pada Bidang Pemerintahan dan Pembangunan Manusia',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
    ],
    46 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Memperluas Perlindungan Sosial bagi Masyarakat',
        'IK SASARAN RPJMD' => 'Persentase Belanja Pemerintah untuk Perlindungan Sosial
Persentase Belanja CSR untuk Perlindungan Sosial',
        'BASELINE IK SASARAN RPJMD' => 'N/A
0,35',
        'TARGET IK SASARAN RPJMD' => '0,05
0,90',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS TRANSMIGRASI DAN TENAGA KERJA
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'PROGRAM PRIORITAS' => 'Program Koordinasi dan Sinkronisasi Perencanaan Pembangunan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Perencanaan Pembangunan Bidang Pemerintahan dan Pembangunan Manusia',
        'IK PROGRAM' => 'Persentase Keselarasan RKPD dengan Renja PD pada Bidang Infrastruktur dan Kewilayahan',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
    ],
    47 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Memperluas Perlindungan Sosial bagi Masyarakat',
        'IK SASARAN RPJMD' => 'Persentase Belanja Pemerintah untuk Perlindungan Sosial
Persentase Belanja CSR untuk Perlindungan Sosial',
        'BASELINE IK SASARAN RPJMD' => 'N/A
0,35',
        'TARGET IK SASARAN RPJMD' => '0,05
0,90',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS TRANSMIGRASI DAN TENAGA KERJA
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'PROGRAM PRIORITAS' => 'Program Koordinasi dan Sinkronisasi Perencanaan Pembangunan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Perencanaan Pembangunan Bidang Pemerintahan dan Pembangunan Manusia',
        'IK PROGRAM' => 'Persentase Keselarasan RKPD dengan Renja PD pada Bidang Perekonomian dan SDA',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
    ],
    48 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Aksesibilitas dan Partisipasi Perempuan dalam Pembangunan',
        'IK SASARAN RPJMD' => 'Jumlah Kelompok Usaha Perempuan yang Berhasil
Indeks Ketimpangan Gender (IKG)
Tingkat Partisipasi Angkatan Kerja Perempuan',
        'BASELINE IK SASARAN RPJMD' => '50
0,231
47,23',
        'TARGET IK SASARAN RPJMD' => '67
0,228
52,48',
        'SATUAN IK SASARAN RPJMD' => 'Kelompok
Indeks
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
        'PROGRAM PRIORITAS' => 'Program Pengarusutamaan Gender dan Pemberdayaan Perempuan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas dan Efektivitas Pennyelenggaraan PUG dan Peran Perempuan dalam Pembangunan',
        'IK PROGRAM' => 'Indeks Pembangunan Gender (IPG)',
        'BASELINE IK PROGRAM' => '85,98',
        'TARGET IK PROGRAM' => '86,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
    ],
    49 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Aksesibilitas dan Partisipasi Perempuan dalam Pembangunan',
        'IK SASARAN RPJMD' => 'Jumlah Kelompok Usaha Perempuan yang Berhasil
Indeks Ketimpangan Gender (IKG)
Tingkat Partisipasi Angkatan Kerja Perempuan',
        'BASELINE IK SASARAN RPJMD' => '50
0,231
47,23',
        'TARGET IK SASARAN RPJMD' => '67
0,228
52,48',
        'SATUAN IK SASARAN RPJMD' => 'Kelompok
Indeks
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Sistem Data Gender dan Anak',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pemanfaatan Data Gender dan Anak',
        'IK PROGRAM' => 'Tersedianya Profil Gender',
        'BASELINE IK PROGRAM' => '-',
        'TARGET IK PROGRAM' => '5',
        'SATUAN IK PROGRAM' => 'Dokumen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
    ],
    50 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Meningkatnya Aksesibilitas dan Partisipasi Perempuan dalam Pembangunan',
        'IK SASARAN RPJMD' => 'Jumlah Kelompok Usaha Perempuan yang Berhasil
Indeks Ketimpangan Gender (IKG)
Tingkat Partisipasi Angkatan Kerja Perempuan',
        'BASELINE IK SASARAN RPJMD' => '50
0,231
47,23',
        'TARGET IK SASARAN RPJMD' => '67
0,228
52,48',
        'SATUAN IK SASARAN RPJMD' => 'Kelompok
Indeks
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Kualitas Keluarga',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Keluarga dalam Mendukung Kesetataraan Gender, Pemenuhan Hak, serta Perlindungan Perempuan dan Anak',
        'IK PROGRAM' => 'Persentase Keluarga Berkualitas',
        'BASELINE IK PROGRAM' => '31,06',
        'TARGET IK PROGRAM' => '45,96',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
    ],
    51 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Terpenuhinya Hak-hak Anak',
        'IK SASARAN RPJMD' => 'Persentase Gampong Ramah Anak
Jumlah Anak Terlantar dan Rentan Terlantar yang Terpenuhi Layanan Dasar
Persentase Sekolah Ramah Anak Jenjang SD/SMP
Indeks Pembangunan Berwawasan Kependudukan (IPBK)
Indeks Pembangunan Keluarga (iBangga)',
        'BASELINE IK SASARAN RPJMD' => '1,55
144
12,38
66,10
66,95',
        'TARGET IK SASARAN RPJMD' => '7,79
90
30,73
70,90
71,90',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Orang
Persen
Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS SOSIAL
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Sistem Data Gender dan Anak',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pemanfaatan Data Gender dan Anak',
        'IK PROGRAM' => 'Tersedianya Profil Gender',
        'BASELINE IK PROGRAM' => '-',
        'TARGET IK PROGRAM' => '5',
        'SATUAN IK PROGRAM' => 'Dokumen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
    ],
    52 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Terpenuhinya Hak-hak Anak',
        'IK SASARAN RPJMD' => 'Persentase Gampong Ramah Anak
Jumlah Anak Terlantar dan Rentan Terlantar yang Terpenuhi Layanan Dasar
Persentase Sekolah Ramah Anak Jenjang SD/SMP
Indeks Pembangunan Berwawasan Kependudukan (IPBK)
Indeks Pembangunan Keluarga (iBangga)',
        'BASELINE IK SASARAN RPJMD' => '1,55
144
12,38
66,10
66,95',
        'TARGET IK SASARAN RPJMD' => '7,79
90
30,73
70,90
71,90',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Orang
Persen
Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS SOSIAL
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
        'PROGRAM PRIORITAS' => 'Program Pemenuhan Hak Anak (PHA)',
        'OUTCOME PROGRAM PRIORITAS' => 'Terjaminnya Pemenuhan Hak Semua Anak secara Komprehensif',
        'IK PROGRAM' => 'Indeks Pemenuhan Hak Anak (IPHA)',
        'BASELINE IK PROGRAM' => '50,00',
        'TARGET IK PROGRAM' => '73,32',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
    ],
    53 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Terpenuhinya Hak-hak Anak',
        'IK SASARAN RPJMD' => 'Persentase Gampong Ramah Anak
Jumlah Anak Terlantar dan Rentan Terlantar yang Terpenuhi Layanan Dasar
Persentase Sekolah Ramah Anak Jenjang SD/SMP
Indeks Pembangunan Berwawasan Kependudukan (IPBK)
Indeks Pembangunan Keluarga (iBangga)',
        'BASELINE IK SASARAN RPJMD' => '1,55
144
12,38
66,10
66,95',
        'TARGET IK SASARAN RPJMD' => '7,79
90
30,73
70,90
71,90',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Orang
Persen
Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS SOSIAL
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
        'PROGRAM PRIORITAS' => 'Program Pembinaan Keluarga Berencana (KB)',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pemberdayaan dan Peran Serta Masyarakat dalam Pembinaan Keluarga Berencana (KB)',
        'IK PROGRAM' => 'Persentase Pasca Persalinan',
        'BASELINE IK PROGRAM' => '79,17',
        'TARGET IK PROGRAM' => '79,65',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
    ],
    54 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Terpenuhinya Hak-hak Anak',
        'IK SASARAN RPJMD' => 'Persentase Gampong Ramah Anak
Jumlah Anak Terlantar dan Rentan Terlantar yang Terpenuhi Layanan Dasar
Persentase Sekolah Ramah Anak Jenjang SD/SMP
Indeks Pembangunan Berwawasan Kependudukan (IPBK)
Indeks Pembangunan Keluarga (iBangga)',
        'BASELINE IK SASARAN RPJMD' => '1,55
144
12,38
66,10
66,95',
        'TARGET IK SASARAN RPJMD' => '7,79
90
30,73
70,90
71,90',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Orang
Persen
Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS SOSIAL
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
        'PROGRAM PRIORITAS' => 'Program Pembinaan Keluarga Berencana (KB)',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pemberdayaan dan Peran Serta Masyarakat dalam Pembinaan Keluarga Berencana (KB)',
        'IK PROGRAM' => 'Persentase Penggunaan Kontrasepsi Jangka Panjang (MKJP)',
        'BASELINE IK PROGRAM' => '8,92',
        'TARGET IK PROGRAM' => '12,50',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
    ],
    55 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Terpenuhinya Hak-hak Anak',
        'IK SASARAN RPJMD' => 'Persentase Gampong Ramah Anak
Jumlah Anak Terlantar dan Rentan Terlantar yang Terpenuhi Layanan Dasar
Persentase Sekolah Ramah Anak Jenjang SD/SMP
Indeks Pembangunan Berwawasan Kependudukan (IPBK)
Indeks Pembangunan Keluarga (iBangga)',
        'BASELINE IK SASARAN RPJMD' => '1,55
144
12,38
66,10
66,95',
        'TARGET IK SASARAN RPJMD' => '7,79
90
30,73
70,90
71,90',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Orang
Persen
Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS SOSIAL
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan dan Peningkatan Keluarga Sejahtera (KS)',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pemberdayaan dan Peran Serta Masyarakat dalam Mewujudkan Keluarga Sejahtera (KS)',
        'IK PROGRAM' => 'Indeks Pengasuhan Keluarga Remaja',
        'BASELINE IK PROGRAM' => '87,24',
        'TARGET IK PROGRAM' => '92,48',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
    ],
    56 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Terpenuhinya Hak-hak Anak',
        'IK SASARAN RPJMD' => 'Persentase Gampong Ramah Anak
Jumlah Anak Terlantar dan Rentan Terlantar yang Terpenuhi Layanan Dasar
Persentase Sekolah Ramah Anak Jenjang SD/SMP
Indeks Pembangunan Berwawasan Kependudukan (IPBK)
Indeks Pembangunan Keluarga (iBangga)',
        'BASELINE IK SASARAN RPJMD' => '1,55
144
12,38
66,10
66,95',
        'TARGET IK SASARAN RPJMD' => '7,79
90
30,73
70,90
71,90',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Orang
Persen
Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS SOSIAL
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan dan Peningkatan Keluarga Sejahtera (KS)',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pemberdayaan dan Peran Serta Masyarakat dalam Mewujudkan Keluarga Sejahtera (KS)',
        'IK PROGRAM' => 'Indeks Lansia Berdaya',
        'BASELINE IK PROGRAM' => '57,43',
        'TARGET IK PROGRAM' => '63,69',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
    ],
    57 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Terpenuhinya Hak-hak Anak',
        'IK SASARAN RPJMD' => 'Persentase Gampong Ramah Anak
Jumlah Anak Terlantar dan Rentan Terlantar yang Terpenuhi Layanan Dasar
Persentase Sekolah Ramah Anak Jenjang SD/SMP
Indeks Pembangunan Berwawasan Kependudukan (IPBK)
Indeks Pembangunan Keluarga (iBangga)',
        'BASELINE IK SASARAN RPJMD' => '1,55
144
12,38
66,10
66,95',
        'TARGET IK SASARAN RPJMD' => '7,79
90
30,73
70,90
71,90',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Orang
Persen
Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS SOSIAL
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan dan Peningkatan Keluarga Sejahtera (KS)',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pemberdayaan dan Peran Serta Masyarakat dalam Mewujudkan Keluarga Sejahtera (KS)',
        'IK PROGRAM' => 'Persentase Kampung Keluarga Berkualitas Mandiri',
        'BASELINE IK PROGRAM' => '49,50',
        'TARGET IK PROGRAM' => '52,80',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
    ],
    58 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Terpenuhinya Hak-hak Anak',
        'IK SASARAN RPJMD' => 'Persentase Gampong Ramah Anak
Jumlah Anak Terlantar dan Rentan Terlantar yang Terpenuhi Layanan Dasar
Persentase Sekolah Ramah Anak Jenjang SD/SMP
Indeks Pembangunan Berwawasan Kependudukan (IPBK)
Indeks Pembangunan Keluarga (iBangga)',
        'BASELINE IK SASARAN RPJMD' => '1,55
144
12,38
66,10
66,95',
        'TARGET IK SASARAN RPJMD' => '7,79
90
30,73
70,90
71,90',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Orang
Persen
Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS SOSIAL
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
        'PROGRAM PRIORITAS' => 'Program Rehabilitasi Sosial',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Rehabilitasi Sosial',
        'IK PROGRAM' => 'Persentase Penyandang Disabilitas Terlantar yang Terpenuhi Kebutuhan Dasarnya',
        'BASELINE IK PROGRAM' => '60,15',
        'TARGET IK PROGRAM' => '90',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SOSIAL',
    ],
    59 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Terpenuhinya Hak-hak Anak',
        'IK SASARAN RPJMD' => 'Persentase Gampong Ramah Anak
Jumlah Anak Terlantar dan Rentan Terlantar yang Terpenuhi Layanan Dasar
Persentase Sekolah Ramah Anak Jenjang SD/SMP
Indeks Pembangunan Berwawasan Kependudukan (IPBK)
Indeks Pembangunan Keluarga (iBangga)',
        'BASELINE IK SASARAN RPJMD' => '1,55
144
12,38
66,10
66,95',
        'TARGET IK SASARAN RPJMD' => '7,79
90
30,73
70,90
71,90',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Orang
Persen
Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS SOSIAL
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
        'PROGRAM PRIORITAS' => 'Program Rehabilitasi Sosial',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Rehabilitasi Sosial',
        'IK PROGRAM' => 'Persentase Anak Terlantar yang Terpenuhi Kebutuhan Dasarnya',
        'BASELINE IK PROGRAM' => '95,00',
        'TARGET IK PROGRAM' => '98',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SOSIAL',
    ],
    60 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Terpenuhinya Hak-hak Anak',
        'IK SASARAN RPJMD' => 'Persentase Gampong Ramah Anak
Jumlah Anak Terlantar dan Rentan Terlantar yang Terpenuhi Layanan Dasar
Persentase Sekolah Ramah Anak Jenjang SD/SMP
Indeks Pembangunan Berwawasan Kependudukan (IPBK)
Indeks Pembangunan Keluarga (iBangga)',
        'BASELINE IK SASARAN RPJMD' => '1,55
144
12,38
66,10
66,95',
        'TARGET IK SASARAN RPJMD' => '7,79
90
30,73
70,90
71,90',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Orang
Persen
Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS SOSIAL
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
        'PROGRAM PRIORITAS' => 'Program Rehabilitasi Sosial',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Rehabilitasi Sosial',
        'IK PROGRAM' => 'Persentase Usia Lanjut Terlantar yang Terpenuhi Kebutuhan Dasarnya',
        'BASELINE IK PROGRAM' => '95,33',
        'TARGET IK PROGRAM' => '98',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SOSIAL',
    ],
    61 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Terpenuhinya Hak-hak Anak',
        'IK SASARAN RPJMD' => 'Persentase Gampong Ramah Anak
Jumlah Anak Terlantar dan Rentan Terlantar yang Terpenuhi Layanan Dasar
Persentase Sekolah Ramah Anak Jenjang SD/SMP
Indeks Pembangunan Berwawasan Kependudukan (IPBK)
Indeks Pembangunan Keluarga (iBangga)',
        'BASELINE IK SASARAN RPJMD' => '1,55
144
12,38
66,10
66,95',
        'TARGET IK SASARAN RPJMD' => '7,79
90
30,73
70,90
71,90',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Orang
Persen
Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS SOSIAL
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
        'PROGRAM PRIORITAS' => 'Program Rehabilitasi Sosial',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Rehabilitasi Sosial',
        'IK PROGRAM' => 'Persentase Gelandang dan Pengemis Terlantar yang Terpenuhi kebutuhan Dasarnya',
        'BASELINE IK PROGRAM' => '80,00',
        'TARGET IK PROGRAM' => '92',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SOSIAL',
    ],
    62 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Terpenuhinya Hak-hak Anak',
        'IK SASARAN RPJMD' => 'Persentase Gampong Ramah Anak
Jumlah Anak Terlantar dan Rentan Terlantar yang Terpenuhi Layanan Dasar
Persentase Sekolah Ramah Anak Jenjang SD/SMP
Indeks Pembangunan Berwawasan Kependudukan (IPBK)
Indeks Pembangunan Keluarga (iBangga)',
        'BASELINE IK SASARAN RPJMD' => '1,55
144
12,38
66,10
66,95',
        'TARGET IK SASARAN RPJMD' => '7,79
90
30,73
70,90
71,90',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Orang
Persen
Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS SOSIAL
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
        'PROGRAM PRIORITAS' => 'Program Rehabilitasi Sosial',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Rehabilitasi Sosial',
        'IK PROGRAM' => 'Persentase PPKS Lainnya diluar HIV/AIDS dan NAPZA yang Terpenuhi kebutuhan Dasarnya',
        'BASELINE IK PROGRAM' => '65,00',
        'TARGET IK PROGRAM' => '90',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SOSIAL',
    ],
    63 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Terpenuhinya Hak-hak Anak',
        'IK SASARAN RPJMD' => 'Persentase Gampong Ramah Anak
Jumlah Anak Terlantar dan Rentan Terlantar yang Terpenuhi Layanan Dasar
Persentase Sekolah Ramah Anak Jenjang SD/SMP
Indeks Pembangunan Berwawasan Kependudukan (IPBK)
Indeks Pembangunan Keluarga (iBangga)',
        'BASELINE IK SASARAN RPJMD' => '1,55
144
12,38
66,10
66,95',
        'TARGET IK SASARAN RPJMD' => '7,79
90
30,73
70,90
71,90',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Orang
Persen
Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS SOSIAL
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
        'PROGRAM PRIORITAS' => 'Program Pengendalian Penduduk',
        'OUTCOME PROGRAM PRIORITAS' => 'Terkendalinya Pertambahan Jumlah Penduduk',
        'IK PROGRAM' => 'Angka Kelahiran Total (Total Fertilty Rate/TFR)',
        'BASELINE IK PROGRAM' => '2,18',
        'TARGET IK PROGRAM' => '2,17',
        'SATUAN IK PROGRAM' => 'Nilai',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
    ],
    64 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Percepatan Transformasi Sosial dalam Kehidupan Masyarakat',
        'IK TUJUAN RPJMD' => 'Tingkat Kemiskinan
Indeks Pembangunan Manusia (IPM)
Cakupan Kepesertaan Jaminan Sosial Ketenagakerjaan',
        'BASELINE IK TUJUAN RPJMD' => '17,60
75,45
42,90',
        'TARGET IK TUJUAN RPJMD' => '13,50-14,50
77,57
48,00',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Indeks
Persen',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
DINAS TRANSMIGRASI DAN TENAGA KERJA',
        'SASARAN RPJMD' => 'Terpenuhinya Hak-hak Anak',
        'IK SASARAN RPJMD' => 'Persentase Gampong Ramah Anak
Jumlah Anak Terlantar dan Rentan Terlantar yang Terpenuhi Layanan Dasar
Persentase Sekolah Ramah Anak Jenjang SD/SMP
Indeks Pembangunan Berwawasan Kependudukan (IPBK)
Indeks Pembangunan Keluarga (iBangga)',
        'BASELINE IK SASARAN RPJMD' => '1,55
144
12,38
66,10
66,95',
        'TARGET IK SASARAN RPJMD' => '7,79
90
30,73
70,90
71,90',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Orang
Persen
Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS SOSIAL
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA
DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
        'PROGRAM PRIORITAS' => 'Program Pengendalian Penduduk',
        'OUTCOME PROGRAM PRIORITAS' => 'Terkendalinya Pertambahan Jumlah Penduduk',
        'IK PROGRAM' => 'Rate Nett Recent Migration',
        'BASELINE IK PROGRAM' => '75,28',
        'TARGET IK PROGRAM' => '81,04',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
    ],
    65 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Pertumbuhan Ekonomi yang Tinggi dan Berkualitas',
        'IK TUJUAN RPJMD' => 'Tingkat Pertumbuhan Ekonomi
PDRB/kapita
Indeks Gini',
        'BASELINE IK TUJUAN RPJMD' => '7,50
67,94 (ADHB) 41,89 (ADHK)
0,237',
        'TARGET IK TUJUAN RPJMD' => '5,70-6,60
81,34 (ADHB) 47 (ADHK)
0,240',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Juta Rupiah
Indeks',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
Tidak Ada Data',
        'SASARAN RPJMD' => 'Meningkatnya Ketersediaan Lapangan Pekerjaan',
        'IK SASARAN RPJMD' => 'Tingkat Pengangguran Terbuka
Pertumbuhan UMKM/IKM
Persentase Penyandang Disabilitas Bekerja di Pemerintahan dan BUMN
Persentase Penyandang Disabilitas Bekerja di Perusahaan Swasta
Proporsi Jumlah Usaha Kecil dan Menengah (UKM) Non Pertanian pada Level Kabupaten
Proporsi Jumlah Industri Kecil dan Menengah (IKM) pada Level Kabupaten',
        'BASELINE IK SASARAN RPJMD' => '5,58
2,17
N/A
N/A
N/A
N/A',
        'TARGET IK SASARAN RPJMD' => '5,00
3,20
0,08
0,08
89,24
1,82',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'Tidak Ada Data
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan Usaha Menengah, Usaha Kecil, dan Usaha Mikro (UMKM)',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas UMKM yang Tangguh dan Mandiri',
        'IK PROGRAM' => 'Persentase Peningkatan Pendapatan UMKM',
        'BASELINE IK PROGRAM' => '34,88',
        'TARGET IK PROGRAM' => '7,00-7,50',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
    ],
    66 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Pertumbuhan Ekonomi yang Tinggi dan Berkualitas',
        'IK TUJUAN RPJMD' => 'Tingkat Pertumbuhan Ekonomi
PDRB/kapita
Indeks Gini',
        'BASELINE IK TUJUAN RPJMD' => '7,50
67,94 (ADHB) 41,89 (ADHK)
0,237',
        'TARGET IK TUJUAN RPJMD' => '5,70-6,60
81,34 (ADHB) 47 (ADHK)
0,240',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Juta Rupiah
Indeks',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
Tidak Ada Data',
        'SASARAN RPJMD' => 'Meningkatnya Ketersediaan Lapangan Pekerjaan',
        'IK SASARAN RPJMD' => 'Tingkat Pengangguran Terbuka
Pertumbuhan UMKM/IKM
Persentase Penyandang Disabilitas Bekerja di Pemerintahan dan BUMN
Persentase Penyandang Disabilitas Bekerja di Perusahaan Swasta
Proporsi Jumlah Usaha Kecil dan Menengah (UKM) Non Pertanian pada Level Kabupaten
Proporsi Jumlah Industri Kecil dan Menengah (IKM) pada Level Kabupaten',
        'BASELINE IK SASARAN RPJMD' => '5,58
2,17
N/A
N/A
N/A
N/A',
        'TARGET IK SASARAN RPJMD' => '5,00
3,20
0,08
0,08
89,24
1,82',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'Tidak Ada Data
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Pengembangan UMKM',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Daya Saing UMKM',
        'IK PROGRAM' => 'Persentase Usaha Mikro Menjadi Usaha kecil dan Menengah',
        'BASELINE IK PROGRAM' => '5,98',
        'TARGET IK PROGRAM' => '5',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
    ],
    67 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Pertumbuhan Ekonomi yang Tinggi dan Berkualitas',
        'IK TUJUAN RPJMD' => 'Tingkat Pertumbuhan Ekonomi
PDRB/kapita
Indeks Gini',
        'BASELINE IK TUJUAN RPJMD' => '7,50
67,94 (ADHB) 41,89 (ADHK)
0,237',
        'TARGET IK TUJUAN RPJMD' => '5,70-6,60
81,34 (ADHB) 47 (ADHK)
0,240',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Juta Rupiah
Indeks',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
Tidak Ada Data',
        'SASARAN RPJMD' => 'Meningkatnya Ketersediaan Lapangan Pekerjaan',
        'IK SASARAN RPJMD' => 'Tingkat Pengangguran Terbuka
Pertumbuhan UMKM/IKM
Persentase Penyandang Disabilitas Bekerja di Pemerintahan dan BUMN
Persentase Penyandang Disabilitas Bekerja di Perusahaan Swasta
Proporsi Jumlah Usaha Kecil dan Menengah (UKM) Non Pertanian pada Level Kabupaten
Proporsi Jumlah Industri Kecil dan Menengah (IKM) pada Level Kabupaten',
        'BASELINE IK SASARAN RPJMD' => '5,58
2,17
N/A
N/A
N/A
N/A',
        'TARGET IK SASARAN RPJMD' => '5,00
3,20
0,08
0,08
89,24
1,82',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen
Persen
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'Tidak Ada Data
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS TRANSMIGRASI DAN TENAGA KERJA
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Penempatan Tenaga Kerja',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Produktivitas Tenaga Kerja',
        'IK PROGRAM' => 'Persentase Pencari Kerja yang Terdaftar dan Mendapatkan Pekerjaan',
        'BASELINE IK PROGRAM' => '18,40',
        'TARGET IK PROGRAM' => '30',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS TRANSMIGRASI DAN TENAGA KERJA',
    ],
    68 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Pertumbuhan Ekonomi yang Tinggi dan Berkualitas',
        'IK TUJUAN RPJMD' => 'Tingkat Pertumbuhan Ekonomi
PDRB/kapita
Indeks Gini',
        'BASELINE IK TUJUAN RPJMD' => '7,50
67,94 (ADHB) 41,89 (ADHK)
0,237',
        'TARGET IK TUJUAN RPJMD' => '5,70-6,60
81,34 (ADHB) 47 (ADHK)
0,240',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Juta Rupiah
Indeks',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
Tidak Ada Data',
        'SASARAN RPJMD' => 'Meningkatnya Produksi serta Nilai Tambah Produk/Komoditi',
        'IK SASARAN RPJMD' => 'Jumlah Pelaku Ekonomi Kreatif
Rasio PDRB Transportasi dan Pergudangan
Rasio PDRB Penyediaan Akomodasi Makan dan Minum
Kontribusi PDRB Industri Pengolahan
Pembentukan Modal Tetap Bruto (% PDRB)
Ekspor Barang dan Jasa (% PDRB)',
        'BASELINE IK SASARAN RPJMD' => '10
N/A
N/A
1,81
N/A
11,6',
        'TARGET IK SASARAN RPJMD' => '45
3,65
1,84
3,20
30,8
14,50',
        'SATUAN IK SASARAN RPJMD' => 'Orang
Persen
Persen
Persen
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA
DINAS PERHUBUNGAN
DINAS PARIWISATA PEMUDA DAN OLAHRAGA
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Sumber Daya Pariwisata dan Ekonomi Kreatif',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas SDM Pariwisata dan Ekonomi Kreatif',
        'IK PROGRAM' => 'Persentase Usaha Ekonomi Kreatif',
        'BASELINE IK PROGRAM' => '28,99',
        'TARGET IK PROGRAM' => '33',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
    ],
    69 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Pertumbuhan Ekonomi yang Tinggi dan Berkualitas',
        'IK TUJUAN RPJMD' => 'Tingkat Pertumbuhan Ekonomi
PDRB/kapita
Indeks Gini',
        'BASELINE IK TUJUAN RPJMD' => '7,50
67,94 (ADHB) 41,89 (ADHK)
0,237',
        'TARGET IK TUJUAN RPJMD' => '5,70-6,60
81,34 (ADHB) 47 (ADHK)
0,240',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Juta Rupiah
Indeks',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
Tidak Ada Data',
        'SASARAN RPJMD' => 'Meningkatnya Produksi serta Nilai Tambah Produk/Komoditi',
        'IK SASARAN RPJMD' => 'Jumlah Pelaku Ekonomi Kreatif
Rasio PDRB Transportasi dan Pergudangan
Rasio PDRB Penyediaan Akomodasi Makan dan Minum
Kontribusi PDRB Industri Pengolahan
Pembentukan Modal Tetap Bruto (% PDRB)
Ekspor Barang dan Jasa (% PDRB)',
        'BASELINE IK SASARAN RPJMD' => '10
N/A
N/A
1,81
N/A
11,6',
        'TARGET IK SASARAN RPJMD' => '45
3,65
1,84
3,20
30,8
14,50',
        'SATUAN IK SASARAN RPJMD' => 'Orang
Persen
Persen
Persen
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA
DINAS PERHUBUNGAN
DINAS PARIWISATA PEMUDA DAN OLAHRAGA
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Ekonomi Kreatif Melalui Pemanfaatan dan Perlindungan Hak Kekayaan Intelektual',
        'OUTCOME PROGRAM PRIORITAS' => 'Jumlah Pelaku Ekonomi Kreatif yang Memiliki Kekayaan Intelektual',
        'IK PROGRAM' => 'Persentase Ekonomi Kreatif yang Memiliki kekayaan Intelektual',
        'BASELINE IK PROGRAM' => '1,00',
        'TARGET IK PROGRAM' => '6,85',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
    ],
    70 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Pertumbuhan Ekonomi yang Tinggi dan Berkualitas',
        'IK TUJUAN RPJMD' => 'Tingkat Pertumbuhan Ekonomi
PDRB/kapita
Indeks Gini',
        'BASELINE IK TUJUAN RPJMD' => '7,50
67,94 (ADHB) 41,89 (ADHK)
0,237',
        'TARGET IK TUJUAN RPJMD' => '5,70-6,60
81,34 (ADHB) 47 (ADHK)
0,240',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Juta Rupiah
Indeks',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
Tidak Ada Data',
        'SASARAN RPJMD' => 'Meningkatnya Produksi serta Nilai Tambah Produk/Komoditi',
        'IK SASARAN RPJMD' => 'Jumlah Pelaku Ekonomi Kreatif
Rasio PDRB Transportasi dan Pergudangan
Rasio PDRB Penyediaan Akomodasi Makan dan Minum
Kontribusi PDRB Industri Pengolahan
Pembentukan Modal Tetap Bruto (% PDRB)
Ekspor Barang dan Jasa (% PDRB)',
        'BASELINE IK SASARAN RPJMD' => '10
N/A
N/A
1,81
N/A
11,6',
        'TARGET IK SASARAN RPJMD' => '45
3,65
1,84
3,20
30,8
14,50',
        'SATUAN IK SASARAN RPJMD' => 'Orang
Persen
Persen
Persen
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA
DINAS PERHUBUNGAN
DINAS PARIWISATA PEMUDA DAN OLAHRAGA
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan Usaha Menengah, Usaha Kecil, dan Usaha Mikro (UMKM)',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas UMKM yang Tangguh dan Mandiri',
        'IK PROGRAM' => 'Persentase Peningkatan Pendapatan UMKM',
        'BASELINE IK PROGRAM' => '34,88',
        'TARGET IK PROGRAM' => '7,00-7,50',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
    ],
    71 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Pertumbuhan Ekonomi yang Tinggi dan Berkualitas',
        'IK TUJUAN RPJMD' => 'Tingkat Pertumbuhan Ekonomi
PDRB/kapita
Indeks Gini',
        'BASELINE IK TUJUAN RPJMD' => '7,50
67,94 (ADHB) 41,89 (ADHK)
0,237',
        'TARGET IK TUJUAN RPJMD' => '5,70-6,60
81,34 (ADHB) 47 (ADHK)
0,240',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Juta Rupiah
Indeks',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
Tidak Ada Data',
        'SASARAN RPJMD' => 'Meningkatnya Produksi serta Nilai Tambah Produk/Komoditi',
        'IK SASARAN RPJMD' => 'Jumlah Pelaku Ekonomi Kreatif
Rasio PDRB Transportasi dan Pergudangan
Rasio PDRB Penyediaan Akomodasi Makan dan Minum
Kontribusi PDRB Industri Pengolahan
Pembentukan Modal Tetap Bruto (% PDRB)
Ekspor Barang dan Jasa (% PDRB)',
        'BASELINE IK SASARAN RPJMD' => '10
N/A
N/A
1,81
N/A
11,6',
        'TARGET IK SASARAN RPJMD' => '45
3,65
1,84
3,20
30,8
14,50',
        'SATUAN IK SASARAN RPJMD' => 'Orang
Persen
Persen
Persen
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA
DINAS PERHUBUNGAN
DINAS PARIWISATA PEMUDA DAN OLAHRAGA
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Lalu Lintas dan Angkutan Jalan (LLAJ)',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Transportasi Darat',
        'IK PROGRAM' => 'Cakupan Trayek Angkutan',
        'BASELINE IK PROGRAM' => '2,00',
        'TARGET IK PROGRAM' => '3',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERHUBUNGAN',
    ],
    72 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Pertumbuhan Ekonomi yang Tinggi dan Berkualitas',
        'IK TUJUAN RPJMD' => 'Tingkat Pertumbuhan Ekonomi
PDRB/kapita
Indeks Gini',
        'BASELINE IK TUJUAN RPJMD' => '7,50
67,94 (ADHB) 41,89 (ADHK)
0,237',
        'TARGET IK TUJUAN RPJMD' => '5,70-6,60
81,34 (ADHB) 47 (ADHK)
0,240',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Juta Rupiah
Indeks',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
Tidak Ada Data',
        'SASARAN RPJMD' => 'Meningkatnya Produksi serta Nilai Tambah Produk/Komoditi',
        'IK SASARAN RPJMD' => 'Jumlah Pelaku Ekonomi Kreatif
Rasio PDRB Transportasi dan Pergudangan
Rasio PDRB Penyediaan Akomodasi Makan dan Minum
Kontribusi PDRB Industri Pengolahan
Pembentukan Modal Tetap Bruto (% PDRB)
Ekspor Barang dan Jasa (% PDRB)',
        'BASELINE IK SASARAN RPJMD' => '10
N/A
N/A
1,81
N/A
11,6',
        'TARGET IK SASARAN RPJMD' => '45
3,65
1,84
3,20
30,8
14,50',
        'SATUAN IK SASARAN RPJMD' => 'Orang
Persen
Persen
Persen
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA
DINAS PERHUBUNGAN
DINAS PARIWISATA PEMUDA DAN OLAHRAGA
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Ekspor',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya ekspor bersih perdagangan',
        'IK PROGRAM' => 'Ekspor Bersih Perdagangan',
        'BASELINE IK PROGRAM' => '958,8',
        'TARGET IK PROGRAM' => '1887,82',
        'SATUAN IK PROGRAM' => 'Milyar Rupiah',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
    ],
    73 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Pertumbuhan Ekonomi yang Tinggi dan Berkualitas',
        'IK TUJUAN RPJMD' => 'Tingkat Pertumbuhan Ekonomi
PDRB/kapita
Indeks Gini',
        'BASELINE IK TUJUAN RPJMD' => '7,50
67,94 (ADHB) 41,89 (ADHK)
0,237',
        'TARGET IK TUJUAN RPJMD' => '5,70-6,60
81,34 (ADHB) 47 (ADHK)
0,240',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Juta Rupiah
Indeks',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
Tidak Ada Data',
        'SASARAN RPJMD' => 'Terwujudnya Stabilitas Ekonomi',
        'IK SASARAN RPJMD' => 'Inflasi
Total Dana Pihak Ketiga/PDRB
Total Kredit/PDRB',
        'BASELINE IK SASARAN RPJMD' => '3,29
N/A
N/A',
        'TARGET IK SASARAN RPJMD' => '2,50-3,50
27,00
32,30',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH
BADAN PENGELOLAAN KEUANGAN DAERAH
BADAN PENGELOLAAN KEUANGAN DAERAH',
        'PROGRAM PRIORITAS' => 'Program Stabilisasi Harga Barang Kebutuhan Pokok dan Barang Penting',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kelancaran distribusi dan Stabilitas Harga Barang Kebutuhan Pokok dan Barang Penting',
        'IK PROGRAM' => 'Persentase Stabilitas Harga Kebutuhan Harga Barang Pokok',
        'BASELINE IK PROGRAM' => '3,29',
        'TARGET IK PROGRAM' => '2,50-4,50',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
    ],
    74 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Pertumbuhan Ekonomi yang Tinggi dan Berkualitas',
        'IK TUJUAN RPJMD' => 'Tingkat Pertumbuhan Ekonomi
PDRB/kapita
Indeks Gini',
        'BASELINE IK TUJUAN RPJMD' => '7,50
67,94 (ADHB) 41,89 (ADHK)
0,237',
        'TARGET IK TUJUAN RPJMD' => '5,70-6,60
81,34 (ADHB) 47 (ADHK)
0,240',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Juta Rupiah
Indeks',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
Tidak Ada Data',
        'SASARAN RPJMD' => 'Terwujudnya Stabilitas Ekonomi',
        'IK SASARAN RPJMD' => 'Inflasi
Total Dana Pihak Ketiga/PDRB
Total Kredit/PDRB',
        'BASELINE IK SASARAN RPJMD' => '3,29
N/A
N/A',
        'TARGET IK SASARAN RPJMD' => '2,50-3,50
27,00
32,30',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH
BADAN PENGELOLAAN KEUANGAN DAERAH
BADAN PENGELOLAAN KEUANGAN DAERAH',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Pendapatan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Upaya Ekstensifikasi dan Intensifikasi Pendapatan',
        'IK PROGRAM' => 'Cakupan Pembinaan dan Pengawasan Pengelolaan Pendapatan',
        'BASELINE IK PROGRAM' => '4',
        'TARGET IK PROGRAM' => '4',
        'SATUAN IK PROGRAM' => 'Kali',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PENGELOLAAN KEUANGAN DAERAH',
    ],
    75 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 1 : Mewujudkan Transformasi Sosial dan Ekonomi Guna Meningkatkan Daya Saing Kabupaten Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Pertumbuhan Ekonomi yang Tinggi dan Berkualitas',
        'IK TUJUAN RPJMD' => 'Tingkat Pertumbuhan Ekonomi
PDRB/kapita
Indeks Gini',
        'BASELINE IK TUJUAN RPJMD' => '7,50
67,94 (ADHB) 41,89 (ADHK)
0,237',
        'TARGET IK TUJUAN RPJMD' => '5,70-6,60
81,34 (ADHB) 47 (ADHK)
0,240',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Juta Rupiah
Indeks',
        'OPD IK TUJUAN RPJMD' => 'Tidak Ada Data
Tidak Ada Data
Tidak Ada Data',
        'SASARAN RPJMD' => 'Terwujudnya Stabilitas Ekonomi',
        'IK SASARAN RPJMD' => 'Inflasi
Total Dana Pihak Ketiga/PDRB
Total Kredit/PDRB',
        'BASELINE IK SASARAN RPJMD' => '3,29
N/A
N/A',
        'TARGET IK SASARAN RPJMD' => '2,50-3,50
27,00
32,30',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH
BADAN PENGELOLAAN KEUANGAN DAERAH
BADAN PENGELOLAAN KEUANGAN DAERAH',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Pendapatan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Upaya Ekstensifikasi dan Intensifikasi Pendapatan',
        'IK PROGRAM' => 'Persentase Penerapan Sistem Informasi Keuangan Berbasis Digital',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PENGELOLAAN KEUANGAN DAERAH',
    ],
    76 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Bersih, Akuntabel dan Transparan',
        'IK TUJUAN RPJMD' => 'Indeks Pengelolaan Keuangan Daerah
Indeks Survey Penilaian Integritas (SPI)
Indeks Reformasi Hukum
Indeks Reformasi Birokrasi',
        'BASELINE IK TUJUAN RPJMD' => '85,00
69,23
N/A
70,09 (BB)',
        'TARGET IK TUJUAN RPJMD' => '86,50
74,00
59,00
80,00-90,00 (A-)',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
INSPEKTORAT
SEKRETARIAT DAERAH
SEKRETARIAT DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Tranparansi Pengelolaan Anggaran',
        'IK SASARAN RPJMD' => 'Opini BPK
Indeks Pencegahan Korupsi MCP',
        'BASELINE IK SASARAN RPJMD' => 'WTP
88,52',
        'TARGET IK SASARAN RPJMD' => 'WTP
91,14',
        'SATUAN IK SASARAN RPJMD' => 'Opini
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
INSPEKTORAT',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Keuangan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Tata Kelola Anggaran',
        'IK PROGRAM' => 'Persentase Belanja Pegawai di Luar Tunjangan Guru yang Dialokasikan Melalui TKD',
        'BASELINE IK PROGRAM' => '32,66',
        'TARGET IK PROGRAM' => '30',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PENGELOLAAN KEUANGAN DAERAH',
    ],
    77 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Bersih, Akuntabel dan Transparan',
        'IK TUJUAN RPJMD' => 'Indeks Pengelolaan Keuangan Daerah
Indeks Survey Penilaian Integritas (SPI)
Indeks Reformasi Hukum
Indeks Reformasi Birokrasi',
        'BASELINE IK TUJUAN RPJMD' => '85,00
69,23
N/A
70,09 (BB)',
        'TARGET IK TUJUAN RPJMD' => '86,50
74,00
59,00
80,00-90,00 (A-)',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
INSPEKTORAT
SEKRETARIAT DAERAH
SEKRETARIAT DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Tranparansi Pengelolaan Anggaran',
        'IK SASARAN RPJMD' => 'Opini BPK
Indeks Pencegahan Korupsi MCP',
        'BASELINE IK SASARAN RPJMD' => 'WTP
88,52',
        'TARGET IK SASARAN RPJMD' => 'WTP
91,14',
        'SATUAN IK SASARAN RPJMD' => 'Opini
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
INSPEKTORAT',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Keuangan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Tata Kelola Anggaran',
        'IK PROGRAM' => 'Persentase Alokasi Belanja Infrastruktur Pelayanan Publik',
        'BASELINE IK PROGRAM' => '39,98',
        'TARGET IK PROGRAM' => '42,97',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PENGELOLAAN KEUANGAN DAERAH',
    ],
    78 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Bersih, Akuntabel dan Transparan',
        'IK TUJUAN RPJMD' => 'Indeks Pengelolaan Keuangan Daerah
Indeks Survey Penilaian Integritas (SPI)
Indeks Reformasi Hukum
Indeks Reformasi Birokrasi',
        'BASELINE IK TUJUAN RPJMD' => '85,00
69,23
N/A
70,09 (BB)',
        'TARGET IK TUJUAN RPJMD' => '86,50
74,00
59,00
80,00-90,00 (A-)',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
INSPEKTORAT
SEKRETARIAT DAERAH
SEKRETARIAT DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Tranparansi Pengelolaan Anggaran',
        'IK SASARAN RPJMD' => 'Opini BPK
Indeks Pencegahan Korupsi MCP',
        'BASELINE IK SASARAN RPJMD' => 'WTP
88,52',
        'TARGET IK SASARAN RPJMD' => 'WTP
91,14',
        'SATUAN IK SASARAN RPJMD' => 'Opini
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
INSPEKTORAT',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Keuangan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Tata Kelola Anggaran',
        'IK PROGRAM' => 'Persentase Alokasi Belanja Pemenuhan Standar Pelayanan Minimal',
        'BASELINE IK PROGRAM' => '6,44',
        'TARGET IK PROGRAM' => '13,33',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PENGELOLAAN KEUANGAN DAERAH',
    ],
    79 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Bersih, Akuntabel dan Transparan',
        'IK TUJUAN RPJMD' => 'Indeks Pengelolaan Keuangan Daerah
Indeks Survey Penilaian Integritas (SPI)
Indeks Reformasi Hukum
Indeks Reformasi Birokrasi',
        'BASELINE IK TUJUAN RPJMD' => '85,00
69,23
N/A
70,09 (BB)',
        'TARGET IK TUJUAN RPJMD' => '86,50
74,00
59,00
80,00-90,00 (A-)',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
INSPEKTORAT
SEKRETARIAT DAERAH
SEKRETARIAT DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Tranparansi Pengelolaan Anggaran',
        'IK SASARAN RPJMD' => 'Opini BPK
Indeks Pencegahan Korupsi MCP',
        'BASELINE IK SASARAN RPJMD' => 'WTP
88,52',
        'TARGET IK SASARAN RPJMD' => 'WTP
91,14',
        'SATUAN IK SASARAN RPJMD' => 'Opini
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
INSPEKTORAT',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Keuangan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Tata Kelola Anggaran',
        'IK PROGRAM' => 'Tingkat Kesesuaian Program RKPD dengan KUA-PPAS dan KUA- PPAS dengan APBD',
        'BASELINE IK PROGRAM' => '100,00',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PENGELOLAAN KEUANGAN DAERAH',
    ],
    80 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Bersih, Akuntabel dan Transparan',
        'IK TUJUAN RPJMD' => 'Indeks Pengelolaan Keuangan Daerah
Indeks Survey Penilaian Integritas (SPI)
Indeks Reformasi Hukum
Indeks Reformasi Birokrasi',
        'BASELINE IK TUJUAN RPJMD' => '85,00
69,23
N/A
70,09 (BB)',
        'TARGET IK TUJUAN RPJMD' => '86,50
74,00
59,00
80,00-90,00 (A-)',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
INSPEKTORAT
SEKRETARIAT DAERAH
SEKRETARIAT DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Tranparansi Pengelolaan Anggaran',
        'IK SASARAN RPJMD' => 'Opini BPK
Indeks Pencegahan Korupsi MCP',
        'BASELINE IK SASARAN RPJMD' => 'WTP
88,52',
        'TARGET IK SASARAN RPJMD' => 'WTP
91,14',
        'SATUAN IK SASARAN RPJMD' => 'Opini
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
INSPEKTORAT',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Keuangan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Tata Kelola Anggaran',
        'IK PROGRAM' => 'Persentase Realisasi Anggaran Belanja Daerah',
        'BASELINE IK PROGRAM' => '94,75',
        'TARGET IK PROGRAM' => '95',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PENGELOLAAN KEUANGAN DAERAH',
    ],
    81 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Bersih, Akuntabel dan Transparan',
        'IK TUJUAN RPJMD' => 'Indeks Pengelolaan Keuangan Daerah
Indeks Survey Penilaian Integritas (SPI)
Indeks Reformasi Hukum
Indeks Reformasi Birokrasi',
        'BASELINE IK TUJUAN RPJMD' => '85,00
69,23
N/A
70,09 (BB)',
        'TARGET IK TUJUAN RPJMD' => '86,50
74,00
59,00
80,00-90,00 (A-)',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
INSPEKTORAT
SEKRETARIAT DAERAH
SEKRETARIAT DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Tranparansi Pengelolaan Anggaran',
        'IK SASARAN RPJMD' => 'Opini BPK
Indeks Pencegahan Korupsi MCP',
        'BASELINE IK SASARAN RPJMD' => 'WTP
88,52',
        'TARGET IK SASARAN RPJMD' => 'WTP
91,14',
        'SATUAN IK SASARAN RPJMD' => 'Opini
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
INSPEKTORAT',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Keuangan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Tata Kelola Anggaran',
        'IK PROGRAM' => 'Persentase Penurunan SILPA',
        'BASELINE IK PROGRAM' => '34,44',
        'TARGET IK PROGRAM' => '-5,49',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PENGELOLAAN KEUANGAN DAERAH',
    ],
    82 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Bersih, Akuntabel dan Transparan',
        'IK TUJUAN RPJMD' => 'Indeks Pengelolaan Keuangan Daerah
Indeks Survey Penilaian Integritas (SPI)
Indeks Reformasi Hukum
Indeks Reformasi Birokrasi',
        'BASELINE IK TUJUAN RPJMD' => '85,00
69,23
N/A
70,09 (BB)',
        'TARGET IK TUJUAN RPJMD' => '86,50
74,00
59,00
80,00-90,00 (A-)',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
INSPEKTORAT
SEKRETARIAT DAERAH
SEKRETARIAT DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Tranparansi Pengelolaan Anggaran',
        'IK SASARAN RPJMD' => 'Opini BPK
Indeks Pencegahan Korupsi MCP',
        'BASELINE IK SASARAN RPJMD' => 'WTP
88,52',
        'TARGET IK SASARAN RPJMD' => 'WTP
91,14',
        'SATUAN IK SASARAN RPJMD' => 'Opini
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
INSPEKTORAT',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Keuangan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Tata Kelola Anggaran',
        'IK PROGRAM' => 'Persentase Laporan Keuangan Tepat Waktu',
        'BASELINE IK PROGRAM' => '100,00',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PENGELOLAAN KEUANGAN DAERAH',
    ],
    83 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Bersih, Akuntabel dan Transparan',
        'IK TUJUAN RPJMD' => 'Indeks Pengelolaan Keuangan Daerah
Indeks Survey Penilaian Integritas (SPI)
Indeks Reformasi Hukum
Indeks Reformasi Birokrasi',
        'BASELINE IK TUJUAN RPJMD' => '85,00
69,23
N/A
70,09 (BB)',
        'TARGET IK TUJUAN RPJMD' => '86,50
74,00
59,00
80,00-90,00 (A-)',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
INSPEKTORAT
SEKRETARIAT DAERAH
SEKRETARIAT DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Tranparansi Pengelolaan Anggaran',
        'IK SASARAN RPJMD' => 'Opini BPK
Indeks Pencegahan Korupsi MCP',
        'BASELINE IK SASARAN RPJMD' => 'WTP
88,52',
        'TARGET IK SASARAN RPJMD' => 'WTP
91,14',
        'SATUAN IK SASARAN RPJMD' => 'Opini
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
INSPEKTORAT',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pengawasan',
        'OUTCOME PROGRAM PRIORITAS' => 'Menurunnya Terjadinya Penyelewengan atau Penyimpangan, baik yang Bersifat Anggaran ataupun Proses dan Kewenangan',
        'IK PROGRAM' => 'Persentase Perangkat Daerah yang Menerapkan SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '80',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'INSPEKTORAT',
    ],
    84 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Bersih, Akuntabel dan Transparan',
        'IK TUJUAN RPJMD' => 'Indeks Pengelolaan Keuangan Daerah
Indeks Survey Penilaian Integritas (SPI)
Indeks Reformasi Hukum
Indeks Reformasi Birokrasi',
        'BASELINE IK TUJUAN RPJMD' => '85,00
69,23
N/A
70,09 (BB)',
        'TARGET IK TUJUAN RPJMD' => '86,50
74,00
59,00
80,00-90,00 (A-)',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
INSPEKTORAT
SEKRETARIAT DAERAH
SEKRETARIAT DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas Perencanaan Pembangunan',
        'IK SASARAN RPJMD' => 'Tingkat Partisipasi Masyarakat dalam Pembangunan',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '100',
        'SATUAN IK SASARAN RPJMD' => 'Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'PROGRAM PRIORITAS' => 'Program Perencanaan, Pengendalian dan Evaluasi Pembangunan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Perencanaan Pembangunan Daerah',
        'IK PROGRAM' => 'Persentase Keselarasan RPJMD dengan RKPD',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '93',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
    ],
    85 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Bersih, Akuntabel dan Transparan',
        'IK TUJUAN RPJMD' => 'Indeks Pengelolaan Keuangan Daerah
Indeks Survey Penilaian Integritas (SPI)
Indeks Reformasi Hukum
Indeks Reformasi Birokrasi',
        'BASELINE IK TUJUAN RPJMD' => '85,00
69,23
N/A
70,09 (BB)',
        'TARGET IK TUJUAN RPJMD' => '86,50
74,00
59,00
80,00-90,00 (A-)',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
INSPEKTORAT
SEKRETARIAT DAERAH
SEKRETARIAT DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas Perencanaan Pembangunan',
        'IK SASARAN RPJMD' => 'Tingkat Partisipasi Masyarakat dalam Pembangunan',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '100',
        'SATUAN IK SASARAN RPJMD' => 'Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'PROGRAM PRIORITAS' => 'Program Perencanaan, Pengendalian dan Evaluasi Pembangunan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Perencanaan Pembangunan Daerah',
        'IK PROGRAM' => 'Persentase Keselarasan RPJMD dengan Renstra PD',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '65',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
    ],
    86 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Profesional dan Melayani',
        'IK TUJUAN RPJMD' => 'Indeks Pelayanan Publik
Indeks Daya Saing Daerah (IDSD)',
        'BASELINE IK TUJUAN RPJMD' => 'N/A
3,04',
        'TARGET IK TUJUAN RPJMD' => '4,01-4,50 (A-)
3,54',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'SEKRETARIAT DAERAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas ASN',
        'IK SASARAN RPJMD' => 'Indeks Profesionalitas ASN',
        'BASELINE IK SASARAN RPJMD' => '71,93',
        'TARGET IK SASARAN RPJMD' => '72,95',
        'SATUAN IK SASARAN RPJMD' => 'Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
        'PROGRAM PRIORITAS' => 'Program Kepegawaian Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Administrasi Kepegawaian',
        'IK PROGRAM' => 'Persentase Perencanaan Kebutuhan yang Sesuai dengan Formasi',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
    ],
    87 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Profesional dan Melayani',
        'IK TUJUAN RPJMD' => 'Indeks Pelayanan Publik
Indeks Daya Saing Daerah (IDSD)',
        'BASELINE IK TUJUAN RPJMD' => 'N/A
3,04',
        'TARGET IK TUJUAN RPJMD' => '4,01-4,50 (A-)
3,54',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'SEKRETARIAT DAERAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas ASN',
        'IK SASARAN RPJMD' => 'Indeks Profesionalitas ASN',
        'BASELINE IK SASARAN RPJMD' => '71,93',
        'TARGET IK SASARAN RPJMD' => '72,95',
        'SATUAN IK SASARAN RPJMD' => 'Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
        'PROGRAM PRIORITAS' => 'Program Kepegawaian Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Administrasi Kepegawaian',
        'IK PROGRAM' => 'Persentase ASN yang Ditingkatan Kompetensinya',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '0',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
    ],
    88 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Profesional dan Melayani',
        'IK TUJUAN RPJMD' => 'Indeks Pelayanan Publik
Indeks Daya Saing Daerah (IDSD)',
        'BASELINE IK TUJUAN RPJMD' => 'N/A
3,04',
        'TARGET IK TUJUAN RPJMD' => '4,01-4,50 (A-)
3,54',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'SEKRETARIAT DAERAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas ASN',
        'IK SASARAN RPJMD' => 'Indeks Profesionalitas ASN',
        'BASELINE IK SASARAN RPJMD' => '71,93',
        'TARGET IK SASARAN RPJMD' => '72,95',
        'SATUAN IK SASARAN RPJMD' => 'Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
        'PROGRAM PRIORITAS' => 'Program Kepegawaian Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Administrasi Kepegawaian',
        'IK PROGRAM' => 'Persentase Pengembangan Karir ASN Sesuai dengan Kompetensinya',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '0',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
    ],
    89 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Profesional dan Melayani',
        'IK TUJUAN RPJMD' => 'Indeks Pelayanan Publik
Indeks Daya Saing Daerah (IDSD)',
        'BASELINE IK TUJUAN RPJMD' => 'N/A
3,04',
        'TARGET IK TUJUAN RPJMD' => '4,01-4,50 (A-)
3,54',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'SEKRETARIAT DAERAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas ASN',
        'IK SASARAN RPJMD' => 'Indeks Profesionalitas ASN',
        'BASELINE IK SASARAN RPJMD' => '71,93',
        'TARGET IK SASARAN RPJMD' => '72,95',
        'SATUAN IK SASARAN RPJMD' => 'Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
        'PROGRAM PRIORITAS' => 'Program Kepegawaian Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Administrasi Kepegawaian',
        'IK PROGRAM' => 'Persentase Pegawai dengan SKP Bernilai Baik',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '0',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
    ],
    90 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Profesional dan Melayani',
        'IK TUJUAN RPJMD' => 'Indeks Pelayanan Publik
Indeks Daya Saing Daerah (IDSD)',
        'BASELINE IK TUJUAN RPJMD' => 'N/A
3,04',
        'TARGET IK TUJUAN RPJMD' => '4,01-4,50 (A-)
3,54',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'SEKRETARIAT DAERAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas ASN',
        'IK SASARAN RPJMD' => 'Indeks Profesionalitas ASN',
        'BASELINE IK SASARAN RPJMD' => '71,93',
        'TARGET IK SASARAN RPJMD' => '72,95',
        'SATUAN IK SASARAN RPJMD' => 'Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Sumber Daya Manusia',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Layanan Pengembangan Kompetensi Dasar, Kader, Manajerial dan Fungsional',
        'IK PROGRAM' => 'Persentase ASN yang Mendapatkan Pengembangan Kompetensi Dasar, Manajerial dan Fungsional',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '25',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
    ],
    91 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Profesional dan Melayani',
        'IK TUJUAN RPJMD' => 'Indeks Pelayanan Publik
Indeks Daya Saing Daerah (IDSD)',
        'BASELINE IK TUJUAN RPJMD' => 'N/A
3,04',
        'TARGET IK TUJUAN RPJMD' => '4,01-4,50 (A-)
3,54',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'SEKRETARIAT DAERAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas ASN',
        'IK SASARAN RPJMD' => 'Indeks Profesionalitas ASN',
        'BASELINE IK SASARAN RPJMD' => '71,93',
        'TARGET IK SASARAN RPJMD' => '72,95',
        'SATUAN IK SASARAN RPJMD' => 'Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Sumber Daya Manusia',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Layanan Pengembangan Kompetensi Dasar, Kader, Manajerial dan Fungsional',
        'IK PROGRAM' => 'Persentase Realisasi Pendidikan dan Pelatihan yang Dilaksanakan',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '0',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
    ],
    92 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Profesional dan Melayani',
        'IK TUJUAN RPJMD' => 'Indeks Pelayanan Publik
Indeks Daya Saing Daerah (IDSD)',
        'BASELINE IK TUJUAN RPJMD' => 'N/A
3,04',
        'TARGET IK TUJUAN RPJMD' => '4,01-4,50 (A-)
3,54',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'SEKRETARIAT DAERAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas ASN',
        'IK SASARAN RPJMD' => 'Indeks Profesionalitas ASN',
        'BASELINE IK SASARAN RPJMD' => '71,93',
        'TARGET IK SASARAN RPJMD' => '72,95',
        'SATUAN IK SASARAN RPJMD' => 'Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Sumber Daya Manusia',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Layanan Pengembangan Kompetensi Dasar, Kader, Manajerial dan Fungsional',
        'IK PROGRAM' => 'Persentase ASN yang Memiliki Sertifikasi Kompetensi',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '0',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
    ],
    93 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Profesional dan Melayani',
        'IK TUJUAN RPJMD' => 'Indeks Pelayanan Publik
Indeks Daya Saing Daerah (IDSD)',
        'BASELINE IK TUJUAN RPJMD' => 'N/A
3,04',
        'TARGET IK TUJUAN RPJMD' => '4,01-4,50 (A-)
3,54',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'SEKRETARIAT DAERAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas ASN',
        'IK SASARAN RPJMD' => 'Indeks Profesionalitas ASN',
        'BASELINE IK SASARAN RPJMD' => '71,93',
        'TARGET IK SASARAN RPJMD' => '72,95',
        'SATUAN IK SASARAN RPJMD' => 'Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Sumber Daya Manusia',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Layanan Pengembangan Kompetensi Dasar, Kader, Manajerial dan Fungsional',
        'IK PROGRAM' => 'Persentase ASN yang Mendapatkan Pengembangan Kompetensi Teknis',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '0',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
    ],
    94 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Profesional dan Melayani',
        'IK TUJUAN RPJMD' => 'Indeks Pelayanan Publik
Indeks Daya Saing Daerah (IDSD)',
        'BASELINE IK TUJUAN RPJMD' => 'N/A
3,04',
        'TARGET IK TUJUAN RPJMD' => '4,01-4,50 (A-)
3,54',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'SEKRETARIAT DAERAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas Layanan Pemerintah',
        'IK SASARAN RPJMD' => 'Indeks Kepuasan Masyarakat (IKM)
Indeks SPBE',
        'BASELINE IK SASARAN RPJMD' => 'N/A
2,68',
        'TARGET IK SASARAN RPJMD' => '88,31-100 (A)
2,78',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'SEKRETARIAT DAERAH
DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN',
        'PROGRAM PRIORITAS' => 'Program Pemerintahan dan Kesejahteraan Rakyat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kebijakan Pemerintahan dan Otonomi Daerah dan Meningkatnya Kualitas Kebijakan Kesejahteraan Rakyat',
        'IK PROGRAM' => 'Kategori Hasil Evaluasi LPPD',
        'BASELINE IK PROGRAM' => '2,66',
        'TARGET IK PROGRAM' => '3,5',
        'SATUAN IK PROGRAM' => 'Kategori',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT DAERAH',
    ],
    95 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Profesional dan Melayani',
        'IK TUJUAN RPJMD' => 'Indeks Pelayanan Publik
Indeks Daya Saing Daerah (IDSD)',
        'BASELINE IK TUJUAN RPJMD' => 'N/A
3,04',
        'TARGET IK TUJUAN RPJMD' => '4,01-4,50 (A-)
3,54',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'SEKRETARIAT DAERAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas Layanan Pemerintah',
        'IK SASARAN RPJMD' => 'Indeks Kepuasan Masyarakat (IKM)
Indeks SPBE',
        'BASELINE IK SASARAN RPJMD' => 'N/A
2,68',
        'TARGET IK SASARAN RPJMD' => '88,31-100 (A)
2,78',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'SEKRETARIAT DAERAH
DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN',
        'PROGRAM PRIORITAS' => 'Program Pemerintahan dan Kesejahteraan Rakyat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kebijakan Pemerintahan dan Otonomi Daerah dan Meningkatnya Kualitas Kebijakan Kesejahteraan Rakyat',
        'IK PROGRAM' => 'Persentase Kasus Hukum yang didampingi (Litigasi)',
        'BASELINE IK PROGRAM' => '50,00',
        'TARGET IK PROGRAM' => '76',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT DAERAH',
    ],
    96 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Profesional dan Melayani',
        'IK TUJUAN RPJMD' => 'Indeks Pelayanan Publik
Indeks Daya Saing Daerah (IDSD)',
        'BASELINE IK TUJUAN RPJMD' => 'N/A
3,04',
        'TARGET IK TUJUAN RPJMD' => '4,01-4,50 (A-)
3,54',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'SEKRETARIAT DAERAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas Layanan Pemerintah',
        'IK SASARAN RPJMD' => 'Indeks Kepuasan Masyarakat (IKM)
Indeks SPBE',
        'BASELINE IK SASARAN RPJMD' => 'N/A
2,68',
        'TARGET IK SASARAN RPJMD' => '88,31-100 (A)
2,78',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'SEKRETARIAT DAERAH
DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN',
        'PROGRAM PRIORITAS' => 'Program Pemerintahan dan Kesejahteraan Rakyat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kebijakan Pemerintahan dan Otonomi Daerah dan Meningkatnya Kualitas Kebijakan Kesejahteraan Rakyat',
        'IK PROGRAM' => 'Persentase Kasus Hukum yang didampingi (Non Litigasi)',
        'BASELINE IK PROGRAM' => '50,00',
        'TARGET IK PROGRAM' => '76',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT DAERAH',
    ],
    97 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Profesional dan Melayani',
        'IK TUJUAN RPJMD' => 'Indeks Pelayanan Publik
Indeks Daya Saing Daerah (IDSD)',
        'BASELINE IK TUJUAN RPJMD' => 'N/A
3,04',
        'TARGET IK TUJUAN RPJMD' => '4,01-4,50 (A-)
3,54',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'SEKRETARIAT DAERAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas Layanan Pemerintah',
        'IK SASARAN RPJMD' => 'Indeks Kepuasan Masyarakat (IKM)
Indeks SPBE',
        'BASELINE IK SASARAN RPJMD' => 'N/A
2,68',
        'TARGET IK SASARAN RPJMD' => '88,31-100 (A)
2,78',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'SEKRETARIAT DAERAH
DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Aplikasi Informatika',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Pengelolaan Aplikasi Informatika',
        'IK PROGRAM' => 'Persentase Perangkat Daerah yang Menerapkan SPBE',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '94',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN',
    ],
    98 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Profesional dan Melayani',
        'IK TUJUAN RPJMD' => 'Indeks Pelayanan Publik
Indeks Daya Saing Daerah (IDSD)',
        'BASELINE IK TUJUAN RPJMD' => 'N/A
3,04',
        'TARGET IK TUJUAN RPJMD' => '4,01-4,50 (A-)
3,54',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'SEKRETARIAT DAERAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas Layanan Pemerintah',
        'IK SASARAN RPJMD' => 'Indeks Kepuasan Masyarakat (IKM)
Indeks SPBE',
        'BASELINE IK SASARAN RPJMD' => 'N/A
2,68',
        'TARGET IK SASARAN RPJMD' => '88,31-100 (A)
2,78',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'SEKRETARIAT DAERAH
DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Persandian untuk Pengamanan Informasi',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Keamanan Siber dan Sandi Lingkungan Pemerintah Daerah',
        'IK PROGRAM' => 'Tingkat Kesiapan Pengamanan Informasi Pemerintah Daerah',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '90',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN',
    ],
    99 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Tata Kelola Pemerintahan yang Profesional dan Melayani',
        'IK TUJUAN RPJMD' => 'Indeks Pelayanan Publik
Indeks Daya Saing Daerah (IDSD)',
        'BASELINE IK TUJUAN RPJMD' => 'N/A
3,04',
        'TARGET IK TUJUAN RPJMD' => '4,01-4,50 (A-)
3,54',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'SEKRETARIAT DAERAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Inovasi Pelayanan bagi Masyarakat',
        'IK SASARAN RPJMD' => 'Indeks Inovasi Daerah
Presentase Dana untuk Inovasi dari APBK',
        'BASELINE IK SASARAN RPJMD' => '59,19
N/A',
        'TARGET IK SASARAN RPJMD' => '70,00
0,08',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH
BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'PROGRAM PRIORITAS' => 'Program Riset dan Inovasi Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Jumlah Inovasi Daerah dan Jumlah SKPK sebagai Pelaksana Inovasi Daerah',
        'IK PROGRAM' => 'Persentase Produk Inovasi yang Dimanfaatkan',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
    ],
    100 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Peran Serta Swasta dalam Pembangunan',
        'IK TUJUAN RPJMD' => 'Jumlah Perusahaan Pelaksana CSR',
        'BASELINE IK TUJUAN RPJMD' => '12',
        'TARGET IK TUJUAN RPJMD' => '17',
        'SATUAN IK TUJUAN RPJMD' => 'Perusah aan',
        'OPD IK TUJUAN RPJMD' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Anggaran Swasta dalam Pembangunan',
        'IK SASARAN RPJMD' => 'Proporsi Anggaran CSR yang Mendukung Pembangunan Daerah',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '48,00',
        'SATUAN IK SASARAN RPJMD' => 'Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'PROGRAM PRIORITAS' => 'Program Koordinasi dan Sinkronisasi Perencanaan Pembangunan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Perencanaan Pembangunan Bidang Pemerintahan dan Pembangunan Manusia',
        'IK PROGRAM' => 'Persentase Keselarasan RKPD dengan Renja PD pada Bidang Pemerintahan dan Pembangunan Manusia',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
    ],
    101 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Peran Serta Swasta dalam Pembangunan',
        'IK TUJUAN RPJMD' => 'Jumlah Perusahaan Pelaksana CSR',
        'BASELINE IK TUJUAN RPJMD' => '12',
        'TARGET IK TUJUAN RPJMD' => '17',
        'SATUAN IK TUJUAN RPJMD' => 'Perusah aan',
        'OPD IK TUJUAN RPJMD' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Anggaran Swasta dalam Pembangunan',
        'IK SASARAN RPJMD' => 'Proporsi Anggaran CSR yang Mendukung Pembangunan Daerah',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '48,00',
        'SATUAN IK SASARAN RPJMD' => 'Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'PROGRAM PRIORITAS' => 'Program Koordinasi dan Sinkronisasi Perencanaan Pembangunan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Perencanaan Pembangunan Bidang Pemerintahan dan Pembangunan Manusia',
        'IK PROGRAM' => 'Persentase Keselarasan RKPD dengan Renja PD pada Bidang Infrastruktur dan Kewilayahan',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
    ],
    102 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Peran Serta Swasta dalam Pembangunan',
        'IK TUJUAN RPJMD' => 'Jumlah Perusahaan Pelaksana CSR',
        'BASELINE IK TUJUAN RPJMD' => '12',
        'TARGET IK TUJUAN RPJMD' => '17',
        'SATUAN IK TUJUAN RPJMD' => 'Perusah aan',
        'OPD IK TUJUAN RPJMD' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Anggaran Swasta dalam Pembangunan',
        'IK SASARAN RPJMD' => 'Proporsi Anggaran CSR yang Mendukung Pembangunan Daerah',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '48,00',
        'SATUAN IK SASARAN RPJMD' => 'Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
        'PROGRAM PRIORITAS' => 'Program Koordinasi dan Sinkronisasi Perencanaan Pembangunan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Perencanaan Pembangunan Bidang Pemerintahan dan Pembangunan Manusia',
        'IK PROGRAM' => 'Persentase Keselarasan RKPD dengan Renja PD pada Bidang Perekonomian dan SDA',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
    ],
    103 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Sinergitas Pembangunan antara Pemerintah Kabupaten dan Pemerintah Gampong',
        'IK TUJUAN RPJMD' => 'Persentase APBG yang Selaras Vengan Visi Misi Bupati
Persentase Desa Mandiri
Indeks Desa Membangun
Indeks Desa',
        'BASELINE IK TUJUAN RPJMD' => 'N/A
6,52
0,66
N/A',
        'TARGET IK TUJUAN RPJMD' => '80,00
12,42
0,71
0,71',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Persen
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS PEMBERDAYAAN MASYARAKAT DAN GAMPONG
DINAS PEMBERDAYAAN MASYARAKAT DAN GAMPONG
DINAS PEMBERDAYAAN MASYARAKAT DAN GAMPONG
DINAS PEMBERDAYAAN MASYARAKAT DAN GAMPONG',
        'SASARAN RPJMD' => 'Meningkatnya Keselarasan RKPG dan RKPD',
        'IK SASARAN RPJMD' => 'Persentase Keselarasan Prioritas Pembangunan di Gampong dan di Kabupaten',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '95,00',
        'SATUAN IK SASARAN RPJMD' => 'Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEMBERDAYAAN MASYARAKAT DAN GAMPONG',
        'PROGRAM PRIORITAS' => 'Program Penataan Desa',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Penataan Desa',
        'IK PROGRAM' => 'Persentase Fasilitasi Penataan Desa',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '60',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN MASYARAKAT DAN GAMPONG',
    ],
    104 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Kemandirian Fiskal',
        'IK TUJUAN RPJMD' => 'Indeks Kapasitas Fiskal Daerah
Nilai PMA/ PMDN
Indeks Akses Keuangan Daerah (IKAD)',
        'BASELINE IK TUJUAN RPJMD' => '0,936
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '1,036
600
3,29',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Milyar Rupiah
Indeks',
        'OPD IK TUJUAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU
SEKRETARIAT DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Pendapatan Asli Daerah',
        'IK SASARAN RPJMD' => 'Persentase PAD terhadap Total Pendapatan
Rasio Pajak Daerah terhadap PDRB',
        'BASELINE IK SASARAN RPJMD' => '10,85
0,20',
        'TARGET IK SASARAN RPJMD' => '17,90
0,35',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
BADAN PENGELOLAAN KEUANGAN DAERAH',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Pendapatan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Upaya Ekstensifikasi dan Intensifikasi Pendapatan',
        'IK PROGRAM' => 'Cakupan Pembinaan dan Pengawasan Pengelolaan Pendapatan',
        'BASELINE IK PROGRAM' => '4',
        'TARGET IK PROGRAM' => '4',
        'SATUAN IK PROGRAM' => 'Kali',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PENGELOLAAN KEUANGAN DAERAH',
    ],
    105 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 2 : Transformasi Tata Kelola Pemerintahan guna Mewujudkan Pemerintahan yang Bersih, Akuntabel, dan Transparan',
        'TUJUAN RPJMD' => 'Terwujudnya Kemandirian Fiskal',
        'IK TUJUAN RPJMD' => 'Indeks Kapasitas Fiskal Daerah
Nilai PMA/ PMDN
Indeks Akses Keuangan Daerah (IKAD)',
        'BASELINE IK TUJUAN RPJMD' => '0,936
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '1,036
600
3,29',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Milyar Rupiah
Indeks',
        'OPD IK TUJUAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU
SEKRETARIAT DAERAH',
        'SASARAN RPJMD' => 'Meningkatnya Pendapatan Asli Daerah',
        'IK SASARAN RPJMD' => 'Persentase PAD terhadap Total Pendapatan
Rasio Pajak Daerah terhadap PDRB',
        'BASELINE IK SASARAN RPJMD' => '10,85
0,20',
        'TARGET IK SASARAN RPJMD' => '17,90
0,35',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'BADAN PENGELOLAAN KEUANGAN DAERAH
BADAN PENGELOLAAN KEUANGAN DAERAH',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Pendapatan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Upaya Ekstensifikasi dan Intensifikasi Pendapatan',
        'IK PROGRAM' => 'Persentase Penerapan Sistem Informasi Keuangan Berbasis Digital',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PENGELOLAAN KEUANGAN DAERAH',
    ],
    106 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Kehidupan Sosial Keagamaan yang Islami',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Syariah (IPS)
Indeks Kerukunan Umat Beragama (IKUB)',
        'BASELINE IK TUJUAN RPJMD' => '83,47
N/A',
        'TARGET IK TUJUAN RPJMD' => '87,58
87,88',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK',
        'SASARAN RPJMD' => 'Meningkatnya Fungsi Masjid sebagai Tempat Ibadah dan Kegiatan Keagamaan Lainnya',
        'IK SASARAN RPJMD' => 'Persentase Masjid yang Aktif sesuai dengan Fungsi Masjid',
        'BASELINE IK SASARAN RPJMD' => '75,00',
        'TARGET IK SASARAN RPJMD' => '85,00',
        'SATUAN IK SASARAN RPJMD' => 'Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS SYARIAT ISLAM',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Persentase Masjid yang Melaksanakan Shalat Berjamaah Lima Waktu Secara Rutin',
        'BASELINE IK PROGRAM' => '65,00',
        'TARGET IK PROGRAM' => '85',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    107 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Kehidupan Sosial Keagamaan yang Islami',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Syariah (IPS)
Indeks Kerukunan Umat Beragama (IKUB)',
        'BASELINE IK TUJUAN RPJMD' => '83,47
N/A',
        'TARGET IK TUJUAN RPJMD' => '87,58
87,88',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK',
        'SASARAN RPJMD' => 'Meningkatnya Fungsi Masjid sebagai Tempat Ibadah dan Kegiatan Keagamaan Lainnya',
        'IK SASARAN RPJMD' => 'Persentase Masjid yang Aktif sesuai dengan Fungsi Masjid',
        'BASELINE IK SASARAN RPJMD' => '75,00',
        'TARGET IK SASARAN RPJMD' => '85,00',
        'SATUAN IK SASARAN RPJMD' => 'Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS SYARIAT ISLAM',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Persentase BKM Masjid yang Aktif',
        'BASELINE IK PROGRAM' => '70,00',
        'TARGET IK PROGRAM' => '85',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    108 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Kehidupan Sosial Keagamaan yang Islami',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Syariah (IPS)
Indeks Kerukunan Umat Beragama (IKUB)',
        'BASELINE IK TUJUAN RPJMD' => '83,47
N/A',
        'TARGET IK TUJUAN RPJMD' => '87,58
87,88',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK',
        'SASARAN RPJMD' => 'Meningkatnya Fungsi Masjid sebagai Tempat Ibadah dan Kegiatan Keagamaan Lainnya',
        'IK SASARAN RPJMD' => 'Persentase Masjid yang Aktif sesuai dengan Fungsi Masjid',
        'BASELINE IK SASARAN RPJMD' => '75,00',
        'TARGET IK SASARAN RPJMD' => '85,00',
        'SATUAN IK SASARAN RPJMD' => 'Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS SYARIAT ISLAM',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Persentase Gampong yang Menyelengg arakan Pengajian',
        'BASELINE IK PROGRAM' => '60,00',
        'TARGET IK PROGRAM' => '90',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    109 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Kehidupan Sosial Keagamaan yang Islami',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Syariah (IPS)
Indeks Kerukunan Umat Beragama (IKUB)',
        'BASELINE IK TUJUAN RPJMD' => '83,47
N/A',
        'TARGET IK TUJUAN RPJMD' => '87,58
87,88',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK',
        'SASARAN RPJMD' => 'Meningkatnya Fungsi Masjid sebagai Tempat Ibadah dan Kegiatan Keagamaan Lainnya',
        'IK SASARAN RPJMD' => 'Persentase Masjid yang Aktif sesuai dengan Fungsi Masjid',
        'BASELINE IK SASARAN RPJMD' => '75,00',
        'TARGET IK SASARAN RPJMD' => '85,00',
        'SATUAN IK SASARAN RPJMD' => 'Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS SYARIAT ISLAM',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Cakupan Tenaga Keagamaan',
        'BASELINE IK PROGRAM' => '70,00',
        'TARGET IK PROGRAM' => '85',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    110 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Kehidupan Sosial Keagamaan yang Islami',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Syariah (IPS)
Indeks Kerukunan Umat Beragama (IKUB)',
        'BASELINE IK TUJUAN RPJMD' => '83,47
N/A',
        'TARGET IK TUJUAN RPJMD' => '87,58
87,88',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK',
        'SASARAN RPJMD' => 'Meningkatnya Fungsi Masjid sebagai Tempat Ibadah dan Kegiatan Keagamaan Lainnya',
        'IK SASARAN RPJMD' => 'Persentase Masjid yang Aktif sesuai dengan Fungsi Masjid',
        'BASELINE IK SASARAN RPJMD' => '75,00',
        'TARGET IK SASARAN RPJMD' => '85,00',
        'SATUAN IK SASARAN RPJMD' => 'Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS SYARIAT ISLAM',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Jumlah Qori yang Dibina',
        'BASELINE IK PROGRAM' => '60,00',
        'TARGET IK PROGRAM' => '65',
        'SATUAN IK PROGRAM' => 'Orang',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    111 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Kehidupan Sosial Keagamaan yang Islami',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Syariah (IPS)
Indeks Kerukunan Umat Beragama (IKUB)',
        'BASELINE IK TUJUAN RPJMD' => '83,47
N/A',
        'TARGET IK TUJUAN RPJMD' => '87,58
87,88',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK',
        'SASARAN RPJMD' => 'Meningkatnya Pemahaman Masyarakat tentang Nilai-nilai Syariat Islam',
        'IK SASARAN RPJMD' => 'Persentase Majelis Taklim Gampong yang Aktif',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '90,00',
        'SATUAN IK SASARAN RPJMD' => 'Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS SYARIAT ISLAM',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Persentase Masjid yang Melaksanakan Shalat Berjamaah Lima Waktu Secara Rutin',
        'BASELINE IK PROGRAM' => '65,00',
        'TARGET IK PROGRAM' => '85',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    112 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Kehidupan Sosial Keagamaan yang Islami',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Syariah (IPS)
Indeks Kerukunan Umat Beragama (IKUB)',
        'BASELINE IK TUJUAN RPJMD' => '83,47
N/A',
        'TARGET IK TUJUAN RPJMD' => '87,58
87,88',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK',
        'SASARAN RPJMD' => 'Meningkatnya Pemahaman Masyarakat tentang Nilai-nilai Syariat Islam',
        'IK SASARAN RPJMD' => 'Persentase Majelis Taklim Gampong yang Aktif',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '90,00',
        'SATUAN IK SASARAN RPJMD' => 'Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS SYARIAT ISLAM',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Persentase BKM Masjid yang Aktif',
        'BASELINE IK PROGRAM' => '70,00',
        'TARGET IK PROGRAM' => '85',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    113 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Kehidupan Sosial Keagamaan yang Islami',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Syariah (IPS)
Indeks Kerukunan Umat Beragama (IKUB)',
        'BASELINE IK TUJUAN RPJMD' => '83,47
N/A',
        'TARGET IK TUJUAN RPJMD' => '87,58
87,88',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK',
        'SASARAN RPJMD' => 'Meningkatnya Pemahaman Masyarakat tentang Nilai-nilai Syariat Islam',
        'IK SASARAN RPJMD' => 'Persentase Majelis Taklim Gampong yang Aktif',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '90,00',
        'SATUAN IK SASARAN RPJMD' => 'Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS SYARIAT ISLAM',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Persentase Gampong yang Menyelengg arakan Pengajian',
        'BASELINE IK PROGRAM' => '60,00',
        'TARGET IK PROGRAM' => '90',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    114 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Kehidupan Sosial Keagamaan yang Islami',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Syariah (IPS)
Indeks Kerukunan Umat Beragama (IKUB)',
        'BASELINE IK TUJUAN RPJMD' => '83,47
N/A',
        'TARGET IK TUJUAN RPJMD' => '87,58
87,88',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK',
        'SASARAN RPJMD' => 'Meningkatnya Pemahaman Masyarakat tentang Nilai-nilai Syariat Islam',
        'IK SASARAN RPJMD' => 'Persentase Majelis Taklim Gampong yang Aktif',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '90,00',
        'SATUAN IK SASARAN RPJMD' => 'Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS SYARIAT ISLAM',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Cakupan Tenaga Keagamaan',
        'BASELINE IK PROGRAM' => '70,00',
        'TARGET IK PROGRAM' => '85',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    115 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Kehidupan Sosial Keagamaan yang Islami',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Syariah (IPS)
Indeks Kerukunan Umat Beragama (IKUB)',
        'BASELINE IK TUJUAN RPJMD' => '83,47
N/A',
        'TARGET IK TUJUAN RPJMD' => '87,58
87,88',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK',
        'SASARAN RPJMD' => 'Meningkatnya Pemahaman Masyarakat tentang Nilai-nilai Syariat Islam',
        'IK SASARAN RPJMD' => 'Persentase Majelis Taklim Gampong yang Aktif',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '90,00',
        'SATUAN IK SASARAN RPJMD' => 'Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS SYARIAT ISLAM',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Jumlah Qori yang Dibina',
        'BASELINE IK PROGRAM' => '60,00',
        'TARGET IK PROGRAM' => '65',
        'SATUAN IK PROGRAM' => 'Orang',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    116 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Sistem Kehidupan yang Menjamin Tumbuh Kembang Generasi masa Depan yang Islami',
        'IK TUJUAN RPJMD' => 'Jumlah Gampong yang Sesuai dengan Syariat Islam
Indeks Demokrasi Indonesia
Indeks Ketentraman dan Ketertiban Umum',
        'BASELINE IK TUJUAN RPJMD' => '48
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '73
75,30
70,00',
        'SATUAN IK TUJUAN RPJMD' => 'Gampong
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK
SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas dan Peran Dayah',
        'IK SASARAN RPJMD' => 'Jumlah Dayah yang Terakreditasi
Jumlah Dayah yang Aktif dalam Kehidupan Sosial Masyarakat
Persentase Dayah Mandiri',
        'BASELINE IK SASARAN RPJMD' => '53
N/A
25,00',
        'TARGET IK SASARAN RPJMD' => '80
10
32,00',
        'SATUAN IK SASARAN RPJMD' => 'Dayah
Dayah
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAYAH
DINAS PENDIDIKAN DAYAH
DINAS PENDIDIKAN DAYAH',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Persentase Masjid yang Melaksanakan Shalat Berjamaah Lima Waktu Secara Rutin',
        'BASELINE IK PROGRAM' => '65,00',
        'TARGET IK PROGRAM' => '85',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    117 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Sistem Kehidupan yang Menjamin Tumbuh Kembang Generasi masa Depan yang Islami',
        'IK TUJUAN RPJMD' => 'Jumlah Gampong yang Sesuai dengan Syariat Islam
Indeks Demokrasi Indonesia
Indeks Ketentraman dan Ketertiban Umum',
        'BASELINE IK TUJUAN RPJMD' => '48
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '73
75,30
70,00',
        'SATUAN IK TUJUAN RPJMD' => 'Gampong
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK
SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas dan Peran Dayah',
        'IK SASARAN RPJMD' => 'Jumlah Dayah yang Terakreditasi
Jumlah Dayah yang Aktif dalam Kehidupan Sosial Masyarakat
Persentase Dayah Mandiri',
        'BASELINE IK SASARAN RPJMD' => '53
N/A
25,00',
        'TARGET IK SASARAN RPJMD' => '80
10
32,00',
        'SATUAN IK SASARAN RPJMD' => 'Dayah
Dayah
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAYAH
DINAS PENDIDIKAN DAYAH
DINAS PENDIDIKAN DAYAH',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Persentase BKM Masjid yang Aktif',
        'BASELINE IK PROGRAM' => '70,00',
        'TARGET IK PROGRAM' => '85',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    118 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Sistem Kehidupan yang Menjamin Tumbuh Kembang Generasi masa Depan yang Islami',
        'IK TUJUAN RPJMD' => 'Jumlah Gampong yang Sesuai dengan Syariat Islam
Indeks Demokrasi Indonesia
Indeks Ketentraman dan Ketertiban Umum',
        'BASELINE IK TUJUAN RPJMD' => '48
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '73
75,30
70,00',
        'SATUAN IK TUJUAN RPJMD' => 'Gampong
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK
SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas dan Peran Dayah',
        'IK SASARAN RPJMD' => 'Jumlah Dayah yang Terakreditasi
Jumlah Dayah yang Aktif dalam Kehidupan Sosial Masyarakat
Persentase Dayah Mandiri',
        'BASELINE IK SASARAN RPJMD' => '53
N/A
25,00',
        'TARGET IK SASARAN RPJMD' => '80
10
32,00',
        'SATUAN IK SASARAN RPJMD' => 'Dayah
Dayah
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAYAH
DINAS PENDIDIKAN DAYAH
DINAS PENDIDIKAN DAYAH',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Persentase Gampong yang Menyelengg arakan Pengajian',
        'BASELINE IK PROGRAM' => '60,00',
        'TARGET IK PROGRAM' => '90',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    119 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Sistem Kehidupan yang Menjamin Tumbuh Kembang Generasi masa Depan yang Islami',
        'IK TUJUAN RPJMD' => 'Jumlah Gampong yang Sesuai dengan Syariat Islam
Indeks Demokrasi Indonesia
Indeks Ketentraman dan Ketertiban Umum',
        'BASELINE IK TUJUAN RPJMD' => '48
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '73
75,30
70,00',
        'SATUAN IK TUJUAN RPJMD' => 'Gampong
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK
SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas dan Peran Dayah',
        'IK SASARAN RPJMD' => 'Jumlah Dayah yang Terakreditasi
Jumlah Dayah yang Aktif dalam Kehidupan Sosial Masyarakat
Persentase Dayah Mandiri',
        'BASELINE IK SASARAN RPJMD' => '53
N/A
25,00',
        'TARGET IK SASARAN RPJMD' => '80
10
32,00',
        'SATUAN IK SASARAN RPJMD' => 'Dayah
Dayah
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAYAH
DINAS PENDIDIKAN DAYAH
DINAS PENDIDIKAN DAYAH',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Cakupan Tenaga Keagamaan',
        'BASELINE IK PROGRAM' => '70,00',
        'TARGET IK PROGRAM' => '85',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    120 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Sistem Kehidupan yang Menjamin Tumbuh Kembang Generasi masa Depan yang Islami',
        'IK TUJUAN RPJMD' => 'Jumlah Gampong yang Sesuai dengan Syariat Islam
Indeks Demokrasi Indonesia
Indeks Ketentraman dan Ketertiban Umum',
        'BASELINE IK TUJUAN RPJMD' => '48
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '73
75,30
70,00',
        'SATUAN IK TUJUAN RPJMD' => 'Gampong
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK
SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas dan Peran Dayah',
        'IK SASARAN RPJMD' => 'Jumlah Dayah yang Terakreditasi
Jumlah Dayah yang Aktif dalam Kehidupan Sosial Masyarakat
Persentase Dayah Mandiri',
        'BASELINE IK SASARAN RPJMD' => '53
N/A
25,00',
        'TARGET IK SASARAN RPJMD' => '80
10
32,00',
        'SATUAN IK SASARAN RPJMD' => 'Dayah
Dayah
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAYAH
DINAS PENDIDIKAN DAYAH
DINAS PENDIDIKAN DAYAH',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Jumlah Qori yang Dibina',
        'BASELINE IK PROGRAM' => '60,00',
        'TARGET IK PROGRAM' => '65',
        'SATUAN IK PROGRAM' => 'Orang',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    121 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Sistem Kehidupan yang Menjamin Tumbuh Kembang Generasi masa Depan yang Islami',
        'IK TUJUAN RPJMD' => 'Jumlah Gampong yang Sesuai dengan Syariat Islam
Indeks Demokrasi Indonesia
Indeks Ketentraman dan Ketertiban Umum',
        'BASELINE IK TUJUAN RPJMD' => '48
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '73
75,30
70,00',
        'SATUAN IK TUJUAN RPJMD' => 'Gampong
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK
SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH',
        'SASARAN RPJMD' => 'Terciptanya Lingkungan Sosial Kehdupan Masyarakat yang Islami',
        'IK SASARAN RPJMD' => 'Jumlah Pelanggaran Syariat Islam
Jumlah Pelanggaran Qanun Ketentraman dan Ketertiban',
        'BASELINE IK SASARAN RPJMD' => '583
N/A',
        'TARGET IK SASARAN RPJMD' => '163
200',
        'SATUAN IK SASARAN RPJMD' => 'Kasus
Kasus',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH
SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Ketenteraman dan Ketertiban Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kepatuhan Masyarakat terhadap Perda dan Perkada',
        'IK PROGRAM' => 'Persentase Perda dan Perkada yang ditegakkan',
        'BASELINE IK PROGRAM' => '60,00',
        'TARGET IK PROGRAM' => '85',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH',
    ],
    122 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Sistem Kehidupan yang Menjamin Tumbuh Kembang Generasi masa Depan yang Islami',
        'IK TUJUAN RPJMD' => 'Jumlah Gampong yang Sesuai dengan Syariat Islam
Indeks Demokrasi Indonesia
Indeks Ketentraman dan Ketertiban Umum',
        'BASELINE IK TUJUAN RPJMD' => '48
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '73
75,30
70,00',
        'SATUAN IK TUJUAN RPJMD' => 'Gampong
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK
SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH',
        'SASARAN RPJMD' => 'Mewujudkan Sumber Daya Manusia di Bidang Keagamaan yang Berdaya Saing',
        'IK SASARAN RPJMD' => 'Jumlah Qori Internasional',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '1',
        'SATUAN IK SASARAN RPJMD' => 'Orang',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS SYARIAT ISLAM',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Persentase Masjid yang Melaksanakan Shalat Berjamaah Lima Waktu Secara Rutin',
        'BASELINE IK PROGRAM' => '65,00',
        'TARGET IK PROGRAM' => '85',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    123 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Sistem Kehidupan yang Menjamin Tumbuh Kembang Generasi masa Depan yang Islami',
        'IK TUJUAN RPJMD' => 'Jumlah Gampong yang Sesuai dengan Syariat Islam
Indeks Demokrasi Indonesia
Indeks Ketentraman dan Ketertiban Umum',
        'BASELINE IK TUJUAN RPJMD' => '48
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '73
75,30
70,00',
        'SATUAN IK TUJUAN RPJMD' => 'Gampong
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK
SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH',
        'SASARAN RPJMD' => 'Mewujudkan Sumber Daya Manusia di Bidang Keagamaan yang Berdaya Saing',
        'IK SASARAN RPJMD' => 'Jumlah Qori Internasional',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '1',
        'SATUAN IK SASARAN RPJMD' => 'Orang',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS SYARIAT ISLAM',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Persentase BKM Masjid yang Aktif',
        'BASELINE IK PROGRAM' => '70,00',
        'TARGET IK PROGRAM' => '85',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    124 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Sistem Kehidupan yang Menjamin Tumbuh Kembang Generasi masa Depan yang Islami',
        'IK TUJUAN RPJMD' => 'Jumlah Gampong yang Sesuai dengan Syariat Islam
Indeks Demokrasi Indonesia
Indeks Ketentraman dan Ketertiban Umum',
        'BASELINE IK TUJUAN RPJMD' => '48
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '73
75,30
70,00',
        'SATUAN IK TUJUAN RPJMD' => 'Gampong
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK
SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH',
        'SASARAN RPJMD' => 'Mewujudkan Sumber Daya Manusia di Bidang Keagamaan yang Berdaya Saing',
        'IK SASARAN RPJMD' => 'Jumlah Qori Internasional',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '1',
        'SATUAN IK SASARAN RPJMD' => 'Orang',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS SYARIAT ISLAM',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Persentase Gampong yang Menyelengg arakan Pengajian',
        'BASELINE IK PROGRAM' => '60,00',
        'TARGET IK PROGRAM' => '90',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    125 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Sistem Kehidupan yang Menjamin Tumbuh Kembang Generasi masa Depan yang Islami',
        'IK TUJUAN RPJMD' => 'Jumlah Gampong yang Sesuai dengan Syariat Islam
Indeks Demokrasi Indonesia
Indeks Ketentraman dan Ketertiban Umum',
        'BASELINE IK TUJUAN RPJMD' => '48
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '73
75,30
70,00',
        'SATUAN IK TUJUAN RPJMD' => 'Gampong
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK
SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH',
        'SASARAN RPJMD' => 'Mewujudkan Sumber Daya Manusia di Bidang Keagamaan yang Berdaya Saing',
        'IK SASARAN RPJMD' => 'Jumlah Qori Internasional',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '1',
        'SATUAN IK SASARAN RPJMD' => 'Orang',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS SYARIAT ISLAM',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Cakupan Tenaga Keagamaan',
        'BASELINE IK PROGRAM' => '70,00',
        'TARGET IK PROGRAM' => '85',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    126 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 3 : Meningkatkan Implementasi Nilai-nilai Syariat Islam dalam Seluruh Aspek Kehidupan Masyarakat',
        'TUJUAN RPJMD' => 'Terwujudnya Sistem Kehidupan yang Menjamin Tumbuh Kembang Generasi masa Depan yang Islami',
        'IK TUJUAN RPJMD' => 'Jumlah Gampong yang Sesuai dengan Syariat Islam
Indeks Demokrasi Indonesia
Indeks Ketentraman dan Ketertiban Umum',
        'BASELINE IK TUJUAN RPJMD' => '48
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '73
75,30
70,00',
        'SATUAN IK TUJUAN RPJMD' => 'Gampong
Indeks
Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS SYARIAT ISLAM
BADAN KESATUAN BANGSA DAN POLITIK
SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH',
        'SASARAN RPJMD' => 'Mewujudkan Sumber Daya Manusia di Bidang Keagamaan yang Berdaya Saing',
        'IK SASARAN RPJMD' => 'Jumlah Qori Internasional',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '1',
        'SATUAN IK SASARAN RPJMD' => 'Orang',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS SYARIAT ISLAM',
        'PROGRAM PRIORITAS' => 'Program Syariat Islam Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Partisipasi Aktif Masyarakat dalam Kegiatan Keagamaan, Dakwah, dan Pembinaan Syariat Islam',
        'IK PROGRAM' => 'Jumlah Qori yang Dibina',
        'BASELINE IK PROGRAM' => '60,00',
        'TARGET IK PROGRAM' => '65',
        'SATUAN IK PROGRAM' => 'Orang',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    127 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 4 : Meningkatkan Pemerataan Pembangunan di Seluruh Wilayah Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Peningkatan Infrastruktur Layanan Dasar',
        'IK TUJUAN RPJMD' => 'Persentase Cakupan Pelayanan Dasar
Persentase RT yang memiliki akses terhadap hunian yang layak dan terjangkau',
        'BASELINE IK TUJUAN RPJMD' => '66,23
N/A',
        'TARGET IK TUJUAN RPJMD' => '66,70
84,20',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Persen',
        'OPD IK TUJUAN RPJMD' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG
DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN',
        'SASARAN RPJMD' => 'Mengurangi Kawasan Permukiman Kumuh',
        'IK SASARAN RPJMD' => 'Jumlah Kawasan Permukiman Kumuh
Rumah Tangga dengan Akses Sanitasi Aman',
        'BASELINE IK SASARAN RPJMD' => '9
N/A',
        'TARGET IK SASARAN RPJMD' => '8
17,21',
        'SATUAN IK SASARAN RPJMD' => 'Kawasan
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN
DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
        'PROGRAM PRIORITAS' => 'Program Perumahan dan Kawasan Permukiman Kumuh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Hidup, Keamanan, dan Kenyamanan Penghuni Permukiman Kumuh Melalui Penataan Fisik dan Sosial- Ekonomi, serta Mendukung Pembangunan Berkelanjutan',
        'IK PROGRAM' => 'Persentase Kawasan Permukiman Bebas Kumuh',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '84,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN',
    ],
    128 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 4 : Meningkatkan Pemerataan Pembangunan di Seluruh Wilayah Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Peningkatan Infrastruktur Layanan Dasar',
        'IK TUJUAN RPJMD' => 'Persentase Cakupan Pelayanan Dasar
Persentase RT yang memiliki akses terhadap hunian yang layak dan terjangkau',
        'BASELINE IK TUJUAN RPJMD' => '66,23
N/A',
        'TARGET IK TUJUAN RPJMD' => '66,70
84,20',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Persen',
        'OPD IK TUJUAN RPJMD' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG
DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN',
        'SASARAN RPJMD' => 'Mengurangi Kawasan Permukiman Kumuh',
        'IK SASARAN RPJMD' => 'Jumlah Kawasan Permukiman Kumuh
Rumah Tangga dengan Akses Sanitasi Aman',
        'BASELINE IK SASARAN RPJMD' => '9
N/A',
        'TARGET IK SASARAN RPJMD' => '8
17,21',
        'SATUAN IK SASARAN RPJMD' => 'Kawasan
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN
DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
        'PROGRAM PRIORITAS' => 'Program Penataan Bangunan dan Lingkungannya',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Bangunan dan Lingkungan yang Tertata',
        'IK PROGRAM' => 'Ruang Publik yang Berubah Peruntukannya',
        'BASELINE IK PROGRAM' => '0',
        'TARGET IK PROGRAM' => '0',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
    ],
    129 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 4 : Meningkatkan Pemerataan Pembangunan di Seluruh Wilayah Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Peningkatan Infrastruktur Layanan Dasar',
        'IK TUJUAN RPJMD' => 'Persentase Cakupan Pelayanan Dasar
Persentase RT yang memiliki akses terhadap hunian yang layak dan terjangkau',
        'BASELINE IK TUJUAN RPJMD' => '66,23
N/A',
        'TARGET IK TUJUAN RPJMD' => '66,70
84,20',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Persen',
        'OPD IK TUJUAN RPJMD' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG
DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN',
        'SASARAN RPJMD' => 'Mengurangi Kawasan Permukiman Kumuh',
        'IK SASARAN RPJMD' => 'Jumlah Kawasan Permukiman Kumuh
Rumah Tangga dengan Akses Sanitasi Aman',
        'BASELINE IK SASARAN RPJMD' => '9
N/A',
        'TARGET IK SASARAN RPJMD' => '8
17,21',
        'SATUAN IK SASARAN RPJMD' => 'Kawasan
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN
DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Penataan Ruang',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Penyelenggaraan Penataan Ruang',
        'IK PROGRAM' => 'Ketaatan Terhadap Regulasi Rencana Tata Ruang',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '87,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
    ],
    130 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 4 : Meningkatkan Pemerataan Pembangunan di Seluruh Wilayah Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Peningkatan Infrastruktur Layanan Dasar',
        'IK TUJUAN RPJMD' => 'Persentase Cakupan Pelayanan Dasar
Persentase RT yang memiliki akses terhadap hunian yang layak dan terjangkau',
        'BASELINE IK TUJUAN RPJMD' => '66,23
N/A',
        'TARGET IK TUJUAN RPJMD' => '66,70
84,20',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Persen',
        'OPD IK TUJUAN RPJMD' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG
DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN',
        'SASARAN RPJMD' => 'Meningkatnya kemitraan dalam Pemenuhan Layanan Dasar',
        'IK SASARAN RPJMD' => 'Jumlah Kerjasama Pemerintah dengan Badan Usaha',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '1',
        'SATUAN IK SASARAN RPJMD' => 'Kerjasa ma',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'SEKRETARIAT DAERAH',
        'PROGRAM PRIORITAS' => 'Program Pemerintahan dan Kesejahteraan Rakyat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kebijakan Pemerintahan dan Otonomi Daerah dan Meningkatnya Kualitas Kebijakan Kesejahteraan Rakyat',
        'IK PROGRAM' => 'Kategori Hasil Evaluasi LPPD',
        'BASELINE IK PROGRAM' => '2,66',
        'TARGET IK PROGRAM' => '3,5',
        'SATUAN IK PROGRAM' => 'Kategori',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT DAERAH',
    ],
    131 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 4 : Meningkatkan Pemerataan Pembangunan di Seluruh Wilayah Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Peningkatan Infrastruktur Layanan Dasar',
        'IK TUJUAN RPJMD' => 'Persentase Cakupan Pelayanan Dasar
Persentase RT yang memiliki akses terhadap hunian yang layak dan terjangkau',
        'BASELINE IK TUJUAN RPJMD' => '66,23
N/A',
        'TARGET IK TUJUAN RPJMD' => '66,70
84,20',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Persen',
        'OPD IK TUJUAN RPJMD' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG
DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN',
        'SASARAN RPJMD' => 'Meningkatnya kemitraan dalam Pemenuhan Layanan Dasar',
        'IK SASARAN RPJMD' => 'Jumlah Kerjasama Pemerintah dengan Badan Usaha',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '1',
        'SATUAN IK SASARAN RPJMD' => 'Kerjasa ma',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'SEKRETARIAT DAERAH',
        'PROGRAM PRIORITAS' => 'Program Pemerintahan dan Kesejahteraan Rakyat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kebijakan Pemerintahan dan Otonomi Daerah dan Meningkatnya Kualitas Kebijakan Kesejahteraan Rakyat',
        'IK PROGRAM' => 'Persentase Kasus Hukum yang didampingi (Litigasi)',
        'BASELINE IK PROGRAM' => '50,00',
        'TARGET IK PROGRAM' => '76',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT DAERAH',
    ],
    132 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 4 : Meningkatkan Pemerataan Pembangunan di Seluruh Wilayah Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Peningkatan Infrastruktur Layanan Dasar',
        'IK TUJUAN RPJMD' => 'Persentase Cakupan Pelayanan Dasar
Persentase RT yang memiliki akses terhadap hunian yang layak dan terjangkau',
        'BASELINE IK TUJUAN RPJMD' => '66,23
N/A',
        'TARGET IK TUJUAN RPJMD' => '66,70
84,20',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Persen',
        'OPD IK TUJUAN RPJMD' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG
DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN',
        'SASARAN RPJMD' => 'Meningkatnya kemitraan dalam Pemenuhan Layanan Dasar',
        'IK SASARAN RPJMD' => 'Jumlah Kerjasama Pemerintah dengan Badan Usaha',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '1',
        'SATUAN IK SASARAN RPJMD' => 'Kerjasa ma',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'SEKRETARIAT DAERAH',
        'PROGRAM PRIORITAS' => 'Program Pemerintahan dan Kesejahteraan Rakyat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kebijakan Pemerintahan dan Otonomi Daerah dan Meningkatnya Kualitas Kebijakan Kesejahteraan Rakyat',
        'IK PROGRAM' => 'Persentase Kasus Hukum yang didampingi (Non Litigasi)',
        'BASELINE IK PROGRAM' => '50,00',
        'TARGET IK PROGRAM' => '76',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT DAERAH',
    ],
    133 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 4 : Meningkatkan Pemerataan Pembangunan di Seluruh Wilayah Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Peningkatan Infrastruktur Layanan Dasar',
        'IK TUJUAN RPJMD' => 'Persentase Cakupan Pelayanan Dasar
Persentase RT yang memiliki akses terhadap hunian yang layak dan terjangkau',
        'BASELINE IK TUJUAN RPJMD' => '66,23
N/A',
        'TARGET IK TUJUAN RPJMD' => '66,70
84,20',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Persen',
        'OPD IK TUJUAN RPJMD' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG
DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN',
        'SASARAN RPJMD' => 'Tersedianya Infrastruktur Layanan Perkotaan',
        'IK SASARAN RPJMD' => 'Jumlah Panjang Ruas Jalan yang Memiliki Lampu Penerangan
Jumlah Panjang Ruas Jalan yang Memiliki Pedestrian
Konsumsi Listrik per Kapita
Jumlah Pelanggaran Qanun Ketentraman dan Ketertiban
Kapasitas Air Baku
Akses Rumah Tangga Perkotaan terhadap Air Siap Minum Perpipaan
Persentase Wilayah yang Memiliki Jaringan Internet Minimal 4G',
        'BASELINE IK SASARAN RPJMD' => 'N/A
0,90
N/A
N/A
N/A
N/A
N/A',
        'TARGET IK SASARAN RPJMD' => '3
0,70
1930
200
2,20
72,52
76,00',
        'SATUAN IK SASARAN RPJMD' => 'KM
KM
Kwh
Kasus
m3/detik
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN
DINAS PEKERJAAN UMUM DAN PENATAAN RUANG
DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN
SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH
DINAS PEKERJAAN UMUM DAN PENATAAN RUANG
DINAS PEKERJAAN UMUM DAN PENATAAN RUANG
DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Prasarana, Sarana dan Utilitas Umum (PSU)',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Penyediaan PSU Permukiman',
        'IK PROGRAM' => 'Persentase Permukiman dengan PSU Baik',
        'BASELINE IK PROGRAM' => '45,00',
        'TARGET IK PROGRAM' => '50,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN',
    ],
    134 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 4 : Meningkatkan Pemerataan Pembangunan di Seluruh Wilayah Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Peningkatan Infrastruktur Layanan Dasar',
        'IK TUJUAN RPJMD' => 'Persentase Cakupan Pelayanan Dasar
Persentase RT yang memiliki akses terhadap hunian yang layak dan terjangkau',
        'BASELINE IK TUJUAN RPJMD' => '66,23
N/A',
        'TARGET IK TUJUAN RPJMD' => '66,70
84,20',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Persen',
        'OPD IK TUJUAN RPJMD' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG
DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN',
        'SASARAN RPJMD' => 'Tersedianya Infrastruktur Layanan Perkotaan',
        'IK SASARAN RPJMD' => 'Jumlah Panjang Ruas Jalan yang Memiliki Lampu Penerangan
Jumlah Panjang Ruas Jalan yang Memiliki Pedestrian
Konsumsi Listrik per Kapita
Jumlah Pelanggaran Qanun Ketentraman dan Ketertiban
Kapasitas Air Baku
Akses Rumah Tangga Perkotaan terhadap Air Siap Minum Perpipaan
Persentase Wilayah yang Memiliki Jaringan Internet Minimal 4G',
        'BASELINE IK SASARAN RPJMD' => 'N/A
0,90
N/A
N/A
N/A
N/A
N/A',
        'TARGET IK SASARAN RPJMD' => '3
0,70
1930
200
2,20
72,52
76,00',
        'SATUAN IK SASARAN RPJMD' => 'KM
KM
Kwh
Kasus
m3/detik
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN
DINAS PEKERJAAN UMUM DAN PENATAAN RUANG
DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN
SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH
DINAS PEKERJAAN UMUM DAN PENATAAN RUANG
DINAS PEKERJAAN UMUM DAN PENATAAN RUANG
DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan dan Pengembangan Sistem Penyediaan Air Minum',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Akses Masyarakat Terhadap Sistem Penyediaan Air Minum',
        'IK PROGRAM' => 'Proporsi Rumah Tangga dengan Akses Berkelanjutan Terhadap Air Minum Layak, Perkotaan dan Perdesaan',
        'BASELINE IK PROGRAM' => '68,00',
        'TARGET IK PROGRAM' => '72,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
    ],
    135 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 4 : Meningkatkan Pemerataan Pembangunan di Seluruh Wilayah Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Peningkatan Infrastruktur Layanan Dasar',
        'IK TUJUAN RPJMD' => 'Persentase Cakupan Pelayanan Dasar
Persentase RT yang memiliki akses terhadap hunian yang layak dan terjangkau',
        'BASELINE IK TUJUAN RPJMD' => '66,23
N/A',
        'TARGET IK TUJUAN RPJMD' => '66,70
84,20',
        'SATUAN IK TUJUAN RPJMD' => 'Persen
Persen',
        'OPD IK TUJUAN RPJMD' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG
DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN',
        'SASARAN RPJMD' => 'Tersedianya Infrastruktur Layanan Perkotaan',
        'IK SASARAN RPJMD' => 'Jumlah Panjang Ruas Jalan yang Memiliki Lampu Penerangan
Jumlah Panjang Ruas Jalan yang Memiliki Pedestrian
Konsumsi Listrik per Kapita
Jumlah Pelanggaran Qanun Ketentraman dan Ketertiban
Kapasitas Air Baku
Akses Rumah Tangga Perkotaan terhadap Air Siap Minum Perpipaan
Persentase Wilayah yang Memiliki Jaringan Internet Minimal 4G',
        'BASELINE IK SASARAN RPJMD' => 'N/A
0,90
N/A
N/A
N/A
N/A
N/A',
        'TARGET IK SASARAN RPJMD' => '3
0,70
1930
200
2,20
72,52
76,00',
        'SATUAN IK SASARAN RPJMD' => 'KM
KM
Kwh
Kasus
m3/detik
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN
DINAS PEKERJAAN UMUM DAN PENATAAN RUANG
DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN
SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH
DINAS PEKERJAAN UMUM DAN PENATAAN RUANG
DINAS PEKERJAAN UMUM DAN PENATAAN RUANG
DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN',
        'PROGRAM PRIORITAS' => 'Program Informasi dan Komunikasi Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Jangkauan dan Kualitas Komunikasi Publik Pemerintah Daerah',
        'IK PROGRAM' => 'Persentase Tingkat Kepuasan Masyarakat Terhadap Akses dan Kualitas Informasi Publik Pemerintah Daerah (Survei)',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '90',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN',
    ],
    136 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 4 : Meningkatkan Pemerataan Pembangunan di Seluruh Wilayah Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Peningkatan Infrastruktur Pendukung Perekonomian',
        'IK TUJUAN RPJMD' => 'Rasio Daerah Irigasi yang Terlayani oleh Jaringan irigasi',
        'BASELINE IK TUJUAN RPJMD' => '0,28',
        'TARGET IK TUJUAN RPJMD' => '0,33',
        'SATUAN IK TUJUAN RPJMD' => 'Rasio',
        'OPD IK TUJUAN RPJMD' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
        'SASARAN RPJMD' => 'Meningkatnya Jaringan irigasi untuk Sumber Daya Air Pertanian',
        'IK SASARAN RPJMD' => 'Luasan Daerah Irigasi yang Terlayani oleh Jaringan irigasi',
        'BASELINE IK SASARAN RPJMD' => '1891',
        'TARGET IK SASARAN RPJMD' => '2226',
        'SATUAN IK SASARAN RPJMD' => 'Ha',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Sumber Daya Air (SDA)',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Perlindungan Masyarakat Terhadap Banjir dan Meningkatnya Akses Masyarakat Terhadap Irigasi',
        'IK PROGRAM' => 'Persentase Irigasi Kabupaten dalam Kondisi Baik',
        'BASELINE IK PROGRAM' => '29,21',
        'TARGET IK PROGRAM' => '34,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
    ],
    137 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 4 : Meningkatkan Pemerataan Pembangunan di Seluruh Wilayah Aceh Barat',
        'TUJUAN RPJMD' => 'Terwujudnya Peningkatan Infrastruktur Pendukung Perekonomian',
        'IK TUJUAN RPJMD' => 'Rasio Daerah Irigasi yang Terlayani oleh Jaringan irigasi',
        'BASELINE IK TUJUAN RPJMD' => '0,28',
        'TARGET IK TUJUAN RPJMD' => '0,33',
        'SATUAN IK TUJUAN RPJMD' => 'Rasio',
        'OPD IK TUJUAN RPJMD' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
        'SASARAN RPJMD' => 'Meningkatnya Jaringan irigasi untuk Sumber Daya Air Pertanian',
        'IK SASARAN RPJMD' => 'Luasan Daerah Irigasi yang Terlayani oleh Jaringan irigasi',
        'BASELINE IK SASARAN RPJMD' => '1891',
        'TARGET IK SASARAN RPJMD' => '2226',
        'SATUAN IK SASARAN RPJMD' => 'Ha',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Sumber Daya Air (SDA)',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Perlindungan Masyarakat Terhadap Banjir dan Meningkatnya Akses Masyarakat Terhadap Irigasi',
        'IK PROGRAM' => 'Persentase Kawasan Terbangun Bebas Banjir',
        'BASELINE IK PROGRAM' => '13,00',
        'TARGET IK PROGRAM' => '11,50',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
    ],
    138 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Pemanfaatan Lahan untuk Pengembangan Sumber Daya Alam yang Mendukung Perekonomian Masyarakat',
        'IK SASARAN RPJMD' => 'Jumlah Lahan Baku Sawah',
        'BASELINE IK SASARAN RPJMD' => '9821,81',
        'TARGET IK SASARAN RPJMD' => '10141,81',
        'SATUAN IK SASARAN RPJMD' => 'Ha',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Sarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pemanfaatan Lahan Pertanian secara Optimal Melalui Peningkatan Intensitas Tanam dan Perluasan Areal Sawah Produktif',
        'IK PROGRAM' => 'Jumlah Lahan yang Dimanfaatkan untuk Persawahan',
        'BASELINE IK PROGRAM' => '9.821,81',
        'TARGET IK PROGRAM' => '9822',
        'SATUAN IK PROGRAM' => 'Ha',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
    ],
    139 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Pemanfaatan Lahan untuk Pengembangan Sumber Daya Alam yang Mendukung Perekonomian Masyarakat',
        'IK SASARAN RPJMD' => 'Jumlah Lahan Baku Sawah',
        'BASELINE IK SASARAN RPJMD' => '9821,81',
        'TARGET IK SASARAN RPJMD' => '10141,81',
        'SATUAN IK SASARAN RPJMD' => 'Ha',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Sarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pemanfaatan Lahan Pertanian secara Optimal Melalui Peningkatan Intensitas Tanam dan Perluasan Areal Sawah Produktif',
        'IK PROGRAM' => 'Indeks Pertanaman (IP)',
        'BASELINE IK PROGRAM' => '1,30',
        'TARGET IK PROGRAM' => '2,00',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
    ],
    140 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Diversifikasi Produk Pertanian',
        'IK SASARAN RPJMD' => 'Jumlah Variasi Komoditi Pertanian',
        'BASELINE IK SASARAN RPJMD' => '19',
        'TARGET IK SASARAN RPJMD' => '24',
        'SATUAN IK SASARAN RPJMD' => 'Komoditi',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Prasarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Produktivitas dan Produksi Tanaman Pangan serta Hortikurtura dalam Rangka Mendukung Ketersediaan Pangan Daerah',
        'IK PROGRAM' => 'Produksi Padi',
        'BASELINE IK PROGRAM' => '87.410,57',
        'TARGET IK PROGRAM' => '133579',
        'SATUAN IK PROGRAM' => 'Ton',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
    ],
    141 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Diversifikasi Produk Pertanian',
        'IK SASARAN RPJMD' => 'Jumlah Variasi Komoditi Pertanian',
        'BASELINE IK SASARAN RPJMD' => '19',
        'TARGET IK SASARAN RPJMD' => '24',
        'SATUAN IK SASARAN RPJMD' => 'Komoditi',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Prasarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Produktivitas dan Produksi Tanaman Pangan serta Hortikurtura dalam Rangka Mendukung Ketersediaan Pangan Daerah',
        'IK PROGRAM' => 'Produksi Tanaman Pangan Lainnya (Jagung, Kacang Tanah dan Ubi)',
        'BASELINE IK PROGRAM' => '572,40',
        'TARGET IK PROGRAM' => '670',
        'SATUAN IK PROGRAM' => 'Ton',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
    ],
    142 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Diversifikasi Produk Pertanian',
        'IK SASARAN RPJMD' => 'Jumlah Variasi Komoditi Pertanian',
        'BASELINE IK SASARAN RPJMD' => '19',
        'TARGET IK SASARAN RPJMD' => '24',
        'SATUAN IK SASARAN RPJMD' => 'Komoditi',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Prasarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Produktivitas dan Produksi Tanaman Pangan serta Hortikurtura dalam Rangka Mendukung Ketersediaan Pangan Daerah',
        'IK PROGRAM' => 'Produksi Tanaman Hortikurtura (Cabai Merah dan Bawang Merah)',
        'BASELINE IK PROGRAM' => '537',
        'TARGET IK PROGRAM' => '610',
        'SATUAN IK PROGRAM' => 'Ton',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
    ],
    143 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Kesejahteraan Petani dan Nelayan serta Mendorong Hilirisasi Komoditi Pertanian',
        'IK SASARAN RPJMD' => 'Nilai Tukar Petani (NTP)
Nilai Tukar Nelayan (NTN)
Jumlah Produk Industri Hilir Komoditi Pertanian/ Perikanan/ Perkebunan/ Peternakan yang Dikembangkan',
        'BASELINE IK SASARAN RPJMD' => '119,25
104,75
N/A',
        'TARGET IK SASARAN RPJMD' => '124,00
107,12
2',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks
Produk',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Prasarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Produktivitas dan Produksi Tanaman Pangan serta Hortikurtura dalam Rangka Mendukung Ketersediaan Pangan Daerah',
        'IK PROGRAM' => 'Produksi Padi',
        'BASELINE IK PROGRAM' => '87.410,57',
        'TARGET IK PROGRAM' => '133579',
        'SATUAN IK PROGRAM' => 'Ton',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
    ],
    144 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Kesejahteraan Petani dan Nelayan serta Mendorong Hilirisasi Komoditi Pertanian',
        'IK SASARAN RPJMD' => 'Nilai Tukar Petani (NTP)
Nilai Tukar Nelayan (NTN)
Jumlah Produk Industri Hilir Komoditi Pertanian/ Perikanan/ Perkebunan/ Peternakan yang Dikembangkan',
        'BASELINE IK SASARAN RPJMD' => '119,25
104,75
N/A',
        'TARGET IK SASARAN RPJMD' => '124,00
107,12
2',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks
Produk',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Prasarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Produktivitas dan Produksi Tanaman Pangan serta Hortikurtura dalam Rangka Mendukung Ketersediaan Pangan Daerah',
        'IK PROGRAM' => 'Produksi Tanaman Pangan Lainnya (Jagung, Kacang Tanah dan Ubi)',
        'BASELINE IK PROGRAM' => '572,40',
        'TARGET IK PROGRAM' => '670',
        'SATUAN IK PROGRAM' => 'Ton',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
    ],
    145 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Kesejahteraan Petani dan Nelayan serta Mendorong Hilirisasi Komoditi Pertanian',
        'IK SASARAN RPJMD' => 'Nilai Tukar Petani (NTP)
Nilai Tukar Nelayan (NTN)
Jumlah Produk Industri Hilir Komoditi Pertanian/ Perikanan/ Perkebunan/ Peternakan yang Dikembangkan',
        'BASELINE IK SASARAN RPJMD' => '119,25
104,75
N/A',
        'TARGET IK SASARAN RPJMD' => '124,00
107,12
2',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks
Produk',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Prasarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Produktivitas dan Produksi Tanaman Pangan serta Hortikurtura dalam Rangka Mendukung Ketersediaan Pangan Daerah',
        'IK PROGRAM' => 'Produksi Tanaman Hortikurtura (Cabai Merah dan Bawang Merah)',
        'BASELINE IK PROGRAM' => '537',
        'TARGET IK PROGRAM' => '610',
        'SATUAN IK PROGRAM' => 'Ton',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
    ],
    146 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Kesejahteraan Petani dan Nelayan serta Mendorong Hilirisasi Komoditi Pertanian',
        'IK SASARAN RPJMD' => 'Nilai Tukar Petani (NTP)
Nilai Tukar Nelayan (NTN)
Jumlah Produk Industri Hilir Komoditi Pertanian/ Perikanan/ Perkebunan/ Peternakan yang Dikembangkan',
        'BASELINE IK SASARAN RPJMD' => '119,25
104,75
N/A',
        'TARGET IK SASARAN RPJMD' => '124,00
107,12
2',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks
Produk',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Penyuluhan Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas SDM Bidang Penyuluhan Pertanian',
        'IK PROGRAM' => 'Jumlah Penyuluh Pertanian Mengikuti Peningkatan Kapasitas',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '206',
        'SATUAN IK PROGRAM' => 'Orang',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
    ],
    147 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Kesejahteraan Petani dan Nelayan serta Mendorong Hilirisasi Komoditi Pertanian',
        'IK SASARAN RPJMD' => 'Nilai Tukar Petani (NTP)
Nilai Tukar Nelayan (NTN)
Jumlah Produk Industri Hilir Komoditi Pertanian/ Perikanan/ Perkebunan/ Peternakan yang Dikembangkan',
        'BASELINE IK SASARAN RPJMD' => '119,25
104,75
N/A',
        'TARGET IK SASARAN RPJMD' => '124,00
107,12
2',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks
Produk',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Penyuluhan Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas SDM Bidang Penyuluhan Pertanian',
        'IK PROGRAM' => 'Jumlah Petani Milenial Mengikuti Pengembangan Kapasitas',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Orang',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
    ],
    148 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Kesejahteraan Petani dan Nelayan serta Mendorong Hilirisasi Komoditi Pertanian',
        'IK SASARAN RPJMD' => 'Nilai Tukar Petani (NTP)
Nilai Tukar Nelayan (NTN)
Jumlah Produk Industri Hilir Komoditi Pertanian/ Perikanan/ Perkebunan/ Peternakan yang Dikembangkan',
        'BASELINE IK SASARAN RPJMD' => '119,25
104,75
N/A',
        'TARGET IK SASARAN RPJMD' => '124,00
107,12
2',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks
Produk',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Perikanan Tangkap',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Produksi Perikanan Tangkap',
        'IK PROGRAM' => 'Produksi Perikanan Kelompok Nelayan',
        'BASELINE IK PROGRAM' => '20150',
        'TARGET IK PROGRAM' => '20550',
        'SATUAN IK PROGRAM' => 'Ton',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KELAUTAN DAN PERIKANAN',
    ],
    149 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Kesejahteraan Petani dan Nelayan serta Mendorong Hilirisasi Komoditi Pertanian',
        'IK SASARAN RPJMD' => 'Nilai Tukar Petani (NTP)
Nilai Tukar Nelayan (NTN)
Jumlah Produk Industri Hilir Komoditi Pertanian/ Perikanan/ Perkebunan/ Peternakan yang Dikembangkan',
        'BASELINE IK SASARAN RPJMD' => '119,25
104,75
N/A',
        'TARGET IK SASARAN RPJMD' => '124,00
107,12
2',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks
Produk',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Perikanan Tangkap',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Produksi Perikanan Tangkap',
        'IK PROGRAM' => 'Persentase Peningkatan Pendapatan Nelayan',
        'BASELINE IK PROGRAM' => '9',
        'TARGET IK PROGRAM' => '9,4',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KELAUTAN DAN PERIKANAN',
    ],
    150 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Kesejahteraan Petani dan Nelayan serta Mendorong Hilirisasi Komoditi Pertanian',
        'IK SASARAN RPJMD' => 'Nilai Tukar Petani (NTP)
Nilai Tukar Nelayan (NTN)
Jumlah Produk Industri Hilir Komoditi Pertanian/ Perikanan/ Perkebunan/ Peternakan yang Dikembangkan',
        'BASELINE IK SASARAN RPJMD' => '119,25
104,75
N/A',
        'TARGET IK SASARAN RPJMD' => '124,00
107,12
2',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks
Produk',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Perikanan Budidaya',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Produksi Perikanan Budidaya',
        'IK PROGRAM' => 'Produksi Perikanan Kelompok Pembudidaya Ikan',
        'BASELINE IK PROGRAM' => '802,39',
        'TARGET IK PROGRAM' => '850',
        'SATUAN IK PROGRAM' => 'Ton',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KELAUTAN DAN PERIKANAN',
    ],
    151 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Kesejahteraan Petani dan Nelayan serta Mendorong Hilirisasi Komoditi Pertanian',
        'IK SASARAN RPJMD' => 'Nilai Tukar Petani (NTP)
Nilai Tukar Nelayan (NTN)
Jumlah Produk Industri Hilir Komoditi Pertanian/ Perikanan/ Perkebunan/ Peternakan yang Dikembangkan',
        'BASELINE IK SASARAN RPJMD' => '119,25
104,75
N/A',
        'TARGET IK SASARAN RPJMD' => '124,00
107,12
2',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks
Produk',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Perikanan Budidaya',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Produksi Perikanan Budidaya',
        'IK PROGRAM' => 'Persentase Peningkatan Pendapatan Pembudidaya',
        'BASELINE IK PROGRAM' => '9',
        'TARGET IK PROGRAM' => '6,8',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KELAUTAN DAN PERIKANAN',
    ],
    152 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Kesejahteraan Petani dan Nelayan serta Mendorong Hilirisasi Komoditi Pertanian',
        'IK SASARAN RPJMD' => 'Nilai Tukar Petani (NTP)
Nilai Tukar Nelayan (NTN)
Jumlah Produk Industri Hilir Komoditi Pertanian/ Perikanan/ Perkebunan/ Peternakan yang Dikembangkan',
        'BASELINE IK SASARAN RPJMD' => '119,25
104,75
N/A',
        'TARGET IK SASARAN RPJMD' => '124,00
107,12
2',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks
Produk',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Sarana Distribusi Perdagangan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Sarana Perdagangan dan distribusi Barang yang Efisien',
        'IK PROGRAM' => 'Jumlah Pasar Induk Komoditi Pertanian',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Pasar Induk',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
    ],
    153 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Kesejahteraan Petani dan Nelayan serta Mendorong Hilirisasi Komoditi Pertanian',
        'IK SASARAN RPJMD' => 'Nilai Tukar Petani (NTP)
Nilai Tukar Nelayan (NTN)
Jumlah Produk Industri Hilir Komoditi Pertanian/ Perikanan/ Perkebunan/ Peternakan yang Dikembangkan',
        'BASELINE IK SASARAN RPJMD' => '119,25
104,75
N/A',
        'TARGET IK SASARAN RPJMD' => '124,00
107,12
2',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks
Produk',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Sarana Distribusi Perdagangan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Sarana Perdagangan dan distribusi Barang yang Efisien',
        'IK PROGRAM' => 'Jumlah Gudang Komoditi Pertanian',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Gudang',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
    ],
    154 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Ketahanan Pangan Daerah',
        'IK SASARAN RPJMD' => 'Indeks Ketahanan Pangan (IKP)
Prevalensi Ketidakcukupan Konsumsi Pangan (Prevalence of Undernourishment)',
        'BASELINE IK SASARAN RPJMD' => '78,27
N/A',
        'TARGET IK SASARAN RPJMD' => '79,70
5,10',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PANGAN
DINAS PANGAN',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Sumber Daya Ekonomi untuk Kedaulatan dan Kemandirian Pangan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pengelolaan Sumber Daya Ekonomi untuk Kedaulatan dan Kemandirian Pangan',
        'IK PROGRAM' => 'Persentase Kebijakan Pangan yang Diimplementasikan',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PANGAN',
    ],
    155 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Ketahanan Pangan Daerah',
        'IK SASARAN RPJMD' => 'Indeks Ketahanan Pangan (IKP)
Prevalensi Ketidakcukupan Konsumsi Pangan (Prevalence of Undernourishment)',
        'BASELINE IK SASARAN RPJMD' => '78,27
N/A',
        'TARGET IK SASARAN RPJMD' => '79,70
5,10',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PANGAN
DINAS PANGAN',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Diversifikasi dan Ketahanan Pangan Masyarakat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya diversifikasi dan Ketahanan Pangan Masyarakat',
        'IK PROGRAM' => 'Ketersediaan Pangan Utama',
        'BASELINE IK PROGRAM' => '71920',
        'TARGET IK PROGRAM' => '35100',
        'SATUAN IK PROGRAM' => 'Ton',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PANGAN',
    ],
    156 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Ketahanan Pangan Daerah',
        'IK SASARAN RPJMD' => 'Indeks Ketahanan Pangan (IKP)
Prevalensi Ketidakcukupan Konsumsi Pangan (Prevalence of Undernourishment)',
        'BASELINE IK SASARAN RPJMD' => '78,27
N/A',
        'TARGET IK SASARAN RPJMD' => '79,70
5,10',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PANGAN
DINAS PANGAN',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Diversifikasi dan Ketahanan Pangan Masyarakat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya diversifikasi dan Ketahanan Pangan Masyarakat',
        'IK PROGRAM' => 'Tingkat Inflasi (Komoditas Pangan Bergejolak)',
        'BASELINE IK PROGRAM' => '4,47',
        'TARGET IK PROGRAM' => '±2,5-3,5',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PANGAN',
    ],
    157 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Ketahanan Pangan Daerah',
        'IK SASARAN RPJMD' => 'Indeks Ketahanan Pangan (IKP)
Prevalensi Ketidakcukupan Konsumsi Pangan (Prevalence of Undernourishment)',
        'BASELINE IK SASARAN RPJMD' => '78,27
N/A',
        'TARGET IK SASARAN RPJMD' => '79,70
5,10',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PANGAN
DINAS PANGAN',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Diversifikasi dan Ketahanan Pangan Masyarakat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya diversifikasi dan Ketahanan Pangan Masyarakat',
        'IK PROGRAM' => 'Angka Kecukupan Energi (AKE) Ketersediaan',
        'BASELINE IK PROGRAM' => '2079',
        'TARGET IK PROGRAM' => '2100',
        'SATUAN IK PROGRAM' => 'kkal/ka pita/tah un',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PANGAN',
    ],
    158 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Ketahanan Pangan Daerah',
        'IK SASARAN RPJMD' => 'Indeks Ketahanan Pangan (IKP)
Prevalensi Ketidakcukupan Konsumsi Pangan (Prevalence of Undernourishment)',
        'BASELINE IK SASARAN RPJMD' => '78,27
N/A',
        'TARGET IK SASARAN RPJMD' => '79,70
5,10',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PANGAN
DINAS PANGAN',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Diversifikasi dan Ketahanan Pangan Masyarakat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya diversifikasi dan Ketahanan Pangan Masyarakat',
        'IK PROGRAM' => 'Angka Kecukupan Protein (AKP) Ketersediaan',
        'BASELINE IK PROGRAM' => '63,70',
        'TARGET IK PROGRAM' => '65',
        'SATUAN IK PROGRAM' => 'gram/k apita/ta hun',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PANGAN',
    ],
    159 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Ketahanan Pangan Daerah',
        'IK SASARAN RPJMD' => 'Indeks Ketahanan Pangan (IKP)
Prevalensi Ketidakcukupan Konsumsi Pangan (Prevalence of Undernourishment)',
        'BASELINE IK SASARAN RPJMD' => '78,27
N/A',
        'TARGET IK SASARAN RPJMD' => '79,70
5,10',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PANGAN
DINAS PANGAN',
        'PROGRAM PRIORITAS' => 'Program Penanganan Kerawanan Pangan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Penanganan Kerawanan Pangan',
        'IK PROGRAM' => 'Persentase Daerah Rawan Pangan',
        'BASELINE IK PROGRAM' => '8,70',
        'TARGET IK PROGRAM' => '6,5',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PANGAN',
    ],
    160 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Pemanfaatan Sumber Daya Alam secara Optimal dan Berkelanjutan untuk Kesejahteraan Masyarakat',
        'IK TUJUAN RPJMD' => 'Indeks Ekonomi Hijau Daerah
Indeks Ekonomi Biru Indonesia (IBEI)
PDRB Pertanian, Perikanan dan Kehutanan (ADHK)',
        'BASELINE IK TUJUAN RPJMD' => '63,58
54,00
2087,36',
        'TARGET IK TUJUAN RPJMD' => '69,48
164,50
2600',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Milyar Rupiah',
        'OPD IK TUJUAN RPJMD' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA
DINAS KELAUTAN DAN PERIKANAN
DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
        'SASARAN RPJMD' => 'Meningkatnya Ketahanan Pangan Daerah',
        'IK SASARAN RPJMD' => 'Indeks Ketahanan Pangan (IKP)
Prevalensi Ketidakcukupan Konsumsi Pangan (Prevalence of Undernourishment)',
        'BASELINE IK SASARAN RPJMD' => '78,27
N/A',
        'TARGET IK SASARAN RPJMD' => '79,70
5,10',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PANGAN
DINAS PANGAN',
        'PROGRAM PRIORITAS' => 'Program Pengawasan Keamanan Pangan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pengawasan Mutu dan Keamanan Pangan',
        'IK PROGRAM' => 'Persentase Keamanan Pangan Segar yang Beredar',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '96',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PANGAN',
    ],
    161 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Kepastian Keleslestarian Lingkungan Hidup',
        'IK TUJUAN RPJMD' => 'Indeks Kualitas Lingkungan Hidup
Indeks Pengelolaan Keanekaragaman Hayati Daerah
Persentase Penurunan Emisi GRK Tahunan
Persentase Penurunan Emisi GRK Kumulatif
Porsi EBT dalam Bauran Energi Primer',
        'BASELINE IK TUJUAN RPJMD' => '76,72
0,592
N/A
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '77,80
0,630
45,00
24,00
26,00',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Persen
Persen
Persen',
        'OPD IK TUJUAN RPJMD' => 'DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas Lingkungan dan Ketahanan terhadap Bencana',
        'IK SASARAN RPJMD' => 'Indeks Kualitas Lahan
Indeks Risiko Bencana (IRB)
Jumlah Desa yang Melakukan Pengolahan Sampah Berbasis Reduce, Reuse, Recycle, Refused, dan Rot (5R)
Indeks Ketahanan Daerah
Persentase Sampah yang Tertangani
Proposi Rumah Tangga (RT) dengan Layanan Penuh Pengumpulan Sampah (% RT)',
        'BASELINE IK SASARAN RPJMD' => '62,69
173,76
N/A
0,45
N/A
N/A',
        'TARGET IK SASARAN RPJMD' => '63,19
128,60
1
0,59
79,00
40,00',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks
Desa
Indeks
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS LINGKUNGAN HIDUP
BADAN PENANGGULANGAN BENCANA DAERAH
DINAS LINGKUNGAN HIDUP
BADAN PENANGGULANGAN BENCANA DAERAH
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP',
        'PROGRAM PRIORITAS' => 'Program Pengendalian Pencemaran dan/Atau Kerusakan Lingkungan Hidup',
        'OUTCOME PROGRAM PRIORITAS' => 'Menurunnya Pencemaran dan/atau Kerusakan Lingkungan Hidup',
        'IK PROGRAM' => 'Persentase Penanganan Pencemaran Lingkungan',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS LINGKUNGAN HIDUP',
    ],
    162 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Kepastian Keleslestarian Lingkungan Hidup',
        'IK TUJUAN RPJMD' => 'Indeks Kualitas Lingkungan Hidup
Indeks Pengelolaan Keanekaragaman Hayati Daerah
Persentase Penurunan Emisi GRK Tahunan
Persentase Penurunan Emisi GRK Kumulatif
Porsi EBT dalam Bauran Energi Primer',
        'BASELINE IK TUJUAN RPJMD' => '76,72
0,592
N/A
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '77,80
0,630
45,00
24,00
26,00',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Persen
Persen
Persen',
        'OPD IK TUJUAN RPJMD' => 'DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas Lingkungan dan Ketahanan terhadap Bencana',
        'IK SASARAN RPJMD' => 'Indeks Kualitas Lahan
Indeks Risiko Bencana (IRB)
Jumlah Desa yang Melakukan Pengolahan Sampah Berbasis Reduce, Reuse, Recycle, Refused, dan Rot (5R)
Indeks Ketahanan Daerah
Persentase Sampah yang Tertangani
Proposi Rumah Tangga (RT) dengan Layanan Penuh Pengumpulan Sampah (% RT)',
        'BASELINE IK SASARAN RPJMD' => '62,69
173,76
N/A
0,45
N/A
N/A',
        'TARGET IK SASARAN RPJMD' => '63,19
128,60
1
0,59
79,00
40,00',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks
Desa
Indeks
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS LINGKUNGAN HIDUP
BADAN PENANGGULANGAN BENCANA DAERAH
DINAS LINGKUNGAN HIDUP
BADAN PENANGGULANGAN BENCANA DAERAH
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Persampahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Tata Kelola Persampahan',
        'IK PROGRAM' => 'Persentase Timbulan Sampah Perkotaan yang ditangani',
        'BASELINE IK PROGRAM' => '86,00',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS LINGKUNGAN HIDUP',
    ],
    163 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Kepastian Keleslestarian Lingkungan Hidup',
        'IK TUJUAN RPJMD' => 'Indeks Kualitas Lingkungan Hidup
Indeks Pengelolaan Keanekaragaman Hayati Daerah
Persentase Penurunan Emisi GRK Tahunan
Persentase Penurunan Emisi GRK Kumulatif
Porsi EBT dalam Bauran Energi Primer',
        'BASELINE IK TUJUAN RPJMD' => '76,72
0,592
N/A
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '77,80
0,630
45,00
24,00
26,00',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Persen
Persen
Persen',
        'OPD IK TUJUAN RPJMD' => 'DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas Lingkungan dan Ketahanan terhadap Bencana',
        'IK SASARAN RPJMD' => 'Indeks Kualitas Lahan
Indeks Risiko Bencana (IRB)
Jumlah Desa yang Melakukan Pengolahan Sampah Berbasis Reduce, Reuse, Recycle, Refused, dan Rot (5R)
Indeks Ketahanan Daerah
Persentase Sampah yang Tertangani
Proposi Rumah Tangga (RT) dengan Layanan Penuh Pengumpulan Sampah (% RT)',
        'BASELINE IK SASARAN RPJMD' => '62,69
173,76
N/A
0,45
N/A
N/A',
        'TARGET IK SASARAN RPJMD' => '63,19
128,60
1
0,59
79,00
40,00',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks
Desa
Indeks
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS LINGKUNGAN HIDUP
BADAN PENANGGULANGAN BENCANA DAERAH
DINAS LINGKUNGAN HIDUP
BADAN PENANGGULANGAN BENCANA DAERAH
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Persampahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Tata Kelola Persampahan',
        'IK PROGRAM' => 'Persentase Sampah Perkotaan yang Terkelola',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '0,4',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS LINGKUNGAN HIDUP',
    ],
    164 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Kepastian Keleslestarian Lingkungan Hidup',
        'IK TUJUAN RPJMD' => 'Indeks Kualitas Lingkungan Hidup
Indeks Pengelolaan Keanekaragaman Hayati Daerah
Persentase Penurunan Emisi GRK Tahunan
Persentase Penurunan Emisi GRK Kumulatif
Porsi EBT dalam Bauran Energi Primer',
        'BASELINE IK TUJUAN RPJMD' => '76,72
0,592
N/A
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '77,80
0,630
45,00
24,00
26,00',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Persen
Persen
Persen',
        'OPD IK TUJUAN RPJMD' => 'DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas Lingkungan dan Ketahanan terhadap Bencana',
        'IK SASARAN RPJMD' => 'Indeks Kualitas Lahan
Indeks Risiko Bencana (IRB)
Jumlah Desa yang Melakukan Pengolahan Sampah Berbasis Reduce, Reuse, Recycle, Refused, dan Rot (5R)
Indeks Ketahanan Daerah
Persentase Sampah yang Tertangani
Proposi Rumah Tangga (RT) dengan Layanan Penuh Pengumpulan Sampah (% RT)',
        'BASELINE IK SASARAN RPJMD' => '62,69
173,76
N/A
0,45
N/A
N/A',
        'TARGET IK SASARAN RPJMD' => '63,19
128,60
1
0,59
79,00
40,00',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks
Desa
Indeks
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS LINGKUNGAN HIDUP
BADAN PENANGGULANGAN BENCANA DAERAH
DINAS LINGKUNGAN HIDUP
BADAN PENANGGULANGAN BENCANA DAERAH
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Persampahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Tata Kelola Persampahan',
        'IK PROGRAM' => 'Persentase Penanganan Sampah Kabupaten',
        'BASELINE IK PROGRAM' => '48,00',
        'TARGET IK PROGRAM' => '70',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS LINGKUNGAN HIDUP',
    ],
    165 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Kepastian Keleslestarian Lingkungan Hidup',
        'IK TUJUAN RPJMD' => 'Indeks Kualitas Lingkungan Hidup
Indeks Pengelolaan Keanekaragaman Hayati Daerah
Persentase Penurunan Emisi GRK Tahunan
Persentase Penurunan Emisi GRK Kumulatif
Porsi EBT dalam Bauran Energi Primer',
        'BASELINE IK TUJUAN RPJMD' => '76,72
0,592
N/A
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '77,80
0,630
45,00
24,00
26,00',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Persen
Persen
Persen',
        'OPD IK TUJUAN RPJMD' => 'DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas Lingkungan dan Ketahanan terhadap Bencana',
        'IK SASARAN RPJMD' => 'Indeks Kualitas Lahan
Indeks Risiko Bencana (IRB)
Jumlah Desa yang Melakukan Pengolahan Sampah Berbasis Reduce, Reuse, Recycle, Refused, dan Rot (5R)
Indeks Ketahanan Daerah
Persentase Sampah yang Tertangani
Proposi Rumah Tangga (RT) dengan Layanan Penuh Pengumpulan Sampah (% RT)',
        'BASELINE IK SASARAN RPJMD' => '62,69
173,76
N/A
0,45
N/A
N/A',
        'TARGET IK SASARAN RPJMD' => '63,19
128,60
1
0,59
79,00
40,00',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks
Desa
Indeks
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS LINGKUNGAN HIDUP
BADAN PENANGGULANGAN BENCANA DAERAH
DINAS LINGKUNGAN HIDUP
BADAN PENANGGULANGAN BENCANA DAERAH
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Persampahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Tata Kelola Persampahan',
        'IK PROGRAM' => 'Persentase Jumlah Sampah yang Terkurangi Melalui 5R',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '30',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS LINGKUNGAN HIDUP',
    ],
    166 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Kepastian Keleslestarian Lingkungan Hidup',
        'IK TUJUAN RPJMD' => 'Indeks Kualitas Lingkungan Hidup
Indeks Pengelolaan Keanekaragaman Hayati Daerah
Persentase Penurunan Emisi GRK Tahunan
Persentase Penurunan Emisi GRK Kumulatif
Porsi EBT dalam Bauran Energi Primer',
        'BASELINE IK TUJUAN RPJMD' => '76,72
0,592
N/A
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '77,80
0,630
45,00
24,00
26,00',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Persen
Persen
Persen',
        'OPD IK TUJUAN RPJMD' => 'DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas Lingkungan dan Ketahanan terhadap Bencana',
        'IK SASARAN RPJMD' => 'Indeks Kualitas Lahan
Indeks Risiko Bencana (IRB)
Jumlah Desa yang Melakukan Pengolahan Sampah Berbasis Reduce, Reuse, Recycle, Refused, dan Rot (5R)
Indeks Ketahanan Daerah
Persentase Sampah yang Tertangani
Proposi Rumah Tangga (RT) dengan Layanan Penuh Pengumpulan Sampah (% RT)',
        'BASELINE IK SASARAN RPJMD' => '62,69
173,76
N/A
0,45
N/A
N/A',
        'TARGET IK SASARAN RPJMD' => '63,19
128,60
1
0,59
79,00
40,00',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks
Desa
Indeks
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS LINGKUNGAN HIDUP
BADAN PENANGGULANGAN BENCANA DAERAH
DINAS LINGKUNGAN HIDUP
BADAN PENANGGULANGAN BENCANA DAERAH
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP',
        'PROGRAM PRIORITAS' => 'Program Penanggulangan Bencana',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pencegahan dan Kesiapsiagaan Terhadap Bencana',
        'IK PROGRAM' => 'Jumlah Korban Meninggal, Hilang dan Terkena Dampak Bencana per 100.000 Jiwa',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '280',
        'SATUAN IK PROGRAM' => 'Jiwa',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PENANGGULANGAN BENCANA DAERAH',
    ],
    167 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 5 : Optimalisasi Pemanfaatan Sumber Daya Alam dengan Memperhatikan Ketahanan Bencana dan Kelestarian Lingkungan Hidup',
        'TUJUAN RPJMD' => 'Terwujudnya Kepastian Keleslestarian Lingkungan Hidup',
        'IK TUJUAN RPJMD' => 'Indeks Kualitas Lingkungan Hidup
Indeks Pengelolaan Keanekaragaman Hayati Daerah
Persentase Penurunan Emisi GRK Tahunan
Persentase Penurunan Emisi GRK Kumulatif
Porsi EBT dalam Bauran Energi Primer',
        'BASELINE IK TUJUAN RPJMD' => '76,72
0,592
N/A
N/A
N/A',
        'TARGET IK TUJUAN RPJMD' => '77,80
0,630
45,00
24,00
26,00',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks
Indeks
Persen
Persen
Persen',
        'OPD IK TUJUAN RPJMD' => 'DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP',
        'SASARAN RPJMD' => 'Meningkatnya Kualitas Lingkungan dan Ketahanan terhadap Bencana',
        'IK SASARAN RPJMD' => 'Indeks Kualitas Lahan
Indeks Risiko Bencana (IRB)
Jumlah Desa yang Melakukan Pengolahan Sampah Berbasis Reduce, Reuse, Recycle, Refused, dan Rot (5R)
Indeks Ketahanan Daerah
Persentase Sampah yang Tertangani
Proposi Rumah Tangga (RT) dengan Layanan Penuh Pengumpulan Sampah (% RT)',
        'BASELINE IK SASARAN RPJMD' => '62,69
173,76
N/A
0,45
N/A
N/A',
        'TARGET IK SASARAN RPJMD' => '63,19
128,60
1
0,59
79,00
40,00',
        'SATUAN IK SASARAN RPJMD' => 'Indeks
Indeks
Desa
Indeks
Persen
Persen',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS LINGKUNGAN HIDUP
BADAN PENANGGULANGAN BENCANA DAERAH
DINAS LINGKUNGAN HIDUP
BADAN PENANGGULANGAN BENCANA DAERAH
DINAS LINGKUNGAN HIDUP
DINAS LINGKUNGAN HIDUP',
        'PROGRAM PRIORITAS' => 'Program Pencegahan, Penanggulangan, Penyelamatan Kebakaran dan Penyelamatan Non Kebakaran',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Layanan Pencegahan Kebakaran',
        'IK PROGRAM' => 'Persentase Bencana Kebakaran Kabupaten/Kota yang Tertangani',
        'BASELINE IK PROGRAM' => '100,00',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PENANGGULANGAN BENCANA DAERAH',
    ],
    168 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 6 : Mengembangkan dan Melestarikan Budaya Aceh',
        'TUJUAN RPJMD' => 'Terlestarikannya Budaya Aceh',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Kebudayaan (IPK)',
        'BASELINE IK TUJUAN RPJMD' => '52,91',
        'TARGET IK TUJUAN RPJMD' => '75,30',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'SASARAN RPJMD' => 'Meningkatnya Keberdayaan Pelaku Seni dan Budaya',
        'IK SASARAN RPJMD' => 'Jumlah Event yang Diikuti Pelaku Seni dan Budaya
Jumlah Sanggar Seni yang Representatif dan Aktif',
        'BASELINE IK SASARAN RPJMD' => '4
25',
        'TARGET IK SASARAN RPJMD' => '4
30',
        'SATUAN IK SASARAN RPJMD' => 'Jumlah Event
Sanggar',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Daya Tarik Destinasi Pariwisata',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Daya Tarik Destinasi Pariwisata',
        'IK PROGRAM' => 'Persentase Pertumbuhan Tamu Wisatawan',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '9,8',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
    ],
    169 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 6 : Mengembangkan dan Melestarikan Budaya Aceh',
        'TUJUAN RPJMD' => 'Terlestarikannya Budaya Aceh',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Kebudayaan (IPK)',
        'BASELINE IK TUJUAN RPJMD' => '52,91',
        'TARGET IK TUJUAN RPJMD' => '75,30',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'SASARAN RPJMD' => 'Meningkatnya Keberdayaan Pelaku Seni dan Budaya',
        'IK SASARAN RPJMD' => 'Jumlah Event yang Diikuti Pelaku Seni dan Budaya
Jumlah Sanggar Seni yang Representatif dan Aktif',
        'BASELINE IK SASARAN RPJMD' => '4
25',
        'TARGET IK SASARAN RPJMD' => '4
30',
        'SATUAN IK SASARAN RPJMD' => 'Jumlah Event
Sanggar',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pemasaran Pariwisata',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Jangkauan Pemasaran Pariwisata',
        'IK PROGRAM' => 'Kontribusi Pertumbuhan PDRB Sektor Pariwisata',
        'BASELINE IK PROGRAM' => '0,74',
        'TARGET IK PROGRAM' => '0,8',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
    ],
    170 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 6 : Mengembangkan dan Melestarikan Budaya Aceh',
        'TUJUAN RPJMD' => 'Terlestarikannya Budaya Aceh',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Kebudayaan (IPK)',
        'BASELINE IK TUJUAN RPJMD' => '52,91',
        'TARGET IK TUJUAN RPJMD' => '75,30',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'SASARAN RPJMD' => 'Meningkatnya Keberdayaan Pelaku Seni dan Budaya',
        'IK SASARAN RPJMD' => 'Jumlah Event yang Diikuti Pelaku Seni dan Budaya
Jumlah Sanggar Seni yang Representatif dan Aktif',
        'BASELINE IK SASARAN RPJMD' => '4
25',
        'TARGET IK SASARAN RPJMD' => '4
30',
        'SATUAN IK SASARAN RPJMD' => 'Jumlah Event
Sanggar',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pemasaran Pariwisata',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Jangkauan Pemasaran Pariwisata',
        'IK PROGRAM' => 'Persentase PAD Sektor Pariwisata',
        'BASELINE IK PROGRAM' => '4,26',
        'TARGET IK PROGRAM' => '4,40',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
    ],
    171 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 6 : Mengembangkan dan Melestarikan Budaya Aceh',
        'TUJUAN RPJMD' => 'Terlestarikannya Budaya Aceh',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Kebudayaan (IPK)',
        'BASELINE IK TUJUAN RPJMD' => '52,91',
        'TARGET IK TUJUAN RPJMD' => '75,30',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'SASARAN RPJMD' => 'Optimalnya Peran Kelembagaan dan Meningkatnya Kolaborasi Pengembangan Kebudayaan',
        'IK SASARAN RPJMD' => 'Jumlah Lembaga yang Bekerjasama dalam Pengembangan Kebudayaan',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '8',
        'SATUAN IK SASARAN RPJMD' => 'Lembaga',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Kebudayaan',
        'OUTCOME PROGRAM PRIORITAS' => 'Menngkatnya Peran Serta Masyarakat dalam Pengembangan Kebudayaan',
        'IK PROGRAM' => 'Tingkat Partisipasi Masyarakat Terhadap Pengembangan kebudayaan',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '75',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    172 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 6 : Mengembangkan dan Melestarikan Budaya Aceh',
        'TUJUAN RPJMD' => 'Terlestarikannya Budaya Aceh',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Kebudayaan (IPK)',
        'BASELINE IK TUJUAN RPJMD' => '52,91',
        'TARGET IK TUJUAN RPJMD' => '75,30',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'SASARAN RPJMD' => 'Lestarinya Adat Istiadat dan Cagar Budaya',
        'IK SASARAN RPJMD' => 'Jumlah Cagar Budaya yang Terdaftar
Jumlah Tamu Wisatawan',
        'BASELINE IK SASARAN RPJMD' => '5
N/A',
        'TARGET IK SASARAN RPJMD' => '15
183',
        'SATUAN IK SASARAN RPJMD' => 'Cagar Budaya
Ribu Orang',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
        'PROGRAM PRIORITAS' => 'Program Pelestarian dan Pengelolaan Cagar Budaya',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Warisan Budaya yang dilestarikan',
        'IK PROGRAM' => 'Persentase Warisan Budaya yang dilestarikan',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '75',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    173 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 6 : Mengembangkan dan Melestarikan Budaya Aceh',
        'TUJUAN RPJMD' => 'Terlestarikannya Budaya Aceh',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Kebudayaan (IPK)',
        'BASELINE IK TUJUAN RPJMD' => '52,91',
        'TARGET IK TUJUAN RPJMD' => '75,30',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
        'SASARAN RPJMD' => 'Lestarinya Adat Istiadat dan Cagar Budaya',
        'IK SASARAN RPJMD' => 'Jumlah Cagar Budaya yang Terdaftar
Jumlah Tamu Wisatawan',
        'BASELINE IK SASARAN RPJMD' => '5
N/A',
        'TARGET IK SASARAN RPJMD' => '15
183',
        'SATUAN IK SASARAN RPJMD' => 'Cagar Budaya
Ribu Orang',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN
DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Daya Tarik Destinasi Pariwisata',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Daya Tarik Destinasi Pariwisata',
        'IK PROGRAM' => 'Persentase Pertumbuhan Tamu Wisatawan',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '9,8',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
    ],
    174 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 7 : Meningkatkan Peran Pemuda dalam Upaya Mewujudkan Percepatan Pembangunan',
        'TUJUAN RPJMD' => 'Terwujudnya Peningkatan Pembangunan di Bidang Kepemudaan',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Pemuda (IPP)',
        'BASELINE IK TUJUAN RPJMD' => '56,33',
        'TARGET IK TUJUAN RPJMD' => '56,43',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
        'SASARAN RPJMD' => 'Meningkatnya Kapasitas dan Kualitas Pemuda',
        'IK SASARAN RPJMD' => 'Jumlah Pemuda yang Dibina',
        'BASELINE IK SASARAN RPJMD' => 'N/A',
        'TARGET IK SASARAN RPJMD' => '29',
        'SATUAN IK SASARAN RPJMD' => 'Orang',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Kapasitas Daya Saing Kepemudaan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Daya Saing Kepemudaan',
        'IK PROGRAM' => 'Jumlah Penyelenggaraan Pelatihan Kewirausahaan Pemuda',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '3',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
    ],
    175 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 7 : Meningkatkan Peran Pemuda dalam Upaya Mewujudkan Percepatan Pembangunan',
        'TUJUAN RPJMD' => 'Terwujudnya Peningkatan Pembangunan di Bidang Kepemudaan',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Pemuda (IPP)',
        'BASELINE IK TUJUAN RPJMD' => '56,33',
        'TARGET IK TUJUAN RPJMD' => '56,43',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
        'SASARAN RPJMD' => 'Memperkuat Partisipasi Pemuda dalam Pembangunan Sosial Ekonomi',
        'IK SASARAN RPJMD' => 'Persentase Wirausaha Muda
Rasio Kewirausahaan Daerah',
        'BASELINE IK SASARAN RPJMD' => 'N/A
N/A',
        'TARGET IK SASARAN RPJMD' => '70,00
3,80',
        'SATUAN IK SASARAN RPJMD' => 'Persen
Rasio',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA
DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Kapasitas Daya Saing Kepemudaan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Daya Saing Kepemudaan',
        'IK PROGRAM' => 'Jumlah Penyelenggaraan Pelatihan Kewirausahaan Pemuda',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '3',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
    ],
    176 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 7 : Meningkatkan Peran Pemuda dalam Upaya Mewujudkan Percepatan Pembangunan',
        'TUJUAN RPJMD' => 'Terwujudnya Peningkatan Pembangunan di Bidang Olahraga',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Olahraga (IPO)',
        'BASELINE IK TUJUAN RPJMD' => '0,327',
        'TARGET IK TUJUAN RPJMD' => '0,350',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
        'SASARAN RPJMD' => 'Meningkatnya Prestasi Pemuda',
        'IK SASARAN RPJMD' => 'Jumlah Pemuda yang Berprestasi di Bidang Olahraga di tingkat Nasional
Jumlah Pemuda yang Berprestasi di Bidang Non Olahraga di tingkat Nasional',
        'BASELINE IK SASARAN RPJMD' => '9
15',
        'TARGET IK SASARAN RPJMD' => '28
35',
        'SATUAN IK SASARAN RPJMD' => 'Orang
Orang',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA
DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Kapasitas Daya Saing Kepemudaan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Daya Saing Kepemudaan',
        'IK PROGRAM' => 'Jumlah Penyelenggaraan Pelatihan Kewirausahaan Pemuda',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '3',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
    ],
    177 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 7 : Meningkatkan Peran Pemuda dalam Upaya Mewujudkan Percepatan Pembangunan',
        'TUJUAN RPJMD' => 'Terwujudnya Peningkatan Pembangunan di Bidang Olahraga',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Olahraga (IPO)',
        'BASELINE IK TUJUAN RPJMD' => '0,327',
        'TARGET IK TUJUAN RPJMD' => '0,350',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
        'SASARAN RPJMD' => 'Meningkatnya Prestasi Pemuda',
        'IK SASARAN RPJMD' => 'Jumlah Pemuda yang Berprestasi di Bidang Olahraga di tingkat Nasional
Jumlah Pemuda yang Berprestasi di Bidang Non Olahraga di tingkat Nasional',
        'BASELINE IK SASARAN RPJMD' => '9
15',
        'TARGET IK SASARAN RPJMD' => '28
35',
        'SATUAN IK SASARAN RPJMD' => 'Orang
Orang',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA
DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Kapasitas Daya Saing Keolahragaan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pembudayaan dan Prestasi Olahraga',
        'IK PROGRAM' => 'Jumlah Cabang Olahraga yang diikuti',
        'BASELINE IK PROGRAM' => '22',
        'TARGET IK PROGRAM' => '30',
        'SATUAN IK PROGRAM' => 'Cabor',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
    ],
    178 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 7 : Meningkatkan Peran Pemuda dalam Upaya Mewujudkan Percepatan Pembangunan',
        'TUJUAN RPJMD' => 'Terwujudnya Peningkatan Pembangunan di Bidang Olahraga',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Olahraga (IPO)',
        'BASELINE IK TUJUAN RPJMD' => '0,327',
        'TARGET IK TUJUAN RPJMD' => '0,350',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
        'SASARAN RPJMD' => 'Meningkatnya Prestasi Pemuda',
        'IK SASARAN RPJMD' => 'Jumlah Pemuda yang Berprestasi di Bidang Olahraga di tingkat Nasional
Jumlah Pemuda yang Berprestasi di Bidang Non Olahraga di tingkat Nasional',
        'BASELINE IK SASARAN RPJMD' => '9
15',
        'TARGET IK SASARAN RPJMD' => '28
35',
        'SATUAN IK SASARAN RPJMD' => 'Orang
Orang',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA
DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Kapasitas Daya Saing Keolahragaan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pembudayaan dan Prestasi Olahraga',
        'IK PROGRAM' => 'Jumlah Perolehan Medali',
        'BASELINE IK PROGRAM' => '11',
        'TARGET IK PROGRAM' => '18',
        'SATUAN IK PROGRAM' => 'Medali',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
    ],
    179 => [
        'VISI' => 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM',
        'MISI' => 'Misi 7 : Meningkatkan Peran Pemuda dalam Upaya Mewujudkan Percepatan Pembangunan',
        'TUJUAN RPJMD' => 'Terwujudnya Peningkatan Pembangunan di Bidang Olahraga',
        'IK TUJUAN RPJMD' => 'Indeks Pembangunan Olahraga (IPO)',
        'BASELINE IK TUJUAN RPJMD' => '0,327',
        'TARGET IK TUJUAN RPJMD' => '0,350',
        'SATUAN IK TUJUAN RPJMD' => 'Indeks',
        'OPD IK TUJUAN RPJMD' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
        'SASARAN RPJMD' => 'Meningkatnya Prestasi Pemuda',
        'IK SASARAN RPJMD' => 'Jumlah Pemuda yang Berprestasi di Bidang Olahraga di tingkat Nasional
Jumlah Pemuda yang Berprestasi di Bidang Non Olahraga di tingkat Nasional',
        'BASELINE IK SASARAN RPJMD' => '9
15',
        'TARGET IK SASARAN RPJMD' => '28
35',
        'SATUAN IK SASARAN RPJMD' => 'Orang
Orang',
        'PERIODE PENILAIAN' => '2025-2029',
        'OPD IK SASARAN RPJMD' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA
DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Kapasitas Kepramukaan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kepramukaan',
        'IK PROGRAM' => 'Persentase Penggalang Kategori Rakit',
        'BASELINE IK PROGRAM' => '33,33',
        'TARGET IK PROGRAM' => '38',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
    ],
    180 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT MAJELIS PENDIDIKAN DAERAH',
    ],
    181 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT MAJELIS PENDIDIKAN DAERAH',
    ],
    182 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Majelis Pendidikan Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Mutu Layanan Pendidikan Daerah',
        'IK PROGRAM' => 'Jumlah Satuan Pendidikan Dasar yang Menerapkan Muatan Lokal',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '36',
        'SATUAN IK PROGRAM' => 'Sekolah',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT MAJELIS PENDIDIKAN DAERAH',
    ],
    183 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Majelis Pendidikan Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Mutu Layanan Pendidikan Daerah',
        'IK PROGRAM' => 'Jumlah Dayah yang Menerapkan Muatan Lokal',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '22',
        'SATUAN IK PROGRAM' => 'Dayah',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT MAJELIS PENDIDIKAN DAERAH',
    ],
    184 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAYAH',
    ],
    185 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAYAH',
    ],
    186 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pendidikan Dayah',
        'OUTCOME PROGRAM PRIORITAS' => 'Peningkatan Manajemen dan Tata Kelola Dayah',
        'IK PROGRAM' => 'Cakupan Dayah Terakreditasi',
        'BASELINE IK PROGRAM' => '56,00',
        'TARGET IK PROGRAM' => '87,234',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAYAH',
    ],
    187 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    188 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    189 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    190 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KESEHATAN',
    ],
    191 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
    ],
    192 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
    ],
    193 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Sistem dan Pengelolaan Persampahan Regional',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Layanan Persampahan Regional',
        'IK PROGRAM' => 'Rasio Ketersediaan Fasilitas Pengumpulan Sampah Diperkotaan',
        'BASELINE IK PROGRAM' => '0,40',
        'TARGET IK PROGRAM' => '0,75',
        'SATUAN IK PROGRAM' => 'Rasio',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
    ],
    194 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan dan Pengembangan Sistem Air Limbah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Akses Masyarakat Terhadap Sistem Pengelolaan Air Limbah',
        'IK PROGRAM' => 'Persentase Rumah Tinggal Bersanitasi',
        'BASELINE IK PROGRAM' => '90,75',
        'TARGET IK PROGRAM' => '95,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
    ],
    195 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan dan Pengembangan Sistem Drainase',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Sistem Drainase Perkotaan',
        'IK PROGRAM' => 'Persentase Drainase Perkotaan dalam Kondisi Baik/ Pembuangan Aliran Air Tidak Tersumbat',
        'BASELINE IK PROGRAM' => '49,70',
        'TARGET IK PROGRAM' => '56,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
    ],
    196 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penataan Bangunan Gedung',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Bangunan Gedung',
        'IK PROGRAM' => 'Persentase Gedung Pemerintah yang Dapat Berfungsi',
        'BASELINE IK PROGRAM' => '95,00',
        'TARGET IK PROGRAM' => '97,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
    ],
    197 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penataan Bangunan Gedung',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Bangunan Gedung',
        'IK PROGRAM' => 'Persentase Bangunan yang Memiliki PBG Per Satuan Bangunan',
        'BASELINE IK PROGRAM' => '0,0219',
        'TARGET IK PROGRAM' => '0,035',
        'SATUAN IK PROGRAM' => 'Rasio',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
    ],
    198 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Jalan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Aksesibilitas Masyarakat',
        'IK PROGRAM' => 'Persentase Jalan Kabupaten dalam Kondisi Mantap ( > 40 Km/Jam)',
        'BASELINE IK PROGRAM' => '57,83',
        'TARGET IK PROGRAM' => '57,50',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
    ],
    199 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Jalan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Aksesibilitas Masyarakat',
        'IK PROGRAM' => 'Persentase Kawasan Permukiman yang Belum Dapat Dilalui Kendaraan Roda 4',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1,00',
        'SATUAN IK PROGRAM' => 'Kawasan',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
    ],
    200 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Jasa Konstruksi',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kompetensi Tenaga Konstruksi',
        'IK PROGRAM' => 'Persentase Penyedia Jasa yang Mendapatkan Pembinaan Teknis',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '3,50',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
    ],
    201 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN',
    ],
    202 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN',
    ],
    203 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Perumahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Terpenuhinya Rumah Layak Huni bagi Warga Negara Korban Bencana dan yang Terkena Relokasi Akibat Program Pemerintah',
        'IK PROGRAM' => 'Persentase Rumah Layak Huni',
        'BASELINE IK PROGRAM' => '32,00',
        'TARGET IK PROGRAM' => '32,40',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN',
    ],
    204 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Kawasan Permukiman',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kawasan Permukiman',
        'IK PROGRAM' => 'Persentase Rumah Tangga yang Memiliki Akses Terhadap Hunian yang Layak',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '84,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN',
    ],
    205 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH',
    ],
    206 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH',
    ],
    207 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PENANGGULANGAN BENCANA DAERAH',
    ],
    208 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PENANGGULANGAN BENCANA DAERAH',
    ],
    209 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SOSIAL',
    ],
    210 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SOSIAL',
    ],
    211 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan Sosial',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pemberdayaan Sosial',
        'IK PROGRAM' => 'Persentase Keluarga Miskin yang Memperoleh Pemberdayaan Sosial Melalui Pemberdayaan Ekonomi',
        'BASELINE IK PROGRAM' => '250',
        'TARGET IK PROGRAM' => '220',
        'SATUAN IK PROGRAM' => 'Keluarga',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SOSIAL',
    ],
    212 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Perlindungan dan Jaminan Sosial',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Perlindungan dan Jaminan Sosial',
        'IK PROGRAM' => 'Persentase Penerima Manfaat yang Terpenuhi kebutuhan Dasarnya',
        'BASELINE IK PROGRAM' => '10,79',
        'TARGET IK PROGRAM' => '92',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SOSIAL',
    ],
    213 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penanganan Bencana',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Perlindungan Sosial Korban Bencana',
        'IK PROGRAM' => 'Persentase Korban Bencana Alam, Sosial dan/atau Non Alam yang Terpenuhi Kebutuhan Dasar pada Saat dan Setelah Tanggap Darurat Bencana',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SOSIAL',
    ],
    214 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penanganan Bencana',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Perlindungan Sosial Korban Bencana',
        'IK PROGRAM' => 'Persentase Korban Bencana yang Mendapatkan Layanan Pemulihan Sosial',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SOSIAL',
    ],
    215 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Taman Makam Pahlawan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Tata Kelola Taman Makam Pahlawan',
        'IK PROGRAM' => 'Persentase Taman Makam Pahlawan Nasional yang Terkelola dengan Baik',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '0',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SOSIAL',
    ],
    216 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS TRANSMIGRASI DAN TENAGA KERJA',
    ],
    217 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS TRANSMIGRASI DAN TENAGA KERJA',
    ],
    218 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Perencanaan Tenaga Kerja',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kebijakan Ketenagakerjaan yang Terlaksana',
        'IK PROGRAM' => 'Implementasi Kebijakan Perencanaan Tenaga Kerja',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '70',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS TRANSMIGRASI DAN TENAGA KERJA',
    ],
    219 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pelatihan Kerja dan Produktivitas Tenaga Kerja',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Produktivitas Tenaga Kerja',
        'IK PROGRAM' => 'Persentase Tenaga Kerja Terlatih yang Memperoleh Pekerjaan',
        'BASELINE IK PROGRAM' => '37,04',
        'TARGET IK PROGRAM' => '60',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS TRANSMIGRASI DAN TENAGA KERJA',
    ],
    220 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
    ],
    221 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
    ],
    222 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Perlindungan Perempuan',
        'OUTCOME PROGRAM PRIORITAS' => 'Menurunnya Kekerasan terhadap Perempuan',
        'IK PROGRAM' => 'Rasio Kekerasan dalam Rumah Tangga (KDRT)',
        'BASELINE IK PROGRAM' => '0,333',
        'TARGET IK PROGRAM' => '0,095',
        'SATUAN IK PROGRAM' => 'Rasio',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
    ],
    223 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Perlindungan Khusus Anak',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pencegahan dan Penanganan Tindak Kekerasan, EKSPloitasi, Penelantaraan Perkawinan dan Perlakuan Salah Lainnya terhadap Anak',
        'IK PROGRAM' => 'Persentase Anak Korban Kekerasan',
        'BASELINE IK PROGRAM' => '0,047',
        'TARGET IK PROGRAM' => '0,043',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA',
    ],
    224 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PANGAN',
    ],
    225 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PANGAN',
    ],
    226 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANAHAN',
    ],
    227 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANAHAN',
    ],
    228 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penatagunaan Tanah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Tertib Pertanahan dan Kepastian Hukum bagi Pemegang Hak Atas Tanah',
        'IK PROGRAM' => 'Persentase Tanah yang Tersedia untuk Kepentingan Umum',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '80',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANAHAN',
    ],
    229 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengurusan Hak-Hak Atas Tanah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kejelasan Hak- hak Atas Tanah bagi Pemerintah dan Masyarakat Miskin',
        'IK PROGRAM' => 'Jumlah Usulan Sertifikat Tanah Pemerintah',
        'BASELINE IK PROGRAM' => '543,00',
        'TARGET IK PROGRAM' => '50',
        'SATUAN IK PROGRAM' => 'Sertifikat',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANAHAN',
    ],
    230 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Survei, Pengukuran dan Pemetaan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kejelasan Hak Milik atas Tanah',
        'IK PROGRAM' => 'Jumlah Tanah Pemerintah yang Sudah Terinventarisasi',
        'BASELINE IK PROGRAM' => '543,00',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persil',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANAHAN',
    ],
    231 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Sistem Informasi Pertanahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya tata Kelola Sistem Informasi Manajemen Pertanahan',
        'IK PROGRAM' => 'Persentase Tanah Pemerintah yang dicatat dalam Sim Tanah',
        'BASELINE IK PROGRAM' => '41,67',
        'TARGET IK PROGRAM' => '81',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANAHAN',
    ],
    232 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penanganan Konflik, Sengketa dan Perkara Pertanahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Penyelesaian Konflik Sengketa dan Perkara Pertanahan',
        'IK PROGRAM' => 'Persentase Kasus Tanah yang diselesaikan',
        'BASELINE IK PROGRAM' => '80,36',
        'TARGET IK PROGRAM' => '85',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANAHAN',
    ],
    233 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS LINGKUNGAN HIDUP',
    ],
    234 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS LINGKUNGAN HIDUP',
    ],
    235 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Perencanaan Lingkungan Hidup',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Evektifitas Kajian Lingkungan Hdiup Memitigasi Dampak KRP',
        'IK PROGRAM' => 'Persentase Implementasi kebijakan Lingkungan Hidup',
        'BASELINE IK PROGRAM' => '63',
        'TARGET IK PROGRAM' => '73',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS LINGKUNGAN HIDUP',
    ],
    236 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Keanekaragaman Hayati (Kehati)',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Pengelolaan Keanekaragaman Hayati',
        'IK PROGRAM' => 'Jumlah Kawasan kehati yang Terkelola',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kawasan',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS LINGKUNGAN HIDUP',
    ],
    237 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pembinaan dan Pengawasan Terhadap Izin Lingkungan dan Izin Perlindungan dan Pengelolaan Lingkungan Hidup (PPLH)',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kepatuhan Usaha dan/atau Kegiatan Terhadap Persetujuan Lingkungan yang ditertibkan',
        'IK PROGRAM' => 'Persentase Pemegang Izin Usaha yang Taat Terhadap Peraturan Terkait Pengelolaan Lingkungan Hidup',
        'BASELINE IK PROGRAM' => '28',
        'TARGET IK PROGRAM' => '50',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS LINGKUNGAN HIDUP',
    ],
    238 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengendalian Bahan Berbahaya dan Beracun (B3) dan Limbah Bahan Berbahaya dan Beracun (Limbah B3)',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pengelolaan Limbah B3 dan Limbah Non B3',
        'IK PROGRAM' => 'Persentase Pemegang Izin Usaha yang Taat Terhadap Peraturan Terkait Pengelolaan Bahan Berbahaya Beracun (B3) dan Limbah Bahan Berbahaya Beracun',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '50',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS LINGKUNGAN HIDUP',
    ],
    239 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Pendidikan, Pelatihan dan Penyuluhan Lingkungan Hidup untuk Masyarakat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas SDM bidang Lingkungan Hidup',
        'IK PROGRAM' => 'Jumlah Keterlibatan Kelompok Masyarakat dalam Pengelolaan Lingkungan Hidup',
        'BASELINE IK PROGRAM' => '2',
        'TARGET IK PROGRAM' => '5',
        'SATUAN IK PROGRAM' => 'Kelompok',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS LINGKUNGAN HIDUP',
    ],
    240 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penghargaan Lingkungan Hidup Untuk Masyarakat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kinerja Pemangku Kepentingan dalam Perlindungan dan Pengelolaan Lingkungan Hidup',
        'IK PROGRAM' => 'Partisipasi Masyarakat dalam Peningkatan kepedulian Lingkungan Hidup',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '5',
        'SATUAN IK PROGRAM' => 'Desa',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS LINGKUNGAN HIDUP',
    ],
    241 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penanganan Pengaduan Lingkungan Hidup',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Penyelesaian Sengketa dan/ Kasus Tindak Pidana Lingkungan Hidup',
        'IK PROGRAM' => 'Persentase Kasus yang diselesaikan',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS LINGKUNGAN HIDUP',
    ],
    242 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL',
    ],
    243 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL',
    ],
    244 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pendaftaran Penduduk',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendaftaran Penduduk',
        'IK PROGRAM' => 'Persentase Kepemilikan Identitas Kependudukan Digital',
        'BASELINE IK PROGRAM' => '2,74',
        'TARGET IK PROGRAM' => '60',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL',
    ],
    245 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pendaftaran Penduduk',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendaftaran Penduduk',
        'IK PROGRAM' => 'Persentase Kepemilikan Kartu Identitas Anak',
        'BASELINE IK PROGRAM' => '55,46',
        'TARGET IK PROGRAM' => '85',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL',
    ],
    246 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pencatatan Sipil',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pencatatan SIPil',
        'IK PROGRAM' => 'Persentase Akta Kelahiran yang diterbitkan Bagi yang Melaporkan',
        'BASELINE IK PROGRAM' => '97,68',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL',
    ],
    247 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pencatatan Sipil',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pencatatan SIPil',
        'IK PROGRAM' => 'Persentase Akta Kematian yang diterbitkan Bagi yang Melaporkan',
        'BASELINE IK PROGRAM' => '100,00',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL',
    ],
    248 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pencatatan Sipil',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pencatatan SIPil',
        'IK PROGRAM' => 'Persentase Akta Perkawinan yang diterbitkan Bagi yang Melaporkan',
        'BASELINE IK PROGRAM' => '56,75',
        'TARGET IK PROGRAM' => '85',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL',
    ],
    249 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pencatatan Sipil',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pencatatan SIPil',
        'IK PROGRAM' => 'Persentase Akta Perceraian yang diterbitkan Bagi yang Melaporkan',
        'BASELINE IK PROGRAM' => '44,56',
        'TARGET IK PROGRAM' => '75',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL',
    ],
    250 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Informasi Administrasi Kependudukan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pemanfaatan Informasi Kependudukan',
        'IK PROGRAM' => 'Persentase Informasi Kependudukan yang dimanfaatkan',
        'BASELINE IK PROGRAM' => '11,53',
        'TARGET IK PROGRAM' => '30,7692',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL',
    ],
    251 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Profil Kependudukan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Profil Kependudukan',
        'IK PROGRAM' => 'Pemanfaatan Profil Data Kependudukan untuk Pembangunan',
        'BASELINE IK PROGRAM' => 'Ada',
        'TARGET IK PROGRAM' => 'Ada',
        'SATUAN IK PROGRAM' => 'Nilai',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL',
    ],
    252 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN MASYARAKAT DAN GAMPONG',
    ],
    253 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN MASYARAKAT DAN GAMPONG',
    ],
    254 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Kerja Sama Desa',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kerjasama Desa',
        'IK PROGRAM' => 'Jumlah Perjanjian Kerjasama Desa',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '5',
        'SATUAN IK PROGRAM' => 'Dokumen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN MASYARAKAT DAN GAMPONG',
    ],
    255 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Administrasi Pemerintahan Desa',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Pembinaan dan Pengawasan Pemerintahan Desa',
        'IK PROGRAM' => 'Persentase Aparatur Desa dan Anggota BPD yang ditingkatkan Kapasitasnya',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '60',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN MASYARAKAT DAN GAMPONG',
    ],
    256 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Administrasi Pemerintahan Desa',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Pembinaan dan Pengawasan Pemerintahan Desa',
        'IK PROGRAM' => 'Persentase Fasilitasi Tata kelola Desa',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '60',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN MASYARAKAT DAN GAMPONG',
    ],
    257 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan Lembaga Kemasyarakatan, Lembaga Adat dan Masyarakat Hukum Adat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas Lembaga Kemasyarakatan, Lembaga Adat dan Masyarakat Hukum Adat Dalam Pembangunan',
        'IK PROGRAM' => 'Persentase Fasilitasi Pemberdayaan Lembaga kemasyarakatan Desa',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '60',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PEMBERDAYAAN MASYARAKAT DAN GAMPONG',
    ],
    258 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERHUBUNGAN',
    ],
    259 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERHUBUNGAN',
    ],
    260 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Pelayaran',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Transportasi Laut',
        'IK PROGRAM' => 'Persentase Capaian PAD',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERHUBUNGAN',
    ],
    261 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN',
    ],
    262 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN',
    ],
    263 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
    ],
    264 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
    ],
    265 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengawasan dan Pemeriksaan Koperasi',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pembinaan dan Pengawasan Koperasi',
        'IK PROGRAM' => 'Cakupan Pengawasan Koperasi',
        'BASELINE IK PROGRAM' => '64,06',
        'TARGET IK PROGRAM' => '79',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
    ],
    266 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penilaian Kesehatan KSP/USP Koperasi',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kinerja Pengelolaan Koperasi',
        'IK PROGRAM' => 'Persentase Koperasi Simpan Pinjam (KSP)/Usaha Simpan Pinjam (USP) Sehat',
        'BASELINE IK PROGRAM' => '57,81',
        'TARGET IK PROGRAM' => '80',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
    ],
    267 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pendidikan dan Latihan Perkoperasian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas SDM Perkoperasian',
        'IK PROGRAM' => 'Persentase Pengurus yang Mendapatkan Pelatihan',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '8',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
    ],
    268 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan dan Perlindungan Koperasi',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Produktivitas Koperasi',
        'IK PROGRAM' => 'Persentase Rumah Tangga Miskin yang Bergabung dalam Koperasi',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
    ],
    269 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU',
    ],
    270 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU',
    ],
    271 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Iklim Penanaman Modal',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kemudahan Berinvestasi',
        'IK PROGRAM' => 'Nilai Rencana Investasi',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '340',
        'SATUAN IK PROGRAM' => 'Rupiah (Milyar)',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU',
    ],
    272 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Promosi Penanaman Modal',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Jangkauan Promosi Penanaman Modal',
        'IK PROGRAM' => 'Jumlah Investor Berskala Nasional (PMDN/PMA)',
        'BASELINE IK PROGRAM' => '4',
        'TARGET IK PROGRAM' => '5',
        'SATUAN IK PROGRAM' => 'Perusahaan',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU',
    ],
    273 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pelayanan Penanaman Modal',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Perizinan Berusaha Berbasis Risiko',
        'IK PROGRAM' => 'Indeks Kepuasan Masyarakat',
        'BASELINE IK PROGRAM' => '94,46',
        'TARGET IK PROGRAM' => 'A (88,00-100,00)',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU',
    ],
    274 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengendalian Pelaksanaan Penanaman Modal',
        'OUTCOME PROGRAM PRIORITAS' => 'Terkendalinya Pelaksanaan Penanaman Modal',
        'IK PROGRAM' => 'Jumlah Realisasi Investasi',
        'BASELINE IK PROGRAM' => '1613,76',
        'TARGET IK PROGRAM' => '2900',
        'SATUAN IK PROGRAM' => 'Milyar',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU',
    ],
    275 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Data dan Sistem Informasi Penanaman Modal',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pemnafaatan dan Informasi Penanaman Modal',
        'IK PROGRAM' => 'Persentase Update Data dan Informasi Perizinan dan Nonperizinan',
        'BASELINE IK PROGRAM' => '95,00',
        'TARGET IK PROGRAM' => '95',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU',
    ],
    276 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
    ],
    277 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA',
    ],
    278 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Statistik Sektoral',
        'OUTCOME PROGRAM PRIORITAS' => 'Tercapainya Kolaborasi, Integrasi, dan Standardisasi Dalam Penyelenggaraan Sistem Statistik Nasional (SSN)',
        'IK PROGRAM' => 'Indeks Pembangunan Statistik',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '3,2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN',
    ],
    279 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT MAJELIS ADAT ACEH',
    ],
    280 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT MAJELIS ADAT ACEH',
    ],
    281 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Majelis Adat Aceh (MAA)',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Penerapan Nilai-nilai Adat Istiadat dan Hukum Adat dalam Kehidupan Masyarakat Gampong',
        'IK PROGRAM' => 'Persentase Nilai-Nilai Adat Istiadat',
        'BASELINE IK PROGRAM' => '90',
        'TARGET IK PROGRAM' => '95',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT MAJELIS ADAT ACEH',
    ],
    282 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Majelis Adat Aceh (MAA)',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Penerapan Nilai-nilai Adat Istiadat dan Hukum Adat dalam Kehidupan Masyarakat Gampong',
        'IK PROGRAM' => 'Persentase Gampong yang Telah Menerapkan Hukum Adat',
        'BASELINE IK PROGRAM' => '88,16',
        'TARGET IK PROGRAM' => '99',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT MAJELIS ADAT ACEH',
    ],
    283 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Kesenian Tradisional',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Peran Serta Masyarakat dalam Pengembangan Kesenian Tradisional',
        'IK PROGRAM' => 'Persentase kesenian Tradisional yang dilestarikan dan dikembangkan',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '75',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    284 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pembinaan Sejarah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Askes Masyarakat Terhadap Informasi Sejarah',
        'IK PROGRAM' => 'Tingkat Partisipasi Masyarakat Terhadap Tinjauan Sejarah Lokal',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '75',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    ],
    285 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERPUSTAKAAN DAN KEARSIPAN',
    ],
    286 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERPUSTAKAAN DAN KEARSIPAN',
    ],
    287 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pelestarian Koleksi Nasional dan Naskah Kuno',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pelestarian Koleksi Nasional dan Naskah Kuno',
        'IK PROGRAM' => 'Jumlah Naskah Kuno yang Terdata/Teridentifikasi',
        'BASELINE IK PROGRAM' => '5',
        'TARGET IK PROGRAM' => '10',
        'SATUAN IK PROGRAM' => 'Naskah',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERPUSTAKAAN DAN KEARSIPAN',
    ],
    288 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Arsip',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Tata Kelola Arsip Dinamis dan Statis',
        'IK PROGRAM' => 'Cakupan Implementasi Srikandi pada OPD dan BLUD Lingkup Pemkab Aceh Barat',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '95',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERPUSTAKAAN DAN KEARSIPAN',
    ],
    289 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Arsip',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Tata Kelola Arsip Dinamis dan Statis',
        'IK PROGRAM' => 'Persentase Arsip Statis yang dimasukkan dalam SIKN Melalui JIKN',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERPUSTAKAAN DAN KEARSIPAN',
    ],
    290 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Arsip',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Tata Kelola Arsip Dinamis dan Statis',
        'IK PROGRAM' => 'Persentase Arsip Covid-19 yang diakuisisi',
        'BASELINE IK PROGRAM' => '35',
        'TARGET IK PROGRAM' => '80',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERPUSTAKAAN DAN KEARSIPAN',
    ],
    291 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KELAUTAN DAN PERIKANAN',
    ],
    292 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KELAUTAN DAN PERIKANAN',
    ],
    293 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengawasan Sumber Daya Kelautan dan Perikanan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kelestarian Laut dan Keanekaragaman Hayati',
        'IK PROGRAM' => 'Wilayah Perikanan Tangkap Terawasi',
        'BASELINE IK PROGRAM' => '4',
        'TARGET IK PROGRAM' => '4',
        'SATUAN IK PROGRAM' => 'Kecamatan',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KELAUTAN DAN PERIKANAN',
    ],
    294 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengolahan dan Pemasaran Hasil Perikanan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Konsumsi Ikan Oleh Masyarakat',
        'IK PROGRAM' => 'Jumlah Industri Perikanan yang Mendapatkan Kerjasama Pemasaran',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '7',
        'SATUAN IK PROGRAM' => 'Unit Usaha',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KELAUTAN DAN PERIKANAN',
    ],
    295 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengolahan dan Pemasaran Hasil Perikanan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Konsumsi Ikan Oleh Masyarakat',
        'IK PROGRAM' => 'Persentase Peningkatan Pendapatan Pelaku Usaha Industri Perikanan',
        'BASELINE IK PROGRAM' => '6-6,5',
        'TARGET IK PROGRAM' => '5-6',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS KELAUTAN DAN PERIKANAN',
    ],
    296 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
    ],
    297 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
    ],
    298 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengendalian dan Penanggulangan Bencana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pengendalian dan Penanggulangan Bencana Pertanian',
        'IK PROGRAM' => 'Luas Panen Pertanian',
        'BASELINE IK PROGRAM' => '14.026',
        'TARGET IK PROGRAM' => '20000',
        'SATUAN IK PROGRAM' => 'Ha',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
    ],
    299 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    300 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    301 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Sarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya distribusi dan Kualitas Sarana Pertanian',
        'IK PROGRAM' => 'Jumlah Populasi Ternak Sapi',
        'BASELINE IK PROGRAM' => '9611',
        'TARGET IK PROGRAM' => '11142',
        'SATUAN IK PROGRAM' => 'Ekor',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    302 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Sarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya distribusi dan Kualitas Sarana Pertanian',
        'IK PROGRAM' => 'Jumlah Populasi Ternak Kerbau',
        'BASELINE IK PROGRAM' => '27463',
        'TARGET IK PROGRAM' => '31837',
        'SATUAN IK PROGRAM' => 'Ekor',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    303 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Sarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya distribusi dan Kualitas Sarana Pertanian',
        'IK PROGRAM' => 'Jumlah Populasi Ternak Kambing',
        'BASELINE IK PROGRAM' => '10225',
        'TARGET IK PROGRAM' => '11854',
        'SATUAN IK PROGRAM' => 'Ekor',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    304 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Sarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya distribusi dan Kualitas Sarana Pertanian',
        'IK PROGRAM' => 'Jumlah Populasi Ternak Domba',
        'BASELINE IK PROGRAM' => '855',
        'TARGET IK PROGRAM' => '991',
        'SATUAN IK PROGRAM' => 'Ekor',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    305 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Sarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya distribusi dan Kualitas Sarana Pertanian',
        'IK PROGRAM' => 'Jumlah Populasi Ternak Unggas',
        'BASELINE IK PROGRAM' => '299445',
        'TARGET IK PROGRAM' => '347139',
        'SATUAN IK PROGRAM' => 'Ekor',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    306 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Sarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya distribusi dan Kualitas Sarana Pertanian',
        'IK PROGRAM' => 'Produksi Daging',
        'BASELINE IK PROGRAM' => '1106857',
        'TARGET IK PROGRAM' => '1283151',
        'SATUAN IK PROGRAM' => 'Kg',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    307 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Prasarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya distribusi dan Kualitas Prasarana Pertanian',
        'IK PROGRAM' => 'Produksi Sektor Perkebunan (Sawit)',
        'BASELINE IK PROGRAM' => '16.518,16',
        'TARGET IK PROGRAM' => '22748,4',
        'SATUAN IK PROGRAM' => 'Ton',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    308 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Prasarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya distribusi dan Kualitas Prasarana Pertanian',
        'IK PROGRAM' => 'Produksi Sektor Perkebunan (Kelapa)',
        'BASELINE IK PROGRAM' => '3.158',
        'TARGET IK PROGRAM' => '1456,63',
        'SATUAN IK PROGRAM' => 'Ton',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    309 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Prasarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya distribusi dan Kualitas Prasarana Pertanian',
        'IK PROGRAM' => 'Produksi Sektor Perkebunan (Karet)',
        'BASELINE IK PROGRAM' => '14.754,00',
        'TARGET IK PROGRAM' => '17103,4',
        'SATUAN IK PROGRAM' => 'Ton',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    310 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Prasarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya distribusi dan Kualitas Prasarana Pertanian',
        'IK PROGRAM' => 'Produksi Sektor Perkebunan (Nilam)',
        'BASELINE IK PROGRAM' => '9,75',
        'TARGET IK PROGRAM' => '10,25',
        'SATUAN IK PROGRAM' => 'Ton',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    311 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyediaan dan Pengembangan Prasarana Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya distribusi dan Kualitas Prasarana Pertanian',
        'IK PROGRAM' => 'Produksi Sektor Perkebunan (Kopi)',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '145',
        'SATUAN IK PROGRAM' => 'Ton',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    312 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengendalian Kesehatan Hewan dan Kesehatan Masyarakat Veteriner',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pengendalian Kesehatan Hewan dan Kesehatan Masyarakat Veteriner',
        'IK PROGRAM' => 'Angka Kematian Ternak Ruminansia',
        'BASELINE IK PROGRAM' => '86',
        'TARGET IK PROGRAM' => '79',
        'SATUAN IK PROGRAM' => 'Ekor',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    313 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengendalian Kesehatan Hewan dan Kesehatan Masyarakat Veteriner',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pengendalian Kesehatan Hewan dan Kesehatan Masyarakat Veteriner',
        'IK PROGRAM' => 'Angka Kematian Ternak Unggas',
        'BASELINE IK PROGRAM' => '23.741',
        'TARGET IK PROGRAM' => '21031',
        'SATUAN IK PROGRAM' => 'Ekor',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    314 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengendalian Kesehatan Hewan dan Kesehatan Masyarakat Veteriner',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pengendalian Kesehatan Hewan dan Kesehatan Masyarakat Veteriner',
        'IK PROGRAM' => 'Persentase Kasus Penyakit Ternak yang Ditangani',
        'BASELINE IK PROGRAM' => '100,00',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    315 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengendalian Kesehatan Hewan dan Kesehatan Masyarakat Veteriner',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pengendalian Kesehatan Hewan dan Kesehatan Masyarakat Veteriner',
        'IK PROGRAM' => 'Jumlah Populasi Ternak yang di Vaksinasi',
        'BASELINE IK PROGRAM' => '32.025',
        'TARGET IK PROGRAM' => '37126',
        'SATUAN IK PROGRAM' => 'Ekor',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    316 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Perizinan Usaha Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas dan Kemudahan Perizinan Usaha Pertanian',
        'IK PROGRAM' => 'Persentase Plasma Perkebunan yang Terimplementasi',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '4,68',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    317 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyuluhan Pertanian',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas SDM Bidang Penyuluhan Pertanian',
        'IK PROGRAM' => 'Persentase Kelompok Tani Perkebunan dan Peternakan yang Aktif Dibina',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '85',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERKEBUNAN DAN PETERNAKAN',
    ],
    318 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Standardisasi dan Perlindungan Konsumen',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Tertib Niaga dan Mutu Produk',
        'IK PROGRAM' => 'Persentase Akurasi Kemetrologian',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
    ],
    319 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penggunaan dan Pemasaran Produk Dalam Negeri',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Penggunaan dan Pemassaran Produk Dalam Negeri',
        'IK PROGRAM' => 'Jumlah UMKM Komoditi Pertanian yang Memiliki Akses E-Commerce',
        'BASELINE IK PROGRAM' => '0',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Jumlah UMKM',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
    ],
    320 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Perencanaan dan Pembangunan Industri',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Realisasi Pembangunan Industri',
        'IK PROGRAM' => 'Rata-rata Peningkatan Pendapatan IKM Hilir',
        'BASELINE IK PROGRAM' => '5',
        'TARGET IK PROGRAM' => '7,5-8',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
    ],
    321 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Sistem Informasi Industri Nasional',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pemanfaatan Informasi Industri',
        'IK PROGRAM' => 'Persentase IKM yang Dibantu Tepat Sasaran',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
    ],
    322 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Perencanaan Kawasan Transmigrasi',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pembangunan dan Pengembangan Kawasan Transmigrasi',
        'IK PROGRAM' => 'Persentase Jumlah Perencanaan Kawasan Transmigrasi yang Terimplementasi',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '75',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS TRANSMIGRASI DAN TENAGA KERJA',
    ],
    323 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pembangunan Kawasan Transmigrasi',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Pembangunan Kawasan Transmigrasi',
        'IK PROGRAM' => 'Persentase Jumlah Kawasan Transmigrasi yang Aktif',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '50',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS TRANSMIGRASI DAN TENAGA KERJA',
    ],
    324 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengembangan Kawasan Transmigrasi',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pemberdayaan dan Kapasitas Transmigran dalam Pengembangan Kawasan Transmigrasi',
        'IK PROGRAM' => 'Jumlah Satuan Permukiman Mandiri pada Kawasan Transmigrasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Satuan Permukiman',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS TRANSMIGRASI DAN TENAGA KERJA',
    ],
    325 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT DAERAH',
    ],
    326 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT DAERAH',
    ],
    327 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Perekonomian dan Pembangunan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kuyalitas Kebijakan Pengelolaan Perkonomian dan Pembangunan',
        'IK PROGRAM' => 'Persentase Pengawasan dan Pengendalian Pelaksanaan Pembangunan Kabupaten Aceh Barat',
        'BASELINE IK PROGRAM' => '60,00',
        'TARGET IK PROGRAM' => '90',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT DAERAH',
    ],
    328 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT DPRK',
    ],
    329 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT DPRK',
    ],
    330 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Dukungan Pelaksanaan Tugas dan Fungsi DPRD',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Penganggaran dan Pengawasan',
        'IK PROGRAM' => 'Ketetapan Penetapan Perda APBD Tahun Berjalan',
        'BASELINE IK PROGRAM' => 'Tepat Waktu',
        'TARGET IK PROGRAM' => 'Tepat Waktu',
        'SATUAN IK PROGRAM' => 'Tepat Waktu',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT DPRK',
    ],
    331 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Dukungan Pelaksanaan Tugas dan Fungsi DPRD',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Penganggaran dan Pengawasan',
        'IK PROGRAM' => 'Persentase Penetapan Rancangan Peraturan Daerah Tahun Berjalan',
        'BASELINE IK PROGRAM' => '80,00',
        'TARGET IK PROGRAM' => '90',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT DPRK',
    ],
    332 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
    ],
    333 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
    ],
    334 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PENGELOLAAN KEUANGAN DAERAH',
    ],
    335 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PENGELOLAAN KEUANGAN DAERAH',
    ],
    336 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pengelolaan Barang Milik Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Tata Kelola Aset Daerah',
        'IK PROGRAM' => 'Persentase Penambahan Nilai Aset Tetap',
        'BASELINE IK PROGRAM' => '3,17',
        'TARGET IK PROGRAM' => '3',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PENGELOLAAN KEUANGAN DAERAH',
    ],
    337 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
    ],
    338 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
    ],
    339 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penelitian dan Pengembangan Daerah',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Pemanfaatan Hasil Kelitbangan dalam Perencanaan Pembangunan',
        'IK PROGRAM' => 'Persentase Rekomendasi Kebijakan Pembangunan Daerah yang Dijadikan Sebagai Landasan dalam Implementasi Pembangunan',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
    ],
    340 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'INSPEKTORAT',
    ],
    341 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'INSPEKTORAT',
    ],
    342 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Perumusan Kebijakan, Pendampingan dan Asistensi',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Pendampingan dan Asistensi',
        'IK PROGRAM' => 'Persentase Penyelesaian Temuan di Perangkat Daerah',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'INSPEKTORAT',
    ],
    343 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Perumusan Kebijakan, Pendampingan dan Asistensi',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Pendampingan dan Asistensi',
        'IK PROGRAM' => 'Indeks Persepsi Korupsi',
        'BASELINE IK PROGRAM' => '2,86',
        'TARGET IK PROGRAM' => '2,74',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'INSPEKTORAT',
    ],
    344 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN KAWAY XVI',
    ],
    345 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN KAWAY XVI',
    ],
    346 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Capaian Pelayanan SPM di Kecamatan',
        'BASELINE IK PROGRAM' => '60',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN KAWAY XVI',
    ],
    347 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Kegiatan Daerah/Instansi Vertikal yang difasilitasi',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN KAWAY XVI',
    ],
    348 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan Masyarakat Desa dan Kelurahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas Masyarakat dan Pemerintah Desa',
        'IK PROGRAM' => 'Persentase Keluarga yang Melaksanakan Program PKK',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN KAWAY XVI',
    ],
    349 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Koordinasi Ketentraman dan Ketertiban Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya PartisIPasi Aktif Masyarakat Dalam Menjaga Ketentaraman dan Ketertiban',
        'IK PROGRAM' => 'Kasus Pelanggaran Ketertiban Umum',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN KAWAY XVI',
    ],
    350 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Urusan Pemerintahan Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Kasus Sara (Suku, Agama, Ras, dan Antargolongan)',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN KAWAY XVI',
    ],
    351 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pembinaan dan Pengawasan Pemerintahan Desa',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pemerintahan Desa yang Tertib Administrasi, Transparan,',
        'IK PROGRAM' => 'Persentase Gampong yang Melaksanakan Musyawarah Gampong Tepat Waktu',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN KAWAY XVI',
    ],
    352 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA',
    ],
    353 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA',
    ],
    354 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Capaian Pelayanan SPM di Kecamatan',
        'BASELINE IK PROGRAM' => '60',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA',
    ],
    355 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Kegiatan Daerah/Instansi Vertikal yang difasilitasi',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA',
    ],
    356 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan Masyarakat Desa dan Kelurahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas Masyarakat dan Pemerintah Desa',
        'IK PROGRAM' => 'Persentase Keluarga yang Melaksanakan Program PKK',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA',
    ],
    357 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Koordinasi Ketentraman dan Ketertiban Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya PartisIPasi Aktif Masyarakat Dalam Menjaga Ketentaraman',
        'IK PROGRAM' => 'Kasus Pelanggaran Ketertiban Umum',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA',
    ],
    358 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Urusan Pemerintahan Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Kasus Sara (Suku, Agama, Ras, dan Antargolongan)',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA',
    ],
    359 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pembinaan dan Pengawasan Pemerintahan Desa',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pemerintahan Desa yang Tertib Administrasi, Transparan, Akuntabel dan PartisIPatif',
        'IK PROGRAM' => 'Persentase Gampong yang Melaksanakan Musyawarah Gampong Tepat Waktu',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA',
    ],
    360 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA TIMUR',
    ],
    361 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA TIMUR',
    ],
    362 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Capaian Pelayanan SPM di Kecamatan',
        'BASELINE IK PROGRAM' => '60',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA TIMUR',
    ],
    363 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Kegiatan Daerah/Instansi Vertikal yang difasilitasi',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA TIMUR',
    ],
    364 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan Masyarakat Desa dan Kelurahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas Masyarakat dan Pemerintah Desa',
        'IK PROGRAM' => 'Persentase Keluarga yang Melaksanakan Program PKK',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA TIMUR',
    ],
    365 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Koordinasi Ketentraman dan Ketertiban Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya PartisIPasi Aktif Masyarakat Dalam Menjaga Ketentaraman dan Ketertiban',
        'IK PROGRAM' => 'Kasus Pelanggaran Ketertiban Umum',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA TIMUR',
    ],
    366 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Urusan Pemerintahan Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Kasus Sara (Suku, Agama, Ras, dan Antargolongan)',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA TIMUR',
    ],
    367 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pembinaan dan Pengawasan Pemerintahan Desa',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pemerintahan Desa yang Tertib Administrasi, Transparan, Akuntabel dan PartisIPatif',
        'IK PROGRAM' => 'Persentase Gampong yang Melaksanakan Musyawarah Gampong Tepat Waktu',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA TIMUR',
    ],
    368 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA BARAT',
    ],
    369 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA BARAT',
    ],
    370 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Capaian Pelayanan SPM di Kecamatan',
        'BASELINE IK PROGRAM' => '60',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA BARAT',
    ],
    371 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Kegiatan Daerah/Instansi Vertikal yang difasilitasi',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA BARAT',
    ],
    372 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan Masyarakat Desa dan Kelurahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas Masyarakat dan Pemerintah Desa',
        'IK PROGRAM' => 'Persentase Keluarga yang Melaksanakan Program PKK',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA BARAT',
    ],
    373 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Koordinasi Ketentraman dan Ketertiban Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya PartisIPasi Aktif Masyarakat Dalam Menjaga Ketentaraman dan Ketertiban',
        'IK PROGRAM' => 'Kasus Pelanggaran Ketertiban Umum',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA BARAT',
    ],
    374 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Urusan Pemerintahan Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Kasus Sara (Suku, Agama, Ras, dan Antargolongan)',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA BARAT',
    ],
    375 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pembinaan dan Pengawasan Pemerintahan Desa',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pemerintahan Desa yang Tertib Administrasi, Transparan,',
        'IK PROGRAM' => 'Persentase Gampong yang Melaksanakan Musyawarah Gampong Tepat Waktu',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN WOYLA BARAT',
    ],
    376 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN PANTE CEUREUMEN',
    ],
    377 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN PANTE CEUREUMEN',
    ],
    378 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Capaian Pelayanan SPM di Kecamatan',
        'BASELINE IK PROGRAM' => '60',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN PANTE CEUREUMEN',
    ],
    379 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Kegiatan Daerah/Instansi Vertikal yang difasilitasi',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN PANTE CEUREUMEN',
    ],
    380 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan Masyarakat Desa dan Kelurahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas Masyarakat dan Pemerintah Desa',
        'IK PROGRAM' => 'Persentase Keluarga yang Melaksanakan Program PKK',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN PANTE CEUREUMEN',
    ],
    381 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Koordinasi Ketentraman dan Ketertiban Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya PartisIPasi Aktif Masyarakat Dalam Menjaga',
        'IK PROGRAM' => 'Kasus Pelanggaran Ketertiban Umum',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN PANTE CEUREUMEN',
    ],
    382 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Urusan Pemerintahan Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Kasus Sara (Suku, Agama, Ras, dan Antargolongan)',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN PANTE CEUREUMEN',
    ],
    383 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pembinaan dan Pengawasan Pemerintahan Desa',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pemerintahan Desa yang Tertib Administrasi, Transparan, Akuntabel dan PartisIPatif',
        'IK PROGRAM' => 'Persentase Gampong yang Melaksanakan Musyawarah Gampong Tepat Waktu',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN PANTE CEUREUMEN',
    ],
    384 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN PANTON REU',
    ],
    385 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN PANTON REU',
    ],
    386 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Capaian Pelayanan SPM di Kecamatan',
        'BASELINE IK PROGRAM' => '60',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN PANTON REU',
    ],
    387 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Kegiatan Daerah/Instansi Vertikal yang difasilitasi',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN PANTON REU',
    ],
    388 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan Masyarakat Desa dan Kelurahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas Masyarakat dan Pemerintah Desa',
        'IK PROGRAM' => 'Persentase Keluarga yang Melaksanakan Program PKK',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN PANTON REU',
    ],
    389 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Koordinasi Ketentraman dan Ketertiban Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya PartisIPasi Aktif Masyarakat Dalam Menjaga Ketentaraman dan Ketertiban',
        'IK PROGRAM' => 'Kasus Pelanggaran Ketertiban Umum',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN PANTON REU',
    ],
    390 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Urusan Pemerintahan Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Kasus Sara (Suku, Agama, Ras, dan Antargolongan)',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN PANTON REU',
    ],
    391 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pembinaan dan Pengawasan Pemerintahan Desa',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pemerintahan Desa yang Tertib Administrasi, Transparan, Akuntabel dan PartisIPatif',
        'IK PROGRAM' => 'Persentase Gampong yang Melaksanakan Musyawarah Gampong Tepat Waktu',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN PANTON REU',
    ],
    392 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN JOHAN PAHLAWAN',
    ],
    393 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN JOHAN PAHLAWAN',
    ],
    394 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Capaian Pelayanan SPM di Kecamatan',
        'BASELINE IK PROGRAM' => '60',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN JOHAN PAHLAWAN',
    ],
    395 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Kegiatan Daerah/Instansi Vertikal yang difasilitasi',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN JOHAN PAHLAWAN',
    ],
    396 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan Masyarakat Desa dan Kelurahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas Masyarakat dan Pemerintah Desa',
        'IK PROGRAM' => 'Persentase Keluarga yang Melaksanakan Program PKK',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN JOHAN PAHLAWAN',
    ],
    397 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Koordinasi Ketentraman dan Ketertiban Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya PartisIPasi Aktif Masyarakat Dalam Menjaga Ketentaraman dan Ketertiban',
        'IK PROGRAM' => 'Kasus Pelanggaran Ketertiban Umum',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN JOHAN PAHLAWAN',
    ],
    398 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Urusan Pemerintahan Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Kasus Sara (Suku, Agama, Ras, dan Antargolongan)',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN JOHAN PAHLAWAN',
    ],
    399 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pembinaan dan Pengawasan Pemerintahan Desa',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pemerintahan Desa yang Tertib Administrasi, Transparan,',
        'IK PROGRAM' => 'Persentase Gampong yang Melaksanakan Musyawarah Gampong Tepat Waktu',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN JOHAN PAHLAWAN',
    ],
    400 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN MEUREUBO',
    ],
    401 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN MEUREUBO',
    ],
    402 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Capaian Pelayanan SPM di Kecamatan',
        'BASELINE IK PROGRAM' => '60',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN MEUREUBO',
    ],
    403 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Kegiatan Daerah/Instansi Vertikal yang difasilitasi',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN MEUREUBO',
    ],
    404 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan Masyarakat Desa dan Kelurahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas Masyarakat dan Pemerintah Desa',
        'IK PROGRAM' => 'Persentase Keluarga yang Melaksanakan Program PKK',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN MEUREUBO',
    ],
    405 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Koordinasi Ketentraman dan Ketertiban Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya PartisIPasi Aktif Masyarakat Dalam Menjaga Ketentaraman',
        'IK PROGRAM' => 'Kasus Pelanggaran Ketertiban Umum',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN MEUREUBO',
    ],
    406 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Urusan Pemerintahan Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Kasus Sara (Suku, Agama, Ras, dan Antargolongan)',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN MEUREUBO',
    ],
    407 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pembinaan dan Pengawasan Pemerintahan Desa',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pemerintahan Desa yang Tertib Administrasi, Transparan, Akuntabel dan PartisIPatif',
        'IK PROGRAM' => 'Persentase Gampong yang Melaksanakan Musyawarah Gampong Tepat Waktu',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN MEUREUBO',
    ],
    408 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN ARONGAN LAMBALEK',
    ],
    409 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN ARONGAN LAMBALEK',
    ],
    410 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Capaian Pelayanan SPM di Kecamatan',
        'BASELINE IK PROGRAM' => '60',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN ARONGAN LAMBALEK',
    ],
    411 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Kegiatan Daerah/Instansi Vertikal yang difasilitasi',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN ARONGAN LAMBALEK',
    ],
    412 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan Masyarakat Desa dan Kelurahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas Masyarakat dan Pemerintah Desa',
        'IK PROGRAM' => 'Persentase Keluarga yang Melaksanakan Program PKK',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN ARONGAN LAMBALEK',
    ],
    413 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Koordinasi Ketentraman dan Ketertiban Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya PartisIPasi Aktif Masyarakat Dalam Menjaga Ketentaraman dan Ketertiban',
        'IK PROGRAM' => 'Kasus Pelanggaran Ketertiban Umum',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN ARONGAN LAMBALEK',
    ],
    414 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Urusan Pemerintahan Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Kasus Sara (Suku, Agama, Ras, dan Antargolongan)',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN ARONGAN LAMBALEK',
    ],
    415 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pembinaan dan Pengawasan Pemerintahan Desa',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pemerintahan Desa yang Tertib Administrasi, Transparan, Akuntabel dan PartisIPatif',
        'IK PROGRAM' => 'Persentase Gampong yang Melaksanakan Musyawarah Gampong Tepat Waktu',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN ARONGAN LAMBALEK',
    ],
    416 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN SUNGAI MAS',
    ],
    417 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN SUNGAI MAS',
    ],
    418 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Capaian Pelayanan SPM di Kecamatan',
        'BASELINE IK PROGRAM' => '60',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN SUNGAI MAS',
    ],
    419 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Kegiatan Daerah/Instansi Vertikal yang difasilitasi',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN SUNGAI MAS',
    ],
    420 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan Masyarakat Desa dan Kelurahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas Masyarakat dan Pemerintah Desa',
        'IK PROGRAM' => 'Persentase Keluarga yang Melaksanakan Program PKK',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN SUNGAI MAS',
    ],
    421 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Koordinasi Ketentraman dan Ketertiban Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya PartisIPasi Aktif Masyarakat Dalam Menjaga Ketentaraman dan Ketertiban',
        'IK PROGRAM' => 'Kasus Pelanggaran Ketertiban Umum',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN SUNGAI MAS',
    ],
    422 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Urusan Pemerintahan Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Kasus Sara (Suku, Agama, Ras, dan Antargolongan)',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN SUNGAI MAS',
    ],
    423 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pembinaan dan Pengawasan Pemerintahan Desa',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pemerintahan Desa yang Tertib Administrasi, Transparan, Akuntabel dan PartisIPatif',
        'IK PROGRAM' => 'Persentase Gampong yang Melaksanakan Musyawarah Gampong Tepat Waktu',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN SUNGAI MAS',
    ],
    424 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN SAMATIGA',
    ],
    425 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN SAMATIGA',
    ],
    426 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Capaian Pelayanan SPM di Kecamatan',
        'BASELINE IK PROGRAM' => '60',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN SAMATIGA',
    ],
    427 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Kegiatan Daerah/Instansi Vertikal yang difasilitasi',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN SAMATIGA',
    ],
    428 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan Masyarakat Desa dan Kelurahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas Masyarakat dan Pemerintah Desa',
        'IK PROGRAM' => 'Persentase Keluarga yang Melaksanakan Program PKK',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN SAMATIGA',
    ],
    429 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Koordinasi Ketentraman dan Ketertiban Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya PartisIPasi Aktif Masyarakat Dalam Menjaga Ketentaraman dan Ketertiban',
        'IK PROGRAM' => 'Kasus Pelanggaran Ketertiban Umum',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN SAMATIGA',
    ],
    430 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Urusan Pemerintahan Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Kasus Sara (Suku, Agama, Ras, dan Antargolongan)',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN SAMATIGA',
    ],
    431 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pembinaan dan Pengawasan Pemerintahan Desa',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pemerintahan Desa yang Tertib Administrasi, Transparan, Akuntabel dan PartisIPatif',
        'IK PROGRAM' => 'Persentase Gampong yang Melaksanakan Musyawarah Gampong Tepat Waktu',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN SAMATIGA',
    ],
    432 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN BUBON',
    ],
    433 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN BUBON',
    ],
    434 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Capaian Pelayanan SPM di Kecamatan',
        'BASELINE IK PROGRAM' => '60',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN BUBON',
    ],
    435 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Pemerintahan dan Pelayanan Publik',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pelayanan Publik yang efisiens, Transparan dan Akuntabel Masyarakat',
        'IK PROGRAM' => 'Persentase Kegiatan Daerah/Instansi Vertikal yang difasilitasi',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN BUBON',
    ],
    436 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan Masyarakat Desa dan Kelurahan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kapasitas Masyarakat dan Pemerintah Desa',
        'IK PROGRAM' => 'Persentase Keluarga yang Melaksanakan Program PKK',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN BUBON',
    ],
    437 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Koordinasi Ketentraman dan Ketertiban Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya PartisIPasi Aktif Masyarakat Dalam Menjaga Ketentaraman dan Ketertiban',
        'IK PROGRAM' => 'Kasus Pelanggaran Ketertiban Umum',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN BUBON',
    ],
    438 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penyelenggaraan Urusan Pemerintahan Umum',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Kasus Sara (Suku, Agama, Ras, dan Antargolongan)',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Kasus',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN BUBON',
    ],
    439 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pembinaan dan Pengawasan Pemerintahan Desa',
        'OUTCOME PROGRAM PRIORITAS' => 'Terwujudnya Pemerintahan Desa yang Tertib Administrasi, Transparan, Akuntabel dan PartisIPatif',
        'IK PROGRAM' => 'Persentase Gampong yang Melaksanakan Musyawarah Gampong Tepat Waktu',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'KECAMATAN BUBON',
    ],
    440 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN KESATUAN BANGSA DAN POLITIK',
    ],
    441 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN KESATUAN BANGSA DAN POLITIK',
    ],
    442 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penguatan Ideologi Pancasila dan Karakter Kebangsaan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kesadaran Masyarakat akan Ideologi Pancasila dan Karakter Kebangsaaan',
        'IK PROGRAM' => 'Cakupan Penguatan Ideologi Pancasila dan Karakter Kebangsaan',
        'BASELINE IK PROGRAM' => '60',
        'TARGET IK PROGRAM' => '90',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN KESATUAN BANGSA DAN POLITIK',
    ],
    443 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Peran Partai Politik dan Lembaga Pendidikan Melalui Pendidikan Politik dan Pengembangan Etika serta Budaya Politik',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Etika dan Budaya Politik',
        'IK PROGRAM' => 'Persentase Pendidikan Politik pada Kader Partai Politik',
        'BASELINE IK PROGRAM' => '50',
        'TARGET IK PROGRAM' => '80',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN KESATUAN BANGSA DAN POLITIK',
    ],
    444 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemberdayaan dan Pengawasan Organisasi Kemasyarakatan',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Ketertiban Organisasi Kemasyarakatan',
        'IK PROGRAM' => 'Persentase Organisasi Kemasyarakatan yang Aktif',
        'BASELINE IK PROGRAM' => '60',
        'TARGET IK PROGRAM' => '90',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN KESATUAN BANGSA DAN POLITIK',
    ],
    445 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pembinaan dan Pengembangan Ketahanan Ekonomi, Sosial, dan Budaya',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Ketahanan Ekonomi, Sosial dan Budaya Masyarakat',
        'IK PROGRAM' => 'Persentase Kebijakan di Bidang Ketahanan Ekonomi, Sosial, Budaya dan Fasilitasi Pencegahan Penyalahgunaan Narkotika, Fasilitasi Kerukunan Umat Beragama dan Penghayat Kepercayaan di Daerah yang dilaksanakan',
        'BASELINE IK PROGRAM' => '50',
        'TARGET IK PROGRAM' => '70',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN KESATUAN BANGSA DAN POLITIK',
    ],
    446 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Peningkatan Kewaspadaan Nasional dan Peningkatan Kualitas dan Fasilitasi Penanganan Konflik Sosial',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Penanganan Konflik Sosial yang diselesaikan',
        'IK PROGRAM' => 'Persentase Konflik Sosial yang diselesaikan',
        'BASELINE IK PROGRAM' => '100',
        'TARGET IK PROGRAM' => '100',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BADAN KESATUAN BANGSA DAN POLITIK',
    ],
    447 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT MAJELIS PEMUSYAWARATAN ULAMA',
    ],
    448 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT MAJELIS PEMUSYAWARATAN ULAMA',
    ],
    449 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Majelis Permusyawaratan Ulama (MPU) Aceh',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kesdaran dan Perilaku Hidup Sehat Masyarakat Melalui Peran Ulama',
        'IK PROGRAM' => 'Persentase Peran Ulama dalam Bidang Kesehatan',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '50',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT MAJELIS PEMUSYAWARATAN ULAMA',
    ],
    450 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT BAITUL MAL KABUPATEN',
    ],
    451 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT BAITUL MAL KABUPATEN',
    ],
    452 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Baitul Mal',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya PariisIPasi Masyarakat dalam Pengumpulan dan Penyaluran ZISWAF',
        'IK PROGRAM' => 'Persentase Peningkatan Ziswaf',
        'BASELINE IK PROGRAM' => '2,35',
        'TARGET IK PROGRAM' => '2,95',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'SEKRETARIAT BAITUL MAL KABUPATEN',
    ],
    453 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    454 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'DINAS SYARIAT ISLAM',
    ],
    455 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Jumlah Inovasi',
        'BASELINE IK PROGRAM' => '1',
        'TARGET IK PROGRAM' => '1',
        'SATUAN IK PROGRAM' => 'Inovasi',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BLUD RSUD CUT NYAK DHIEN',
    ],
    456 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Maturitas SPIP',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '2',
        'SATUAN IK PROGRAM' => 'Indeks',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BLUD RSUD CUT NYAK DHIEN',
    ],
    457 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Akreditasi Rumah Sakit',
        'BASELINE IK PROGRAM' => 'Paripurna',
        'TARGET IK PROGRAM' => 'Paripurna (80,00-100,00)',
        'SATUAN IK PROGRAM' => 'Kategori',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BLUD RSUD CUT NYAK DHIEN',
    ],
    458 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Layanan Pendukung Administrasi Pemerintahan',
        'IK PROGRAM' => 'Kelas Rumah Sakit',
        'BASELINE IK PROGRAM' => 'B Pendidikan (80,00-100,00)',
        'TARGET IK PROGRAM' => 'B Pendidikan (80,00-100,00)',
        'SATUAN IK PROGRAM' => 'B',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BLUD RSUD CUT NYAK DHIEN',
    ],
    459 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemenuhan Upaya Kesehatan Perorangan dan Upaya Kesehatan Masyarakat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kesehatan Perorangan dan Masyarakat',
        'IK PROGRAM' => 'Indeks Kepuasan Masyarakat Terhadap Pelayanan RSUD Cut Nyak Dhien Meulaboh',
        'BASELINE IK PROGRAM' => '76,53',
        'TARGET IK PROGRAM' => '86,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BLUD RSUD CUT NYAK DHIEN',
    ],
    460 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemenuhan Upaya Kesehatan Perorangan dan Upaya Kesehatan Masyarakat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kesehatan Perorangan dan Masyarakat',
        'IK PROGRAM' => 'Persentase Kelengkapan Sarana, Prasarana dan Alat Kesehatan (SPA) Sesuai Standar',
        'BASELINE IK PROGRAM' => '78,50',
        'TARGET IK PROGRAM' => '88,50',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BLUD RSUD CUT NYAK DHIEN',
    ],
    461 => [
        'PERIODE PENILAIAN' => '2025-2029',
        'PROGRAM PRIORITAS' => 'Program Pemenuhan Upaya Kesehatan Perorangan dan Upaya Kesehatan Masyarakat',
        'OUTCOME PROGRAM PRIORITAS' => 'Meningkatnya Kualitas Kesehatan Perorangan dan Masyarakat',
        'IK PROGRAM' => 'Rasio SDM Kesehatan Terhadap Standar Pelayanan Minimal',
        'BASELINE IK PROGRAM' => 'N/A',
        'TARGET IK PROGRAM' => '88,00',
        'SATUAN IK PROGRAM' => 'Persen',
        'OPD PENANGGUNGJAWAB PROGRAM' => 'BLUD RSUD CUT NYAK DHIEN',
    ],
];

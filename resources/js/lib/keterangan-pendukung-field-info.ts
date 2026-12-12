/**
 * Teks tombol info untuk isian Keterangan Pendukung. Semua isian di menu ini
 * berlaku ke seluruh aplikasi: tabel kriteria di formulir risiko, pilihan
 * jenis/entitas/OPD, matriks, dan cetakan ikut berubah.
 */
export const KETERANGAN_PENDUKUNG_FIELD_INFO: Record<string, string> = {
    kd_label:
        'Definisi: sebutan level dampak (skala 1-5).\nCara mengisi: satu atau dua kata; tampil pada tabel kriteria di formulir risiko dan cetakan.\nContoh: Signifikan.',
    kd_kerugian:
        'Definisi: kriteria dampak dari sisi kerugian keuangan negara/daerah untuk level ini.\nCara mengisi: rumuskan rentang nilai yang terukur dan tidak tumpang-tindih dengan level lain.\nContoh: kerugian lebih dari Rp100 juta s.d. Rp500 juta.',
    kd_reputasi:
        'Definisi: kriteria dampak dari sisi penurunan reputasi.\nCara mengisi: gambarkan cakupan pemberitaan atau keluhan yang menandai level ini.\nContoh: pemberitaan negatif di media lokal lebih dari 3 hari.',
    kd_kinerja:
        'Definisi: kriteria dampak dari sisi penurunan capaian kinerja.\nCara mengisi: nyatakan dalam persentase capaian sasaran.\nContoh: capaian sasaran turun 10% s.d. 25%.',
    kd_pelayanan:
        'Definisi: kriteria dampak dari sisi gangguan layanan kepada masyarakat.\nCara mengisi: nyatakan lamanya atau luasnya gangguan.\nContoh: layanan terhenti 1 s.d. 3 hari kerja.',
    kd_hukum:
        'Definisi: kriteria dampak dari sisi tuntutan hukum.\nCara mengisi: sebut jenis atau jumlah tuntutan yang menandai level ini.\nContoh: gugatan perdata ke pengadilan.',
    kk_nama: 'Definisi: sebutan level kemungkinan (skala 1-5).\nCara mengisi: satu atau dua kata.\nContoh: Sering.',
    kk_probabilitas:
        'Definisi: peluang terjadinya risiko dalam persen untuk level ini.\nCara mengisi: tulis rentang persen yang tidak tumpang-tindih dengan level lain.\nContoh: 60% < x <= 80%.',
    kk_frekuensi:
        'Definisi: frekuensi kejadian dalam satu tahun untuk level ini.\nCara mengisi: tulis jumlah kejadian per tahun.\nContoh: 7-10 kali dalam satu tahun.',
    kk_toleransi:
        'Definisi: batas toleransi kejadian untuk level ini.\nCara mengisi: tulis sesuai kesepakatan pimpinan daerah.\nContoh: lebih dari 5 kejadian per tahun tidak dapat ditoleransi.',
    mx_skala:
        'Definisi: nilai risiko sel matriks = skala dampak x skala kemungkinan (1-25).\nCara mengisi: tulis angka 1-25; sel dengan nilai sama sebaiknya berwarna sama.\nContoh: dampak 4 x kemungkinan 3 = 12.',
    mx_warna:
        'Definisi: warna sel matriks risiko.\nCara mengisi: pilih warna yang sesuai level risikonya; tampil di matriks dan peta risiko seluruh aplikasi.\nContoh: merah untuk Sangat Tinggi.',
    lv_label: 'Definisi: nama level risiko.\nCara mengisi: satu atau dua kata.\nContoh: Tinggi.',
    lv_min: 'Definisi: nilai risiko terendah yang masuk level ini.\nCara mengisi: angka 1-25; rentang antarlevel tidak boleh tumpang-tindih atau berlubang.\nContoh: 12.',
    lv_max: 'Definisi: nilai risiko tertinggi yang masuk level ini.\nCara mengisi: angka 1-25, tidak lebih kecil dari Skala Min.\nContoh: 19.',
    lv_warna:
        'Definisi: warna label level risiko.\nCara mengisi: pilih warna; perhatikan keterangan kontras agar terbaca di mode gelap dan terang.\nContoh: jingga untuk Tinggi.',
    jn_kode:
        'Definisi: nomor urut jenis risiko.\nCara mengisi: kode unik, biasanya angka. Kode yang sudah dipakai data di Data Terhapus juga tidak bisa dipakai lagi.\nContoh: 35.',
    jn_nama:
        'Definisi: nama jenis risiko (biasanya urusan pemerintahan).\nCara mengisi: tulis sesuai nomenklatur urusan. Mengganti nama ikut memperbarui risiko yang sudah memakai jenis ini.\nContoh: Pembinaan dan Pengawasan.',
    urutan: 'Definisi: urutan tampil dalam daftar pilihan.\nCara mengisi: angka; makin kecil makin atas.\nContoh: 1.',
    en_nama:
        'Definisi: nama entitas penilai risiko.\nCara mengisi: tulis nama satuan penilai. Entitas yang masih dipakai risiko tidak dapat dihapus.\nContoh: Pemerintah Daerah.',
    opd_nama:
        'Definisi: nama resmi perangkat daerah (OPD/SKPK).\nCara mengisi: tulis sesuai Qanun SOTK. Mengganti nama ikut memperbarui data risiko, Data Umum, dan Program Bupati yang memakai nama lama.\nContoh: Dinas Kesehatan.',
    pg_nomor:
        'Definisi: nomor urut program dalam daftar 100 Program Bupati.\nCara mengisi: angka unik; nomor yang sudah dipakai data di Data Terhapus juga tidak bisa dipakai lagi.\nContoh: 17.',
    pg_misi: 'Definisi: misi RPJMD tempat program ini bernaung.\nCara mengisi: pilih dari daftar misi.\nContoh: Misi 2.',
    pg_program:
        'Definisi: nama program pembangunan Bupati.\nCara mengisi: salin rumusan dari dokumen visi-misi/RPJMD.\nContoh: Penyediaan beasiswa bagi mahasiswa berprestasi.',
    pg_branding: 'Definisi: nama populer atau jenama program.\nCara mengisi: boleh dikosongkan.\nContoh: Aceh Barat Cerdas.',
    pg_opd: 'Definisi: perangkat daerah pelaksana program.\nCara mengisi: pilih atau tulis OPD penanggung jawab; PIC OPD ini yang mengaitkan risikonya.\nContoh: Dinas Pendidikan dan Kebudayaan.',
};

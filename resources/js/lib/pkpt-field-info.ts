/**
 * Teks tombol info untuk isian modul PKPT Berbasis Risiko (Peta Auditan,
 * Faktor Risiko, Kematangan MR, Evaluasi Register, Penugasan Wajib, Rencana,
 * Ikhtisar). Angka bobot dan ambang mengikuti layanan PKPT di aplikasi ini.
 */
export const PKPT_FIELD_INFO: Record<string, string> = {
    // Ikhtisar & periode
    tahun_pkpt:
        'Definisi: tahun anggaran yang direncanakan pengawasannya.\nCara mengisi: tulis tahun empat angka; biasanya tahun berikutnya.\nContoh: 2027.',
    tahun_dasar_risiko:
        'Definisi: tahun penilaian risiko yang dipakai sebagai dasar skor register.\nCara mengisi: pilih tahun yang data risikonya sudah lengkap, biasanya tahun berjalan.\nContoh: PKPT 2027 memakai risiko tahun 2026.',
    total_belanja_langsung:
        'Definisi: jumlah belanja langsung APBK tahun dasar, penyebut persentase pada Faktor Risiko FR1.\nCara mengisi: tulis angka rupiah tanpa titik dari dokumen APBK.\nContoh: 650000000000.',
    nomor_keputusan:
        'Definisi: nomor Keputusan Inspektur yang menetapkan PKPT.\nCara mengisi: salin persis dari naskah keputusan yang sudah ditandatangani.\nContoh: 700/12/KPTS/2026.',
    tanggal_penetapan:
        'Definisi: tanggal Keputusan Inspektur ditandatangani.\nCara mengisi: pilih tanggal sesuai naskah keputusan.\nContoh: 20/12/2026.',
    alasan_buka:
        'Definisi: alasan membuka kembali PKPT yang sudah ditetapkan.\nCara mengisi: tulis alasan singkat dan jelas; dicatat di periode dan Audit Log.\nContoh: perubahan anggaran APBK-P mengubah pagu tiga area.',

    // Peta Auditan
    kelompok:
        'Definisi: golongan area pengawasan: Program prioritas (program kepala daerah), SKPK (perangkat daerah sebagai satu kesatuan), atau Unit lain.\nCara mengisi: pilih sesuai sifat area; menentukan cara FR2 dinilai.\nContoh: program makan bergizi gratis = Program prioritas.',
    skpk_utama:
        'Definisi: perangkat daerah penanggung jawab utama area.\nCara mengisi: pilih satu SKPK; level kematangan MR SKPK ini yang dipakai untuk pembobotan.\nContoh: Dinas Pendidikan dan Kebudayaan.',
    nama_area:
        'Definisi: nama area pengawasan (auditan) yang akan dinilai risikonya.\nCara mengisi: tulis nama program/kegiatan atau unit seperti di dokumen anggaran.\nContoh: Program Pengelolaan Pendidikan Sekolah Dasar.',
    tujuan_sasaran:
        'Definisi: tujuan atau sasaran RPJMD/Renstra yang didukung area ini.\nCara mengisi: salin rumusan sasarannya; membantu menilai FR2 (strategis).\nContoh: Meningkatnya mutu pendidikan dasar.',
    skpk_pendukung:
        'Definisi: perangkat daerah lain yang ikut melaksanakan area ini.\nCara mengisi: sebut nama SKPK, pisahkan dengan koma; kosongkan bila tidak ada.\nContoh: Bappeda, BPKD.',
    urusan: 'Definisi: urusan pemerintahan tempat area ini berada.\nCara mengisi: sebut nomenklatur urusan sesuai Permendagri.\nContoh: Pendidikan.',
    pagu: 'Definisi: pagu anggaran area pada tahun dasar.\nCara mengisi: angka rupiah tanpa titik; dipakai FR1 (persentase terhadap belanja langsung).\nContoh: 12500000000.',
    irban: 'Definisi: Inspektur Pembantu yang wilayahnya membawahi area ini.\nCara mengisi: pilih Irban I-IV atau Khusus sesuai pembagian wilayah pengawasan.\nContoh: Inspektur Pembantu II.',
    tahun_terakhir:
        'Definisi: tahun terakhir area ini diaudit atau direviu Inspektorat.\nCara mengisi: tulis tahun; kosongkan bila belum pernah. Dipakai FR5 (bobot 10%): makin lama tidak diawasi, makin tinggi skala.\nContoh: 2023.',
    jenis_terakhir:
        'Definisi: jenis penugasan pengawasan terakhir pada area ini.\nCara mengisi: sebut jenisnya.\nContoh: Audit kinerja, reviu, evaluasi.',
    keterangan:
        'Definisi: catatan tambahan.\nCara mengisi: tulis hal yang perlu diketahui penyusun PKPT; boleh dikosongkan.\nContoh: Area baru hasil pemekaran kegiatan.',

    // Faktor risiko (FR1-FR5)
    fr_pagu:
        'Definisi: pagu anggaran area (FR1, bobot 25%).\nCara mengisi: diambil dari Peta Auditan; ubah di sana bila keliru.\nContoh: Rp12,5 miliar.',
    fr_persen:
        'Definisi: persentase pagu area terhadap total belanja langsung APBK; menentukan skala FR1.\nCara mengisi: dihitung otomatis.\nContoh: 12,5 miliar / 650 miliar = 1,92%.',
    fr_tahun_terakhir:
        'Definisi: tahun terakhir area diawasi (FR5, 10% dari bobot 15%).\nCara mengisi: isi tahunnya; kosong berarti belum pernah diawasi.\nContoh: 2022.',
    fr_sejenis:
        'Definisi: pengalaman penugasan sejenis pada area ini (FR5, 5%).\nCara mengisi: tulis jumlah penugasan sejenis yang pernah dilakukan; makin sedikit pengalaman, makin tinggi skala.\nContoh: 0 bila belum pernah.',
    fr_indikator_skpk:
        'Definisi: jumlah indikator kinerja RPJMD yang menjadi tanggung jawab SKPK ini (FR2 untuk kelompok SKPK).\nCara mengisi: hitung dari matriks indikator RPJMD.\nContoh: 14.',
    fr_indikator_pemda:
        'Definisi: jumlah seluruh indikator kinerja RPJMD Pemda, penyebut rasio FR2 SKPK.\nCara mengisi: hitung dari matriks indikator RPJMD.\nContoh: 180.',
    fr_catatan:
        'Definisi: pertimbangan profesional penilai.\nCara mengisi: wajib bila FR2 SKPK dinilai tanpa rasio indikator; jelaskan dasar skala yang diberikan.\nContoh: indikator belum ditetapkan, skala 3 berdasarkan peran SKPK dalam sasaran misi 2.',
    fr_skala:
        'Definisi: skala 1-5 faktor risiko ini, hasil hitung dari isian di kiri.\nCara mengisi: dihitung otomatis.\nContoh: dua dari empat kondisi FR3 terpenuhi menghasilkan skala menengah.',
    terkait_rpjmd:
        'Definisi: area berkaitan langsung dengan tujuan/sasaran RPJMD (FR2).\nCara mengisi: centang bila ya.\nContoh: program penurunan stunting.',
    mendukung_rpjmn: 'Definisi: area mendukung prioritas nasional dalam RPJMN (FR2).\nCara mengisi: centang bila ya.\nContoh: ketahanan pangan.',
    sektor_unggulan: 'Definisi: area termasuk sektor unggulan daerah (FR2).\nCara mengisi: centang bila ya.\nContoh: perikanan, perkebunan sawit.',
    temuan_internal_kurang:
        'Definisi: penyelesaian tindak lanjut temuan Inspektorat pada area ini 95% atau kurang (FR3).\nCara mengisi: centang bila ya; lihat data tindak lanjut.\nContoh: 18 dari 20 rekomendasi selesai = 90%, centang.',
    temuan_eksternal_kurang:
        'Definisi: penyelesaian tindak lanjut temuan BPK/eksternal 90% atau kurang (FR3).\nCara mengisi: centang bila ya.\nContoh: 7 dari 10 rekomendasi BPK selesai, centang.',
    potensi_fraud:
        'Definisi: ada indikasi atau laporan kecurangan pada area ini (FR3).\nCara mengisi: centang bila ya; rujuk register MR Fraud atau Lapor Kecurangan.\nContoh: pengaduan dugaan mark-up pengadaan.',
    kasus_hukum:
        'Definisi: ada kasus hukum yang sedang atau pernah berjalan terkait area ini (FR3).\nCara mengisi: centang bila ya.\nContoh: penyelidikan kejaksaan atas proyek tahun lalu.',
    sorotan_masyarakat:
        'Definisi: area mendapat sorotan masyarakat atau media (FR4).\nCara mengisi: centang bila ya.\nContoh: keluhan warga tentang distribusi bantuan.',
    isu_nasional: 'Definisi: area termasuk isu yang menjadi perhatian nasional (FR4).\nCara mengisi: centang bila ya.\nContoh: dana desa, stunting.',
    layanan_publik:
        'Definisi: area memberi layanan langsung kepada masyarakat (FR4).\nCara mengisi: centang bila ya.\nContoh: pelayanan RSUD, perizinan.',
    hajat_hidup: 'Definisi: area berpengaruh pada hajat hidup orang banyak (FR4).\nCara mengisi: centang bila ya.\nContoh: air bersih, irigasi.',

    // Kematangan MR
    spip_pemkab:
        'Definisi: skor maturitas SPIP Pemerintah Kabupaten hasil penilaian BPKP terakhir, 0 sampai 5.\nCara mengisi: tulis angka desimal dari laporan penilaian.\nContoh: 3,12.',
    level_mr:
        'Definisi: level kematangan manajemen risiko perangkat daerah, 1-5. Menentukan bobot skor register terhadap faktor risiko: level 1-2 = 40:60, level 3 = 70:30, level 4-5 = 90:10; tanpa level = 0:100.\nCara mengisi: pilih level hasil penilaian.\nContoh: Level 3.',
    dasar_level:
        'Definisi: dasar penetapan level kematangan.\nCara mengisi: sebut dokumen atau hasil penilaian yang dipakai.\nContoh: Laporan Penilaian Maturitas MR BPKP 2025.',
    spip_opd:
        'Definisi: skor maturitas SPIP perangkat daerah ini bila pernah dinilai.\nCara mengisi: tulis angka 0-5; kosongkan bila tidak ada.\nContoh: 2,85.',
    ket_level: 'Definisi: catatan tentang penetapan level.\nCara mengisi: boleh dikosongkan.\nContoh: belum memiliki register risiko lengkap.',

    // Evaluasi register
    eval_dampak:
        'Definisi: skala dampak 1-5 hasil evaluasi ulang Inspektorat atas risiko register.\nCara mengisi: isi bila skala asli dinilai tidak andal; kosongkan untuk memakai skala asli.\nContoh: dampak dinaikkan dari 2 ke 4.',
    eval_kemungkinan: 'Definisi: skala kemungkinan 1-5 hasil evaluasi ulang.\nCara mengisi: isi bila skala asli dinilai tidak andal.\nContoh: 3.',
    eval_nilai: 'Definisi: nilai risiko = skala dampak x skala kemungkinan (1-25).\nCara mengisi: dihitung otomatis.\nContoh: 4 x 3 = 12.',
    eval_simpulan:
        'Definisi: kesimpulan atas keandalan penilaian risiko oleh perangkat daerah. Andal = skor dipakai apa adanya; Perlu perbaikan = skor hasil evaluasi ulang yang dipakai.\nCara mengisi: pilih salah satu.\nContoh: Perlu perbaikan bila dampak jelas diremehkan.',
    eval_dasar:
        'Definisi: alasan menerima atau mengubah skor register.\nCara mengisi: wajib bila Perlu perbaikan; sebut bukti atau pertimbangannya.\nContoh: nilai kerugian kejadian 2025 melampaui kriteria dampak skala 2.',

    // Penugasan wajib
    pw_jenis:
        'Definisi: Wajib = penugasan yang harus dimuat karena aturan atau permintaan; Tidak dimuat = area yang dikeluarkan dari PKPT tahun ini.\nCara mengisi: pilih salah satu.\nContoh: reviu LKPD = Wajib.',
    pw_area:
        'Definisi: area di Peta Auditan yang terkait penugasan ini.\nCara mengisi: pilih bila ada; boleh dikosongkan untuk penugasan di luar Peta Auditan.\nContoh: Program Pengelolaan Keuangan Daerah.',
    pw_nama: 'Definisi: nama area atau penugasan.\nCara mengisi: tulis singkat dan jelas.\nContoh: Reviu Laporan Keuangan Pemerintah Daerah.',
    pw_alasan:
        'Definisi: alasan penugasan diwajibkan atau dikeluarkan.\nCara mengisi: tulis pertimbangannya.\nContoh: diamanatkan PP 12/2019 setiap tahun.',

    // Rencana pengawasan
    rc_jumlah_salin:
        'Definisi: banyaknya area berperingkat tertinggi yang disalin otomatis ke tabel rencana.\nCara mengisi: tulis angka sesuai kapasitas hari pengawasan.\nContoh: 25.',
    rc_nama:
        'Definisi: nama area atau objek pengawasan pada baris rencana.\nCara mengisi: biasanya tersalin dari peringkat; ubah bila perlu.\nContoh: Belanja Modal Jalan Dinas PUPR.',
    rc_jenis:
        'Definisi: jenis pengawasan yang akan dilakukan.\nCara mengisi: pilih dari daftar; boleh dibiarkan belum ditetapkan.\nContoh: Audit kinerja, reviu, evaluasi, pemantauan.',
    rc_sumber:
        'Definisi: asal baris rencana ini.\nCara mengisi: pilih Berbasis risiko, Wajib (amanat peraturan), atau Permintaan pimpinan.\nContoh: Berbasis risiko.',
    rc_tujuan:
        'Definisi: tujuan atau sasaran penugasan.\nCara mengisi: tulis hasil yang ingin dicapai pengawasan.\nContoh: menilai efektivitas pengendalian pengadaan.',
    rc_lingkup:
        'Definisi: batas ruang lingkup penugasan.\nCara mengisi: sebut periode dan bagian yang diperiksa.\nContoh: belanja modal Januari-Juni 2027.',
    rc_jumlah_laporan: 'Definisi: jumlah laporan hasil yang akan diterbitkan.\nCara mengisi: angka.\nContoh: 1.',
    rc_rmp: 'Definisi: Rencana Mulai Penugasan (RMP).\nCara mengisi: pilih bulan/tanggal rencana mulai.\nContoh: Maret 2027.',
    rc_rpl: 'Definisi: Rencana Penerbitan Laporan (RPL).\nCara mengisi: pilih bulan/tanggal laporan direncanakan terbit, sesudah RMP.\nContoh: April 2027.',
    rc_sarana:
        'Definisi: sarana dan prasarana yang dibutuhkan.\nCara mengisi: sebut kebutuhannya.\nContoh: kendaraan dinas, laptop, akses aplikasi SIPD.',
    rc_keterangan: 'Definisi: catatan tambahan baris rencana.\nCara mengisi: boleh dikosongkan.\nContoh: dilaksanakan bersama BPKP.',
};

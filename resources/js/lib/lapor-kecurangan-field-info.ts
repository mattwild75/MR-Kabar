/**
 * Teks tombol info untuk formulir publik Lapor Kecurangan. Ditulis untuk
 * pelapor awam: apa yang diminta, cara mengisinya, dan contoh singkat.
 */
export const LAPOR_KECURANGAN_FIELD_INFO: Record<string, string> = {
    nama_pelapor:
        'Definisi: nama Anda sebagai pelapor, hanya diminta pada pilihan "Terbuka".\nCara mengisi: tulis nama lengkap sesuai identitas. Nama hanya dibaca petugas penindaklanjut dan tidak diumumkan.\nContoh: Ahmad Fauzi.',
    email: 'Definisi: alamat surel untuk menerima kabar perkembangan laporan.\nCara mengisi: boleh dikosongkan. Bila diisi, pastikan surel itu aktif dan hanya Anda yang membukanya.\nContoh: nama.anda@gmail.com.',
    no_hp: 'Definisi: nomor HP yang dapat dihubungi petugas bila perlu keterangan tambahan.\nCara mengisi: boleh dikosongkan. Tulis nomor aktif, sebaiknya yang juga terpasang WhatsApp.\nContoh: 0812xxxxxxxx.',
    judul: 'Definisi: ringkasan satu kalimat tentang dugaan kecurangan yang Anda laporkan. Wajib diisi.\nCara mengisi: sebut perbuatannya dan objeknya, tanpa menuduh nama orang di sini.\nContoh: Pembayaran pekerjaan jalan desa padahal pekerjaan belum selesai.',
    lokasi: 'Definisi: tempat kejadian.\nCara mengisi: sebut kantor, gampong, kecamatan, atau lokasi proyek seteliti yang Anda tahu.\nContoh: Proyek saluran irigasi Gampong X, Kecamatan Johan Pahlawan.',
    waktu: 'Definisi: kapan kejadian berlangsung atau pertama kali Anda ketahui.\nCara mengisi: tanggal pasti bila tahu; bila tidak, perkiraan bulan dan tahun sudah cukup.\nContoh: sekitar Maret 2026.',
    terlibat:
        'Definisi: pihak yang Anda duga terlibat.\nCara mengisi: sebut jabatan atau perannya; nama boleh bila Anda yakin. Tulis hanya yang Anda ketahui sendiri.\nContoh: PPTK kegiatan dan rekanan pelaksana.',
    uraian: 'Definisi: kronologi kejadian.\nCara mengisi: ceritakan urutannya — apa yang dilakukan, oleh siapa, dengan cara apa, dan bagaimana Anda mengetahuinya. Makin rinci, makin mudah ditelaah.\nContoh: Kuitansi ditandatangani tanggal 10, padahal barang baru datang tanggal 25 dan jumlahnya kurang.',
    opd_id: 'Definisi: perangkat daerah (SKPK) tempat kejadian atau yang mengelola kegiatan itu.\nCara mengisi: pilih dari daftar; kosongkan bila tidak tahu.\nContoh: Dinas Pekerjaan Umum dan Penataan Ruang.',
    tahapan_proses:
        'Definisi: tahap kegiatan saat kecurangan diduga terjadi.\nCara mengisi: pilih tahap yang paling dekat (perencanaan, pengadaan, pelaksanaan, pembayaran, dan seterusnya); kosongkan bila ragu.\nContoh: Pengadaan barang/jasa.',
    dugaan_kelompok:
        'Definisi: kelompok tindak pidana korupsi menurut UU No. 31/1999 jo. UU No. 20/2001.\nCara mengisi: centang satu atau lebih yang paling mendekati. Anda tidak perlu yakin — penilaian akhir dilakukan penindaklanjut.\nContoh: pungutan liar di loket layanan termasuk "Pemerasan".',
    perkiraan_kerugian:
        'Definisi: perkiraan nilai uang atau barang yang dirugikan.\nCara mengisi: tulis angka atau perkiraan kasar; kosongkan bila tidak tahu.\nContoh: sekitar Rp50 juta.',
    bukti_keterangan:
        'Definisi: keterangan tentang bukti yang Anda pegang.\nCara mengisi: sebut jenis buktinya dan apa yang ditunjukkannya, walau berkasnya tidak dilampirkan.\nContoh: foto kondisi proyek tanggal 2 April dan salinan kuitansi pembayaran.',
};

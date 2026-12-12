/** Teks tombol info untuk isian App Settings dan setelan video. */
export const SETTINGAPP_FIELD_INFO: Record<string, string> = {
    nama: 'Definisi: nama aplikasi.\nCara mengisi: tulis nama singkat. Nama ini tampil di judul tab peramban, sidebar, halaman masuk, dan cetakan di seluruh aplikasi.\nContoh: MR Kabar.',
    deskripsi:
        'Definisi: uraian singkat tentang aplikasi.\nCara mengisi: satu atau dua kalimat yang menjelaskan kegunaan aplikasi.\nContoh: Aplikasi Manajemen Risiko Pemerintah Kabupaten Aceh Barat.',
    warna: 'Definisi: warna utama tampilan (sidebar dan aksen).\nCara mengisi: pilih warna lewat kotak warna atau tulis kode heksadesimal. Pastikan teks tetap terbaca di mode gelap dan terang.\nContoh: #8c1c1c.',
    logo: 'Definisi: logo aplikasi.\nCara mengisi: unggah PNG/JPG maksimal 2 MB, sebaiknya berlatar transparan. Gunakan logo resmi yang memuat lambang daerah.\nContoh: MRKabar-lengkap.png.',
    favicon: 'Definisi: ikon kecil di tab peramban.\nCara mengisi: unggah gambar persegi maksimal 1 MB.\nContoh: PNG 64 x 64 piksel.',
    splash: 'Definisi: video pembuka yang diputar sesudah masuk.\nCara mengisi: unggah MP4/WebM/MOV maksimal 20 MB; kosongkan untuk memakai animasi logo bawaan.\nContoh: video 5 detik.',
    seo_title:
        'Definisi: judul yang dibaca mesin pencari (Google).\nCara mengisi: 50-60 karakter, memuat nama aplikasi dan daerah.\nContoh: MR Kabar - Manajemen Risiko Kabupaten Aceh Barat.',
    seo_description:
        'Definisi: ringkasan yang tampil di bawah judul pada hasil pencarian.\nCara mengisi: 120-160 karakter.\nContoh: Aplikasi penilaian dan pemantauan risiko perangkat daerah Kabupaten Aceh Barat.',
    seo_keywords: 'Definisi: kata kunci pencarian.\nCara mengisi: pisahkan dengan koma.\nContoh: manajemen risiko, Aceh Barat, Inspektorat.',
    contact_email:
        'Definisi: alamat surel utama yang ditampilkan pada tombol Hubungi Kami.\nCara mengisi: gunakan surel dinas yang dipantau rutin.\nContoh: inspektorat@instansi.go.id.',
    contact_email_secondary:
        'Definisi: alamat surel cadangan untuk Hubungi Kami.\nCara mengisi: boleh dikosongkan.\nContoh: admin.mr@instansi.go.id.',
    video_berkas:
        'Definisi: berkas video pengganti untuk bagian ini.\nCara mengisi: unggah MP4/WebM/MOV maksimal 50 MB; berkas lama diganti setelah disimpan.\nContoh: video-edukasi.mp4.',
    subtitle:
        'Definisi: teks terjemahan/takarir yang tampil di atas video.\nCara mengisi: aktifkan bila ingin takarir tampil; berkasnya dapat diganti di bawah.\nContoh: aktif untuk penonton tanpa pengeras suara.',
    subtitle_berkas:
        'Definisi: berkas takarir pengganti.\nCara mengisi: unggah .vtt atau .srt maksimal 2 MB, waktunya harus cocok dengan video.\nContoh: video-edukasi.vtt.',
    volume_mix:
        'Definisi: keras-lembut tiap jalur suara (narasi, musik, efek) yang dicampur saat video diputar.\nCara mengisi: geser tiap penggeser; 100% berarti sesuai rekaman asli.\nContoh: musik 60% agar narasi lebih jelas.',
};

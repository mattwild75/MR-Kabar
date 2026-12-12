// Teks tombol info formulir MR Fraud (Identifikasi, Analisis, dan Rencana
// Tindak Pengendalian Risiko Kecurangan). Mengikuti kertas kerja Fraud Risk
// Assessment pada Perdep BPKP Deputi Investigasi No. 1 Tahun 2019, padanan
// Perdep PPKD No. 4 Tahun 2019 untuk risiko kecurangan.
export const FRAUD_FIELD_INFO: Record<string, string> = {
    opd_id: `Definisi: Perangkat Daerah pemilik kegiatan yang dinilai risiko kecurangannya.

Cara mengisi: hanya Admin yang memilih; akun PIC otomatis memakai Perangkat Daerahnya sendiri.

Contoh: "Dinas Pendidikan dan Kebudayaan"`,

    kegiatan_dinilai: `Definisi: Kegiatan atau proses bisnis yang dinilai. Satu kertas kerja Fraud Risk Assessment untuk satu kegiatan; tahapan prosesnya menjadi baris-barisnya.

Cara mengisi: tulis nama kegiatan lengkap dengan tahun anggarannya. Teks ini menjadi baris ketiga judul kertas kerja.

Contoh: "Kegiatan Seleksi Penerimaan Murid Baru (SPMB) TA. 2026/2027", "Penyaluran Bantuan Sosial Tunai 2026"`,

    tahapan_proses: `Definisi: Tahapan dalam proses bisnis kegiatan tempat kecurangan bisa terjadi.

Cara mengisi: pilih saran (Perencanaan, Pengadaan Barang dan Jasa, Pelaksanaan, Pertanggungjawaban/Pelaporan) atau ketik tahapan khas kegiatan Anda. Isi berurutan sesuai alur kegiatan; nomor risiko mengikuti urutan pengisian.

Contoh: "Pendaftaran dan Verifikasi Berkas", "Penetapan Penerima", "Serah Terima Barang"`,

    nama_risiko: `Definisi: Peristiwa kecurangan yang mungkin terjadi pada tahapan itu, dirumuskan sebagai satu kejadian.

Cara mengisi: tulis singkat dan spesifik: apa yang dicurangi. Tombol "Pungut dari Kamus" menyediakan rumusan baku dari Kamus Risiko Kecurangan.

Contoh: "Penggelembungan harga satuan dalam HPS", "Penerima bantuan fiktif atau ganda"`,

    skenario_risiko: `Definisi: Gambaran bagaimana kecurangan itu dijalankan: siapa pelakunya, lewat cara apa, pada titik mana dalam proses.

Cara mengisi: ceritakan modus operandinya dalam 2 sampai 4 kalimat. Skenario yang jelas memudahkan merancang pengendalian yang tepat sasaran.

Contoh: "Panitia bersekongkol dengan calon penyedia: HPS disusun dari penawaran penyedia yang sudah dipilih, sehingga harga di atas pasar tidak terdeteksi."`,

    uraian_penyebab: `Definisi: Kondisi yang memungkinkan kecurangan terjadi: tekanan, kesempatan, atau pembenaran (segitiga kecurangan), terutama celah pengendalian.

Cara mengisi: sebutkan celah nyata, bukan sekadar "kurang pengawasan".

Contoh: "Survei harga hanya dari satu sumber; tidak ada pembanding harga e-katalog; pejabat penyusun HPS juga anggota pokja."`,

    uraian_dampak: `Definisi: Akibat bila kecurangan itu terjadi, terhadap keuangan daerah, layanan, reputasi, atau hukum.

Cara mengisi: sebutkan akibat paling serius, dengan perkiraan angka bila ada.

Contoh: "Kerugian keuangan daerah sekitar 15% nilai kontrak; temuan BPK; proses hukum terhadap pejabat pengadaan."`,

    kelompok_risiko: `Definisi: Jenis tindak pidana korupsi yang tercakup, menurut tujuh kelompok delik UU No. 31 Tahun 1999 jo. UU No. 20 Tahun 2001: kerugian keuangan negara, suap-menyuap, penggelapan dalam jabatan, pemerasan, perbuatan curang, benturan kepentingan dalam pengadaan, dan gratifikasi.

Cara mengisi: centang satu atau lebih kelompok yang sesuai dengan skenarionya. Pilihan baku, supaya rekap antar-OPD dapat dibandingkan.`,

    probabilitas_inheren: `Definisi: Skor kemungkinan kecurangan terjadi SEBELUM memperhitungkan pengendalian yang ada (risiko melekat).

Cara mengisi: pilih 1 sampai 5 menurut kriteria kemungkinan di Settings > Keterangan Pendukung (1 paling jarang, 5 hampir pasti terjadi). Besaran dan level risiko dihitung sendiri dari Matriks Analisis Risiko.`,

    dampak_inheren: `Definisi: Skor besarnya akibat bila kecurangan terjadi, SEBELUM memperhitungkan pengendalian yang ada.

Cara mengisi: pilih 1 sampai 5 menurut kriteria dampak di Settings > Keterangan Pendukung (kerugian keuangan, reputasi, kinerja, layanan, tuntutan hukum). Pakai dimensi dengan akibat terberat.`,

    pengendalian_ada: `Definisi: Apakah sudah ada pengendalian yang ditujukan untuk mencegah atau mendeteksi kecurangan ini.

Cara mengisi: pilih "Ada" bila sudah ada kebijakan, prosedur, atau aplikasi yang berjalan; "Belum Ada" bila belum.`,

    pengendalian_memadai: `Definisi: Penilaian apakah pengendalian yang ada cukup untuk menurunkan risiko kecurangan ini.

Cara mengisi: pilih "Memadai" hanya bila pengendalian dirancang tepat DAN dijalankan konsisten. Pengendalian yang ada di atas kertas tetapi tidak dijalankan termasuk "Belum Memadai".`,

    pengendalian_uraian: `Definisi: Uraian pengendalian yang sudah berjalan saat ini.

Cara mengisi: sebutkan nama kebijakan/prosedur/aplikasinya dan siapa pelaksananya.

Contoh: "HPS wajib memakai minimal tiga sumber harga dan direviu APIP sebelum tender (SE Sekda No. ...)."`,

    probabilitas_residual: `Definisi: Skor kemungkinan kecurangan terjadi SESUDAH memperhitungkan pengendalian yang ada (risiko residu).

Cara mengisi: pilih 1 sampai 5. Bila pengendalian belum ada atau belum memadai, skor residu umumnya sama dengan skor melekat.`,

    dampak_residual: `Definisi: Skor besarnya akibat SESUDAH memperhitungkan pengendalian yang ada.

Cara mengisi: pilih 1 sampai 5. Pengendalian pencegahan biasanya menurunkan kemungkinan; pengendalian yang membatasi kerugian menurunkan dampak.`,

    pernyataan_penyebab: `Definisi: Penyebab utama yang masih tersisa sesudah pengendalian yang ada, yang akan ditangani rencana pengendalian.

Cara mengisi: rumuskan satu atau dua penyebab pokok yang paling menentukan.

Contoh: "Belum ada pembanding harga independen dalam penyusunan HPS."`,

    rencana_mitigasi: `Definisi: Rencana tindak pengendalian untuk menurunkan risiko kecurangan sampai tingkat yang dapat diterima.

Cara mengisi: tulis tindakan konkret yang menjawab Pernyataan Penyebab, bisa lebih dari satu.

Contoh: "1. Menerbitkan SOP penyusunan HPS dengan tiga sumber harga; 2. Reviu HPS oleh Inspektorat untuk paket di atas Rp200 juta."`,

    jadwal_mitigasi: `Definisi: Waktu pelaksanaan rencana pengendalian.

Cara mengisi: tulis rentang triwulan dan tahun.

Contoh: "Triwulan II s.d. Triwulan IV 2026"`,

    penanggung_jawab: `Definisi: Jabatan atau unit yang bertanggung jawab melaksanakan rencana pengendalian.

Cara mengisi: tulis jabatan, bukan nama orang, supaya tetap berlaku bila pejabatnya berganti.

Contoh: "Kepala Bagian Pengadaan Barang dan Jasa"`,
};

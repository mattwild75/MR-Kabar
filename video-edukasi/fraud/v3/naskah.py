"""
Naskah Video Edukasi Lapor Dugaan Kecurangan v3 -- "Bunyikan Lonceng" -> lines.json

Pengganti utuh v2 (permintaan pemilik 29 Nov 2026): dibuat ulang dengan
ketentuan yang sama dengan video edukasi utama v7 "Berlayar dengan Peta
Risiko":
- gaya animasi paper cut (diorama kertas berlapis), tokoh bergerak dan
  bermulut A-I-U-E-O, foto asli tetap dipakai, tema pelabuhan dan pelayaran;
- sasaran durasi sekitar 13 menit;
- tokoh yang sama dengan v7 (Ardi, Gadis, Pak Syahbandar, Penjaga Mercusuar
  = Inspektorat, Pak Udin = pelapor lewat QR, Si Badai = risiko), ditambah
  Si Tikus Bor = kecurangan (tokoh simbol, bukan orang sungguhan);
- suara sintetis yang dibuat lebih manusiawi: rasa per kalimat, jeda,
  tekanan kata, irama bergantian antartokoh;
- Perbup manajemen risiko belum disahkan, jadi TIDAK disebut. Yang disebut
  hanya Perbup Aceh Barat Nomor 6 Tahun 2025 tentang Pengendalian
  Kecurangan, yang sudah berlaku;
- judul tetap: "Bunyikan Lonceng".

Metaforanya dibawa dari v2: badai = risiko (tanpa niat), lubang yang sengaja
dibor dari dalam = kecurangan (ada niat), awak yang melihat lalu diam =
bahaya terbesar, lonceng kapal = laporan.

Fakta (diperiksa ulang 29 Nov 2026 ke kode aplikasi, lihat README.md):
nomor tiket berbentuk FRA-2026-0007, kode akses tampil sekali dan tersimpan
sebagai hash, tiga mode identitas, hanya "Apa yang terjadi?" yang wajib,
bukti JPG/PNG/PDF paling banyak lima berkas, metadata foto dibersihkan
(PDF tidak), status Baru -> Diverifikasi -> Ditindaklanjuti -> Selesai,
Kejadian Risiko WAJIB nama dan diteruskan ke Perangkat Daerah yang dipilih.

Format baris: (babak, tokoh, rasa, kalimat)
Markah di dalam kalimat (dibuang dari subtitle):
  /     jeda napas di dalam kalimat (+0,2 dtk, disisipkan di batas kata)
  //    jeda sedang antarkalimat (0,6 dtk)
  ///   jeda panjang, dramatis (1,1 dtk)
  *kata*  tekanan: jeda mikro sebelum kata + kata sedikit lebih keras

Jalankan:  python naskah.py   -> lines.json, chapters_naskah.json, ringkasan
"""
import json
import os
import re

DIR = os.path.dirname(os.path.abspath(__file__))

RESPELL = [
    ("Copyright ©", "Kopirait"),
    ("System Architecture & Development by", "Sistem Arkitekcer en Divelopmen bai"),
    ("MR Kabar", "Em-Er Kabar"),
    ("TerKabar", "terkabar"),
    ("2.402", "dua ribu empat ratus dua"),
    ("Cressey", "Kresi"),
    ("ACFE", "A-Ce-Ef-E"),
    ("LPSK", "El-Pe-Es-Ka"),
    ("BUMD", "Be-U-Em-De"),
    ("BLUD", "Be-El-U-De"),
    ("KPK", "Ka-Pe-Ka"),
    ("ASN", "A-Es-En"),
    ("PDF", "Pe-De-Ef"),
    ("QR", "Kiu-Ar"),
    ("fraud", "frod"),
    ("Hmph", "Hmm"),
    ("Sssst", "Sst"),
]

# Tokoh: suara dasar edge-tts (hanya dua suara id-ID, Ardi dan Gadis; tokoh
# lain dibedakan lewat tempo, nada, dan olah suara). Lima pertama sama dengan
# v7 supaya penonton mengenali suaranya.
TOKOH = {
    "ardi":       {"nama": "Ardi", "suara": "id-ID-ArdiNeural", "tempo": 6, "nada": 0, "olah": None},
    "gadis":      {"nama": "Gadis", "suara": "id-ID-GadisNeural", "tempo": 10, "nada": 0, "olah": None},
    "syahbandar": {"nama": "Pak Syahbandar", "suara": "id-ID-ArdiNeural", "tempo": 0, "nada": -18, "olah": None},
    "mercusuar":  {"nama": "Penjaga Mercusuar", "suara": "id-ID-GadisNeural", "tempo": 2, "nada": -14, "olah": "ruang"},
    "udin":       {"nama": "Pak Udin", "suara": "id-ID-ArdiNeural", "tempo": 2, "nada": -8, "olah": None},
    "badai":      {"nama": "Si Badai", "suara": "id-ID-ArdiNeural", "tempo": -8, "nada": -34, "olah": "badai"},
    # Si Tikus Bor: suara kecil licik, nada dan formant dinaikkan (olah "tikus").
    "tikus":      {"nama": "Si Tikus Bor", "suara": "id-ID-ArdiNeural", "tempo": 4, "nada": 14, "olah": "tikus"},
}

RASA = {
    "tenang":    {"tempo": 1, "nada": -2, "keras": 0, "jeda": 1.0},
    "hangat":    {"tempo": -5, "nada": -3, "keras": -4, "jeda": 1.2},
    "serius":    {"tempo": -3, "nada": -5, "keras": 2, "jeda": 1.1},
    "tegas":     {"tempo": -2, "nada": -3, "keras": 10, "jeda": 1.0},
    "riang":     {"tempo": 8, "nada": 8, "keras": 4, "jeda": 0.8},
    "semangat":  {"tempo": 10, "nada": 6, "keras": 10, "jeda": 0.8},
    "cemas":     {"tempo": 12, "nada": 10, "keras": 2, "jeda": 0.7},
    "kaget":     {"tempo": 6, "nada": 14, "keras": 10, "jeda": 0.8},
    "heran":     {"tempo": -2, "nada": 7, "keras": 0, "jeda": 1.0},
    "jenaka":    {"tempo": 4, "nada": 5, "keras": 0, "jeda": 0.9},
    "bangga":    {"tempo": -2, "nada": 4, "keras": 8, "jeda": 1.0},
    "kecewa":    {"tempo": -10, "nada": -6, "keras": -6, "jeda": 1.2},
    "mengejek":  {"tempo": -4, "nada": 4, "keras": 8, "jeda": 0.9},
    "kesal":     {"tempo": -8, "nada": -4, "keras": 0, "jeda": 1.2},
    "bisik":     {"tempo": -6, "nada": 2, "keras": -14, "jeda": 1.1},
}

# Bab untuk pemutar (daftar isi). Urutan = urutan tampil.
BAB = [
    ("s1", "Pembuka · Laut tenang, kapal bocor", "Semua"),
    ("s2", "Babak 1 · Apa itu kecurangan", "Semua"),
    ("s3", "Babak 2 · Mengapa orang berbuat curang", "Semua"),
    ("s4", "Babak 3 · Tujuh wajah korupsi", "Semua"),
    ("s5", "Babak 4 · Membaca rembesan", "Semua"),
    ("s6", "Babak 5 · Mengapa kita diam", "Semua"),
    ("s7", "Babak 6 · Melapor dengan benar", "Semua"),
    ("s8", "Babak 7 · Cara melapor di MR Kabar", "Semua"),
    ("s9", "Babak 8 · Seberapa aman?", "Semua"),
    ("s10", "Babak 9 · Setelah lonceng berbunyi", "Semua"),
    ("s11", "Penutup · Tiga pelajaran", "Semua"),
]

N = [
    # ══ s1 · Pembuka — laut tenang, kapal bocor ═══════════════════════════
    ("s1", "ardi", "riang", "Laut setenang kaca. // Hari yang sempurna untuk berlayar!"),
    ("s1", "gadis", "cemas", "Ardi... / kakiku basah. // *Air* masuk dari bawah!"),
    ("s1", "badai", "heran", "Hei, jangan lihat aku! // Langit secerah ini, aku bahkan belum datang."),
    ("s1", "ardi", "kaget", "Lubangnya rapi. / Bulat. // Ini dibor, / dari *dalam*!"),
    ("s1", "tikus", "bisik", "Sssst. // Tidak ada yang lihat, kan?"),
    ("s1", "syahbandar", "serius", "Kapal bisa karam karena badai. Itu risiko, dan pelaut belajar membacanya."),
    ("s1", "syahbandar", "tenang", "Tapi kapal juga bisa karam di laut yang tenang, // karena seseorang diam-diam melubangi lambungnya dari dalam."),
    ("s1", "gadis", "serius", "Dan yang lebih berbahaya dari lubang itu: / awak yang melihatnya, / lalu memilih *diam*."),
    ("s1", "syahbandar", "tegas", "Di pemerintahan, lubang itu bernama *kecurangan*. // Lonceng tanda bahayanya bernama *laporan*."),
    ("s1", "gadis", "riang", "Sembilan babak, dari mengenali kecurangan sampai apa yang terjadi setelah Anda melapor lewat MR Kabar."),

    # ══ s2 · Babak 1 — Apa itu kecurangan ═════════════════════════════════
    ("s2", "gadis", "heran", "Pak, sebenarnya apa itu kecurangan?"),
    ("s2", "syahbandar", "tenang", "Kecurangan, atau fraud, adalah perbuatan yang *disengaja*, dengan tipu daya atau penyalahgunaan kepercayaan, untuk memperoleh keuntungan secara tidak sah."),
    ("s2", "gadis", "tenang", "Sengaja: pelakunya tahu. / Tipu daya: ada yang disembunyikan. / Tidak sah: ada yang diambil tanpa hak."),
    ("s2", "ardi", "heran", "Lalu, apa bedanya dengan kejadian risiko?"),
    ("s2", "syahbandar", "tenang", "Kejadian risiko terjadi tanpa niat: / banjir merendam arsip, / server mati."),
    ("s2", "badai", "jenaka", "Nah! Aku memang tidak pernah sengaja."),
    ("s2", "syahbandar", "tegas", "Kecurangan selalu punya *niat*. // Kalau badai itu risiko, lubang yang sengaja dibor itulah kecurangan."),
    ("s2", "gadis", "serius", "Salah hitung bukan kecurangan. // Tapi menyembunyikan salah hitung supaya ada yang diuntungkan, / itu lain cerita."),
    ("s2", "syahbandar", "serius", "Di halaman Lapor, keduanya punya pintu sendiri. // Laporan Kejadian Risiko wajib memakai nama Anda, lalu diteruskan ke Perangkat Daerah yang Anda pilih."),
    ("s2", "gadis", "tegas", "Jadi kalau Anda menduga ada kesengajaan, / pakai pintu *Dugaan Kecurangan*. // Pintu ini hanya dibuka penindaklanjut."),

    # ══ s3 · Babak 2 — Mengapa orang berbuat curang ════════════════════════
    ("s3", "ardi", "heran", "Kenapa orang yang tadinya jujur, / bisa berbuat curang?"),
    ("s3", "mercusuar", "tenang", "Kriminolog Donald Cressey mewawancarai para narapidana kasus penggelapan, // dan menemukan tiga hal yang hampir selalu hadir bersamaan."),
    ("s3", "mercusuar", "tenang", "*Tekanan*: utang, gaya hidup, atau target yang tidak masuk akal. // *Kesempatan*: pengawasan longgar, / satu orang memegang semua kunci."),
    ("s3", "mercusuar", "serius", "Dan *rasionalisasi*: / cara pelaku membenarkan dirinya sendiri."),
    ("s3", "tikus", "jenaka", "Cuma pinjam. / Nanti dikembalikan."),
    ("s3", "tikus", "mengejek", "Semua juga begitu."),
    ("s3", "tikus", "jenaka", "Ini kan cuma uang terima kasih."),
    ("s3", "syahbandar", "tegas", "Kalimat paling berbahaya di sebuah kantor, / mungkin hanya dua kata: // *sudah biasa*."),
    ("s3", "gadis", "heran", "Dari tiga sisi itu, / mana yang bisa kita tutup?"),
    ("s3", "mercusuar", "tegas", "*Kesempatan*. // Dan kesempatan paling sempit ketika pelaku tahu: / ada yang melihat, // dan yang melihat berani bicara."),
    ("s3", "tikus", "kaget", "Eh?! // Ada yang melihat?"),

    # ══ s4 · Babak 3 — Tujuh wajah korupsi ═════════════════════════════════
    ("s4", "syahbandar", "serius", "Kecurangan yang paling serius di pemerintahan adalah korupsi. // Puluhan pasal dalam undang-undang tindak pidana korupsi dikelompokkan menjadi tujuh bentuk."),
    ("s4", "gadis", "tenang", "Satu, kerugian keuangan negara: / volume dikurangi tapi dibayar penuh, / harga digelembungkan, / kegiatan fiktif."),
    ("s4", "ardi", "tenang", "Dua, suap-menyuap: / memberi atau menerima sesuatu, supaya keputusan berpihak."),
    ("s4", "gadis", "tenang", "Tiga, penggelapan dalam jabatan: / uang atau barang yang dipercayakan, dipakai sendiri, / lalu catatannya dipalsukan."),
    ("s4", "ardi", "serius", "Empat, pemerasan: / layanan yang seharusnya gratis, tapi dimintai bayaran."),
    ("s4", "gadis", "serius", "Lima, perbuatan curang: / pemborong atau pengawas sengaja mengurangi mutu, / sehingga bangunan membahayakan."),
    ("s4", "ardi", "tenang", "Enam, benturan kepentingan dalam pengadaan: / pejabat yang ditugasi mengurus pengadaan, / tapi ikut bermain di dalamnya."),
    ("s4", "gadis", "tegas", "Tujuh, gratifikasi: / hadiah yang diterima karena jabatan, / sekalipun dibungkus ucapan terima kasih."),
    ("s4", "syahbandar", "tegas", "Gratifikasi wajib dilaporkan ke KPK paling lambat *tiga puluh hari kerja*. // Kalau tidak, ia dapat dianggap suap."),
    ("s4", "ardi", "cemas", "Banyak sekali. / Harus dihafal semua, Pak?"),
    ("s4", "syahbandar", "jenaka", "Tidak perlu. // Di formulir laporan, ketujuhnya tersedia sebagai pilihan."),

    # ══ s5 · Babak 4 — Membaca rembesan ════════════════════════════════════
    ("s5", "syahbandar", "tenang", "Kecurangan jarang terlihat langsung. // Yang terlihat biasanya *rembesannya*."),
    ("s5", "gadis", "tenang", "Pekerjaan selesai di atas kertas, / tapi tidak di lapangan."),
    ("s5", "ardi", "tenang", "Harga jauh di atas pasaran. / Pemenang yang itu-itu saja."),
    ("s5", "gadis", "serius", "Pungutan tanpa kuitansi. // Pegawai yang tak pernah mau cuti, / dan tak membiarkan siapa pun menyentuh pekerjaannya."),
    ("s5", "mercusuar", "serius", "Dan gaya hidup yang jauh melampaui penghasilan. // Menurut laporan ACFE tahun 2026, inilah tanda yang paling sering muncul."),
    ("s5", "mercusuar", "tenang", "84 persen pelaku sudah menunjukkan setidaknya satu tanda, / sebelum akhirnya ketahuan."),
    ("s5", "syahbandar", "tenang", "KPK juga memetakan area rawan di pemerintah daerah, antara lain / penganggaran, / pengadaan barang dan jasa, / perizinan, / manajemen ASN, / dan aset daerah."),
    ("s5", "gadis", "tegas", "Satu tanda belum tentu kecurangan. // Tapi tanda yang Anda saksikan sendiri, / *layak dilaporkan*."),

    # ══ s6 · Babak 5 — Mengapa kita diam ═══════════════════════════════════
    ("s6", "syahbandar", "tenang", "Kalau tandanya terlihat, kenapa jarang dilaporkan? // Biasanya, karena lima alasan ini."),
    ("s6", "ardi", "cemas", "Takut dibalas."),
    ("s6", "gadis", "hangat", "Wajar. / Karena itu, Anda boleh melapor *tanpa nama*."),
    ("s6", "ardi", "cemas", "Sungkan. Dia atasan saya."),
    ("s6", "gadis", "tenang", "Laporan ini tidak bisa dibuka akun Perangkat Daerah mana pun, / termasuk akun kantor tempat Anda bekerja."),
    ("s6", "ardi", "heran", "Saya belum punya bukti."),
    ("s6", "gadis", "tenang", "Anda pelapor, bukan penyidik. // Sampaikan yang Anda ketahui. Membuktikannya, tugas pemeriksa."),
    ("s6", "ardi", "kecewa", "Percuma. Tidak akan ditindaklanjuti."),
    ("s6", "gadis", "tenang", "Setiap laporan punya nomor tiket, / dan status yang bisa Anda pantau sendiri."),
    ("s6", "ardi", "kesal", "Bukan urusan saya."),
    ("s6", "syahbandar", "hangat", "Uang yang hilang itu uang jalan, / sekolah, / dan puskesmas, / milik Anda sendiri."),
    ("s6", "mercusuar", "serius", "Padahal, diam itu *mahal*. // Laporan ACFE tahun 2026 mempelajari 2.402 kasus kecurangan di 143 negara."),
    ("s6", "mercusuar", "tegas", "43 persen terungkap karena ada yang *melapor*, // jauh melampaui audit."),
    ("s6", "gadis", "tenang", "Dan lebih dari separuh laporan itu datang dari pegawai sendiri."),
    ("s6", "syahbandar", "serius", "Umumnya, kecurangan berjalan dua belas bulan sebelum terbongkar. // Makin lama dibiarkan, / makin besar kerugiannya."),

    # ══ s7 · Babak 6 — Melapor dengan benar ════════════════════════════════
    ("s7", "udin", "heran", "Pak, kemarin saya dimintai uang di loket. // Bagaimana melaporkannya dengan benar?"),
    ("s7", "syahbandar", "tenang", "Mulailah dari fakta, Pak Udin, / bukan kesimpulan. // Jangan tulis: kantor itu korup."),
    ("s7", "gadis", "tenang", "Tapi tulis: Senin lalu, petugas loket meminta lima puluh ribu rupiah untuk surat yang seharusnya gratis, / tanpa kuitansi."),
    ("s7", "syahbandar", "tenang", "Formulir menuntun Anda dengan lima pertanyaan: / apa, / di mana, / kapan, / siapa, / dan bagaimana."),
    ("s7", "gadis", "tenang", "Untuk siapa, jabatan atau peran lebih menolong daripada nama. // Sebutkan juga bukti yang Anda punya."),
    ("s7", "syahbandar", "serius", "Lalu, ada empat larangan."),
    ("s7", "ardi", "tegas", "Jangan menyelidiki sendiri, / apalagi menjebak. // Jangan mengambil dokumen yang bukan hak Anda."),
    ("s7", "gadis", "tegas", "Jangan memviralkan dulu di media sosial. // Bukti bisa keburu dihilangkan, / dan tuduhan di ruang publik bisa berbalik menjerat Anda."),
    ("s7", "syahbandar", "tegas", "Dan jangan pernah *mengarang*. // Laporan palsu merugikan orang yang tidak bersalah, / dan bisa dipidana."),
    ("s7", "mercusuar", "hangat", "Satu lagi bila Anda anonim: / detail yang hanya Anda ketahui bisa menunjuk balik ke diri Anda. // Tulis yang perlu diperiksa, / timbang sisanya."),

    # ══ s8 · Babak 7 — Cara melapor di MR Kabar ════════════════════════════
    ("s8", "udin", "semangat", "Baik. Sekarang, / bagaimana caranya?"),
    ("s8", "gadis", "riang", "Pindai kode QR Lapor dengan kamera ponsel. // Halaman Lapor langsung terbuka, / tanpa perlu membuat akun."),
    ("s8", "gadis", "tenang", "Pilih tab Dugaan Kecurangan, / lalu tentukan identitas Anda."),
    ("s8", "syahbandar", "tenang", "Terbuka: nama dan kontak tersimpan. // Anonim tetapi bisa dihubungi: nama tidak disimpan, kontak hanya terbaca penindaklanjut. // Anonim penuh: keduanya tidak disimpan sama sekali."),
    ("s8", "gadis", "tenang", "Ceritakan kejadiannya lewat lima pertanyaan tadi. // Hanya yang pertama wajib diisi."),
    ("s8", "syahbandar", "tenang", "Bila tahu, lengkapi keterangan tambahan: / Perangkat Daerah, / tahapan proses, / dugaan bentuk kecurangan, / dan perkiraan kerugiannya."),
    ("s8", "gadis", "tenang", "Lampirkan bukti bila ada: / foto atau PDF, paling banyak lima berkas."),
    ("s8", "udin", "tenang", "Lalu, saya tekan Lapor Dugaan Kecurangan."),
    ("s8", "gadis", "tegas", "Layar menampilkan nomor tiket dan kode akses. // Catat keduanya sekarang juga. / Kode akses hanya muncul *sekali*."),

    # ══ s9 · Babak 8 — Seberapa aman? ══════════════════════════════════════
    ("s9", "udin", "cemas", "Tapi, Pak. / Seberapa aman saya?"),
    ("s9", "syahbandar", "tenang", "Pada mode anonim, nama Anda tidak disimpan. // Bukan disembunyikan: / server *membuangnya*, sekalipun ikut terkirim."),
    ("s9", "gadis", "tenang", "Foto dibersihkan dari data tersembunyi: / lokasi pengambilan, / jenis ponsel, / dan waktu pemotretan."),
    ("s9", "gadis", "serius", "Tapi PDF tidak bisa dibersihkan, / dan sering memuat nama penyusunnya. // Bila khawatir, kirim tangkapan layarnya sebagai gambar."),
    ("s9", "mercusuar", "tenang", "Bukti disimpan di penyimpanan tertutup. // Kode akses pun tidak disimpan apa adanya: tak seorang pun bisa membacanya, / termasuk Inspektorat."),
    ("s9", "mercusuar", "serius", "Karena itu, / kalau hilang, / tidak bisa dipulihkan."),
    ("s9", "ardi", "heran", "Bagaimana kalau perkaranya sampai ke penegak hukum?"),
    ("s9", "syahbandar", "serius", "Undang-Undang Nomor 31 Tahun 2014 tentang Perlindungan Saksi dan Korban menyatakan: / pelapor tidak dapat dituntut, / pidana maupun perdata, / atas laporannya. // LPSK pun dapat memberi perlindungan."),
    ("s9", "syahbandar", "tegas", "Syaratnya satu: / *iktikad baik*. // Perlindungan itu untuk yang jujur, / bukan untuk yang memfitnah."),

    # ══ s10 · Babak 9 — Setelah lonceng berbunyi ═══════════════════════════
    ("s10", "ardi", "heran", "Lalu, apa yang terjadi setelah tombol ditekan?"),
    ("s10", "mercusuar", "tenang", "Laporan Anda ditelaah. // Statusnya bergerak dari Baru, / Diverifikasi, / Ditindaklanjuti, / sampai Selesai."),
    ("s10", "mercusuar", "tenang", "Bila perlu keterangan, penindaklanjut menulis pertanyaan di tiket Anda."),
    ("s10", "gadis", "tenang", "Buka tab Cek Status Laporan, masukkan nomor tiket dan kode akses, / lalu jawab. // Bukti tambahan pun bisa dilampirkan."),
    ("s10", "udin", "hangat", "Tanpa saya pernah menyebut siapa diri saya."),
    ("s10", "syahbandar", "serius", "Bersabarlah. // Pemeriksaan butuh waktu, tidak setiap dugaan terbukti, // dan yang dilaporkan berhak atas asas praduga tak bersalah."),
    ("s10", "syahbandar", "hangat", "Tapi laporan yang belum terbukti pun berguna: / ia menunjukkan *celah*. // Di MR Kabar, celah itu dapat dicatat sebagai risiko kecurangan, / lalu ditutup."),

    # ══ s11 · Penutup — Tiga pelajaran ════════════════════════════════════
    ("s11", "tikus", "kesal", "Huh! Kalau lonceng terus berbunyi, / aku cari kapal lain saja!"),
    ("s11", "gadis", "hangat", "Jadi, apa yang kita bawa pulang?"),
    ("s11", "syahbandar", "serius", "Pertama. Kecurangan butuh kesempatan. // Pengawasan, / dan keberanian bicara, / menutupnya."),
    ("s11", "gadis", "tenang", "Kedua. Diam tidak pernah netral. // Diam adalah kesempatan terbesar bagi kecurangan."),
    ("s11", "ardi", "tegas", "Ketiga. Laporkan fakta, bukan prasangka. // Dengan iktikad baik, / dan dengan hati-hati."),
    ("s11", "mercusuar", "tenang", "Aceh Barat telah memiliki Peraturan Bupati Nomor 6 Tahun 2025 tentang Pengendalian Kecurangan, dengan prinsip *toleransi nol*. // Berlaku dari perangkat daerah, BUMD, BLUD, / sampai pemerintahan gampong."),
    ("s11", "syahbandar", "tegas", "Tapi toleransi nol hanya bermakna, / bila yang melihat, / tidak memilih diam."),
    ("s11", "syahbandar", "tenang", "Video ini disusun Inspektorat Kabupaten Aceh Barat sebagai bahan edukasi pencegahan kecurangan."),
    ("s11", "syahbandar", "hangat", "Laut tidak selalu tenang. /// Tapi kapal yang awaknya berani membunyikan lonceng, // selalu punya kesempatan untuk pulang."),
    ("s11", "gadis", "bangga", "MR Kabar. // Risiko TerKabar, Daerah Terjaga."),
    ("s11", "ardi", "tenang", "Copyright © 2026, System Architecture & Development by Nurhikmat Muhammad, Inspektorat Aceh Barat."),
]

# Durasi. Bila audio/durasi.json cocok dengan naskah (suara.py sudah
# dijalankan), durasi dihitung dari panjang suara sebenarnya; kalau belum,
# diperkirakan dari tempo bicara v7 (2,0 kata/dtk).
KATA_PER_DETIK = 2.0
JEDA = {"/": 0.2, "//": 0.6, "///": 1.1}
JEDA_GANTI_BABAK = 4.1 + 2.6         # kartu babak + jeda visual + kartu ingat
SELINGAN = {"s1": 7.5, "s11": 15.0}  # lubang, judul film; tikus kabur + logo + kredit


def jeda_giliran(sebelum, sesudah) -> float:
    """Irama percakapan: rapat saat bersahutan cepat, longgar saat berganti
    gagasan, sedikit lebih panjang bila tokoh yang sama melanjutkan."""
    if sebelum["tokoh"] == sesudah["tokoh"]:
        return 0.55
    cepat = {"cemas", "kaget", "riang", "semangat", "mengejek", "jenaka"}
    if sesudah["rasa"] in cepat or len(sesudah["display"].split()) <= 6:
        return 0.24
    return 0.40


def bersih(s: str) -> str:
    """Kalimat untuk subtitle: markah jeda & tekanan dibuang."""
    s = s.replace("*", "")
    s = re.sub(r"\s*/{1,3}\s*", " ", s)
    return re.sub(r"\s+", " ", s).strip()


def ke_tts(s: str) -> str:
    for asli, fonetik in RESPELL:
        s = re.sub(rf"(?<![\w-]){re.escape(asli)}(?![\w-])", fonetik, s)
    return s


def perkiraan(tokoh: str, rasa: str, kal: str) -> float:
    tempo = 1 + (TOKOH[tokoh]["tempo"] + RASA[rasa]["tempo"]) / 100
    kata = len(bersih(kal).split())
    bicara = kata / (KATA_PER_DETIK * tempo / 1.05)
    jeda = sum(JEDA[m] for m in re.findall(r"/{1,3}", kal)) * RASA[rasa]["jeda"]
    jeda += 0.12 * kal.count("*") / 2
    return bicara + jeda


def main():
    lines = []
    for i, (babak, tokoh, rasa, kal) in enumerate(N, start=1):
        assert tokoh in TOKOH, tokoh
        assert rasa in RASA, rasa
        assert kal.count("*") % 2 == 0, kal
        lines.append({
            "id": i,
            "scene": babak,
            "tokoh": tokoh,
            "rasa": rasa,
            "markah": kal,
            "display": bersih(kal),
            "text": ke_tts(kal),
        })
    with open(os.path.join(DIR, "lines.json"), "w", encoding="utf-8", newline="\n") as f:
        json.dump(lines, f, ensure_ascii=False, indent=1)
    with open(os.path.join(DIR, "chapters_naskah.json"), "w", encoding="utf-8", newline="\n") as f:
        json.dump([{"id": s, "judul": j, "sasaran": sa} for s, j, sa in BAB], f, ensure_ascii=False, indent=1)

    adegan = []
    for l in lines:
        if not adegan or adegan[-1] != l["scene"]:
            adegan.append(l["scene"])
    assert adegan == [b[0] for b in BAB], adegan

    terukur = {}
    dur_path = os.path.join(DIR, "audio", "durasi.json")
    if os.path.exists(dur_path):
        with open(dur_path, encoding="utf-8") as f:
            D = json.load(f)
        for l in lines:
            v = D.get(str(l["id"]))
            try:
                k = json.loads(v["kunci"]) if v else None
            except (ValueError, TypeError):
                k = None
            if k and k[1:] == [TOKOH[l["tokoh"]], RASA[l["rasa"]], l["markah"]]:
                terukur[l["id"]] = v["detik"]
    lengkap = len(terukur) == len(lines)

    total = 0.0
    ringkas = []
    for s, judul, _ in BAB:
        baris = [l for l in lines if l["scene"] == s]
        dur = sum(terukur[l["id"]] if lengkap else perkiraan(l["tokoh"], l["rasa"], l["markah"]) for l in baris)
        dur += sum(jeda_giliran(baris[i - 1], baris[i]) for i in range(1, len(baris)))
        dur += (JEDA_GANTI_BABAK if s not in ("s1", "s11") else 4.1) + SELINGAN.get(s, 0)
        kata = sum(len(l["display"].split()) for l in baris)
        total += dur
        ringkas.append({"id": s, "judul": judul, "kalimat": len(baris), "kata": kata, "detik": round(dur)})
    sumber = "terukur" if lengkap else "perkiraan"
    with open(os.path.join(DIR, "perkiraan_durasi.json"), "w", encoding="utf-8", newline="\n") as f:
        json.dump({"sumber": sumber, "total_detik": round(total), "babak": ringkas}, f, ensure_ascii=False, indent=1)
    kata = sum(len(l["display"].split()) for l in lines)
    for r in ringkas:
        print(f"{r['id']:>4} {r['kalimat']:>3} kal {r['kata']:>4} kata ~{r['detik'] // 60}:{r['detik'] % 60:02d}  {r['judul']}")
    print(f"{len(lines)} kalimat, {kata} kata, {sumber} {int(total) // 60}:{int(total) % 60:02d}")


if __name__ == "__main__":
    main()

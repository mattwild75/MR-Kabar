"""Menyusun data awal "Isu, Masalah & Kejadian" untuk I_a KRS Pemda, II_a KRS PD, dan III_a KRO PD.

Keluaran: database/seeders/data/isu_risiko.php (dibaca IsuRisikoSeeder).

Masukan (folder kerja kajian MR Kabar Perfectioning, tidak masuk repo), lewat argumen:
  <kerja>/bangun/analisis4.json   isu_longlist: 46 isu daftar panjang RPJMD V13 Bab II (dengan skor
                                 dan tanda lolos ambang isu strategis)
  <kerja>/renstra_masalah.json    butir permasalahan Renstra 2025-2029 per berkas OPD (diurai otomatis,
                                 dibersihkan di sini)
  <kerja>/media.json              kejadian 2025-2026 yang diberitakan, sudah dipetakan ke OPD, tanpa
                                 nama orang

Butir P-Renja 2026 (isu operasional tingkat kegiatan) dikurasi dengan tangan dari Bab II subbab
"Isu-isu Penting Penyelenggaraan Tugas dan Fungsi" tiap P-Renja dan ditulis di RENJA di bawah.

    python -I scripts/isu_risiko/susun_isu.py <folder kerja Perfectioning>
"""
import json
import os
import re
import sys

KERJA = sys.argv[1]
D = os.path.dirname(os.path.abspath(__file__))
KELUAR = os.path.join(D, '..', '..', 'database', 'seeders', 'data', 'isu_risiko.php')

# ------------------------------------------------------------------ nama OPD resmi dari singkatan berkas
OPD = {
    'BPKD': 'BADAN PENGELOLAAN KEUANGAN DAERAH', 'DPTPH': 'DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA',
    'DISPARPORA': 'DINAS PARIWISATA PEMUDA DAN OLAHRAGA', 'BKPSDM': 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
    'DINKES': 'DINAS KESEHATAN', 'DINAS PERKIM': 'DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN',
    'DINAS PENDIDIKAN DAYAH': 'DINAS PENDIDIKAN DAYAH', 'DINAS DAYAH': 'DINAS PENDIDIKAN DAYAH', 'DINAS SOSIAL': 'DINAS SOSIAL',
    'DINAS PANGAN': 'DINAS PANGAN', 'DPMG': 'DINAS PEMBERDAYAAN MASYARAKAT DAN GAMPONG',
    'DISTRANAKER': 'DINAS TRANSMIGRASI DAN TENAGA KERJA', 'SEKRETARIAT DAERAH': 'SEKRETARIAT DAERAH', 'SETDAKAB': 'SEKRETARIAT DAERAH',
    'DISDUKCAPIL': 'DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL', 'SEKRETARIAT DPRK': 'SEKRETARIAT DPRK',
    'BAPPEDA': 'BADAN PERENCANAAN PEMBANGUNAN DAERAH', 'INSPEKTORAT': 'INSPEKTORAT',
    'DINAS PUPR': 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG', 'PUPR': 'DINAS PEKERJAAN UMUM DAN PENATAAN RUANG',
    'DPMPTSP': 'DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU', 'RSUD CUT NYAK DHIEN MEULABOH': 'BLUD RSUD CUT NYAK DHIEN',
    'DP3AKB': 'DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA', 'DKP': 'DINAS KELAUTAN DAN PERIKANAN',
    'DISPUSIP': 'DINAS PERPUSTAKAAN DAN KEARSIPAN', 'DINAS PERTANAHAN': 'DINAS PERTANAHAN',
    'MPU': 'SEKRETARIAT MAJELIS PEMUSYAWARATAN ULAMA', 'MPD': 'SEKRETARIAT MAJELIS PENDIDIKAN DAERAH',
    'DISKOMINSA': 'DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN', 'DISDIKBUD': 'DINAS PENDIDIKAN DAN KEBUDAYAAN',
    'DISBUNNAK': 'DINAS PERKEBUNAN DAN PETERNAKAN', 'SATPOL PP & WH': 'SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH',
    'DINAS PERHUBUNGAN': 'DINAS PERHUBUNGAN', 'DSI': 'DINAS SYARIAT ISLAM', 'BAKESBANGPOL': 'BADAN KESATUAN BANGSA DAN POLITIK',
    'KESBANGPOL': 'BADAN KESATUAN BANGSA DAN POLITIK', 'MAA': 'SEKRETARIAT MAJELIS ADAT ACEH', 'DLH': 'DINAS LINGKUNGAN HIDUP',
    'BPBD': 'BADAN PENANGGULANGAN BENCANA DAERAH',
    'DPPKUKM': 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH',
    'BAITUL MAL KABUPATEN': 'SEKRETARIAT BAITUL MAL KABUPATEN',
}


def opd_dari_berkas(nama):
    inti = re.sub(r'^\d+\.\s*(RENSTRA|RENTRA)\s+', '', nama)
    inti = re.sub(r'\s+(TAHUN\s+)?\d{4}.*$', '', inti).strip()
    if inti.startswith('KEC. '):
        return 'KECAMATAN ' + inti[5:].strip()
    if inti in OPD:
        return OPD[inti]
    raise SystemExit(f'Nama OPD tidak dikenal: {nama!r} -> {inti!r}')


# ------------------------------------------------------------------ pembersih butir teks
MASALAH = re.compile(r'(?i)\b(belum|kurang|kurangnya|rendah|rendahnya|terbatas|terbatasnya|keterbatasan|masih|minim|minimnya|'
                     r'lemah|lemahnya|tinggi|tingginya|menurun|lambat|keterlambatan|rusak|rawan|ketidak\w+|kendala|hambatan|'
                     r'tidak|banyak|banyaknya|sulit|ancaman|konflik|sengketa)\b')
SAMPAH = re.compile(r'(?i)rencana strategis|hal\.?\s*[ivx]+\s*-|renstra\s+\w+\s+tahun|bab\s+[ivx]+|tabel\s+\d|sebagai berikut|'
                    r'antara lain:?$|^permasalahan|^isu|berdasarkan hasil identifikasi|dapat dilihat|^dan\b|^yang\b|^ini\b|^\W')


def rapikan(t):
    t = re.sub(r'[•●▪➢]', ' ', t)
    t = re.sub(r'\s+', ' ', t).strip(' ;,.-')
    t = re.sub(r'\s+\d+\.?$', '', t)
    t = re.sub(r'^[A-Za-z]\s+(?=[A-Z])', '', t)         # huruf yatim dari penomoran ("r Kinerja ...")
    t = re.sub(r'[;,]?\s+(dan|atau)$', '', t).strip(' ;,.-')
    return t[:1].upper() + t[1:] if t else t


def layak(t):
    return 25 <= len(t) <= 300 and MASALAH.search(t) and not SAMPAH.search(t) and not re.match(r'^[a-z]', t)


# ------------------------------------------------------------------ butir P-Renja 2026 (kurasi tangan)
# Isu operasional tingkat kegiatan, dari subbab "Isu-isu Penting Penyelenggaraan Tugas dan Fungsi".
# [opd, halaman PDF, uraian]. P-Renja Setdakab dan BPKD berupa pindaian, P-Renja Perkim tidak memuat
# uraian isu; ketiganya belum punya butir di sini.
RENJA = [
    ('DP3AKB', 45, 'Pelaksanaan perencanaan dan anggaran belum sesuai jadwal yang ditetapkan'),
    ('DP3AKB', 45, 'Pengelolaan dan pemanfaatan data serta teknologi informasi untuk pengendalian dan pelayanan indikator belum optimal'),
    ('DP3AKB', 45, 'Standar Operasional Prosedur (SOP) di DP3AKB belum lengkap'),
    ('DP3AKB', 45, 'Koordinasi, integrasi, dan sinkronisasi pelaksanaan program dan kegiatan dengan pemangku kepentingan masih kurang'),
    ('DP3AKB', 45, 'Jumlah tenaga lini lapangan (PLKB) sangat kurang dibandingkan jumlah gampong'),
    ('DP3AKB', 46, 'Kasus kekerasan terhadap perempuan dan anak meningkat'),
    ('DP3AKB', 46, 'Kesertaan ber-KB rendah, terutama KB pasca persalinan, dan kesertaan pria dalam pemakaian kontrasepsi rendah'),
    ('DP3AKB', 46, 'Forum Group Diskusi kekerasan terhadap perempuan dan anak belum merata di setiap kecamatan'),
    ('PUPR', 40, 'Anggaran belum memadai sehingga sebagian kegiatan dan subkegiatan tidak dapat dilaksanakan'),
    ('PUPR', 40, 'Sebagian target belum tercapai karena pekerjaan fisik masih dalam tahap pelaksanaan menjelang akhir tahun'),
    ('DISDUKCAPIL', 33, 'Masih ada penduduk yang belum memiliki atau belum memutakhirkan dokumen kependudukan'),
    ('DISDUKCAPIL', 33, 'Kondisi geografis dan aksesibilitas beberapa wilayah menghambat penduduk memperoleh pelayanan'),
    ('DISDUKCAPIL', 33, 'Kualitas jaringan dan sarana teknologi informasi pelayanan belum merata'),
    ('DISDUKCAPIL', 33, 'Pemanfaatan data kependudukan lintas sektor belum kuat'),
    ('DISPARPORA', 38, 'Belum tersedia perencanaan komprehensif sebagai dasar pengembangan pariwisata, kepemudaan, dan olahraga'),
    ('DISPARPORA', 38, 'Pembangunan dan penggunaan sarana dan prasarana olahraga belum optimal'),
    ('DISPARPORA', 38, 'Pengelolaan data dan teknologi informasi bidang pariwisata, pemuda, dan olahraga belum tersedia'),
    ('DISPARPORA', 38, 'SOP bidang pariwisata, pemuda, dan olahraga belum tersedia'),
    ('DISPARPORA', 38, 'Infrastruktur dan fasilitas wisata kurang mendukung'),
    ('DINAS PANGAN', 32, 'Harga dan pasokan pangan strategis berfluktuasi karena ketergantungan pasokan dari luar daerah dan tingginya biaya distribusi'),
    ('DINAS PANGAN', 32, 'Edukasi konsumsi pangan Beragam, Bergizi, Seimbang dan Aman (B2SA) dan inovasi pengolahan pangan lokal masih terbatas'),
    ('DINAS PANGAN', 33, 'Data terkini untuk deteksi dini kerawanan pangan masih terbatas, dan akses pangan belum merata'),
    ('DINAS PANGAN', 33, 'Kapasitas cadangan pangan pemerintah daerah dan sarana penyimpanannya terbatas'),
    ('DINAS PANGAN', 33, 'Penerapan praktik keamanan pangan segar asal tumbuhan serta pengawasan dan pembinaannya masih terbatas'),
    ('DINAS PERTANAHAN', 11, 'Jumlah bidang tanah yang terdaftar masih rendah'),
    ('DINAS PERTANAHAN', 11, 'Kasus pertanahan akibat sengketa dan konflik masih banyak'),
    ('DINAS PERTANAHAN', 11, 'Sumber daya manusia bidang pertanahan kurang'),
    ('DINAS PERHUBUNGAN', 9, 'Kesadaran masyarakat terhadap peraturan lalu lintas masih kurang'),
    ('DINAS PERHUBUNGAN', 9, 'Anggaran pelaksanaan program dan kegiatan masih kurang'),
    ('DINAS PERHUBUNGAN', 9, 'Kualitas SDM masih kurang dan pemenuhan sarana dan prasarana perhubungan belum sepenuhnya terlaksana'),
    ('DPMPTSP', 9, 'Masih ada persepsi negatif terhadap pelayanan PTSP'),
    ('DPMPTSP', 9, 'Fasilitas pelayanan belum memadai untuk meningkatkan kualitas pelayanan publik'),
    ('DPMPTSP', 9, 'Regulasi perizinan pusat dan daerah masih tumpang tindih'),
    ('DPMPTSP', 9, 'Fungsi tim teknis dan forum pelayanan terpadu satu pintu belum optimal'),
    ('DPMPTSP', 22, 'Transisi struktur kelembagaan PTSP belum berjalan optimal'),
    ('KESBANGPOL', 27, 'Arus disinformasi dan hoaks di media sosial meningkat dan berpotensi memicu polarisasi masyarakat'),
    ('KESBANGPOL', 27, 'Pengawasan lapangan terhadap warga asing, tenaga kerja asing, dan ormas asing perlu ditingkatkan seiring meningkatnya mobilitas'),
    ('KESBANGPOL', 27, 'Kuantitas dan kapasitas teknis SDM di bidang analisis intelijen keamanan, penanganan konflik, dan mediasi masih rendah'),
    ('KESBANGPOL', 27, 'Pemutakhiran database ormas, LSM, yayasan, dan potensi konflik rumah ibadah belum optimal'),
    ('KESBANGPOL', 28, 'Anggaran dan sarana pemantauan lapangan untuk deteksi dini gangguan ketenteraman di wilayah perbatasan belum memadai'),
    ('MPU', 35, 'Penyusunan dan sosialisasi pedoman keagamaan untuk menjawab persoalan umat dan isu kontemporer perlu ditingkatkan'),
    ('MPU', 35, 'Kapasitas SDM dan sarana prasarana aparatur Sekretariat MPU belum mendukung pelayanan secara optimal'),
    ('DISTRANAKER', 28, 'Pemanfaatan bursa kerja digital (SIAPkerja) dan job fair untuk penyerapan pencari kerja terdaftar belum maksimal'),
    ('DISTRANAKER', 28, 'Anggaran operasional, peralatan praktikum, dan jumlah instruktur pelatihan kerja masih terbatas'),
    ('DISTRANAKER', 28, 'Pembentukan dan peran LKS Bipartit di perusahaan belum optimal untuk mencegah perselisihan hubungan industrial'),
    ('DISTRANAKER', 29, 'Masih ada perusahaan yang belum memenuhi kewajiban Peraturan Perusahaan, Perjanjian Kerja Bersama, dan wajib lapor ketenagakerjaan'),
    ('DISTRANAKER', 29, 'Anggaran pemeliharaan infrastruktur satuan permukiman transmigrasi terbatas'),
    ('BKPSDM', 21, 'Sarana dan prasarana gedung BKPSDM belum memenuhi persyaratan akreditasi lembaga pelatihan'),
    ('BKPSDM', 21, 'Koordinasi antar SKPK lemah sehingga pelatihan dilaksanakan di masing-masing SKPK tanpa memakai fasilitas BKPSDM'),
    ('DINAS DAYAH', 13, 'Kualitas tenaga pengajar dayah masih minim'),
    ('DINAS DAYAH', 13, 'Banyak dayah belum mandiri secara ekonomi dan masih bergantung kepada pemerintah daerah'),
    ('DINAS DAYAH', 13, 'Pelaksanaan kurikulum di dayah belum optimal'),
    ('DSI', 13, 'Kemampuan masyarakat membaca dan menghafal Al-Quran masih rendah'),
    ('DSI', 13, 'Pelaksanaan kegiatan syariat Islam belum optimal'),
    ('DPPKUKM', 55, 'Belum ada payung hukum untuk pengawasan dan pengendalian'),
    ('DPPKUKM', 55, 'Sumber daya manusia serta sarana dan prasarana terbatas'),
    ('DPPKUKM', 55, 'Pemanfaatan fasilitas akses permodalan untuk koperasi dan usaha mikro belum optimal'),
    ('DPPKUKM', 55, 'Belum ada kawasan akses pasar bagi pelaku UMKM'),
    ('DPPKUKM', 55, 'Kerja sama antardaerah untuk menjaga rantai pasok bahan pokok dan stabilitas harga belum optimal'),
    ('MPD', 28, 'Kualitas dan kompetensi SDM untuk administrasi, perencanaan, dan evaluasi program pendidikan masih terbatas'),
    ('MPD', 28, 'Koordinasi lintas sektor dengan perangkat daerah dan satuan pendidikan belum optimal'),
    ('MPD', 28, 'Anggaran serta sarana dan prasarana Sekretariat MPD terbatas'),
    ('BAITUL MAL KABUPATEN', 20, 'Pengumpulan ZIS dari muzaki yang telah mencapai nisab belum optimal'),
    ('BAITUL MAL KABUPATEN', 20, 'Penerima bantuan modal usaha dari dana ZIS belum memanfaatkannya untuk meningkatkan ekonomi'),
    ('BAITUL MAL KABUPATEN', 20, 'Pendataan dan identifikasi calon penerima ZIS di setiap gampong belum optimal'),
    ('INSPEKTORAT', 23, 'Struktur pagu didominasi belanja pegawai (81,1%), sedangkan program pengawasan dan pendampingan hanya 7,9%'),
    ('INSPEKTORAT', 23, 'Subkegiatan Pengawasan Keuangan Pemerintah Daerah hanya beralokasi Rp1,2 juta untuk target 49 laporan hasil pengawasan'),
    ('INSPEKTORAT', 23, 'Jumlah dan kompetensi SDM pengawasan belum sebanding dengan luas objek pengawasan (SKPK, gampong, dan pengawasan dengan tujuan tertentu)'),
    ('INSPEKTORAT', 23, 'Prakiraan maju 2027 untuk pengawasan dengan tujuan tertentu, pencegahan korupsi, dan penegakan integritas masih bernilai nol'),
    ('INSPEKTORAT', 23, 'Tindak lanjut rekomendasi hasil pemeriksaan BPK dan APIP belum tuntas, dan maturitas SPIP pada SKPK belum merata'),
    ('DISDIKBUD', 42, 'Sarana dan prasarana sekolah (ruang kelas, laboratorium, perpustakaan) belum memadai'),
    ('DISDIKBUD', 42, 'Tenaga ASN di lingkungan dinas kurang sehingga beban kerja pegawai tinggi'),
    ('DISDIKBUD', 42, 'Distribusi pendidik dan tenaga kependidikan antarsekolah tidak seimbang'),
    ('DISDIKBUD', 42, 'Pemberdayaan masyarakat dalam mendukung pendidikan belum optimal'),
    ('DPMG', 16, 'Kapasitas teknis aparatur gampong dalam pemerintahan, administrasi, dan pelayanan publik belum merata'),
    ('DPMG', 16, 'Sarana dan prasarana perkantoran pemerintahan gampong masih terbatas'),
    ('DPMG', 16, 'Fungsi Pos Pelayanan Teknologi Tepat Guna (Posyantekdes) belum berjalan maksimal'),
    ('DPMG', 16, 'Pendataan potensi sumber daya alam gampong untuk ekonomi perdesaan belum terkoordinasi'),
    ('DPMG', 39, 'Partisipasi masyarakat, aparatur gampong, dan pengelola BUMG dalam perencanaan dan pengawasan pembangunan gampong masih perlu ditingkatkan'),
    ('DISBUNNAK', 31, 'Produksi komoditas perkebunan strategis (kelapa sawit, kelapa dalam, pinang) hanya 40-80% dari target 2026'),
    ('DISBUNNAK', 31, 'Realisasi cakupan bina kelompok tani perkebunan 0%'),
    ('DISBUNNAK', 31, 'Pembinaan dan pengawasan usaha perkebunan besar baru 71,43% dari target'),
    ('DINKES', 63, 'Kasus stunting berisiko masih tinggi dan Dinas Kesehatan belum punya alokasi anggaran khusus stunting'),
    ('DINKES', 63, 'Kasus gangguan gizi, seperti gizi buruk dan obesitas, masih tinggi'),
    ('DINKES', 64, 'Skrining TB belum optimal (lebih dari 200 kasus pada 2024), dan kasus DBD di atas target nasional'),
    ('DINKES', 64, 'Kualitas kesehatan lingkungan masih rendah sehingga angka kesakitan tinggi'),
    ('DINKES', 64, 'Distribusi SDM kesehatan belum merata dari segi kualitas dan kuantitas'),
    ('KEC. ARONGAN LAMBALEK', 36, 'Kompetensi aparatur dalam teknologi informasi dan pelayanan digital masih senjang'),
    ('KEC. ARONGAN LAMBALEK', 36, 'Tapal batas dengan Kecamatan Woyla Barat belum selesai'),
    ('KEC. ARONGAN LAMBALEK', 37, 'Ternak berkeliaran di jalan raya dan fasilitas umum berisiko menimbulkan kecelakaan'),
    ('KEC. ARONGAN LAMBALEK', 37, 'Digitalisasi pelayanan belum optimal karena keterbatasan infrastruktur dan literasi digital'),
    ('KEC. PANTON REU', 16, 'Pelayanan administrasi di Sekretariat Kecamatan belum optimal'),
    ('KEC. PANTON REU', 16, 'Serapan aspirasi masyarakat dalam Musrenbang masih kurang'),
    ('KEC. PANTON REU', 16, 'Pelanggaran syariat Islam dan ketertiban umum masih banyak'),
    ('KEC. PANTON REU', 16, 'Personil aparatur kecamatan kurang, serta anggaran, sarana, dan prasarana pelayanan terbatas'),
    ('KEC. PANTON REU', 16, 'Bangunan kantor dan rumah dinas camat kurang representatif'),
    ('WOYLA BARAT', 16, 'Kinerja aparatur gampong belum optimal, lembaga Mukim dan Tuha Peut kurang aktif, dan masih ada konflik di gampong'),
    ('WOYLA BARAT', 16, 'Ketenteraman, ketertiban, dan pencegahan tindak kriminal belum optimal'),
    ('WOYLA BARAT', 16, 'Partisipasi aktif masyarakat dalam pembangunan desa masih kurang'),
    ('WOYLA BARAT', 27, 'Protap pelayanan masyarakat belum tersusun sehingga pelayanan tidak standar'),
    ('WOYLA BARAT', 27, 'Kedisiplinan dan SDM aparatur kecamatan dan gampong masih rendah'),
    ('KEC. SAMATIGA', 30, 'Pelayanan administrasi di Sekretariat Kecamatan Samatiga belum optimal'),
    ('KEC. SAMATIGA', 30, 'Pelanggaran syariat Islam dan ketertiban umum masih banyak'),
    ('KEC. SAMATIGA', 30, 'Personil aparatur kecamatan kurang, serta anggaran, sarana, dan prasarana pelayanan terbatas'),
    ('KEC. SUNGAI MAS', 28, 'Data kemiskinan belum akurat sehingga penyaluran bantuan sosial berisiko tidak tepat sasaran'),
    ('KEC. SUNGAI MAS', 28, 'Ternak lepas dan pelanggaran syariat Islam serta ketertiban umum masih banyak'),
    ('KEC. SUNGAI MAS', 28, 'Protap pelayanan masyarakat belum tersusun dan dana kegiatan kecamatan terbatas'),
    ('KEC. WOYLA TIMUR', 29, 'Data kemiskinan belum akurat sehingga penyaluran bantuan sosial berisiko tidak tepat sasaran'),
    ('KEC. WOYLA TIMUR', 29, 'Ternak lepas dan pelanggaran syariat Islam serta ketertiban umum masih banyak'),
    ('KEC. WOYLA TIMUR', 29, 'Protap pelayanan masyarakat belum tersusun dan dana kegiatan kecamatan terbatas'),
    ('KEC. WOYLA', 24, 'Pelayanan administrasi kecamatan belum optimal'),
    ('KEC. WOYLA', 24, 'Kinerja aparatur gampong belum optimal, lembaga Mukim dan Tuha Peut kurang aktif, dan masih ada konflik di gampong'),
    ('KEC. WOYLA', 24, 'Ketenteraman, ketertiban, dan pencegahan tindak kriminal belum optimal'),
    ('KEC. WOYLA', 24, 'Protap pelayanan masyarakat belum tersusun dan kedisiplinan aparatur masih rendah'),
    ('KEC. MEUREUBO', 17, 'Pelayanan administrasi kecamatan belum optimal'),
    ('KEC. MEUREUBO', 17, 'Keterbukaan informasi perusahaan pertambangan soal perekrutan tenaga kerja kurang sehingga memicu unjuk rasa warga'),
    ('KEC. MEUREUBO', 17, 'Kegiatan pertambangan menghilangkan sebagian mata pencaharian warga dari sawah dan kebun'),
    ('KEC. MEUREUBO', 17, 'Protap pelayanan masyarakat belum tersusun, serta anggaran, sarana, dan prasarana pelayanan terbatas'),
]
RENJA_OPD = {'KEC. ARONGAN LAMBALEK': 'KECAMATAN ARONGAN LAMBALEK', 'KEC. PANTON REU': 'KECAMATAN PANTON REU',
             'WOYLA BARAT': 'KECAMATAN WOYLA BARAT', 'KEC. SAMATIGA': 'KECAMATAN SAMATIGA', 'KEC. SUNGAI MAS': 'KECAMATAN SUNGAI MAS',
             'KEC. WOYLA TIMUR': 'KECAMATAN WOYLA TIMUR', 'KEC. WOYLA': 'KECAMATAN WOYLA', 'KEC. MEUREUBO': 'KECAMATAN MEUREUBO'}

baris = []


def tambah(**b):
    baris.append(b)


# ------------------------------------------------------------------ 1. KRS Pemda: isu daftar panjang RPJMD
A = json.load(open(os.path.join(KERJA, 'bangun', 'analisis4.json'), encoding='utf-8'))
for x in sorted(A['isu_longlist'], key=lambda x: x['no']):
    tambah(tingkat='pemda', periode='2025-2029', jenis='isu_strategis' if x['lolos'] else 'permasalahan', sumber='rpjmd',
           uraian=rapikan(x['isu']), rujukan=x['aspek'],
           keterangan=f"RPJMD 2025-2029 versi final, Bab II isu daftar panjang no. {x['no']}; nilai total {x['total_tertulis']:g}"
                      + ('; lolos ambang isu strategis' if x['lolos'] else '; tidak lolos ambang isu strategis'))

# ------------------------------------------------------------------ 2. KRS PD: permasalahan Renstra
M = json.load(open(os.path.join(KERJA, 'renstra_masalah.json'), encoding='utf-8'))
sudah = set()
for berkas, isi in M.items():
    if 'butir' not in isi:
        continue  # Renstra pindaian
    opd = opd_dari_berkas(berkas)
    if opd in sudah:
        continue  # berkas ganda (Dinas Sosial)
    sudah.add(opd)
    lihat, n = set(), 0
    for t in isi['butir']:
        t = rapikan(t)
        k = re.sub(r'[^a-z]', '', t.lower())[:70]
        if not layak(t) or k in lihat:
            continue
        lihat.add(k)
        hal = isi.get('hal') or []
        tambah(tingkat='pd', periode='2025-2029', opd=opd, jenis='permasalahan', sumber='renstra', uraian=t,
               keterangan=f"Renstra 2025-2029, Bab II permasalahan dan isu strategis" + (f" (hlm. {hal[0]}-{hal[-1]})" if hal else ''))
        n += 1
        if n >= 15:
            break

# ------------------------------------------------------------------ 3. KRS PD: kejadian yang diberitakan
for x in json.load(open(os.path.join(KERJA, 'media.json'), encoding='utf-8')):
    tgl = (x.get('tgl') or '').strip()
    lengkap = bool(re.fullmatch(r'\d{4}-\d{2}-\d{2}', tgl))
    ket = x.get('sumber') or ''
    if tgl and not lengkap:
        ket = (ket + '; ' if ket else '') + f'waktu: {tgl}'
    tambah(tingkat='pd', periode='2025-2029', opd=x['opd'], jenis='kejadian', sumber='media', uraian=rapikan(x['kejadian']),
           rujukan=x.get('jenis'), keterangan=ket or None, tautan=x.get('url'), tanggal=tgl if lengkap else None)

# ------------------------------------------------------------------ 4. KRO PD: isu operasional P-Renja 2026
for kode, hal, uraian in RENJA:
    opd = RENJA_OPD.get(kode) or OPD[kode]
    tambah(tingkat='kro', tahun=2026, opd=opd, jenis='permasalahan', sumber='renja', uraian=uraian,
           keterangan=f'P-Renja 2026, Bab II isu-isu penting penyelenggaraan tugas dan fungsi (hlm. PDF {hal})')


# ------------------------------------------------------------------ tulis PHP
def php(v):
    if v is None:
        return 'null'
    if isinstance(v, int):
        return str(v)
    return "'" + str(v).replace('\\', '\\\\').replace("'", "\\'") + "'"


KOLOM = ['tingkat', 'periode', 'tahun', 'opd', 'jenis', 'sumber', 'uraian', 'rujukan', 'keterangan', 'tautan', 'tanggal']
out = ['<?php\n\n/*\n * Data awal "Isu, Masalah & Kejadian" untuk I_a KRS Pemda, II_a KRS PD, dan III_a KRO PD.\n'
       ' * DIHASILKAN oleh scripts/isu_risiko/susun_isu.py; jangan disunting tangan, perbaiki lewat aplikasi.\n'
       ' * Sumber: RPJMD 2025-2029 versi final (isu daftar panjang Bab II), Renstra 2025-2029 (permasalahan),\n'
       ' * P-Renja 2026 (isu operasional), dan kejadian yang diberitakan 2025-2026 (tanpa nama orang).\n */\n\nreturn [\n']
for b in baris:
    out.append('    [' + ', '.join(f"'{k}' => {php(b.get(k))}" for k in KOLOM if b.get(k) is not None) + '],\n')
out.append('];\n')
open(KELUAR, 'w', encoding='utf-8', newline='\n').write(''.join(out))
import collections
print('ditulis', len(baris), 'butir:', dict(collections.Counter((b['tingkat'], b['sumber']) for b in baris)))

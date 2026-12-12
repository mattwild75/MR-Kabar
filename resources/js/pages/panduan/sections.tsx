import CeeSurveyQrCode from '@/components/cee/cee-survey-qr-code';
import LaporQrCode from '@/components/lapor-kejadian/lapor-qr-code';
import type { ReactNode } from 'react';
import {
    AmbangPrioritas,
    ColorBadge,
    DataPipeline,
    FlowHorizontal,
    FlowVertical,
    InteractiveTag,
    LevelPrioritas,
    MenuMapGrid,
    MiniBarChart,
    OrgChart,
    RiskMatrix5x5,
    RiskMatrixInteractivePreview,
    Screenshot,
    ScreenshotPair,
    SignatureBlockPreview,
    SimpleTable,
    SkorEmpatTahapDiagram,
    StatCardGrid,
    TabelLevelRisiko,
    Timeline,
    ToggleCompare,
    TreeDiagram,
    WidgetGrid,
} from './visuals';

/**
 * Konten halaman /panduan, dipisah dari Index.tsx supaya MUDAH DIPERBARUI
 * seiring aplikasi berkembang — tambah section baru cukup push objek baru
 * ke SECTIONS, tidak perlu sentuh layout/navigasi/scroll-spy.
 *
 * Sumber rujukan konten:
 * - Perdep PPKD No.4/2019 (BPKP) — rujukan UTAMA & paling detail (struktur
 *   Pengelolaan Risiko, 5 tahap proses, struktur kode risiko, Form 1-10).
 *   Sudah diverifikasi langsung dari PDF asli (lihat memory
 *   struktur-pengelolaan-risiko-sekda & perdep-manajemen-risiko-dasar).
 * - COSO ERM & ISO 31000 — disebut sbg KERANGKA ACUAN LATAR BELAKANG saja
 *   (definisi umum, kenapa Perdep mengadaptasi strukturnya), BUKAN kutipan
 *   pasal-per-pasal yg belum diverifikasi dari dokumen resminya masing2.
 * - Struktur menu & field aplikasi — diambil langsung dari kode aplikasi
 *   ini (MenuSeeder, controller FIELDS const, CetakRtpController,
 *   CetakHasilAnalisisController, DashboardController,
 *   CetakLaporanController, LaporanKejadianController,
 *   RiskEvidenceController, AppSidebar) — diperbarui menyeluruh 19 Juli
 *   2026 sesudah audit & penyempurnaan Dashboard menyeluruh (16 widget:
 *   filter OPD utk Admin, klik-detail lintas-widget, Tren Efektivitas
 *   Pengendalian baru, tahap "RTP Risiko Prioritas", status Kepatuhan
 *   N/A, Ranking OPD 2 desimal), sidebar flyout cascading mode collapsed,
 *   Form Cetak Laporan (11/12/13), jembatan Lapor Kejadian Risiko <->
 *   Form 10, Skala Inheren, pewarnaan 5M/respon risiko, dan upload bukti
 *   dukung Form 8/9 selesai dibangun.
 */

interface Section {
    id: string;
    title: string;
    navLabel?: string;
    content: ReactNode;
}

const Kotak = ({ title, children, tone = 'default' }: { title: string; children: ReactNode; tone?: 'default' | 'accent' }) => (
    <div className={`rounded-md border p-3 ${tone === 'accent' ? 'border-sky-500/40 bg-sky-500/5' : 'bg-muted/30'}`}>
        <p className="text-foreground mb-1 font-semibold">{title}</p>
        <div className="text-muted-foreground">{children}</div>
    </div>
);

export const SECTIONS: Section[] = [
    // ────────────────────────────────────────────────────────────────────
    {
        id: 'apa',
        title: 'Apa — Apa itu Manajemen Risiko Pemda?',
        navLabel: '1. Apa itu MR?',
        content: (
            <>
                <p>
                    <strong>Manajemen risiko</strong> adalah proses sistematis untuk mengidentifikasi, menilai, mengendalikan, dan memantau
                    kemungkinan kejadian yang dapat mengancam pencapaian tujuan dan sasaran instansi pemerintah. Definisi ini mengikuti SPIP (Sistem
                    Pengendalian Intern Pemerintah, PP 60/2008) — cakupannya <em>lebih sempit</em> dibanding kerangka internasional seperti COSO ERM
                    atau ISO 31000 yang juga membahas peluang/upside, karena fokus SPIP dan Perdep PPKD adalah ancaman terhadap tujuan, bukan peluang.
                </p>
                <p>
                    Di lingkup pemerintah daerah, manajemen risiko diterapkan pada tiga tingkatan objek risiko — semakin ke kanan, cakupannya semakin
                    sempit/spesifik dan semakin sering dinilai ulang:
                </p>
                <FlowHorizontal
                    items={[
                        { label: 'Risiko Strategis Pemda', desc: 'Ancaman thd RPJMD, lintas-OPD', tone: 'accent' },
                        { label: 'Risiko Strategis OPD', desc: 'Ancaman thd Renstra, 1 OPD' },
                        { label: 'Risiko Operasional OPD', desc: 'Ancaman thd Renja/RKA, 1 Kegiatan' },
                    ]}
                />
                <ul className="list-disc space-y-1 pl-5">
                    <li>
                        <strong>Risiko Strategis Pemda</strong> — mengancam pencapaian tujuan/sasaran RPJMD (Rencana Pembangunan Jangka Menengah
                        Daerah), sifatnya lintas-OPD.
                    </li>
                    <li>
                        <strong>Risiko Strategis OPD</strong> — mengancam pencapaian tujuan/sasaran Renstra (Rencana Strategis) satu Perangkat Daerah
                        tertentu.
                    </li>
                    <li>
                        <strong>Risiko Operasional OPD</strong> — mengancam pelaksanaan Kegiatan pada Renja/RKA (Rencana Kerja Tahunan) satu Perangkat
                        Daerah.
                    </li>
                </ul>
                <p className="text-foreground mt-4 font-medium">Silsilah regulasi — dari undang-undang ke pedoman teknis</p>
                <Timeline
                    items={[
                        { period: '2004', label: 'UU No. 1/2004', desc: 'Perbendaharaan Negara — dasar tata kelola keuangan negara/daerah' },
                        {
                            period: '2008',
                            label: 'PP No. 60/2008',
                            desc: 'SPIP — mewajibkan penilaian risiko sbg salah satu unsur pengendalian intern',
                        },
                        { period: '2014', label: 'UU No. 23/2014', desc: 'Pemerintahan Daerah — dasar kewenangan urusan wajib/pilihan per-OPD' },
                        { period: '2016–2018', label: 'Perka BPKP No. 4/2016 & No. 6/2018', desc: 'Pedoman teknis penyelenggaraan SPIP secara umum' },
                        {
                            period: '2019',
                            label: 'Perdep PPKD No. 4/2019',
                            desc: 'Pedoman TEKNIS & DETAIL manajemen risiko Pemda — dasar seluruh struktur data MR Kabar',
                        },
                    ]}
                />
                <Kotak title="Dasar hukum & regulasi utama">
                    <ul className="list-disc space-y-1 pl-5">
                        <li>UU No. 1 Tahun 2004 tentang Perbendaharaan Negara</li>
                        <li>UU No. 23 Tahun 2014 tentang Pemerintahan Daerah</li>
                        <li>PP No. 60 Tahun 2008 tentang Sistem Pengendalian Intern Pemerintah (SPIP)</li>
                        <li>Peraturan Kepala BPKP No. 4 Tahun 2016 &amp; No. 6 Tahun 2018</li>
                        <li>
                            <strong>Peraturan Deputi Bidang Pengawasan Penyelenggaraan Keuangan Daerah (PPKD) BPKP No. 4 Tahun 2019</strong> — Pedoman
                            Pengelolaan Risiko pada Pemerintah Daerah. Ini adalah rujukan teknis UTAMA yang menjadi dasar seluruh struktur data &amp;
                            alur kerja di aplikasi MR Kabar.
                        </li>
                    </ul>
                </Kotak>
                <Kotak title="Kerangka acuan internasional (latar belakang, bukan bagian resmi Perdep)">
                    <p className="mb-1">
                        Perdep PPKD No.4/2019 mengadaptasi strukturnya dari kerangka manajemen risiko internasional yang sudah mapan — disebutkan di
                        sini sekadar sebagai konteks &quot;kenapa&quot; struktur Perdep terbentuk seperti sekarang, bukan sumber kutipan detail
                        teknis:
                    </p>
                    <ul className="list-disc space-y-1 pl-5">
                        <li>
                            <strong>COSO ERM</strong> (Committee of Sponsoring Organizations — Enterprise Risk Management) — kerangka 8 komponen
                            (lingkungan internal, penentuan tujuan, identifikasi kejadian, penilaian risiko, respon risiko, aktivitas kontrol,
                            informasi &amp; komunikasi, monitoring) yang secara konseptual mendasari 5 unsur SPIP.
                        </li>
                        <li>
                            <strong>ISO 31000</strong> — standar internasional manajemen risiko generik (mencakup risiko positif/peluang, bukan hanya
                            ancaman), dengan 3 elemen: Principles, Framework, Process (6 langkah).
                        </li>
                        <li>
                            <strong>AS/NZS 4360</strong> — standar Australia/Selandia Baru yang sudah digantikan ISO 31000 secara global, namun alur
                            5-tahap Bab III Perdep PPKD adalah adaptasi langsung dari struktur proses standar ini.
                        </li>
                    </ul>
                </Kotak>
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'mengapa',
        title: 'Mengapa — Mengapa Manajemen Risiko & MR Kabar Dibutuhkan?',
        navLabel: '2. Mengapa Dibutuhkan?',
        content: (
            <>
                <p>
                    Perdep PPKD No.4/2019 lahir dari 11 persoalan nyata yang ditemukan dalam praktik penilaian risiko pemerintah daerah sebelum
                    pedoman ini ada:
                </p>
                <StatCardGrid
                    items={[
                        { label: 'Persoalan Teridentifikasi', value: '11', desc: 'Ditemukan sebelum Perdep terbit', tone: 'accent' },
                        { label: 'Tahap Proses Baku', value: '5', desc: 'Solusi: alur baku Bab III' },
                        { label: 'Lini Pengawasan', value: '3', desc: 'Three Lines of Defense' },
                        { label: 'Tingkat Risiko', value: '3', desc: 'Pemda / OPD / Operasional' },
                    ]}
                />
                <ol className="list-decimal space-y-1 pl-5">
                    <li>Penilaian risiko baru sebatas himbauan, tanpa pedoman teknis yang jelas.</li>
                    <li>Bersifat formalitas, belum jadi pertimbangan sungguhan dalam perencanaan pengawasan.</li>
                    <li>Rencana Tindak Pengendalian (RTP) yang sudah disusun tidak ditindaklanjuti.</li>
                    <li>Waktu pelaksanaan penilaian risiko tidak terstandar antar OPD/daerah.</li>
                    <li>Proses masih manual, belum memakai aplikasi/sistem informasi.</li>
                    <li>Tahapan penilaian tidak sesuai ketentuan yang berlaku.</li>
                    <li>Fokus baru pada level operasional, belum menyentuh level strategis.</li>
                    <li>Penilaian dilakukan sendiri-sendiri per OPD, belum terkoordinasi lintas-OPD.</li>
                    <li>Tidak jelas siapa penanggung jawab risiko dan pengendaliannya.</li>
                    <li>Pejabat strategis (Kepala Daerah, Kepala OPD) belum dilibatkan secara memadai.</li>
                    <li>Belum ada monitoring atas proses penilaian risiko itu sendiri.</li>
                </ol>
                <Kotak title="Kenapa MR Kabar dibangun" tone="accent">
                    <p>
                        Poin nomor 5 di atas — proses masih manual — adalah justifikasi paling langsung berdirinya aplikasi
                        <strong> MR Kabar</strong>. Sebelumnya, seluruh proses identifikasi risiko (KRS/IRS/IRO), penilaian lingkungan pengendalian
                        (CEE), hingga pencetakan laporan dikerjakan lewat file Excel/Word terpisah per OPD, rawan hilang, sulit direkap lintas-OPD,
                        dan tidak ada jejak audit (siapa mengisi apa, kapan). MR Kabar menggantikan proses manual itu dengan aplikasi web terpusat
                        yang:
                    </p>
                    <ul className="mt-1 list-disc space-y-1 pl-5">
                        <li>Menstandarkan struktur data sesuai Perdep PPKD No.4/2019 (field, kode risiko, alur 5 tahap).</li>
                        <li>Menjaga keterkaitan hierarkis Visi → Misi → ... → Risiko secara otomatis (bukan copy-paste manual).</li>
                        <li>Merekam siapa mengisi apa dan kapan (audit trail), termasuk histori hapus/pulihkan data.</li>
                        <li>Menghasilkan visualisasi hierarki (diagram pohon) dan laporan cetak siap pakai.</li>
                        <li>Membatasi akses data sesuai kepemilikan OPD (PIC hanya melihat/mengubah data OPD-nya sendiri).</li>
                    </ul>
                </Kotak>
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'siapa',
        title: 'Siapa — Struktur Pengelolaan Risiko & Peran',
        navLabel: '3. Siapa Terlibat?',
        content: (
            <>
                <p>
                    Perdep PPKD No.4/2019 (Bab II &amp; Lampiran 2) menetapkan struktur pengelolaan risiko dengan peran-peran berikut — bagian ini
                    sering tertukar, jadi dijelaskan tegas satu per satu:
                </p>

                <p className="text-foreground mt-2 font-medium">Unit Pemilik Risiko (UPR) — berjenjang top-down</p>
                <OrgChart
                    levels={[
                        {
                            label: 'Tingkat Pemda',
                            items: ['Ketua: Kepala Daerah', 'Koordinator: Kepala Bappeda', 'Anggota: Seluruh Kepala OPD + Sekda'],
                            tone: 'accent',
                        },
                        { label: 'Eselon 1 (khusus provinsi)', items: ['Ketua: Sekda Provinsi'] },
                        { label: 'Eselon 2', items: ['Ketua: Sekda Kab/Kota atau Kepala OPD lain'] },
                        { label: 'Eselon 3 / 4', items: ['Kepala Bidang', 'Kasubbag / Kasi'] },
                    ]}
                />

                <p className="text-foreground mt-4 font-medium">Three Lines of Defense (pengawasan berlapis)</p>
                <FlowHorizontal
                    items={[
                        { label: 'Lini 1: UPR', desc: 'Kelola risiko sehari-hari' },
                        { label: 'Lini 2: Unit Kepatuhan', desc: 'Pantau pelaksanaan UPR' },
                        { label: 'Lini 3: Inspektorat', desc: 'Evaluasi independen', tone: 'accent' },
                    ]}
                />
                <p className="text-muted-foreground mt-2 text-sm">
                    Catatan: 3LoD adalah kerangka konsep organisasi (diadopsi dari praktik umum manajemen risiko/COSO, bukan istilah baku yang disebut
                    eksplisit di Perdep PPKD No.4/2019) untuk menjelaskan pemisahan peran kelola-pantau-awasi di atas — aplikasi ini TIDAK menegakkan
                    pemisahan tersebut secara teknis (mis. tidak ada pembatasan akses sistem berbasis lini); pemisahan tetap bergantung pada penugasan
                    jabatan riil di organisasi.
                </p>

                <p className="text-foreground mt-4 font-medium">Rincian peran lainnya</p>
                <div className="grid gap-3 sm:grid-cols-2">
                    <Kotak title="Penanggung Jawab Pengelolaan Risiko">
                        Tunggal, selalu <strong>Kepala Daerah</strong> (Gubernur/Bupati/Wali Kota). Berwenang menetapkan arah kebijakan pengelolaan
                        risiko Pemda secara keseluruhan.
                    </Kotak>
                    <Kotak title="Koordinator Penyelenggaraan">
                        Peran TETAP yang selalu melekat pada <strong>Sekretaris Daerah</strong>, di semua konteks risiko (Pemda maupun OPD).
                        Mengoordinasikan pengelolaan risiko di lingkungan Pemda — bukan Pemilik Risiko atas risiko strategis Pemda itu sendiri.
                    </Kotak>
                    <Kotak title="Unit Pemilik Risiko (UPR)">
                        Berjenjang: Tingkat Pemda (Ketua = Kepala Daerah, Koordinator = Kepala Bappeda, Anggota = seluruh Kepala OPD termasuk Sekda) →
                        Tingkat Eselon 1 khusus provinsi (Ketua = Sekda Provinsi) → Tingkat Eselon 2 (Ketua = Sekda kab/kota atau Kepala OPD lain) →
                        Tingkat Eselon 3/4 (Kepala Bidang, Kasubbag/Kasi).
                    </Kotak>
                    <Kotak title="Penanggung Jawab Pengendalian">
                        Jabatan spesifik yang berkompeten &amp; berwenang membangun satu kontrol/RTP tertentu (contoh Perdep: Kepala Bidang) —
                        ditetapkan sesuai kebutuhan tiap risiko, levelnya proporsional dengan kewenangan yang dibutuhkan instrumen pengendaliannya
                        (mis. risiko Strategis Pemda butuh Perkada/SE, jadi PJP-nya Kepala Daerah, kecuali didelegasikan eksplisit).
                    </Kotak>
                    <Kotak title="Komite Pengelolaan Risiko">
                        Membantu penyusunan petunjuk pelaksanaan, sosialisasi, bimbingan, supervisi, dan pelatihan pengelolaan risiko di lingkungan
                        Pemda.
                    </Kotak>
                    <Kotak title="Unit Kepatuhan &amp; Inspektorat">
                        <strong>Unit Kepatuhan</strong> (dijabat Asisten Sekda) memantau pelaksanaan pengelolaan risiko pada seluruh UPR.{' '}
                        <strong>Inspektorat Daerah</strong> berperan sebagai penanggung jawab pengawasan — evaluasi terpisah dari proses pengelolaan
                        risiko itu sendiri (Three Lines of Defense: Lini 1 = UPR, Lini 2 = Unit Kepatuhan, Lini 3 = Inspektorat).
                    </Kotak>
                </div>

                <p className="text-foreground mt-3 font-medium">Peran pengguna di aplikasi MR Kabar:</p>
                <ul className="list-disc space-y-1 pl-5">
                    <li>
                        <strong>PIC per-OPD</strong> (akun dengan <code>opd_id</code>) — hanya melihat &amp; mengelola data KRS/IRS/KRO/IRO dan CEE
                        milik OPD-nya sendiri.
                    </li>
                    <li>
                        <strong>Akun bersama CEE_Survey</strong> — dipakai bergantian lintas-OPD khusus untuk mengisi kuesioner CEE (Form 1a/1b/1c);
                        tidak bisa mengakses/mengubah data KRS/IRS/KRO/IRO sama sekali, dan hanya bisa menambah data baru (tidak bisa
                        mengedit/menghapus data yang sudah tersimpan pihak lain).
                    </li>
                    <li>
                        <strong>Admin / Super Admin</strong> — melihat dan mengelola data lintas seluruh OPD, mengatur pengguna, menu, dan pengaturan
                        aplikasi.
                    </li>
                </ul>
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'kapan',
        title: 'Kapan — Siklus Waktu Pengelolaan Risiko',
        navLabel: '4. Kapan Dilakukan?',
        content: (
            <>
                <p>
                    Penilaian risiko mengikuti siklus perencanaan &amp; penganggaran daerah, bukan dilakukan sekali lalu selesai — datanya perlu
                    dimutakhirkan setiap tahun mengikuti perubahan RPJMD/Renstra/Renja:
                </p>
                <Timeline
                    items={[
                        { period: '5 Tahunan', label: 'Risiko Strategis Pemda', desc: 'Mengikuti siklus RPJMD, disusun ulang tiap tahun berjalan' },
                        { period: 'Tahunan', label: 'Risiko Strategis OPD', desc: 'Mengikuti Renstra OPD, disinkronkan penyusunan/perubahan Renja' },
                        { period: 'Tahunan', label: 'Risiko Operasional OPD', desc: 'Mengikuti Renja/RKA, dari penyusunan RKA s.d. penetapan DPA' },
                        { period: 'Triwulanan', label: 'Laporan Berkala & Pemantauan', desc: 'Oleh UPR dan Unit Kepatuhan, berjenjang s.d. tahunan' },
                    ]}
                />
                <ul className="list-disc space-y-1 pl-5">
                    <li>
                        <strong>Risiko Strategis Pemda</strong> — dinilai mengikuti siklus RPJMD (5 tahunan), dengan penyusunan risiko tahunan di
                        setiap tahun berjalan.
                    </li>
                    <li>
                        <strong>Risiko Strategis OPD</strong> — dinilai mengikuti siklus Renstra OPD, disinkronkan dengan penyusunan/perubahan Renja
                        dan penetapan pagu anggaran.
                    </li>
                    <li>
                        <strong>Risiko Operasional OPD</strong> — dinilai mengikuti siklus Renja/RKA tahunan, biasanya pada masa penyusunan RKA hingga
                        penetapan DPA (Dokumen Pelaksanaan Anggaran) OPD.
                    </li>
                </ul>
                <p>
                    Pelaporan wajib disusun secara berkala: laporan pelaksanaan penilaian risiko (oleh UPR, sesuai jadwal penilaian), laporan berkala
                    pengelolaan risiko (triwulanan &amp; tahunan), dan laporan pemantauan (oleh Unit Kepatuhan, triwulanan &amp; tahunan).
                </p>
                <p>
                    Field <code>TAHUN DINILAI RISIKO</code>, <code>TRIWULAN</code>, dan <code>TAHUN TARGET PENYELESAIAN</code> di form IRS Pemda/IRS
                    PD/IRO PD MR Kabar merekam dimensi waktu ini secara eksplisit per baris risiko.
                </p>
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'dimana',
        title: 'Di Mana — Peta Menu MR Kabar',
        navLabel: '5. Di Mana Mengisi?',
        content: (
            <>
                <p>
                    Menu aplikasi mengikuti urutan alur kerja tiga tingkatan risiko. Berikut peta lengkap menu, mulai dari ringkasan (Dashboard)
                    sampai Form Input, Form Monitoring &amp; Evaluasi, dan Form Cetak beserta fungsinya:
                </p>

                <p className="text-foreground mt-2 font-medium">Dashboard — halaman pertama setelah login</p>
                <p>
                    <code>Dashboard</code> adalah halaman ringkasan lintas-fitur — merangkum data dari Form Input, Form Monitoring &amp; Evaluasi, dan
                    Lapor Kejadian Risiko ke dalam 18 widget di 6 seksi, tanpa perlu membuka satu-satu menu sumbernya. Lihat penjelasan lengkap tiap
                    widget di bagian{' '}
                    <a href="#dashboard" className="text-sky-500 underline underline-offset-2">
                        Dashboard MR Kabar
                    </a>{' '}
                    di bawah.
                </p>

                <p className="text-foreground mt-4 font-medium">Form Input (mengisi data)</p>
                <TreeDiagram
                    root={{
                        label: 'Form Input',
                        children: [
                            { label: 'Data Umum', desc: 'Identitas kertas kerja + tanda tangan' },
                            {
                                label: 'Risiko',
                                children: [
                                    {
                                        label: 'Data Risiko (IRS dan IRO)',
                                        desc: 'View gabungan READ-ONLY ketiga tabel di bawah dalam satu halaman, dgn pencarian lintas-tabel + tombol "Lihat Data" ke Form aslinya',
                                    },
                                ],
                            },
                            {
                                label: 'Risiko Strategis Pemda',
                                children: [
                                    { label: 'I_a_KRS_Pemda', desc: 'Visi → Misi → Tujuan → Sasaran → Program' },
                                    { label: 'I_b_IRS_Pemda', desc: 'Daftar risiko per Sasaran RPJMD' },
                                ],
                            },
                            {
                                label: 'Risiko Strategis PD',
                                children: [
                                    { label: 'II_a_KRS_PD', desc: 'Tujuan → Sasaran → Program → Kegiatan → Subkeg.' },
                                    { label: 'II_b_IRS_PD', desc: 'Daftar risiko per Sasaran Renstra OPD' },
                                ],
                            },
                            {
                                label: 'Risiko Operasional PD',
                                children: [
                                    { label: 'III_a_KRO_PD', desc: 'Program → Kegiatan → Subkegiatan (Renja/RKA)' },
                                    { label: 'III_b_IRO_PD', desc: 'Daftar risiko per Kegiatan PD' },
                                ],
                            },
                            {
                                label: 'CEE',
                                children: [
                                    { label: '1a_Kuesioner CEE', desc: '37 pertanyaan, skala 1–4' },
                                    { label: '1b_CEE Dokumen', desc: 'Temuan dari reviu dokumen' },
                                    { label: '1c_Simpulan', desc: 'Simpulan akhir per unsur + Penandatangan' },
                                    { label: '1d_RTP CEE', desc: 'Rencana Tindak utk unsur Kurang Memadai' },
                                ],
                            },
                        ],
                    }}
                />

                <Kotak title="Data Risiko (IRS dan IRO) — cara cepat melihat ketiganya sekaligus" tone="accent">
                    Menu baru di bawah grup <strong>Risiko</strong> (<code>/data-risiko-gabungan</code>), di atas ketiga submenu Risiko Strategis
                    Pemda/PD/Operasional PD — menampilkan <strong>I_b_IRS_Pemda, II_b_IRS_PD, dan III_b_IRO_PD dalam satu halaman</strong>, murni
                    untuk melihat &amp; mencari (read-only, tidak ada tombol tambah/edit/hapus di sini). Satu kotak pencarian tunggal di paling atas
                    mencari lintas ketiga tabel sekaligus (bukan tiga kotak terpisah), dan kolom Aksi &quot;Lihat Data&quot; pada tiap baris langsung
                    membuka halaman Form Input aslinya dengan baris itu otomatis ter-sorot — cocok dipakai saat perlu menelusuri satu risiko tapi
                    belum yakin risiko itu ada di tingkat Pemda, OPD, atau Kegiatan yang mana.
                </Kotak>
                <Screenshot
                    src="/images/panduan/data-risiko-gabungan.png"
                    alt="Tampilan halaman Data Risiko (IRS dan IRO), tabel gabungan tiga tingkatan"
                    caption="Data Risiko (IRS dan IRO) — tabel gabungan I_b_IRS_Pemda/II_b_IRS_PD/III_b_IRO_PD dengan satu kotak pencarian"
                />

                <p className="text-foreground mt-4 font-medium">Form Monitoring dan Evaluasi (menu baru, di antara Form Input & Form Cetak)</p>
                <TreeDiagram
                    root={{
                        label: 'Form Monitoring dan Evaluasi',
                        children: [
                            { label: '8-9_Monitoring RTP', desc: 'Rencana & Realisasi Pengkomunikasian + Pemantauan atas RTP' },
                            { label: '10_Pencatatan Kejadian Risiko', desc: 'Kejadian nyata & realisasi RTP tahun berjalan' },
                        ],
                    }}
                />

                <p className="text-foreground mt-4 font-medium">Visualisasi (menu top-level tersendiri, terpisah dari Form Input &amp; Form Cetak)</p>
                <TreeDiagram
                    root={{
                        label: 'Visualisasi',
                        children: [
                            {
                                label: 'Hirarki',
                                children: [
                                    { label: 'KRS_IRS_Pemda Visualisasi', desc: 'Diagram pohon KRS + IRS Pemda (read-only)' },
                                    { label: 'KRS_IRS_PD Visualisasi', desc: 'Diagram pohon KRS + IRS tingkat OPD (read-only)' },
                                    { label: 'KRO_IRO_PD Visualisasi', desc: 'Diagram pohon KRO + IRO tingkat kegiatan (read-only)' },
                                ],
                            },
                        ],
                    }}
                />
                <p className="text-muted-foreground text-xs">
                    Ketiga diagram pohon ini <strong>dipindahkan</strong> dari masing-masing submenu Risiko Strategis Pemda/PD/Operasional PD di Form
                    Input ke sini — menu <code>Visualisasi</code> sekarang berdiri sendiri di sidebar, sejajar dengan Form Input/Form Monitoring dan
                    Evaluasi/Form Cetak, karena sifatnya laporan visual (bukan input data).
                </p>
                <Screenshot
                    src="/images/panduan/visualisasi-hierarki.png"
                    alt="Tampilan diagram pohon Visualisasi Hirarki KRS + IRS"
                    caption="Diagram pohon Visualisasi Hirarki — Visi hingga Risiko dalam satu gambar interaktif"
                />

                <p className="text-foreground mt-4 font-medium">Miscellaneous (menu top-level, di antara Visualisasi &amp; Access)</p>
                <TreeDiagram
                    root={{
                        label: 'Miscellaneous',
                        children: [
                            {
                                label: 'Risiko 100 Program Bupati',
                                desc: 'Peta risiko yang mengganggu tiap Program Pembangunan Bupati (Tabel 3.7 RPJM 2025-2029), dikelompokkan per Misi',
                            },
                            {
                                label: 'PKPT Berbasis Risiko',
                                desc: 'Program Kerja Pengawasan Tahunan Inspektorat berbasis risiko: peta auditan, evaluasi register risiko, kematangan MR, faktor risiko, peringkat, kebijakan pengawasan, sampai cetak F1-F14',
                            },
                            {
                                label: 'MR Fraud',
                                desc: 'Penilaian risiko kecurangan: identifikasi, analisis, RTP, register, peta, dan kamus risiko kecurangan, rekap Lapor Kejadian Fraud, serta Form Cetak FRA',
                            },
                            {
                                label: 'ERPIKA (Admin)',
                                desc: 'Perencanaan dan penugasan pengawasan Inspektorat: RPP, Surat Tugas, Kendali Mutu, RPP Aneva, Database LHP, Pegawai',
                            },
                        ],
                    }}
                />
                <Kotak title="Risiko 100 Program Bupati — menautkan risiko harian ke janji politik" tone="accent">
                    <p>
                        Untuk tiap satu dari <strong>100 Program Pembangunan Bupati</strong> (Tabel 3.7 RPJM Kabupaten Aceh Barat 2025-2029), halaman
                        ini menampilkan risiko-risiko yang teridentifikasi (dari IRS Pemda/IRS PD/IRO PD tahun berjalan) yang secara nyata dapat
                        mengganggu pencapaian program tersebut — dikelompokkan per Misi, lengkap dengan Kode Risiko, Skala Risiko, dan badge{' '}
                        <strong>&quot;N program yang sama&quot;</strong> kalau satu risiko kebetulan mengganggu lebih dari satu program sekaligus
                        (klik badge itu untuk lompat &amp; sorot ke program lain itu, klik teks uraian risikonya untuk membuka Form Input aslinya).
                    </p>
                    <p className="mt-1">
                        Pemetaan awal diisi lewat analisis satu kali per periode RPJM, tapi PIC/Admin bisa menambah atau melepas kaitan risiko kapan
                        saja lewat tombol <strong>Tambah Kaitan Risiko</strong> di tiap kartu program — hapus kaitan bersifat <em>soft delete</em>{' '}
                        (bisa dipulihkan lewat <code>Utilities → Data Terhapus</code>). Halaman ini <strong>tidak dibatasi Admin-only</strong> —
                        seluruh pengguna login bisa melihatnya, murni informasi read-mostly.
                    </p>
                </Kotak>
                <Screenshot
                    src="/images/panduan/program-bupati-risiko.png"
                    alt="Tampilan halaman Risiko 100 Program Bupati, dikelompokkan per Misi RPJMD"
                    caption="Risiko 100 Program Bupati — tiap program menampilkan risiko yang mengancamnya, badge merah = ada risiko prioritas"
                />
                <Screenshot
                    src="/images/panduan/program-bupati-risiko-cetak.png"
                    alt="Tampilan Form Cetak Risiko 100 Program Bupati, format A4"
                    caption="Form Cetak Risiko 100 Program Bupati — format A4, dikelompokkan per Misi, siap tanda tangan Bupati"
                />

                <p className="text-foreground mt-4 font-medium">Form Cetak (hasil akhir siap cetak/PDF)</p>
                <Screenshot
                    src="/images/panduan/form-cetak.png"
                    alt="Contoh tampilan salah satu Form Cetak MR Kabar"
                    caption="Contoh tampilan Form Cetak — format A4 siap tanda tangan/PDF"
                />
                <TreeDiagram
                    root={{
                        label: 'Form Cetak',
                        children: [
                            {
                                label: 'Semua Form',
                                desc: 'Pratinjau tiap form lewat dropdown, lalu SATU PDF berisi form 1a sampai Struktur Pengelolaan Risiko yang dicentang',
                            },
                            {
                                label: 'CEE',
                                children: [{ label: '1a/1b/1c', desc: 'Versi cetak/PDF siap tanda tangan' }],
                            },
                            {
                                label: 'Risiko',
                                children: [
                                    {
                                        label: 'Penetapan Konteks Risiko',
                                        desc: 'Form 2a/2b/2c',
                                        children: [
                                            { label: '2a', desc: 'Konteks Strategis Pemda (Pemda-wide)' },
                                            { label: '2b', desc: 'Konteks Strategis OPD (per-OPD)' },
                                            { label: '2c', desc: 'Konteks Operasional OPD (per-OPD)' },
                                        ],
                                    },
                                    {
                                        label: 'Identifikasi Risiko',
                                        desc: 'Form 3a/3b/3c',
                                        children: [
                                            { label: '3a', desc: 'Identifikasi Risiko Strategis Pemda' },
                                            { label: '3b', desc: 'Identifikasi Risiko Strategis OPD' },
                                            { label: '3c', desc: 'Identifikasi Risiko Operasional OPD' },
                                        ],
                                    },
                                    {
                                        label: 'Hasil Analisis Risiko',
                                        desc: 'Form 4/5',
                                        children: [
                                            { label: '4', desc: 'Hasil Analisis Risiko + Matriks 5×5' },
                                            { label: '5', desc: 'Daftar Risiko Prioritas (Tinggi/Sangat Tinggi)' },
                                        ],
                                    },
                                    {
                                        label: 'RTP (Rencana Tindak Pengendalian)',
                                        desc: 'Form 6/7',
                                        children: [
                                            { label: '6', desc: 'RTP atas CEE, per-OPD' },
                                            { label: '7', desc: 'RTP atas Hasil Identifikasi Risiko, lintas-OPD' },
                                        ],
                                    },
                                    {
                                        label: 'Monitoring & Evaluasi',
                                        desc: 'Form 8/9/10',
                                        children: [
                                            { label: '8', desc: 'Rencana & Realisasi Pengkomunikasian, per-OPD' },
                                            { label: '9', desc: 'Rencana & Realisasi Pemantauan, per-OPD' },
                                            { label: '10', desc: 'Pencatatan Kejadian Risiko & Pelaksanaan RTP, per-OPD' },
                                        ],
                                    },
                                ],
                            },
                            {
                                label: 'Laporan',
                                desc: 'Form 11/12/13/14 — Bab IV Pelaporan',
                                children: [
                                    { label: '11', desc: 'Laporan Pelaksanaan Penilaian Risiko, per-OPD/Pemda' },
                                    { label: '12', desc: 'Laporan Berkala Pengelolaan Risiko, per Triwulan' },
                                    { label: '13', desc: 'Laporan Pemantauan Unit Kepatuhan, per Triwulan, Pemda-wide' },
                                    { label: '14', desc: 'Laporan Pembinaan Komite Pengelolaan Risiko, per Semester atau Tahunan, Pemda-wide' },
                                ],
                            },
                            {
                                label: 'Struktur Pengelolaan Risiko',
                                desc: 'Susunan UPR, Koordinator Penyelenggaraan, Unit Kepatuhan, dan Komite per tahun (Lampiran 2 Perdep)',
                            },
                        ],
                    }}
                />

                <p className="text-foreground mt-2 font-medium">Data Umum</p>
                <p>
                    <code>Form Input → Data Umum</code> — identitas kertas kerja (nama Pemda, urusan, OPD, kepala daerah, kepala OPD, PIC, dokumen
                    sumber data, tempat/tanggal pembuatan) beserta <strong>daftar Penanda Tangan</strong> dinamis (Sekretaris, Kepala Bidang, dst —
                    bisa tambah/hapus baris) yang dipakai otomatis sebagai header &amp; blok tanda tangan di seluruh Form Cetak CEE dan Form Cetak
                    Risiko 6/7. Diisi sekali per akun PIC, sebaiknya di awal sebelum mencetak apa pun.
                </p>
                <Screenshot
                    src="/images/panduan/data-umum.png"
                    alt="Halaman Form Input Data Umum: identitas kertas kerja dan daftar penanda tangan"
                    caption="Form Input -> Data Umum — identitas kertas kerja dan daftar Penanda Tangan yang dipakai ulang oleh seluruh Form Cetak"
                />
                <Kotak title="Admin/Super Admin: bisa mengisi Data Umum OPD mana pun" tone="accent">
                    <p>
                        PIC biasa hanya melihat/mengubah Data Umum miliknya sendiri (1 OPD). Admin/Super Admin punya selector tambahan{' '}
                        <strong>&quot;OPD / Urusan yang Dinilai&quot; + &quot;Tahun Penilaian&quot;</strong> di halaman ini — bisa memilih OPD mana
                        pun untuk melengkapi/menimpa datanya, termasuk OPD yang belum pernah diisi PIC-nya sekalipun (asal sudah punya akun PIC
                        terhubung).
                    </p>
                    <p className="mt-1">
                        Sebagian field bertanda <span className="text-blue-600">*</span> bersifat <strong>Pemda-wide</strong> (Nama Pemda, Periode
                        Penilaian, Kepala Daerah, Dokumen Sumber Data RSP/RSO/ROO) — kalau Admin mengubah &amp; menyimpannya, nilai itu jadi{' '}
                        <em>default baru untuk seluruh OPD</em>, bukan cuma OPD yang sedang dipilih. Field lain (Kepala OPD, PIC, Penanda Tangan)
                        murni milik OPD tersebut saja.
                    </p>
                    <p className="mt-1">
                        Di bawah selector itu ada panel <strong>Lihat status pengisian seluruh OPD</strong>: bulatan hijau berarti Lengkap, kuning
                        berarti Proses, putih berarti Belum isi. Arahkan kursor ke nama OPD untuk melihat isian yang masih kosong, lalu klik untuk
                        langsung membuka Data Umum OPD tersebut.
                    </p>
                </Kotak>

                <p className="text-foreground mt-2 font-medium">Risiko Strategis Pemda (Level I)</p>
                <ul className="list-disc space-y-1 pl-5">
                    <li>
                        <code>I_a_KRS_Pemda</code> — Kertas Rencana Strategis Pemda: struktur Visi → Misi → Tujuan RPJMD → Sasaran RPJMD → Program
                        Prioritas beserta indikator kinerjanya.
                    </li>
                    <li>
                        <code>I_b_IRS_Pemda</code> — Identifikasi Risiko Strategis Pemda: daftar risiko yang mengancam pencapaian tiap Sasaran RPJMD
                        di atas.
                    </li>
                </ul>
                <p className="text-muted-foreground text-xs">
                    Diagram pohon <code>KRS_IRS_Pemda Visualisasi</code> (menggabungkan KRS + IRS Pemda dalam satu gambar interaktif read-only) ada di
                    menu <strong>Visualisasi → Hirarki</strong>, bukan di sini — lihat peta menu Visualisasi di atas.
                </p>
                <Screenshot
                    src="/images/panduan/irs-pemda.png"
                    alt="Tampilan halaman I_b_IRS_Pemda — daftar risiko strategis Pemda"
                    caption="Halaman I_b_IRS_Pemda — daftar risiko strategis Pemda dengan badge Skala Risiko berwarna"
                />

                <p className="text-foreground mt-2 font-medium">Risiko Strategis PD (Level II)</p>
                <ul className="list-disc space-y-1 pl-5">
                    <li>
                        <code>II_a_KRS_PD</code> — struktur Renstra OPD: Tujuan Strategis PD → Sasaran Strategis PD → Program PD → Kegiatan PD →
                        Subkegiatan PD.
                    </li>
                    <li>
                        <code>II_b_IRS_PD</code> — daftar risiko yang mengancam pencapaian Sasaran Renstra OPD.
                    </li>
                </ul>
                <p className="text-muted-foreground text-xs">
                    Diagram pohon <code>KRS_IRS_PD Visualisasi</code> ada di menu <strong>Visualisasi → Hirarki</strong>.
                </p>

                <p className="text-foreground mt-2 font-medium">Risiko Operasional PD (Level III)</p>
                <ul className="list-disc space-y-1 pl-5">
                    <li>
                        <code>III_a_KRO_PD</code> — struktur Renja/RKA OPD (Program → Kegiatan → Subkegiatan), bisa diimpor langsung dari data KRS PD
                        supaya tidak input ulang.
                    </li>
                    <li>
                        <code>III_b_IRO_PD</code> — daftar risiko yang mengancam pelaksanaan satu Kegiatan PD tertentu (paling granular, level
                        operasional harian).
                    </li>
                </ul>
                <p className="text-muted-foreground text-xs">
                    Diagram pohon <code>KRO_IRO_PD Visualisasi</code> ada di menu <strong>Visualisasi → Hirarki</strong>.
                </p>

                <p className="text-foreground mt-2 font-medium">CEE (Control Environment Evaluation)</p>
                <ul className="list-disc space-y-1 pl-5">
                    <li>
                        <code>1a_Kuesioner CEE</code> — kuesioner persepsi 37 pertanyaan baku (8 unsur lingkungan pengendalian, A–H), dijawab oleh
                        beberapa responden per-OPD dengan skala 1–4.
                    </li>
                    <li>
                        <code>1b_CEE Berdasarkan Dokumen</code> — pencatatan kelemahan lingkungan pengendalian berdasarkan hasil reviu dokumen (LHP
                        BPK/Inspektorat, media massa, dsb).
                    </li>
                    <li>
                        <code>1c_Simpulan Survei Persepsi</code> — simpulan akhir per unsur (menggabungkan hasil 1a + 1b), memuat kolom keputusan
                        final <strong>Memadai / Kurang Memadai</strong> per unsur, disusun Sekretaris Dinas/Badan dan disahkan Kepala OPD.
                    </li>
                    <li>
                        <code>1d_RTP CEE</code> — Rencana Tindak Pengendalian khusus untuk unsur yang simpulannya <strong>Kurang Memadai</strong> di
                        1c (unsur ber-simpulan Memadai tidak perlu RTP). Hasilnya dicetak lewat Form Cetak 6.
                    </li>
                </ul>
                <Screenshot
                    src="/images/panduan/cee-1a.png"
                    alt="Halaman 1a Kuesioner Penilaian Lingkungan Pengendalian, memperlihatkan identitas responden dan pertanyaan unsur A dengan skala 1 sampai 4"
                    caption="1a_Kuesioner CEE — identitas responden, penghitung jawaban, lalu 37 pertanyaan yang dikelompokkan per unsur A-H dengan skala 1-4"
                />
                <Kotak title="Sinkronisasi dua arah: Penandatangan Form 1c ↔ Data Umum" tone="accent">
                    Kartu &quot;Penandatangan&quot; di Form 1c (Nama &amp; Jabatan Penyusun/Sekretaris, Nama &amp; Jabatan Kepala OPD) otomatis terisi
                    dari daftar Penanda Tangan di <code>Data Umum</code> OPD tersebut saat pertama kali dibuka. Sebaliknya, kalau PIC mengubah
                    nama/jabatan di Form 1c lalu menyimpan simpulan unsur mana pun, perubahan itu langsung ditulis balik ke <code>Data Umum</code> —
                    jadi PIC cukup mengisi satu tempat (mana pun lebih dulu diakses) dan keduanya akan selalu konsisten.
                </Kotak>

                <p className="text-foreground mt-3 font-medium">Akun bersama CEE_Survey — isi kuesioner tanpa login manual</p>
                <p>
                    Responden CEE (seluruh pegawai SKPK, pejabat maupun staf) tidak perlu akun pribadi untuk mengisi <code>1a_Kuesioner CEE</code> —
                    cukup pakai akun bersama <strong>CEE_Survey</strong>, yang otomatis hanya bisa mengakses Dashboard, halaman Panduan ini, dan grup
                    menu CEE (Data Umum + 1a/1b/1c/1d) — sama sekali tidak bisa melihat/mengubah data Risiko OPD mana pun.
                </p>
                <CeeSurveyQrCode />

                <p className="text-foreground mt-2 font-medium">Form Cetak — Risiko: Penetapan Konteks (2a/2b/2c)</p>
                <ul className="list-disc space-y-1 pl-5">
                    <li>
                        <code>2a</code> — Konteks Strategis Pemda: mencetak hierarki Visi → Misi → Tujuan → Sasaran RPJMD beserta indikator
                        kinerjanya, Pemda-wide (tidak perlu memilih OPD).
                    </li>
                    <li>
                        <code>2b</code> — Konteks Strategis OPD: hierarki Tujuan → Sasaran Strategis PD per-OPD terpilih, beserta indikator kinerja
                        Tujuan &amp; Sasarannya.
                    </li>
                    <li>
                        <code>2c</code> — Konteks Operasional OPD: hierarki Sasaran Renja → Program → Kegiatan per-OPD terpilih, beserta indikator
                        kinerja Program &amp; Kegiatannya.
                    </li>
                </ul>
                <p className="text-muted-foreground text-xs">
                    Baris/Program/Kegiatan yang tercetak <strong>tebal</strong> menandakan sudah dipilih sebagai Penetapan Konteks Risiko (sudah punya
                    minimal satu risiko teregister di IRS/IRO tahun yang sama).
                </p>

                <p className="text-foreground mt-3 font-medium">Form Cetak — Risiko: Identifikasi Risiko (3a/3b/3c)</p>
                <p>
                    Mencetak daftar risiko yang <strong>sudah teridentifikasi</strong> (data dari IRS Pemda/IRS PD/IRO PD) dalam satu tabel lengkap
                    kolom a–k, dikelompokkan mengikuti hierarki konteks yang sama dengan Form 2a/2b/2c supaya penomorannya identik. Lihat penjelasan
                    lengkap di bagian{' '}
                    <a href="#identifikasi-risiko" className="text-sky-500 underline underline-offset-2">
                        Form Cetak: Identifikasi Risiko (3a/3b/3c)
                    </a>{' '}
                    di bawah.
                </p>

                <p className="text-foreground mt-3 font-medium">Form Cetak — Risiko: Hasil Analisis &amp; Prioritas (4/5)</p>
                <p>
                    Kelanjutan dari 3a/3b/3c — sekarang risiko sudah dianalisis (Dampak × Kemungkinan → Skala Risiko lewat Matriks 5×5), sehingga bisa
                    disaring/diprioritaskan. Lihat penjelasan lengkap di bagian{' '}
                    <a href="#analisis-prioritas" className="text-sky-500 underline underline-offset-2">
                        Form Cetak: Hasil Analisis &amp; Daftar Prioritas (4/5)
                    </a>{' '}
                    di bawah.
                </p>

                <p className="text-foreground mt-3 font-medium">Form Cetak — Risiko: RTP (6/7)</p>
                <p>
                    Tahap akhir — rencana tindak pengendalian, baik untuk kelemahan lingkungan pengendalian (CEE) maupun untuk risiko yang sudah
                    teridentifikasi. Lihat penjelasan lengkap di bagian{' '}
                    <a href="#rtp" className="text-sky-500 underline underline-offset-2">
                        Form Cetak: RTP atas CEE &amp; Hasil Identifikasi Risiko (6/7)
                    </a>{' '}
                    di bawah.
                </p>

                <p className="text-foreground mt-3 font-medium">Form Cetak — Risiko: Monitoring &amp; Evaluasi (8/9/10)</p>
                <p>
                    Tindak lanjut atas RTP — pengkomunikasian, pemantauan, dan pencatatan kejadian nyata. Lihat penjelasan lengkap di bagian{' '}
                    <a href="#monitoring-evaluasi" className="text-sky-500 underline underline-offset-2">
                        Form Monitoring dan Evaluasi: Form 8, 9 &amp; 10
                    </a>{' '}
                    di bawah.
                </p>

                <p className="text-foreground mt-3 font-medium">Form Cetak — Laporan (11/12/13/14)</p>
                <p>
                    Dokumen laporan naratif berjenjang sesuai Bab IV Pelaporan Perdep — berbeda dari Form 1–10 yang berupa kertas kerja/tabel, keempat
                    form ini berupa laporan narasi siap tanda tangan. Lihat penjelasan lengkap di bagian{' '}
                    <a href="#laporan" className="text-sky-500 underline underline-offset-2">
                        Form Cetak: Laporan (11/12/13/14)
                    </a>{' '}
                    di bawah.
                </p>

                <p className="text-foreground mt-3 font-medium">Form Cetak — CEE</p>
                <p>
                    <code>Form Cetak → CEE → 1a/1b/1c</code> — versi cetak/PDF siap tanda tangan dari ketiga form CEE di atas, format A4, mengambil
                    identitas &amp; blok tanda tangan dari Data Umum secara otomatis. RTP CEE (hasil isian
                    <code>1d</code>) dicetak lewat <code>Form Cetak → Risiko → RTP → 6</code>, BUKAN di grup CEE — karena RTP ini digabung dengan alur
                    RTP risiko (Form 7) di Perdep Lampiran 5.
                </p>

                <Kotak title="Data Terhapus (Trash)">
                    <code>Utilities → Data Terhapus</code> — semua penghapusan data KRS/IRS/KRO/IRO bersifat <em>soft delete</em> (tidak langsung
                    hilang permanen). Menu ini menampilkan data yang sudah dihapus dan menyediakan tombol <strong>Pulihkan</strong> untuk
                    mengembalikannya — baik per-baris maupun satu kelompok node sekaligus (kalau yang dihapus adalah node non-leaf seperti satu
                    Sasaran beserta seluruh baris di bawahnya).
                </Kotak>

                <p className="text-foreground mt-4 font-medium">Menu pendukung lainnya</p>
                <div className="grid gap-3 sm:grid-cols-2">
                    <Kotak title="Ekspor/Impor KRS (Excel)">
                        <code>Form Input → Ekspor/Impor KRS (Excel)</code> — unduh template Excel, isi KRS Pemda/PD secara massal di luar aplikasi,
                        lalu impor kembali. Hasil impor PIC biasa masuk status <em>menunggu persetujuan</em> (Admin/Super Admin meninjau &amp;
                        menyetujui/menolak) sebelum benar-benar tersimpan — mencegah data massal masuk tanpa verifikasi.
                    </Kotak>
                    <Kotak title="Ekspor/Impor Excel (Backup)">
                        <code>Settings → Backup → Ekspor/Impor Excel</code> — beda dari di atas: fitur ini untuk bulk ekspor/impor SELURUH data risiko
                        lintas-OPD sekaligus (dipakai Admin/Super Admin utk migrasi/backup data), bukan alur kerja PIC sehari-hari.
                    </Kotak>
                    <Kotak title="Kelola Pertanyaan CEE">
                        <code>CEE → Kelola Pertanyaan</code> (Admin/Super Admin) — mengatur 37 pertanyaan baku kuesioner 1a per unsur (A–H), termasuk
                        urutan &amp; teks pertanyaannya. PIC/OPD biasa tidak melihat menu ini, hanya menjawab pertanyaan yang sudah dikonfigurasi.
                    </Kotak>
                    <Kotak title="Backup Database & Git">
                        <code>Settings → Backup</code> (Admin/Super Admin) — backup/restore database, serta push/pull ke Git (untuk sinkronisasi kode
                        antar server), terpisah dari fitur Ekspor/Impor Excel di atas. Tersedia juga{' '}
                        <strong>Checkout Kode ke Versi Tag (Rollback)</strong> — mengembalikan kode server ke versi tertentu yang sudah ditandai tag
                        (mis. <code>v1.0.0</code>), untuk membatalkan fitur baru yang bermasalah. Aksi ini <strong>destruktif</strong> (menghapus
                        perubahan kode lokal yang belum tersimpan) dan wajib mengetik ulang nama tag persis sebelum dijalankan — database di-backup
                        otomatis dulu sebagai jaring pengaman, tapi tetap harus dipakai hati-hati.
                    </Kotak>
                </div>

                <p className="text-foreground mt-4 font-medium">Access, Settings &amp; Utilities (khusus Admin/Super Admin)</p>
                <p>
                    Tiga grup menu ini mengatur aplikasinya sendiri (bukan data risiko) — nyaris seluruhnya tersembunyi dari PIC OPD biasa, kecuali
                    beberapa item yang sengaja fail-open (Data Terhapus, File Manager, Lapor Kejadian Risiko) supaya PIC tetap bisa memakainya untuk
                    datanya sendiri:
                </p>
                <TreeDiagram
                    root={{
                        label: 'Access',
                        children: [
                            { label: 'Permissions', desc: 'Daftar izin granular (mis. dashboard-view, backup-excel-view)' },
                            { label: 'Users', desc: 'Kelola akun pengguna + OPD yang terhubung ke tiap akun' },
                            { label: 'Roles', desc: 'Kelola peran (Admin/Super Admin/PIC/CEE_Survey/LAPOR) + izin per-peran' },
                        ],
                    }}
                />
                <TreeDiagram
                    root={{
                        label: 'Settings',
                        children: [
                            { label: 'Menu Manager', desc: 'Atur struktur & urutan menu sidebar beserta izin aksesnya' },
                            { label: 'App Settings', desc: 'Nama aplikasi, logo, kontak, footer, & pengaturan global lain' },
                            { label: 'Backup', desc: '(lihat kartu di atas)' },
                            {
                                label: 'Keterangan Pendukung',
                                desc: 'Data referensi: Kriteria Dampak/Kemungkinan, Matriks 5×5, Jenis Risiko, Entitas Penilai — lihat bagian "Bagaimana"',
                            },
                        ],
                    }}
                />
                <TreeDiagram
                    root={{
                        label: 'Utilities',
                        children: [
                            {
                                label: 'Audit Logs',
                                desc: 'Rekam jejak SELURUH aktivitas sistem (siapa mengubah apa, kapan) — versi lengkap dari widget Dashboard 6.2',
                            },
                            { label: 'File Manager', desc: 'Kelola seluruh berkas milik akun Anda (bukti dukung Form 8/9, dokumen CEE, dll)' },
                            { label: 'Troubleshoot', desc: 'Rekap laporan gangguan teknis dari pengguna, khusus Admin/Super Admin' },
                            { label: 'Data Terhapus', desc: 'Pulihkan data yang sudah dihapus — lihat kartu Data Terhapus di atas' },
                            { label: 'Lapor Kejadian Risiko', desc: 'Lapor & Rekap kejadian nyata — lihat bagian "Lapor Kejadian Risiko"' },
                        ],
                    }}
                />
                <Kotak title="Permissions adalah kunci pembeda Admin vs Super Admin">
                    Peran <strong>Admin</strong> dan <strong>Super Admin</strong> sama-sama melihat data lintas-OPD, tapi beberapa izin sensitif (mis.{' '}
                    <code>troubleshoot-view</code>, checkout kode ke versi tag) hanya melekat ke <strong>Super Admin</strong> — kalau sebuah
                    menu/tombol tidak muncul meski akun Anda ber-peran Admin, kemungkinan besar izinnya memang dikunci ke Super Admin saja lewat{' '}
                    <code>Access → Permissions</code>/<code>Roles</code>.
                </Kotak>
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'peta-sidebar',
        title: 'Peta Sidebar Lengkap — Seluruh Menu dalam Satu Gambar',
        navLabel: '6. Peta Sidebar Lengkap',
        content: (
            <>
                <p>
                    Referensi cepat: seluruh menu sidebar aplikasi dalam 9 kartu — 2 item top-level lepas (Dashboard, Panduan) digabung satu kartu di
                    atas untuk ringkas, ditambah <strong>8 grup</strong> sidebar sungguhan (Form Input, Form Monitoring dan Evaluasi, Form Cetak,
                    Visualisasi, Miscellaneous, Access, Utilities, Settings; urutannya mengikuti urutan asli di sidebar). Warna aksen menandai grup
                    yang paling sering dipakai PIC OPD sehari-hari (Form Input, Form Monitoring dan Evaluasi, Form Cetak, Visualisasi); grup lainnya
                    (Miscellaneous, Access, Settings, Utilities) sebagian besar hanya terlihat penuh oleh Admin/Super Admin — kecuali{' '}
                    <strong>Miscellaneous</strong> yang justru sengaja dibuka untuk SEMUA pengguna login (lihat kartu di bawah).
                </p>
                <Screenshot
                    src="/images/panduan/peta-sidebar.png"
                    alt="Bagian atas sidebar MR Kabar dengan grup Form Input terbuka, memperlihatkan Data Umum, CEE, Risiko, dan Ekspor/Impor KRS"
                    caption="Bagian atas sidebar yang sesungguhnya, dengan grup Form Input terbuka. Aplikasi hanya membuka satu grup pada satu waktu; peta selengkapnya ada pada kartu di bawah ini."
                    tegak
                />
                <MenuMapGrid
                    groups={[
                        {
                            title: 'Dashboard & Panduan',
                            tone: 'accent',
                            items: [
                                'Dashboard',
                                'Apa itu Manajemen Risiko / MR Kabar (halaman ini)',
                                'Video Edukasi — 3 video, Pre-Test & Post-Test',
                            ],
                        },
                        {
                            title: 'Form Input',
                            tone: 'accent',
                            items: [
                                'Data Umum',
                                'Data Risiko (IRS dan IRO) — gabungan read-only',
                                'I_a_KRS_Pemda',
                                'I_b_IRS_Pemda',
                                'II_a_KRS_PD',
                                'II_b_IRS_PD',
                                'III_a_KRO_PD',
                                'III_b_IRO_PD',
                                'Ekspor/Impor KRS (Excel)',
                                '1a_Kuesioner CEE',
                                '1b_CEE Berdasarkan Dokumen',
                                '1c_Simpulan Survei Persepsi',
                                '1d_RTP CEE',
                                'Kelola Pertanyaan CEE (Admin)',
                            ],
                        },
                        {
                            title: 'Form Monitoring dan Evaluasi',
                            tone: 'accent',
                            items: ['8-9_Monitoring RTP', '10_Pencatatan Kejadian Risiko'],
                        },
                        {
                            title: 'Visualisasi',
                            tone: 'accent',
                            items: ['KRS_IRS_Pemda Visualisasi', 'KRS_IRS_PD Visualisasi', 'KRO_IRO_PD Visualisasi'],
                        },
                        {
                            title: 'Form Cetak',
                            tone: 'accent',
                            items: [
                                'Semua Form — pratinjau & satu PDF',
                                'CEE 1a/1b/1c (cetak)',
                                '2a/2b/2c — Penetapan Konteks',
                                '3a/3b/3c — Identifikasi Risiko',
                                '4/5 — Hasil Analisis & Prioritas',
                                '6/7 — RTP',
                                '8/9/10 — Monitoring & Evaluasi',
                                '11/12/13/14 — Laporan',
                                'Struktur Pengelolaan Risiko',
                            ],
                        },
                        {
                            title: 'Miscellaneous',
                            tone: 'accent',
                            items: ['Risiko 100 Program Bupati', 'PKPT Berbasis Risiko', 'MR Fraud', 'ERPIKA (Admin)'],
                        },
                        {
                            title: 'Utilities',
                            items: [
                                'Audit Logs (Admin)',
                                'File Manager',
                                'Troubleshoot (Admin)',
                                'Data Terhapus',
                                'Lapor Kejadian Risiko',
                                'Rekap Lapor Kejadian Risiko',
                                'Storage (Admin)',
                                'Graphify (Admin)',
                            ],
                        },
                        {
                            title: 'Settings (Admin)',
                            items: [
                                'Menu Manager',
                                'App Settings',
                                'Backup → Backup DB dan GitHub',
                                'Backup → Ekspor/Impor Excel',
                                'Keterangan Pendukung',
                            ],
                        },
                        {
                            title: 'Access (Admin)',
                            items: ['Permissions', 'Users', 'Roles'],
                        },
                    ]}
                />
                <Kotak title="Kenapa beberapa item tidak terlihat di sidebar saya?">
                    Setiap item menu (dan bahkan setiap grup) dikontrol izin (<code>permission_name</code>) sendiri-sendiri lewat{' '}
                    <code>Access → Roles</code>/<code>Permissions</code> — kalau peran akun Anda tidak memiliki izin tersebut, item itu otomatis
                    disembunyikan dari sidebar Anda (bukan ditampilkan tapi ditolak saat diklik). Ini prinsip &quot;fail-closed by default, fail-open
                    untuk fitur yang memang harus terbuka lintas-peran&quot; — beberapa item (Data Terhapus, File Manager, Lapor Kejadian Risiko)
                    sengaja fail-open supaya PIC biasa tetap bisa memakainya untuk data miliknya sendiri, dengan pembatasan kepemilikan ditegakkan di
                    controller-nya, bukan di menu.
                </Kotak>
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'dashboard',
        title: 'Dashboard MR Kabar',
        navLabel: '7. Dashboard (18 Widget)',
        content: (
            <>
                <p>
                    Halaman pertama setelah login — merangkum data dari seluruh fitur (Form Input, Form Monitoring &amp; Evaluasi, Lapor Kejadian
                    Risiko) ke dalam <strong>18 widget di 6 seksi</strong>, disusun mengikuti kebutuhan wajib Perdep PPKD No.4/2019 (Matriks Risiko
                    Bab II.D, Daftar Prioritas Bab III Tahap 2, RTP Tahap 3, Pemantauan berjenjang Tahap 5, Pelaporan Bab IV) — bukan sekadar
                    dashboard umum, tapi representasi visual dari kewajiban pelaporan yang sudah ditetapkan Perdep. Judul halamannya sendiri{' '}
                    <strong>&quot;Dashboard MR Kabar&quot;</strong>, dengan subjudul &quot;Manajemen Risiko Pemerintah Kabupaten Aceh Barat&quot; di
                    bawahnya.
                </p>
                <ScreenshotPair
                    left={{
                        src: '/images/panduan/dashboard-light.png',
                        alt: 'Tampilan Dashboard MR Kabar — mode terang',
                        caption: 'Dashboard — mode terang (light)',
                    }}
                    right={{
                        src: '/images/panduan/dashboard-dark.png',
                        alt: 'Tampilan Dashboard MR Kabar — mode gelap',
                        caption: 'Dashboard — mode gelap (dark)',
                    }}
                />
                <p className="text-foreground mt-2 text-xs font-medium">Peta 6 seksi sebelum masuk detail tiap widget</p>
                <WidgetGrid
                    items={[
                        { title: 'Seksi 1 — Ringkasan (4 kartu)', desc: 'Total Risiko, Risiko Prioritas, RTP Selesai, Kepatuhan Pelaporan' },
                        { title: 'Seksi 2 — Analisis & Peta Risiko (2 widget)', desc: 'Matriks 5×5, Progres Tahapan per UPR' },
                        {
                            title: 'Seksi 3 — Distribusi Risiko (5 widget)',
                            desc: 'per Tingkatan, per Kategori, Siklus 4-Skor, per Penyebab Risiko (7M+1E/PESTLE), per Respon Risiko RTP (AAMSA)',
                        },
                        { title: 'Seksi 4 — Prioritas & Tren (3 widget)', desc: 'Daftar Prioritas, Tren Level, Tren Efektivitas Pengendalian' },
                        {
                            title: 'Seksi 5 — Kinerja UPR (2 widget)',
                            desc: 'Ranking Eksposur OPD (tiap baris dapat diklik untuk membuka Data Risiko gabungan milik OPD itu), Log Kejadian Risiko',
                        },
                        { title: 'Seksi 6 — Kepatuhan & Aktivitas (2 widget)', desc: 'Kepatuhan Pelaporan Berkala, Aktivitas Terbaru' },
                    ]}
                />
                <Kotak title="Data selalu ter-scope sesuai peran" tone="accent">
                    PIC OPD biasa hanya melihat data OPD-nya sendiri di seluruh widget (kecuali beberapa yang memang dirancang lintas-OPD, ditandai di
                    bawah). Admin/Super Admin melihat rekap lintas seluruh Pemda secara default, plus widget tambahan yang tidak muncul untuk PIC
                    biasa (Ranking Eksposur Risiko).
                </Kotak>
                <Kotak title="Filter Tahun & OPD (khusus Admin/Super Admin)" tone="accent">
                    Pojok kanan atas Dashboard selalu punya dropdown <strong>Tahun</strong> (menampilkan tahun-tahun yang punya minimal 1 risiko
                    tercatat). Khusus Admin/Super Admin, ada dropdown kedua <strong>&quot;Semua OPD&quot;</strong> di sebelah kirinya — memilih satu
                    OPD tertentu akan mempersempit SELURUH widget ke data OPD itu saja (persis seperti sudut pandang PIC OPD tersebut), termasuk
                    menyembunyikan widget &quot;Ranking Eksposur Risiko per OPD&quot; (karena ranking lintas-OPD tidak relevan lagi saat sudah
                    difokuskan ke 1 OPD). PIC biasa tidak melihat dropdown OPD ini sama sekali — selalu otomatis terkunci ke OPD miliknya sendiri.
                </Kotak>
                <Kotak title="Banyak widget kini bisa diklik untuk melihat rincian">
                    Widget berikut mendukung interaksi klik <InteractiveTag /> — klik sel matriks, bar chart, atau baris daftar untuk membuka rincian
                    risiko/tahapan yang bersangkutan dalam sebuah dialog, lengkap dengan tombol yang langsung membuka halaman Form terkait (IRS
                    Pemda/IRS PD/IRO PD/Form Input) dengan baris yang dimaksud otomatis ter-sorot (ring oranye) dan di-scroll ke tengah layar — sama
                    persis seperti hasil pencarian teks di halaman itu, tanpa perlu mengetik apa pun.
                </Kotak>

                <p className="text-foreground mt-3 font-medium">Seksi 1 — Ringkasan (4 kartu angka)</p>
                <StatCardGrid
                    items={[
                        { label: 'Total Risiko Teridentifikasi', value: '31', desc: 'Gabungan Strategis Pemda + OPD + Operasional', tone: 'accent' },
                        { label: 'Risiko Prioritas', value: '12', desc: 'Skala Risiko ≥ ambang Tinggi', tone: 'accent' },
                        { label: 'RTP Selesai Disusun', value: '12/12', desc: '% risiko prioritas yang sudah punya RTP' },
                        { label: 'Kepatuhan Pelaporan', value: '5/5', desc: '% OPD wajib dgn Form 8/9/10 lengkap' },
                    ]}
                />
                <p className="text-muted-foreground text-xs">
                    Basis data: Form 3a/3b/3c (identifikasi), Form 4/5 (analisis &amp; prioritas), Form 6/7 (RTP), dan kelengkapan Form 8/9/10 sebagai
                    proxy kepatuhan pelaporan (lihat catatan di Seksi 6 di bawah). Angka contoh di atas hanya ilustrasi — akan berbeda sesuai data
                    riil &amp; filter Tahun/OPD yang sedang aktif.
                </p>
                <Kotak title="Klik kartu untuk melihat rinciannya" tone="accent">
                    <p>
                        Keempat kartu dapat diklik (tulisan <strong>Rincian</strong> di pojok kanan bawah kartu). Panel yang terbuka menjawab
                        pertanyaan lanjutan dari angkanya:
                    </p>
                    <ul className="mt-1 list-disc space-y-1 pl-5">
                        <li>
                            <strong>Total Risiko</strong> — jumlah per tingkatan beserta angka tahun lalu, sebaran per level risiko, jumlah per
                            perangkat daerah, dan perangkat daerah yang belum mengidentifikasi satu risiko pun.
                        </li>
                        <li>
                            <strong>Risiko Prioritas</strong> — jumlah per level di luar Selera Risiko, yang belum punya RTP, dan apakah Skala Risiko
                            Target sudah di dalam selera.
                        </li>
                        <li>
                            <strong>RTP Selesai Disusun</strong> — risiko prioritas yang RTP-nya belum disusun ditaruh paling atas, respon AAMSA tiap
                            RTP, dan apakah RTP itu sudah dipantau di Form 8-9.
                        </li>
                        <li>
                            <strong>Kepatuhan Pelaporan</strong> — status tiap perangkat daerah dengan tautan langsung ke Form 8-9 dan Form 10-nya.
                        </li>
                    </ul>
                    <p className="mt-1">
                        Setiap baris membuka data asalnya di tab baru. Angka di panel selalu sama dengan angka di kartunya karena dihitung dari data
                        yang sama.
                    </p>
                </Kotak>
                <Kotak title="Kepatuhan Pelaporan: penyebutnya BUKAN seluruh OPD Pemda" tone="accent">
                    Angka &quot;X dari Y&quot; di kartu ini <strong>tidak</strong> memakai jumlah seluruh OPD Pemda (mis. 49) sebagai penyebut — hanya
                    OPD yang <strong>sudah punya minimal satu risiko teridentifikasi</strong> di tahun yang sedang difilter yang dihitung sebagai
                    &quot;wajib lapor&quot;. OPD yang belum sama sekali mengisi identifikasi risiko tahun itu ditandai <strong>N/A</strong> di widget
                    6.1 (bukan &quot;Belum Lapor&quot;) — karena memang belum ada dasar untuk menilai kepatuhannya. Subteks kecil di bawah angka
                    menyebutkan total OPD terdaftar di sistem (mis. &quot;5 dari 49 OPD terdaftar sudah lengkap RTP &amp; Monev&quot;) sebagai konteks
                    skala sebenarnya.
                </Kotak>

                <p className="text-foreground mt-4 font-medium">Seksi 2 — Analisis &amp; Peta Risiko</p>
                <WidgetGrid
                    items={[
                        {
                            title: '2.1 Peta Risiko (Matriks 5×5)',
                            desc: 'Grid Dampak × Kemungkinan berwarna sesuai Bab II.D, menampilkan jumlah risiko per sel — skala & warna tiap sel diambil LANGSUNG dari tabel referensi yang dikonfigurasi Admin di Settings > Keterangan Pendukung (bukan dihitung ulang dampak×kemungkinan), supaya selalu konsisten dengan Matriks Analisis Risiko di Form Cetak 4. Klik sel yang berisi risiko untuk melihat daftar uraian risikonya, lalu klik salah satu risiko untuk membuka rinciannya. Garis putus-putus bertangga pada matriks adalah batas Selera Risiko: sel di luarnya wajib punya Rencana Tindak Pengendalian. Letaknya diturunkan dari penanda level di Keterangan Pendukung sehingga bergeser sendiri saat seleranya diubah, dan bentuknya bertangga — bukan lurus — karena mengikuti peringkat 1–25 yang memang tidak simetris.',
                        },
                        {
                            title: '2.2 Progres Tahapan per UPR',
                            desc: 'Bar horizontal per OPD, menunjukkan X/7 tahapan selesai (CEE → Identifikasi → Analisis → RTP Risiko Prioritas → RTP CEE → Monitoring 8/9 → Pencatatan 10) — emas saat berjalan, hijau saat 100%. Arahkan kursor (hover) ke satu baris OPD untuk melihat daftar lengkap ke-7 tahapannya (centang hijau/silang kuning), lalu klik salah satu tahap yang belum selesai untuk membuka Form terkait secara langsung.',
                        },
                    ]}
                />
                <Kotak title="Tahap 'RTP Risiko Prioritas' — memastikan bukan sekadar 'ada identifikasi'">
                    Tahap ini BARU ditambahkan: sebelumnya OPD bisa tampil &quot;Selesai&quot; di widget 2.2 meski salah satu risiko prioritasnya
                    (skala Tinggi/Sangat Tinggi) belum punya Rencana Tindak Pengendalian sama sekali — celah ini hanya terlihat lewat kartu Ringkasan
                    &quot;RTP Selesai Disusun&quot; yang terpisah. Sekarang tahap ke-4 dari 7 secara eksplisit memeriksa:{' '}
                    <strong>apakah SELURUH risiko prioritas OPD ini sudah punya RTP?</strong> — kalau ada satu saja yang kosong, OPD itu tidak
                    dianggap &quot;Selesai&quot;.
                </Kotak>

                <p className="text-foreground mt-4 font-medium">Seksi 3 — Distribusi Risiko</p>
                <WidgetGrid
                    items={[
                        {
                            title: '3.1 Distribusi per Tingkatan',
                            desc: 'Donut chart 3 kategori: Strategis Pemda, Strategis OPD, Operasional OPD (basis Form 2a/2b/2c).',
                        },
                        {
                            title: '3.2 Distribusi per Kategori Risiko',
                            desc: 'Bar horizontal per Jenis Risiko (41 kategori baku, mis. Keuangan, SDM, TI) — bantu Inspektorat/Komite merencanakan audit tematik. Klik salah satu bar untuk melihat daftar risiko di kategori itu, lalu klik satu risiko untuk membuka rinciannya.',
                        },
                        {
                            title: '3.3 Siklus 4-Skor Risiko (Inheren → Residual → Target → Aktual)',
                            desc: 'Bar bertumpuk per risiko (biru = Residual/Current, merah di ujungnya = Gap ke Inheren), DITAMBAH dua marker: ◆ hijau = Target (sasaran RTP, dari Form Input Risiko) dan ▲ oranye = Aktual (hasil monitoring, dari Form 9 — muncul kalau sudah dimonitor). Diurutkan DESC berdasarkan Gap Inheren→Residual terbesar. HANYA menampilkan risiko yang Skala Inheren-nya sudah diisi (opsional). Arahkan kursor ke satu bar untuk melihat keempat skor sekaligus (Inheren/Residual/Target/Aktual) plus deviasi Aktual-vs-Target; klik untuk membuka rincian.',
                        },
                        {
                            title: '3.4 Distribusi per Penyebab Risiko (7M+1E / PESTLE)',
                            desc: 'Bar horizontal per kategori penyebab: biru = Internal (7M+1E: Men, Machine, Method, Material, Money, Management, Measurement, Environment), jingga = Eksternal (PESTLE), abu-abu = belum dikategorikan. Satu risiko dihitung di setiap kategori penyebab yang ditulisnya. Klik satu bar untuk membuka daftar risikonya beserta uraian penyebab pada kategori itu.',
                        },
                        {
                            title: '3.5 Distribusi per Respon Risiko RTP (AAMSA)',
                            desc: 'Bar horizontal per respon yang ditulis pada Rencana Tindak Pengendalian: Avoid, Abate, Mitigate, Share/Transfer, Accept. Satu risiko dihitung di setiap respon RTP-nya. Klik satu bar untuk membuka daftar risiko beserta uraian RTP-nya, sehingga terlihat apakah pilihan respon sudah sejalan dengan tingkat risikonya.',
                        },
                    ]}
                />
                <p className="text-foreground mt-2 text-xs font-medium">Ilustrasi widget 3.2 — 5 kategori dgn risiko terbanyak</p>
                <MiniBarChart
                    items={[
                        { label: 'Keuangan dan Pendapatan', value: 42, max: 42, tone: 'accent' },
                        { label: 'Kepegawaian dan SDM', value: 31, max: 42 },
                        { label: 'Ketentraman & Ketertiban', value: 24, max: 42 },
                        { label: 'Kesehatan', value: 18, max: 42 },
                        { label: 'Pendidikan', value: 15, max: 42 },
                    ]}
                />
                <Kotak title="Siklus 4-Skor Risiko — Inheren, Residual, Target, Aktual" tone="accent">
                    <p>
                        Perdep Pasal 1 angka 10 mendefinisikan &quot;Sisa Risiko&quot; sebagai risiko SETELAH mempertimbangkan pengendalian yang ada —
                        secara implisit membedakannya dari <strong>risiko inheren</strong> (sebelum pengendalian). Perdep sendiri merujuk{' '}
                        <strong>COSO ERM 2004</strong> (8 komponen, lihat bagian &quot;Bagaimana&quot;), BUKAN COSO ERM 2017 — siklus 4-skor di bawah
                        ini adalah perluasan MR Kabar sendiri (bukan istilah yang diambil literal dari salah satu versi COSO), disusun supaya proses
                        Risk Assessment → Risk Response → evaluasi hasil nyatanya bisa ditelusuri utuh dalam satu siklus. MR Kabar mencatat{' '}
                        <strong>4 titik skor</strong> per risiko, bukan cuma 2:
                    </p>
                    <ul className="mt-1 list-disc space-y-1 pl-5">
                        <li>
                            <strong>Inheren</strong> — risiko sebelum ada pengendalian sama sekali. Diisi di Form Input Risiko (opsional, tapi WAJIB
                            kalau Kategori Existing Control dinilai — lihat toggle &quot;Apakah sudah ada Existing Control?&quot; di bagian{' '}
                            <a href="#tata-cara" className="text-sky-500 underline underline-offset-2">
                                Tata Cara Pengisian
                            </a>
                            ).
                        </li>
                        <li>
                            <strong>Residual/Current</strong> — risiko SEKARANG, setelah pengendalian yang sudah ada diperhitungkan. Kolom Skala
                            Dampak/Kemungkinan/Risiko yang lama di Form Input SELALU berarti nilai ini.
                        </li>
                        <li>
                            <strong>Target</strong> — sasaran/proyeksi setelah Rencana Tindak Pengendalian (RTP) yang direncanakan benar-benar
                            dijalankan. Diisi di Form Input Risiko (field &quot;Kategori Proyeksi RTP&quot; + Skala Dampak/Kemungkinan Target),
                            SEBELUM RTP jalan.
                        </li>
                        <li>
                            <strong>Aktual</strong> — hasil re-assessment NYATA setelah RTP benar-benar berjalan, dicek saat monitoring. Diisi
                            BELAKANGAN di <strong>Form 9</strong> (bukan lagi di Form Input Risiko), karena satu risiko bisa punya lebih dari satu RTP
                            yang masing-masing dimonitor terpisah.
                        </li>
                    </ul>
                    <p className="mt-1">
                        <strong>Sistem menolak penyimpanan</strong> kalau Skala Risiko Inheren lebih rendah dari Residual, atau Target lebih tinggi
                        dari Inheren — karena pengendalian secara logis hanya bisa MENGURANGI risiko. Tidak ada guard antara Target dan Aktual —
                        Aktual BOLEH lebih tinggi dari Target, itu justru insight utamanya: RTP tidak berjalan seefektif rencana.
                    </p>
                    <p className="text-foreground mt-2 text-xs font-medium">
                        Contoh nyata — risiko &quot;OPD terlambat menyerahkan laporan realisasi belanja modal&quot;:
                    </p>
                    <SkorEmpatTahapDiagram
                        items={[
                            { label: 'Inheren', skala: 24, keterangan: 'D5×K5 — tanpa kontrol sama sekali', warna: 'bg-rose-600' },
                            { label: 'Residual', skala: 12, keterangan: 'D4×K3 — dgn existing control (CE)', warna: 'bg-sky-600' },
                            { label: 'Target', skala: 6, keterangan: 'D4×K2 — proyeksi RTP baru (E)', warna: 'bg-emerald-600' },
                            { label: 'Aktual', skala: 9, keterangan: 'D4×K3 — hasil monitoring (CE, RTP meleset)', warna: 'bg-amber-500' },
                        ]}
                    />
                    <p className="text-muted-foreground text-xs">
                        Aktual (9) lebih tinggi dari Target (6) — sinyal bahwa RTP yang direncanakan (diproyeksikan &quot;Efektif&quot;) ternyata di
                        lapangan cuma tercapai &quot;Cukup Efektif&quot;, butuh tindak lanjut.
                    </p>
                </Kotak>

                <p className="text-foreground mt-4 font-medium">Seksi 4 — Prioritas &amp; Tren</p>
                <WidgetGrid
                    items={[
                        {
                            title: '4.1 Daftar Risiko Prioritas',
                            desc: 'Daftar SELURUH risiko dengan Skala Risiko ≥ ambang Tinggi (bukan dipotong ke sejumlah tertentu) — Uraian, OPD, badge Skala, dan status RTP (Tersusun/Belum RTP), dengan area scroll internal dan keterangan total di bawah. Klik satu risiko untuk membuka rinciannya.',
                        },
                        {
                            title: '4.2 Tren Level Risiko (5 Tahun Terakhir)',
                            desc: 'Area chart 5 tahun terakhir, 2 garis berlabel angka: Sangat Tinggi (merah) & Tinggi (oranye) — mendukung evaluasi Bab IV triwulanan/tahunan.',
                        },
                    ]}
                />
                <Kotak title="Widget: Tren Efektivitas Pengendalian (5 Tahun Terakhir)" tone="accent">
                    Lebar-penuh, diletakkan tepat di bawah widget 4.2 — menjawab pertanyaan &quot;apakah pengendalian yang sudah dijalankan Pemda
                    benar-benar berhasil menurunkan risiko dari waktu ke waktu, DAN apakah RTP yang dijalankan sesuai rencana?&quot;, memakai data
                    4-skor yang sama dengan widget 3.3. Tiga garis saling melengkapi (perhatikan: dua sumbu Y berbeda skala, kiri untuk Skala -10–25,
                    kanan untuk Persen 0–100%):
                    <ul className="mt-1 list-disc space-y-1 pl-5">
                        <li>
                            <strong>Rata-rata Gap</strong> (hijau) — BESARAN keberhasilan pengendalian existing: rata-rata penurunan skala risiko
                            (Inheren − Residual/Current) dari seluruh risiko yang dinilai tahun itu.
                        </li>
                        <li>
                            <strong>Cakupan Signifikan</strong> (biru) — CAKUPAN keberhasilan: persentase risiko dengan gap ≥ 5 poin (ambang tampilan
                            Dashboard, bisa disesuaikan) — memastikan keberhasilan itu MERATA di banyak risiko, bukan cuma didongkrak segelintir
                            risiko besar yang kebetulan gap-nya ekstrem.
                        </li>
                        <li>
                            <strong>Rata-rata Deviasi Target vs Aktual</strong> (oranye, garis putus-putus) — metrik BARU: rata-rata (Aktual − Target)
                            dari risiko yang SUDAH dimonitor di Form 9. Positif berarti RTP rata-rata tidak seefektif rencana (butuh perhatian);
                            negatif/nol berarti RTP rata-rata mencapai atau melampaui target. HANYA dihitung dari risiko yang sudah punya Target{' '}
                            <em>dan</em> Aktual sekaligus — biasanya sampelnya lebih kecil dari total risiko dinilai, karena Aktual baru terisi
                            setelah monitoring berjalan.
                        </li>
                    </ul>
                    Kombinasi ketiganya penting: rata-rata gap bisa &quot;terlihat bagus&quot; padahal cuma disumbang sedikit risiko (Cakupan
                    Signifikan mengungkap itu), dan gap yang besar di atas kertas tidak menjamin RTP benar-benar berjalan sesuai rencana (Deviasi
                    Target vs Aktual mengungkap itu).
                </Kotak>

                <p className="text-foreground mt-4 font-medium">Seksi 5 — Kinerja Unit Pemilik Risiko</p>
                <WidgetGrid
                    items={[
                        {
                            title: '5.1 Ranking Eksposur Risiko per OPD',
                            desc: 'HANYA Admin/Super Admin, dan hanya saat sedang melihat "Semua OPD" (bukan 1 OPD terfilter) — daftar 10 OPD dengan skor risiko rata-rata (dari seluruh risiko OPD itu) tertinggi, bar oranye berlabel persentase 2 desimal, bantu Kepala Daerah/Sekda cepat melihat OPD yang perlu perhatian. OPD dengan sampel risiko sedikit (< 5) ditandai badge "Sampel kecil" & ditaruh di urutan bawah, supaya tidak menyesatkan.',
                        },
                        {
                            title: '5.2 Log Kejadian Risiko Terealisasi',
                            desc: 'Daftar SELURUH kejadian nyata (bukan RTP rencana, bukan dibatasi 10 lagi), gabungan Form 10 (kertas kerja resmi) + Lapor Kejadian Risiko (laporan warga yang BELUM dicatat ke Form 10) — sekali kejadian "naik status" ke Form 10, hanya muncul SEKALI dgn label "Form 10 (dari Laporan Warga)", tidak dobel. Dilengkapi 3 filter (Semua/Laporan Warga/Pencatatan Internal), dropdown filter OPD & Bulan, dan pilihan urutan Terbaru/Terlama dulu.',
                        },
                    ]}
                />

                <p className="text-foreground mt-4 font-medium">Seksi 6 — Kepatuhan &amp; Aktivitas Sistem</p>
                <WidgetGrid
                    items={[
                        {
                            title: '6.1 Kepatuhan Pelaporan Berkala',
                            desc: 'Grid status per OPD — Lengkap (hijau)/Sebagian (kuning)/Belum Lapor (merah)/N/A (abu-abu, OPD tanpa risiko teridentifikasi tahun itu) — PROXY dari kelengkapan Form 8/9/10 (bukan tanggal jatuh tempo formal, karena Perdep tidak mendefinisikan due_date eksplisit).',
                        },
                        {
                            title: '6.2 Aktivitas Terbaru',
                            desc: 'Feed hingga 200 aktivitas terakhir "siapa mengubah apa, kapan" dari audit trail (activity log) — dicakup: risiko, RTP, CEE, Monitoring, Pencatatan Kejadian, Laporan Kejadian warga. PIC biasa hanya melihat aktivitas OPD-nya sendiri, Admin melihat semua. Dilengkapi 4 dropdown filter (User, Jenis Aksi, Jenis Data, urutan Terbaru/Terlama).',
                        },
                    ]}
                />

                <Kotak title="Kenapa sebagian istilah widget berbeda dari rencana awal?">
                    Beberapa istilah disesuaikan dari rencana awal ke realita data yang tersedia di aplikasi — mis. &quot;Kepatuhan Pelaporan TW&quot;
                    jadi proxy kelengkapan Form 8/9/10 (bukan due_date formal, karena Perdep tidak mendefinisikannya), dan widget 5.2 sekarang
                    benar-benar tersambung dengan fitur Lapor Kejadian Risiko lewat tombol &quot;Catat ke Form 10&quot; — lihat penjelasan lengkap di
                    bagian{' '}
                    <a href="#lapor-kejadian" className="text-sky-500 underline underline-offset-2">
                        Lapor Kejadian Risiko
                    </a>
                    .
                </Kotak>
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'bagaimana',
        title: 'Bagaimana — Alur Proses Manajemen Risiko (5 Tahap)',
        navLabel: '8. Bagaimana Prosesnya?',
        content: (
            <>
                <p>Perdep PPKD No.4/2019 Bab III menetapkan 5 tahap proses pengelolaan risiko, berurutan:</p>
                <p className="text-foreground mt-2 text-xs font-medium">
                    Padanan 5 tahap SPIP dgn 8 komponen COSO ERM 2004 (latar belakang konseptual — versi yang dirujuk Perdep, BUKAN COSO ERM 2017 yang
                    5-komponen)
                </p>
                <SimpleTable
                    headers={['5 Tahap SPIP/Perdep', 'Komponen COSO ERM 2004 yang melandasinya']}
                    rows={[
                        ['1. Identifikasi Kelemahan Lingkungan Pengendalian', 'Lingkungan Internal (Internal Environment)'],
                        ['2. Penilaian Risiko', 'Penentuan Tujuan, Identifikasi Kejadian, Penilaian Risiko, Respon Risiko'],
                        ['3. Kegiatan Pengendalian', 'Aktivitas Kontrol (Control Activities)'],
                        ['4. Informasi & Komunikasi', 'Informasi & Komunikasi (Information & Communication)'],
                        ['5. Pemantauan', 'Pemantauan (Monitoring)'],
                    ]}
                />
                <FlowVertical
                    items={[
                        {
                            title: 'Identifikasi Kelemahan Lingkungan Pengendalian',
                            desc: (
                                <>
                                    Menilai seberapa kondusif lingkungan pengendalian internal OPD, memakai metode CEE/CSA (Control Self-Assessment)
                                    lewat kuesioner (Form 1a), reviu dokumen (Form 1b), dan simpulan gabungan (Form 1c). Ini fondasi sebelum menilai
                                    risiko spesifik — di MR Kabar dikerjakan lewat menu <strong>CEE</strong>.
                                </>
                            ),
                        },
                        {
                            title: 'Penilaian Risiko',
                            desc: (
                                <>
                                    Tahap paling kompleks: (a) menetapkan konteks tiga tingkat (Pemda/OPD/Kegiatan, lewat Form 2a/2b/2c — di MR Kabar
                                    menu <strong>KRS Pemda/KRS PD/KRO PD</strong>), (b) mengidentifikasi risiko dengan atribut wajib (kode risiko,
                                    pemilik, penyebab, sumber, sifat controllable/uncontrollable, dampak, pihak terkena dampak — menu{' '}
                                    <strong>IRS Pemda/IRS PD/IRO PD</strong>), (c) menganalisis risiko berdasarkan skor dampak × kemungkinan untuk
                                    menghasilkan daftar risiko prioritas.
                                </>
                            ),
                        },
                        {
                            title: 'Kegiatan Pengendalian',
                            desc: (
                                <>
                                    Membangun infrastruktur Rencana Tindak Pengendalian (RTP) dan melaksanakan kebijakan/prosedur pengendalian yang
                                    sudah ditetapkan — ada DUA jenis RTP di MR Kabar, sumbernya beda:
                                    <ul className="mt-1 list-disc space-y-1 pl-5">
                                        <li>
                                            <strong>RTP atas CEE</strong> (kelemahan lingkungan pengendalian) — diisi lewat <code>1d_RTP CEE</code>{' '}
                                            untuk unsur yang simpulan 1c-nya &quot;Kurang Memadai&quot;, dicetak lewat <strong>Form 6</strong>.
                                        </li>
                                        <li>
                                            <strong>RTP atas risiko</strong> — memakai field <code>RENCANA TINDAK PENGENDALIAN</code>,{' '}
                                            <code>KATEGORI EXISTING CONTROL</code> (4 tingkat: Tidak Efektif/Kurang Efektif/Cukup Efektif/Efektif),{' '}
                                            <code>PENANGGUNG JAWAB PENGENDALIAN</code>, dan <code>UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN</code> yang
                                            sudah ada di form IRS/IRO — tidak perlu form input terpisah, langsung dicetak lewat{' '}
                                            <strong>Form 7</strong>. Lihat penjelasan lengkap toggle Existing Control &amp; Skor Risiko 4-Tahap di
                                            bagian{' '}
                                            <a href="#tata-cara" className="text-sky-500 underline underline-offset-2">
                                                Tata Cara Pengisian
                                            </a>{' '}
                                            di bawah.
                                        </li>
                                    </ul>
                                </>
                            ),
                        },
                        {
                            title: 'Informasi & Komunikasi',
                            desc: 'Hasil penilaian risiko disosialisasikan lewat Surat Edaran pimpinan, publikasi JDIH (Jaringan Dokumentasi dan Informasi Hukum), dan sosialisasi internal OPD.',
                        },
                        {
                            title: 'Pemantauan',
                            desc: 'Dilakukan berjenjang (Kepala Daerah → Unit Kepatuhan → Kepala OPD → Kabag/Kabid → Kasi/Kasubbag), ditambah evaluasi terpisah oleh Inspektorat sebagai Lini Ketiga.',
                        },
                    ]}
                />

                <p className="text-foreground mt-2 font-medium">5 respon risiko (dasar penyusunan RTP) — mnemonik A-A-M-S-A</p>
                <SimpleTable
                    headers={['Respon', 'Arti', 'Penjelasan']}
                    rows={[
                        [<ColorBadge color="red">Avoid</ColorBadge>, 'Hindari', 'Tidak memulai/melanjutkan kegiatan berisiko.'],
                        [<ColorBadge color="amber">Abate</ColorBadge>, 'Cegah kemungkinan', 'Mengurangi peluang risiko terjadi.'],
                        [<ColorBadge color="amber">Mitigate</ColorBadge>, 'Kurangi dampak', 'Abate + Mitigate sering disebut satu istilah "Reduce".'],
                        [
                            <ColorBadge color="sky">Share/Transfer</ColorBadge>,
                            'Bagi',
                            'Asuransi, kemitraan, joint venture (bisa menimbulkan risiko baru).',
                        ],
                        [<ColorBadge color="emerald">Accept/Retain</ColorBadge>, 'Terima', 'Menerima sisa risiko, pilihan terakhir.'],
                    ]}
                />

                <p className="text-foreground mt-4 font-medium">Struktur kode risiko</p>
                <p className="text-center font-mono text-sm">
                    <ColorBadge color="red">PREFIX</ColorBadge>.<ColorBadge color="amber">TAHUN</ColorBadge>.
                    <ColorBadge color="sky">JENIS</ColorBadge>.<ColorBadge color="emerald">ENTITAS PENILAI</ColorBadge>.NOMOR URUT
                </p>
                <SimpleTable
                    headers={['Bagian', 'Contoh', 'Artinya', 'Sumber']}
                    rows={[
                        [
                            <ColorBadge color="red">PREFIX</ColorBadge>,
                            'RSP',
                            'Risiko Strategis Pemda (RSO = Strategis OPD, ROO = Operasional OPD)',
                            'Otomatis dari halaman tempat risiko dicatat (IRS Pemda/IRS PD/IRO PD)',
                        ],
                        [<ColorBadge color="amber">TAHUN</ColorBadge>, '25', 'Tahun dinilai risiko, 2 digit terakhir', 'Field Tahun Dinilai Risiko'],
                        [
                            <ColorBadge color="sky">JENIS</ColorBadge>,
                            '37',
                            'Kode 2-digit Jenis Risiko (37 = Keuangan dan Pendapatan)',
                            'Field Jenis Risiko (41 pilihan baku)',
                        ],
                        [
                            <ColorBadge color="emerald">ENTITAS PENILAI</ColorBadge>,
                            '30',
                            'Kode urutan 2-digit entitas yang menilai (30 = Inspektorat)',
                            'Field Entitas PD yang Menilai',
                        ],
                        [
                            'NOMOR URUT',
                            '01',
                            'Nomor urut risiko dalam satu kombinasi Tahun + Jenis Risiko + Entitas Penilai, mulai dari 01 — BUKAN per Sasaran/Kegiatan (direset per kombinasi ini supaya Kode Risiko tidak dobel antar-Sasaran/Kegiatan berbeda)',
                            'Dihitung otomatis, tidak disimpan di database',
                        ],
                    ]}
                />
                <p className="text-foreground text-center font-mono text-sm">RSP.25.37.30.01</p>
                <p className="text-muted-foreground text-xs">
                    Kode ini dihitung ulang otomatis setiap kali dicetak (sama seperti Skala Risiko &amp; Prioritas) — bukan disimpan sebagai kolom
                    database sendiri, dan bukan pilihan bebas pengguna.
                </p>
                <Kotak title="Struktur 5-bagian mengikuti pola Perdep, ISI daftar Jenis/Entitas milik aplikasi">
                    Perdep PPKD No.4/2019 Lampiran 6 memang mencontohkan format kode risiko 5-bagian yang sama (Tingkat.Tahun.Jenis.Entitas.NomorUrut)
                    — struktur itulah yang direplikasi di atas. Namun ISI daftar kode &quot;Jenis Risiko&quot; (di Lampiran 6: 01–40 + 99=Lainnya) dan
                    &quot;Entitas/OPD yang Menilai&quot; (di Lampiran 6: daftar tetap 01=Pemda s.d. 33=RSUD + 99=Lainnya) di MR Kabar BUKAN salinan
                    literal angka Lampiran 6 tsb — melainkan data referensi tersendiri milik aplikasi (41 Jenis Risiko diberi kode 1–41 berurutan,
                    Entitas Penilai diberi kode sesuai urutan alfabetis OPD), yang bisa diedit Admin/Super Admin lewat{' '}
                    <code>Settings → Keterangan Pendukung</code>. Kalau Pemda ingin angkanya identik Lampiran 6 persis, itu berarti mengubah ISI kedua
                    tabel referensi tersebut, bukan cara kode risiko dihitung.
                </Kotak>
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'alur-data',
        title: 'Alur Data End-to-End — Satu Baris Risiko dari Awal sampai Dashboard',
        navLabel: '9. Alur Data End-to-End',
        content: (
            <>
                <p>
                    Menyatukan seluruh bagian di atas dalam satu gambar: begini perjalanan <strong>satu baris risiko</strong> sejak pertama dicatat
                    sampai muncul di Dashboard dan laporan resmi — berguna untuk melihat &quot;kalau saya ubah data di sini, ke mana efeknya
                    menjalar&quot;.
                </p>
                <DataPipeline
                    nodes={[
                        { label: 'KRS/KRO', desc: 'Konteks (Sasaran/Kegiatan)', tone: 'muted' },
                        { label: 'IRS/IRO', desc: 'Risiko dicatat', tone: 'accent' },
                        { label: 'Skala D×K', desc: 'Dihitung via Matriks 5×5', tone: 'accent' },
                        { label: 'RTP', desc: 'Rencana pengendalian', tone: 'accent' },
                        { label: 'Monitoring 8/9', desc: 'Komunikasi & pemantauan' },
                        { label: 'Skala Aktual', desc: 'Re-assessment nyata' },
                        { label: 'Form 10', desc: 'Kejadian dicatat' },
                        { label: 'Laporan 11/12/13', desc: 'Disusun & dicetak', tone: 'muted' },
                        { label: 'Dashboard', desc: 'Semua terangkum', tone: 'accent' },
                    ]}
                />
                <p className="text-foreground mt-3 font-medium">Tiga jalur turunan otomatis dari satu baris IRS/IRO</p>
                <p>
                    Setiap kali sebuah baris risiko disimpan (tambah/ubah/hapus), TIGA hal terjadi otomatis di belakang layar tanpa Anda perlu memicu
                    manual:
                </p>
                <div className="grid gap-3 sm:grid-cols-3">
                    <Kotak title="1. Visualisasi Hirarki" tone="accent">
                        Tabel gabungan <code>tbl_krs_irs_*</code>/<code>tbl_kro_iro_*</code> disusun ulang penuh (bukan hanya ditambah) — inilah yang
                        ditampilkan diagram pohon di menu Visualisasi. Proses ini berjalan otomatis di belakang layar begitu Anda Simpan; lihat
                        catatan &quot;Sinkron vs Antrian&quot; di bawah untuk detail kapan ini instan vs butuh beberapa detik.
                    </Kotak>
                    <Kotak title="2. Skala Risiko & Kode Risiko" tone="accent">
                        Dihitung ULANG setiap kali dibaca (Form Cetak/Dashboard dibuka) — bukan disimpan sebagai nilai tetap, supaya selalu konsisten
                        walau tabel referensi (Matriks 5×5, Jenis Risiko) diubah Admin belakangan.
                    </Kotak>
                    <Kotak title="3. Widget Dashboard" tone="accent">
                        Seluruh 16 widget membaca ulang data IRS/IRO/RTP/Monitoring terbaru setiap dibuka — tidak ada proses &quot;sinkronisasi
                        manual&quot; yang perlu dipicu sendiri oleh pengguna untuk Dashboard.
                    </Kotak>
                </div>
                <Kotak title="Sinkron (langsung) vs Antrian (background) — kapan rebuild diagram terasa instan">
                    Rebuild tabel gabungan (poin 1 di atas) bisa berjalan dengan dua cara tergantung konfigurasi server: <strong>mode sinkron</strong>{' '}
                    (rebuild langsung selesai sebelum halaman kembali ke Anda — sedikit lebih lambat per-simpan, tapi diagram PASTI langsung
                    ter-update) atau <strong>mode antrian</strong> (tiket rebuild masuk ke antrian, dikerjakan oleh proses <em>queue worker</em>{' '}
                    terpisah di belakang layar — Simpan jadi lebih cepat, tapi diagram baru ter-update beberapa saat kemudian, dan HANYA jika queue
                    worker benar-benar berjalan permanen di server). Kalau diagram terasa &quot;telat&quot; ter-update, kemungkinan besar server
                    sedang mode antrian dan queue worker-nya belum/berhenti berjalan — bukan bug di data Anda.
                </Kotak>
                <Kotak title="Kalau salah satu titik di atas tidak sesuai harapan, cek di sini dulu">
                    <ul className="list-disc space-y-1 pl-5">
                        <li>
                            Diagram pohon Visualisasi tidak menampilkan risiko baru? Cek dulu apakah baris IRS/IRO-nya benar-benar tersimpan (bukan
                            draft yang batal disimpan), lalu refresh halaman Visualisasi — kalau server sedang mode antrian (lihat catatan di atas),
                            beri jeda beberapa detik dulu sebelum menyimpulkan ada masalah.
                        </li>
                        <li>
                            Skala Risiko yang tercetak berubah tiba-tiba? Kemungkinan besar Admin baru saja mengubah tabel Matriks 5×5 atau rentang
                            Level Risiko di <code>Settings → Keterangan Pendukung</code> — bukan bug, karena nilai itu memang dihitung ulang tiap kali
                            dicetak.
                        </li>
                        <li>
                            Dashboard menampilkan angka berbeda dari Form Cetak? Lihat FAQ &quot;Apa bedanya Dashboard dengan Form Cetak?&quot; —
                            hampir selalu soal filter Tahun/OPD yang berbeda.
                        </li>
                    </ul>
                </Kotak>
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'identifikasi-risiko',
        title: 'Form Cetak: Identifikasi Risiko (3a/3b/3c)',
        navLabel: '10. Identifikasi Risiko (3a/3b/3c)',
        content: (
            <>
                <p>
                    Form 3a/3b/3c adalah tabel <strong>Identifikasi Risiko</strong> sesuai Lampiran 5 Perdep PPKD No.4/2019 — mencetak seluruh risiko
                    yang <strong>sudah teridentifikasi</strong> (data dari IRS Pemda / IRS PD / IRO PD) dalam satu tabel lengkap, dikelompokkan
                    mengikuti hierarki konteks yang sama persis dengan Form 2a/2b/2c (nomor Tujuan/Sasaran/Program/Kegiatan identik di kedua form,
                    supaya keduanya bisa dibaca berdampingan).
                </p>

                <FlowHorizontal
                    items={[
                        { label: '3a', desc: 'Identifikasi Risiko Strategis Pemda', tone: 'accent' },
                        { label: '3b', desc: 'Identifikasi Risiko Strategis OPD' },
                        { label: '3c', desc: 'Identifikasi Risiko Operasional OPD' },
                    ]}
                />

                <p className="text-foreground mt-3 font-medium">Hierarki pengelompokan tiap form</p>
                <div className="grid gap-3 sm:grid-cols-3">
                    <Kotak title="3a — Strategis Pemda">
                        Misi → Tujuan Strategis → Sasaran Strategis. Sumber data: <code>KRS Pemda</code> (konteks) + <code>IRS Pemda</code> (risiko).
                        Menampilkan juga baris Visi (tanpa nomor) di atas Nama Pemda.
                    </Kotak>
                    <Kotak title="3b — Strategis OPD">
                        Tujuan Strategis PD → Sasaran Strategis PD. Sumber data: <code>KRS PD</code> (konteks) + <code>IRS PD</code> (risiko), per-OPD
                        terpilih.
                    </Kotak>
                    <Kotak title="3c — Operasional OPD">
                        Sasaran Renja → Program → Kegiatan. Sumber data: <code>KRO PD</code> (konteks) + <code>IRO PD</code> (risiko), per-OPD
                        terpilih. Satu-satunya form yang punya kolom tambahan <strong>Tahapan Kegiatan</strong> (bukan Indikator Kinerja) di kolom
                        (c), karena basis risiko operasional adalah tahapan pelaksanaan Kegiatan, bukan indikator kinerja.
                    </Kotak>
                </div>

                <p className="text-foreground mt-4 font-medium">Kolom tabel (a)–(k), sesuai Lampiran 5 Perdep</p>
                <SimpleTable
                    headers={['Kolom', 'Nama', 'Isi']}
                    rows={[
                        ['(a)', 'No', 'Nomor urut baris risiko.'],
                        [
                            '(b)',
                            'Tujuan/Sasaran Strategis (3a/3b) atau Program/Kegiatan (3c)',
                            'Label konteks tempat risiko berada, dengan nomor hierarkinya (mis. "Sasaran Strategis 1.1.2 : ...").',
                        ],
                        [
                            '(c)',
                            'Indikator Kinerja (3a/3b) atau Tahapan Kegiatan (3c)',
                            'Indikator + Baseline + Target Sasaran/Kegiatan, atau tahapan tempat risiko muncul.',
                        ],
                        ['(d)', 'Uraian Risiko', 'Kondisi/kejadian yang mengancam sasaran/kegiatan tersebut.'],
                        ['(e)', 'Kode Risiko', 'Kode otomatis format PREFIX.TAHUN.JENIS.ENTITAS.URUT (lihat bagian "Bagaimana").'],
                        ['(f)', 'Pemilik Risiko', 'Jabatan/unit yang bertanggung jawab mengelola risiko.'],
                        [
                            '(g)',
                            'Uraian Sebab',
                            'Penyebab risiko, dikategorikan 7M+1E (Men/Machine/Method/Material/Money/Management/Measurement/Environment) untuk sebab Internal, atau PESTLE (Political/Economic/Social/Technological/Legal/Environmental) untuk sebab Eksternal — badge berwarna per kategori.',
                        ],
                        ['(h)', 'Sumber Sebab', 'Internal atau Eksternal — badge berwarna.'],
                        [
                            '(i)',
                            'C / UC',
                            'Controllable (kendali penuh internal) atau Uncontrollable (bergantung faktor eksternal) — badge berwarna.',
                        ],
                        ['(j)', 'Uraian Dampak', 'Akibat yang ditimbulkan jika risiko benar-benar terjadi.'],
                        ['(k)', 'Pihak yang Terkena', 'Pihak/unit yang menderita dampak jika risiko terjadi.'],
                    ]}
                />

                <p className="text-foreground mt-4 font-medium">Contoh baris tercetak (disederhanakan)</p>
                <div className="not-prose my-3 overflow-x-auto rounded-lg border">
                    <table className="w-full min-w-[720px] border-collapse text-xs">
                        <thead>
                            <tr className="bg-muted/50">
                                {['No', 'Sasaran Strategis', 'Uraian Risiko', 'Kode Risiko', 'Sebab', 'Sumber', 'C/UC'].map((h) => (
                                    <th key={h} className="text-foreground border-b px-2 py-1.5 text-left font-semibold">
                                        {h}
                                    </th>
                                ))}
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td className="text-muted-foreground border-b px-2 py-1.5 align-top">1.1.2</td>
                                <td className="text-muted-foreground border-b px-2 py-1.5 align-top">
                                    Sasaran Strategis 1.1.2 : Menurunnya Prevalensi Stunting
                                </td>
                                <td className="text-muted-foreground border-b px-2 py-1.5 align-top">
                                    Cakupan pemantauan gizi balita belum merata di seluruh desa
                                </td>
                                <td className="text-muted-foreground border-b px-2 py-1.5 align-top font-mono">RSP.25.37.30.01</td>
                                <td className="border-b px-2 py-1.5 align-top">
                                    <ColorBadge color="sky">Method</ColorBadge>
                                </td>
                                <td className="border-b px-2 py-1.5 align-top">
                                    <ColorBadge color="emerald">Internal</ColorBadge>
                                </td>
                                <td className="border-b px-2 py-1.5 align-top">
                                    <ColorBadge color="red">UC</ColorBadge>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p className="text-muted-foreground text-xs">
                    Kategori 7M+1E (Internal) dan PESTLE (Eksternal), Sumber (Internal/Eksternal), dan C/UC selalu tampil sebagai badge berwarna
                    berbeda supaya cepat dipindai secara visual — bukan sekadar teks polos. Kolom (h) Sumber Sebab dan (i) C/UC diisi{' '}
                    <strong>cukup dengan klik kategori</strong> di Form Input (tidak ada kotak uraian tambahan untuk keduanya) — beda dari kolom (g)
                    Uraian Sebab yang tetap punya kotak uraian bebas per kategori 7M+1E/PESTLE.
                </p>

                <Kotak title="Sumber Data" tone="accent">
                    Baris &quot;Sumber Data&quot; di header tiap form (RPJMD untuk 3a, Renstra untuk 3b, Renja/RKA/DPA untuk 3c) mengikuti label yang
                    dikonfigurasi di <code>Form Input → Data Umum</code> — bisa disesuaikan per-PIC, dengan nilai baku Pemda-wide sebagai cadangan
                    kalau PIC belum mengisinya sendiri.
                </Kotak>

                <Kotak title="Kapan sebuah baris muncul di Form 3a/3b/3c?">
                    Hanya Sasaran/Kegiatan yang <strong>sudah punya risiko teridentifikasi</strong> (baris di IRS/IRO dengan Uraian Risiko terisi)
                    yang ditampilkan — berbeda dari Form 2a/2b/2c yang menampilkan seluruh konteks meski belum ada risikonya. Kalau sebuah Sasaran
                    belum diisi risikonya sama sekali di IRS/IRO, baris itu tidak akan muncul di Form 3a/3b/3c sampai ada minimal satu risiko
                    tercatat.
                </Kotak>
                <Screenshot
                    src="/images/panduan/identifikasi-risiko-3a.png"
                    alt="Tampilan Form Cetak 3a Identifikasi Risiko Strategis Pemda, kolom a-k lengkap"
                    caption="Form Cetak 3a — Identifikasi Risiko Strategis Pemda, dikelompokkan per Misi/Tujuan Strategis dengan kolom a-k lengkap"
                />
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'analisis-prioritas',
        title: 'Form Cetak: Hasil Analisis & Daftar Prioritas (4/5)',
        navLabel: '11. Analisis & Prioritas (4/5)',
        content: (
            <>
                <p>
                    Setelah risiko teridentifikasi (Form 3a/3b/3c), tahap berikutnya adalah <strong>menganalisis</strong> seberapa besar Dampak &amp;
                    Kemungkinan tiap risiko, lalu menyaringnya jadi daftar prioritas. Form 4 &amp; 5 menampilkan hasil tahap ini, digabung lintas 3
                    tingkat (Pemda/OPD/Kegiatan) dalam satu tabel — beda dari 3a/3b/3c yang terpisah per level.
                </p>

                <FlowHorizontal
                    items={[
                        { label: '3a/3b/3c', desc: 'Risiko teridentifikasi' },
                        { label: '4', desc: 'Dianalisis (Dampak × Kemungkinan)', tone: 'accent' },
                        { label: '5', desc: 'Disaring: Prioritas saja (Tinggi/Sangat Tinggi)', tone: 'accent' },
                    ]}
                />

                <p className="text-foreground mt-3 font-medium">Form 4 — Hasil Analisis Risiko</p>
                <p>
                    Menampilkan <strong>seluruh</strong> risiko teridentifikasi (Section I/II/III, sama seperti Form 3a/3b/3c digabung jadi satu
                    tabel), lengkap dengan Skala Dampak, Skala Kemungkinan, dan Skala Risiko yang dibaca dari Matriks 5×5 di bawah —{' '}
                    <strong>bukan hasil perkalian</strong> kedua angka, melainkan tabel peringkat 1–25 yang sengaja membobot dampak lebih besar
                    (Dampak 5 × Kemungkinan 1 = 20, sedangkan Dampak 1 × Kemungkinan 5 = 9). Badge warna Skala Risiko mengikuti level yang sama.
                </p>
                <RiskMatrix5x5 />
                <Kotak title="Level Skala Risiko (dapat disesuaikan Admin)">
                    <TabelLevelRisiko />
                    <p className="mt-1 text-xs">
                        Nama, rentang, dan warna level di atas, juga angka dan warna tiap sel matriks, diatur Admin/Super Admin lewat{' '}
                        <code>Settings → Keterangan Pendukung</code>; tabel di halaman ini selalu menampilkan isian yang sedang berlaku. Level yang
                        diubah langsung dipakai di seluruh layar dan Form Cetak. Angka sel matriks yang diubah membuat Skala Risiko yang sudah
                        tersimpan di setiap risiko (residual, inheren, target, dan aktual) ikut dihitung ulang saat itu juga.
                    </p>
                </Kotak>

                <p className="text-foreground mt-3 font-medium">Form 5 — Daftar Risiko Prioritas</p>
                <p>
                    Sama persis dengan Form 4, tapi{' '}
                    <strong>
                        hanya menampilkan risiko dengan Skala Risiko ≥ <AmbangPrioritas />
                    </strong>{' '}
                    (kategori <LevelPrioritas pemisah=" &amp; " />) — inilah daftar risiko yang wajib disusun Rencana Tindak Pengendaliannya lebih
                    dulu (lanjut ke Form 7). Kolom Uraian Sebab tetap ditampilkan dengan badge kategori 7M+1E/PESTLE seperti Form 3a/3b/3c.
                </p>

                <Kotak title='Kolom "OPD" menambah huruf, beda dari Perdep asli'>
                    Kolom baku Perdep Lampiran 5 Form 4 sebenarnya (a)–(f) dan Form 5 (a)–(g) — TANPA kolom OPD, karena contoh Perdep hanya mencakup 1
                    OPD sekaligus. MR Kabar menggabungkan seluruh OPD dalam satu tabel (supaya Admin bisa melihat rekap lintas-Pemda), sehingga
                    menambahkan kolom &quot;OPD&quot; sebagai kolom (b) — akibatnya seluruh huruf kolom sesudahnya bergeser satu: Form 4 jadi (a)–(g),
                    Form 5 jadi (a)–(h). Kalau Anda membandingkan dengan lampiran PDF Perdep asli, isi kolomnya tetap sama persis, hanya penomoran
                    hurufnya bergeser karena tambahan kolom ini.
                </Kotak>

                <Kotak title="PIC pengisi ditampilkan di bawah tabel" tone="accent">
                    PIC biasa (1 OPD) melihat namanya sendiri di bawah Matriks Analisis Risiko. Admin/Super Admin (lintas-OPD) melihat daftar SELURUH
                    PIC yang mengisi IRS/IRO, dikelompokkan per OPD — memudahkan menelusuri siapa bertanggung jawab atas baris risiko tertentu tanpa
                    harus membuka Data Umum satu-satu.
                </Kotak>
                <Screenshot
                    src="/images/panduan/analisis-prioritas-4.png"
                    alt="Tampilan Form Cetak 4 Hasil Analisis Risiko dengan badge Skala Risiko berwarna"
                    caption="Form Cetak 4 — Hasil Analisis Risiko, Skala Risiko dibaca dari tabel Matriks 5×5 sesuai kombinasi Dampak &amp; Kemungkinan (badge kuning/oranye/merah)"
                />
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'rtp',
        title: 'Form Cetak: RTP atas CEE & Hasil Identifikasi Risiko (6/7)',
        navLabel: '12. RTP (6/7)',
        content: (
            <>
                <p>
                    Tahap terakhir alur Perdep Lampiran 5 — menyusun &amp; mencetak <strong>Rencana Tindak Pengendalian (RTP)</strong>. Ada dua RTP
                    dengan sumber data &amp; cakupan yang berbeda, jangan tertukar:
                </p>

                <SimpleTable
                    headers={['', 'Form 6 — RTP atas CEE', 'Form 7 — RTP atas Hasil Identifikasi Risiko']}
                    rows={[
                        ['Mengatasi', 'Kelemahan lingkungan pengendalian (unsur CEE)', 'Risiko yang teridentifikasi (individual)'],
                        ['Sumber data', <code>1d_RTP CEE</code>, 'Field RTP di IRS Pemda/IRS PD/IRO PD langsung'],
                        ['Cakupan', '1 OPD per halaman (wajib pilih OPD)', 'Lintas-OPD (Admin) atau 1 OPD (PIC/Admin yang sudah pilih OPD)'],
                        [
                            'Filter',
                            'Hanya unsur bersimpulan &quot;Kurang Memadai&quot; di 1c',
                            <>
                                Hanya risiko Skala Risiko ≥ <AmbangPrioritas /> (<LevelPrioritas />
                                ), sama seperti Form 5
                            </>,
                        ],
                        ['Dikelompokkan per', '8 unsur lingkungan pengendalian (A–H)', '3 tingkat risiko (Strategis Pemda/OPD, Operasional OPD)'],
                    ]}
                />

                <p className="text-foreground mt-3 font-medium">Form 7 — badge warna kategori pengendalian (4 tingkat)</p>
                <p>
                    Kolom &quot;Uraian Pengendalian yang Sudah Ada&quot; menampilkan badge warna sesuai <code>KATEGORI EXISTING CONTROL</code> yang
                    diisi di IRS/IRO — sekarang <strong>4 tingkat</strong> (sebelumnya 3: E/KE/TE), ada tambahan <strong>Cukup Efektif (CE)</strong>{' '}
                    di antara Kurang Efektif dan Efektif:
                </p>
                <SimpleTable
                    headers={['Kode', 'Arti', 'Warna', 'Faktor reduksi']}
                    rows={[
                        [<ColorBadge color="red">TE</ColorBadge>, 'Tidak Efektif', 'Merah', '1.0 (K/D tidak turun sama sekali)'],
                        [<ColorBadge color="amber">KE</ColorBadge>, 'Kurang Efektif', 'Kuning', '0.8 (turun sedikit)'],
                        [<ColorBadge color="sky">CE</ColorBadge>, 'Cukup Efektif', 'Biru', '0.6 (turun sedang)'],
                        [<ColorBadge color="emerald">E</ColorBadge>, 'Efektif', 'Hijau', '0.4 (turun banyak)'],
                    ]}
                />
                <p className="text-muted-foreground text-xs">
                    Faktor reduksi ini dikalikan ke Skala Kemungkinan dan/atau Skala Dampak Inheren, tergantung jenis Rencana Tindak Pengendalian-nya
                    — <strong>Avoid</strong> menekan KEDUA sumbu (kegiatan sumber risiko dihentikan),
                    <strong> Abate</strong> hanya Kemungkinan, <strong>Mitigate/Share-Transfer</strong> hanya Dampak — lihat penjelasan lengkap Skor
                    Risiko 4-Tahap di bagian{' '}
                    <a href="#tata-cara" className="text-sky-500 underline underline-offset-2">
                        Tata Cara Pengisian
                    </a>
                    .
                </p>
                <p>
                    Kolom &quot;Rencana Tindak Pengendalian&quot; menampilkan badge warna sesuai jenis respon risiko (lihat 5 respon risiko di bagian
                    &quot;Bagaimana&quot;) — Abate biru, Mitigate kuning, dst — supaya jenis tindakan yang direncanakan langsung terbaca tanpa harus
                    membaca teks lengkapnya.
                </p>

                <p className="text-foreground mt-3 font-medium">Penandatangan majemuk (Form 6 &amp; 7)</p>
                <p>
                    Berbeda dari Form 1–5 yang hanya punya satu blok tanda tangan (Kepala Daerah/Kepala OPD), Form 6 &amp; 7 mendukung{' '}
                    <strong>beberapa penandatangan sekaligus</strong> berjajar — kolom paling kiri diisi dari daftar Penanda Tangan di Data Umum (mis.
                    Sekretaris, beberapa Kepala Bidang), kolom paling kanan <strong>selalu</strong> Kepala OPD (atau Kepala Daerah untuk Form 7
                    lintas-OPD), lengkap dengan tempat &amp; tanggal pembuatan kertas kerja di atasnya:
                </p>
                <SignatureBlockPreview
                    items={[
                        { jabatan: 'Sekretaris Dinas Sosial', nama: 'Rahmawati, S.Sos.', nip: '19780412 200604 2 001' },
                        { jabatan: 'Kepala Bidang Rehabilitasi Sosial', nama: 'Yusniar, S.ST.', nip: '19850220 201001 2 001' },
                        { jabatan: 'Kepala Dinas Sosial', nama: 'Drs. Adami, M.M.', nip: '19680312 199403 1 004' },
                    ]}
                />
                <Kotak title="Kepala Daerah tidak punya NIP">
                    Kalau kolom kanan diisi Kepala Daerah (Bupati/Wali Kota/Gubernur) — terjadi di Form 7 saat Admin belum memilih 1 OPD tertentu —
                    baris NIP tidak ditampilkan sama sekali, karena Kepala Daerah adalah pejabat politik terpilih, bukan ASN yang punya NIP.
                </Kotak>
                <Kotak title="Edit langsung dari halaman cetak, dua arah dengan Data Umum" tone="accent">
                    Tombol <strong>&quot;Edit Penanda Tangan&quot;</strong> di bawah blok tanda tangan Form 6/7 membuka form singkat untuk mengubah
                    kolom Kepala (tempat, tanggal, jabatan, nama, NIP) maupun kolom tengah (tambah/ubah/hapus baris Sekretaris/Kepala Bidang) —
                    perubahan tersimpan permanen ke <code>Data Umum</code> OPD tersebut, sehingga menu Data Umum, Form 1c, dan Form 6/7 selalu
                    menampilkan data penandatangan yang sama persis.
                </Kotak>

                <p className="text-foreground mt-3 font-medium">Form 7 — kapan Admin melihat penandatangan, kapan tidak</p>
                <FlowVertical
                    items={[
                        {
                            title: 'Admin belum memilih OPD',
                            desc: 'Form 7 menampilkan risiko prioritas LINTAS seluruh Pemda — tidak ada satu Kepala OPD yang representatif, sehingga blok penandatangan disembunyikan total.',
                        },
                        {
                            title: 'Admin memilih 1 OPD (lewat selector OPD/Tahun)',
                            desc: 'Data otomatis terfilter ke OPD tersebut saja, dan blok penandatangan Kepala OPD + Penanda Tangan OPD itu muncul, sama seperti tampilan PIC biasa.',
                        },
                        {
                            title: 'PIC biasa (bukan Admin)',
                            desc: 'Selalu ter-scope ke OPD-nya sendiri secara otomatis — tidak ada pilihan OPD, dan blok penandatangan selalu muncul.',
                        },
                    ]}
                />

                <Kotak title='Kolom "OPD" menambah huruf, beda dari Perdep asli'>
                    Sama seperti Form 5, kolom baku Perdep Lampiran 5 Form 6 sebenarnya (a)–(f) dan Form 7 (a)–(h) — MR Kabar menambahkan kolom
                    &quot;OPD&quot; (Form 7 saja, karena Form 6 memang per-OPD) sebagai kolom (b), sehingga Form 7 jadi (a)–(i).
                </Kotak>
                <Screenshot
                    src="/images/panduan/rtp-7.png"
                    alt="Tampilan Form Cetak 7 RTP atas Hasil Identifikasi Risiko, badge kategori kontrol berwarna"
                    caption="Form Cetak 7 — RTP atas Hasil Identifikasi Risiko, badge kategori kontrol (Abate/Mitigate/dst) berwarna per efektivitas"
                />
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'monitoring-evaluasi',
        title: 'Form Monitoring dan Evaluasi: Form 8, 9 & 10',
        navLabel: '13. Monitoring & Evaluasi (8/9/10)',
        content: (
            <>
                <p>
                    Menu <strong>baru</strong> di antara Form Input dan Form Cetak — melengkapi Tahap 4 (Informasi &amp; Komunikasi) dan Tahap 5
                    (Pemantauan) Perdep Bab III, sesuai Lampiran 5 Form 8, 9, dan 10. Berbeda dari Form 1-7 yang berbasis{' '}
                    <em>risiko/RTP itu sendiri</em>, ketiga form ini berbasis <strong>tindak lanjut</strong> atas RTP yang sudah disusun sebelumnya —
                    Form 8/9 melengkapi RTP dengan info komunikasi &amp; pemantauannya, Form 10 mencatat kejadian nyata di lapangan.
                </p>

                <FlowHorizontal
                    items={[
                        { label: '1-7', desc: 'Risiko & RTP disusun' },
                        { label: '8', desc: 'RTP dikomunikasikan', tone: 'accent' },
                        { label: '9', desc: 'RTP dipantau', tone: 'accent' },
                        { label: '10', desc: 'Kejadian nyata dicatat', tone: 'accent' },
                    ]}
                />

                <p className="text-foreground mt-3 font-medium">Form 8 &amp; 9 — satu tempat, dua form sekaligus</p>
                <p>
                    Buka <code>Form Monitoring dan Evaluasi → 8-9_Monitoring RTP</code>, pilih OPD &amp; Tahun. Halaman ini otomatis menampilkan{' '}
                    <strong>seluruh RTP</strong> yang sudah Anda isi sebelumnya — baik RTP atas risiko (field <code>RENCANA TINDAK PENGENDALIAN</code>{' '}
                    di IRS Pemda/IRS PD/IRO PD) maupun RTP atas CEE (Form Input 1d) — tidak perlu menulis ulang uraian RTP-nya. Klik{' '}
                    <strong>&quot;Isi&quot;</strong> pada baris RTP yang ingin dilengkapi, lalu isi kolom Form 8 (kiri) dan Form 9 (kanan) dalam satu
                    form yang sama.
                </p>

                <Kotak title="Kenapa Form 8 & 9 digabung satu form input?" tone="accent">
                    Kedua form sama-sama berbasis &quot;Kegiatan Pengendalian yang Dibutuhkan&quot; (RTP) yang SAMA persis — hanya beda kolom tambahan
                    (Form 8: media/penyedia/penerima informasi; Form 9: metode/penanggung jawab pemantauan). Menggabungkannya dalam satu form input
                    mencegah Anda menulis ulang uraian RTP dua kali dan memastikan kedua form selalu merujuk RTP yang identik.
                </Kotak>

                <p className="text-foreground mt-3 font-medium">Badge warna respon risiko di kolom RTP</p>
                <p>
                    Kolom &quot;Kegiatan Pengendalian yang Dibutuhkan&quot; di Form Cetak 8 &amp; 9 menampilkan badge warna yang SAMA dengan Form
                    Cetak 7 (lihat 5 respon risiko di bagian &quot;Bagaimana&quot;) — Abate biru, Mitigate kuning, dst — supaya jenis tindakan RTP
                    langsung terbaca tanpa membuka detail.
                </p>

                <p className="text-foreground mt-3 font-medium">Unggah bukti dukung (opsional)</p>
                <p>
                    Setelah mengisi &quot;Media/Bentuk Sarana Pengkomunikasian&quot; (Form 8) atau &quot;Bentuk/Metode Pemantauan&quot; (Form 9),
                    kartu unggah bukti dukung otomatis muncul di bawah masing-masing field — bisa mengunggah{' '}
                    <strong>SS/JPG/PNG/PDF (maks 10MB)</strong> sebagai lampiran pendukung (notulen rapat, screenshot konfirmasi, dsb). File Form 8
                    dan Form 9 disimpan TERPISAH meski keduanya berasal dari satu baris RTP yang sama — tidak akan tercampur. File yang diunggah
                    otomatis muncul juga di <code>Utilities → File Manager</code> milik akun Anda, dan bisa dihapus permanen kapan saja lewat tombol
                    hapus di kartu unggah.
                </p>

                <p className="text-foreground mt-3 font-medium">Skala Aktual — hasil re-assessment risiko saat pemantauan</p>
                <p>
                    Khusus RTP atas risiko (bukan CEE), di bawah kolom Form 9 ada bagian tambahan{' '}
                    <strong>&quot;Hasil Re-assessment Risiko (Skala Aktual)&quot;</strong> — pilih kategori efektivitas riil yang teramati
                    (TE/KE/CE/E), atau pakai tombol <strong>Isi Nilai Risiko Aktual</strong> untuk memilih lewat matriks 5×5 (sama komponen dengan
                    tombol &quot;Isi Nilai Risiko&quot; di Form Input Risiko — lihat bagian{' '}
                    <a href="#tata-cara" className="text-sky-500 underline underline-offset-2">
                        Tata Cara Pengisian
                    </a>
                    ). Bedanya di sini: matriks menampilkan <strong>4 titik</strong> (Inheren/Residual/Target tampil read-only sebagai konteks, HANYA
                    titik Aktual yang bisa diklik/diubah). Kategori efektivitas dikalikan ke Skala Kemungkinan DAN Dampak sekaligus (kalau RTP-nya
                    Avoid), Skala Kemungkinan saja (kalau Abate), atau Skala Dampak saja (kalau Mitigate/Share-Transfer) risiko sumber, sesuai jenis
                    respon risiko yang dipilih di Rencana Tindak Pengendalian — perlu Skala Inheren sudah diisi dulu di Form Input Risiko. Bandingkan
                    dengan Skala Target yang sudah diisi di Form Input Risiko — bila Aktual lebih tinggi dari Target, artinya RTP belum berjalan
                    seefektif rencana. Bagian ini informasi tambahan, tidak dicetak di kolom a-g resmi Form Cetak 9 (format baku Perdep) — tampil
                    sebagai tabel terpisah di bawahnya.
                </p>

                <p className="text-foreground mt-3 font-medium">Form 10 — mencatat kejadian risiko nyata</p>
                <p>
                    Buka <code>Form Monitoring dan Evaluasi → 10_Pencatatan Kejadian Risiko</code>, pilih OPD &amp; Tahun. Halaman ini menampilkan{' '}
                    <strong>seluruh risiko</strong> yang sudah teridentifikasi (dari IRS Pemda/IRS PD/IRO PD). Kalau salah satu risiko itu{' '}
                    <strong>benar-benar terjadi</strong> pada tahun berjalan, klik &quot;Catat&quot; dan isi tanggal, sebab &amp; dampak AKTUAL (bukan
                    perkiraan saat identifikasi risiko), beserta rencana &amp; realisasi pelaksanaan RTP-nya. Risiko yang belum pernah terjadi cukup
                    dibiarkan kosong — akan tercetak &quot;Tidak Terjadi&quot; di Form Cetak 10.
                </p>

                <p className="text-foreground mt-3 font-medium">Kolom Sebab dikategorikan 7M+1E/PESTLE</p>
                <p>
                    Field &quot;Sebab (saat kejadian)&quot; memakai kotak isian ganda 7M+1E (Men/Machine/Method/Material/Money/
                    Management/Measurement/Environment) untuk sebab Internal, dan PESTLE (Political/Economic/Social/
                    Technological/Legal/Environmental) untuk sebab Eksternal — sama pola dengan Uraian Sebab Risiko di IRS/IRO) — centang kategori
                    yang relevan (boleh lebih dari satu, boleh campur Internal/Eksternal) lalu isi uraiannya. Di Form Cetak 10, tiap kategori tercetak
                    sebagai badge warna berbeda:
                </p>
                <SimpleTable
                    headers={['Kategori', 'Warna', 'Contoh']}
                    rows={[
                        [<ColorBadge color="orange">Men</ColorBadge>, 'Oranye', 'Faktor sumber daya manusia/personel.'],
                        [<ColorBadge color="cyan">Machine</ColorBadge>, 'Cyan', 'Alat/sistem/mesin yang jadi penyebab.'],
                        [<ColorBadge color="indigo">Method</ColorBadge>, 'Indigo', 'Prosedur/metode kerja yang jadi penyebab.'],
                        [<ColorBadge color="lime">Material</ColorBadge>, 'Lime', 'Bahan/material/data yang jadi penyebab.'],
                        [<ColorBadge color="rose">Money</ColorBadge>, 'Rose', 'Faktor anggaran/pembiayaan.'],
                        [<ColorBadge color="teal">Management</ColorBadge>, 'Teal', 'Kelemahan tata kelola/pengawasan/koordinasi.'],
                        [<ColorBadge color="fuchsia">Measurement</ColorBadge>, 'Fuchsia', 'Kesalahan/ketiadaan indikator pengukuran.'],
                        [
                            <ColorBadge color="emerald">Environment</ColorBadge>,
                            'Emerald',
                            'Faktor lingkungan eksternal (cuaca, bencana alam, geografis) di luar kendali OPD.',
                        ],
                    ]}
                />

                <Kotak title="Form 10 &amp; Lapor Kejadian Risiko kini TERSAMBUNG" tone="accent">
                    Menu <code>Utilities → Lapor Kejadian Risiko</code> adalah kanal pelaporan awal yang terbuka untuk siapa saja (termasuk masyarakat
                    umum lewat QR code). Sebelumnya laporan itu &amp; Form 10 adalah dua tabel data yang sepenuhnya terpisah — sekarang keduanya{' '}
                    <strong>tersambung lewat tombol &quot;Catat ke Form 10&quot;</strong> di halaman Rekap Lapor Kejadian Risiko, yang membuka Form 10
                    dengan risiko, tanggal, sebab, dan dampak sudah terisi otomatis dari laporan warga (petugas tetap meninjau &amp; melengkapi
                    sebelum menyimpan). Lihat detail lengkap alurnya di bagian{' '}
                    <a href="#lapor-kejadian" className="text-sky-500 underline underline-offset-2">
                        Lapor Kejadian Risiko
                    </a>
                    .
                </Kotak>

                <p className="text-foreground mt-3 font-medium">Form Cetak 8, 9 &amp; 10</p>
                <p>
                    <code>Form Cetak → Risiko → Monitoring &amp; Evaluasi → 8/9/10</code> — sama seperti Form 6, ketiganya
                    <strong> per-OPD</strong> (wajib pilih OPD), mendukung penandatangan majemuk &amp; tombol &quot;Edit Penanda Tangan&quot; yang
                    sama dengan Form 6/7.
                </p>

                <Kotak title="Baris yang belum dilengkapi tidak ikut tercetak">
                    Form 8/9 hanya menampilkan RTP yang SUDAH dilengkapi kolom monitoringnya (minimal satu kolom terisi) — RTP yang belum disentuh
                    sama sekali di Form Input 8-9 tidak ikut muncul di Form Cetak, supaya laporan tidak dipenuhi baris kosong. Form 10 sebaliknya:
                    SELURUH risiko teridentifikasi selalu tercetak (baik yang sudah terjadi maupun belum), karena Perdep memang mensyaratkan
                    pencatatan lengkap termasuk yang &quot;Tidak Terjadi&quot;.
                </Kotak>
                <Screenshot
                    src="/images/panduan/monitoring-evaluasi-89.png"
                    alt="Tampilan Form Input 8-9 Monitoring RTP, satu baris per RTP dengan status Form 8/9"
                    caption="Form Input 8-9 — Monitoring RTP, satu baris mewakili satu RTP dengan status Rencana/Realisasi Komunikasi (Form 8) dan Pemantauan (Form 9)"
                />
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'laporan',
        title: 'Form Cetak: Laporan (11/12/13/14)',
        navLabel: '14. Laporan (11/12/13/14)',
        content: (
            <>
                <p>
                    Bab IV Pelaporan Perdep PPKD No.4/2019 memuat <strong>4 jenis laporan naratif berjenjang</strong> — berbeda dari Form 1–10 yang
                    berupa kertas kerja/tabel data, keempat form ini berupa dokumen laporan formal siap tanda tangan, dengan bagian narasi bebas
                    (Latar Belakang, Dasar Hukum, Hambatan, dst) yang
                    <strong> otomatis terisi template default</strong> saat pertama dibuka, lalu bisa diedit sesuai kondisi nyata.
                </p>
                <Screenshot
                    src="/images/panduan/laporan-11.png"
                    alt="Pratinjau cetak Form 11 Laporan Pelaksanaan Penilaian Risiko dengan bagian Pendahuluan, Latar Belakang, dan Dasar Hukum"
                    caption="Form 11 — pratinjau A4 dengan narasi bawaan yang sudah terisi (Latar Belakang, Dasar Hukum, Maksud dan Tujuan), siap disunting lewat tombol Edit Narasi"
                />

                <SimpleTable
                    headers={['', 'Form 11', 'Form 12', 'Form 13', 'Form 14']}
                    rows={[
                        [
                            'Nama',
                            'Laporan Pelaksanaan Penilaian Risiko',
                            'Laporan Berkala Pengelolaan Risiko',
                            'Laporan Pemantauan Unit Kepatuhan',
                            'Laporan Pembinaan Komite Pengelolaan Risiko',
                        ],
                        [
                            'Disusun oleh',
                            'Unit Pemilik Risiko (UPR)',
                            'Unit Pemilik Risiko (UPR)',
                            'Unit Kepatuhan Internal',
                            'Komite Pengelolaan Risiko',
                        ],
                        [
                            'Periode',
                            'Sekali per siklus penilaian (bukan per-triwulan)',
                            'Per Triwulan I/II/III/IV',
                            'Per Triwulan I/II/III/IV',
                            'Semester I, Semester II, atau Tahunan',
                        ],
                        [
                            'Cakupan',
                            'Per-OPD atau kompilasi Pemda',
                            'Per-OPD atau kompilasi Pemda',
                            'SELALU Pemda-wide (rekap seluruh OPD)',
                            'SELALU Pemda-wide',
                        ],
                        ['Siapa boleh edit', 'PIC OPD / Admin', 'PIC OPD / Admin', 'HANYA Admin/Super Admin', 'HANYA Admin/Super Admin'],
                    ]}
                />

                <Kotak title="Laporan 13 dan 14 — semua bisa lihat, hanya Admin yang bisa edit" tone="accent">
                    Laporan Pemantauan Unit Kepatuhan bersifat transparan lintas-OPD (mencerminkan tugas Unit Kepatuhan memantau SELURUH UPR) — PIC
                    OPD biasa tetap bisa membuka &amp; mengunduh PDF-nya, tapi tombol &quot;Edit Narasi&quot; hanya muncul untuk Admin/Super Admin,
                    karena secara Perdep laporan ini disusun Unit Kepatuhan (Asisten Sekda), bukan UPR per-OPD. Hal yang sama berlaku untuk Laporan
                    14, yang disusun Komite Pengelolaan Risiko untuk Kepala Daerah cq Sekretaris Daerah.
                </Kotak>

                <p className="text-foreground mt-3 font-medium">Bagian isi tiap laporan</p>
                <WidgetGrid
                    items={[
                        {
                            title: 'Form 11 — Pendahuluan s.d. Penutup',
                            desc: 'Latar Belakang, Dasar Hukum, Maksud/Tujuan, Ruang Lingkup, Kondisi Lingkungan Pengendalian, Ringkasan Hasil Identifikasi & Analisis Risiko (tabel jumlah per tingkat), Rancangan Informasi/Komunikasi & Pemantauan, Penutup.',
                        },
                        {
                            title: 'Form 12 — Rencana/Realisasi Triwulanan',
                            desc: 'Sama pola Pendahuluan, ditambah Rencana & Realisasi Kegiatan (tabel dari Form 8/9), Hambatan Pelaksanaan, Monitoring Risiko & RTP (tabel kejadian dari Form 10), Penutup.',
                        },
                        {
                            title: 'Form 13 — Rekap Kepatuhan Lintas-OPD',
                            desc: 'Sama pola Pendahuluan, ditambah tabel Rekapitulasi Status Pelaporan SELURUH OPD (Lengkap/Sebagian/Belum Lapor, sama basis data dgn widget Dashboard 6.1), Rekomendasi/Feedback bagi UPR, Penutup.',
                        },
                        {
                            title: 'Form 14 — Pembinaan Komite (Semesteran/Tahunan)',
                            desc: 'Rencana dan Realisasi Kegiatan Pembinaan, Hambatan Pelaksanaan, Hasil Pembinaan, Rekomendasi bagi UPR. Blok tanda tangan mengambil pejabat berperan Komite dari Struktur Pengelolaan Risiko tahun berjalan.',
                        },
                    ]}
                />

                <Kotak title="Data terstruktur selalu diproyeksi langsung, tidak disalin">
                    Sama prinsip dengan Form 6/7/8/9/10 — tabel-tabel di dalam laporan (ringkasan risiko, rencana/realisasi, rekap kepatuhan) SELALU
                    diambil langsung dari data IRS/IRO, Form 8/9, dan Form 10 yang terbaru saat laporan dibuka/dicetak, bukan salinan statis. Kalau
                    data sumbernya berubah, laporan ikut berubah begitu dibuka ulang.
                </Kotak>
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'tata-cara',
        title: 'Tata Cara Pengisian MR Kabar, Langkah demi Langkah',
        navLabel: '15. Tata Cara Pengisian',
        content: (
            <>
                <p>
                    Urutan pengisian di MR Kabar mengikuti hierarki data — mengisi dari atas (rencana strategis) ke bawah (risiko operasional)
                    memastikan setiap risiko selalu tertaut ke sasaran/kegiatan yang benar. Ikuti langkah berikut secara berurutan untuk pengisian
                    pertama kali:
                </p>

                <FlowVertical
                    items={[
                        {
                            title: 'Isi Data Umum terlebih dahulu',
                            desc: (
                                <>
                                    Buka <code>Form Input → Data Umum</code>. Lengkapi nama Pemda, urusan/OPD, periode &amp; tahun penilaian,
                                    identitas Kepala Daerah, Kepala OPD, dan PIC pengisi, serta blok penanda tangan. Data ini otomatis muncul di
                                    header dan blok tanda tangan seluruh Form Cetak CEE.
                                </>
                            ),
                        },
                        {
                            title: 'Susun rencana strategis di KRS (level yang sesuai)',
                            desc: (
                                <>
                                    Tingkat Pemda: <code>I_a_KRS_Pemda</code>. Tingkat OPD: <code>II_a_KRS_PD</code> (Tujuan Strategis PD → Sasaran
                                    Strategis PD → Program PD → Kegiatan PD → Subkegiatan PD). Tingkat operasional: <code>III_a_KRO_PD</code> — bisa
                                    pakai tombol <strong>Import dari KRS PD</strong> supaya struktur tidak perlu diketik ulang.
                                </>
                            ),
                        },
                        {
                            title: 'Catat risiko di IRS/IRO sesuai level yang sama',
                            desc: (
                                <>
                                    <p>
                                        Klik <strong>Tambah Data</strong> di halaman IRS Pemda / IRS PD / IRO PD sesuai level tadi. Dialog form ini{' '}
                                        <strong>tidak bisa ditutup</strong> dengan klik area luar, tombol X, atau tombol Esc — hanya lewat tombol{' '}
                                        <strong>Batal</strong> atau <strong>Simpan</strong> di bawah, supaya isian panjang tidak hilang tidak sengaja.
                                        Field-field kunci:
                                    </p>
                                    <SimpleTable
                                        headers={['Field', 'Makna']}
                                        rows={[
                                            ['Sasaran/Kegiatan', 'Pilih dari daftar KRS/KRO yang sama (jangan ketik bebas).'],
                                            ['Uraian Risiko', 'Kondisi/kejadian yang mengancam sasaran/kegiatan — bukan penyebabnya.'],
                                            ['Pemilik Risiko', 'Jabatan UPR sesuai jenjang (lihat bagian "Siapa") — bukan otomatis Kepala Daerah.'],
                                            [
                                                'Sumber Sebab Risiko',
                                                'Internal / Eksternal / Internal dan Eksternal — cukup klik badge kategori, TIDAK ADA lagi kotak uraian tambahan.',
                                            ],
                                            [
                                                'C / UC',
                                                'Controllable (kendali penuh internal) atau Uncontrollable (bergantung faktor eksternal) — cukup klik badge, tanpa uraian tambahan.',
                                            ],
                                            [
                                                'Apakah sudah ada Existing Control?',
                                                'Ya: tampil Uraian Pengendalian, Kategori Existing Control (TE/KE/CE/E), Celah Pengendalian; lalu nilai risiko Residual/Current dipilih dari tabel Kriteria Kemungkinan & Dampak, dan Inheren diisi lewat Isi Nilai Risiko. Tidak: field-field itu disembunyikan (dikosongkan otomatis) — nilai yang dipilih dari tabel kriteria sekaligus menjadi Inheren dan Residual/Current.',
                                            ],
                                            ['RTP', 'Aksi konkret menutup celah, sesuaikan 5 respon risiko (Avoid/Abate/Mitigate/Share/Accept).'],
                                            [
                                                'Penanggung Jawab Pengendalian',
                                                'Jabatan pelaksana RTP (lihat aturan proporsionalitas di bagian "Siapa").',
                                            ],
                                            [
                                                'Skala Dampak & Kemungkinan',
                                                'Tidak diketik. Dipilih dengan mengeklik satu baris tabel Kriteria Kemungkinan dan satu level tabel Kriteria Dampak (isi sama dengan Keterangan Pendukung), atau lewat Isi Nilai Risiko; Skala Risiko & Prioritas langsung keluar dari matriks 5×5.',
                                            ],
                                            [
                                                'Skala Target',
                                                'Proyeksi skala setelah RTP dijalankan (opsional, di bagian bawah form) — Kategori Proyeksi RTP dikalikan ke Kemungkinan DAN Dampak (RTP Avoid), Kemungkinan saja (RTP Abate), atau Dampak saja (RTP Mitigate/Share-Transfer), sesuai jenis respon risiko yang dipilih.',
                                            ],
                                        ]}
                                    />
                                    <p className="text-foreground mt-2 text-xs font-medium">
                                        Field apa saja yang tampil berbeda tergantung jawaban toggle:
                                    </p>
                                    <ToggleCompare
                                        columns={[
                                            {
                                                label: 'Ya',
                                                aktif: true,
                                                fields: [
                                                    'Uraian Pengendalian yang Sudah Ada',
                                                    'Kategori Existing Control (TE/KE/CE/E)',
                                                    'Celah Pengendalian',
                                                    'Nilai Residual/Current dipilih dari tabel Kriteria Kemungkinan & Dampak',
                                                    'Nilai Inheren (WAJIB) diisi lewat Isi Nilai Risiko sesudahnya',
                                                ],
                                            },
                                            {
                                                label: 'Tidak',
                                                aktif: false,
                                                fields: [
                                                    'Ketiga field pengendalian di atas disembunyikan & dikosongkan otomatis',
                                                    'Cukup pilih satu nilai dari tabel Kriteria Kemungkinan & Dampak',
                                                    'Nilai itu sekaligus menjadi Inheren dan Residual/Current',
                                                    'Lanjutkan langsung ke Rencana Tindak Pengendalian (RTP) baru',
                                                ],
                                            },
                                        ]}
                                    />
                                    <Kotak title="Dua cara mengisi nilai risiko — tabel kriteria, lalu Isi Nilai Risiko" tone="accent">
                                        <p>Skala Dampak &amp; Kemungkinan tidak lagi diketik sebagai angka. Ada dua cara mengisinya, berurutan:</p>
                                        <ol className="mt-1 list-decimal space-y-1 pl-5">
                                            <li>
                                                <strong>Pilih dari tabel kriteria</strong>, tepat sesudah isian Existing Control: klik satu baris
                                                tabel Kriteria Kemungkinan dan satu level tabel Kriteria Dampak — skala risikonya langsung tampil.
                                                Existing Control <strong>Tidak</strong>: nilai ini menjadi Inheren sekaligus Residual/Current.
                                                Existing Control <strong>Ya</strong>: nilai ini menjadi Residual/Current.
                                            </li>
                                            <li>
                                                <strong>Isi Nilai Risiko</strong> (matriks 5×5) baru terbuka sesudah langkah 1 lengkap. Di sini diisi
                                                titik lainnya — Inheren (bila Ya) dan Target — dengan memilih titik lalu mengeklik sel matriks. Titik
                                                yang dipilih dari tabel tampil terkunci.
                                            </li>
                                            <li>
                                                Tabel Kriteria Dampak dan Kriteria Kemungkinan bisa dibuka dari tombol info di judul matriks sebagai
                                                panel melayang — geser lewat judulnya, tutup dengan tombol x.
                                            </li>
                                        </ol>
                                        <RiskMatrixInteractivePreview
                                            points={[
                                                { dampak: 5, kemungkinan: 5, label: 'I', warna: 'bg-rose-600' },
                                                { dampak: 4, kemungkinan: 3, label: 'R', warna: 'bg-sky-600' },
                                                { dampak: 4, kemungkinan: 2, label: 'T', warna: 'bg-emerald-600' },
                                            ]}
                                        />
                                        <p className="text-muted-foreground text-xs">
                                            Ilustrasi: badge I = Inheren, R = Residual/Current, T = Target sudah terisi di sel masing-masing — sel
                                            lain tetap bisa diklik untuk mengisi/mengubah titik yang sedang aktif.
                                        </p>
                                    </Kotak>
                                    <Kotak title="Unggah bukti dukung untuk Existing Control (opsional)">
                                        Setelah mengisi &quot;Uraian Pengendalian yang Sudah Ada&quot;, kartu unggah bukti dukung otomatis muncul di
                                        bawahnya — bisa unggah <strong>SS/JPG/PNG/PDF (maks 10MB)</strong> sebagai lampiran pembuktian (SK, screenshot
                                        sistem, foto dokumen, dsb). File tersimpan ke akun Anda dan otomatis muncul juga di{' '}
                                        <code>Utilities → File Manager</code>, bisa dilihat/diunduh/dihapus kapan saja lewat kartu unggah maupun File
                                        Manager. Fitur ini murni lampiran pendukung (hard delete, bukan data risiko inti) — tidak masuk Data
                                        Terhapus/Trash kalau dihapus.
                                    </Kotak>
                                    <Screenshot
                                        src="/images/panduan/tata-cara-form-input.png"
                                        alt="Tampilan halaman Form Input I_b_IRS_Pemda dengan tabel risiko terisi"
                                        caption="Halaman Form Input I_b_IRS_Pemda — tombol Tambah Data, panel bantuan Alur Risiko & Penanggung Jawab, dan tabel risiko yang sudah terisi"
                                    />
                                </>
                            ),
                        },
                        {
                            title: 'Cek hasilnya di Visualisasi Hirarki',
                            desc: 'Buka menu Visualisasi di level yang sesuai untuk memastikan risiko baru tertaut ke sasaran/kegiatan yang tepat — cara cepat mendeteksi salah pilih Sasaran/Kegiatan.',
                        },
                        {
                            title: 'Isi kuesioner CEE untuk OPD Anda',
                            desc: (
                                <>
                                    Buka <code>1a_Kuesioner CEE</code>, pilih OPD &amp; tahun, isi 37 pertanyaan (8 unsur) skala 1–4. Lanjut{' '}
                                    <code>1b_CEE Berdasarkan Dokumen</code> untuk temuan LHP/reviu dokumen (opsional). Halaman &quot;Pilih OPD&quot;
                                    menampilkan status pengisian tiap OPD (Belum isi / Proses / Lengkap).
                                </>
                            ),
                        },
                        {
                            title: 'Susun simpulan akhir di 1c',
                            desc: (
                                <>
                                    Buka <code>1c_Simpulan Survei Persepsi</code>, isi penjelasan &amp; pilih keputusan akhir
                                    <strong> Memadai / Kurang Memadai</strong> tiap unsur (ringkasan 1a + 1b sudah ditampilkan sbg bahan
                                    pertimbangan). Setelah unsur A–H tersimpan, status OPD otomatis &quot;Lengkap&quot;.
                                </>
                            ),
                        },
                        {
                            title: 'Susun RTP untuk unsur Kurang Memadai',
                            desc: (
                                <>
                                    Kalau ada unsur bersimpulan &quot;Kurang Memadai&quot; di langkah sebelumnya, buka <code>1d_RTP CEE</code> untuk
                                    menyusun Rencana Tindak Pengendaliannya — dicetak lewat Form 6. Unsur bersimpulan &quot;Memadai&quot; tidak perlu
                                    RTP.
                                </>
                            ),
                        },
                        {
                            title: 'Cetak Hasil Analisis, Prioritas & RTP Risiko',
                            desc: (
                                <>
                                    Buka <code>Form Cetak → Risiko → Hasil Analisis Risiko (4/5)</code> untuk melihat Skala Risiko &amp; daftar
                                    prioritas, lalu <code>Form Cetak → Risiko → RTP (7)</code> untuk mencetak RTP atas risiko-risiko prioritas
                                    tersebut.
                                </>
                            ),
                        },
                        {
                            title: 'Cetak hasil akhir CEE',
                            desc: 'Buka Form Cetak → CEE → 1a/1b/1c untuk versi PDF siap tanda tangan. Pastikan Data Umum (langkah 1) sudah lengkap sebelum mencetak.',
                        },
                        {
                            title: 'Lengkapi Monitoring RTP, isi Skala Aktual & catat kejadian nyata',
                            desc: (
                                <>
                                    <p>
                                        Buka <code>Form Monitoring dan Evaluasi → 8-9_Monitoring RTP</code> untuk melengkapi kolom pengkomunikasian
                                        &amp; pemantauan tiap RTP yang sudah disusun. Untuk RTP atas risiko (bukan CEE), lengkapi juga bagian{' '}
                                        <strong>Hasil Re-assessment Risiko (Skala Aktual)</strong> — pilih kategori efektivitas riil yang teramati
                                        (TE/KE/CE/E), atau pakai tombol <strong>Isi Nilai Risiko Aktual</strong> untuk memilih lewat matriks 5×5 yang
                                        sama seperti di Form Input Risiko. Bedanya di sini: matriks menampilkan 4 titik (Inheren/Residual/Target
                                        tampil read-only sebagai konteks, HANYA titik Aktual yang bisa diklik/diubah).
                                    </p>
                                    <p className="mt-1">
                                        Kalau ada risiko yang benar-benar terjadi, catat lewat <code>10_Pencatatan Kejadian Risiko</code> — atau kalau
                                        kejadian itu awalnya masuk lewat &quot;Lapor Kejadian Risiko&quot;, pakai tombol &quot;Catat ke Form 10&quot;
                                        di halaman Rekap supaya datanya ter-prefill otomatis.
                                    </p>
                                </>
                            ),
                        },
                        {
                            title: 'Susun Laporan Bab IV (11/12/13)',
                            desc: (
                                <>
                                    Buka <code>Form Cetak → Risiko → Laporan</code> untuk menyusun Laporan Pelaksanaan Penilaian Risiko (11), Laporan
                                    Berkala Pengelolaan Risiko per triwulan (12), dan (khusus Admin/Super Admin) Laporan Pemantauan Unit Kepatuhan
                                    (13) — bagian narasi sudah terisi template default, tinggal disesuaikan dengan kondisi nyata lalu disimpan.
                                </>
                            ),
                        },
                        {
                            title: 'Pantau semuanya lewat Dashboard',
                            desc: 'Buka menu Dashboard kapan saja untuk melihat ringkasan lintas-fitur — Peta Risiko, Progres Tahapan, Distribusi, Risiko Prioritas, Tren, Kepatuhan Pelaporan, dan Aktivitas Terbaru — tanpa perlu membuka satu-satu menu sumbernya.',
                        },
                    ]}
                />

                <Kotak title="Kalau salah input atau perlu menghapus data">
                    Semua penghapusan bersifat <em>soft delete</em> — data tidak langsung hilang. Buka <code>Utilities → Data Terhapus</code> untuk
                    memulihkan data yang salah terhapus, baik satu baris maupun satu kelompok (satu Sasaran/Program beserta seluruh turunannya).
                </Kotak>

                <Kotak title="Menyaring data: Periode, Tahun, dan Perangkat Daerah" tone="accent">
                    <p>
                        Setiap halaman konteks dan risiko punya penyaring di bagian atas. Bahasanya sengaja dibedakan karena yang disekat memang
                        berbeda:
                    </p>
                    <ul className="mt-2 list-disc space-y-1 pl-5">
                        <li>
                            <strong>Periode Penilaian</strong> (mis. 2025-2029) untuk <code>I_a_KRS_Pemda</code> dan <code>II_a_KRS_PD</code> —
                            keduanya menurunkan RPJMD dan Renstra yang berlaku lima tahunan.
                        </li>
                        <li>
                            <strong>Tahun Penilaian</strong> (mis. 2026) untuk <code>III_a_KRO_PD</code> dan seluruh formulir Identifikasi Risiko —
                            keduanya menempel pada kegiatan yang anggarannya ditetapkan tahunan lewat Renja dan DPA.
                        </li>
                        <li>
                            <strong>Perangkat Daerah</strong>, dengan pilihan &quot;Semua OPD&quot;. Hanya tampil bagi yang berhak melihat lintas
                            perangkat daerah; PIC biasa memang sudah terkunci pada datanya sendiri.
                        </li>
                    </ul>
                    <p className="mt-2">
                        Nilainya mengikuti Data Umum masing-masing perangkat daerah — kalau PIC menuliskan periodenya 2029-2033, itulah yang dipakai;
                        aplikasi tidak memaksakan angkanya sendiri. Penyaring ini juga <strong>terpisah dari Tahun Aktif</strong>, sehingga membaca
                        tahun lalu tidak mengubah tahun berjalan bagi perangkat daerah lain.
                    </p>
                </Kotak>

                <Kotak title="Mengisi OPD Penanggung Jawab: dipilih, bukan diketik" tone="accent">
                    <p>
                        Kolom OPD Penanggung Jawab pada <code>I_a</code>, <code>II_a</code>, dan <code>III_a</code> diisi dengan{' '}
                        <strong>mencentang</strong> dari daftar resmi di <code>Settings → Keterangan Pendukung → OPD</code>, bukan diketik bebas.
                        Tersedia kotak pencarian dan tombol &quot;Pilih semua&quot;, dan satu program boleh diampu banyak perangkat daerah sekaligus.
                    </p>
                    <p className="mt-2">
                        Alasannya bukan sekadar kemudahan. Selama kolom ini diketik bebas, ejaannya berbeda-beda antar pengisi — &quot;Dinas
                        Sosial&quot; berdampingan dengan &quot;DINAS TRANSMIGRASI DAN TENAGA KERJA&quot; di kolom yang sama. Penyaring, pengelompokan,
                        dan rekap yang mencocokkan teks lalu meleset tanpa ada tanda apa pun.
                    </p>
                </Kotak>
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'navigasi',
        title: 'Navigasi & Sidebar Aplikasi',
        navLabel: 'Navigasi & Sidebar',
        content: (
            <>
                <Kotak title="Sesi berakhir otomatis 4 jam sejak Anda masuk" tone="accent">
                    Demi keamanan, sesi Anda berakhir otomatis <strong>empat jam sesudah login</strong>. Hitungannya dimulai{' '}
                    <strong>sejak Anda masuk, bukan sejak aktivitas terakhir</strong> — jadi waktunya tetap berjalan walaupun aplikasinya Anda
                    tinggalkan, jendelanya ditutup, komputernya tertidur, atau jaringannya putus.
                    <br />
                    <br />
                    <strong>Satu menit sebelum habis</strong> muncul peringatan berisi hitungan mundur dan dua pilihan: <strong>Lanjutkan</strong>{' '}
                    (memberi satu periode penuh lagi tanpa perlu mengetik sandi) atau <strong>Keluar</strong>. Kalau didiamkan sampai hitungannya
                    habis, Anda keluar sendiri.
                    <br />
                    <br />
                    Peringatan itu hanya bisa tampil kalau jendelanya sedang terbuka dan jaringannya tersambung. Kalau tidak, waktunya <em>
                        tetap
                    </em>{' '}
                    habis pada detik yang sama — batas sesi memang tidak bergantung pada ada tidaknya orang yang sedang melihat layar.
                    <br />
                    <br />
                    <strong>Yang perlu Anda lakukan:</strong> biasakan menekan Simpan begitu satu formulir selesai, jangan menumpuk pekerjaan setengah
                    jadi di layar. Dan kalau peringatan itu muncul, simpan dulu isian yang belum tersimpan sebelum memilih Lanjutkan.
                </Kotak>

                <p>
                    Menu sebelah kiri (sidebar) bisa <strong>dilebarkan (expanded)</strong> atau{' '}
                    <strong>dikecilkan jadi kolom ikon saja (collapsed)</strong> lewat tombol panah kembar (<code>«»</code>) di pojok kanan atas
                    sidebar, atau pintasan keyboard <code>Ctrl/Cmd + B</code>. Preferensi ini tersimpan otomatis — sidebar akan tetap dalam mode yang
                    sama saat Anda membuka kembali aplikasi.
                </p>

                <p className="text-foreground mt-3 font-medium">Mode Expanded (lebar penuh)</p>
                <p>
                    Menampilkan ikon + nama menu lengkap. Klik grup menu (mis. <code>Form Cetak</code>) untuk membuka/menutup submenunya secara{' '}
                    <strong>accordion</strong> — hanya satu grup per tingkatan yang boleh terbuka sekaligus, submenu yang lain otomatis tertutup. Grup
                    yang sedang berisi halaman aktif otomatis terbuka saat pertama kali membuka aplikasi.
                </p>

                <p className="text-foreground mt-3 font-medium">Mode Collapsed (kolom ikon saja)</p>
                <p>
                    Hanya menampilkan ikon menu, menghemat ruang layar untuk konten utama. Klik salah satu grup menu (mis. <code>Form Input</code>)
                    dan sebuah <strong>menu melayang (flyout)</strong> akan muncul di sebelah kanan ikon — berisi nama grup di bagian atas dan daftar
                    submenunya, persis seperti menu <em>Start</em> pada Windows versi lama (klik kategori → submenu muncul di samping → klik item
                    untuk langsung membuka halamannya). Menu flyout otomatis tertutup saat Anda memilih salah satu item, menekan tombol{' '}
                    <code>Esc</code>, atau mengklik area mana pun di luar menu tersebut.
                </p>
                <Kotak title="Warna sidebar: tingkat menu terlihat dari latarnya">
                    <p>
                        Sidebar berlatar <strong>biru tua berhuruf putih</strong>, baik di tema terang maupun gelap. Tiap tingkat menu dibedakan oleh
                        kartunya: menu utama langsung di atas biru, sub menu di kartu putih (biru pada tema gelap), sub-sub menu di kartu biru muda
                        bergaris tepi biru, dan sub-sub-sub menu di kartu krem bergaris tepi emas.
                    </p>
                    <p className="mt-2">
                        Saat kursor berada di atas sebuah menu, huruf dan ikonnya menjadi <strong>kuning</strong> dan menunya dikotakkan garis kuning.
                        Menu halaman yang sedang terbuka berlatar <strong>kuning penuh</strong>, dan grup yang memuatnya berhuruf kuning, sehingga
                        posisi Anda di aplikasi selalu terlihat.
                    </p>
                </Kotak>

                <Kotak title="Cari menu (Ctrl + K) di puncak sidebar">
                    Kotak <strong>Cari menu…</strong> ada tepat di bawah logo. Klik kotak itu atau tekan <code>Ctrl/Cmd + K</code> di halaman mana
                    pun, ketik sebagian nama menu, lalu tekan <code>Enter</code>. Di ponsel, ikon pencariannya tetap di bilah atas.
                </Kotak>

                <p className="text-foreground mt-3 font-medium">Ringkasan perbandingan dua mode</p>
                <SimpleTable
                    headers={['Aspek', 'Mode Expanded', 'Mode Collapsed']}
                    rows={[
                        ['Tampilan', 'Ikon + nama menu lengkap', 'Ikon saja'],
                        ['Buka submenu', 'Accordion (klik grup, submenu tampil di bawahnya)', 'Flyout melayang di sebelah kanan ikon'],
                        ['Ruang layar', 'Lebih lebar', 'Lebih hemat, konten utama lebih luas'],
                        [
                            'Tutup pintasan',
                            '—',
                            <>
                                Tekan <code>Esc</code> atau klik di luar area flyout
                            </>,
                        ],
                        ['Ganti mode', <code>Ctrl/Cmd + B</code>, <code>Ctrl/Cmd + B</code>],
                    ]}
                />
                <p className="text-muted-foreground text-xs">
                    Preferensi mode (expanded/collapsed) tersimpan otomatis per akun — tidak perlu diatur ulang setiap kali membuka aplikasi.
                </p>
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'before-after',
        title: 'Sebelum vs Sesudah Ada Manajemen Risiko / MR Kabar',
        navLabel: '16. Before / After',
        content: (
            <>
                <p>Ringkasan cepat perbedaan paling terasa, sebelum dibahas lebih detail per kategori di bawah:</p>
                <StatCardGrid
                    items={[
                        { label: 'Sumber data risiko', value: '1 sistem', desc: 'Sebelumnya: file Excel/Word tersebar per-OPD', tone: 'accent' },
                        { label: 'Perhitungan Skala Risiko', value: 'Otomatis', desc: 'Sebelumnya: dihitung manual per baris' },
                        { label: 'Jejak audit perubahan', value: 'Tercatat', desc: 'Sebelumnya: tidak ada jejak sama sekali' },
                        { label: 'Data terhapus', value: 'Bisa dipulihkan', desc: 'Sebelumnya: hilang permanen', tone: 'accent' },
                    ]}
                />
                <div className="grid gap-3 sm:grid-cols-2">
                    <Kotak title="Sebelum ada Manajemen Risiko terstruktur">
                        <ul className="list-disc space-y-1 pl-5">
                            <li>Penilaian risiko sebatas himbauan, tanpa pedoman teknis baku.</li>
                            <li>Fokus hanya di level operasional, risiko strategis Pemda/OPD jarang dinilai formal.</li>
                            <li>Tiap OPD menilai risiko sendiri-sendiri, tidak ada koordinasi/agregasi lintas-OPD.</li>
                            <li>RTP disusun tapi tidak ada mekanisme tindak lanjut/pemantauan yang jelas.</li>
                            <li>Tidak jelas siapa Pemilik Risiko dan siapa Penanggung Jawab Pengendaliannya.</li>
                            <li>Pejabat strategis (Kepala Daerah/Kepala OPD) tidak dilibatkan dalam penilaian risiko.</li>
                        </ul>
                    </Kotak>
                    <Kotak title="Sesudah ada Manajemen Risiko (Perdep PPKD No.4/2019)" tone="accent">
                        <ul className="list-disc space-y-1 pl-5">
                            <li>Ada pedoman teknis baku: 5 tahap proses, struktur kode risiko, Form 1–10 standar.</li>
                            <li>Tiga tingkatan risiko dinilai berjenjang dan saling terhubung (Pemda → OPD → Kegiatan).</li>
                            <li>Ada Struktur Pengelolaan Risiko formal: UPR berjenjang, Koordinator Penyelenggaraan, Unit Kepatuhan.</li>
                            <li>RTP wajib disertai Penanggung Jawab Pengendalian yang jelas dan dipantau berjenjang.</li>
                            <li>Kepala Daerah dan Kepala OPD terlibat langsung sesuai porsi kewenangannya masing-masing.</li>
                            <li>Ada pelaporan berkala wajib (pelaksanaan, pengelolaan, pemantauan) sampai ke Inspektorat.</li>
                        </ul>
                    </Kotak>
                    <Kotak title="Sebelum ada MR Kabar (proses manual)">
                        <ul className="list-disc space-y-1 pl-5">
                            <li>Data risiko tersebar di file Excel/Word terpisah per OPD, rawan hilang/tidak sinkron.</li>
                            <li>Tidak ada validasi otomatis — Sasaran/Kegiatan bisa diketik beda-beda antar dokumen.</li>
                            <li>Menyusun hierarki Visi→Misi→...→Risiko dilakukan manual, mudah salah tautan.</li>
                            <li>Menghitung Skala Risiko &amp; Prioritas dari matriks 5×5 dilakukan manual per baris.</li>
                            <li>Tidak ada jejak siapa mengubah/menghapus data, dan kapan.</li>
                            <li>Menyusun laporan/visualisasi hierarki dikerjakan manual dari nol tiap kali dibutuhkan.</li>
                            <li>Data terhapus (sengaja/tidak sengaja) hilang permanen tanpa cara memulihkan.</li>
                        </ul>
                    </Kotak>
                    <Kotak title="Sesudah ada MR Kabar (aplikasi terpusat)" tone="accent">
                        <ul className="list-disc space-y-1 pl-5">
                            <li>Data terpusat dalam satu basis data, terstruktur sesuai Perdep, bisa direkap lintas-OPD kapan saja.</li>
                            <li>Sasaran/Kegiatan dipilih dari daftar baku (combobox), bukan diketik bebas — keterkaitan selalu valid.</li>
                            <li>Hierarki Visi→Misi→...→Risiko terjaga otomatis dan bisa dilihat langsung lewat Visualisasi Hirarki.</li>
                            <li>Skala Risiko &amp; Prioritas dihitung otomatis dari matriks 5×5 begitu Dampak &amp; Kemungkinan diisi.</li>
                            <li>Setiap perubahan tercatat (siapa mengisi apa, kapan) — mendukung transparansi dan audit trail.</li>
                            <li>Laporan CEE bisa langsung dicetak/diunduh PDF, identitas &amp; tanda tangan terisi otomatis dari Data Umum.</li>
                            <li>Penghapusan bersifat soft delete — data yang salah terhapus selalu bisa dipulihkan lewat menu Data Terhapus.</li>
                        </ul>
                    </Kotak>
                </div>
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'faq',
        title: 'Pertanyaan yang Sering Muncul',
        navLabel: '17. FAQ',
        content: (
            <>
                <p className="text-foreground text-xs font-medium">Ringkasan cepat — istilah/form yang paling sering tertukar</p>
                <SimpleTable
                    headers={['Sering tertukar dengan', 'Beda utamanya']}
                    rows={[
                        ['Pemilik Risiko vs Penanggung Jawab Pengendalian', 'UPR berjenjang vs jabatan spesifik pelaksana 1 RTP'],
                        ['Form 2a/2b/2c vs 3a/3b/3c', 'Seluruh konteks (walau blm ada risiko) vs hanya yg sudah ada risiko'],
                        ['Form 4/5 vs Form 6/7', 'Analisis Dampak×Kemungkinan vs Rencana Tindak Pengendalian (RTP)'],
                        ['Form 1-10 vs Form 11/12/13', 'Kertas kerja/tabel data vs laporan naratif berjenjang'],
                        ['Dashboard vs Form Cetak', 'Ringkasan real-time terfilter vs dokumen 1 tahun siap cetak'],
                    ]}
                />
                <p className="text-foreground mt-2 text-xs font-medium">Detail lengkap per pertanyaan</p>
                <Kotak title="Apa bedanya Pemilik Risiko dengan Penanggung Jawab Pengendalian?">
                    Pemilik Risiko (UPR) adalah unit/jabatan yang bertanggung jawab mengelola risiko itu secara keseluruhan sesuai jenjang
                    strukturnya. Penanggung Jawab Pengendalian adalah jabatan spesifik yang melaksanakan SATU RTP tertentu — bisa jadi jabatan/OPD
                    yang berbeda dari Pemilik Risiko, tergantung siapa yang punya kewenangan teknis untuk RTP itu.
                </Kotak>
                <Kotak title="Kenapa saya tidak bisa mengedit/menghapus data yang saya isi lewat akun CEE_Survey?">
                    Akun CEE_Survey dipakai bergantian oleh banyak orang lintas-OPD, sehingga sengaja dibatasi hanya bisa MENAMBAH data baru — tidak
                    boleh mengubah/menghapus data yang sudah tersimpan, supaya satu orang tidak bisa menimpa data milik OPD lain. Kalau perlu koreksi,
                    hubungi PIC OPD terkait atau Admin/Super Admin.
                </Kotak>
                <Kotak title="Kenapa saya cuma bisa melihat data OPD saya sendiri?">
                    Ini sesuai desain kepemilikan data per-OPD — mencegah OPD lain melihat/mengubah risiko OPD Anda. Hanya Admin/Super Admin yang bisa
                    melihat data lintas-OPD.
                </Kotak>
                <Kotak title="Data yang saya hapus hilang permanen?">
                    Tidak — semua penghapusan data risiko bersifat soft delete. Buka <code>Utilities → Data Terhapus</code> untuk memulihkannya.
                </Kotak>
                <Kotak title="Apa bedanya Form Cetak 2a/2b/2c dengan 3a/3b/3c?">
                    2a/2b/2c mencetak <strong>Penetapan Konteks Risiko</strong> — seluruh hierarki rencana strategis
                    (Visi/Misi/Tujuan/Sasaran/Program/Kegiatan) apa adanya, termasuk yang belum punya risiko sama sekali (baris yang sudah punya
                    risiko dicetak tebal). 3a/3b/3c mencetak <strong>Identifikasi Risiko</strong> — hanya menampilkan Sasaran/Kegiatan yang sudah
                    punya minimal satu risiko tercatat, lengkap dengan detail kolom a–k (Uraian Risiko, Kode Risiko, Sebab, Sumber, C/UC, Dampak,
                    dst).
                </Kotak>
                <Kotak title="Apa bedanya Form 4/5 dengan Form 6/7?">
                    Form 4/5 adalah <strong>Hasil Analisis Risiko</strong> — menilai seberapa besar Dampak &amp; Kemungkinan tiap risiko (Form 4 =
                    semua risiko, Form 5 = disaring jadi Tinggi/Sangat Tinggi saja). Form 6/7 adalah{' '}
                    <strong>RTP (Rencana Tindak Pengendalian)</strong> — langkah nyata mengatasi kelemahan yang ditemukan (Form 6 = kelemahan
                    lingkungan pengendalian/CEE, Form 7 = risiko-risiko yang sudah dianalisis di Form 4/5). Urutan alurnya: 3 (identifikasi) → 4/5
                    (analisis &amp; prioritas) → 6/7 (RTP).
                </Kotak>
                <Kotak title="Kenapa Form 6 wajib pilih 1 OPD, tapi Form 7 kadang bisa lintas-OPD?">
                    Form 6 (RTP atas CEE) selalu per-OPD karena datanya (1d_RTP CEE) memang diisi per-OPD, sama seperti seluruh Form CEE lainnya. Form
                    7 (RTP atas risiko) mengikuti pola Form 4/5 yang sejak awal dirancang lintas-OPD (menggabungkan Risiko Strategis Pemda, Strategis
                    OPD, dan Operasional OPD sekaligus) — hanya Admin/Super Admin yang bisa melihat versi lintas-OPD ini; PIC biasa selalu otomatis
                    ter-scope ke OPD-nya sendiri.
                </Kotak>
                <Kotak title="Kenapa Form 8/9 tidak punya form input sendiri seperti Form 1d?">
                    Form 8 &amp; 9 tidak butuh Anda menulis ulang uraian RTP — kolom &quot;Kegiatan Pengendalian yang Dibutuhkan&quot; otomatis
                    diambil dari RTP yang SUDAH Anda isi di Form Input Risiko (IRS/IRO) atau RTP CEE (1d). Halaman <code>8-9_Monitoring RTP</code>{' '}
                    hanya meminta Anda melengkapi kolom tambahan (media komunikasi, penyedia/penerima info, metode &amp; penanggung jawab pemantauan)
                    di baris RTP yang sudah ada — mencegah duplikasi data antara Form 6/7 dengan Form 8/9.
                </Kotak>
                <Kotak title="Apa bedanya Dashboard dengan Form Cetak? Kenapa datanya bisa beda?">
                    Dashboard adalah ringkasan REAL-TIME (dihitung ulang setiap dibuka) dari data yang sama dengan Form Cetak — kalau ada perbedaan
                    angka, penyebabnya hampir selalu filter Tahun (atau filter OPD, khusus Admin/Super Admin) yang berbeda antara Dashboard dan Form
                    Cetak yang sedang dibuka, bukan sumber data yang berbeda. Dua pengecualian: widget &quot;Tren Level Risiko&quot; (4.2) dan
                    &quot;Tren Efektivitas Pengendalian&quot; menampilkan <strong>5 tahun terakhir sekaligus</strong>, sedangkan kebanyakan Form Cetak
                    hanya menampilkan 1 tahun terpilih.
                </Kotak>
                <Kotak title="Kenapa saya (Admin/Super Admin) tidak melihat widget Ranking Eksposur Risiko per OPD?">
                    Widget itu hanya bermakna saat membandingkan BANYAK OPD sekaligus — kalau Anda sedang memfilter Dashboard ke 1 OPD tertentu lewat
                    dropdown &quot;Semua OPD&quot; di pojok kanan atas, widget itu otomatis disembunyikan (karena ranking 1 OPD saja tidak
                    informatif). Pilih kembali &quot;Semua OPD&quot; untuk memunculkannya lagi.
                </Kotak>
                <Kotak title='Kenapa saya tidak melihat tombol "Catat ke Form 10" di sebuah laporan warga?'>
                    Tombol itu hanya muncul kalau laporan sudah tertaut ke risiko terdaftar (kolom &quot;Risiko Terdaftar&quot; terisi). Kalau laporan
                    itu belum tertaut (pelapor memilih mode &quot;Lapor Kejadian Baru&quot;), Anda perlu mendaftarkan dulu risikonya lewat tombol
                    &quot;Input ke Register Risiko&quot;, lalu menautkannya balik lewat kotak &quot;Tautkan ke Risiko Terdaftar&quot; yang muncul
                    otomatis — lihat alur lengkapnya di bagian &quot;Lapor Kejadian Risiko&quot;.
                </Kotak>
                <Kotak title="Apa bedanya Form 11/12/13 dengan Form 1-10?">
                    Form 1–10 adalah kertas kerja/tabel data teknis (identifikasi, analisis, RTP, monitoring). Form 11/12/13 adalah LAPORAN naratif
                    berjenjang sesuai Bab IV Pelaporan Perdep — dokumen siap tanda tangan berisi narasi (Latar Belakang, Hambatan, Rekomendasi, dst)
                    yang MENGUTIP data dari Form 1–10 sebagai lampiran tabelnya, bukan menyimpan data teknis baru. Isi Form 1–10 dulu, baru menyusun
                    Form 11/12/13.
                </Kotak>
            </>
        ),
    },
    // ────────────────────────────────────────────────────────────────────
    {
        id: 'lapor-kejadian',
        title: 'Lapor Kejadian Risiko',
        navLabel: '18. Lapor Kejadian Risiko',
        content: (
            <>
                <p>
                    Kejadian risiko yang sedang/telah terjadi di lapangan bisa dilaporkan kapan saja lewat Form Lapor Kejadian Risiko — kanal terbuka
                    untuk siapa saja termasuk masyarakat umum lewat QR code, tanpa perlu akun pribadi. Pelapor bisa memilih{' '}
                    <strong>risiko yang sudah terdaftar</strong> (dari data IRS/IRO yang relevan) atau <strong>melaporkan kejadian baru</strong> yang
                    belum tercatat sebelumnya.
                </p>

                <FlowHorizontal
                    items={[
                        { label: '1. Scan QR / Buka Form', desc: 'Akun bersama LAPOR', tone: 'accent' },
                        { label: '2. Pilih Mode', desc: 'Risiko terdaftar / kejadian baru' },
                        { label: '3. Isi & Kirim', desc: 'Nama, kejadian, waktu, OPD' },
                        { label: '4. Notifikasi Otomatis', desc: 'Ke PIC OPD + Admin/Super Admin' },
                        { label: '5. Tindak Lanjut', desc: 'Baru → Diverifikasi → Selesai', tone: 'accent' },
                    ]}
                />

                <Screenshot
                    src="/images/panduan/lapor-kejadian.png"
                    alt="Tampilan Form Lapor Kejadian Risiko"
                    caption="Form Lapor Kejadian Risiko — kanal terbuka publik lewat QR code, tanpa perlu akun"
                />
                <LaporQrCode />
                <Kotak title="Apa yang terjadi setelah laporan dikirim?" tone="accent">
                    Laporan langsung terlihat oleh PIC OPD yang dipilih di form (jika ada) serta Admin/Super Admin, lengkap dengan notifikasi otomatis
                    ke keduanya. PIC OPD/Admin/Super Admin dapat menindaklanjuti lewat menu <code>Utilities → Rekap Lapor Kejadian Risiko</code>,
                    mengubah status (baru → diverifikasi → ditindaklanjuti → selesai), dan menambahkan catatan tindak lanjut.
                </Kotak>

                <p className="text-foreground mt-4 font-medium">Dari laporan warga ke kertas kerja resmi — tombol &quot;Catat ke Form 10&quot;</p>
                <p>
                    Setiap laporan yang sudah tertaut ke risiko terdaftar bisa &quot;dinaikkan&quot; jadi entri resmi{' '}
                    <strong>Form 10 (Pencatatan Kejadian Risiko)</strong> — cukup buka detail laporan di halaman Rekap, lalu klik tombol{' '}
                    <strong>&quot;Catat ke Form 10&quot;</strong>. Tab baru terbuka menuju Form 10 dengan kartu risiko yang bersangkutan otomatis
                    ter-expand, dan field Tanggal Terjadi, Sebab, serta Dampak sudah terisi dari data laporan — petugas UPR tetap meninjau &amp;
                    melengkapi sebelum menyimpan (tidak ada yang tersimpan otomatis tanpa review manual).
                </p>

                <p className="text-foreground mt-3 font-medium">Dua skenario tergantung status risikonya</p>
                <FlowVertical
                    items={[
                        {
                            title: 'Skenario 1 — Risiko sudah terdaftar',
                            desc: (
                                <>
                                    Pelapor memilih risiko dari daftar IRS/IRO saat mengirim laporan (mode &quot;Cek Risiko yang Sudah Terjadi&quot;).
                                    Tombol <strong>&quot;Catat ke Form 10&quot;</strong> langsung muncul di halaman Rekap — klik sekali untuk membuka
                                    Form 10 dengan data ter-prefill.
                                </>
                            ),
                        },
                        {
                            title: 'Skenario 2 — Risiko BELUM terdaftar',
                            desc: (
                                <>
                                    Kejadian nyata, tapi risikonya belum pernah dicatat siapa pun di IRS/IRO. Form 10 SELALU butuh risiko yang sudah
                                    terdaftar (tidak bisa langsung dari laporan warga), jadi alurnya 2 langkah: (a) Admin memakai tombol{' '}
                                    <strong>&quot;Input ke Register Risiko&quot;</strong> yang sudah ada di halaman detail — membuka form IRS/IRO baru
                                    di tab lain dengan Uraian Risiko/OPD/Pemicu sudah terisi otomatis, lengkapi sisa penilaian lalu simpan; (b)
                                    kembali ke Rekap, pakai kotak pencarian <strong>&quot;Tautkan ke Risiko Terdaftar&quot;</strong> yang muncul
                                    otomatis untuk laporan yang belum tertaut — cari &amp; pilih risiko yang baru saja dibuat. Begitu tertaut, laporan
                                    otomatis masuk skenario 1, dan tombol &quot;Catat ke Form 10&quot; pun muncul.
                                </>
                            ),
                        },
                    ]}
                />

                <Kotak title="Tidak lagi dua tabel data yang terpisah">
                    Sebelumnya laporan warga dan Form 10 adalah dua tabel yang sama sekali tidak saling terkait — mengubah status laporan jadi
                    &quot;Selesai&quot; tidak berpengaruh apa pun ke Form 10, dan sebaliknya. Sekarang setiap baris Form 10 yang berasal dari laporan
                    warga menyimpan tautan baliknya, ditandai badge <strong>&quot;Dari Laporan Warga #ID&quot;</strong> di kartu Form 10 — supaya
                    petugas yang membuka Form 10 langsung (tanpa lewat tombol) tetap tahu asal-usul baris itu. Dashboard (widget 5.2 Log Kejadian
                    Risiko) juga otomatis mendeteksi tautan ini — kejadian yang sudah &quot;naik status&quot; ke Form 10 hanya ditampilkan SEKALI
                    (label &quot;Form 10 (dari Laporan Warga)&quot;), tidak dobel dengan entri Lapor Kejadian Risiko aslinya.
                </Kotak>
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'penyempurnaan-perdep',
        title: 'Penyempurnaan Mengikuti Perdep — Selera Risiko, Jadwal, Struktur, dan Laporan Komite',
        navLabel: '19. Penyempurnaan Mengikuti Perdep',
        content: (
            <>
                <p>
                    Sembilan penyempurnaan berikut ditambahkan setelah membandingkan aplikasi ini dengan Perdep PPKD Nomor 4 Tahun 2019 baris demi
                    baris. Seluruhnya berangkat dari hal yang <em>diminta Perdep</em> tetapi belum punya tempat di aplikasi — bukan dari daftar fitur
                    yang dikarang sendiri.
                </p>

                <Kotak title="Selera Risiko sekarang dapat digeser" tone="accent">
                    <p>
                        Perdep menyatakan penetapan area yang menjadi Risiko Prioritas{' '}
                        <strong>dipengaruhi selera Risiko atau preferensi manajemen pemerintah daerah</strong>. Sebelumnya aplikasi menganggap
                        batasnya selalu di antara Sedang dan Tinggi, karena ambangnya dicari dengan mencocokkan nama level.
                    </p>
                    <p className="mt-2">
                        Sekarang batas itu menjadi data: buka <strong>Settings &rarr; Keterangan Pendukung &rarr; Tabel Level Risiko</strong>, lalu
                        centang kolom <strong>Melampaui Selera</strong> pada level yang sudah di luar selera. Pada tab{' '}
                        <strong>Matriks Analisis Risiko</strong>, garis putus-putus batas selera akan bergeser sendiri mengikutinya. Garis itu
                        bertangga, bukan lurus, karena mengikuti bentuk sel yang melampaui selera.
                    </p>
                    <p className="mt-2">
                        Yang ikut berubah begitu centangnya digeser: kartu Risiko Prioritas di Dashboard, daftar Risiko Prioritas, penandaan pada
                        Program Bupati, dan seluruh Form Cetak yang menyebut Risiko Prioritas. Keempatnya kini membaca satu sumber yang sama.
                    </p>
                </Kotak>

                <Kotak title="Celah pengendalian dituntun kriteria Perdep">
                    <p>
                        Begitu <strong>KATEGORI EXISTING CONTROL</strong> dinilai <strong>TE (Tidak Efektif)</strong> atau{' '}
                        <strong>KE (Kurang Efektif)</strong>, isian <strong>CELAH PENGENDALIAN</strong> berganti menjadi lima centang kriteria baku
                        berikut kotak uraian bebas. Boleh mencentang lebih dari satu.
                    </p>
                    <p className="mt-2">
                        Butir a sampai d disalin dari daftar &quot;pengendalian dinyatakan tidak efektif antara lain jika&quot;, butir e dari contoh
                        celah pengendalian pada Perdep. Butir e — <em>pengendalian sudah berjalan namun masih lemah</em> — adalah penanda khas Kurang
                        Efektif.
                    </p>
                    <p className="mt-2">
                        Hasilnya tersimpan pada kolom yang sudah ada, sehingga Form Cetak 6 dan 7 serta ekspor Excel langsung ikut menampilkannya.
                        Uraian bebas yang sudah pernah ditulis tidak hilang — kriteria hanya ditambahkan di atasnya. Untuk CE dan E, isiannya tetap
                        teks bebas seperti biasa.
                    </p>
                </Kotak>

                <Kotak title="Simpulan CEE yang bertentangan wajib dijelaskan">
                    <p>
                        Lampiran 5 Form 1.c kolom (g) berbunyi:{' '}
                        <em>
                            jika hasil antara penilaian awal dan survei persepsi bertentangan, maka lakukan pendalaman atau lakukan professional
                            judgement untuk menyimpulkannya
                        </em>
                        .
                    </p>
                    <p className="mt-2">
                        Form 1c sekarang menandai sub unsur yang kedua sumbernya berbeda, dan mewajibkan <strong>Penjelasan</strong> diisi di sana —
                        termasuk ketika simpulannya &quot;Memadai&quot;, yang justru keadaan paling perlu dipertanggungjawabkan (reviu dokumen
                        menemukan kelemahan, tetapi tetap disimpulkan memadai). Pada Form Cetak, baris semacam itu diberi catatan kaki.
                    </p>
                </Kotak>

                <Kotak title="RTP yang mirip saling ditandai">
                    <p>
                        Perdep meminta dokumen RTP akhir diselaraskan agar tidak duplikatif: RTP perbaikan lingkungan pengendalian (dari CEE Form 1d)
                        dan RTP perbaikan kegiatan pengendalian (dari register Risiko) bisa merumuskan kebutuhan yang sama persis.
                    </p>
                    <p className="mt-2">
                        Pada <strong>Monitoring dan Evaluasi Form 8/9</strong>, RTP yang rumusannya mirip dengan RTP lain di OPD dan tahun yang sama
                        sekarang diberi peringatan, lengkap dengan RTP pembandingnya. Peringatan ini{' '}
                        <strong>tidak pernah menghalangi penyimpanan</strong> — pencocokan kalimat tidak akan selalu benar. Kalau setelah diperiksa
                        keduanya memang berbeda, tekan <strong>&quot;Sudah saya periksa, memang berbeda&quot;</strong> dan peringatannya hilang untuk
                        selamanya.
                    </p>
                </Kotak>

                <Kotak title="Uji coba penerapan pengendalian">
                    <p>
                        Perdep merinci enam langkah membangun infrastruktur pengendalian. Langkah ke-4{' '}
                        <em>melakukan uji coba penerapan pengendalian</em>, ke-5 <em>menyempurnakan rancangan berdasarkan hasil uji coba</em>, baru
                        ke-6 <em>menetapkan penerapannya</em>.
                    </p>
                    <p className="mt-2">
                        Pada Form 9 Pemantauan, di antara &quot;Rencana — Tahun&quot; dan &quot;Realisasi Waktu Pelaksanaan&quot;, sekarang ada bagian{' '}
                        <strong>Uji Coba Penerapan Pengendalian</strong>: triwulan dan tahun pelaksanaannya, uraian hasilnya, serta unggahan bukti
                        berupa dokumen atau foto. Hasilnya dibuat sebagai uraian, bukan penanda selesai, karena langkah ke-5 menyempurnakan rancangan
                        berdasarkan isinya.
                    </p>
                    <p className="mt-2">
                        Uji coba <strong>tidak</strong> menjadi syarat &quot;Form 9 terisi&quot; — ini keterangan tambahan di luar kolom a sampai g
                        baku Lampiran 5, dan memaksakannya akan mengubah angka kepatuhan seluruh OPD tanpa satu pun data berubah.
                    </p>
                </Kotak>

                <Kotak title="Arahan dan Kebijakan Penilaian Risiko, serta jadwal di Dashboard" tone="accent">
                    <p>
                        Lampiran 3 dan 4 Perdep memuat contoh <strong>Surat Edaran Kepala Daerah</strong> yang menetapkan kapan penilaian Risiko
                        dilakukan — yang 5 tahunan mengikuti periode RPJMD, yang 1 tahunan mengikuti siklus anggaran dan menyebut tanggal konkret,
                        misalnya <em>penilaian Risiko operasional dilakukan 3 sampai 14 Oktober setelah RKA disusun</em>.
                    </p>
                    <p className="mt-2">
                        Arahan ditetapkan <strong>terpisah dari Peraturan Bupati</strong>, mengikuti bentuk pada Perdep: Perbup adalah pedoman yang
                        jarang berubah, sedangkan arahan berubah tiap tahun. Kalau digabung, tiap tahun Perbup harus ikut diubah.
                    </p>
                    <p className="mt-2">
                        Rekam di <strong>Settings &rarr; Keterangan Pendukung &rarr; Arahan &amp; Jadwal Penilaian</strong>: identitas Surat Edaran,
                        dasar hukum, periode, dan daftar tahapan berisi dokumen pemicu, tanggal mulai dan selesai, pelaksana, serta keluaran. Tahapan
                        pada arahan berstatus <strong>Berlaku</strong> langsung muncul sebagai <strong>widget jadwal di Dashboard</strong>, tepat di
                        bawah judul dan di atas kartu ringkasan, lengkap dengan keadaannya: belum waktunya, sedang berjalan, atau tenggat terlampaui.
                        Selama masih <strong>Draf</strong>, arahan tidak menagih siapa pun.
                    </p>
                </Kotak>

                <Kotak title="Struktur Pengelolaan Risiko sebagai data">
                    <p>
                        Lampiran 2 Perdep memuat contoh Keputusan Kepala Daerah tentang struktur pengelolaan Risiko. Menu{' '}
                        <strong>Form Cetak &rarr; Struktur Pengelolaan Risiko</strong> merekamnya sebagai data per tahun — bukan sekadar naskah cetak
                        — sehingga aplikasi tahu siapa Unit Kepatuhan, siapa Koordinator, dan siapa anggota UPR tiap OPD.
                    </p>
                    <p className="mt-2">
                        Semua Pengguna boleh melihatnya, justru itu gunanya: supaya tahu kepada siapa melapor. Hanya Admin dan Super Admin yang boleh
                        mengubah. Karena susunan berubah mengikuti mutasi jabatan, tersedia tombol <strong>Salin dari Tahun Sebelumnya</strong> agar
                        tidak perlu mengetik ulang seluruh peran berikut tugasnya.
                    </p>
                </Kotak>

                <Kotak title="Laporan 14 — Pembinaan Komite Pengelolaan Risiko">
                    <p>
                        Perdep menyebut tugas ketiga Komite:{' '}
                        <em>
                            membuat laporan semesteran dan tahunan kegiatan pembinaan pengelolaan risiko yang disampaikan kepada Kepala Daerah cq
                            Sekretaris Daerah
                        </em>
                        . Aplikasi baru punya tiga dari empat jenis laporan pada bagian outline Perdep.
                    </p>
                    <p className="mt-2">
                        Menu <strong>Form Cetak &rarr; Laporan &rarr; 14_Laporan Pembinaan Komite Pengelolaan Risiko</strong>
                        melengkapinya. Periodenya <strong>semesteran</strong> — Semester I, Semester II, atau Tahunan — bukan triwulanan seperti
                        Laporan 12 dan 13. Empat bagiannya mengikuti outline Perdep: Rencana dan Realisasi Kegiatan, Hambatan Pelaksanaan, Hasil
                        Pembinaan, serta Rekomendasi bagi UPR. Blok tanda tangannya mengambil pejabat berperan Komite dari Struktur Pengelolaan Risiko
                        tahun berjalan.
                    </p>
                </Kotak>

                <Kotak title="Versi aplikasi berpasangan dengan salinan database">
                    <p>
                        Memundurkan kode sendirian tidak pernah aman: berkas program kembali ke versi lama, tetapi database tetap berisi skema hasil
                        pembaruan yang lebih baru. Pada halaman <strong>Settings &rarr; Backup</strong> (khusus Super Admin) sekarang ada{' '}
                        <strong>Versi Aplikasi &amp; Snapshot Database</strong>.
                    </p>
                    <p className="mt-2">
                        Menandai versi menyimpan kode <em>berikut</em> salinan database saat itu juga dalam satu tombol. Saat mengembalikan kode ke
                        versi lama, database yang sepadan dapat dipulihkan sekaligus. Salinan database{' '}
                        <strong>hanya tersimpan di komputer ini</strong> dan tidak pernah ikut terkirim ke GitHub — hasil unduhan dari GitHub selalu
                        berdatabase kosong untuk diisi sendiri.
                    </p>
                </Kotak>
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'pembaruan-november-2026',
        title: 'Pembaruan November 2026',
        navLabel: '20. Pembaruan November 2026',
        content: (
            <>
                <p>
                    Ringkasan fitur yang ditambahkan atau diubah sepanjang November 2026. Rincian tiap fitur sudah dimasukkan ke bagian panduan yang
                    bersangkutan di atas; bagian ini memudahkan pengguna lama melihat apa saja yang baru.
                </p>

                <Kotak title="Form Cetak → Semua Form" tone="accent">
                    <p>
                        Menu baru di paling atas Form Cetak. Pilih form pada dropdown untuk melihat pratinjaunya, tentukan{' '}
                        <strong>OPD/Urusan yang Dinilai</strong> dan <strong>Tahun Penilaian</strong> (ditambah triwulan untuk Laporan 12 dan 13,
                        serta semester untuk Laporan 14), lalu centang form yang diperlukan: mulai dari 1a sampai Struktur Pengelolaan Risiko. Tombol{' '}
                        <strong>Unduh PDF</strong> menghasilkan <strong>satu berkas PDF</strong> berisi seluruh form yang dicentang, berurutan.
                    </p>
                    <p className="mt-2">
                        Setiap form diambil satu per satu lalu disatukan di peramban, sehingga unduhan banyak form sekaligus tidak terputus oleh batas
                        waktu server. PIC OPD otomatis terkunci pada OPD-nya sendiri.
                    </p>
                </Kotak>

                <Kotak title="Dashboard: dua widget distribusi baru">
                    <p>
                        Seksi 3 kini berisi lima widget. <strong>Distribusi per Penyebab Risiko</strong> mengelompokkan penyebab ke 7M+1E (internal)
                        dan PESTLE (eksternal); <strong>Distribusi per Respon Risiko RTP</strong> menghitung respon AAMSA (Avoid, Abate, Mitigate,
                        Share/Transfer, Accept) pada Rencana Tindak Pengendalian. Batang keduanya dapat diklik untuk membuka daftar risiko beserta
                        uraian penyebab atau RTP-nya. Lihat{' '}
                        <a href="#dashboard" className="text-sky-500 underline underline-offset-2">
                            Dashboard MR Kabar
                        </a>
                        .
                    </p>
                </Kotak>

                <Kotak title="Program Non-Prioritas pada II_a KRS PD dan III_a KRO PD">
                    <p>
                        Program yang di I_a KRS Pemda hanya tercatat tanpa Sasaran RPJMD kini juga tampil sebagai kelompok{' '}
                        <strong>Program Non-Prioritas</strong> pada KRS PD dan KRO PD, mengikuti KRS Pemda. Sasaran yang seluruh programnya
                        non-prioritas tetap ditampilkan lengkap dengan Tujuan, Sasaran, dan indikator Renstra-nya, sehingga tabel gabungan tidak
                        kehilangan baris.
                    </p>
                </Kotak>

                <Kotak title="Video Edukasi 2: Bunyikan Lonceng — Lapor Dugaan Kecurangan (dibuat ulang)" tone="accent">
                    <p>
                        Video kedua dibuat ulang dalam animasi paper cut yang sama dengan video pertama &quot;Berlayar dengan Peta Risiko&quot;: 14
                        menit, 11 bab, bersama Ardi, Gadis, Pak Syahbandar, dan Si Tikus Bor sebagai simbol kecurangan. Isinya membedakan kecurangan
                        dari kejadian risiko, segitiga kecurangan, tujuh wajah korupsi, tanda-tandanya, cara melapor yang benar lewat kode QR,
                        perlindungan identitas pelapor, dan apa yang terjadi sesudah laporan terkirim. Video ini dapat ditonton di bagian atas halaman
                        ini dan di menu <strong>Video Edukasi</strong>.
                    </p>
                </Kotak>

                <Kotak title="Pre-Test dan Post-Test: 25 soal dan film baru">
                    <p>
                        Bank soal pre-test dan post-test kini berisi <strong>25 soal per tes</strong>, lima soal untuk setiap bagian: Mengenal Laut,
                        Awak Kapal, Lima Pelampung, Membaca Peta, dan Membunyikan Lonceng. Bagian kecurangan diperkuat sejalan dengan video kedua.
                    </p>
                    <p className="mt-2">
                        Dua film layar tayang dibuat ulang dalam animasi paper cut yang sama: <strong>Sebelum Lepas Tali</strong> untuk pre-test dan{' '}
                        <strong>Pulang Membawa Peta</strong> untuk post-test. Film berhenti sendiri pada setiap soal; kartu soal menempati dua pertiga
                        atas layar, dan pita jawaban serta pembahasan tampil di sepertiga bawah. Kunci jawaban tidak pernah ada di film maupun di
                        ponsel peserta.
                    </p>
                    <p className="mt-2">
                        Hasil pelatihan yang sudah berjalan tetap dinilai dengan soal yang ditayangkan kepadanya. Setiap sesi yang dimulai terkunci
                        pada <strong>edisi bank soal</strong> saat itu, sehingga mengganti bank soal sesudahnya tidak mengubah nilai pelatihan lama,
                        sedangkan kunci yang dikoreksi lewat halaman Kelola tetap memperbaiki nilai setiap sesi yang memakai soal itu.
                    </p>
                </Kotak>
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'pembaruan-desember-2026',
        title: 'Pembaruan Desember 2026',
        navLabel: '21. Pembaruan Desember 2026',
        content: (
            <>
                <p>
                    Ringkasan perubahan yang terasa langsung oleh pengguna sepanjang 1 sampai 12 Desember 2026. Bagian ini memudahkan pengguna lama
                    melihat apa saja yang baru.
                </p>

                <Kotak title="Tampilan sidebar baru" tone="accent">
                    <p>
                        Sidebar kini biru tua dengan kartu berbeda untuk tiap tingkat menu, sorotan kuning saat kursor di atas menu, dan latar kuning
                        pada menu halaman yang sedang dibuka. Kotak <strong>Cari menu (Ctrl + K)</strong> pindah ke puncak sidebar. Lihat{' '}
                        <a href="#navigasi" className="text-sky-500 underline underline-offset-2">
                            Navigasi &amp; Sidebar
                        </a>
                        .
                    </p>
                </Kotak>

                <Kotak title="Visualisasi Hirarki per tahun">
                    <p>
                        Saat sebuah tahun dipilih, kerangka rencana (Misi, Tujuan, Sasaran, Program, dan Kegiatan) kini <strong>tampil utuh</strong>{' '}
                        dan hanya node risiko yang disaring menurut tahun itu. Dengan begitu terlihat KRS/KRO mana yang belum terikat risiko, dan OPD
                        penanggung jawab dapat dicari lalu ditelusuri garis merahnya sampai ke Misi. Kerangka KRO mengikuti tahun Renja-nya.
                    </p>
                    <p className="mt-2">
                        Halaman diagram kini dapat digulir ke bawah: kotak diagram setinggi layar, dan hasil <strong>Cari</strong> diletakkan di
                        bagian kotak yang sedang terlihat.
                    </p>
                </Kotak>

                <Kotak title="Data Risiko (IRS dan IRO) per tahun">
                    <p>
                        Halaman gabungan Data Risiko kini punya pemilih <strong>Tahun Dinilai Risiko</strong>, dengan bawaan Tahun Aktif, sama seperti
                        halaman Form Input aslinya.
                    </p>
                </Kotak>

                <Kotak title="Data Umum: status pengisian seluruh OPD">
                    <p>
                        Admin dan Super Admin melihat panel Lengkap, Proses, dan Belum isi untuk semua OPD pada tahun terpilih. Lengkap berarti
                        sepuluh isian wajib cetak (nama SKPK, urusan, nama, jabatan, dan NIP kepala, nama, jabatan, dan NIP PIC, tempat, tanggal)
                        serta minimal satu penanda tangan sudah terisi.
                    </p>
                </Kotak>

                <Kotak title="Form Cetak: sunting langsung di pratinjau">
                    <p>
                        Sel pada Form 1b, 1c, 3a sampai 3c, dan 4 sampai 10 dapat disunting langsung di pratinjau cetak, dan tersimpan ke data
                        asalnya. Kolom hasil hitungan serta Form 2a sampai 2c tetap terkunci. Di <strong>Semua Form</strong>, semua form yang
                        dicentang tampil di pratinjau, tombol Edit Penanda Tangan ada di dalam pratinjau, dan Form 3a, 4, serta 5 mengikuti OPD
                        terpilih.
                    </p>
                </Kotak>

                <Kotak title="CEE">
                    <p>
                        Responden Form 1a boleh mengisi sebagai <strong>anonim</strong>, dan daftar responden yang sudah mengisi tertutup secara
                        bawaan (dibuka dengan tombol Tampilkan). Cetak 1a tetap A4 tegak: bila responden lebih dari 12, kolom responden dipecah per
                        blok dengan Modus dan Simpulan di blok terakhir. Penanda status OPD di Form Input CEE kini diukur dari isian form yang sedang
                        dibuka. Dashboard mendapat widget <strong>Evaluasi Lingkungan Pengendalian (CEE)</strong> yang merangkum Form 1a sampai 1d per
                        unsur.
                    </p>
                </Kotak>

                <Kotak title="Isu, Masalah &amp; Kejadian">
                    <p>
                        Panel baru di samping kotak Cari pada I_a KRS Pemda, II_a KRS PD, dan III_a KRO PD berisi isu, masalah, dan kejadian yang
                        dapat dijadikan bahan identifikasi risiko. PIC hanya melihat butir milik OPD-nya.
                    </p>
                </Kotak>

                <Kotak title="Formulir risiko lebih aman dari kehilangan isian">
                    <p>
                        Draf IRS Pemda, IRS PD, dan IRO PD tersimpan di sistem; bila penyimpanan gagal, formulir kembali dengan isian utuh. Uraian
                        Kategori Proyeksi Efektivitas RTP dibatasi 255 karakter, dan pop-up muncul saat batas itu tercapai.
                    </p>
                </Kotak>

                <Kotak title="Dashboard: Progres Tahapan dapat ditelusuri">
                    <p>
                        Setiap tahap di widget Progres Tahapan per UPR dapat diklik, termasuk yang sudah selesai: <strong>Lihat Isian</strong> untuk
                        tahap selesai dan <strong>Buka Form</strong> untuk yang belum, langsung ke tabel tempat risiko OPD itu berada.
                    </p>
                </Kotak>

                <Kotak title="Data dan akun">
                    <p>
                        I_a KRS Pemda diselaraskan dengan <strong>RPJMD versi final</strong>; KRS PD dan KRO PD mengikuti penggolongan prioritas yang
                        baru. Akun bersama CEE_Survey dan LAPOR keluar otomatis sesudah kuesioner atau laporan terkirim. Tersedia akun demo hanya-baca
                        untuk memperkenalkan aplikasi tanpa risiko mengubah data.
                    </p>
                </Kotak>

                <Kotak title="Isian menu Settings berlaku ke seluruh aplikasi" tone="accent">
                    <p>
                        Perubahan di <strong>App Settings</strong>, <strong>Keterangan Pendukung</strong>, <strong>Menu Manager</strong>, dan{' '}
                        <strong>Users</strong> kini langsung terasa di semua halaman. Mengganti nama OPD, label jenis risiko, atau nama entitas
                        penilai ikut memperbarui risiko yang sudah memakainya; mengubah kriteria, level, atau matriks risiko ikut mengubah tabel
                        kriteria di formulir, Dashboard, dan cetakan. Setiap Senin pagi aplikasi memeriksa sendiri apakah masih ada isian yang tidak
                        cocok, dan hasilnya tampil di halaman Backup.
                    </p>
                </Kotak>

                <Kotak title="Data Terhapus lebih lengkap">
                    <p>
                        Menghapus jenis risiko, entitas penilai, Program Pembangunan Bupati, arahan tahapan, akun di Users, register MR Fraud, laporan
                        kecurangan, Peta Auditan, penugasan wajib, dan baris rencana PKPT kini tidak lagi permanen: datanya masuk{' '}
                        <strong>Data Terhapus</strong> dan dapat dipulihkan. Jenis risiko dan entitas penilai yang masih dipakai risiko tidak dapat
                        dihapus. Akun yang dihapus tidak bisa masuk sampai dipulihkan.
                    </p>
                </Kotak>

                <Kotak title="Tombol info di semua isian">
                    <p>
                        Tombol bulat kecil <strong>(i)</strong> di samping judul isian kini ada juga di MR Fraud, Lapor Kecurangan, panel Isu, seluruh
                        halaman PKPT, App Settings, Keterangan Pendukung, Kelola Pre-Test dan Post-Test, penanda tangan CEE dan Data Umum, serta Form
                        8 sampai 10. Isinya definisi, cara mengisi, dan contoh.
                    </p>
                </Kotak>

                <Kotak title="Draf otomatis di formulir panjang">
                    <p>
                        Seperti IRS dan IRO, isian yang belum disimpan kini juga dijaga di KRS Pemda, KRS PD, KRO PD, Form CEE 1a sampai 1d, Form 8
                        sampai 10, Data Umum, register MR Fraud, dan Form Cetak Laporan 11 sampai 14. Bila halaman tertutup tanpa sengaja, isian
                        muncul lagi saat formulir dibuka. Akun bersama (CEE_Survey dan LAPOR) dan formulir laporan publik sengaja tidak menyimpan
                        draf, demi kerahasiaan pelapor di perangkat bersama.
                    </p>
                </Kotak>
            </>
        ),
    },

    // ────────────────────────────────────────────────────────────────────
    {
        id: 'modul-lain',
        title: 'Modul Lain: MR Fraud, PKPT, Program Bupati, Isu, Pre-Test, dan Graphify',
        navLabel: '22. Modul Lain',
        content: (
            <>
                <p>
                    Selain penilaian risiko lima tahap, aplikasi ini memuat beberapa modul pendukung. Ringkasannya di bawah; setiap isian di
                    modul-modul ini memiliki tombol info <strong>(i)</strong> yang menjelaskan cara mengisinya.
                </p>

                <Kotak title="MR Fraud (Miscellaneous → MR Fraud)" tone="accent">
                    <p>
                        Penilaian risiko kecurangan (Fraud Risk Assessment) mengikuti Perdep BPKP Bidang Investigasi No. 1/2019. Alurnya:{' '}
                        <strong>Identifikasi Risiko</strong> (kegiatan, tahapan proses, skenario, penyebab, dampak, kelompok delik),{' '}
                        <strong>Analisis Risiko</strong> (skala inheren, pengendalian yang ada, skala residual), lalu{' '}
                        <strong>Rencana Tindak Pengendalian</strong>. Hasilnya terkumpul di Register dan Peta Risiko Kecurangan, memakai matriks 5x5
                        yang sama dengan penilaian risiko biasa. <strong>Kamus Risiko Kecurangan</strong> berisi contoh skenario yang dapat dipakai
                        sebagai titik awal, dan <strong>Form Cetak FRA</strong> mencetak lampirannya.
                    </p>
                    <p className="mt-2">
                        Laporan dugaan kecurangan dari masyarakat masuk lewat formulir Lapor Kecurangan (terbuka, anonim tetapi bisa dihubungi, atau
                        anonim penuh) dan ditindaklanjuti di <strong>Rekap Lapor Kejadian Fraud</strong>. Pelapor memantau perkembangannya dengan
                        nomor tiket.
                    </p>
                </Kotak>

                <Kotak title="PKPT Berbasis Risiko (Miscellaneous → PKPT Berbasis Risiko)">
                    <p>Menyusun Program Kerja Pengawasan Tahunan Inspektorat dari hasil penilaian risiko. Urutannya mengikuti menu:</p>
                    <SimpleTable
                        headers={['Langkah', 'Isi']}
                        rows={[
                            ['Ikhtisar dan Periode', 'Tahun PKPT, tahun dasar risiko, total belanja langsung APBK, penetapan'],
                            ['1. Peta Auditan', 'Daftar area pengawasan: SKPK, pagu, Irban, terakhir diawasi'],
                            ['2. Evaluasi Register Risiko', 'Menilai andal tidaknya skor risiko OPD; skor dievaluasi ulang bila perlu'],
                            ['3. Kematangan MR dan Bobot', 'Level 1-2 = 40:60, level 3 = 70:30, level 4-5 = 90:10 (register : faktor risiko)'],
                            [
                                '4. Faktor Risiko',
                                'FR1 anggaran 25%, FR2 strategis 25%, FR3 temuan dan kecurangan 20%, FR4 isu 15%, FR5 pertimbangan lain 15%',
                            ],
                            ['5. Penugasan Wajib', 'Penugasan amanat peraturan dan area yang tidak dimuat'],
                            ['6-7. Total Nilai dan Peringkat', 'Zona merah tiap tahun, kuning 2-3 tahun, hijau 4-5 tahun sekali'],
                            ['8-9. Kebijakan dan Program Kerja', 'Usulan Jakwas dan tabel rencana penugasan (RMP, RPL, hari penugasan)'],
                        ]}
                    />
                    <p className="mt-2">Setiap langkah punya Form Cetak F1 sampai F14.</p>
                </Kotak>

                <Kotak title="Risiko 100 Program Bupati (Miscellaneous → Risiko 100 Program Bupati)">
                    <p>
                        Menautkan risiko yang sudah dinilai (IRS dan IRO) ke 100 program pembangunan Bupati, sehingga terlihat program mana yang sudah
                        dan belum dijaga risikonya. PIC mengusulkan pengaitan untuk program OPD-nya; Admin meninjau lalu menyetujui atau menolak.
                        Daftar programnya dikelola di Keterangan Pendukung.
                    </p>
                </Kotak>

                <Kotak title="Isu, Masalah &amp; Kejadian">
                    <p>
                        Panel di samping kotak Cari pada I_a, II_a, dan III_a. Isinya bahan identifikasi risiko dari RPJMD, Renstra, Renja, media, dan
                        laporan kejadian, digolongkan menjadi isu strategis, permasalahan, kejadian, dan potensi risiko. PIC melihat dan menambah
                        butir untuk OPD-nya; butir yang sudah dijadikan risiko ditandai.
                    </p>
                </Kotak>

                <Kotak title="Pre-Test dan Post-Test (Video Edukasi)">
                    <p>
                        Untuk mengukur pemahaman peserta bimbingan teknis. Panitia membuat pelatihan di halaman Kelola (nama, tanggal, tempat, token
                        pre-test dan post-test), membuka pendaftaran, lalu peserta masuk dengan token atau memindai QR. Soal ditayangkan di layar
                        bersama, kemajuan peserta terpantau langsung, dan halaman Hasil menampilkan nilai serta analisis per bagian materi.
                    </p>
                </Kotak>

                <Kotak title="Graphify (Utilities → Graphify)">
                    <p>
                        Peta pengetahuan aplikasi untuk Admin dan Super Admin: konsep, menu, tabel, dan aturan digambarkan sebagai simpul yang saling
                        terhubung, sehingga mudah ditelusuri dari mana sebuah angka berasal dan apa saja yang ikut terdampak bila sesuatu diubah. Peta
                        ini dibangun ulang otomatis setiap malam dan setiap ada pemasangan versi baru.
                    </p>
                </Kotak>
            </>
        ),
    },
];

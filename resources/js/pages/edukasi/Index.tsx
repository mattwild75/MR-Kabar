import EduVideoPlayer from '@/components/edu-video-player';
import { useNamaAplikasi } from '@/hooks/use-identitas-aplikasi';
import AppLayout from '@/layouts/app-layout';
import { useEduVideo, useVersiVideo } from '@/lib/edu-video';
import { useKecuranganVideo } from '@/lib/kecurangan-video';
import { useTutorialVideo, useVersiTutorial } from '@/lib/tutorial-video';
import { Head, Link, usePage } from '@inertiajs/react';
import { Activity, BarChart3, BookOpen, ClipboardCheck, LogIn, MonitorPlay, PlayCircle, Settings2, ShieldAlert, Wrench } from 'lucide-react';
import type { ReactNode } from 'react';

interface PanelPelatihan {
    id: number;
    nama: string;
    tanggal: string | null;
    sesi: { id: number; jenis: 'pre' | 'post'; label: string; status: 'draf' | 'lobi' | 'berjalan' | 'selesai'; jumlah_peserta: number }[];
}

const LABEL_STATUS_SESI: Record<PanelPelatihan['sesi'][number]['status'], string> = {
    draf: 'belum dibuka',
    lobi: 'pendaftaran dibuka',
    berjalan: 'berjalan',
    selesai: 'selesai',
};

/**
 * Pintu pre-test (paling atas) dan post-test (paling bawah, sesudah video
 * tutorial). Keduanya menuju halaman peserta yang sama; tokennya yang
 * menentukan sesi mana.
 */
function KartuTes({ jenis }: { jenis: 'pre' | 'post' }) {
    const pre = jenis === 'pre';

    return (
        <section className="rounded-md border border-sky-500/50 bg-gradient-to-r from-sky-500/10 to-transparent p-4 sm:p-5">
            <div className="flex flex-wrap items-center justify-between gap-3">
                <div className="flex items-start gap-3">
                    <ClipboardCheck className="mt-0.5 h-6 w-6 shrink-0 text-sky-600" aria-hidden />
                    <div>
                        <h2 className="text-lg font-semibold">{pre ? 'Pre-Test' : 'Post-Test'}</h2>
                        <p className="text-muted-foreground max-w-prose text-sm">
                            {pre
                                ? 'Untuk peserta pelatihan: kerjakan sebelum menonton video, bersama-sama dipandu di layar. Siapkan token dari pemandu.'
                                : 'Untuk peserta pelatihan: kerjakan sesudah ketiga video selesai, bersama-sama dipandu di layar. Siapkan token dari pemandu.'}
                        </p>
                    </div>
                </div>
                <a
                    href="/edukasi/tes"
                    className="inline-flex items-center gap-2 rounded-md bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700"
                >
                    Ikuti {pre ? 'pre-test' : 'post-test'}
                </a>
            </div>
        </section>
    );
}

function PanelPemandu({ pelatihan }: { pelatihan: PanelPelatihan[] }) {
    return (
        <section className="bg-card space-y-3 rounded-md border p-4">
            <div className="flex flex-wrap items-center justify-between gap-2">
                <p className="font-semibold">Panel Pemandu Pre-Test dan Post-Test</p>
                <Link href="/edukasi/kelola" className="inline-flex items-center gap-1 text-sm text-sky-600 hover:underline">
                    <Settings2 className="h-4 w-4" /> Kelola pelatihan, token, bank soal, video
                </Link>
            </div>
            {pelatihan.length === 0 ? (
                <p className="text-muted-foreground text-sm">Belum ada pelatihan. Buat dari halaman Kelola.</p>
            ) : (
                <div className="divide-y rounded-md border">
                    {pelatihan.map((p) => (
                        <div key={p.id} className="flex flex-wrap items-center gap-x-4 gap-y-2 p-3 text-sm">
                            <span className="min-w-48 flex-1 font-medium">{p.nama}</span>
                            {p.sesi.map((s) => (
                                <span key={s.id} className="flex items-center gap-2">
                                    <span className="text-muted-foreground">
                                        {s.label}: {LABEL_STATUS_SESI[s.status]} · {s.jumlah_peserta} peserta
                                    </span>
                                    <a
                                        href={`/edukasi/tayang/${s.id}`}
                                        target="_blank"
                                        rel="noopener"
                                        className="text-sky-600 hover:underline"
                                        title="Layar tayang (proyektor)"
                                    >
                                        <MonitorPlay className="h-4 w-4" />
                                    </a>
                                    <Link href={`/edukasi/pantau/${s.id}`} className="text-sky-600 hover:underline" title="Pantau langsung">
                                        <Activity className="h-4 w-4" />
                                    </Link>
                                </span>
                            ))}
                            <Link href={`/edukasi/hasil/${p.id}`} className="inline-flex items-center gap-1 text-sky-600 hover:underline">
                                <BarChart3 className="h-4 w-4" /> Hasil
                            </Link>
                        </div>
                    ))}
                </div>
            )}
        </section>
    );
}

/**
 * Halaman tonton video (/edukasi). Tautannya dibagikan ke seluruh ASN dan
 * pemangku kepentingan Pemerintah Kabupaten Aceh Barat, dan juga dibuka dari
 * menu "Video Edukasi" di sidebar.
 *
 * Bagi TAMU halaman ini berdiri sendiri: tidak memakai AppLayout (yang butuh
 * data login dan menu), tidak memuat data apa pun dari database selain kolom
 * setelan video (dikirim oleh rutenya, lihat SettingApp::KOLOM_VIDEO), dan
 * tidak memuat kuis video (penyimpanannya butuh akun). Pengguna yang sudah
 * login melihat isi yang sama di dalam AppLayout, sehingga ia tetap berada di
 * aplikasi.
 *
 * Urutannya ditetapkan pemilik aplikasi: edukasi manajemen risiko di atas,
 * edukasi dugaan kecurangan di tengah, tutorial pengisian paling bawah.
 * Tautan '/login' dan '/panduan-publik' ditulis langsung (bukan route())
 * karena tamu tidak menerima daftar rute Ziggy.
 */

// Nama aplikasi dari Settings > App Settings, jadi judul dan deskripsi untuk
// mesin pencari ikut berganti bersama namanya.
const judulHalaman = (nama: string) => `Video Edukasi ${nama}: Manajemen Risiko Pemerintah Kabupaten Aceh Barat`;
const deskripsiHalaman = (nama: string) =>
    `Tiga video untuk seluruh ASN dan pemangku kepentingan Pemerintah Kabupaten Aceh Barat: edukasi manajemen risiko, edukasi lapor dugaan kecurangan, dan tutorial pengisian aplikasi ${nama}.`;

function Bagian({ id, ikon, judul, durasi, children }: { id: string; ikon: ReactNode; judul: string; durasi?: string; children: ReactNode }) {
    return (
        <section id={id} className="bg-card scroll-mt-20 rounded-md border p-4 sm:p-5">
            <div className="mb-2 flex items-start gap-2">
                <span className="mt-0.5 shrink-0">{ikon}</span>
                <h2 className="text-lg font-semibold text-balance">
                    {judul}
                    {durasi && <span className="text-muted-foreground ml-2 text-sm font-normal tabular-nums">{durasi}</span>}
                </h2>
            </div>
            {children}
        </section>
    );
}

export default function EdukasiPublik({ panelPemandu = null }: { panelPemandu?: PanelPelatihan[] | null }) {
    const edu = useEduVideo();
    const kecurangan = useKecuranganVideo();
    const tutorial = useTutorialVideo();
    const vEdu = useVersiVideo();
    const vTutorial = useVersiTutorial();
    const sudahMasuk = Boolean((usePage().props as { auth?: { user?: unknown } }).auth?.user);
    const namaAplikasi = useNamaAplikasi();
    const JUDUL = judulHalaman(namaAplikasi);
    const DESKRIPSI = deskripsiHalaman(namaAplikasi);

    const daftar = [
        edu.enabled && { id: 'video-edukasi', label: 'Edukasi Manajemen Risiko' },
        kecurangan.enabled && { id: 'video-kecurangan', label: 'Lapor Dugaan Kecurangan' },
        tutorial.enabled && { id: 'video-tutorial', label: 'Tutorial Pengisian' },
    ].filter(Boolean) as { id: string; label: string }[];

    const kepala = (
        <Head title="Video Edukasi">
            <meta name="description" content={DESKRIPSI} />
            <meta name="robots" content="index, follow" />
            <meta property="og:type" content="website" />
            <meta property="og:title" content={JUDUL} />
            <meta property="og:description" content={DESKRIPSI} />
            <meta property="og:site_name" content={namaAplikasi} />
            <meta name="twitter:card" content="summary" />
            <meta name="twitter:title" content={JUDUL} />
            <meta name="twitter:description" content={DESKRIPSI} />
        </Head>
    );

    const isi = (
        <div className="space-y-4">
            {panelPemandu && <PanelPemandu pelatihan={panelPemandu} />}
            <KartuTes jenis="pre" />
            <div className="space-y-2">
                <h1 className="text-2xl font-semibold tracking-tight text-balance sm:text-3xl">Video Edukasi Manajemen Risiko</h1>
                <p className="text-muted-foreground max-w-prose text-sm leading-relaxed">
                    Untuk seluruh ASN dan pemangku kepentingan Pemerintah Kabupaten Aceh Barat. Tonton dari atas: apa itu manajemen risiko, bagaimana
                    melaporkan dugaan kecurangan, lalu cara mengisi aplikasi {namaAplikasi}. Subtitle dapat dinyalakan, dan judul bab dapat diklik
                    untuk melompat ke bagiannya.
                </p>
                {daftar.length > 1 && (
                    <nav className="flex flex-wrap gap-2 pt-1" aria-label="Pilih video">
                        {daftar.map((d) => (
                            <a
                                key={d.id}
                                href={`#${d.id}`}
                                className="hover:bg-muted inline-flex items-center gap-1 rounded-full border px-3 py-1 text-xs font-medium"
                            >
                                <PlayCircle className="h-3.5 w-3.5" />
                                {d.label}
                            </a>
                        ))}
                    </nav>
                )}
            </div>

            {edu.enabled && (
                <Bagian
                    id="video-edukasi"
                    ikon={<PlayCircle className="h-5 w-5 text-sky-500" />}
                    judul="1. Berlayar dengan Peta Risiko"
                    durasi={edu.bawaan ? '18 menit' : undefined}
                >
                    <p className="text-muted-foreground mb-4 text-sm">
                        {edu.bawaan
                            ? 'Animasi paper cut bersama Ardi, Gadis, dan Pak Syahbandar: apa itu risiko, siapa memegang kemudi, lima tahap pengelolaan risiko menurut Perdep PPKD BPKP No. 4/2019, menulis pernyataan risiko, penyebab 7M+1E dan PESTLE, membaca matriks 5×5 dan Selera Risiko, melapor lewat kode QR, sampai satu contoh risiko yang ditelusuri hingga muncul di Dashboard.'
                            : 'Video edukasi manajemen risiko.'}
                    </p>
                    <EduVideoPlayer
                        src={edu.src}
                        vtt={edu.vtt}
                        subtitleEnabled={edu.subtitleEnabled}
                        subtitleSize={edu.subtitleSize}
                        stems={edu.stems}
                        gains={edu.gains}
                        chapterNav={edu.bawaan}
                        showChapters={edu.bawaan}
                        downloads={
                            edu.bawaan
                                ? [
                                      {
                                          label: 'Unduh video 720p (subtitle menempel, untuk dibagikan)',
                                          href: '/video/video-edukasi-mr-kabar-720p.mp4' + vEdu,
                                      },
                                      { label: 'Unduh transkrip (.txt)', href: '/video/edu-transkrip.txt' + vEdu },
                                  ]
                                : undefined
                        }
                    />
                </Bagian>
            )}

            {kecurangan.enabled && (
                <Bagian
                    id="video-kecurangan"
                    ikon={<ShieldAlert className="text-destructive h-5 w-5" />}
                    judul="2. Bunyikan Lonceng: Lapor Dugaan Kecurangan"
                    durasi={kecurangan.bawaan ? '14 menit' : undefined}
                >
                    <p className="text-muted-foreground mb-4 text-sm">
                        {kecurangan.bawaan
                            ? 'Animasi paper cut bersama Ardi, Gadis, Pak Syahbandar, dan Si Tikus Bor: apa itu kecurangan dan bedanya dengan kejadian risiko, segitiga kecurangan, tujuh wajah korupsi menurut UU No. 31/1999 jo. UU No. 20/2001, tanda-tandanya, mengapa orang memilih diam, cara melapor yang benar lewat kode QR, bagaimana identitas pelapor dijaga, dan apa yang terjadi setelah laporan terkirim.'
                            : 'Video edukasi lapor dugaan kecurangan.'}
                    </p>
                    <EduVideoPlayer
                        src={kecurangan.src}
                        stems={kecurangan.stems}
                        gains={kecurangan.gains}
                        vtt={kecurangan.vtt}
                        subtitleEnabled={kecurangan.subtitleEnabled}
                        subtitleSize={kecurangan.subtitleSize}
                        chapters={kecurangan.bawaan ? kecurangan.chapters : []}
                        chapterNav={kecurangan.bawaan}
                        showChapters={kecurangan.bawaan}
                        downloads={kecurangan.bawaan ? kecurangan.unduhan.filter((u) => !u.label.includes('1080p')) : undefined}
                    />
                </Bagian>
            )}

            {tutorial.enabled && (
                <Bagian
                    id="video-tutorial"
                    ikon={<Wrench className="h-5 w-5 text-amber-500" />}
                    judul={`3. Tutorial Pengisian ${namaAplikasi}`}
                    durasi={tutorial.bawaan ? '40 menit' : undefined}
                >
                    <p className="text-muted-foreground mb-3 text-sm">
                        Satu perangkat daerah menempuh satu tahun penilaian penuh: Data Umum, CEE, tiga tingkatan risiko, Formulir 8 sampai 10,
                        kejadian risiko dari sisi pelapor dan PIC, sampai formulir cetak, laporan, dan cara pimpinan membaca Dashboard.
                    </p>
                    <p className="mb-4 rounded-md border border-amber-500/60 bg-amber-50 p-3 text-sm text-amber-900 dark:bg-amber-950/30 dark:text-amber-200">
                        <strong>Seluruh isian dalam video ini adalah data contoh.</strong> Untuk pengisian yang sesungguhnya, setiap pernyataan
                        risiko, penyebab, dan angka skala dikembalikan kepada penilai risiko di perangkat daerah masing-masing.
                    </p>
                    <EduVideoPlayer
                        src={tutorial.src}
                        stems={tutorial.stems}
                        gains={tutorial.gains}
                        vtt={tutorial.vtt}
                        subtitleEnabled={tutorial.subtitleEnabled}
                        subtitleSize={tutorial.subtitleSize}
                        chapters={tutorial.chapters}
                        chapterNav={tutorial.bawaan}
                        showChapters={tutorial.bawaan}
                        downloads={
                            tutorial.bawaan
                                ? [
                                      {
                                          label: 'Unduh video 720p (subtitle menempel, untuk dibagikan)',
                                          href: '/video/tutorial-mr-kabar-720p.mp4' + vTutorial,
                                      },
                                      { label: 'Unduh transkrip (.txt)', href: '/video/tutorial-transkrip.txt' + vTutorial },
                                  ]
                                : undefined
                        }
                    />
                </Bagian>
            )}

            <KartuTes jenis="post" />

            {!sudahMasuk && (
                <footer className="text-muted-foreground border-t pt-4 text-xs leading-relaxed">
                    {namaAplikasi}, aplikasi manajemen risiko Pemerintah Kabupaten Aceh Barat. Sudah punya akun?{' '}
                    <Link href="/login" className="text-sky-500 underline underline-offset-2">
                        Masuk di sini
                    </Link>
                    . Ingin membaca panduan tertulisnya?{' '}
                    <Link href="/panduan-publik" className="text-sky-500 underline underline-offset-2">
                        Buka Panduan
                    </Link>
                    .
                </footer>
            )}
        </div>
    );

    if (sudahMasuk) {
        return (
            <AppLayout breadcrumbs={[{ title: 'Video Edukasi', href: '/edukasi' }]}>
                {kepala}
                <div className="mx-auto w-full max-w-4xl px-4 pt-4 pb-16">{isi}</div>
            </AppLayout>
        );
    }

    return (
        <div className="bg-background text-foreground min-h-svh">
            {kepala}
            <header className="bg-card/95 sticky top-0 z-20 border-b backdrop-blur">
                <div className="mx-auto flex max-w-4xl items-center justify-between gap-4 px-4 py-3">
                    <span className="font-serif text-lg font-semibold">{namaAplikasi}</span>
                    <nav className="flex items-center gap-4 text-sm">
                        <Link
                            href="/panduan-publik"
                            className="hidden items-center gap-1 text-sky-500 underline-offset-2 hover:underline sm:inline-flex"
                        >
                            <BookOpen className="h-4 w-4" />
                            Panduan
                        </Link>
                        <Link
                            href="/login"
                            className="inline-flex items-center gap-1 whitespace-nowrap text-sky-500 underline-offset-2 hover:underline"
                        >
                            <LogIn className="h-4 w-4" />
                            Masuk ke {namaAplikasi}
                        </Link>
                    </nav>
                </div>
            </header>
            <main className="mx-auto max-w-4xl px-4 pt-6 pb-16">{isi}</main>
        </div>
    );
}

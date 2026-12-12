import EduVideoPlayer from '@/components/edu-video-player';
import EduVideoQuiz from '@/components/edu-video-quiz';
import RekapKuisVideo, { type RekapKuis } from '@/components/ui/rekap-kuis-video';
import { useNamaAplikasi } from '@/hooks/use-identitas-aplikasi';
import AppLayout from '@/layouts/app-layout';
import { useEduVideo, useVersiVideo } from '@/lib/edu-video';
import { useKecuranganVideo } from '@/lib/kecurangan-video';
import { useTutorialVideo, useVersiTutorial } from '@/lib/tutorial-video';
import { Head } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import { SECTIONS } from './sections';

/**
 * Halaman panduan/dokumentasi statis "Apa itu Manajemen Risiko / MR Kabar".
 * Kontennya diambil dari ./sections.tsx (dipisah dari komponen ini) supaya
 * MUDAH DIPERBARUI seiring aplikasi berkembang — tambah/ubah section cukup
 * edit array SECTIONS, tidak perlu sentuh layout/navigasi di file ini.
 *
 * Scroll-spy sederhana: highlight item daftar isi sesuai section yang
 * sedang terlihat di viewport, pakai IntersectionObserver bawaan browser
 * (tanpa library tambahan).
 */
export default function PanduanIndex({ bolehLihatRekap = false, rekapKuis = null }: { bolehLihatRekap?: boolean; rekapKuis?: RekapKuis | null }) {
    const namaAplikasi = useNamaAplikasi();
    const [activeId, setActiveId] = useState<string>(SECTIONS[0]?.id ?? '');
    const video = useEduVideo();
    const tutorial = useTutorialVideo();
    const kecurangan = useKecuranganVideo();
    // Penanda versi ikut ditempel ke tautan unduhan: nama berkasnya tetap,
    // jadi tanpa ini peramban bisa menyerahkan salinan lama dari cache.
    const vEdu = useVersiVideo();
    const vTutorial = useVersiTutorial();

    useEffect(() => {
        const observer = new IntersectionObserver(
            (entries) => {
                const visible = entries.filter((e) => e.isIntersecting);
                if (visible.length > 0) {
                    const topMost = visible.reduce((a, b) => (a.boundingClientRect.top < b.boundingClientRect.top ? a : b));
                    setActiveId(topMost.target.id);
                }
            },
            { rootMargin: '-80px 0px -70% 0px', threshold: 0 },
        );

        SECTIONS.forEach((s) => {
            const el = document.getElementById(s.id);
            if (el) observer.observe(el);
        });

        return () => observer.disconnect();
    }, []);

    return (
        <AppLayout>
            <Head title="Apa itu Manajemen Risiko" />

            <div className="flex gap-6 p-4">
                {/* Daftar isi — sticky, tersembunyi di layar sempit */}
                <nav className="bg-card sticky top-4 hidden h-fit w-64 shrink-0 space-y-1 rounded-md border p-3 text-sm lg:block">
                    <p className="text-muted-foreground mb-2 px-2 text-xs font-semibold tracking-wide uppercase">Daftar Isi</p>
                    {SECTIONS.map((s) => (
                        <a
                            key={s.id}
                            href={`#${s.id}`}
                            className={`block rounded border-l-2 px-2 py-1.5 transition-colors ${
                                activeId === s.id
                                    ? 'text-foreground border-sky-500 bg-sky-500/10 font-medium'
                                    : 'text-muted-foreground hover:bg-muted hover:text-foreground border-transparent'
                            }`}
                        >
                            {s.navLabel ?? s.title}
                        </a>
                    ))}
                </nav>

                {/* Konten */}
                <div className="min-w-0 flex-1 space-y-4">
                    <div>
                        <h1 className="text-xl font-semibold tracking-tight md:text-2xl">Apa itu Manajemen Risiko / {namaAplikasi}</h1>
                        <p className="text-muted-foreground mt-1 text-sm">
                            Panduan lengkap konsep manajemen risiko pemerintah daerah dan cara memakai aplikasi {namaAplikasi} dari awal sampai akhir
                            — mengikuti kerangka 5W1H (Apa, Mengapa, Siapa, Kapan, Di mana, Bagaimana). Halaman ini bersifat dinamis dan akan terus
                            diperbarui seiring pengembangan aplikasi.
                        </p>
                    </div>

                    {/* Navigasi cepat versi mobile (di atas layar lg, nav sticky sudah cukup) */}
                    <nav className="flex flex-wrap gap-2 lg:hidden">
                        {SECTIONS.map((s) => (
                            <a
                                key={s.id}
                                href={`#${s.id}`}
                                className="bg-muted/50 text-muted-foreground hover:bg-muted rounded-full border px-3 py-1 text-xs"
                            >
                                {s.navLabel ?? s.title}
                            </a>
                        ))}
                    </nav>

                    {/* Video edukasi versi LENGKAP ditaruh di sini, bukan cuma di halaman
              login: 15 menit terlalu panjang untuk ditonton orang yang sedang
              berdiri di pintu masuk. Di sini penonton bisa melompat per bab,
              menyaring bagian sesuai perannya, dan menguji pemahamannya. */}
                    {video.enabled && (
                        <section id="video-edukasi" className="bg-card scroll-mt-20 rounded-md border p-5">
                            <h2 className="mb-1 text-lg font-semibold">Video Edukasi (versi lengkap)</h2>
                            <p className="text-muted-foreground mb-4 text-sm">
                                {video.bawaan
                                    ? 'Video 18 menit "Berlayar dengan Peta Risiko" (animasi paper cut): apa itu risiko, siapa memegang kemudi, lima tahap Perdep PPKD No.4/2019, cara menulis pernyataan risiko, penyebab 7M+1E dan PESTLE, membaca matriks 5×5 dan Selera Risiko, melapor lewat kode QR, sampai satu contoh risiko yang ditelusuri dari awal hingga muncul di Dashboard. Klik judul bab untuk melompat langsung ke bagiannya.'
                                    : 'Video edukasi yang dipasang oleh admin aplikasi.'}
                            </p>
                            <EduVideoPlayer
                                src={video.src}
                                vtt={video.vtt}
                                subtitleEnabled={video.subtitleEnabled}
                                subtitleSize={video.subtitleSize}
                                stems={video.stems}
                                gains={video.gains}
                                chapterNav={video.bawaan}
                                showChapters={video.bawaan}
                                downloads={
                                    video.bawaan
                                        ? [
                                              {
                                                  label: 'Unduh video 1080p (MP4 lengkap: subtitle bisa dinyalakan/dimatikan, daftar bab)',
                                                  href: video.src,
                                              },
                                              {
                                                  label: 'Unduh video 720p (subtitle menempel, untuk dibagikan & sosialisasi luring)',
                                                  href: '/video/video-edukasi-mr-kabar-720p.mp4' + vEdu,
                                              },
                                              { label: 'Unduh transkrip (.txt)', href: '/video/edu-transkrip.txt' + vEdu },
                                          ]
                                        : undefined
                                }
                            />
                            {video.bawaan && (
                                <div className="mt-6 border-t pt-5">
                                    <EduVideoQuiz />
                                    {bolehLihatRekap && rekapKuis && (
                                        <div className="mt-6">
                                            <RekapKuisVideo rekap={rekapKuis} />
                                        </div>
                                    )}
                                </div>
                            )}
                        </section>
                    )}

                    {/* Video edukasi kedua, langsung di bawah video pertama: keduanya satu
              rangkaian (risiko lalu kecurangan), dengan pemutar yang sama seperti
              di /edukasi. */}
                    {kecurangan.enabled && (
                        <section id="video-kecurangan" className="bg-card scroll-mt-20 rounded-md border p-5">
                            <h2 className="mb-1 text-lg font-semibold">Video Edukasi 2: Bunyikan Lonceng — Lapor Dugaan Kecurangan</h2>
                            <p className="text-muted-foreground mb-3 text-sm">
                                {kecurangan.bawaan
                                    ? 'Video 14 menit dalam animasi paper cut yang sama dengan video pertama, bersama Ardi, Gadis, Pak Syahbandar, dan Si Tikus Bor: apa itu kecurangan dan bedanya dengan kejadian risiko, segitiga kecurangan, tujuh wajah korupsi, tanda-tandanya, mengapa orang memilih diam, cara melapor yang benar lewat kode QR, bagaimana identitas pelapor dijaga, dan apa yang terjadi setelah laporan terkirim. Klik judul bab untuk melompat langsung ke bagiannya.'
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
                                downloads={kecurangan.bawaan ? kecurangan.unduhan : undefined}
                            />
                        </section>
                    )}

                    {SECTIONS.map((s) => (
                        <section key={s.id} id={s.id} className="bg-card scroll-mt-20 rounded-md border p-5">
                            <h2 className="mb-3 text-lg font-semibold">{s.title}</h2>
                            <div className="prose prose-sm dark:prose-invert max-w-none space-y-3 text-sm leading-relaxed">{s.content}</div>
                        </section>
                    ))}

                    {/* Video tutorial pengisian — SELALU di paling bawah halaman, sesudah
              seluruh bagian panduan. Letaknya disengaja: video edukasi di atas
              menjelaskan KONSEPNYA, video ini menunjukkan CARA MENGISINYA, dan
              yang kedua baru berguna setelah yang pertama dipahami. Orang yang
              sedang mengisi aplikasi pun terbiasa menggulir ke bawah mencari
              contoh, bukan ke atas. */}
                    {tutorial.enabled && (
                        <section id="video-tutorial" className="bg-card scroll-mt-20 rounded-md border p-5">
                            <h2 className="mb-1 text-lg font-semibold">Video Tutorial (dari awal sampai laporan)</h2>
                            <p className="text-muted-foreground mb-3 text-sm">
                                Tiga belas bab, dipandu dua suara: Ardi yang memperagakan, dan Gadis sebagai PIC baru yang bertanya. Satu perangkat
                                daerah menempuh satu tahun penilaian penuh — Data Umum, CEE, tiga tingkatan risiko, pengisian Formulir 8 sampai 10,
                                kejadian risiko dari sisi pelapor (lewat kode QR, tanpa akun) dan sisi PIC yang mencatatnya ke Formulir 10, sampai
                                formulir cetak, laporan, dan cara pimpinan membaca Dasbor. Setiap bab diakhiri catatan singkat; bagian pengetikan yang
                                panjang dipercepat. Klik judul bab untuk melompat ke bagiannya.
                            </p>
                            <p className="mb-4 rounded-md border border-amber-500/60 bg-amber-50 p-3 text-sm text-amber-900 dark:bg-amber-950/30 dark:text-amber-200">
                                <strong>Seluruh isian dalam video ini adalah data contoh.</strong> Isinya disusun agar masuk akal dan mendekati
                                keadaan sebenarnya, tetapi tetap contoh. Untuk pengisian yang sesungguhnya, setiap pernyataan risiko, penyebab, dan
                                angka skala dikembalikan kepada pertimbangan penilai risiko masing-masing melalui PIC atau unit pemilik risiko di
                                perangkat daerahnya sendiri.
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
                                                  label: 'Unduh video 1080p (MP4 lengkap: subtitle bisa dinyalakan/dimatikan, daftar bab)',
                                                  href: tutorial.src,
                                              },
                                              {
                                                  label: 'Unduh video 720p (subtitle menempel, untuk dibagikan & sosialisasi luring)',
                                                  href: '/video/tutorial-mr-kabar-720p.mp4' + vTutorial,
                                              },
                                              { label: 'Unduh transkrip (.txt)', href: '/video/tutorial-transkrip.txt' + vTutorial },
                                          ]
                                        : undefined
                                }
                            />
                        </section>
                    )}

                    {/* Dulu ada seksi kedua di sini: "Video Tutorial Lapor Kejadian
              Risiko". Sejak 13 Agustus 2026 keduanya jadi SATU video.
              Alasannya bukan menghemat tempat: Formulir 10 yang jadi inti
              video Lapor sebenarnya duduk tepat sesudah Monitoring dan
              Evaluasi di video Pengisian, dan selama keduanya terpisah
              penonton harus menyambungnya sendiri di kepalanya. Sekarang
              bagian itu ada di bab VIII-XIII video yang sama. */}
                </div>
            </div>
        </AppLayout>
    );
}

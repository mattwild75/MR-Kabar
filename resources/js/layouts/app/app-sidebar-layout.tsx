import { AppContent } from '@/components/app-content';
import { AppFooter } from '@/components/app-footer';
import { AppShell } from '@/components/app-shell';
import { AppSidebar } from '@/components/app-sidebar';
import { AppSidebarHeader } from '@/components/app-sidebar-header';
import { BantuanPintasan } from '@/components/bantuan-pintasan';
import KerangkaPemuatan from '@/components/kerangka-pemuatan';
import { LoginSplash } from '@/components/login-splash';
import { SessionTimeoutWarning } from '@/components/session-timeout-warning';
import { Toaster } from '@/components/ui/sonner';
import { useNamaAplikasi } from '@/hooks/use-identitas-aplikasi';
import { useIsApip, useIsDemo, useIsViewer } from '@/hooks/use-viewer';
import { type BreadcrumbItem } from '@/types';
import { Head, router, usePage } from '@inertiajs/react';
import { Eye, Presentation } from 'lucide-react';
import { useEffect, useState, type CSSProperties } from 'react';
import { toast } from 'sonner';

interface Props {
    children: React.ReactNode;
    breadcrumbs?: BreadcrumbItem[];
    title?: string;
}

export default function AppSidebarLayout({ children, breadcrumbs = [], title = 'Dashboard' }: Props) {
    const page = usePage();
    const { props } = page;
    const isViewer = useIsViewer();
    const isApip = useIsApip();
    const isDemo = useIsDemo();

    const flash = (props?.flash as { success?: string; error?: string; warning?: string; justLoggedIn?: boolean }) ?? {};
    const namaAplikasi = useNamaAplikasi();
    const setting = props?.setting as {
        nama_app: string;
        logo?: string;
        warna?: string;
        login_splash_enabled?: boolean;
        login_splash_video?: string | null;
        login_splash_muted?: boolean;
        login_splash_volume?: number;
        seo?: {
            title?: string;
            description?: string;
            keywords?: string;
        };
        contact_email?: string | null;
        contact_email_secondary?: string | null;
        footer_credit?: string | null;
    };
    // login_splash_enabled default true kalau field-nya belum ada (mis. cache
    // Inertia lama sebelum kolom ini ditambahkan) — jangan tiba-tiba
    // menghilangkan splash yg sebelumnya SELALU tampil hanya krn field baru
    // ini undefined, HANYA matikan kalau admin EKSPLISIT set false.
    const [showSplash, setShowSplash] = useState(!!flash.justLoggedIn && setting?.login_splash_enabled !== false);

    // Pita "Aplikasi baru diperbarui": sekali per commit per peramban.
    // Disimpan di localStorage (bukan server) — kegagalan membaca/menulisnya
    // hanya membuat pita tidak tampil, tidak pernah mengganggu halaman.
    const rilis = props?.rilis as { kode: string; waktu: string; pesan: string } | null | undefined;
    useEffect(() => {
        if (!rilis?.kode) return;
        try {
            const kunci = 'rilis-dilihat';
            if (localStorage.getItem(kunci) === rilis.kode) return;
            const pertama = localStorage.getItem(kunci) === null;
            localStorage.setItem(kunci, rilis.kode);
            if (pertama) return;
            toast.info(`Aplikasi baru diperbarui: ${rilis.pesan}`, {
                description: `Kode ${rilis.kode}, ${new Date(rilis.waktu).toLocaleString('id-ID')}. Muat ulang halaman bila tampilan terasa berbeda.`,
                duration: 15000,
            });
        } catch {
            // localStorage tidak tersedia (mode privat) — abaikan.
        }
    }, [rilis]);

    // Pesan galat kiriman formulir dari server (GalatKirimanFormulir,
    // ViewerReadOnly) ditampilkan di halaman mana pun, tidak hanya di halaman
    // yang menampilkannya sendiri. Id dari isi pesan: pesan yang sama dari
    // flash error dan dari galat ini tampil sekali saja.
    const galat = props?.errors as Record<string, string> | undefined;
    useEffect(() => {
        const pesan = galat?.galat_server;
        if (pesan) toast.error(pesan, { id: 'pesan:' + pesan, duration: 10000 });
    }, [galat]);

    useEffect(() => {
        if (flash.success) toast.success(flash.success);
        if (flash.error) toast.error(flash.error, { id: 'pesan:' + flash.error });
        // Peringatan sengaja diberi durasi panjang: isinya selalu tentang bagian
        // yang TIDAK jadi dikerjakan, jadi harus sempat terbaca sampai habis.
        if (flash.warning) toast.warning(flash.warning, { duration: 12000 });
    }, [flash]);

    const primaryColor = setting?.warna || '#0ea5e9';
    const primaryForeground = '#ffffff';

    useEffect(() => {
        const unsubscribe = router.on('navigate', () => {
            router.reload({ only: ['menus'] });
        });

        return () => unsubscribe();
    }, []);

    // Mode sematan (?sematan=1): halaman Form Cetak ditampilkan di dalam
    // bingkai pratinjau menu Form Cetak > Semua Form. Tanpa sidebar, kepala
    // halaman, dan toolbar halaman itu sendiri (semuanya print:hidden), jadi
    // yang tampak mendekati hasil cetaknya.
    const sematan = new URLSearchParams(page.url.split('?')[1] ?? '').get('sematan') === '1';
    if (sematan) {
        return (
            <div className="mode-sematan min-h-screen bg-white py-4">
                {/* Penyunting penanda tangan (kelas sunting-sematan) tetap tampil supaya
                    tanda tangan dapat diubah langsung dari pratinjau Semua Form. */}
                <style>{'.mode-sematan .print\\:hidden:not(.sunting-sematan) { display: none !important; }'}</style>
                {children}
            </div>
        );
    }

    return (
        <>
            <Head>
                <title>{title ?? setting?.seo?.title ?? setting?.nama_app ?? 'Dashboard'}</title>
                {setting?.seo?.description && <meta name="description" content={setting.seo.description} />}
                {setting?.seo?.keywords && <meta name="keywords" content={setting.seo.keywords} />}
                <style>
                    {`
            :root {
              --primary: ${primaryColor};
              --color-primary: ${primaryColor};
              --primary-foreground: ${primaryForeground};
              --color-primary-foreground: ${primaryForeground};
            }
            .dark {
              --primary: ${primaryColor};
              --color-primary: ${primaryColor};
              --primary-foreground: ${primaryForeground};
              --color-primary-foreground: ${primaryForeground};
            }
          `}
                </style>
            </Head>

            <div
                style={
                    {
                        '--primary': primaryColor,
                        '--primary-foreground': primaryForeground,
                        '--color-primary': primaryColor,
                        '--color-primary-foreground': primaryForeground,
                    } as CSSProperties
                }
            >
                {/* print:hidden pada Sidebar/Header/Footer + print:w-full pada
            AppContent — TANPA ini, sidebar & navbar ikut ter-screenshot
            Browsershot (PdfPrintService) krn keduanya bukan bagian dari
            halaman Cetak2a/2b/2c.tsx sendiri (yg sudah py print:hidden utk
            toolbar internalnya), melainkan wrapper AppLayout yg dipakai
            SEMUA halaman. Sebelumnya "berhasil" scroll manual/Ctrl+P
            krn browser biasa menampilkan print preview scrollable (user
            bisa uncheck "print backgrounds"/atur margin manual), tapi
            Browsershot screenshot APA ADANYA yg dirender saat emulateMedia
            ('print') aktif — sidebar/navbar yg tidak diberi print:hidden
            ikut tercetak persis spt terlihat di layar biasa. */}
                <>
                    {/* Tautan lompat ke isi untuk pembaca layar/papan ketik; tampak hanya saat difokus. */}
                    <a
                        href="#isi-utama"
                        className="bg-background focus:ring-primary sr-only rounded px-3 py-2 text-sm focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[100] focus:ring-2"
                    >
                        Lompat ke isi
                    </a>
                    <BantuanPintasan />
                    <AppShell variant="sidebar">
                        <div className="print:hidden">
                            <AppSidebar />
                        </div>
                        <AppContent variant="sidebar" className="flex min-w-0 flex-col print:w-full print:max-w-none">
                            <div className="print:hidden">
                                <AppSidebarHeader breadcrumbs={breadcrumbs} />
                            </div>
                            {isViewer && (
                                // Ditampilkan permanen supaya pengguna eksekutif tahu sejak awal
                                // kenapa tombol-tombol aksi tidak ada — bukan mengira aplikasinya
                                // rusak. Larangan sesungguhnya ada di sisi server.
                                <div className="mx-4 mt-3 flex items-center gap-2 rounded-md border border-amber-500/40 bg-amber-500/10 px-3 py-2 text-sm text-amber-700 dark:text-amber-400 print:hidden">
                                    <Eye className="size-4 shrink-0" />
                                    <span>
                                        {isApip ? (
                                            <>
                                                <span className="font-medium">Mode APIP</span> — akun ini dapat melihat seluruh data {namaAplikasi},
                                                tetapi hanya dapat mengubah data pada menu PKPT Berbasis Risiko. Register risiko diubah oleh pemilik
                                                risikonya sendiri.
                                            </>
                                        ) : (
                                            <>
                                                <span className="font-medium">Mode Peninjau</span> — akun ini dapat melihat seluruh data, tetapi tidak
                                                dapat menambah, mengubah, atau menghapus apa pun.
                                            </>
                                        )}
                                    </span>
                                </div>
                            )}
                            {isDemo && (
                                // Permanen, seperti pita peninjau: peserta peragaan perlu tahu
                                // sejak awal bahwa isiannya tidak akan tersimpan.
                                <div className="mx-4 mt-3 flex items-center gap-2 rounded-md border border-sky-500/40 bg-sky-500/10 px-3 py-2 text-sm text-sky-800 dark:text-sky-300 print:hidden">
                                    <Presentation className="size-4 shrink-0" />
                                    <span>
                                        <span className="font-medium">Akun Demo</span> — menu dan formulir sama dengan akun PIC, memakai data
                                        Inspektorat. Silakan mencoba mengisi; isian tidak disimpan dan data {namaAplikasi} tidak berubah.
                                    </span>
                                </div>
                            )}
                            {/* max-w dibatasi HANYA di layar sangat lebar (ultrawide
                2560px+) — di bawah itu (termasuk desktop 1920px biasa)
                nilainya lebih besar dari lebar viewport jadi tidak
                berpengaruh sama sekali, TIDAK mengurangi ruang tabel lebar
                (Data Risiko Gabungan dkk) di resolusi umum. Tanpa batas
                ini, kartu-kartu Dashboard/halaman lain melebar penuh
                mengikuti viewport ultrawide dan terlihat "lengang"/tidak
                proporsional (ditemukan lewat audit responsif desktop —
                screenshot 2560px & 3440px). mx-auto menjaga konten tetap
                di tengah, bukan menempel ke kiri, saat max-w ini aktif.
                print:max-w-none supaya Form Cetak tetap tidak terpengaruh. */}
                            {/* key = URL: tiap pindah halaman isi dipasang ulang dan
                                memudar masuk 200 ms (tailwindcss-animate). Cukup untuk
                                terasa halus tanpa membuat aplikasi terasa lambat. */}
                            <div className="relative flex min-w-0 flex-1 flex-col">
                                <KerangkaPemuatan />
                                <div
                                    key={page.url.split('?')[0]}
                                    className="animate-in fade-in max-w-[1800px] min-w-0 flex-1 duration-200 motion-reduce:animate-none xl:mx-auto xl:w-full print:max-w-none"
                                >
                                    {children}
                                </div>
                            </div>
                            <div className="print:hidden">
                                <AppFooter
                                    contactEmail={setting?.contact_email}
                                    contactEmailSecondary={setting?.contact_email_secondary}
                                    footerCredit={setting?.footer_credit}
                                />
                            </div>
                        </AppContent>
                    </AppShell>
                </>
            </div>

            <Toaster />
            <SessionTimeoutWarning />
            {showSplash && (
                <LoginSplash
                    onDone={() => setShowSplash(false)}
                    videoPath={setting?.login_splash_video}
                    muted={setting?.login_splash_muted ?? true}
                    volume={setting?.login_splash_volume ?? 80}
                />
            )}
        </>
    );
}

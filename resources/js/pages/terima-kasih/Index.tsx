import KotakTiketBaru, { type TiketBaru } from '@/components/lapor-kejadian/kotak-tiket-baru';
import { Button } from '@/components/ui/button';
import { Toaster } from '@/components/ui/sonner';
import { LOGO_APLIKASI_BAWAAN, useIdentitasAplikasi } from '@/hooks/use-identitas-aplikasi';
import { Head, usePage } from '@inertiajs/react';
import { BookOpen, CheckCircle2, LockKeyhole, PlayCircle, RotateCcw } from 'lucide-react';

type Jenis = 'cee' | 'lapor';

// `tersimpan` dipakai selama flash kirimannya masih ada; `bawaan` sesudah
// halaman dimuat ulang, saat flash itu sudah habis.
const ISI: Record<Jenis, { judul: string; tersimpan: string; bawaan: string; ulang: string; ulangHref: string }> = {
    cee: {
        judul: 'Kuesioner CEE',
        tersimpan: 'Kuesioner CEE Anda sudah tersimpan.',
        bawaan: 'Kuesioner CEE Anda sudah tersimpan.',
        ulang: 'Isi kuesioner untuk responden berikutnya',
        ulangHref: '/login/cee-survey',
    },
    lapor: {
        judul: 'Lapor',
        tersimpan: 'Laporan kejadian risiko Anda sudah terkirim.',
        bawaan: 'Laporan Anda sudah terkirim.',
        ulang: 'Kirim laporan lain',
        ulangHref: '/login/lapor-kejadian',
    },
};

/**
 * Tujuan akun bersama (CEE_Survey, LAPOR) sesudah kirimannya tersimpan.
 *
 * Sesinya sudah diakhiri di server sebelum halaman ini dibuka, jadi halaman
 * ini terbuka tanpa login dan tidak menerima `setting` maupun daftar rute
 * Ziggy. Karena itu semua tautannya ditulis apa adanya dan memakai <a>, bukan
 * <Link>: halaman tujuan di dalam aplikasi memerlukan daftar rute, dan daftar
 * itu hanya termuat lewat muat-ulang penuh.
 */
export default function TerimaKasih({ jenis }: { jenis: Jenis }) {
    const flash = (usePage().props as unknown as { flash?: { success?: string | null; tiketBaru?: TiketBaru | null } }).flash;
    const isi = ISI[jenis];
    const identitas = useIdentitasAplikasi();
    const pesan = flash?.tiketBaru ? 'Laporan dugaan kecurangan Anda sudah terkirim.' : flash?.success ? isi.tersimpan : isi.bawaan;

    return (
        <>
            <Head title={`Terima kasih - ${isi.judul}`} />
            <Toaster />
            <main className="bg-aceh-cream text-foreground dark:bg-background flex min-h-svh flex-col items-center px-4 py-10">
                <div className="flex w-full max-w-md flex-col gap-6">
                    <img src={identitas.logo ?? LOGO_APLIKASI_BAWAAN} alt={`Logo ${identitas.nama}`} className="mx-auto h-20 w-auto object-contain" />

                    <section className="bg-card flex flex-col gap-5 rounded-xl border p-6 shadow-sm">
                        <div className="flex items-start gap-3">
                            <CheckCircle2 className="mt-0.5 h-7 w-7 shrink-0 text-emerald-600 dark:text-emerald-400" aria-hidden />
                            <div>
                                <h1 className="text-2xl font-semibold tracking-tight text-balance">Terima kasih</h1>
                                <p className="text-muted-foreground mt-1">{pesan}</p>
                            </div>
                        </div>

                        {flash?.tiketBaru && <KotakTiketBaru tiket={flash.tiketBaru} />}

                        <p className="bg-muted/60 flex items-start gap-2 rounded-md p-3 text-sm">
                            <LockKeyhole className="text-muted-foreground mt-0.5 h-4 w-4 shrink-0" aria-hidden />
                            <span>
                                Akun bersama sudah keluar otomatis. Orang berikutnya yang memakai perangkat ini tidak dapat melihat isian Anda.
                            </span>
                        </p>

                        <Button asChild size="lg" className="w-full">
                            <a href={isi.ulangHref}>
                                <RotateCcw className="mr-2 h-4 w-4" aria-hidden />
                                {isi.ulang}
                            </a>
                        </Button>
                    </section>

                    <nav className="flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm" aria-label="Tautan lain">
                        <a
                            href="/edukasi"
                            className="text-muted-foreground hover:text-foreground inline-flex items-center gap-1.5 underline-offset-4 hover:underline"
                        >
                            <PlayCircle className="h-4 w-4" aria-hidden />
                            Video edukasi
                        </a>
                        <a
                            href="/panduan-publik"
                            className="text-muted-foreground hover:text-foreground inline-flex items-center gap-1.5 underline-offset-4 hover:underline"
                        >
                            <BookOpen className="h-4 w-4" aria-hidden />
                            Apa itu {identitas.nama}?
                        </a>
                    </nav>
                </div>
            </main>
        </>
    );
}

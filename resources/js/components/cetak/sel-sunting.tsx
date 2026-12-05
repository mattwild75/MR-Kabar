import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import { useIsViewer } from '@/hooks/use-viewer';
import { router } from '@inertiajs/react';
import { Pencil } from 'lucide-react';
import { useState, type ReactNode } from 'react';

export type JenisSunting = 'teks' | 'berkategori' | 'tanggal' | 'triwulan';

const TRIWULAN = ['I', 'II', 'III', 'IV'] as const;

/** Kolom RTP pada tabel sumber: CEE memakai snake_case, tabel risiko header Excel. */
export function kolomRtpSumber(tipe: string | null | undefined): string {
    return tipe === 'cee_rtp' ? 'rencana_tindak_pengendalian' : 'RENCANA TINDAK PENGENDALIAN';
}

interface Props {
    /** Kunci sumber di SuntingCetakService::DAFTAR (mis. 'irs_pd', 'monitoring_rtp'). */
    sumber?: string | null;
    id?: number | null;
    /** Nama kolom data asal, persis seperti di basis data. */
    kolom: string;
    /** Nilai mentah yang tersimpan (bukan teks tampilan). */
    nilai: string | number | null | undefined;
    jenis?: JenisSunting;
    /** Untuk jenis 'triwulan': tahun pasangannya. */
    tahun?: string | number | null;
    /** Judul kolom yang tampil di dialog. */
    label: string;
    children: ReactNode;
}

/**
 * Sel tabel Form Cetak yang dapat disunting langsung di pratinjau. Klik sel
 * membuka dialog kecil; Simpan menulis ke data asal (bukan salinan cetakan)
 * lewat POST /cetak/sunting, lalu halaman dimuat ulang dengan nilai baru.
 * Garis putus-putus hanya muncul saat kursor di atas sel dan tidak pernah
 * ikut tercetak. Tanpa sumber/id, atau untuk akun peninjau, sel tampil biasa.
 */
export function SelSunting({ sumber, id, kolom, nilai, jenis = 'teks', tahun, label, children }: Props) {
    const isViewer = useIsViewer();
    const [buka, setBuka] = useState(false);
    const [isi, setIsi] = useState('');
    const [isiTahun, setIsiTahun] = useState('');
    const [galat, setGalat] = useState<string | null>(null);
    const [menyimpan, setMenyimpan] = useState(false);

    if (!sumber || !id || isViewer) return <>{children}</>;

    const mulai = () => {
        setIsi(nilai === null || nilai === undefined ? '' : String(nilai));
        setIsiTahun(tahun === null || tahun === undefined ? '' : String(tahun));
        setGalat(null);
        setBuka(true);
    };

    const simpan = () => {
        setMenyimpan(true);
        setGalat(null);
        router.post(
            '/cetak/sunting',
            { sumber, id, kolom, nilai: isi, tahun: jenis === 'triwulan' ? isiTahun : null },
            {
                preserveScroll: true,
                preserveState: true,
                onSuccess: () => setBuka(false),
                onError: (e) => setGalat(Object.values(e).join(' ')),
                onFinish: () => setMenyimpan(false),
            },
        );
    };

    return (
        <>
            <span
                role="button"
                tabIndex={0}
                title="Klik untuk menyunting"
                onClick={mulai}
                onKeyDown={(e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        mulai();
                    }
                }}
                className="group/sunting relative block min-h-[1em] cursor-pointer rounded-sm outline-1 outline-offset-1 outline-transparent hover:bg-amber-50/60 hover:outline-amber-600 hover:outline-dashed focus-visible:outline-amber-600 focus-visible:outline-dashed dark:hover:bg-amber-900/20 print:cursor-auto print:bg-transparent print:outline-none"
            >
                {children}
                <Pencil
                    aria-hidden
                    className="absolute -top-1 -right-1 hidden size-3 rounded-sm bg-amber-600 p-[1px] text-white group-hover/sunting:block print:hidden"
                />
            </span>
            <Dialog open={buka} onOpenChange={(o) => !menyimpan && setBuka(o)}>
                <DialogContent className="sm:max-w-xl">
                    <DialogHeader>
                        <DialogTitle>Sunting: {label}</DialogTitle>
                        <DialogDescription>
                            Perubahan disimpan ke data asal, sama seperti mengubahnya lewat Form Input.
                            {jenis === 'berkategori' && ' Ubah uraian di dalam kurung saja; kategori di depannya diubah lewat Form Input.'}
                        </DialogDescription>
                    </DialogHeader>
                    {jenis === 'tanggal' && <Input type="date" value={isi} onChange={(e) => setIsi(e.target.value)} />}
                    {jenis === 'triwulan' && (
                        <div className="flex gap-2">
                            <select
                                value={isi}
                                onChange={(e) => setIsi(e.target.value)}
                                className="border-input bg-background h-9 rounded-md border px-2 text-sm"
                                aria-label="Triwulan"
                            >
                                <option value="">-</option>
                                {TRIWULAN.map((t) => (
                                    <option key={t} value={t}>
                                        Triwulan {t}
                                    </option>
                                ))}
                            </select>
                            <Input
                                inputMode="numeric"
                                maxLength={4}
                                placeholder="Tahun"
                                value={isiTahun}
                                onChange={(e) => setIsiTahun(e.target.value)}
                                className="w-28"
                                aria-label="Tahun"
                            />
                        </div>
                    )}
                    {(jenis === 'teks' || jenis === 'berkategori') && (
                        <Textarea value={isi} onChange={(e) => setIsi(e.target.value)} rows={6} autoFocus />
                    )}
                    {galat && <p className="text-destructive text-sm">{galat}</p>}
                    <DialogFooter>
                        <Button variant="outline" onClick={() => setBuka(false)} disabled={menyimpan}>
                            Batal
                        </Button>
                        <Button onClick={simpan} disabled={menyimpan}>
                            {menyimpan ? 'Menyimpan...' : 'Simpan'}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </>
    );
}

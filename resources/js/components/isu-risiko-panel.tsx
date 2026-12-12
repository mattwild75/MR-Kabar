import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import FieldInfoPopover from '@/components/ui/field-info-popover';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { useIsViewer } from '@/hooks/use-viewer';
import { ISU_RISIKO_FIELD_INFO } from '@/lib/isu-risiko-field-info';
import { router } from '@inertiajs/react';
import { CheckCircle2, ExternalLink, Lightbulb, Pencil, Plus, Trash2 } from 'lucide-react';
import { useMemo, useState } from 'react';
import { toast } from 'sonner';

export type TingkatIsu = 'pemda' | 'pd' | 'kro';

export interface IsuRisikoButir {
    id: number;
    opd_id: number | null;
    opd: string | null;
    jenis: string;
    sumber: string;
    uraian: string;
    rujukan: string | null;
    keterangan: string | null;
    tautan: string | null;
    tanggal: string | null;
    sudah_jadi_risiko: boolean;
    boleh_ubah: boolean;
}

export interface IsuRisikoData {
    butir: IsuRisikoButir[];
    opsi: {
        jenis: Record<string, string>;
        sumber: Record<string, string>;
        sumber_boleh: string[];
        boleh_tambah: boolean;
        pilih_opd: boolean;
        opd: { id: number; nama: string }[];
    };
}

const JALUR: Record<TingkatIsu, string> = { pemda: '/krs_pemda', pd: '/krs_pd', kro: '/kro_pd' };

const PENJELASAN: Record<TingkatIsu, string> = {
    pemda: 'Bahan identifikasi risiko strategis Pemda: isu dan permasalahan RPJMD, kejadian lintas OPD, dan catatan sendiri.',
    pd: 'Bahan identifikasi risiko strategis perangkat daerah: permasalahan Renstra, kejadian yang diberitakan, Lapor Kejadian terverifikasi, dan catatan sendiri.',
    kro: 'Bahan identifikasi risiko operasional: isu dan masalah tingkat kegiatan dari Renja, kejadian, dan catatan sendiri.',
};

const WARNA_JENIS: Record<string, string> = {
    kejadian: 'bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-200',
    isu_strategis: 'bg-violet-100 text-violet-800 dark:bg-violet-950 dark:text-violet-200',
    permasalahan: 'bg-amber-100 text-amber-900 dark:bg-amber-950 dark:text-amber-200',
    potensi: 'bg-sky-100 text-sky-800 dark:bg-sky-950 dark:text-sky-200',
};

const SEMUA = 'semua';

/** Tombol buka-tutup di samping tombol Cari. */
export function IsuRisikoTombol({ jumlah, terbuka, onClick }: { jumlah: number; terbuka: boolean; onClick: () => void }) {
    return (
        <Button type="button" variant={terbuka ? 'default' : 'outline'} onClick={onClick} aria-expanded={terbuka}>
            <Lightbulb className="h-4 w-4" />
            Isu, Masalah & Kejadian
            <span className="bg-muted text-muted-foreground ml-1 rounded px-1.5 text-xs tabular-nums">{jumlah}</span>
        </Button>
    );
}

interface Isian {
    jenis: string;
    sumber: string;
    opd_id: string;
    uraian: string;
    rujukan: string;
    keterangan: string;
    tautan: string;
    tanggal: string;
    sudah_jadi_risiko: boolean;
}

const KOSONG: Isian = {
    jenis: 'permasalahan',
    sumber: 'input_sendiri',
    opd_id: '',
    uraian: '',
    rujukan: '',
    keterangan: '',
    tautan: '',
    tanggal: '',
    sudah_jadi_risiko: false,
};

export function IsuRisikoPanel({
    tingkat,
    data,
    periode,
    tahun,
}: {
    tingkat: TingkatIsu;
    data: IsuRisikoData;
    periode?: string | null;
    tahun?: number | null;
}) {
    const isViewer = useIsViewer();
    const { butir, opsi } = data;
    const [cari, setCari] = useState('');
    const [sumber, setSumber] = useState(SEMUA);
    const [jenis, setJenis] = useState(SEMUA);
    const [belumSaja, setBelumSaja] = useState(false);
    const [dialog, setDialog] = useState<{ id: number | null; isian: Isian } | null>(null);
    const [hapus, setHapus] = useState<IsuRisikoButir | null>(null);
    const [kirim, setKirim] = useState(false);
    const [galat, setGalat] = useState<Record<string, string>>({});

    const tersaring = useMemo(() => {
        const q = cari.trim().toLowerCase();
        return butir.filter(
            (b) =>
                (sumber === SEMUA || b.sumber === sumber) &&
                (jenis === SEMUA || b.jenis === jenis) &&
                (!belumSaja || !b.sudah_jadi_risiko) &&
                (!q || [b.uraian, b.rujukan, b.keterangan, b.opd].some((t) => t?.toLowerCase().includes(q))),
        );
    }, [butir, cari, sumber, jenis, belumSaja]);

    const bukaTambah = () => setDialog({ id: null, isian: { ...KOSONG } });
    const bukaUbah = (b: IsuRisikoButir) =>
        setDialog({
            id: b.id,
            isian: {
                jenis: b.jenis,
                sumber: b.sumber,
                opd_id: b.opd_id ? String(b.opd_id) : '',
                uraian: b.uraian,
                rujukan: b.rujukan ?? '',
                keterangan: b.keterangan ?? '',
                tautan: b.tautan ?? '',
                tanggal: b.tanggal ?? '',
                sudah_jadi_risiko: b.sudah_jadi_risiko,
            },
        });

    const simpan = () => {
        if (!dialog) return;
        const i = dialog.isian;
        const muatan = {
            jenis: i.jenis,
            sumber: i.sumber,
            opd_id: opsi.pilih_opd && i.opd_id ? Number(i.opd_id) : null,
            uraian: i.uraian,
            rujukan: i.rujukan || null,
            keterangan: i.keterangan || null,
            tautan: i.tautan || null,
            tanggal: i.tanggal || null,
            sudah_jadi_risiko: i.sudah_jadi_risiko,
            periode: tingkat === 'kro' ? null : (periode ?? null),
            tahun: tingkat === 'kro' ? (tahun ?? null) : null,
        };
        const opsiKirim = {
            preserveScroll: true,
            preserveState: true,
            onStart: () => setKirim(true),
            onFinish: () => setKirim(false),
            onSuccess: () => {
                setDialog(null);
                setGalat({});
                toast.success(dialog.id ? 'Isu diperbarui.' : 'Isu ditambahkan.');
            },
            onError: (e: Record<string, string>) => setGalat(e),
        };
        if (dialog.id) {
            router.put(`${JALUR[tingkat]}/isu-risiko/${dialog.id}`, muatan, opsiKirim);
        } else {
            router.post(`${JALUR[tingkat]}/isu-risiko`, muatan, opsiKirim);
        }
    };

    const tandaiRisiko = (b: IsuRisikoButir, nilai: boolean) => {
        router.put(
            `${JALUR[tingkat]}/isu-risiko/${b.id}`,
            {
                jenis: b.jenis,
                sumber: b.sumber,
                opd_id: b.opd_id,
                uraian: b.uraian,
                rujukan: b.rujukan,
                keterangan: b.keterangan,
                tautan: b.tautan,
                tanggal: b.tanggal,
                sudah_jadi_risiko: nilai,
            },
            { preserveScroll: true, preserveState: true, onError: () => toast.error('Gagal mengubah tanda.') },
        );
    };

    const lakukanHapus = () => {
        if (!hapus) return;
        router.delete(`${JALUR[tingkat]}/isu-risiko/${hapus.id}`, {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                setHapus(null);
                toast.success('Isu dipindahkan ke Data Terhapus.');
            },
        });
    };

    const ubahIsian = (kolom: keyof Isian, nilai: string | boolean) => setDialog((d) => (d ? { ...d, isian: { ...d.isian, [kolom]: nilai } } : d));

    const bolehTambah = opsi.boleh_tambah && !isViewer;

    return (
        <section className="bg-muted/30 space-y-3 rounded-lg border p-3" aria-label="Isu, Masalah & Kejadian">
            <div className="flex flex-wrap items-start justify-between gap-2">
                <div className="min-w-0">
                    <h2 className="text-sm font-semibold">Isu, Masalah & Kejadian</h2>
                    <p className="text-muted-foreground text-xs">{PENJELASAN[tingkat]}</p>
                </div>
                {bolehTambah && (
                    <Button type="button" size="sm" onClick={bukaTambah}>
                        <Plus className="h-4 w-4" /> Tambah
                    </Button>
                )}
            </div>

            <div className="flex flex-wrap items-center gap-2">
                <Input value={cari} onChange={(e) => setCari(e.target.value)} placeholder="Saring uraian, OPD, rujukan..." className="h-8 max-w-xs" />
                <Select value={sumber} onValueChange={setSumber}>
                    <SelectTrigger className="h-8 w-40" aria-label="Sumber">
                        <SelectValue />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value={SEMUA}>Semua sumber</SelectItem>
                        {Object.entries(opsi.sumber).map(([k, v]) => (
                            <SelectItem key={k} value={k}>
                                {v}
                            </SelectItem>
                        ))}
                    </SelectContent>
                </Select>
                <Select value={jenis} onValueChange={setJenis}>
                    <SelectTrigger className="h-8 w-48" aria-label="Jenis">
                        <SelectValue />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value={SEMUA}>Semua jenis</SelectItem>
                        {Object.entries(opsi.jenis).map(([k, v]) => (
                            <SelectItem key={k} value={k}>
                                {v}
                            </SelectItem>
                        ))}
                    </SelectContent>
                </Select>
                <label className="flex items-center gap-1.5 text-xs">
                    <Checkbox checked={belumSaja} onCheckedChange={(v) => setBelumSaja(v === true)} />
                    Belum dijadikan risiko saja
                </label>
                <span className="text-muted-foreground ml-auto text-xs tabular-nums">
                    {tersaring.length} dari {butir.length}
                </span>
            </div>

            {tersaring.length === 0 ? (
                <p className="text-muted-foreground py-4 text-center text-sm">
                    {butir.length === 0 ? 'Belum ada isu untuk jenjang dan penyaring ini.' : 'Tidak ada isu yang cocok dengan penyaring.'}
                </p>
            ) : (
                <ul className="max-h-[28rem] space-y-2 overflow-y-auto pr-1">
                    {tersaring.map((b) => (
                        <li key={b.id} className="bg-background rounded-md border p-2.5">
                            <div className="flex items-start gap-2">
                                <div className="min-w-0 flex-1 space-y-1">
                                    <div className="flex flex-wrap items-center gap-1.5">
                                        <span className={`rounded px-1.5 py-0.5 text-[11px] font-semibold ${WARNA_JENIS[b.jenis] ?? ''}`}>
                                            {opsi.jenis[b.jenis] ?? b.jenis}
                                        </span>
                                        <Badge variant="outline" className="text-[11px]">
                                            {opsi.sumber[b.sumber] ?? b.sumber}
                                        </Badge>
                                        {b.sudah_jadi_risiko && (
                                            <span className="flex items-center gap-1 text-[11px] text-green-700 dark:text-green-400">
                                                <CheckCircle2 className="h-3.5 w-3.5" /> sudah dijadikan risiko
                                            </span>
                                        )}
                                        {b.opd && <span className="text-muted-foreground text-[11px]">{b.opd}</span>}
                                    </div>
                                    <p className="text-sm leading-snug">{b.uraian}</p>
                                    <p className="text-muted-foreground flex flex-wrap gap-x-3 text-xs">
                                        {b.rujukan && <span>{b.rujukan}</span>}
                                        {b.tanggal && <span>{b.tanggal}</span>}
                                        {b.keterangan && <span>{b.keterangan}</span>}
                                        {b.tautan && (
                                            <a
                                                href={b.tautan}
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                className="inline-flex items-center gap-0.5 underline"
                                            >
                                                sumber <ExternalLink className="h-3 w-3" />
                                            </a>
                                        )}
                                    </p>
                                </div>
                                {b.boleh_ubah && !isViewer && (
                                    <div className="flex shrink-0 items-center gap-1">
                                        <label
                                            className="text-muted-foreground flex items-center gap-1 text-[11px]"
                                            title="Tandai bila isu ini sudah dituangkan menjadi risiko"
                                        >
                                            <Checkbox checked={b.sudah_jadi_risiko} onCheckedChange={(v) => tandaiRisiko(b, v === true)} />
                                            risiko
                                        </label>
                                        <Button
                                            type="button"
                                            variant="ghost"
                                            size="icon"
                                            className="h-7 w-7"
                                            onClick={() => bukaUbah(b)}
                                            aria-label="Ubah isu"
                                        >
                                            <Pencil className="h-3.5 w-3.5" />
                                        </Button>
                                        <Button
                                            type="button"
                                            variant="ghost"
                                            size="icon"
                                            className="h-7 w-7"
                                            onClick={() => setHapus(b)}
                                            aria-label="Hapus isu"
                                        >
                                            <Trash2 className="h-3.5 w-3.5" />
                                        </Button>
                                    </div>
                                )}
                            </div>
                        </li>
                    ))}
                </ul>
            )}

            <Dialog open={dialog !== null} onOpenChange={(o) => !o && setDialog(null)}>
                <DialogContent className="max-w-lg">
                    <DialogHeader>
                        <DialogTitle>{dialog?.id ? 'Ubah isu' : 'Tambah isu'}</DialogTitle>
                        <DialogDescription>Isu strategis, permasalahan, kejadian yang sudah terjadi, atau potensi risiko.</DialogDescription>
                    </DialogHeader>
                    {dialog && (
                        <div className="grid gap-3">
                            <div className="grid grid-cols-2 gap-3">
                                <div className="grid gap-1">
                                    <div className="flex items-center gap-1.5">
                                        <Label>Jenis</Label>
                                        <FieldInfoPopover text={ISU_RISIKO_FIELD_INFO['jenis']} />
                                    </div>
                                    <Select value={dialog.isian.jenis} onValueChange={(v) => ubahIsian('jenis', v)}>
                                        <SelectTrigger>
                                            <SelectValue />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {Object.entries(opsi.jenis).map(([k, v]) => (
                                                <SelectItem key={k} value={k}>
                                                    {v}
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                </div>
                                <div className="grid gap-1">
                                    <div className="flex items-center gap-1.5">
                                        <Label>Sumber</Label>
                                        <FieldInfoPopover text={ISU_RISIKO_FIELD_INFO['sumber']} />
                                    </div>
                                    <Select value={dialog.isian.sumber} onValueChange={(v) => ubahIsian('sumber', v)}>
                                        <SelectTrigger>
                                            <SelectValue />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {opsi.sumber_boleh.map((k) => (
                                                <SelectItem key={k} value={k}>
                                                    {opsi.sumber[k] ?? k}
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                    {galat.sumber && <p className="text-destructive text-xs">{galat.sumber}</p>}
                                </div>
                            </div>
                            {opsi.pilih_opd && (
                                <div className="grid gap-1">
                                    <div className="flex items-center gap-1.5">
                                        <Label>Perangkat daerah</Label>
                                        <FieldInfoPopover text={ISU_RISIKO_FIELD_INFO['opd_id']} />
                                    </div>
                                    <Select value={dialog.isian.opd_id || 'tanpa'} onValueChange={(v) => ubahIsian('opd_id', v === 'tanpa' ? '' : v)}>
                                        <SelectTrigger>
                                            <SelectValue />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="tanpa">Tanpa OPD (berlaku seluruh daerah)</SelectItem>
                                            {opsi.opd.map((o) => (
                                                <SelectItem key={o.id} value={String(o.id)}>
                                                    {o.nama}
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                </div>
                            )}
                            <div className="grid gap-1">
                                <div className="flex items-center gap-1.5">
                                    <Label htmlFor="isu-uraian">Uraian</Label>
                                    <FieldInfoPopover text={ISU_RISIKO_FIELD_INFO['uraian']} />
                                </div>
                                <Textarea
                                    id="isu-uraian"
                                    rows={3}
                                    value={dialog.isian.uraian}
                                    onChange={(e) => ubahIsian('uraian', e.target.value)}
                                />
                                {galat.uraian && <p className="text-destructive text-xs">{galat.uraian}</p>}
                            </div>
                            <div className="grid gap-1">
                                <div className="flex items-center gap-1.5">
                                    <Label htmlFor="isu-rujukan">Rujukan (sasaran, kegiatan, atau aspek)</Label>
                                    <FieldInfoPopover text={ISU_RISIKO_FIELD_INFO['rujukan']} />
                                </div>
                                <Input id="isu-rujukan" value={dialog.isian.rujukan} onChange={(e) => ubahIsian('rujukan', e.target.value)} />
                            </div>
                            <div className="grid grid-cols-2 gap-3">
                                <div className="grid gap-1">
                                    <div className="flex items-center gap-1.5">
                                        <Label htmlFor="isu-tanggal">Tanggal</Label>
                                        <FieldInfoPopover text={ISU_RISIKO_FIELD_INFO['tanggal']} />
                                    </div>
                                    <Input
                                        id="isu-tanggal"
                                        type="date"
                                        value={dialog.isian.tanggal}
                                        onChange={(e) => ubahIsian('tanggal', e.target.value)}
                                    />
                                </div>
                                <div className="grid gap-1">
                                    <div className="flex items-center gap-1.5">
                                        <Label htmlFor="isu-tautan">Tautan sumber</Label>
                                        <FieldInfoPopover text={ISU_RISIKO_FIELD_INFO['tautan']} />
                                    </div>
                                    <Input
                                        id="isu-tautan"
                                        type="url"
                                        placeholder="https://"
                                        value={dialog.isian.tautan}
                                        onChange={(e) => ubahIsian('tautan', e.target.value)}
                                    />
                                    {galat.tautan && <p className="text-destructive text-xs">{galat.tautan}</p>}
                                </div>
                            </div>
                            <div className="grid gap-1">
                                <div className="flex items-center gap-1.5">
                                    <Label htmlFor="isu-keterangan">Keterangan (dokumen dan halaman, nama media)</Label>
                                    <FieldInfoPopover text={ISU_RISIKO_FIELD_INFO['keterangan']} />
                                </div>
                                <Textarea
                                    id="isu-keterangan"
                                    rows={2}
                                    value={dialog.isian.keterangan}
                                    onChange={(e) => ubahIsian('keterangan', e.target.value)}
                                />
                            </div>
                            <label className="flex items-center gap-2 text-sm">
                                <Checkbox
                                    checked={dialog.isian.sudah_jadi_risiko}
                                    onCheckedChange={(v) => ubahIsian('sudah_jadi_risiko', v === true)}
                                />
                                Sudah dijadikan risiko di register
                            </label>
                        </div>
                    )}
                    <DialogFooter>
                        <Button type="button" variant="outline" onClick={() => setDialog(null)}>
                            Batal
                        </Button>
                        <Button type="button" onClick={simpan} disabled={kirim || !dialog?.isian.uraian.trim()}>
                            Simpan
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>

            <Dialog open={hapus !== null} onOpenChange={(o) => !o && setHapus(null)}>
                <DialogContent className="max-w-md">
                    <DialogHeader>
                        <DialogTitle>Hapus isu ini?</DialogTitle>
                        <DialogDescription>Isu dipindahkan ke Data Terhapus dan masih bisa dipulihkan Admin.</DialogDescription>
                    </DialogHeader>
                    <p className="text-sm">{hapus?.uraian}</p>
                    <DialogFooter>
                        <Button type="button" variant="outline" onClick={() => setHapus(null)}>
                            Batal
                        </Button>
                        <Button type="button" variant="destructive" onClick={lakukanHapus}>
                            Hapus
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </section>
    );
}

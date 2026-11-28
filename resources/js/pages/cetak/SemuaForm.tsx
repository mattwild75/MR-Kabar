import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectGroup, SelectItem, SelectLabel, SelectTrigger, SelectValue } from '@/components/ui/select';
import UnduhPdfButton from '@/components/ui/unduh-pdf-button';
import AppLayout from '@/layouts/app-layout';
import { Head } from '@inertiajs/react';
import { useMemo, useState } from 'react';

interface FormCetak {
    kode: string;
    judul: string;
    kelompok: string;
    path: string;
    /** wajib: perlu OPD; pemda: tingkat Pemda; opsional: tanpa OPD = tingkat Pemda. */
    opd: 'wajib' | 'pemda' | 'opsional';
}

interface OpdOption {
    id: number;
    nama: string;
}

interface PageProps {
    forms: FormCetak[];
    opdOptions: OpdOption[];
    bolehTanpaOpd: boolean;
    opdId: number | null;
    tahun: number;
}

const TANPA_OPD = 'pemda';

export default function SemuaForm({ forms, opdOptions, bolehTanpaOpd, opdId: opdAwal, tahun: tahunAwal }: PageProps) {
    const [opdId, setOpdId] = useState<number | null>(opdAwal);
    const [tahun, setTahun] = useState<number>(tahunAwal);
    // Tanpa OPD, pratinjau awal jatuh ke form pertama yang memang bisa tampil.
    const [pratinjau, setPratinjau] = useState<string>((forms.find((f) => opdAwal !== null || f.opd !== 'wajib') ?? forms[0])?.kode ?? '');
    const [dicentang, setDicentang] = useState<string[]>([]);

    const kelompok = useMemo(() => {
        const peta = new Map<string, FormCetak[]>();
        forms.forEach((f) => peta.set(f.kelompok, [...(peta.get(f.kelompok) ?? []), f]));
        return [...peta.entries()];
    }, [forms]);

    const dapatDicetak = (f: FormCetak) => f.opd !== 'wajib' || opdId !== null;
    const terpilih = forms.filter((f) => dicentang.includes(f.kode) && dapatDicetak(f));

    const alamat = (f: FormCetak) => {
        const q = new URLSearchParams();
        if (opdId !== null && f.opd !== 'pemda') q.set('opd_id', String(opdId));
        q.set('tahun', String(tahun));
        return `${f.path}?${q.toString()}`;
    };

    const formPratinjau = forms.find((f) => f.kode === pratinjau);
    const unduhHref = (() => {
        const q = new URLSearchParams();
        q.set('opd_id', opdId === null ? '' : String(opdId));
        q.set('tahun', String(tahun));
        q.set('form', terpilih.map((f) => f.kode).join(','));
        return `/cetak/semua-form/pdf?${q.toString()}`;
    })();

    const ubahCentang = (kode: string, nyala: boolean) =>
        setDicentang((lama) => (nyala ? [...new Set([...lama, kode])] : lama.filter((k) => k !== kode)));

    return (
        <AppLayout>
            <Head title="Semua Form Cetak" />
            <div className="space-y-4 p-4">
                <div>
                    <h1 className="text-xl font-semibold tracking-tight md:text-2xl">Semua Form</h1>
                    <p className="text-muted-foreground text-sm">
                        Pratinjau tiap Form Cetak, lalu centang form yang ingin diunduh sebagai satu berkas PDF.
                    </p>
                </div>

                <div className="flex flex-wrap items-end gap-3">
                    <div className="min-w-72 space-y-1">
                        <Label>Form</Label>
                        <Select value={pratinjau} onValueChange={setPratinjau}>
                            <SelectTrigger>
                                <SelectValue placeholder="Pilih form..." />
                            </SelectTrigger>
                            <SelectContent>
                                {kelompok.map(([nama, isi]) => (
                                    <SelectGroup key={nama}>
                                        <SelectLabel>{nama}</SelectLabel>
                                        {isi.map((f) => (
                                            <SelectItem key={f.kode} value={f.kode}>
                                                {f.judul}
                                            </SelectItem>
                                        ))}
                                    </SelectGroup>
                                ))}
                            </SelectContent>
                        </Select>
                    </div>
                    <div className="min-w-64 space-y-1">
                        <Label>OPD / Urusan yang Dinilai</Label>
                        <Select
                            value={opdId === null ? TANPA_OPD : String(opdId)}
                            onValueChange={(v) => setOpdId(v === TANPA_OPD ? null : Number(v))}
                        >
                            <SelectTrigger>
                                <SelectValue placeholder="Pilih OPD..." />
                            </SelectTrigger>
                            <SelectContent>
                                {bolehTanpaOpd && <SelectItem value={TANPA_OPD}>Pemerintah Daerah (tanpa OPD)</SelectItem>}
                                {opdOptions.map((o) => (
                                    <SelectItem key={o.id} value={String(o.id)}>
                                        {o.nama}
                                    </SelectItem>
                                ))}
                            </SelectContent>
                        </Select>
                    </div>
                    <div className="w-32 space-y-1">
                        <Label>Tahun Penilaian</Label>
                        <Input type="number" value={tahun} onChange={(e) => setTahun(Number(e.target.value) || tahun)} />
                    </div>
                    <UnduhPdfButton
                        href={unduhHref}
                        label={terpilih.length ? `Unduh PDF (${terpilih.length} form)` : 'Unduh PDF'}
                        disabled={terpilih.length === 0}
                    />
                </div>

                <div className="rounded-md border p-3">
                    <div className="mb-2 flex flex-wrap items-center justify-between gap-2">
                        <p className="text-sm font-medium">Form yang diunduh</p>
                        <div className="flex gap-2">
                            <Button
                                type="button"
                                variant="outline"
                                size="sm"
                                onClick={() => setDicentang(forms.filter(dapatDicetak).map((f) => f.kode))}
                            >
                                Centang semua
                            </Button>
                            <Button type="button" variant="outline" size="sm" onClick={() => setDicentang([])}>
                                Kosongkan
                            </Button>
                        </div>
                    </div>
                    <div className="grid gap-x-6 gap-y-3 sm:grid-cols-2 xl:grid-cols-4">
                        {kelompok.map(([nama, isi]) => (
                            <fieldset key={nama} className="space-y-1.5">
                                <legend className="text-muted-foreground mb-1 text-xs font-semibold tracking-wide uppercase">{nama}</legend>
                                {isi.map((f) => {
                                    const aktif = dapatDicetak(f);
                                    return (
                                        <label
                                            key={f.kode}
                                            className={`flex items-start gap-2 text-sm ${aktif ? 'cursor-pointer' : 'text-muted-foreground cursor-not-allowed'}`}
                                            title={aktif ? undefined : 'Pilih OPD terlebih dahulu: form ini dicetak per OPD.'}
                                        >
                                            <Checkbox
                                                className="mt-0.5"
                                                checked={aktif && dicentang.includes(f.kode)}
                                                disabled={!aktif}
                                                onCheckedChange={(v) => ubahCentang(f.kode, v === true)}
                                            />
                                            <span>
                                                {f.judul}
                                                {!aktif && <span className="ml-1 text-xs">(perlu OPD)</span>}
                                            </span>
                                        </label>
                                    );
                                })}
                            </fieldset>
                        ))}
                    </div>
                    {terpilih.length > 1 && (
                        <p className="text-muted-foreground mt-3 text-xs">
                            Tiap form disiapkan satu per satu, kira-kira 7 detik per form. Biarkan halaman ini terbuka sampai unduhan dimulai.
                        </p>
                    )}
                </div>

                {formPratinjau && (
                    <div className="overflow-hidden rounded-md border">
                        <div className="bg-muted/40 flex items-center justify-between gap-2 border-b px-3 py-2 text-sm">
                            <span className="font-medium">Pratinjau: {formPratinjau.judul}</span>
                            <a href={alamat(formPratinjau)} className="text-primary text-xs underline-offset-2 hover:underline">
                                Buka halaman form
                            </a>
                        </div>
                        {dapatDicetak(formPratinjau) ? (
                            <iframe
                                key={alamat(formPratinjau)}
                                src={`${alamat(formPratinjau)}&sematan=1`}
                                title={`Pratinjau ${formPratinjau.judul}`}
                                className="h-[80vh] w-full bg-white"
                            />
                        ) : (
                            <p className="text-muted-foreground p-6 text-sm">Form ini dicetak per OPD. Pilih OPD untuk melihat pratinjaunya.</p>
                        )}
                    </div>
                )}
            </div>
        </AppLayout>
    );
}

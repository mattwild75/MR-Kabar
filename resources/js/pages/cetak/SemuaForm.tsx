import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectGroup, SelectItem, SelectLabel, SelectTrigger, SelectValue } from '@/components/ui/select';
import AppLayout from '@/layouts/app-layout';
import { Head } from '@inertiajs/react';
import { FileDown, Loader2 } from 'lucide-react';
import { useMemo, useState } from 'react';
import { toast } from 'sonner';

interface FormCetak {
    kode: string;
    judul: string;
    kelompok: string;
    path: string;
    /** wajib: perlu OPD; pemda: tingkat Pemda; opsional: tanpa OPD = tingkat Pemda. */
    opd: 'wajib' | 'pemda' | 'opsional';
    /** Laporan berperiode: triwulan (Laporan 12, 13) atau semester (Laporan 14). */
    periode: 'triwulan' | 'semester' | null;
    /** Nama parameter periode di halaman cetaknya (Laporan 14 memakai 'periode'). */
    parameterPeriode: string | null;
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
    triwulanOptions: Record<string, string>;
    semesterOptions: Record<string, string>;
}

const TANPA_OPD = 'pemda';

export default function SemuaForm({
    forms,
    opdOptions,
    bolehTanpaOpd,
    opdId: opdAwal,
    tahun: tahunAwal,
    triwulanOptions,
    semesterOptions,
}: PageProps) {
    const [opdId, setOpdId] = useState<number | null>(opdAwal);
    const [tahun, setTahun] = useState<number>(tahunAwal);
    // Tanpa OPD, pratinjau awal jatuh ke form pertama yang memang bisa tampil.
    const [pratinjau, setPratinjau] = useState<string>((forms.find((f) => opdAwal !== null || f.opd !== 'wajib') ?? forms[0])?.kode ?? '');
    const [dicentang, setDicentang] = useState<string[]>([]);
    const [triwulan, setTriwulan] = useState<string>(Object.keys(triwulanOptions)[0] ?? 'I');
    const [semester, setSemester] = useState<string>(Object.keys(semesterOptions)[0] ?? 'S1');
    const [proses, setProses] = useState<{ selesai: number; total: number } | null>(null);

    const kelompok = useMemo(() => {
        const peta = new Map<string, FormCetak[]>();
        forms.forEach((f) => peta.set(f.kelompok, [...(peta.get(f.kelompok) ?? []), f]));
        return [...peta.entries()];
    }, [forms]);

    const dapatDicetak = (f: FormCetak) => f.opd !== 'wajib' || opdId !== null;
    const terpilih = forms.filter((f) => dicentang.includes(f.kode) && dapatDicetak(f));

    const alamat = (f: FormCetak) => {
        const q = new URLSearchParams();
        // opd_id kosong untuk form opsional = tingkat Pemda. Tanpa parameter sama
        // sekali, Laporan 11/12 jatuh ke OPD akun pengguna.
        if (f.opd !== 'pemda') q.set('opd_id', opdId === null ? '' : String(opdId));
        q.set('tahun', String(tahun));
        if (f.parameterPeriode) q.set(f.parameterPeriode, f.periode === 'triwulan' ? triwulan : semester);
        return `${f.path}?${q.toString()}`;
    };

    const formPratinjau = forms.find((f) => f.kode === pratinjau);
    // Form yang dicentang tampil semua, urut seperti daftar; tanpa centangan,
    // satu form dari kotak pilihan Form.
    const daftarPratinjau = dicentang.length > 0 ? forms.filter((f) => dicentang.includes(f.kode)) : formPratinjau ? [formPratinjau] : [];

    /**
     * PDF tiap form diambil satu per satu dari tombol unduh per form yang sudah
     * ada, lalu disatukan di sini. Satu permintaan untuk seluruh form melewati
     * batas waktu server web; per form hanya beberapa detik.
     */
    const unduh = async () => {
        const daftar = terpilih;
        setProses({ selesai: 0, total: daftar.length });
        try {
            const { PDFDocument } = await import('pdf-lib');
            const gabungan = await PDFDocument.create();
            for (const [i, f] of daftar.entries()) {
                const isi = await ambilPdf(alamat(f).replace('?', '/pdf?'), f.judul);
                const asal = await PDFDocument.load(isi);
                const halaman = await gabungan.copyPages(asal, asal.getPageIndices());
                halaman.forEach((h) => gabungan.addPage(h));
                setProses({ selesai: i + 1, total: daftar.length });
            }
            const opd = opdOptions.find((o) => o.id === opdId)?.nama ?? 'Pemda';
            simpan(await gabungan.save(), `Form-Cetak-${opd.replace(/[^\w]+/g, '-')}-${tahun}.pdf`);
        } catch (e) {
            toast.error(e instanceof Error ? e.message : 'Gagal menyiapkan PDF.');
        } finally {
            setProses(null);
        }
    };

    const ubahCentang = (kode: string, nyala: boolean) =>
        setDicentang((lama) => (nyala ? [...new Set([...lama, kode])] : lama.filter((k) => k !== kode)));

    return (
        <AppLayout>
            <Head title="Semua Form Cetak" />
            <div className="space-y-4 p-4">
                <div>
                    <h1 className="text-xl font-semibold tracking-tight md:text-2xl">Semua Form</h1>
                    <p className="text-muted-foreground text-sm">
                        Centang form yang ingin diunduh: semuanya tampil berurutan di pratinjau bawah dan dapat disunting langsung, termasuk penanda
                        tangannya. Tanpa centangan, pratinjau menampilkan form yang dipilih di kotak Form.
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
                    <div className="w-40 space-y-1">
                        <Label>Triwulan (Laporan 12, 13)</Label>
                        <Select value={triwulan} onValueChange={setTriwulan}>
                            <SelectTrigger>
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                {Object.entries(triwulanOptions).map(([k, v]) => (
                                    <SelectItem key={k} value={k}>
                                        {v}
                                    </SelectItem>
                                ))}
                            </SelectContent>
                        </Select>
                    </div>
                    <div className="w-64 space-y-1">
                        <Label>Semester (Laporan 14)</Label>
                        <Select value={semester} onValueChange={setSemester}>
                            <SelectTrigger>
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                {Object.entries(semesterOptions).map(([k, v]) => (
                                    <SelectItem key={k} value={k}>
                                        {v}
                                    </SelectItem>
                                ))}
                            </SelectContent>
                        </Select>
                    </div>
                    <Button onClick={unduh} disabled={terpilih.length === 0 || proses !== null}>
                        {proses ? (
                            <Loader2 className="mr-2 h-4 w-4 animate-spin" aria-hidden="true" />
                        ) : (
                            <FileDown className="mr-2 h-4 w-4" aria-hidden="true" />
                        )}
                        {proses
                            ? `Menyiapkan ${Math.min(proses.selesai + 1, proses.total)} dari ${proses.total}...`
                            : terpilih.length
                              ? `Unduh PDF (${terpilih.length} form)`
                              : 'Unduh PDF'}
                    </Button>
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
                            Tiap form disiapkan satu per satu, beberapa detik per form. Biarkan halaman ini terbuka sampai unduhan dimulai.
                        </p>
                    )}
                </div>

                {daftarPratinjau.map((f) => (
                    <div key={f.kode} className="overflow-hidden rounded-md border">
                        <div className="bg-muted/40 flex items-center justify-between gap-2 border-b px-3 py-2 text-sm">
                            <span className="font-medium">Pratinjau: {f.judul}</span>
                            <a href={alamat(f)} className="text-primary text-xs underline-offset-2 hover:underline">
                                Buka halaman form
                            </a>
                        </div>
                        {dapatDicetak(f) ? (
                            <iframe
                                key={alamat(f)}
                                src={`${alamat(f)}&sematan=1`}
                                title={`Pratinjau ${f.judul}`}
                                loading="lazy"
                                className="h-[80vh] w-full bg-white"
                            />
                        ) : (
                            <p className="text-muted-foreground p-6 text-sm">Form ini dicetak per OPD. Pilih OPD untuk melihat pratinjaunya.</p>
                        )}
                    </div>
                ))}
            </div>
        </AppLayout>
    );
}

/**
 * Ambil PDF satu form. Server hanya mencetak satu PDF pada satu waktu dan
 * menolak dengan 503 bila sedang mencetak untuk orang lain; giliran berikutnya
 * ditunggu sebentar lalu dicoba lagi, tidak langsung dianggap gagal.
 */
async function ambilPdf(url: string, judul: string): Promise<ArrayBuffer> {
    for (let coba = 0; coba < 12; coba++) {
        const res = await fetch(url, { credentials: 'same-origin' });
        if (res.ok) return res.arrayBuffer();
        if (res.status !== 503) throw new Error(`Gagal menyiapkan ${judul} (${res.status}). Coba muat ulang halaman ini.`);
        await new Promise((r) => setTimeout(r, 5000));
    }
    throw new Error(`Server masih sibuk mencetak PDF lain saat menyiapkan ${judul}. Coba lagi sebentar lagi.`);
}

function simpan(isi: Uint8Array, nama: string) {
    const url = URL.createObjectURL(new Blob([isi], { type: 'application/pdf' }));
    const tautan = document.createElement('a');
    tautan.href = url;
    tautan.download = nama;
    document.body.appendChild(tautan);
    tautan.click();
    tautan.remove();
    // Dilepas belakangan: sebagian peramban membatalkan unduhan bila alamatnya dicabut seketika.
    setTimeout(() => URL.revokeObjectURL(url), 10_000);
}

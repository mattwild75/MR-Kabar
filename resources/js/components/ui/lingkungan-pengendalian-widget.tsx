import EmptyState from '@/components/empty-state';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Tooltip, TooltipContent, TooltipProvider, TooltipTrigger } from '@/components/ui/tooltip';
import { Link } from '@inertiajs/react';
import { ArrowRight, CheckCircle2 } from 'lucide-react';
import type { ReactNode } from 'react';

export interface UnsurCee {
    id: number;
    kode: string;
    nama: string;
    /** Jumlah jawaban 1a menurut skala: [Sangat Tidak Setuju, Tidak Setuju, Setuju, Sangat Setuju]. */
    jawaban: [number, number, number, number];
    kelemahan: number;
    memadai: number;
    kurang_memadai: number;
    belum: number;
    rtp_tersusun: number;
}

export interface RingkasanCee {
    opd_total: number;
    total_unsur: number;
    ringkasan: {
        responden: number;
        opd_kuesioner: number;
        persen_setuju: number | null;
        kelemahan: number;
        opd_kelemahan: number;
        unsur_kelemahan: number;
        opd_simpulan_lengkap: number;
        unsur_disimpulkan: number;
        unsur_kurang_memadai: number;
        rtp_tersusun: number;
        rtp_baris: number;
        rtp_terealisasi: number;
    };
    unsur: UnsurCee[];
}

/*
 * Warna diambil dari keluarga lencana CEE yang sudah ada (Memadai hijau
 * zamrud, Kurang Memadai kuning sawo): jawaban setuju searah dengan Memadai.
 * Langkah terang dan gelapnya dipilih terpisah lalu diuji untuk buta warna;
 * pasangan di kedua sisi garis tengah masih di pita peringatan, jadi arti
 * tidak pernah dibawa warna saja: posisi kiri/kanan garis tengah, legenda,
 * angka, dan tooltip ikut membawanya.
 */
const WARNA =
    '[--cee-sts:#b45309] [--cee-ts:#f59e0b] [--cee-s:#10b981] [--cee-ss:#047857] [--cee-memadai:#059669] [--cee-kurang:#f59e0b] ' +
    'dark:[--cee-sts:#f97316] dark:[--cee-ts:#b45309] dark:[--cee-s:#047857] dark:[--cee-ss:#10b981] dark:[--cee-memadai:#10b981] dark:[--cee-kurang:#d97706]';

const SKALA = [
    { label: 'Sangat Tidak Setuju', warna: 'var(--cee-sts)' },
    { label: 'Tidak Setuju', warna: 'var(--cee-ts)' },
    { label: 'Setuju', warna: 'var(--cee-s)' },
    { label: 'Sangat Setuju', warna: 'var(--cee-ss)' },
] as const;

const persen = (n: number, total: number) => (total > 0 ? Math.round((n / total) * 100) : 0);

function Kotak({ warna, kosong = false }: { warna?: string; kosong?: boolean }) {
    return (
        <span
            aria-hidden
            className={`inline-block h-2.5 w-2.5 shrink-0 rounded-[3px] ${kosong ? 'bg-muted ring-foreground/30 ring-1 ring-inset' : ''}`}
            style={warna ? { background: warna } : undefined}
        />
    );
}

function BilahKemajuan({ nilai, maks, label }: { nilai: number; maks: number; label: string }) {
    const p = persen(nilai, maks);
    return (
        <div className="bg-muted mt-3 h-1.5 w-full overflow-hidden rounded-full" role="progressbar" aria-valuenow={p} aria-valuemin={0} aria-valuemax={100} aria-label={label}>
            <div className="bg-foreground/70 h-full rounded-full transition-[width]" style={{ width: `${p}%` }} />
        </div>
    );
}

/** Satu langkah CEE (1a-1d). Urutannya memang tahapan, jadi kodenya ikut tampil. */
function Langkah({ kode, judul, nilai, satuan, keterangan, kemajuan, href }: {
    kode: string;
    judul: string;
    nilai: ReactNode;
    satuan: string;
    keterangan: ReactNode;
    kemajuan?: { nilai: number; maks: number };
    href: string;
}) {
    return (
        <Link
            href={href}
            className="group hover:bg-muted/40 focus-visible:ring-ring flex flex-col rounded-lg border p-4 transition-colors focus-visible:ring-2 focus-visible:outline-none"
        >
            <div className="flex items-center justify-between gap-2">
                <p className="text-muted-foreground flex items-center gap-2 text-xs font-medium tracking-wide uppercase">
                    <span className="bg-muted text-foreground rounded px-1.5 py-0.5 font-mono text-[11px] normal-case">{kode}</span>
                    {judul}
                </p>
                <ArrowRight className="text-muted-foreground h-3.5 w-3.5 opacity-0 transition-opacity group-hover:opacity-100" aria-hidden />
            </div>
            <p className="mt-2 flex items-baseline gap-1.5">
                <span className="text-2xl font-semibold tracking-tight tabular-nums">{nilai}</span>
                <span className="text-muted-foreground text-sm">{satuan}</span>
            </p>
            <p className="text-muted-foreground mt-0.5 text-xs leading-relaxed">{keterangan}</p>
            {kemajuan && <BilahKemajuan nilai={kemajuan.nilai} maks={kemajuan.maks} label={`${judul}: ${kemajuan.nilai} dari ${kemajuan.maks}`} />}
        </Link>
    );
}

/**
 * Skala bersama bilah jawaban: bagian terbesar satu sisi di antara semua
 * unsur, dibulatkan ke atas per 10%. Semua baris memakai skala yang sama
 * supaya panjangnya tetap dapat dibandingkan antarunsur, tanpa membuang
 * separuh lebar kolom untuk rentang yang tidak pernah terisi.
 */
function skalaBersama(unsur: UnsurCee[]): number {
    const terbesar = Math.max(
        0,
        ...unsur.map(({ jawaban: [sts, ts, s, ss] }) => {
            const total = sts + ts + s + ss;
            return total > 0 ? Math.max(sts + ts, s + ss) / total : 0;
        }),
    );
    return Math.min(1, Math.max(0.1, Math.ceil(terbesar * 10) / 10));
}

/** Bilah menyebar jawaban 1a: tidak setuju ke kiri garis tengah, setuju ke kanan. */
function BilahJawaban({ jawaban, skala }: { jawaban: UnsurCee['jawaban']; skala: number }) {
    const total = jawaban.reduce((a, b) => a + b, 0);
    if (total === 0) {
        return <span className="text-muted-foreground text-xs">Belum ada jawaban</span>;
    }
    const [sts, ts, s, ss] = jawaban;
    const setuju = persen(s + ss, total);
    const ruas = (n: number, warna: string, sisi: 'kiri' | 'kanan', ujung: boolean) =>
        n > 0 ? (
            <span
                className={`h-full ${ujung ? (sisi === 'kiri' ? 'rounded-l-[4px]' : 'rounded-r-[4px]') : ''}`}
                style={{ width: `${(n / total / skala) * 100}%`, background: warna }}
            />
        ) : null;

    return (
        <Tooltip>
            <TooltipTrigger asChild>
                <button type="button" className="focus-visible:ring-ring flex w-full items-center gap-3 rounded-sm py-1.5 focus-visible:ring-2 focus-visible:outline-none">
                    <span className="relative flex h-3 flex-1" aria-hidden>
                        <span className="flex h-full w-1/2 flex-row-reverse gap-[2px] pr-[2px]">
                            {ruas(ts, SKALA[1].warna, 'kiri', sts === 0)}
                            {ruas(sts, SKALA[0].warna, 'kiri', true)}
                        </span>
                        <span className="flex h-full w-1/2 gap-[2px] pl-[2px]">
                            {ruas(s, SKALA[2].warna, 'kanan', ss === 0)}
                            {ruas(ss, SKALA[3].warna, 'kanan', true)}
                        </span>
                        <span className="bg-foreground/45 absolute inset-y-[-3px] left-1/2 w-px -translate-x-1/2" />
                    </span>
                    <span className="w-[5.5rem] shrink-0 text-right text-xs whitespace-nowrap tabular-nums">
                        <span className="text-foreground font-medium">{setuju}%</span> <span className="text-muted-foreground">setuju</span>
                    </span>
                </button>
            </TooltipTrigger>
            <TooltipContent side="top" className="text-xs">
                <p className="mb-1 font-medium">{total} jawaban kuesioner</p>
                <ul className="space-y-0.5">
                    {SKALA.map((sk, i) => (
                        <li key={sk.label} className="flex items-center gap-2">
                            <Kotak warna={sk.warna} />
                            <span className="flex-1">{sk.label}</span>
                            <span className="tabular-nums">
                                {jawaban[i]} ({persen(jawaban[i], total)}%)
                            </span>
                        </li>
                    ))}
                </ul>
            </TooltipContent>
        </Tooltip>
    );
}

/** Simpulan 1c per unsur, lintas OPD: bagian yang belum disimpulkan dibiarkan sebagai jalur kosong. */
function BilahSimpulan({ u, opdTotal }: { u: UnsurCee; opdTotal: number }) {
    return (
        <Tooltip>
            <TooltipTrigger asChild>
                <button type="button" className="focus-visible:ring-ring w-full space-y-1 rounded-sm py-1 text-left focus-visible:ring-2 focus-visible:outline-none">
                    <span className="bg-muted flex h-2.5 w-full gap-[2px] overflow-hidden rounded-[4px]" aria-hidden>
                        {u.memadai > 0 && <span className="h-full" style={{ width: `${(u.memadai / opdTotal) * 100}%`, background: 'var(--cee-memadai)' }} />}
                        {u.kurang_memadai > 0 && (
                            <span className="h-full" style={{ width: `${(u.kurang_memadai / opdTotal) * 100}%`, background: 'var(--cee-kurang)' }} />
                        )}
                    </span>
                    <span className="text-muted-foreground flex items-center gap-1.5 text-[11px] tabular-nums">
                        <Kotak warna="var(--cee-memadai)" />
                        <span className="text-foreground">{u.memadai}</span>
                        <Kotak warna="var(--cee-kurang)" />
                        <span className="text-foreground">{u.kurang_memadai}</span>
                        <span className="ml-auto">{u.belum} belum</span>
                    </span>
                </button>
            </TooltipTrigger>
            <TooltipContent side="top" className="text-xs">
                <p className="mb-1 font-medium">Simpulan 1c dari {opdTotal} OPD</p>
                <p>Memadai: {u.memadai} OPD</p>
                <p>Kurang Memadai: {u.kurang_memadai} OPD</p>
                <p>Belum disimpulkan: {u.belum} OPD</p>
            </TooltipContent>
        </Tooltip>
    );
}

function LencanaSimpulan({ u }: { u: UnsurCee }) {
    if (u.memadai > 0) return <Badge className="border-transparent bg-emerald-600 text-white hover:bg-emerald-600">Memadai</Badge>;
    if (u.kurang_memadai > 0) return <Badge className="border-transparent bg-amber-500 text-white hover:bg-amber-500">Kurang Memadai</Badge>;
    return <Badge variant="outline">Belum disimpulkan</Badge>;
}

function SelRtp({ u, satuOpd }: { u: UnsurCee; satuOpd: boolean }) {
    if (u.kurang_memadai === 0) {
        return <span className="text-muted-foreground text-xs">{satuOpd && u.memadai > 0 ? 'Tidak perlu' : '–'}</span>;
    }
    const lengkap = u.rtp_tersusun >= u.kurang_memadai;
    if (satuOpd) {
        return lengkap ? (
            <span className="inline-flex items-center gap-1 text-xs font-medium text-emerald-700 dark:text-emerald-400">
                <CheckCircle2 className="h-3.5 w-3.5" aria-hidden />
                Ada RTP
            </span>
        ) : (
            <span className="text-xs font-medium text-amber-700 dark:text-amber-400">Belum ada RTP</span>
        );
    }
    return (
        <span className="inline-flex items-center gap-1 text-xs tabular-nums">
            {lengkap ? (
                <CheckCircle2 className="h-3.5 w-3.5 text-emerald-600 dark:text-emerald-400" aria-label="Semua sudah ber-RTP" />
            ) : (
                <span className="inline-block h-3.5 w-3.5" aria-hidden />
            )}
            <span className="text-foreground font-medium">{u.rtp_tersusun}</span>
            <span className="text-muted-foreground">/ {u.kurang_memadai} OPD</span>
        </span>
    );
}

/**
 * Widget dasbor CEE (Form 1a-1d) untuk tahun dan lingkup OPD terpilih.
 *
 * Atas: empat langkah CEE dengan angka pengisiannya, masing-masing membuka
 * formnya. Bawah: satu baris per unsur lingkungan pengendalian, supaya unsur
 * yang lemah langsung terlihat: sebaran jawaban kuesioner (1a), jumlah
 * kelemahan dokumen (1b), simpulan (1c), dan RTP atas unsur yang Kurang
 * Memadai (1d). Lingkup Semua OPD menghitung OPD; lingkup satu OPD
 * menampilkan status unsurnya sendiri.
 */
export default function LingkunganPengendalianWidget({ data, opdId, tahun }: { data: RingkasanCee; opdId: number | null; tahun: number }) {
    const r = data.ringkasan;
    const satuOpd = opdId !== null;
    const kueri = satuOpd ? `?opd_id=${opdId}&tahun=${tahun}` : `?tahun=${tahun}`;
    const kosong = r.responden === 0 && r.kelemahan === 0 && r.unsur_disimpulkan === 0 && r.rtp_baris === 0;
    const skala = skalaBersama(data.unsur);

    const keteranganRtp =
        r.unsur_kurang_memadai === 0
            ? r.unsur_disimpulkan === 0
                ? 'Menunggu simpulan 1c'
                : 'Tidak ada unsur Kurang Memadai'
            : r.rtp_baris > 0
              ? `${r.rtp_terealisasi} dari ${r.rtp_baris} RTP sudah terealisasi`
              : 'Belum ada RTP yang disusun';

    return (
        <Card className={WARNA}>
            <CardHeader className="flex flex-row flex-wrap items-start justify-between gap-2 space-y-0">
                <div>
                    <CardTitle className="text-base">Evaluasi Lingkungan Pengendalian (CEE)</CardTitle>
                    <p className="text-muted-foreground mt-1 text-xs">
                        Form 1a sampai 1d · {satuOpd ? 'OPD terpilih' : `Semua OPD (${data.opd_total})`} · Tahun {tahun}
                    </p>
                </div>
                <Link
                    href={`/cee/1a${kueri}`}
                    className="text-muted-foreground hover:text-foreground inline-flex items-center gap-1 text-xs font-medium underline-offset-4 hover:underline"
                >
                    Buka CEE <ArrowRight className="h-3.5 w-3.5" aria-hidden />
                </Link>
            </CardHeader>
            <CardContent className="space-y-5">
                <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    <Langkah
                        kode="1a"
                        judul="Kuesioner"
                        nilai={r.responden}
                        satuan="responden"
                        keterangan={
                            satuOpd
                                ? r.persen_setuju === null
                                    ? 'Belum ada jawaban'
                                    : `${r.persen_setuju}% jawaban setuju atau sangat setuju`
                                : `${r.opd_kuesioner} dari ${data.opd_total} OPD sudah mengisi`
                        }
                        kemajuan={satuOpd ? undefined : { nilai: r.opd_kuesioner, maks: data.opd_total }}
                        href={`/cee/1a${kueri}`}
                    />
                    <Langkah
                        kode="1b"
                        judul="Kelemahan Dokumen"
                        nilai={r.kelemahan}
                        satuan="kelemahan"
                        keterangan={
                            r.kelemahan === 0
                                ? 'Belum ada kelemahan tercatat'
                                : satuOpd
                                  ? `Pada ${r.unsur_kelemahan} dari ${data.total_unsur} unsur`
                                  : `Tercatat di ${r.opd_kelemahan} OPD`
                        }
                        href={`/cee/1b${kueri}`}
                    />
                    <Langkah
                        kode="1c"
                        judul="Simpulan"
                        nilai={
                            satuOpd ? (
                                <>
                                    {r.unsur_disimpulkan}
                                    <span className="text-muted-foreground text-base font-normal">/{data.total_unsur}</span>
                                </>
                            ) : (
                                <>
                                    {r.opd_simpulan_lengkap}
                                    <span className="text-muted-foreground text-base font-normal">/{data.opd_total}</span>
                                </>
                            )
                        }
                        satuan={satuOpd ? 'unsur disimpulkan' : 'OPD lengkap'}
                        keterangan={`${r.unsur_kurang_memadai} simpulan unsur Kurang Memadai`}
                        kemajuan={
                            satuOpd
                                ? { nilai: r.unsur_disimpulkan, maks: data.total_unsur }
                                : { nilai: r.opd_simpulan_lengkap, maks: data.opd_total }
                        }
                        href={`/cee/1c${kueri}`}
                    />
                    <Langkah
                        kode="1d"
                        judul="RTP atas CEE"
                        nilai={
                            r.unsur_kurang_memadai === 0 ? (
                                '–'
                            ) : (
                                <>
                                    {r.rtp_tersusun}
                                    <span className="text-muted-foreground text-base font-normal">/{r.unsur_kurang_memadai}</span>
                                </>
                            )
                        }
                        satuan="unsur ber-RTP"
                        keterangan={keteranganRtp}
                        kemajuan={r.unsur_kurang_memadai > 0 ? { nilai: r.rtp_tersusun, maks: r.unsur_kurang_memadai } : undefined}
                        href={`/cee/1d${kueri}`}
                    />
                </div>

                {kosong ? (
                    <EmptyState
                        size="sm"
                        title={`Belum ada isian CEE untuk tahun ${tahun}`}
                        description="Rincian per unsur muncul begitu kuesioner 1a mulai diisi atau simpulan 1c disusun."
                    />
                ) : (
                    <TooltipProvider delayDuration={150}>
                        <div className="text-muted-foreground flex flex-wrap items-center gap-x-5 gap-y-2 text-xs">
                            <span className="flex flex-wrap items-center gap-x-3 gap-y-1">
                                <span className="text-foreground font-medium">Jawaban 1a</span>
                                {SKALA.map((sk) => (
                                    <span key={sk.label} className="inline-flex items-center gap-1.5">
                                        <Kotak warna={sk.warna} />
                                        {sk.label}
                                    </span>
                                ))}
                            </span>
                            <span className="flex flex-wrap items-center gap-x-3 gap-y-1">
                                <span className="text-foreground font-medium">Simpulan 1c</span>
                                <span className="inline-flex items-center gap-1.5">
                                    <Kotak warna="var(--cee-memadai)" />
                                    Memadai
                                </span>
                                <span className="inline-flex items-center gap-1.5">
                                    <Kotak warna="var(--cee-kurang)" />
                                    Kurang Memadai
                                </span>
                                {!satuOpd && (
                                    <span className="inline-flex items-center gap-1.5">
                                        <Kotak kosong />
                                        Belum disimpulkan
                                    </span>
                                )}
                            </span>
                        </div>

                        <div className="overflow-x-auto">
                            <table className="w-full min-w-[760px] text-sm">
                                <caption className="sr-only">Rincian CEE per unsur lingkungan pengendalian, tahun {tahun}</caption>
                                <thead>
                                    <tr className="text-muted-foreground text-left text-xs">
                                        <th scope="col" className="w-[31%] pb-2 font-medium">
                                            Unsur
                                        </th>
                                        <th scope="col" className="w-[31%] pb-2 font-medium">
                                            Jawaban kuesioner (1a)
                                        </th>
                                        <th scope="col" className="w-[10%] pb-2 text-right font-medium">
                                            Kelemahan (1b)
                                        </th>
                                        <th scope="col" className="w-[17%] pb-2 pl-6 font-medium">
                                            Simpulan (1c)
                                        </th>
                                        <th scope="col" className="w-[11%] pb-2 font-medium">
                                            RTP (1d)
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {data.unsur.map((u) => (
                                        <tr key={u.id} className="border-t align-middle">
                                            <th scope="row" className="py-2 pr-4 text-left font-normal">
                                                <span className="text-muted-foreground mr-2 font-mono text-xs">{u.kode}</span>
                                                {u.nama}
                                            </th>
                                            <td className="py-2 pr-4">
                                                <BilahJawaban jawaban={u.jawaban} skala={skala} />
                                            </td>
                                            <td className={`py-2 text-right tabular-nums ${u.kelemahan === 0 ? 'text-muted-foreground' : 'font-medium'}`}>
                                                {u.kelemahan}
                                            </td>
                                            <td className="py-2 pr-6 pl-6">{satuOpd ? <LencanaSimpulan u={u} /> : <BilahSimpulan u={u} opdTotal={data.opd_total} />}</td>
                                            <td className="py-2">
                                                <SelRtp u={u} satuOpd={satuOpd} />
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </TooltipProvider>
                )}
            </CardContent>
        </Card>
    );
}

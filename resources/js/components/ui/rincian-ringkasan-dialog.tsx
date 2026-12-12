import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import {
    ArrowDownRight,
    ArrowUpRight,
    CheckCircle2,
    ChevronDown,
    ChevronRight,
    ClipboardList,
    Clock,
    Minus,
    MinusCircle,
    Search,
    ShieldCheck,
    AlertTriangle,
    XCircle,
} from 'lucide-react';
import { useState, type ReactNode } from 'react';

/**
 * Panel rincian empat kartu Ringkasan di Dashboard (12 Desember 2026).
 *
 * Tiap kartu menjawab satu pertanyaan ("berapa"); panelnya menjawab
 * pertanyaan berikutnya: dari mana angka itu, siapa yang belum, dan ke mana
 * harus pergi untuk melengkapinya. Pola tandanya sama dengan widget Progres
 * Tahapan per UPR — centang hijau untuk yang sudah, silang kuning untuk yang
 * belum, panah untuk membuka tempat isiannya — dan setiap tautan terbuka di
 * tab baru supaya Dashboard tetap di tempatnya.
 *
 * Datanya dari prop `rincianRingkasan` (DasborService::buildRincianRingkasan),
 * yang dihitung dari baris yang sama dengan angka kartunya, sehingga jumlah
 * di panel selalu cocok dengan kartu.
 */

export type JenisRincian = 'total' | 'prioritas' | 'rtp' | 'kepatuhan';

// Sama dengan warna badge respon di components/ui/rtp-category-text.tsx.
export const WARNA_RESPON: Record<string, string> = {
    Avoid: '#dc2626',
    Abate: '#2563eb',
    Mitigate: '#f59e0b',
    'Share/Transfer': '#9333ea',
    Accept: '#64748b',
    'Belum dikategorikan': '#94a3b8',
    'Belum ada RTP': '#78716c',
};

interface LevelRisiko {
    label: string;
    skala_min: number;
    skala_max: number;
    warna_class: string;
}

interface RingkasanAngka {
    total_risiko: number;
    risiko_prioritas: number;
    rtp_tersusun: number;
    rtp_dibutuhkan: number;
    opd_patuh: number;
    total_opd_wajib: number;
}

interface PembandingAngka {
    tahun: number;
    total_risiko: number;
    risiko_prioritas: number;
}

export interface RisikoPrioritasRinci {
    id: number;
    tipe: string;
    /** Label pada Form Cetak: untuk Strategis Pemda berisi nama Pemda, bukan OPD. */
    opd_nama: string;
    /** Perangkat daerah penyusun (akun PIC), dasar pengelompokan per perangkat daerah. */
    opd_penyusun: string;
    kode_risiko: string | null;
    uraian_risiko: string;
    skala_risiko: number;
    skala_target: number | null;
    /** null = target belum ditetapkan. */
    target_dalam_selera: boolean | null;
    rtp_terisi: boolean;
    /** Respon AAMSA yang tertulis di RTP-nya. */
    respon: string[];
    /** RTP-nya sudah punya isian Form 8-9 tahun ini. */
    dipantau: boolean;
    url: string;
}

export interface KepatuhanRinci {
    opd_id: number;
    opd_nama: string;
    status: 'lengkap' | 'sebagian' | 'belum' | 'n/a';
    monitoring_terisi: number;
    pencatatan_terisi: number;
    risiko: number;
    url_monitoring: string;
    url_pencatatan: string;
}

export interface RincianRingkasan {
    total: {
        tingkat: { tingkat: string; jumlah: number; tahun_lalu: number | null; url: string }[];
        level: { label: string; warna_class: string; jumlah: number }[];
        belum_dianalisis: number;
        opd: { opd_id: number | null; opd_nama: string; jumlah: number; prioritas: number; belum_dianalisis: number; url: string }[];
        opd_belum: { opd_id: number; opd_nama: string; url: string }[];
        url: string;
    };
    prioritas: { ambang: number; risiko: RisikoPrioritasRinci[] };
    kepatuhan: KepatuhanRinci[];
}

interface Props {
    jenis: JenisRincian | null;
    onClose: () => void;
    data: RincianRingkasan;
    ringkasan: RingkasanAngka;
    pembanding: PembandingAngka | null;
    riskLevels: LevelRisiko[];
    tahun: number;
    opdId: number | null;
    /** "seluruh OPD" atau nama OPD yang sedang dilihat. */
    lingkup: string;
}

type Nada = 'baik' | 'perhatian' | 'bahaya' | 'netral' | 'redup';

const WARNA_ANGKA: Record<Nada, string> = {
    baik: 'text-emerald-600 dark:text-emerald-400',
    perhatian: 'text-amber-600 dark:text-amber-400',
    bahaya: 'text-red-600 dark:text-red-400',
    netral: 'text-foreground',
    redup: 'text-muted-foreground',
};

const WARNA_TANDA: Record<Nada, string> = {
    baik: 'border-emerald-500/30 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300',
    perhatian: 'border-amber-500/30 bg-amber-500/10 text-amber-700 dark:text-amber-300',
    bahaya: 'border-red-500/30 bg-red-500/10 text-red-700 dark:text-red-300',
    netral: 'border-border text-foreground',
    redup: 'border-border text-muted-foreground',
};

// Warna ikon judul panel sama dengan ikon kartunya di Dashboard.
const WARNA_IKON: Record<JenisRincian, string> = {
    total: 'bg-sky-500/12 text-sky-600 dark:text-sky-400',
    prioritas: 'bg-orange-500/12 text-orange-600 dark:text-orange-400',
    rtp: 'bg-emerald-500/12 text-emerald-600 dark:text-emerald-400',
    kepatuhan: 'bg-violet-500/12 text-violet-600 dark:text-violet-400',
};

const STATUS_KEPATUHAN = {
    lengkap: { label: 'Lengkap', icon: CheckCircle2, nada: 'baik', warnaIkon: 'text-emerald-500' },
    sebagian: { label: 'Sebagian', icon: Clock, nada: 'perhatian', warnaIkon: 'text-amber-500' },
    belum: { label: 'Belum lapor', icon: XCircle, nada: 'bahaya', warnaIkon: 'text-red-500' },
    'n/a': { label: 'Belum wajib', icon: MinusCircle, nada: 'redup', warnaIkon: 'text-muted-foreground' },
} as const;

function levelUntuk(skala: number, riskLevels: LevelRisiko[]): LevelRisiko | undefined {
    return riskLevels.find((l) => skala >= l.skala_min && skala <= l.skala_max);
}

function persen(bagian: number, keseluruhan: number): number {
    return keseluruhan > 0 ? Math.round((bagian / keseluruhan) * 100) : 0;
}

function cocok(teks: string, cari: string): boolean {
    const q = cari.trim().toLowerCase();
    return q === '' || teks.toLowerCase().includes(q);
}

/**
 * Risiko prioritas dikelompokkan per perangkat daerah PENYUSUN, sama dengan panel
 * Total dan Kepatuhan. Risiko Strategis Pemda masuk ke OPD yang menyusunnya, bukan
 * ke label "Pemerintah Kabupaten", supaya jumlah per OPD sama di semua panel.
 */
function perOpd(risiko: RisikoPrioritasRinci[]) {
    const peta = new Map<string, { nama: string; jumlah: number; sudah: number }>();
    for (const r of risiko) {
        const g = peta.get(r.opd_penyusun) ?? { nama: r.opd_penyusun, jumlah: 0, sudah: 0 };
        g.jumlah++;
        if (r.rtp_terisi) g.sudah++;
        peta.set(r.opd_penyusun, g);
    }
    return [...peta.values()];
}

// ── Bagian-bagian yang dipakai keempat panel ─────────────────────────────

function Kerangka({
    jenis,
    icon,
    label,
    judul,
    sisipan,
    keterangan,
    caraHitung,
    aksi,
    children,
}: {
    jenis: JenisRincian;
    icon: ReactNode;
    label: string;
    judul: ReactNode;
    sisipan?: ReactNode;
    keterangan: ReactNode;
    caraHitung: ReactNode;
    aksi: { label: string; url: string };
    children: ReactNode;
}) {
    return (
        <>
            <DialogHeader className="border-b px-6 pt-6 pb-4 text-left">
                <div className="flex items-start gap-3 pr-6">
                    <span className={`flex h-10 w-10 shrink-0 items-center justify-center rounded-lg ${WARNA_IKON[jenis]} [&>svg]:h-5 [&>svg]:w-5`}>
                        {icon}
                    </span>
                    <div className="min-w-0 space-y-1">
                        <p className="text-muted-foreground text-xs font-medium tracking-wide uppercase">{label}</p>
                        <DialogTitle className="text-lg leading-snug font-semibold text-balance">{judul}</DialogTitle>
                        {sisipan}
                        <DialogDescription className="text-xs leading-relaxed">{keterangan}</DialogDescription>
                    </div>
                </div>
            </DialogHeader>
            <div className="min-h-0 flex-1 space-y-6 overflow-y-auto px-6 py-5">{children}</div>
            <div className="bg-muted/40 flex flex-col gap-3 border-t px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                <p className="text-muted-foreground max-w-prose text-xs leading-relaxed">
                    <span className="text-foreground font-medium">Cara menghitung: </span>
                    {caraHitung}
                </p>
                <a
                    href={aksi.url}
                    target="_blank"
                    rel="noreferrer"
                    className="bg-primary text-primary-foreground hover:bg-primary/90 focus-visible:ring-ring inline-flex shrink-0 items-center justify-center gap-1.5 rounded-md px-4 py-2 text-sm font-medium focus-visible:ring-2 focus-visible:outline-none"
                >
                    {aksi.label} <ChevronRight className="h-4 w-4" />
                </a>
            </div>
        </>
    );
}

function Bagian({ judul, keterangan, children }: { judul: ReactNode; keterangan?: ReactNode; children: ReactNode }) {
    return (
        <section className="space-y-2.5">
            <div>
                <h3 className="text-sm font-semibold">{judul}</h3>
                {keterangan && <p className="text-muted-foreground mt-0.5 text-xs leading-relaxed">{keterangan}</p>}
            </div>
            {children}
        </section>
    );
}

/** Angka kecil di baris ringkasan panel; bila diberi `href`, membuka tempat datanya. */
function Petak({
    label,
    nilai,
    catatan,
    nada = 'netral',
    penanda,
    href,
}: {
    label: string;
    nilai: ReactNode;
    catatan?: ReactNode;
    nada?: Nada;
    /** Kelas warna kotak kecil di depan label (warna level risiko). */
    penanda?: string;
    href?: string;
}) {
    const isi = (
        <>
            <p className="text-muted-foreground flex items-center gap-1.5 pr-4 text-xs">
                {penanda && <span aria-hidden className={`inline-block h-2.5 w-2.5 shrink-0 rounded-sm ${penanda}`} />}
                <span className="truncate">{label}</span>
            </p>
            <p className={`mt-1 text-2xl font-semibold tabular-nums ${WARNA_ANGKA[nada]}`}>{nilai}</p>
            {catatan && <div className="text-muted-foreground mt-0.5 text-xs">{catatan}</div>}
        </>
    );
    if (!href) {
        return <div className="rounded-lg border px-3 py-2.5">{isi}</div>;
    }
    return (
        <a
            href={href}
            target="_blank"
            rel="noreferrer"
            className="hover:bg-muted group relative block rounded-lg border px-3 py-2.5 transition-colors motion-reduce:transition-none"
        >
            {isi}
            <ChevronRight className="text-muted-foreground group-hover:text-foreground absolute top-2.5 right-2 h-3.5 w-3.5" />
        </a>
    );
}

/** Selisih terhadap tahun lalu, warnanya mengikuti apakah naik itu kabar baik. */
function Selisih({ sekarang, lalu, tahunLalu, turunBaik = false }: { sekarang: number; lalu: number; tahunLalu: number; turunBaik?: boolean }) {
    const selisih = sekarang - lalu;
    const naik = selisih > 0;
    const baik = selisih === 0 ? null : turunBaik ? !naik : naik;
    const warna = baik === null ? 'text-muted-foreground' : baik ? WARNA_ANGKA.baik : 'text-orange-600 dark:text-orange-400';
    return (
        <span className={`inline-flex items-center gap-0.5 text-xs font-medium tabular-nums ${warna}`}>
            {selisih === 0 ? <Minus className="h-3 w-3" /> : naik ? <ArrowUpRight className="h-3 w-3" /> : <ArrowDownRight className="h-3 w-3" />}
            {selisih === 0 ? 'sama' : `${naik ? '+' : ''}${selisih}`}
            <span className="text-muted-foreground font-normal">
                {' '}
                vs {tahunLalu} ({lalu})
            </span>
        </span>
    );
}

function Tanda({ nada, icon, children }: { nada: Nada; icon?: ReactNode; children: ReactNode }) {
    return (
        <span
            className={`inline-flex items-center gap-1 rounded-full border px-2 py-0.5 text-[11px] leading-4 font-medium ${WARNA_TANDA[nada]} [&>svg]:h-3 [&>svg]:w-3`}
        >
            {icon}
            {children}
        </span>
    );
}

function BatangKemajuan({ nilai, warna, label }: { nilai: number; warna: string; label: string }) {
    return (
        <div
            className="bg-muted h-2 w-full overflow-hidden rounded-full"
            role="progressbar"
            aria-label={label}
            aria-valuenow={nilai}
            aria-valuemin={0}
            aria-valuemax={100}
        >
            <div className={`h-full rounded-full ${warna}`} style={{ width: `${nilai}%` }} />
        </div>
    );
}

function KotakCari({ nilai, onUbah, petunjuk }: { nilai: string; onUbah: (v: string) => void; petunjuk: string }) {
    return (
        <div className="relative">
            <Search className="text-muted-foreground pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2" />
            <Input value={nilai} onChange={(e) => onUbah(e.target.value)} placeholder={petunjuk} aria-label={petunjuk} className="h-9 pl-9" />
        </div>
    );
}

/** Daftar yang hanya menampilkan sebagian dulu, dengan tombol untuk membuka semuanya. */
function DaftarRingkas({ item, jumlahAwal, kelas = 'space-y-1' }: { item: ReactNode[]; jumlahAwal: number; kelas?: string }) {
    const [semua, setSemua] = useState(false);
    const tampil = semua ? item : item.slice(0, jumlahAwal);
    return (
        <div>
            {tampil.length > 0 && <div className={kelas}>{tampil}</div>}
            {item.length > jumlahAwal && (
                <button
                    type="button"
                    onClick={() => setSemua(!semua)}
                    aria-expanded={semua}
                    className="text-muted-foreground hover:text-foreground mt-2 inline-flex items-center gap-1 text-xs font-medium"
                >
                    <ChevronDown className={`h-3.5 w-3.5 transition-transform motion-reduce:transition-none ${semua ? 'rotate-180' : ''}`} />
                    {semua ? 'Tampilkan lebih sedikit' : `Tampilkan semua (${item.length})`}
                </button>
            )}
        </div>
    );
}

/** Satu risiko prioritas: skala berwarna level, uraian, asal, tanda status; klik membuka barisnya. */
function BarisRisiko({ r, riskLevels, children }: { r: RisikoPrioritasRinci; riskLevels: LevelRisiko[]; children?: ReactNode }) {
    const level = levelUntuk(r.skala_risiko, riskLevels);
    const pemilik = r.opd_penyusun && r.opd_penyusun !== r.opd_nama ? `${r.opd_nama}, disusun ${r.opd_penyusun}` : r.opd_nama;
    return (
        <a
            href={r.url}
            target="_blank"
            rel="noreferrer"
            className="hover:bg-muted group flex items-start gap-3 rounded-md border px-3 py-2.5 transition-colors motion-reduce:transition-none"
        >
            <span
                title={level ? `Skala Risiko ${r.skala_risiko} — ${level.label}` : `Skala Risiko ${r.skala_risiko}`}
                className={`mt-0.5 flex h-7 min-w-7 shrink-0 items-center justify-center rounded-md px-1 text-xs font-semibold tabular-nums ${level?.warna_class ?? 'bg-muted text-muted-foreground'}`}
            >
                <span className="sr-only">Skala Risiko </span>
                {r.skala_risiko}
            </span>
            <div className="min-w-0 flex-1">
                <p className="line-clamp-2 text-sm">{r.uraian_risiko}</p>
                <p className="text-muted-foreground mt-0.5 text-xs">{[r.kode_risiko, pemilik, r.tipe].filter(Boolean).join(' · ')}</p>
                {children && <div className="mt-1.5 flex flex-wrap gap-1.5">{children}</div>}
            </div>
            <ChevronRight className="text-muted-foreground group-hover:text-foreground mt-1 h-4 w-4 shrink-0" />
        </a>
    );
}

function Kosong({ children }: { children: ReactNode }) {
    return <p className="text-muted-foreground rounded-lg border border-dashed px-4 py-6 text-center text-sm">{children}</p>;
}

// ── Panel 1: Total Risiko Teridentifikasi ────────────────────────────────

function PanelTotal({ data, ringkasan, pembanding, tahun, lingkup }: Props) {
    const t = data.total;
    const total = ringkasan.total_risiko;
    const segmen = [
        ...t.level.filter((l) => l.jumlah > 0).map((l) => ({ label: l.label, jumlah: l.jumlah, kelas: l.warna_class })),
        ...(t.belum_dianalisis > 0 ? [{ label: 'Belum dianalisis', jumlah: t.belum_dianalisis, kelas: 'bg-muted-foreground/30' }] : []),
    ];
    const terbanyak = Math.max(1, ...t.opd.map((o) => o.jumlah));

    return (
        <Kerangka
            jenis="total"
            icon={<ClipboardList />}
            label="Total Risiko Teridentifikasi"
            judul={`${total} risiko teridentifikasi`}
            sisipan={pembanding && <Selisih sekarang={total} lalu={pembanding.total_risiko} tahunLalu={pembanding.tahun} />}
            keterangan={`Tahun ${tahun} · ${lingkup}. Gabungan risiko Strategis Pemda (IRS Pemda), Strategis OPD (IRS PD), dan Operasional OPD (IRO PD).`}
            caraHitung={`setiap baris IRS Pemda, IRS PD, dan IRO PD tahun ${tahun} yang uraian risikonya terisi dihitung satu risiko. Perangkat daerah dihitung menurut akun penyusunnya.`}
            aksi={{ label: 'Buka Data Risiko (IRS dan IRO)', url: t.url }}
        >
            <Bagian judul="Per tingkatan risiko" keterangan="Klik salah satu untuk membuka tabelnya pada tahun ini.">
                <div className="grid gap-2 sm:grid-cols-3">
                    {t.tingkat.map((x) => (
                        <Petak
                            key={x.tingkat}
                            href={x.url}
                            label={x.tingkat}
                            nilai={x.jumlah}
                            catatan={
                                pembanding && x.tahun_lalu !== null ? (
                                    <Selisih sekarang={x.jumlah} lalu={x.tahun_lalu} tahunLalu={pembanding.tahun} />
                                ) : undefined
                            }
                        />
                    ))}
                </div>
            </Bagian>

            {total > 0 && (
                <Bagian judul="Per level risiko" keterangan="Level dibaca dari Skala Risiko hasil analisis, sama dengan warna Peta Risiko.">
                    <div
                        role="img"
                        aria-label={segmen.map((s) => `${s.label} ${s.jumlah}`).join(', ')}
                        className="flex h-3 w-full gap-[2px] overflow-hidden rounded-full"
                    >
                        {segmen.map((s) => (
                            <div
                                key={s.label}
                                title={`${s.label}: ${s.jumlah}`}
                                className={`h-full ${s.kelas}`}
                                style={{ width: `${(s.jumlah / total) * 100}%` }}
                            />
                        ))}
                    </div>
                    <div className="flex flex-wrap gap-x-4 gap-y-1.5">
                        {segmen.map((s) => (
                            <span key={s.label} className="inline-flex items-center gap-1.5 text-xs">
                                <span aria-hidden className={`h-2.5 w-2.5 rounded-sm ${s.kelas}`} />
                                <span className="text-muted-foreground">{s.label}</span>
                                <span className="font-semibold tabular-nums">{s.jumlah}</span>
                            </span>
                        ))}
                    </div>
                    {t.belum_dianalisis > 0 && (
                        <p className="text-xs leading-relaxed text-amber-700 dark:text-amber-300">
                            {t.belum_dianalisis} risiko belum punya Skala Risiko. Lengkapi Skala Dampak dan Kemungkinan lewat tabel kriteria supaya
                            risikonya masuk Peta Risiko dan dapat dinilai prioritasnya.
                        </p>
                    )}
                </Bagian>
            )}

            {/* Satu perangkat daerah saja (PIC, atau saringan OPD): barisnya sama dengan
                tombol Buka Data Risiko di bawah, jadi tidak ditampilkan. */}
            {t.opd.length > 1 && (
                <Bagian
                    judul={`Per perangkat daerah (${t.opd.length})`}
                    keterangan="Klik untuk membuka risiko perangkat daerah itu di Data Risiko (IRS dan IRO)."
                >
                    <DaftarRingkas
                        jumlahAwal={8}
                        item={t.opd.map((o) => (
                            <a
                                key={o.opd_id ?? 'tanpa-opd'}
                                href={o.url}
                                target="_blank"
                                rel="noreferrer"
                                className="hover:bg-muted group block rounded-md px-2 py-1.5 transition-colors motion-reduce:transition-none"
                            >
                                <div className="flex items-center gap-3 text-sm">
                                    <span className="min-w-0 flex-1 truncate font-medium">{o.opd_nama}</span>
                                    {o.belum_dianalisis > 0 && (
                                        <span className="hidden text-xs text-amber-700 sm:inline dark:text-amber-300">{o.belum_dianalisis} belum dianalisis</span>
                                    )}
                                    {o.prioritas > 0 && <span className="text-xs text-orange-700 dark:text-orange-300">{o.prioritas} prioritas</span>}
                                    <span className="w-8 text-right font-semibold tabular-nums">{o.jumlah}</span>
                                    <ChevronRight className="text-muted-foreground group-hover:text-foreground h-3.5 w-3.5 shrink-0" />
                                </div>
                                <div className="bg-muted mt-1 h-1.5 w-full overflow-hidden rounded-full">
                                    <div className="h-full rounded-full bg-sky-500" style={{ width: `${(o.jumlah / terbanyak) * 100}%` }} />
                                </div>
                            </a>
                        ))}
                    />
                </Bagian>
            )}
            {t.opd.length === 0 && <Kosong>Belum ada risiko teridentifikasi pada tahun {tahun}.</Kosong>}

            {t.opd_belum.length > 0 && (
                <Bagian
                    judul={`Belum mengidentifikasi risiko (${t.opd_belum.length} OPD)`}
                    keterangan={`Belum punya satu pun risiko pada tahun ${tahun}. Klik untuk mulai mengisi IRS PD perangkat daerah itu.`}
                >
                    <DaftarRingkas
                        jumlahAwal={6}
                        kelas="grid gap-1 sm:grid-cols-2"
                        item={t.opd_belum.map((o) => (
                            <a
                                key={o.opd_id}
                                href={o.url}
                                target="_blank"
                                rel="noreferrer"
                                className="hover:bg-muted group flex items-center gap-2 rounded-md px-2 py-1.5 text-sm transition-colors motion-reduce:transition-none"
                            >
                                <XCircle className="h-4 w-4 shrink-0 text-amber-500" />
                                <span className="min-w-0 flex-1 truncate">{o.opd_nama}</span>
                                <ChevronRight className="text-muted-foreground group-hover:text-foreground h-3.5 w-3.5 shrink-0" />
                            </a>
                        ))}
                    />
                </Bagian>
            )}
        </Kerangka>
    );
}

// ── Panel 2: Risiko Prioritas ────────────────────────────────────────────

function PanelPrioritas({ data, ringkasan, pembanding, riskLevels, tahun, opdId, lingkup }: Props) {
    const { ambang, risiko } = data.prioritas;
    const [cari, setCari] = useState('');
    const perLevel = riskLevels
        .filter((l) => l.skala_max >= ambang)
        .map((l) => ({ ...l, jumlah: risiko.filter((r) => r.skala_risiko >= l.skala_min && r.skala_risiko <= l.skala_max).length }));
    const tanpaRtp = risiko.filter((r) => !r.rtp_terisi).length;
    // "Belum aman" = target masih di luar selera ATAU belum ditetapkan; catatan
    // petaknya menyebut keduanya terpisah supaya angkanya terbaca asalnya.
    const targetDiLuar = risiko.filter((r) => r.target_dalam_selera === false).length;
    const targetKosong = risiko.filter((r) => r.skala_target === null).length;
    const targetBelumAman = targetDiLuar + targetKosong;
    const catatanTarget =
        targetBelumAman === 0
            ? 'semua di dalam selera'
            : [targetDiLuar > 0 && `${targetDiLuar} di luar selera`, targetKosong > 0 && `${targetKosong} belum ditetapkan`]
                  .filter(Boolean)
                  .join(', ');
    const sebaran = perOpd(risiko).sort((a, b) => b.jumlah - a.jumlah || a.nama.localeCompare(b.nama));
    const terbanyak = Math.max(1, ...sebaran.map((o) => o.jumlah));
    const tersaring = risiko.filter((r) => cocok(`${r.uraian_risiko} ${r.opd_nama} ${r.opd_penyusun} ${r.kode_risiko ?? ''} ${r.tipe}`, cari));
    const saringOpd = opdId ? `&opd_id=${opdId}` : '';

    return (
        <Kerangka
            jenis="prioritas"
            icon={<AlertTriangle />}
            label="Risiko Prioritas"
            judul={`${ringkasan.risiko_prioritas} risiko prioritas`}
            sisipan={pembanding && <Selisih sekarang={ringkasan.risiko_prioritas} lalu={pembanding.risiko_prioritas} tahunLalu={pembanding.tahun} turunBaik />}
            keterangan={`Tahun ${tahun} · ${lingkup}. Risiko dengan Skala Risiko ${ambang} ke atas berada di luar Selera Risiko dan wajib punya Rencana Tindak Pengendalian.`}
            caraHitung={`Risiko Prioritas adalah risiko dengan Skala Risiko ${ambang} ke atas, yaitu level yang ditandai melampaui Selera Risiko di Keterangan Pendukung, bagian Level Risiko. Skala Risiko Target diisi pada Form Input Risiko.`}
            aksi={{ label: 'Cetak Form 5', url: `/cetak/risiko/5?tahun=${tahun}${saringOpd}` }}
        >
            {risiko.length === 0 ? (
                <Kosong>
                    Belum ada risiko dengan Skala Risiko {ambang} ke atas pada tahun {tahun}.
                </Kosong>
            ) : (
                <>
                    <div className="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        {perLevel.map((l) => (
                            <Petak key={l.label} label={l.label} penanda={l.warna_class} nilai={l.jumlah} catatan={`skala ${l.skala_min}–${l.skala_max}`} />
                        ))}
                        <Petak
                            label="Belum punya RTP"
                            nilai={tanpaRtp}
                            nada={tanpaRtp > 0 ? 'bahaya' : 'baik'}
                            catatan={tanpaRtp > 0 ? 'wajib disusun' : 'semua sudah'}
                        />
                        <Petak
                            label="Target belum aman"
                            nilai={targetBelumAman}
                            nada={targetBelumAman > 0 ? 'perhatian' : 'baik'}
                            catatan={catatanTarget}
                        />
                    </div>

                    {sebaran.length > 1 && (
                        <Bagian
                            judul={`Sebaran per perangkat daerah (${sebaran.length})`}
                            keterangan="Risiko Strategis Pemda dihitung pada perangkat daerah penyusunnya."
                        >
                            <DaftarRingkas
                                jumlahAwal={6}
                                item={sebaran.map((o) => (
                                    <div key={o.nama} className="px-2 py-1">
                                        <div className="flex items-center gap-3 text-sm">
                                            <span className="min-w-0 flex-1 truncate">{o.nama}</span>
                                            {o.jumlah - o.sudah > 0 && (
                                                <span className="text-xs text-red-700 dark:text-red-300">{o.jumlah - o.sudah} tanpa RTP</span>
                                            )}
                                            <span className="w-8 text-right font-semibold tabular-nums">{o.jumlah}</span>
                                        </div>
                                        <div className="bg-muted mt-1 h-1.5 w-full overflow-hidden rounded-full">
                                            <div className="h-full rounded-full bg-orange-500" style={{ width: `${(o.jumlah / terbanyak) * 100}%` }} />
                                        </div>
                                    </div>
                                ))}
                            />
                        </Bagian>
                    )}

                    <Bagian
                        judul="Daftar risiko prioritas"
                        keterangan="Diurutkan dari Skala Risiko tertinggi. Klik untuk membuka barisnya di Form Input Risiko."
                    >
                        {risiko.length > 6 && <KotakCari nilai={cari} onUbah={setCari} petunjuk="Cari uraian, kode, atau perangkat daerah" />}
                        <div className="space-y-2">
                            {tersaring.map((r) => (
                                <BarisRisiko key={`${r.tipe}-${r.id}`} r={r} riskLevels={riskLevels}>
                                    {r.rtp_terisi ? (
                                        <Tanda nada="baik" icon={<CheckCircle2 />}>
                                            RTP tersusun
                                        </Tanda>
                                    ) : (
                                        <Tanda nada="bahaya" icon={<XCircle />}>
                                            Belum ada RTP
                                        </Tanda>
                                    )}
                                    {r.skala_target === null ? (
                                        <Tanda nada="redup">Target belum ditetapkan</Tanda>
                                    ) : r.target_dalam_selera ? (
                                        <Tanda nada="baik">Target {r.skala_target}, di dalam selera</Tanda>
                                    ) : (
                                        <Tanda nada="perhatian">Target {r.skala_target}, masih di luar selera</Tanda>
                                    )}
                                </BarisRisiko>
                            ))}
                            {tersaring.length === 0 && <Kosong>Tidak ada risiko yang cocok dengan pencarian.</Kosong>}
                        </div>
                    </Bagian>
                </>
            )}
        </Kerangka>
    );
}

// ── Panel 3: RTP Selesai Disusun ─────────────────────────────────────────

function PanelRtp({ data, ringkasan, riskLevels, tahun, opdId, lingkup }: Props) {
    const risiko = data.prioritas.risiko;
    const [cari, setCari] = useState('');
    const belum = risiko.filter((r) => !r.rtp_terisi);
    const sudah = risiko.filter((r) => r.rtp_terisi);
    const dipantau = sudah.filter((r) => r.dipantau).length;
    const nilai = persen(ringkasan.rtp_tersusun, ringkasan.rtp_dibutuhkan);
    const sebaran = perOpd(risiko).sort((a, b) => b.jumlah - b.sudah - (a.jumlah - a.sudah) || a.nama.localeCompare(b.nama));
    const sudahTersaring = sudah.filter((r) => cocok(`${r.uraian_risiko} ${r.opd_nama} ${r.opd_penyusun} ${r.kode_risiko ?? ''} ${r.respon.join(' ')}`, cari));
    const saringOpd = opdId ? `&opd_id=${opdId}` : '';

    return (
        <Kerangka
            jenis="rtp"
            icon={<ShieldCheck />}
            label="RTP Selesai Disusun"
            judul={
                ringkasan.rtp_dibutuhkan > 0
                    ? `${ringkasan.rtp_tersusun} dari ${ringkasan.rtp_dibutuhkan} risiko prioritas sudah punya RTP`
                    : 'Belum ada RTP yang wajib disusun'
            }
            keterangan={`Tahun ${tahun} · ${lingkup}. Setiap risiko prioritas wajib punya Rencana Tindak Pengendalian, lalu dipantau pelaksanaannya di Form 8-9.`}
            caraHitung={`RTP dihitung tersusun bila kolom Rencana Tindak Pengendalian pada baris risiko prioritas sudah terisi. "Dipantau" berarti RTP itu sudah punya isian Form 8-9 tahun ${tahun}.`}
            aksi={{ label: 'Cetak Form 7', url: `/cetak/risiko/7?tahun=${tahun}${saringOpd}` }}
        >
            {risiko.length === 0 ? (
                <Kosong>Belum ada risiko prioritas pada tahun {tahun}, jadi belum ada RTP yang wajib disusun.</Kosong>
            ) : (
                <>
                    <div className="space-y-1.5">
                        <div className="flex items-baseline justify-between text-xs">
                            <span className="text-muted-foreground">Kemajuan penyusunan RTP</span>
                            <span className="font-semibold tabular-nums">{nilai}%</span>
                        </div>
                        <BatangKemajuan nilai={nilai} warna={nilai >= 100 ? 'bg-emerald-500' : 'bg-amber-500'} label="Kemajuan penyusunan RTP" />
                    </div>

                    <div className="grid grid-cols-1 gap-2 sm:grid-cols-3">
                        <Petak label="Sudah punya RTP" nilai={sudah.length} nada="baik" />
                        <Petak
                            label="Belum punya RTP"
                            nilai={belum.length}
                            nada={belum.length > 0 ? 'bahaya' : 'baik'}
                            catatan={belum.length > 0 ? 'perlu disusun' : 'tidak ada'}
                        />
                        <Petak
                            label="Sudah dipantau (Form 8-9)"
                            nilai={dipantau}
                            nada={sudah.length === 0 ? 'netral' : dipantau < sudah.length ? 'perhatian' : 'baik'}
                            catatan={`dari ${sudah.length} RTP tersusun`}
                        />
                    </div>

                    {belum.length > 0 ? (
                        <Bagian
                            judul={`Perlu disusun RTP-nya (${belum.length})`}
                            keterangan="Diurutkan dari Skala Risiko tertinggi. Klik untuk membuka barisnya, lalu isi kolom Rencana Tindak Pengendalian."
                        >
                            <div className="space-y-2">
                                {belum.map((r) => (
                                    <BarisRisiko key={`${r.tipe}-${r.id}`} r={r} riskLevels={riskLevels}>
                                        <Tanda nada="bahaya" icon={<XCircle />}>
                                            Belum ada RTP
                                        </Tanda>
                                    </BarisRisiko>
                                ))}
                            </div>
                        </Bagian>
                    ) : (
                        <div className="flex items-start gap-3 rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-4 py-3">
                            <CheckCircle2 className="mt-0.5 h-5 w-5 shrink-0 text-emerald-600 dark:text-emerald-400" />
                            <div className="text-sm">
                                <p className="font-medium text-emerald-800 dark:text-emerald-200">Semua risiko prioritas sudah punya RTP.</p>
                                <p className="text-muted-foreground mt-0.5 text-xs">
                                    Langkah berikutnya: pantau pelaksanaannya di Form 8-9. Sudah dipantau {dipantau} dari {sudah.length} RTP.{' '}
                                    <a
                                        href={`/monitoring-evaluasi/8-9?tahun=${tahun}${saringOpd}`}
                                        target="_blank"
                                        rel="noreferrer"
                                        className="text-foreground font-medium underline underline-offset-2"
                                    >
                                        Buka Form 8-9
                                    </a>
                                </p>
                            </div>
                        </div>
                    )}

                    {sebaran.length > 1 && (
                        <Bagian judul={`Per perangkat daerah (${sebaran.length})`} keterangan="Yang masih punya risiko prioritas tanpa RTP ditaruh paling atas. Risiko Strategis Pemda dihitung pada perangkat daerah penyusunnya.">
                            <DaftarRingkas
                                jumlahAwal={6}
                                item={sebaran.map((o) => {
                                    const p = persen(o.sudah, o.jumlah);
                                    return (
                                        <div key={o.nama} className="px-2 py-1">
                                            <div className="flex items-center gap-3 text-sm">
                                                <span className="min-w-0 flex-1 truncate">{o.nama}</span>
                                                <span className="text-muted-foreground text-xs tabular-nums">
                                                    {o.sudah}/{o.jumlah}
                                                </span>
                                            </div>
                                            <div className="mt-1">
                                                <BatangKemajuan nilai={p} warna={p >= 100 ? 'bg-emerald-500' : 'bg-amber-500'} label={`RTP ${o.nama}`} />
                                            </div>
                                        </div>
                                    );
                                })}
                            />
                        </Bagian>
                    )}

                    {sudah.length > 0 && (
                        <Bagian
                            judul={`Sudah punya RTP (${sudah.length})`}
                            keterangan="Respon risiko dibaca dari isian RTP (Avoid, Abate, Mitigate, Share/Transfer, Accept)."
                        >
                            {sudah.length > 6 && <KotakCari nilai={cari} onUbah={setCari} petunjuk="Cari uraian, perangkat daerah, atau respon" />}
                            <div className="space-y-2">
                                {sudahTersaring.map((r) => (
                                    <BarisRisiko key={`${r.tipe}-${r.id}`} r={r} riskLevels={riskLevels}>
                                        {r.respon.length > 0 ? (
                                            r.respon.map((x) => (
                                                <Tanda key={x} nada="netral">
                                                    <span
                                                        aria-hidden
                                                        className="inline-block h-2 w-2 rounded-full"
                                                        style={{ background: WARNA_RESPON[x] ?? WARNA_RESPON['Belum dikategorikan'] }}
                                                    />
                                                    {x}
                                                </Tanda>
                                            ))
                                        ) : (
                                            <Tanda nada="redup">Respon belum dikategorikan</Tanda>
                                        )}
                                        {r.dipantau ? (
                                            <Tanda nada="baik" icon={<CheckCircle2 />}>
                                                Dipantau di Form 8-9
                                            </Tanda>
                                        ) : (
                                            <Tanda nada="redup" icon={<Clock />}>
                                                Belum dipantau
                                            </Tanda>
                                        )}
                                    </BarisRisiko>
                                ))}
                                {sudahTersaring.length === 0 && <Kosong>Tidak ada risiko yang cocok dengan pencarian.</Kosong>}
                            </div>
                        </Bagian>
                    )}
                </>
            )}
        </Kerangka>
    );
}

// ── Panel 4: Kepatuhan Pelaporan ─────────────────────────────────────────

function TautanForm({ href, terisi, label }: { href: string; terisi: number; label: string }) {
    return (
        <a
            href={href}
            target="_blank"
            rel="noreferrer"
            className="hover:bg-muted group flex items-center gap-2 rounded-md px-2 py-1.5 text-sm transition-colors motion-reduce:transition-none"
        >
            {terisi > 0 ? <CheckCircle2 className="h-4 w-4 shrink-0 text-emerald-500" /> : <XCircle className="h-4 w-4 shrink-0 text-amber-500" />}
            <span className="min-w-0 flex-1">{label}</span>
            <span className="text-muted-foreground text-xs tabular-nums">{terisi} isian</span>
            <ChevronRight className="text-muted-foreground group-hover:text-foreground h-3.5 w-3.5 shrink-0" />
        </a>
    );
}

function PanelKepatuhan({ data, ringkasan, tahun, opdId, lingkup }: Props) {
    const [cari, setCari] = useState('');
    const wajib = data.kepatuhan.filter((k) => k.status !== 'n/a');
    const belumWajib = data.kepatuhan.filter((k) => k.status === 'n/a');
    const hitung = (s: KepatuhanRinci['status']) => wajib.filter((k) => k.status === s).length;
    const nilai = persen(ringkasan.opd_patuh, ringkasan.total_opd_wajib);
    const tersaring = wajib.filter((k) => cocok(k.opd_nama, cari));
    const saringOpd = opdId ? `&opd_id=${opdId}` : '';

    return (
        <Kerangka
            jenis="kepatuhan"
            icon={<CheckCircle2 />}
            label="Kepatuhan Pelaporan"
            judul={
                ringkasan.total_opd_wajib > 0
                    ? `${ringkasan.opd_patuh} dari ${ringkasan.total_opd_wajib} OPD wajib sudah lengkap melapor`
                    : 'Belum ada OPD yang wajib melapor'
            }
            keterangan={
                `Tahun ${tahun} · ${lingkup}. Yang wajib melapor Form 8-9 (monitoring RTP) dan Form 10 (pencatatan kejadian) adalah OPD ` +
                `yang sudah punya risiko teridentifikasi tahun ini.` +
                (belumWajib.length > 0 ? ` ${belumWajib.length} OPD lain belum punya risiko, jadi belum dihitung.` : '')
            }
            caraHitung={`Lengkap berarti sudah ada minimal satu isian Form 8-9 dan minimal satu isian Form 10 pada tahun ${tahun}. Sebagian berarti baru salah satunya, dan Belum lapor berarti keduanya masih kosong.`}
            aksi={{ label: 'Buka Form 8-9', url: `/monitoring-evaluasi/8-9?tahun=${tahun}${saringOpd}` }}
        >
            <div className="grid grid-cols-2 gap-2 sm:grid-cols-4">
                <Petak label="Lengkap" nilai={hitung('lengkap')} nada="baik" />
                <Petak label="Sebagian" nilai={hitung('sebagian')} nada={hitung('sebagian') > 0 ? 'perhatian' : 'netral'} />
                <Petak label="Belum lapor" nilai={hitung('belum')} nada={hitung('belum') > 0 ? 'bahaya' : 'netral'} />
                <Petak label="Belum wajib" nilai={belumWajib.length} nada="redup" catatan="belum ada risiko" />
            </div>

            {ringkasan.total_opd_wajib > 0 && (
                <div className="space-y-1.5">
                    <div className="flex items-baseline justify-between text-xs">
                        <span className="text-muted-foreground">OPD wajib yang sudah lengkap</span>
                        <span className="font-semibold tabular-nums">{nilai}%</span>
                    </div>
                    <BatangKemajuan nilai={nilai} warna="bg-violet-500" label="OPD wajib yang sudah lengkap melapor" />
                </div>
            )}

            {wajib.length > 0 ? (
                <Bagian
                    judul={`OPD wajib melapor (${wajib.length})`}
                    keterangan="Yang perlu ditindaklanjuti ditaruh paling atas. Klik formulirnya untuk membuka isian OPD itu pada tahun ini."
                >
                    {wajib.length > 6 && <KotakCari nilai={cari} onUbah={setCari} petunjuk="Cari perangkat daerah" />}
                    <div className="space-y-2">
                        {tersaring.map((k) => {
                            const s = STATUS_KEPATUHAN[k.status];
                            const Ikon = s.icon;
                            return (
                                <div key={k.opd_id} className="rounded-lg border p-3">
                                    <div className="flex items-center gap-2">
                                        <Ikon className={`h-4 w-4 shrink-0 ${s.warnaIkon}`} />
                                        <p className="min-w-0 flex-1 truncate text-sm font-medium">{k.opd_nama}</p>
                                        <Tanda nada={s.nada}>{s.label}</Tanda>
                                    </div>
                                    <p className="text-muted-foreground mt-0.5 pl-6 text-xs">{k.risiko} risiko teridentifikasi</p>
                                    <div className="mt-1.5 grid gap-0.5 pl-4 sm:grid-cols-2">
                                        <TautanForm href={k.url_monitoring} terisi={k.monitoring_terisi} label="Monitoring RTP (Form 8-9)" />
                                        <TautanForm href={k.url_pencatatan} terisi={k.pencatatan_terisi} label="Pencatatan Kejadian (Form 10)" />
                                    </div>
                                </div>
                            );
                        })}
                        {tersaring.length === 0 && <Kosong>Tidak ada perangkat daerah yang cocok dengan pencarian.</Kosong>}
                    </div>
                </Bagian>
            ) : (
                <Kosong>Belum ada OPD yang punya risiko teridentifikasi pada tahun {tahun}, jadi belum ada yang wajib melapor.</Kosong>
            )}

            {belumWajib.length > 0 && (
                <Bagian
                    judul={`Belum wajib melapor (${belumWajib.length} OPD)`}
                    keterangan="Belum punya risiko teridentifikasi tahun ini. Mereka mulai dihitung begitu risiko pertamanya diisi."
                >
                    <DaftarRingkas
                        jumlahAwal={0}
                        kelas="grid gap-1 sm:grid-cols-2"
                        item={belumWajib.map((k) => (
                            <p key={k.opd_id} className="text-muted-foreground flex items-center gap-2 px-2 py-1 text-sm">
                                <MinusCircle className="h-4 w-4 shrink-0" />
                                <span className="min-w-0 truncate">{k.opd_nama}</span>
                            </p>
                        ))}
                    />
                </Bagian>
            )}
        </Kerangka>
    );
}

export default function RincianRingkasanDialog(props: Props) {
    const { jenis, onClose } = props;
    // Isi panel dipertahankan selama animasi menutup, supaya dialog tidak
    // sempat kosong sebelum hilang.
    const [terakhir, setTerakhir] = useState<JenisRincian | null>(jenis);
    if (jenis !== null && jenis !== terakhir) {
        setTerakhir(jenis);
    }
    const tampil = jenis ?? terakhir;

    return (
        <Dialog open={jenis !== null} onOpenChange={(o) => !o && onClose()}>
            <DialogContent
                className="flex max-h-[90vh] flex-col gap-0 p-0 outline-none sm:max-w-3xl"
                // Fokus awal ke panel itu sendiri, bukan ke elemen pertama yang
                // bisa difokus: pada panel Kepatuhan itu kotak pencarian, yang
                // lalu menyala seperti tanda galat dan memunculkan papan ketik
                // di ponsel. Pembaca layar tetap dibawa masuk ke panel.
                onOpenAutoFocus={(e) => {
                    e.preventDefault();
                    (e.currentTarget as HTMLElement | null)?.focus();
                }}
            >
                {tampil === 'total' && <PanelTotal {...props} />}
                {tampil === 'prioritas' && <PanelPrioritas {...props} />}
                {tampil === 'rtp' && <PanelRtp {...props} />}
                {tampil === 'kepatuhan' && <PanelKepatuhan {...props} />}
            </DialogContent>
        </Dialog>
    );
}

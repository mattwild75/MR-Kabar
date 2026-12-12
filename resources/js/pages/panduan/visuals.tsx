import { usePage } from '@inertiajs/react';
import { ArrowDown, ArrowRight } from 'lucide-react';
import type { ReactNode } from 'react';

/**
 * Komponen visual reusable untuk halaman /panduan (bagan alur, tabel,
 * diagram pohon, timeline, dsb) — dipisah dari sections.tsx supaya konten
 * teks & komponen visual tidak bercampur dalam satu file raksasa. Semua
 * dibangun HTML/CSS/Tailwind murni (tanpa library chart/diagram baru)
 * supaya ringan dan otomatis ikut tema dark/light aplikasi.
 */

// ─── Flow horizontal (mis. 3 tingkat risiko, 5 respon risiko) ──────────────
interface FlowBoxItem {
    label: string;
    desc?: string;
    tone?: 'default' | 'accent' | 'muted';
}

const toneClass = (tone: FlowBoxItem['tone']) => {
    switch (tone) {
        case 'accent':
            return 'border-sky-500/50 bg-sky-500/10';
        case 'muted':
            return 'border-border bg-muted/40';
        default:
            return 'border-border bg-card';
    }
};

export function FlowHorizontal({ items }: { items: FlowBoxItem[] }) {
    return (
        <div className="not-prose my-3 flex flex-col items-stretch gap-2 overflow-x-auto sm:flex-row sm:items-center">
            {items.map((item, i) => (
                <div key={i} className="flex items-center gap-2">
                    <div className={`min-w-[9rem] flex-1 rounded-lg border p-3 text-center ${toneClass(item.tone)}`}>
                        <p className="text-foreground text-sm font-semibold">{item.label}</p>
                        {item.desc && <p className="text-muted-foreground mt-0.5 text-xs">{item.desc}</p>}
                    </div>
                    {i < items.length - 1 && <ArrowRight className="text-muted-foreground hidden h-5 w-5 shrink-0 sm:block" />}
                    {i < items.length - 1 && <ArrowDown className="text-muted-foreground h-5 w-5 shrink-0 self-center sm:hidden" />}
                </div>
            ))}
        </div>
    );
}

// ─── Flow vertikal bernomor (mis. 5 tahap proses, langkah tata cara) ───────
interface FlowStepItem {
    title: string;
    desc: ReactNode;
}

export function FlowVertical({ items }: { items: FlowStepItem[] }) {
    return (
        <div className="not-prose my-3 space-y-0">
            {items.map((item, i) => (
                <div key={i} className="flex gap-3">
                    <div className="flex flex-col items-center">
                        <div className="bg-primary text-primary-foreground flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-sm font-bold">
                            {i + 1}
                        </div>
                        {i < items.length - 1 && <div className="bg-border my-1 w-px flex-1" />}
                    </div>
                    <div className={`min-w-0 flex-1 ${i < items.length - 1 ? 'pb-4' : ''}`}>
                        <p className="text-foreground font-semibold">{item.title}</p>
                        <div className="text-muted-foreground mt-0.5 text-sm">{item.desc}</div>
                    </div>
                </div>
            ))}
        </div>
    );
}

// ─── Diagram pohon/hierarki (mis. peta menu, struktur KRS→IRS) ─────────────
interface TreeNode {
    label: string;
    desc?: string;
    children?: TreeNode[];
}

function TreeNodeView({ node, depth = 0 }: { node: TreeNode; depth?: number }) {
    return (
        <div className={depth > 0 ? 'border-border ml-4 border-l border-dashed pl-4' : ''}>
            <div className="border-border bg-card my-1 inline-block rounded-md border px-3 py-1.5">
                <p className="text-foreground text-sm font-medium">{node.label}</p>
                {node.desc && <p className="text-muted-foreground text-xs">{node.desc}</p>}
            </div>
            {node.children && node.children.length > 0 && (
                <div>
                    {node.children.map((child, i) => (
                        <TreeNodeView key={i} node={child} depth={depth + 1} />
                    ))}
                </div>
            )}
        </div>
    );
}

export function TreeDiagram({ root }: { root: TreeNode }) {
    return (
        <div className="not-prose bg-muted/20 my-3 overflow-x-auto rounded-lg border p-3">
            <TreeNodeView node={root} />
        </div>
    );
}

// ─── Struktur organisasi berjenjang (mis. UPR, Three Lines of Defense) ─────
interface OrgLevel {
    label: string;
    items: string[];
    tone?: FlowBoxItem['tone'];
}

export function OrgChart({ levels }: { levels: OrgLevel[] }) {
    return (
        <div className="not-prose my-3 space-y-2">
            {levels.map((level, i) => (
                <div key={i}>
                    <div className="flex items-center gap-2">
                        <span className="text-muted-foreground shrink-0 text-xs font-semibold tracking-wide uppercase">{level.label}</span>
                        <div className="bg-border h-px flex-1" />
                    </div>
                    <div className="mt-1.5 flex flex-wrap gap-2">
                        {level.items.map((item, j) => (
                            <div key={j} className={`rounded-md border px-3 py-1.5 text-sm ${toneClass(level.tone)}`}>
                                {item}
                            </div>
                        ))}
                    </div>
                    {i < levels.length - 1 && (
                        <div className="mt-2 flex justify-center">
                            <ArrowDown className="text-muted-foreground h-4 w-4" />
                        </div>
                    )}
                </div>
            ))}
        </div>
    );
}

// ─── Timeline siklus (mis. siklus tahunan RPJMD/Renstra/Renja) ─────────────
interface TimelineItem {
    period: string;
    label: string;
    desc?: string;
}

export function Timeline({ items }: { items: TimelineItem[] }) {
    return (
        <div className="not-prose my-3 space-y-3">
            {items.map((item, i) => (
                <div key={i} className="flex gap-3">
                    <div className="text-primary w-20 shrink-0 text-right text-xs font-semibold">{item.period}</div>
                    <div className="relative flex flex-col items-center">
                        <div className="border-primary bg-background h-3 w-3 shrink-0 rounded-full border-2" />
                        {i < items.length - 1 && <div className="bg-border w-px flex-1" />}
                    </div>
                    <div className={`min-w-0 flex-1 ${i < items.length - 1 ? 'pb-3' : ''}`}>
                        <p className="text-foreground text-sm font-medium">{item.label}</p>
                        {item.desc && <p className="text-muted-foreground text-xs">{item.desc}</p>}
                    </div>
                </div>
            ))}
        </div>
    );
}

// ─── Tabel sederhana dgn header (mis. struktur kode risiko, respon risiko) ─
interface SimpleTableProps {
    headers: string[];
    rows: ReactNode[][];
}

export function SimpleTable({ headers, rows }: SimpleTableProps) {
    return (
        <div className="not-prose my-3 overflow-x-auto rounded-lg border">
            <table className="w-full border-collapse text-sm">
                <thead>
                    <tr className="bg-muted/50">
                        {headers.map((h, i) => (
                            <th key={i} className="text-foreground border-b px-3 py-2 text-left font-semibold">
                                {h}
                            </th>
                        ))}
                    </tr>
                </thead>
                <tbody>
                    {rows.map((row, i) => (
                        <tr key={i} className={i % 2 === 1 ? 'bg-muted/20' : ''}>
                            {row.map((cell, j) => (
                                <td key={j} className="text-muted-foreground border-b px-3 py-2 align-top last:border-b-0">
                                    {cell}
                                </td>
                            ))}
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}

// ─── Badge kecil berwarna (mis. label kode RSP/RSO/ROO) ────────────────────
export function ColorBadge({
    children,
    color,
}: {
    children: ReactNode;
    color: 'red' | 'amber' | 'emerald' | 'sky' | 'orange' | 'yellow' | 'cyan' | 'indigo' | 'lime' | 'rose' | 'teal' | 'fuchsia';
}) {
    const map = {
        red: 'bg-red-500/15 text-red-600 dark:text-red-400',
        amber: 'bg-amber-500/15 text-amber-600 dark:text-amber-400',
        emerald: 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400',
        sky: 'bg-sky-500/15 text-sky-600 dark:text-sky-400',
        orange: 'bg-orange-500/15 text-orange-600 dark:text-orange-400',
        yellow: 'bg-yellow-400/20 text-yellow-700 dark:text-yellow-400',
        // Empat warna berikut ditambahkan agar tabel "Kolom Sebab 7M+1E" di
        // Panduan (sections.tsx) benar-benar merepresentasikan warna badge asli
        // yang dipakai Form Cetak 10 (lihat PENYEBAB_5M_BADGE_CLASS di
        // components/ui/penyebab-category-text.tsx) — sebelumnya ColorBadge
        // hanya py 6 warna sehingga 8 kategori 7M+1E terpaksa dipetakan ke
        // warna yang salah/berulang (mis. Machine & Method sama2 "sky").
        cyan: 'bg-cyan-500/15 text-cyan-600 dark:text-cyan-400',
        indigo: 'bg-indigo-500/15 text-indigo-600 dark:text-indigo-400',
        lime: 'bg-lime-500/15 text-lime-700 dark:text-lime-400',
        rose: 'bg-rose-500/15 text-rose-600 dark:text-rose-400',
        teal: 'bg-teal-500/15 text-teal-600 dark:text-teal-400',
        fuchsia: 'bg-fuchsia-500/15 text-fuchsia-600 dark:text-fuchsia-400',
    };
    return <span className={`inline-block rounded px-1.5 py-0.5 text-xs font-semibold ${map[color]}`}>{children}</span>;
}

// ─── Matriks Analisis Risiko 5×5 (Dampak × Kemungkinan → Skala Risiko) ─────
// Isinya dibaca LANGSUNG dari Settings > Keterangan Pendukung (prop
// `riskReference` halaman Panduan, bentuknya sama dengan dialog "Lihat Daftar"
// di Form Input): label Dampak & Kemungkinan, angka dan warna tiap sel, serta
// tabel Level Risiko. Yang ditulis di bawah ini hanya cadangan bila prop itu
// tidak ada — nilainya sama dengan isi bawaan RiskReferenceDataSeeder.
interface ReferensiRisikoProp {
    matriksRisiko?: {
        dampakLabels: string[];
        kemungkinanLabels: string[];
        cells: { dampak: number; kemungkinan: number; skala_risiko: number | null; warna_class: string }[];
    };
    riskLevels?: { label: string; skala_min: number; skala_max: number; warna_class: string; melampaui_selera?: boolean }[];
}

const RISK_MATRIX_SKALA: Record<number, Record<number, number>> = {
    1: { 1: 1, 2: 2, 3: 4, 4: 6, 5: 9 },
    2: { 1: 3, 2: 7, 3: 10, 4: 12, 5: 15 },
    3: { 1: 5, 2: 11, 3: 14, 4: 16, 5: 18 },
    4: { 1: 8, 2: 13, 3: 17, 4: 19, 5: 23 },
    5: { 1: 20, 2: 21, 3: 22, 4: 24, 5: 25 },
};

const LEVEL_BAWAAN: NonNullable<ReferensiRisikoProp['riskLevels']> = [
    { label: 'Sangat Tinggi', skala_min: 20, skala_max: 25, warna_class: 'bg-red-500 text-black', melampaui_selera: true },
    { label: 'Tinggi', skala_min: 16, skala_max: 19, warna_class: 'bg-orange-400 text-black', melampaui_selera: true },
    { label: 'Sedang', skala_min: 11, skala_max: 15, warna_class: 'bg-yellow-300 text-black' },
    { label: 'Rendah', skala_min: 6, skala_max: 10, warna_class: 'bg-green-400 text-black' },
    { label: 'Sangat Rendah', skala_min: 1, skala_max: 5, warna_class: 'bg-sky-400 text-black' },
];

const DAMPAK_BAWAAN = ['Tidak Signifikan', 'Minor', 'Moderat', 'Signifikan', 'Sangat Signifikan'];
const KEMUNGKINAN_BAWAAN = ['Hampir Tidak Terjadi', 'Jarang Terjadi', 'Terjadi', 'Sering Terjadi', 'Hampir Pasti Terjadi'];

/** Referensi risiko yang berlaku (Keterangan Pendukung), dengan cadangan bawaan. */
function useReferensiRisiko() {
    const ref = (usePage().props as { riskReference?: ReferensiRisikoProp }).riskReference;
    const level = ref?.riskLevels?.length ? ref.riskLevels : LEVEL_BAWAAN;
    const sel = new Map((ref?.matriksRisiko?.cells ?? []).map((c) => [`${c.dampak}-${c.kemungkinan}`, c]));
    const warnaLevel = (skala: number | null) =>
        (skala !== null && level.find((l) => skala >= l.skala_min && skala <= l.skala_max)?.warna_class) || 'bg-muted text-muted-foreground';

    return {
        dampakLabels: ref?.matriksRisiko?.dampakLabels?.length === 5 ? ref.matriksRisiko.dampakLabels : DAMPAK_BAWAAN,
        kemungkinanLabels: ref?.matriksRisiko?.kemungkinanLabels?.length === 5 ? ref.matriksRisiko.kemungkinanLabels : KEMUNGKINAN_BAWAAN,
        level,
        skala: (dampak: number, kemungkinan: number): number | null =>
            sel.size > 0 ? (sel.get(`${dampak}-${kemungkinan}`)?.skala_risiko ?? null) : RISK_MATRIX_SKALA[dampak][kemungkinan],
        warna: (dampak: number, kemungkinan: number): string => {
            const c = sel.get(`${dampak}-${kemungkinan}`);
            return c?.warna_class && c.warna_class !== 'bg-muted'
                ? c.warna_class
                : warnaLevel(sel.size > 0 ? (c?.skala_risiko ?? null) : RISK_MATRIX_SKALA[dampak][kemungkinan]);
        },
    };
}

/** Skala Risiko terkecil yang sudah di luar Selera Risiko (batas Risiko Prioritas), dari tabel Level Risiko. */
export function AmbangPrioritas() {
    const { level } = useReferensiRisiko();
    const di_luar = level.filter((l) => l.melampaui_selera);
    return <>{di_luar.length ? Math.min(...di_luar.map((l) => l.skala_min)) : 16}</>;
}

/** Nama level yang sudah di luar Selera Risiko, dari yang terendah, digabung dengan $pemisah. */
export function LevelPrioritas({ pemisah = ' / ' }: { pemisah?: string }) {
    const { level } = useReferensiRisiko();
    const nama = level
        .filter((l) => l.melampaui_selera)
        .sort((a, b) => a.skala_min - b.skala_min)
        .map((l) => l.label);
    return <>{nama.length ? nama.join(pemisah) : 'Tinggi' + pemisah + 'Sangat Tinggi'}</>;
}

/** Tabel Level Risiko yang berlaku: nama, rentang skala, dan warnanya. */
export function TabelLevelRisiko() {
    const { level } = useReferensiRisiko();
    return (
        <SimpleTable
            headers={['Level', 'Rentang Skala', 'Warna']}
            rows={level.map((l) => [
                l.label,
                `${l.skala_min} – ${l.skala_max}`,
                <span key={l.label} className={`inline-block h-4 w-8 rounded border ${l.warna_class}`} aria-label={`Warna level ${l.label}`} />,
            ])}
        />
    );
}

export function RiskMatrix5x5() {
    const { dampakLabels, kemungkinanLabels, skala: skalaSel, warna: warnaSel } = useReferensiRisiko();

    return (
        <div className="not-prose my-3 overflow-x-auto rounded-lg border">
            <table className="w-full min-w-[560px] table-fixed border-collapse text-xs">
                <thead>
                    <tr>
                        <th colSpan={7} className="bg-muted/50 text-foreground border-b p-2 text-center text-sm font-bold">
                            Matriks Analisis Risiko (Dampak × Kemungkinan)
                        </th>
                    </tr>
                    <tr className="bg-muted/40">
                        <th colSpan={2} className="text-foreground border-b px-2 py-1.5 text-left font-semibold">
                            Level Kemungkinan
                        </th>
                        <th colSpan={5} className="text-foreground border-b px-2 py-1.5 text-center font-semibold">
                            Dampak
                        </th>
                    </tr>
                    <tr className="bg-muted/40">
                        <th className="border-b px-2 py-1"></th>
                        <th className="border-b px-2 py-1"></th>
                        {dampakLabels.map((label, i) => (
                            <th key={label} className="text-foreground border-b px-1 py-1 text-center font-semibold">
                                {i + 1}
                                <div className="text-muted-foreground text-[10px] font-normal">{label}</div>
                            </th>
                        ))}
                    </tr>
                </thead>
                <tbody>
                    {[5, 4, 3, 2, 1].map((kemungkinan) => (
                        <tr key={kemungkinan}>
                            <th className="text-foreground border-b px-2 py-1.5 text-center font-semibold">{kemungkinan}</th>
                            <th className="text-foreground border-b px-2 py-1.5 text-left font-semibold whitespace-nowrap">
                                {kemungkinanLabels[kemungkinan - 1]}
                            </th>
                            {[1, 2, 3, 4, 5].map((dampak) => {
                                const skala = skalaSel(dampak, kemungkinan);
                                return (
                                    <td key={dampak} className={`border-b px-1 py-1.5 text-center font-semibold ${warnaSel(dampak, kemungkinan)}`}>
                                        {skala ?? '-'}
                                    </td>
                                );
                            })}
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}

// ─── Grid kartu statistik mini (mis. 4 kartu Ringkasan Dashboard) ──────────
interface StatCardItem {
    label: string;
    value: string;
    desc?: string;
    tone?: 'default' | 'accent' | 'muted';
}

export function StatCardGrid({ items }: { items: StatCardItem[] }) {
    return (
        <div className="not-prose my-3 grid grid-cols-2 gap-2 sm:grid-cols-4">
            {items.map((item, i) => (
                <div key={i} className={`rounded-lg border p-3 ${toneClass(item.tone)}`}>
                    <p className="text-muted-foreground text-xs">{item.label}</p>
                    <p className="text-foreground mt-0.5 text-xl font-bold">{item.value}</p>
                    {item.desc && <p className="text-muted-foreground mt-0.5 text-[11px]">{item.desc}</p>}
                </div>
            ))}
        </div>
    );
}

// ─── Grid ikon widget berlabel (mis. peta 15 widget Dashboard per seksi) ───
interface WidgetItem {
    title: string;
    desc: string;
}

export function WidgetGrid({ items }: { items: WidgetItem[] }) {
    return (
        <div className="not-prose my-3 grid gap-2 sm:grid-cols-2">
            {items.map((item, i) => (
                <div key={i} className="bg-card rounded-md border p-2.5">
                    <p className="text-foreground text-xs font-semibold">{item.title}</p>
                    <p className="text-muted-foreground mt-0.5 text-xs">{item.desc}</p>
                </div>
            ))}
        </div>
    );
}

// ─── Bar horizontal mini (mis. distribusi kategori risiko, kepatuhan OPD) ──
interface BarItem {
    label: string;
    value: number;
    max: number;
    tone?: 'default' | 'accent' | 'muted';
}

export function MiniBarChart({ items }: { items: BarItem[] }) {
    return (
        <div className="not-prose my-3 space-y-2 rounded-lg border p-3">
            {items.map((item, i) => (
                <div key={i} className="flex items-center gap-2">
                    <span className="text-muted-foreground w-32 shrink-0 truncate text-xs">{item.label}</span>
                    <div className="bg-muted h-3 flex-1 overflow-hidden rounded-full">
                        <div
                            className={`h-full rounded-full ${item.tone === 'accent' ? 'bg-sky-500' : 'bg-primary'}`}
                            style={{ width: `${Math.max(4, (item.value / item.max) * 100)}%` }}
                        />
                    </div>
                    <span className="text-foreground w-6 shrink-0 text-right text-xs font-semibold">{item.value}</span>
                </div>
            ))}
        </div>
    );
}

// ─── Penanda kecil "widget ini bisa diklik utk rincian" ────────────────────
export function InteractiveTag() {
    return (
        <span className="ml-1.5 inline-flex items-center gap-1 rounded-full bg-sky-500/15 px-1.5 py-0.5 text-[10px] font-semibold text-sky-600 dark:text-sky-400">
            Bisa diklik
        </span>
    );
}

// ─── Diagram siklus 4-Skor Risiko (Inheren → Residual → Target → Aktual) ───
interface SkorTahap {
    label: string;
    skala: number;
    keterangan: string;
    warna: string;
}

export function SkorEmpatTahapDiagram({ items }: { items: SkorTahap[] }) {
    const max = 25;
    return (
        <div className="not-prose my-3 rounded-lg border p-4">
            <div className="flex items-end gap-4 overflow-x-auto pb-2">
                {items.map((item, i) => (
                    <div key={i} className="flex flex-1 flex-col items-center gap-1">
                        <span className="text-foreground text-sm font-bold">{item.skala}</span>
                        <div className="bg-muted/40 flex h-32 w-full items-end justify-center rounded-md">
                            <div className={`w-8 rounded-t-sm ${item.warna}`} style={{ height: `${Math.max(6, (item.skala / max) * 100)}%` }} />
                        </div>
                        <p className="text-foreground mt-1 text-center text-xs font-semibold">{item.label}</p>
                        <p className="text-muted-foreground text-center text-[11px]">{item.keterangan}</p>
                        {i < items.length - 1 && <ArrowRight className="text-muted-foreground mt-1 hidden h-4 w-4 shrink-0 sm:block" />}
                    </div>
                ))}
            </div>
        </div>
    );
}

// ─── Mockup matriks 5×5 interaktif (ilustrasi tombol "Isi Nilai Risiko") ───
// BUKAN komponen fungsional (tidak bisa benar-benar diklik) — murni mockup
// visual utk memperlihatkan tampilan risk-matrix-picker-dialog.tsx: sel yg
// sudah ditandai badge titik (I/R/T/A), kursor pointer di sel lain.
interface MatrixMarkedPoint {
    dampak: number;
    kemungkinan: number;
    label: string;
    warna: string;
}

export function RiskMatrixInteractivePreview({ points }: { points: MatrixMarkedPoint[] }) {
    const { dampakLabels, kemungkinanLabels, skala: skalaSel, warna: warnaSel } = useReferensiRisiko();

    const pointsAt = (dampak: number, kemungkinan: number) => points.filter((p) => p.dampak === dampak && p.kemungkinan === kemungkinan);

    return (
        <div className="not-prose my-3 overflow-x-auto rounded-lg border">
            <table className="w-full min-w-[560px] table-fixed border-collapse text-xs">
                <thead>
                    <tr>
                        <th colSpan={7} className="bg-muted/50 text-foreground border-b p-2 text-center text-sm font-bold">
                            Isi Nilai Risiko — klik sel utk mengisi titik yang sedang aktif
                        </th>
                    </tr>
                    <tr className="bg-muted/40">
                        <th colSpan={2} className="text-foreground border-b px-2 py-1.5 text-left font-semibold">
                            Level Kemungkinan
                        </th>
                        <th colSpan={5} className="text-foreground border-b px-2 py-1.5 text-center font-semibold">
                            Dampak
                        </th>
                    </tr>
                    <tr className="bg-muted/40">
                        <th className="border-b px-2 py-1"></th>
                        <th className="border-b px-2 py-1"></th>
                        {dampakLabels.map((label, i) => (
                            <th key={label} className="text-foreground border-b px-1 py-1 text-center font-semibold">
                                {i + 1}
                                <div className="text-muted-foreground text-[10px] font-normal">{label}</div>
                            </th>
                        ))}
                    </tr>
                </thead>
                <tbody>
                    {[5, 4, 3, 2, 1].map((kemungkinan) => (
                        <tr key={kemungkinan}>
                            <th className="text-foreground border-b px-2 py-1.5 text-center font-semibold">{kemungkinan}</th>
                            <th className="text-foreground border-b px-2 py-1.5 text-left font-semibold whitespace-nowrap">
                                {kemungkinanLabels[kemungkinan - 1]}
                            </th>
                            {[1, 2, 3, 4, 5].map((dampak) => {
                                const skala = skalaSel(dampak, kemungkinan);
                                const marked = pointsAt(dampak, kemungkinan);
                                return (
                                    <td
                                        key={dampak}
                                        className={`relative cursor-pointer border-b px-1 py-1.5 text-center font-semibold ${warnaSel(dampak, kemungkinan)}`}
                                    >
                                        {skala ?? '-'}
                                        {marked.length > 0 && (
                                            <div className="mt-0.5 flex flex-wrap justify-center gap-0.5">
                                                {marked.map((m, i) => (
                                                    <span
                                                        key={i}
                                                        className={`inline-flex h-4 w-4 items-center justify-center rounded-full border text-[9px] font-bold text-white shadow ${m.warna}`}
                                                        title={m.label}
                                                    >
                                                        {m.label[0]}
                                                    </span>
                                                ))}
                                            </div>
                                        )}
                                    </td>
                                );
                            })}
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}

// ─── Mockup dua-kolom "Ya vs Tidak" toggle Existing Control ────────────────
interface ToggleCompareColumn {
    label: string;
    aktif: boolean;
    fields: string[];
}

export function ToggleCompare({ columns }: { columns: ToggleCompareColumn[] }) {
    return (
        <div className="not-prose my-3 grid gap-3 sm:grid-cols-2">
            {columns.map((col, i) => (
                <div key={i} className={`rounded-lg border p-3 ${col.aktif ? 'border-sky-500/50 bg-sky-500/10' : 'border-border bg-muted/20'}`}>
                    <div className="mb-2 flex items-center gap-2">
                        <span
                            className={`rounded-md px-2 py-0.5 text-xs font-bold ${
                                col.aktif ? 'bg-sky-500 text-white' : 'border-border text-foreground border bg-transparent'
                            }`}
                        >
                            {col.label}
                        </span>
                    </div>
                    <ul className="text-muted-foreground list-disc space-y-1 pl-5 text-xs">
                        {col.fields.map((f, j) => (
                            <li key={j}>{f}</li>
                        ))}
                    </ul>
                </div>
            ))}
        </div>
    );
}

// ─── Peta menu penuh (grid kartu grup + submenu, mis. seluruh 7 grup sidebar) ─
interface MenuMapGroup {
    title: string;
    tone?: FlowBoxItem['tone'];
    items: string[];
}

export function MenuMapGrid({ groups }: { groups: MenuMapGroup[] }) {
    return (
        <div className="not-prose my-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            {groups.map((g, i) => (
                <div key={i} className={`rounded-lg border p-3 ${toneClass(g.tone)}`}>
                    <p className="text-foreground mb-1.5 text-sm font-bold">{g.title}</p>
                    <ul className="space-y-1">
                        {g.items.map((item, j) => (
                            <li key={j} className="border-border/60 bg-background/60 text-muted-foreground rounded border px-2 py-1 text-xs">
                                {item}
                            </li>
                        ))}
                    </ul>
                </div>
            ))}
        </div>
    );
}

// ─── Diagram alur data end-to-end (pipeline besar, banyak node berurutan) ──
interface PipelineNode {
    label: string;
    desc?: string;
    tone?: FlowBoxItem['tone'];
}

export function DataPipeline({ nodes }: { nodes: PipelineNode[] }) {
    return (
        <div className="not-prose bg-muted/10 my-3 flex flex-col items-stretch gap-1 overflow-x-auto rounded-lg border p-3 sm:flex-row sm:items-center sm:gap-0">
            {nodes.map((n, i) => (
                <div key={i} className="flex items-center gap-1 sm:gap-0">
                    <div className={`min-w-[8rem] rounded-lg border px-3 py-2 text-center ${toneClass(n.tone)}`}>
                        <p className="text-foreground text-xs font-semibold">{n.label}</p>
                        {n.desc && <p className="text-muted-foreground mt-0.5 text-[10px]">{n.desc}</p>}
                    </div>
                    {i < nodes.length - 1 && (
                        <>
                            <ArrowRight className="text-muted-foreground mx-1 hidden h-4 w-4 shrink-0 sm:block" />
                            <ArrowDown className="text-muted-foreground my-1 h-4 w-4 shrink-0 self-center sm:hidden" />
                        </>
                    )}
                </div>
            ))}
        </div>
    );
}

// ─── Screenshot tampilan aplikasi (mis. Dashboard, IRS Pemda, dsb) ─────────
// File gambar disimpan di public/images/panduan/ (BUKAN folder screenshots/
// di root project — itu hanya dipakai README GitHub, tidak ter-serve web).
// loading="lazy" krn beberapa section (mis. Dashboard) menampilkan gambar
// cukup besar dan halaman /panduan ini single-page-scroll berisi 19 section
// sekaligus — tanpa lazy, semua screenshot ikut di-load di awal walau belum
// terlihat.
/**
 * `tegak` untuk tangkapan layar yang JAUH lebih tinggi daripada lebarnya,
 * misalnya potongan sidebar. Tanpa itu, `w-full` merentangkan gambar 478x1449
 * menjadi sekitar 640x1940 piksel - lebih tinggi daripada satu halaman A4,
 * sehingga `break-inside: avoid` pada figure membuatnya mustahil ditempatkan
 * dan Chromium MENGHILANGKANNYA dari cetakan tanpa pesan apa pun. Yang
 * tertinggal cuma keterangannya, mengambang di bawah garis kosong.
 *
 * Gambar tegak karena itu dibatasi TINGGINYA, dengan lebar mengikuti nisbah.
 *
 * Dua kekeliruan sempat terjadi dan keduanya menghasilkan gejala yang sama -
 * kotak bergaris tanpa isi, dengan keterangan mengambang di bawahnya:
 *
 *   1. Mengira kerapatan 2x membuat gambar 478x1468 tampil separuhnya. Tidak.
 *      Kerapatan itu hanya berlaku saat menangkap; bagi CSS ukurannya tetap
 *      1468 piksel, yaitu sekitar 388mm - masih lebih tinggi daripada satu
 *      halaman A4.
 *   2. Menengahkannya dengan `flex justify-center` tanpa menyetel
 *      align-items. Bawaannya `stretch`, sehingga gambar direntangkan pada
 *      sumbu silang terhadap wadah yang tingginya belum tentu - dan runtuh
 *      jadi nol. Ditengahkan dengan `mx-auto` pada elemen block, bukan flex.
 *   3. Memakai `w-auto`. Ini yang paling menipu. Diukur di peramban, gambar
 *      ber-`w-full` melaporkan lebar 724 piksel MESKI BELUM TERMUAT, sedangkan
 *      yang ber-`w-auto` melaporkan 0 - sebab lebar otomatis diambil dari
 *      ukuran alami, dan gambar yang belum termuat tidak punya ukuran alami.
 *      Kotak berukuran nol tidak pernah memicu pemuatan `loading="lazy"`,
 *      sehingga gambarnya tidak pernah diambil dan selamanya tetap nol.
 *
 * Karena itu lebarnya DITETAPKAN, bukan dibiarkan otomatis: tata letaknya jadi
 * pasti sejak sebelum berkasnya tiba.
 */
export function Screenshot({ src, alt, caption, tegak }: { src: string; alt: string; caption?: string; tegak?: boolean }) {
    return (
        <figure className="not-prose my-3">
            <div className={`bg-muted/10 overflow-hidden rounded-lg border shadow-sm ${tegak ? 'py-3' : ''}`}>
                <img
                    src={src}
                    alt={alt}
                    // Gambar tegak dimuat SEGERA, bukan ditunda. Diukur di peramban,
                    // versi tertundanya tampil sempurna di layar (260x798,
                    // complete=true) tetapi HILANG dari cetakan - kotaknya tercetak,
                    // isinya tidak. Yang lain selamat karena ber-`w-full`: lebarnya
                    // sudah pasti sebelum berkasnya tiba, sedangkan yang ini
                    // tingginya bergantung pada berkas yang belum tentu sempat
                    // diambil pada satu lintasan cetak tanpa penggulingan.
                    loading={tegak ? 'eager' : 'lazy'}
                    className={tegak ? 'mx-auto block h-auto w-[260px] max-w-full' : 'w-full'}
                />
            </div>
            {caption && <figcaption className="text-muted-foreground mt-1.5 text-center text-xs">{caption}</figcaption>}
        </figure>
    );
}

// ─── Sepasang screenshot berdampingan (mis. Dashboard mode Light vs Dark) ──
export function ScreenshotPair({
    left,
    right,
}: {
    left: { src: string; alt: string; caption?: string };
    right: { src: string; alt: string; caption?: string };
}) {
    return (
        <div className="not-prose my-3 grid gap-3 sm:grid-cols-2">
            <Screenshot {...left} />
            <Screenshot {...right} />
        </div>
    );
}

// ─── Preview blok penanda tangan majemuk (Form Cetak 6 & 7) ────────────────
interface SignatureItem {
    jabatan: string;
    nama: string;
    nip?: string;
}

export function SignatureBlockPreview({ items }: { items: SignatureItem[] }) {
    return (
        <div className="not-prose bg-muted/10 my-3 rounded-lg border p-4">
            <div className="grid gap-3" style={{ gridTemplateColumns: `repeat(${items.length}, minmax(0, 1fr))` }}>
                {items.map((item, i) => (
                    <div key={i} className="text-center">
                        <p className="text-foreground text-xs font-semibold">{item.jabatan}</p>
                        <div className="mt-6">
                            <p className="text-foreground text-xs font-semibold underline underline-offset-2">{item.nama}</p>
                            {item.nip && <p className="text-muted-foreground text-[10px]">NIP. {item.nip}</p>}
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}

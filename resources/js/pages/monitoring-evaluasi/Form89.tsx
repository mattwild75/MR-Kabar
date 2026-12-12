import { StatusDraf } from '@/components/status-draf';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import CategorizedTextarea from '@/components/ui/categorized-textarea';
import FieldInfoPopover from '@/components/ui/field-info-popover';
import HighlightText from '@/components/ui/highlight-text';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import RiskEvidenceUploader from '@/components/ui/risk-evidence-uploader';
import RiskMatrixPickerDialog from '@/components/ui/risk-matrix-picker-dialog';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { pastikanTersimpan, useDrafIsian } from '@/hooks/use-draf-formulir';
import { useRowSearch } from '@/hooks/use-row-search';
import AppLayout from '@/layouts/app-layout';
import {
    KATEGORI_EFEKTIVITAS_OPTIONS,
    arahReduksiRtp,
    ekstrakKategoriKontrol,
    hitungDampakTerkendali,
    hitungKemungkinanTerkendali,
} from '@/lib/irs-reference-data';
import { MONITORING_RTP_FIELD_INFO } from '@/lib/monitoring-rtp-field-info';
import { Head, router } from '@inertiajs/react';
import { ChevronDown, ChevronUp, FlaskConical, Grid3x3, Pencil, Search, TriangleAlert, X } from 'lucide-react';
import { useState } from 'react';
import { toast } from 'sonner';

interface OpdOption {
    id: number;
    nama: string;
}

/** Satu RTP lain yang rumusannya mirip dengan baris ini. */
interface Kemiripan {
    tipe: 'irs_pemda' | 'irs_pd' | 'iro_pd' | 'cee_rtp';
    id: number;
    label: string;
    konteks: string;
    /** Kesamaan kata pokok, 0-100. */
    skor: number;
}

interface RtpRow {
    rtp_sumber_tipe: 'irs_pemda' | 'irs_pd' | 'iro_pd' | 'cee_rtp';
    rtp_sumber_id: number;
    label: string;
    konteks: string;
    kemiripan: Kemiripan[];
    opd_id: number | null;
    opd_nama: string | null;
    tahun: number | null;
    monitoring_id: number | null;
    media_komunikasi: string | null;
    penyedia_informasi: string | null;
    penerima_informasi: string | null;
    triwulan_rencana_komunikasi: string | null;
    tahun_rencana_komunikasi: number | null;
    realisasi_waktu_komunikasi: string | null;
    keterangan_komunikasi: string | null;
    metode_pemantauan: string | null;
    penanggung_jawab_pemantauan: string | null;
    triwulan_rencana_pemantauan: string | null;
    tahun_rencana_pemantauan: number | null;
    uji_coba_triwulan: string | null;
    uji_coba_tahun: number | null;
    uji_coba_hasil: string | null;
    realisasi_waktu_pemantauan: string | null;
    keterangan_pemantauan: string | null;
    skala_dampak: number | null;
    skala_kemungkinan: number | null;
    skala_dampak_inheren: number | null;
    skala_kemungkinan_inheren: number | null;
    skala_dampak_target: number | null;
    skala_kemungkinan_target: number | null;
    kategori_existing_control_aktual: string | null;
    skala_dampak_aktual: number | null;
    skala_kemungkinan_aktual: number | null;
    skala_risiko_aktual: number | null;
}

interface RiskMatrixData {
    dampakLabels: string[];
    kemungkinanLabels: string[];
    cells: { dampak: number; kemungkinan: number; skala_risiko: number | null; warna_class: string }[];
}

interface KriteriaDampakRow {
    level: number;
    label: string | null;
    kerugian_negara: string | null;
    penurunan_reputasi: string | null;
    penurunan_kinerja: string | null;
    gangguan_pelayanan: string | null;
    tuntutan_hukum: string | null;
}

interface KriteriaKemungkinanRow {
    level: number;
    nama: string;
    probabilitas: string | null;
    frekuensi: string | null;
    toleransi: string | null;
}

interface RiskReference {
    matriksRisiko: RiskMatrixData;
    kriteriaDampak: KriteriaDampakRow[];
    kriteriaKemungkinan: KriteriaKemungkinanRow[];
}

interface PageProps {
    opdOptions: OpdOption[];
    opdId: number | null;
    tahun: number | null;
    isAdmin: boolean;
    triwulanOptions: string[];
    triwulanLabels: Record<string, string>;
    rows: RtpRow[];
    riskReference: RiskReference;
}

/** Angka pembeda sumber RTP pada kunci draf (kunci draf hanya menerima angka). */
const KODE_TIPE_DRAF: Record<RtpRow['rtp_sumber_tipe'], number> = { irs_pemda: 1, irs_pd: 2, iro_pd: 3, cee_rtp: 4 };

const TIPE_LABEL: Record<RtpRow['rtp_sumber_tipe'], string> = {
    irs_pemda: 'RTP Risiko (Strategis Pemda)',
    irs_pd: 'RTP Risiko (Strategis OPD)',
    iro_pd: 'RTP Risiko (Operasional OPD)',
    cee_rtp: 'RTP CEE',
};

// "Sudah diisi" Form 8/Form 9 dicek TERPISAH per field utamanya masing-
// masing (media_komunikasi utk Form 8, metode_pemantauan utk Form 9) —
// BUKAN dari monitoring_id != null spt sebelumnya (itu cuma menandakan
// "baris monitoring_rtp sudah pernah dibuat sama sekali", tidak bisa
// membedakan kasus baru isi Form 8 tapi Form 9 masih kosong, atau
// sebaliknya). Dipakai dua tempat: badge status per-kartu (RtpRowCard) dan
// filter daftar di komponen induk (Form89) — HARUS logika yg sama persis
// supaya badge & filter tidak pernah berbeda pendapat soal satu baris yg
// sama sudah/belum diisi.
const isForm8Filled = (row: RtpRow) => (row.media_komunikasi ?? '').trim() !== '';
const isForm9Filled = (row: RtpRow) => (row.metode_pemantauan ?? '').trim() !== '';

/**
 * Peringatan bahwa rumusan RTP ini mirip dengan RTP lain di OPD dan tahun yang
 * sama — biasanya antara RTP dari CEE dan RTP dari register risiko, yang oleh
 * Perdep diminta diselaraskan agar tidak duplikatif.
 *
 * Hanya memberi tahu; tidak ada yang terkunci. Bila setelah diperiksa keduanya
 * memang berbeda, tombol di bawah menutup peringatannya untuk selamanya
 * supaya tidak menjadi bising di kunjungan berikutnya.
 */
function PanelKemiripan({ row }: { row: RtpRow }) {
    const [memproses, setMemproses] = useState<string | null>(null);

    const abaikan = (m: Kemiripan) => {
        if (row.opd_id === null) {
            toast.error('OPD baris ini tidak diketahui, penandaan tidak dapat disimpan.');
            return;
        }
        const kunci = `${m.tipe}:${m.id}`;
        setMemproses(kunci);
        router.post(
            '/monitoring-evaluasi/kemiripan/abaikan',
            {
                opd_id: row.opd_id,
                tipe_a: row.rtp_sumber_tipe,
                id_a: row.rtp_sumber_id,
                tipe_b: m.tipe,
                id_b: m.id,
            },
            {
                preserveScroll: true,
                onSuccess: () => toast.success('Ditandai sudah diperiksa — peringatan ini tidak akan muncul lagi.'),
                onError: () => toast.error('Gagal menyimpan penandaan.'),
                onFinish: () => setMemproses(null),
            },
        );
    };

    return (
        <div className="mt-2 rounded-md border border-amber-500/60 bg-amber-50 p-2.5 text-xs dark:bg-amber-950/30">
            <p className="flex items-center gap-1.5 font-medium text-amber-900 dark:text-amber-200">
                <TriangleAlert className="h-3.5 w-3.5" />
                Mirip dengan {row.kemiripan.length} RTP lain di OPD dan tahun yang sama
            </p>
            <p className="mt-1 text-amber-800 dark:text-amber-300">
                Perdep meminta RTP diselaraskan agar tidak duplikatif. Periksa apakah keduanya memang pekerjaan yang berbeda &mdash; kalau sama, cukup
                pantau salah satunya supaya capaiannya tidak terhitung dua kali.
            </p>
            <ul className="mt-2 space-y-2">
                {row.kemiripan.map((m) => (
                    <li key={`${m.tipe}:${m.id}`} className="bg-background/60 rounded border border-amber-500/40 p-2">
                        <div className="flex flex-wrap items-center gap-1.5">
                            <Badge variant="outline">{TIPE_LABEL[m.tipe]}</Badge>
                            <span className="text-muted-foreground">{m.skor}% kata pokoknya sama</span>
                        </div>
                        <p className="mt-1 font-medium">{m.label}</p>
                        <p className="text-muted-foreground">{m.konteks}</p>
                        <Button
                            type="button"
                            variant="outline"
                            size="sm"
                            className="mt-2 h-7"
                            disabled={memproses === `${m.tipe}:${m.id}`}
                            onClick={() => abaikan(m)}
                        >
                            Sudah saya periksa, memang berbeda
                        </Button>
                    </li>
                ))}
            </ul>
        </div>
    );
}

function RtpRowCard({
    row,
    triwulanOptions,
    triwulanLabels,
    riskReference,
    activeQuery,
    isCurrent,
    registerRowRef,
    rowId,
    showOpdKolom,
}: {
    row: RtpRow;
    triwulanOptions: string[];
    triwulanLabels: Record<string, string>;
    riskReference: RiskReference;
    activeQuery: string;
    isCurrent: boolean;
    registerRowRef: (id: number, el: HTMLElement | null) => void;
    rowId: number;
    /** Tampilkan badge OPD/Tahun asal baris — relevan saat tampilan sedang
     *  lintas-OPD ("Semua OPD", admin) atau lintas-tahun ("Semua Tahun"),
     *  supaya user tahu baris ini milik OPD/tahun mana. */
    showOpdKolom: boolean;
}) {
    const isFilled = row.monitoring_id !== null;
    const form8Filled = isForm8Filled(row);
    const form9Filled = isForm9Filled(row);
    const [editing, setEditing] = useState(false);
    const [saving, setSaving] = useState(false);
    const [matrixPickerOpen, setMatrixPickerOpen] = useState(false);
    const [form, setForm] = useState({
        media_komunikasi: row.media_komunikasi ?? '',
        penyedia_informasi: row.penyedia_informasi ?? '',
        penerima_informasi: row.penerima_informasi ?? '',
        triwulan_rencana_komunikasi: row.triwulan_rencana_komunikasi ?? '',
        tahun_rencana_komunikasi: row.tahun_rencana_komunikasi ? String(row.tahun_rencana_komunikasi) : '',
        realisasi_waktu_komunikasi: row.realisasi_waktu_komunikasi ?? '',
        keterangan_komunikasi: row.keterangan_komunikasi ?? '',
        metode_pemantauan: row.metode_pemantauan ?? '',
        penanggung_jawab_pemantauan: row.penanggung_jawab_pemantauan ?? '',
        triwulan_rencana_pemantauan: row.triwulan_rencana_pemantauan ?? '',
        uji_coba_triwulan: row.uji_coba_triwulan ?? '',
        uji_coba_tahun: row.uji_coba_tahun ? String(row.uji_coba_tahun) : '',
        uji_coba_hasil: row.uji_coba_hasil ?? '',
        tahun_rencana_pemantauan: row.tahun_rencana_pemantauan ? String(row.tahun_rencana_pemantauan) : '',
        realisasi_waktu_pemantauan: row.realisasi_waktu_pemantauan ?? '',
        keterangan_pemantauan: row.keterangan_pemantauan ?? '',
        kategori_existing_control_aktual: row.kategori_existing_control_aktual ?? '',
        skala_dampak_aktual: row.skala_dampak_aktual != null ? String(row.skala_dampak_aktual) : '',
        skala_kemungkinan_aktual: row.skala_kemungkinan_aktual != null ? String(row.skala_kemungkinan_aktual) : '',
    });

    const setField = (key: keyof typeof form, value: string) => setForm((prev) => ({ ...prev, [key]: value }));

    // Draf otomatis per baris RTP selama mode sunting.
    const { hapusDraf, statusDraf, komponen, tampilkanStatus } = useDrafIsian(
        `monitoring-89-${KODE_TIPE_DRAF[row.rtp_sumber_tipe]}-${row.rtp_sumber_id}`,
        form,
        (d) => setForm(d),
        editing,
    );

    const save = () => {
        if (row.opd_id === null || row.tahun === null) {
            toast.error('Data OPD/tahun risiko sumber tidak lengkap, tidak bisa disimpan.');
            return;
        }
        setSaving(true);
        router.post(
            '/monitoring-evaluasi/8-9',
            {
                rtp_sumber_tipe: row.rtp_sumber_tipe,
                rtp_sumber_id: row.rtp_sumber_id,
                // opd_id/tahun diambil dari DATA BARIS itu sendiri (bukan filter
                // tampilan global opdId/tahun di halaman, yg sekarang bisa null
                // saat sedang menampilkan "Semua OPD"/"Semua Tahun") — supaya
                // submit tetap benar terlepas filter tampilan sedang apa.
                opd_id: row.opd_id,
                tahun: row.tahun,
                ...form,
            },
            {
                preserveScroll: true,
                onSuccess: (halaman) => {
                    if (!pastikanTersimpan(halaman, komponen)) return;
                    toast.success('Monitoring RTP berhasil disimpan.');
                    hapusDraf();
                    setEditing(false);
                },
                onError: () => toast.error('Gagal menyimpan.'),
                onFinish: () => setSaving(false),
            },
        );
    };

    return (
        <Card ref={(el) => registerRowRef(rowId, el)} className={isCurrent ? 'ring-2 ring-orange-500 ring-inset' : ''}>
            <CardContent className="space-y-3 p-4">
                <div className="flex items-start justify-between gap-3">
                    <div className="min-w-0 flex-1 space-y-1">
                        <div className="flex flex-wrap items-center gap-1.5">
                            <Badge variant="outline">{TIPE_LABEL[row.rtp_sumber_tipe]}</Badge>
                            {showOpdKolom && row.opd_nama && <Badge variant="outline">{row.opd_nama}</Badge>}
                            {showOpdKolom && row.tahun && <Badge variant="outline">Tahun {row.tahun}</Badge>}
                        </div>
                        <p className="text-sm font-medium">
                            <HighlightText text={row.label} query={activeQuery} />
                        </p>
                        <p className="text-muted-foreground text-xs">
                            <HighlightText text={row.konteks} query={activeQuery} />
                        </p>
                        {row.kemiripan.length > 0 && <PanelKemiripan row={row} />}
                    </div>
                    <div className="flex shrink-0 flex-wrap items-center justify-end gap-1.5">
                        <Badge
                            className={form8Filled ? 'bg-green-600 hover:bg-green-600' : 'text-muted-foreground bg-transparent'}
                            variant={form8Filled ? 'default' : 'outline'}
                        >
                            Form 8 {form8Filled ? 'terisi' : 'belum'}
                        </Badge>
                        <Badge
                            className={form9Filled ? 'bg-green-600 hover:bg-green-600' : 'text-muted-foreground bg-transparent'}
                            variant={form9Filled ? 'default' : 'outline'}
                        >
                            Form 9 {form9Filled ? 'terisi' : 'belum'}
                        </Badge>
                        <Button type="button" variant="outline" size="sm" onClick={() => setEditing((v) => !v)}>
                            <Pencil className="mr-1.5 h-3.5 w-3.5" />
                            {editing ? 'Tutup' : isFilled ? 'Edit' : 'Isi'}
                        </Button>
                    </div>
                </div>

                {editing && (
                    <div className="grid gap-4 border-t pt-3 sm:grid-cols-2">
                        <div className="space-y-3">
                            <p className="text-muted-foreground text-xs font-semibold tracking-wide uppercase">Form 8 — Pengkomunikasian</p>
                            <div className="space-y-1">
                                <div className="flex items-center gap-1.5">
                                    <Label>Media/Bentuk Sarana Pengkomunikasian</Label>
                                    <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO.media_komunikasi} />
                                </div>
                                <Input
                                    value={form.media_komunikasi}
                                    onChange={(e) => setField('media_komunikasi', e.target.value)}
                                    placeholder="mis. Rapat"
                                />
                            </div>
                            {form.media_komunikasi.trim() !== '' && (
                                <RiskEvidenceUploader type="monitoring_rtp_komunikasi" rowId={row.monitoring_id} />
                            )}
                            <div className="space-y-1">
                                <div className="flex items-center gap-1.5">
                                    <Label>Penyedia Informasi</Label>
                                    <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO.penyedia_informasi} />
                                </div>
                                <Input
                                    value={form.penyedia_informasi}
                                    onChange={(e) => setField('penyedia_informasi', e.target.value)}
                                    placeholder="mis. Sekda/Bappeda"
                                />
                            </div>
                            <div className="space-y-1">
                                <div className="flex items-center gap-1.5">
                                    <Label>Penerima Informasi</Label>
                                    <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO.penerima_informasi} />
                                </div>
                                <Input
                                    value={form.penerima_informasi}
                                    onChange={(e) => setField('penerima_informasi', e.target.value)}
                                    placeholder="mis. Dinas Kesehatan"
                                />
                            </div>
                            <div className="grid grid-cols-2 gap-2">
                                <div className="space-y-1">
                                    <div className="flex items-center gap-1.5">
                                        <Label>Rencana — Triwulan</Label>
                                        <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO.rencana_waktu_komunikasi} />
                                    </div>
                                    <Select
                                        value={form.triwulan_rencana_komunikasi || undefined}
                                        onValueChange={(v) => setField('triwulan_rencana_komunikasi', v)}
                                    >
                                        <SelectTrigger>
                                            <SelectValue placeholder="Pilih Triwulan" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {triwulanOptions.map((k) => (
                                                <SelectItem key={k} value={k}>
                                                    {triwulanLabels[k] ?? k}
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                </div>
                                <div className="space-y-1">
                                    <div className="flex items-center gap-1.5">
                                        <Label>Rencana — Tahun</Label>
                                        <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO['rencana_waktu_komunikasi']} />
                                    </div>
                                    <Input
                                        type="number"
                                        value={form.tahun_rencana_komunikasi}
                                        onChange={(e) => setField('tahun_rencana_komunikasi', e.target.value)}
                                        placeholder="mis. 2026"
                                    />
                                </div>
                            </div>
                            <div className="space-y-1">
                                <div className="flex items-center gap-1.5">
                                    <Label>Realisasi Waktu Pelaksanaan</Label>
                                    <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO.realisasi_waktu_komunikasi} />
                                </div>
                                <Input
                                    value={form.realisasi_waktu_komunikasi}
                                    onChange={(e) => setField('realisasi_waktu_komunikasi', e.target.value)}
                                    placeholder="mis. Februari 2026"
                                />
                            </div>
                            <div className="space-y-1">
                                <div className="flex items-center gap-1.5">
                                    <Label>Keterangan</Label>
                                    <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO['keterangan_komunikasi']} />
                                </div>
                                <Textarea
                                    rows={2}
                                    value={form.keterangan_komunikasi}
                                    onChange={(e) => setField('keterangan_komunikasi', e.target.value)}
                                />
                            </div>
                        </div>

                        <div className="space-y-3">
                            <p className="text-muted-foreground text-xs font-semibold tracking-wide uppercase">Form 9 — Pemantauan</p>
                            <div className="space-y-1">
                                <div className="flex items-center gap-1.5">
                                    <Label>Bentuk/Metode Pemantauan</Label>
                                    <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO.metode_pemantauan} />
                                </div>
                                <Input
                                    value={form.metode_pemantauan}
                                    onChange={(e) => setField('metode_pemantauan', e.target.value)}
                                    placeholder="mis. Konfirmasi/pemantauan berkelanjutan"
                                />
                            </div>
                            {form.metode_pemantauan.trim() !== '' && (
                                <RiskEvidenceUploader type="monitoring_rtp_pemantauan" rowId={row.monitoring_id} />
                            )}
                            <div className="space-y-1">
                                <div className="flex items-center gap-1.5">
                                    <Label>Penanggung Jawab Pemantauan</Label>
                                    <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO.penanggung_jawab_pemantauan} />
                                </div>
                                <Input
                                    value={form.penanggung_jawab_pemantauan}
                                    onChange={(e) => setField('penanggung_jawab_pemantauan', e.target.value)}
                                    placeholder="mis. Kepala Dinas Kesehatan"
                                />
                            </div>
                            <div className="grid grid-cols-2 gap-2">
                                <div className="space-y-1">
                                    <div className="flex items-center gap-1.5">
                                        <Label>Rencana — Triwulan</Label>
                                        <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO.rencana_waktu_pemantauan} />
                                    </div>
                                    <Select
                                        value={form.triwulan_rencana_pemantauan || undefined}
                                        onValueChange={(v) => setField('triwulan_rencana_pemantauan', v)}
                                    >
                                        <SelectTrigger>
                                            <SelectValue placeholder="Pilih Triwulan" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {triwulanOptions.map((k) => (
                                                <SelectItem key={k} value={k}>
                                                    {triwulanLabels[k] ?? k}
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                </div>
                                <div className="space-y-1">
                                    <div className="flex items-center gap-1.5">
                                        <Label>Rencana — Tahun</Label>
                                        <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO['rencana_waktu_pemantauan']} />
                                    </div>
                                    <Input
                                        type="number"
                                        value={form.tahun_rencana_pemantauan}
                                        onChange={(e) => setField('tahun_rencana_pemantauan', e.target.value)}
                                        placeholder="mis. 2026"
                                    />
                                </div>
                            </div>

                            {/* Uji coba penerapan pengendalian — langkah ke-4 dari enam
                  langkah membangun infrastruktur pengendalian (Perdep halaman
                  berlabel 76). Diletakkan sebelum Realisasi karena memang
                  terjadi lebih dulu: hasilnya dipakai menyempurnakan rancangan
                  pada langkah ke-5, sebelum pengendalian ditetapkan berlaku. */}
                            <div className="space-y-3 rounded-md border border-dashed p-3">
                                <div className="flex items-center gap-1.5">
                                    <FlaskConical className="text-muted-foreground h-4 w-4" />
                                    <p className="text-xs font-semibold tracking-wide uppercase">Uji Coba Penerapan Pengendalian</p>
                                    <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO.uji_coba} />
                                </div>
                                <div className="grid grid-cols-2 gap-2">
                                    <div className="space-y-1">
                                        <div className="flex items-center gap-1.5">
                                            <Label>Uji Coba — Triwulan</Label>
                                            <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO['uji_coba']} />
                                        </div>
                                        <Select value={form.uji_coba_triwulan || undefined} onValueChange={(v) => setField('uji_coba_triwulan', v)}>
                                            <SelectTrigger>
                                                <SelectValue placeholder="Pilih Triwulan" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                {triwulanOptions.map((k) => (
                                                    <SelectItem key={k} value={k}>
                                                        {triwulanLabels[k] ?? k}
                                                    </SelectItem>
                                                ))}
                                            </SelectContent>
                                        </Select>
                                    </div>
                                    <div className="space-y-1">
                                        <div className="flex items-center gap-1.5">
                                            <Label>Uji Coba — Tahun</Label>
                                            <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO['uji_coba']} />
                                        </div>
                                        <Input
                                            type="number"
                                            value={form.uji_coba_tahun}
                                            onChange={(e) => setField('uji_coba_tahun', e.target.value)}
                                            placeholder="mis. 2026"
                                        />
                                    </div>
                                </div>
                                <div className="space-y-1">
                                    <div className="flex items-center gap-1.5">
                                        <Label>Hasil Uji Coba</Label>
                                        <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO['uji_coba']} />
                                    </div>
                                    <Textarea
                                        rows={2}
                                        value={form.uji_coba_hasil}
                                        onChange={(e) => setField('uji_coba_hasil', e.target.value)}
                                        placeholder="Apa yang ditemukan saat diuji, dan bagian rancangan mana yang perlu disempurnakan."
                                    />
                                </div>
                                {/* Bukti baru dapat diunggah setelah barisnya tersimpan, sebab
                    berkas ditempelkan pada baris monitoring — sama seperti
                    bukti Form 8 dan Form 9. */}
                                {(form.uji_coba_triwulan !== '' || form.uji_coba_hasil.trim() !== '') && (
                                    <RiskEvidenceUploader type="monitoring_rtp_uji_coba" rowId={row.monitoring_id} />
                                )}
                            </div>

                            <div className="space-y-1">
                                <div className="flex items-center gap-1.5">
                                    <Label>Realisasi Waktu Pelaksanaan</Label>
                                    <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO.realisasi_waktu_pemantauan} />
                                </div>
                                <Input
                                    value={form.realisasi_waktu_pemantauan}
                                    onChange={(e) => setField('realisasi_waktu_pemantauan', e.target.value)}
                                    placeholder="mis. Juni 2026"
                                />
                            </div>
                            <div className="space-y-1">
                                <div className="flex items-center gap-1.5">
                                    <Label>Keterangan</Label>
                                    <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO['keterangan_pemantauan']} />
                                </div>
                                <Textarea
                                    rows={2}
                                    value={form.keterangan_pemantauan}
                                    onChange={(e) => setField('keterangan_pemantauan', e.target.value)}
                                />
                            </div>
                        </div>

                        {row.rtp_sumber_tipe !== 'cee_rtp' && (
                            <div className="space-y-3 rounded-md border border-dashed border-emerald-400/60 p-3 sm:col-span-2 dark:border-emerald-700/60">
                                <div className="flex items-center justify-between gap-1.5">
                                    <div className="flex items-center gap-1.5">
                                        <p className="text-xs font-semibold tracking-wide text-emerald-700 uppercase dark:text-emerald-400">
                                            Hasil Re-assessment Risiko (Skala Aktual)
                                        </p>
                                        <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO.kategori_existing_control_aktual} />
                                    </div>
                                    {row.skala_kemungkinan_inheren && (
                                        <Button type="button" variant="outline" size="sm" onClick={() => setMatrixPickerOpen(true)}>
                                            <Grid3x3 className="mr-1.5 h-3.5 w-3.5" />
                                            Isi Nilai Risiko Aktual
                                        </Button>
                                    )}
                                </div>
                                {!row.skala_kemungkinan_inheren ? (
                                    <p className="rounded-md border border-amber-300 bg-amber-50 p-2 text-xs text-amber-800 dark:border-amber-800 dark:bg-amber-950/30 dark:text-amber-300">
                                        Skala Kemungkinan Inheren risiko ini belum diisi di Form Input — lengkapi dulu di sana supaya Skala Aktual
                                        bisa dihitung otomatis.
                                    </p>
                                ) : (
                                    <>
                                        <div className="space-y-1">
                                            <div className="flex items-center gap-1.5">
                                                <Label className="text-muted-foreground text-xs">
                                                    Kategori Efektivitas Aktual (hasil monitoring)
                                                </Label>
                                                <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO['kategori_existing_control_aktual']} />
                                            </div>
                                            <CategorizedTextarea
                                                value={form.kategori_existing_control_aktual}
                                                onChange={(val) => setField('kategori_existing_control_aktual', val)}
                                                categories={KATEGORI_EFEKTIVITAS_OPTIONS}
                                                uraianPlaceholder="Uraian hasil pemantauan efektivitas (opsional)..."
                                            />
                                            {(() => {
                                                const kat = ekstrakKategoriKontrol(form.kategori_existing_control_aktual);
                                                const arah = arahReduksiRtp(row.label);
                                                const previewK = arah.kemungkinan
                                                    ? hitungKemungkinanTerkendali(row.skala_kemungkinan_inheren, kat)
                                                    : null;
                                                const previewD = arah.dampak ? hitungDampakTerkendali(row.skala_dampak_inheren, kat) : null;
                                                if (!previewK && !previewD) return null;
                                                return (
                                                    <p className="text-xs text-emerald-700 dark:text-emerald-400">
                                                        {previewK && (
                                                            <>
                                                                Perkiraan Skala Kemungkinan Aktual: <strong>{previewK}</strong> (dari K inheren{' '}
                                                                {row.skala_kemungkinan_inheren} × faktor kategori)
                                                            </>
                                                        )}
                                                        {previewK && previewD && <br />}
                                                        {previewD && (
                                                            <>
                                                                Perkiraan Skala Dampak Aktual: <strong>{previewD}</strong> (dari D inheren{' '}
                                                                {row.skala_dampak_inheren} × faktor kategori — RTP menyasar Dampak/Mitigate)
                                                            </>
                                                        )}
                                                    </p>
                                                );
                                            })()}
                                        </div>
                                        <div className="grid grid-cols-2 gap-2">
                                            <div className="space-y-1">
                                                <div className="flex items-center gap-1.5">
                                                    <Label className="text-muted-foreground text-xs">Skala Dampak Aktual</Label>
                                                    <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO['skala_dampak_aktual']} />
                                                </div>
                                                <Input
                                                    type="number"
                                                    min={1}
                                                    max={5}
                                                    value={form.skala_dampak_aktual}
                                                    onChange={(e) => setField('skala_dampak_aktual', e.target.value)}
                                                    placeholder={row.skala_dampak != null ? `Default ${row.skala_dampak}` : 'Pilih 1-5'}
                                                />
                                            </div>
                                            <div className="space-y-1">
                                                <div className="flex items-center gap-1.5">
                                                    <Label className="text-muted-foreground text-xs">Skala Kemungkinan Aktual</Label>
                                                    <FieldInfoPopover text={MONITORING_RTP_FIELD_INFO['skala_kemungkinan_aktual']} />
                                                </div>
                                                <Input
                                                    type="number"
                                                    min={1}
                                                    max={5}
                                                    value={form.skala_kemungkinan_aktual}
                                                    onChange={(e) => setField('skala_kemungkinan_aktual', e.target.value)}
                                                    placeholder="Auto/pilih 1-5"
                                                />
                                            </div>
                                        </div>
                                        {row.skala_risiko_aktual !== null && (
                                            <p className="text-muted-foreground text-xs">
                                                Skala Risiko Aktual tersimpan: <strong>{row.skala_risiko_aktual}</strong> (dihitung ulang otomatis
                                                saat disimpan)
                                            </p>
                                        )}

                                        <RiskMatrixPickerDialog
                                            open={matrixPickerOpen}
                                            onOpenChange={setMatrixPickerOpen}
                                            matriks={riskReference.matriksRisiko}
                                            kriteriaDampak={riskReference.kriteriaDampak}
                                            kriteriaKemungkinan={riskReference.kriteriaKemungkinan}
                                            titikDitampilkan={['inheren', 'residual', 'target', 'aktual']}
                                            titikBisaDiubah={['aktual']}
                                            nilai={{
                                                inheren: { dampak: row.skala_dampak_inheren, kemungkinan: row.skala_kemungkinan_inheren },
                                                residual: { dampak: row.skala_dampak, kemungkinan: row.skala_kemungkinan },
                                                target: { dampak: row.skala_dampak_target, kemungkinan: row.skala_kemungkinan_target },
                                                aktual: {
                                                    dampak: Number(form.skala_dampak_aktual) || null,
                                                    kemungkinan: Number(form.skala_kemungkinan_aktual) || null,
                                                },
                                            }}
                                            onPilih={(_titik, dampak, kemungkinan) => {
                                                setField('skala_dampak_aktual', String(dampak));
                                                setField('skala_kemungkinan_aktual', String(kemungkinan));
                                            }}
                                        />
                                    </>
                                )}
                            </div>
                        )}

                        <div className="flex flex-wrap items-center justify-end gap-2 sm:col-span-2">
                            {tampilkanStatus && <StatusDraf status={statusDraf} className="mr-auto" />}
                            <Button type="button" variant="outline" size="sm" onClick={() => setEditing(false)}>
                                Batal
                            </Button>
                            <Button type="button" size="sm" onClick={save} disabled={saving}>
                                Simpan
                            </Button>
                        </div>
                    </div>
                )}
            </CardContent>
        </Card>
    );
}

// useRowSearch butuh field `id: number` unik per baris — RtpRow tidak
// punya id tunggal (kuncinya kombinasi rtp_sumber_tipe+rtp_sumber_id), jadi
// diberi id sintetis dari index array saat masuk ke hook, TANPA mengubah
// bentuk data asli row.* yang dipakai di tempat lain.
type SearchableRtpRow = RtpRow & { id: number; [key: string]: unknown };

type StatusFilter = 'semua' | 'sudah' | 'belum';

export default function Form89({ opdOptions, opdId, tahun, isAdmin, triwulanOptions, triwulanLabels, rows, riskReference }: PageProps) {
    // Filter Form 8/Form 9 SENGAJA dipisah (bukan satu filter "sudah/belum
    // diisi" gabungan) — kasus nyata di lapangan: OPD sudah isi Rencana
    // Pengkomunikasian (Form 8) tapi Pemantauannya (Form 9) belum sempat
    // dicatat, atau sebaliknya. Filter gabungan tidak bisa membedakan kedua
    // kasus itu dari "keduanya sudah"/"keduanya belum".
    const [form8Filter, setForm8Filter] = useState<StatusFilter>('semua');
    const [form9Filter, setForm9Filter] = useState<StatusFilter>('semua');

    const filteredRows = rows.filter((row) => {
        if (form8Filter === 'sudah' && !isForm8Filled(row)) return false;
        if (form8Filter === 'belum' && isForm8Filled(row)) return false;
        if (form9Filter === 'sudah' && !isForm9Filled(row)) return false;
        if (form9Filter === 'belum' && isForm9Filled(row)) return false;
        return true;
    });
    const searchableRows: SearchableRtpRow[] = filteredRows.map((row, index) => ({ ...row, id: index }));

    // Badge OPD/Tahun per-card relevan HANYA saat sedang lintas-OPD ("Semua
    // OPD", cuma bisa admin) atau lintas-tahun ("Semua Tahun") — kalau sudah
    // dipersempit ke 1 OPD + 1 tahun spesifik, semua card pasti dari OPD/tahun
    // yg sama, badge itu jadi berulang tanpa informasi baru.
    const showOpdKolom = opdId === null || tahun === null;

    const navigate = (nextOpdId: number | null, nextTahun: number | null) => {
        router.get(
            '/monitoring-evaluasi/8-9',
            { opd_id: nextOpdId ?? undefined, tahun: nextTahun ?? undefined },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const {
        searchInput,
        setSearchInput,
        activeQuery,
        matches,
        currentMatchIndex,
        currentMatchId,
        registerRowRef,
        runSearch,
        jumpToMatch,
        clearSearch,
        handleKeyDown,
    } = useRowSearch(searchableRows, ['label', 'konteks']);

    return (
        <AppLayout>
            <Head title="8-9 Monitoring RTP" />
            <div className="space-y-4 p-4">
                <div>
                    <h1 className="text-xl font-semibold tracking-tight md:text-2xl">8-9 — Monitoring RTP (Komunikasi &amp; Pemantauan)</h1>
                    <p className="text-muted-foreground text-sm">
                        Rencana &amp; Realisasi Pengkomunikasian (Form 8) dan Pemantauan (Form 9) atas Kegiatan Pengendalian — sesuai Lampiran 5
                        Perdep PPKD No.4/2019. Satu baris di bawah mewakili satu RTP yang sudah diisi di Form Input Risiko (IRS/IRO) atau RTP CEE (1d)
                        — lengkapi kolom komunikasi &amp; pemantauannya di sini.
                    </p>
                </div>

                {/* Picker khusus halaman ini (bukan OpdTahunPicker shared CEE) —
            mendukung opsi "Semua OPD" (admin/super-admin saja) & "Semua
            Tahun", karena monitoring RTP memang wajar dilihat lintas-tahun
            (target pelaksanaan RTP bisa tahun depan/lebih) dan admin perlu
            pandangan lintas-OPD, beda dari CEE yg selalu wajib 1 OPD+1 tahun. */}
                <div className="flex flex-wrap items-end gap-3">
                    {isAdmin && (
                        <div className="min-w-64 space-y-1">
                            <Label>OPD</Label>
                            <Select value={opdId ? String(opdId) : 'all'} onValueChange={(v) => navigate(v === 'all' ? null : Number(v), tahun)}>
                                <SelectTrigger>
                                    <SelectValue placeholder="Semua OPD" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all">Semua OPD</SelectItem>
                                    {opdOptions.map((opd) => (
                                        <SelectItem key={opd.id} value={String(opd.id)}>
                                            {opd.nama}
                                        </SelectItem>
                                    ))}
                                </SelectContent>
                            </Select>
                        </div>
                    )}
                    <div className="w-40 space-y-1">
                        <Label>Tahun Dinilai Risiko</Label>
                        <Select value={tahun ? String(tahun) : 'all'} onValueChange={(v) => navigate(opdId, v === 'all' ? null : Number(v))}>
                            <SelectTrigger>
                                <SelectValue placeholder="Semua Tahun" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">Semua Tahun</SelectItem>
                                {Array.from({ length: 7 }, (_, i) => new Date().getFullYear() + 2 - i).map((y) => (
                                    <SelectItem key={y} value={String(y)}>
                                        {y}
                                    </SelectItem>
                                ))}
                            </SelectContent>
                        </Select>
                    </div>
                    <div className="w-48 space-y-1">
                        <Label>Status Form 8</Label>
                        <Select value={form8Filter} onValueChange={(v) => setForm8Filter(v as StatusFilter)}>
                            <SelectTrigger>
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="semua">Semua</SelectItem>
                                <SelectItem value="sudah">Sudah diisi</SelectItem>
                                <SelectItem value="belum">Belum diisi</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                    <div className="w-48 space-y-1">
                        <Label>Status Form 9</Label>
                        <Select value={form9Filter} onValueChange={(v) => setForm9Filter(v as StatusFilter)}>
                            <SelectTrigger>
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="semua">Semua</SelectItem>
                                <SelectItem value="sudah">Sudah diisi</SelectItem>
                                <SelectItem value="belum">Belum diisi</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                </div>

                {rows.length === 0 ? (
                    <Card>
                        <CardContent className="text-muted-foreground p-8 text-center text-sm">
                            Belum ada RTP{opdId || tahun ? ' untuk filter ini' : ''} — isi dulu Rencana Tindak Pengendalian di Form Input IRS/IRO atau
                            RTP CEE (1d).
                        </CardContent>
                    </Card>
                ) : filteredRows.length === 0 ? (
                    <Card>
                        <CardContent className="text-muted-foreground p-8 text-center text-sm">
                            Tidak ada RTP yang cocok dengan filter Status Form 8/Form 9 yang dipilih.
                        </CardContent>
                    </Card>
                ) : (
                    <>
                        <div className="flex items-center gap-2">
                            <div className="relative max-w-md flex-1">
                                <Search className="text-muted-foreground pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2" />
                                <Input
                                    value={searchInput}
                                    onChange={(e) => setSearchInput(e.target.value)}
                                    onKeyDown={handleKeyDown}
                                    placeholder="Cari uraian RTP/konteks risiko... (Enter untuk cari/lanjut)"
                                    className="pr-9 pl-9"
                                />
                                {searchInput && (
                                    <button
                                        type="button"
                                        onClick={clearSearch}
                                        className="text-muted-foreground hover:text-foreground absolute top-1/2 right-3 -translate-y-1/2"
                                    >
                                        <X className="h-4 w-4" />
                                    </button>
                                )}
                            </div>
                            <Button type="button" onClick={runSearch}>
                                Cari
                            </Button>
                            {activeQuery && matches.length > 0 && (
                                <div className="flex items-center gap-1">
                                    <span className="text-muted-foreground mr-1 text-sm whitespace-nowrap">
                                        {currentMatchIndex + 1} / {matches.length}
                                    </span>
                                    <Button type="button" variant="outline" size="icon" onClick={() => jumpToMatch(currentMatchIndex - 1)}>
                                        <ChevronUp className="h-4 w-4" />
                                    </Button>
                                    <Button type="button" variant="outline" size="icon" onClick={() => jumpToMatch(currentMatchIndex + 1)}>
                                        <ChevronDown className="h-4 w-4" />
                                    </Button>
                                </div>
                            )}
                        </div>
                        {activeQuery && (
                            <p className="text-muted-foreground text-sm">
                                {matches.length > 0
                                    ? `Ditemukan ${matches.length} hasil untuk "${activeQuery}".`
                                    : `Tidak ada hasil untuk "${activeQuery}".`}
                            </p>
                        )}

                        <div className="space-y-3">
                            {searchableRows.map((row) => (
                                <RtpRowCard
                                    key={`${row.rtp_sumber_tipe}-${row.rtp_sumber_id}`}
                                    row={row}
                                    triwulanOptions={triwulanOptions}
                                    triwulanLabels={triwulanLabels}
                                    showOpdKolom={showOpdKolom}
                                    riskReference={riskReference}
                                    activeQuery={activeQuery}
                                    isCurrent={currentMatchId === row.id}
                                    registerRowRef={registerRowRef}
                                    rowId={row.id}
                                />
                            ))}
                        </div>
                    </>
                )}
            </div>
        </AppLayout>
    );
}

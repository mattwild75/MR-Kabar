import { RiwayatBaris } from '@/components/riwayat-baris';
import { PesanGalatServer, StatusDraf } from '@/components/status-draf';
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
    AlertDialogTrigger,
} from '@/components/ui/alert-dialog';
import AutocompleteSelect from '@/components/ui/autocomplete-select';
import AutocompleteTextarea from '@/components/ui/autocomplete-textarea';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import CategorizedTextarea from '@/components/ui/categorized-textarea';
import DaftarIsianWajib from '@/components/ui/daftar-isian-wajib';
import { Dialog, DialogContent, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import ExistingControlToggleSection, { penilaianTabelLengkap } from '@/components/ui/existing-control-toggle-section';
import FieldInfoPopover from '@/components/ui/field-info-popover';
import HighlightText from '@/components/ui/highlight-text';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import MultiCategoryTextarea from '@/components/ui/multi-category-textarea';
import OpdFillStatusPanel from '@/components/ui/opd-fill-status-panel';
import OpdPicker, { type OpdOption } from '@/components/ui/opd-picker';
import PeriodeTahunPicker from '@/components/ui/periode-tahun-picker';
import ReferenceDialogTrigger from '@/components/ui/reference-dialog-trigger';
import RiskCascadeInfo from '@/components/ui/risk-cascade-info';
import RiskMatrixPickerDialog from '@/components/ui/risk-matrix-picker-dialog';
import RtpCategoryText from '@/components/ui/rtp-category-text';
import SkorTargetAktualSection from '@/components/ui/skor-target-aktual-section';
import SortableTh from '@/components/ui/sortable-th';
import StrukturPengelolaanRisikoInfo from '@/components/ui/struktur-pengelolaan-risiko-info';
import TahunAktifBadge from '@/components/ui/tahun-aktif-badge';
import { pastikanTersimpan, useDrafFormulir } from '@/hooks/use-draf-formulir';
import { useRowSearch } from '@/hooks/use-row-search';
import { useSortableRows } from '@/hooks/use-sortable-rows';
import { useIsDemo, useIsViewer } from '@/hooks/use-viewer';
import AppLayout from '@/layouts/app-layout';
import { unggahTertunda } from '@/lib/bukti-tertunda';
import { IRS_FIELD_INFO, PENYEBAB_KATEGORI_INFO, RESPON_RISIKO_KATEGORI_INFO } from '@/lib/irs-field-info';
import {
    C_UC_OPTIONS,
    PENYEBAB_5M_KATEGORI,
    PENYEBAB_GROUP_LABELS,
    RESPON_RISIKO_GROUP_LABELS,
    RESPON_RISIKO_KATEGORI,
    computeSumberSebabRisiko,
    penyebabKategoriSuffix,
} from '@/lib/irs-reference-data';
import { canManageRow } from '@/lib/ownership';
import { periksaIsianRisiko } from '@/lib/periksa-isian-risiko';
import { riskLevelClassNameWithHover } from '@/lib/risk-level';
import { Head, router, useForm, usePage } from '@inertiajs/react';
import { ChevronDown, ChevronUp, Edit, Grid3x3, Plus, Search, Trash2, X } from 'lucide-react';
import { Fragment, useEffect, useState } from 'react';
import { toast } from 'sonner';

// "NOMOR URUT RISIKO" tidak ada di FIELDS — dihitung otomatis oleh backend
// per kelompok Sasaran RPJMD, bukan diinput manual.
const FIELDS = [
    'SASARAN RPJMD',
    'URAIAN RISIKO',
    'TAHUN DINILAI RISIKO',
    'JENIS RISIKO',
    'ENTITAS PD YANG MENILAI',
    'PEMILIK RISIKO',
    'URAIAN PENYEBAB RISIKO',
    'SUMBER SEBAB RISIKO',
    'C / UC',
    'URAIAN DAMPAK RISIKO',
    'PIHAK YANG TERKENA DAMPAK RISIKO',
    'URAIAN PENGENDALIAN YANG SUDAH ADA',
    'KATEGORI EXISTING CONTROL',
    'CELAH PENGENDALIAN',
    'RENCANA TINDAK PENGENDALIAN',
    'UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN',
    'PENANGGUNG JAWAB PENGENDALIAN',
    'TRIWULAN',
    'TAHUN TARGET PENYELESAIAN',
] as const;

type FieldName = (typeof FIELDS)[number];

// Pembagian formulir menjadi empat bagian bernomor: judul bagian disisipkan
// sebelum kolom pertama tiap bagian, dan bilah lompat di atas formulir
// menggulir ke sana. Hanya penataan tampilan — kolom dan urutannya tetap.
const BAGIAN_FORM: Partial<Record<FieldName, string>> = {
    'SASARAN RPJMD': 'Identitas Risiko',
    'URAIAN PENYEBAB RISIKO': 'Penyebab dan Dampak',
    'URAIAN PENGENDALIAN YANG SUDAH ADA': 'Pengendalian yang Ada',
    'RENCANA TINDAK PENGENDALIAN': 'Rencana Tindak Pengendalian',
};

interface IrsRow {
    id: number;
    [key: string]: string | number | null;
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

interface MatrixCell {
    dampak: number;
    kemungkinan: number;
    skala_risiko: number | null;
    warna_class: string;
}

interface RiskLevelRow {
    label: string;
    skala_min: number;
    skala_max: number;
    warna_class: string;
}

interface RiskReference {
    kriteriaDampak: KriteriaDampakRow[];
    kriteriaKemungkinan: KriteriaKemungkinanRow[];
    matriksRisiko: {
        dampakLabels: string[];
        kemungkinanLabels: string[];
        cells: MatrixCell[];
    };
    riskLevels: RiskLevelRow[];
}

interface PageProps {
    rows: IrsRow[];
    fieldOptions: Record<string, string[]>;
    opdOptions: string[];
    opdList: { id: number; nama: string }[];
    opdFillStatus: Record<number, { jumlah_baris: number; sudah_mulai: boolean }>;
    jenisRisikoOptions: string[];
    entitasPenilaiOptions: string[];
    riskReference: RiskReference;
    triwulanOptions: string[];
    triwulanLabels: Record<string, string>;
    sasaranRpjmdKodes: Record<string, string>;
    currentUserId: number | null;
    isAdmin: boolean;
    currentUserOpdNama: string | null;
    tahunAktif: string | number;
    tahun: number | null;
    tahunOptions: number[];
    opdId: number | null;
    opdSaringanOptions: OpdOption[];
    batasKarakter: Record<string, number>;
}

const EXTRA_SCALE_FIELDS = [
    'SKALA DAMPAK',
    'SKALA KEMUNGKINAN',
    'SKALA DAMPAK INHEREN',
    'SKALA KEMUNGKINAN INHEREN',
    'KATEGORI PROYEKSI RTP',
    'SKALA DAMPAK TARGET',
    'SKALA KEMUNGKINAN TARGET',
] as const;

type FormData = Record<FieldName, string> & Record<(typeof EXTRA_SCALE_FIELDS)[number], string>;

const emptyForm = (): FormData => {
    const obj = {} as FormData;
    FIELDS.forEach((f) => (obj[f] = ''));
    EXTRA_SCALE_FIELDS.forEach((f) => (obj[f] = ''));
    return obj;
};

// Warna badge Skala Risiko sekarang bersumber dari tabel risk_levels (bisa
// diedit Admin/Super Admin lewat Settings > Keterangan Pendukung), bukan
// lagi threshold hardcoded — lihat RiskReferenceDataService::warnaForSkala().
// Logika lookup band diekstrak ke @/lib/risk-level.ts (SEBELUMNYA
// diduplikasi persis di ~10 file lain — irs_pd/iro_pd/dashboard/dst).
const skalaBadgeClass = riskLevelClassNameWithHover;

export default function IrsIndex({
    rows,
    fieldOptions,
    opdOptions,
    opdList,
    opdFillStatus,
    jenisRisikoOptions,
    entitasPenilaiOptions,
    riskReference,
    triwulanOptions,
    triwulanLabels,
    sasaranRpjmdKodes,
    currentUserId,
    isAdmin,
    currentUserOpdNama,
    tahunAktif,
    tahun,
    tahunOptions,
    opdId,
    opdSaringanOptions,
    batasKarakter,
}: PageProps) {
    const isViewer = useIsViewer();
    const isDemo = useIsDemo();
    const [dialogOpen, setDialogOpen] = useState(false);
    const [editing, setEditing] = useState<IrsRow | null>(null);
    const [refDialog, setRefDialog] = useState<null | 'jenis' | 'entitas' | 'dampak' | 'kemungkinan' | 'matriks'>(null);
    const [matrixPickerOpen, setMatrixPickerOpen] = useState(false);
    const [existingControlStatus, setExistingControlStatus] = useState<'ya' | 'tidak' | null>(null);
    // true sesudah Simpan pernah ditekan: daftar isian wajib yang kurang tampil
    // di bawah formulir dan berkurang seketika saat isian dilengkapi.
    const [cobaSimpan, setCobaSimpan] = useState(false);
    // true saat form dibuka dari tombol "Input ke Register Risiko" di Rekap
    // Lapor Kejadian — Uraian Risiko/Penyebab/OPD sudah terisi otomatis dari
    // laporan warga, TAPI Sumber Sebab (Internal/Eksternal) & C/UC TIDAK ikut
    // ter-prefill (butuh penilaian manual petugas, tidak bisa ditebak dari
    // laporan warga) — banner ini mengingatkan supaya tidak terlewat.
    const [prefillFromLaporan, setPrefillFromLaporan] = useState(false);

    const { data, setData, post, put, processing, reset, errors, clearErrors } = useForm<FormData>(emptyForm());
    // Draf otomatis per baris selama dialog terbuka, di peramban dan di sistem
    // (keputusan pemilik 10 Des 2026: isian tidak boleh hilang walau simpan
    // gagal); dihapus setelah tersimpan.
    const { hapusDraf, statusDraf } = useDrafFormulir('irs-pemda-' + (editing?.id ?? 'baru'), data, (d) => setData(d), dialogOpen, {
        server: !isViewer && !isDemo,
    });
    const komponenHalaman = usePage().component;
    // Pesan dari GalatKirimanFormulir (app/Support) bila penyimpanan gagal di server.
    const galatServer = (errors as Record<string, string | undefined>).galat_server;
    const isianKurang = periksaIsianRisiko(data, {
        kolomKonteks: 'SASARAN RPJMD',
        labelKonteks: 'Sasaran RPJMD',
        existingControlStatus,
    });

    const {
        searchInput,
        setSearchInput,
        activeQuery,
        matches,
        matchedFieldsByRow,
        currentMatchIndex,
        currentMatchId,
        registerRowRef,
        runSearch,
        searchFor,
        highlightRow,
        jumpToMatch,
        clearSearch,
        handleKeyDown,
    } = useRowSearch(rows, [...FIELDS, 'SKALA DAMPAK', 'SKALA KEMUNGKINAN', 'SKALA RISIKO', 'SKALA PRIORITAS', 'NOMOR URUT RISIKO']);

    // Dibuka dari widget rincian risiko Dashboard (tombol "Buka Daftar",
    // ?highlight_id={id}) — langsung scroll+sorot baris tujuan tanpa perlu
    // mengetik apapun di kolom pencarian, sama pola dgn hasil pencarian teks.
    useEffect(() => {
        const params = new URLSearchParams(window.location.search);
        const highlightId = params.get('highlight_id');
        if (highlightId) {
            highlightRow(Number(highlightId));
            // Bersihkan highlight_id dari URL (sama pola dgn prefill_uraian_risiko
            // di bawah) supaya refresh halaman tidak memicu sorot ulang.
            params.delete('highlight_id');
            const qs = params.toString();
            window.history.replaceState({}, '', window.location.pathname + (qs ? `?${qs}` : ''));
        }
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, []);

    const { sortedRows, sortField, sortDirection, toggleSort } = useSortableRows(rows);

    // Kolom yang SUDAH tampil di tabel (dan sudah disorot HighlightText di
    // sel-nya sendiri) — field match selain ini perlu ditampilkan terpisah
    // di bawah baris, karena pengguna tidak akan melihat cuplikannya di
    // mana pun kalau tidak begitu (lihat catatan di PIHAK YANG TERKENA
    // DAMPAK RISIKO yang cuma ada di dialog Edit, bukan kolom tabel).
    const VISIBLE_COLUMNS = new Set([
        'SASARAN RPJMD',
        'URAIAN RISIKO',
        'JENIS RISIKO',
        'ENTITAS PD YANG MENILAI',
        'PEMILIK RISIKO',
        'RENCANA TINDAK PENGENDALIAN',
        'PENANGGUNG JAWAB PENGENDALIAN',
        'UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN',
    ]);

    const openCreate = () => {
        setEditing(null);
        setCobaSimpan(false);
        clearErrors();
        setPrefillFromLaporan(false);
        reset();
        const values = emptyForm();
        if (currentUserOpdNama) {
            values['ENTITAS PD YANG MENILAI'] = currentUserOpdNama;
        }
        values['TAHUN DINILAI RISIKO'] = String(tahunAktif);
        setData(values);
        setDialogOpen(true);
    };

    // Prefill dari tombol "Input ke Register Risiko" di Rekap Lapor Kejadian
    // Risiko (lihat lapor-kejadian/Rekap.tsx) — dibaca sekali saat mount, lalu
    // query string dibersihkan dari URL supaya tidak ter-prefill ulang kalau
    // halaman di-refresh manual.
    useEffect(() => {
        const params = new URLSearchParams(window.location.search);
        const uraian = params.get('prefill_uraian_risiko');
        if (!uraian) return;

        openCreate();
        setData((prev) => ({
            ...prev,
            'URAIAN RISIKO': uraian,
            'URAIAN PENYEBAB RISIKO': params.get('prefill_penyebab_risiko') ?? '',
            'UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN': params.get('prefill_opd') ?? '',
        }));
        setPrefillFromLaporan(true);

        window.history.replaceState({}, '', window.location.pathname);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, []);

    const openEdit = (row: IrsRow) => {
        setCobaSimpan(false);
        clearErrors();
        setEditing(row);
        setPrefillFromLaporan(false);
        const values = emptyForm();
        // Kolom berangka (mis. skala) datang sebagai number; formulir dan pemeriksa isian butuh teks.
        FIELDS.forEach((f) => (values[f] = row[f] != null ? String(row[f]) : ''));
        EXTRA_SCALE_FIELDS.forEach((f) => (values[f] = row[f] != null ? String(row[f]) : ''));
        setData(values);
        setDialogOpen(true);
    };

    const handleSubmit = (e: { preventDefault: () => void }) => {
        e.preventDefault();
        setCobaSimpan(true);
        if (isianKurang.length > 0) {
            toast.error(`${isianKurang.length} isian wajib belum lengkap — lihat daftarnya di bawah formulir.`);
            setTimeout(() => document.getElementById('daftar-isian-wajib')?.scrollIntoView({ behavior: 'smooth', block: 'center' }), 50);
            return;
        }

        if (editing) {
            put(`/irs_pemda/${editing.id}`, {
                onSuccess: (halaman) => {
                    if (!pastikanTersimpan(halaman, komponenHalaman)) return;
                    toast.success('Data berhasil diperbarui.');
                    hapusDraf();
                    setDialogOpen(false);
                },
                onError: (galat) => {
                    // Pesan galat_server ditampilkan layout untuk semua halaman.
                    if (!galat.galat_server) toast.error('Gagal memperbarui data.');
                },
            });
        } else {
            post('/irs_pemda', {
                onSuccess: (halaman) => {
                    if (!pastikanTersimpan(halaman, komponenHalaman)) return;
                    toast.success('Data berhasil ditambahkan.');
                    hapusDraf();
                    setDialogOpen(false);
                    // Bukti dukung yang tadi dipilih sebelum barisnya ada, kini punya
                    // nomor baris untuk ditempelkan - jadi terunggah sendiri, tanpa
                    // pengisinya perlu membuka barisnya lagi.
                    unggahTertunda('irs_pemda', (halaman?.props as { flash?: { createdRiskId?: number } })?.flash?.createdRiskId);
                },
                onError: (galat) => {
                    // Pesan galat_server ditampilkan layout untuk semua halaman.
                    if (!galat.galat_server) toast.error('Gagal menambahkan data.');
                },
            });
        }
    };

    const handleDelete = (id: number) => {
        router.delete(`/irs_pemda/${id}`, {
            onSuccess: () => toast.success('Data berhasil dihapus.'),
            onError: () => toast.error('Gagal menghapus data.'),
        });
    };

    return (
        <AppLayout>
            <Head title="I_b_IRS_Pemda" />

            <div className="space-y-4 p-4">
                <div className="flex items-start justify-between gap-4">
                    <div>
                        <h1 className="text-xl font-semibold tracking-tight md:text-2xl">I_b_IRS_Pemda</h1>
                        <p className="text-muted-foreground text-sm">
                            Identifikasi Risiko Strategis Pemda — analisis risiko terhadap pencapaian Sasaran RPJMD.
                        </p>
                        <div className="mt-3 flex flex-wrap items-end gap-3">
                            <TahunAktifBadge tahunAktif={tahunAktif} editable={isAdmin} />
                            {/* Penunjuk di kiri menetapkan tahun BAWAAN untuk baris baru;
                  pemilih di kanan menentukan tahun mana yang sedang DILIHAT.
                  Keduanya sengaja terpisah: melihat tahun lalu tidak boleh
                  ikut mengubah tahun aktif seluruh Pemda. */}
                            <OpdPicker routeName="/irs_pemda" options={opdSaringanOptions} nilai={opdId} tambahan={{ tahun: tahun ?? 'semua' }} />
                            <PeriodeTahunPicker
                                routeName="/irs_pemda"
                                jenis="tahun"
                                options={tahunOptions}
                                nilai={tahun}
                                tambahan={{ opd_id: opdId ?? 'semua' }}
                            />
                        </div>
                    </div>
                    {/* Disembunyikan untuk akun hanya-baca (peran eksekutif dan apip).
                        Sebelumnya tombol ini selalu tampil: akun peninjau menekannya,
                        dialognya terbuka, lalu penyimpanannya ditolak ViewerReadOnly di
                        server. Larangannya memang sudah benar, yang keliru cuma tombolnya
                        yang mengundang. */}
                    {!isViewer && (
                        <Button onClick={openCreate}>
                            <Plus className="mr-2 h-4 w-4" />
                            Tambah Data
                        </Button>
                    )}
                </div>

                <RiskCascadeInfo />
                <StrukturPengelolaanRisikoInfo />

                {isAdmin && <OpdFillStatusPanel opdOptions={opdList} opdStatus={opdFillStatus} onSelect={searchFor} selectedOpdNama={searchInput} />}

                <div className="flex items-center gap-2">
                    <div className="relative max-w-md flex-1">
                        <Search className="text-muted-foreground pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2" />
                        <Input
                            value={searchInput}
                            onChange={(e) => setSearchInput(e.target.value)}
                            onKeyDown={handleKeyDown}
                            placeholder="Cari di semua kolom data risiko... (Enter untuk cari/lanjut)"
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
                        {matches.length > 0 ? `Ditemukan ${matches.length} hasil untuk "${activeQuery}".` : `Tidak ada hasil untuk "${activeQuery}".`}
                    </p>
                )}

                {/* Tabel dibungkus card dengan tinggi tetap (mirip jendela diagram
            di halaman Visualisasi Hirarki) — scroll horizontal & vertikal
            terkurung DI DALAM card ini, terpisah dari scroll halaman utama,
            supaya sidebar/layout luar tidak pernah ikut melebar. */}
                <div className="max-h-[70vh] overflow-auto rounded-md border">
                    <table className="min-w-full border-separate border-spacing-0 text-sm">
                        <thead className="bg-muted sticky top-0 z-10">
                            <tr>
                                <th className="bg-muted sticky left-0 z-20 w-14 min-w-14 border px-3 py-2 text-center font-semibold whitespace-nowrap">
                                    No
                                </th>
                                <SortableTh
                                    field="SASARAN RPJMD"
                                    label="Sasaran RPJMD"
                                    activeField={sortField}
                                    direction={sortDirection}
                                    onSort={toggleSort}
                                    className="bg-muted sticky left-14 z-20 w-56 min-w-56 whitespace-nowrap shadow-[4px_0_6px_-4px_rgba(0,0,0,0.15)]"
                                />
                                <SortableTh
                                    field="URAIAN RISIKO"
                                    label="Uraian Risiko"
                                    activeField={sortField}
                                    direction={sortDirection}
                                    onSort={toggleSort}
                                />
                                <SortableTh
                                    field="TAHUN DINILAI RISIKO"
                                    label="Tahun"
                                    activeField={sortField}
                                    direction={sortDirection}
                                    onSort={toggleSort}
                                />
                                <SortableTh
                                    field="JENIS RISIKO"
                                    label="Jenis Risiko"
                                    activeField={sortField}
                                    direction={sortDirection}
                                    onSort={toggleSort}
                                />
                                <SortableTh
                                    field="ENTITAS PD YANG MENILAI"
                                    label="Entitas PD yang Menilai"
                                    activeField={sortField}
                                    direction={sortDirection}
                                    onSort={toggleSort}
                                    className="max-w-[10rem] whitespace-normal"
                                />
                                <SortableTh
                                    field="PEMILIK RISIKO"
                                    label="Pemilik Risiko"
                                    activeField={sortField}
                                    direction={sortDirection}
                                    onSort={toggleSort}
                                />
                                <SortableTh
                                    field="SKALA RISIKO"
                                    label="Skala Risiko"
                                    activeField={sortField}
                                    direction={sortDirection}
                                    onSort={toggleSort}
                                />
                                <SortableTh
                                    field="SKALA PRIORITAS"
                                    label="Prioritas"
                                    activeField={sortField}
                                    direction={sortDirection}
                                    onSort={toggleSort}
                                />
                                <SortableTh
                                    field="RENCANA TINDAK PENGENDALIAN"
                                    label="RTP"
                                    activeField={sortField}
                                    direction={sortDirection}
                                    onSort={toggleSort}
                                />
                                <SortableTh
                                    field="PENANGGUNG JAWAB PENGENDALIAN"
                                    label="Penanggung Jawab Pengendalian"
                                    activeField={sortField}
                                    direction={sortDirection}
                                    onSort={toggleSort}
                                    className="max-w-[10rem] whitespace-normal"
                                />
                                <SortableTh
                                    field="UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN"
                                    label="Unit/OPD Penanggung Jawab"
                                    activeField={sortField}
                                    direction={sortDirection}
                                    onSort={toggleSort}
                                    className="max-w-[10rem] whitespace-normal"
                                />
                                <th className="border px-3 py-2 text-left font-semibold whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {sortedRows.length > 0 ? (
                                sortedRows.map((row) => {
                                    const skalaRisiko = row['SKALA RISIKO'] != null ? Number(row['SKALA RISIKO']) : null;
                                    const isCurrent = currentMatchId === row.id;
                                    // Field yang cocok tapi TIDAK ada sebagai kolom tabel di atas —
                                    // tanpa ini pengguna tidak akan melihat di mana kata kunci itu
                                    // berada kalau kebetulan ada di field seperti "Pihak Terkena
                                    // Dampak Risiko" yang cuma muncul di dialog Edit.
                                    const hiddenFieldMatches = (matchedFieldsByRow.get(row.id) ?? []).filter((m) => !VISIBLE_COLUMNS.has(m.field));
                                    return (
                                        <Fragment key={row.id}>
                                            <tr
                                                ref={(el) => registerRowRef(row.id, el)}
                                                className={`hover:bg-muted/10 border-t ${isCurrent ? 'ring-2 ring-orange-500 ring-inset' : ''}`}
                                            >
                                                <td className="bg-card sticky left-0 z-[5] w-14 min-w-14 border px-3 py-2 text-center align-top">
                                                    {row['NOMOR URUT RISIKO'] ?? '-'}
                                                </td>
                                                <td className="bg-card sticky left-14 z-[5] w-56 max-w-xs min-w-56 border px-3 py-2 align-top whitespace-normal shadow-[4px_0_6px_-4px_rgba(0,0,0,0.15)]">
                                                    {sasaranRpjmdKodes[String(row['SASARAN RPJMD'] ?? '')] && (
                                                        <p className="text-muted-foreground mb-0.5 text-xs font-medium">
                                                            Kode: {sasaranRpjmdKodes[String(row['SASARAN RPJMD'] ?? '')]}
                                                        </p>
                                                    )}
                                                    <HighlightText text={String(row['SASARAN RPJMD'] ?? '-')} query={activeQuery} />
                                                </td>
                                                <td className="max-w-xs border px-3 py-2 align-top whitespace-normal">
                                                    <HighlightText text={String(row['URAIAN RISIKO'] ?? '-')} query={activeQuery} />
                                                </td>
                                                <td className="border px-3 py-2 text-center align-top whitespace-nowrap">
                                                    {row['TAHUN DINILAI RISIKO'] ?? '-'}
                                                </td>
                                                <td className="border px-3 py-2 align-top">
                                                    <HighlightText text={String(row['JENIS RISIKO'] ?? '-')} query={activeQuery} />
                                                </td>
                                                <td className="border px-3 py-2 align-top">
                                                    <HighlightText text={String(row['ENTITAS PD YANG MENILAI'] ?? '-')} query={activeQuery} />
                                                </td>
                                                <td className="border px-3 py-2 align-top">
                                                    <HighlightText text={String(row['PEMILIK RISIKO'] ?? '-')} query={activeQuery} />
                                                </td>
                                                <td className="border px-3 py-2 text-center align-top">
                                                    <Badge className={skalaBadgeClass(skalaRisiko, riskReference.riskLevels)}>
                                                        {skalaRisiko ?? '-'}
                                                    </Badge>
                                                </td>
                                                <td className="border px-3 py-2 text-center align-top">{row['SKALA PRIORITAS'] ?? '-'}</td>
                                                <td className="max-w-xs border px-3 py-2 align-top whitespace-normal">
                                                    <RtpCategoryText text={String(row['RENCANA TINDAK PENGENDALIAN'] ?? '-')} query={activeQuery} />
                                                </td>
                                                <td className="max-w-xs border px-3 py-2 align-top whitespace-normal">
                                                    <HighlightText text={String(row['PENANGGUNG JAWAB PENGENDALIAN'] ?? '-')} query={activeQuery} />
                                                </td>
                                                <td className="max-w-xs border px-3 py-2 align-top whitespace-normal">
                                                    <HighlightText
                                                        text={String(row['UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN'] ?? '-')}
                                                        query={activeQuery}
                                                    />
                                                </td>
                                                <td className="border px-3 py-2 align-top">
                                                    {canManageRow(row.user_id as number | null, currentUserId, isAdmin) ? (
                                                        <div className="flex gap-1">
                                                            <RiwayatBaris
                                                                jenis="irs_pemda"
                                                                id={row.id as number}
                                                                judul={String(row['URAIAN RISIKO'] ?? '')}
                                                            />
                                                            <Button variant="ghost" size="icon" onClick={() => openEdit(row)}>
                                                                <Edit className="h-4 w-4" />
                                                            </Button>
                                                            <AlertDialog>
                                                                <AlertDialogTrigger asChild>
                                                                    <Button
                                                                        variant="ghost"
                                                                        size="icon"
                                                                        className="text-muted-foreground hover:text-destructive"
                                                                    >
                                                                        <Trash2 className="h-4 w-4" />
                                                                    </Button>
                                                                </AlertDialogTrigger>
                                                                <AlertDialogContent>
                                                                    <AlertDialogHeader>
                                                                        <AlertDialogTitle>Hapus data risiko ini?</AlertDialogTitle>
                                                                        <AlertDialogDescription>
                                                                            Data risiko "{row['URAIAN RISIKO'] ?? '-'}" akan dihapus permanen.
                                                                        </AlertDialogDescription>
                                                                    </AlertDialogHeader>
                                                                    <AlertDialogFooter>
                                                                        <AlertDialogCancel>Batal</AlertDialogCancel>
                                                                        <AlertDialogAction
                                                                            onClick={() => handleDelete(row.id)}
                                                                            className="bg-destructive hover:bg-destructive/90"
                                                                        >
                                                                            Hapus
                                                                        </AlertDialogAction>
                                                                    </AlertDialogFooter>
                                                                </AlertDialogContent>
                                                            </AlertDialog>
                                                        </div>
                                                    ) : (
                                                        <span className="text-muted-foreground text-xs">Milik PIC lain</span>
                                                    )}
                                                </td>
                                            </tr>
                                            {hiddenFieldMatches.length > 0 && (
                                                <tr
                                                    className={`hover:bg-muted/40 transition-colors ${isCurrent ? 'ring-2 ring-orange-500 ring-inset' : ''}`}
                                                >
                                                    <td
                                                        colSpan={12}
                                                        className="border-x border-b bg-orange-50 px-3 py-2 text-xs dark:bg-orange-950/20"
                                                    >
                                                        {hiddenFieldMatches.map((m) => (
                                                            <div key={m.field} className="flex flex-wrap items-baseline gap-1">
                                                                <span className="text-muted-foreground font-semibold">Ditemukan di {m.field}:</span>
                                                                <span className="whitespace-normal">
                                                                    <HighlightText text={m.snippet} query={activeQuery} />
                                                                </span>
                                                            </div>
                                                        ))}
                                                    </td>
                                                </tr>
                                            )}
                                        </Fragment>
                                    );
                                })
                            ) : (
                                <tr>
                                    <td colSpan={12} className="text-muted-foreground p-4 text-center text-sm">
                                        Tidak ada data.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>

            {/* Dialog Tambah/Edit Data */}
            <Dialog open={dialogOpen} onOpenChange={(open) => open && setDialogOpen(true)}>
                <DialogContent
                    className="max-h-[90vh] max-w-5xl overflow-y-auto"
                    hideClose
                    onPointerDownOutside={(e) => e.preventDefault()}
                    onEscapeKeyDown={(e) => e.preventDefault()}
                >
                    <DialogHeader>
                        <DialogTitle>{isViewer ? 'Detail Data Risiko' : editing ? 'Edit Data Risiko' : 'Tambah Data Risiko'}</DialogTitle>
                    </DialogHeader>

                    <form
                        onSubmit={handleSubmit}
                        className="[&>div]:border-border/50 space-y-4 [&>div]:border-b [&>div]:pb-4 [&>div:last-child]:border-b-0 [&>div:last-child]:pb-0"
                    >
                        {prefillFromLaporan && (
                            <p className="rounded-md border border-amber-300 bg-amber-50 p-2 text-xs text-amber-800 dark:border-amber-800 dark:bg-amber-950/30 dark:text-amber-300">
                                Data ini diambil dari laporan warga — Uraian Risiko, Penyebab (7M+1E), dan OPD sudah terisi otomatis. Lengkapi juga{' '}
                                <strong>Sumber Sebab Risiko</strong> (Internal/Eksternal) dan <strong>C / UC</strong> di bawah sebelum menyimpan —
                                keduanya tidak dapat ditebak dari laporan warga dan butuh penilaian Anda.
                            </p>
                        )}
                        <nav
                            className="bg-background/95 sticky -top-6 z-10 -mx-1 flex flex-wrap gap-1.5 px-1 py-2 backdrop-blur"
                            aria-label="Bagian formulir"
                        >
                            {Object.values(BAGIAN_FORM).map((judul, i) => (
                                <button
                                    key={judul}
                                    type="button"
                                    onClick={() =>
                                        document.getElementById(`bagian-form-${i + 1}`)?.scrollIntoView({ behavior: 'smooth', block: 'start' })
                                    }
                                    className="border-border bg-card hover:border-primary hover:text-primary inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-xs font-medium transition-colors"
                                >
                                    <span className="bg-muted text-muted-foreground flex h-4 w-4 items-center justify-center rounded-full text-[10px] font-semibold tabular-nums">
                                        {i + 1}
                                    </span>
                                    {judul}
                                </button>
                            ))}
                        </nav>
                        {FIELDS.map((field) => {
                            const judulBagian = BAGIAN_FORM[field];
                            const nomorBagian = judulBagian ? Object.keys(BAGIAN_FORM).indexOf(field) + 1 : 0;
                            const elemen = (() => {
                                const info = IRS_FIELD_INFO[field];
                                const value = data[field];

                                // Unit/OPD Penanggung Jawab Pengendalian — institusi yg
                                // melaksanakan RTP (bisa berbeda dari Pemilik Risiko, lihat
                                // Perdep Bab II.B.4 & Form 6/7). Pakai combobox
                                // pilih-dari-daftar-OPD, sama seperti KRS_Pemda.
                                if (field === 'UNIT/OPD PENANGGUNG JAWAB PENGENDALIAN') {
                                    return (
                                        <div key={field} className="space-y-1">
                                            <div className="flex items-center gap-1.5">
                                                <Label htmlFor={field}>{field}</Label>
                                                {info && <FieldInfoPopover text={info} />}
                                            </div>
                                            <AutocompleteSelect
                                                value={value}
                                                onChange={(val) => setData(field, val)}
                                                options={opdOptions}
                                                placeholder="Pilih OPD"
                                            />
                                            {errors[field] && <p className="text-destructive text-sm">{errors[field]}</p>}
                                        </div>
                                    );
                                }

                                // Penanggung Jawab Pengendalian — JABATAN/pejabat spesifik yg
                                // berkompeten & berwenang membangun kontrol tsb (Perdep Form
                                // 6/7), levelnya proporsional dgn level risiko: Strategis
                                // Pemda -> Kepala Daerah, Strategis OPD -> Kepala OPD,
                                // Operasional -> Kabid/Kasubbag. Teks bebas, BUKAN combobox OPD.
                                if (field === 'PENANGGUNG JAWAB PENGENDALIAN') {
                                    return (
                                        <div key={field} className="space-y-1">
                                            <div className="flex items-center gap-1.5">
                                                <Label htmlFor={field}>{field}</Label>
                                                {info && <FieldInfoPopover text={info} />}
                                            </div>
                                            <AutocompleteTextarea
                                                id={field}
                                                value={value}
                                                onChange={(val) => setData(field, val)}
                                                options={fieldOptions[field] ?? []}
                                                rows={1}
                                            />
                                            {errors[field] && <p className="text-destructive text-sm">{errors[field]}</p>}
                                        </div>
                                    );
                                }

                                // Jenis Risiko: combobox dari 41 kode tetap + tombol lihat daftar lengkap.
                                if (field === 'JENIS RISIKO') {
                                    return (
                                        <div key={field} className="space-y-1">
                                            <div className="flex items-center gap-1.5">
                                                <Label htmlFor={field}>{field}</Label>
                                                {info && <FieldInfoPopover text={info} />}
                                                <ReferenceDialogTrigger label="Lihat daftar Jenis Risiko" onClick={() => setRefDialog('jenis')} />
                                            </div>
                                            <AutocompleteSelect
                                                value={value}
                                                onChange={(val) => setData(field, val)}
                                                options={jenisRisikoOptions}
                                                placeholder="Pilih Jenis Risiko"
                                                dropdownClassName="w-[32rem] max-w-[90vw]"
                                            />
                                            {errors[field] && <p className="text-destructive text-sm">{errors[field]}</p>}
                                        </div>
                                    );
                                }

                                // Entitas PD yang Menilai: combobox dari daftar OPD + tombol lihat daftar lengkap.
                                if (field === 'ENTITAS PD YANG MENILAI') {
                                    return (
                                        <div key={field} className="space-y-1">
                                            <div className="flex items-center gap-1.5">
                                                <Label htmlFor={field}>{field}</Label>
                                                {info && <FieldInfoPopover text={info} />}
                                                <ReferenceDialogTrigger
                                                    label="Lihat daftar Entitas Penilai Risiko"
                                                    onClick={() => setRefDialog('entitas')}
                                                />
                                            </div>
                                            <AutocompleteSelect
                                                value={value}
                                                onChange={(val) => setData(field, val)}
                                                options={entitasPenilaiOptions}
                                                placeholder="Pilih Entitas"
                                                dropdownClassName="w-[32rem] max-w-[90vw]"
                                            />
                                            {errors[field] && <p className="text-destructive text-sm">{errors[field]}</p>}
                                        </div>
                                    );
                                }

                                // Uraian Penyebab Risiko, Sumber Sebab Risiko, C/UC — layout
                                // kiri (label field) / kanan (kontrol pengisian), supaya
                                // ketiganya konsisten & hemat ruang vertikal dibanding label
                                // di atas kontrol seperti field lain.
                                if (field === 'URAIAN PENYEBAB RISIKO') {
                                    return (
                                        <div key={field} className="grid grid-cols-1 gap-2 sm:grid-cols-[12rem_1fr]">
                                            <div className="flex items-start gap-1.5 pt-2">
                                                <Label htmlFor={field}>{field}</Label>
                                                {info && <FieldInfoPopover text={info} />}
                                            </div>
                                            <div>
                                                <MultiCategoryTextarea
                                                    id={field}
                                                    value={value}
                                                    onChange={(val) => {
                                                        setData(field, val);
                                                        setData('SUMBER SEBAB RISIKO', computeSumberSebabRisiko(val));
                                                    }}
                                                    categories={PENYEBAB_5M_KATEGORI}
                                                    groupLabels={PENYEBAB_GROUP_LABELS}
                                                    categoryInfo={PENYEBAB_KATEGORI_INFO}
                                                    categorySuffix={penyebabKategoriSuffix}
                                                    uraianPlaceholder="Uraian penyebab..."
                                                />
                                                {errors[field] && <p className="text-destructive text-sm">{errors[field]}</p>}
                                            </div>
                                        </div>
                                    );
                                }

                                // SUMBER SEBAB RISIKO tidak lagi diisi manual — dihitung
                                // otomatis dari kategori Internal(7M+1E)/Eksternal(PESTLE) yg
                                // dicentang di URAIAN PENYEBAB RISIKO (lihat computeSumberSebabRisiko).
                                if (field === 'SUMBER SEBAB RISIKO') {
                                    return null;
                                }

                                if (field === 'C / UC') {
                                    return (
                                        <div key={field} className="grid grid-cols-1 gap-2 sm:grid-cols-[12rem_1fr]">
                                            <div className="flex items-center gap-1.5 pt-2">
                                                <Label htmlFor={field}>{field}</Label>
                                                {info && <FieldInfoPopover text={info} />}
                                            </div>
                                            <div>
                                                <CategorizedTextarea
                                                    id={field}
                                                    value={value}
                                                    onChange={(val) => setData(field, val)}
                                                    categories={C_UC_OPTIONS}
                                                    hideUraian
                                                />
                                                {errors[field] && <p className="text-destructive text-sm">{errors[field]}</p>}
                                            </div>
                                        </div>
                                    );
                                }

                                // Uraian Pengendalian yang Sudah Ada, Kategori Existing
                                // Control, Celah Pengendalian, dan Skala Risiko (Inheren +
                                // Residual/Current) kini SATU PAKET di bawah toggle "Apakah
                                // sudah ada Existing Control?" (ExistingControlToggleSection,
                                // dirender di luar loop FIELDS.map ini) — field ini di-skip
                                // dari render generic supaya tidak dobel.
                                if (field === 'URAIAN PENGENDALIAN YANG SUDAH ADA') {
                                    return (
                                        <ExistingControlToggleSection
                                            key="existing-control-toggle"
                                            data={data}
                                            setData={setData}
                                            errors={errors}
                                            info={IRS_FIELD_INFO}
                                            fieldOptions={fieldOptions}
                                            evidenceType="irs_pemda"
                                            rowId={editing?.id ?? null}
                                            isNewRow={!editing}
                                            onToggleChange={setExistingControlStatus}
                                            kriteriaDampak={riskReference.kriteriaDampak}
                                            kriteriaKemungkinan={riskReference.kriteriaKemungkinan}
                                            matriks={riskReference.matriksRisiko}
                                            riskLevels={riskReference.riskLevels}
                                            onBukaMatriks={() => setMatrixPickerOpen(true)}
                                        />
                                    );
                                }

                                if (field === 'KATEGORI EXISTING CONTROL' || field === 'CELAH PENGENDALIAN') {
                                    return null;
                                }

                                // Rencana Tindak Pengendalian — diklasifikasikan ke 5 jenis
                                // respon risiko (Avoid/Abate/Mitigate/Share-Transfer/Accept),
                                // boleh pilih lebih dari 1 sekaligus (mis. kombinasi Abate +
                                // Mitigate) karena satu RTP bisa menyasar frekuensi & dampak
                                // sekaligus — lihat FieldInfoPopover utk penjelasan lengkap.
                                if (field === 'RENCANA TINDAK PENGENDALIAN') {
                                    return (
                                        <div key={field} className="space-y-2">
                                            <div className="flex flex-col items-end gap-1">
                                                <Button
                                                    type="button"
                                                    variant="outline"
                                                    size="sm"
                                                    disabled={!penilaianTabelLengkap(existingControlStatus, data)}
                                                    onClick={() => setMatrixPickerOpen(true)}
                                                >
                                                    <Grid3x3 className="mr-1.5 h-3.5 w-3.5" />
                                                    Isi Nilai Risiko
                                                </Button>
                                                {!penilaianTabelLengkap(existingControlStatus, data) && (
                                                    <p className="text-muted-foreground text-xs">
                                                        Pilih dulu nilai risiko dari tabel Kriteria Kemungkinan &amp; Dampak di atas.
                                                    </p>
                                                )}
                                            </div>
                                            <div className="grid grid-cols-1 gap-2 sm:grid-cols-[12rem_1fr]">
                                                <div className="flex items-start gap-1.5 pt-2">
                                                    <Label htmlFor={field}>{field}</Label>
                                                    {info && <FieldInfoPopover text={info} />}
                                                </div>
                                                <div>
                                                    <MultiCategoryTextarea
                                                        id={field}
                                                        value={value}
                                                        onChange={(val) => setData(field, val)}
                                                        categories={RESPON_RISIKO_KATEGORI}
                                                        groupLabels={RESPON_RISIKO_GROUP_LABELS}
                                                        categoryInfo={RESPON_RISIKO_KATEGORI_INFO}
                                                        uraianPlaceholder="Uraian rencana tindak pengendalian..."
                                                    />
                                                    {errors[field] && <p className="text-destructive text-sm">{errors[field]}</p>}
                                                </div>
                                            </div>
                                        </div>
                                    );
                                }

                                // TRIWULAN + TAHUN TARGET PENYELESAIAN digabung jadi satu baris
                                // (dropdown Triwulan + input angka Tahun) — pengganti "TARGET
                                // WAKTU PENYELESAIAN" yang dulu teks bebas tidak konsisten.
                                if (field === 'TRIWULAN') {
                                    return (
                                        <div key={field} className="grid grid-cols-2 gap-3">
                                            <div className="space-y-1">
                                                <div className="flex items-center gap-1.5">
                                                    <Label htmlFor="TRIWULAN">TRIWULAN</Label>
                                                    {info && <FieldInfoPopover text={info} />}
                                                </div>
                                                <AutocompleteSelect
                                                    value={value ? (triwulanLabels[value] ?? value) : ''}
                                                    onChange={(val) => {
                                                        const kode = Object.keys(triwulanLabels).find((k) => triwulanLabels[k] === val);
                                                        setData('TRIWULAN', kode ?? val);
                                                    }}
                                                    options={triwulanOptions.map((k) => triwulanLabels[k] ?? k)}
                                                    placeholder="Pilih Triwulan"
                                                />
                                                {errors['TRIWULAN'] && <p className="text-destructive text-sm">{errors['TRIWULAN']}</p>}
                                            </div>
                                            <div className="space-y-1">
                                                <div className="flex items-center gap-1.5">
                                                    <Label htmlFor="TAHUN TARGET PENYELESAIAN">TAHUN TARGET PENYELESAIAN</Label>
                                                </div>
                                                <Input
                                                    id="TAHUN TARGET PENYELESAIAN"
                                                    type="number"
                                                    value={data['TAHUN TARGET PENYELESAIAN']}
                                                    onChange={(e) => setData('TAHUN TARGET PENYELESAIAN', e.target.value)}
                                                    placeholder="mis. 2026"
                                                />
                                                {errors['TAHUN TARGET PENYELESAIAN'] && (
                                                    <p className="text-destructive text-sm">{errors['TAHUN TARGET PENYELESAIAN']}</p>
                                                )}
                                            </div>
                                        </div>
                                    );
                                }

                                if (field === 'TAHUN TARGET PENYELESAIAN') {
                                    return null;
                                }

                                if (field === 'TAHUN DINILAI RISIKO') {
                                    // Default-nya ikut Tahun Aktif Pemda (lihat TahunAktifBadge
                                    // & openCreate()), tapi PIC BEBAS mengganti ke tahun lain
                                    // saat input — supaya OPD bisa melengkapi data tahun
                                    // sebelumnya (mis. 2025) tanpa perlu Admin mengubah Tahun
                                    // Aktif global lebih dulu.
                                    return (
                                        <div key={field} className="space-y-1">
                                            <div className="flex items-center gap-1.5">
                                                <Label htmlFor={field}>{field}</Label>
                                                {info && <FieldInfoPopover text={info} />}
                                            </div>
                                            <Input id={field} type="number" value={value} onChange={(e) => setData(field, e.target.value)} />
                                            <p className="text-muted-foreground text-xs">
                                                Default mengikuti Tahun Aktif, boleh diganti bila mengisi data tahun lain (mis. tahun sebelumnya).
                                            </p>
                                            {errors[field] && <p className="text-destructive text-sm">{errors[field]}</p>}
                                        </div>
                                    );
                                }

                                // Sasaran RPJMD adalah rujukan ke I_a_KRS_Pemda — value yang
                                // tersimpan tetap teks bersih (tanpa kode) supaya pencocokan
                                // data antar tabel konsisten, tapi kodenya (mis. "1.1.1")
                                // ditampilkan read-only di sini untuk konteks, diambil dari
                                // tbl_krs_irs_pemda via sasaranRpjmdKodes.
                                const kode = field === 'SASARAN RPJMD' ? sasaranRpjmdKodes[value] : undefined;

                                return (
                                    <div key={field} className="space-y-1">
                                        <div className="flex items-center gap-1.5">
                                            <Label htmlFor={field}>{field}</Label>
                                            {info && <FieldInfoPopover text={info} />}
                                            {kode && <span className="text-muted-foreground text-xs font-medium">Kode: {kode}</span>}
                                        </div>
                                        <AutocompleteTextarea
                                            id={field}
                                            value={value}
                                            onChange={(val) => setData(field, val)}
                                            options={fieldOptions[field] ?? []}
                                            rows={2}
                                        />
                                        {errors[field] && <p className="text-destructive text-sm">{errors[field]}</p>}
                                    </div>
                                );
                            })();
                            if (!judulBagian) return elemen;
                            return (
                                <Fragment key={`bagian-${field}`}>
                                    <p
                                        id={`bagian-form-${nomorBagian}`}
                                        className="text-muted-foreground flex scroll-mt-14 items-center gap-2 pt-1 text-xs font-semibold tracking-wide uppercase"
                                    >
                                        <span className="bg-muted text-foreground flex h-5 w-5 items-center justify-center rounded-full text-[11px] font-semibold tabular-nums">
                                            {nomorBagian}
                                        </span>
                                        {judulBagian}
                                    </p>
                                    {elemen}
                                </Fragment>
                            );
                        })}

                        <SkorTargetAktualSection data={data} setData={setData} errors={errors} info={IRS_FIELD_INFO} batasKarakter={batasKarakter} />

                        {cobaSimpan && !isViewer && (
                            <div id="daftar-isian-wajib" className="scroll-mt-14">
                                <DaftarIsianWajib kurang={isianKurang} judulBagian={Object.values(BAGIAN_FORM)} />
                            </div>
                        )}

                        {!isViewer && <PesanGalatServer pesan={galatServer} />}

                        <DialogFooter>
                            {!isViewer && !isDemo && <StatusDraf status={statusDraf} className="mt-2 sm:mt-0 sm:mr-auto" />}
                            <Button type="button" variant="outline" onClick={() => setDialogOpen(false)}>
                                Batal
                            </Button>
                            {!isViewer && (
                                <Button type="submit" disabled={processing}>
                                    {editing ? 'Simpan Perubahan' : 'Simpan'}
                                </Button>
                            )}
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>

            {/* Dialog Referensi: Jenis Risiko */}
            <Dialog open={refDialog === 'jenis'} onOpenChange={(o) => !o && setRefDialog(null)}>
                <DialogContent className="max-h-[85vh] max-w-4xl overflow-y-auto">
                    <DialogHeader>
                        <DialogTitle>Jenis Risiko</DialogTitle>
                    </DialogHeader>
                    <div className="overflow-x-auto">
                        <table className="min-w-full border-collapse text-sm">
                            <thead className="bg-muted/50">
                                <tr>
                                    <th className="border px-3 py-2 text-center font-semibold">Kode</th>
                                    <th className="border px-3 py-2 text-left font-semibold">Deskripsi</th>
                                    <th className="border px-3 py-2 text-center font-semibold">Kode</th>
                                    <th className="border px-3 py-2 text-left font-semibold">Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {(() => {
                                    const parsed = jenisRisikoOptions.map((opt) => {
                                        const [kode, ...rest] = opt.split(' - ');
                                        return { kode, deskripsi: rest.join(' - ') };
                                    });
                                    const half = Math.ceil(parsed.length / 2);
                                    const left = parsed.slice(0, half);
                                    const right = parsed.slice(half);

                                    return left.map((item, i) => {
                                        const pair = right[i];
                                        return (
                                            <tr key={item.kode}>
                                                <td className="border px-3 py-1.5 text-center">{item.kode}</td>
                                                <td className="border px-3 py-1.5">{item.deskripsi}</td>
                                                <td className="border px-3 py-1.5 text-center">{pair?.kode ?? ''}</td>
                                                <td className="border px-3 py-1.5">{pair?.deskripsi ?? ''}</td>
                                            </tr>
                                        );
                                    });
                                })()}
                            </tbody>
                        </table>
                    </div>
                </DialogContent>
            </Dialog>

            {/* Dialog Referensi: Entitas Penilai Risiko */}
            <Dialog open={refDialog === 'entitas'} onOpenChange={(o) => !o && setRefDialog(null)}>
                <DialogContent className="max-h-[85vh] max-w-2xl overflow-y-auto">
                    <DialogHeader>
                        <DialogTitle>Entitas Penilai Risiko</DialogTitle>
                    </DialogHeader>
                    <div className="text-sm">
                        {entitasPenilaiOptions.map((opt, i) => (
                            <div key={opt} className="flex gap-3 border-b py-1.5">
                                <span className="text-muted-foreground w-6 shrink-0">{i + 1}</span>
                                <span>{opt}</span>
                            </div>
                        ))}
                    </div>
                </DialogContent>
            </Dialog>

            {/* Dialog Referensi: Kriteria Dampak */}
            <Dialog open={refDialog === 'dampak'} onOpenChange={(o) => !o && setRefDialog(null)}>
                <DialogContent className="max-h-[85vh] max-w-5xl overflow-y-auto">
                    <DialogHeader>
                        <DialogTitle>Kriteria Dampak</DialogTitle>
                    </DialogHeader>
                    <div className="overflow-x-auto">
                        <table className="min-w-full border-collapse text-sm">
                            <thead className="bg-muted/50">
                                <tr>
                                    <th className="border px-3 py-2 text-left font-semibold">Area Dampak</th>
                                    {riskReference.kriteriaDampak.map((row) => (
                                        <th key={row.level} className="border px-3 py-2 text-left font-semibold">
                                            {row.level} - {row.label}
                                        </th>
                                    ))}
                                </tr>
                            </thead>
                            <tbody>
                                {(
                                    [
                                        ['Jumlah Kerugian Negara / Daerah', 'kerugian_negara'],
                                        ['Penurunan Reputasi', 'penurunan_reputasi'],
                                        ['Penurunan Kinerja', 'penurunan_kinerja'],
                                        ['Gangguan Terhadap Pelayanan', 'gangguan_pelayanan'],
                                        ['Jumlah Tuntutan Hukum', 'tuntutan_hukum'],
                                    ] as const
                                ).map(([area, field]) => (
                                    <tr key={area}>
                                        <td className="border px-3 py-2 align-top font-medium">{area}</td>
                                        {riskReference.kriteriaDampak.map((row) => (
                                            <td key={row.level} className="border px-3 py-2 align-top">
                                                {row[field]}
                                            </td>
                                        ))}
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </DialogContent>
            </Dialog>

            {/* Dialog Referensi: Kriteria Kemungkinan */}
            <Dialog open={refDialog === 'kemungkinan'} onOpenChange={(o) => !o && setRefDialog(null)}>
                <DialogContent className="max-h-[85vh] max-w-4xl overflow-y-auto">
                    <DialogHeader>
                        <DialogTitle>Kriteria Kemungkinan</DialogTitle>
                    </DialogHeader>
                    <div className="overflow-x-auto">
                        <table className="min-w-full border-collapse text-sm">
                            <thead className="bg-muted/50">
                                <tr>
                                    <th className="border px-3 py-2 text-left font-semibold">No</th>
                                    <th className="border px-3 py-2 text-left font-semibold">Level Kemungkinan</th>
                                    <th className="border px-3 py-2 text-left font-semibold">Probabilitas</th>
                                    <th className="border px-3 py-2 text-left font-semibold">Frekuensi dalam 1 Tahun</th>
                                    <th className="border px-3 py-2 text-left font-semibold">Kejadian Toleransi Rendah</th>
                                </tr>
                            </thead>
                            <tbody>
                                {riskReference.kriteriaKemungkinan.map((row) => (
                                    <tr key={row.level}>
                                        <td className="border px-3 py-2 align-top">{row.level}</td>
                                        <td className="border px-3 py-2 align-top font-medium">{row.nama}</td>
                                        <td className="border px-3 py-2 align-top">{row.probabilitas}</td>
                                        <td className="border px-3 py-2 align-top">{row.frekuensi}</td>
                                        <td className="border px-3 py-2 align-top">{row.toleransi}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </DialogContent>
            </Dialog>

            {/* Dialog Referensi: Matriks Analisis Risiko */}
            <Dialog open={refDialog === 'matriks'} onOpenChange={(o) => !o && setRefDialog(null)}>
                <DialogContent className="max-h-[85vh] max-w-3xl overflow-y-auto">
                    <DialogHeader>
                        <DialogTitle>Matriks Analisis Risiko (5x5)</DialogTitle>
                    </DialogHeader>
                    <div className="overflow-x-auto">
                        <table className="min-w-full border-collapse text-center text-sm">
                            <thead>
                                <tr>
                                    <th className="border px-3 py-2" rowSpan={2} colSpan={2}>
                                        Matriks
                                    </th>
                                    <th className="border px-3 py-2" colSpan={5}>
                                        Dampak
                                    </th>
                                </tr>
                                <tr>
                                    {riskReference.matriksRisiko.dampakLabels.map((label, i) => (
                                        <th key={label} className="border px-3 py-2 font-normal">
                                            {i + 1}
                                            <br />
                                            {label}
                                        </th>
                                    ))}
                                </tr>
                            </thead>
                            <tbody>
                                {[5, 4, 3, 2, 1].map((kemungkinan, rowPos) => (
                                    <tr key={kemungkinan}>
                                        {rowPos === 0 && (
                                            <th className="border px-3 py-2 font-semibold" rowSpan={5}>
                                                Kemungkinan
                                            </th>
                                        )}
                                        <th className="border px-3 py-2 font-normal whitespace-nowrap">
                                            {kemungkinan}
                                            <br />
                                            {riskReference.matriksRisiko.kemungkinanLabels[kemungkinan - 1]}
                                        </th>
                                        {[1, 2, 3, 4, 5].map((dampak) => {
                                            const cell = riskReference.matriksRisiko.cells.find(
                                                (c) => c.dampak === dampak && c.kemungkinan === kemungkinan,
                                            );
                                            return (
                                                <td key={dampak} className={`border px-3 py-2 font-semibold ${cell?.warna_class ?? 'bg-muted'}`}>
                                                    {cell?.skala_risiko ?? '-'}
                                                </td>
                                            );
                                        })}
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </DialogContent>
            </Dialog>

            <RiskMatrixPickerDialog
                open={matrixPickerOpen}
                onOpenChange={setMatrixPickerOpen}
                matriks={riskReference.matriksRisiko}
                kriteriaDampak={riskReference.kriteriaDampak}
                kriteriaKemungkinan={riskReference.kriteriaKemungkinan}
                existingControlDiisi={existingControlStatus === 'ya'}
                // Titik yg dipilih dari tabel kriteria (Residual/Current bila "Ya",
                // Inheren = Residual/Current bila "Tidak") terkunci di sini; yg bisa
                // diisi/digeser hanya titik lainnya.
                titikDitampilkan={existingControlStatus === 'ya' ? ['inheren', 'residual', 'target'] : ['inheren', 'target']}
                titikBisaDiubah={existingControlStatus === 'ya' ? ['inheren', 'target'] : ['target']}
                labelTitik={existingControlStatus === 'ya' ? undefined : { inheren: 'Inheren = Residual/Current' }}
                keteranganTerkunci="dari tabel kriteria"
                nilai={{
                    inheren: { dampak: Number(data['SKALA DAMPAK INHEREN']) || null, kemungkinan: Number(data['SKALA KEMUNGKINAN INHEREN']) || null },
                    residual: { dampak: Number(data['SKALA DAMPAK']) || null, kemungkinan: Number(data['SKALA KEMUNGKINAN']) || null },
                    target: { dampak: Number(data['SKALA DAMPAK TARGET']) || null, kemungkinan: Number(data['SKALA KEMUNGKINAN TARGET']) || null },
                }}
                onPilih={(titik, dampak, kemungkinan) => {
                    if (titik === 'inheren' && existingControlStatus === 'tidak') {
                        // Tanpa Existing Control — Residual/Current otomatis = Inheren
                        // (Skenario B backend), jadi klik sel tulis KEDUA field.
                        setData('SKALA DAMPAK INHEREN', String(dampak));
                        setData('SKALA KEMUNGKINAN INHEREN', String(kemungkinan));
                        setData('SKALA DAMPAK', String(dampak));
                        setData('SKALA KEMUNGKINAN', String(kemungkinan));
                        return;
                    }

                    const fieldMap = {
                        inheren: ['SKALA DAMPAK INHEREN', 'SKALA KEMUNGKINAN INHEREN'],
                        residual: ['SKALA DAMPAK', 'SKALA KEMUNGKINAN'],
                        target: ['SKALA DAMPAK TARGET', 'SKALA KEMUNGKINAN TARGET'],
                        aktual: null,
                    } as const;
                    const fields = fieldMap[titik];
                    if (!fields) return;
                    const [fieldDampak, fieldKemungkinan] = fields;
                    setData(fieldDampak, String(dampak));
                    setData(fieldKemungkinan, String(kemungkinan));
                }}
            />
        </AppLayout>
    );
}

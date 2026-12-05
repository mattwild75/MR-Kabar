import { OpdTahunPicker } from '@/components/cee/opd-tahun-picker';
import AppLayout from '@/layouts/app-layout';
import { Head } from '@inertiajs/react';

import { MultiPenandatangan } from '@/components/cee/multi-penandatangan';
import { MultiPenandatanganEditor } from '@/components/cee/multi-penandatangan-editor';
import { SelSunting, kolomRtpSumber } from '@/components/cetak/sel-sunting';
import RtpCategoryText from '@/components/ui/rtp-category-text';
import UnduhPdfButton from '@/components/ui/unduh-pdf-button';

interface Row {
    id: number;
    sumber_tipe: string | null;
    sumber_id: number | null;
    triwulan_rencana_komunikasi: string | null;
    tahun_rencana_komunikasi: number | null;
    kegiatan_pengendalian: string | null;
    media_komunikasi: string | null;
    penyedia_informasi: string | null;
    penerima_informasi: string | null;
    rencana_komunikasi: string | null;
    realisasi_komunikasi: string | null;
    keterangan_komunikasi: string | null;
}

interface Signatory {
    jabatan: string;
    nama: string;
    nip: string;
}

interface DataUmum {
    id: number;
    nama_kepala_dinas?: string;
    jabatan_kepala_dinas?: string;
    nip_kepala_dinas?: string;
    tempat_pembuatan?: string;
    tanggal_pembuatan?: string;
    tanggal_pembuatan_raw?: string;
    penandatangan?: Signatory[];
}

interface OpdOption {
    id: number;
    nama: string;
}

interface PageProps {
    opdOptions: OpdOption[];
    opd: { id: number; nama: string } | null;
    tahun: number;
    periode: string | null;
    rows: Row[];
    pemerintahKabkota: string;
    dataUmum: DataUmum | null;
}

function clean(v?: string | null): string {
    if (!v) return '-';
    return v;
}

/**
 * Tabel Rencana & Realisasi atas Pengkomunikasian Kegiatan Pengendalian yang
 * Dibangun — Lampiran 5 Form 8 Perdep PPKD No.4/2019, kolom (a)-(h). Kolom
 * (b) "Kegiatan Pengendalian yang Dibutuhkan" diproyeksi LIVE dari RTP
 * sumber (IRS Pemda/IRS PD/IRO PD/CeeRtp), sama pola dgn Form 6/7 — tidak
 * disimpan sbg salinan.
 */
function Form8Table({ rows }: { rows: Row[] }) {
    return (
        <table className="mt-3 w-full table-fixed border-collapse border border-black text-[10px]">
            <colgroup>
                <col className="w-[3%]" />
                <col className="w-[22%]" />
                <col className="w-[14%]" />
                <col className="w-[12%]" />
                <col className="w-[12%]" />
                <col className="w-[11%]" />
                <col className="w-[11%]" />
                <col className="w-[15%]" />
            </colgroup>
            <thead>
                <tr className="bg-muted/40">
                    <th className="border border-black p-1 align-middle font-semibold">
                        No
                        <div className="text-[9px] font-normal italic">(a)</div>
                    </th>
                    <th className="border border-black p-1 align-middle font-semibold">
                        Kegiatan Pengendalian yang Dibutuhkan
                        <div className="text-[9px] font-normal italic">(b)</div>
                    </th>
                    <th className="border border-black p-1 align-middle font-semibold">
                        Media/Bentuk Sarana Pengkomunikasian
                        <div className="text-[9px] font-normal italic">(c)</div>
                    </th>
                    <th className="border border-black p-1 align-middle font-semibold">
                        Penyedia Informasi
                        <div className="text-[9px] font-normal italic">(d)</div>
                    </th>
                    <th className="border border-black p-1 align-middle font-semibold">
                        Penerima Informasi
                        <div className="text-[9px] font-normal italic">(e)</div>
                    </th>
                    <th className="border border-black p-1 align-middle font-semibold">
                        Rencana Waktu Pelaksanaan
                        <div className="text-[9px] font-normal italic">(f)</div>
                    </th>
                    <th className="border border-black p-1 align-middle font-semibold">
                        Realisasi Waktu Pelaksanaan
                        <div className="text-[9px] font-normal italic">(g)</div>
                    </th>
                    <th className="border border-black p-1 align-middle font-semibold">
                        Keterangan
                        <div className="text-[9px] font-normal italic">(h)</div>
                    </th>
                </tr>
            </thead>
            <tbody>
                {rows.length === 0 && (
                    <tr>
                        <td colSpan={8} className="text-muted-foreground border border-black p-2 text-center">
                            Belum ada RTP yang dilengkapi kolom Monitoring Pengkomunikasian (isi lewat Form Input 8-9).
                        </td>
                    </tr>
                )}
                {rows.map((r, i) => (
                    <tr key={i}>
                        <td className="border border-black p-1 align-top">{i + 1}</td>
                        <td className="border border-black p-1 align-top">
                            <SelSunting
                                sumber={r.sumber_tipe}
                                id={r.sumber_id}
                                kolom={kolomRtpSumber(r.sumber_tipe)}
                                nilai={r.kegiatan_pengendalian}
                                jenis={r.sumber_tipe === 'cee_rtp' ? 'teks' : 'berkategori'}
                                label="Kegiatan Pengendalian (RTP)"
                            >
                                <RtpCategoryText text={clean(r.kegiatan_pengendalian)} />
                            </SelSunting>
                        </td>
                        <td className="border border-black p-1 align-top">
                            <SelSunting
                                sumber="monitoring_rtp"
                                id={r.id}
                                kolom="media_komunikasi"
                                nilai={r.media_komunikasi}
                                label="Media/Bentuk Sarana Pengkomunikasian"
                            >
                                {clean(r.media_komunikasi)}
                            </SelSunting>
                        </td>
                        <td className="border border-black p-1 align-top">
                            <SelSunting
                                sumber="monitoring_rtp"
                                id={r.id}
                                kolom="penyedia_informasi"
                                nilai={r.penyedia_informasi}
                                label="Penyedia Informasi"
                            >
                                {clean(r.penyedia_informasi)}
                            </SelSunting>
                        </td>
                        <td className="border border-black p-1 align-top">
                            <SelSunting
                                sumber="monitoring_rtp"
                                id={r.id}
                                kolom="penerima_informasi"
                                nilai={r.penerima_informasi}
                                label="Penerima Informasi"
                            >
                                {clean(r.penerima_informasi)}
                            </SelSunting>
                        </td>
                        <td className="border border-black p-1 align-top">
                            <SelSunting
                                sumber="monitoring_rtp"
                                id={r.id}
                                kolom="triwulan_rencana_komunikasi"
                                nilai={r.triwulan_rencana_komunikasi}
                                label="Rencana Waktu Pelaksanaan"
                                jenis="triwulan"
                                tahun={r.tahun_rencana_komunikasi}
                            >
                                {clean(r.rencana_komunikasi)}
                            </SelSunting>
                        </td>
                        <td className="border border-black p-1 align-top">
                            <SelSunting
                                sumber="monitoring_rtp"
                                id={r.id}
                                kolom="realisasi_waktu_komunikasi"
                                nilai={r.realisasi_komunikasi}
                                label="Realisasi Waktu Pelaksanaan"
                            >
                                {clean(r.realisasi_komunikasi)}
                            </SelSunting>
                        </td>
                        <td className="border border-black p-1 align-top">
                            <SelSunting
                                sumber="monitoring_rtp"
                                id={r.id}
                                kolom="keterangan_komunikasi"
                                nilai={r.keterangan_komunikasi}
                                label="Keterangan"
                            >
                                {clean(r.keterangan_komunikasi)}
                            </SelSunting>
                        </td>
                    </tr>
                ))}
            </tbody>
        </table>
    );
}

export default function Cetak8({ opdOptions, opd, tahun, periode, rows, pemerintahKabkota, dataUmum }: PageProps) {
    return (
        <AppLayout>
            <Head title="8_Rencana & Realisasi Pengkomunikasian" />
            <div className="space-y-4 p-4 print:hidden">
                <div>
                    <h1 className="text-xl font-semibold tracking-tight md:text-2xl">8_Rencana &amp; Realisasi Pengkomunikasian</h1>
                    <p className="text-muted-foreground text-sm">Pratinjau cetak ukuran A4 landscape.</p>
                </div>
                <div className="flex flex-wrap items-end justify-between gap-3">
                    <OpdTahunPicker routeName="/cetak/monitoring-evaluasi/8" opdOptions={opdOptions} opdId={opd?.id ?? null} tahun={tahun} />
                    {opd && <UnduhPdfButton href={`/cetak/monitoring-evaluasi/8/pdf?opd_id=${opd.id}&tahun=${tahun}`} />}
                </div>
            </div>

            {opd && (
                <div className="cee-print-sheet mx-auto max-w-[1500px] bg-white p-8 text-black print:m-0 print:max-w-none print:p-0 print:shadow-none">
                    <p className="text-right text-xs italic">Form 8</p>
                    <h2 className="mt-2 text-center text-sm font-bold uppercase">
                        Rencana dan Realisasi atas Pengkomunikasian Kegiatan Pengendalian yang Dibangun
                    </h2>

                    <table className="mt-4 w-full border-collapse text-xs">
                        <tbody>
                            <tr>
                                <td className="w-44 py-0.5">Nama Pemda</td>
                                <td className="py-0.5">: {pemerintahKabkota}</td>
                            </tr>
                            <tr>
                                <td className="py-0.5">Periode yang Dinilai</td>
                                <td className="py-0.5">: {periode ?? '-'}</td>
                            </tr>
                            <tr>
                                <td className="py-0.5">Tahun Penilaian</td>
                                <td className="py-0.5">: {tahun}</td>
                            </tr>
                            <tr>
                                <td className="py-0.5">OPD / SKPK</td>
                                <td className="py-0.5">: {opd.nama}</td>
                            </tr>
                        </tbody>
                    </table>

                    <Form8Table rows={rows} />

                    <div className="text-muted-foreground mt-2 text-[9px] leading-tight">
                        <p>Keterangan:</p>
                        <p>Kolom a diisi dengan nomor urut.</p>
                        <p>Kolom b diisi dengan Kegiatan Pengendalian yang Dibutuhkan (RTP yang sudah disusun di Form Input Risiko/CEE).</p>
                        <p>Kolom c diisi dengan Media/Bentuk Sarana Pengkomunikasian.</p>
                        <p>Kolom d diisi dengan Penyedia Informasi.</p>
                        <p>Kolom e diisi dengan Penerima Informasi.</p>
                        <p>Kolom f diisi dengan Rencana Waktu Pelaksanaan.</p>
                        <p>Kolom g diisi dengan Realisasi Waktu Pelaksanaan.</p>
                        <p>Kolom h diisi dengan Keterangan.</p>
                    </div>

                    <MultiPenandatangan
                        penandatangan={dataUmum?.penandatangan ?? []}
                        kepalaNama={dataUmum?.nama_kepala_dinas ?? null}
                        kepalaJabatan={dataUmum?.jabatan_kepala_dinas ?? `Kepala ${opd.nama}`}
                        kepalaNip={dataUmum?.nip_kepala_dinas ?? null}
                        tempatPembuatan={dataUmum?.tempat_pembuatan ?? null}
                        tanggalPembuatan={dataUmum?.tanggal_pembuatan ?? null}
                    />

                    {dataUmum && (
                        <div className="mt-4 flex justify-center">
                            <div className="w-full max-w-2xl">
                                <MultiPenandatanganEditor
                                    key={dataUmum.id}
                                    dataUmumId={dataUmum.id}
                                    penandatangan={dataUmum.penandatangan ?? []}
                                    tempatPembuatan={dataUmum.tempat_pembuatan ?? ''}
                                    tanggalPembuatan={dataUmum.tanggal_pembuatan_raw ?? ''}
                                    kepalaJabatan={dataUmum.jabatan_kepala_dinas ?? `Kepala ${opd.nama}`}
                                    kepalaJabatanField="jabatan_kepala_dinas"
                                    kepalaNama={dataUmum.nama_kepala_dinas ?? ''}
                                    kepalaNamaField="nama_kepala_dinas"
                                    kepalaNip={dataUmum.nip_kepala_dinas ?? ''}
                                />
                            </div>
                        </div>
                    )}
                </div>
            )}

            <style>{`
        @media print {
          @page { size: A4 landscape; margin: 10mm; }
          body { background: white; }
          * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        }
      `}</style>
        </AppLayout>
    );
}

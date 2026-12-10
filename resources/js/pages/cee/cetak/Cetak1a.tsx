import { OpdTahunPicker } from '@/components/cee/opd-tahun-picker';
import AppLayout from '@/layouts/app-layout';
import { Head } from '@inertiajs/react';

import UnduhPdfButton from '@/components/ui/unduh-pdf-button';

interface Pertanyaan {
    id: number;
    pertanyaan: string;
    urutan: number;
}

interface Unsur {
    id: number;
    kode: string;
    nama: string;
    pertanyaan: Pertanyaan[];
}

interface RekapResponden {
    nama: string;
    jabatan: string;
    nilai: number;
}

interface RekapPertanyaan {
    responden: RekapResponden[];
    nilai_urut: number[];
    nilai_per_slot: (number | null)[];
    modus: number | null;
    simpulan: 'Memadai' | 'Kurang Memadai' | null;
}

interface OpdOption {
    id: number;
    nama: string;
}

interface PageProps {
    opdOptions: OpdOption[];
    opd: { id: number; nama: string } | null;
    tahun: number;
    unsurs: Unsur[];
    rekap: Record<number, RekapPertanyaan>;
    jumlahResponden: number;
    simpulanUnsur: Record<number, 'Memadai' | 'Kurang Memadai' | null>;
    pemerintahKabkota: string;
}

/**
 * A4 tegak hanya memuat sekian kolom responden dengan angka yang masih
 * terbaca. Lebih dari itu, kolom R dipecah menjadi beberapa blok tabel yang
 * sama besarnya; Modus dan Simpulan (dihitung dari semua responden) tampil
 * di blok terakhir. Sampai batas itu, tabel tetap satu seperti semula.
 */
const MAKS_KOLOM_RESPONDEN_PER_BLOK = 12;

function bagiKolomResponden(jumlah: number): number[][] {
    const jumlahBlok = Math.ceil(jumlah / MAKS_KOLOM_RESPONDEN_PER_BLOK);
    const perBlok = Math.ceil(jumlah / jumlahBlok);
    const blok: number[][] = [];
    for (let awal = 0; awal < jumlah; awal += perBlok) {
        blok.push(Array.from({ length: Math.min(perBlok, jumlah - awal) }, (_, i) => awal + i));
    }
    return blok;
}

export default function Cetak1a({ opdOptions, opd, tahun, unsurs, rekap, jumlahResponden, simpulanUnsur, pemerintahKabkota }: PageProps) {
    const kolomResponden = Math.max(jumlahResponden, 1);
    const blok = bagiKolomResponden(kolomResponden);
    return (
        <AppLayout>
            <Head title="Cetak 1a Rekapitulasi Kuesioner CEE" />
            <div className="space-y-4 p-4 print:hidden">
                <div>
                    <h1 className="text-xl font-semibold tracking-tight md:text-2xl">Form 1a — Rekapitulasi Kuesioner CEE</h1>
                    <p className="text-muted-foreground text-sm">Pratinjau cetak ukuran A4.</p>
                </div>
                <div className="flex flex-wrap items-end justify-between gap-3">
                    <OpdTahunPicker routeName="/cetak/cee/1a" opdOptions={opdOptions} opdId={opd?.id ?? null} tahun={tahun} />
                    {opd && <UnduhPdfButton href={`/cetak/cee/1a/pdf?opd_id=${opd.id}&tahun=${tahun}`} />}
                </div>
            </div>

            {opd && (
                <div className="cee-print-sheet mx-auto max-w-4xl bg-white p-8 text-black print:m-0 print:max-w-none print:p-0 print:shadow-none">
                    <p className="text-right text-xs">Form 1a</p>
                    <h2 className="mt-2 text-center text-sm font-bold uppercase">
                        Rekapitulasi Hasil Kuesioner Penilaian Lingkungan Pengendalian Intern
                    </h2>
                    <h2 className="text-center text-sm font-bold uppercase">Control Environment Evaluation (CEE)</h2>
                    <p className="mt-4 text-center text-sm font-semibold uppercase">{pemerintahKabkota}</p>
                    <p className="text-muted-foreground text-center text-xs uppercase">{opd.nama}</p>
                    <p className="mt-2 text-sm">Tahun Penilaian : {tahun}</p>

                    {blok.map((kolom, nomorBlok) => {
                        const terakhir = nomorBlok === blok.length - 1;
                        const lebarBlok = kolom.length;
                        return (
                            <div key={nomorBlok} className={nomorBlok > 0 ? 'mt-6 break-before-page' : undefined}>
                                {blok.length > 1 && (
                                    <p className="mt-3 text-xs font-semibold">
                                        Bagian {nomorBlok + 1} dari {blok.length}: Jawaban Responden R{kolom[0] + 1} s.d. R{kolom[lebarBlok - 1] + 1}
                                        {terakhir ? ' beserta Modus dan Simpulan seluruh responden' : ''}
                                    </p>
                                )}
                                <table className="mt-3 w-full border-collapse border border-black text-xs">
                                    <thead>
                                        <tr>
                                            <th className="w-8 border border-black p-1" rowSpan={2}>
                                                No.
                                            </th>
                                            <th className="border border-black p-1" rowSpan={2}>
                                                Pertanyaan / Kuesioner
                                            </th>
                                            <th className="border border-black p-1" colSpan={lebarBlok}>
                                                Jawaban Responden (R)
                                            </th>
                                            {terakhir && (
                                                <>
                                                    <th className="w-14 border border-black p-1" rowSpan={2}>
                                                        Modus
                                                    </th>
                                                    <th className="w-24 border border-black p-1" rowSpan={2}>
                                                        Simpulan Kuesioner CEE
                                                    </th>
                                                </>
                                            )}
                                        </tr>
                                        <tr>
                                            {kolom.map((i) => (
                                                <th key={i} className="w-8 border border-black p-1">
                                                    R{i + 1}
                                                </th>
                                            ))}
                                        </tr>
                                        <tr className="bg-muted/40">
                                            <th className="border border-black p-1 font-normal">a</th>
                                            <th className="border border-black p-1 font-normal">b</th>
                                            <th className="border border-black p-1 font-normal" colSpan={terakhir ? lebarBlok + 1 : lebarBlok}>
                                                c
                                            </th>
                                            {terakhir && <th className="border border-black p-1 font-normal">d</th>}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {unsurs.map((unsur) => (
                                            <>
                                                <tr key={`u-${unsur.id}`} style={{ backgroundColor: '#fff9c4' }}>
                                                    <td className="border border-black p-1 font-bold" colSpan={2 + lebarBlok}>
                                                        {unsur.kode}. {unsur.nama.toUpperCase()}
                                                    </td>
                                                    {terakhir && (
                                                        <td className="border border-black p-1 text-center font-bold" colSpan={2}>
                                                            {simpulanUnsur[unsur.id] ?? '-'}
                                                        </td>
                                                    )}
                                                </tr>
                                                {unsur.pertanyaan.map((p, idx) => {
                                                    const r = rekap[p.id];
                                                    const slots = r?.nilai_per_slot ?? [];
                                                    const kurangMemadai = r?.simpulan === 'Kurang Memadai';
                                                    return (
                                                        <tr key={p.id}>
                                                            <td className="border border-black p-1 text-center align-top">{idx + 1}</td>
                                                            <td className="border border-black p-1 align-top">{p.pertanyaan}</td>
                                                            {kolom.map((i) => {
                                                                const nilai = slots[i];
                                                                const lemah = nilai === 1 || nilai === 2;
                                                                return (
                                                                    <td
                                                                        key={i}
                                                                        className="border border-black p-1 text-center align-top"
                                                                        style={lemah ? { backgroundColor: '#ffcc80' } : undefined}
                                                                    >
                                                                        {nilai ?? ''}
                                                                    </td>
                                                                );
                                                            })}
                                                            {terakhir && (
                                                                <>
                                                                    <td className="border border-black p-1 text-center align-top font-semibold">
                                                                        {r?.modus ?? ''}
                                                                    </td>
                                                                    <td
                                                                        className="border border-black p-1 text-center align-top font-medium"
                                                                        style={kurangMemadai ? { backgroundColor: '#ffcc80' } : undefined}
                                                                    >
                                                                        {r?.simpulan ?? '-'}
                                                                    </td>
                                                                </>
                                                            )}
                                                        </tr>
                                                    );
                                                })}
                                            </>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        );
                    })}

                    <div className="mt-4 text-[10px] leading-tight">
                        <p className="font-semibold">Keterangan:</p>
                        <p className="mt-1 font-semibold">Ket Jawaban:</p>
                        <p>1 : Tidak Setuju/Belum ada/ belum dibangun</p>
                        <p>2 : Kurang Setuju/Telah dibangun/diterapkan, akan tetapi belum konsisten</p>
                        <p>3 : Setuju/Sudah dibangun atau diterapkan dengan baik, tapi masih bisa ditingkatkan</p>
                        <p>4 : Sangat Setuju/Sudah dibangun atau diterapkan dengan baik dan dapat ditularkan ke organisasi lain</p>
                        <p className="mt-1">Kolom a diisi dengan nomor urut</p>
                        <p>Kolom b diisi dengan pertanyaan/kuesioner</p>
                        <p>Kolom c diisi dengan jawaban responden</p>
                        <p>Kolom d diisi dengan simpulan kuesioner CEE</p>
                        <p className="mt-1">
                            Simpulan tiap pertanyaan: "Memadai" apabila modus jawaban responden adalah 3 atau 4, dan "Kurang Memadai" apabila modus
                            jawaban responden adalah 1 atau 2. Simpulan sub unsur: "Memadai" apabila seluruh simpulan tiap pertanyaan pada sub unsur
                            tersebut "Memadai", dan "Kurang Memadai" apabila terdapat simpulan pertanyaan pada sub unsur tersebut yang "Kurang
                            Memadai".
                        </p>
                    </div>
                </div>
            )}

            <style>{`
        @media print {
          @page { size: A4; margin: 15mm; }
          body { background: white; }
        }
      `}</style>
        </AppLayout>
    );
}

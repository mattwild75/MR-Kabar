import type { StatusDraf as Status } from '@/hooks/use-draf-formulir';
import { cn } from '@/lib/utils';
import { Cloud, HardDrive, LoaderCircle, TriangleAlert } from 'lucide-react';

const jam = (waktu: string) => new Date(waktu).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

/**
 * Keterangan kecil di kaki formulir: di mana draf isian sedang tersimpan
 * (lihat useDrafFormulir). Pengisi tahu ketikannya aman sebelum menekan
 * Simpan, dan tahu bila sistem sedang tidak terjangkau.
 */
export function StatusDraf({ status, className }: { status: Status; className?: string }) {
    if (status.keadaan === 'kosong') return null;

    const isi =
        status.keadaan === 'menyimpan' ? (
            <>
                <LoaderCircle className="size-3.5 shrink-0 animate-spin" aria-hidden />
                Menyimpan draf…
            </>
        ) : status.keadaan === 'tersimpan' ? (
            <>
                <Cloud className="size-3.5 shrink-0" aria-hidden />
                Draf tersimpan di sistem, {jam(status.waktu)}
            </>
        ) : (
            <>
                <HardDrive className="size-3.5 shrink-0" aria-hidden />
                Draf tersimpan di perangkat ini saja, {jam(status.waktu)}: sistem belum terjangkau
            </>
        );

    return (
        <p className={cn('text-muted-foreground flex items-center gap-1.5 text-xs', className)} aria-live="polite">
            {isi}
        </p>
    );
}

/**
 * Pesan galat penyimpanan dari server (kunci `galat_server`, lihat
 * App\Support\GalatKirimanFormulir), tampil di atas tombol Simpan supaya
 * pengisi tahu datanya belum tersimpan dan isiannya masih utuh. Sengaja
 * elemen <p>: formulir risiko memberi garis bawah pada setiap <div> anaknya.
 */
export function PesanGalatServer({ pesan }: { pesan?: string }) {
    if (!pesan) return null;

    return (
        <p
            role="alert"
            className="flex items-start gap-2 rounded-md border border-red-300 bg-red-50 px-3 py-2 text-sm text-red-900 dark:border-red-700 dark:bg-red-950 dark:text-red-100"
        >
            <TriangleAlert className="mt-0.5 size-4 shrink-0" aria-hidden />
            <span>{pesan}</span>
        </p>
    );
}

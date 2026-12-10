import { Button } from '@/components/ui/button';
import { Copy } from 'lucide-react';
import { toast } from 'sonner';

export type TiketBaru = { nomor_tiket: string; kode_akses: string };

/**
 * Nomor tiket + kode akses laporan kecurangan yang baru terkirim.
 *
 * Tampil di dua tempat: di atas formulir (akun pribadi tetap di halaman itu)
 * dan di halaman terima kasih (akun bersama LAPOR sudah dikeluarkan). Kode
 * aksesnya hanya muncul sekali, sebab yang tersimpan di server cuma hashnya.
 */
export default function KotakTiketBaru({ tiket }: { tiket: TiketBaru }) {
    return (
        <div className="rounded-md border-2 border-emerald-500/60 bg-emerald-50 p-4 dark:bg-emerald-950/30">
            <p className="font-semibold text-emerald-900 dark:text-emerald-200">Laporan terkirim. Simpan dua baris ini sekarang.</p>
            <dl className="mt-3 space-y-2">
                <div>
                    <dt className="text-xs text-emerald-800 dark:text-emerald-300">Nomor Tiket</dt>
                    <dd className="font-mono text-lg font-bold tracking-wider">{tiket.nomor_tiket}</dd>
                </div>
                <div>
                    <dt className="text-xs text-emerald-800 dark:text-emerald-300">Kode Akses</dt>
                    <dd className="font-mono text-lg font-bold tracking-widest">{tiket.kode_akses}</dd>
                </div>
            </dl>
            <Button
                type="button"
                variant="outline"
                size="sm"
                className="mt-3"
                onClick={() => {
                    navigator.clipboard
                        ?.writeText(`${tiket.nomor_tiket} / ${tiket.kode_akses}`)
                        .then(() => toast.success('Tersalin.'))
                        .catch(() => toast.error('Gagal menyalin. Catat manual.'));
                }}
            >
                <Copy className="mr-2 h-4 w-4" />
                Salin
            </Button>
            <p className="mt-3 text-xs text-emerald-900 dark:text-emerald-300">
                Kode akses <strong>tidak bisa dipulihkan</strong> kalau hilang — memulihkannya menuntut identitas Anda, dan itu persis yang sedang
                dijaga. Pakai keduanya di tab <strong>Cek Status Laporan</strong> untuk melihat perkembangan dan menjawab pertanyaan penindaklanjut.
            </p>
        </div>
    );
}

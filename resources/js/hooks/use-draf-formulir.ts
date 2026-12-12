import { usePage } from '@inertiajs/react';
import { useEffect, useRef, useState } from 'react';
import { toast } from 'sonner';

/**
 * Draf otomatis untuk formulir panjang: isian disimpan ke localStorage
 * peramban 1,5 detik setelah berhenti mengetik, dipulihkan saat formulir
 * dibuka lagi (dengan pemberitahuan dan tombol "Buang draf"), dan dihapus
 * setelah tersimpan ke server. Mati listrik atau koneksi putus tidak lagi
 * menghilangkan isian. Perilaku tombol Simpan tidak berubah.
 *
 * Dengan opsi `server` (formulir IRS Pemda, IRS PD, IRO PD; keputusan
 * pemilik 10 Desember 2026) draf yang sama juga disimpan di sistem
 * (/draf-formulir, DrafFormulirService), sehingga tetap ada walau peramban
 * dibersihkan atau pengisi pindah komputer. Draf dikirim juga saat dialog
 * ditutup, halaman ditinggalkan, atau tab disembunyikan, supaya ketikan
 * terakhir tidak tertinggal. Saat dibuka, draf yang paling baru di antara
 * peramban dan sistem yang dipulihkan.
 *
 * `kunci` harus unik per formulir DAN per baris yang disunting (mis.
 * `rpp-form-12`), supaya draf baris lain tidak tercampur; dengan opsi
 * `server`, kunci juga harus cocok dengan DrafFormulirService::POLA_KUNCI.
 * Simpan hanya ketika `aktif` (formulir sedang terbuka).
 *
 * Akun bersama (`auth.isAkunBersama`: CEE_Survey, LAPOR) tidak memakai draf
 * sama sekali, karena dipakai bergantian banyak responden.
 *
 * Draf peramban dipisah per akun (`draf:<id pengguna>:<kunci>`): satu
 * komputer bisa dipakai bergantian, mis. laptop bimtek atau akun demo, dan
 * draf satu akun tidak boleh muncul di akun lain.
 */

export type StatusDraf =
    | { keadaan: 'kosong' }
    | { keadaan: 'menyimpan' }
    | { keadaan: 'tersimpan'; waktu: string }
    | { keadaan: 'lokal'; waktu: string };

type Draf<T> = { data: T; waktu: string };

type OpsiDraf = {
    /** Simpan juga ke sistem, bukan hanya ke peramban ini. */
    server?: boolean;
};

const JEDA_SIMPAN_MS = 1500;
// Peramban menolak permintaan keepalive yang badannya di atas ~64 KB.
const BATAS_KEEPALIVE = 60000;

function tokenXsrf(): string {
    const cocok = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]*)/);
    return cocok ? decodeURIComponent(cocok[1]) : '';
}

function mintaServer(metode: 'GET' | 'PUT' | 'DELETE', kunci: string, isi?: string, keepalive = false): Promise<Response> {
    return fetch('/draf-formulir/' + encodeURIComponent(kunci), {
        method: metode,
        credentials: 'same-origin',
        keepalive: keepalive && (isi === undefined || new TextEncoder().encode(isi).length < BATAS_KEEPALIVE),
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-XSRF-TOKEN': tokenXsrf(),
            ...(isi !== undefined ? { 'Content-Type': 'application/json' } : {}),
        },
        body: isi,
    });
}

function bacaLokal<T>(namaKunci: string): Draf<T> | null {
    try {
        const mentah = localStorage.getItem(namaKunci);
        if (!mentah) return null;
        const draf = JSON.parse(mentah) as Draf<T>;
        return draf && typeof draf === 'object' && draf.data && typeof draf.waktu === 'string' ? draf : null;
    } catch {
        return null;
    }
}

/** Isian setelah draf ditimpakan; nilai kosong (null) dari draf diabaikan supaya kolom teks tidak rusak. */
function gabung<T extends object>(dasar: T, draf: T): T {
    const hasil = { ...dasar } as Record<string, unknown>;
    Object.entries(draf).forEach(([k, v]) => {
        if (v !== null && v !== undefined) hasil[k] = v;
    });
    return hasil as T;
}

const sama = (a: unknown, b: unknown) => JSON.stringify(a) === JSON.stringify(b);

/**
 * Untuk onSuccess formulir yang memakai draf. Inertia menganggap kunjungan
 * berhasil walau jawabannya halaman lain, mis. halaman masuk karena sesi
 * habis. Bila begitu, data belum tentu tersimpan: beri tahu pengisi dan
 * kembalikan false, supaya draf tidak dihapus dan dialog tidak ditutup.
 */
export function pastikanTersimpan(halaman: { component: string }, komponenAsal: string): boolean {
    if (halaman.component === komponenAsal) return true;
    toast.error('Data belum tersimpan: halaman berpindah sebelum penyimpanan selesai, mungkin karena sesi habis.', {
        description: 'Isian Anda tersimpan sebagai draf dan kembali saat formulir dibuka lagi.',
        duration: 15000,
    });
    return false;
}

const jamTampil = (waktu: string) => new Date(waktu).toLocaleString('id-ID');

// Kolom jam di sistem menyimpan sampai detik saja: bandingkan dalam detik.
const detik = (waktu: string) => Math.floor(Date.parse(waktu) / 1000);

export function useDrafFormulir<T extends object>(kunci: string, data: T, setData: (data: T) => void, aktifDiminta = true, opsi: OpsiDraf = {}) {
    const auth = (usePage().props as { auth?: { user?: { id?: number } | null; isDemo?: boolean; isAkunBersama?: boolean } }).auth;
    // Akun bersama (CEE_Survey, LAPOR) dipakai bergantian: tanpa draf sama sekali.
    const aktif = aktifDiminta && !auth?.isAkunBersama;
    const server = opsi.server ?? false;
    const idPengguna = auth?.user?.id;
    // Kunci sebelum draf dipisah per akun (10 Desember 2026).
    const namaKunciLama = 'draf:' + kunci;
    const namaKunci = idPengguna ? `draf:${idPengguna}:${kunci}` : namaKunciLama;
    // Draf lama tanpa pemilik dipindahkan sekali ke akun yang pertama membuka
    // formulirnya, kecuali akun demo: akun itu dipakai siapa saja.
    const bolehAmbilDrafLama = namaKunci !== namaKunciLama && !auth?.isDemo;
    const [statusDraf, setStatusDraf] = useState<StatusDraf>({ keadaan: 'kosong' });

    // Berapa perubahan isian berikutnya yang bukan ketikan (isian awal, draf
    // yang dipulihkan, isian yang dikembalikan) sehingga tidak disimpan
    // sebagai draf baru. Draf yang dipulihkan tidak boleh mendapat jam baru:
    // draf lama akan tampak lebih baru daripada draf di perangkat lain.
    const lewati = useRef(0);
    const dataTerkini = useRef(data);
    const tertunda = useRef<Draf<T> | null>(null); // ketikan yang belum dikirim
    const pewaktu = useRef<ReturnType<typeof setTimeout> | null>(null);
    const antrean = useRef<Promise<unknown>>(Promise.resolve()); // PUT dan DELETE berurutan
    const sesi = useRef(0); // naik tiap formulir dibuka/ditutup: jawaban yang terlambat diabaikan

    useEffect(() => {
        dataTerkini.current = data;
    });

    /** Kirim permintaan ke sistem setelah permintaan sebelumnya selesai, supaya hapus tidak didahului simpan. */
    const antrekan = (kerja: () => Promise<unknown>) => {
        antrean.current = antrean.current.then(kerja).catch(() => undefined);
    };

    const kirimKeServer = (kunciDraf: string, draf: Draf<T>, keepalive = false) => {
        if (!server) return;
        let isi: string;
        try {
            isi = JSON.stringify({ data: draf.data, waktu: draf.waktu });
        } catch {
            return;
        }
        const sesiIni = sesi.current;
        setStatusDraf({ keadaan: 'menyimpan' });
        antrekan(async () => {
            try {
                const jawab = await mintaServer('PUT', kunciDraf, isi, keepalive);
                if (!jawab.ok) throw new Error(String(jawab.status));
                const { waktu } = (await jawab.json()) as { waktu: string };
                if (sesi.current === sesiIni) setStatusDraf({ keadaan: 'tersimpan', waktu: waktu ?? draf.waktu });
            } catch {
                if (sesi.current === sesiIni) setStatusDraf({ keadaan: 'lokal', waktu: draf.waktu });
            }
        });
    };

    /** Simpan ketikan yang masih menunggu jeda, sekarang juga. */
    const kirimTertunda = (keepalive = false) => {
        if (pewaktu.current) {
            clearTimeout(pewaktu.current);
            pewaktu.current = null;
        }
        const draf = tertunda.current;
        if (!draf) return;
        tertunda.current = null;
        try {
            localStorage.setItem(namaKunci, JSON.stringify(draf));
        } catch {
            // penuh atau tidak tersedia: salinan di sistem tetap dikirim
        }
        if (server) {
            kirimKeServer(kunci, draf, keepalive);
        } else {
            setStatusDraf({ keadaan: 'lokal', waktu: draf.waktu });
        }
    };

    const buangSemua = () => {
        if (pewaktu.current) {
            clearTimeout(pewaktu.current);
            pewaktu.current = null;
        }
        tertunda.current = null;
        try {
            localStorage.removeItem(namaKunci);
        } catch {
            // abaikan
        }
        if (server) {
            const kunciDraf = kunci;
            // keepalive: tetap terkirim walau tab langsung ditutup sesudah
            // Simpan. Diulang bila jaringan putus, supaya draf formulir baru
            // yang sudah tersimpan tidak muncul lagi dan tersimpan dua kali.
            antrekan(async () => {
                for (let coba = 1; coba <= 3; coba++) {
                    try {
                        const jawab = await mintaServer('DELETE', kunciDraf, undefined, true);
                        if (jawab.status < 500) return;
                    } catch {
                        // jaringan putus: coba lagi
                    }
                    await new Promise((selesai) => setTimeout(selesai, 2000 * coba));
                }
            });
        }
        setStatusDraf({ keadaan: 'kosong' });
    };

    // Pulihkan draf saat formulir dibuka; kirim sisa ketikan saat ditutup.
    useEffect(() => {
        if (!aktif) {
            lewati.current = 0;
            setStatusDraf({ keadaan: 'kosong' });
            return;
        }
        const sesiIni = ++sesi.current;
        // Isian awal formulir yang baru dibuka bukan ketikan: jangan jadi draf.
        lewati.current = 1;
        // Isian sebelum draf dipulihkan; "Buang draf" kembali ke sini tanpa
        // memuat ulang halaman, jadi dialog formulir tetap terbuka.
        const awal = dataTerkini.current;
        let idPemberitahuan: string | number | undefined;

        const terapkan = (draf: Draf<T>, dariSistem: boolean) => {
            // Formulir sudah ditutup atau berganti baris: jangan isi formulir lain.
            if (sesi.current !== sesiIni) return;
            if (idPemberitahuan !== undefined) toast.dismiss(idPemberitahuan);
            // Ketikan yang belum terkirim digantikan draf ini atas pilihan pengisi.
            if (pewaktu.current) {
                clearTimeout(pewaktu.current);
                pewaktu.current = null;
            }
            tertunda.current = null;
            if (dariSistem) {
                try {
                    localStorage.setItem(namaKunci, JSON.stringify(draf));
                } catch {
                    // abaikan
                }
            }
            lewati.current += 1;
            setData(gabung(awal, draf.data));
            idPemberitahuan = toast.info(dariSistem ? 'Draf dipulihkan dari sistem' : 'Draf yang belum tersimpan dipulihkan', {
                description: `Terakhir diketik ${jamTampil(draf.waktu)}. Isian kembali seperti sebelum formulir ditutup.`,
                duration: 12000,
                action: {
                    label: 'Buang draf',
                    onClick: () => {
                        buangSemua();
                        if (sesi.current !== sesiIni) {
                            toast.success('Draf dibuang.');
                            return;
                        }
                        // Pengembalian isian ini bukan ketikan baru: jangan
                        // sampai ia tersimpan lagi sebagai draf.
                        lewati.current += 1;
                        setData(awal);
                        toast.success('Draf dibuang. Isian kembali seperti sebelum draf dipulihkan.');
                    },
                },
            });
        };

        let lokal = bacaLokal<T>(namaKunci);
        if (!lokal && bolehAmbilDrafLama) {
            lokal = bacaLokal<T>(namaKunciLama);
            if (lokal) {
                try {
                    localStorage.setItem(namaKunci, JSON.stringify(lokal));
                    localStorage.removeItem(namaKunciLama);
                } catch {
                    // abaikan: draf tetap dipulihkan dari kunci lama kali ini
                }
            }
        }
        let setelahPulih = awal;
        if (lokal && !sama(gabung(awal, lokal.data), awal)) {
            terapkan(lokal, false);
            setelahPulih = gabung(awal, lokal.data);
        }

        if (server) {
            mintaServer('GET', kunci)
                .then((r) => (r.ok ? (r.json() as Promise<{ data: T | null; waktu: string | null }>) : null))
                .then((srv) => {
                    if (sesi.current !== sesiIni || !srv) return;
                    const jamSistem = srv.data && srv.waktu ? detik(srv.waktu) : -Infinity;
                    // Draf peramban ini lebih baru (mis. sistem sempat tidak
                    // terjangkau): susulkan ke sistem dengan jam ketiknya sendiri.
                    if (lokal && detik(lokal.waktu) > jamSistem) {
                        kirimKeServer(kunci, lokal);
                        return;
                    }
                    if (!srv.data || !srv.waktu) return;
                    const draf: Draf<T> = { data: srv.data, waktu: srv.waktu };
                    // Draf yang sama dengan di peramban ini: sudah dipulihkan.
                    if (lokal && detik(lokal.waktu) === jamSistem) {
                        setStatusDraf({ keadaan: 'tersimpan', waktu: draf.waktu });
                        return;
                    }
                    const kini = dataTerkini.current;
                    if (sama(gabung(kini, draf.data), kini)) {
                        setStatusDraf({ keadaan: 'tersimpan', waktu: draf.waktu });
                        return;
                    }
                    if (!sama(kini, setelahPulih)) {
                        // Pengisi sudah mulai mengetik sebelum jawaban sistem
                        // tiba: jangan timpa ketikannya, tawarkan saja.
                        toast.info('Ada draf yang lebih baru di sistem', {
                            description: `Terakhir diketik ${jamTampil(draf.waktu)}, mungkin dari perangkat lain. Pulihkan untuk menggantikan isian sekarang.`,
                            duration: 15000,
                            action: { label: 'Pulihkan', onClick: () => terapkan(draf, true) },
                        });
                        return;
                    }
                    terapkan(draf, true);
                    setStatusDraf({ keadaan: 'tersimpan', waktu: draf.waktu });
                })
                .catch(() => undefined);
        }

        // Tab disembunyikan atau halaman ditutup: kirim sisa ketikan sekarang,
        // dengan keepalive supaya tetap sampai walau halaman sudah hilang.
        const saatDitinggal = () => {
            if (document.visibilityState === 'hidden') kirimTertunda(true);
        };
        const saatDitutup = () => kirimTertunda(true);
        document.addEventListener('visibilitychange', saatDitinggal);
        window.addEventListener('pagehide', saatDitutup);

        return () => {
            document.removeEventListener('visibilitychange', saatDitinggal);
            window.removeEventListener('pagehide', saatDitutup);
            kirimTertunda();
            sesi.current += 1;
        };
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [aktif, namaKunci]);

    // Setiap perubahan isian menjadi draf, disimpan setelah jeda mengetik.
    useEffect(() => {
        if (!aktif) return;
        if (lewati.current > 0) {
            lewati.current -= 1;
            return;
        }
        tertunda.current = { data, waktu: new Date().toISOString() };
        if (pewaktu.current) clearTimeout(pewaktu.current);
        pewaktu.current = setTimeout(() => kirimTertunda(), JEDA_SIMPAN_MS);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [data, aktif, namaKunci]);

    /**
     * Panggil setelah isian benar-benar tersimpan: draf di peramban dan di
     * sistem dihapus. Perubahan isian berikutnya (formulir dikosongkan sesudah
     * simpan) bukan ketikan, jadi tidak disimpan sebagai draf baru.
     */
    const hapusDraf = () => {
        buangSemua();
        if (aktif) lewati.current += 1;
    };

    return { hapusDraf, statusDraf };
}

/**
 * Pembungkus useDrafFormulir untuk formulir selain IRS/IRO: draf ikut
 * disimpan di sistem kecuali untuk akun hanya-baca dan akun demo, dan nama
 * komponen halaman disediakan untuk pastikanTersimpan(). `tampilkanStatus`
 * menandai apakah StatusDraf perlu ditampilkan.
 */
export function useDrafIsian<T extends object>(kunci: string, data: T, setData: (data: T) => void, aktif = true) {
    const halaman = usePage();
    const auth = (halaman.props as { auth?: { isViewer?: boolean; isDemo?: boolean; isAkunBersama?: boolean } }).auth;
    const server = !auth?.isViewer && !auth?.isDemo;
    const hasil = useDrafFormulir(kunci, data, setData, aktif, { server });

    return { ...hasil, komponen: halaman.component, tampilkanStatus: server && !auth?.isAkunBersama };
}

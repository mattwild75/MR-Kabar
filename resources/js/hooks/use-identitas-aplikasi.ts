import { usePage } from '@inertiajs/react';

export interface IdentitasAplikasi {
    /** Nama Aplikasi di Settings > App Settings. */
    nama: string;
    /** Deskripsi di App Settings; null bila kosong. */
    deskripsi: string | null;
    /** Alamat logo di App Settings; null bila belum diunggah. */
    logo: string | null;
}

/** Nama cadangan bila App Settings belum terbaca: APP_NAME saat bundel dibangun. */
export const NAMA_APLIKASI_BAWAAN: string = import.meta.env.VITE_APP_NAME || 'MR Kabar';

/** Logo resmi bawaan (dengan lambang daerah), dipakai bila App Settings belum punya logo. */
export const LOGO_APLIKASI_BAWAAN = '/img/MRKabar-lengkap.png';

/**
 * Identitas aplikasi dari props halaman. Sumbernya prop bersama `identitas`
 * (ada di semua halaman, termasuk halaman publik); `setting` dan `name`
 * hanya cadangan untuk halaman yang dirender sebelum prop itu ada.
 */
export function identitasDariProps(props: unknown): IdentitasAplikasi {
    const p = (props ?? {}) as {
        identitas?: Partial<IdentitasAplikasi> | null;
        setting?: { nama_app?: string | null; deskripsi?: string | null; logo?: string | null } | null;
        name?: unknown;
    };
    const teks = (nilai: unknown) => (typeof nilai === 'string' ? nilai.trim() : '');
    const logoSetting = teks(p.setting?.logo);

    return {
        nama: teks(p.identitas?.nama) || teks(p.setting?.nama_app) || teks(p.name) || NAMA_APLIKASI_BAWAAN,
        deskripsi: teks(p.identitas?.deskripsi) || teks(p.setting?.deskripsi) || null,
        logo: teks(p.identitas?.logo) || (logoSetting ? `/storage/${logoSetting.replace(/^\/+/, '')}` : null),
    };
}

/**
 * Nama, deskripsi, dan logo aplikasi menurut Settings > App Settings. Semua
 * tulisan yang menyebut nama aplikasi ini memakainya, jadi mengganti nama di
 * App Settings ikut mengganti seluruh tampilan.
 */
export function useIdentitasAplikasi(): IdentitasAplikasi {
    return identitasDariProps(usePage().props);
}

/** Singkatan useIdentitasAplikasi().nama. */
export function useNamaAplikasi(): string {
    return useIdentitasAplikasi().nama;
}

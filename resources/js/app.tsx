import '../css/app.css';

import { createInertiaApp, router } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createRoot } from 'react-dom/client';
import { toast } from 'sonner';
import { route as routeFn } from 'ziggy-js';
import { initializeTheme } from './hooks/use-appearance';
import { identitasDariProps } from './hooks/use-identitas-aplikasi';

declare global {
    const route: typeof routeFn;
}

// Props halaman pertama, tertanam di atribut data-page.
const propsAwal = (() => {
    try {
        const raw = document.getElementById('app')?.dataset.page;
        return raw ? JSON.parse(raw)?.props : null;
    } catch {
        return null;
    }
})();

// Akhiran judul tab peramban = Nama Aplikasi di Settings > App Settings, bukan
// APP_NAME yang tertanam saat bundel dibangun. Diperbarui di setiap kunjungan,
// jadi nama yang baru disimpan langsung terpakai tanpa memuat ulang halaman.
let namaAplikasi = identitasDariProps(propsAwal).nama;
router.on('navigate', (event) => {
    const lama = namaAplikasi;
    namaAplikasi = identitasDariProps(event.detail.page.props).nama;
    // Judul halaman yang baru tampil dirakit sebelum peristiwa ini, jadi
    // akhirannya masih nama lama — betulkan di tempat.
    if (lama !== namaAplikasi && document.title.endsWith(` - ${lama}`)) {
        document.title = `${document.title.slice(0, -lama.length)}${namaAplikasi}`;
    }
});

createInertiaApp({
    title: (title) => `${title} - ${namaAplikasi}`,
    resolve: (name) => resolvePageComponent(`./pages/${name}.tsx`, import.meta.glob('./pages/**/*.tsx')),
    setup({ el, App, props }) {
        const root = createRoot(el);

        root.render(<App {...props} />);
    },
    // Bilah progres tipis di tepi atas saat berpindah halaman — warna
    // identitas supaya terlihat di latar terang maupun gelap, tanpa spinner.
    progress: {
        color: '#A8201A',
        showSpinner: false,
    },
});

/**
 * Pengaman peran peninjau (`eksekutif`) di sisi peramban.
 *
 * Dipasang SEKALI di sini, bukan disebar sebagai pengecekan di puluhan
 * halaman: satu halaman baru yang lupa memeriksa langsung membocorkan tombol
 * yang bisa ditekan. Di sini, setiap kunjungan yang mengubah data dibatalkan
 * lebih awal berikut penjelasannya — jadi pengguna tidak menunggu permintaan
 * pulang-pergi hanya untuk ditolak.
 *
 * Ini murni kenyamanan. Larangan yang sebenarnya ditegakkan middleware
 * ViewerReadOnly di server, yang tetap menolak walau JavaScript ini dilewati.
 */
// '/pkpt/' ikut aman karena peran apip memakai penjaga yang sama tetapi
// memang berhak menulis di sana. Untuk peran eksekutif, penolakannya tetap
// terjadi di server lewat ViewerReadOnly — penjaga di sini murni kenyamanan.
const AMAN_UNTUK_PENINJAU = ['logout', 'session-extend', 'notifications', 'settings/password', '/pkpt'];

// Perannya tidak berubah selama sesi berjalan (ganti akun = muat ulang penuh),
// jadi cukup dibaca sekali dari props halaman pertama.
const isViewer = Boolean(propsAwal?.auth?.isViewer);

if (isViewer) {
    router.on('before', (event) => {
        const { method, url } = event.detail.visit;
        if (!method || method.toLowerCase() === 'get') return;
        if (AMAN_UNTUK_PENINJAU.some((s) => String(url).includes(s))) return;

        toast.error(`Akun ini hanya dapat melihat data ${namaAplikasi}, tidak dapat mengubahnya.`);
        event.preventDefault();
    });
}

// This will set light / dark mode on load...
initializeTheme();

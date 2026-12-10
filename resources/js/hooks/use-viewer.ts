import { usePage } from '@inertiajs/react';

/**
 * True kalau akun yang sedang masuk hanya boleh MEMBACA data MR Kabar.
 *
 * Dua peran memenuhi ini: `eksekutif` yang memang tidak boleh mengubah apa
 * pun, dan `apip` yang hak tulisnya terbatas pada menu PKPT Berbasis Risiko.
 *
 * Dipakai HANYA untuk menyembunyikan tombol aksi supaya tidak ada tombol yang
 * ditekan lalu berujung penolakan. Ini bukan pengamanan — larangan
 * sesungguhnya ditegakkan middleware ViewerReadOnly di sisi server, yang
 * menolak seluruh POST/PUT/PATCH/DELETE apa pun yang dilakukan di peramban.
 */
export function useIsViewer(): boolean {
    const { props } = usePage();
    const auth = props?.auth as { isViewer?: boolean } | undefined;
    return Boolean(auth?.isViewer);
}

/**
 * True khusus untuk peran `apip`.
 *
 * Dipakai membedakan bunyi pita penjelas: akun APIP memang tidak dapat
 * mengubah data risiko, tetapi bukan berarti tidak dapat mengubah apa pun —
 * seluruh menu PKPT Berbasis Risiko justru pekerjaannya.
 */
export function useIsApip(): boolean {
    const { props } = usePage();
    const auth = props?.auth as { isApip?: boolean } | undefined;
    return Boolean(auth?.isApip);
}

/**
 * True untuk akun demo DEMO_MRKABAR (peran `demo`). Tampilannya sama dengan
 * PIC dan formulirnya boleh diisi untuk latihan; server menolak semua
 * penyimpanan (ViewerReadOnly), jadi halaman cukup menjelaskannya lewat pita
 * dan tidak menyimpan draf ke sistem.
 */
export function useIsDemo(): boolean {
    const { props } = usePage();
    const auth = props?.auth as { isDemo?: boolean } | undefined;
    return Boolean(auth?.isDemo);
}

/**
 * True untuk akun bersama LAPOR (masuk lewat kode QR). Dashboard baginya
 * hanya untuk dilihat: pemilih tahun tetap bisa dipakai, isi widget tidak
 * bisa diklik. Server tetap menolak halaman lain lewat RestrictLaporRisikoRole.
 */
export function useIsLapor(): boolean {
    const { props } = usePage();
    const auth = props?.auth as { isLapor?: boolean } | undefined;
    return Boolean(auth?.isLapor);
}

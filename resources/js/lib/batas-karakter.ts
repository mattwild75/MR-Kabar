import { toast } from 'sonner';

/**
 * Panjang teks dalam karakter (code point). Cara hitung ini sama dengan
 * varchar utf8mb4 di MySQL dan mb_strlen di validasi server
 * (BatasKarakterRisiko). String JavaScript menghitung emoji sebagai dua
 * unit, jadi .length tidak dipakai untuk angka yang ditampilkan.
 */
export function panjangKarakter(teks: string | null | undefined): number {
    return Array.from(teks ?? '').length;
}

export type KeadaanBatas = 'tercapai' | 'dipotong' | 'lewat';

/**
 * Pop-up peringatan batas karakter. Satu id per isian: ketikan berulang di
 * batas memperbarui pop-up yang sama, tidak menumpuk.
 */
export function ingatkanBatasKarakter(namaIsian: string, batas: number, keadaan: KeadaanBatas, lebih = 0): void {
    const judul = keadaan === 'lewat' ? `${namaIsian} melebihi ${batas} karakter` : `Batas ${batas} karakter tercapai`;
    const rincian: Record<KeadaanBatas, string> = {
        tercapai: `${namaIsian} paling banyak ${batas} karakter, termasuk kode kategori. Ketikan berikutnya tidak masuk; ringkas uraian bila perlu menambah kata.`,
        dipotong: `Teks yang ditempel lebih panjang dari sisa ruang, jadi hanya bagian awalnya yang masuk sampai ${batas} karakter. Periksa ujung uraian Anda.`,
        lewat: `Isian sekarang lebih ${lebih} karakter dari batas ${batas}. Ringkas uraian dulu; data yang melebihi batas tidak bisa disimpan.`,
    };

    toast.warning(judul, { id: `batas-karakter:${namaIsian}`, description: rincian[keadaan], duration: 8000 });
}

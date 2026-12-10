import { useId, useMemo, useRef } from 'react';
import { Textarea } from '@/components/ui/textarea';
import { ingatkanBatasKarakter, panjangKarakter, type KeadaanBatas } from '@/lib/batas-karakter';
import { cn } from '@/lib/utils';

interface CategorizedTextareaProps {
  id?: string;
  value: string;
  onChange: (value: string) => void;
  categories: string[];
  rows?: number;
  className?: string;
  uraianPlaceholder?: string;
  /** Sembunyikan textarea uraian bebas — dipakai utk field yg cukup kategori saja (mis. C/UC), tanpa alasan tertulis. */
  hideUraian?: boolean;
  /**
   * Batas panjang nilai tersimpan, yaitu kode kategori plus uraian, mis. 255
   * untuk kolom varchar(255). Uraian tidak bisa diketik melewatinya, pop-up
   * muncul saat batas tercapai, dan penghitung tampil di bawah uraian.
   */
  batasKarakter?: number;
  /** Nama isian di pop-up batas karakter. */
  namaIsian?: string;
}

/**
 * Field gabungan kategori tetap + uraian bebas, disimpan sebagai satu string
 * "Kategori (uraian)" (mis. "Eksternal (Kebijakan Pusat Berubah)"). Kategori
 * dipilih lewat tombol, uraian ditulis bebas di textarea di bawahnya.
 */
export default function CategorizedTextarea({
  id,
  value,
  onChange,
  categories,
  rows = 2,
  className,
  uraianPlaceholder = 'Tulis uraian...',
  hideUraian = false,
  batasKarakter,
  namaIsian = 'Isian ini',
}: CategorizedTextareaProps) {
  const { category, uraian } = useMemo(() => parseValue(value, categories), [value, categories]);
  const idPenghitung = useId();
  // Menempel memicu paste lalu (di Chrome) textInput dan input secara
  // berurutan dalam satu tugas. Selama rangkaian itu pesan "dipotong" dari
  // onPaste tidak boleh tertimpa pesan "tercapai" yang lebih umum.
  const sedangMenempel = useRef(false);

  // Kode kategori ikut tersimpan sebagai "KODE (uraian)", jadi ruang untuk
  // uraian = batas dikurangi kode, spasi, dan sepasang kurung.
  const batasUraian =
    batasKarakter === undefined ? undefined : Math.max(0, batasKarakter - (category ? panjangKarakter(category) + 3 : 0));
  const panjangNilai = panjangKarakter(buildValue(category, uraian));
  const lebih = batasKarakter === undefined ? 0 : Math.max(0, panjangNilai - batasKarakter);

  const ingatkan = (keadaan: KeadaanBatas, kelebihan = 0) => {
    if (batasKarakter !== undefined) {
      ingatkanBatasKarakter(namaIsian, batasKarakter, keadaan, kelebihan);
    }
  };

  const setCategory = (newCategory: string) => {
    const baru = buildValue(newCategory, uraian);
    // Uraian yang sudah penuh bisa melewati batas begitu kodenya ditambahkan.
    // Tidak dipotong diam-diam: pengisi diberi tahu dan meringkas sendiri.
    if (batasKarakter !== undefined && panjangKarakter(baru) > batasKarakter) {
      ingatkan('lewat', panjangKarakter(baru) - batasKarakter);
    }
    onChange(baru);
  };

  const setUraian = (newUraian: string) => {
    onChange(buildValue(category, newUraian));
  };

  // Penjagaan ketikan memakai maxLength bawaan peramban, yang menghitung
  // unit UTF-16 (.length). Deteksi pop-up di bawah memakai satuan yang sama
  // supaya muncul tepat saat peramban menolak ketikan.
  const sisaSetelah = (el: HTMLTextAreaElement, tambahan: number) =>
    el.value.length - (el.selectionEnd - el.selectionStart) + tambahan;

  return (
    <div className="space-y-2">
      <div className="flex flex-wrap gap-2">
        {categories.map((c) => (
          <button
            key={c}
            type="button"
            onClick={() => setCategory(c)}
            className={cn(
              'rounded-md border-2 px-3 py-1.5 text-sm font-medium transition-colors',
              category === c
                ? 'border-blue-500 bg-blue-500 text-white dark:border-blue-400 dark:bg-blue-400 dark:text-slate-950'
                : 'border-input bg-transparent text-foreground hover:bg-accent hover:text-accent-foreground',
            )}
          >
            {c}
          </button>
        ))}
      </div>
      {!hideUraian && (
        <Textarea
          id={id}
          value={uraian}
          rows={rows}
          className={className}
          placeholder={uraianPlaceholder}
          maxLength={batasUraian}
          aria-describedby={batasKarakter !== undefined ? idPenghitung : undefined}
          onChange={(e) => {
            const baru = e.target.value;
            if (
              batasUraian !== undefined &&
              !sedangMenempel.current &&
              baru.length >= batasUraian &&
              baru.length > uraian.length
            ) {
              ingatkan('tercapai');
            }
            setUraian(baru);
          }}
          onBeforeInput={(e) => {
            // Ketikan yang ditolak maxLength tidak memicu onChange sama
            // sekali; di sinilah pengisi tahu kenapa hurufnya tidak muncul.
            const data = (e.nativeEvent as unknown as { data?: string | null }).data ?? '';
            if (
              batasUraian !== undefined &&
              !sedangMenempel.current &&
              data !== '' &&
              sisaSetelah(e.currentTarget, data.length) > batasUraian
            ) {
              ingatkan('tercapai');
            }
          }}
          onPaste={(e) => {
            const teks = e.clipboardData.getData('text');
            if (batasUraian !== undefined && teks !== '' && sisaSetelah(e.currentTarget, teks.length) > batasUraian) {
              ingatkan('dipotong');
              sedangMenempel.current = true;
              setTimeout(() => {
                sedangMenempel.current = false;
              }, 0);
            }
          }}
        />
      )}
      {!hideUraian && batasKarakter !== undefined && (
        <p
          id={idPenghitung}
          className={cn(
            'text-right text-xs tabular-nums',
            lebih > 0
              ? 'font-medium text-destructive'
              : panjangNilai >= batasKarakter * 0.9
                ? 'text-amber-700 dark:text-amber-400'
                : 'text-muted-foreground',
          )}
        >
          {lebih > 0
            ? `${panjangNilai}/${batasKarakter} karakter: lebih ${lebih}, ringkas dulu sebelum menyimpan`
            : `${panjangNilai}/${batasKarakter} karakter`}
        </p>
      )}
    </div>
  );
}

function parseValue(value: string, categories: string[]): { category: string; uraian: string } {
  const trimmed = (value ?? '').trim();

  for (const c of categories) {
    if (trimmed === c) {
      return { category: c, uraian: '' };
    }
    const prefix = `${c} (`;
    if (trimmed.startsWith(prefix) && trimmed.endsWith(')')) {
      return { category: c, uraian: trimmed.slice(prefix.length, -1) };
    }
  }

  return { category: '', uraian: trimmed };
}

function buildValue(category: string, uraian: string): string {
  // TIDAK di-trim() — nilai apa adanya yg diketik user (termasuk spasi di
  // akhir yg sedang diketik) harus tersimpan mentah, supaya saat string
  // ini di-parseValue() ulang lewat parent onChange, textarea tidak
  // "menelan balik" spasi yg baru saja ditekan (trim() di sini dulu bikin
  // tombol spasi terasa tidak berfungsi — tiap tekan spasi langsung
  // terhapus sebelum sempat tampil).
  if (!category) {
    return uraian;
  }

  return uraian !== '' ? `${category} (${uraian})` : category;
}

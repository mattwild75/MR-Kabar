"""Tampilkan kepala tabel rencana 2026 di P-Renja: baris nomor kolom (1, 2, 3, ...)
beserta judul kolom di atasnya, untuk menentukan kolom kode, nama, indikator,
dan target (sesudah perubahan) per dokumen.

    python -I kepala_tabel.py <pdf> <hal_awal> [hal_akhir]
"""
import re
import sys

import fitz

sys.stdout.reconfigure(encoding="utf-8")
pdf, a = sys.argv[1], int(sys.argv[2])
b = int(sys.argv[3]) if len(sys.argv) > 3 else a
doc = fitz.open(pdf)
for h in range(a, b + 1):
    pg = doc[h - 1]
    for tb in pg.find_tables().tables:
        rows = tb.extract()
        idx = next((i for i, r in enumerate(rows)
                    if sum(1 for c in r if c and re.fullmatch(r"\s*\d{1,2}\s*", c)) >= 5), None)
        if idx is None:
            continue
        nomor = {c.strip(): j for j, c in enumerate(rows[idx]) if c and re.fullmatch(r"\s*\d{1,2}\s*", c)}
        print(f"=== hal {h}: {len(rows)} baris x {tb.col_count} kolom; baris nomor ke-{idx}")
        for n, j in sorted(nomor.items(), key=lambda x: int(x[0])):
            judul = " / ".join(dict.fromkeys(
                (rows[i][k] or "").replace("\n", " ").strip()
                for i in range(idx) for k in range(max(0, j - 3), j + 1) if (rows[i][k] or "").strip()))
            contoh = next(((r[j] or "").replace("\n", " ")[:40] for r in rows[idx + 1:] if (r[j] or "").strip()), "")
            print(f"  {n:>2} [kol {j:>2}] {judul[:90]:<90} | contoh: {contoh}")
        break
    else:
        continue
    break

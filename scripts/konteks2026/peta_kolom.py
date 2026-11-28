"""Ringkas peta kolom tabel rencana 2026 di setiap P-Renja berkode: satu baris per dokumen.

Label: K kode, N nama program/kegiatan, I indikator, S kelompok sasaran, L lokasi,
T target, P pagu, D sumber dana, M prakiraan maju, O perangkat daerah; akhiran
b = sebelum perubahan, a = sesudah perubahan.

    python -I peta_kolom.py <folder_prenja>
"""
import os
import re
import sys

import fitz

sys.stdout.reconfigure(encoding="utf-8")
KODE = re.compile(r"\b\d\s?\.\s?\d{2}\s?\.\s?\d{2}\s?\.\s?\d\s?\.\s?\d{2}")


def label(judul):
    j = judul.lower()
    for kunci, lb in [("kode", "K"), ("prakiraan", "M"), ("2027", "M"), ("indikator", "I"), ("kelompok", "S"),
                      ("lokasi", "L"), ("target", "T"), ("pagu", "P"), ("sumber", "D"), ("perangkat", "O"),
                      ("program", "N"), ("urusan", "N"), ("kegiatan", "N")]:
        if kunci in j:
            akhir = "a" if "sesudah" in j.split("/")[-1] or j.endswith("sesudah / perubahan") else ("b" if "sebelum" in j.split("/")[-1] else "")
            return lb + akhir
    return "?"


def peta_halaman(pg):
    for tb in pg.find_tables().tables:
        rows = tb.extract()
        idx = next((i for i, r in enumerate(rows)
                    if sum(1 for c in r if c and re.fullmatch(r"\s*\d{1,2}\s*", c)) >= 5), None)
        if idx is None:
            continue
        hasil = []
        for j, c in enumerate(rows[idx]):
            if not (c and re.fullmatch(r"\s*\d{1,2}\s*", c)):
                continue
            judul = " / ".join(dict.fromkeys((rows[i][k] or "").replace("\n", " ").strip()
                                             for i in range(idx) for k in range(max(0, j - 3), j + 1)
                                             if (rows[i][k] or "").strip()))
            contoh = next(((r[j] or "").replace("\n", " ")[:18] for r in rows[idx + 1:] if (r[j] or "").strip()), "")
            hasil.append((c.strip(), j, label(judul), contoh))
        return hasil
    return None


folder = sys.argv[1]
for nama in sorted(os.listdir(folder), key=lambda s: int(re.match(r"\d+", s).group())):
    doc = fitz.open(os.path.join(folder, nama))
    peta = None
    for i, pg in enumerate(doc):
        t = pg.get_text("text")
        if len(KODE.findall(t)) < 2:
            continue
        peta = peta_halaman(pg)
        if peta:
            print(f"{nama[:28]:<28} hal {i + 1:>3}: " + "  ".join(f"{n}={lb}" for n, _, lb, _ in peta))
            ind = [(n, c) for n, _, lb, c in peta if lb.startswith(("I", "T"))]
            print(" " * 36 + "contoh: " + " | ".join(f"{n}:{c}" for n, c in ind))
            break
    if not peta:
        print(f"{nama[:28]:<28} -- tanpa baris nomor kolom")

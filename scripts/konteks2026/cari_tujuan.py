"""Cari halaman tabel tujuan/sasaran + indikator + target 2025-2029 di tiap Renstra.

    python -I cari_tujuan.py
"""
import os
import re
import sys

import fitz

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from umum import F_RENSTRA, berkas_per_opd  # noqa: E402

for opd, b in berkas_per_opd(F_RENSTRA).items():
    doc = fitz.open(os.path.join(F_RENSTRA, b))
    calon = []
    for i, pg in enumerate(doc):
        t = pg.get_text("text")
        tl = t.lower()
        if len(t.strip()) < 60:
            continue
        skor = 0
        skor += 2 if re.search(r"tujuan", tl) and re.search(r"sasaran", tl) else 0
        skor += 2 if "indikator" in tl else 0
        skor += 2 if "2029" in tl and "2025" in tl else 0
        skor += 1 if re.search(r"kondisi\s+(awal|akhir)|baseline|capaian\s+awal|target", tl) else 0
        skor += 1 if re.search(r"tabel\s+[45]\.\d", tl) else 0
        skor -= 3 if re.search(r"daftar\s+(isi|tabel)", tl) else 0
        if skor >= 7:
            calon.append(i + 1)
    print(f"{opd[:44]:<44} {b[:4]} hal {len(doc):>3}  calon {calon[:12]}")

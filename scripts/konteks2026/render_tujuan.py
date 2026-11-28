"""Render halaman tabel tujuan/sasaran setiap Renstra ke PNG untuk dibaca visual.

Halaman diambil dari hasil renstra_tujuan.py (kolom 'hal'); bila kosong, dicari
judul "Tabel 3.x/4.x ... Tujuan dan Sasaran" / "Teknik Merumuskan Tujuan".

    python -I render_tujuan.py        -> <kerja>/lihat/<no>_<OPD>_h<hal>.png + daftar
"""
import json
import os
import re
import sys

import fitz

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from umum import F_KERJA, F_RENSTRA, berkas_per_opd, kunci  # noqa: E402

keluar = os.path.join(F_KERJA, "lihat")
os.makedirs(keluar, exist_ok=True)
JUDUL = re.compile(r"(tabel\s+[3-5]\.\d+\.?\s*(teknik\s+merumuskan\s+)?tujuan|teknik\s+(me|pe)rumus\w*\s+tujuan|"
                   r"tujuan\s+dan\s+sasaran\s+(jangka|renstra|perangkat|kinerja))", re.I)
for n, (opd, b) in enumerate(berkas_per_opd(F_RENSTRA).items()):
    doc = fitz.open(os.path.join(F_RENSTRA, b))
    p = os.path.join(F_KERJA, "renstra", kunci(opd) + ".tujuan.json")
    e = json.load(open(p, encoding="utf-8")) if os.path.exists(p) else []
    hal = sorted({x["hal"] for x in e})
    if not hal:
        for i, pg in enumerate(doc):
            t = pg.get_text("text")
            if JUDUL.search(t) and not re.search(r"daftar\s+(isi|tabel)", t[:400], re.I):
                hal.append(i + 1)
        hal = hal[:2]
    for h in hal[:3]:
        pix = doc[h - 1].get_pixmap(dpi=110)
        f = os.path.join(keluar, f"{n:02d}_{kunci(opd)[:30]}_h{h}.png")
        pix.save(f)
    print(f"{n:02d} {opd[:44]:<44} hal {hal[:3]}")

"""Render sebagian lebar halaman (kolom kiri tabel) dengan resolusi tinggi untuk dibaca visual.

    python -I render_potong.py <renstra|prenja> <potongan_opd> <hal_awal-hal_akhir> <x0> <x1> [dpi]
x0/x1 = pecahan lebar halaman tampil (0..1). Keluaran: <kerja>/lihat/p_<opd>_h<hal>.png
"""
import os
import sys

import fitz

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from umum import F_KERJA, F_PRENJA, F_RENSTRA, berkas_per_opd, kunci  # noqa: E402

jenis, potong, rentang, x0, x1 = sys.argv[1:6]
dpi = int(sys.argv[6]) if len(sys.argv) > 6 else 170
F = F_RENSTRA if jenis == "renstra" else F_PRENJA
opd, b = next((o, x) for o, x in berkas_per_opd(F).items() if potong.upper() in o.upper())
doc = fitz.open(os.path.join(F, b))
a, z = (int(v) for v in rentang.split("-"))
for h in range(a, z + 1):
    pg = doc[h - 1]
    r = pg.rect
    klip = fitz.Rect(r.x0 + float(x0) * r.width, r.y0 + 0.2 * r.height, r.x0 + float(x1) * r.width, r.y1 - 0.08 * r.height)
    pix = pg.get_pixmap(dpi=dpi, clip=klip)
    f = os.path.join(F_KERJA, "lihat", f"p_{kunci(opd)[:20]}_h{h}.png")
    pix.save(f)
    print(f)

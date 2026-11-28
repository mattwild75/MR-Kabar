"""Render halaman tertentu satu dokumen ke PNG untuk dibaca visual.

    python -I render1.py <renstra|prenja> <potongan_opd> <hal[,hal2,...]> [dpi]
"""
import os
import sys

import fitz

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from umum import F_KERJA, F_PRENJA, F_RENSTRA, berkas_per_opd, kunci  # noqa: E402

jenis, potong, hal = sys.argv[1], sys.argv[2], sys.argv[3]
dpi = int(sys.argv[4]) if len(sys.argv) > 4 else 110
F = F_RENSTRA if jenis == "renstra" else F_PRENJA
for opd, b in berkas_per_opd(F).items():
    if potong.upper() in opd.upper():
        doc = fitz.open(os.path.join(F, b))
        for h in [int(x) for x in hal.split(",")]:
            pix = doc[h - 1].get_pixmap(dpi=dpi)
            f = os.path.join(F_KERJA, "lihat", f"z_{jenis}_{kunci(opd)[:24]}_h{h}.png")
            pix.save(f)
            print(f)
        break

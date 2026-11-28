"""Render halaman (diputar) dengan resolusi tertentu, opsional dipotong (y0 y1 x0 x1 pecahan gambar hasil putar).

    python -I render_putar.py <renstra|prenja> <potongan_opd> <hal_awal-hal_akhir> <derajat> [dpi] [y0] [y1]
y0/y1 = pecahan TINGGI gambar hasil putar yang diambil (0..1), mis. 0 0.6 untuk bagian atas.
"""
import io
import os
import sys

import fitz
from PIL import Image

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from umum import F_KERJA, F_PRENJA, F_RENSTRA, berkas_per_opd, kunci  # noqa: E402

jenis, potong, rentang, derajat = sys.argv[1:5]
dpi = int(sys.argv[5]) if len(sys.argv) > 5 else 130
y0 = float(sys.argv[6]) if len(sys.argv) > 6 else 0.0
y1 = float(sys.argv[7]) if len(sys.argv) > 7 else 1.0
x0 = float(sys.argv[8]) if len(sys.argv) > 8 else 0.0
x1 = float(sys.argv[9]) if len(sys.argv) > 9 else 1.0
F = F_RENSTRA if jenis == "renstra" else F_PRENJA
opd, b = next((o, x) for o, x in berkas_per_opd(F).items() if potong.upper() in o.upper())
doc = fitz.open(os.path.join(F, b))
a, z = (int(v) for v in rentang.split("-"))
for h in range(a, z + 1):
    pix = doc[h - 1].get_pixmap(dpi=dpi)
    im = Image.open(io.BytesIO(pix.tobytes("png"))).rotate(int(derajat), expand=True)
    W, H = im.size
    im = im.crop((int(x0 * W), int(y0 * H), int(x1 * W), int(y1 * H)))
    f = os.path.join(F_KERJA, "lihat", f"r_{kunci(opd)[:20]}_h{h}.png")
    im.save(f)
    print(f, im.size)

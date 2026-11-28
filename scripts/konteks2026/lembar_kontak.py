"""Lembar kontak: semua halaman PDF sebagai gambar kecil bernomor, untuk mencari halaman tabel.

    python -I lembar_kontak.py <renstra|prenja> <potongan_opd> [kolom] [lebar_px]
"""
import io
import os
import sys

import fitz
from PIL import Image, ImageDraw

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from umum import F_KERJA, F_PRENJA, F_RENSTRA, berkas_per_opd, kunci  # noqa: E402

jenis, potong = sys.argv[1], sys.argv[2].upper()
kol = int(sys.argv[3]) if len(sys.argv) > 3 else 8
lebar = int(sys.argv[4]) if len(sys.argv) > 4 else 170
F = F_RENSTRA if jenis == "renstra" else F_PRENJA
opd, b = next((o, x) for o, x in berkas_per_opd(F).items() if potong in o.upper())
doc = fitz.open(os.path.join(F, b))
gambar = []
for i, pg in enumerate(doc):
    skala = lebar / pg.rect.width
    pix = pg.get_pixmap(matrix=fitz.Matrix(skala, skala))
    im = Image.open(io.BytesIO(pix.tobytes("png"))).convert("RGB")
    d = ImageDraw.Draw(im)
    d.rectangle([0, 0, 34, 16], fill=(200, 0, 0))
    d.text((3, 2), str(i + 1), fill=(255, 255, 255))
    gambar.append(im)
tinggi = max(g.height for g in gambar)
baris = (len(gambar) + kol - 1) // kol
lembar = Image.new("RGB", (kol * (lebar + 6), baris * (tinggi + 6)), (255, 255, 255))
for i, g in enumerate(gambar):
    lembar.paste(g, ((i % kol) * (lebar + 6), (i // kol) * (tinggi + 6)))
f = os.path.join(F_KERJA, "lihat", f"kontak_{kunci(opd)[:20]}.png")
lembar.save(f)
print(f, lembar.size)

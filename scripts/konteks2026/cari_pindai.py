"""Cari halaman tabel tujuan/sasaran pada PDF hasil pindai (OCR cepat beresolusi rendah).

    python -I cari_pindai.py <renstra|prenja> <potongan_nama_opd> [hal_awal] [hal_akhir]
"""
import os
import re
import subprocess
import sys

import fitz

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from umum import F_KERJA, F_PRENJA, F_RENSTRA, berkas_per_opd  # noqa: E402

sys.stdout.reconfigure(encoding="utf-8")
TESS = r"C:\Program Files\Tesseract-OCR\tesseract.exe"
TESSDATA = os.path.join(F_KERJA, "tessdata")
jenis, potong = sys.argv[1], sys.argv[2].upper()
F = F_RENSTRA if jenis == "renstra" else F_PRENJA
opd, b = next((o, x) for o, x in berkas_per_opd(F).items() if potong in o.upper())
doc = fitz.open(os.path.join(F, b))
awal = int(sys.argv[3]) if len(sys.argv) > 3 else 1
akhir = int(sys.argv[4]) if len(sys.argv) > 4 else len(doc)
png = os.path.join(F_KERJA, "ocr", f"_cari_{os.getpid()}.png")
KUNCI = re.compile(os.environ.get("POLA_CARI")
                   or r"teknik\s+merumus|tujuan\s+dan\s+sasaran|indikator\s+kinerja\s+utama|sakip|target\s+tahun", re.I)
print(opd, len(doc), "hal")
for h in range(awal, min(akhir, len(doc)) + 1):
    doc[h - 1].get_pixmap(dpi=100).save(png)
    t = subprocess.run([TESS, png, "stdout", "--tessdata-dir", TESSDATA, "-l", "ind", "--psm", "3"],
                       capture_output=True, text=True, encoding="utf-8").stdout
    hit = sorted({m.group(0).lower() for m in KUNCI.finditer(t)})
    if hit:
        print(h, hit, flush=True)

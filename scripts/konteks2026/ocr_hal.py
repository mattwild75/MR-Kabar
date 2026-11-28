"""OCR halaman PDF (tabel berupa gambar atau dokumen hasil pindai) dengan Tesseract.

    python -I ocr_hal.py <renstra|prenja> <potongan_nama_opd> <hal[,hal2]> [psm]

Teks hasil disimpan juga ke <kerja>/ocr/<OPD>_<jenis>_<hal>.txt agar tak perlu diulang.
Tesseract: C:\\Program Files\\Tesseract-OCR\\tesseract.exe; data bahasa 'ind' dicari di
TESSDATA (variabel lingkungan) atau <kerja>/tessdata.
"""
import os
import subprocess
import sys

import fitz

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from umum import F_KERJA, F_PRENJA, F_RENSTRA, berkas_per_opd, kunci  # noqa: E402

TESS = r"C:\Program Files\Tesseract-OCR\tesseract.exe"
TESSDATA = os.environ.get("TESSDATA") or os.path.join(F_KERJA, "tessdata")


def ocr(folder, berkas, h, psm="6", simpan=None):
    if simpan and os.path.exists(simpan):
        return open(simpan, encoding="utf-8").read()
    doc = fitz.open(os.path.join(folder, berkas))
    pg = doc[h - 1]
    pix = pg.get_pixmap(dpi=300)
    png = os.path.join(F_KERJA, "ocr", "_hal.png")
    os.makedirs(os.path.dirname(png), exist_ok=True)
    pix.save(png)
    hasil = subprocess.run([TESS, png, "stdout", "--tessdata-dir", TESSDATA, "-l", "ind+eng", "--psm", psm],
                           capture_output=True, text=True, encoding="utf-8")
    teks = hasil.stdout
    if simpan:
        open(simpan, "w", encoding="utf-8").write(teks)
    return teks


if __name__ == "__main__":
    jenis, potong, hal = sys.argv[1], sys.argv[2].upper(), [int(x) for x in sys.argv[3].split(",")]
    psm = sys.argv[4] if len(sys.argv) > 4 else "6"
    folder = F_RENSTRA if jenis.startswith("r") else F_PRENJA
    opd, berkas = next((o, b) for o, b in berkas_per_opd(folder).items() if potong in o)
    for h in hal:
        simpan = os.path.join(F_KERJA, "ocr", f"{kunci(opd)}_{jenis[0]}_{h}.txt")
        print(f"=== OCR {opd} hal {h}")
        print(ocr(folder, berkas, h, psm, simpan))

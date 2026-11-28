"""Tampilkan teks satu/beberapa halaman PDF secara ringkas: baris demi baris
menurut posisi tampilan (halaman diputar ikut diluruskan), kata dalam satu baris
dipisah tanda | bila berjauhan (beda kolom).

    python -I baca_hal.py <renstra|prenja> <potongan_nama_opd> <hal[,hal2]> [maks_baris]
"""
import os
import sys

import fitz

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from umum import F_PRENJA, F_RENSTRA, berkas_per_opd  # noqa: E402

jenis, potong, hal = sys.argv[1], sys.argv[2].upper(), [int(x) for x in sys.argv[3].split(",")]
maks = int(sys.argv[4]) if len(sys.argv) > 4 else 80
folder = F_RENSTRA if jenis.startswith("r") else F_PRENJA
opd, berkas = next((o, b) for o, b in berkas_per_opd(folder).items() if potong in o)
doc = fitz.open(os.path.join(folder, berkas))
for h in hal:
    pg = doc[h - 1]
    m = pg.rotation_matrix
    kata = []
    for w in pg.get_text("words"):
        r = fitz.Rect(w[:4]) * m
        kata.append((r.x0, r.y0, r.x1, r.y1, w[4]))
    kata.sort(key=lambda w: ((w[1] + w[3]) / 2, w[0]))
    baris, akhir_y = [], None
    for w in kata:
        yc = (w[1] + w[3]) / 2
        if akhir_y is None or abs(yc - akhir_y) > 2.5:
            baris.append([])
        baris[-1].append(w)
        akhir_y = yc
    print(f"=== {opd} hal {h}")
    for b in baris[:maks]:
        b.sort(key=lambda w: w[0])
        teks, x_lalu = "", None
        for w in b:
            if x_lalu is not None:
                teks += " | " if w[0] - x_lalu > 12 else " "
            teks += w[4]
            x_lalu = w[2]
        print("  " + teks[:230])

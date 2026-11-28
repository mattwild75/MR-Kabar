"""Bacaan pengganti P-Renja (prenja_tabel.py, mode terbaik) untuk mengganti indikator yang rusak.

Disimpan terpisah di <kerja>/prenja_alt/<OPD>.json; susun.py memakainya hanya untuk kode yang
indikatornya rusak di bacaan utama.

    python -I buat_alt.py <potongan_opd> [<potongan_opd> ...]
"""
import json
import os
import sys

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
import prenja_tabel as pt  # noqa: E402
from umum import F_KERJA, F_PRENJA, berkas_per_opd, kamus_apbk, kunci  # noqa: E402

sys.stdout.reconfigure(encoding="utf-8")
pr = berkas_per_opd(F_PRENJA)
kamus = kamus_apbk()
os.makedirs(os.path.join(F_KERJA, "prenja_alt"), exist_ok=True)
for potong in sys.argv[1:]:
    opd = potong.upper() if potong.upper() in pr else next(o for o in pr if potong.upper() in o.upper())
    calon = []
    for nama, f in (("baris", pt.urai), ("gabung", pt.urai_gabung), ("slot", pt.urai_slot)):
        try:
            b = pt.bersihkan(f(opd, pr[opd], kamus[opd]))
        except Exception as e:  # noqa: BLE001
            print(f"  {opd}: mode {nama} gagal: {e}")
            continue
        calon.append((pt.skor(b), nama, b))
    if not calon:
        continue
    calon.sort(key=lambda x: -x[0])
    sk, nama, b = calon[0]
    json.dump({"opd": opd, "pengurai": f"prenja_tabel.py ({nama})", "baris": b},
              open(os.path.join(F_KERJA, "prenja_alt", kunci(opd) + ".json"), "w", encoding="utf-8"),
              ensure_ascii=False, indent=1)
    print(f"{opd}: mode {nama}, skor {sk}, {sum(1 for x in b if x['tingkat'] == 'subkegiatan')} subkegiatan")

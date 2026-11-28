"""Gabungkan hasil prenja.py (berjangkar kode) dengan prenja_tabel.py (berjangkar nama APBK).

Baris lama dipertahankan bila lengkap; kode yang tidak ada/kurang di hasil lama diisi dari hasil baru.
Bila keduanya lengkap tetapi berbeda, yang lama (berjangkar kode, kolomnya sudah diperiksa) dipakai.

    python -I gabung_prenja.py <mode: baris|gabung|slot> <potongan_opd> [<potongan_opd> ...]
"""
import json
import os
import re
import sys

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
import prenja_tabel as pt  # noqa: E402
from umum import F_KERJA, F_PRENJA, berkas_per_opd, kamus_apbk, kunci  # noqa: E402

sys.stdout.reconfigure(encoding="utf-8")
FUNGSI = {"baris": pt.urai, "gabung": pt.urai_gabung, "slot": pt.urai_slot}


def lengkap(b):
    return (1 if b.get("indikator") else 0) + (1 if b.get("target") else 0)


def curiga(b):
    """Hasil lama yang tampak rusak: sisa kepala tabel, awal kalimat terpotong, satuan bercampur angka."""
    ik = b.get("indikator") or ""
    return bool(pt.SAMPAH.search(ik)) or (ik[:1].islower()) or (0 < len(ik.split()) < 3) or         bool(re.search(r"\d", b.get("satuan") or ""))


def main():
    mode = sys.argv[1]
    pr = berkas_per_opd(F_PRENJA)
    kamus = kamus_apbk()
    for potong in sys.argv[2:]:
        opd = potong.upper() if potong.upper() in pr else next(o for o in pr if potong.upper() in o.upper())
        f = os.path.join(F_KERJA, "prenja", kunci(opd) + ".json")
        lama = json.load(open(f, encoding="utf-8"))
        baru = pt.bersihkan(FUNGSI[mode](opd, pr[opd], kamus[opd]))
        hasil = {b["kode"]: b for b in lama["baris"] if b["kode"] in kamus[opd]}
        tambah = ganti = 0
        for b in baru:
            if b["kode"] not in hasil:
                hasil[b["kode"]] = b
                tambah += 1
            elif lengkap(b) > lengkap(hasil[b["kode"]]) or (curiga(hasil[b["kode"]]) and not curiga(b) and lengkap(b) >= 1):
                hasil[b["kode"]] = b
                ganti += 1
        baris = sorted(hasil.values(), key=lambda b: [int(x) for x in b["kode"].split(".")])
        lama["baris"] = baris
        lama["pengurai"] = f"prenja.py + prenja_tabel.py ({mode})"
        json.dump(lama, open(f, "w", encoding="utf-8"), ensure_ascii=False, indent=1)
        sub = [b for b in baris if b["tingkat"] == "subkegiatan"]
        print(f"{opd}: +{tambah} baru, {ganti} dilengkapi; subkegiatan {len(sub)}, bertarget {sum(1 for b in sub if b['target'])}")


if __name__ == "__main__":
    main()

"""Ubah transkripsi manual P-Renja (hasil baca gambar pindaian) ke bentuk keluaran prenja.py.

Masukan <kerja>/prenja_manual/<OPD>.txt, satu baris per program/kegiatan/subkegiatan:
    kode | indikator | target | satuan | hal
Nama diambil dari kamus APBK menurut kode; kode yang tidak ada di APBK dilaporkan dan dilewati.

    python -I prenja_manual.py <potongan_nama_opd>
"""
import json
import os
import sys

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from umum import F_KERJA, F_PRENJA, berkas_per_opd, kamus_apbk, kunci, tingkat_kode  # noqa: E402

sys.stdout.reconfigure(encoding="utf-8")


def main():
    potong = sys.argv[1].upper()
    folder = os.path.join(F_KERJA, "prenja_manual")
    nama_berkas = next(f for f in os.listdir(folder) if potong in f.upper())
    opd = nama_berkas.rsplit(".", 1)[0]
    kamus = kamus_apbk()[opd]
    baris, salah = [], []
    for i, b in enumerate(open(os.path.join(folder, nama_berkas), encoding="utf-8"), 1):
        b = b.strip()
        if not b or b.startswith("#"):
            continue
        bag = [x.strip() for x in b.split("|")]
        bag += [""] * (5 - len(bag))
        kode, ik, target, satuan, hal = bag[:5]
        if kode not in kamus or not tingkat_kode(kode):
            salah.append(f"baris {i}: kode {kode} tidak ada di APBK")
            continue
        # beberapa indikator dalam satu sel ditulis "A // B": disimpan berbaris, sejajar dengan target & satuan
        ik, target, satuan = (chr(10).join(x.strip() for x in v.split("//")) for v in (ik, target, satuan))
        baris.append({"kode": kode, "tingkat": tingkat_kode(kode), "nama": kamus[kode], "nama_dokumen": kamus[kode],
                      "di_apbk": True, "indikator": ik, "target": target, "satuan": satuan,
                      "hal": int(hal) if hal.isdigit() else None})
    keluar = os.path.join(F_KERJA, "prenja", kunci(opd) + ".json")
    with open(keluar, "w", encoding="utf-8") as f:
        json.dump({"opd": opd, "berkas": berkas_per_opd(F_PRENJA).get(opd), "pengurai": "prenja_manual.py",
                   "baris": baris}, f, ensure_ascii=False, indent=1)
    sub = [b for b in baris if b["tingkat"] == "subkegiatan"]
    n_apbk = sum(1 for k in kamus if tingkat_kode(k) == "subkegiatan")
    print(f"{opd}: {len(baris)} baris, subkegiatan {len(sub)} / APBK {n_apbk}, bertarget {sum(1 for b in sub if b['target'])}")
    for s in salah:
        print("  ", s)


if __name__ == "__main__":
    main()

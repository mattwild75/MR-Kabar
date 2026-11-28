"""Ekstraksi tabel Tujuan dan Sasaran Renstra PD 2025-2029 beserta indikator,
kondisi awal (baseline), target tahun 2029, dan satuan.

Kolom dikenali dari judulnya (Tujuan, Sasaran, Indikator, Kondisi Awal/2024,
2029/Akhir Periode, Satuan); sel gabungan diisi turun (fill-down). Hasil per OPD
ke <kerja>/renstra/<OPD>.tujuan.json, untuk ditinjau sebelum disusun.

    python -I renstra_tujuan.py               -> semua OPD
    python -I renstra_tujuan.py INSPEKTORAT   -> satu OPD (cocokkan sebagian nama)
"""
import json
import os
import re
import sys

import fitz

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from umum import F_KERJA, F_RENSTRA, Kosakata, berkas_per_opd, kunci, pisah_target  # noqa: E402

TAHUN = re.compile(r"^\s*20(2[4-9]|3[0-1])\s*$")


def bersih(s):
    return re.sub(r"\s+", " ", str(s or "").replace("\n", " ")).strip()


def halaman_calon(doc):
    calon = []
    for i, pg in enumerate(doc):
        t = pg.get_text("text")
        tl = t.lower()
        if len(t.strip()) < 60 or re.search(r"daftar\s+(isi|tabel)", tl):
            continue
        skor = (2 if "tujuan" in tl and "sasaran" in tl else 0) + (2 if "indikator" in tl else 0) \
            + (2 if "2029" in tl and "2025" in tl else 0)
        if skor >= 6:
            calon.append(i)
    return calon


def peta_kolom(rows):
    """(indeks baris data pertama, {peran: kolom}) dari baris judul tabel."""
    n = max(len(r) for r in rows)
    idx_tahun = next((i for i, r in enumerate(rows[:6]) if sum(1 for c in r if c and TAHUN.match(c)) >= 3), None)
    akhir_judul = idx_tahun if idx_tahun is not None else 1
    judul = []
    for j in range(n):
        teks = []
        for i in range(0, akhir_judul + 1):
            if i < len(rows) and j < len(rows[i]) and rows[i][j]:
                teks.append(bersih(rows[i][j]).lower())
        # judul gabungan ke kiri (sel bergabung): pakai judul kolom terdekat di kiri
        judul.append(" / ".join(teks))
    peran = {}
    for j, h in enumerate(judul):
        if not h:
            continue
        if "indikator" in h:
            if "tujuan" in h and "sasaran" not in h:
                peran.setdefault("ind_tujuan", j)
            elif "sasaran" in h and "tujuan" not in h:
                peran.setdefault("ind_sasaran", j)
            else:
                peran.setdefault("indikator", j)
        elif "satuan" in h:
            peran.setdefault("satuan", j)
        elif re.search(r"kondisi\s+awal|baseline|capaian\s+awal|awal\s+periode|\b2024\b|tahun\s+dasar", h):
            peran.setdefault("awal", j)
        elif re.search(r"akhir|2029", h) and "tujuan" not in h:
            peran.setdefault("t2029", j)
        elif "tujuan" in h and "rpjmd" not in h:
            peran.setdefault("tujuan", j)
        elif "sasaran" in h and "rpjmd" not in h and "nspk" not in h:
            peran.setdefault("sasaran", j)
    if idx_tahun is not None:
        for j, c in enumerate(rows[idx_tahun]):
            if c and re.match(r"^\s*2029\s*$", c):
                peran["t2029"] = j
            if c and re.match(r"^\s*2024\s*$", c) and "awal" not in peran:
                peran["awal"] = j
    mulai = (idx_tahun + 1) if idx_tahun is not None else 1
    while mulai < len(rows) and all(not (c or "").strip() or re.fullmatch(r"\s*\(?\d{1,2}\)?\s*", c or "") for c in rows[mulai]):
        mulai += 1                                    # baris nomor kolom (1) (2) ...
    return mulai, peran


def olah(opd, berkas):
    doc = fitz.open(os.path.join(F_RENSTRA, berkas))
    teks_doc = " ".join(pg.get_text("text") for pg in doc)
    kosa = Kosakata([teks_doc])
    entri, peran_lalu = [], None
    tujuan = sasaran = ""
    hal_terakhir = None
    for i in halaman_calon(doc):
        if entri and hal_terakhir is not None and i > hal_terakhir + 1:
            break                                        # hanya blok tabel tujuan/sasaran PERTAMA
        for tb in doc[i].find_tables().tables:
            rows = tb.extract()
            if len(rows) < 2 or tb.col_count < 4:
                continue
            kepala = " ".join(bersih(c).lower() for r in rows[:4] for c in r if c)
            isi_program = any(re.match(r"^(program\s|\d+\.\d{2}\.\d{2})", bersih(c), re.I)
                              for r in rows[1:] for c in r if c)
            tabel_program = isi_program or re.search(r"program|kegiatan|pagu|pendanaan", kepala)
            if tabel_program:
                peran_lalu = None                         # matriks program memutus sambungan tabel sasaran
                continue
            if "sasaran" in kepala and ("tujuan" in kepala or "indikator" in kepala) and not tabel_program:
                mulai, peran = peta_kolom(rows)
                if not ({"tujuan", "sasaran"} & set(peran)) or not ({"indikator", "ind_tujuan", "ind_sasaran"} & set(peran)):
                    continue
                peran_lalu = (peran, tb.col_count, i)
            elif peran_lalu and peran_lalu[1] == tb.col_count and peran_lalu[2] == i - 1 and not tabel_program:
                mulai, peran = 0, peran_lalu[0]           # tabel bersambung di halaman berikutnya tanpa judul
            else:
                continue
            peran_lalu = (peran_lalu[0], peran_lalu[1], i) if peran_lalu else None
            hal_terakhir = i
            for r in rows[mulai:]:
                sel = lambda k: kosa.perbaiki(bersih(r[peran[k]])) if k in peran and peran[k] < len(r) and r[peran[k]] else ""
                if sel("tujuan"):
                    tujuan, sasaran = sel("tujuan"), ""
                if sel("sasaran"):
                    sasaran = sel("sasaran")
                for kolom_ind, tingkat in (("ind_tujuan", "tujuan"), ("ind_sasaran", "sasaran"), ("indikator", None)):
                    ind = sel(kolom_ind)
                    if not ind or len(ind) < 4:
                        continue
                    tk = tingkat or ("sasaran" if sasaran and not sel("tujuan") else ("tujuan" if sel("tujuan") and not sel("sasaran") else ("sasaran" if sasaran else "tujuan")))
                    t2029, satuan = pisah_target(sel("t2029"))
                    awal, sat2 = pisah_target(sel("awal"))
                    entri.append({"tingkat": tk, "tujuan": tujuan, "sasaran": sasaran if tk == "sasaran" else "",
                                  "indikator": ind, "awal": awal, "target_2029": t2029,
                                  "satuan": sel("satuan") or satuan or sat2, "hal": i + 1})
    # buang duplikat (tabel yang sama di Bab III dan Bab IV)
    unik, lihat = [], set()
    for e in entri:
        k = (kunci(e["tujuan"]), kunci(e["sasaran"]), kunci(e["indikator"]))
        if k not in lihat:
            lihat.add(k)
            unik.append(e)
    return unik


def main():
    saring = sys.argv[1].upper() if len(sys.argv) > 1 else None
    os.makedirs(os.path.join(F_KERJA, "renstra"), exist_ok=True)
    for opd, b in berkas_per_opd(F_RENSTRA).items():
        if saring and saring not in opd:
            continue
        try:
            e = olah(opd, b)
        except Exception as ex:
            print(f"{opd[:40]:<40} GALAT {ex}")
            continue
        tj = {x["tujuan"] for x in e if x["tujuan"]}
        ss = {x["sasaran"] for x in e if x["sasaran"]}
        n29 = sum(1 for x in e if x["target_2029"])
        naw = sum(1 for x in e if x["awal"])
        print(f"{opd[:40]:<40} tujuan {len(tj):>2} sasaran {len(ss):>2} indikator {len(e):>3} t2029 {n29:>3} awal {naw:>3}")
        json.dump(e, open(os.path.join(F_KERJA, "renstra", kunci(opd) + ".tujuan.json"), "w", encoding="utf-8"),
                  ensure_ascii=False, indent=1)


if __name__ == "__main__":
    main()

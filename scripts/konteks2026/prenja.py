"""Ekstraksi tabel rencana program/kegiatan/subkegiatan 2026 dari P-Renja (format
Lampiran SE Bupati Aceh Barat 050/1054/VII/SE/2026 dan turunannya).

Cara kerja: tiap halaman tabel rencana punya baris nomor kolom (1, 2, 3, ...).
Posisi nomor itu dipakai membagi kata ke kolom; setiap baris data dimulai oleh
kode rekening di kolom kode. Kolom nama/indikator/target dikenali dari isinya
(indikator = frasa "Jumlah/Persentase/..."; target = angka + satuan, kolom
"sesudah perubahan" = yang paling kanan sebelum kolom pagu). Nama resmi
program/kegiatan/subkegiatan diambil dari kamus APBK 2026 menurut kodenya.

    python -I prenja.py                -> semua P-Renja berkode
    python -I prenja.py INSPEKTORAT    -> satu OPD (cocokkan sebagian nama)
"""
import difflib
import json
import os
import re
import sys

import fitz

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from umum import (F_KERJA, F_PRENJA, Kosakata, berkas_per_opd, kamus_apbk, kunci, pisah_target,  # noqa: E402
                  rapikan_kode, tingkat_kode)

KODE_TOK = re.compile(r"^\.?\d{1,4}(\.\d{1,4})*\.?$")
KODE_AWAL = re.compile(r"^\d\.\d{2}(\.\d{1,2})?")
INDIKATOR = re.compile(r"^(jumlah|persentase|presentase|prosentase|tersedia|terlaksana|indeks|tingkat|cakupan|rasio|nilai|"
                       r"meningkat|terpenuhi|terselenggara|capaian|predikat|opini|angka|luas|panjang|kategori|dokumen|"
                       r"laporan|prevalensi|terfasilitasi|tersalur|terlayani|terkelola|terbina|tertib|terwujud|"
                       r"rata|proporsi|kepuasan|kualitas|ketersediaan|terbangun|terpelihara|meningkatnya|menurun|"
                       r"penurunan|peningkatan|frekuensi|banyaknya|lama|waktu|skor|level|status|realisasi|kapasitas)", re.I)
TARGET = re.compile(r"^[<>≥≤]?\s?\d[\d.,]*\s?(%|[A-Za-z/].{0,30})?$")


def garis(words, tol=2.5):
    """Kelompokkan kata menjadi baris menurut titik tengah y."""
    hasil = []
    for w in sorted(words, key=lambda w: ((w[1] + w[3]) / 2, w[0])):
        yc = (w[1] + w[3]) / 2
        if hasil and abs(hasil[-1][0] - yc) <= tol:
            hasil[-1][1].append(w)
        else:
            hasil.append([yc, [w]])
    return [(y, sorted(ws, key=lambda w: w[0])) for y, ws in hasil]


def baris_nomor(lines):
    """Baris berisi nomor kolom 1..n (n >= 6) urut dari kiri ke kanan."""
    for y, ws in lines:
        nums = [w for w in ws if re.fullmatch(r"\d{1,2}", w[4])]
        if len(nums) >= 6 and len(nums) >= 0.75 * len(ws):
            vals = [int(w[4]) for w in nums]
            if vals[0] == 1 and all(b > a for a, b in zip(vals, vals[1:])):
                return y, [(int(w[4]), (w[0] + w[2]) / 2) for w in nums]
    return None


def kolom_dari(pusat):
    """Batas kolom = titik tengah antarpusat nomor kolom."""
    batas = []
    for i, (n, x) in enumerate(pusat):
        kiri = -1e9 if i == 0 else (pusat[i - 1][1] + x) / 2
        kanan = 1e9 if i == len(pusat) - 1 else (x + pusat[i + 1][1]) / 2
        batas.append((n, kiri, kanan))
    return batas


def kolom_kata(batas, w):
    xc = (w[0] + w[2]) / 2
    for n, a, b in batas:
        if a <= xc < b:
            return n
    return None


def kata_tampil(pg):
    """Kata dengan koordinat sesuai tampilan halaman (halaman tabel sering diputar 90 derajat)."""
    m = pg.rotation_matrix
    hasil = []
    for w in pg.get_text("words"):
        r = fitz.Rect(w[:4]) * m
        hasil.append((r.x0, r.y0, r.x1, r.y1, w[4]))
    return hasil


def kolom_grid(pg):
    """Batas kolom dari tabel terbesar di halaman (find_tables), dalam koordinat tampilan."""
    try:
        tabs = pg.find_tables().tables
    except Exception:
        return None
    if not tabs:
        return None
    tb = max(tabs, key=lambda t: t.row_count * t.col_count)
    m = pg.rotation_matrix
    xs = sorted({round(min((fitz.Rect(c) * m).x0, (fitz.Rect(c) * m).x1) / 3) * 3 for c in tb.cells if c})
    if len(xs) < 5:
        return None
    pusat = [(i + 1, (xs[i] + (xs[i + 1] if i + 1 < len(xs) else xs[i] + 40)) / 2) for i in range(len(xs))]
    return kolom_dari(pusat)


def halaman_rencana(doc):
    """Halaman tabel rencana 2026 (bukan Tabel 2.1 evaluasi/realisasi)."""
    hal = []
    for i, pg in enumerate(doc):
        t = pg.get_text("text")
        tl = t.lower()
        if "realisasi" in tl and "rencana tahun 2026" not in tl and "sesudah" not in tl:
            continue
        if len(re.findall(r"\b\d\s?\.\s?\d{2}\s?\.\s?\d{2}", t)) >= 2:
            hal.append(i)
    return hal


def rekam(doc, halaman):
    """Daftar rekaman {kode, kolom: {nomor: teks}} dari halaman tabel."""
    rekaman, batas, kolom_kode = [], None, None
    for i in halaman:
        pg = doc[i]
        lines = garis(kata_tampil(pg))
        bn = baris_nomor(lines)
        if bn:
            y0, pusat = bn
            batas = kolom_dari(pusat)
            lines = [(y, ws) for y, ws in lines if y > y0 + 2]
            kolom_kode = None
        elif batas is None:
            batas = kolom_grid(pg)
            if batas is None:
                continue
            kolom_kode = None
        if kolom_kode is None:
            hit = {}
            for y, ws in lines:
                for w in ws:
                    if KODE_AWAL.match(w[4]):
                        c = kolom_kata(batas, w)
                        hit[c] = hit.get(c, 0) + 1
            if not hit:
                continue
            kolom_kode = max(hit, key=hit.get)
        for y, ws in lines:
            sel = {}
            for w in ws:
                c = kolom_kata(batas, w)
                if c is not None:
                    sel.setdefault(c, []).append(w[4])
            kode_tok = sel.get(kolom_kode, [])
            awal_baru = kode_tok and KODE_AWAL.match(kode_tok[0])
            if awal_baru:
                rekaman.append({"kode": " ".join(kode_tok), "kolom": {}, "hal": i + 1})
                sel.pop(kolom_kode, None)
            elif not rekaman:
                continue
            elif kode_tok and all(KODE_TOK.match(t) for t in kode_tok):
                rekaman[-1]["kode"] += " " + " ".join(kode_tok)   # sambungan kode yang terlipat
                sel.pop(kolom_kode, None)
            for c, toks in sel.items():
                k = rekaman[-1]["kolom"]
                k[c] = (k.get(c, "") + " " + " ".join(toks)).strip()
    for r in rekaman:
        r["kode"] = rapikan_kode(r["kode"])
    terbaik = {}
    for r in rekaman:
        if not tingkat_kode(r["kode"]):
            continue
        isi = sum(len(t) for t in r["kolom"].values())
        lama = terbaik.get(r["kode"])
        if not lama or isi >= lama[0] * 0.8:
            terbaik[r["kode"]] = (isi, r)
    urut = {r["kode"]: i for i, r in enumerate(rekaman)}
    return sorted((r for _, r in terbaik.values()), key=lambda r: urut[r["kode"]])


def pilih_kolom(rekaman, kamus):
    """Tebak kolom nama, indikator, target dari isi."""
    kolom = sorted({c for r in rekaman for c in r["kolom"]})
    skor_nama, skor_ind, skor_tgt, uang = {}, {}, {}, {}
    for c in kolom:
        isi = [(r, r["kolom"].get(c, "")) for r in rekaman]
        ada = [(r, t) for r, t in isi if t.strip()]
        if not ada:
            continue
        sim = [difflib.SequenceMatcher(None, kunci(t), kunci(kamus.get(r["kode"], ""))).ratio()
               for r, t in ada if r["kode"] in kamus]
        skor_nama[c] = sum(sim) / len(sim) if sim else 0
        skor_ind[c] = sum(1 for _, t in ada if INDIKATOR.match(t.strip())) / len(rekaman)
        def mirip_target(t):
            t = t.strip()
            if len(t) > 32 or re.search(r"\d{1,3}([.,]\d{3}){2,}", t):
                return False
            return bool(re.search(r"\d", t)) or bool(re.match(r"^(A|AA|B|BB|BBB|C|CC|WTP|WDP|TMP|Baik|Sangat)\b", t, re.I))
        cakup = len(ada) / len(rekaman)
        skor_tgt[c] = (sum(1 for _, t in ada if mirip_target(t)) / len(ada)) if cakup >= 0.15 else 0
        uang[c] = sum(1 for _, t in ada if re.search(r"\d{1,3}([.,]\d{3}){2,}", t)) / len(rekaman)
    nama = max(skor_nama, key=skor_nama.get) if skor_nama else None
    ind_calon = [c for c in skor_ind if skor_ind[c] >= 0.35 and c != nama]
    ind = max(ind_calon) if ind_calon else (max(skor_ind, key=skor_ind.get) if skor_ind else None)
    pagu_pertama = min([c for c in uang if uang[c] >= 0.3], default=10 ** 6)
    tgt_calon = [c for c in skor_tgt if skor_tgt[c] >= 0.5 and c < pagu_pertama and c not in (nama, ind)
                 and (ind is None or c > ind)]
    tgt = max(tgt_calon) if tgt_calon else None
    return {"nama": nama, "indikator": ind, "target": tgt,
            "skor": {"nama": round(skor_nama.get(nama, 0), 2), "indikator": round(skor_ind.get(ind, 0), 2),
                     "target": round(skor_tgt.get(tgt, 0), 2) if tgt else 0}}


def olah(opd, berkas, kamus_opd, paksa=None):
    doc = fitz.open(os.path.join(F_PRENJA, berkas))
    hal = halaman_rencana(doc)
    rekaman = rekam(doc, hal)
    if not rekaman:
        return None
    kol = pilih_kolom(rekaman, kamus_opd)
    if paksa:
        kol.update(paksa)
    kosa = Kosakata([" ".join(r["kolom"].values()) for r in rekaman] + list(kamus_opd.values()))
    baris = []
    for r in rekaman:
        k = r["kode"]
        nama_teks = kosa.perbaiki(r["kolom"].get(kol["nama"], "")) if kol["nama"] else ""
        ind = kosa.perbaiki(r["kolom"].get(kol["indikator"], "")) if kol["indikator"] else ""
        tgt_teks = kosa.perbaiki(r["kolom"].get(kol["target"], "")) if kol["target"] else ""
        angka, satuan = pisah_target(tgt_teks)
        baris.append({"kode": k, "tingkat": tingkat_kode(k), "nama": kamus_opd.get(k) or nama_teks,
                      "nama_dokumen": nama_teks, "di_apbk": k in kamus_opd, "indikator": ind,
                      "target": angka, "satuan": satuan, "hal": r["hal"]})
    return {"opd": opd, "berkas": berkas, "halaman": [h + 1 for h in hal], "kolom": kol, "baris": baris}


def main():
    saring = sys.argv[1].upper() if len(sys.argv) > 1 else None
    kamus = kamus_apbk()
    berkas = berkas_per_opd(F_PRENJA)
    os.makedirs(os.path.join(F_KERJA, "prenja"), exist_ok=True)
    for opd, b in berkas.items():
        if saring and saring not in opd:
            continue
        hasil = olah(opd, b, kamus.get(opd, {}))
        if not hasil:
            print(f"{opd[:40]:<40} -- tidak ada baris berkode")
            continue
        n = {t: sum(1 for x in hasil["baris"] if x["tingkat"] == t) for t in ("program", "kegiatan", "subkegiatan")}
        apbk = sum(1 for x in hasil["baris"] if x["di_apbk"])
        kosong_ind = sum(1 for x in hasil["baris"] if not x["indikator"])
        kosong_tgt = sum(1 for x in hasil["baris"] if not x["target"])
        harap = sum(1 for c in kamus.get(opd, {}) if c.count(".") == 5)
        print(f"{opd[:34]:<34} P{n['program']:>3} K{n['kegiatan']:>3} S{n['subkegiatan']:>4}/{harap:<4} apbk {apbk:>4} "
              f"tanpa-ind {kosong_ind:>3} tanpa-tgt {kosong_tgt:>3} kolom {hasil['kolom']}")
        json.dump(hasil, open(os.path.join(F_KERJA, "prenja", kunci(opd) + ".json"), "w", encoding="utf-8"),
                  ensure_ascii=False, indent=1)


if __name__ == "__main__":
    main()

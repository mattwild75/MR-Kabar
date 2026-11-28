"""Pengurai P-Renja kedua: tabel rencana dibaca dengan find_tables, baris dikenali dari NAMA APBK.

Dipakai untuk P-Renja yang tabelnya tidak memuat kode rekening (atau kodenya rusak), sehingga
prenja.py yang berjangkar kode tidak menemukan apa pun. Tabel format SE Bupati Aceh Barat
050/1054/VII/SE/2026: kolom bernomor 1..17 — 2 nama, 3/4 indikator sebelum/sesudah,
9/10 target sebelum/sesudah perubahan.

    python -I prenja_tabel.py <potongan_nama_opd> [--simpan]

Tanpa --simpan hanya mencetak ringkasan dan perbandingan dengan hasil prenja.py.
Keluaran sama bentuknya dengan prenja.py: <kerja>/prenja/<OPD>.json.
"""
import difflib
import json
import os
import re
import sys

import fitz

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from umum import F_KERJA, F_PRENJA, Kosakata, berkas_per_opd, kamus_apbk, kunci, pisah_target, tingkat_kode  # noqa: E402

sys.stdout.reconfigure(encoding="utf-8")


def norm(s):
    s = (s or "").lower().replace("\n", " ")
    s = re.sub(r"(\w)- (\w)", r"\1\2", s)        # pemenggalan kata di ujung baris
    s = re.sub(r"[^a-z0-9]+", " ", s)
    return re.sub(r"\s+", " ", s).strip()


def rapat(s):
    return norm(s).replace(" ", "")


class Pencocok:
    """Mencocokkan teks sel nama dengan nomenklatur APBK satu OPD."""

    def __init__(self, kode_nama):
        self.entri = [(k, n, tingkat_kode(k), rapat(n)) for k, n in kode_nama.items() if tingkat_kode(k)]

    def mirip(self, teks, kode):
        rn = next((e[3] for e in self.entri if e[0] == kode), "")
        return difflib.SequenceMatcher(None, rapat(teks), rn).ratio()

    def cari(self, teks, induk=None, ketat=False):
        r = rapat(teks)
        if len(r) < 8:
            return None
        calon = []
        for k, n, t, rn in self.entri:
            if r == rn:
                skor = 1.0
            elif not ketat and len(r) >= 25 and (rn.startswith(r) or r.startswith(rn)):
                skor = 0.93
            else:
                skor = difflib.SequenceMatcher(None, r, rn).ratio()
            if skor >= 0.86:
                dekat = 1 if induk and k.startswith(induk + ".") else 0
                calon.append((skor + 0.05 * dekat, k, n, t))
        if not calon:
            return None
        calon.sort(key=lambda x: (-x[0], x[1]))
        return calon[0][1], calon[0][2], calon[0][3]


def zona_kepala(tab, isi):
    """Zona x kolom dari teks kepala tabel: nama, indikator, dan target capaian tahun rencana.

    Format P-Renja antar-OPD berbeda nomor kolomnya (SE: 17 kolom; sebagian 12 kolom dengan
    sebelum/sesudah di bawah satu nomor), jadi kolom dikenali dari judulnya, bukan nomornya.
    Target yang diambil adalah kolom "Target Capaian" PALING KIRI (tahun 2026, bukan prakiraan
    maju), dan di dalam zona itu sel terkanan (sesudah perubahan) yang terisi.
    """
    ind = tgt = None
    perubahan = False
    for baris, teks_baris in zip(tab.rows, isi):
        teks = [" ".join((t or "").split()) for t in teks_baris]
        if teks and any(t == "1" for t in teks) and any(t == "2" for t in teks):
            break                                   # baris nomor kolom: kepala selesai
        for c, t in zip(baris.cells, teks):
            if c is None or not t:
                continue
            if re.search(r"sesudah|setelah", t, re.I):
                perubahan = True                    # hanya tabel rencana perubahan, bukan tabel evaluasi
            if ind is None and re.search(r"indikator", t, re.I):
                ind = (c[0], c[2])
            if re.search(r"target", t, re.I) and not re.search(r"maju", t, re.I):
                if tgt is None or c[0] < tgt[0]:
                    tgt = (c[0], c[2])
    if perubahan and ind and tgt and tgt[0] > ind[0]:
        return {"ind": ind, "tgt": tgt}
    return None


def isi_baris(baris, teks_baris, zona):
    """(nama, indikator, target) satu baris data menurut zona kepala."""
    nama, ind, tgt = [], "", ""
    for c, t in zip(baris.cells, teks_baris):
        t = (t or "").strip()
        if c is None or not t:
            continue
        x = (c[0] + c[2]) / 2
        if x < zona["ind"][0]:
            if not re.fullmatch(r"[\d\s.]+", t):
                nama.append(t)
        elif zona["ind"][0] <= x <= zona["ind"][1]:
            ind = t                                  # terkanan = sesudah perubahan
        elif zona["tgt"][0] <= x <= zona["tgt"][1]:
            tgt = t
    return " ".join(nama), ind, tgt


def urai(opd, berkas, kode_nama):
    doc = fitz.open(os.path.join(F_PRENJA, berkas))
    cocok = Pencocok(kode_nama)
    peta = None
    rekam = {}
    urutan = []
    prog = keg = None
    penampung = []          # potongan nama program huruf besar yang terpecah ke beberapa baris

    def simpan(kode, nama, t, teks, ik, tg, hal):
        target, satuan = pisah_target(tg)
        lama = rekam.get(kode)
        baru = {"kode": kode, "tingkat": t, "nama": nama, "nama_dokumen": re.sub(r"\s+", " ", teks).strip(),
                "di_apbk": True, "indikator": re.sub(r"\s+", " ", ik or "").strip(),
                "target": target, "satuan": satuan, "hal": hal}
        if lama is None:
            rekam[kode] = baru
            urutan.append(kode)
        elif not lama["indikator"] and baru["indikator"]:
            rekam[kode] = baru

    for i, pg in enumerate(doc):
        for tab in pg.find_tables().tables:
            isi = tab.extract()
            z = zona_kepala(tab, isi)
            if z:
                peta = z
            if not peta:
                continue
            for baris, teks_baris in zip(tab.rows, isi):
                nama, ik, tg = isi_baris(baris, teks_baris, peta)
                if not nama:
                    continue
                huruf = re.sub(r"[^A-Za-z]", "", nama)
                besar = huruf and huruf.isupper()
                if besar and (nama.upper().startswith("PROGRAM") or penampung):
                    penampung.append((nama, ik, tg))
                    gabung = " ".join(x[0] for x in penampung)
                    m = cocok.cari(gabung)
                    if m and m[2] == "program":
                        ik_p = next((x[1] for x in penampung if x[1]), "")
                        tg_p = next((x[2] for x in penampung if x[2]), "")
                        prog, keg = m[0], None
                        simpan(m[0], m[1], "program", gabung, ik_p, tg_p, i + 1)
                        penampung = []
                    elif len(penampung) > 5:
                        penampung = []
                    continue
                penampung = []
                m = cocok.cari(nama, induk=keg or prog)
                if not m:
                    continue
                kode, nm, t = m
                if t == "program":
                    prog, keg = kode, None
                elif t == "kegiatan":
                    keg = kode
                    prog = ".".join(kode.split(".")[:3])
                simpan(kode, nm, t, nama, ik, tg, i + 1)
    hasil = [rekam[k] for k in urutan]
    kosa = Kosakata([b["indikator"] for b in hasil] + list(kode_nama.values()))
    for b in hasil:
        b["indikator"] = kosa.perbaiki(b["indikator"])
    return hasil


def urai_gabung(opd, berkas, kode_nama):
    """Varian untuk tabel yang satu rekamannya terpecah ke beberapa baris tabel (tanpa garis antarbaris).

    Baris berisi nama memulai rekaman baru; baris tanpa nama menyumbang potongan indikator dan
    target ke rekaman yang sedang berjalan. Potongan nama yang memperbaiki kemiripan dengan nama
    APBK rekaman berjalan dianggap lanjutan nama, bukan rekaman baru.
    """
    doc = fitz.open(os.path.join(F_PRENJA, berkas))
    cocok = Pencocok(kode_nama)
    peta = None
    baris_semua = []
    for i, pg in enumerate(doc):
        for tab in pg.find_tables().tables:
            isi = tab.extract()
            z = zona_kepala(tab, isi)
            if z:
                peta = z
            if not peta:
                continue
            for baris, teks_baris in zip(tab.rows, isi):
                nama, ik, tg = isi_baris(baris, teks_baris, peta)
                if nama or ik or tg:
                    baris_semua.append((nama, ik, tg, i + 1))

    rekaman = []
    rek = None
    for nama, ik, tg, hal in baris_semua:
        if nama:
            lanjut = False
            if rek is not None and rek["m"] is not None:
                lama = cocok.mirip(" ".join(rek["nama"]), rek["m"][0])
                baru = cocok.mirip(" ".join(rek["nama"] + [nama]), rek["m"][0])
                lanjut = baru > lama + 0.01
            if rek is None or (rek["m"] is not None and not lanjut):
                rek = {"nama": [nama], "ik": [], "tg": [], "hal": hal, "m": None}
                rekaman.append(rek)
            else:
                rek["nama"].append(nama)
                rek["nama"] = rek["nama"][-8:]
            if rek["m"] is None:
                for awal in range(len(rek["nama"])):
                    m = cocok.cari(" ".join(rek["nama"][awal:]), ketat=True)
                    if m:
                        rek["m"] = m
                        rek["nama"] = rek["nama"][awal:]
                        break
        if rek is not None:
            if ik:
                rek["ik"].append(ik)
            if tg:
                rek["tg"].append(tg)

    hasil = {}
    for r in rekaman:
        if r["m"] is None:
            continue
        kode, nm, t = r["m"]
        target, satuan = pisah_target(" ".join(r["tg"]))
        b = {"kode": kode, "tingkat": t, "nama": nm, "nama_dokumen": " ".join(r["nama"]), "di_apbk": True,
             "indikator": re.sub(r"\s+", " ", " ".join(r["ik"])).strip(), "target": target, "satuan": satuan,
             "hal": r["hal"]}
        if kode not in hasil or (not hasil[kode]["target"] and b["target"]):
            hasil[kode] = b
    daftar = list(hasil.values())
    kosa = Kosakata([b["indikator"] for b in daftar] + list(kode_nama.values()))
    for b in daftar:
        b["indikator"] = kosa.perbaiki(b["indikator"])
    return daftar


POLA_PAGU = re.compile(r"^\d{1,3}(\.\d{3}){2,}(,\d+)?$")
POLA_TARGET = re.compile(r"^([<>≥≤]\s?)?\d[\d.,]*(\s?-\s?\d[\d.,]*)?\s*%?\s*[A-Za-z/().%\- ]{0,30}$|^(AA|A|BB|B|CC|C|D)(\s+\w+)?$")


def bentuk_target(t):
    t = " ".join((t or "").split())
    return bool(t) and not POLA_PAGU.match(t.replace(" ", "")) and bool(POLA_TARGET.match(t))


def baris_bernomor(tab, isi):
    """{nomor: x tengah} dari baris nomor kolom 1..n tabel, atau None."""
    for baris, teks_baris in zip(tab.rows, isi):
        angka = {}
        for c, t in zip(baris.cells, teks_baris):
            t = " ".join((t or "").split())
            # nomor kolom di awal sel ('13 = 12 - 11') atau di akhir judul yang ikut tergabung ('Perubahan 5')
            m = re.match(r"^(\d{1,2})\b", t) or re.search(r"(?:^|\s)(\d{1,2})$", t)
            if c is not None and m and len(t) <= 20:
                angka.setdefault(int(m.group(1)), (c[0] + c[2]) / 2)
        if len(angka) >= 8 and {1, 2, 3} <= set(angka):
            return angka
    return None


def urai_slot(opd, berkas, kode_nama, hal=None, kolom=None, kolom_tingkat=None):
    """Varian berbasis nomor kolom + bentuk isi: kolom nama, indikator, dan target dipilih dari datanya.

    Dipakai bila nomor kolom antar-dokumen berbeda dan judul kolom berada di luar tabel. Kolom
    nama = nomor yang isinya paling sering cocok dengan nama APBK; indikator = kolom teks panjang
    pertama sesudahnya (sel terkanan bila sebelum/sesudah berada di bawah satu nomor); target =
    kolom berbentuk angka/nilai pertama sesudah indikator dan sebelum kolom pagu (rupiah).
    Rekaman yang terpecah ke beberapa baris tabel digabung seperti urai_gabung.
    """
    doc = fitz.open(os.path.join(F_PRENJA, berkas))
    cocok = Pencocok(kode_nama)
    slot = None
    aktif = False
    rows = []
    for i, pg in enumerate(doc):
        teks_hal = pg.get_text().lower()
        for tab in pg.find_tables().tables:
            isi = tab.extract()
            s = baris_bernomor(tab, isi)
            if hal is not None and not (hal[0] <= i + 1 <= hal[1]):
                continue
            if s:
                slot, aktif = s, ("sesudah" in teks_hal or "setelah" in teks_hal) or hal is not None
            if not slot or not aktif:
                continue
            mulai = 0
            if s:
                for j, tb in enumerate(isi):
                    if sum(1 for t in tb if re.match(r"^\d{1,2}", " ".join((t or "").split()))) >= 8:
                        mulai = j + 1
                        break
            lebar_tab = tab.bbox[2] - tab.bbox[0]
            for baris, teks_baris in list(zip(tab.rows, isi))[mulai:]:
                isi_slot = {}
                for c, t in zip(baris.cells, teks_baris):
                    t = " ".join((t or "").split())
                    if c is None or not t:
                        continue
                    x = (c[0] + c[2]) / 2
                    if c[2] - c[0] > 0.5 * lebar_tab:
                        n = 0                            # sel selebar tabel: judul subkegiatan
                    else:
                        n = min(slot, key=lambda k: abs(slot[k] - x))
                    isi_slot[n] = t                      # sel terkanan menang (sesudah perubahan)
                if isi_slot:
                    rows.append((isi_slot, i + 1))
    if not rows:
        return []

    hitung = {}
    for isi_slot, _ in rows:
        for n, t in isi_slot.items():
            if cocok.cari(t):
                hitung[n] = hitung.get(n, 0) + 1
    if not hitung:
        return []
    k_nama = max((n for n in hitung if n), key=hitung.get, default=0)

    rekaman, rek = [], None
    for isi_slot, hal in rows:
        nama = isi_slot.get(0) or isi_slot.get(k_nama, "")
        if nama and re.fullmatch(r"[\d\s.]+", nama):
            nama = ""
        if nama:
            lanjut = False
            if rek is not None and rek["m"] is not None:
                lanjut = cocok.mirip(" ".join(rek["nama"] + [nama]), rek["m"][0]) > \
                    cocok.mirip(" ".join(rek["nama"]), rek["m"][0]) + 0.01
            if rek is None or (rek["m"] is not None and not lanjut):
                rek = {"nama": [nama], "slot": {}, "hal": hal, "m": None}
                rekaman.append(rek)
            else:
                rek["nama"] = (rek["nama"] + [nama])[-8:]
            if rek["m"] is None:
                for awal in range(len(rek["nama"])):
                    m = cocok.cari(" ".join(rek["nama"][awal:]), ketat=True) or \
                        (cocok.cari(" ".join(rek["nama"][awal:])) if awal == len(rek["nama"]) - 1 else None)
                    if m:
                        rek["m"], rek["nama"] = m, rek["nama"][awal:]
                        break
        if rek is not None:
            for n, t in isi_slot.items():
                if n > k_nama:
                    rek["slot"].setdefault(n, []).append(t)

    sub = [r for r in rekaman if r["m"] and r["m"][2] == "subkegiatan"]
    if not sub:
        return []
    nilai = lambda r, n: " ".join(r["slot"].get(n, []))  # noqa: E731
    nomor = sorted({n for r in sub for n in r["slot"]})
    teksy = {n: sum(len(re.findall(r"[A-Za-z]{2,}", nilai(r, n))) >= 3 for r in sub) / len(sub) for n in nomor}
    targety = {n: sum(bentuk_target(nilai(r, n)) for r in sub) / len(sub) for n in nomor}
    paguy = {n: sum(bool(POLA_PAGU.match(nilai(r, n).replace(" ", ""))) for r in sub) / len(sub) for n in nomor}
    k_ind = next((n for n in nomor if teksy[n] >= 0.5), None)
    if k_ind is not None and teksy.get(k_ind + 1, 0) >= 0.5:
        k_ind += 1
    pagu_pertama = next((n for n in nomor if paguy[n] >= 0.5), 99)
    k_tgt = next((n for n in nomor if (k_ind is None or n > k_ind) and n < pagu_pertama and targety[n] >= 0.4), None)
    if k_tgt is not None and k_tgt + 1 < pagu_pertama and targety.get(k_tgt + 1, 0) >= 0.4:
        k_tgt += 1
    k_sat = None
    if kolom:
        k_ind, k_tgt, k_sat = kolom.get("ind", k_ind), kolom.get("tgt", k_tgt), kolom.get("sat")
    print(f"  [slot] nama {k_nama}, indikator {k_ind}, target {k_tgt}, satuan {k_sat}, pagu {pagu_pertama}")

    hasil = {}
    for r in rekaman:
        if r["m"] is None:
            continue
        kode, nm, t = r["m"]
        ki, kt = (kolom_tingkat or {}).get(t, (k_ind, k_tgt))
        target, satuan = pisah_target(nilai(r, kt) if kt else "")
        if k_sat and not satuan:
            satuan = " ".join(re.findall(r"[A-Za-z/]+", nilai(r, k_sat))[:2])
        b = {"kode": kode, "tingkat": t, "nama": nm, "nama_dokumen": " ".join(r["nama"]), "di_apbk": True,
             "indikator": nilai(r, ki) if ki else "", "target": target, "satuan": satuan, "hal": r["hal"]}
        if kode not in hasil or (not hasil[kode]["target"] and b["target"]):
            hasil[kode] = b
    daftar = list(hasil.values())
    kosa = Kosakata([b["indikator"] for b in daftar] + list(kode_nama.values()))
    for b in daftar:
        b["indikator"] = kosa.perbaiki(b["indikator"])
    return daftar


SAMPAH = re.compile(r"indikator\s+kinerja|target\s+capai|sesudah\s+perubah|sebelum\s+perubah|rencana\s+tahun|"
                    r"urusan\s+pemerintahan|kelompok\s+sasaran|pagu\s+indikatif|sumber\s+dana", re.I)
POTONG_SATUAN = re.compile(r"\b(URUSAN|UNSUR|PROGRAM|BIDANG|DAU|DAK|DTU|DOKA|PAD|APBK|Kab\.?|Masyarakat)\b.*$")


def sambung_potongan(s):
    """'Doku men' -> 'Dokumen', 'Lapor an' -> 'Laporan', 'Pendidik an' -> 'Pendidikan'."""
    return re.sub(r"\b([A-Za-z]{2,})\s([a-z]{1,4})\b(?=\s|$)", r"\1\2", s)


AWAL_INDIKATOR = re.compile(r"\b(Jumlah|Persentase|Tersedianya|Tersedia|Tersusunnya|Terlaksananya|Terpenuhinya|"
                            r"Meningkatnya|Cakupan|Tingkat|Indeks|Rasio|Nilai|Kategori)\b")


def pilih_indikator(teks, nama):
    """Indikator yang tergabung dua ('Jumlah A Jumlah B'): ambil bagian yang paling dekat dengan nama."""
    awal = [m.start() for m in AWAL_INDIKATOR.finditer(teks)]
    if len(awal) < 2 or awal[0] > 3:
        return teks
    bagian = [teks[a:b].strip() for a, b in zip(awal, awal[1:] + [len(teks)])]
    bagian = [b for b in bagian if len(b.split()) >= 2] or [teks]
    kata_nama = set(re.findall(r"[a-z]{4,}", nama.lower()))
    nilai = [len(kata_nama & set(re.findall(r"[a-z]{4,}", b.lower()))) for b in bagian]
    if max(nilai) == 0:
        return bagian[0]
    # sebelum/sesudah perubahan yang sama persis tergabung: cukup satu
    return bagian[nilai.index(max(nilai))]


KEPALA_DEPAN = re.compile(r"^(Keluaran\s+Sub\s+Kegiatan|Hasil\s+Kegiatan|Capaian\s+Program|Indikator)\s*\d*\s+", re.I)


def bersihkan(baris):
    """Buang sisa kepala tabel, target yang bukan nilai capaian, dan satuan yang terpotong."""
    for b in baris:
        b["indikator"] = KEPALA_DEPAN.sub("", b["indikator"])
        if SAMPAH.search(b["indikator"]):
            b["indikator"] = ""
        b["indikator"] = pilih_indikator(b["indikator"], b["nama"])
        tg = f"{b['target']} {b['satuan']}".strip()
        if SAMPAH.search(tg) or not bentuk_target(tg):
            b["target"], b["satuan"] = "", ""
        else:
            s = POTONG_SATUAN.sub("", sambung_potongan(b["satuan"])).strip(" ,.-")
            b["satuan"] = " ".join(s.split()[:3])
    return baris


def skor(baris):
    sub = [b for b in baris if b["tingkat"] == "subkegiatan"]
    return sum(1 for b in sub if b["indikator"]) + sum(1 for b in sub if b["target"])


def main():
    potong = sys.argv[1].upper()
    simpan_ke = "--simpan" in sys.argv
    pr = berkas_per_opd(F_PRENJA)
    opd = next(o for o in pr if potong in o.upper())
    if "--terbaik" in sys.argv:
        calon = []
        for nama_f, f in (("baris", urai), ("gabung", urai_gabung), ("slot", urai_slot)):
            try:
                hasil = bersihkan(f(opd, pr[opd], kamus_apbk()[opd]))
            except Exception as e:  # noqa: BLE001 - satu mode gagal tidak menghentikan yang lain
                print(f"  mode {nama_f} gagal: {e}")
                continue
            print(f"  mode {nama_f}: skor {skor(hasil)}")
            calon.append((skor(hasil), nama_f, hasil))
        calon.sort(key=lambda x: -x[0])
        baris = calon[0][2] if calon else []
        print(f"  dipilih: {calon[0][1] if calon else '-'}")
    elif "--slot" in sys.argv:
        opsi = {}
        for j, a in enumerate(sys.argv):
            if a == "--hal":
                x, y = sys.argv[j + 1].split("-")
                opsi["hal"] = (int(x), int(y))
            if a == "--kolom":
                opsi["kolom"] = {k: int(v) for k, v in (p.split("=") for p in sys.argv[j + 1].split(","))}
            if a == "--kolom-tingkat":
                opsi["kolom_tingkat"] = {t: (int(i), int(g)) for t, i, g in (p.split(":") for p in sys.argv[j + 1].split(","))}
        baris = bersihkan(urai_slot(opd, pr[opd], kamus_apbk()[opd], **opsi))
    else:
        fungsi = urai_gabung if "--gabung" in sys.argv else urai
        baris = bersihkan(fungsi(opd, pr[opd], kamus_apbk()[opd]))
    sub = [b for b in baris if b["tingkat"] == "subkegiatan"]
    tg = [b for b in sub if b["target"]]
    ik = [b for b in sub if b["indikator"]]
    n_apbk = sum(1 for k in kamus_apbk()[opd] if tingkat_kode(k) == "subkegiatan")
    print(f"{opd}: program {sum(b['tingkat'] == 'program' for b in baris)}, "
          f"kegiatan {sum(b['tingkat'] == 'kegiatan' for b in baris)}, subkegiatan {len(sub)} / APBK {n_apbk}, "
          f"berindikator {len(ik)}, bertarget {len(tg)}")
    f_lama = os.path.join(F_KERJA, "prenja", kunci(opd) + ".json")
    if os.path.exists(f_lama):
        lama = json.load(open(f_lama, encoding="utf-8"))["baris"]
        sl = [b for b in lama if b["tingkat"] == "subkegiatan"]
        print(f"  hasil prenja.py: subkegiatan {len(sl)}, bertarget {sum(1 for b in sl if b['target'])}")
    if simpan_ke:
        os.makedirs(os.path.join(F_KERJA, "prenja"), exist_ok=True)
        with open(f_lama, "w", encoding="utf-8") as f:
            json.dump({"opd": opd, "berkas": pr[opd], "pengurai": "prenja_tabel.py", "baris": baris},
                      f, ensure_ascii=False, indent=1)
        print("  disimpan:", f_lama)
    else:
        for b in baris[:12]:
            print("   ", b["tingkat"][:3], b["kode"], "|", b["nama"][:45], "|", b["indikator"][:45], "|", b["target"], b["satuan"])


if __name__ == "__main__":
    main()

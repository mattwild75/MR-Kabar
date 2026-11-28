"""Menyusun data seeder Konteks Risiko 2026 dari hasil baca Renstra, P-Renja, dan APBK.

Masukan (folder kerja lokal, tidak masuk repo):
  renstra_manual/<OPD>.json   tujuan, sasaran, indikator, baseline, target 2029 (dibaca per tabel)
  prenja/<OPD>.json           program/kegiatan/subkegiatan P-Renja 2026 + indikator + target
  kamus_apbk.json             nomenklatur resmi APBK 2026 per OPD {kode: nama}
  sasaran_rpjmd.json          daftar Sasaran RPJMD resmi (tbl_krs_pemda)
  peta_program.json           koreksi manual pemetaan program -> sasaran (opsional)

Keluaran:
  database/seeders/data/konteks2026.json   pohon per OPD untuk KRS PD (2025-2029) dan KRO PD (2026)
  <kerja>/tinjau_program.txt               pemetaan program -> sasaran untuk ditinjau

    python -I susun.py
"""
import difflib
import json
import os
import re
import sys

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from umum import F_KERJA, F_PRENJA, F_RENSTRA, berkas_per_opd, kamus_apbk, kunci, tingkat_kode  # noqa: E402

sys.stdout.reconfigure(encoding="utf-8")
REPO = os.path.abspath(os.path.join(os.path.dirname(os.path.abspath(__file__)), "..", ".."))
KELUAR = os.path.join(REPO, "database", "seeders", "data", "konteks2026.json")

PERIODE = "2025-2029"
TAHUN = "2026"

# Sasaran RPJMD yang ditulis dokumen dengan rumusan lain -> padanan resmi di tbl_krs_pemda.
PADANAN_RPJMD = {
    "meningkatkan pemerataan pembangunan di seluruh wilayah aceh barat": "Mengurangi Kawasan Permukiman Kumuh",
    "terwujudnya kemandirian fiskal": "Meningkatkan Pendapatan Asli Daerah",
    "meningkatkan kualitas layanan pemerintah": "Meningkatkan Kualitas Layanan Pemeriintah",
    "meningkatkan pemahaman masyarakat tentang nilai-nilai syariat islam":
        "Meningkatkan Pemahaman Masyarakat tentang Nilai-nilai Syariat Islam",
    # Disdukcapil & Setda menulis rumusan tujuan/misi RPJMD; tugasnya layanan dan tata kelola pemerintahan.
    "transformasi tata kelola pemerintahan guna mewujudkan pemerintahan yang bersih, akuntabel, dan transparan":
        "Meningkatkan Kualitas Layanan Pemeriintah",
    "mewujudkan transformasi sosial dan ekonomi guna meningkatkan daya saing kabupaten aceh barat":
        "Meningkatkan Kualitas Layanan Pemeriintah",
    # Disbunnak menulis tujuan RPJMD; indikatornya NTP pekebun/peternak = sasaran kesejahteraan petani.
    "terwujudnya pemanfaatan sumber daya alam secara optimal dan berkelanjutan untuk kesejahteraan masyarakat":
        "Meningkatkan Kesejahteraan Petani dan Nelayan serta Mendorong Hilirisasi Komoditi Pertanian",
}

KATA_UMUM = set("""
meningkatnya meningkatkan meningkat terwujudnya mewujudkan terlaksananya tersedianya terciptanya
program kegiatan sub dan yang di ke dari untuk dalam pada serta atau dengan bagi melalui terhadap
kabupaten kota kab daerah pemerintah pemerintahan urusan jumlah persentase indeks rasio tingkat
nilai kualitas layanan pelayanan penyelenggaraan pengelolaan pembinaan penyediaan peningkatan
penguatan pengembangan fasilitasi koordinasi masyarakat aceh barat sesuai standar
""".split())


def kata(t):
    return {w for w in re.findall(r"[a-z0-9]+", (t or "").lower()) if len(w) > 2 and w not in KATA_UMUM}


KATA_BUKAN_SATUAN = {"sesudah", "sebelum", "kinerja", "kegiatan", "tahun2026", "program", "perubahan", "hasil", "-"}
SISA_KEPALA = re.compile(r"(Program/?\s*Kegiatan\s+Sesudah\s+Perubahan|"
                         r"Kinerja\s+Program\s*\(outcomes?\)\s*/?\s*Kegiatan\s*\(output\)\s*/?\s*(Sub\s+Kegiatan\s*\(output\))?\s*\d*|"
                         r"(Kinerja\s+)?(Keluaran\s+Sub\s+Kegiatan|Capaian\s+Program)\s*\d*|"
                         r"Hasil\s+Kegiatan|Tahun\s+2026\s+Kinerja\s+Sesudah|Indikator\s+Kinerja\S*)", re.I)
AWAL_INDIKATOR = r"(Jumlah|Persentase|Tersedianya|Terlaksananya|Tersusunnya|Terpenuhinya|Terselenggaranya)"


def rapikan_indikator(ik):
    """(teks, rusak). Dua indikator tergabung -> ambil yang pertama; awal kalimat hilang -> rusak.

    Pengurai lama pada beberapa dokumen membaca indikator bergeser setengah baris: ekor
    indikatornya sendiri lalu kepala indikator baris berikutnya ('Perangkat Daerah Jumlah
    Dokumen RKA-SKPD dan'). Teks seperti itu tidak dipakai.
    """
    if not ik or "\n" in ik:
        return ik, False
    lanjut = [m.start() for m in re.finditer(r"\s" + AWAL_INDIKATOR + r"\b", ik)]
    if re.match(AWAL_INDIKATOR + r"\b", ik):
        if lanjut and len(ik[:lanjut[0]].split()) >= 3:
            return ik[:lanjut[0]].strip(), False
        return ik, False
    return ik, bool(lanjut) or ik[:1].islower()


def satuan_baku(s):
    """Satuan bersih: kata sebelum angka/sampah pertama ('Dokumen 39' -> 'Dokumen', 'Kasus 3 Kasus' -> 'Kasus')."""
    s = (s or "").strip()
    if s in ("%", "persen", "Persen (%)", "(%)"):
        return "Persen"
    if "\n" in s:
        return "\n".join(satuan_baku(x) for x in s.split("\n"))
    if s.startswith("%"):
        return "Persen"
    # kata yang terpenggal di sel sempit: 'Doku men' -> 'Dokumen', 'Dok ume n' -> 'Dokumen' (diulang)
    while True:
        baru = re.sub(r"\b([A-Za-z]{2,})\s([a-z]{1,4})\b", r"\1\2", s)
        if baru == s:
            break
        s = baru
    s = {"Doku": "Dokumen", "Lapo": "Laporan", "Satuan Pendi": "Satuan Pendidikan"}.get(s, s)
    tok = [t for t in s.split() if t.upper() not in {"DINAS", "KECAMATAN", "ACEH", "BARAT", "URUSAN", "UNSUR", "BIDANG"}]
    depan = []
    for t in tok:
        if re.search(r"\d", t) or t == "-":
            break
        depan.append(t)
    if not depan:
        depan = [t for t in tok if not re.search(r"\d", t) and t != "-"]
    depan = [t for t in depan if t.lower() not in KATA_BUKAN_SATUAN and re.fullmatch(r"[A-Za-z/().%]+", t)]
    hasil = []
    for t in depan:
        if not hasil or hasil[-1].lower() != t.lower():
            hasil.append(t)
    # dua satuan dari sel bersebelahan ('Bulan Tahun', 'Gampong Tahun'): ambil yang pertama
    if len(hasil) >= 2 and hasil[1].lower() in {"tahun", "bulan", "kali", "orang", "dokumen", "laporan", "unit", "paket"}:
        hasil = hasil[:1]
    hasil = " ".join(hasil[:2])
    return "Persen" if hasil.lower() in ("%", "persen") else hasil


def indikator_bersih(s):
    """Buang sisa kepala tabel; indikator yang tinggal potongan (awal kalimat hilang) dikosongkan."""
    s = s or ""
    if "\n" in s:  # beberapa indikator berbaris: dibersihkan per baris tanpa mengubah jumlah baris
        return "\n".join(re.sub(r"[ \t]+", " ", SISA_KEPALA.sub(" ", x)).strip(" ,;-") or "-" for x in s.split("\n"))
    s = re.sub(r"\s+", " ", SISA_KEPALA.sub(" ", s)).strip(" ,;-")
    if s and ((s[:1].islower() and len(s.split()) < 4) or not s[:1].isalnum() or len(re.findall(r"[A-Za-z]{3,}", s)) < 2):
        return ""
    return s


def gabung(daftar, i):
    """Gabungkan kolom ke-i dari banyak indikator dengan baris baru (dibaca per baris oleh 2a)."""
    nilai = [(r[i] or "").strip() for r in daftar]
    if i == 3:
        nilai = [satuan_baku(v) for v in nilai]
    if len(nilai) > 1:
        nilai = [v if v else "-" for v in nilai]
    return "\n".join(nilai)


def ik_blok(daftar):
    return {"ik": gabung(daftar, 0), "baseline": gabung(daftar, 1), "target": gabung(daftar, 2), "satuan": gabung(daftar, 3)} \
        if daftar else {"ik": "", "baseline": "", "target": "", "satuan": ""}


def rpjmd_resmi(teks, resmi):
    t = (teks or "").strip()
    k = t.lower()
    if k in PADANAN_RPJMD:
        return PADANAN_RPJMD[k]
    for r in resmi:
        if r.lower() == k:
            return r
    cocok = difflib.get_close_matches(t, resmi, n=1, cutoff=0.75)
    if cocok:
        return cocok[0]
    raise SystemExit(f"Sasaran RPJMD tanpa padanan resmi: {t!r} — tambahkan ke PADANAN_RPJMD")


def pohon_apbk(kode_nama):
    """{program_kode: {nama, kegiatan: {kode: {nama, sub: {kode: nama}}}}} dari kamus APBK satu OPD."""
    pohon = {}
    for kode in sorted(kode_nama, key=lambda c: [int(x) for x in c.split(".")]):
        t = tingkat_kode(kode)
        bag = kode.split(".")
        if t == "program":
            pohon.setdefault(kode, {"nama": kode_nama[kode], "kegiatan": {}})
        elif t == "kegiatan":
            p = ".".join(bag[:3])
            pohon.setdefault(p, {"nama": kode_nama.get(p, ""), "kegiatan": {}})["kegiatan"].setdefault(
                kode, {"nama": kode_nama[kode], "sub": {}})
        elif t == "subkegiatan":
            p, k = ".".join(bag[:3]), ".".join(bag[:5])
            pr = pohon.setdefault(p, {"nama": kode_nama.get(p, ""), "kegiatan": {}})
            pr["kegiatan"].setdefault(k, {"nama": kode_nama.get(k, ""), "sub": {}})["sub"][kode] = kode_nama[kode]
    return pohon


def is_akuntabilitas(sasaran, indikator):
    return "akuntabilitas" in sasaran.lower() or any("sakip" in r[0].lower() for r in indikator)


def sasaran_koreksi(daftar_sasaran, kode, teks):
    pilih = next((s for s in daftar_sasaran if s["teks"] == teks), None)
    if not pilih:
        raise SystemExit(f"Koreksi peta {kode}: sasaran {teks!r} tidak ada")
    return pilih


def petakan_kegiatan(pohon, peta_program, daftar_sasaran, koreksi):
    """Kegiatan mewarisi sasaran programnya, kecuali dikoreksi per kegiatan (program lintas sasaran)."""
    return {kk: (sasaran_koreksi(daftar_sasaran, kk, koreksi[kk]) if kk in koreksi else peta_program[kp][0])
            for kp, pr in pohon.items() for kk in pr["kegiatan"]}


def petakan_program(pohon, daftar_sasaran, koreksi):
    """Pilih sasaran untuk tiap program: penunjang -> sasaran akuntabilitas, lainnya -> kemiripan kata."""
    hasil = {}
    akun = [s for s in daftar_sasaran if s["akuntabilitas"]]
    lain = [s for s in daftar_sasaran if not s["akuntabilitas"]] or daftar_sasaran
    for kode, pr in pohon.items():
        if kode in koreksi:
            hasil[kode] = (sasaran_koreksi(daftar_sasaran, kode, koreksi[kode]), "koreksi", 0)
            continue
        if "PENUNJANG URUSAN" in pr["nama"].upper():
            hasil[kode] = ((akun or daftar_sasaran)[0], "penunjang", 0)
            continue
        teks = " ".join([pr["nama"]] + [k["nama"] for k in pr["kegiatan"].values()]
                        + [n for k in pr["kegiatan"].values() for n in k["sub"].values()])
        kp = kata(teks)
        skor = []
        for s in lain:
            ks = kata(s["teks"] + " " + " ".join(r[0] for r in s["indikator"]))
            skor.append((len(kp & ks) / (len(ks) ** 0.5 or 1), s))
        skor.sort(key=lambda x: -x[0])
        hasil[kode] = (skor[0][1], "kemiripan", round(skor[0][0], 2))
    return hasil


def baca_baris_manual(path):
    """Baris 'kode | indikator | target | satuan | hal' (beberapa indikator dipisah ' // ')."""
    hasil = {}
    for b in open(path, encoding="utf-8"):
        b = b.strip()
        if not b or b.startswith("#"):
            continue
        bag = ([x.strip() for x in b.split("|")] + [""] * 5)[:5]
        hasil[bag[0]] = {k: "\n".join(x.strip() for x in v.split("//")) for k, v in
                         zip(("indikator", "target", "satuan"), bag[1:4])}
    return hasil


POLA_RUPIAH = re.compile(r"\d{1,3}([.,]\d{3}){2,}([.,]\d+)?")


def target_sah(t):
    """Nilai capaian: memuat angka, atau nilai huruf (B, BB, A...), atau tanggal ('31 Des').

    Angka berpemisah ribuan >= 1 juta ('47,419,900', '3.200.000,00') adalah pagu, bukan target.
    """
    t = (t or "").strip()
    return bool(t) and all((bool(re.search(r"\d", x)) and not POLA_RUPIAH.search(x))
                           or re.fullmatch(r"(AA|A|BB|B|CC|C|D)", x.strip()) for x in t.split("\n"))


_STANDAR = None


def standar_penunjang():
    """Indikator baku subkegiatan program penunjang (x.xx.01.*), dihimpun dari P-Renja seluruh OPD."""
    global _STANDAR
    if _STANDAR is None:
        hitung = {}
        folder = os.path.join(F_KERJA, "prenja")
        for f in os.listdir(folder):
            for b in json.load(open(os.path.join(folder, f), encoding="utf-8"))["baris"]:
                bag = (b.get("kode") or "").split(".")
                ik, rusak = rapikan_indikator(indikator_bersih(b.get("indikator")))
                if len(bag) == 6 and bag[2] == "01" and ik and not rusak and ik[:1].isupper() and "\n" not in ik:
                    hitung.setdefault(".".join(bag[3:]), {}).setdefault(ik, 0)
                    hitung[".".join(bag[3:])][ik] += 1
        _STANDAR = {k: max(v, key=v.get) for k, v in hitung.items() if max(v.values()) >= 3}
    return _STANDAR


KATA_SELARAS_UMUM = KATA_UMUM | {"yang", "telah", "jumlah", "laporan", "dokumen", "paket", "unit", "disediakan",
                                  "tersedianya", "terlaksananya", "tersusunnya", "terpenuhinya", "hasil", "dalam",
                                  "atau", "serta", "persentase"}


def akar(t):
    """Akar kata isi (5 huruf awal), dengan kata gandeng dipisah: 'EvaluasiPengadaan' -> evalu, penga."""
    t = re.sub(r"([a-z])([A-Z])", r"\1 \2", t or "")
    return {w[:5].lower() for w in re.findall(r"[A-Za-z]+", t) if len(w) > 3 and w.lower() not in KATA_SELARAS_UMUM}


def selaras(ik, nama):
    """Indikator dianggap milik subkegiatannya bila berbagi setidaknya satu akar kata isi."""
    kn = akar(nama)
    return not kn or bool(akar(ik) & kn)


def muat_prenja(opd, nama_kode=None):
    f_pr = os.path.join(F_KERJA, "prenja", kunci(opd) + ".json")
    if not os.path.exists(f_pr):
        return {}
    hasil = {}
    data_pr = json.load(open(f_pr, encoding="utf-8"))
    dibaca_manual = data_pr.get("pengurai") == "prenja_manual.py"
    for b in data_pr["baris"]:
        if re.fullmatch(r"\d+(\.\d+)*", b.get("kode") or "") and tingkat_kode(b["kode"]):
            hasil[b["kode"]] = {"indikator": b.get("indikator") or "", "target": (b.get("target") or "").strip(),
                                "satuan": b.get("satuan") or ""}
    f_kor = os.path.join(F_KERJA, "prenja_koreksi", opd + ".txt")
    koreksi = baca_baris_manual(f_kor) if os.path.exists(f_kor) else {}
    hasil.update(koreksi)
    # bacaan pengurai kedua (berjangkar nama APBK) untuk mengganti indikator yang rusak
    f_alt = os.path.join(F_KERJA, "prenja_alt", kunci(opd) + ".json")
    alt = {b["kode"]: b for b in json.load(open(f_alt, encoding="utf-8"))["baris"]} if os.path.exists(f_alt) else {}
    # subkegiatan yang hanya terbaca oleh pengurai kedua ikut dimasukkan (lolos pemeriksaan yang sama di bawah)
    for kode, a in alt.items():
        if kode not in hasil and tingkat_kode(kode):
            hasil[kode] = {"indikator": a.get("indikator") or "", "target": (a.get("target") or "").strip(),
                           "satuan": a.get("satuan") or ""}
    for kode, b in hasil.items():
        ik, rusak = rapikan_indikator(indikator_bersih(b["indikator"]))
        bag = kode.split(".")
        if kode not in koreksi and (rusak or not ik):
            ik_alt, rusak_alt = rapikan_indikator(indikator_bersih((alt.get(kode) or {}).get("indikator")))
            if ik_alt and not rusak_alt:
                ik = ik_alt
            elif len(bag) == 6 and bag[2] == "01":
                ik = standar_penunjang().get(".".join(bag[3:]), "")
            else:
                ik = ""
        # baris bergeser (indikator milik subkegiatan tetangga): ganti dengan bacaan yang selaras,
        # atau indikator baku penunjang tanpa target, atau kosongkan — jangan tampilkan yang salah
        nama = (nama_kode or {}).get(kode, "")
        if ik and nama and len(bag) == 6 and not dibaca_manual and kode not in koreksi and not selaras(ik, nama):
            a = alt.get(kode) or {}
            ik_alt, rusak_alt = rapikan_indikator(indikator_bersih(a.get("indikator")))
            if ik_alt and not rusak_alt and selaras(ik_alt, nama):
                ik, b["target"], b["satuan"] = ik_alt, (a.get("target") or "").strip(), a.get("satuan") or ""
            elif bag[2] == "01":
                ik, b["target"], b["satuan"] = standar_penunjang().get(".".join(bag[3:]), ""), "", ""
            else:
                ik, b["target"], b["satuan"] = "", "", ""
        b["indikator"] = ik
        # sel target bergeser: 'men 1 Doku men' / 'Laporan 12 Laporan' -> angka pertama + satuan sesudahnya
        if b["target"] and "\n" not in b["target"] and not re.match(r"^([<>≥≤]\s?)?\d|^(AA|A|BB|B|CC|C|D)\b", b["target"]):
            m = re.search(r"(\d[\d.,]*)\s+([A-Za-z][A-Za-z/ ]*)$", b["target"])
            if m:
                b["target"] = m.group(1)
                b["satuan"] = re.sub(r"\b([A-Za-z]{2,})\s([a-z]{1,4})\b", r"\1\2", m.group(2)).strip()
            else:
                b["target"], b["satuan"] = "", ""
        # nilai huruf yang tergabung dengan satuannya: 'BB Nilai', 'BB Nil - ai' -> 'BB' + 'Nilai'
        m = re.match(r"^(AA|A|BB|B|CC|C|D)\b\s*(.*)$", b["target"])
        if m and not re.search(r"\d", b["target"]):
            sisa = re.sub(r"\b(AA|A|BB|B|CC|C|D)\b", " ", re.sub(r"([A-Za-z]+)\s+-\s+([a-z]+)\b", r"\1\2", m.group(2)))
            b["target"], b["satuan"] = m.group(1), b["satuan"] or sisa
        if not target_sah(b["target"]):
            b["target"], b["satuan"] = "", ""
        b["satuan"] = satuan_baku(b["satuan"])
    return hasil


def main():
    apbk = kamus_apbk()
    resmi = json.load(open(os.path.join(F_KERJA, "sasaran_rpjmd.json"), encoding="utf-8"))
    p_koreksi = os.path.join(F_KERJA, "peta_program.json")
    koreksi_semua = json.load(open(p_koreksi, encoding="utf-8")) if os.path.exists(p_koreksi) else {}
    renstra = berkas_per_opd(F_RENSTRA)
    prenja = berkas_per_opd(F_PRENJA)
    keluaran = {"periode": PERIODE, "tahun": TAHUN, "opd": {}}
    tinjau = []
    jml = {"krs": 0, "kro": 0}

    for opd in sorted(set(renstra) | set(prenja)):
        if opd not in apbk:
            raise SystemExit(f"OPD {opd} tidak ada di kamus APBK")
        pohon = pohon_apbk(apbk[opd])
        f_man = os.path.join(F_KERJA, "renstra_manual", opd + ".json")
        data_opd = {}

        # --- Renstra: tujuan & sasaran
        daftar_sasaran = []
        tujuan_list = []
        if os.path.exists(f_man):
            r = json.load(open(f_man, encoding="utf-8"))
            for t_teks, t in r["tujuan"].items():
                tj = {"teks": t_teks, "rpjmd": rpjmd_resmi(t["rpjmd"], resmi), **ik_blok(t["indikator"])}
                tujuan_list.append(tj)
                for s_teks, ind in t["sasaran"].items():
                    daftar_sasaran.append({"teks": s_teks, "tujuan": tj, "indikator": ind,
                                           "akuntabilitas": is_akuntabilitas(s_teks, ind)})
        koreksi = koreksi_semua.get(opd, {})
        peta = petakan_program(pohon, daftar_sasaran, koreksi) if daftar_sasaran else {}
        peta_keg = petakan_kegiatan(pohon, peta, daftar_sasaran, koreksi) if daftar_sasaran else {}
        for kode, (s, cara, sk) in peta.items():
            tinjau.append(f"{opd[:40]:<40} | {kode:<8} | {pohon[kode]['nama'][:60]:<60} -> {s['teks'][:70]} [{cara} {sk}]")
            for kk in pohon[kode]["kegiatan"]:
                if peta_keg[kk] is not s:
                    tinjau.append(f"{opd[:40]:<40} |   {kk:<14} | {pohon[kode]['kegiatan'][kk]['nama'][:54]:<54} -> {peta_keg[kk]['teks'][:70]} [koreksi kegiatan]")
        tanpa_program = [s["teks"] for s in daftar_sasaran if not any(v is s for v in peta_keg.values())]
        for t in tanpa_program:
            tinjau.append(f"{opd[:40]:<40} | (sasaran tanpa program APBK 2026, tidak muncul di KRS PD): {t}")

        # --- P-Renja: indikator & target per kode (sesudah koreksi baca ulang dan pembersihan)
        pr_kode = muat_prenja(opd, apbk[opd]) if opd in prenja else {}

        def ik_renja(kode, pakai_target):
            b = pr_kode.get(kode)
            if not b:
                return {"ik": "", "baseline": "", "target": "", "satuan": ""}
            return {"ik": b["indikator"], "baseline": "",
                    "target": b["target"] if pakai_target else "",
                    "satuan": b["satuan"] if (pakai_target and b["target"]) or not pakai_target else ""}

        # --- KRS PD: seluruh subkegiatan APBK 2026, di bawah sasaran hasil pemetaan
        if daftar_sasaran:
            krs = []
            for tj in tujuan_list:
                node_t = {"sasaran_rpjmd": tj["rpjmd"], "tujuan": {k: tj[k] for k in ("teks", "ik", "baseline", "target", "satuan")},
                          "sasaran": []}
                for s in [x for x in daftar_sasaran if x["tujuan"] is tj]:
                    node_s = {"teks": s["teks"], **ik_blok(s["indikator"]), "program": []}
                    for kode, pr in pohon.items():
                        kegs = [kk for kk in pr["kegiatan"] if peta_keg[kk] is s]
                        if not kegs:
                            continue
                        node_p = {"kode": kode, "teks": pr["nama"], **ik_renja(kode, False), "kegiatan": []}
                        for kk in kegs:
                            kg = pr["kegiatan"][kk]
                            node_k = {"kode": kk, "teks": kg["nama"], **ik_renja(kk, False), "sub": []}
                            for ks, nama in kg["sub"].items():
                                node_k["sub"].append({"kode": ks, "teks": nama, **ik_renja(ks, False)})
                                jml["krs"] += 1
                            node_p["kegiatan"].append(node_k)
                        node_s["program"].append(node_p)
                    node_t["sasaran"].append(node_s)
                krs.append(node_t)
            data_opd["krs"] = krs

        # --- KRO PD: hanya subkegiatan yang tercantum di P-Renja 2026
        if pr_kode:
            kro = {}
            for kode in sorted((k for k, b in pr_kode.items() if tingkat_kode(k) == "subkegiatan"),
                               key=lambda c: [int(x) for x in c.split(".")]):
                bag = kode.split(".")
                kp, kk = ".".join(bag[:3]), ".".join(bag[:5])
                if kp not in pohon or kk not in pohon[kp]["kegiatan"] or kode not in pohon[kp]["kegiatan"][kk]["sub"]:
                    continue  # tidak ada di APBK 2026: tidak dimasukkan
                sas = peta_keg[kk]["teks"] if kk in peta_keg else ""
                node_s = kro.setdefault(sas, {"sasaran_renstra": sas, "program": {}})
                node_p = node_s["program"].setdefault(kp, {"kode": kp, "teks": pohon[kp]["nama"], **ik_renja(kp, True), "kegiatan": {}})
                node_k = node_p["kegiatan"].setdefault(kk, {"kode": kk, "teks": pohon[kp]["kegiatan"][kk]["nama"], **ik_renja(kk, True), "sub": []})
                node_k["sub"].append({"kode": kode, "teks": pohon[kp]["kegiatan"][kk]["sub"][kode], **ik_renja(kode, True)})
                jml["kro"] += 1
            data_opd["kro"] = [
                {**s, "program": [{**p, "kegiatan": list(p["kegiatan"].values())} for p in s["program"].values()]}
                for s in kro.values()
            ]
        if data_opd:
            keluaran["opd"][opd] = data_opd

    os.makedirs(os.path.dirname(KELUAR), exist_ok=True)
    with open(KELUAR, "w", encoding="utf-8") as f:
        json.dump(keluaran, f, ensure_ascii=False, indent=1)
    with open(os.path.join(F_KERJA, "tinjau_program.txt"), "w", encoding="utf-8") as f:
        f.write("\n".join(tinjau))
    print(f"OPD {len(keluaran['opd'])}; baris KRS {jml['krs']}; baris KRO {jml['kro']}; "
          f"ukuran {os.path.getsize(KELUAR) // 1024} KB")


if __name__ == "__main__":
    main()

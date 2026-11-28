"""Alat bersama ekstraksi konteks risiko 2026 (KRS PD dari Renstra 2025-2029,
KRO PD dari P-Renja 2026). Dipakai prenja.py, renstra.py, susun.py.

Sumber PDF dan Excel APBK disimpan lokal (bukan di repo); jalurnya diatur
lewat variabel di bawah atau argumen skrip.
"""
import json
import os
import re
import sys
import unicodedata

sys.stdout.reconfigure(encoding="utf-8")

UNDUHAN = os.path.join(os.path.expanduser("~"), "Downloads")
F_RENSTRA = os.path.join(UNDUHAN, "Compressed", "09. RENSTRA PERANGKAT DAERAH TAHUN 2025-2029")
F_PRENJA = os.path.join(UNDUHAN, "Compressed", "11. P-RENJA PERANGKAT DAERAH TAHUN 2026")
F_KERJA = os.path.join(UNDUHAN, "Compressed", "konteks2026_kerja")
APBK = os.path.join(UNDUHAN, "11.05_Kab. Aceh Barat_Rekap_Ver4_Perubahan Keempat Penjabaran APBK TA 2026_Terkunci.xlsx")
os.makedirs(F_KERJA, exist_ok=True)

# Nama OPD di aplikasi -> pola singkatan pada nama berkas PDF.
POLA_BERKAS = {
    "BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA": r"\bBKPSDM\b",
    "BADAN KESATUAN BANGSA DAN POLITIK": r"KESBANGPOL",
    "BADAN PENANGGULANGAN BENCANA DAERAH": r"\bBPBD\b",
    "BADAN PENGELOLAAN KEUANGAN DAERAH": r"\bBPKD\b",
    "BADAN PERENCANAAN PEMBANGUNAN DAERAH": r"\bBAPPEDA\b",
    "BLUD RSUD CUT NYAK DHIEN": r"\bRSUD\b",
    "DINAS KELAUTAN DAN PERIKANAN": r"\bDKP\b",
    "DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL": r"DISDUKCAPIL",
    "DINAS KESEHATAN": r"\bDINKES\b",
    "DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN": r"DISKOMINSA",
    "DINAS LINGKUNGAN HIDUP": r"\bDLH\b",
    "DINAS PANGAN": r"DINAS PANGAN",
    "DINAS PARIWISATA PEMUDA DAN OLAHRAGA": r"DISPARPORA",
    "DINAS PEKERJAAN UMUM DAN PENATAAN RUANG": r"\bPUPR\b",
    "DINAS PEMBERDAYAAN MASYARAKAT DAN GAMPONG": r"\bDPMG\b",
    "DINAS PEMBERDAYAAN PEREMPUAN PERLINDUNGAN ANAK DAN KELUARGA BERENCANA": r"\bDP3AKB\b",
    "DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU": r"\bDPMPTSP\b",
    "DINAS PENDIDIKAN DAN KEBUDAYAAN": r"DISDIKBUD",
    "DINAS PENDIDIKAN DAYAH": r"\bDAYAH\b",
    "DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH": r"\bDPPKUKM\b",
    "DINAS PERHUBUNGAN": r"PERHUBUNGAN",
    "DINAS PERKEBUNAN DAN PETERNAKAN": r"DISBUNNAK",
    "DINAS PERPUSTAKAAN DAN KEARSIPAN": r"DISPUSIP",
    "DINAS PERTANAHAN": r"PERTANAHAN",
    "DINAS PERTANIAN TANAMAN PANGAN DAN HORTIKULTURA": r"\bDPTPH\b",
    "DINAS PERUMAHAN RAKYAT DAN KAWASAN PERMUKIMAN": r"\bPERKIM\b",
    "DINAS SOSIAL": r"DINAS SOSIAL",
    "DINAS SYARIAT ISLAM": r"\bDSI\b",
    "DINAS TRANSMIGRASI DAN TENAGA KERJA": r"DISTRANAKER",
    "INSPEKTORAT": r"INSPEKTORAT",
    "SATUAN POLISI PAMONG PRAJA DAN WILAYATUL HISBAH": r"SATPOL",
    "SEKRETARIAT BAITUL MAL KABUPATEN": r"BAITUL MAL",
    "SEKRETARIAT DAERAH": r"SEKRETARIAT DAERAH|SETDAKAB",
    "SEKRETARIAT DPRK": r"\bDPRK\b",
    "SEKRETARIAT MAJELIS ADAT ACEH": r"\bMAA\b",
    "SEKRETARIAT MAJELIS PEMUSYAWARATAN ULAMA": r"\bMPU\b",
    "SEKRETARIAT MAJELIS PENDIDIKAN DAERAH": r"\bMPD\b",
}
for _kec in ["ARONGAN LAMBALEK", "BUBON", "JOHAN PAHLAWAN", "KAWAY XVI", "MEUREUBO", "PANTE CEUREUMEN",
             "PANTON REU", "SAMATIGA", "SUNGAI MAS", "WOYLA", "WOYLA BARAT", "WOYLA TIMUR"]:
    POLA_BERKAS["KECAMATAN " + _kec] = r"(?:KEC\.\s*)?" + re.escape(_kec) + r"(?!\s+(BARAT|TIMUR))\b"

# Nama SKPD/sub-unit di APBK yang berbeda dari nama OPD di aplikasi.
APBK_KE_OPD = {
    "BADAN PERENCANAAN PEMBANGUNAN RISET DAN INOVASI DAERAH": "BADAN PERENCANAAN PEMBANGUNAN DAERAH",
    "BLUD RUMAH SAKIT CUT NYAK DHIEN MEULABOH": "BLUD RSUD CUT NYAK DHIEN",
}


def kunci(s):
    """Bentuk pembanding: huruf besar, tanpa tanda baca dan spasi ganda."""
    s = unicodedata.normalize("NFKD", str(s or "")).upper()
    s = re.sub(r"[^A-Z0-9 ]+", " ", s)
    return re.sub(r"\s+", " ", s).strip()


OPD_KUNCI = {kunci(o): o for o in POLA_BERKAS}


def opd_dari_nama(nama):
    k = kunci(APBK_KE_OPD.get(str(nama).upper().strip(), nama))
    return OPD_KUNCI.get(k)


def berkas_per_opd(folder):
    hasil = {}
    for b in sorted(os.listdir(folder), key=lambda s: int(re.match(r"\d+", s).group()) if re.match(r"\d+", s) else 999):
        if not b.lower().endswith(".pdf"):
            continue
        cocok = [o for o, p in POLA_BERKAS.items() if re.search(p, b.upper())]
        assert len(cocok) == 1, (b, cocok)
        hasil.setdefault(cocok[0], b)          # berkas ganda (Dinsos 08 = 14): pakai yang pertama
    return hasil


# ── kode rekening ──────────────────────────────────────────────────────────
KODE_RAW = re.compile(r"^\d(?:\s?\.\s?\d+)+(?:\s\d{1,3})?$")


def rapikan_kode(s):
    """'6.01.01.2.02.000 1' -> '6.01.01.2.02.0001'; tingkat: 3 bagian program, 5 kegiatan, 6 subkegiatan."""
    s = re.sub(r"\s+", "", str(s or ""))
    s = s.replace(",", ".").strip(".")
    s = re.sub(r"\.{2,}", ".", s)
    p = s.split(".")
    if len(p) == 6 and p[5].isdigit() and len(p[5]) < 4:
        p[5] = p[5].zfill(4)                       # "1.02.02.2.02.25" -> "...0025"
    if len(p) >= 5 and p[4].isdigit() and len(p[4]) == 1:
        p[4] = p[4].zfill(2)
    return ".".join(p)


def tingkat_kode(k):
    p = k.split(".")
    if len(p) == 3 and len(p[2]) == 2:
        return "program"
    if len(p) == 5:
        return "kegiatan"
    if len(p) == 6 and len(p[5]) == 4:
        return "subkegiatan"
    return None


# ── kamus APBK 2026 ────────────────────────────────────────────────────────
def kamus_apbk():
    """{opd: {kode: nama}} untuk program/kegiatan/subkegiatan, beserta induknya."""
    cache = os.path.join(F_KERJA, "kamus_apbk.json")
    if os.path.exists(cache):
        return json.load(open(cache, encoding="utf-8"))
    import openpyxl
    wb = openpyxl.load_workbook(APBK, read_only=True)
    ws = wb.worksheets[0]
    hasil = {}
    for r in ws.iter_rows(min_row=2, values_only=True):
        unit = r[9] if r[9] and "BLUD" in str(r[9]).upper() else r[7]
        opd = opd_dari_nama(unit) or opd_dari_nama(r[7])
        if not opd:
            continue
        d = hasil.setdefault(opd, {})
        for k, n in ((r[12], r[13]), (r[14], r[15]), (r[16], r[17])):
            if k and n:
                d[str(k).strip()] = re.sub(r"\s+", " ", str(n)).strip()
    json.dump(hasil, open(cache, "w", encoding="utf-8"), ensure_ascii=False)
    return hasil


# ── perbaikan kata terpecah ─────────────────────────────────────────────────
class Kosakata:
    """Menyambung kata yang terpecah karena spasi antarhuruf di PDF ('Perenca naan')."""

    def __init__(self, teks_teks):
        self.kata = {}
        for t in teks_teks:
            for w in re.findall(r"[A-Za-z]{3,}", t):
                self.kata[w.lower()] = self.kata.get(w.lower(), 0) + 1

    def ada(self, w):
        return self.kata.get(w.lower(), 0) >= 2

    def perbaiki(self, s):
        tok = str(s or "").split()
        out = []
        i = 0
        while i < len(tok):
            t = tok[i]
            while i + 1 < len(tok):
                # bandingkan potongan huruf di ujung kata kiri dengan awal kata kanan ("Orang/bula" + "n")
                a = re.findall(r"[A-Za-z]+$", t)
                b = re.findall(r"^[A-Za-z]+", tok[i + 1])
                a, b = (a[0] if a else ""), (b[0] if b else "")
                gab = a + b
                if a and b and self.ada(gab) and (not self.ada(a) or not self.ada(b) or len(b) <= 2 or len(a) <= 2):
                    t = t + tok[i + 1]
                    i += 1
                else:
                    break
            out.append(t)
            i += 1
        return re.sub(r"\s+", " ", " ".join(out)).strip()


def pisah_target(s):
    """'3 Dokumen' -> ('3', 'Dokumen'); '100%' -> ('100', '%'); teks lain -> (s, '')."""
    s = re.sub(r"\s+", " ", str(s or "")).strip(" -–")
    m = re.match(r"^([<>≥≤]?\s?[\d.,]+(?:\s?-\s?[\d.,]+)?)\s*(.*)$", s)
    if not m:
        return s, ""
    angka, satuan = m.group(1).strip(), m.group(2).strip()
    satuan = re.split(r"[“”\"]", satuan)[0].strip()            # buang semboyan kaki halaman yang terbawa
    satuan = " ".join(satuan.split()[:4])
    return angka, satuan

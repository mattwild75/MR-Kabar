"""Bahan bersama penyelarasan KRS Pemda dengan RPJMD versi final V13: kanonisasi OPD, blok indikator V13,
pemetaan teks sasaran KRS -> V13."""
import json, os, re

S = os.path.join(os.path.dirname(os.path.abspath(__file__)), 'sumber')
APP = json.load(open(os.path.join(S, 'app.json'), encoding='utf-8'))
OPD = APP['opd']
V13 = json.load(open(os.path.join(S, 'v13_t33.json'), encoding='utf-8'))

ALIAS = {
    'BADAN PERENCANAAN PEMBANGUNAN RISET DAN INOVASI DAERAH': 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
    'BAPPEDA': 'BADAN PERENCANAAN PEMBANGUNAN DAERAH',
    'BLUD RSU': 'BLUD RSUD CUT NYAK DHIEN',
    'DINAS PERPUSTAKAA N DAN KEARSIPAN': 'DINAS PERPUSTAKAAN DAN KEARSIPAN',
}

def token(n):
    n = re.sub(r'[^A-Z0-9 ]', ' ', (n or '').upper())
    return {t for t in n.split() if t and t not in {'DAN'}}

def kanon(n):
    if not n:
        return None
    u = re.sub(r'\s+', ' ', re.sub(r'[,.]', ' ', n.upper())).strip()
    if u in ALIAS:
        return ALIAS[u]
    # Bagian di Sekretariat Daerah ("Bagian Organisasi Setdakab") -> perangkat daerahnya.
    if u.startswith('BAGIAN ') and re.search(r'\bSETDA(KAB)?\b', u):
        return 'SEKRETARIAT DAERAH'
    for o in OPD:
        if re.sub(r'\s+', ' ', o) == u:
            return o
    t = token(u)
    best, skor = None, 0
    for o in OPD:
        to = token(o)
        j = len(t & to) / max(1, len(t | to))
        if j > skor:
            best, skor = o, j
    return best if skor >= 0.5 else None

def rapi_nilai(s):
    """Nilai V13 apa adanya, hanya spasi sisa patahan baris yang dibuang ("15,50- 16,50" -> "15,50-16,50")."""
    s = re.sub(r'\s+', ' ', (s or '')).strip()
    s = re.sub(r'\s*-\s*', '-', s) if re.search(r'\d\s*-\s*\d', s) else s
    s = re.sub(r'\(\s*', '(', re.sub(r'\s*\)', ')', s))
    return s

def blok(indikator):
    """Lima kolom KRS (IK, BASELINE, TARGET, SATUAN, OPD) dari daftar indikator V13; target = tahun 2029."""
    lihat, ik = set(), []
    for i in indikator:
        k = i['nama'].lower()
        if k in lihat:
            continue
        lihat.add(k)
        ik.append(i)
    return {
        'IK': '\n'.join(i['nama'] for i in ik),
        'BASELINE': '\n'.join(rapi_nilai(i['awal']) or 'N/A' for i in ik),
        'TARGET': '\n'.join(rapi_nilai(i['t'][4]) for i in ik),
        'SATUAN': '\n'.join(i['satuan'] for i in ik),
        'OPD': '\n'.join(kanon(i['pd']) or 'Tidak Ada Data' for i in ik),
        'n': len(ik),
    }

TUJUAN = {t['kode']: t for t in V13['tujuan']}
SASARAN = {s['kode']: s for s in V13['sasaran']}

def inti(s):
    s = (s or '').lower().replace('kehdupan', 'kehidupan').replace('pemeriintah', 'pemerintah')
    w = re.sub(r'[^a-z ]', ' ', s).split()
    return ' '.join(w[1:]) if w else ''

# Pemetaan teks sasaran KRS -> kode V13, ditinjau satu per satu (4 Des 2026).
PETA_SASARAN_KHUSUS = {
    'Meningkatkan Pemahaman Masyarakat': '3.1.2',   # simpul pecah (terpotong) dari 3.1.2
    'Mewujudkan Pemenuhan Hak-hak Anak': '1.1.5',
    'Meningkatkan Kesetaraan RKPG dan RKPD': '2.4.1',
    'Melindungi Adat Istiadat dan Cagar Budaya': '6.1.3',
}

def kode_sasaran(teks):
    import difflib
    t = (teks or '').strip()
    if not t:
        return None
    if t in PETA_SASARAN_KHUSUS:
        return PETA_SASARAN_KHUSUS[t]
    best = max(SASARAN.values(), key=lambda x: difflib.SequenceMatcher(a=inti(t), b=inti(x['teks'])).ratio())
    r = difflib.SequenceMatcher(a=inti(t), b=inti(best['teks'])).ratio()
    return best['kode'] if r >= 0.9 else None

def kode_tujuan(teks):
    import difflib
    t = (teks or '').strip().lower()
    best = max(TUJUAN.values(), key=lambda x: difflib.SequenceMatcher(a=t, b=x['teks'].lower()).ratio())
    return best['kode'] if difflib.SequenceMatcher(a=t, b=best['teks'].lower()).ratio() >= 0.85 else None

"""Susun 1a KRS Pemda target dari RPJMD versi final V13:
  Tabel 3.1/3.3 -> tujuan, sasaran, indikator tujuan/sasaran (target = tahun 2029)
  Tabel 3.5     -> program prioritas per sasaran, outcome, perangkat daerah
  Tabel 4.1     -> indikator program (target = kondisi akhir 2030) dan program non-prioritas
Keluaran: sumber/krs_1a_v13.json (baris target) dan sumber/peta_sasaran_v13.json (teks lama -> baru)."""
import json, os, re, sys, collections, difflib
D = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, D)
from selaras_umum import APP, TUJUAN, SASARAN, kanon, blok, rapi_nilai, kode_sasaran, kode_tujuan
sys.stdout.reconfigure(encoding='utf-8')
import fitz

V13_PDF = sys.argv[1]
n = lambda s: re.sub(r'[^a-z0-9]', '', (s or '').lower())

# ---------------------------------------------------------------- kosakata untuk menyambung kata terbelah
kosakata = collections.Counter()
for p in fitz.open(V13_PDF):
    for w in re.findall(r'[A-Za-z]{3,}', p.get_text()):
        kosakata[w.lower()] += 1
for r in APP['krs_pemda']:
    for v in r.values():
        for w in re.findall(r'[A-Za-z]{3,}', str(v or '')):
            kosakata[w.lower()] += 1

def sambung(teks):
    """'Dimanfaatka n' -> 'Dimanfaatkan', 'Penyelengga raan' -> 'Penyelenggaraan' bila gabungannya kata utuh."""
    t = re.sub(r'\s+', ' ', (teks or '')).strip()
    for _ in range(3):
        kata = t.split(' ')
        out, i, ubah = [], 0, False
        while i < len(kata):
            a = kata[i]
            if i + 1 < len(kata):
                b = kata[i + 1]
                ga = re.sub(r'[^A-Za-z]', '', a); gb = re.sub(r'[^A-Za-z]', '', b)
                gab = (ga + gb).lower()
                if gb.lower() == 'nya' and ga:
                    out.append(a + b); i += 2; ubah = True
                    continue
                if ga and gb and b[:1].islower() and len(gb) <= 5 and re.fullmatch(r'[A-Za-z]+[,.)]?', b) and re.fullmatch(r'\(?[A-Za-z]+', a):
                    if kosakata[gab] >= 2 and (kosakata[ga.lower()] < kosakata[gab] or len(gb) == 1 or kosakata[gb.lower()] == 0):
                        out.append(a + b); i += 2; ubah = True
                        continue
            out.append(a); i += 1
        t = ' '.join(out)
        if not ubah:
            break
    return t

def per_baris(teks):
    """Sambung kata terbelah per baris; pemisah baris antar-indikator dipertahankan."""
    return '\n'.join(sambung(x) for x in (teks or '').split('\n'))

def nilai(s):
    s = re.sub(r'(?<=[\d.,])\s+(?=\d)', '', (s or '').strip())
    return sambung(rapi_nilai(s))

# ---------------------------------------------------------------- teks tujuan & sasaran (ejaan mayoritas V13)
TEKS_KHUSUS = {'2.1.1': 'Meningkatnya Tranparansi Pengelolaan Anggaran'}   # 3 dari 4 kemunculan di tabel kaskade V13
def teks_tujuan(k): return TUJUAN[k]['teks']
def teks_sasaran(k): return TEKS_KHUSUS.get(k, SASARAN[k]['teks'])

VISI = 'TERWUJUDNYA ACEH BARAT MAJU MELALUI PEMBANGUNAN BERKELANJUTAN YANG BERLANDASKAN SYARIAT ISLAM'
MISI = {}
for r in APP['krs_pemda']:
    m = re.match(r'^Misi (\d+) :', r.get('MISI') or '')
    if m:
        MISI[m.group(1)] = r['MISI']
assert len(MISI) == 7, MISI.keys()

# ---------------------------------------------------------------- nama program: ikuti penulisan KRS bila sama
nama_krs = {}
for r in APP['krs_pemda']:
    p = (r.get('PROGRAM PRIORITAS') or '').strip()
    if p:
        nama_krs.setdefault(n(p), p)
KECIL = {'dan', 'di', 'ke', 'dari', 'yang', 'untuk', 'serta', 'atau', 'dalam', 'pada', 'bagi', 'oleh', 'melalui', 'terhadap', 'sebagai'}
SINGKATAN = {'UMKM', 'PSU', 'KB', 'KS', 'LLAJ', 'SDA', 'B3', 'IKM', 'TIK', 'SPBE', 'PHA', 'IPHA', 'KSP', 'USP', 'RSUD', 'BLUD', 'SDM', 'ASN', 'UPTD', 'PKK', 'BUMG'}
def judul(s):
    out = []
    for i, w in enumerate(s.split(' ')):
        inti = re.sub(r'[^A-Za-z0-9]', '', w)
        if w.startswith('(') or re.search(r'\d', w) or inti.upper() in SINGKATAN:
            out.append(w if w.startswith('(') else w.upper())
        elif i > 0 and w.lower() in KECIL:
            out.append(w.lower())
        else:
            out.append(w[:1].upper() + w[1:].lower())
    return ' '.join(out)
def nama_program(v13):
    k = n(v13)
    if k in nama_krs:
        return nama_krs[k]
    for kk, p in nama_krs.items():
        if len(k) > 18 and (kk.startswith(k) or k.startswith(kk)):
            return p
    # nomenklatur program: beda tipis dengan nama KRS (mis. "(IPHA)", "Berbahaya Beracun") ikut nama KRS
    best = max(nama_krs, key=lambda kk: difflib.SequenceMatcher(a=k, b=kk).ratio())
    if difflib.SequenceMatcher(a=k, b=best).ratio() >= 0.93:
        return nama_krs[best]
    return judul(sambung(v13))

# ---------------------------------------------------------------- indikator program dari Tabel 4.1
prog41 = json.load(open(os.path.join(D, 'sumber', 'v13_t41.json'), encoding='utf-8'))
per_pd = collections.defaultdict(list)
for p in prog41:
    per_pd[kanon(p['pd']) or kanon(re.sub(r'\s+', ' ', p['pd']))].append(p)
def cari41(nama, pd):
    k = n(nama)
    for p in per_pd.get(pd, []):
        if n(p['program']) == k:
            return p
    pref = [p for p in per_pd.get(pd, []) if len(n(p['program'])) >= 18 and (k.startswith(n(p['program'])) or n(p['program']).startswith(k))]
    return pref[0] if len(pref) == 1 else None

# indikator program: ikuti penulisan KRS bila sama (setelah dinormalkan)
ik_krs = {}
for r in APP['krs_pemda']:
    for nm in (r.get('IK PROGRAM') or '').split('\n'):
        if nm.strip():
            ik_krs.setdefault(n(nm), nm.strip())
def nama_ik(v):
    return ik_krs.get(n(v), sambung(v))

def baris_program(p41, opd):
    """Baris indikator program (nama, baseline, target akhir, satuan) dari Tabel 4.1; kosong bila tidak ada."""
    if not p41 or not p41['indikator']:
        return [dict.fromkeys(['IK PROGRAM', 'BASELINE IK PROGRAM', 'TARGET IK PROGRAM', 'SATUAN IK PROGRAM'])]
    out, lihat = [], set()
    for i in p41['indikator']:
        k = n(i['nama'])
        if k in lihat:
            continue
        lihat.add(k)
        target = i.get('akhir') or (i['t'][-1] if i.get('t') else '')
        out.append({'IK PROGRAM': nama_ik(i['nama']), 'BASELINE IK PROGRAM': nilai(i['awal']) or None,
                    'TARGET IK PROGRAM': nilai(target) or None, 'SATUAN IK PROGRAM': sambung(i['satuan']) or None})
    return out

# ---------------------------------------------------------------- susun baris
t35 = json.load(open(os.path.join(D, 'sumber', 'v13_t35.json'), encoding='utf-8'))
baris, prioritas = [], set()
for e in t35:
    ks = e['sasaran']; kt = SASARAN[ks]['tujuan']
    bt, bs = blok(TUJUAN[kt]['ind']), blok(SASARAN[ks]['ind'])
    p41 = cari41(e['program'], e['opd'])
    prioritas.add((n(p41['program']) if p41 else n(e['program']), e['opd']))
    for ik in baris_program(p41, e['opd']):
        baris.append({
            'VISI': VISI, 'MISI': MISI[kt.split('.')[0]], 'TUJUAN RPJMD': teks_tujuan(kt),
            'IK TUJUAN RPJMD': per_baris(bt['IK']), 'BASELINE IK TUJUAN RPJMD': bt['BASELINE'], 'TARGET IK TUJUAN RPJMD': bt['TARGET'],
            'SATUAN IK TUJUAN RPJMD': bt['SATUAN'], 'OPD IK TUJUAN RPJMD': bt['OPD'],
            'SASARAN RPJMD': teks_sasaran(ks),
            'IK SASARAN RPJMD': per_baris(bs['IK']), 'BASELINE IK SASARAN RPJMD': bs['BASELINE'], 'TARGET IK SASARAN RPJMD': bs['TARGET'],
            'SATUAN IK SASARAN RPJMD': bs['SATUAN'], 'OPD IK SASARAN RPJMD': bs['OPD'],
            'PERIODE PENILAIAN': '2025-2029',
            'PROGRAM PRIORITAS': nama_program(e['program']),
            'OUTCOME PROGRAM PRIORITAS': sambung(e['outcome']) or None,
            **ik, 'OPD IK PROGRAM': None, 'OPD PENANGGUNGJAWAB PROGRAM': e['opd'],
            '_sasaran': ks, '_hal': e['hal'],
        })
non = 0
for p in prog41:
    opd = kanon(p['pd']) or kanon(re.sub(r'\s+', ' ', p['pd']))
    if (n(p['program']), opd) in prioritas:
        continue
    for ik in baris_program(p, opd):
        baris.append({k: None for k in ('VISI', 'MISI', 'TUJUAN RPJMD', 'IK TUJUAN RPJMD', 'BASELINE IK TUJUAN RPJMD', 'TARGET IK TUJUAN RPJMD',
                                         'SATUAN IK TUJUAN RPJMD', 'OPD IK TUJUAN RPJMD', 'SASARAN RPJMD', 'IK SASARAN RPJMD',
                                         'BASELINE IK SASARAN RPJMD', 'TARGET IK SASARAN RPJMD', 'SATUAN IK SASARAN RPJMD', 'OPD IK SASARAN RPJMD')}
                     | {'PERIODE PENILAIAN': '2025-2029', 'PROGRAM PRIORITAS': nama_program(p['program']),
                        'OUTCOME PROGRAM PRIORITAS': sambung(p.get('outcome') or '') or None, **ik, 'OPD IK PROGRAM': None,
                        'OPD PENANGGUNGJAWAB PROGRAM': opd, '_sasaran': None, '_hal': p['hal']})
        non += 1

# ---------------------------------------------------------------- peta teks sasaran lama -> baru
peta = {}
for r in APP['krs_pemda']:
    s = (r.get('SASARAN RPJMD') or '').strip()
    if s:
        k = kode_sasaran(s)
        peta[s] = teks_sasaran(k)
json.dump(baris, open(os.path.join(D, 'sumber', 'krs_1a_v13.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=0)
json.dump(peta, open(os.path.join(D, 'sumber', 'peta_sasaran_v13.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print('baris target:', len(baris), '| prioritas:', len(baris) - non, '| non-prioritas:', non)
print('program prioritas (program,OPD):', len(prioritas), '| tanpa indikator 4.1:', sum(1 for b in baris if b['IK PROGRAM'] is None))
print('peta sasaran:', len(peta), '| berubah:', sum(1 for a, b in peta.items() if a != b))
susp = sorted({w for b in baris for c in ('IK PROGRAM', 'OUTCOME PROGRAM PRIORITAS', 'PROGRAM PRIORITAS', 'IK TUJUAN RPJMD', 'IK SASARAN RPJMD')
               for w in re.findall(r'\b[A-Za-z]{3,}\s[a-z]{1,3}\b', b.get(c) or '') if not re.search(r'\s(dan|di|ke|yang|per|dan|dll|atau|bagi|oleh|non|sub)$', w)})
print('kemungkinan kata terbelah tersisa:', susp[:40])

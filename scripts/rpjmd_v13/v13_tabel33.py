"""Urai Tabel 3.3 (Cascading RPJM) RPJMD versi final V13 -> indikator tujuan dan indikator sasaran.
Halaman 311-317 adalah salinan persis 318-324, jadi hanya 318-330 yang dipakai. Teks lengkap tujuan dan
sasaran beserta kodenya diambil dari Tabel 3.1 (sumber/strategi.json). Keluaran: sumber/v13_t33.json"""
import json, os, re, sys, collections
sys.stdout.reconfigure(encoding='utf-8')
S = os.path.join(os.path.dirname(os.path.abspath(__file__)), 'sumber')
rows = [r for r in json.load(open(os.path.join(S, 'tabel_v13.json'), encoding='utf-8'))['t33_cascading'] if 318 <= r[0] <= 330]

def bersih(s):
    return re.sub(r'\s+', ' ', (s or '').replace('\n', ' ')).strip()

def lepas_awalan(r):
    """Baris pertama tiap halaman: nomor kolom 1..16 menempel di depan isi sel ("1 2.3.1", "4 Proporsi ...")."""
    sel = r[1:]
    if sel and re.match(r'^1(\s|$)', sel[0]) and len(sel) > 4 and re.match(r'^4(\s|$)', sel[3]) and re.match(r'^5(\s|$)', sel[4]):
        sel = [re.sub(rf'^{k}(\s+|$)', '', c, count=1) for k, c in enumerate(sel, start=1)]
    return [r[0]] + sel

# teks lengkap dari Tabel 3.1
st = json.load(open(os.path.join(S, 'strategi.json'), encoding='utf-8'))
TEKS_T, TEKS_S, INDUK = {}, {}, {}
for x in st:
    kt, tt = x['tujuan'].split(' ', 1)
    TEKS_T[kt] = tt
    m = re.match(r'^(\d+\.\d+\.\d+)\s+(.*)$', x['sasaran'])
    if m:
        TEKS_S[m.group(1)] = m.group(2)
        INDUK[m.group(1)] = kt
TEKS_S['6.1.2'] = 'Optimalnya Peran Kelembagaan dan Meningkatnya Kolaborasi Pengembangan Kebudayaan'

ind_t, ind_s = collections.defaultdict(list), collections.defaultdict(list)
kode_t = kode_s = None
for r in rows:
    r = lepas_awalan([r[0]] + [bersih(c) for c in r[1:]])
    kode, ind, sat, awal = r[1], r[4], r[5], r[6]
    target, akhir, pd, f_t, f_s = r[7:13], r[13], r[14], r[15], r[16]
    if r[1:5] == ['1', '2', '3', '4'] or kode.upper().startswith(('VISI', 'MISI')) or ind.upper() == 'INDIKATOR' or target[0] == '2025':
        continue
    if re.fullmatch(r'\d+\.\d+', kode):
        kode_t, kode_s = kode, None
    elif re.fullmatch(r'\d+\.\d+\.\d+', kode):
        kode_s = kode
        kode_t = INDUK.get(kode, kode_t)
    if not ind:
        continue
    rec = {'nama': ind, 'satuan': re.sub(r'(\w)\s(\w)$', r'\1\2', sat) if re.search(r'\w \w$', sat) and len(sat) <= 12 else sat,
           'awal': awal, 't': target, 'akhir': akhir, 'pd': pd, 'f_t': f_t, 'f_s': f_s, 'hal': r[0]}
    tingkat_sasaran = f_s == '√' or (f_t != '√' and kode_s is not None)
    if tingkat_sasaran and kode_s:
        ind_s[kode_s].append(rec)
    else:
        ind_t[kode_t].append(rec)

out = {'tujuan': [{'kode': k, 'teks': TEKS_T[k], 'ind': ind_t.get(k, [])} for k in TEKS_T],
       'sasaran': [{'kode': k, 'tujuan': INDUK.get(k), 'teks': TEKS_S[k], 'ind': ind_s.get(k, [])} for k in TEKS_S]}
json.dump(out, open(os.path.join(S, 'v13_t33.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print('tujuan:', len(out['tujuan']), '| sasaran:', len(out['sasaran']), '| indikator tujuan:', sum(len(t['ind']) for t in out['tujuan']),
      '| indikator sasaran:', sum(len(s['ind']) for s in out['sasaran']))
print('tujuan tanpa indikator:', [t['kode'] for t in out['tujuan'] if not t['ind']])
print('sasaran tanpa indikator:', [s['kode'] for s in out['sasaran'] if not s['ind']])
print('kode di tabel tanpa teks:', sorted(set(ind_t) - set(TEKS_T)), sorted(set(ind_s) - set(TEKS_S)))
aneh = [(i['hal'], i['nama'][:40], i['f_t'], i['f_s']) for g in list(ind_t.values()) + list(ind_s.values()) for i in g if i['f_t'] != '√' and i['f_s'] != '√']
print('indikator tanpa penanda tingkat:', aneh)

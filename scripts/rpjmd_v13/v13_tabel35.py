"""Urai Tabel 3.5 (Cascading Program Prioritas) RPJMD versi final V13 -> program prioritas per sasaran
beserta outcome dan perangkat daerah. Keluaran: sumber/v13_t35.json"""
import json, os, re, sys, collections
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from selaras_umum import S, kanon, SASARAN
sys.stdout.reconfigure(encoding='utf-8')
rows = json.load(open(os.path.join(S, 'tabel_v13.json'), encoding='utf-8'))['t35_prog_prioritas']

def bersih(s):
    return re.sub(r'\s+', ' ', (s or '').replace('\n', ' ')).strip()

kode_s = None
entri = []
for r in rows:
    c = [bersih(x) for x in r[1:]]
    if len(c) < 7:
        continue
    kode, tuj, sas, ind, prog, outc, pd = c[:7]
    if kode.upper().startswith(('VISI', 'MISI')) or ind.upper() == 'INDIKATOR' or c[:3] == ['1', '2', '3']:
        continue
    if re.fullmatch(r'\d+\.\d+\.\d+', kode):
        kode_s = kode
    elif re.fullmatch(r'\d+\.\d+', kode):
        kode_s = None          # baris tujuan; program di bawahnya menunggu sasaran
    if prog:
        if prog.upper().startswith('PROGRAM') or not entri:
            entri.append({'sasaran': kode_s, 'program': prog, 'outcome': outc, 'pd': pd, 'hal': r[0]})
        else:   # potongan nama program/outcome/OPD yang membungkus ke baris berikutnya
            e = entri[-1]
            e['program'] += ' ' + prog
            if outc: e['outcome'] = (e['outcome'] + ' ' + outc).strip()
            if pd: e['pd'] = (e['pd'] + ' ' + pd).strip()
    elif entri and not ind and (outc or pd) and entri[-1]['hal'] == r[0]:
        e = entri[-1]
        if outc: e['outcome'] = (e['outcome'] + ' ' + outc).strip()
        if pd: e['pd'] = (e['pd'] + ' ' + pd).strip()

for e in entri:
    e['opd'] = kanon(e['pd'])
json.dump(entri, open(os.path.join(S, 'v13_t35.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
per = collections.Counter(e['sasaran'] for e in entri)
print('entri program prioritas:', len(entri), '| program unik:', len({e['program'].upper() for e in entri}),
      '| sasaran berprogram:', len([k for k in per if k]), 'dari', len(SASARAN))
print('tanpa sasaran:', per.get(None, 0), '| OPD tak dikenali:', sorted({e['pd'] for e in entri if not e['opd']})[:10])
print('sasaran tanpa program:', [k for k in SASARAN if k not in per])
for e in entri[:8]:
    print(' ', e['sasaran'], e['program'][:60], '|', e['outcome'][:40], '|', e['opd'])

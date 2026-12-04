"""Urai Tabel 4.1 (Program Perangkat Daerah) RPJMD versi final V13 menjadi rekaman program:
program, outcome, perangkat daerah, pagu 2026-2030, jumlah, dan indikator (nama, satuan, awal, target 2026-2030, akhir).
Potongan nama indikator yang terbelah baris digabung; sel jumlah yang kosong diisi penjumlahan lima tahun.
Masukan: baris tabel hasil ekstrak (sumber/tabel_v13.json, kunci t41_program_pd). Keluaran: sumber/v13_t41.json"""
import json, os, re, sys
sys.stdout.reconfigure(encoding='utf-8')
D = os.path.dirname(os.path.abspath(__file__))
rows = json.load(open(os.path.join(D, 'sumber', 'tabel_v13.json'), encoding='utf-8'))['t41_program_pd']

def bersih(s):
    return re.sub(r'\s+', ' ', (s or '').replace('\n', ' ')).strip()

def rp(s):
    s = bersih(s).replace(' ', '')
    return float(s.replace('.', '')) if re.fullmatch(r'\d{1,3}(\.\d{3})+', s) else None

def nama_pd(s):
    return re.sub(r'\s+', ' ', re.sub(r'^[\d.\s]+', '', s or '')).strip()

KEPALA = re.compile(r'(?i)^(target|pagu|urusan|outcome|indikator program|satuan|kondisi)')
program, pd_aktif = [], ''
for r in rows:
    c = [bersih(x) for x in r[1:]]
    if len(c) < 18 or c[:5] == ['1', '2', '3', '4', '5'] or KEPALA.match(c[0]) or KEPALA.match(c[5]):
        continue
    nama, outc, ind, sat, awal = c[0], c[1], c[2], c[3], c[4]
    t = [c[5], c[7], c[9], c[11], c[13]]
    p = [c[6], c[8], c[10], c[12], c[14]]
    t_akhir, p_akhir, pd = c[15], c[16], c[17]
    if pd:
        pd_aktif = nama_pd(pd)
    if nama and 'PROGRAM' in nama.upper():
        program.append({'hal': r[0], 'program': nama, 'outcome': outc, 'pd': pd_aktif,
                        'pagu': [rp(x) for x in p], 'pagu_total': rp(p_akhir), 'indikator': []})
    elif nama and program and not ind and not any(t):
        program[-1]['program'] += ' ' + nama          # nama program membungkus ke baris berikutnya
        if outc:
            program[-1]['outcome'] = (program[-1]['outcome'] + ' ' + outc).strip()
        continue
    if not ind or not program:
        continue
    if not sat and not awal and not any(t) and program[-1]['indikator']:
        program[-1]['indikator'][-1]['nama'] += ' ' + ind   # potongan nama indikator
        continue
    program[-1]['indikator'].append({'nama': ind, 'satuan': sat, 'awal': awal, 't': t, 'akhir': t_akhir})
    if all(v is None for v in program[-1]['pagu']) and any(rp(x) for x in p):
        program[-1]['pagu'] = [rp(x) for x in p]
        program[-1]['pagu_total'] = rp(p_akhir)
for x in program:
    if not x['pagu_total']:
        x['pagu_total'] = sum(v or 0 for v in x['pagu'])

json.dump(program, open(os.path.join(D, 'sumber', 'v13_t41.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=0)
ind = [i for x in program for i in x['indikator']]
na = sum(1 for i in ind if i['awal'] in ('N/A', '-', ''))
tahun = [round(sum((x['pagu'][k] or 0) for x in program) / 1e9, 2) for k in range(5)]
print(f'program {len(program)} | indikator {len(ind)} | N/A {na} | pagu/tahun {tahun} | jumlah {round(sum(x["pagu_total"] for x in program) / 1e9, 2)}')

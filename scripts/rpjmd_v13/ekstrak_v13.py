"""Ekstrak tabel RPJMD versi final V13 yang dipakai penyusunan 1a KRS Pemda.

Pemakaian (dari akar repo):
    python -I scripts/rpjmd_v13/ekstrak_v13.py "<RPJMD Aceh Barat 2025-2029 V13.pdf>"

Keluaran di scripts/rpjmd_v13/sumber/ (tidak masuk repo):
  tabel_v13.json  baris tabel per kunci, tiap baris = [halaman, sel1, sel2, ...]:
                    t33_cascading       Tabel 3.3 Cascading RPJM, hlm 311-330
                    t35_prog_prioritas  Tabel 3.5 Cascading Program Prioritas, hlm 332-350
                    t41_program_pd      Tabel 4.1 Program Perangkat Daerah, hlm 630-705
  strategi.json   Tabel 3.1 (hlm 304-310): misi, tujuan, sasaran (dengan kodenya), strategi

Semua tabel dibaca PyMuPDF find_tables(strategy='lines_strict'); spasi dan patahan baris di
dalam sel diringkas menjadi satu spasi. Nomor halaman mengikuti berkas V13 yang ditetapkan
pemilik sebagai versi final pada 4 Desember 2026.
"""
import json
import os
import re
import sys

import fitz

D = os.path.dirname(os.path.abspath(__file__))
S = os.path.join(D, 'sumber')
os.makedirs(S, exist_ok=True)
sys.stdout.reconfigure(encoding='utf-8')


def norm(s):
    s = '' if s is None else str(s)
    return re.sub(r'\s+', ' ', s.replace('\n', ' ')).strip()


def ambil(dok, awal, akhir):
    """Baris semua tabel di halaman awal..akhir (1-indeks, inklusif)."""
    baris = []
    for i in range(awal - 1, akhir):
        for t in dok[i].find_tables(strategy='lines_strict').tables:
            for r in t.extract():
                sel = [norm(c) for c in r]
                if any(sel):
                    baris.append([i + 1] + sel)
    return baris


dok = fitz.open(sys.argv[1])

tabel = {
    't33_cascading': ambil(dok, 311, 330),
    't35_prog_prioritas': ambil(dok, 332, 350),
    't41_program_pd': ambil(dok, 630, 705),
}
json.dump(tabel, open(os.path.join(S, 'tabel_v13.json'), 'w', encoding='utf-8'), ensure_ascii=False)

# Tabel 3.1: kolom misi, kode+teks tujuan, kode+teks sasaran, strategi. Sel kosong berarti
# masih melanjutkan misi/tujuan/sasaran baris sebelumnya.
strategi, misi, tujuan, sasaran = [], '', '', ''
for r in ambil(dok, 304, 310):
    c = r[1:] + [''] * 10
    if c[0] == 'MISI' or c[0].startswith('VISI'):
        continue
    if c[1]:
        misi = c[1]
    if c[3]:
        tujuan = (c[2] + ' ' + c[3]).strip()
    if c[5]:
        sasaran = (c[4] + ' ' + c[5]).strip()
    if c[7]:
        strategi.append({'misi': misi, 'tujuan': tujuan, 'sasaran': sasaran, 'strategi': c[7]})
json.dump(strategi, open(os.path.join(S, 'strategi.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=0)

print('baris tabel:', {k: len(v) for k, v in tabel.items()})
print('strategi:', len(strategi), '| tujuan:', len({x['tujuan'] for x in strategi}),
      '| sasaran:', len({x['sasaran'] for x in strategi}))

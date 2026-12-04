"""Tulis berkas data PHP untuk repo dari baris target 1a (sumber/krs_1a_v13.json) dan peta sasaran.
Pemakaian: python -I tulis_php.py [folder keluaran; bawaan database/seeders/data di repo ini]"""
import json, os, sys
sys.stdout.reconfigure(encoding='utf-8')
D = os.path.dirname(os.path.abspath(__file__))
OUT = sys.argv[1] if len(sys.argv) > 1 else os.path.join(D, '..', '..', 'database', 'seeders', 'data')

KOLOM = ['VISI', 'MISI', 'TUJUAN RPJMD', 'IK TUJUAN RPJMD', 'BASELINE IK TUJUAN RPJMD', 'TARGET IK TUJUAN RPJMD',
         'SATUAN IK TUJUAN RPJMD', 'OPD IK TUJUAN RPJMD', 'SASARAN RPJMD', 'IK SASARAN RPJMD', 'BASELINE IK SASARAN RPJMD',
         'TARGET IK SASARAN RPJMD', 'SATUAN IK SASARAN RPJMD', 'PERIODE PENILAIAN', 'OPD IK SASARAN RPJMD', 'PROGRAM PRIORITAS',
         'OUTCOME PROGRAM PRIORITAS', 'IK PROGRAM', 'BASELINE IK PROGRAM', 'TARGET IK PROGRAM', 'SATUAN IK PROGRAM',
         'OPD IK PROGRAM', 'OPD PENANGGUNGJAWAB PROGRAM']

def php(s):
    return "'" + s.replace('\\', '\\\\').replace("'", "\\'") + "'"

KEPALA_1A = """<?php

/**
 * Isi lengkap 1a KRS Pemda, diturunkan dari RPJMD Kabupaten Aceh Barat
 * 2025-2029 VERSI FINAL (versi 13), ditegaskan pemilik pada 4 Desember 2026:
 *
 *   Tabel 3.1/3.3  Tujuan, Sasaran, dan indikatornya. Target = tahun 2029.
 *   Tabel 3.5      Program Prioritas per Sasaran, outcome, perangkat daerah.
 *   Tabel 4.1      Indikator program (target = kondisi akhir RPJM 2030) dan
 *                  program non-prioritas, yaitu program 4.1 yang tidak ada di
 *                  3.5, dengan Sasaran dikosongkan.
 *
 * Satu baris = satu pasangan indikator program dan perangkat daerah. Program
 * prioritas yang menurunkan beberapa Sasaran menempati baris di tiap Sasaran.
 *
 * Teks Tujuan dan Sasaran mengikuti V13 apa adanya (ejaan mayoritas pada
 * Tabel 3.1, 3.3, dan 3.5, termasuk salah ketik naskah seperti "Kehdupan").
 * Nama program mengikuti nomenklatur yang sudah dipakai 1a dan KRS PD bila V13
 * hanya berbeda tipis, supaya penggolongan prioritas tetap tersambung.
 *
 * DIHASILKAN oleh scripts/rpjmd_v13 dari naskah V13 (naskahnya tidak ikut ke
 * repo). Jangan disunting dengan tangan: perbaiki lewat aplikasi atau ulangi
 * penyusunannya, lalu hasilkan ulang berkas ini. Penyelarasan basis data yang
 * sudah berjalan dilakukan migrasi 2026_12_04_000001.
 *
 * @return array<int, array<string, string>>
 */

return [
"""

baris = json.load(open(os.path.join(D, 'sumber', 'krs_1a_v13.json'), encoding='utf-8'))
out = [KEPALA_1A]
for i, b in enumerate(baris):
    out.append(f'    {i} => [\n')
    for k in KOLOM:
        v = b.get(k)
        if v is None or str(v).strip() == '':
            continue
        out.append(f'        {php(k)} => {php(str(v))},\n')
    out.append('    ],\n')
out.append('];\n')
open(os.path.join(OUT, 'krs_pemda_rpjmd.php'), 'w', encoding='utf-8', newline='\n').write(''.join(out))

peta = json.load(open(os.path.join(D, 'sumber', 'peta_sasaran_v13.json'), encoding='utf-8'))
p = ["<?php\n\n/**\n * Teks Sasaran RPJMD lama (1a KRS Pemda sebelum 4 Desember 2026, mengikuti berkas\n"
     " * versi 11) -> teks RPJMD versi final V13. Dipakai migrasi 2026_12_04_000001 untuk\n"
     " * mengganti rujukan di tbl_krs_pemda, tbl_irs_pemda, tbl_krs_pd, dan PKPT.\n"
     " * \"Meningkatkan Pemahaman Masyarakat\" adalah simpul pecah (terpotong) dari 3.1.2.\n *\n"
     " * @return array<string, string>\n */\n\nreturn [\n"]
for a, b in sorted(peta.items()):
    p.append(f'    {php(a)} => {php(b)},\n')
p.append('];\n')
open(os.path.join(OUT, 'rpjmd_v13_peta_sasaran.php'), 'w', encoding='utf-8', newline='\n').write(''.join(p))
print('ditulis:', len(baris), 'baris 1a dan', len(peta), 'entri peta sasaran')

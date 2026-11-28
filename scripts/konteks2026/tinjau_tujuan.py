"""Cetak ringkas hasil tabel tujuan/sasaran Renstra per OPD untuk ditinjau.

    python -I tinjau_tujuan.py [awal] [akhir]     -> OPD urutan ke-awal..akhir (berkas Renstra)
"""
import json
import os
import sys

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from umum import F_KERJA, F_RENSTRA, berkas_per_opd, kunci  # noqa: E402

a = int(sys.argv[1]) if len(sys.argv) > 1 else 0
b = int(sys.argv[2]) if len(sys.argv) > 2 else 999
for n, opd in enumerate(berkas_per_opd(F_RENSTRA)):
    if not (a <= n <= b):
        continue
    p = os.path.join(F_KERJA, "renstra", kunci(opd) + ".tujuan.json")
    e = json.load(open(p, encoding="utf-8")) if os.path.exists(p) else []
    print(f"## {n} {opd} ({len(e)} indikator)")
    lalu = (None, None)
    for x in e:
        if (x["tujuan"], x["sasaran"]) != lalu:
            print(f"  T: {x['tujuan'][:110]}" if x["tujuan"] != lalu[0] else "", end="\n" if x["tujuan"] != lalu[0] else "")
            if x["sasaran"]:
                print(f"    S: {x['sasaran'][:106]}")
            lalu = (x["tujuan"], x["sasaran"])
        print(f"      - [{x['tingkat'][0]}] {x['indikator'][:80]} | awal {x['awal'][:10]} | 2029 {x['target_2029'][:12]} {x['satuan'][:14]} (h{x['hal']})")

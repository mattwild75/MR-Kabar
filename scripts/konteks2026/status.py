"""Ringkasan kemajuan: per OPD, sumber Renstra (manual/otomatis) dan P-Renja (baris & target)."""
import json
import os
import sys

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from umum import F_KERJA, F_PRENJA, F_RENSTRA, berkas_per_opd, kunci  # noqa: E402

sys.stdout.reconfigure(encoding="utf-8")
rs = berkas_per_opd(F_RENSTRA)
pr = berkas_per_opd(F_PRENJA)
semua = sorted(set(rs) | set(pr))
n_man = n_oto = n_pr_ok = n_pr_lemah = 0
for o in semua:
    man = os.path.exists(os.path.join(F_KERJA, "renstra_manual", o + ".json"))
    p = os.path.join(F_KERJA, "renstra", kunci(o) + ".tujuan.json")
    oto = len(json.load(open(p, encoding="utf-8"))) if os.path.exists(p) else 0
    r = "manual" if man else (f"otomatis({oto})" if oto else ("-" if o not in rs else "KOSONG"))
    n_man += man
    n_oto += (not man and oto > 0)
    q = os.path.join(F_KERJA, "prenja", kunci(o) + ".json")
    if o not in pr:
        s = "tidak ada berkas"
    elif not os.path.exists(q):
        s = "BELUM diurai"
    else:
        d = json.load(open(q, encoding="utf-8"))
        b = d["baris"] if isinstance(d, dict) else d
        sub = [x for x in b if x.get("tingkat") == "subkegiatan"]
        tg = [x for x in sub if (x.get("target") or "").strip()]
        s = f"sub {len(sub)} bertarget {len(tg)}"
        ok = len(sub) >= 5 and len(tg) >= 0.6 * len(sub)
        n_pr_ok += ok
        n_pr_lemah += (not ok)
        s += "" if ok else "  <-- lemah"
    print(f"{o[:58]:<58} | {r:<13} | {s}")
print(f"\nRenstra: berkas {len(rs)}; manual {n_man}; otomatis {n_oto}")
print(f"P-Renja: berkas {len(pr)}; baik {n_pr_ok}; lemah/belum {len(pr) - n_pr_ok}")

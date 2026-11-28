"""Lembar kontak frame uji: python kontak.py t1 t2 ... -> uji/kontak.jpg (3 kolom)."""
import sys
from PIL import Image
ts = [float(x) for x in sys.argv[1:]]
ims = [Image.open(f"uji/t_{t:07.2f}.jpg").resize((640, 360)) for t in ts]
k = 3 if len(ims) > 4 else 2
if k == 2:
    ims = [Image.open(f"uji/t_{t:07.2f}.jpg").resize((960, 540)) for t in ts]
w, h = ims[0].size
c = Image.new("RGB", (w * k, h * ((len(ims) + k - 1) // k)), "white")
for i, im in enumerate(ims):
    c.paste(im, ((i % k) * w, (i // k) * h))
c.save("uji/kontak.jpg", quality=85)

# Video edukasi Lapor Dugaan Kecurangan v3 — "Bunyikan Lonceng" (animasi paper cut)

Pengganti utuh v2 (29 November 2026), dibuat dengan ketentuan yang sama dengan
video edukasi utama v7 "Berlayar dengan Peta Risiko": animasi paper cut,
tokoh bermulut A-I-U-E-O, foto asli, tema pelabuhan dan pelayaran, suara
sintetis dengan rasa, jeda, dan tekanan kata, logo resmi
`public/img/MRKabar-lengkap.png`, dan semua teks muat di wadahnya. Durasi
14:08, 111 kalimat, 11 bab. Berkas di `public/video/` tetap bernama sama
(`video-edukasi-kecurangan*.mp4`, `kecurangan-*.mp3`, `kecurangan-subtitle.vtt`,
`kecurangan-transkrip.txt`); daftar bab pemutar di
`resources/js/data/kecurangan-video-chapters.json`.

## Cerita

Tokohnya sama dengan v7 (Ardi, Gadis, Pak Syahbandar, Penjaga Mercusuar =
Inspektorat, Pak Udin = pelapor lewat QR, Si Badai = risiko), ditambah
**Si Tikus Bor**: tikus kapal bertopeng yang mengebor lambung dari dalam. Ia
tokoh simbol kecurangan, bukan gambaran orang sungguhan. Metaforanya dibawa
dari v2: badai = risiko (tanpa niat), lubang yang sengaja dibor = kecurangan
(ada niat), awak yang melihat lalu diam = bahaya terbesar, lonceng kapal =
laporan. Pembenaran pelaku dalam segitiga Cressey diucapkan Si Tikus sendiri.

Latar sengaja **tidak memuat bangunan nyata** yang dikenali (siluet Masjid
Agung Meulaboh dimatikan lewat `kotaMeulaboh(..., { masjid: false })`), dan
foto Commons yang dipakai tanpa orang: materi kecurangan tidak boleh
menyiratkan pelaku.

## Fakta (diperiksa ulang ke kode aplikasi 29 November 2026)

Sama dengan README v2, ditambah: nomor tiket berbentuk `FRA-2026-0001`
(berurut per tahun, `LaporanKecuranganController::nomorTiketBaru`), kode akses
8 karakter yang tampil sekali dan disimpan sebagai hash; kartu tiket di video
memakai nomor dan kode yang sama dengan tangkapan layar contoh. Tangkapan
layar ponsel (`aset/layar/p-*.png` + posisi elemen `p-*.json`) disalin dari
`../v2/shots` (diambil ulang dengan `../v2/ambil_ponsel.cjs`, hanya basis data
lokal) dan diperkecil ke lebar 786 px.

## Urutan build

```
python naskah.py            # lines.json, chapters_naskah.json (+ perkiraan durasi)
python suara.py             # audio/line_NNN.wav + .words.json (edge-tts, rasa/jeda/tekanan)
python bangun_timeline.py   # timeline.json + narasi_penuh.wav
node rakit.cjs lembar       # (opsional) uji/lembar_tokoh.png
node rakit.cjs asap         # uji galat seluruh film tiap 0,5 detik
node rakit.cjs periksa      # teks lewat wadah, terpotong layar, tertutup, kurang kontras
node rakit.cjs isyarat      # isyarat.json: bunyi, suasana, musik dari koreografi
python musik.py             # musik_latar.wav (FluidSynth + MuseScore General)
python build_sfx.py         # sfx_bus.wav (semua bunyi disintesis)
python mix_audio.py         # audio_final.mp3 + stem-*.mp3
bash render_semua.sh        # video_noaudio.mp4 (8 proses Chromium, ±40 menit; jalankan terlepas dari sesi)
python bangun_hasil.py      # subtitle.srt/.vtt, transkrip.txt, chapters.json
bash pasang.sh              # kemas MP4 lengkap + salin ke public/video
```

`node rakit.cjs uji 12.5 30` memotret frame tertentu ke `uji/`, dan
`python kontak.py 12.5 30 ...` menyusunnya menjadi satu lembar kontak.

## Isi folder

- `naskah.py` — naskah (babak, tokoh, rasa, kalimat bermarkah `/ // /// *kata*`),
  preset suara TOKOH (termasuk Si Tikus: nada dan formant dinaikkan lewat olah
  suara `tikus` di `suara.py`) dan RASA.
- `mesin/` — mesin animasi salinan v7 (`dasar.js`, `tokoh.js`, `set.js`,
  `set_tambahan.js`, `film.js`, `periksa_teks.js`, `template.html`) dengan
  tambahan v3: `tikus.js` (Si Tikus Bor), `bantu.js` (pembantu yang di v7
  tersebar di berkas adegan + ikon garis Lucide `ikonL`/`cakramIkon`),
  `set_kecurangan.js` (lonceng kapal, palka, tingkap, ponsel berisi tangkapan
  layar Lapor, kartu tiket, peti bukti, perisai, ruang kantor berpapan besar),
  dan `adegan_s01.js`..`adegan_s11.js`.
- `aset/` — huruf, foto, logo, ikon, tangkapan layar (tidak ikut repositori
  kecuali `foto/kredit.json`): huruf & foto disalin dari `../../v7/aset`, logo
  dari `public/img/MRKabar-lengkap.png`, ikon dari `../v2/ikon.json`.
- Musik dan SFX memakai `../../v6/midi.py`, `../../v6/build_sfx.py`, dan
  `../v2/build_sfx.py` (bor, semprot, tetes, ketuk, bisik, kunci, hapus,
  tambal); bunyi baru v3: dentang lonceng kapal dan cicit tikus.

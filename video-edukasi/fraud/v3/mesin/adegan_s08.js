// ═══════════════════════════════════════════════════════════════════════════
// BABAK 7 · Cara melapor di MR Kabar (dermaga sore, papan QR Lapor)
// ponsel besar berisi tangkapan layar ASLI halaman Lapor: kamera QR -> tab
// Dugaan Kecurangan -> tiga mode identitas -> lima pertanyaan -> keterangan
// tambahan -> lampiran -> tombol Lapor -> nomor tiket & kode akses.
// ═══════════════════════════════════════════════════════════════════════════
/** Kartu langkah bernomor (satu yang aktif tampil di panel kiri). */
function kartuLangkah(induk, x, y, w, no, judul, sub) {
  const g = el('g', {}, induk);
  const k = el('g', { filter: 'url(#b3)' }, g);
  const opsiS = { ukuran: 30, tebal: 700 };
  const bs = sub ? bungkus(sub, w - 60, opsiS) : [];
  const hgt = 150 + bs.length * 38;
  kertas(kotak(x, y, w, hgt, 12), '#fffdf5', k, { amp: 1 });
  kertas(oval(x + 70, y + 74, 46, 46, 30), '#c1121f', k, { amp: 0.5 });
  teks(k, x + 70, y + 98, String(no), { bebas: true, ukuran: 68, warna: '#fdf6e3', jangkar: 'middle' });
  const bj = bungkus(judul, w - 160, { bebas: true, ukuran: 50, spasi: 1 });
  bj.forEach((b, i) => teks(k, x + 136, y + 70 + (bj.length > 1 ? -18 : 6) + i * 48, b, { bebas: true, ukuran: 50, warna: '#1d3557', spasi: 1, muat: w - 160 }));
  bs.forEach((b, i) => teks(k, x + 32, y + 168 + i * 38, b, { ...opsiS, warna: '#475569', muat: w - 50 }));
  g._x = x + w / 2; g._y = y + hgt / 2;
  return g;
}

window.ADEGAN.s8 = (akar, info) => {
  const L = {
    baik: B('Baik. Sekarang'), pindai: B('Pindai kode QR'), tab: B('Pilih tab Dugaan'), mode: B('Terbuka: nama dan kontak'), cerita: B('Ceritakan kejadiannya'),
    tambah: B('Bila tahu, lengkapi'), lampir: B('Lampirkan bukti'), tekan: B('Lalu, saya tekan'), tiket: B('Layar menampilkan nomor tiket'),
  };
  const pg = panggungDermaga(akar, { langit: 'Sore', kapalX: 2400, kantorX: -640, matahari: { warna: '#f59e0b', dalam: '#fbbf24' } });
  const d = pg.lp[5];
  const gadis = boneka('gadis', d, { x: 130, y: 742 });
  const udin = boneka('udin', d, { x: 320, y: 742 });
  const syah = boneka('syahbandar', d, { x: 490, y: 742 });
  // papan QR Lapor di tiang
  const papanQR = el('g', { filter: 'url(#b2)' }, d);
  kertas(kotak(632, 560, 18, 190), '#6b4226', papanQR, { amp: 0.4 });
  kertas(kotak(546, 380, 190, 214, 6), '#fffdf5', papanQR, { amp: 0.8 });
  kertas(kotak(546, 380, 190, 44, 6), '#c1121f', papanQR, { amp: 0.4 });
  teks(papanQR, 641, 413, 'LAPOR', { bebas: true, ukuran: 34, warna: '#fdf6e3', jangkar: 'middle', spasi: 3 });
  kodeQR(papanQR, 585, 438, 112);
  teks(papanQR, 641, 583, 'MR KABAR', { bebas: true, ukuran: 24, warna: '#1d3557', jangkar: 'middle' });
  const LAYAR = ['p-awal', 'p-kecurangan', 'p-isi', 'p-tiket'];
  const ponsel = ponselLapor(d, 1330, 70, 470, LAYAR, { tinggi: 760 });
  // panel langkah
  const LANGKAH = [
    [1, 'PINDAI KODE QR LAPOR', 'Halaman Lapor langsung terbuka, tanpa membuat akun.'],
    [2, 'TAB DUGAAN KECURANGAN', 'Lalu tentukan identitas Anda.'],
    [3, 'PILIH IDENTITAS', ''],
    [4, 'LIMA PERTANYAAN', 'Hanya "Apa yang terjadi?" yang wajib diisi.'],
    [5, 'KETERANGAN TAMBAHAN', 'Bila tahu: Perangkat Daerah, tahapan, dugaan bentuk, perkiraan kerugian.'],
    [6, 'LAMPIRKAN BUKTI', 'Foto atau PDF, paling banyak lima berkas.'],
    [7, 'LAPOR DUGAAN KECURANGAN', 'Tekan tombolnya di bagian bawah formulir.'],
    [8, 'CATAT TIKET & KODE AKSES', ''],
  ];
  const kartuL = LANGKAH.map(([no, j, s]) => kartuLangkah(d, 720, 120, 560, no, j, s));
  const MODE = [['eye', 'TERBUKA', 'nama dan kontak tersimpan', '#2a9d8f'], ['eye-off', 'ANONIM, BISA DIHUBUNGI', 'nama tidak disimpan; kontak hanya terbaca penindaklanjut', '#1f4ea3'],
    ['user-x', 'ANONIM PENUH', 'nama dan kontak tidak disimpan', '#6a2c70']];
  const mode = MODE.map(([ik, j, s, w], i) => {
    const g = el('g', {}, d);
    cakramIkon(g, 770, 330 + i * 160, ik, w, 46);
    labelPapan(g, 830, 280 + i * 160, j, s, { lebar: 450, aksen: w, ukuran: 40, ukuranSub: 25, tinggiDasar: 96, ySub: 80 });
    g._x = 1000; g._y = 330 + i * 160;
    return g;
  });
  const tiket = kartuTiket(d, 720, 300, { lebar: 560 });
  const stSekali = stempel(d, 1000, 640, 'KODE AKSES HANYA MUNCUL SEKALI', { ukuran: 40 });

  // ── waktu
  const tKamera = L.pindai.start - 0.1, tHalaman = W(L.pindai, 'Halaman');
  const tKetukTab = W(L.tab, 'Dugaan') - 0.2, tTabPindah = tKetukTab + 0.5, tIdent = W(L.tab, 'identitas');
  const tM = [W(L.mode, 'Terbuka'), W(L.mode, 'Anonim'), W(L.mode, 'Anonim', 1)];
  const tCerita = L.cerita.start, tWajib = W(L.cerita, 'pertama');
  const tTambah = W(L.tambah, 'keterangan'), tT = [W(L.tambah, 'Perangkat'), W(L.tambah, 'tahapan'), W(L.tambah, 'dugaan'), W(L.tambah, 'perkiraan')];
  const tLampir = L.lampir.start, tTekan = W(L.tekan, 'Lapor'), tTiket = L.tiket.start, tSekali = W(L.tiket, 'sekali');
  // langkah aktif: [kartu, mulai]
  const JADWAL = [[0, tKamera], [1, L.tab.start], [2, tIdent], [3, tCerita], [4, L.tambah.start], [5, tLampir], [6, L.tekan.start], [7, tTiket]];
  bunyi(tKamera, 'desir', 0.5); bunyi(tKamera + 1.4, 'klik', 0.6); bunyi(tHalaman, 'whoosh', 0.4);
  bunyi(tKetukTab, 'ketuk', 0.7); tM.forEach((x) => bunyi(x, 'ketuk', 0.5));
  bunyi(tCerita + 0.3, 'whoosh', 0.3); bunyi(tWajib, 'pop', 0.5); tT.forEach((x) => bunyi(x, 'tik', 0.4));
  bunyi(tLampir + 0.2, 'whoosh', 0.3); bunyi(tTekan, 'ketuk', 0.8); bunyi(tTekan + 0.6, 'ping', 0.6);
  bunyi(tTiket, 'kertas', 0.6); bunyi(tSekali, 'stempel', 0.8);
  JADWAL.forEach(([, x]) => bunyi(x + 0.05, 'pop', 0.35));
  suasana(info.start, { ombak: 0.4, camar: 0.4, angin: 0.15 });

  return (t) => {
    const tq = tStop(t), l = langkahDari(t);
    pg.perbarui(t, kunciKamera(t, [[info.start, bidik(700, 520, 1.06)], [L.baik.end, bidik(700, 520, 1.06)], [tKamera + 0.3, bidik(1080, 500, 1.0)], [info.end, bidik(1080, 500, 1.0)]]));
    // langkah aktif
    JADWAL.forEach(([i, t0], k) => { const t1 = k < JADWAL.length - 1 ? JADWAL[k + 1][1] : 1e9; lenting(kartuL[i], tq, t0, t1 - 0.3, l, 1 + i); });
    // pengganti panel: mode identitas, tiket
    mode.forEach((g, i) => lenting(g, tq, tM[i], tCerita - 0.3, l, 20 + i));
    lenting(tiket, tq, W(L.tiket, 'tiket') - 0.1, 1e9, l, 30);
    tiket._x = 1000; tiket._y = 425;
    aturStempel(stSekali, tq, tSekali, -4);
    // isi ponsel
    const uP = hidup(tq, tKamera - 0.2, 1e9, 0.4);
    tampil(ponsel, uP > 0.001);
    if (uP > 0.001) atur(ponsel, `translate(${ponsel._x} ${ponsel._y}) scale(${f2(uP)}) translate(${-ponsel._x} ${-ponsel._y})`);
    const gl = (nama, kunci, pusat) => ponsel.gulirKe(nama, kunci, pusat);
    let a;
    if (tq < tHalaman) a = { layar: 'kamera', pindai: (tq - tKamera) * 0.8 };
    else if (tq < tTabPindah) a = { layar: 'p-awal', gulir: 0, ketuk: { kunci: 'tab_kecurangan', u: P(tq, tKetukTab, 0.4) } };
    else if (tq < tCerita + 0.3) {
      const g0 = lerp(0, gl('p-kecurangan', 'mode_kontak', 0.45), E.inout(P(tq, tIdent - 0.2, 1.0)));
      const so = tq < tIdent ? 'tab_kecurangan' : tq < tM[0] ? null : tq < tM[1] ? 'mode_terbuka' : tq < tM[2] ? 'mode_kontak' : 'mode_penuh';
      a = { layar: 'p-kecurangan', gulir: g0, sorot: so };
    } else if (tq < tLampir + 0.2) {
      const kunciT = tq < tTambah ? 'q_apa' : tq < tT[1] ? 'opd' : tq < tT[2] ? 'tahapan' : tq < tT[3] ? 'dugaan' : 'kerugian';
      const target = tq < tTambah ? gl('p-isi', 'q_siapa', 0.5) : gl('p-isi', kunciT, 0.45);
      const dari = tq < tTambah ? gl('p-isi', 'q_apa', 0.3) : gl('p-isi', 'q_bagaimana', 0.45);
      const g0 = lerp(dari, target, E.inout(P(tq, tq < tTambah ? tCerita + 0.6 : tTambah - 0.4, tq < tTambah ? 3.5 : 0.9)));
      a = { layar: 'p-isi', gulir: tq < tTambah ? g0 : lerp(gl('p-isi', 'opd', 0.45), gl('p-isi', kunciT, 0.45), E.inout(P(tq, [tT[0], tT[1], tT[2], tT[3]].filter((x) => x <= tq).pop() ?? tTambah, 0.6))),
        sorot: tq < tTambah ? (tq > tWajib - 0.2 ? 'q_apa' : null) : kunciT };
    } else if (tq < tTiket) {
      const g0 = lerp(gl('p-isi', 'lampiran', 0.45), gl('p-isi', 'tombol_kirim', 0.6), E.inout(P(tq, L.tekan.start - 0.2, 0.8)));
      a = { layar: 'p-isi', gulir: g0, sorot: tq < L.tekan.start ? 'lampiran' : null, ketuk: { kunci: 'tombol_kirim', u: P(tq, tTekan, 0.45) } };
    } else a = { layar: 'p-tiket', gulir: gl('p-tiket', 'tiket', 0.4), sorot: tq > W(L.tiket, 'tiket') ? 'tiket' : null };
    ponsel.atur(a);
    // tokoh
    gerakBoneka(gadis, t, { lihat: tq > tKamera ? 1500 : 320, kanan: tq > tKamera && kalimatPada('gadis', tq) ? -70 : undefined });
    gerakBoneka(udin, t, { lihat: tq > tKamera ? 1500 : 490, kanan: tq > L.tekan.start - 0.1 && tq < L.tekan.end + 0.3 ? -120 : undefined });
    gerakBoneka(syah, t, { lihat: tq > tKamera ? 1500 : 320 });
  };
};

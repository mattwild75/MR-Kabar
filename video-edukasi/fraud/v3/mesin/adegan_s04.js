// ═══════════════════════════════════════════════════════════════════════════
// BABAK 3 · Tujuh wajah korupsi (dermaga pagi, papan gabus)
// UU Tipikor -> tujuh kartu berikon (satu per satu) -> gratifikasi: lapor KPK
// 30 hari kerja -> "harus dihafal?" -> ponsel: ketujuhnya pilihan di formulir.
// ═══════════════════════════════════════════════════════════════════════════
window.ADEGAN.s4 = (akar, info) => {
  const L = {
    korupsi: B('Kecurangan yang paling serius'), k1: B('Satu, kerugian'), k2: B('Dua, suap'), k3: B('Tiga, penggelapan'), k4: B('Empat, pemerasan'),
    k5: B('Lima, perbuatan'), k6: B('Enam, benturan'), k7: B('Tujuh, gratifikasi'), kpk: B('Gratifikasi wajib dilaporkan'),
    hafal: B('Banyak sekali'), pilihan: B('Tidak perlu.'),
  };
  const pg = panggungDermaga(akar, { langit: 'Pagi', kapalX: 2350, kantorX: -640 });
  const d = pg.lp[5];
  papanGabus(d, 760, 104, 1120, 580);
  const syah = boneka('syahbandar', d, { x: 250, y: 742 });
  const ardi = boneka('ardi', d, { x: 450, y: 742 });
  const gadis = boneka('gadis', d, { x: 640, y: 742 });

  // undang-undang + tujuh bentuk
  const uu = el('g', {}, d);
  const kitab = el('g', { filter: 'url(#b3)' }, uu);
  kertas(kotak(1000, 170, 300, 380, 8), '#1d3557', kitab, { amp: 1 });
  kertas(kotak(1000, 170, 24, 380), '#13233f', kitab, { amp: 0.4 });
  teksBaris(kitab, 1162, 260, 'UNDANG-UNDANG TINDAK PIDANA KORUPSI', { bebas: true, ukuran: 40, warna: '#f2b45a', jangkar: 'middle', lebar: 250, jarak: 42 });
  teks(kitab, 1162, 440, 'UU 31/1999', { ukuran: 24, tebal: 800, warna: '#fdf6e3', jangkar: 'middle' });
  teks(kitab, 1162, 476, 'jo. UU 20/2001', { ukuran: 24, tebal: 800, warna: '#fdf6e3', jangkar: 'middle' });
  kitab._x = 1150; kitab._y = 360;
  const tujuh = el('g', { filter: 'url(#b3)' }, uu);
  kertas(oval(1560, 360, 150, 150, 50), '#c1121f', tujuh, { amp: 1.2 });
  teks(tujuh, 1560, 395, '7', { bebas: true, ukuran: 170, warna: '#fdf6e3', jangkar: 'middle' });
  teks(tujuh, 1560, 456, 'BENTUK', { bebas: true, ukuran: 44, warna: '#fdf6e3', jangkar: 'middle', spasi: 4 });
  tujuh._x = 1560; tujuh._y = 360;

  const BENTUK = [['Kerugian keuangan negara', 'banknote'], ['Suap-menyuap', 'handshake'], ['Penggelapan dalam jabatan', 'vault'], ['Pemerasan', 'hand-coins'],
    ['Perbuatan curang', 'construction'], ['Benturan kepentingan dalam pengadaan', 'users'], ['Gratifikasi', 'gift']];
  const WARNA = ['#c1121f', '#e76f51', '#6a2c70', '#9d0208', '#b5651d', '#1f4ea3', '#2a9d8f'];
  const kartu = BENTUK.map(([j, ik], i) => {
    const baris = i < 4 ? 0 : 1, kol = i < 4 ? i : i - 4;
    const x = (baris ? 923 : 787) + kol * 272, y = baris ? 404 : 128;
    return kartuIkon(d, x, y, 250, 260, i + 1, ik, j, WARNA[i]);
  });
  const st30 = stempel(d, 1592, 716, 'LAPOR KPK · 30 HARI KERJA', { ukuran: 40, warna: '#1f4ea3' });
  const ponsel = ponselLapor(d, 1090, 96, 420, ['p-kecurangan'], { tinggi: 520 });
  const lbPilih = labelPapan(d, 1540, 300, 'TUJUH PILIHAN', 'di formulir laporan', { lebar: 300, aksen: '#c1121f', ukuran: 42 });

  // ── waktu
  const tUU = W(L.korupsi, 'undang'), t7 = W(L.korupsi, 'tujuh');
  const tK = [L.k1, L.k2, L.k3, L.k4, L.k5, L.k6, L.k7].map((x) => x.start);
  const tKPK = W(L.kpk, 'Ka-Pe-Ka'), t30 = W(L.kpk, 'tiga');
  const tPonsel = L.pilihan.start + 0.2, tSorot = W(L.pilihan, 'formulir');
  bunyi(tUU, 'kertas', 0.6); bunyi(t7, 'stempel', 0.6);
  tK.forEach((x) => bunyi(x + 0.05, 'pop', 0.5));
  bunyi(t30, 'stempel', 0.75);
  bunyi(tPonsel, 'desir', 0.5); bunyi(tSorot, 'ketuk', 0.6);
  suasana(info.start, { ombak: 0.4, camar: 0.5, angin: 0.15 });

  return (t) => {
    const tq = tStop(t), l = langkahDari(t);
    const papanK = bidik(1320, 394, 1.24);
    pg.perbarui(t, kunciKamera(t, [[info.start, bidik(960, 470, 1.0)], [L.korupsi.start + 0.6, papanK], [L.kpk.start - 0.1, papanK], [L.kpk.start + 0.5, bidik(1560, 580, 1.62)], [L.kpk.end, bidik(1560, 580, 1.62)],
      [L.hafal.start - 0.2, bidik(860, 470, 1.04)], [L.hafal.end, bidik(860, 470, 1.04)], [tPonsel, papanK], [info.end, papanK]]));
    // undang-undang & 7
    lenting(kitab, tq, tUU, tK[0] - 0.3, l, 1);
    lenting(tujuh, tq, t7, tK[0] - 0.3, l, 2);
    // tujuh kartu
    kartu.forEach((g, i) => lenting(g, tq, tK[i] + 0.05, L.pilihan.start, l, 10 + i));
    aturStempel(st30, tq, t30, -4);
    tampil(st30, tq >= t30 && tq < L.pilihan.start);
    // ponsel: daftar dugaan bentuk kecurangan
    const uP = hidup(tq, tPonsel, 1e9, 0.4);
    tampil(ponsel, uP > 0.001);
    if (uP > 0.001) {
      atur(ponsel, `translate(${ponsel._x} ${ponsel._y}) scale(${f2(uP)}) translate(${-ponsel._x} ${-ponsel._y})`);
      const gl = lerp(0, ponsel.gulirKe('p-kecurangan', 'dugaan', 0.45), E.inout(P(tq, tPonsel + 0.3, 1.4)));
      ponsel.atur({ layar: 'p-kecurangan', gulir: gl, sorot: tq > tSorot ? 'dugaan' : null });
    }
    lenting(lbPilih, tq, tSorot + 0.3, 1e9, l, 20);
    // tokoh
    const lihat = tq > L.korupsi.start + 0.6 ? 1320 : undefined;
    gerakBoneka(syah, t, { lihat, kanan: tq > tKPK - 0.2 && tq < L.kpk.end ? -92 : undefined });
    gerakBoneka(ardi, t, { lihat: tq > L.hafal.start - 0.2 && tq < L.hafal.end ? 250 : lihat, miring: tq > L.hafal.start && tq < L.hafal.end ? -8 : 0 });
    gerakBoneka(gadis, t, { lihat });
  };
};

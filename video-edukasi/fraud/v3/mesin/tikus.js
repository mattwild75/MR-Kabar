// ═══════════════════════════════════════════════════════════════════════════
// SI TIKUS BOR (video kecurangan v3): tikus kapal bertopeng yang diam-diam
// mengebor lambung dari dalam. Tokoh SIMBOL kecurangan, bukan gambaran orang
// sungguhan. Titik asal: tengah telapak kaki; menghadap kanan; tinggi ±200.
// ═══════════════════════════════════════════════════════════════════════════
function siTikus(induk) {
  const akar = el('g', {}, induk);
  const tubuh = el('g', {}, akar);
  const BULU = '#7d7f8c', PERUT = '#bcbac6', MERAH_MUDA = '#e89aa8';
  // ekor: pita melengkung yang menipis
  const ekor = el('g', { filter: 'url(#bt)' }, tubuh);
  const tulang = Array.from({ length: 14 }, (_, i) => { const u = i / 13; return [-44 - u * 150, -36 - Math.sin(u * 3.1) * 40 - u * 30]; });
  const ekorPts = [...tulang.map(([x, y], i) => [x, y - (9 - i * 0.6)]), ...tulang.slice().reverse().map(([x, y], i) => [x, y + (1.2 + i * 0.6)])];
  kertas(ekorPts, '#d39aa3', ekor, { amp: 0.5, langkah: 7 });
  const badan = el('g', { filter: 'url(#bt)' }, tubuh);
  kertas(oval(-24, -6, 20, 9, 16), MERAH_MUDA, badan, { amp: 0.3 });
  kertas(oval(30, -6, 18, 8, 16), MERAH_MUDA, badan, { amp: 0.3 });
  kertas(oval(-6, -74, 60, 62, 40), BULU, badan, { amp: 1 });
  kertas(oval(16, -62, 34, 42, 30), PERUT, badan, { amp: 0.7 });
  // lengan belakang (memegang pangkal bor)
  const lenganB = el('g', { filter: 'url(#bt)' }, tubuh);
  kertas(kotak(-7, -4, 14, 40, 7), '#6d6f7b', lenganB, { amp: 0.4 });
  kertas(oval(0, 40, 8, 8, 12), MERAH_MUDA, lenganB, { amp: 0.2 });
  // kepala (poros leher 34,-116)
  const kepala = el('g', { filter: 'url(#bt)' }, tubuh);
  const telingaB = el('g', {}, kepala);
  kertas(oval(22, -170, 25, 27, 26), BULU, telingaB, { amp: 0.5 });
  kertas(oval(22, -168, 15, 17, 20), MERAH_MUDA, telingaB, { amp: 0.3 });
  kertas(oval(60, -136, 46, 37, 36), BULU, kepala, { amp: 0.8 });
  kertas([[86, -158], [128, -134], [124, -118], [84, -110]], BULU, kepala, { amp: 0.6 });
  const telingaD = el('g', {}, kepala);
  kertas(oval(50, -176, 23, 25, 26), BULU, telingaD, { amp: 0.5 });
  kertas(oval(50, -174, 14, 16, 20), MERAH_MUDA, telingaD, { amp: 0.3 });
  // topeng hitam (tipu daya) dengan tali di belakang kepala
  kertas([[34, -152], [104, -156], [106, -130], [70, -126], [36, -128]], '#1c1d2b', kepala, { amp: 0.4 });
  for (const [x1, y1] of [[34, -148], [36, -132]]) kertas([[x1, y1], [x1 - 22, y1 - 6], [x1 - 20, y1 + 2]], '#1c1d2b', kepala, { amp: 0.2 });
  const mataBuka = el('g', {}, kepala), mataTutup = el('g', {}, kepala);
  kertas(oval(78, -141, 10, 9, 16), '#fdfdf8', mataBuka, { amp: 0.2 });
  const pupil = kertas(oval(81, -141, 5, 5.2, 12), '#111', mataBuka, { amp: 0.1 });
  kertas([[68, -141], [89, -141], [88, -138], [69, -138]], '#fdfdf8', mataTutup, { amp: 0.1 });
  const alis = kertas([[64, -160], [94, -164], [94, -159], [64, -155]], '#2c2d3a', kepala, { amp: 0.2 });
  kertas(oval(127, -127, 8, 7, 14), '#e5738a', kepala, { amp: 0.2 });
  for (const [dx, dy] of [[38, -10], [40, 2], [36, 12]]) el('path', { d: `M116 -122 L${116 + dx} ${-122 + dy}`, stroke: '#2b2b38', 'stroke-width': 1.8 }, kepala);
  const gigi = el('g', {}, kepala);
  kertas(kotak(106, -114, 11, 9, 1), '#fffef4', gigi, { amp: 0.1 });
  const mulut = el('g', { transform: 'translate(104 -112) scale(0.55)' }, kepala);
  const mulutLuar = el('path', { fill: '#7a3a4a' }, mulut);
  const mulutDalam = el('path', { fill: '#3a1220' }, mulut);
  // lengan depan + bor engkol
  const lenganD = el('g', { filter: 'url(#bt)' }, tubuh);
  kertas(kotak(-7, -4, 14, 44, 7), BULU, lenganD, { amp: 0.4 });
  kertas(oval(0, 44, 9, 9, 12), MERAH_MUDA, lenganD, { amp: 0.2 });
  const bor = el('g', { filter: 'url(#bt)' }, tubuh);
  kertas([[0, -4], [74, -3], [86, 0], [74, 3], [0, 4]], '#a7b0ba', bor, { amp: 0.2 });
  for (let k = 0; k < 6; k++) el('path', { d: `M${12 + k * 10} -4 L${18 + k * 10} 4`, stroke: '#6b7480', 'stroke-width': 1.6 }, bor);
  kertas(kotak(-14, -9, 16, 18, 3), '#5b4636', bor, { amp: 0.2 });
  const engkol = el('path', { fill: 'none', stroke: '#8a6a3a', 'stroke-width': 6, 'stroke-linejoin': 'round', 'stroke-linecap': 'round' }, bor);
  const pegangan = kertas(oval(0, 0, 6, 8, 12), '#6b4226', bor, { amp: 0.2 });
  kertas(oval(-58, 0, 9, 12, 14), '#6b4226', bor, { amp: 0.2 });
  return { nama: 'tikus', akar, tubuh, ekor, kepala, telingaB, telingaD, mataBuka, mataTutup, pupil, alis, gigi, mulutLuar, mulutDalam, lenganB, lenganD, bor, engkol, pegangan };
}
/**
 * Gerakkan Si Tikus pada waktu t. o: {x, y, s, hadap, bor (0..1 sedang
 * mengebor), lari (0..1), takut (0..1), lihat (x layar), tanpaBor, rasa}.
 */
function gerakTikus(b, t, o = {}) {
  const l = langkahDari(t), tq = tStop(t);
  const x = o.x ?? 0, y = o.y ?? 0, s = o.s ?? 1, hadap = o.hadap ?? 1;
  const bicara = kalimatPada('tikus', tq), baru = kalimatPada('tikus', tq, 0.8);
  const rasa = o.rasa ?? (baru ? baru.rasa : 'jenaka');
  const lari = o.lari ?? 0, takut = o.takut ?? 0, ngebor = o.bor ?? 0;
  const lompat = lari ? -Math.abs(Math.sin(tq * 16)) * 16 * lari : 0;
  const getarBor = ngebor ? Math.sin(tq * 60) * 1.6 * ngebor : 0;
  atur(b.akar, `translate(${f1(x + getarBor)} ${f1(y + lompat)}) scale(${(s * hadap).toFixed(3)} ${(s * (1 - 0.1 * takut)).toFixed(3)}) ${getar(4242, l, 0, -80, 0.8)}`);
  atur(b.ekor, `rotate(${f2(Math.sin(tq * 2.3) * 9 + (lari ? Math.sin(tq * 22) * 14 : 0) + takut * 18)} -44 -36)`);
  let miring = Math.sin(tq * 1.9) * 3 - takut * 10;
  if (bicara) miring += Math.sin(tq * 5.1) * 4 + denyutKata(bicara, tq) * 5;
  atur(b.kepala, `rotate(${f2(miring)} 34 -116)`);
  const kaget = rasa === 'kaget' && baru ? 1 : 0;
  const tegak = Math.max(kaget, takut);
  atur(b.telingaB, `rotate(${f2(-tegak * 14 + Math.sin(tq * 3.3) * 2)} 22 -150)`);
  atur(b.telingaD, `rotate(${f2(-tegak * 18 + Math.sin(tq * 3.7 + 1) * 3)} 50 -156)`);
  const kedip = ((l + 7) % 37) < 2 && !kaget;
  tampil(b.mataBuka, !kedip); tampil(b.mataTutup, kedip);
  const sm = 1 + 0.35 * tegak;
  atur(b.mataBuka, `translate(78 -141) scale(${f2(sm)}) translate(-78 141)`);
  const lihat = o.lihat !== undefined ? clamp((o.lihat - x) / 300, -1, 1) * hadap : 0.4;
  atur(b.pupil, `translate(${f2(lihat * 2.6)} 0)`);
  atur(b.alis, `translate(0 ${f1(-tegak * 6)}) rotate(${f1(rasa === 'kesal' ? 10 : rasa === 'mengejek' ? 6 : 0)} 79 -160)`);
  const m = mulutBentuk(bicara ? visemePada(bicara, tq) : VIS.diam, rasa === 'kesal' ? -1 : 1.1);
  b.mulutLuar.setAttribute('d', m.luar); b.mulutDalam.setAttribute('d', m.dalam);
  tampil(b.gigi, !bicara || visemePada(bicara, tq).buka < 0.5);
  const dorong = ngebor ? Math.sin(tq * 30) * 3 : 0;
  atur(b.lenganB, `translate(-4 -96) rotate(${f1(-70 + dorong)})`);
  atur(b.lenganD, `translate(26 -94) rotate(${f1(-64 - dorong)})`);
  tampil(b.bor, !o.tanpaBor);
  atur(b.bor, `translate(${f1(60 + dorong)} -62)`);
  const a = tq * 14 * ngebor + 0.6;
  const py = 20 * Math.sin(a), px = -26;
  b.engkol.setAttribute('d', `M-14 0 L${px + 8} ${f1(py)} L${px - 12} ${f1(py)} L-48 0`);
  atur(b.pegangan, `translate(${f1(px - 2)} ${f1(py)})`);
  POSISI.tikus = x;
}

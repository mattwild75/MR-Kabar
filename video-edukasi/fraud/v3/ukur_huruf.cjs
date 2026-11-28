// Ukur lebar tiap huruf (em) Bebas Neue dan Plus Jakarta Sans (berat 400-800)
// supaya teks bisa dibungkus dan wadahnya diukur tepat (dasar.js:
// LEBAR_BEBAS, LEBAR_JAKARTA). Hasil dicetak sebagai JSON.
//   node ukur_huruf.cjs > uji/lebar_huruf.json
const fs = require('fs');
const path = require('path');
const { chromium } = require(path.join(__dirname, '..', '..', '..', 'node_modules', 'playwright'));
(async () => {
  const html = path.join(__dirname, 'uji', 'ukur.html');
  fs.mkdirSync(path.dirname(html), { recursive: true });
  fs.writeFileSync(html, '<style>@font-face{font-family:Bebas;src:url("../aset/fonts/BebasNeue-Regular.ttf")}'
    + '@font-face{font-family:Jakarta;src:url("../aset/fonts/PlusJakartaSans[wght].ttf");font-weight:200 800}</style><canvas id=c></canvas>');
  const b = await chromium.launch(); const p = await b.newPage();
  await p.goto('file:///' + html.split(path.sep).join('/'));
  const hasil = await p.evaluate(async () => {
    const huruf = Array.from({ length: 95 }, (_, i) => String.fromCharCode(32 + i)).join('') + '·×←→≠–—“”‘’…≥≤°';
    await document.fonts.load('100px Bebas');
    for (const w of [400, 500, 600, 700, 800]) await document.fonts.load(`${w} 100px Jakarta`);
    const g = document.getElementById('c').getContext('2d');
    const ukur = (font) => { g.font = font; const o = {}; for (const c of huruf) o[c] = +(g.measureText(c).width / 100).toFixed(3); return o; };
    const bebas = ukur('100px Bebas');
    const jakarta = {};
    for (const w of [400, 500, 600, 700, 800]) jakarta[w] = ukur(`${w} 100px Jakarta`);
    return { bebas, jakarta };
  });
  console.log(JSON.stringify(hasil));
  await b.close();
})();

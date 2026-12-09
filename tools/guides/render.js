const { chromium } = require('playwright');
const { execFileSync } = require('child_process');
const path = require('path');
const MIN_DPI = 200; const COVER_MIN_DPI = 72;
(async () => {
  const [src, out = 'report.pdf'] = process.argv.slice(2);
  const browser = await chromium.launch();
  const page = await browser.newPage({ viewport: { width: 816, height: 1056 } });
  await page.goto('file://' + path.resolve(src));
  await page.evaluate(() => document.fonts.ready);
  const pages = await page.$$eval('.page', pages => pages.map((p, i) => {
    const b = p.querySelector('.body'); if (!b) return { i, over: 0, fill: 100 };
    const last = [...b.children].pop();
    const used = last ? last.getBoundingClientRect().bottom - b.getBoundingClientRect().top : 0;
    return { i, over: b.scrollHeight - b.clientHeight, fill: Math.round(100 * used / b.clientHeight) };
  }));
  const overflow = pages.filter(p => p.over > 1).map(p => `page ${p.i + 1}: content overflows by ${p.over}px`);
  const images = await page.evaluate(async ([minDpi, coverDpi]) => {
    const pageNo = el => [...document.querySelectorAll('.page')].indexOf(el.closest('.page')) + 1;
    const out = [];
    for (const el of document.querySelectorAll('img')) {
      await el.decode().catch(() => {});
      const r = el.getBoundingClientRect(); if (!r.width) continue;
      if (!el.naturalWidth) { out.push(`page ${pageNo(el)}: ${el.src} failed`); continue; }
      const sx = r.width / el.naturalWidth, sy = r.height / el.naturalHeight;
      const scale = getComputedStyle(el).objectFit === 'contain' ? Math.min(sx, sy) : Math.max(sx, sy);
      const dpi = Math.round(96 / scale), min = pageNo(el) === 1 ? coverDpi : minDpi;
      if (dpi < min) out.push(`page ${pageNo(el)}: ${el.src.split('/').pop()} ${dpi} dpi (min ${min})`);
    }
    return out;
  }, [MIN_DPI, COVER_MIN_DPI]);
  await page.pdf({ path: out, preferCSSPageSize: true, printBackground: true });
  await browser.close();
  const listing = execFileSync('pdfimages', ['-list', out], { encoding: 'utf8' }).split('\n').slice(2);
  for (const row of listing) {
    const c = row.trim().split(/\s+/); if (c.length < 14 || c[2] !== 'image') continue;
    const [pg, , , w, h] = c, ppi = Math.min(+c[12], +c[13]), min = +pg === 1 ? COVER_MIN_DPI : MIN_DPI;
    if (ppi < min) images.push(`PDF page ${pg}: ${w}x${h} at ${ppi} ppi (min ${min})`);
  }
  console.log('fill: ' + pages.map(p => `p${p.i + 1} ${p.fill}%`).join(' · '));
  if (overflow.length) console.error('OVERFLOW\n' + overflow.join('\n'));
  if (images.length) console.error('LOW-RES\n' + [...new Set(images)].join('\n'));
  if (overflow.length || images.length) process.exit(images.length ? 3 : 2);
  console.log('OK ' + out);
})();

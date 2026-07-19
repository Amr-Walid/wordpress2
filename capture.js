const { chromium } = require('playwright');

const BASE = 'https://8080-iyeirvuipjdu1u74kw6vw-3844e1b6.sandbox.novita.ai';
const OUT = '/home/user/shots/';

const pages = [
  { name: 'home',      url: '/' },
  { name: 'archive',   url: '/organic_product/' },
  { name: 'product',   url: '/organic_product/wildflower-raw-honey/' },
  { name: 'product2',  url: '/organic_product/sidr-mountain-honey/' },
];

(async () => {
  const browser = await chromium.launch({ args: ['--no-sandbox'] });

  // Desktop full-page
  const ctxD = await browser.newContext({ viewport: { width: 1440, height: 900 }, deviceScaleFactor: 2, ignoreHTTPSErrors: true });
  for (const p of pages) {
    const page = await ctxD.newPage();
    await page.goto(BASE + p.url, { waitUntil: 'networkidle', timeout: 60000 });
    await page.waitForTimeout(1200);
    await page.screenshot({ path: `${OUT}desktop-${p.name}.png`, fullPage: true });
    // Above-the-fold hero for home
    if (p.name === 'home') {
      await page.screenshot({ path: `${OUT}home-fold.png`, fullPage: false });
    }
    await page.close();
    console.log('desktop', p.name, 'done');
  }
  await ctxD.close();

  // Mobile full-page (iPhone-ish)
  const ctxM = await browser.newContext({ viewport: { width: 390, height: 844 }, deviceScaleFactor: 3, isMobile: true, ignoreHTTPSErrors: true });
  for (const p of [pages[0], pages[2]]) {
    const page = await ctxM.newPage();
    await page.goto(BASE + p.url, { waitUntil: 'networkidle', timeout: 60000 });
    await page.waitForTimeout(1000);
    await page.screenshot({ path: `${OUT}mobile-${p.name}.png`, fullPage: true });
    await page.close();
    console.log('mobile', p.name, 'done');
  }
  await ctxM.close();

  await browser.close();
  console.log('ALL DONE');
})();

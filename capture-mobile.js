const { chromium } = require('playwright');
const BASE = 'https://8080-iyeirvuipjdu1u74kw6vw-3844e1b6.sandbox.novita.ai';
const OUT = '/home/user/shots/';
(async () => {
  const browser = await chromium.launch({ args: ['--no-sandbox'] });
  const ctx = await browser.newContext({ viewport: { width: 390, height: 844 }, deviceScaleFactor: 2, isMobile: true, ignoreHTTPSErrors: true });
  for (const p of [{n:'home',u:'/'},{n:'product',u:'/organic_product/wildflower-raw-honey/'}]) {
    const page = await ctx.newPage();
    await page.goto(BASE + p.u, { waitUntil: 'load', timeout: 60000 });
    await page.waitForTimeout(2000);
    await page.screenshot({ path: `${OUT}mobile-${p.n}.png`, fullPage: true });
    await page.close();
    console.log('mobile', p.n, 'done');
  }
  await ctx.close(); await browser.close(); console.log('DONE');
})();

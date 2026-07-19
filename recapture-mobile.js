const { chromium } = require('playwright');

const BASE = 'https://8080-iyeirvuipjdu1u74kw6vw-3844e1b6.sandbox.novita.ai';
const OUT = '/home/user/shots/';

(async () => {
  const browser = await chromium.launch({ args: ['--no-sandbox'] });
  const ctx = await browser.newContext({
    viewport: { width: 390, height: 844 },
    deviceScaleFactor: 3,
    isMobile: true,
    hasTouch: true,
    ignoreHTTPSErrors: true,
  });

  // ---------- HOME: freeze hero on first slide, capture clean viewport ----------
  const home = await ctx.newPage();
  await home.goto(BASE + '/', { waitUntil: 'load', timeout: 60000 });
  await home.waitForTimeout(1500);
  await home.evaluate(() => {
    let id = window.setInterval(function () {}, 9999);
    for (let i = 0; i <= id; i++) window.clearInterval(i);
    const slides = document.querySelectorAll('.hero-slide');
    slides.forEach((s, i) => s.classList.toggle('active', i === 0));
    // collapse the promo bar so the frame starts clean on the header/hero
  });
  await home.waitForTimeout(600);
  // Clip a tall clean slice starting from the top (header + hero + trust cards)
  await home.screenshot({ path: `${OUT}mobile-home-full.png`, clip: { x: 0, y: 0, width: 390, height: 1500 } });
  console.log('mobile home captured');

  // ---------- PRODUCT: capture full page ----------
  const prod = await ctx.newPage();
  await prod.goto(BASE + '/organic_product/wildflower-raw-honey/', { waitUntil: 'load', timeout: 60000 });
  await prod.waitForTimeout(1500);
  await prod.screenshot({ path: `${OUT}mobile-product-full.png`, clip: { x: 0, y: 0, width: 390, height: 1500 } });
  console.log('mobile product captured');

  await browser.close();
})();

const { chromium } = require('playwright');

const BASE = 'https://8080-iyeirvuipjdu1u74kw6vw-3844e1b6.sandbox.novita.ai';
const OUT = '/home/user/shots/';

(async () => {
  const browser = await chromium.launch({ args: ['--no-sandbox'] });
  const ctx = await browser.newContext({ viewport: { width: 1440, height: 820 }, deviceScaleFactor: 2, ignoreHTTPSErrors: true });
  const page = await ctx.newPage();
  await page.goto(BASE + '/', { waitUntil: 'networkidle', timeout: 60000 });
  // Freeze slider on the FIRST slide (honey hero) and kill timers
  await page.evaluate(() => {
    // clear all intervals
    let id = window.setInterval(function () {}, 9999);
    for (let i = 0; i <= id; i++) window.clearInterval(i);
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dots .dot, .hero-dot');
    slides.forEach((s, i) => s.classList.toggle('active', i === 0));
    dots.forEach((d, i) => d.classList.toggle('active', i === 0));
  });
  await page.waitForTimeout(800);
  await page.screenshot({ path: `${OUT}home-fold.png`, fullPage: false });
  console.log('fold re-captured');
  await browser.close();
})();

const { chromium } = require('playwright');
const fs = require('fs');

const read = (f) => fs.readFileSync('/home/user/shots/' + f, 'utf8').trim();

const homeFold   = read('home-fold.b64');
const archive    = read('desktop-archive.b64');
const product    = read('desktop-product.b64');
const mobileHome = read('mobile-home-crop.b64');
const mobileProd = read('mobile-product.b64');

// ---------- Shared CSS ----------
const css = `
  @import url('https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@400;500;600;700;800&display=swap');
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family:'Inter',sans-serif; }
  .slide { width:1600px; height:1000px; position:relative; overflow:hidden;
    display:flex; flex-direction:column; }
  .bg-honey { background:linear-gradient(135deg,#D97706 0%,#B45309 100%); }
  .bg-forest { background:linear-gradient(135deg,#15803D 0%,#0F5C2E 100%); }
  .bg-cream { background:#FCFBF7; }
  .grain::after{content:"";position:absolute;inset:0;opacity:.06;background-image:radial-gradient(#fff 1px,transparent 1px);background-size:22px 22px;}
  .head { padding:60px 80px 0; position:relative; z-index:2; }
  .kicker { font-size:15px; font-weight:800; letter-spacing:4px; text-transform:uppercase; }
  h1 { font-family:'Fraunces',serif; font-size:56px; line-height:1.05; margin:10px 0 12px; }
  .sub { font-size:20px; font-weight:500; max-width:900px; }
  .tag { display:inline-flex;align-items:center;gap:8px;font-size:14px;font-weight:700;padding:8px 16px;border-radius:999px;margin-right:10px; }
  /* browser frame */
  .browser { border-radius:16px; overflow:hidden; box-shadow:0 40px 100px rgba(0,0,0,.35); background:#fff; }
  .bar { height:46px; background:#EDE9DD; display:flex; align-items:center; padding:0 18px; gap:8px; }
  .dot { width:13px;height:13px;border-radius:50%; }
  .url { margin-left:20px;background:#fff;border-radius:8px;height:28px;flex:1;max-width:520px;display:flex;align-items:center;padding:0 14px;font-size:13px;color:#6B7264; }
  .browser img { width:100%; display:block; }
  /* phone frame */
  .phone { width:340px; border-radius:46px; background:#1F2417; padding:15px; box-shadow:0 40px 90px rgba(0,0,0,.4); position:relative; }
  .phone .notch{position:absolute;top:24px;left:50%;transform:translateX(-50%);width:118px;height:26px;background:#1F2417;border-radius:14px;z-index:3;}
  .phone .scr{border-radius:34px;overflow:hidden;background:#fff;height:680px;}
  .phone .scr img{width:100%;height:100%;display:block;object-fit:cover;object-position:top;}
  .footer-badge{position:absolute;bottom:36px;left:80px;display:flex;align-items:center;gap:14px;z-index:2;}
  .logo-chip{width:52px;height:52px;border-radius:50%;background:rgba(255,255,255,.15);display:grid;place-items:center;font-size:26px;border:2px solid rgba(255,255,255,.5);}
`;

function slide1() {
  return `<div class="slide bg-forest grain">
    <div class="head" style="color:#fff">
      <div class="kicker" style="color:#FBBF24">WordPress • Carbon Fields • E-Commerce</div>
      <h1>Greenio — Honey &amp; Teas</h1>
      <div class="sub" style="color:rgba(255,255,255,.9);max-width:620px">A premium organic e-commerce showcase theme, built from scratch with a bespoke Carbon Fields page builder.</div>
      <div style="margin-top:18px">
        <span class="tag" style="background:rgba(255,255,255,.15);color:#fff">🍯 Raw Honey</span>
        <span class="tag" style="background:rgba(255,255,255,.15);color:#fff">🌿 Herbal Teas</span>
        <span class="tag" style="background:rgba(255,255,255,.15);color:#fff">📱 Fully Responsive</span>
      </div>
    </div>
    <div style="position:absolute;right:-30px;top:330px;width:1020px;transform:rotate(-2.5deg)">
      <div class="browser">
        <div class="bar"><span class="dot" style="background:#ff5f57"></span><span class="dot" style="background:#febc2e"></span><span class="dot" style="background:#28c840"></span><div class="url">greenio.example.com</div></div>
        <img src="${homeFold}"/>
      </div>
    </div>
    <div style="position:absolute;left:70px;top:430px" >
      <div class="phone"><div class="notch"></div><div class="scr"><img src="${mobileHome}"/></div></div>
    </div>
  </div>`;
}

function slide2() {
  return `<div class="slide bg-cream grain">
    <div class="head" style="color:#15803D">
      <div class="kicker" style="color:#D97706">Shop / Portfolio Grid</div>
      <h1 style="color:#0F5C2E">Product Catalogue</h1>
      <div class="sub" style="color:#6B7264">A responsive product archive with discount badges, star ratings and category labels — driven by a custom post type.</div>
    </div>
    <div style="display:flex;justify-content:center;gap:50px;margin-top:40px;padding:0 60px;align-items:flex-start">
      <div style="width:820px" class="browser">
        <div class="bar"><span class="dot" style="background:#ff5f57"></span><span class="dot" style="background:#febc2e"></span><span class="dot" style="background:#28c840"></span><div class="url">greenio.example.com/organic_product/</div></div>
        <img src="${archive}" style="margin-top:0"/>
      </div>
      <div style="width:520px" class="browser">
        <div class="bar"><span class="dot" style="background:#ff5f57"></span><span class="dot" style="background:#febc2e"></span><span class="dot" style="background:#28c840"></span><div class="url">…/wildflower-raw-honey/</div></div>
        <img src="${product}"/>
      </div>
    </div>
    <div class="footer-badge" style="color:#15803D"><div class="logo-chip" style="background:#DCFCE7;border-color:#15803D">🌿</div><div><div style="font-family:Fraunces,serif;font-size:22px;font-weight:700">Shop &amp; Product Detail</div><div style="font-size:14px;opacity:.7">CPT · Carbon Fields product meta</div></div></div>
  </div>`;
}

function slide3() {
  return `<div class="slide bg-honey grain">
    <div class="head" style="color:#fff">
      <div class="kicker" style="color:#FEF3C7">Product Detail · Responsive</div>
      <h1>Every Jar, Beautifully Told</h1>
      <div class="sub" style="color:rgba(255,255,255,.92)">Ingredients, origin, weight, benefits and ratings — a rich single-product template that adapts from desktop to mobile.</div>
    </div>
    <div style="position:absolute;left:80px;top:300px;width:820px;height:560px;overflow:hidden;border-radius:16px" class="browser">
        <div class="bar"><span class="dot" style="background:#ff5f57"></span><span class="dot" style="background:#febc2e"></span><span class="dot" style="background:#28c840"></span><div class="url">…/organic_product/wildflower-raw-honey/</div></div>
        <img src="${product}"/>
    </div>
    <div style="position:absolute;right:150px;top:230px">
      <div class="phone"><div class="notch"></div><div class="scr" style="height:700px"><img src="${mobileProd}"/></div></div>
    </div>
    <div class="footer-badge" style="color:#fff;left:80px;bottom:44px"><div class="logo-chip">🐝</div><div><div style="font-family:Fraunces,serif;font-size:22px;font-weight:700">Single Product Template</div><div style="font-size:14px;opacity:.85">Desktop &amp; Mobile parity</div></div></div>
  </div>`;
}

(async () => {
  const browser = await chromium.launch({ args:['--no-sandbox'] });
  const page = await browser.newPage({ viewport:{ width:1600, height:1000 }, deviceScaleFactor:2 });
  const slides = [['slide1',slide1()],['slide2',slide2()],['slide3',slide3()]];
  for (const [name, body] of slides) {
    await page.setContent(`<!doctype html><html><head><style>${css}</style></head><body>${body}</body></html>`, { waitUntil:'networkidle' });
    await page.waitForTimeout(1500);
    await page.locator('.slide').screenshot({ path:`/home/user/shots/mockup-${name}.png` });
    console.log('rendered', name);
  }
  await browser.close();
  console.log('DONE');
})();

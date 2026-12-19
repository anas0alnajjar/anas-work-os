// Run after php tools/build-case-studies.php; then finalize-case-study-pdfs.py.
const { chromium } = require('playwright');
const fs = require('node:fs');
const path = require('node:path');
const { pathToFileURL } = require('node:url');
const root = path.resolve(__dirname, '..');

// Move, never transcribe, the approved HTML. Each group is one editorial A4 page.
function paginate(slug) {
  const article = document.querySelector('main > article');
  const get = selector => {
    const node = article.querySelector(selector);
    if (!node) throw Error('Missing print block: ' + selector);
    return node;
  };
  const make = (cls, ...nodes) => {
    const el = document.createElement('div');
    el.className = cls;
    el.append(...nodes);
    return el;
  };
  const pages = [];
  const sheet = (cls, ...blocks) => pages.push(make('sheet ' + cls, make('paper', ...blocks)));
  const pair = (...nodes) => make('pair', ...nodes);
  const stack = get('.client-stack-grid, .enterprise-stack-grid');
  stack.querySelector('.case-actions').remove();
  stack.className = 'stack';
  const stats = get('.metric-row');
  if (slug === 'erpnext-case-management') {
    sheet('erp-open', get('.enterprise-hero-copy'), stats,
      pair(get('.enterprise-background .case-container'), get('.hero-figure')));
    sheet('erp-design', get('.enterprise-on-dark'), get('.enterprise-flow'), get('.architecture-screens'));
    const [checks, permissions, dashboard] = article.querySelectorAll('.feature-row');
    sheet('erp-controls', get('.enterprise-inside .enterprise-prose-grid'),
      pair(make('controls', checks, permissions.querySelector('.feature-copy')), permissions.querySelector('figure')));
    sheet('erp-delivery', pair(dashboard.querySelector('.feature-copy'), dashboard.querySelector('figure')),
      get('.enterprise-implementation .case-container'), get('.enterprise-outcome-section .case-container'), stack);
  } else if (slug === 'candid-syria-history-lab') {
    sheet('lab-open', get('.client-hero-copy'), stats, pair(get('.client-context .client-prose'), get('.client-hero-photo')),
      get('.client-journey .client-heading'), get('.client-flow'));
    sheet('lab-ops', pair(get('.client-operations .client-heading'), get('.journey-photo')), get('.operations-visuals'));
    sheet('lab-live', get('.client-live .client-prose'), get('.client-live-metrics'),
      get('.client-live-figure'), get('.client-questions'));
    sheet('lab-results', get('.client-data .client-prose'), get('.client-data-metrics'),
      get('.client-context figure'), get('.client-outcome-grid'), stack);
  } else if (slug === 'kobo-case-reporting') {
    const [ids, changes, notes, reports, oversight] = article.querySelectorAll('section.client-section:not(.enterprise-stack)');
    sheet('field-open', get('.client-hero-copy'), stats, ids, changes, notes);
    sheet('field-results', reports, oversight, get('.story-figure'), stack);
  } else throw Error('No approved print layout for ' + slug);

  if (article.textContent.trim() || article.querySelector('img')) throw Error('Unplaced content in ' + slug);
  const brand = document.querySelector('.case-brand strong');
  const url = document.querySelector('link[rel=canonical]').href;
  const site = new URL(url).origin + '/';
  function link(href, text) {
    const a = document.createElement('a');
    a.href = href;
    a.textContent = text;
    return a;
  }
  for (const page of pages) {
    page.prepend(make('byline',link(site, brand.textContent),link(site,new URL(site).host)));
    page.append(make('source',link(url,url)));
  }
  document.body.replaceChildren(...pages);
  document.querySelectorAll('figure a').forEach(a => a.replaceWith(...a.childNodes));
  document.querySelectorAll('img').forEach(img => img.loading = 'eager');
}

async function render(browser, slug, lang) {
  const page = await browser.newPage();
  const folder = path.join(root,'.build/case-studies',slug);
  await page.route(/^https?:/, route => route.abort());
  await page.goto(pathToFileURL(path.join(folder, lang + '.html')).href);
  await page.evaluate(() => document.querySelectorAll('link[rel=stylesheet]').forEach(n => n.remove()));
  await page.addStyleTag({path: path.join(root,'templates/case-study-print.css')});
  await page.evaluate(paginate, slug);
  const photos = {};
  if (slug === 'candid-syria-history-lab') {
    for (const id of ['01-live-check-in','02-operations-desk','05-qr-pass-preview','06-project-team']) {
      const file = 'figure-' + id + '.webp';
      photos[file] = fs.readFileSync(path.join(root, 'assets/case-studies', slug, file)).toString('base64');
    }
  }
  const sizes = await page.evaluate(async photos => {
    await Promise.all([...document.images].map(img => img.decode()));
    // Chrome otherwise embeds WebP photographs as uncompressed RGB. Keep
    // the original pixel dimensions and leave interface captures lossless.
    for (const img of document.images) {
      const file = img.src.split('/').pop();
      const photo = photos[file];
      if (!photo) continue;
      img.src = 'data:image/webp;base64,' + photo;
      await img.decode();
      const canvas = document.createElement('canvas');
      canvas.width = img.naturalWidth;
      canvas.height = img.naturalHeight;
      const ctx = canvas.getContext('2d');
      ctx.drawImage(img, 0, 0);
      if (file === 'figure-05-qr-pass-preview.webp') {
        // Flatten the redaction BEFORE printing: a CSS mask would leave
        // the original QR payload and holder details extractable in the PDF.
        if (canvas.width !== 844 || canvas.height !== 1200) throw Error('Review QR redaction');
        ctx.fillStyle = '#e0e5e9';
        ctx.fillRect(240, 374, 364, 364);
        ctx.fillStyle = '#002347';
        ctx.font = 'bold 62px Segoe UI';
        ctx.textAlign = 'center';
        ctx.fillText('QR', 422, 577);
        ctx.fillStyle = '#e0e5e9';
        ctx.fillRect(224, 826, 396, 144);
        img.src = canvas.toDataURL();
      } else {
        img.src = canvas.toDataURL('image/jpeg', 0.91);
      }
      await img.decode();
    }
    if (document.documentElement.dir === 'rtl') {
      const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
      const nodes = [];
      while (walker.nextNode()) nodes.push(walker.currentNode);
      for (const node of nodes) {
        const parts = node.data.split(/(9–10|EventFlow Live|WhatsApp Connect|Power BI)/);
        if (parts.length === 1) continue;
        node.replaceWith(...parts.map((text, i) => {
          if (i % 2 === 0) return text;
          const run = document.createElement('bdi');
          run.dir = 'ltr';
          run.style.whiteSpace = 'nowrap';
          run.textContent = text;
          return run;
        }));
      }
    }
    await document.fonts.ready;
    return [...document.querySelectorAll('.paper')].map(p => {
      const room = p.clientHeight;
      const used = [...p.children].reduce((n, el) => n + el.getBoundingClientRect().height, 0);
      if (p.scrollHeight > room + 1 || p.scrollWidth > p.clientWidth + 1)
        throw Error(p.parentElement.className + ': overflow ' + (p.scrollHeight - room));
      return Math.round(100 * used / room);
    });
  }, photos);
  console.log(slug, lang, 'page usage %', sizes);
  await page.pdf({path:path.join(folder,lang + '.pdf'), printBackground:true, preferCSSPageSize:true, tagged:true});
  await page.close();
}

(async () => {
  const browser = await chromium.launch({channel: 'chrome'});
  try {
    const tasks = [];
    for (const file of fs.readdirSync(path.join(root,'content/projects'))) {
      if (!file.endsWith('.json')) continue;
      const project = require(path.join(root, 'content/projects', file));
      if (project.pdf?.enabled === false) continue;
      for (const lang of ['en','ar']) tasks.push(render(browser, project.slug, lang));
    }
    const results = await Promise.allSettled(tasks);
    for (const result of results) if (result.status === 'rejected') {
      console.error(result.reason.message);
      process.exitCode = 1;
    }
  } finally { await browser.close(); }
})().catch(err => { console.error(err); process.exitCode = 1; });

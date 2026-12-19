// Real PHP templates + application shell, but memory-only data and mocked APIs.
import { chromium } from 'playwright';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { execFileSync } from 'node:child_process';

const root = fileURLToPath(new URL('../../', import.meta.url));
const fixture = path.join(root, 'tests/rec-execution/render.php');
const html = new Map();
for (const mode of ['new', 'edit', 'bulk', 'done', 'print', 'print-long']) {
  const output = execFileSync(process.env.PHP_BIN || 'php', [fixture, mode, 'full'], {
    cwd: root, encoding: 'utf8', maxBuffer: 8 * 1024 * 1024, timeout: 30000,
  });
  assert(!/Fatal error|Warning:|Parse error/.test(output), `PHP fixture failed: ${mode}\n${output}`);
  html.set(mode, output);
}
const browser = await chromium.launch({
  headless: true,
  ...(process.env.CHROMIUM_EXECUTABLE ? { executablePath: process.env.CHROMIUM_EXECUTABLE } : {}),
  ...(process.env.CHROMIUM_ARGS_JSON ? { args: JSON.parse(process.env.CHROMIUM_ARGS_JSON) } : {}),
});
try {
  const page = await browser.newPage();
  const errors = [], requests = [];
  let mode = 'new';
  page.on('pageerror', error => errors.push(error.message));
  await page.route('**/*', async route => {
    const url = new URL(route.request().url());
    // No network traffic reaches a real server, even if a template changes.
    if (url.origin !== 'https://sarafi.test') return route.abort();
    if (url.pathname.startsWith('/api/')) {
      requests.push({ url: url.pathname, method: route.request().method() });
      return route.fulfill({ status: 409, contentType: 'application/json', body: JSON.stringify({ ok: false, message: 'Stale test revision' }) });
    }
    if (url.pathname === '/index.php') return route.fulfill({ contentType: 'text/html; charset=utf-8', body: html.get(mode) });
    const local = path.resolve(root, '.' + url.pathname);
    if (!local.startsWith(root) || !fs.existsSync(local) || !fs.statSync(local).isFile()) return route.fulfill({ status: 404, body: '' });
    return route.fulfill({ path: local });
  });
  const open = async kind => {
    mode = kind;
    await page.goto('https://sarafi.test/index.php');
    await page.evaluate(() => document.fonts.ready);
  };
  const fits = async label => {
    const size = await page.evaluate(() => ({ height: document.documentElement.scrollHeight, width: document.documentElement.scrollWidth, vh: innerHeight, vw: innerWidth }));
    if(size.height>size.vh+1){console.log(await page.evaluate(()=>[...document.querySelectorAll('.topbar,.rec-exec-heading,.rec-compact-summary,.rec-identity,.rec-payment,.rec-attachments,.rec-exec-submit,.footer')].map(e=>[e.className,e.getBoundingClientRect().height])));await page.screenshot({path:'/tmp/single-overflow.png',fullPage:true});}
    assert(size.height <= size.vh + 1 && size.width <= size.vw + 1, `${label}: ${JSON.stringify(size)}`);
  };
  let panels = 0;
  for (const kind of ['new', 'edit', 'bulk']) {
    for (const size of [{width:1366,height:768},{width:1536,height:864},{width:375,height:812}]) {
      await page.setViewportSize(size);await open(kind);
      await page.evaluate(() => {const amount='23,423,423,324.00 USD';document.querySelector('.rec-compact-summary strong').textContent=amount;document.getElementById('recExecutionForm').dataset.amount=amount;});
      assert.equal(await page.locator('[data-rx-step],[data-rx-next]').count(),0,'no wizard');
      for(const name of ['recipient_name','father_name','phone','tazkira','address','mode','notes','photo','tazkira_front','tazkira_back','fingerprint','signature','other','confirmed'])assert(await page.locator(`#recExecutionForm [name="${name}"]`).isVisible(),`${name} visible together`);
      assert(await page.locator('.rec-compact-summary').getByText('فرستنده تست',{exact:true}).isVisible());
      await fits(`${kind} cash ${size.width}`);panels++;
      if(kind!=='edit'){await page.locator('#rxSubmit').click();assert.equal(await page.locator('.swal2-popup').count(),0,'identity required');}
      await page.locator('#rxPhone').fill('+93700123456');await page.locator('#rxTazkira').fill('123-45');
      await page.locator('#rxMode').selectOption('account');await page.locator('#rxAccount').selectOption('client',{force:true});
      await fits(`${kind} account ${size.width}`);panels++;
      assert.equal(await page.locator('.rx-existing').count(),kind==='edit'?1:0);
      await page.locator('[name=confirmed]').check();const sent=requests.filter(r=>r.method==='POST').length;
      await page.locator('#rxSubmit').click();await page.locator('.swal2-cancel').click();await page.locator('.swal2-popup').waitFor({state:'hidden'});
      assert.equal(requests.filter(r=>r.method==='POST').length,sent,'cancel never posts');
      if(kind==='edit')await page.screenshot({path:`/tmp/rec-single-view-${size.width}.png`});
    }
  }
  // Real amendment template posts only the amendment endpoint; mocked stale
  // response keeps the form available rather than executing another payment.
  await open('edit');
  await page.locator('[name=confirmed]').check();
  await page.locator('#rxSubmit').click();
  await page.locator('.swal2-confirm').click();
  await page.locator('#rxError').waitFor();
  assert.equal(requests.at(-1).url, '/api/update_rec_execution.php');
  assert.equal(await page.locator('#rxSubmit').isEnabled(), true);
  await open('done');
  assert.equal(await page.locator('a[href*="rec_execute_print"]').count(), 1);
  assert.equal(await page.locator('.rec-history').getAttribute('open'), null);

  await page.setViewportSize({ width: 794, height: 1123 });
  await page.emulateMedia({ media: 'print' });
  await open('print');
  assert.equal(await page.locator('.actions').isVisible(), false);
  assert((await page.locator('body').textContent()).includes('1403-123-456'));
  const pdf = await page.pdf({ preferCSSPageSize: true, printBackground: true });
  assert.equal((pdf.toString('latin1').match(/\/Type \/Page\b/g) || []).length, 1, 'normal receipt is one A4 page');
  await open('print-long');
  assert.equal((await page.locator('.notes').textContent()).length, 1500);
  assert(await page.locator('.notes').evaluate(el => el.scrollWidth <= el.clientWidth + 1), 'unbroken notes must wrap on the printed page');
  assert.deepEqual(errors, []);
  console.log(`${panels} real-shell single-view cash/account forms fit desktop/mobile; confirmation, amendment route, retained files, bulk completion and print checks passed`);
} finally {
  await browser.close();
}

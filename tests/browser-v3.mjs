import { chromium } from 'playwright-core';
import { readFile, mkdir, writeFile } from 'node:fs/promises';
import assert from 'node:assert/strict';

const phase = process.argv[2] || 'after';
const onlyPath = process.argv[3];
const base = 'http://127.0.0.1:8000';
const root = `docs/evidence/v4/v3-regression/${phase}`;
await mkdir(root, { recursive: true });
const seed = await readFile('database/seeders/DatabaseSeeder.php', 'utf8');
const accounts = [...seed.matchAll(/\['email' => '([^']+)'\],[\s\S]*?'password' => Hash::make\('([^']+)'\)/g)];
assert(accounts.length >= 2, 'Synthetic demo accounts must exist in the seeder.');
const browser = await chromium.launch({ channel: 'chrome', headless: true });
const results = [];
const errors = [];
const navigationCancellations = [];
try {
    for (const [index, account] of accounts.slice(0, phase === 'before' ? 1 : 2).entries()) {
        const context = await browser.newContext({ viewport: { width: 1440, height: 900 }, reducedMotion: 'reduce' });
        const page = await context.newPage();
        page.on('pageerror', error => errors.push({ type: 'page', message: error.message }));
        let expectedForbidden = false;
        page.on('console', message => { if (message.type() === 'error' && !expectedForbidden) errors.push({ type: 'console', message: message.text() }); });
        page.on('requestfailed', request => {
            const failure = { type: 'network', url: request.url().split('?')[0], failure: request.failure()?.errorText };
            if (new URL(request.url()).pathname === '/brand/favicon.svg' && failure.failure === 'net::ERR_ABORTED') navigationCancellations.push(failure);
            else errors.push(failure);
        });
        const favicon = await context.request.get(`${base}/brand/favicon.svg`);
        assert.equal(favicon.status(), 200, 'Favicon must load independently of document navigation.');
        assert.match(await favicon.text(), /<svg/);
        await page.goto(`${base}/login`);
        await page.waitForLoadState('networkidle');
        if (index === 0) await page.screenshot({ path: `${root}/login-1440.png`, fullPage: true });
        if (phase === 'after' && index === 0) {
            for (const [width, height] of [[1920,1080],[1440,900],[1366,768],[1024,768],[768,1024],[390,844],[360,800]]) {
                await page.setViewportSize({ width, height });
                results.push({ path: '/login', width, height, overflow: await page.evaluate(() => document.documentElement.scrollWidth > innerWidth + 1) });
                const folder = width < 768 ? 'docs/evidence/v4/v3-regression/mobile' : root;
                await mkdir(folder, { recursive: true });
                await page.screenshot({ path: `${folder}/login-${width}.png`, fullPage: true });
            }
            await page.setViewportSize({ width: 1440, height: 900 });
        }
        await page.locator('[name=email]').fill(account[1]);
        await page.locator('[name=password]').fill(account[2]);
        await Promise.all([page.waitForURL('**/dashboard'), page.locator('button[type=submit]').click()]);
        await page.goto(`${base}/locale/es`);
        await page.waitForLoadState('networkidle');
        const paths = ['/dashboard', '/properties', '/properties/create', '/reports', '/evaluations', '/profile'];
        if (index === 0) paths.push('/users', '/audit-logs');
        await page.goto(`${base}/properties`);
        await page.waitForLoadState('networkidle');
        const detail = await page.locator('a[href]').evaluateAll(links => links.map(a => a.getAttribute('href')).find(h => /\/properties\/\d+$/.test(h)));
        if (detail) {
            paths.push(new URL(detail, base).pathname, `${new URL(detail, base).pathname}/edit`);
            await page.goto(detail);
            await page.waitForLoadState('networkidle');
            const comparable = await page.locator('a[href]').evaluateAll(links => links.map(a => a.getAttribute('href')).find(h => /\/comparables\/\d+\/edit$/.test(h)));
            if (comparable) paths.push(new URL(comparable, base).pathname);
        }
        await page.goto(`${base}/evaluations`);
        await page.waitForLoadState('networkidle');
        const evaluation = await page.locator('a[href]').evaluateAll(links => links.map(a => a.getAttribute('href')).find(h => /\/evaluations\/\d+$/.test(h)));
        if (evaluation) paths.push(new URL(evaluation, base).pathname);
        for (const path of paths.filter(path => !onlyPath || path === onlyPath)) {
            const response = await page.goto(`${base}${path}`);
            await page.waitForLoadState('networkidle');
            assert.equal(response.status(), 200, path);
            await page.evaluate(() => document.fonts.ready);
            const text = await page.locator('main').innerText();
            if (path === '/dashboard' && index === 0) results.push({ phase, dashboard: text.slice(0, 1800) });
            const sizes = phase === 'before' ? [[1440, 900]] : [[1920,1080],[1440,900],[1366,768],[1024,768],[768,1024],[390,844],[360,800]];
            for (const [width, height] of sizes) {
                await page.setViewportSize({ width, height });
                await page.evaluate(() => new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve))));
                const metrics = await page.evaluate(() => {
                    const overflow = document.documentElement.scrollWidth > innerWidth + 1;
                    return { overflow, width: innerWidth, ...(overflow ? { offenders: [...document.querySelectorAll('body *')].filter(el => el.getClientRects().length && el.getBoundingClientRect().right > innerWidth + 1).slice(0,5).map(el => ({ tag: el.tagName, class: typeof el.className === 'string' ? el.className : '', right: el.getBoundingClientRect().right })) } : {}) };
                });
                results.push({ role: index === 0 ? 'admin' : 'analyst', path, width, height, ...metrics });
                if (index === 0) {
                    const folder = phase === 'after' && width < 768 ? 'docs/evidence/v4/v3-regression/mobile' : root;
                    await mkdir(folder, { recursive: true });
                    await page.screenshot({ path: `${folder}/${path.slice(1).replaceAll('/', '-')}-${width}.png`, fullPage: true });
                }
            }
            if (phase !== 'before' && index === 0) {
                await page.setViewportSize({ width: 1440, height: 900 });
                await page.evaluate(() => new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve))));
                await page.evaluate(() => { document.documentElement.classList.add('dark'); window.dispatchEvent(new CustomEvent('ardila-theme-changed', { detail: { theme: 'dark' } })); });
                await mkdir('docs/evidence/v4/v3-regression/dark', { recursive: true });
                await page.screenshot({ path: `docs/evidence/v4/v3-regression/dark/${path.slice(1).replaceAll('/', '-')}.png`, fullPage: true });
                await page.setViewportSize({ width: 390, height: 844 });
                await page.evaluate(() => new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve))));
                results.push({ path, theme: 'dark', width: 390, height: 844, overflow: await page.evaluate(() => document.documentElement.scrollWidth > innerWidth + 1) });
                await page.screenshot({ path: `docs/evidence/v4/v3-regression/dark/${path.slice(1).replaceAll('/', '-')}-390.png`, fullPage: true });
                await page.evaluate(() => document.documentElement.classList.remove('dark'));
            }
        }
        if (index === 1) {
            expectedForbidden = true;
            for (const path of ['/users', '/audit-logs']) {
                assert.equal((await page.goto(`${base}${path}`)).status(), 403);
                await page.waitForLoadState('networkidle');
            }
            expectedForbidden = false;
        }
        await page.goto(`${base}/dashboard`);
        await page.waitForLoadState('networkidle');
        await page.locator('details.profile-menu summary').click();
        await page.locator(`form[action="${base}/logout"] button`).click();
        await page.waitForURL('**/login');
        await page.waitForLoadState('networkidle');
        await context.close();
    }
} finally {
    await browser.close();
    await writeFile(`${root}/browser-results.json`, JSON.stringify({ results, errors, navigationCancellations }, null, 2));
}
console.log(JSON.stringify({ phase, checks: results.length, overflow: results.filter(r => r.overflow), errors, optionalFaviconNavigationCancellations: navigationCancellations.length }, null, 2));
if (phase === 'after') {
    assert.equal(results.filter(r => r.overflow).length, 0, 'Horizontal overflow detected.');
    assert.equal(errors.length, 0, 'Browser errors detected.');
}

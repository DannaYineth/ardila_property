import { chromium } from 'playwright-core';
import { readFile, mkdir, writeFile } from 'node:fs/promises';
import assert from 'node:assert/strict';

const base = 'http://127.0.0.1:8000';
const root = process.env.ARDILA_QA_EVIDENCE_ROOT || 'docs/evidence/v4';
const onlyPath = process.argv[2];
const sizes = [[1920,1080],[1440,900],[1366,768],[1024,768],[768,1024],[430,932],[390,844],[360,800]];
for (const folder of ['desktop', 'mobile', 'tablet', 'dark', 'interactions']) await mkdir(`${root}/${folder}`, { recursive: true });
const seed = await readFile('database/seeders/DatabaseSeeder.php', 'utf8');
const accounts = [...seed.matchAll(/\['email' => '([^']+)'\],[\s\S]*?'password' => Hash::make\('([^']+)'\)/g)];
assert(accounts.length >= 2, 'Synthetic demo accounts must exist in the seeder.');
const browser = await chromium.launch({ channel: 'chrome', headless: true });
const results = [], errors = [], performanceSamples = [], navigationCancellations = [];
const frame = page => page.evaluate(() => new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve))));
const slug = path => path.slice(1).replaceAll('/', '-') || 'home';

async function measureNavigation(page, context, path) {
    const cdp = await context.newCDPSession(page);
    await cdp.send('Network.enable');
    await cdp.send('Network.setCacheDisabled', { cacheDisabled: false });
    await cdp.send('Network.emulateNetworkConditions', { offline: false, latency: 0, downloadThroughput: -1, uploadThroughput: -1 });
    await cdp.send('Emulation.setCPUThrottlingRate', { rate: 1 });
    await page.setViewportSize({ width: 1440, height: 900 });
    await page.goto(`${base}${path}`);
    await page.evaluate(() => document.fonts.ready);
    for (let run = 1; run <= 3; run++) {
        assert.equal((await page.reload()).status(), 200);
        await page.evaluate(() => document.fonts.ready);
        await frame(page);
        await page.waitForTimeout(250);
        performanceSamples.push({ path, run, ...await page.evaluate(() => {
            const navigation = performance.getEntriesByType('navigation')[0];
            const resources = performance.getEntriesByType('resource');
            return {
                ttfbMs: navigation.responseStart - navigation.requestStart,
                domInteractiveMs: navigation.domInteractive,
                loadMs: navigation.loadEventEnd,
                fcpMs: performance.getEntriesByName('first-contentful-paint')[0]?.startTime ?? null,
                lcpMs: window.__v4Lab?.lcp ?? null,
                cls: window.__v4Lab?.cls ?? null,
                resourceEncodedBytes: resources.reduce((sum, resource) => sum + resource.encodedBodySize, 0),
                remoteFontRequests: resources.filter(resource => /fonts\.(googleapis|gstatic)\.com/.test(resource.name)).length,
            };
        }) });
    }
    await cdp.detach();
}

async function capture(page, { path, role, locale = 'es', save = false, themes = ['light', 'dark'] }) {
    assert.equal((await page.goto(`${base}${path}`)).status(), 200, path);
    await page.evaluate(() => document.fonts.ready);
    for (const theme of themes) {
        await page.evaluate(theme => {
            document.documentElement.classList.toggle('dark', theme === 'dark');
            window.dispatchEvent(new CustomEvent('ardila-theme-changed', { detail: { theme } }));
        }, theme);
        for (const [width, height] of locale === 'es' ? sizes : [[1440,900],[390,844]]) {
            await page.setViewportSize({ width, height });
            await frame(page);
            const metrics = await page.evaluate(() => {
                const overflow = document.documentElement.scrollWidth > innerWidth + 1;
                return { overflow, ...(overflow ? {
                    offenders: [...document.querySelectorAll('body *')].filter(el => el.getClientRects().length && el.getBoundingClientRect().right > innerWidth + 1).slice(0, 5).map(el => ({ tag: el.tagName, id: el.id, right: el.getBoundingClientRect().right })),
                } : {}) };
            });
            results.push({ role, path, locale, theme, width, height, ...metrics });
            if (save) {
                const folder = theme === 'dark' ? 'dark' : width < 768 ? 'mobile' : width <= 1024 ? 'tablet' : 'desktop';
                await page.screenshot({ path: `${root}/${folder}/${slug(path)}-${width}${locale === 'en' ? '-en' : ''}.png`, fullPage: true });
            }
        }
    }
}

try {
    for (const [index, account] of accounts.slice(0, 2).entries()) {
        const role = index === 0 ? 'admin' : 'analyst';
        const context = await browser.newContext({ viewport: { width: 1440, height: 900 }, reducedMotion: 'reduce' });
        await context.addInitScript(() => {
            window.__v4Lab = { lcp: null, cls: 0 };
            new PerformanceObserver(list => { for (const entry of list.getEntries()) window.__v4Lab.lcp = entry.startTime; }).observe({ type: 'largest-contentful-paint', buffered: true });
            new PerformanceObserver(list => { for (const entry of list.getEntries()) if (!entry.hadRecentInput) window.__v4Lab.cls += entry.value; }).observe({ type: 'layout-shift', buffered: true });
        });
        const page = await context.newPage();
        const faviconResponse = await context.request.get(`${base}/brand/favicon.svg`);
        assert.equal(faviconResponse.status(), 200, 'The local SVG favicon must be served.');
        assert.match(await faviconResponse.text(), /<svg/, 'The favicon must contain valid SVG markup.');
        let expectedHttp = null;
        page.on('pageerror', error => errors.push({ role, type: 'page', message: error.message }));
        page.on('console', message => { if (message.type() === 'error' && !expectedHttp) errors.push({ role, type: 'console', message: message.text() }); });
        page.on('requestfailed', request => {
            const failure = { role, type: 'network', path: new URL(request.url()).pathname, failure: request.failure()?.errorText };
            // A new document can cancel Chromium's optional favicon request. Its resource is verified above.
            if (failure.path === '/brand/favicon.svg' && failure.failure === 'net::ERR_ABORTED') navigationCancellations.push(failure);
            else errors.push(failure);
        });
        page.on('response', response => {
            if (response.status() >= 400 && !(expectedHttp?.status === response.status() && expectedHttp.path === new URL(response.url()).pathname)) errors.push({ role, type: 'http', path: new URL(response.url()).pathname, status: response.status() });
        });
        if (index === 0 && !onlyPath) {
            for (const path of ['/login', '/forgot-password', '/reset-password/v4-invalid-test-token']) await capture(page, { path, role: 'guest', save: true });
            await measureNavigation(page, context, '/login');
        }
        await page.goto(`${base}/login`);
        await page.locator('[name=email]').fill(account[1]);
        await page.locator('[name=password]').fill(account[2]);
        await Promise.all([page.waitForURL('**/dashboard'), page.locator('button[type=submit]').click()]);
        await page.goto(`${base}/locale/es`);
        const paths = ['/dashboard', '/properties', '/properties/create', '/reports', '/evaluations', '/profile'];
        if (index === 0) paths.push('/users', '/audit-logs');
        await page.goto(`${base}/properties`);
        const propertyLinks = await page.locator('main a[href]').evaluateAll(links => [...new Set(links.map(a => a.href).filter(h => /\/properties\/\d+$/.test(h)))]);
        const detail = propertyLinks[0];
        if (detail) {
            paths.push(new URL(detail).pathname, `${new URL(detail).pathname}/edit`);
            await page.goto(detail);
            let comparable = await page.locator('main a[href]').evaluateAll(links => links.map(a => a.href).find(h => /\/comparables\/\d+\/edit$/.test(h)));
            for (const candidate of propertyLinks.slice(1)) {
                if (comparable) break;
                await page.goto(candidate);
                comparable = await page.locator('main a[href]').evaluateAll(links => links.map(a => a.href).find(h => /\/comparables\/\d+\/edit$/.test(h)));
            }
            if (comparable) paths.push(new URL(comparable).pathname);
        }
        await page.goto(`${base}/evaluations`);
        const evaluation = await page.locator('main a[href]').evaluateAll(links => links.map(a => a.href).find(h => /\/evaluations\/\d+$/.test(h)));
        if (evaluation) paths.push(new URL(evaluation).pathname);
        for (const path of paths.filter(path => !onlyPath || path === onlyPath)) await capture(page, { path, role, save: index === 0 });
        await page.goto(`${base}/locale/en`);
        for (const path of paths.filter(path => !onlyPath || path === onlyPath)) {
            await capture(page, { path, role, locale: 'en', save: index === 0 && ['/dashboard', '/properties/create'].includes(path) });
            assert.equal(await page.locator('html').getAttribute('lang'), 'en');
        }
        await page.goto(`${base}/locale/es`);
        if (index === 0 && !onlyPath) for (const path of ['/dashboard', '/properties']) await measureNavigation(page, context, path);
        if (index === 1) {
            for (const path of ['/users', '/audit-logs']) {
                expectedHttp = { path, status: 403 };
                assert.equal((await page.goto(`${base}${path}`)).status(), 403);
                results.push({ role, path, expectedStatus: 403 });
            }
            expectedHttp = null;
        }
        await page.goto(`${base}/dashboard`);
        await page.setViewportSize({ width: 1440, height: 900 });
        await page.locator('details.profile-menu summary').click();
        await page.locator(`form[action="${base}/logout"] button`).click();
        await page.waitForURL('**/login');
        await context.close();
    }
} finally {
    await browser.close();
    await writeFile(`${root}/desktop/browser-results.json`, JSON.stringify({ methodology: 'Chrome headless, actual local app, synthetic demo accounts; no Gemini calls or property writes. Theme and viewport emulation is not physical-device validation. Optional SVG favicon net::ERR_ABORTED cancellations during document replacement are recorded separately; direct authenticated and guest resource requests assert HTTP 200 and SVG markup.', sizes, results, errors, navigationCancellations }, null, 2));
    const summaries = [...new Set(performanceSamples.map(sample => sample.path))].map(path => {
        const runs = performanceSamples.filter(sample => sample.path === path);
        const statistics = Object.fromEntries(['ttfbMs', 'domInteractiveMs', 'loadMs', 'fcpMs', 'lcpMs', 'cls', 'resourceEncodedBytes'].map(metric => {
            const values = runs.map(run => run[metric]).filter(value => value !== null).sort((a,b) => a-b);
            return [metric, values.length ? { median: values[Math.floor(values.length / 2)], min: values[0], max: values.at(-1) } : null];
        }));
        return { path, runs: runs.length, statistics };
    });
    await writeFile(`${root}/desktop/performance-results.json`, JSON.stringify({ methodology: 'Single-session local lab observations; not field/RUM/Core Web Vitals conformance. 3 reloads per route after cache priming; desktop 1440x900, headless Chrome, reduced motion, CPU rate 1, network latency 0 and unrestricted throughput, HTTP/browser cache enabled. LCP/CLS observed 250ms after fonts and two frames, not full-session metrics. PHP development server and host load affect timings.', samples: performanceSamples, summaries }, null, 2));
}
console.log(JSON.stringify({ checks: results.length, overflow: results.filter(result => result.overflow), errors, performanceRuns: performanceSamples.length, optionalFaviconNavigationCancellations: navigationCancellations.length }, null, 2));
assert.equal(results.filter(result => result.overflow).length, 0, 'Horizontal overflow detected.');
assert.equal(errors.length, 0, 'Browser errors detected.');
assert.equal(performanceSamples.filter(sample => sample.remoteFontRequests > 0).length, 0, 'Runtime remote font requests detected.');

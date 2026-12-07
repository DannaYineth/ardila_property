import { chromium } from 'playwright-core';
import { readFile, mkdir, writeFile } from 'node:fs/promises';
import assert from 'node:assert/strict';

const base = process.env.ARDILA_PHOTO_QA_BASE || 'http://127.0.0.1:8000';
const origin = new URL(base);
assert.equal(origin.hostname, '127.0.0.1', 'Photography QA is restricted to the local app.');
const allowWrites = process.env.ARDILA_PHOTO_QA_WRITE === 'ardila_property_test';
if (allowWrites) {
    assert.notEqual(origin.port, '8000', 'Uploads must never use the main development server.');
    assert(process.env.ARDILA_PHOTO_QA_PROPERTY_ID, 'A designated isolated-test property is required.');
    assert(process.env.ARDILA_PHOTO_QA_UPLOAD, 'A local WebP fixture is required.');
}
const root = `${process.env.ARDILA_QA_EVIDENCE_ROOT || 'docs/evidence/v4'}/photography`;
await mkdir(root, { recursive: true });
const seed = await readFile('database/seeders/DatabaseSeeder.php', 'utf8');
const accounts = [...seed.matchAll(/\['email' => '([^']+)'\],[\s\S]*?'password' => Hash::make\('([^']+)'\)/g)];
assert(accounts.length >= 2);
const results = [], errors = [];
const browser = await chromium.launch({ channel: 'chrome', headless: true });
const sizes = [[360,800],[390,844],[430,932],[768,1024],[1024,768],[1366,768],[1440,900],[1920,1080]];

try {
    for (const [index, account] of accounts.slice(0, 2).entries()) {
        const role = index === 0 ? 'admin' : 'analyst';
        const context = await browser.newContext({ viewport: { width: 1440, height: 900 }, reducedMotion: 'reduce' });
        const page = await context.newPage();
        page.on('pageerror', error => errors.push({ role, type: 'page', message: error.message }));
        page.on('dialog', dialog => dialog.accept());
        await page.goto(`${base}/login`);
        if (index === 0) {
            await page.screenshot({ path: `${root}/login-photography-01.png`, fullPage: true });
            await page.getByRole('button', { name: 'Fotografía arquitectónica 2' }).click();
            await page.screenshot({ path: `${root}/login-photography-02.png`, fullPage: true });
            await page.getByRole('button', { name: 'Fotografía arquitectónica 1' }).click();
        }
        await page.locator('[name=email]').fill(account[1]);
        await page.locator('[name=password]').fill(account[2]);
        await Promise.all([page.waitForURL('**/dashboard'), page.locator('button[type=submit]').click()]);
        if (index === 0) {
            await page.screenshot({ path: `${root}/dashboard-minneapolis-day.png`, fullPage: true });
            await page.setViewportSize({ width: 390, height: 844 });
            await page.screenshot({ path: `${root}/dashboard-mobile.png`, fullPage: true });
            await page.setViewportSize({ width: 1440, height: 900 });
            await page.evaluate(() => document.documentElement.classList.add('dark'));
            await page.screenshot({ path: `${root}/dashboard-minneapolis-night.png`, fullPage: true });
            await page.evaluate(() => document.documentElement.classList.remove('dark'));
        }
        await page.goto(`${base}/locale/es`);
        await page.goto(`${base}/properties`);
        const firstDetail = page.locator('main a[href]').filter({ hasText: /./ });
        const firstAddress = await firstDetail.evaluateAll(links => links.find(a => /\/properties\/\d+$/.test(new URL(a.href).pathname))?.textContent.trim());
        assert(firstAddress, 'A synthetic property must exist for portfolio-view QA.');
        const filters = new URLSearchParams({ view: 'table', search: firstAddress, sort_by: 'address', sort_dir: 'asc', min_price: '0', page: '1' });
        await page.goto(`${base}/properties?${filters}`);
        if (index === 0) await page.screenshot({ path: `${root}/portfolio-table.png`, fullPage: true });
        await page.getByRole('link', { name: 'Tarjetas', exact: true }).click();
        await page.waitForURL('**/properties?**');
        let query = new URL(page.url()).searchParams;
        for (const [key, value] of filters) assert.equal(query.get(key), key === 'view' ? 'cards' : value, `Cards must retain ${key}.`);
        assert(await page.locator('[data-portfolio-view=cards] article').count() > 0);
        assert.equal(await page.getByRole('link', { name: 'Tarjetas', exact: true }).getAttribute('aria-current'), 'page');
        const sources = await page.locator('[data-portfolio-view=cards] article img').evaluateAll(images => images.map(image => ({ path: new URL(image.src).pathname, origin: new URL(image.src).origin, width: image.getAttribute('width'), height: image.getAttribute('height'), loading: image.loading })));
        assert(sources.every(image => image.origin === new URL(base).origin && (/^\/properties\/\d+\/images\/\d+$/.test(image.path) || /^\/assets\/images\/properties\/exterior-0[1-6]\.webp$/.test(image.path))));
        assert(sources.every(image => image.width === '600' && image.height === '400' && image.loading === 'lazy'));
        results.push({ role, scenario: 'Table/cards switch preserves filter, sort and page; card images use private property routes or illustrative local photographs', passed: true });
        await page.locator('main form[method=GET] input[name=search]').fill(firstAddress);
        await page.locator('main form[method=GET] button[type=submit]').click();
        await page.waitForURL('**/properties?**');
        query = new URL(page.url()).searchParams;
        assert.equal(query.get('view'), 'cards');
        assert.equal(query.get('search'), firstAddress);
        assert.equal(query.get('sort_by'), 'address');
        assert.equal(query.get('sort_dir'), 'asc');
        results.push({ role, scenario: 'Filtering from cards preserves the active view and sort', passed: true });
        for (const theme of ['light', 'dark']) {
            await page.evaluate(theme => document.documentElement.classList.toggle('dark', theme === 'dark'), theme);
            for (const [width, height] of sizes) {
                await page.setViewportSize({ width, height });
                await page.evaluate(() => new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve))));
                const overflow = await page.evaluate(() => document.documentElement.scrollWidth > innerWidth + 1);
                results.push({ role, scenario: 'cards-responsive', theme, width, height, overflow });
                assert.equal(overflow, false, `Cards overflow at ${width}px (${theme}).`);
                if (index === 0) await page.screenshot({ path: `${root}/portfolio-cards-${theme}-${width}.png`, fullPage: true });
            }
        }
        await page.getByRole('link', { name: 'Tabla', exact: true }).click();
        await page.waitForURL('**/properties?**');
        query = new URL(page.url()).searchParams;
        assert.equal(query.get('view'), 'table');
        assert.equal(query.get('search'), firstAddress);
        assert.equal(await page.locator('[data-portfolio-view=cards]').count(), 0);
        results.push({ role, scenario: 'Return to table preserves filters', passed: true });
        const detailUrl = await page.locator('main a[href]').evaluateAll(links => links.find(a => /\/properties\/\d+$/.test(new URL(a.href).pathname))?.href);
        assert(detailUrl);
        let failPhoto = true;
        await page.route('**/assets/images/properties/exterior-01.webp', async route => {
            if (failPhoto) await route.fulfill({ status: 503, contentType: 'text/plain', headers: { 'cache-control': 'no-store' }, body: 'Synthetic image outage' });
            else await route.continue();
        });
        await page.goto(detailUrl);
        const demo = page.locator('[data-demo-gallery]');
        await demo.locator('summary').click();
        await demo.getByRole('button', { name: 'Reintentar carga', exact: true }).waitFor({ state: 'visible' });
        assert(await demo.getByRole('button', { name: 'Ampliar fotografía', exact: true }).isDisabled());
        if (index === 0) await page.screenshot({ path: `${root}/gallery-load-failure.png`, fullPage: true });
        failPhoto = false;
        await demo.getByRole('button', { name: 'Reintentar carga', exact: true }).click();
        await demo.getByRole('button', { name: 'Reintentar carga', exact: true }).waitFor({ state: 'hidden' });
        await page.waitForFunction(() => {
            const image = document.querySelector('[data-demo-gallery] [data-gallery-main]');
            return image.complete && image.naturalWidth > 0;
        });
        await demo.getByRole('button', { name: 'Ampliar fotografía', exact: true }).click();
        assert(await demo.locator('dialog').isVisible());
        await demo.getByRole('button', { name: 'Cerrar', exact: true }).click();
        results.push({ role, scenario: 'Image failure exposes retry, blocks lightbox, then recovers and opens lightbox without property writes', passed: true });
        await context.close();
    }
    if (allowWrites) {
        const context = await browser.newContext({ viewport: { width: 1440, height: 900 }, reducedMotion: 'reduce' });
        const page = await context.newPage();
        page.on('pageerror', error => errors.push({ role: 'admin-test-db', type: 'page', message: error.message }));
        page.on('dialog', dialog => dialog.accept());
        await page.goto(`${base}/login`);
        await page.locator('[name=email]').fill(accounts[0][1]);
        await page.locator('[name=password]').fill(accounts[0][2]);
        await Promise.all([page.waitForURL('**/dashboard'), page.locator('button[type=submit]').click()]);
        await page.goto(`${base}/locale/es`);
        const propertyPath = `/properties/${Number(process.env.ARDILA_PHOTO_QA_PROPERTY_ID)}`;
        const propertyResponse = await page.goto(`${base}${propertyPath}`);
        assert.equal(propertyResponse.status(), 200, `QA property route failed: ${propertyResponse.status()} ${propertyResponse.url()} (${await page.title()})`);
        assert.equal(await page.locator('[data-photo-delete]').count(), 0, 'The designated fixture must start without images; never remove pre-existing media.');
        const fixture = await readFile(process.env.ARDILA_PHOTO_QA_UPLOAD);
        const upload = page.locator('[data-photo-upload]');
        await upload.locator('..').locator('summary').click();
        await upload.locator('input[type=file]').setInputFiles([
            { name: 'qa-illustrative-01.webp', mimeType: 'image/webp', buffer: fixture },
            { name: 'qa-illustrative-02.webp', mimeType: 'image/webp', buffer: fixture },
        ]);
        await upload.locator('[name=alt_text]').fill('Fotografía ilustrativa usada exclusivamente en QA de galería.');
        await upload.locator('[name=source]').fill('Fixture local autorizado de QA; no documenta este inmueble.');
        await upload.locator('input[type=checkbox][name=is_illustrative]').check();
        await upload.locator('[name=rights_confirmed]').check();
        await page.screenshot({ path: `${root}/photo-upload-form-test-db.png`, fullPage: true });
        const uploadResponse = page.waitForResponse(response => new URL(response.url()).pathname === `${propertyPath}/images` && response.request().method() === 'POST');
        await Promise.all([
            page.waitForNavigation(),
            (async () => {
                await upload.locator('button[type=submit]').click();
                assert.equal((await uploadResponse).status(), 201, 'The real test-database upload must succeed.');
            })(),
        ]);
        const gallery = page.locator('[data-property-gallery]');
        assert.equal(await gallery.locator('[data-gallery-thumb]').count(), 2);
        await page.screenshot({ path: `${root}/property-gallery-desktop.png`, fullPage: true });
        await page.locator('[data-demo-gallery] summary').click();
        await page.screenshot({ path: `${root}/demo-gallery-desktop.png`, fullPage: true });
        await page.locator('[data-demo-gallery] summary').click();
        const urls = await gallery.locator('[data-gallery-thumb] img').evaluateAll(images => images.map(image => image.src));
        assert.equal(new Set(urls).size, 2);
        for (const url of urls) {
            const response = await context.request.get(url);
            assert.equal(response.status(), 200);
            assert.match(response.headers()['content-type'], /image\/webp/);
            assert.match(response.headers()['cache-control'], /private/);
            assert.match(response.headers()['cache-control'], /no-store/);
        }
        results.push({ role: 'admin-test-db', scenario: 'Two real browser-optimized illustrative uploads persisted and private WebP routes served', passed: true });
        await gallery.locator('[data-gallery-thumb]').nth(1).click();
        await page.waitForFunction(url => document.querySelector('[data-property-gallery] [data-gallery-main]').src === url, urls[1]);
        const opener = gallery.getByRole('button', { name: 'Ampliar fotografía', exact: true });
        await opener.click();
        const dialog = gallery.locator('dialog[open]');
        assert(await dialog.isVisible());
        await page.keyboard.press('ArrowLeft');
        await page.waitForFunction(url => document.querySelector('[data-property-gallery] [data-gallery-main]').src === url, urls[0]);
        await page.screenshot({ path: `${root}/gallery-lightbox-test-db.png`, fullPage: true });
        await page.keyboard.press('Escape');
        assert.equal(await gallery.locator('dialog[open]').count(), 0);
        assert.equal(await opener.evaluate(el => el === document.activeElement), true);
        results.push({ role: 'admin-test-db', scenario: 'Thumbnails, lightbox, arrow navigation and native Escape/focus return', passed: true });
        for (const [width, height] of sizes) {
            await page.setViewportSize({ width, height });
            assert.equal(await page.evaluate(() => document.documentElement.scrollWidth > innerWidth + 1), false, `Gallery overflow at ${width}px.`);
            await page.screenshot({ path: `${root}/gallery-test-db-${width}.png`, fullPage: true });
        }
        await page.setViewportSize({ width: 1440, height: 900 });
        const manager = page.locator('[data-photo-upload]').locator('..');
        await manager.locator('summary').click();
        const coverButton = page.locator('[data-photo-cover]').first();
        const chosenId = await coverButton.getAttribute('data-photo-cover');
        await Promise.all([page.waitForNavigation(), coverButton.click()]);
        const chosenUrl = `${base}${propertyPath}/images/${chosenId}`;
        await page.waitForFunction(url => document.querySelector('[data-property-gallery] [data-gallery-main]').src === url, chosenUrl);
        results.push({ role: 'admin-test-db', scenario: 'Set cover persisted and becomes first gallery image', passed: true });
        for (const [iteration, expectedRemaining] of [[0,1],[1,0]]) {
            await page.locator('[data-photo-upload]').locator('..').locator('summary').click();
            const remove = page.locator('[data-photo-delete]').first();
            const removedId = await remove.getAttribute('data-photo-delete');
            await Promise.all([page.waitForNavigation(), remove.click()]);
            assert.equal(await page.locator('[data-photo-delete]').count(), expectedRemaining);
            const removedResponse = await context.request.get(`${base}${propertyPath}/images/${removedId}`);
            assert.equal(removedResponse.status(), 404);
            results.push({ role: 'admin-test-db', scenario: `Remove uploaded fixture ${iteration + 1} and deny its private route`, passed: true });
        }
        assert.equal(await gallery.locator('[data-gallery-main]').count(), 0);
        assert(await gallery.getByText('Sin fotografía registrada. La ilustración no representa este inmueble.', { exact: true }).isVisible());
        await context.close();
    }
} finally {
    await browser.close();
    await writeFile(`${root}/photography-results.json`, JSON.stringify({ methodology: `Actual local UI using synthetic accounts, not verified real listings. ${allowWrites ? 'The dedicated upload fixture ran only against ardila_property_test and was deleted through the UI.' : 'Read-only property QA; no upload or deletion fixture was executed.'} No Gemini requests. Table/cards switching and filtering use the backend; gallery outages are network doubles.`, writesEnabled: allowWrites, results, errors }, null, 2));
}
assert.deepEqual(errors, []);
console.log(JSON.stringify({ checks: results.length, errors }, null, 2));

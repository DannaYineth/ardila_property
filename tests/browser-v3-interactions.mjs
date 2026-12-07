import { chromium } from 'playwright-core';
import { readFile, mkdir, writeFile } from 'node:fs/promises';
import assert from 'node:assert/strict';

const base = 'http://127.0.0.1:8000';
await mkdir('docs/evidence/v4/v3-regression/after', { recursive: true });
const seed = await readFile('database/seeders/DatabaseSeeder.php', 'utf8');
const account = [...seed.matchAll(/\['email' => '([^']+)'\],[\s\S]*?'password' => Hash::make\('([^']+)'\)/g)][0];
const browser = await chromium.launch({ channel: 'chrome', headless: true });
const results = [];
const errors = [];
const context = await browser.newContext({ viewport: { width: 1440, height: 900 }, reducedMotion: 'reduce' });
const page = await context.newPage();
page.on('pageerror', error => errors.push(error.message));
page.on('dialog', dialog => dialog.dismiss());
const check = async (name, run) => { await run(); results.push({ name, passed: true }); };
try {
    await page.goto(`${base}/login`);
    await page.locator('[name=email]').fill(account[1]);
    await page.locator('[name=password]').fill(account[2]);
    await check('Password visibility toggle', async () => {
        await page.locator('button[aria-controls=password]').click();
        assert.equal(await page.locator('[name=password]').getAttribute('type'), 'text');
        await page.locator('button[aria-controls=password]').click();
        assert.equal(await page.locator('[name=password]').getAttribute('type'), 'password');
    });
    await Promise.all([page.waitForURL('**/dashboard'), page.locator('button[type=submit]').click()]);
    await page.goto(`${base}/locale/es`);
    await check('Sidebar collapse persists', async () => {
        await page.locator('button[title]').filter({ has: page.locator('[data-lucide=panel-left], .lucide-panel-left') }).click();
        await page.reload();
        assert(await page.locator('body').evaluate(el => el.classList.contains('sidebar-collapsed')));
        await page.locator('.sidebar footer button').click();
    });
    await check('Mobile navigation focus, Escape and administrative links', async () => {
        await page.setViewportSize({ width: 390, height: 844 });
        assert(await page.locator('aside').evaluate(el => el.inert));
        await page.locator('[x-ref=menuButton]').click();
        await page.waitForFunction(() => document.querySelector('aside').contains(document.activeElement));
        assert.equal(await page.locator('aside').evaluate(el => el.inert), false);
        assert(await page.locator('aside').evaluate(el => el.contains(document.activeElement)));
        for (let i = 0; i < 18; i++) await page.keyboard.press('Tab');
        assert(await page.locator('aside').evaluate(el => el.contains(document.activeElement)));
        await page.keyboard.press('Escape');
        await page.waitForFunction(() => document.querySelector('[x-ref=menuButton]') === document.activeElement);
        assert.equal(await page.locator('[x-ref=menuButton]').evaluate(el => el === document.activeElement), true);
        await page.locator('[x-ref=menuButton]').click();
        await page.locator(`aside a[href="${base}/users"]`).click();
        await page.waitForURL('**/users');
    });
    await check('New user dialog, least privileged default, Escape focus return', async () => {
        await page.setViewportSize({ width: 1440, height: 900 });
        const opener = page.locator('button[aria-haspopup=dialog]').first();
        await opener.click();
        const dialog = page.locator('dialog[open]');
        assert(await dialog.isVisible());
        assert.equal(await dialog.locator('[name=role_id] option:checked').evaluate(el => el.dataset.role || el.textContent.trim()), 'Analista Inmobiliario');
        await page.screenshot({ path: 'docs/evidence/v4/v3-regression/after/users-dialog.png', fullPage: true });
        await page.keyboard.press('Escape');
        assert.equal(await opener.evaluate(el => el === document.activeElement), true);
    });
    await check('Audit metadata is hidden until detail dialog opens', async () => {
        await page.goto(`${base}/audit-logs`);
        assert.equal(await page.locator('pre:visible').count(), 0);
        await page.locator('button[aria-haspopup=dialog]').first().click();
        assert(await page.locator('dialog[open] pre').first().isVisible());
        await page.keyboard.press('Escape');
    });
    await check('Theme persists after navigation', async () => {
        await page.locator('header button[title]').click();
        assert(await page.locator('html').evaluate(el => el.classList.contains('dark')));
        await page.goto(`${base}/profile`);
        assert(await page.locator('html').evaluate(el => el.classList.contains('dark')));
        await page.locator('header button[title]').click();
    });
    await check('Filters submit and clear', async () => {
        await page.goto(`${base}/properties`);
        await page.locator('[name=search]').fill('no-such-synthetic-address-v3');
        await page.locator('main form[method=GET] button[type=submit]').click();
        await page.waitForURL('**/properties?**');
        assert.equal(await page.locator('tbody a').count(), 1); // Reset filters CTA in empty table.
        await page.locator(`a[href="${base}/properties"]`).filter({ hasText: /Restablecer|Limpiar filtros/ }).first().click();
    });
    await check('Invalid property form focuses its linked error summary', async () => {
        await page.goto(`${base}/properties/create`);
        await page.locator('main button[type=submit]').click();
        const summary = page.locator('[x-ref=validationSummary]');
        await page.waitForFunction(() => document.querySelector('[x-ref=validationSummary]') === document.activeElement);
        assert(await summary.isVisible());
        await summary.locator('a').first().click();
        assert(await page.evaluate(() => ['INPUT', 'SELECT', 'TEXTAREA'].includes(document.activeElement.tagName)));
    });
    await check('IA preview, failed confirmation and successful selective confirmation (network doubles)', async () => {
        await page.goto(`${base}/properties/create`);
        await page.route('**/ai/extract', route => route.fulfill({ json: { extraction_id: 999999, provider: 'simulated', is_simulated: true, latency_ms: 12, extracted: { area_value: 1720, area_unit: 'sqft', bedrooms: 3, bathrooms: 2.5, garage: '2-car detached garage', property_condition: null } } }));
        let confirm = false;
        await page.route('**/ai/999999/confirm', route => route.fulfill({ status: confirm ? 200 : 422, json: confirm ? { status: 'confirmed' } : { message: 'Synthetic validation failure' } }));
        await page.locator('#original_description').fill('Bright 1,720 sq ft home with 3 bedrooms, 2.5 baths, and a 2-car detached garage. Recently updated kitchen in good condition.');
        await page.locator('button').filter({ hasText: 'Extraer características con IA' }).click();
        await page.waitForFunction(() => document.querySelector('[x-data^="propertyAiExtractor"]')._x_dataStack[0].showPreview);
        assert.equal(await page.locator('#field_bedrooms').inputValue(), '');
        const fragments = await page.evaluate(() => document.querySelector('[x-data^="propertyAiExtractor"]')._x_dataStack[0].evidenceFragments);
        assert(fragments.length >= 3);
        assert(fragments.every(fragment => 'Bright 1,720 sq ft home with 3 bedrooms, 2.5 baths, and a 2-car detached garage. Recently updated kitchen in good condition.'.includes(fragment)));
        await page.screenshot({ path: 'docs/evidence/v4/v3-regression/after/ai-preview-simulated.png', fullPage: true });
        await page.locator('button').filter({ hasText: /Confirmar.*aplicar/ }).click();
        await page.waitForFunction(() => !document.querySelector('[x-data^="propertyAiExtractor"]')._x_dataStack[0].confirming);
        assert.equal(await page.locator('#field_bedrooms').inputValue(), '');
        assert(await page.getByText('Synthetic validation failure').isVisible());
        confirm = true;
        await page.locator('button').filter({ hasText: /Confirmar.*aplicar/ }).click();
        await page.waitForFunction(() => document.querySelector('[x-data^="propertyAiExtractor"]')._x_dataStack[0].confirmedNotice);
        assert.equal(await page.locator('#field_bedrooms').inputValue(), '3');
        assert.equal(await page.locator('#field_property_condition').inputValue(), '');
        assert.equal(await page.locator('[name=listing_price]').inputValue(), '');
        // Do not submit any property. Disarm only the local dirty-navigation warning after testing it.
        await page.evaluate(() => { document.querySelector('[x-data^="propertyAiExtractor"]')._x_dataStack[0].isDirty = false; });
    });
    await check('English context and return to Spanish', async () => {
        await page.goto(`${base}/locale/en`);
        await page.goto(`${base}/dashboard`);
        assert(await page.getByText('Active portfolio', { exact: true }).isVisible());
        await page.goto(`${base}/locale/es`);
    });
    assert.deepEqual(errors, []);
} finally {
    await mkdir('docs/evidence/v4/v3-regression/after', { recursive: true });
    await writeFile('docs/evidence/v4/v3-regression/after/interaction-results.json', JSON.stringify({ results, errors }, null, 2));
    await browser.close();
}
console.log(JSON.stringify({ checks: results.length, errors }));

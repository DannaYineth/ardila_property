import { chromium } from 'playwright-core';
import { readFile, writeFile, mkdir } from 'node:fs/promises';
import assert from 'node:assert/strict';

const base = 'http://127.0.0.1:8000';
const root = process.env.ARDILA_QA_EVIDENCE_ROOT || 'docs/evidence/v4';
const seed = await readFile('database/seeders/DatabaseSeeder.php', 'utf8');
const account = [...seed.matchAll(/\['email' => '([^']+)'\],[\s\S]*?'password' => Hash::make\('([^']+)'\)/g)][0];
const browser = await chromium.launch({ channel: 'chrome', headless: true });
const context = await browser.newContext({ viewport: { width: 1440, height: 900 }, reducedMotion: 'reduce' });
const page = await context.newPage();
const samples = [];
await mkdir(`${root}/desktop`, { recursive: true });
await mkdir(`${root}/mobile`, { recursive: true });
await mkdir(`${root}/interactions`, { recursive: true });
try {
    for (const path of ['/login', '/forgot-password', '/reset-password/v4-invalid-test-token']) {
        assert.equal((await page.goto(`${base}${path}`)).status(), 200);
        samples.push({ path, tier: 'public-form', ...await page.evaluate(() => ({
            lang: document.documentElement.lang,
            unlabeledInputs: [...document.querySelectorAll('input:not([type=hidden])')].filter(el => !el.labels?.length && !el.getAttribute('aria-label')).map(el => ({ name: el.name, type: el.type })),
            passwordsAllowPaste: [...document.querySelectorAll('input[type=password]')].every(el => !el.hasAttribute('onpaste')),
            autocomplete: [...document.querySelectorAll('input:not([type=hidden])')].map(el => ({ name: el.name, autocomplete: el.autocomplete })),
        })) });
    }
    await page.goto(`${base}/login`);
    await page.locator('[name=email]').fill(account[1]);
    await page.locator('[name=password]').fill(account[2]);
    await Promise.all([page.waitForURL('**/dashboard'), page.locator('button[type=submit]').click()]);
    await page.goto(`${base}/locale/es`);
    const paths = ['/dashboard', '/properties', '/properties/create', '/reports', '/evaluations', '/users', '/audit-logs', '/profile'];
    await page.goto(`${base}/properties`);
    const detail = await page.locator('main a[href]').evaluateAll(links => links.map(a => a.href).find(h => /\/properties\/\d+$/.test(h)));
    if (detail) paths.push(new URL(detail).pathname, `${new URL(detail).pathname}/edit`);
    for (const path of paths) {
        assert.equal((await page.goto(`${base}${path}`)).status(), 200, `Cannot audit an error page: ${path}`);
        for (const theme of ['light', 'dark']) {
            await page.evaluate(theme => document.documentElement.classList.toggle('dark', theme === 'dark'), theme);
            await page.evaluate(() => new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve))));
            await page.waitForTimeout(250);
            const audit = await page.evaluate(() => {
                const visible = el => el.checkVisibility() && el.getClientRects().length && el.getBoundingClientRect().width > 1 && el.getBoundingClientRect().height > 1 && getComputedStyle(el).visibility !== 'hidden' && !el.closest('[inert],dialog:not([open])') && !(el.closest('details:not([open])') && !el.closest('summary'));
                const name = el => el.getAttribute('aria-label') || (el.getAttribute('aria-labelledby') || '').split(' ').map(id => document.getElementById(id)?.textContent || '').join(' ').trim() || [...(el.labels || [])].map(l => l.textContent).join(' ').trim() || el.textContent.trim() || el.getAttribute('title') || '';
                const unnamed = [...document.querySelectorAll('button,input:not([type=hidden]),select,textarea,a[href]')].filter(el => visible(el) && !name(el)).map(el => ({ tag: el.tagName, id: el.id, name: el.name, type: el.type }));
                const ids = [...document.querySelectorAll('[id]')].map(el => el.id);
                const duplicateIds = [...new Set(ids.filter((id, i) => ids.indexOf(id) !== i))];
                const canvases = [...document.querySelectorAll('canvas')].filter(el => visible(el) && !el.getAttribute('aria-label')).length;
                const contrast = [];
                const pixel = document.createElement('canvas'); pixel.width = pixel.height = 1;
                const colorContext = pixel.getContext('2d', { willReadFrequently: true });
                const rgb = value => {
                    colorContext.clearRect(0,0,1,1); colorContext.fillStyle = value; colorContext.fillRect(0,0,1,1);
                    const v = [...colorContext.getImageData(0,0,1,1).data]; return [...v.slice(0,3), v[3]/255];
                };
                const composite = (fg, bg) => fg.slice(0, 3).map((c, i) => c * fg[3] + bg[i] * (1 - fg[3]));
                const luminance = color => color.slice(0, 3).map(c => { c /= 255; return c <= .04045 ? c / 12.92 : ((c + .055) / 1.055) ** 2.4; }).reduce((total, c, i) => total + c * [.2126, .7152, .0722][i], 0);
                const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
                while (walker.nextNode()) {
                    const node = walker.currentNode, el = node.parentElement;
                    if (!node.textContent.trim() || !el || !visible(el) || el.closest('script,style,option,svg,[aria-hidden=true]')) continue;
                    const cs = getComputedStyle(el);
                    if (Number(cs.opacity) < 1 || !el.getBoundingClientRect().width) continue;
                    const layers = [];
                    let uncertain = false;
                    for (let ancestor = el; ancestor; ancestor = ancestor.parentElement) {
                        const style = getComputedStyle(ancestor);
                        if (style.backgroundImage !== 'none' || Number(style.opacity) < 1) uncertain = true;
                        const color = rgb(style.backgroundColor);
                        if (color) layers.unshift(color);
                    }
                    if (uncertain) continue;
                    const bg = layers.reduce((background, layer) => composite(layer, background), [255, 255, 255]);
                    const fg = rgb(cs.color);
                    if (!fg) continue;
                    const [low, high] = [luminance(composite(fg, bg)), luminance(bg)].sort((a,b) => a-b);
                    const ratio = (high + .05) / (low + .05);
                    const large = parseFloat(cs.fontSize) >= 24 || (parseFloat(cs.fontSize) >= 18.66 && parseInt(cs.fontWeight) >= 700);
                    if (ratio + .02 < (large ? 3 : 4.5)) contrast.push({ text: node.textContent.trim().slice(0, 75), ratio: Number(ratio.toFixed(2)), color: cs.color, tag: el.tagName, class: el.className });
                }
                return { unnamed, duplicateIds, canvasesWithoutNames: canvases, contrast, renderedDark: document.documentElement.classList.contains('dark'), canvas: getComputedStyle(document.body).backgroundColor };
            });
            samples.push({ path, theme, ...audit });
        }
        // Real browser accessibility tree; collect only counts, never user names or node values.
        const cdp = await context.newCDPSession(page);
        const tree = await cdp.send('Accessibility.getFullAXTree');
        samples.push({ path, accessibilityNodes: tree.nodes.length });
        await cdp.detach();
        await page.setViewportSize({ width: 320, height: 800 });
        await page.evaluate(() => new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve))));
        samples.push({ path, tier: 'reflow', width: 320, methodology: 'Viewport approximation of 1280px at 400%; not real browser zoom.', ...await page.evaluate(() => ({
            overflow: document.documentElement.scrollWidth > innerWidth + 1,
            offenders: [...document.querySelectorAll('main *')].filter(el => el.checkVisibility() && !el.closest('.overflow-x-auto') && el.getBoundingClientRect().right > innerWidth + 1).slice(0, 8).map(el => ({ tag: el.tagName, id: el.id, class: el.className, right: el.getBoundingClientRect().right })),
        })) });
        if (['/reports', '/properties/create'].includes(path)) await page.screenshot({ path: `${root}/mobile/a11y-${path.slice(1).replaceAll('/', '-')}-320.png`, fullPage: true });
        await page.setViewportSize({ width: 1440, height: 900 });
        await page.keyboard.press('Tab');
        const keyboard = await page.evaluate(() => {
            const controls = [...document.querySelectorAll('header a[href], header button, header summary, aside a[href], aside button, .mobile-nav a[href]')].filter(el => el.checkVisibility() && el.getClientRects().length && !el.closest('[inert]') && getComputedStyle(el).visibility !== 'hidden' && !(el.closest('details:not([open])') && el.tagName !== 'SUMMARY'));
            const stops = controls.map(el => {
                el.focus();
                const rect = el.getBoundingClientRect(), style = getComputedStyle(el);
                const name = el.getAttribute('aria-label') || el.getAttribute('title') || el.innerText.trim();
                return { tag: el.tagName, id: el.id, namePresent: !!name, focused: document.activeElement === el, width: Math.round(rect.width), height: Math.round(rect.height), outlineStyle: style.outlineStyle, outlineWidth: style.outlineWidth };
            });
            return { stops, activeAsideLinks: document.querySelectorAll('aside a[aria-current=page]').length };
        });
        samples.push({ path, tier: 'keyboard-shell', ...keyboard });
    }
    await page.goto(`${base}/dashboard`);
    await page.setViewportSize({ width: 1440, height: 900 });
    await page.locator('aside footer button').click();
    await page.screenshot({ path: `${root}/interactions/a11y-sidebar-collapsed.png`, fullPage: true });
    samples.push({ path: '/dashboard', tier: 'collapsed-sidebar', ...await page.evaluate(() => ({
        unnamedCollapsedLinks: [...document.querySelectorAll('aside a[href]')].filter(el => !(el.getAttribute('aria-label') || el.getAttribute('title') || el.innerText.trim())).map(el => ({ href: new URL(el.href).pathname })),
    })) });
    await page.locator('aside footer button').click();
    await page.setViewportSize({ width: 390, height: 844 });
    assert.equal(await page.locator('aside').evaluate(el => el.inert), true);
    await page.locator('[x-ref=menuButton]').click();
    await page.waitForFunction(() => document.querySelector('aside').contains(document.activeElement));
    await page.screenshot({ path: `${root}/interactions/a11y-mobile-drawer-open.png`, fullPage: true });
    for (let i = 0; i < 24; i++) await page.keyboard.press('Tab');
    assert.equal(await page.locator('aside').evaluate(el => el.contains(document.activeElement)), true);
    await page.keyboard.press('Escape');
    await page.waitForFunction(() => document.querySelector('[x-ref=menuButton]') === document.activeElement);
    samples.push({ path: '/dashboard', tier: 'mobile-drawer', closedInert: await page.locator('aside').evaluate(el => el.inert), escapeReturnedFocus: await page.locator('[x-ref=menuButton]').evaluate(el => el === document.activeElement) });
} finally {
    await writeFile(`${root}/desktop/accessibility-results.json`, JSON.stringify({ methodology: 'Focused browser DOM/CDP and keyboard checks; AccessLint tools and package unavailable, no conformance engine executed. Names/contrast/IDs plus shell keyboard, mobile drawer and viewport reflow approximations. Small targets are flagged for spacing-exception review, not automatically failed. Complex backgrounds, actual zoom, assistive technology and unexercised criteria require human review.', samples }, null, 2));
    await browser.close();
}
const findings = samples.filter(s => s.unnamed?.length || s.duplicateIds?.length || s.canvasesWithoutNames || s.contrast?.length || s.overflow || s.unlabeledInputs?.length || s.unnamedCollapsedLinks?.length || s.stops?.some(stop => !stop.namePresent || !stop.focused));
const flags = samples.filter(s => s.stops?.some(stop => stop.width < 24 || stop.height < 24 || stop.outlineStyle === 'none'));
console.log(JSON.stringify({ samples: samples.length, findings: findings.map(s => ({ ...s, contrast: s.contrast?.slice(0,12) })), shellSamplesRequiringTargetOrFocusReview: flags.length }, null, 2));
assert.equal(findings.length, 0, 'Resolve the focused accessibility findings before closing QA.');

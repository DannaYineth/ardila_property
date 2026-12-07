import { chromium } from 'playwright-core';
import { readFile, writeFile } from 'node:fs/promises';
import assert from 'node:assert/strict';

const base = 'http://127.0.0.1:8000';
const seed = await readFile('database/seeders/DatabaseSeeder.php', 'utf8');
const account = [...seed.matchAll(/\['email' => '([^']+)'\],[\s\S]*?'password' => Hash::make\('([^']+)'\)/g)][0];
const browser = await chromium.launch({ channel: 'chrome', headless: true });
const context = await browser.newContext({ viewport: { width: 1440, height: 900 }, reducedMotion: 'reduce' });
const page = await context.newPage();
const samples = [];
try {
    await page.goto(`${base}/login`);
    await page.locator('[name=email]').fill(account[1]);
    await page.locator('[name=password]').fill(account[2]);
    await Promise.all([page.waitForURL('**/dashboard'), page.locator('button[type=submit]').click()]);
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
                const unnamed = [...document.querySelectorAll('button,input:not([type=hidden]),select,textarea')].filter(el => visible(el) && !name(el)).map(el => ({ tag: el.tagName, id: el.id, name: el.name, type: el.type }));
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
    }
} finally {
    await writeFile('docs/evidence/v4/v3-regression/after/accessibility-results.json', JSON.stringify({ methodology: 'Focused browser checks; not a WCAG conformance engine. Complex backgrounds, assistive technology and unexercised criteria require human review.', samples }, null, 2));
    await browser.close();
}
const findings = samples.filter(s => s.unnamed?.length || s.duplicateIds?.length || s.canvasesWithoutNames || s.contrast?.length);
console.log(JSON.stringify({ samples: samples.length, findings: findings.map(s => ({ ...s, contrast: s.contrast.slice(0,12) })) }, null, 2));
assert.equal(findings.length, 0, 'Resolve the focused accessibility findings before closing QA.');

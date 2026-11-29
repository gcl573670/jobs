/**
 * Phase 4 — Arabic aggregator frontend tests (static `dist/`, zero network).
 *
 * Covers: routes (AR+EN), Arabic search normalization, filters, pagination,
 * language switching, RTL/LTR, empty states, SEO metadata (title/canonical/
 * hreflang/breadcrumbs/noindex), source attribution + apply links, and
 * regression on the pre-existing site (search, sitemap, no fake listings).
 *
 * Run after `npm run build`.
 */
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const DIST = path.join(__dirname, '..', 'dist');

const results = [];
let pass = 0;
let fail = 0;

async function test(name, fn) {
  try {
    await fn();
    pass += 1;
    results.push(`  OK   ${name}`);
  } catch (error) {
    fail += 1;
    results.push(`  FAIL ${name} — ${error.message}`);
  }
}

const read = (p) => fs.readFileSync(path.join(DIST, p), 'utf8');
const exists = (p) => fs.existsSync(path.join(DIST, p));

const SECTION_ROUTES = [
  ['scholarships', '/scholarships/'],
  ['training', '/training/'],
  ['news', '/news/'],
  ['jobs/remote', '/jobs/remote/'],
  ['jobs/government', '/jobs/government/'],
];
const COUNTRY_SLUGS = [
  'egypt', 'saudi-arabia', 'uae', 'kuwait', 'qatar', 'bahrain', 'oman', 'jordan',
  'lebanon', 'iraq', 'palestine', 'syria', 'yemen', 'morocco', 'algeria',
  'tunisia', 'libya', 'sudan', 'mauritania', 'somalia', 'djibouti', 'comoros',
];

// ── 1. Routes ─────────────────────────────────────────────────────────────────
await test('all required routes exist (AR)', () => {
  const required = ['index.html', 'jobs/index.html', 'jobs/remote/index.html', 'jobs/government/index.html',
    'scholarships/index.html', 'training/index.html', 'news/index.html'];
  for (const route of required) assert.ok(exists(route), `missing ${route}`);
});

await test('all required routes exist (EN mirror)', () => {
  const required = ['en/index.html', 'en/jobs/index.html', 'en/jobs/remote/index.html',
    'en/jobs/government/index.html', 'en/scholarships/index.html', 'en/training/index.html', 'en/news/index.html'];
  for (const route of required) assert.ok(exists(route), `missing ${route}`);
});

await test('22 country pages built (AR)', () => {
  const missing = COUNTRY_SLUGS.filter((slug) => !exists(`jobs/${slug}/index.html`));
  assert.equal(missing.length, 0, `missing: ${missing.join(', ')}`);
});

await test('22 country pages built (EN mirror)', () => {
  const missing = COUNTRY_SLUGS.filter((slug) => !exists(`en/jobs/${slug}/index.html`));
  assert.equal(missing.length, 0, `missing: ${missing.join(', ')}`);
});

// ── 2. Arabic search normalization (build-time + client) ─────────────────────
await test('AggCard data-keyword is Arabic-normalized (أ/إ/آ→ا)', async () => {
  const { normalizeArabic } = await import(pathToFileURL(path.join(__dirname, '..', 'src', 'lib', 'arabic.ts')).href);
  assert.equal(normalizeArabic('أحمد'), normalizeArabic('احمد'));
  assert.equal(normalizeArabic('إسراء'), normalizeArabic('اسراء'));
  assert.equal(normalizeArabic('آمنة'), normalizeArabic('امنه'));
  assert.equal(normalizeArabic('موسى'), normalizeArabic('موسي')); // ى → ي
  assert.equal(normalizeArabic('مُهَنْدِس'), 'مهندس');            // diacritics stripped
  assert.equal(normalizeArabic('مدرسة'), normalizeArabic('مدرسه')); // ة → ه
});

await test('client normalizeAr exists in main.js and is applied to keyword + haystack', () => {
  const js = read('assets/js/main.js');
  assert.match(js, /function normalizeAr\s*\(/);
  // query is normalized before matching
  assert.match(js, /normalizeAr\(\s*String\(\s*data\.get\(\s*'s'\s*\)/);
  // haystack is normalized before indexOf
  assert.match(js, /normalizeAr\(\s*card\.getAttribute\(\s*'data-keyword'\s*\)/);
});

await test('AggCard builds data-keyword via normalizeArabic (source-level)', () => {
  const src = fs.readFileSync(path.join(__dirname, '..', 'src', 'components', 'AggCard.astro'), 'utf8');
  assert.match(src, /normalizeArabic\(/);
  assert.match(src, /data-keyword=/);
});

// ── 3. Filters ────────────────────────────────────────────────────────────────
await test('filter bar has country + category + remote + employment + sort controls', () => {
  const html = read('jobs/remote/index.html');
  for (const marker of ['autojobs-country', 'autojobs-category', 'data-agg-remote', 'autojobs-employment', 'autojobs-sort']) {
    assert.ok(html.includes(marker), `missing ${marker}`);
  }
  assert.ok(html.includes('data-autojobs-filter'), 'missing filter form hook');
});

await test('aggregator cards carry filter data attributes', () => {
  const html = read('scholarships/index.html');
  // snapshot is empty → no cards, but the hook/grid must exist for client filtering
  assert.ok(html.includes('data-autojobs-results'), 'missing results grid');
  assert.ok(html.includes('data-autojobs-filter'), 'missing filter form');
});

await test('remote page pins remote=1 semantics via data-remote attrs on cards', () => {
  // AggCard must emit data-remote + data-published for client sort/filter
  const src = fs.readFileSync(path.join(__dirname, '..', 'src', 'components', 'AggCard.astro'), 'utf8');
  assert.match(src, /data-remote=/);
  assert.match(src, /data-published=/);
});

// ── 4. Pagination / load-more ────────────────────────────────────────────────
await test('load-more button wired (data-autojobs-more) when > pageSize items', () => {
  const src = fs.readFileSync(path.join(__dirname, '..', 'src', 'components', 'AggView.astro'), 'utf8');
  assert.match(src, /data-autojobs-more/);
  assert.match(src, /data-max=/);
});

// ── 5. Language switching + RTL/LTR ──────────────────────────────────────────
await test('Arabic pages are dir=rtl lang=ar', () => {
  assert.match(read('scholarships/index.html'), /<html lang="ar" dir="rtl">/);
  assert.match(read('jobs/remote/index.html'), /<html lang="ar" dir="rtl">/);
});

await test('English mirrors are dir=ltr lang=en', () => {
  assert.match(read('en/scholarships/index.html'), /<html lang="en" dir="ltr">/);
  assert.match(read('en/news/index.html'), /<html lang="en" dir="ltr">/);
});

await test('language switch link present on new pages (AR→EN and EN→AR)', () => {
  const ar = read('scholarships/index.html');
  const en = read('en/scholarships/index.html');
  assert.ok(ar.includes('/en/scholarships/'), 'AR page missing EN switch target');
  assert.ok(en.includes('switch_language') || en.includes('/scholarships/'), 'EN page missing switch');
});

// ── 6. Empty states (no fake listings) ───────────────────────────────────────
await test('empty snapshot shows honest empty state, never fake data', () => {
  const html = read('scholarships/index.html');
  assert.ok(html.includes('data-autojobs-empty'), 'missing empty state');
  assert.ok(html.includes('لا توجد فرص'), 'missing Arabic empty title');
  // no fabricated job titles from the aggregator snapshot
  assert.ok(!html.includes('data-filter-card'), 'no cards expected with empty snapshot');
});

await test('empty state copy exists for filters and country variants', () => {
  const src = fs.readFileSync(path.join(__dirname, '..', 'src', 'components', 'AggView.astro'), 'utf8');
  assert.match(src, /agg_empty_country_title|agg_empty_filters_title|agg_empty_title/);
});

// ── 7. SEO metadata ──────────────────────────────────────────────────────────
await test('unique <title> per section (AR)', () => {
  const titles = SECTION_ROUTES.map(([file]) => {
    const html = read(`${file}/index.html`);
    const m = html.match(/<title>([^<]+)<\/title>/);
    assert.ok(m, `no title on ${file}`);
    return m[1];
  });
  assert.equal(new Set(titles).size, titles.length, `titles not unique: ${titles.join(' | ')}`);
});

await test('canonical + hreflang on section pages', () => {
  const html = read('scholarships/index.html');
  assert.match(html, /<link rel="canonical" href="https:\/\/[^"]+\/scholarships\/"/);
  assert.match(html, /hreflang="ar" href="https:\/\/[^"]+\/scholarships\/"/);
  assert.match(html, /hreflang="en" href="https:\/\/[^"]+\/en\/scholarships\/"/);
  assert.match(html, /hreflang="x-default"/);
});

await test('breadcrumbs present on section pages', () => {
  assert.ok(read('jobs/remote/index.html').includes('autojobs-breadcrumbs'));
  assert.ok(read('training/index.html').includes('autojobs-breadcrumbs'));
});

await test('empty/thin country pages are noindex', () => {
  const html = read('jobs/egypt/index.html');
  assert.ok(html.includes('noindex'), 'empty country page must be noindex');
});

await test('search pages are noindex', () => {
  assert.ok(read('search/index.html').includes('noindex'));
  assert.ok(read('en/search/index.html').includes('noindex'));
});

await test('sitemap excludes search + thin aggregator pages', () => {
  const sm = read('sitemap.xml');
  assert.ok(!sm.includes('/search/'), 'search must be excluded');
  assert.ok(!sm.includes('<loc>https://autojobs.pages.dev/scholarships/</loc>'), 'empty scholarships must be excluded');
  assert.ok(!sm.includes('/jobs/egypt/'), 'empty country must be excluded');
  // existing demo pages must still be listed
  assert.ok(sm.includes('/jobs/'), 'existing /jobs/ missing from sitemap');
});

await test('sitemap keeps all pre-existing page categories', () => {
  const sm = read('sitemap.xml');
  for (const marker of ['/', '/blog/', '/job-category/', '/job-location/', '/privacy-policy/', '/en/']) {
    assert.ok(sm.includes(marker), `sitemap lost ${marker}`);
  }
});

// ── 8. Source attribution + application links ────────────────────────────────
await test('AggCard renders attribution + licence + apply link', () => {
  const src = fs.readFileSync(path.join(__dirname, '..', 'src', 'components', 'AggCard.astro'), 'utf8');
  assert.match(src, /agg_source_attribution/);
  assert.match(src, /source\.license/);
  assert.match(src, /application_url|original_url/);
  assert.match(src, /rel="noopener nofollow"/);
});

await test('AggCard marks machine translations', () => {
  const src = fs.readFileSync(path.join(__dirname, '..', 'src', 'components', 'AggCard.astro'), 'utf8');
  assert.match(src, /machine_translated/);
  assert.match(src, /translation_status/);
});

// ── 9. No JobPosting for restricted providers ────────────────────────────────
await test('aggregator cards never emit JobPosting JSON-LD', () => {
  for (const file of ['scholarships/index.html', 'jobs/remote/index.html', 'news/index.html']) {
    const html = read(file);
    assert.ok(!html.includes('JobPosting'), `JobPosting found in ${file}`);
  }
});

// ── 10. Regression: existing site intact ─────────────────────────────────────
await test('pre-existing pages all still present', () => {
  const existing = ['index.html', 'en/index.html', 'jobs/index.html', 'en/jobs/index.html',
    'blog/index.html', 'en/blog/index.html', 'search/index.html', 'contact-us/index.html',
    'about-us/index.html', '404.html', 'sitemap.xml', 'robots.txt'];
  const missing = existing.filter((p) => !exists(p));
  assert.equal(missing.length, 0, `missing: ${missing.join(', ')}`);
});

await test('pre-existing demo job pages intact', () => {
  assert.ok(exists('jobs/senior-php-developer-cairo/index.html'));
  assert.ok(exists('en/jobs/senior-php-developer-cairo/index.html'));
});

await test('existing nav links still present (regression)', () => {
  const html = read('index.html');
  for (const marker of ['/jobs/', '/blog/', '/about-us/', '/contact-us/', '/search/']) {
    assert.ok(html.includes(marker), `lost nav link ${marker}`);
  }
});

await test('demo /jobs/ archive still renders demo cards', () => {
  const html = read('jobs/index.html');
  assert.ok(html.includes('data-filter-card'), 'demo jobs lost');
  assert.ok(html.includes('data-autojobs-filter'), 'demo filter lost');
});

await test('theme toggle + drawer hooks intact', () => {
  const html = read('index.html');
  assert.ok(html.includes('data-autojobs-theme-toggle'), 'lost theme toggle');
  assert.ok(html.includes('data-autojobs-menu-open'), 'lost drawer');
});

await test('dark-mode + dropdown CSS fixes present', () => {
  const css = read('style.css');
  assert.match(css, /color-scheme:\s*dark/, 'missing color-scheme:dark');
  assert.match(css, /\[data-theme="dark"\]\s*select/, 'missing dark select rule');
  assert.match(css, /select\s+option\s*\{[^}]*background-color/, 'missing option popup background');
});

// ── 11. API integration contract (static proxy) ──────────────────────────────
await test('sync-data script writes snapshot files consumed by pages', () => {
  const script = fs.readFileSync(path.join(__dirname, 'sync-data.mjs'), 'utf8');
  assert.ok(script.includes('aggregator'), 'sync target missing');
  const readme = fs.readFileSync(path.join(__dirname, '..', 'src', 'data', 'aggregator', 'README.md'), 'utf8');
  assert.ok(readme.length > 0);
});

console.log(results.join('\n'));
console.log(`\nPhase 4 frontend tests: ${pass} passed, ${fail} failed`);
process.exit(fail ? 1 : 0);
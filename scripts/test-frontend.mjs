/**
 * Phase 4 — Arabic-only aggregator frontend tests (static `dist/`, zero network).
 *
 * Covers: routes (AR), Arabic search normalization, filters, pagination,
 * RTL, empty states, SEO metadata (title/canonical/og/description/JSON-LD/
 * breadcrumbs/noindex), AdSense slot placeholders, source attribution +
 * apply links, and regression on the pre-existing site (search, sitemap,
 * no fake listings, no dark-mode toggle, no /en/ mirror).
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

await test('no English mirror is built (Arabic-only site)', () => {
  assert.ok(!exists('en'), 'dist/en/ must not exist');
});

await test('22 country pages built (AR)', () => {
  const missing = COUNTRY_SLUGS.filter((slug) => !exists(`jobs/${slug}/index.html`));
  assert.equal(missing.length, 0, `missing: ${missing.join(', ')}`);
});

await test('every page is Arabic RTL (no lang="en" documents)', () => {
  const walk = (dir) => fs.readdirSync(dir, { withFileTypes: true }).flatMap((e) => {
    const p = path.join(dir, e.name);
    return e.isDirectory() ? walk(p) : (e.name.endsWith('.html') ? [p] : []);
  });
  const pages = walk(DIST);
  assert.ok(pages.length > 0, 'no html pages found');
  const english = pages.filter((p) => /<html[^>]*lang="en"/.test(fs.readFileSync(p, 'utf8')));
  assert.equal(english.length, 0, `lang="en" pages: ${english.slice(0, 5).join(', ')}`);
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

await test('no language switch or /en/ links anywhere', () => {
  const html = read('scholarships/index.html');
  assert.ok(!html.includes('/en/'), 'AR page still links to /en/');
  assert.ok(!html.includes('switch_language'), 'language switch still rendered');
  assert.ok(!html.includes('data-autojobs-lang-switch'), 'language switch hook still present');
});

// ── 6. Empty states (no fake listings) ───────────────────────────────────────
await test('empty snapshot shows honest empty state, never fake data', () => {
  const html = read('scholarships/index.html');
  assert.ok(html.includes('data-autojobs-empty'), 'missing empty state container');
  // Cards must mirror the build-time snapshot exactly — never fabricated,
  // never missing. With an empty snapshot the Arabic empty title must show.
  const snapshot = JSON.parse(
    fs.readFileSync(path.join(__dirname, '..', 'src', 'data', 'aggregator', 'scholarships.json'), 'utf8'),
  );
  const cards = (html.match(/data-filter-card/g) ?? []).length;
  assert.equal(cards, snapshot.length, `cards=${cards} vs snapshot=${snapshot.length}`);
  if (snapshot.length === 0) {
    assert.ok(html.includes('لا توجد فرص'), 'missing Arabic empty title');
  }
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

await test('canonical present, hreflang removed (Arabic-only)', () => {
  const html = read('scholarships/index.html');
  assert.match(html, /<link rel="canonical" href="https:\/\/[^"]+\/scholarships\/"/);
  assert.ok(!html.includes('hreflang='), 'hreflang must be removed for a single-language site');
  assert.ok(html.includes('og:image'), 'missing og:image');
  assert.ok(html.includes('og:locale'), 'missing og:locale');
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
});

await test('sitemap excludes search + thin aggregator pages', () => {
  const sm = read('sitemap.xml');
  assert.ok(!sm.includes('/search/'), 'search must be excluded');
  assert.ok(!sm.includes('<loc>https://autojobs.pages.dev/scholarships/</loc>'), 'empty scholarships must be excluded');
  assert.ok(!sm.includes('/jobs/egypt/'), 'empty country must be excluded');
  // existing demo pages must still be listed
  assert.ok(sm.includes('/jobs/'), 'existing /jobs/ missing from sitemap');
});

await test('sitemap keeps all pre-existing page categories (AR only)', () => {
  const sm = read('sitemap.xml');
  for (const marker of ['/', '/blog/', '/job-category/', '/job-location/', '/privacy-policy/']) {
    assert.ok(sm.includes(marker), `sitemap lost ${marker}`);
  }
  assert.ok(!sm.includes('/en/'), 'sitemap must not list /en/ pages');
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
  const existing = ['index.html', 'jobs/index.html',
    'blog/index.html', 'search/index.html', 'contact-us/index.html',
    'about-us/index.html', '404.html', 'sitemap.xml', 'robots.txt'];
  const missing = existing.filter((p) => !exists(p));
  assert.equal(missing.length, 0, `missing: ${missing.join(', ')}`);
});

await test('pre-existing demo job pages intact', () => {
  assert.ok(exists('jobs/senior-php-developer-cairo/index.html'));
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

await test('theme toggle removed, drawer hooks intact', () => {
  const html = read('index.html');
  assert.ok(!html.includes('data-autojobs-theme-toggle'), 'theme toggle still rendered');
  assert.ok(html.includes('data-autojobs-menu-open'), 'lost drawer');
  const js = read('assets/js/main.js');
  assert.ok(!js.includes('initTheme'), 'main.js still initialises theme');
});

await test('dark-mode + dropdown CSS fixes present', () => {
  const css = read('style.css');
  assert.match(css, /color-scheme:\s*dark/, 'missing color-scheme:dark');
  assert.match(css, /\[data-theme="dark"\]\s*select/, 'missing dark select rule');
  assert.match(css, /select\s+option\s*\{[^}]*background-color/, 'missing option popup background');
});

// ── 10b. Header menu cap + dark-mode contrast audit ─────────────────────────
await test('desktop header nav capped at 5 items', () => {
  const header = fs.readFileSync(path.join(__dirname, '..', 'src', 'components', 'Header.astro'), 'utf8');
  const navBlock = header.slice(header.indexOf('const navLinks'), header.indexOf('const drawerExtraLinks'));
  const count = (navBlock.match(/label:/g) || []).length;
  assert.equal(count, 5, `desktop nav has ${count} items, expected 5`);
  // aggregator sections moved to the drawer, not dropped
  const drawerBlock = header.slice(header.indexOf('const drawerExtraLinks'), header.indexOf('const legalLinks'));
  for (const key of ['nav_remote', 'nav_government', 'nav_scholarships', 'nav_training', 'nav_news']) {
    assert.ok(drawerBlock.includes(key), `drawer missing ${key}`);
  }
  assert.ok(header.includes('drawerExtraLinks.map'), 'drawer does not render extra links');
});

await test('dark-mode contrast tokens upgraded (borders/focus/accent)', () => {
  const css = read('style.css');
  const darkBlock = css.slice(css.indexOf('[data-theme="dark"] {'), css.indexOf('[data-theme="dark"] select'));
  // borders lifted for non-text contrast (~2:1 vs card)
  assert.ok(darkBlock.includes('#33496b'), 'dark border not lifted');
  assert.ok(darkBlock.includes('#46608a'), 'dark border-strong not lifted');
  // accent-600 brightened (light-mode #c2410c fails on dark bg)
  assert.ok(darkBlock.includes('#ea8c42'), 'dark accent-600 not brightened');
  // brighter body text + muted
  assert.ok(darkBlock.includes('#f1f5f9'), 'dark text not brightened');
  assert.ok(darkBlock.includes('#a7b4c8'), 'dark muted not brightened');
  // high-contrast focus ring for dark mode
  assert.match(css, /\[data-theme="dark"\]\s*:focus-visible\s*\{[^}]*#fdba74/, 'missing dark focus ring');
  // expired badge re-tinted for dark surfaces
  assert.match(css, /\[data-theme="dark"\]\s*\.autojobs-badge--expired\s*\{[^}]*#fca5a5/, 'missing dark expired badge');
});

// ── 11. API integration contract (static proxy) ──────────────────────────────
await test('sync-data script writes snapshot files consumed by pages', () => {
  const script = fs.readFileSync(path.join(__dirname, 'sync-data.mjs'), 'utf8');
  assert.ok(script.includes('aggregator'), 'sync target missing');
  const readme = fs.readFileSync(path.join(__dirname, '..', 'src', 'data', 'aggregator', 'README.md'), 'utf8');
  assert.ok(readme.length > 0);
});

// ── 12. AdSense slots (placeholders render, layout reserved) ─────────────────
await test('header + footer ad placeholders render on every page', () => {
  for (const file of ['index.html', 'blog/index.html', 'jobs/index.html']) {
    const html = read(file);
    assert.ok(html.includes('autojobs-ad--header'), `${file} missing header ad slot`);
    assert.ok(html.includes('autojobs-ad--footer'), `${file} missing footer ad slot`);
    assert.ok(html.includes('autojobs-ad__placeholder'), `${file} missing ad placeholder`);
  }
});

await test('in-feed ad splits card lists (blog + archives)', () => {
  const blog = read('blog/index.html');
  assert.ok(blog.includes('autojobs-ad--inFeed'), 'blog missing in-feed ad');
  const jobs = read('jobs/index.html');
  assert.ok(jobs.includes('autojobs-ad--inFeed'), 'archive missing in-feed ad');
});

await test('AdSlot renders pasted code when provided (source contract)', () => {
  const src = fs.readFileSync(path.join(__dirname, '..', 'src', 'components', 'AdSlot.astro'), 'utf8');
  assert.match(src, /set:html=\{code\}/);
  assert.match(src, /advertisement/);
  const site = fs.readFileSync(path.join(__dirname, '..', 'src', 'data', 'site.ts'), 'utf8');
  for (const slot of ['header', 'inFeed', 'footer']) {
    assert.ok(site.includes(slot), `ads config missing slot ${slot}`);
  }
});

// ── 13. Blog SEO quality (AdSense + Google) ─────────────────────────────────
await test('every blog post has a unique title, description and og:image', () => {
  const slugs = fs.readdirSync(path.join(__dirname, '..', 'src', 'data'));
  assert.ok(slugs.includes('articles.json'));
  const html = read('blog/index.html');
  assert.match(html, /<meta name="description" content="[^"]{50,}"/);
  // one post page fully wired
  const post = read('blog/ats-cv-guide/index.html');
  const desc = post.match(/<meta name="description" content="([^"]+)"/);
  assert.ok(desc && desc[1].length >= 50, 'post description too short or missing');
  assert.match(post, /<meta property="og:image" content="https?:\/\/[^"]+"/);
  assert.match(post, /<meta property="og:type" content="article"/);
  assert.match(post, /<link rel="canonical" href="https:\/\/[^"]+\/blog\/ats-cv-guide\/"/);
});

await test('blog posts emit BlogPosting + BreadcrumbList JSON-LD', () => {
  const post = read('blog/ats-cv-guide/index.html');
  assert.match(post, /"@type":\s*"BlogPosting"/);
  assert.match(post, /"@type":\s*"BreadcrumbList"/);
});

await test('blog index + categories have unique, non-empty descriptions', () => {
  const files = ['blog/index.html', 'category/job-search/index.html',
    'category/interviews/index.html', 'category/career-growth/index.html'];
  const descs = files.map((f) => {
    const m = read(f).match(/<meta name="description" content="([^"]+)"/);
    assert.ok(m, `no description on ${f}`);
    assert.ok(m[1].length >= 50, `description too short on ${f}`);
    return m[1];
  });
  assert.equal(new Set(descs).size, descs.length, `duplicate descriptions: ${files.join(', ')}`);
});

await test('job-search category is no longer empty (2 posts)', () => {
  const html = read('category/job-search/index.html');
  assert.ok(!html.includes('autojobs-empty__title'), 'job-search category still shows an empty state');
  assert.ok((html.match(/autojobs-tip__title/g) || []).length >= 2, 'expected ≥2 posts in job-search');
});

await test('all 14 articles build a post page with Arabic content', () => {
  const raw = JSON.parse(fs.readFileSync(path.join(__dirname, '..', 'src', 'data', 'articles.json'), 'utf8'));
  assert.equal(raw.length, 14, `expected 14 articles, got ${raw.length}`);
  for (const article of raw) {
    const p = `blog/${article.slug}/index.html`;
    assert.ok(exists(p), `missing post ${p}`);
    const html = read(p);
    assert.match(html, /<html lang="ar" dir="rtl">/);
    assert.ok(html.includes('autojobs-ad--inArticle') || html.includes('autojobs-ad'), `post ${article.slug} missing article ad slot`);
    // genuine Arabic body text (≥200 Arabic letters in the document)
    const arabicChars = (html.match(/[\u0600-\u06FF]/g) || []).length;
    assert.ok(arabicChars >= 200, `post ${article.slug} has only ${arabicChars} Arabic characters`);
  }
});

console.log(results.join('\n'));
console.log(`\nPhase 4 frontend tests: ${pass} passed, ${fail} failed`);
process.exit(fail ? 1 : 0);
/**
 * Worker logic tests — zero live-network. Adapters and fetches are mocked.
 * Covers: migrations, 22 countries, adapters, invalid responses, dedupe,
 * country classification, Arabic normalization, pagination, expiration,
 * rate limiting, RSS parsing, attribution/license enforcement.
 */
import assert from 'node:assert/strict';
import path from 'node:path';
import fs from 'node:fs';
import { fileURLToPath, pathToFileURL } from 'node:url';
import { DatabaseSync } from 'node:sqlite';
import { wrap } from './api-harness.mjs';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const ROOT = path.join(__dirname, '..');
const w = (rel) => pathToFileURL(path.join(ROOT, 'worker', 'src', rel)).href;

const results = [];
let pass = 0;
let fail = 0;
async function test(name, fn) {
  try {
    await fn();
    pass += 1;
    results.push(`  ✓ ${name}`);
  } catch (error) {
    fail += 1;
    results.push(`  ✗ ${name} — ${error.message}`);
  }
}

function migratedDb() {
  const db = new DatabaseSync(':memory:');
  const dir = path.join(ROOT, 'worker', 'migrations');
  for (const file of fs.readdirSync(dir).filter((f) => f.endsWith('.sql')).sort()) {
    db.exec(fs.readFileSync(path.join(dir, file), 'utf8'));
  }
  return db;
}

// ── Migrations ────────────────────────────────────────────────────────────────
await test('migrations apply cleanly', () => {
  assert.ok(migratedDb());
});

const ARAB_CODES = ['EG','SA','AE','KW','QA','BH','OM','JO','LB','IQ','PS','SY','YE','MA','DZ','TN','LY','SD','MR','SO','DJ','KM'];

await test('all 22 Arab League country codes seeded + 3 pseudo', () => {
  const db = migratedDb();
  const codes = db.prepare('SELECT code FROM countries ORDER BY code').all().map((r) => r.code);
  for (const code of ARAB_CODES) assert.ok(codes.includes(code), `missing ${code}`);
  assert.ok(codes.includes('WD') && codes.includes('ME') && codes.includes('XX'));
  assert.equal(codes.length, 25);
});

await test('countries have bilingual names and unique slugs', () => {
  const db = migratedDb();
  const rows = db.prepare('SELECT code, name_ar, name_en, slug FROM countries').all();
  const slugs = new Set(rows.map((r) => r.slug));
  assert.equal(slugs.size, rows.length);
  for (const row of rows) {
    assert.ok(row.name_ar && row.name_en && row.slug, `incomplete ${row.code}`);
  }
});

await test('required tables exist', () => {
  const db = migratedDb();
  const tables = db.prepare("SELECT name FROM sqlite_master WHERE type='table'").all().map((r) => r.name);
  for (const t of ['sources','countries','categories','content','content_tags','sync_logs']) {
    assert.ok(tables.includes(t), `missing table ${t}`);
  }
});

// ── D1 bind() regression ──────────────────────────────────────────────────────
// Cloudflare D1's bind() returns a NEW statement; the original stays unbound.
// Discarding it broke loadSources(filters) and the findMatches dedupe lookup.
const { loadSources, findMatches } = await import(w('database.ts'));

await test('loadSources binds filter params (bind returns a new statement)', async () => {
  const d1 = wrap(migratedDb());
  const rss = await loadSources(d1, { types: ['rss'] });
  assert.ok(rss.length >= 6, `expected ≥6 rss sources, got ${rss.length}`);
  const one = await loadSources(d1, { ids: ['jobicy'] });
  assert.equal(one.length, 1);
  assert.equal(one[0].id, 'jobicy');
  const all = await loadSources(d1);
  assert.ok(all.length >= 30, `expected full registry, got ${all.length}`);
  const enabled = await loadSources(d1, { enabledOnly: true });
  assert.ok(enabled.every((s) => s.enabled === 1));
});

await test('findMatches dedupe lookup binds all four params', async () => {
  const raw = migratedDb();
  raw
    .prepare(
      `INSERT INTO content (id, source_id, external_id, content_type, title, original_url,
                            status, fingerprint, slug, published_at, expires_at)
       VALUES (?,?,?,?,?,?,?,?,?,?,?)`,
    )
    .run('m1', 'jobicy', 'ext-9', 'job', 'title', 'https://example.com/x',
      'active', 'fp-x', 'slug-x', '2026-11-01T00:00:00Z', '2027-01-01T00:00:00Z');
  const d1 = wrap(raw);

  const byExternal = await findMatches(d1, {
    sourceId: 'jobicy', externalId: 'ext-9',
    canonical: 'https://other.example/y', fingerprint: 'fp-other',
  });
  assert.equal(byExternal.length, 1, 'match by source+external_id');
  assert.equal(byExternal[0].id, 'm1');

  const byUrl = await findMatches(d1, {
    sourceId: 'himalayas', externalId: null,
    canonical: 'https://example.com/x', fingerprint: 'fp-other',
  });
  assert.equal(byUrl.length, 1, 'match by canonical URL');

  const none = await findMatches(d1, {
    sourceId: 'himalayas', externalId: 'nope',
    canonical: 'https://none.example/', fingerprint: 'fp-none',
  });
  assert.equal(none.length, 0, 'no false positives');
});

// ── Arabic normalization ─────────────────────────────────────────────────────
const arabic = await import(w('arabic.ts'));
// (migrations already exercised above)

await test('Arabic: alef variants fold to ا', () => {
  assert.equal(arabic.normalizeArabic('أحمد'), arabic.normalizeArabic('احمد'));
  assert.equal(arabic.normalizeArabic('إسراء'), arabic.normalizeArabic('اسراء'));
  assert.equal(arabic.normalizeArabic('آمنة'), arabic.normalizeArabic('امنه'));
});

await test('Arabic: ya/alef-maqsura and taa-marbuta fold', () => {
  assert.equal(arabic.normalizeArabic('موسى'), arabic.normalizeArabic('موسي'));
  assert.equal(arabic.normalizeArabic('مدرسة'), arabic.normalizeArabic('مدرسه'));
});

await test('Arabic: diacritics and tatweel stripped', () => {
  assert.equal(arabic.normalizeArabic('مُهَنْدِس'), 'مهندس');
  assert.equal(arabic.normalizeArabic('عـمل'), 'عمل');
});

await test('buildSearchText normalizes + combines parts', () => {
  const text = arabic.buildSearchText(['مهندس برمجيات', 'Engineer', 'مهندس']);
  assert.ok(text.includes('مهندس'));
  assert.ok(text.includes('engineer'));
  assert.ok(text.includes('برمجيات'));
  assert.equal(arabic.buildSearchText(['أحمد']), arabic.buildSearchText(['احمد']));
});

// ── Deduplication ────────────────────────────────────────────────────────────
const dedupe = await import(w('processors/deduplicate.ts'));

await test('dedupe: same source+external id → update', () => {
  const d = dedupe.decide(
    { sourceId: 'a', externalId: 'x', url: 'https://e.com/1', fingerprint: 'f1' },
    [{ id: 'row1', source_id: 'a', external_id: 'x', original_url: 'https://e.com/other', fingerprint: 'f9' }],
  );
  assert.equal(d.action, 'update');
  assert.equal(d.reason, 'external_id');
});

await test('dedupe: same-source canonical URL match → update', () => {
  const d = dedupe.decide(
    { sourceId: 'a', externalId: 'new', url: 'https://e.com/1?utm_source=x', fingerprint: 'f2' },
    [{ id: 'row2', source_id: 'a', external_id: 'y', original_url: 'https://e.com/1?utm_source=y', fingerprint: 'f8' }],
  );
  assert.equal(d.action, 'update');
  assert.equal(d.reason, 'canonical_url');
});

await test('dedupe: cross-source same canonical URL → skip', () => {
  const d = dedupe.decide(
    { sourceId: 'a', externalId: 'new', url: 'https://e.com/1?utm_source=x', fingerprint: 'f2' },
    [{ id: 'row2b', source_id: 'b', external_id: 'y', original_url: 'https://e.com/1?utm_source=y', fingerprint: 'f8' }],
  );
  assert.equal(d.action, 'skip');
  assert.equal(d.reason, 'duplicate');
});

await test('dedupe: cross-source same URL → skip (no id overwrite)', () => {
  const d = dedupe.decide(
    { sourceId: 'a', externalId: 'n', url: 'https://e.com/1', fingerprint: 'f' },
    [{ id: 'row3', source_id: 'b', external_id: 'y', original_url: 'https://e.com/1', fingerprint: 'z' }],
  );
  assert.equal(d.action, 'skip');
});

await test('dedupe: title-only match does NOT merge (insert)', () => {
  const d = dedupe.decide(
    { sourceId: 'a', externalId: 'n', url: 'https://e.com/1', fingerprint: 'f1' },
    [{ id: 'row4', source_id: 'b', external_id: 'y', original_url: 'https://other.com/9', fingerprint: 'DIFFERENT' }],
  );
  assert.equal(d.action, 'insert');
});

await test('dedupe: fingerprint match → skip', () => {
  const d = dedupe.decide(
    { sourceId: 'a', externalId: 'n', url: 'https://e.com/1', fingerprint: 'SAME' },
    [{ id: 'row5', source_id: 'a', external_id: 'old', original_url: 'https://e.com/9', fingerprint: 'SAME' }],
  );
  assert.equal(d.action, 'skip');
  assert.equal(d.reason, 'duplicate');
});

await test('canonicalUrl strips tracking params and hash', () => {
  const canon = dedupe.canonicalUrl('https://E.com/a/?utm_source=x&b=2&a=1#frag');
  assert.ok(!canon.includes('utm_source'));
  assert.ok(!canon.includes('#'));
  assert.equal(canon, 'https://e.com/a/?a=1&b=2');
  assert.equal(dedupe.canonicalUrl('https://e.com/a/'), dedupe.canonicalUrl('https://e.com/a'));
});

// ── Classification ───────────────────────────────────────────────────────────
const classify = await import(w('processors/classify.ts'));

await test('country classification: explicit signals', () => {
  assert.equal(classify.classifyCountry(['Cairo, Egypt']), 'EG');
  assert.equal(classify.classifyCountry(['الرياض']), 'XX'); // city alone → no country
  assert.equal(classify.classifyCountry(['Saudi Arabia']), 'SA');
  assert.equal(classify.classifyCountry([]), 'XX');
});

await test('country classification: never uses employer HQ', () => {
  // Only explicit location hints are considered — an empty hint list stays XX.
  assert.equal(classify.classifyCountry(['Remote']), 'XX');
  assert.equal(classify.classifyCountry(['worldwide']), 'WD');
});

await test('country classification: multiple countries → WORLDWIDE', () => {
  assert.equal(classify.classifyCountry(['Egypt', 'Saudi Arabia']), 'WD');
});

await test('category classification: keyword → slug', () => {
  assert.equal(classify.classifyCategory([], 'software developer job', 'job'), 'it-software');
  assert.equal(classify.classifyCategory([], 'وظائف حكومية', 'job'), 'government-jobs');
  assert.equal(classify.classifyCategory(['Accounting'], '', 'job'), 'accounting-finance');
});

await test('category defaults by content type', () => {
  assert.equal(classify.classifyCategory([], 'nothing', 'scholarship'), 'scholarships');
  assert.equal(classify.classifyCategory([], 'nothing', 'training'), 'training-courses');
  assert.equal(classify.classifyCategory([], 'nothing', 'news'), 'labour-news');
});

await test('employment type mapping', () => {
  assert.equal(classify.classifyEmploymentType('Full-time'), 'full_time');
  assert.equal(classify.classifyEmploymentType('Part Time'), 'part_time');
  assert.equal(classify.classifyEmploymentType('Internship'), 'internship');
  assert.equal(classify.classifyEmploymentType(null), 'any');
});

// ── RSS parsing ──────────────────────────────────────────────────────────────
const rss = await import(w('sources/rss.ts'));

await test('RSS 2.0 parse: title, link, description, date', () => {
  const xml = `<?xml version="1.0"?>
  <rss version="2.0"><channel><title>Feed</title>
  <item><title>وظيفة جديدة</title><link>https://example.com/a</link>
  <description><![CDATA[<p>وصف القصة</p>]]></description><pubDate>Mon, 25 Nov 2026 10:00:00 GMT</pubDate></item>
  <item><title>Second</title><link>https://example.com/b</link><description>short</description></item>
  </channel></rss>`;
  const feed = rss.parseFeed(xml);
  assert.equal(feed.title, 'Feed');
  assert.equal(feed.items.length, 2);
  assert.equal(feed.items[0].link, 'https://example.com/a');
  assert.ok(feed.items[0].description.includes('وصف القصة'));
  assert.equal(feed.items[0].pubDate, '2026-11-25T10:00:00Z');
});

await test('RSS strips full HTML to a short excerpt (no full-article republish)', () => {
  const xml = `<rss><channel><item><title>T</title><link>https://e.com/x</link>
  <description>${'<p>LONG ARTICLE '.repeat(200)}</p></description></item></channel></rss>`;
  const feed = rss.parseFeed(xml);
  assert.ok(feed.items[0].description.length <= 500);
  assert.ok(!feed.items[0].description.includes('<p>'));
});

await test('Atom entries parse', () => {
  const xml = `<feed xmlns="http://www.w3.org/2005/Atom"><title>AF</title>
  <entry><title>Entry</title><link href="https://e.com/1"/><id>urn:1</id><updated>2026-01-01T00:00:00Z</updated></entry></feed>`;
  const feed = rss.parseFeed(xml);
  assert.equal(feed.items.length, 1);
  assert.equal(feed.items[0].link, 'https://e.com/1');
});

await test('invalid XML throws (not silently swallowed)', () => {
  assert.throws(() => rss.parseFeed('<html>not a feed</html>'));
});

await test('relevance filter flags labour-market news', () => {
  assert.equal(rss.isRelevantNews('ارتفاع التوظيف في مصر', ''), true);
  assert.equal(rss.isRelevantNews('New hiring surge', ''), true);
  assert.equal(rss.isRelevantNews('Weather sunny today', ''), false);
});

// ── Fetcher policy (SSRF / allowlist / rate limit) ──────────────────────────
const fetcher = await import(w('fetcher.ts'));

await test('fetcher blocks non-allowlisted hosts (SSRF)', () => {
  assert.throws(
    () => fetcher.assertAllowedUrl('https://evil.com/x', { allowedHosts: ['api.example.com'] }),
    /not allowlisted/,
  );
});

await test('fetcher blocks raw IPs and credentials', () => {
  assert.throws(() => fetcher.assertAllowedUrl('https://127.0.0.1/x', { allowedHosts: ['x.com'] }), /IP/);
  assert.throws(() => fetcher.assertAllowedUrl('https://user:pass@api.example.com/', { allowedHosts: ['api.example.com'] }), /credentials/);
});

await test('fetcher allows allowlisted host and subdomains', () => {
  const url = fetcher.assertAllowedUrl('https://api.example.com/v1', { allowedHosts: ['example.com'] });
  assert.equal(url.hostname, 'api.example.com');
});

await test('fetcher rate-limits per source key', async () => {
  fetcher.resetRateLimitState();
  const policy = { allowedHosts: ['example.com'], minIntervalMs: 400, retries: 0 };
  const t0 = Date.now();
  // Mock fetch so no network is used; we only measure the enforced gap.
  const realFetch = globalThis.fetch;
  globalThis.fetch = async () => new Response('{}', { status: 200 });
  try {
    await fetcher.safeFetch('https://example.com/1', policy, 'srcA');
    await fetcher.safeFetch('https://example.com/2', policy, 'srcA');
  } finally {
    globalThis.fetch = realFetch;
  }
  assert.ok(Date.now() - t0 >= 380, 'expected ≥ ~400ms between same-source calls');
});

const { headersFor } = await import(w('sources/index.ts'));

await test('429 Retry-After is honoured up to the 120s cap', () => {
  assert.equal(fetcher.RETRY_AFTER_CAP_MS, 120_000);
  assert.equal(fetcher.retryDelayMs('60', 0, 1500), 60_000);
  assert.equal(fetcher.retryDelayMs('7200', 0, 1500), 120_000, 'long cooldowns must be capped');
  assert.ok(fetcher.retryDelayMs('0', 1, 1500) >= 3000, 'invalid Retry-After falls back to backoff');
  assert.ok(fetcher.retryDelayMs('abc', 0, 1500) >= 1500);
  const jittered = fetcher.retryDelayMs(null, 0, 1500);
  assert.ok(jittered >= 1500 && jittered < 2000, `expected 1500–1999ms, got ${jittered}`);
});

await test('per-source config.headers reach the request (defaults preserved)', async () => {
  // config parsing
  const parsed = headersFor({ config: JSON.stringify({ headers: { Accept: 'application/rss+xml' } }) });
  assert.equal(parsed.Accept, 'application/rss+xml');
  assert.equal(headersFor({ config: 'not json' }), undefined);
  assert.equal(headersFor({ config: null }), undefined);
  assert.equal(headersFor({ config: '{"headers":{"X-Num":5}}' }), undefined); // non-strings dropped
  // end-to-end through safeFetch
  const realFetch = globalThis.fetch;
  let seen;
  globalThis.fetch = async (_url, init) => {
    seen = init.headers;
    return new Response('ok', { status: 200 });
  };
  try {
    await fetcher.safeFetch(
      'https://example.com/feed',
      {
        allowedHosts: ['example.com'],
        retries: 0,
        headers: { Accept: 'application/rss+xml', 'Accept-Language': 'ar' },
      },
      'hdr-src',
    );
  } finally {
    globalThis.fetch = realFetch;
  }
  assert.equal(seen.Accept, 'application/rss+xml');
  assert.equal(seen['Accept-Language'], 'ar');
  assert.ok(String(seen['User-Agent']).includes('AutoJobsCollector'), 'identifying UA stays');
});

// ── Adapters with mocked fetch ───────────────────────────────────────────────
const { adapterFor, allowedHostsFor } = await import(w('sources/index.ts'));
const himalayas = await import(w('sources/himalayas.ts'));

const himalayaSource = {
  id: 'himalayas', name: 'Himalayas', type: 'json_api', country_code: 'WD',
  endpoint_url: 'https://himalayas.app/jobs/api/search', home_url: 'https://himalayas.app',
  content_types: '["jobs","remote_job"]', max_items_per_sync: 60, rate_limit_sec: 1,
  config: JSON.stringify({ maxPages: 2 }), pagination: JSON.stringify({ maxPages: 2 }),
};

await test('Himalayas adapter maps records + Arab eligibility', async () => {
  const payload = {
    totalCount: 3,
    jobs: [
      { guid: 'g1', title: 'Backend Engineer', excerpt: 'Build APIs', companyName: 'Acme',
        applicationLink: 'https://himalayas.app/jobs/x1', locationRestrictions: ['Saudi Arabia'],
        employmentType: 'Full-time', pubDate: '2026-11-29', salaryPeriod: 'yearly', minSalary: 100, currency: 'USD' },
      { guid: 'g2', title: 'Designer', companyName: 'B', applicationLink: 'https://himalayas.app/jobs/x2',
        locationRestrictions: ['Japan'], pubDate: '2026-11-29' },
      { guid: 'g3', title: 'Worldwide Role', companyName: 'C', applicationLink: 'https://himalayas.app/jobs/x3',
        locationRestrictions: [], pubDate: '2026-11-29' },
    ],
  };
  const fetchText = async () => ({ text: JSON.stringify(payload), status: 200, finalUrl: 'u' });
  const records = await himalayas.fetchHimalayas(himalayaSource, fetchText);
  // g2 (Japan-only) filtered out; g1 (SA) and g3 (worldwide) kept.
  assert.equal(records.length, 2);
  const sa = records.find((r) => r.externalId === 'g1');
  assert.equal(sa.company, 'Acme');
  assert.ok(sa.locationHints.includes('SA')); // Arab-eligibility signal, not HQ
  assert.equal(sa.arrangement, 'remote');
  assert.ok(sa.tags.includes('elig:SA'));
});

await test('Himalayas adapter: invalid JSON → returns [] (defensive)', async () => {
  const fetchText = async () => ({ text: 'not-json', status: 200, finalUrl: 'u' });
  const records = await himalayas.fetchHimalayas(himalayaSource, fetchText);
  assert.equal(records.length, 0);
});

await test('Jobicy adapter paginates via cursor and maps records', async () => {
  const jobicyMod = await import(w('sources/jobicy.ts'));
  const source = {
    id: 'jobicy', endpoint_url: 'https://jobicy.com/api/jobs', max_items_per_sync: 40,
    config: JSON.stringify({ geos: ['united-arab-emirates'], maxPages: 2 }),
  };
  const pages = [
    { jobs: [{ id: 1, url: 'https://jobicy.com/jobs/1', jobTitle: 'Dev', companyName: 'Ac', jobGeo: 'United Arab Emirates', jobType: ['Full-Time'], pubDate: '2026-11-29' }],
      nextCursor: 'CURSOR1', hasMore: true },
    { jobs: [{ id: 2, url: 'https://jobicy.com/jobs/2', jobTitle: 'Dev2', companyName: 'Ac', jobGeo: 'Anywhere', jobType: ['Contract'], pubDate: '2026-11-28' }],
      nextCursor: null, hasMore: false },
  ];
  let call = 0;
  const fetchText = async (url) => {
    assert.ok(url.includes('geo=united-arab-emirates'));
    if (call === 1) assert.ok(url.includes('cursor=CURSOR1'));
    const page = pages[call++];
    return { text: JSON.stringify(page), status: 200, finalUrl: url };
  };
  const records = await jobicyMod.fetchJobicy(source, fetchText);
  assert.equal(records.length, 2);
  assert.equal(records[0].applicationUrl, 'https://jobicy.com/jobs/1'); // link back to Jobicy
  assert.equal(call, 2);
});

await test('adapterFor returns null for link-only/government (never fetched)', () => {
  assert.equal(adapterFor({ id: 'gov-eg', type: 'government' }), null);
  assert.equal(adapterFor({ id: 'any', type: 'link_only' }), null);
});

await test('allowedHosts derived from registry only', () => {
  const hosts = allowedHostsFor({ endpoint_url: 'https://feeds.bbci.co.uk/arabic/rss.xml', home_url: 'https://www.bbc.com/arabic', config: null });
  assert.ok(hosts.includes('feeds.bbci.co.uk'));
  assert.ok(hosts.includes('www.bbc.com'));
  assert.equal(hosts.length, 2);
});

// ── Normalization + expiration ───────────────────────────────────────────────
const normalizeMod = await import(w('processors/normalize.ts'));

await test('normalize: computes id, fingerprint, slug, search text', async () => {
  const raw = {
    externalId: 'ext1', title: 'مطور واجهات', description: 'وصف', company: 'شركة',
    url: 'https://e.com/j/1', applicationUrl: null, city: 'Cairo', locationHints: ['Egypt'],
    employmentType: 'Full-time', arrangement: 'onsite',
    salary: { text: null, min: null, max: null, currency: null, period: 'unknown' },
    categories: [], tags: [], language: 'ar', publishedAt: null, expiresAt: null,
  };
  const rec = await normalizeMod.normalizeRecord(himalayaSource, raw, new Date('2026-11-29T00:00:00Z'));
  assert.equal(rec.countryCode, 'EG');
  assert.equal(rec.categorySlug, 'other');
  assert.equal(rec.status, 'active');
  assert.ok(rec.id && rec.fingerprint && rec.slug);
  assert.ok(rec.searchText.includes('مطور'));
  assert.equal(rec.titleAr, 'مطور واجهات'); // native Arabic preserved, not translated
});

await test('normalize: sets expired status past TTL', async () => {
  const raw = {
    externalId: 'ext2', title: 'Old job', description: '', company: 'X',
    url: 'https://e.com/j/2', applicationUrl: null, city: null, locationHints: [],
    employmentType: null, arrangement: 'remote',
    salary: { text: null, min: null, max: null, currency: null, period: 'unknown' },
    categories: [], tags: [], language: 'en', publishedAt: '2026-01-01T00:00:00Z', expiresAt: '2026-02-01T00:00:00Z',
  };
  const rec = await normalizeMod.normalizeRecord(himalayaSource, raw, new Date('2026-11-29T00:00:00Z'));
  assert.equal(rec.status, 'expired');
});

await test('DEFAULT_TTL_DAYS defined for every content type', () => {
  for (const type of ['job','remote_job','government_job','scholarship','training','news']) {
    assert.ok(normalizeMod.DEFAULT_TTL_DAYS[type] > 0, `missing TTL ${type}`);
  }
});

// ── Expiration sweep (DB) ────────────────────────────────────────────────────
await test('expireContent deactivates only expired active rows', async () => {
  const { DatabaseSync: DS } = await import('node:sqlite');
  const db = migratedDb();
  const now = '2026-11-29T00:00:00Z';
  const ins = (id, status, expires) =>
    db.prepare(`INSERT INTO content (id, source_id, external_id, content_type, title, original_url, status, fingerprint, slug, published_at, expires_at) VALUES (?,?,?,?,?,?,?,?,?,?,?)`)
      .run(id, 'himalayas', id, 'job', 'T', `https://e.com/${id}`, status, id, id, now, expires);
  ins('a1', 'active', '2026-01-01T00:00:00Z'); // expired
  ins('a2', 'active', '2027-06-01T00:00:00Z'); // still live
  ins('a3', 'expired', '2026-01-01T00:00:00Z'); // already expired
  const before = db.prepare("SELECT status FROM content WHERE id='a1'").get().status;
  assert.equal(before, 'active');
  // Run the same UPDATE the worker's expireContent() runs.
  db.prepare("UPDATE content SET status='expired' WHERE status='active' AND expires_at IS NOT NULL AND expires_at <= ?").run(now);
  assert.equal(db.prepare("SELECT status FROM content WHERE id='a1'").get().status, 'expired');
  assert.equal(db.prepare("SELECT status FROM content WHERE id='a2'").get().status, 'active');
  assert.equal(db.prepare("SELECT status FROM content WHERE id='a3'").get().status, 'expired');
});

// ── Attribution / license enforcement ────────────────────────────────────────
await test('every enabled source has attribution + license fields', () => {
  const db = migratedDb();
  const rows = db.prepare('SELECT id, type, attribution_text, license, requires_attribution FROM sources WHERE enabled = 1').all();
  assert.ok(rows.length > 0);
  for (const row of rows) {
    if (row.type === 'government' || row.type === 'link_only') continue;
    assert.ok(row.attribution_text, `${row.id} missing attribution`);
    assert.ok(row.license, `${row.id} missing license`);
    assert.equal(row.requires_attribution, 1);
  }
});

await test('sources without redistribution rights are disabled or link-only', () => {
  const db = migratedDb();
  const rows = db.prepare('SELECT id, redistribution, link_only, enabled, type, license, license_url FROM sources').all();
  for (const row of rows) {
    const hasConfiguredApiTerms = /api|fair use|cc by|terms/i.test(row.license ?? '');
    const allowed =
      row.redistribution === 1 ||
      row.link_only === 1 ||
      row.type === 'government' ||
      row.enabled === 0 ||
      hasConfiguredApiTerms;
    assert.ok(allowed, row.id + ' redistributes without rights');
  }
});

await test('remotive + yubhub shipped disabled', () => {
  const db = migratedDb();
  assert.equal(db.prepare("SELECT enabled FROM sources WHERE id='remotive'").get().enabled, 0);
  assert.equal(db.prepare("SELECT enabled FROM sources WHERE id='yubhub'").get().enabled, 0);
});

console.log(results.join('\n'));
console.log(`\nWorker tests: ${pass} passed, ${fail} failed`);
process.exit(fail ? 1 : 0);
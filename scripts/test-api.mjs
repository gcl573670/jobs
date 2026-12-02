/** Pages Functions API tests — mocked D1, zero live network. */
import assert from 'node:assert/strict';
import { pathToFileURL } from 'node:url';
import { createDb, seedContent, makeRequest, makeEnv } from './api-harness.mjs';

const ROOT = 'C:/Users/BEBO/Desktop/Site hosting Blog-tools/articles videos site files/75-jobs/autojobs-pro';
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

const load = (rel) => import(pathToFileURL(`${ROOT}/functions/${rel}`).href);

async function db() {
  const d = createDb(ROOT);
  await seedContent(d, { id: 'test000000000001' });
  await seedContent(d, {
    id: 'test000000000002',
    source_id: 'jobicy',
    external_id: 'ext-2',
    content_type: 'job',
    title: 'مهندس برمجيات',
    company: 'شركة التقنية',
    country_code: 'SA',
    title_ar: 'مهندس برمجيات أول',
    description: 'دور في الرياض',
    search_text: 'مهندس برمجيات software engineer',
    is_remote: 0,
    arrangement: 'onsite',
    original_url: 'https://example.org/job/2',
    published_at: '2026-11-28T00:00:00Z',
  });
  await seedContent(d, {
    id: 'test000000000003',
    source_id: 'bbc-arabic',
    external_id: 'ext-3',
    content_type: 'news',
    title: 'ارتفاع معدلات التوظيف',
    country_code: null,
    is_remote: 0,
    original_url: 'https://example.net/news/3',
    published_at: '2026-11-27T00:00:00Z',
  });
  await seedContent(d, {
    id: 'test000000000004',
    category_slug: 'scholarships',
    source_id: 'iie-fulbright',
    external_id: 'ext-4',
    content_type: 'scholarship',
    title: 'Chevening Scholarship 2027',
    country_code: 'JO',
    is_remote: 0,
    original_url: 'https://example.com/scholarship/4',
    published_at: '2026-11-26T00:00:00Z',
  });
  await seedContent(d, {
    id: 'test000000000005',
    category_slug: 'training-courses',
    source_id: 'opportunity-desk',
    external_id: 'ext-5',
    content_type: 'training',
    title: 'Data Analytics Bootcamp',
    country_code: 'JO',
    is_remote: 0,
    original_url: 'https://example.com/training/5',
    published_at: '2026-11-25T00:00:00Z',
  });
  return d;
}

const jobs = await load('api/jobs.js');
const scholarships = await load('api/scholarships.js');
const training = await load('api/training.js');
const news = await load('api/news.js');
const countries = await load('api/countries.js');
const categories = await load('api/categories.js');
const stats = await load('api/stats.js');
const adminStats = await load('admin/stats.js');

await test('/api/jobs returns ok + attribution', async () => {
  const res = await jobs.onRequestGet({ request: makeRequest('http://x/api/jobs'), env: makeEnv(await db()) });
  assert.equal(res.status, 200);
  const body = await res.json();
  assert.equal(body.ok, true);
  assert.equal(body.data.length, 2); // job + remote_job only (news/scholarship/training excluded)
  assert.ok(body.data[0].source.attribution !== undefined);
  assert.ok(body.data[0].source.id);
  assert.equal(body.meta.total, 2);
});

await test('/api/jobs country filter', async () => {
  const res = await jobs.onRequestGet({ request: makeRequest('http://x/api/jobs?country=SA'), env: makeEnv(await db()) });
  const body = await res.json();
  assert.equal(body.data.length, 1);
  assert.equal(body.data[0].country, 'SA');
});

await test('/api/jobs rejects invalid country', async () => {
  const res = await jobs.onRequestGet({ request: makeRequest('http://x/api/jobs?country=saudi'), env: makeEnv(await db()) });
  assert.equal(res.status, 400);
  const body = await res.json();
  assert.equal(body.ok, false);
});

await test('/api/jobs rejects page_size > 50', async () => {
  const res = await jobs.onRequestGet({ request: makeRequest('http://x/api/jobs?page_size=500'), env: makeEnv(await db()) });
  assert.equal(res.status, 400);
});

await test('/api/jobs pagination params', async () => {
  const res = await jobs.onRequestGet({ request: makeRequest('http://x/api/jobs?page_size=1&page=2'), env: makeEnv(await db()) });
  const body = await res.json();
  assert.equal(body.data.length, 1);
  assert.equal(body.meta.page, 2);
  assert.equal(body.meta.pages, 2);
});

await test('/api/jobs q search (Arabic + English)', async () => {
  const d = await db();
  // Arabic keyword → the SA Arabic-titled role (word-level, not substring)
  const res = await jobs.onRequestGet({ request: makeRequest('http://x/api/jobs?q=' + encodeURIComponent('مهندس برمجيات')), env: makeEnv(d) });
  const body = await res.json();
  assert.equal(body.data.length, 1);
  assert.equal(body.data[0].country, 'SA');
  // English keyword → the AE role
  const res2 = await jobs.onRequestGet({ request: makeRequest('http://x/api/jobs?q=' + encodeURIComponent('Senior Software')), env: makeEnv(d) });
  const body2 = await res2.json();
  assert.equal(body2.data.length, 1);
  assert.equal(body2.data[0].country, 'AE');
});

await test('/api/jobs remote filter', async () => {
  const res = await jobs.onRequestGet({ request: makeRequest('http://x/api/jobs?remote=1'), env: makeEnv(await db()) });
  const body = await res.json();
  assert.equal(body.data.length, 1);
  assert.equal(body.data[0].arrangement, 'remote');
});

await test('/api/jobs excludes expired', async () => {
  const d = await db();
  await seedContent(d, {
    id: 'test000000000006',
    source_id: 'himalayas',
    external_id: 'ext-6',
    title: 'Expired role',
    status: 'expired',
    original_url: 'https://example.com/job/6',
  });
  const res = await jobs.onRequestGet({ request: makeRequest('http://x/api/jobs'), env: makeEnv(d) });
  const body = await res.json();
  assert.equal(body.data.length, 2); // expired one not shown
});

await test('/api/scholarships pins content type', async () => {
  const res = await scholarships.onRequestGet({ request: makeRequest('http://x/api/scholarships'), env: makeEnv(await db()) });
  const body = await res.json();
  assert.equal(body.ok, true);
  assert.equal(body.data.length, 1);
  assert.equal(body.meta.content_type, 'scholarship');
  assert.equal(body.data[0].source.id, 'iie-fulbright');
});

await test('/api/news returns news items', async () => {
  const res = await news.onRequestGet({ request: makeRequest('http://x/api/news'), env: makeEnv(await db()) });
  const body = await res.json();
  assert.equal(body.data.length, 1);
  assert.equal(body.data[0].source.id, 'bbc-arabic');
});

await test('/api/training returns training items', async () => {
  const res = await training.onRequestGet({ request: makeRequest('http://x/api/training'), env: makeEnv(await db()) });
  const body = await res.json();
  assert.equal(body.data.length, 1);
  assert.equal(body.data[0].country, 'JO');
});

await test('/api/countries lists 25 rows incl. 22 members', async () => {
  const res = await countries.onRequestGet({ request: makeRequest('http://x/api/countries'), env: makeEnv(await db()) });
  const body = await res.json();
  assert.equal(body.meta.arab_league_members, 22);
  assert.equal(body.data.length, 25);
  const eg = body.data.find((c) => c.code === 'EG');
  assert.equal(eg.active_count, 0); // honest zero
  const sa = body.data.find((c) => c.code === 'SA');
  assert.equal(sa.active_count, 1);
  const jo = body.data.find((c) => c.code === 'JO');
  assert.equal(jo.active_count, 2); // training + scholarship both country JO
});

await test('/api/categories lists bilingual categories', async () => {
  const res = await categories.onRequestGet({ request: makeRequest('http://x/api/categories'), env: makeEnv(await db()) });
  const body = await res.json();
  assert.equal(body.ok, true);
  assert.equal(body.data.length, 16);
  const it = body.data.find((c) => c.slug === 'it-software');
  assert.equal(it.name_ar, 'برمجة وتقنية');
  assert.equal(it.active_count, 3); // row1+row2+row3 default to it-software
});

await test('/api/stats aggregate shape', async () => {
  const res = await stats.onRequestGet({ request: makeRequest('http://x/api/stats'), env: makeEnv(await db()) });
  const body = await res.json();
  assert.equal(body.data.total_active, 5);
  // row1 = AE, row2 = SA, row3 news = NULL (→ XX), rows 4–5 = JO
  assert.equal(body.data.countries.AE, 1); // the null-country news row is bucketed as XX
  assert.equal(body.data.countries.XX, 1);
  assert.equal(body.data.countries.SA, 1);
  assert.equal(body.data.types.news, 1);
  assert.equal(body.data.types.scholarship, 1);
  assert.equal(body.data.types.training, 1);
  assert.ok(Array.isArray(body.data.sources));
  assert.equal(body.data.sources.length, 32); // all 32 seeded sources reported
});

await test('/api/stats total_active excludes expired rows', async () => {
  const d = await db();
  await seedContent(d, {
    id: 'testexpired000001', source_id: 'himalayas', external_id: 'ext-exp',
    content_type: 'job', title: 'expired job', status: 'expired',
    country_code: 'AE', original_url: 'https://example.com/expired-job',
    published_at: '2026-01-01T00:00:00Z',
  });
  const res = await stats.onRequestGet({ request: makeRequest('http://x/api/stats'), env: makeEnv(d) });
  const body = await res.json();
  assert.equal(body.data.total_active, 5, 'expired rows must not count as active');
  assert.equal(body.data.total_expired, 1);
});

await test('/api/countries buckets NULL country_code as XX (honest unknown count)', async () => {
  const res = await countries.onRequestGet({ request: makeRequest('http://x/api/countries'), env: makeEnv(await db()) });
  const body = await res.json();
  const xx = body.data.find((c) => c.code === 'XX');
  assert.ok(xx, 'missing XX pseudo country');
  assert.equal(xx.active_count, 1, 'the null-country news fixture must be counted as XX');
});

await test('admin/stats disabled without token', async () => {
  const res = await adminStats.onRequestGet({ request: makeRequest('http://x/admin/stats'), env: makeEnv(await db()) });
  assert.equal(res.status, 403);
});

await test('admin/stats rejects wrong token', async () => {
  const res = await adminStats.onRequestGet({
    request: makeRequest('http://x/admin/stats', { headers: { authorization: 'Bearer wrong' } }),
    env: makeEnv(await db(), { ADMIN_TOKEN: 'secret-token' }),
  });
  assert.equal(res.status, 401);
});

await test('admin/stats accepts correct token', async () => {
  const res = await adminStats.onRequestGet({
    request: makeRequest('http://x/admin/stats', { headers: { authorization: 'Bearer secret-token' } }),
    env: makeEnv(await db(), { ADMIN_TOKEN: 'secret-token' }),
  });
  assert.equal(res.status, 200);
  const body = await res.json();
  assert.equal(body.data.active, 5);
  assert.ok(body.data.by_source.length > 0);
});

await test('rate limiter blocks after limit', async () => {
  const { rateLimit } = await load('api/_lib.js');
  const d = await db();
  const env = makeEnv(d);
  const req = makeRequest('http://x/api/jobs', { headers: { 'cf-connecting-ip': '9.9.9.9' } });
  let allowed = true;
  for (let i = 0; i < 61; i += 1) allowed = await rateLimit(env, req, { limit: 60, windowMs: 60000 });
  assert.equal(allowed, false);
});

// ── D1 bind() regression ──────────────────────────────────────────────────────
// Cloudflare D1's bind() returns a NEW statement; the original stays unbound.
// Discarding the result made every parameterised endpoint 500 in production
// while the mutating mock hid it. These tests pin the semantics down.

await test('harness enforces D1 bind semantics (bind returns a new statement)', async () => {
  const d = await db();
  let threw = false;
  try {
    await d.prepare('SELECT COUNT(*) AS n FROM content WHERE content_type = ?').first();
  } catch {
    threw = true;
  }
  assert.ok(threw, 'executing an unbound statement must throw');

  const stmt = d.prepare('SELECT COUNT(*) AS n FROM content WHERE content_type = ?');
  const bound = stmt.bind('news');
  const row = await bound.first();
  assert.equal(row.n, 1, 'chained bind() must work');
  // the original statement is still unbound
  await assert.rejects(() => stmt.first(), /Too few parameter values/);
});

await test('countries?type= returns ok (parameterised count binds correctly)', async () => {
  const res = await countries.onRequestGet({
    request: makeRequest('http://x/api/countries?type=news'),
    env: makeEnv(await db()),
  });
  assert.equal(res.status, 200);
  const body = await res.json();
  assert.equal(body.ok, true);
  assert.equal(body.data.length, 25);
});

await test('categories?type= returns ok (parameterised count binds correctly)', async () => {
  const res = await categories.onRequestGet({
    request: makeRequest('http://x/api/categories?type=news'),
    env: makeEnv(await db()),
  });
  assert.equal(res.status, 200);
  const body = await res.json();
  assert.equal(body.ok, true);
  assert.ok(Array.isArray(body.data));
  assert.ok(body.data.length > 0);
});

await test('list endpoints bind every placeholder (count + rows)', async () => {
  for (const [name, mod] of [['jobs', jobs], ['scholarships', scholarships], ['training', training], ['news', news]]) {
    const res = await mod.onRequestGet({
      request: makeRequest(`http://x/api/${name}?page=1&page_size=10`),
      env: makeEnv(await db()),
    });
    assert.equal(res.status, 200, `${name} returned ${res.status}`);
    const body = await res.json();
    assert.equal(body.ok, true, `${name}: ${JSON.stringify(body)}`);
    assert.ok(typeof body.meta.total === 'number', `${name} missing meta.total`);
  }
});

console.log(results.join('\n'));
console.log(`\nAPI tests: ${pass} passed, ${fail} failed`);
process.exit(fail ? 1 : 0);
/**
 * sync-data.mjs — pull the public API snapshot used by the static build.
 *
 * Why a snapshot? Astro is a static site generator: pages are rendered at
 * build time and cannot query D1 on each request. This script fetches the
 * public /api/* endpoints once and writes src/data/aggregator/*.json, which
 * the Astro pages import. The live API (Pages Functions) stays authoritative;
 * re-run this script (or a CI step) whenever the DB changes, then rebuild.
 *
 * Usage:
 *   node scripts/sync-data.mjs --base=https://autojobs.pages.dev
 *   node scripts/sync-data.mjs            # defaults to PUBLIC_API_BASE or site URL
 *
 * The script is tolerant: if the API is unreachable it writes empty arrays and
 * exits 0 (so builds never depend on network), unless --strict is passed.
 */
import fs from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const OUT_DIR = path.join(__dirname, '..', 'src', 'data', 'aggregator');

const args = process.argv.slice(2);
const getArg = (name, fallback = null) => {
  const hit = args.find((a) => a.startsWith(`--${name}=`));
  return hit ? hit.split('=').slice(1).join('=') : fallback;
};
const strict = args.includes('--strict');

const base =
  getArg('base') ||
  process.env.PUBLIC_API_BASE ||
  'https://autojobs.pages.dev';

/** Max rows to pull per feed (page_size cap is 50 at the API). */
const PAGES_PER_FEED = 4;
const PAGE_SIZE = 50;

const ENDPOINTS = [
  { key: 'jobs', path: '/api/jobs', types: ['job', 'remote_job', 'government_job'] },
  { key: 'scholarships', path: '/api/scholarships' },
  { key: 'training', path: '/api/training' },
  { key: 'news', path: '/api/news' },
];

async function fetchJson(url) {
  const controller = new AbortController();
  const timer = setTimeout(() => controller.abort(), 20_000);
  try {
    const response = await fetch(url, { signal: controller.signal, headers: { accept: 'application/json' } });
    if (!response.ok) throw new Error(`HTTP ${response.status}`);
    return await response.json();
  } finally {
    clearTimeout(timer);
  }
}

async function fetchFeed(pathname) {
  const all = [];
  for (let page = 1; page <= PAGES_PER_FEED; page += 1) {
    const url = new URL(pathname, base);
    url.searchParams.set('page', String(page));
    url.searchParams.set('page_size', String(PAGE_SIZE));
    const json = await fetchJson(url.toString());
    if (!json.ok) break;
    all.push(...(json.data ?? []));
    if (all.length >= (json.meta?.total ?? 0)) break;
  }
  return all;
}

async function fetchCatsAndCountries() {
  const [cats, countries, stats] = await Promise.all([
    fetchJson(new URL('/api/categories', base).toString()).catch(() => null),
    fetchJson(new URL('/api/countries', base).toString()).catch(() => null),
    fetchJson(new URL('/api/stats', base).toString()).catch(() => null),
  ]);
  // Countries file is written separately (it seeds the static country routes).
  if (countries?.ok) {
    await fs.writeFile(path.join(OUT_DIR, 'countries.json'), JSON.stringify(countries.data, null, 0));
  }
  return {
    categories: cats?.ok ? cats.data : [],
    countries: countries?.ok ? countries.data : [],
    stats: stats?.ok ? stats.data : {},
  };
}

async function main() {
  await fs.mkdir(OUT_DIR, { recursive: true });

  const written = [];
  const failures = [];

  for (const endpoint of ENDPOINTS) {
    let data = [];
    try {
      data = await fetchFeed(endpoint.path);
    } catch (error) {
      failures.push(`${endpoint.path}: ${error.message}`);
      data = [];
    }
    const file = path.join(OUT_DIR, `${endpoint.key}.json`);
    await fs.writeFile(file, JSON.stringify(data, null, 0));
    written.push(`${endpoint.key}: ${data.length}`);
  }

  let extra = { categories: [], countries: [], stats: {} };
  try {
    extra = await fetchCatsAndCountries();
  } catch (error) {
    failures.push(`metadata: ${error.message}`);
  }
  await fs.writeFile(path.join(OUT_DIR, 'meta.json'), JSON.stringify(extra, null, 0));
  written.push(`meta: cats=${extra.categories.length} countries=${extra.countries.length}`);

  const stamp = new Date().toISOString();
  await fs.writeFile(
    path.join(OUT_DIR, 'generated.json'),
    JSON.stringify({ generated_at: stamp, base, failures }, null, 2),
  );

  console.log(`[sync-data] → src/data/aggregator @ ${stamp}`);
  for (const line of written) console.log(`  ${line}`);
  if (failures.length) {
    for (const f of failures) console.warn(`  ! ${f}`);
    if (strict) {
      console.error('[sync-data] strict mode: failing build');
      process.exit(1);
    }
    console.log('[sync-data] wrote empty datasets (build continues without network)');
  }
}

main().catch((error) => {
  console.error('[sync-data] fatal:', error.message);
  if (strict) process.exit(1);
});
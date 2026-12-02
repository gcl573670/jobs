/**
 * Mock D1 harness for Pages Functions — runs with plain `node`.
 * Implements just enough of the D1 prepared-statement API (bind/first/all/run)
 * backed by node:sqlite, and a tiny Request shim.
 */
import { DatabaseSync } from 'node:sqlite';
import fs from 'node:fs';
import path from 'node:path';

export function createDb(projectRoot) {
  const db = new DatabaseSync(':memory:');
  const dir = path.join(projectRoot, 'worker', 'migrations');
  for (const file of fs.readdirSync(dir).filter((f) => f.endsWith('.sql')).sort()) {
    db.exec(fs.readFileSync(path.join(dir, file), 'utf8'));
  }
  return wrap(db);
}

export function wrap(sqlite) {
  // Serialize all statements so awaited run() completes before later reads —
  // node:sqlite (experimental) can otherwise resolve run() before the write is
  // visible to a subsequent get() in the same tick.
  let queue = Promise.resolve();
  const enqueue = (fn) => {
    const next = queue.then(fn, fn);
    queue = next.catch(() => {});
    return next;
  };

  // D1-faithful semantics (this is what made the production 500s possible):
  //  - bind() returns a NEW statement; the original stays unbound.
  //  - executing a statement whose placeholders were never bound throws,
  //    exactly like Cloudflare's "Too few parameter values were provided".
  const placeholders = (sql) => (sql.match(/\?/g) ?? []).length;
  return {
    prepare(sql) {
      const make = (bound) => {
        const statement = {
          bind(...values) {
            return make(values.map((value) => (value === undefined ? null : value)));
          },
          assertBound() {
            const expected = placeholders(sql);
            if (expected > bound.length) {
              throw new Error(
                `D1PreparedStatementError: Too few parameter values were provided (expected ${expected}, got ${bound.length})`,
              );
            }
            if (bound.length > expected) {
              throw new Error(
                `D1PreparedStatementError: Too many parameter values were provided (expected ${expected}, got ${bound.length})`,
              );
            }
          },
          async first() {
            statement.assertBound();
            return enqueue(() => {
              const row = sqlite.prepare(sql).get(...bound);
              return row === undefined ? null : row;
            });
          },
          async all() {
            statement.assertBound();
            return enqueue(() => ({ results: sqlite.prepare(sql).all(...bound) }));
          },
          async run() {
            statement.assertBound();
            return enqueue(() => {
              sqlite.prepare(sql).run(...bound);
              return { success: true };
            });
          },
        };
        return statement;
      };
      return make([]);
    },
    async batch(statements) {
      const out = [];
      for (const s of statements) out.push(await s.run());
      return out;
    },
    async exec(sql) {
      sqlite.exec(sql);
      return { count: 0, duration: 0 };
    },
  };
}

/** Seed a demo content row so list endpoints have data. */
export function seedContent(db, overrides = {}) {
  const auto = 'a' + Date.now().toString(36) + Math.random().toString(36).slice(2, 8);
  const row = {
    id: overrides.id ?? 'test000000000001',
    source_id: overrides.source_id ?? 'himalayas',
    external_id: overrides.external_id ?? 'ext-1',
    content_type: overrides.content_type ?? 'remote_job',
    title: overrides.title ?? 'Senior Software Engineer',
    title_ar: overrides.title_ar ?? null,
    description: overrides.description ?? 'Build great products remotely.',
    description_ar: overrides.description_ar ?? null,
    company: overrides.company ?? 'Acme',
    city: overrides.city ?? null,
    // explicit null (unknown country) must stay null — `??` would hide it
    country_code: 'country_code' in overrides ? overrides.country_code : 'AE',
    // default to a valid seeded category; call sites should override for uniqueness
  category_slug: overrides.category_slug ?? 'it-software',
    employment_type: overrides.employment_type ?? 'full_time',
    arrangement: overrides.arrangement ?? 'remote',
    salary_min: overrides.salary_min ?? null,
    salary_max: overrides.salary_max ?? null,
    salary_currency: overrides.salary_currency ?? null,
    salary_period: overrides.salary_period ?? null,
    salary_text: overrides.salary_text ?? null,
    original_url: overrides.original_url ?? `https://example.com/job/${auto}`,
    application_url: overrides.application_url ?? `https://example.com/job/${auto}`,
    language: overrides.language ?? 'en',
    translation_status: overrides.translation_status ?? 'none',
    search_text: overrides.search_text ?? 'senior software engineer اسي مهندس',
    fingerprint: overrides.fingerprint ?? 'fp1',
    slug: overrides.slug ?? `senior-software-engineer-${auto}`,
    published_at: overrides.published_at ?? '2026-11-29T00:00:00Z',
    expires_at: overrides.expires_at ?? '2027-02-27T00:00:00Z',
    status: overrides.status ?? 'active',
    is_remote: overrides.is_remote ?? 1,
    created_at: '2026-11-29T00:00:00Z',
    updated_at: '2026-11-29T00:00:00Z',
  };
  const cols = Object.keys(row);
  // Wrapped in a promise + returned so the queued insert lands before any
  // subsequent queued read; call sites use `await seedContent(...)`.
  return db
    .prepare(`INSERT INTO content (${cols.join(', ')}) VALUES (${cols.map(() => '?').join(', ')})`)
    .bind(...cols.map((c) => row[c]))
    .run()
    .then(() => row);
}

export function makeRequest(url, opts = {}) {
  return {
    url,
    method: opts.method ?? 'GET',
    headers: new Map(Object.entries(opts.headers ?? {})),
    get(name) {
      return this.headers.get(name) ?? opts.headers?.[name] ?? null;
    },
  };
}

export function makeEnv(db, extra = {}) {
  return { DB: db, ...extra };
}
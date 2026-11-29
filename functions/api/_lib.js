/**
 * Shared helpers for the public aggregator API (Pages Functions).
 *
 * Design rules (spec §10 / §13):
 *  - consistent JSON envelope: { ok, meta, data }
 *  - validated query params with hard page-size limits
 *  - attribution always included in each record
 *  - internal DB errors never leak (generic message + logged server-side)
 *  - optional per-IP rate limiting (KV when bound, in-isolate fallback)
 */

const MAX_PAGE_SIZE = 50;
const DEFAULT_PAGE_SIZE = 20;

export function json(body, status = 200, headers = {}) {
  return new Response(JSON.stringify(body), {
    status,
    headers: {
      'Content-Type': 'application/json; charset=UTF-8',
      'Cache-Control': 'public, max-age=300, s-maxage=600',
      'X-Content-Type-Options': 'nosniff',
      ...headers,
    },
  });
}

export function fail(message, status = 400) {
  return json({ ok: false, error: message }, status);
}

export function internalError() {
  // Never expose internal errors or secrets to API consumers.
  console.error('[api] internal error');
  return json({ ok: false, error: 'internal error' }, 500);
}

export const CONTENT_TYPES = ['job', 'remote_job', 'government_job', 'scholarship', 'training', 'news'];
export const ARRANGEMENTS = ['remote', 'hybrid', 'onsite', 'unknown'];
export const EMPLOYMENT_TYPES = ['full_time', 'part_time', 'contract', 'internship', 'volunteer', 'any'];
export const SORTS = ['newest', 'oldest', 'relevance'];

const ISO_COUNTRY = /^[A-Z]{2}$/;

/** Parse + validate query parameters. Returns { params } or { error }. */
export function parseParams(searchParams) {
  const params = {
    country: null,
    category: null,
    type: null, // alias of content_type
    content_type: null,
    q: null,
    remote: null,
    employment: null,
    from: null,
    to: null,
    sort: 'newest',
    page: 1,
    page_size: DEFAULT_PAGE_SIZE,
  };

  const raw = (key) => {
    const value = searchParams.get(key);
    return value === null || value === '' ? null : value.trim();
  };

  const country = raw('country');
  if (country) {
    if (!ISO_COUNTRY.test(country)) return { error: 'invalid country code' };
    params.country = country;
  }

  const category = raw('category');
  if (category) {
    if (!/^[a-z0-9-]{1,40}$/.test(category)) return { error: 'invalid category' };
    params.category = category;
  }

  const contentType = raw('content_type') ?? raw('type');
  if (contentType) {
    if (!CONTENT_TYPES.includes(contentType)) return { error: 'invalid content type' };
    params.content_type = contentType;
    params.type = contentType;
  }

  const q = raw('q') ?? raw('search') ?? raw('keyword');
  if (q) {
    if (q.length > 100) return { error: 'q too long (max 100)' };
    params.q = q;
  }

  const remote = raw('remote');
  if (remote !== null) {
    if (!['1', 'true', '0', 'false'].includes(remote)) return { error: 'invalid remote flag' };
    params.remote = remote === '1' || remote === 'true';
  }

  const employment = raw('employment') ?? raw('employment_type');
  if (employment) {
    if (!EMPLOYMENT_TYPES.includes(employment)) return { error: 'invalid employment type' };
    params.employment = employment;
  }

  for (const key of ['from', 'to']) {
    const value = raw(key) ?? raw(key === 'from' ? 'date_from' : 'date_to');
    if (value) {
      if (!/^\d{4}-\d{2}(-\d{2})?$/.test(value)) return { error: `invalid ${key} date` };
      params[key] = value;
    }
  }

  const sort = raw('sort');
  if (sort) {
    if (!SORTS.includes(sort)) return { error: 'invalid sort' };
    params.sort = sort;
  }

  const page = raw('page') ?? raw('paged');
  if (page) {
    const parsed = Number(page);
    if (!Number.isInteger(parsed) || parsed < 1 || parsed > 10000) return { error: 'invalid page' };
    params.page = parsed;
  }

  const pageSize = raw('page_size') ?? raw('per_page') ?? raw('limit');
  if (pageSize) {
    const parsed = Number(pageSize);
    if (!Number.isInteger(parsed) || parsed < 1 || parsed > MAX_PAGE_SIZE) {
      return { error: `page_size must be 1..${MAX_PAGE_SIZE}` };
    }
    params.page_size = parsed;
  }

  return { params };
}

/**
 * Build the WHERE clause + bindings for a content query.
 * `baseWhere` forces status/content type defaults; params layer on top.
 */
export function buildQuery(params, defaults = {}) {
  const where = [];
  const bindings = [];

  const status = defaults.status ?? 'active';
  if (status === 'active') {
    where.push(`c.status = 'active'`);
  } else if (status !== 'all') {
    where.push(`c.status = ?`);
    bindings.push(status);
  }

  if (defaults.content_types?.length) {
    where.push(`c.content_type IN (${defaults.content_types.map(() => '?').join(',')})`);
    bindings.push(...defaults.content_types);
  }

  if (params.content_type && !defaults.content_types) {
    where.push('c.content_type = ?');
    bindings.push(params.content_type);
  }
  if (params.country) {
    where.push('c.country_code = ?');
    bindings.push(params.country);
  }
  if (params.category) {
    where.push('c.category_slug = ?');
    bindings.push(params.category);
  }
  if (params.remote) {
    where.push('c.is_remote = 1');
  }
  if (params.employment) {
    where.push('c.employment_type = ?');
    bindings.push(params.employment);
  }
  if (params.from) {
    where.push('c.published_at >= ?');
    bindings.push(params.from.length === 7 ? `${params.from}-01T00:00:00Z` : `${params.from}T00:00:00Z`);
  }
  if (params.to) {
    where.push('c.published_at <= ?');
    bindings.push(params.to.length === 7 ? `${params.to}-31T23:59:59Z` : `${params.to}T23:59:59Z`);
  }
  if (params.q) {
    // Fallback LIKE on the normalized search blob (D1 has no FTS by default).
    where.push('c.search_text LIKE ? ESCAPE \'\\\'');
    bindings.push(`%${escapeLike(params.q.toLowerCase())}%`);
  }

  const order =
    params.sort === 'oldest'
      ? 'c.published_at ASC, c.id ASC'
      : 'c.published_at DESC, c.id DESC';

  return { where, bindings, order };
}

export function escapeLike(value) {
  return value.replace(/[\\%_]/g, (match) => `\\${match}`);
}

/** Public JSON shape for one content record (attribution always present). */
export function toPublicRecord(row, site) {
  return {
    id: row.id,
    slug: row.slug,
    type: row.content_type,
    title: row.title,
    title_ar: row.title_ar ?? null,
    description: row.description ?? null,
    description_ar: row.description_ar ?? null,
    company: row.company ?? null,
    country: row.country_code ?? 'XX',
    city: row.city ?? null,
    category: row.category_slug ?? null,
    employment_type: row.employment_type ?? null,
    arrangement: row.arrangement ?? 'unknown',
    remote: row.is_remote === 1,
    salary: row.salary_min == null && row.salary_max == null && !row.salary_text
      ? null
      : {
          min: row.salary_min,
          max: row.salary_max,
          currency: row.salary_currency,
          period: row.salary_period,
          text: row.salary_text,
        },
    published_at: row.published_at,
    expires_at: row.expires_at,
    status: row.status,
    language: row.language,
    translation_status: row.translation_status,
    url: site ? new URL(row.original_url, site).toString() : row.original_url,
    original_url: row.original_url,
    application_url: row.application_url ?? row.original_url,
    source: {
      id: row.source_id,
      name: row.source_name,
      attribution: row.source_attribution,
      license: row.source_license,
      license_url: row.source_license_url,
      home_url: row.source_home,
    },
  };
}

export function baseUrl(request) {
  return new URL(request.url).origin;
}

/** Per-IP rate limit: KV if bound, otherwise in-isolate sliding window. */
const ipHits = new Map();

export async function rateLimit(env, request, { limit = 60, windowMs = 60_000 } = {}) {
  const ip =
    request.headers.get('cf-connecting-ip') ??
    request.headers.get('x-forwarded-for')?.split(',')[0]?.trim() ??
    'unknown';
  const key = `rl:${ip}`;

  if (env.API_LIMITS) {
    try {
      const current = Number((await env.API_LIMITS.get(key)) ?? '0');
      if (current >= limit) return false;
      await env.API_LIMITS.put(key, String(current + 1), { expirationTtl: Math.ceil(windowMs / 1000) });
      return true;
    } catch {
      // fall through to in-isolate limiter
    }
  }

  const now = Date.now();
  const entry = ipHits.get(key);
  if (!entry || now - entry.start > windowMs) {
    ipHits.set(key, { start: now, count: 1 });
    return true;
  }
  entry.count += 1;
  return entry.count <= limit;
}
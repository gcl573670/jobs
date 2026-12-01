/**
 * GET /api/categories — bilingual categories with active listing counts.
 * Optional ?content_type= to scope counts.
 */
import { fail, internalError, json, rateLimit, CONTENT_TYPES } from './_lib.js';

export async function onRequestGet({ request, env }) {
  if (!(await rateLimit(env, request))) {
    return json({ ok: false, error: 'rate limit exceeded' }, 429, { 'Retry-After': '60' });
  }

  const url = new URL(request.url);
  const type = url.searchParams.get('content_type') ?? url.searchParams.get('type');
  if (type && !CONTENT_TYPES.includes(type)) return fail('invalid content type');

  if (!env.DB) return json({ ok: true, meta: { total: 0 }, data: [] });

  try {
    const rows = await env.DB.prepare(
      `SELECT slug, name_ar, name_en, content_types, sort_order FROM categories ORDER BY sort_order`,
    ).all();

    const countSql = type
      ? `SELECT category_slug AS slug, COUNT(*) AS n FROM content
         WHERE status = 'active' AND content_type = ? GROUP BY category_slug`
      : `SELECT category_slug AS slug, COUNT(*) AS n FROM content
         WHERE status = 'active' GROUP BY category_slug`;
    const countStatement = env.DB.prepare(countSql);
    const countBound = type ? countStatement.bind(type) : countStatement;
    const { results: counts } = await countBound.all();
    const bySlug = new Map(counts.map((row) => [row.slug, row.n]));

    const data = rows.results.map((row) => ({
      slug: row.slug,
      name_ar: row.name_ar,
      name_en: row.name_en,
      content_types: safeArray(row.content_types),
      active_count: bySlug.get(row.slug) ?? 0,
    }));

    return json({
      ok: true,
      meta: { total: data.length, content_type: type ?? 'all', generated_at: new Date().toISOString() },
      data,
    });
  } catch (dbError) {
    console.error('[api/categories]', dbError);
    return internalError();
  }
}

function safeArray(value) {
  try {
    const parsed = JSON.parse(value);
    return Array.isArray(parsed) ? parsed : [];
  } catch {
    return [];
  }
}
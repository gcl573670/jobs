/**
 * GET /api/countries — all supported countries with LIVE listing counts
 * (never claimed coverage: counts come from the data, 0 stays 0).
 * Optional ?content_type=job|scholarship|training|news to scope counts.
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
      `SELECT code, name_ar, name_en, slug, enabled, sort_order FROM countries ORDER BY sort_order`,
    ).all();

    const countSql = type
      ? `SELECT COALESCE(c2.country_code, 'XX') AS code, COUNT(*) AS n FROM content c2
         WHERE c2.status = 'active' AND c2.content_type = ? GROUP BY code`
      : `SELECT COALESCE(country_code, 'XX') AS code, COUNT(*) AS n FROM content
         WHERE status = 'active' GROUP BY code`;
    const countStatement = env.DB.prepare(countSql);
    const countBound = type ? countStatement.bind(type) : countStatement;
    const { results: counts } = await countBound.all();
    const byCode = new Map(counts.map((row) => [row.code, row.n]));

    const data = rows.results.map((row) => ({
      code: row.code,
      name_ar: row.name_ar,
      name_en: row.name_en,
      slug: row.slug,
      url: `${url.origin}/jobs/${row.slug}/`,
      active_count: byCode.get(row.code) ?? 0,
      pseudo: row.code === 'WD' || row.code === 'ME' || row.code === 'XX',
    }));

    return json({
      ok: true,
      meta: {
        total: data.length,
        arab_league_members: 22,
        content_type: type ?? 'all',
        generated_at: new Date().toISOString(),
      },
      data,
    });
  } catch (dbError) {
    console.error('[api/countries]', dbError);
    return internalError();
  }
}
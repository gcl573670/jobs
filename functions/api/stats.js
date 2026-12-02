/**
 * GET /api/stats — aggregate platform statistics (safe, no internals).
 * Includes per-country, per-type and per-source active counts plus the last
 * successful sync time. Never exposes errors, secrets or raw logs.
 */
import { internalError, json, rateLimit } from './_lib.js';

export async function onRequestGet({ request, env }) {
  if (!(await rateLimit(env, request))) {
    return json({ ok: false, error: 'rate limit exceeded' }, 429, { 'Retry-After': '60' });
  }

  if (!env.DB) {
    return json({ ok: true, meta: {}, data: { total_active: 0, countries: {}, types: {}, sources: [] } });
  }

  try {
    const totalRow = await env.DB.prepare(
      `SELECT
         SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS total_active,
         SUM(CASE WHEN status = 'expired' THEN 1 ELSE 0 END) AS total_expired,
         SUM(CASE WHEN is_remote = 1 AND status = 'active' THEN 1 ELSE 0 END) AS active_remote
       FROM content`,
    ).first();

    const { results: byCountry } = await env.DB.prepare(
      `SELECT COALESCE(country_code, 'XX') AS code, COUNT(*) AS n
       FROM content WHERE status = 'active' GROUP BY code ORDER BY n DESC`,
    ).all();

    const { results: byType } = await env.DB.prepare(
      `SELECT content_type, COUNT(*) AS n FROM content
       WHERE status = 'active' GROUP BY content_type`,
    ).all();

    const { results: bySource } = await env.DB.prepare(
      `SELECT s.id, s.name, s.type, COUNT(c.id) AS n
       FROM sources s LEFT JOIN content c ON c.source_id = s.id AND c.status = 'active'
       GROUP BY s.id, s.name, s.type ORDER BY n DESC, s.id LIMIT 50`,
    ).all();

    const newWeek = await env.DB.prepare(
      `SELECT COUNT(*) AS n FROM content WHERE status = 'active'
         AND published_at >= strftime('%Y-%m-%dT%H:%M:%SZ', 'now', '-7 days')`,
    ).first();

    const health = await env.DB.prepare(
      `SELECT id, name, type, enabled, last_success_at, consecutive_failures
       FROM sources WHERE enabled = 1 ORDER BY id`,
    ).all();

    return json({
      ok: true,
      meta: { generated_at: new Date().toISOString() },
      data: {
        total_active: totalRow?.total_active ?? 0,
        total_expired: totalRow?.total_expired ?? 0,
        active_remote: totalRow?.active_remote ?? 0,
        new_last_7_days: newWeek?.n ?? 0,
        countries: Object.fromEntries(byCountry.map((row) => [row.code, row.n])),
        types: Object.fromEntries(byType.map((row) => [row.content_type, row.n])),
        sources: bySource.map((row) => ({
          id: row.id,
          name: row.name,
          type: row.type,
          active: row.n,
        })),
        source_health: health.results.map((row) => ({
          id: row.id,
          last_success_at: row.last_success_at,
          consecutive_failures: row.consecutive_failures,
        })),
      },
    });
  } catch (dbError) {
    console.error('[api/stats]', dbError);
    return internalError();
  }
}
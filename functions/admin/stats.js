/**
 * GET /admin/stats — PRIVATE monitoring JSON (never public, never in sitemap).
 *
 * Auth: requires `Authorization: Bearer <ADMIN_TOKEN>` where ADMIN_TOKEN is a
 * Pages secret (`wrangler secret put ADMIN_TOKEN`). If the secret is not set,
 * the endpoint stays disabled (403) — it can never be opened by accident.
 *
 * Shows: totals by country/source/category, new vs expired, failed sources,
 * last sync and per-source health — the ops view for the collector.
 */
import { json } from '../api/_lib.js';

function timingSafeEqual(a, b) {
  const encoder = new TextEncoder();
  const bufA = encoder.encode(String(a));
  const bufB = encoder.encode(String(b));
  if (bufA.length !== bufB.length) return false;
  let diff = 0;
  for (let i = 0; i < bufA.length; i += 1) diff |= bufA[i] ^ bufB[i];
  return diff === 0;
}

export async function onRequestGet({ request, env }) {
  const token = env.ADMIN_TOKEN;
  if (!token) {
    return json({ ok: false, error: 'admin disabled' }, 403);
  }

  const header = request.headers.get('authorization') ?? '';
  const provided = header.replace(/^Bearer\s+/i, '');
  if (!provided || !timingSafeEqual(provided, token)) {
    return json({ ok: false, error: 'unauthorized' }, 401, { 'WWW-Authenticate': 'Bearer' });
  }

  if (!env.DB) return json({ ok: false, error: 'database not bound' }, 503);

  try {
    const totals = await env.DB.prepare(
      `SELECT COUNT(*) AS active FROM content WHERE status = 'active'`,
    ).first();

    const expired = await env.DB.prepare(
      `SELECT COUNT(*) AS n FROM content WHERE status = 'expired'`,
    ).first();

    const { results: byCountry } = await env.DB.prepare(
      `SELECT COALESCE(country_code, 'XX') AS code, COUNT(*) AS n
       FROM content WHERE status = 'active' GROUP BY code ORDER BY n DESC`,
    ).all();

    const { results: bySource } = await env.DB.prepare(
      `SELECT s.id, s.name, s.type, s.enabled, s.last_success_at, s.last_error,
              s.consecutive_failures, COUNT(c.id) AS active
       FROM sources s LEFT JOIN content c ON c.source_id = s.id AND c.status = 'active'
       GROUP BY s.id ORDER BY s.type, s.id`,
    ).all();

    const { results: byCategory } = await env.DB.prepare(
      `SELECT category_slug AS slug, COUNT(*) AS n FROM content
       WHERE status = 'active' GROUP BY category_slug ORDER BY n DESC`,
    ).all();

    const lastSync = await env.DB.prepare(
      `SELECT started_at, status, source_id, fetched, inserted, updated, duplicates, error
       FROM sync_logs ORDER BY started_at DESC LIMIT 25`,
    ).all();

    const failed = await env.DB.prepare(
      `SELECT id, name, type, last_error, consecutive_failures, last_success_at
       FROM sources WHERE enabled = 1 AND (consecutive_failures > 0 OR last_error IS NOT NULL)
       ORDER BY consecutive_failures DESC`,
    ).all();

    return json({
      ok: true,
      meta: { generated_at: new Date().toISOString(), private: true },
      data: {
        active: totals?.active ?? 0,
        expired: expired?.n ?? 0,
        by_country: byCountry,
        by_source: bySource,
        by_category: byCategory,
        failed_sources: failed.results,
        recent_syncs: lastSync.results,
      },
    });
  } catch (dbError) {
    console.error('[admin/stats]', dbError);
    return json({ ok: false, error: 'internal error' }, 500);
  }
}
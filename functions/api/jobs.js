/**
 * GET /api/jobs — public job listing API (Arabic-first aggregator).
 *
 * Supports: country, category, content type (job|remote_job|government_job),
 * q (Arabic-normalized), remote, employment, date range, sorting, pagination.
 * Every record carries source attribution. Errors are generic.
 */
import { buildQuery, fail, internalError, json, parseParams, rateLimit, toPublicRecord } from './_lib.js';

const DEFAULT_TYPES = ['job', 'remote_job', 'government_job'];

export async function onRequestGet({ request, env }) {
  if (!(await rateLimit(env, request))) {
    return json({ ok: false, error: 'rate limit exceeded' }, 429, { 'Retry-After': '60' });
  }

  const { params, error } = parseParams(new URL(request.url).searchParams);
  if (error) return fail(error);

  if (!env.DB) return json({ ok: true, meta: { total: 0, page: params.page, page_size: params.page_size }, data: [] });

  try {
    const { where, bindings, order } = buildQuery(params, { content_types: DEFAULT_TYPES });

    const countStatement = env.DB.prepare(
      `SELECT COUNT(*) AS total FROM content c WHERE ${where.join(' AND ')}`,
    );
    // NOTE: D1's bind() returns a NEW statement — the original stays unbound.
    const countBound = bindings.length ? countStatement.bind(...bindings) : countStatement;
    const { total } = await countBound.first();

    const limitOffset = [];
    const offset = (params.page - 1) * params.page_size;
    const rowStatement = env.DB.prepare(
      `SELECT c.*, s.name AS source_name, s.attribution_text AS source_attribution,
              s.license AS source_license, s.license_url AS source_license_url, s.home_url AS source_home
       FROM content c JOIN sources s ON s.id = c.source_id
       WHERE ${where.join(' AND ')}
       ORDER BY ${order}
       LIMIT ? OFFSET ?`,
    );
    const { results } = await rowStatement.bind(...bindings, params.page_size, offset).all();
    const origin = new URL(request.url).origin;
    return json({
      ok: true,
      meta: {
        total,
        page: params.page,
        page_size: params.page_size,
        pages: Math.max(1, Math.ceil(total / params.page_size)),
        sort: params.sort,
        filters: {
          country: params.country,
          category: params.category,
          type: params.content_type,
          q: params.q,
          remote: params.remote ?? null,
          employment: params.employment,
          from: params.from,
          to: params.to,
        },
        attribution: 'Aggregated with attribution to original sources — see each item’s source block.',
        generated_at: new Date().toISOString(),
      },
      data: results.map((row) => toPublicRecord(row, origin)),
    });
  } catch (dbError) {
    console.error('[api/jobs]', dbError);
    return internalError();
  }
}
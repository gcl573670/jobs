/**
 * Shared handler for the typed list endpoints
 * (/api/scholarships, /api/training, /api/news) — same contract as /api/jobs
 * but pinned to one content type.
 */
import { buildQuery, fail, internalError, json, parseParams, rateLimit, toPublicRecord } from './_lib.js';

export function makeContentHandler(contentType) {
  return async function handler({ request, env }) {
    if (!(await rateLimit(env, request))) {
      return json({ ok: false, error: 'rate limit exceeded' }, 429, { 'Retry-After': '60' });
    }

    const { params, error } = parseParams(new URL(request.url).searchParams);
    if (error) return fail(error);
    params.content_type = null; // pinned below instead

    if (!env.DB) {
      return json({ ok: true, meta: { total: 0, page: params.page, page_size: params.page_size }, data: [] });
    }

    try {
      const { where, bindings, order } = buildQuery(params, { content_types: [contentType] });

      const countStatement = env.DB.prepare(
        `SELECT COUNT(*) AS total FROM content c WHERE ${where.join(' AND ')}`,
      );
      const countBound = bindings.length ? countStatement.bind(...bindings) : countStatement;
      const { total } = await countBound.first();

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
          content_type: contentType,
          filters: {
            country: params.country,
            category: params.category,
            q: params.q,
            from: params.from,
            to: params.to,
          },
          generated_at: new Date().toISOString(),
        },
        data: results.map((row) => toPublicRecord(row, origin)),
      });
    } catch (dbError) {
      console.error(`[api/${contentType}]`, dbError);
      return internalError();
    }
  };
}
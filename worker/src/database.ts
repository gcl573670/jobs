/**
 * D1 persistence layer — every statement is prepared/parameterized.
 */

import type { D1Like, NormalizedRecord, SourceRow, SyncSummary } from '../types.ts';
import { canonicalUrl } from './processors/deduplicate.ts';

export async function loadSources(
  db: D1Like,
  options: { enabledOnly?: boolean; types?: string[]; ids?: string[] } = {},
): Promise<SourceRow[]> {
  const clauses: string[] = [];
  const params: unknown[] = [];
  if (options.enabledOnly) clauses.push('enabled = 1');
  if (options.types?.length) {
    clauses.push(`type IN (${options.types.map(() => '?').join(',')})`);
    params.push(...options.types);
  }
  if (options.ids?.length) {
    clauses.push(`id IN (${options.ids.map(() => '?').join(',')})`);
    params.push(...options.ids);
  }
  const where = clauses.length ? ` WHERE ${clauses.join(' AND ')}` : '';
  const statement = db.prepare(`SELECT * FROM sources${where} ORDER BY id`);
  // D1's bind() returns a NEW statement; the original stays unbound.
  const bound = params.length ? statement.bind(...params) : statement;
  const result = await bound.all<SourceRow>();
  return result.results;
}

export async function startSyncLog(db: D1Like, sourceId: string, triggeredBy: string): Promise<number> {
  const statement = db
    .prepare(
      `INSERT INTO sync_logs (source_id, triggered_by, status, started_at) VALUES (?, ?, 'running', ?) RETURNING id`,
    )
    .bind(sourceId, triggeredBy, nowIso());
  const row = await statement.first<{ id: number }>();
  return row?.id ?? 0;
}

export async function finishSyncLog(
  db: D1Like,
  logId: number,
  summary: SyncSummary,
): Promise<void> {
  await db
    .prepare(
      `UPDATE sync_logs SET status = ?, http_status = ?, fetched = ?, inserted = ?, updated = ?,
       duplicates = ?, expired = ?, error = ?, duration_ms = ?, finished_at = ? WHERE id = ?`,
    )
    .bind(
      summary.status,
      summary.httpStatus ?? null,
      summary.fetched,
      summary.inserted,
      summary.updated,
      summary.duplicates,
      summary.expired,
      summary.error ?? null,
      summary.durationMs,
      nowIso(),
      logId,
    )
    .run();
}

export async function markSourceResult(
  db: D1Like,
  source: SourceRow,
  summary: SyncSummary,
): Promise<void> {
  const success = summary.status === 'success';
  await db
    .prepare(
      `UPDATE sources SET last_sync_at = ?, last_success_at = CASE WHEN ? THEN ? ELSE last_success_at END,
       last_error = ?, consecutive_failures = CASE WHEN ? THEN 0 ELSE consecutive_failures + 1 END,
       updated_at = ? WHERE id = ?`,
    )
    .bind(
      nowIso(),
      success ? 1 : 0,
      nowIso(),
      summary.error ?? null,
      success ? 1 : 0,
      nowIso(),
      source.id,
    )
    .run();
}

/** Rows that could match the incoming record (all three dedupe keys). */
export async function findMatches(
  db: D1Like,
  incoming: { sourceId: string; externalId: string | null; canonical: string; fingerprint: string },
): Promise<Array<{ id: string; source_id: string; external_id: string | null; original_url: string; fingerprint: string }>> {
  const rows = await db
    .prepare(
      `SELECT id, source_id, external_id, original_url, fingerprint FROM content
       WHERE (source_id = ? AND external_id IS NOT NULL AND external_id = ?)
          OR original_url = ?
          OR fingerprint = ?`,
    )
    // D1's bind() returns a NEW statement — chain it, never discard the result.
    .bind(
      incoming.sourceId,
      incoming.externalId ?? '',
      incoming.canonical,
      incoming.fingerprint,
    )
    .all<{ id: string; source_id: string; external_id: string | null; original_url: string; fingerprint: string }>();
  return rows.results;
}

const INSERT_COLUMNS = [
  'id', 'source_id', 'external_id', 'content_type', 'title', 'title_ar', 'description',
  'description_ar', 'company', 'city', 'country_code', 'category_slug', 'employment_type',
  'arrangement', 'salary_min', 'salary_max', 'salary_currency', 'salary_period', 'salary_text',
  'original_url', 'application_url', 'language', 'translation_status', 'search_text',
  'fingerprint', 'slug', 'published_at', 'expires_at', 'status', 'is_remote', 'created_at', 'updated_at',
] as const;

function rowValues(record: NormalizedRecord, now: string): unknown[] {
  return [
    record.id,
    record.sourceId,
    record.externalId,
    record.contentType,
    record.title,
    record.titleAr,
    record.description,
    record.descriptionAr,
    record.company,
    record.city,
    record.countryCode === 'XX' ? null : record.countryCode,
    record.categorySlug,
    record.employmentType,
    record.arrangement,
    record.salary.min,
    record.salary.max,
    record.salary.currency,
    record.salary.period,
    record.salary.text,
    canonicalUrl(record.url),
    record.applicationUrl ?? canonicalUrl(record.url),
    record.language,
    record.titleAr ? 'na' : 'none', // native Arabic = no translation needed
    record.searchText,
    record.fingerprint,
    record.slug,
    record.publishedAt,
    record.expiresAt,
    record.status,
    record.isRemote ? 1 : 0,
    now,
    now,
  ];
}

export async function insertContent(db: D1Like, record: NormalizedRecord): Promise<void> {
  const now = nowIso();
  const placeholders = INSERT_COLUMNS.map(() => '?').join(', ');
  await db
    .prepare(`INSERT INTO content (${INSERT_COLUMNS.join(', ')}) VALUES (${placeholders})`)
    .bind(...rowValues(record, now))
    .run();
  await replaceTags(db, record.id, collectTags(record));
}

/** Refresh an existing row. Provider ids and source attribution are preserved. */
export async function updateContent(db: D1Like, id: string, record: NormalizedRecord): Promise<void> {
  const now = nowIso();
  const updatable = INSERT_COLUMNS.filter(
    (column) => !['id', 'source_id', 'external_id', 'created_at', 'updated_at'].includes(column),
  );
  const assignments = updatable.map((column) => `${column} = ?`).join(', ');
  const values = rowValues(record, now);
  const bound = updatable.map((column) => values[INSERT_COLUMNS.indexOf(column)]);
  await db
    .prepare(`UPDATE content SET ${assignments}, updated_at = ? WHERE id = ?`)
    .bind(...bound, now, id)
    .run();
  await replaceTags(db, record.id, collectTags(record));
}

function collectTags(record: NormalizedRecord): string[] {
  const tags = new Set<string>();
  for (const tag of record.tags) {
    const value = String(tag).trim().toLowerCase().slice(0, 40);
    if (value) tags.add(value);
  }
  if (record.countryCode) tags.add(`cc:${record.countryCode.toLowerCase()}`);
  return [...tags].slice(0, 25);
}

async function replaceTags(db: D1Like, contentId: string, tags: string[]): Promise<void> {
  await db.prepare('DELETE FROM content_tags WHERE content_id = ?').bind(contentId).run();
  for (const tag of tags) {
    await db
      .prepare('INSERT OR IGNORE INTO content_tags (content_id, tag) VALUES (?, ?)')
      .bind(contentId, tag)
      .run();
  }
}

/** Deactivate expired listings; returns how many rows flipped to 'expired'. */
export async function expireContent(db: D1Like, now = nowIso()): Promise<number> {
  const before = await db
    .prepare(`SELECT COUNT(*) AS n FROM content WHERE status = 'active' AND expires_at IS NOT NULL AND expires_at <= ?`)
    .first<{ n: number }>(now);
  await db
    .prepare(`UPDATE content SET status = 'expired', updated_at = ? WHERE status = 'active' AND expires_at IS NOT NULL AND expires_at <= ?`)
    .bind(now, now)
    .run();
  return before?.n ?? 0;
}

export function nowIso(): string {
  return new Date().toISOString().replace(/\.\d{3}Z$/, 'Z');
}

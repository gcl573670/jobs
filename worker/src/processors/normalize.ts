/**
 * Normalization: RawRecord (adapter output) → NormalizedRecord (storage shape).
 *
 * Original text is preserved verbatim; Arabic translations are only set when
 * the source itself supplies them (Arabic feeds) — never invented here.
 */

import type { ContentType, NormalizedRecord, RawRecord, SourceRow } from '../types.ts';
import { buildSearchText, normalizeArabic, withTranslitHints } from '../arabic.ts';
import { classifyCategory, classifyCountry, classifyEmploymentType } from './classify.ts';
import { fingerprintOf, slugify, stableId } from './deduplicate.ts';

/** Default lifetimes (days) per content type when the source gives no expiry. */
export const DEFAULT_TTL_DAYS: Record<ContentType, number> = {
  job: 90,
  remote_job: 90,
  government_job: 60,
  scholarship: 180,
  training: 60,
  news: 30,
};

function parseDate(value: string | null | undefined): string | null {
  if (!value) return null;
  const date = new Date(value);
  if (Number.isNaN(date.getTime())) return null;
  return date.toISOString().replace(/\.\d{3}Z$/, 'Z');
}

function addDays(days: number, from = new Date()): string {
  const copy = new Date(from.getTime());
  copy.setUTCDate(copy.getUTCDate() + days);
  return copy.toISOString().replace(/\.\d{3}Z$/, 'Z');
}

/** Which content type does a record belong to (source default + per-record hint). */
export function resolveContentType(source: SourceRow, record: RawRecord): ContentType {
  const hint = record.meta?.contentType as ContentType | undefined;
  const allowed = JSON.parse(source.content_types || '["jobs"]') as string[];

  if (hint && allowed.includes(hint)) return hint;
  if (hint && (hint === 'news' || hint === 'scholarship' || hint === 'training')) return hint;

  if (source.type === 'government') return 'government_job';
  if (record.arrangement === 'remote' && (allowed.includes('jobs') || allowed.includes('remote_job'))) {
    return 'remote_job';
  }
  return 'job';
}

export async function normalizeRecord(
  source: SourceRow,
  raw: RawRecord,
  now: Date = new Date(),
): Promise<NormalizedRecord> {
  const contentType = resolveContentType(source, raw);

  // Country: explicit location signals only (never employer HQ).
  const countryCode = classifyCountry(raw.locationHints);

  const categorySlug = classifyCategory(
    raw.categories,
    `${raw.title} ${raw.description}`,
    contentType,
  );

  const id = await stableId(source.id, raw.externalId ?? raw.url);
  const fingerprint = await fingerprintOf(raw.title, raw.company ?? '', countryCode, raw.city ?? '');

  const titleAr = raw.language === 'ar' ? raw.title : (pickString(raw.meta?.titleAr) ?? null);
  const descriptionAr =
    raw.language === 'ar' ? raw.description : (pickString(raw.meta?.descriptionAr) ?? null);

  const publishedAt = parseDate(raw.publishedAt) ?? now.toISOString().replace(/\.\d{3}Z$/, 'Z');
  const expiresAt =
    parseDate(raw.expiresAt) ?? addDays(DEFAULT_TTL_DAYS[contentType], new Date(publishedAt));

  const searchText = withTranslitHints(
    buildSearchText([
      raw.title,
      titleAr ?? '',
      raw.company ?? '',
      raw.city ?? '',
      ...raw.locationHints,
      ...raw.categories,
      ...raw.tags,
      raw.description.slice(0, 300),
    ]),
  );

  const status: NormalizedRecord['status'] =
    new Date(expiresAt).getTime() <= now.getTime() ? 'expired' : 'active';

  return {
    ...raw,
    id,
    sourceId: source.id,
    contentType,
    titleAr,
    descriptionAr,
    countryCode,
    categorySlug,
    fingerprint,
    slug: slugify(raw.title, id, contentType, countryCode),
    searchText,
    isRemote: raw.arrangement === 'remote',
    status,
    publishedAt,
    expiresAt,
    employmentType: normalizeEmployment(raw.employmentType),
  };
}

function normalizeEmployment(value: string | null): NormalizedRecord['employmentType'] {
  return classifyEmploymentType(value);
}

function pickString(value: unknown): string | null {
  return typeof value === 'string' && value.trim() ? value.trim() : null;
}

/** Convenience for adapters: a plain-language check used by tests too. */
export function looksExpired(expiresAt: string | null, now: Date = new Date()): boolean {
  if (!expiresAt) return false;
  return new Date(expiresAt).getTime() <= now.getTime();
}

export { normalizeArabic };

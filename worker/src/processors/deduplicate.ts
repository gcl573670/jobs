/**
 * Deduplication.
 *
 * Three keys, in priority order (never merge on title alone):
 *  1. source_id + external_id      → exact provider record
 *  2. canonical original URL       → same listing mirrored
 *  3. fingerprint(normalized title + company + country + city) → advisory
 *     duplicate; used ONLY when source and URL also match or the record is
 *     otherwise new — never to merge two different companies' vacancies.
 */

import type { NormalizedRecord } from '../types.ts';
import { normalizeArabic } from '../arabic.ts';

const HEX = '0123456789abcdef';

async function sha256Hex(input: string): Promise<string> {
  const digest = await crypto.subtle.digest('SHA-256', new TextEncoder().encode(input));
  const bytes = new Uint8Array(digest);
  let out = '';
  for (const byte of bytes) out += HEX[byte >> 4] + HEX[byte & 0x0f];
  return out;
}

/** Stable record id from source + external id (or canonical URL fallback). */
export async function stableId(sourceId: string, key: string): Promise<string> {
  return (await sha256Hex(`${sourceId}:${key}`)).slice(0, 16);
}

/** Fingerprint over normalized title|company|country|city (dedupe key #3). */
export async function fingerprintOf(
  title: string,
  company: string,
  country: string,
  city: string,
): Promise<string> {
  const parts = [normalizeArabic(title), normalizeArabic(company), country, normalizeArabic(city)];
  return (await sha256Hex(parts.join('|'))).slice(0, 24);
}

/** Canonical form of a source URL (tracking params stripped, host lowercased). */
export function canonicalUrl(url: string): string {
  try {
    const parsed = new URL(url);
    parsed.hash = '';
    const drop: string[] = [];
    parsed.searchParams.forEach((_, key) => {
      if (/^(utm_|fbclid|gclid|ref|ref_src|mc_|oly_anon_id|oly_enc_id)/i.test(key)) drop.push(key);
    });
    for (const key of drop) parsed.searchParams.delete(key);
    // Sort remaining params for stability.
    const params = [...parsed.searchParams.entries()].sort(([a], [b]) => a.localeCompare(b));
    parsed.search = '';
    for (const [key, value] of params) parsed.searchParams.append(key, value);
    let href = parsed.toString();
    if (parsed.pathname !== '/' && href.endsWith('/')) href = href.slice(0, -1);
    if (parsed.pathname === '/') href = href.replace(/\/$/, '');
    return href;
  } catch {
    return url;
  }
}

export interface ExistingRow {
  id: string;
  source_id: string;
  external_id: string | null;
  original_url: string;
  fingerprint: string;
}

export type DedupeDecision =
  | { action: 'insert' }
  | { action: 'update'; id: string; reason: 'external_id' | 'canonical_url' }
  | { action: 'skip'; reason: 'duplicate' };

/**
 * Pure decision function (unit-tested).
 *
 * Priority: external id → canonical URL → fingerprint.
 * A fingerprint match (normalized title + company + country + city — never
 * the title alone) or another source's copy of the same URL counts as an
 * already-covered listing and is skipped, so a provider's own id is never
 * overwritten by a near-duplicate.
 */
export function decide(
  incoming: { sourceId: string; externalId: string | null; url: string; fingerprint: string },
  matches: ExistingRow[],
): DedupeDecision {
  const byExternal = matches.find(
    (row) =>
      incoming.externalId !== null &&
      row.source_id === incoming.sourceId &&
      row.external_id === incoming.externalId,
  );
  if (byExternal) return { action: 'update', id: byExternal.id, reason: 'external_id' };

  const canonical = canonicalUrl(incoming.url);
  const byUrl = matches.find((row) => canonicalUrl(row.original_url) === canonical);
  if (byUrl) {
    return byUrl.source_id === incoming.sourceId
      ? { action: 'update', id: byUrl.id, reason: 'canonical_url' }
      : { action: 'skip', reason: 'duplicate' };
  }

  if (matches.some((row) => row.fingerprint === incoming.fingerprint)) {
    return { action: 'skip', reason: 'duplicate' };
  }

  return { action: 'insert' };
}

export { sha256Hex };

/** URL-safe slug; keeps Arabic letters (percent-encoded by the router is fine). */
export function slugify(title: string, id: string, contentType: string, country: string): string {
  const base = String(title ?? '')
    .trim()
    .toLowerCase()
    .replace(/[\p{Diacritic}\u064B-\u0652]/gu, '')
    .replace(/[^\p{L}\p{N}]+/gu, '-')
    .replace(/^-+|-+$/g, '')
    .slice(0, 60)
    .replace(/-+$/g, '');
  const suffix = id.slice(0, 8);
  if (/^[a-z0-9]+(-[a-z0-9]+)*$/.test(base)) {
    return `${base}-${suffix}`;
  }
  // Non-ASCII (Arabic) or empty titles: deterministic ASCII slug.
  const prefix = contentType.replace(/_/g, '');
  return `${country.toLowerCase()}-${prefix}-${suffix}`;
}

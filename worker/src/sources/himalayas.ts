/**
 * Himalayas adapter — verified 2026-11-29.
 *
 * Endpoint: GET https://himalayas.app/jobs/api/search (keyless, 20/page via `page`)
 * Terms (§113): commercial use allowed; every Apply MUST use `applicationLink`;
 * visible Himalayas attribution; NO JobPosting/Google Jobs/third-party feeds;
 * remove expired jobs.
 *
 * Country handling: `locationRestrictions` is ELIGIBILITY ("open to candidates
 * in X"), never employer HQ. A record is kept only when it is open worldwide or
 * open to at least one Arab League country; the country column is set only
 * when exactly one country is eligible, otherwise WORLDWIDE (WD). Every
 * eligible Arab country is stored as an `elig:<CODE>` tag.
 */

import type { RawRecord, SourceRow } from '../types.ts';
import { stripToText } from './rss.ts';
import { countryFromHint } from '../processors/classify.ts';

export interface FetchText {
  (url: string): Promise<{ text: string; status: number; finalUrl: string }>;
}

interface HimalayaJob {
  guid?: string;
  title?: string;
  excerpt?: string;
  description?: string;
  companyName?: string;
  employmentType?: string;
  locationRestrictions?: string[];
  categories?: string[];
  parentCategories?: string[];
  minSalary?: number | null;
  maxSalary?: number | null;
  salaryPeriod?: string | null;
  currency?: string | null;
  seniority?: string | null;
  pubDate?: string;
  expiryDate?: string;
  applicationLink?: string;
}

const PAGE_SIZE = 20;

function mapPeriod(value: string | null | undefined): 'hour' | 'day' | 'month' | 'year' | 'unknown' {
  const v = (value ?? '').toLowerCase();
  if (v.includes('hour')) return 'hour';
  if (v.includes('day')) return 'day';
  if (v.includes('month')) return 'month';
  if (v.includes('year') || v.includes('annum')) return 'year';
  return 'unknown';
}

export async function fetchHimalayas(
  source: SourceRow,
  fetchText: FetchText,
): Promise<RawRecord[]> {
  const config = safeJson<{ maxPages?: number }>(source.config) ?? {};
  const maxPages = Math.max(1, Math.min(config.maxPages ?? 3, 10));
  const pagination = safeJson<{ maxPages?: number }>(source.pagination) ?? {};
  const limitPages = Math.max(1, Math.min(pagination.maxPages ?? maxPages, 10));

  const records: RawRecord[] = [];

  for (let page = 1; page <= limitPages; page += 1) {
    const url = `${source.endpoint_url}?sort=recent&page=${page}`;
    const { text } = await fetchText(url);
    const payload = safeJson<{ jobs?: HimalayaJob[]; totalCount?: number }>(text);
    const jobs = payload?.jobs ?? [];
    if (!jobs.length) break;

    for (const job of jobs) {
      const record = toRecord(job, source);
      if (record) records.push(record);
    }

    if (jobs.length < PAGE_SIZE) break;
    if (page * PAGE_SIZE >= (payload?.totalCount ?? 0)) break;
  }

  return records;
}

function toRecord(job: HimalayaJob, source: SourceRow): RawRecord | null {
  const title = (job.title ?? '').trim();
  const url = job.applicationLink ?? job.guid ?? '';
  if (!title || !/^https?:\/\//i.test(url)) return null;

  const restrictions = (job.locationRestrictions ?? []).map((value) => value.trim()).filter(Boolean);

  // Arab eligibility analysis.
  const eligibleArab = new Set<string>();
  let worldwide = restrictions.length === 0;
  for (const restriction of restrictions) {
    if (/world\s*wide|global/i.test(restriction)) worldwide = true;
    const code = countryFromHint(restriction);
    if (code && code !== 'WD' && code !== 'ME' && code !== 'XX') eligibleArab.add(code);
  }
  if (!worldwide && eligibleArab.size === 0) return null; // not open to Arab applicants

  const description = stripToText(job.description ?? job.excerpt ?? '', 1200);
  const tags = [...eligibleArab].map((code) => `elig:${code}`);

  // Location authority for classification: "worldwide" when the source says so,
  // otherwise only the Arab eligibility signals (never employer HQ, never
  // non-Arab locations of a remote role).
  const locationHints = worldwide ? ['worldwide'] : [...eligibleArab];

  return {
    externalId: job.guid ?? url,
    title,
    description,
    company: job.companyName ?? null,
    url,
    applicationUrl: job.applicationLink ?? null,
    city: null,
    locationHints,
    employmentType: job.employmentType ?? null,
    arrangement: 'remote',
    salary: {
      text: null,
      min: typeof job.minSalary === 'number' ? job.minSalary : null,
      max: typeof job.maxSalary === 'number' ? job.maxSalary : null,
      currency: job.currency ?? null,
      period: mapPeriod(job.salaryPeriod),
    },
    categories: [...(job.categories ?? []), ...(job.parentCategories ?? [])],
    tags,
    language: 'en',
    publishedAt: job.pubDate ?? null,
    expiresAt: job.expiryDate ?? null,
    meta: {
      worldwide,
      seniority: job.seniority ?? null,
      sourceName: source.name,
      linkback: 'https://himalayas.app',
    },
  };
}

function safeJson<T>(value: string | null | undefined): T | null {
  if (!value) return null;
  try {
    return JSON.parse(value) as T;
  } catch {
    return null;
  }
}

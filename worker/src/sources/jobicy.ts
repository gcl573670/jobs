/**
 * Jobicy adapter — verified 2026-11-29.
 *
 * Endpoint: GET https://jobicy.com/api/jobs (public, keyless, cursor pages).
 * Docs: https://jobi.cy/apidocs
 *
 * Fair use (quoted): "You're welcome to create your own job board, aggregator
 * … as long as you follow the fair use guidelines: credit Jobicy as the source
 * and don't present the listings as your own postings." Apply links from the
 * public API must point to the original job pages on Jobicy. Rate limit:
 * 30 req/s shared; "start a new automated pass no more than once per hour";
 * avoid minute 00 (our cron uses :40).
 *
 * Coverage: `geo` supports United Arab Emirates (verified live); Egypt is NOT
 * a valid geo (HTTP 400). Each eligible Arab geo is requested separately so a
 * country only appears when Jobicy actually has matching listings — never
 * faked.
 */

import type { RawRecord, SourceRow } from '../types.ts';
import { stripToText } from './rss.ts';
import type { FetchText } from './himalayas.ts';

/**
 * The only Arab League geo slug Jobicy accepts (verified 2026-11-29).
 * egypt / saudi-arabia / qatar / kuwait / middle-east all return HTTP 400 —
 * the geo list in the docs covers USA, Canada, Europe, APAC, LATAM, Israel
 * and United Arab Emirates only. Never add unverified slugs (400 aborts
 * the sync pass); extend this list only after testing a slug yourself.
 */
export const JOBICY_ARAB_GEOS = ['united-arab-emirates'] as const;

interface JobicyJob {
  id: number;
  url: string;
  jobSlug?: string;
  jobTitle: string;
  companyName: string;
  jobIndustry?: string[];
  jobType?: string[];
  jobGeo?: string;
  jobLevel?: string;
  jobExcerpt?: string;
  jobDescription?: string;
  pubDate?: string;
  salaryMin?: number;
  salaryMax?: number;
  salaryCurrency?: string;
  salaryPeriod?: string;
}

interface JobicyPage {
  jobs?: JobicyJob[];
  nextCursor?: string | null;
  hasMore?: boolean;
}

function mapType(values: string[] | undefined): string | null {
  const joined = (values ?? []).join(' ').toLowerCase();
  if (joined.includes('full')) return 'full_time';
  if (joined.includes('part')) return 'part_time';
  if (joined.includes('contract')) return 'contract';
  if (joined.includes('freelance') || joined.includes('intern')) return 'internship';
  return null;
}

function mapPeriod(value: string | undefined): 'hour' | 'day' | 'month' | 'year' | 'unknown' {
  const v = (value ?? '').toLowerCase();
  if (v.startsWith('hour')) return 'hour';
  if (v.startsWith('day')) return 'day';
  if (v.startsWith('month')) return 'month';
  if (v.startsWith('year') || v.startsWith('annum')) return 'year';
  return 'unknown';
}

function toRecord(job: JobicyJob, geo: string): RawRecord | null {
  const title = (job.jobTitle ?? '').trim();
  // Public API: url always points to the ORIGINAL Jobicy listing page.
  const url = job.url ?? '';
  if (!title || !/^https?:\/\//i.test(url)) return null;

  const description = stripToText(job.jobDescription ?? job.jobExcerpt ?? '', 900);
  const geoParts = (job.jobGeo ?? '')
    .split(',')
    .map((value) => value.trim())
    .filter(Boolean);

  const locationHints = geoParts.length ? geoParts : [geo];
  const worldwide = geoParts.some((value) => /anywhere|worldwide|global/i.test(value));

  return {
    externalId: String(job.id),
    title,
    description,
    company: job.companyName ?? null,
    url,
    applicationUrl: url, // public API: must link to Jobicy listing page
    city: null,
    locationHints: worldwide ? ['worldwide'] : locationHints,
    employmentType: mapType(job.jobType),
    arrangement: 'remote',
    salary: {
      text: null,
      min: typeof job.salaryMin === 'number' ? job.salaryMin : null,
      max: typeof job.salaryMax === 'number' ? job.salaryMax : null,
      currency: job.salaryCurrency ?? null,
      period: mapPeriod(job.salaryPeriod),
    },
    categories: job.jobIndustry ?? [],
    tags: [],
    language: 'en',
    publishedAt: job.pubDate ?? null,
    expiresAt: null,
    meta: {
      geo,
      level: job.jobLevel ?? null,
      attribution: 'Source: Jobicy',
      linkback: 'https://jobicy.com',
    },
  };
}

export async function fetchJobicy(
  source: SourceRow,
  fetchText: FetchText,
): Promise<RawRecord[]> {
  const config = (() => {
    try {
      return (source.config ? JSON.parse(source.config) : {}) as {
        geos?: string[];
        maxPages?: number;
      };
    } catch {
      return {};
    }
  })();

  const geos = config.geos ?? [...JOBICY_ARAB_GEOS];
  const maxPages = Math.max(1, Math.min(config.maxPages ?? 2, 10));
  const records: RawRecord[] = [];

  for (const geo of geos) {
    let cursor: string | null = null;
    for (let page = 0; page < maxPages; page += 1) {
      const params = new URLSearchParams({ count: '20', geo });
      if (cursor) params.set('cursor', cursor);
      const { text } = await fetchText(`${source.endpoint_url}?${params.toString()}`);
      // A 400 means the geo slug is unsupported — skip it, keep other pages alive.
      const parsedStart = text.trimStart().startsWith('{');
      if (!parsedStart) break;
      const payload = safeJson<JobicyPage>(text);
      const jobs = payload?.jobs ?? [];
      for (const job of jobs) {
        const record = toRecord(job, geo);
        if (record) records.push(record);
      }
      cursor = payload?.nextCursor ?? null;
      if (!cursor || !payload?.hasMore || jobs.length === 0) break;
    }
    if (records.length >= source.max_items_per_sync) break;
  }

  return records.slice(0, source.max_items_per_sync);
}

function safeJson<T>(value: string): T | null {
  try {
    return JSON.parse(value) as T;
  } catch {
    return null;
  }
}
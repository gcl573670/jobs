/**
 * YubHub adapter — public facet feeds (verified 2026-11-29).
 *
 * Feed format (documented in the OpenAPI spec, fetched live):
 *   GET https://feeds.yubhub.co/facet/{type}/{slug}.json
 *   { company, x-facet, jobs: [{ title, company, location, description HTML,
 *     employment type, salary, datePosted, application URL, … }] }
 * License: CC BY 4.0 — "Free to reuse and redistribute. Please credit YubHub
 * and link to the source at https://yubhub.co."
 *
 * CAVEATS (see docs/JOBS_AGGREGATOR.md license matrix):
 *  - YubHub's country facets contain ONLY GB/US/CA/DE/FR/AU/NZ — verified
 *    Arab coverage is ZERO, so records land in XX/WD, never in Arab pages.
 *  - The general ToS §4 ("do not resell or redistribute the Service")
 *    conflicts with the CC BY 4.0 data grant; this source is therefore
 *    shipped DISABLED by default (sources.enabled = 0) and must only be
 *    activated after confirming the grant with YubHub.
 *  - The live /search endpoint requires a text query (q) and cannot enumerate
 *    jobs without one, so only the documented facet feeds are used.
 */

import type { RawRecord, SourceRow } from '../types.ts';
import { stripToText } from './rss.ts';
import type { FetchText } from './himalayas.ts';

interface YubHubJob {
  id?: string;
  title?: string;
  company?: string;
  location?: string | null;
  description?: string;
  'x-job-type'?: string | null;
  salary?: string | null;
  datePosted?: string | null;
  url?: string;
  applicationUrl?: string | null;
}

interface YubHubFeed {
  company?: string;
  'x-facet'?: { type?: string; slug?: string; display?: string };
  jobs?: YubHubJob[];
}

export async function fetchYubHub(
  source: SourceRow,
  fetchText: FetchText,
): Promise<RawRecord[]> {
  const config = (() => {
    try {
      return (source.config ? JSON.parse(source.config) : {}) as { feeds?: string[] };
    } catch {
      return { feeds: [] };
    }
  })();

  const feeds = config.feeds ?? (source.endpoint_url ? [source.endpoint_url] : []);
  const records: RawRecord[] = [];

  for (const feedUrl of feeds.slice(0, 5)) {
    const { text } = await fetchText(feedUrl);
    const feed = safeJson<YubHubFeed>(text);
    for (const job of feed?.jobs ?? []) {
      const record = toRecord(job, source, feedUrl);
      if (record) records.push(record);
    }
    if (records.length >= source.max_items_per_sync) break;
  }

  return records.slice(0, source.max_items_per_sync);
}

function toRecord(job: YubHubJob, source: SourceRow, feedUrl: string): RawRecord | null {
  const title = (job.title ?? '').trim();
  const url = job.url ?? job.applicationUrl ?? '';
  if (!title || !/^https?:\/\//i.test(url)) return null;

  const location = typeof job.location === 'string' ? job.location.trim() : '';
  // Location may be "City, Country" — last segment is the country hint.
  const hint = location.includes(',') ? location.split(',').pop()!.trim() : location;

  return {
    externalId: job.id ?? url,
    title,
    description: stripToText(job.description ?? '', 800),
    company: job.company ?? feedCompany(source) ?? null,
    url,
    applicationUrl: job.applicationUrl ?? null,
    city: location.includes(',') ? location.split(',')[0].trim() || null : null,
    locationHints: hint ? [hint] : [],
    employmentType: job['x-job-type'] ?? null,
    arrangement: 'remote',
    salary: { text: job.salary ?? null, min: null, max: null, currency: null, period: 'unknown' },
    categories: [],
    tags: [],
    language: 'en',
    publishedAt: job.datePosted ?? null,
    expiresAt: null,
    meta: { attribution: 'Data by YubHub (https://yubhub.co)', linkback: 'https://yubhub.co', feedUrl },
  };
}

function feedCompany(source: SourceRow): string | null {
  return source.name;
}

function safeJson<T>(value: string): T | null {
  try {
    return JSON.parse(value) as T;
  } catch {
    return null;
  }
}

/**
 * Shared types for the collection worker.
 * Deliberately structural (no @cloudflare/workers-types dependency) so the
 * modules run under plain Node for tests and under wrangler for deployment.
 */

export type ContentType =
  | 'job'
  | 'remote_job'
  | 'government_job'
  | 'scholarship'
  | 'training'
  | 'news';

export type CountryCode = string; // ISO-3166-1 alpha-2 | WD | ME | XX

export type EmploymentType =
  | 'full_time'
  | 'part_time'
  | 'contract'
  | 'internship'
  | 'volunteer'
  | 'any';

export type Arrangement = 'remote' | 'hybrid' | 'onsite' | 'unknown';

/** Raw record produced by a source adapter before normalization. */
export interface RawRecord {
  externalId: string | null;
  title: string;
  description: string;
  company: string | null;
  url: string;
  applicationUrl: string | null;
  city: string | null;
  /** Free-text location hints as provided by the source (never invented). */
  locationHints: string[];
  employmentType: string | null;
  arrangement: Arrangement;
  salary: { text: string | null; min: number | null; max: number | null; currency: string | null; period: 'hour' | 'day' | 'month' | 'year' | 'unknown' };
  categories: string[];
  tags: string[];
  language: 'ar' | 'en' | 'other';
  publishedAt: string | null;
  expiresAt: string | null;
  /** The raw payload untouched (kept for debugging in sync_logs only, never stored raw). */
  meta?: Record<string, unknown>;
}

/** Fully normalized record ready for dedupe + persistence. */
export interface NormalizedRecord extends RawRecord {
  id: string;
  sourceId: string;
  contentType: ContentType;
  titleAr: string | null;
  descriptionAr: string | null;
  countryCode: CountryCode;
  categorySlug: string;
  fingerprint: string;
  slug: string;
  searchText: string;
  isRemote: boolean;
  status: 'active' | 'expired' | 'hidden';
}

export interface SourceRow {
  id: string;
  name: string;
  name_ar: string | null;
  type: 'json_api' | 'rss' | 'atom' | 'link_only' | 'government';
  country_code: string;
  endpoint_url: string | null;
  home_url: string | null;
  fetch_method: 'GET' | 'POST';
  content_types: string; // JSON array string
  license: string | null;
  license_url: string | null;
  attribution_text: string | null;
  commercial_use: number;
  redistribution: number;
  link_only: number;
  requires_attribution: number;
  enabled: number;
  refresh_interval_min: number;
  rate_limit_sec: number;
  max_items_per_sync: number;
  pagination: string | null;
  headers: string | null;
  config: string | null;
  last_sync_at: string | null;
  last_success_at: string | null;
  last_error: string | null;
  consecutive_failures: number;
}

/** Minimal structural subset of the D1 API used by this worker. */
export interface D1Statement {
  bind(...values: unknown[]): D1Statement;
  first<T = Record<string, unknown>>(): Promise<T | null>;
  all<T = Record<string, unknown>>(): Promise<{ results: T[] }>;
  run(): Promise<unknown>;
}

export interface D1Like {
  prepare(sql: string): D1Statement;
  batch(statements: D1Statement[]): Promise<unknown[]>;
  exec(sql: string): Promise<unknown>;
}

export interface Env {
  DB: D1Like;
  /** Optional bearer token for the worker's own admin JSON endpoint. */
  ADMIN_TOKEN?: string;
  /** Optional: only these source ids run (comma separated) — manual pinning. */
  SYNC_SOURCES?: string;
}

export interface SyncSummary {
  sourceId: string;
  status: 'success' | 'partial' | 'error' | 'skipped';
  fetched: number;
  inserted: number;
  updated: number;
  duplicates: number;
  expired: number;
  error?: string;
  httpStatus?: number;
  durationMs: number;
}

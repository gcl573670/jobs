-- 0001_init.sql — core schema for the Arabic jobs aggregator.
-- Applied with: wrangler d1 migrations apply autojobs (from worker/)
-- All timestamps are ISO-8601 UTC strings. All country codes are ISO-3166-1 alpha-2
-- (plus the pseudo-codes WORLDWIDE / MENA / UNKNOWN, seeded in 0002).

-- ---------------------------------------------------------------------------
-- Source registry — only sources whose permissions were verified are enabled.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS sources (
  id                     TEXT PRIMARY KEY,
  name                   TEXT NOT NULL,
  name_ar                TEXT,
  type                   TEXT NOT NULL CHECK (type IN ('json_api', 'rss', 'atom', 'link_only', 'government')),
  country_code           TEXT NOT NULL DEFAULT 'WORLDWIDE',
  endpoint_url           TEXT,
  home_url               TEXT,
  fetch_method           TEXT NOT NULL DEFAULT 'GET' CHECK (fetch_method IN ('GET', 'POST')),
  content_types          TEXT NOT NULL DEFAULT '["jobs"]', -- JSON array
  license                TEXT,
  license_url            TEXT,
  attribution_text       TEXT,
  commercial_use         INTEGER NOT NULL DEFAULT 0 CHECK (commercial_use IN (0, 1)),
  redistribution         INTEGER NOT NULL DEFAULT 0 CHECK (redistribution IN (0, 1)),
  link_only              INTEGER NOT NULL DEFAULT 1 CHECK (link_only IN (0, 1)),
  requires_attribution   INTEGER NOT NULL DEFAULT 1 CHECK (requires_attribution IN (0, 1)),
  enabled                INTEGER NOT NULL DEFAULT 0 CHECK (enabled IN (0, 1)),
  refresh_interval_min   INTEGER NOT NULL DEFAULT 360 CHECK (refresh_interval_min >= 30),
  rate_limit_sec         INTEGER NOT NULL DEFAULT 5 CHECK (rate_limit_sec >= 1),
  max_items_per_sync     INTEGER NOT NULL DEFAULT 100 CHECK (max_items_per_sync BETWEEN 0 AND 1000),
  pagination             TEXT,            -- JSON config: {"mode":"page"|"offset"|"cursor","param":"page","maxPages":n}
  headers                TEXT,            -- JSON extra headers (NEVER secrets)
  config                 TEXT,            -- JSON adapter-specific config
  last_sync_at           TEXT,
  last_success_at        TEXT,
  last_error             TEXT,
  consecutive_failures   INTEGER NOT NULL DEFAULT 0,
  created_at             TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%SZ', 'now')),
  updated_at             TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%SZ', 'now'))
);

CREATE INDEX IF NOT EXISTS idx_sources_enabled ON sources (enabled, type);
CREATE INDEX IF NOT EXISTS idx_sources_country ON sources (country_code);

-- ---------------------------------------------------------------------------
-- Countries — all 22 Arab League members + coverage pseudo-countries.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS countries (
  code       TEXT PRIMARY KEY CHECK (length(code) = 2),
  name_ar    TEXT NOT NULL,
  name_en    TEXT NOT NULL,
  slug       TEXT NOT NULL UNIQUE,
  enabled    INTEGER NOT NULL DEFAULT 1 CHECK (enabled IN (0, 1)),
  sort_order INTEGER NOT NULL DEFAULT 100
);

-- ---------------------------------------------------------------------------
-- Categories — bilingual job categories shared by all content types.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
  slug       TEXT PRIMARY KEY,
  name_ar    TEXT NOT NULL,
  name_en    TEXT NOT NULL,
  content_types TEXT NOT NULL DEFAULT '["jobs"]', -- which content types use it
  sort_order INTEGER NOT NULL DEFAULT 100
);

-- ---------------------------------------------------------------------------
-- Content — jobs, remote/government jobs, scholarships, training, news.
-- Original text is NEVER overwritten; Arabic translations live in *_ar columns.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS content (
  id                 TEXT PRIMARY KEY,              -- sha256(source_id:external_id) first 16 hex
  source_id          TEXT NOT NULL REFERENCES sources (id) ON DELETE CASCADE,
  external_id        TEXT,                           -- provider's own id, preserved as-is
  content_type       TEXT NOT NULL CHECK (content_type IN
                       ('job', 'remote_job', 'government_job', 'scholarship', 'training', 'news')),
  title              TEXT NOT NULL,                  -- original title (never overwritten)
  title_ar           TEXT,                           -- Arabic title (translated / provided)
  description        TEXT,                           -- original description (summary/link-only excerpt)
  description_ar     TEXT,
  company            TEXT,
  city               TEXT,
  country_code       TEXT REFERENCES countries (code) ON DELETE SET NULL, -- NULL = UNKNOWN
  category_slug      TEXT REFERENCES categories (slug) ON DELETE SET NULL,
  employment_type    TEXT CHECK (employment_type IN ('full_time','part_time','contract','internship','volunteer','any')),
  arrangement        TEXT NOT NULL DEFAULT 'unknown' CHECK (arrangement IN ('remote','hybrid','onsite','unknown')),
  salary_min         INTEGER,
  salary_max         INTEGER,
  salary_currency    TEXT,                          -- ISO 4217
  salary_period      TEXT CHECK (salary_period IN ('hour','day','month','year','unknown')),
  salary_text        TEXT,                          -- provider's original salary string
  original_url       TEXT NOT NULL,                  -- canonical source URL (dedupe key #2)
  application_url     TEXT,                          -- where to apply (if distinct + permitted)
  language           TEXT NOT NULL DEFAULT 'ar' CHECK (language IN ('ar','en','other')),
  translation_status TEXT NOT NULL DEFAULT 'none'
                       CHECK (translation_status IN ('none','machine','human','na')),
  search_text        TEXT NOT NULL DEFAULT '',      -- normalized (Arabic-folded) title/company/city blob
  fingerprint        TEXT NOT NULL,                 -- sha256(norm title|company|country|city) (dedupe key #3)
  slug               TEXT NOT NULL UNIQUE,          -- stable site slug
  published_at       TEXT,
  expires_at         TEXT,
  status             TEXT NOT NULL DEFAULT 'active' CHECK (status IN ('active','expired','hidden')),
  is_remote          INTEGER NOT NULL DEFAULT 0 CHECK (is_remote IN (0, 1)),
  view_count         INTEGER NOT NULL DEFAULT 0,
  created_at         TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%SZ', 'now')),
  updated_at         TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%SZ', 'now'))
);

-- Dedupe key #1: same source + same external id never duplicates.
CREATE UNIQUE INDEX IF NOT EXISTS idx_content_source_external
  ON content (source_id, external_id) WHERE external_id IS NOT NULL;
-- Dedupe key #2: canonical original URL (one record per canonical URL).
CREATE UNIQUE INDEX IF NOT EXISTS idx_content_canonical_url
  ON content (original_url);
-- Dedupe key #3 lookup: title+company+country+city fingerprint (advisory merge).
CREATE INDEX IF NOT EXISTS idx_content_fingerprint ON content (fingerprint);

CREATE INDEX IF NOT EXISTS idx_content_listing
  ON content (status, content_type, published_at DESC);
CREATE INDEX IF NOT EXISTS idx_content_country
  ON content (country_code, status, content_type, published_at DESC);
CREATE INDEX IF NOT EXISTS idx_content_category
  ON content (category_slug, status, published_at DESC);
CREATE INDEX IF NOT EXISTS idx_content_remote
  ON content (is_remote, status, content_type);
CREATE INDEX IF NOT EXISTS idx_content_expiry
  ON content (expires_at) WHERE status = 'active';
CREATE INDEX IF NOT EXISTS idx_content_source
  ON content (source_id, status);

-- ---------------------------------------------------------------------------
-- content_tags — simple many-to-many tags (free-form, lowercased).
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS content_tags (
  content_id TEXT NOT NULL REFERENCES content (id) ON DELETE CASCADE,
  tag        TEXT NOT NULL,
  PRIMARY KEY (content_id, tag)
);
CREATE INDEX IF NOT EXISTS idx_content_tags_tag ON content_tags (tag);

-- ---------------------------------------------------------------------------
-- sync_logs — one row per source per run (cron or manual).
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS sync_logs (
  id           INTEGER PRIMARY KEY AUTOINCREMENT,
  source_id    TEXT NOT NULL,
  triggered_by TEXT NOT NULL DEFAULT 'cron' CHECK (triggered_by IN ('cron', 'manual', 'api')),
  status       TEXT NOT NULL DEFAULT 'running' CHECK (status IN ('running', 'success', 'partial', 'error', 'skipped')),
  http_status  INTEGER,
  fetched      INTEGER NOT NULL DEFAULT 0,
  inserted     INTEGER NOT NULL DEFAULT 0,
  updated      INTEGER NOT NULL DEFAULT 0,
  duplicates   INTEGER NOT NULL DEFAULT 0,
  expired      INTEGER NOT NULL DEFAULT 0,
  error        TEXT,
  duration_ms  INTEGER,
  started_at   TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%SZ', 'now')),
  finished_at  TEXT
);
CREATE INDEX IF NOT EXISTS idx_sync_logs_source ON sync_logs (source_id, started_at DESC);
CREATE INDEX IF NOT EXISTS idx_sync_logs_status ON sync_logs (status, started_at DESC);

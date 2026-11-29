-- 0004_seed_sources.sql — initial source registry.
-- ONLY sources whose permissions were verified are inserted enabled=1.
-- Research verification date: 2026-11-29 (see docs/JOBS_AGGREGATOR.md §Sources).
--
-- enabled=1 : terms verified, adapter implemented
-- enabled=0 : registry present, NOT activated (reason in config.notes)

INSERT INTO sources (
  id, name, name_ar, type, country_code, endpoint_url, home_url, fetch_method,
  content_types, license, license_url, attribution_text,
  commercial_use, redistribution, link_only, requires_attribution, enabled,
  refresh_interval_min, rate_limit_sec, max_items_per_sync, pagination, config
) VALUES
  -- ✅ Himalayas — verified live (200): /jobs/api/search?country=SA|AE|EG works.
  -- Terms §113: commercial integration allowed; applicationLink required for Apply;
  -- visible Himalayas attribution; NO third-party feeds / Google Jobs / JobPosting.
  ('himalayas', 'Himalayas Remote Jobs', 'همالايوس (وظائف عن بعد)', 'json_api', 'WD',
   'https://himalayas.app/jobs/api/search', 'https://himalayas.app', 'GET',
   '["jobs","remote_job"]',
   'Himalayas Remote Jobs API Terms (§113)', 'https://himalayas.app/terms#api',
   'Jobs sourced from Himalayas — apply via Himalayas',
   1, 0, 0, 1, 1,
   240, 20, 60,
   '{"mode":"page","param":"page","perPage":20,"maxPages":5}',
   '{"linkback":"https://himalayas.app","no_structured_data":true}'),

  -- ✅ Jobicy — verified live (200): /api/jobs?geo=united-arab-emirates works.
  -- Terms (https://jobi.cy/apidocs, "Fair use"): explicitly allows job boards and
  -- aggregators; credit Jobicy + link original Jobicy listing pages; 7-day feed,
  -- cursor pages; cron avoids minute 00 per their guidance.
  ('jobicy', 'Jobicy Remote Jobs', 'جوبايسي (وظائف عن بعد)', 'json_api', 'WD',
   'https://jobicy.com/api/jobs', 'https://jobicy.com', 'GET',
   '["jobs","remote_job"]',
   'Jobicy Jobs API Fair Use', 'https://jobi.cy/apidocs',
   'Source: Jobicy',
   1, 1, 0, 1, 1,
   240, 30, 60,
   '{"mode":"cursor","param":"cursor","perPage":20,"maxPages":2}',
   '{"geos":["united-arab-emirates"],"maxPages":2,"allowedHosts":["jobi.cy"]}'),

  -- ❌ YubHub — DISABLED. The live /search endpoint requires a text query (q)
  -- and cannot enumerate jobs without one; its country facets cover only
  -- GB/US/CA/DE/FR/AU/NZ (verified Arab coverage = 0). Its ToS §4 also
  -- conflicts with the CC BY 4.0 data grant. Kept in the registry so the
  -- research is on record; activate only after confirming terms + a usable
  -- enumeration endpoint with YubHub.
  ('yubhub', 'YubHub', 'يوب هب', 'json_api', 'WD',
   'https://api.yubhub.co/search', 'https://yubhub.co', 'GET',
   '["jobs","remote_job"]',
   'CC BY 4.0', 'https://creativecommons.org/licenses/by/4.0/',
   'Data by YubHub (https://yubhub.co)',
   1, 1, 0, 1, 0,
   360, 30, 100,
   '{"mode":"page","param":"page","perPage":30,"maxPages":4}',
   '{"disabled_reason":"/search needs a q param (no enumeration); Arab coverage = 0; ToS-4 vs CC-BY conflict"}'),

  -- ❌ Remotive — NOT integrated: free endpoint returns a fixed 16-job sample,
  -- all query params ignored; ToS §8 forbids redistribution/Google Jobs.
  ('remotive', 'Remotive', 'ريموتيف', 'json_api', 'WD',
   'https://remotive.com/api/remote-jobs', 'https://remotive.com', 'GET',
   '["jobs"]',
   'Remotive API Terms', 'https://remotive.com/remote-jobs/api',
   'Remote jobs by Remotive',
   0, 0, 1, 1, 0,
   1440, 60, 50,
   NULL,
   '{"disabled_reason":"Endpoint ignores all params (16 fixed jobs); ToS §8 forbids redistribution"}'),

  -- ── Verified RSS publishers (link-only: title + link + short excerpt) ──────
  -- All fetched 2026-11-29 with HTTP 200 and valid RSS 2.0. Copyright stays
  -- with the publisher; we never republish full articles.

  ('bbc-arabic', 'BBC العربية', 'بي بي سي عربي', 'rss', 'WD',
   'https://feeds.bbci.co.uk/arabic/rss.xml', 'https://www.bbc.com/arabic', 'GET',
   '["news"]',
   'BBC terms — attribution required', 'https://www.bbc.co.uk/usingthebbc/terms/',
   'المصدر: بي بي سي عربي',
   0, 0, 1, 1, 1,
   120, 10, 30,
   NULL,
   '{"language":"ar","relevanceFilter":true}'),

  ('sky-news-arabia', 'Sky News Arabia', 'سكاي نيوز عربية', 'rss', 'WD',
   'https://www.skynewsarabia.com/rss.xml', 'https://www.skynewsarabia.com', 'GET',
   '["news"]',
   'Sky News Arabia copyright', 'https://www.skynewsarabia.com/terms',
   'المصدر: سكاي نيوز عربية',
   0, 0, 1, 1, 1,
   120, 10, 30,
   NULL,
   '{"language":"ar","relevanceFilter":true}'),

  ('alarabiya', 'العربية', 'العربية', 'rss', 'WD',
   'https://www.alarabiya.net/feed/rss2/ar.xml', 'https://www.alarabiya.net', 'GET',
   '["news"]',
   'Al Arabiya copyright', 'https://www.alarabiya.net/tools/mrss',
   'المصدر: العربية',
   0, 0, 1, 1, 1,
   180, 15, 30,
   NULL,
   '{"language":"ar","relevanceFilter":true,"notes":"feed ships full content:encoded — excerpt only"}'),

  ('opportunity-desk', 'Opportunity Desk', 'أوبورتيوني ديسك', 'rss', 'WD',
   'https://opportunitydesk.org/feed/', 'https://opportunitydesk.org', 'GET',
   '["scholarships","training","news"]',
   '© Opportunity Desk', 'https://opportunitydesk.org/',
   'Source: Opportunity Desk',
   0, 0, 1, 1, 1,
   720, 15, 20,
   NULL,
   '{"language":"en","relevanceFilter":false}'),

  ('iie-fulbright', 'IIE / Fulbright', 'آي آي إي / فولبرايت', 'rss', 'WD',
   'https://www.iie.org/feed/', 'https://www.iie.org', 'GET',
   '["scholarships","news"]',
   '© IIE', 'https://www.iie.org/',
   'Source: IIE / Fulbright',
   0, 0, 1, 1, 1,
   720, 15, 20,
   NULL,
   '{"language":"en","relevanceFilter":false,"notes":"contains content:encoded — excerpt only"}'),

  ('chevening', 'Chevening', 'تشيفينينغ', 'rss', 'WD',
   'https://www.chevening.org/news/feed/', 'https://www.chevening.org', 'GET',
   '["scholarships"]',
   '© Chevening', 'https://www.chevening.org/',
   'Source: Chevening Scholarships',
   0, 0, 1, 1, 1,
   720, 15, 20,
   NULL,
   '{"language":"en","relevanceFilter":false,"notes":"verified 200 earlier same day; timeouts observed — flaky"}')
ON CONFLICT (id) DO NOTHING;

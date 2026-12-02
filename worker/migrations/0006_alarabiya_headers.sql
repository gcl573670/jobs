-- 0006_alarabiya_headers.sql — give Al Arabiya a proper feed-reader Accept.
--
-- Why: the collector's default `Accept: */*` + bot User-Agent gets HTTP 403
-- from www.alarabiya.net's bot rules (verified: the feed itself parses fine,
-- and the failure is at the fetch stage — sources.last_error = 'http: HTTP 403').
-- The registry now supports per-source `config.headers` (worker/src/sources/
-- index.ts headersFor), and this migration sets them for alarabiya.
--
-- Idempotent: re-running produces the same config. Non-destructive: every
-- other config key (language, relevanceFilter, notes) is preserved by
-- rewriting the known-good literal below.

UPDATE sources
SET config = '{"language":"ar","relevanceFilter":true,"headers":{"Accept":"application/rss+xml, application/xml;q=0.9, text/xml;q=0.8, */*;q=0.5","Accept-Language":"ar,en;q=0.9"},"notes":"feed ships full content:encoded — excerpt only"}'
WHERE id = 'alarabiya';

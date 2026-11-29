# Implementation Plan — Arabic Jobs & Opportunities Aggregator

Branch: `feature/arabic-jobs-aggregator` (created from `master` @ `4260ba0`; existing commits untouched).

## 1. Repository inspection results

| Area | Finding |
| --- | --- |
| Git | 2 commits (`11cde09`, `4260ba0`), clean tree, no remote, no `wrangler.*` anywhere |
| Build | Astro ^5.16.0 only dependency; `astro.config.mjs` → static `dist/`, `site: https://autojobs.pages.dev`, `trailingSlash: always` |
| Pages Functions | `functions/api/contact.js`, `functions/api/subscribe.js` (pattern: `onRequestPost({ request, env })`, in-isolate rate limiting, `WEBHOOK_URL` webhook) |
| Pages | 159 pages from 29 Astro files; AR at root, EN under `/en/` |
| SEO | `Base.astro` owns canonical/hreflang/OG/JSON-LD; `sitemap.xml.ts` generates AR+EN pairs; search pages excluded from sitemap but **not** `noindex` (gap) |
| Front-end data | `src/data/jobs.json` (24 demo jobs) → `src/lib/jobs.ts` model → `JobCard`/`ArchiveView`/`JobSingle`; client filtering/search in `public/assets/js/main.js` via `data-filter-card`, `data-keyword`, `data-category/location/type` |
| Taxonomies | `terms.ts`: 12 categories, 12 locations (missing LB, IQ, PS, SY, YE, LY, SD, MR, SO, DJ, KM), 4 types |
| Tests | No test runner; ad-hoc harnesses live in `%TEMP%\opencode\` |
| Tooling | Node v24.13.0 (native TS type-stripping + `node:sqlite` available → **zero new runtime dependencies needed for tests**) |

## 2. Identified conflicts and how they are resolved

1. **`/jobs/`, `/jobs/[slug]/` already exist** (demo theme archive). Aggregator must live at these routes.
   → *Resolution:* the aggregated records are converted into the existing `Job` model and merged into `liveJobs()` (aggregated first, newest first). With an empty data snapshot the pages are byte-for-byte what they are today; no redesign, filters/load-more/search keep working untouched. Demo slugs get priority; aggregated slugs are namespaced `<slugified-title>-<8-char-hash>` so they can never collide with `remote`, `government`, or country slugs.
2. **`/jobs/remote/`, `/jobs/government/`, `/jobs/<country>/` vs. `/jobs/[slug].astro`.**
   → Astro gives static routes priority over dynamic `[slug]`; verified at build. Demo slugs are checked against the reserved list.
3. **`/scholarships/`, `/training/`, `/news/` vs. root `[slug].astro`** (legal pages via `getStaticPaths`).
   → Static directory routes win; root `[slug]` only emits legal slugs. No collision.
4. **Locations taxonomy lacks 10 of the 22 countries.**
   → Adding them would create 20 thin `job-location/` archives (SEO risk). Country coverage lives on the new `/jobs/<country>/` pages (all 22, data-driven, honest counts); aggregated records only carry a `location` term when it exists in `terms.ts`.
5. **`/api/*` namespace.** New endpoints (`jobs`, `scholarships`, `training`, `news`, `countries`, `categories`, `stats`) are new files under `functions/api/`; `contact.js`/`subscribe.js` untouched. Shared validation helper in `functions/api/_lib.js` (underscore prefix → not a route).
6. **Static build vs. runtime D1.** Astro pages cannot query D1 at request time.
   → *Resolution:* build-time snapshot pattern — `npm run sync:data` pulls the public API into `src/data/aggregator/*.json` (committed). Pages render the snapshot; the public API stays live via Pages Functions + D1. Build never needs network.
7. **Search page not `noindex`** (spec requirement) → add `noindex` to `/search/` + `/en/search/`.
8. **hreflang:** every new AR route gets an EN mirror so the existing `alternatePaths()` contract (AR path ↔ `/en` + AR path) always resolves; verified by the audit script.
9. **`package.json`:** add only scripts (`test`, `sync:data`) — no new runtime dependencies; tests use `node --test` with native TS type-stripping.
10. **English site:** all new routes mirrored under `/en/`; language switch, theme toggle, drawer untouched.

## 3. Architecture

```
Sources (verified only) ──► Collection Worker (worker/, Cron Triggers)
                              │ normalize → classify → dedupe → expire → upsert
                              ▼
                        Cloudflare D1 (sources, countries, categories,
                                        content, content_tags, sync_logs)
                              │
        ┌─────────────────────┴──────────────────────┐
        ▼                                            ▼
Pages Functions /api/*  (live, D1, cached,        npm run sync:data
 rate-limited, attributed)                        (snapshot JSON)
                                                        ▼
                                                  Astro static build
                                                  /jobs/, /jobs/[slug]/,
                                                  /jobs/remote/, ... ,
                                                  /scholarships/, /training/, /news/
```

- **Worker** (`worker/`): own `wrangler.jsonc`, Cron Triggers (jobs 4h, news 2h, scholarships 12h, gov 8h, expiry daily), per-source rate limits, bounded retries with exponential backoff, timeouts, response-size caps, URL allowlist (SSRF), failure isolation, `sync_logs` per run.
- **Shared logic** in `worker/src/` (`arabic.ts`, `normalize.ts`, `classify.ts`, `dedupe.ts`) — pure functions, unit-tested with `node --test`.
- **Public API** (Pages Functions): validated params, page-size cap (≤ 50), consistent envelope `{ ok, meta, data }`, `Cache-Control` + Cache API, attribution in every record, generic errors only.
- **Arabic search:** build-time keyword normalization + client-side `normalizeAr()` (أ/إ/آ→ا, ي/ى, ى→ي, diacritics strip) applied to query *and* haystack in `main.js`.
- **Translations:** `content` keeps originals; `title_ar`/`description_ar`/`translation_status` columns; adapter interface `TranslationAdapter` (dictionary first, pluggable provider later); machine translations flagged; originals never overwritten.
- **Admin:** `functions/admin/stats.js`, `ADMIN_TOKEN` bearer/basic auth only, never listed in sitemap, 401 without token.

## 4. Phases

| # | Phase | Status |
| --- | --- | --- |
| 0 | Inspect repo, branch, plan, conflict list | ✅ done |
| 1 | D1 migrations: schema + 22-country seed + categories + source registry schema | next |
| 2 | Worker: scaffold, processors, adapters (RSS + verified JSON APIs), cron, logging | |
| 3 | Pages Functions public API + validation + caching + rate limit | |
| 4 | Snapshot sync script + Astro data layer | |
| 5 | Arabic frontend routes (+ EN mirrors), Arabic search normalization | |
| 6 | SEO: sitemap, hreflang, breadcrumbs, JSON-LD rules, search noindex | |
| 7 | Security pass + private admin stats endpoint | |
| 8 | Automated tests (`node --test`, mocked externals) + build + regression audit | |
| 9 | `docs/JOBS_AGGREGATOR.md` + source coverage report + deployment instructions | |

Every phase ends with: what changed, files, test results, remaining issues, doc update.
No production deploy, no destructive D1 operation without explicit approval.

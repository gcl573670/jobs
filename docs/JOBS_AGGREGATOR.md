# Jobs & Opportunities Aggregator — operations & coverage report

Arabic-first aggregation system for **autojobs-pro** (branch `feature/arabic-jobs-aggregator`).
This document is the Phase 5 deliverable: architecture, source/licence coverage,
workflow, testing, and Cloudflare deployment instructions.

> **No production deploy and no destructive D1 operation happens without explicit
> human approval.** Nothing in this repository auto-deploys.

---

## 1. Architecture

```
Sources (verified only, link-only where required)
   │  Worker cron (worker/, Cron Triggers)
   ▼
normalize → classify → dedupe → expire → upsert  (+ per-source rate limits,
   bounded retries/backoff, timeouts, size caps, SSRF URL allowlist,
   per-source failure isolation, sync_logs row per run)
   ▼
Cloudflare D1: sources, countries, categories, content, content_tags, sync_logs
   │
   ├──► Pages Functions /api/*  (live, authoritative, cached, rate-limited)
   │
   └──► npm run sync:data  →  src/data/aggregator/*.json  (build-time snapshot)
                                    ▼
                          astro build → dist/ (static pages)
                          /jobs/ /jobs/[slug]/ /jobs/<country>/ /jobs/remote/
                          /jobs/government/ /scholarships/ /training/ /news/
```

* **Live API is authoritative.** Static pages never query D1; they read a
  committed snapshot produced by `npm run sync:data`.
* **Empty snapshot ⇒ honest empty state** ("لم تتم مزامنة البيانات بعد"), never
  fake listings. Country pages without verified coverage are `noindex` and
  excluded from the sitemap.
* **No browser-exposed API keys, no VPS, no paid translation API.**

### Repository map

| Path | Purpose |
| --- | --- |
| `worker/migrations/*.sql` | D1 schema + seeds (countries, categories, sources, gov portals) |
| `worker/src/` | Worker source (`index.ts`), adapters, `arabic.ts`, `normalize.ts`, `classify.ts`, `dedupe.ts`, `fetcher.ts`, `translate.ts` |
| `worker/wrangler.jsonc` | Worker config: D1 binding `DB`, Cron Triggers, `database_id` placeholder |
| `functions/api/*.js` | Public API (Pages Functions) + `_lib.js` shared validation/cache/rate-limit |
| `functions/admin/stats.js` | Private stats endpoint (bearer/basic token auth, never in sitemap) |
| `scripts/sync-data.mjs` | Snapshot pull → `src/data/aggregator/*.json` |
| `scripts/run-tests.mjs` | Runs worker + api + frontend suites |
| `src/data/aggregator/` | Snapshot JSON consumed by the Astro pages |
| `docs/IMPLEMENTATION_PLAN.md` | Original plan + conflict resolutions + phase status |

---

## 2. D1 schema

Migrations apply in order (`worker/migrations/`):

| File | Contents |
| --- | --- |
| `0001_init.sql` | `sources`, `countries`, `categories`, `content`, `content_tags`, `sync_logs` + indexes, unique constraints (source+external_id, canonical URL), foreign keys, `DEFAULT_TTL_DAYS` per content type |
| `0002_seed_countries.sql` | 22 members (EG SA AE KW QA BH OM JO LB IQ PS SY YE MA DZ TN LY SD MR SO DJ KM) + WORLDWIDE / MENA / UNKNOWN |
| `0003_seed_categories.sql` | Bilingual categories (Arabic name + slug) |
| `0004_seed_sources.sql` | Source registry: providers + RSS feeds with licence/attribution/enabled flags |
| `0005_seed_government.sql` | 22 government portals — **link-only**, never fetched |

---

## 3. Collection Worker

Config: `worker/wrangler.jsonc` (`name: autojobs-collector`).

**Cron Triggers** (each tick only syncs sources whose `refresh_interval_min`
elapsed, so these are upper bounds):

| Schedule | Intent |
| --- | --- |
| `10 */4 * * *` | jobs (4h) |
| `40 */2 * * *` | news (2h) |
| `0 */12 * * *` | scholarships (12h) |
| `30 */8 * * *` | government reminders (8h) |
| `50 3 * * *` | daily expiry sweep |

Jobicy explicitly asks aggregators to avoid minute `00` — all schedules are
offset accordingly.

**Safety rules implemented and covered by tests:**

* normalize → classify → dedupe → expire → upsert pipeline, batched writes.
* Dedupe keys: `(source_id, external_id)` first, then canonical URL, then a
  title+company+country+city fingerprint — **never the title alone**.
* Bounded retries with exponential backoff, per-source rate limits,
  response-size caps, request timeouts.
* URL allowlist per source (SSRF guard); one failing source never aborts a run.
* Every run writes a `sync_logs` row (status, counts, error class).

---

## 4. Public API (Pages Functions)

All routes: `GET`, JSON envelope `{ ok, meta, data }`, validated params,
`page_size` capped at **50** (default 20), `Cache-Control: public, max-age=300,
s-maxage=600`, per-IP rate limiting (KV when bound), attribution fields in every
record, generic errors only (`internal error`, no stack traces/secrets).

| Endpoint | Notes |
| --- | --- |
| `GET /api/jobs` | `country`, `category`, `content_type`/`type`, `q`, `remote`, `employment`, `from`/`to`, `sort`, `page`, `page_size` |
| `GET /api/scholarships` | pins content type `scholarship` |
| `GET /api/training` | pins content type `training` |
| `GET /api/news` | pins content type `news` |
| `GET /api/countries` | 25 rows (22 members + WORLDWIDE/MENA/UNKNOWN) with real counts |
| `GET /api/categories` | bilingual categories |
| `GET /api/stats` | aggregate counts by country/type/source |
| `GET /admin/stats` | private; requires `ADMIN_TOKEN` (401 otherwise) |

Arabic search: `q` is normalized (أ/إ/آ→ا, ي/ى, ى→ي, diacritics stripped) on
both sides of the match; English/transliterated queries also match.

**Translations:** originals are preserved (`title`/`description`); Arabic
translations live in separate columns (`title_ar`, `description_ar`,
`translation_status`). Adapter interface `TranslationAdapter` in
`worker/src/translate.ts` (dictionary-first, pluggable provider later — no paid
API). Machine translations are flagged and labelled in the UI.

---

## 5. Snapshot workflow (static pages)

```bash
npm run sync:data -- --base=https://autojobs.pages.dev   # writes src/data/aggregator/*.json
npm run build                                            # pages render the snapshot
npm test                                                 # 42 worker + 18 api + 42 frontend
```

* Tolerant by default: unreachable API ⇒ empty arrays, exit 0 (builds never
  depend on network). `--strict` fails instead.
* Page-size cap respected (50), 4 pages per feed (≤200 items/type).
* Re-run whenever D1 changes, then rebuild + redeploy. The live API keeps
  serving fresh data in between.

---

## 6. Source coverage report

**Research/verification date: 2026-11-29** (HTTP fetched from this environment;
re-verify before enabling anything new).

### 6.1 Job providers (JSON APIs)

| Provider | Status | Licence / terms | Attribution | Notes |
| --- | --- | --- | --- | --- |
| **Himalayas** | ✅ enabled | Himalayas API Terms §113 — commercial integration allowed | “Jobs sourced from Himalayas — apply via Himalayas” | `applicationLink` required for Apply; **no JobPosting structured data**, no third-party feeds. Verified 200 (`/jobs/api/search?country=SA\|AE\|EG`). |
| **Jobicy** | ✅ enabled | Jobicy Jobs API Fair Use — explicitly allows job boards/aggregators | “Source: Jobicy” + link original listings | `geo=united-arab-emirates`, cursor pagination, 7-day feed; cron avoids minute 00. |
| **YubHub** | ⚠️ registered, **disabled** | CC BY 4.0 (ToS §4 conflicts) | “Data by YubHub” | `/search` needs a `q` param (no enumeration); verified Arab coverage = 0. Activating needs written confirmation of terms + a usable endpoint. |
| **Remotive** | ❌ not integrated | Remotive API Terms §8 forbids redistribution/Google Jobs | — | Free endpoint ignores all params (fixed 16-job sample). |

### 6.2 RSS publishers — **link-only** (title + link + short excerpt, never full text)

| Source | Types | Licence / terms | Attribution |
| --- | --- | --- | --- |
| BBC العربية | news | BBC terms — attribution required | المصدر: بي بي سي عربي |
| Sky News Arabia | news | Sky News Arabia copyright | المصدر: سكاي نيوز عربية |
| العربية (Al Arabiya) | news | Al Arabiya copyright (feed ships `content:encoded` — excerpt only) | المصدر: العربية |
| Opportunity Desk | scholarships, training, news | © Opportunity Desk | Source: Opportunity Desk |
| IIE / Fulbright | scholarships, news | © IIE | Source: IIE / Fulbright |
| Chevening | scholarships | © Chevening | Source: Chevening Scholarships |

Copyright stays with the publisher; we never republish full articles and never
redistribute.

### 6.3 Government portals — **link-only, never fetched** (22)

`type='government'`, `link_only=1`; the adapter dispatcher refuses them. They
render on `/jobs/<country>/` as official portal links with honest verification
status recorded in `config.notes`:

| Verified (HTTP 200 from here) | Unverified (403 / timeout / DNS / bot challenge) | No portal identified |
| --- | --- | --- |
| EG, BH, OM, JO, LB¹, IQ, PS, MA, TN, LY, MR, SO, DJ, KM² | SA (403 bot challenge), AE (connection reset), KW (refused), QA (DNS), YE³, DZ (timeout), SD (ECONNRESET), SY (DNS) | — |

¹ LB: seniorrecruit link works, labor.gov.lb 403 here.
² KM: no dedicated jobs portal (general government site).
³ YE: no official portal located (mol.gov.ye DNS fails).

**Honest coverage rule:** counts shown on `/countries/`, `/api/countries` and
each country page come from the database — no invented coverage. Country pages
with zero verified content are `noindex` and dropped from the sitemap.

### 6.4 Disabled/absent providers on purpose

Remotive (ToS), YubHub (no enumeration + ToS conflict), Google Jobs scraping,
LinkedIn scraping, and any provider whose terms were not verified — all
excluded. Provider verification precedes integration, always.

---

## 7. Testing

```bash
npm test              # runs all three suites (mocked externals only, zero network)
npm run test:worker   # 42 — normalize/classify/dedupe/expire/retries/rate limits/licence rules
npm run test:api      # 18 — validation, pagination caps, caching headers, auth, rate limiter
npm run test:frontend # 42 — routes, Arabic search, RTL, noindex, attribution, JobPosting rules,
                      #        AdSense slots, SEO meta/JSON-LD, Arabic-only regressions
```

Latest run: **worker 42 / api 18 / frontend 42 — all passed; `npm run build`
emits 113 pages.** (The `node:sqlite` ExperimentalWarning on stderr is a known
Node artifact; the suite results are authoritative.)

Regression checks cover search, theme CSS, drawer, forms, sitemap, canonicals,
a11y, no `/en/` mirror, no language switch, no dark-mode toggle, no fake
listings, and “aggregator cards never emit JobPosting JSON-LD”.

---

## 8. Cloudflare deployment (manual, with approval)

### 8.1 Prerequisites

* Cloudflare account; Node 20+; `npx wrangler` (fetched on demand; nothing new
  added to `dependencies`).

### 8.2 D1 database

```bash
npx wrangler d1 create autojobs
# → copy the returned database_id into worker/wrangler.jsonc (placeholder
#   "REPLACE_WITH_D1_DATABASE_ID")
npm run migrate:local     # sanity-check migrations locally (optional)
npm run migrate           # apply 0001–0005 to the REMOTE database (approval!)
```

> Equivalent dashboard path: Cloudflare Dashboard → **Workers & Pages → D1 →
> autojobs → Console/Query** — run the migration files manually if you prefer.

### 8.3 Pages project (site + public API)

1. Dashboard → **Workers & Pages → Create → Pages → Connect to Git** (or
   Direct Upload with `dist/`).
2. Build settings: **command** `npm run build`, **output** `dist`.
   The `functions/` folder is picked up automatically.
3. Settings → **Environment variables** (production):

   | Variable | Used by | Placeholder |
   | --- | --- | --- |
   | `WEBHOOK_URL` | `/api/contact`, `/api/subscribe` | `https://discord.com/api/webhooks/<id>/<token>` |
   | `CONTACT_EMAIL` | `/api/contact` fallback | `you@example.com` |
   | `ADMIN_TOKEN` | `/admin/stats` | `<long-random-string>` |
   | `PUBLIC_API_BASE` | `npm run sync:data` (build-time, optional) | `https://autojobs.pages.dev` |
   | `ALLOWED_RATE_LIMIT_TOKENS` | API rate limiting (optional KV) | `<comma-separated>` |

4. Settings → **Bindings**: D1 database `DB` → database `autojobs`; optional KV
   namespace `SUBSCRIBERS` (subscriptions) and rate-limit KV.
5. After the first deploy, set the real domain in `astro.config.mjs`
   (`site: 'https://…'`) — canonicals, JSON-LD, sitemap and robots derive from it —
   then redeploy.

**Secrets are placeholders only — never commit real values.**

### 8.4 Collection Worker

```bash
cd worker
npx wrangler deploy                       # uses worker/wrangler.jsonc
npx wrangler secret put FETCH_TIMEOUT_MS  # optional tuning, placeholders only
```

Bind the Worker to the same D1 database (`d1_databases[].database_id`), then
verify the cron runs: Dashboard → **autojobs-collector → Observability →
Logs**, or `npx wrangler tail autojobs-collector`.

**Dashboard checklist (non-destructive):**

1. Workers & Pages → `autojobs-collector` → **Triggers** — confirm the 5 crons.
2. D1 → `autojobs` → **Tables** — confirm `sources`, `countries`,
   `categories`, `content`, `content_tags`, `sync_logs` and seed row counts
   (25 countries, 16 categories, 10 registered sources of which 8 enabled —
   2 job providers + 6 RSS feeds — plus 22 link-only gov portals).
3. Pages → `autojobs` → deploy → `https://<site>/api/jobs?page_size=2` returns
   `{ ok: true, meta, data }`.
4. Run `npm run sync:data -- --strict --base=https://<site>`, rebuild, deploy:
   static pages now show live snapshot counts.
5. AdSense: paste ad units into `options.ads` (`src/data/site.ts`) once
   approved — slots already reserve layout (`AdSlot.astro`).

### 8.5 Destruction / rollback

* Any `wrangler d1 execute … --command "DROP/DELETE …"`, `wrangler d1 delete`,
  or production deploy of unreviewed changes **requires explicit approval**.
* Rollback: Pages → Deployments → previous deployment → **Rollback** (site) and
  `npx wrangler rollback` for the Worker.

---

## 9. Current state

* Branch `feature/arabic-jobs-aggregator`, latest commit `03b6151` (+ Phase 5
  docs commit), clean tree.
* Build: 113 pages (Arabic-only, RTL, no `/en/`).
* Tests: 42 + 18 + 42 = **102 passing, 0 failing**.
* Snapshot data: empty (honest empty states until first `sync:data` run).
* Not yet done (needs your approval + a live account): D1 creation, migrations
  on remote, Worker deploy, production Pages deploy.

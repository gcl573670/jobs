# AutoJobs Pro — static Arabic job board (Astro → Cloudflare Pages)

A fully static rebuild of the **AutoJobs Pro** WordPress theme (Arabic job
portal), converted to [Astro](https://astro.build) and ready to deploy on
[Cloudflare Pages](https://pages.cloudflare.com).

- **Arabic-only at `/`** (no `/en/` mirror, no language switch, no theme toggle —
  the site is `lang="ar" dir="rtl"` on every page)
- URLs mirror the original WordPress permalinks (`/jobs/`, `/jobs/<slug>/`,
  `job-category|job-location|job-type/<slug>/`, `/blog/`, `/category/<slug>/`, legal slugs…)
- Job filtering, load-more and search run **client-side over server-rendered HTML**
  (no AJAX endpoints needed)
- Theme styling is the original `style.css` + `assets/` copied verbatim
- Contact & job-alert forms post to **Pages Functions** (`/api/contact`, `/api/subscribe`)
- `sitemap.xml`, `robots.txt`, security headers and JSON-LD (JobPosting, breadcrumbs)
  are generated at build time

## Local development

```bash
npm install
npm run dev      # dev server
npm run build    # static output → dist/
npm run preview  # serve the dist/ build
npm test         # worker + API + frontend suites (after a build)
npm run sync:data # refresh src/data/aggregator/*.json from the live /api/*
```

## Jobs & opportunities aggregator

The site ships an Arabic-first aggregation system (D1 + collection Worker +
Pages Functions API + static snapshot pages). Provider/licence coverage,
commands and deployment steps live in [`docs/JOBS_AGGREGATOR.md`](docs/JOBS_AGGREGATOR.md);
the build plan is in [`docs/IMPLEMENTATION_PLAN.md`](docs/IMPLEMENTATION_PLAN.md).
Static pages read a build-time snapshot — until `npm run sync:data` has run
against a deployed API they show honest empty states, never fake listings.

## Deploy to GitHub + Cloudflare Pages

1. **Push to GitHub**

   ```bash
   git init
   git add .
   git commit -m "Static Astro rebuild of the AutoJobs Pro theme"
   git branch -M main
   git remote add origin https://github.com/<your-user>/<your-repo>.git
   git push -u origin main
   ```

2. **Create the Cloudflare Pages project**
   - Cloudflare Dashboard → **Workers & Pages** → **Create** → **Pages** → **Connect to Git**
   - Select the repository
   - Build settings:
     - **Build command:** `npm run build`
     - **Build output directory:** `dist`
   - (The `functions/` folder is picked up automatically — no extra config.)

3. **Set your real domain**
   - After the first deploy, open `astro.config.mjs` and replace the placeholder
     `site: 'https://autojobs.pages.dev'` with your production URL — canonical links,
     JSON-LD, the sitemap and robots.txt all derive from it — then redeploy.
   - Optionally add a custom domain under **Custom domains**.

## Forms (Pages Functions)

Both functions forward their payload to a webhook configured as an **environment
variable** (works with Discord, Slack, Zapier, Make, n8n…):

| Variable       | Used by           | Purpose                                                     |
| -------------- | ----------------- | ----------------------------------------------------------- |
| `WEBHOOK_URL`  | `/api/contact`, `/api/subscribe` | POSTs a JSON payload (`type: "contact" \| "subscribe"`) |
| `CONTACT_EMAIL`| `/api/contact`    | Recipient for the `mailto:` fallback (default `contact@example.com`) |
| `SUBSCRIBERS`  | `/api/subscribe`  | Optional **KV namespace binding** to persist subscriptions and detect duplicates |

Settings → Environment variables → add `WEBHOOK_URL` → redeploy.

Without `WEBHOOK_URL`, the contact form falls back to opening the visitor's mail
app with the message pre-filled (`mailto:` to `CONTACT_EMAIL`).

## Where to edit things

| What                    | File                                  |
| ----------------------- | ------------------------------------- |
| Site name, tagline, email, feature flags, ad slots | `src/data/site.ts` |
| All UI strings  | `src/data/i18n.ts`                    |
| Jobs (24 demo entries)  | `src/data/jobs.json`                  |
| Blog posts + categories | `src/data/articles.json`, `src/data/blog-terms.json` |
| Legal pages (verbatim)  | `src/data/legal.json`                 |
| Job categories/locations/types | `src/data/terms.ts`             |
| RSS feed names (source chips) | `src/data/feeds.json`           |
| Styling                 | `public/style.css` (original theme CSS) |
| Front-end behaviour     | `public/assets/js/main.js`            |

Job publish/expiry dates are derived at build time (newest first, expiry +120 days)
so the archive and “time ago” labels always look live — rebuild to refresh them.

## Project layout

```
├── astro.config.mjs      # site URL, trailing slash, directory output
├── functions/api/        # Cloudflare Pages Functions (contact, subscribe)
├── public/               # style.css, assets/, _headers (copied to dist/)
├── src/
│   ├── components/       # Header, Footer, JobCard, FilterBar, Sidebar, …
│   ├── data/             # extracted demo content + i18n + config
│   ├── layouts/Base.astro# <head>, canonical, OG, JSON-LD, header/footer shell
│   ├── lib/              # jobs, articles, legal, seo, dates, url context
│   └── pages/            # Arabic routes at the root (no EN mirror)
└── dist/                 # build output (deployed to Cloudflare Pages)
```
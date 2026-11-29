# Aggregator snapshot (generated)

JSON snapshots of the public `/api/*` endpoints, pulled by
`node scripts/sync-data.mjs` before a build.

Astro pages import these files at build time (the static site cannot query D1
per-request). Re-run the sync script whenever the D1 data changes, then rebuild.

- `jobs.json` — jobs / remote jobs / government jobs
- `scholarships.json`, `training.json`, `news.json`
- `meta.json` — categories + countries + stats metadata
- `generated.json` — timestamp, base URL, and any fetch failures

These files are committed so the build never depends on network access. An
empty dataset simply renders the existing empty-state UI — it never fakes data.
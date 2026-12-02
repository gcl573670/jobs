/**
 * Collection worker — Cloudflare Worker with Cron Triggers.
 *
 * Scheduled flow (per tick):
 *   1. Load enabled sources from the registry.
 *   2. For each source that is DUE (refresh interval elapsed): fetch → validate →
 *      normalize → classify → dedupe → upsert, with per-source isolation so one
 *      failing source never stops the others, plus sync logging.
 *   3. On the daily expiry tick: deactivate expired listings.
 *
 * Cron schedule (see wrangler.jsonc):
 *   jobs/remote JSON APIs — every 4h, news RSS — every 2h,
 *   scholarships RSS — every 12h, government registry — every 8h,
 *   expiry sweep — daily 03:50 UTC.
 * Each source additionally respects its own refresh_interval_min, so the tick
 * frequency never over-fetches a slow source.
 */

import type { Env, NormalizedRecord, SourceRow, SyncSummary } from './types.ts';
import { adapterFor, allowedHostsFor, headersFor, type FetchText } from './sources/index.ts';
import {
  expireContent,
  finishSyncLog,
  findMatches,
  insertContent,
  loadSources,
  markSourceResult,
  nowIso,
  startSyncLog,
  updateContent,
} from './database.ts';
import { normalizeRecord } from './processors/normalize.ts';
import { canonicalUrl, decide } from './processors/deduplicate.ts';
import { FetchError, safeFetch } from './fetcher.ts';

const EXPIRY_CRON = '50 3 * * *';

export interface ExecutionContextLike {
  waitUntil(promise: Promise<unknown>): void;
  passThroughOnException(): void;
}

function isDue(source: SourceRow, now: number): boolean {
  if (!source.last_sync_at) return true;
  const last = Date.parse(source.last_sync_at);
  if (Number.isNaN(last)) return true;
  return now - last >= source.refresh_interval_min * 60_000;
}

function makeFetchText(source: SourceRow): FetchText {
  const allowedHosts = allowedHostsFor(source);
  return async (url: string) =>
    safeFetch(
      url,
      {
        allowedHosts,
        timeoutMs: 15_000,
        maxBytes: 3_000_000,
        maxRedirects: 3,
        retries: 3,
        backoffBaseMs: 1_500,
        minIntervalMs: source.rate_limit_sec * 1_000,
        // registry-driven overrides (e.g. publisher Accept / Accept-Language)
        headers: headersFor(source),
      },
      source.id,
    );
}

/** Sync one source end-to-end. Never throws — errors are captured in the summary. */
export async function syncSource(
  env: Env,
  source: SourceRow,
  triggeredBy: 'cron' | 'manual' | 'api',
): Promise<SyncSummary> {
  const started = Date.now();
  const logId = await startSyncLog(env.DB, source.id, triggeredBy);
  const summary: SyncSummary = {
    sourceId: source.id,
    status: 'success',
    fetched: 0,
    inserted: 0,
    updated: 0,
    duplicates: 0,
    expired: 0,
    durationMs: 0,
  };

  try {
    const adapter = adapterFor(source);
    if (!adapter) {
      summary.status = 'skipped'; // link-only / government registry entries
      return summary;
    }

    const rawRecords = await adapter(source, makeFetchText(source));
    summary.fetched = rawRecords.length;

    let inserted = 0;
    let updated = 0;
    let duplicates = 0;

    for (const raw of rawRecords) {
      try {
        const record: NormalizedRecord = await normalizeRecord(source, raw);
        const matches = await findMatches(env.DB, {
          sourceId: source.id,
          externalId: record.externalId,
          canonical: canonicalUrl(record.url),
          fingerprint: record.fingerprint,
        });
        const decision = decide(
          {
            sourceId: source.id,
            externalId: record.externalId,
            url: record.url,
            fingerprint: record.fingerprint,
          },
          matches,
        );
        if (decision.action === 'insert') {
          await insertContent(env.DB, record);
          inserted += 1;
        } else if (decision.action === 'update') {
          await updateContent(env.DB, decision.id, record);
          updated += 1;
        } else {
          duplicates += 1;
        }
      } catch (recordError) {
        // One bad record must not abort the batch.
        summary.error = `record error: ${(recordError as Error).message}`;
      }
    }

    summary.inserted = inserted;
    summary.updated = updated;
    summary.duplicates = duplicates;
    if (inserted + updated + duplicates < rawRecords.length) summary.status = 'partial';
  } catch (error) {
    summary.status = 'error';
    if (error instanceof FetchError) {
      summary.error = `${error.kind}: ${error.message}`;
      summary.httpStatus = error.status;
    } else {
      summary.error = (error as Error).message;
    }
  }

  summary.durationMs = Date.now() - started;
  await finishSyncLog(env.DB, logId, summary);
  await markSourceResult(env.DB, source, summary);
  return summary;
}

/** Deactivate expired listings (daily cron). */
export async function runExpiry(env: Env): Promise<number> {
  const expired = await expireContent(env.DB);
  const logId = await startSyncLog(env.DB, 'system', 'cron');
  await finishSyncLog(env.DB, logId, {
    sourceId: 'system',
    status: 'success',
    fetched: 0,
    inserted: 0,
    updated: 0,
    duplicates: 0,
    expired,
    durationMs: 0,
  });
  return expired;
}

/** Run every enabled source that is due. Failures are isolated per source. */
export async function runDueSources(
  env: Env,
  triggeredBy: 'cron' | 'manual' | 'api' = 'cron',
): Promise<SyncSummary[]> {
  const pinned = env.SYNC_SOURCES?.split(',').map((value) => value.trim()).filter(Boolean) ?? [];
  const sources = await loadSources(env.DB, {
    enabledOnly: true,
    ids: pinned.length ? pinned : undefined,
  });
  const now = Date.now();
  const summaries: SyncSummary[] = [];

  for (const source of sources) {
    if (source.type === 'link_only' || source.type === 'government') continue; // never fetched
    if (!isDue(source, now)) continue;
    // Small courtesy gap between different sources inside one tick.
    await new Promise((resolve) => setTimeout(resolve, 250));
    summaries.push(await syncSource(env, source, triggeredBy));
  }
  return summaries;
}

export default {
  async fetch(request: Request, env: Env): Promise<Response> {
    const url = new URL(request.url);
    if (request.method === 'GET' && url.pathname === '/health') {
      return Response.json({ ok: true, service: 'autojobs-collector', time: nowIso() });
    }
    return Response.json({ ok: false, error: 'not found' }, { status: 404 });
  },

  async scheduled(event: { cron: string }, env: Env, ctx: ExecutionContextLike): void {
    ctx.waitUntil(
      (async () => {
        const isExpiryTick = event.cron === EXPIRY_CRON;
        await runDueSources(env, 'cron');
        if (isExpiryTick) await runExpiry(env);
      })(),
    );
  },
};

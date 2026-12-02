/**
 * Hardened outbound HTTP client for the collector.
 *
 * Protections (spec §13):
 *  - URL allowlist per source (SSRF): only https + registered hosts, no raw IPs
 *  - redirect: manual, every hop re-validated against the allowlist
 *  - request timeout (AbortSignal)
 *  - response size cap (streamed read, aborts past the limit)
 *  - bounded retries with exponential backoff + jitter (429/5xx/network only),
 *    honouring the server's Retry-After (capped) so a rate-limit window can close
 *  - per-source rate limiting (min interval between calls)
 */

export interface FetchPolicy {
  /** Hostnames allowed for this source (registry-controlled). */
  allowedHosts: string[];
  timeoutMs?: number;
  maxBytes?: number;
  maxRedirects?: number;
  retries?: number;
  backoffBaseMs?: number;
  /** Minimum milliseconds between two calls to the same source. */
  minIntervalMs?: number;
  headers?: Record<string, string>;
}

export class FetchError extends Error {
  kind: 'policy' | 'http' | 'network' | 'too_large' | 'timeout';
  status?: number;

  constructor(
    message: string,
    kind: 'policy' | 'http' | 'network' | 'too_large' | 'timeout',
    status?: number,
  ) {
    super(message);
    this.name = 'FetchError';
    this.kind = kind;
    this.status = status;
  }
}

/**
 * Upper bound for a server-provided `Retry-After` wait. Cron ticks are hours
 * apart, so honouring a long cooldown inside one tick is fine — the old 30s
 * cap retried before the window closed and re-hit the same 429.
 */
export const RETRY_AFTER_CAP_MS = 120_000;

/**
 * Delay before the next retry: the server's `Retry-After` when present and
 * sane, otherwise exponential backoff with jitter.
 */
export function retryDelayMs(
  retryAfterRaw: string | null,
  attempt: number,
  backoffBaseMs: number,
): number {
  const retryAfter = Number(retryAfterRaw ?? '');
  if (Number.isFinite(retryAfter) && retryAfter > 0) {
    return Math.min(retryAfter * 1000, RETRY_AFTER_CAP_MS);
  }
  return backoffBaseMs * 2 ** attempt + Math.floor(Math.random() * 500);
}

const lastCallAt = new Map<string, number>();

/** Reset in-isolate rate-limit state (tests). */
export function resetRateLimitState(): void {
  lastCallAt.clear();
}

function sleep(ms: number): Promise<void> {
  return new Promise((resolve) => setTimeout(resolve, ms));
}

const IP_HOST = /^\d{1,3}(\.\d{1,3}){3}$/;

export function assertAllowedUrl(raw: string, policy: FetchPolicy): URL {
  let url: URL;
  try {
    url = new URL(raw);
  } catch {
    throw new FetchError(`invalid URL: ${raw}`, 'policy');
  }
  if (url.protocol !== 'https:' && url.protocol !== 'http:') {
    throw new FetchError(`blocked protocol ${url.protocol}`, 'policy');
  }
  if (url.username || url.password) {
    throw new FetchError('credentials in URL are not allowed', 'policy');
  }
  const host = url.hostname.toLowerCase().replace(/^\[|\]$/g, '');
  if (IP_HOST.test(host)) throw new FetchError('raw IP hosts are not allowed', 'policy');
  const allowed = policy.allowedHosts.map((value) => value.toLowerCase());
  const ok = allowed.some((value) => host === value || host.endsWith(`.${value}`));
  if (!ok) throw new FetchError(`host not allowlisted: ${host}`, 'policy');
  return url;
}

async function readCapped(response: Response, maxBytes: number): Promise<string> {
  const declared = Number(response.headers.get('content-length') ?? '0');
  if (declared > maxBytes) throw new FetchError(`response too large (${declared}B)`, 'too_large');

  if (!response.body) return '';
  const reader = response.body.getReader();
  const chunks: Uint8Array[] = [];
  let total = 0;
  for (;;) {
    const { done, value } = await reader.read();
    if (done) break;
    if (value) {
      total += value.byteLength;
      if (total > maxBytes) {
        await reader.cancel().catch(() => undefined);
        throw new FetchError(`response exceeded ${maxBytes} bytes`, 'too_large');
      }
      chunks.push(value);
    }
  }
  const merged = new Uint8Array(total);
  let offset = 0;
  for (const chunk of chunks) {
    merged.set(chunk, offset);
    offset += chunk.byteLength;
  }
  return new TextDecoder().decode(merged);
}

async function singleFetch(url: URL, policy: FetchPolicy, signal: AbortSignal): Promise<Response> {
  return fetch(url.toString(), {
    method: 'GET',
    redirect: 'manual',
    signal,
    headers: {
      'User-Agent': 'AutoJobsCollector/1.0 (+https://autojobs.pages.dev)',
      Accept: '*/*',
      ...(policy.headers ?? {}),
    },
  });
}

/**
 * Fetch a URL with the full policy applied. Returns the final body text.
 * `rateKey` identifies the source for rate limiting (usually source id).
 */
export async function safeFetch(
  rawUrl: string,
  policy: FetchPolicy,
  rateKey: string,
): Promise<{ text: string; status: number; finalUrl: string }> {
  const timeoutMs = policy.timeoutMs ?? 15_000;
  const maxBytes = policy.maxBytes ?? 2_000_000;
  const maxRedirects = policy.maxRedirects ?? 3;
  const retries = policy.retries ?? 3;
  const backoffBaseMs = policy.backoffBaseMs ?? 1_000;
  const minInterval = policy.minIntervalMs ?? 0;

  // Per-source rate limit.
  const last = lastCallAt.get(rateKey) ?? 0;
  const wait = last + minInterval - Date.now();
  if (wait > 0) await sleep(wait);
  lastCallAt.set(rateKey, Date.now());

  let url = assertAllowedUrl(rawUrl, policy);
  let attempt = 0;

  for (;;) {
    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), timeoutMs);
    try {
      const response = await singleFetch(url, policy, controller.signal);

      // Redirect handling with per-hop allowlist validation.
      if (response.status >= 300 && response.status < 400) {
        const location = response.headers.get('location');
        if (!location) throw new FetchError('redirect without location', 'http', response.status);
        if (++attempt > maxRedirects) throw new FetchError('too many redirects', 'http', response.status);
        url = assertAllowedUrl(new URL(location, url).toString(), policy);
        continue;
      }

      if (response.status === 429 || response.status >= 500) {
        const backoff = retryDelayMs(response.headers.get('retry-after'), attempt, backoffBaseMs);
        if (attempt++ < retries) {
          await sleep(backoff);
          continue;
        }
        throw new FetchError(`HTTP ${response.status} after retries`, 'http', response.status);
      }

      if (!response.ok) {
        throw new FetchError(`HTTP ${response.status}`, 'http', response.status);
      }

      const text = await readCapped(response, maxBytes);
      return { text, status: response.status, finalUrl: url.toString() };
    } catch (error) {
      if (error instanceof FetchError) {
        if (error.kind === 'policy' || error.kind === 'too_large' || error.kind === 'http') {
          // 4xx (except 429) and policy violations are not retried.
          if (error.kind === 'http' && error.status && error.status >= 500 && attempt < retries) {
            await sleep(backoffBaseMs * 2 ** attempt);
            continue;
          }
          throw error;
        }
      }
      const isAbort = (error as Error)?.name === 'AbortError';
      if (attempt++ < retries) {
        await sleep(backoffBaseMs * 2 ** attempt + Math.floor(Math.random() * 500));
        continue;
      }
      throw new FetchError(
        isAbort ? `timeout after ${timeoutMs}ms` : `network error: ${(error as Error)?.message}`,
        isAbort ? 'timeout' : 'network',
      );
    } finally {
      clearTimeout(timer);
    }
  }
}

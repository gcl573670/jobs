/**
 * Adapter dispatch — the registry decides which adapter handles a source.
 * Link-only / government sources have no adapter (they are never fetched).
 */

import type { RawRecord, SourceRow } from '../types.ts';
import type { FetchText } from './himalayas.ts';
import { fetchHimalayas } from './himalayas.ts';
import { fetchJobicy } from './jobicy.ts';
import { fetchRss } from './rss-source.ts';
import { fetchYubHub } from './yubhub.ts';

export type Adapter = (source: SourceRow, fetchText: FetchText) => Promise<RawRecord[]>;

export function adapterFor(source: SourceRow): Adapter | null {
  if (source.type === 'link_only' || source.type === 'government') return null;
  switch (source.id) {
    case 'himalayas':
      return fetchHimalayas;
    case 'jobicy':
      return fetchJobicy;
    case 'yubhub':
      return fetchYubHub;
    default:
      return source.type === 'rss' || source.type === 'atom' ? fetchRss : null;
  }
}

/**
 * SSRF allowlist for a source: the registry's own endpoints only.
 * (endpoint + home + explicitly listed extra hosts in source.config.allowedHosts)
 */
export function allowedHostsFor(source: SourceRow): string[] {
  const hosts = new Set<string>();
  for (const raw of [source.endpoint_url, source.home_url]) {
    if (!raw) continue;
    try {
      hosts.add(new URL(raw).hostname);
    } catch {
      // ignore malformed registry URLs
    }
  }
  if (source.config) {
    try {
      const config = JSON.parse(source.config) as { allowedHosts?: string[] };
      for (const host of config.allowedHosts ?? []) hosts.add(host);
    } catch {
      // ignore malformed config
    }
  }
  return [...hosts];
}

/**
 * Optional per-source HTTP headers from the registry config
 * (`config.headers`), e.g. a publisher-specific `Accept` / `Accept-Language`
 * for a feed behind bot rules. Only string values are kept; malformed config
 * is ignored (same tolerance as allowedHostsFor).
 */
export function headersFor(source: SourceRow): Record<string, string> | undefined {
  if (!source.config) return undefined;
  try {
    const config = JSON.parse(source.config) as { headers?: Record<string, unknown> };
    const headers = config.headers;
    if (!headers || typeof headers !== 'object') return undefined;
    const out: Record<string, string> = {};
    for (const [key, value] of Object.entries(headers)) {
      if (typeof value === 'string') out[key] = value;
    }
    return Object.keys(out).length > 0 ? out : undefined;
  } catch {
    return undefined;
  }
}

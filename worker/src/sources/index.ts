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

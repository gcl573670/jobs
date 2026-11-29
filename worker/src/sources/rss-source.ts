/**
 * Generic RSS/Atom source adapter.
 *
 * Used for the verified publisher feeds (BBC Arabic, Sky News Arabia,
 * Al Arabiya, Opportunity Desk, IIE/Fulbright, Chevening). All of them are
 * consumed as LINK-ONLY: title + URL + short plain-text excerpt + date.
 * Feeds that ship full articles (content:encoded) are truncated by
 * stripToText() — full articles are never republished.
 */

import type { RawRecord, SourceRow } from '../types.ts';
import { isRelevantNews, parseFeed, type FeedItem } from './rss.ts';
import type { FetchText } from './himalayas.ts';

interface RssConfig {
  relevanceFilter?: boolean;
  language?: 'ar' | 'en';
  keepItems?: number;
}

function rssConfig(source: SourceRow): RssConfig {
  if (!source.config) return {};
  try {
    return JSON.parse(source.config) as RssConfig;
  } catch {
    return {};
  }
}

function toRecord(item: FeedItem, source: SourceRow, config: RssConfig): RawRecord {
  const contentType = ((): NonNullable<RawRecord['meta']>['contentType'] => {
    try {
      const list = JSON.parse(source.content_types || '["news"]') as string[];
      if (list.includes('scholarships')) return 'scholarship';
      if (list.includes('training')) return 'training';
      return 'news';
    } catch {
      return 'news';
    }
  })();

  return {
    externalId: item.guid ?? item.link,
    title: item.title,
    description: item.description.slice(0, 500),
    company: source.name,
    url: item.link,
    applicationUrl: null,
    city: null,
    locationHints: [],
    employmentType: null,
    arrangement: 'unknown',
    salary: { text: null, min: null, max: null, currency: null, period: 'unknown' },
    categories: [],
    tags: [],
    language: config.language ?? 'en',
    publishedAt: item.pubDate,
    expiresAt: null,
    meta: {
      contentType,
      attribution: source.attribution_text ?? source.name,
      linkback: source.home_url ?? '',
    },
  };
}

export async function fetchRss(
  source: SourceRow,
  fetchText: FetchText,
): Promise<RawRecord[]> {
  if (!source.endpoint_url) throw new Error(`source ${source.id} has no endpoint_url`);
  const config = rssConfig(source);
  const { text } = await fetchText(source.endpoint_url);
  const feed = parseFeed(text);

  let items = feed.items;
  const keep =
    config.keepItems && config.keepItems > 0
      ? Math.min(config.keepItems, 50)
      : source.max_items_per_sync;

  // Relevance filter for general-news feeds (keeps the aggregator on-topic).
  if (config.relevanceFilter !== false) {
    items = items.filter((item) => isRelevantNews(item.title, item.description, []));
  }

  return items.slice(0, keep).map((item) => toRecord(item, source, config));
}

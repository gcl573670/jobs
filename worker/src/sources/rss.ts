/**
 * RSS 2.0 / Atom parser — Cloudflare-Worker compatible, zero dependencies,
 * deliberately small and defensive (only reads the tags we need).
 *
 * Only titles, links, dates and SHORT plain-text excerpts are extracted:
 * full articles are never republished (link-only aggregation).
 */

export interface FeedItem {
  title: string;
  link: string;
  description: string; // plain text, capped
  pubDate: string | null;
  guid: string | null;
}

export interface ParsedFeed {
  title: string;
  items: FeedItem[];
}

const ENTITY_MAP: Record<string, string> = {
  amp: '&', lt: '<', gt: '>', quot: '"', apos: "'", nbsp: ' ',
};

export function decodeEntities(input: string): string {
  return input
    .replace(/&#x([0-9a-f]+);/gi, (_, hex: string) => String.fromCodePoint(parseInt(hex, 16)))
    .replace(/&#(\d+);/g, (_, dec: string) => String.fromCodePoint(parseInt(dec, 10)))
    .replace(/&([a-z]+);/gi, (match, name: string) => ENTITY_MAP[name.toLowerCase()] ?? match);
}

/** Remove all markup/scripts; return a short plain-text excerpt. */
export function stripToText(html: string, maxLength = 500): string {
  const text = String(html ?? '')
    .replace(/<\s*(script|style)[\s\S]*?<\s*\/\s*\1\s*>/gi, ' ')
    .replace(/<\s*br\s*\/?\s*>/gi, ' ')
    .replace(/<[^>]+>/g, ' ')
    .replace(/<!\[CDATA\[([\s\S]*?)\]\]>/g, '$1');
  const collapsed = decodeEntities(text).replace(/\s+/g, ' ').trim();
  return collapsed.length > maxLength ? `${collapsed.slice(0, maxLength - 1)}…` : collapsed;
}

function cdata(value: string): string {
  const inner = value.trim();
  const match = /^<!\[CDATA\[([\s\S]*?)\]\]>$/i.exec(inner);
  return match ? match[1].trim() : decodeEntities(inner);
}

function tag(block: string, name: string): string | null {
  const match = new RegExp(`<${name}(?:\\s[^>]*)?>([\\s\\S]*?)</${name}>`, 'i').exec(block);
  return match ? cdata(match[1]) : null;
}

function firstLink(block: string): string | null {
  // RSS: <link>https://…</link>
  const plain = tag(block, 'link');
  if (plain && /^https?:\/\//i.test(plain)) return plain;
  // Atom: <link rel="alternate" href="https://…" />
  const match = /<link\b[^>]*\bhref=["']([^"']+)["'][^>]*\/?>/i.exec(block);
  return match ? decodeEntities(match[1]) : null;
}

function parseDate(value: string | null): string | null {
  if (!value) return null;
  const date = new Date(value);
  if (Number.isNaN(date.getTime())) return null;
  return date.toISOString().replace(/\.\d{3}Z$/, 'Z');
}

export function parseFeed(xml: string): ParsedFeed {
  const source = String(xml ?? '');
  if (!/<(rss|feed|feed\b|atom\b)/i.test(source) && !/<item\b/i.test(source)) {
    throw new Error('not an RSS/Atom document');
  }

  const channelMatch = /<channel\b[^>]*>([\s\S]*?)<\/channel>/i.exec(source);
  const root = channelMatch ? channelMatch[1] : source;
  const title = (tag(root, 'title') ?? '').slice(0, 200);

  const items: FeedItem[] = [];
  const itemRegex = /<(item|entry)\b[^>]*>([\s\S]*?)<\/\1>/gi;
  let match: RegExpExecArray | null;
  while ((match = itemRegex.exec(source)) !== null) {
    const block = match[2];
    const itemTitle = stripToText(tag(block, 'title') ?? '', 300);
    const link = firstLink(block);
    if (!itemTitle || !link) continue;

    const rawDescription =
      tag(block, 'description') ??
      tag(block, 'summary') ??
      tag(block, 'content') ??
      '';
    const guid = tag(block, 'guid') ?? tag(block, 'id');
    const pubDate = parseDate(
      tag(block, 'pubDate') ?? tag(block, 'published') ?? tag(block, 'updated') ?? tag(block, 'date'),
    );

    items.push({
      title: itemTitle,
      link,
      description: stripToText(rawDescription),
      pubDate,
      guid: guid && /^https?:\/\//i.test(guid) ? guid : guid || null,
    });
  }

  return { title, items };
}

/** Arabic/English labour-market relevance filter for general news feeds. */
export const NEWS_RELEVANCE_TERMS = [
  'وظيف', 'توظيف', 'عمل', 'عمالة', 'سوق العمل', 'باطلون', 'تعطل', 'اجر', 'رواتب', 'الموارد البشرية',
  'recruitment', 'hiring', 'vacanc', 'jobs?', 'careers?', 'employment', 'unemployment',
  'labour', 'labor', 'salaries', 'wages', 'workforce', 'economy', 'economic', 'entrepreneur',
];

export function isRelevantNews(title: string, description: string, extraTerms: string[] = []): boolean {
  const haystack = `${title} ${description}`.toLowerCase();
  return [...NEWS_RELEVANCE_TERMS, ...extraTerms].some((term) => haystack.includes(term.toLowerCase()));
}

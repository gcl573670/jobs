/**
 * Legal pages — src/data/legal.json (extracted verbatim from the theme),
 * with the PHP runtime interpolations reproduced here.
 */
import rawLegal from '../data/legal.json';
import type { Lang } from '../data/i18n';
import type { LegalKey } from '../data/site';
import { site, siteName } from '../data/site';

interface RawLegal {
  ar: { title: string; content: string };
  en: { title: string; content: string };
}

const legal = rawLegal as Record<LegalKey, RawLegal>;

export function legalTitle(key: LegalKey, lang: Lang): string {
  return legal[key][lang].title;
}

/**
 * Render legal page HTML: {$site}, {$email} and {{THEME}} were substituted by
 * PHP at page-creation time — do the same here.
 */
export function legalContent(key: LegalKey, lang: Lang): string {
  let html = legal[key][lang].content;

  html = html
    .replaceAll('{$site}', siteName(lang))
    .replaceAll('{$email}', site.email)
    .replaceAll('{{THEME}}', '');

  // English pages live under /en/ — prefix their internal links.
  if (lang === 'en') {
    html = html.replace(/href="(\/(?!en\/)[^"]*)"/g, (match, path) => `href="/en${path}"`);
  }

  return html;
}

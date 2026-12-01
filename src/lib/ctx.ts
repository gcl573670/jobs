/**
 * Per-page rendering context: language, translations and URL helpers.
 *
 * The site is Arabic-only: Arabic is canonical at the root ("/") and every
 * canonical path is stored in Arabic form.
 */
import { fmt, t, type Lang } from '../data/i18n';
import { legalMap, siteName, siteTagline, type LegalKey } from '../data/site';

export interface Ctx {
  lang: Lang;
  dir: 'rtl' | 'ltr';
  /** Translate a dictionary key. */
  t: (key: string) => string;
  /** Translate + sprintf. */
  tf: (key: string, ...args: Array<string | number>) => string;
  /** Prefix a canonical (Arabic-form) path for the active language. */
  u: (path: string) => string;
  /** Canonical (Arabic-form) path of the current page. */
  current: string;
  /** Actual served path of this page (legal pages use their AR slug). */
  pagePath: string;
  /** Site name / tagline in the active language. */
  siteName: string;
  siteTagline: string;
  /** Absolute URL of a canonical path on the deployed site. */
  abs: (path: string) => string;
  /** Legal page URL by key for the active language. */
  legal: (key: LegalKey) => string;
}

export function makeCtx(lang: Lang, current: string, legalKey?: LegalKey): Ctx {
  const dir = lang === 'ar' ? 'rtl' : 'ltr';

  const u = (path: string): string => path;

  const legal = (key: LegalKey): string => `/${legalMap[key][lang]}/`;

  const pagePath = legalKey ? `/${legalMap[legalKey][lang]}/` : current;

  const site = new URL(import.meta.env.SITE);

  return {
    lang,
    dir,
    t: (key) => t(key, lang),
    tf: (key, ...args) => fmt(t(key, lang), ...args),
    u,
    current,
    pagePath,
    siteName: siteName(lang),
    siteTagline: siteTagline(lang),
    abs: (path) => new URL(path, site).toString(),
    legal,
  };
}

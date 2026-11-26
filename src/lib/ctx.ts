/**
 * Per-page rendering context: language, translations and URL helpers.
 *
 * Arabic is the canonical language at the root ("/"); the English site lives
 * under "/en/". Canonical paths are always stored in Arabic form.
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
  /** Actual served path of this page (with /en prefix / legal EN slug). */
  pagePath: string;
  /** URL of the counterpart language for the current page. */
  switchUrl: string;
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

  const u = (path: string): string => (lang === 'en' ? `/en${path}` : path);

  const legal = (key: LegalKey): string => {
    const slug = legalMap[key][lang];
    return lang === 'en' ? `/en/${slug}/` : `/${slug}/`;
  };

  let switchUrl: string;
  let pagePath: string;
  if (legalKey) {
    switchUrl = lang === 'ar'
      ? `/en/${legalMap[legalKey].en}/`
      : `/${legalMap[legalKey].ar}/`;
    pagePath = lang === 'en'
      ? `/en/${legalMap[legalKey].en}/`
      : `/${legalMap[legalKey].ar}/`;
  } else {
    switchUrl = lang === 'ar' ? `/en${current}` : current;
    pagePath = lang === 'en' ? `/en${current}` : current;
  }

  const site = new URL(import.meta.env.SITE);

  return {
    lang,
    dir,
    t: (key) => t(key, lang),
    tf: (key, ...args) => fmt(t(key, lang), ...args),
    u,
    current,
    pagePath,
    switchUrl,
    siteName: siteName(lang),
    siteTagline: siteTagline(lang),
    abs: (path) => new URL(path, site).toString(),
    legal,
  };
}

/** Language counterpart of a canonical path (used by hreflang alternates). */
export function alternatePaths(current: string, legalKey?: LegalKey): { ar: string; en: string } {
  if (legalKey) {
    return {
      ar: `/${legalMap[legalKey].ar}/`,
      en: `/en/${legalMap[legalKey].en}/`,
    };
  }
  return { ar: current, en: `/en${current}` };
}

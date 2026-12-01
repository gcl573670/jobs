/**
 * Site configuration — replaces the WordPress options / Customizer values.
 * Edit this file to rebrand the site.
 */
import type { Lang } from './i18n';

export const site = {
  /** Arabic (default) site name — was get_option('blogname'). */
  nameAr: 'توظيف برو',
  /** English site name — what autojobs_site_name_en_default() produced. */
  nameEn: 'Employment Pro',
  /** Arabic tagline — was get_option('blogdescription'). */
  taglineAr: 'وظائف جديدة من مصادر موثوقة حول الساعة',
  /** English tagline — Customizer default. */
  taglineEn: 'Trusted jobs from leading global and regional sources — updated automatically.',
  /** Contact recipient (Customizer: autojobs_contact_email). */
  email: 'contact@example.com',
  /** Primary menu / brand URLs use these slugs. */
  jobsArchive: '/jobs/',
  blogArchive: '/blog/',
};

export function siteName(lang: Lang): string {
  return lang === 'ar' ? site.nameAr : site.nameEn;
}

export function siteTagline(lang: Lang): string {
  return lang === 'ar' ? site.taglineAr : site.taglineEn;
}

/**
 * Theme options — defaults match autojobs_option_enabled($key, true) and the
 * Customizer defaults used across the original PHP templates.
 */
export const options = {
  showTopbar: true,
  showHeaderCta: true,
  showBackTop: true,
  showHero: true,
  showHeroStats: true,
  showCategories: true,
  showFeatured: true,
  showCompanies: true,
  showLatest: true,
  showTips: true,
  showSteps: true,
  showCta: true,
  /** Application gate (Customizer: autojobs_apply_gate, default false). */
  applyGate: false,
  /** Countdown seconds (autojobs_apply_countdown, default 20). */
  applyCountdown: 20,
  /** Jobs per page (autojobs_jobs_per_page, default 12). */
  jobsPerPage: 12,
  /** Blog posts on the homepage (autojobs_blog_count, default 6). */
  blogCount: 6,
  /**
   * AdSense slots (Customizer: autojobs_ads_*) — paste ad code here.
   * When a slot is empty the AdSlot component still renders a reserved
   * placeholder (label + CLS-safe box) for the three common slots:
   * header, inFeed and footer. The rest render nothing until code is added.
   *
   * Slot → placement:
   *   header    — below the header, every page (AdSlot in Base)
   *   inFeed    — mid-grid on listing pages (jobs, sections, blog) (AdSlot)
   *   footer    — above the footer, every page (AdSlot in Base)
   *   belowHero — homepage, under the hero (empty renders nothing)
   *   inArticle — inside blog articles (empty renders nothing)
   *   beforeApply — job single, above the apply box (empty renders nothing)
   *   sidebar   — sidebar widget area (empty renders nothing)
   */
  ads: {
    header: '',
    belowHero: '',
    inArticle: '',
    beforeApply: '',
    sidebar: '',
    inFeed: '',
    footer: '',
  } as Record<string, string>,
};

/**
 * Bilingual legal pages — slugs mirror autojobs_legal_map().
 */
export const legalMap = {
  about: { ar: 'about-us', en: 'about-us-en' },
  contact: { ar: 'contact-us', en: 'contact-us-en' },
  privacy: { ar: 'privacy-policy', en: 'privacy-policy-en' },
  terms: { ar: 'terms-of-use', en: 'terms-of-use-en' },
  disclaimer: { ar: 'disclaimer', en: 'disclaimer-en' },
  cookies: { ar: 'cookie-policy', en: 'cookie-policy-en' },
  editorial: { ar: 'editorial-policy', en: 'editorial-policy-en' },
  faq: { ar: 'faq', en: 'faq-en' },
} as const;

export type LegalKey = keyof typeof legalMap;

/**
 * Footer/drawer legal link labels (autojobs_footer_pages_fallback()).
 */
export const legalLabels: Array<{ key: LegalKey; ar: string; en: string }> = [
  { key: 'about', ar: 'من نحن', en: 'About us' },
  { key: 'contact', ar: 'اتصل بنا', en: 'Contact us' },
  { key: 'privacy', ar: 'سياسة الخصوصية', en: 'Privacy Policy' },
  { key: 'terms', ar: 'اتفاقية الاستخدام', en: 'Terms of Use' },
  { key: 'disclaimer', ar: 'إخلاء المسؤولية', en: 'Disclaimer' },
  { key: 'cookies', ar: 'سياسة الكوكيز', en: 'Cookie Policy' },
  { key: 'editorial', ar: 'سياسة التحرير', en: 'Editorial Policy' },
  { key: 'faq', ar: 'الأسئلة الشائعة', en: 'FAQ' },
];

/**
 * Homepage category icons — mirrors the $autojobs_icons map in front-page.php.
 */
export const categoryIcons: Record<string, string> = {
  'it-software': 'briefcase',
  engineering: 'building',
  'accounting-finance': 'money',
  'sales-marketing': 'sparkles',
  'design-creative': 'sparkles',
  healthcare: 'shield',
  education: 'user',
  'government-jobs': 'building',
  'remote-work': 'globe',
  'hospitality-tourism': 'map-pin',
  'transport-logistics': 'clock',
};

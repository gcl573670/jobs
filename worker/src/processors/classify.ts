/**
 * Country + category classification.
 *
 * Hard rules:
 *  - A country is only assigned from an explicit location signal provided by
 *    the source (location field, country code, location restrictions).
 *  - Never from the employer's headquarters.
 *  - No signal → XX (UNKNOWN). Multiple/ambiguous → WD (WORLDWIDE).
 */

import type { ContentType, CountryCode } from '../types.ts';
import { normalizeArabic } from '../arabic.ts';

export const COUNTRY_ALIASES: Record<string, CountryCode> = (() => {
  const pairs: Array<[CountryCode, string[]]> = [
    ['EG', ['egypt', 'مصر', 'arab republic of egypt']],
    ['SA', ['saudi arabia', 'saudi', 'ksa', 'المملكة العربية السعودية', 'السعودية']],
    ['AE', ['united arab emirates', 'uae', 'emirates', 'الإمارات', 'الإمارات العربية المتحدة', 'dubai', 'دبي']],
    ['KW', ['kuwait', 'الكويت']],
    ['QA', ['qatar', 'قطر']],
    ['BH', ['bahrain', 'البحرين', 'bahrain']],
    ['OM', ['oman', 'عُمان', 'عمان', 'sultanate of oman']],
    ['JO', ['jordan', 'الأردن', 'الاردن']],
    ['LB', ['lebanon', 'لبنان']],
    ['IQ', ['iraq', 'العراق']],
    ['PS', ['palestine', 'فلسطين', 'palestinian', 'west bank', 'gaza', 'فلسطينية']],
    ['SY', ['syria', 'سوريا', 'syrian']],
    ['YE', ['yemen', 'اليمن']],
    ['MA', ['morocco', 'المغرب', 'maroc']],
    ['DZ', ['algeria', 'الجزائر', 'algérie']],
    ['TN', ['tunisia', 'تونس']],
    ['LY', ['libya', 'ليبيا']],
    ['SD', ['sudan', 'السودان']],
    ['MR', ['mauritania', 'موريتانيا']],
    ['SO', ['somalia', 'الصومال']],
    ['DJ', ['djibouti', 'جيبوتي']],
    ['KM', ['comoros', 'comoro', 'جزر القمر', 'جزر القمر']],
    ['WD', ['worldwide', 'world wide', 'global', 'عالمي', 'عالمية', 'anywhere']],
    ['ME', ['mena', 'middle east', 'north africa', 'شرق الأوسط', 'شمال أفريقيا']],
    ['XX', ['unknown', 'غير محدد', 'n/a', 'remote']],
  ];
  const map: Record<string, CountryCode> = {};
  for (const [code, names] of pairs) {
    map[code.toLowerCase()] = code; // raw ISO codes pass through
    for (const name of names) map[normalizeArabic(name)] = code;
  }
  return map;
})();

/** Map a free-text location hint to a country code, or null. */
export function countryFromHint(hint: string): CountryCode | null {
  const value = normalizeArabic(hint);
  if (!value) return null;
  // Exact match (country name, ISO code, Arabic name).
  if (COUNTRY_ALIASES[value]) return COUNTRY_ALIASES[value];
  // Comma/space separated: "Cairo, Egypt" / "Riyadh Saudi Arabia" — match the
  // longest alias anywhere in the string (longest wins to avoid partial hits).
  let best: CountryCode | null = null;
  let bestLen = 0;
  for (const [alias, code] of Object.entries(COUNTRY_ALIASES)) {
    if (alias.length > bestLen && value.includes(alias)) {
      best = code;
      bestLen = alias.length;
    }
  }
  return best;
}

/**
 * Resolve a country from a list of explicit location signals.
 * - 0 signals → XX (UNKNOWN)
 * - 1 country among signals → that country
 * - 2+ different countries (e.g. remote "open in SA + AE") → WD (WORLDWIDE)
 * - Only non-country hints → XX
 */
export function classifyCountry(hints: string[]): CountryCode {
  const codes = new Set<CountryCode>();
  for (const hint of hints ?? []) {
    const code = countryFromHint(hint);
    if (code && code !== 'XX') codes.add(code);
  }
  if (codes.size === 1) return [...codes][0];
  if (codes.size > 1) return 'WD';
  return 'XX';
}

/** Category keywords (Arabic + English) → site category slugs. Priority order matters. */
const CATEGORY_RULES: Array<{ slug: string; words: string[] }> = [
  { slug: 'government-jobs', words: ['government', 'govt', 'public sector', 'حكومي', 'حكومية', 'حكوميات', 'civil service', 'public administration'] },
  { slug: 'it-software', words: ['software', 'developer', 'engineering it', 'programming', 'data science', 'devops', 'web', 'mobile', 'ai', 'برمجة', 'تقنية', 'معلومات', 'حاسوب', 'برمجيات', 'cto'] },
  { slug: 'healthcare', words: ['health', 'medical', 'nurse', 'clinic', 'hospital', 'pharma', 'صحة', 'طب', 'تمريض', 'صيدل'] },
  { slug: 'education-training', words: ['education', 'teacher', 'teaching', 'instructor', 'professor', 'academic', 'تعليم', 'تدريس', 'معلم', 'أستاذ', 'school', 'university'] },
  { slug: 'engineering', words: ['engineer', 'engineering', 'mechanical', 'civil', 'electrical', 'architect', 'هندسة', 'مهندس', 'معماري'] },
  { slug: 'accounting-finance', words: ['finance', 'accounting', 'accountant', 'banking', 'audit', 'مالية', 'محاسب', 'محاسبة', 'مالي', 'بنك'] },
  { slug: 'sales-marketing', words: ['sales', 'marketing', 'business development', 'account executive', 'مبيعات', 'تسويق', 'أعمال'] },
  { slug: 'design-creative', words: ['design', 'designer', 'creative', 'ux', 'ui', 'graphic', 'تصميم', 'مصمم', 'إبداع'] },
  { slug: 'hospitality-tourism', words: ['hospitality', 'tourism', 'hotel', 'restaurant', 'food', 'ضيافة', 'سياحة', 'فندق', 'مطعم'] },
  { slug: 'transport-logistics', words: ['logistics', 'transport', 'delivery', 'driver', 'warehouse', 'لوجست', 'نقل', 'توصيل', 'سائق', 'مستودع'] },
  { slug: 'admin-secretarial', words: ['admin', 'secretarial', 'receptionist', 'office', 'clerk', 'إدارة', 'سكرتارية', 'استقبال'] },
  { slug: 'remote-work', words: ['remote', 'عن بعد', 'work from home', 'من المنزل'] },
];

export const CATEGORY_SLUGS = [
  'government-jobs', 'it-software', 'engineering', 'accounting-finance',
  'sales-marketing', 'design-creative', 'education-training', 'healthcare',
  'remote-work', 'admin-secretarial', 'hospitality-tourism', 'transport-logistics',
  'scholarships', 'training-courses', 'labour-news', 'other',
];

const CONTENT_DEFAULTS: Record<ContentType, string> = {
  job: 'other',
  remote_job: 'remote-work',
  government_job: 'government-jobs',
  scholarship: 'scholarships',
  training: 'training-courses',
  news: 'labour-news',
};

/**
 * Classify a record's category from explicit source-provided category strings
 * plus title/description keywords. Falls back to the content-type default.
 */
export function classifyCategory(
  sourceCategories: string[],
  text: string,
  contentType: ContentType,
): string {
  const haystack = normalizeArabic(`${sourceCategories.join(' ')} ${text}`);

  // Explicit source categories first (exact slug matches).
  for (const value of sourceCategories) {
    const normalized = normalizeArabic(value).replace(/\s+/g, '-');
    if (CATEGORY_SLUGS.includes(normalized)) return normalized;
  }

  if (contentType === 'scholarship' || contentType === 'training' || contentType === 'news') {
    // These types keep their own default unless the source says otherwise.
    for (const rule of CATEGORY_RULES) {
      if (rule.slug === 'remote-work') continue;
      if (rule.words.some((word) => haystack.includes(normalizeArabic(word)))) return rule.slug;
    }
    return CONTENT_DEFAULTS[contentType];
  }

  for (const rule of CATEGORY_RULES) {
    if (rule.words.some((word) => haystack.includes(normalizeArabic(word)))) return rule.slug;
  }
  return CONTENT_DEFAULTS[contentType];
}

/** Map free-text employment type to the stored enum. */
export function classifyEmploymentType(value: string | null): 'full_time' | 'part_time' | 'contract' | 'internship' | 'volunteer' | 'any' {
  const v = normalizeArabic(value ?? '');
  if (!v) return 'any';
  if (v.includes('part')) return 'part_time';
  if (v.includes('intern') || v.includes('trainee') || v.includes('تدريب')) return 'internship';
  if (v.includes('contract') || v.includes('freelance') || v.includes('consult')) return 'contract';
  if (v.includes('volunt')) return 'volunteer';
  if (v.includes('full') || v.includes('permanent')) return 'full_time';
  return 'any';
}

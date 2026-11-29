/**
 * Arabic text normalization for search matching.
 *
 * Rules (per spec):
 *  - أ إ آ ٱ → ا
 *  - ي ↔ ى  (both fold to ي)
 *  - ة → ه   (definite-article / taa-marbuta tolerance)
 *  - strip diacritics (harakat) and tatweel
 *  - lowercase Latin, collapse whitespace, drop punctuation
 *
 * The ORIGINAL text is never modified anywhere — this is used only for
 * building search blobs and for comparing query strings.
 */

const DIACRITICS = /[\u064B-\u0652\u0670\u0653-\u0655\u0640]/g; // harakat + tatweel + superscripts
const ALEF_VARIANTS = /[\u0623\u0625\u0622\u0671\u0672\u0673]/g; // أ إ آ ٱ ٲ ٳ
const YEH_VARIANTS = /\u0649/g; // ى → ي
const TEH_MARBUTA = /\u0629/g; // ة → ه
const TATWEEL = /\u0640/g;

/** Fold an Arabic string to its comparison form. Latin text is lowercased. */
export function normalizeArabic(input: string): string {
  return String(input ?? '')
    .replace(DIACRITICS, '')
    .replace(ALEF_VARIANTS, '\u0627')
    .replace(YEH_VARIANTS, '\u064A')
    .replace(TEH_MARBUTA, '\u0647')
    .replace(TATWEEL, '')
    .toLowerCase()
    .replace(/[^\p{L}\p{N}\s\u0621-\u064A]+/gu, ' ')
    .replace(/\s+/g, ' ')
    .trim();
}

/**
 * Search blob = normalized title/company/city/keywords in BOTH scripts.
 * Used for the `content.search_text` column and for data-keyword attributes.
 */
export function buildSearchText(parts: string[]): string {
  const seen = new Set<string>();
  for (const part of parts) {
    if (!part) continue;
    const folded = normalizeArabic(part);
    if (folded) seen.add(folded);
  }
  return [...seen].join(' ');
}

/**
 * Practical Arabic ↔ Latin transliteration hints for common job keywords
 * (spec: "Support transliterated keywords where practical").
 * Matching is done on the search blob, so a query of "مهندس" also matches
 * "mesaa"-style transliterations and vice versa.
 */
export const TRANSLIT_HINTS: Array<{ ar: string; en: string }> = [
  { ar: 'مهندس', en: 'engineer' },
  { ar: 'مصمم', en: 'designer' },
  { ar: 'معلم', en: 'teacher' },
  { ar: 'مدرسي', en: 'teacher' },
  { ar: 'مدير', en: 'manager' },
  { ar: 'مبرمج', en: 'developer' },
  { ar: 'برمجة', en: 'developer' },
  { ar: 'محاسب', en: 'accountant' },
  { ar: 'تمريض', en: 'nurse' },
  { ar: 'طبيب', en: 'doctor' },
  { ar: 'سائق', en: 'driver' },
  { ar: 'كاتب', en: 'writer' },
  { ar: 'عالم', en: 'scientist' },
  { ar: 'فني', en: 'technician' },
  { ar: 'عن بعد', en: 'remote' },
  { ar: 'دوام كامل', en: 'full time' },
  { ar: 'دوام جزئي', en: 'part time' },
  { ar: 'حكومي', en: 'government' },
  { ar: 'وظيفة', en: 'job' },
  { ar: 'وظائف', en: 'jobs' },
  { ar: 'تدريب', en: 'internship training' },
  { ar: 'منحة', en: 'scholarship' },
  { ar: 'منح', en: 'scholarship grant' },
];

/** Append transliteration hints that relate to the given text. */
export function withTranslitHints(text: string): string {
  const folded = normalizeArabic(text);
  const extra: string[] = [];
  for (const hint of TRANSLIT_HINTS) {
    if (folded.includes(normalizeArabic(hint.ar)) || folded.includes(hint.en)) {
      extra.push(hint.ar, hint.en);
    }
  }
  return extra.length ? buildSearchText([text, ...extra]) : text;
}

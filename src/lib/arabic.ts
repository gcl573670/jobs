/**
 * Arabic search normalization for the client (mirrors worker/src/arabic.ts).
 *
 * Rules: أ إ آ ٱ → ا · ي/ى → ي · ة → ه · strip diacritics + tatweel ·
 * lowercase Latin · collapse whitespace. Used on BOTH the query and the
 * data-keyword haystack so "مهندس" matches "مُهَنْدِس" etc.
 */
const DIACRITICS = /[\u064B-\u0652\u0670\u0653-\u0655\u0640]/g;
const ALEF_VARIANTS = /[\u0623\u0625\u0622\u0671\u0672\u0673]/g;
const YEH_VARIANTS = /\u0649/g;
const TEH_MARBUTA = /\u0629/g;

export function normalizeArabic(input: string): string {
  return String(input ?? '')
    .replace(DIACRITICS, '')
    .replace(ALEF_VARIANTS, '\u0627')
    .replace(YEH_VARIANTS, '\u064A')
    .replace(TEH_MARBUTA, '\u0647')
    .toLowerCase()
    .replace(/[^\p{L}\p{N}\s\u0621-\u064A]+/gu, ' ')
    .replace(/\s+/g, ' ')
    .trim();
}

/** True when the text contains any Arabic letters. */
export function hasArabic(input: string): boolean {
  return /[\u0600-\u06FF]/.test(String(input ?? ''));
}
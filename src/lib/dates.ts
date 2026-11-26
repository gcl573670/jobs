/**
 * Date helpers ported from the theme (autojobs_date, autojobs_time_ago,
 * autojobs_time_since, autojobs_reading_time).
 */
import { t, type Lang } from '../data/i18n';

const MONTHS_AR = [
  'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو',
  'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر',
];
const MONTHS_EN = [
  'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
  'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec',
];

const DAY_MS = 86_400_000;
const HOUR_S = 3600;
const DAY_S = 86_400;

export function toDate(value: Date | string | number): Date {
  if (value instanceof Date) return value;
  if (typeof value === 'number') return new Date(value);
  // "YYYY-MM-DD" is parsed as UTC midnight by JS; treat date-only strings as
  // local dates so expiry comparisons behave like PHP's strtotime().
  if (/^\d{4}-\d{2}-\d{2}$/.test(value)) {
    const [y, m, d] = value.split('-').map(Number);
    return new Date(y, m - 1, d);
  }
  return new Date(value);
}

/** Numeric date in the active language — mirrors autojobs_date(). */
export function fmtDate(value: Date | string | number | null | undefined, lang: Lang): string {
  if (!value) return '';
  const date = toDate(value);
  if (Number.isNaN(date.getTime())) return '';
  const day = date.getDate();
  const year = date.getFullYear();
  if (lang === 'ar') {
    return `${day} ${MONTHS_AR[date.getMonth()]} ${year}`;
  }
  return `${MONTHS_EN[date.getMonth()]} ${day}, ${year}`;
}

/** Relative "time ago" — mirrors autojobs_time_ago(). */
export function timeAgo(value: Date | string | number, lang: Lang, now: Date = new Date()): string {
  const time = toDate(value).getTime();
  const diff = Math.max(0, Math.floor((now.getTime() - time) / 1000));

  if (diff < HOUR_S) {
    const minutes = Math.max(1, Math.floor(diff / 60));
    return lang === 'ar' ? `${minutes} دقيقة` : minutes === 1 ? '1 minute' : `${minutes} minutes`;
  }
  if (diff < DAY_S) {
    const hours = Math.max(1, Math.floor(diff / HOUR_S));
    return lang === 'ar' ? `${hours} ساعة` : hours === 1 ? '1 hour' : `${hours} hours`;
  }
  if (diff < 30 * DAY_S) {
    const days = Math.max(1, Math.floor(diff / DAY_S));
    return lang === 'ar' ? `${days} يوم` : days === 1 ? '1 day' : `${days} days`;
  }
  return fmtDate(time, lang);
}

/** Elapsed time for the "last update" badge — mirrors autojobs_time_since(). */
export function timeSince(timestamp: number, lang: Lang, now: Date = new Date()): string {
  const diff = Math.floor((now.getTime() - timestamp) / 1000);

  if (diff < 90) return t('time_now', lang);
  if (diff < HOUR_S) {
    const mins = Math.max(1, Math.floor(diff / 60));
    return lang === 'ar' ? `منذ ${mins} دقيقة` : `${mins} min ago`;
  }
  if (diff < DAY_S) {
    const hours = Math.max(1, Math.floor(diff / HOUR_S));
    return lang === 'ar' ? `منذ ${hours} ساعة` : `${hours} hours ago`;
  }
  const days = Math.max(1, Math.floor(diff / DAY_S));
  return lang === 'ar' ? `منذ ${days} يوم` : `${days} days ago`;
}

/** Reading time — mirrors autojobs_reading_time(). */
export function readingTime(content: string, lang: Lang): string {
  const text = content.replace(/<[^>]*>/g, ' ');
  const words = text.split(/\s+/).filter(Boolean).length;
  const effective = words > 0 ? words : Math.floor(text.length / 6);
  const minutes = Math.max(1, Math.ceil(effective / 200));
  const template = t('reading_time', lang);
  return template.replace('%s', String(minutes));
}

/** Trim to N words with an ellipsis — mirrors wp_trim_words(). */
export function trimWords(content: string, count: number): string {
  const text = content.replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim();
  const words = text.split(' ');
  if (words.length <= count) return text;
  return words.slice(0, count).join(' ') + '…';
}

/**
 * Expiry check — mirrors autojobs_job_is_expired(): a job is expired when its
 * expiry date is before today.
 */
export function isExpired(expiry: string | null | undefined, now: Date = new Date()): boolean {
  if (!expiry) return false;
  const expiryDate = toDate(expiry);
  if (Number.isNaN(expiryDate.getTime())) return false;
  const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
  return expiryDate.getTime() < today.getTime();
}

/** Whether a job should be listed at all — mirrors autojobs_live_expiry_meta_query(). */
export function isLive(expiry: string | null | undefined, now: Date = new Date()): boolean {
  if (!expiry) return true;
  const expiryDate = toDate(expiry);
  if (Number.isNaN(expiryDate.getTime())) return true;
  const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
  return expiryDate.getTime() >= today.getTime();
}

/** Build a date N days before/after now (used for demo publish dates). */
export function daysAgo(days: number, now: Date = new Date()): Date {
  return new Date(now.getTime() - days * DAY_MS);
}

export function daysFromNow(days: number, now: Date = new Date()): Date {
  return new Date(now.getTime() + days * DAY_MS);
}

/** ISO date (YYYY-MM-DD) for JSON-LD / meta. */
export function isoDate(value: Date | string | number): string {
  return toDate(value).toISOString().slice(0, 10);
}

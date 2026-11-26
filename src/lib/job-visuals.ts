/**
 * Symbolic job visuals — ported from inc/job-visuals.php:
 * category-aware icon key, gradient avatar tile and 1200×630 cover SVG.
 */
import type { Lang } from '../data/i18n';
import { t } from '../data/i18n';
import { siteName } from '../data/site';
import { termName } from '../data/terms';
import { jobCompany, type Job } from './jobs';

interface IconEntry {
  path: string;
  colors: [string, string, string];
}

const library: Record<string, IconEntry> = {
  briefcase: {
    path: '<rect x="2.6" y="7" width="18.8" height="13" rx="2.6"/><path d="M8.6 7V5.6A2.6 2.6 0 0 1 11.2 3h1.6a2.6 2.6 0 0 1 2.6 2.6V7"/><path d="M2.6 12.6h18.8"/><path d="M10.2 12.6v2.2h3.6v-2.2"/>',
    colors: ['#312e81', '#4f46e5', '#7c3aed'],
  },
  code: {
    path: '<path d="m8.4 8-4.2 4 4.2 4"/><path d="m15.6 8 4.2 4-4.2 4"/><path d="M13.6 5.4 10.4 18.6"/>',
    colors: ['#0f172a', '#4338ca', '#7c3aed'],
  },
  gear: {
    path: '<circle cx="12" cy="12" r="3.3"/><path d="M12 2.6v2.4M12 19v2.4M4.6 4.6l1.7 1.7M17.7 17.7l1.7 1.7M2.6 12h2.4M19 12h2.4M4.6 19.4l1.7-1.7M17.7 6.3l1.7-1.7"/>',
    colors: ['#0f766e', '#0891b2', '#1d4ed8'],
  },
  calculator: {
    path: '<rect x="4.6" y="2.8" width="14.8" height="18.4" rx="2.4"/><path d="M8.2 7.2h7.6"/><path d="M8.8 11.6h.01M12 11.6h.01M15.2 11.6h.01M8.8 15.4h.01M12 15.4h.01M15.2 15.4h.01M8.8 19.2h.01M12 19.2h.01M15.2 19.2h.01"/>',
    colors: ['#14532d', '#15803d', '#0d9488'],
  },
  megaphone: {
    path: '<path d="M3.6 10.4v3.2A1.6 1.6 0 0 0 5.2 15.2h1.9l6.9 4.2V5.1L7.1 9.3H5.2a1.6 1.6 0 0 0-1.6 1.1Z"/><path d="M17.6 8.9a4.2 4.2 0 0 1 0 6.2"/><path d="M20.2 6.6a7.6 7.6 0 0 1 0 10.8"/>',
    colors: ['#7c2d12', '#ea580c', '#db2777'],
  },
  palette: {
    path: '<path d="M12 3.2a8.8 8.8 0 0 0 0 17.6c1.3 0 2-.9 2-1.9 0-.5-.2-.9-.5-1.3-.3-.3-.5-.7-.5-1.2 0-1 .9-1.8 1.9-1.8h1.4a4.3 4.3 0 0 0 4.3-4.3c0-3.9-3.9-7.1-8.6-7.1Z"/><circle cx="7.8" cy="10.2" r="1.1"/><circle cx="12" cy="7.4" r="1.1"/><circle cx="16.2" cy="10.2" r="1.1"/>',
    colors: ['#4c1d95', '#9333ea', '#db2777'],
  },
  graduation: {
    path: '<path d="M2.6 8.6 12 4l9.4 4.6L12 13.2Z"/><path d="M6.6 10.9v4.7c0 1.4 2.4 2.6 5.4 2.6s5.4-1.2 5.4-2.6v-4.7"/><path d="M21.4 8.6v6.2"/>',
    colors: ['#1e3a8a', '#2563eb', '#0891b2'],
  },
  health: {
    path: '<path d="M12 20.4S4.4 15.8 4.4 11.1A4.4 4.4 0 0 1 12 8a4.4 4.4 0 0 1 7.6 3.1c0 4.7-7.6 9.3-7.6 9.3Z"/><path d="M12 10.6v4M10 12.6h4"/>',
    colors: ['#831843', '#be123c', '#f43f5e'],
  },
  globe: {
    path: '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a14.5 14.5 0 0 1 0 18 14.5 14.5 0 0 1 0-18Z"/>',
    colors: ['#0c4a6e', '#0284c7', '#6366f1'],
  },
  clipboard: {
    path: '<rect x="5" y="4.4" width="14" height="16.8" rx="2.3"/><path d="M9 4.4V3.2h6v1.2"/><path d="M9 10h6M9 13.6h6M9 17.2h3.4"/>',
    colors: ['#374151', '#4f46e5', '#7c3aed'],
  },
  landmark: {
    path: '<path d="M12 3 3 8.2v1.4h18V8.2Z"/><path d="M5.2 9.6v9.2M9.7 9.6v9.2M14.3 9.6v9.2M18.8 9.6v9.2"/><path d="M3 20.6h18"/>',
    colors: ['#422006', '#b45309', '#a16207'],
  },
};

const CATEGORY_ICON_MAP: Record<string, string> = {
  'it-software': 'code',
  engineering: 'gear',
  'accounting-finance': 'calculator',
  'sales-marketing': 'megaphone',
  'design-creative': 'palette',
  'education-training': 'graduation',
  healthcare: 'health',
  'remote-work': 'globe',
  'admin-secretarial': 'clipboard',
  'government-jobs': 'landmark',
};

const TITLE_RULES: Array<[string, RegExp]> = [
  ['code', /\b(developer|programmer|software|engineer(ing)? (backend|frontend|web)|php|laravel|symfony|react|vue|angular|node|python|java|\.net|devops|sre|qa|tester|data (analyst|scientist|engineer)|machine learning|wordpress|full.?stack|frontend|backend)\b|مبرمج|مطور|ديفوبس|مهندس برمجيات|محلل بيانات|عالم بيانات|قواعد بيانات|واجهات|تطبيقات/iu],
  ['gear', /\b(civil|mechanical|electrical|industrial|site engineer|maintenance|technician|hse|safety)\b|مهندس مدني|مهندس ميكانيكا|مهندس كهرباء|مهندس صناعي|فني صيانة|سلامة/iu],
  ['calculator', /\b(accountant|accounting|finance|financial|auditor|audit|bookkeep|tax|payroll|treasury)\b|محاسب|محاسبة|مالية|محلل مالي|مراجع|تدقيق|ضرائب|رواتب/iu],
  ['megaphone', /\b(sales|marketing|business development|account manager|seo|social media|brand|growth|content|copywriter|ecommerce)\b|مبيعات|تسويق|مندوب|تطوير أعمال|سوشيال|محتوى|كتابة إعلانية|علامة تجارية/iu],
  ['palette', /\b(designer|design|ux|ui|graphic|motion|illustrator|art director|video editor|photographer)\b|مصمم|تصميم|جرافيك|واجهة المستخدم|مونتاج|فيديو|رسام/iu],
  ['graduation', /\b(teacher|tutor|instructor|lecturer|trainer|education|academic|professor)\b|مدرس|معلم|مدرب|أستاذ|تعليم|محاضر/iu],
  ['health', /\b(nurse|doctor|physician|pharmacist|dentist|therapist|medical|clinical|radiolog)\b|ممرض|ممرضة|طبيب|صيدلي|أسنان|علاج|طبي|مستشفى/iu],
  ['clipboard', /\b(admin|secretary|receptionist|hr|human resources|recruiter|project manager|coordinator|office manager|operations|customer support|call center)\b|سكرتير|إداري|موارد بشرية|توظيف|مدير مشروع|منسق|خدمة عملاء|دعم فني|دعم عملاء|استقبال/iu],
  ['landmark', /\b(government|ministry|municipality|public sector|civil service)\b|حكومي|وزارة|بلدية|قطاع عام/iu],
];

/** Icon key for a job — mirrors autojobs_job_icon_key(). */
export function jobIconKey(job: Job): string {
  let categoryKey = CATEGORY_ICON_MAP[job.category] ?? '';

  // "Remote work" describes where the job is, not what it is, so a specific
  // title keyword wins over the globe icon.
  if (categoryKey && categoryKey !== 'globe') return categoryKey;

  const haystack = `${job.ar.title} ${job.en.title} ${job.ar.company} ${job.en.company}`;

  for (const [key, pattern] of TITLE_RULES) {
    if (pattern.test(haystack)) return key;
  }

  return categoryKey || 'briefcase';
}

export function jobIconColors(key: string): [string, string, string] {
  return (library[key] ?? library.briefcase).colors;
}

export function jobIconPath(key: string): string {
  return (library[key] ?? library.briefcase).path;
}

function escapeXml(value: string): string {
  return value
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&apos;');
}

/** Symbolic avatar tile — mirrors autojobs_job_avatar(). */
export function jobAvatarHtml(job: Job, size = 52): string {
  const key = jobIconKey(job);
  const [c0, c1, c2] = jobIconColors(key);
  const px = Math.max(24, size);
  const style = `width:${px}px;height:${px}px;background:linear-gradient(135deg,${c0} 0%,${c1} 55%,${c2} 100%)`;
  return (
    `<span class="autojobs-job-avatar" style="${style}">` +
    `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${jobIconPath(key)}</svg>` +
    '</span>'
  );
}

/** Split a string into centred SVG lines — mirrors autojobs_visual_wrap(). */
function wrapText(text: string, maxChars: number, maxLines: number): string[] {
  const words = text.trim().split(/\s+/);
  const lines: string[] = [];
  let line = '';
  for (const word of words) {
    const candidate = line ? `${line} ${word}` : word;
    if ([...candidate].length > maxChars && line) {
      lines.push(line);
      line = word;
    } else {
      line = candidate;
    }
    if (lines.length >= maxLines) break;
  }
  if (line && lines.length < maxLines) lines.push(line);
  return lines;
}

let visualIndex = 0;

/**
 * Symbolic 1200×630 cover art — mirrors autojobs_job_visual().
 * Returns inline SVG so no extra files or requests are needed.
 */
export function jobVisualHtml(job: Job, lang: Lang, compact = false): string {
  const key = jobIconKey(job);
  const [c0, c1, c2] = jobIconColors(key);

  let label = termName('job_category', job.category, lang);
  if (!label) label = t('nav_jobs', lang);
  const company = jobCompany(job, lang) || t('company_unknown', lang);

  visualIndex += 1;
  const uid = `ajv-${job.slug}-${visualIndex}`;

  const wrappedLabel = wrapText(label, 34, 1)[0] ?? label;
  const wrappedCompany = wrapText(company, 40, 1)[0] ?? company;

  const foot =
    lang === 'ar' ? `وظائف محدَّثة تلقائيًا — ${siteName('ar')}` : `AUTO-UPDATED JOBS — ${siteName('en')}`;

  const cls = `autojobs-job-visual${compact ? ' autojobs-job-visual--compact' : ''}`;

  return (
    `<svg class="${cls}" viewBox="0 0 1200 630" role="img" aria-label="${escapeXml(`${label} — ${wrappedCompany}`)}" preserveAspectRatio="xMidYMid slice">` +
    '<defs>' +
    `<linearGradient id="${uid}bg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="${c0}"/><stop offset="0.55" stop-color="${c1}"/><stop offset="1" stop-color="${c2}"/></linearGradient>` +
    `<pattern id="${uid}dots" width="36" height="36" patternUnits="userSpaceOnUse"><circle cx="2.4" cy="2.4" r="1.7" fill="#ffffff" opacity="0.14"/></pattern>` +
    '</defs>' +
    `<rect width="1200" height="630" fill="url(#${uid}bg)"/>` +
    `<rect width="1200" height="630" fill="url(#${uid}dots)"/>` +
    '<circle cx="1070" cy="80" r="300" fill="#ffffff" opacity="0.09"/>' +
    '<circle cx="120" cy="620" r="280" fill="#000000" opacity="0.12"/>' +
    '<rect x="42" y="42" width="1116" height="546" rx="30" fill="none" stroke="#ffffff" stroke-opacity="0.16" stroke-width="2"/>' +
    '<rect x="468" y="104" width="264" height="264" rx="70" fill="#ffffff" fill-opacity="0.16" stroke="#ffffff" stroke-opacity="0.3" stroke-width="2"/>' +
    `<g transform="translate(535 171) scale(5.45)" fill="none" stroke="#ffffff" stroke-width="1.55" stroke-linecap="round" stroke-linejoin="round" opacity="0.98">${jobIconPath(key)}</g>` +
    '<g font-family="Cairo, Tajawal, Segoe UI, Tahoma, Arial, sans-serif" text-anchor="middle">' +
    `<text x="600" y="452" font-size="42" font-weight="800" fill="#ffffff">${escapeXml(wrappedLabel)}</text>` +
    `<text x="600" y="500" font-size="23" font-weight="600" fill="#ffffff" opacity="0.82">${escapeXml(wrappedCompany)}</text>` +
    `<text x="600" y="574" font-size="17" font-weight="600" letter-spacing="2.4" fill="#ffffff" opacity="0.62">${escapeXml(foot)}</text>` +
    '</g></svg>'
  );
}

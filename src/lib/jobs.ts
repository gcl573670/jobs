/**
 * Job model — builds on src/data/jobs.json (extracted from the theme's
 * demo dataset) and reproduces the behaviour of the WordPress queries.
 */
import rawJobs from '../data/jobs.json';
import { termName } from '../data/terms';
import { fmtDate, isExpired, isLive, timeAgo, trimWords, daysAgo, daysFromNow } from './dates';
import type { Lang } from '../data/i18n';

interface RawJob {
  slug: string;
  category: string;
  location: string;
  type: string;
  salary: string;
  salaryAr: string;
  apply: string;
  featured?: boolean;
  sourceUrl?: string;
  sourceName?: string;
  ar: RawLangBlock;
  en: RawLangBlock;
}

interface RawLangBlock {
  title: string;
  company: string;
  intro: string;
  tasks: string[];
  requirements: string[];
}

export interface Job {
  slug: string;
  category: string;
  location: string;
  type: string;
  apply: string;
  /** International salary string. */
  salary: string;
  /** Arabic salary string. */
  salaryAr: string;
  featured: boolean;
  sourceUrl: string;
  sourceName: string;
  /** Publish date (import: now − index × 8 h). */
  date: Date;
  /** Expiry (import: now + 120 days). */
  expiry: string;
  ar: RawLangBlock;
  en: RawLangBlock;
}

const BUILD_TIME = new Date();

/**
 * The demo import assigned publish dates at install time (index × 8 h apart)
 * and expiry 120 days out. At build time we reproduce the same shape so the
 * archive ordering and "time ago" labels always look live.
 */
const jobs: Job[] = (rawJobs as RawJob[]).map((raw, index) => ({
  slug: raw.slug,
  category: raw.category,
  location: raw.location,
  type: raw.type,
  apply: raw.apply,
  salary: raw.salary,
  salaryAr: raw.salaryAr,
  featured: typeof raw.featured === 'boolean' ? raw.featured : index < 3,
  sourceUrl: raw.sourceUrl ?? '',
  sourceName: raw.sourceName ?? '',
  date: daysAgo((index * 8) / 24, BUILD_TIME),
  expiry: daysFromNow(120, BUILD_TIME).toISOString().slice(0, 10),
  ar: raw.ar,
  en: raw.en,
}));

export const allJobs: Job[] = jobs;

export function jobLang(job: Job, lang: Lang): RawLangBlock {
  return lang === 'ar' ? job.ar : job.en;
}

export function jobTitle(job: Job, lang: Lang): string {
  return jobLang(job, lang).title;
}

export function jobCompany(job: Job, lang: Lang): string {
  const name = jobLang(job, lang).company;
  return name || '';
}

export function jobSalary(job: Job, lang: Lang): string {
  return lang === 'ar' ? job.salaryAr : job.salary;
}

export function jobUrl(job: Job, lang: Lang): string {
  return lang === 'en' ? `/en/jobs/${job.slug}/` : `/jobs/${job.slug}/`;
}

/** Excerpt shown on cards — mirrors post_excerpt / _job_excerpt_en. */
export function jobExcerpt(job: Job, lang: Lang): string {
  const intro = jobLang(job, lang).intro;
  return trimWords(intro, lang === 'ar' ? 40 : 30);
}

export function jobExpired(job: Job, now: Date = BUILD_TIME): boolean {
  return isExpired(job.expiry, now);
}

export function jobLive(job: Job, now: Date = BUILD_TIME): boolean {
  return isLive(job.expiry, now);
}

/** Localized term name joined like autojobs_job_terms(). */
export function jobTerms(job: Job, taxonomy: 'job_category' | 'job_location' | 'job_type', lang: Lang): string {
  const slug = taxonomy === 'job_category' ? job.category : taxonomy === 'job_location' ? job.location : job.type;
  const name = termName(taxonomy, slug, lang);
  return name;
}

export function jobPostedText(job: Job, lang: Lang): string {
  return timeAgo(job.date, lang);
}

export function jobDateText(job: Job, lang: Lang): string {
  return fmtDate(job.date, lang);
}

/** Jobs matching the live expiry meta query, newest first. */
export function liveJobs(now: Date = BUILD_TIME): Job[] {
  return jobs.filter((job) => jobLive(job, now)).sort((a, b) => b.date.getTime() - a.date.getTime());
}

export function featuredJobs(limit = 3, now: Date = BUILD_TIME): Job[] {
  const featured = liveJobs(now).filter((job) => job.featured);
  const pool = featured.length ? featured : liveJobs(now);
  return pool.slice(0, limit);
}

/** Company strip for the homepage — mirrors the loop in front-page.php. */
export function topCompanies(limit = 8): Array<{ name: string; nameEn: string; count: number }> {
  const counts = new Map<string, { name: string; nameEn: string; count: number }>();
  for (const job of liveJobs()) {
    const name = job.ar.company?.trim();
    if (!name) continue;
    const key = name.toLowerCase();
    const entry = counts.get(key) ?? { name, nameEn: job.en.company || name, count: 0 };
    entry.count += 1;
    counts.set(key, entry);
  }
  return [...counts.values()].sort((a, b) => b.count - a.count).slice(0, limit);
}

/** Related jobs — same-category jobs first, then the rest (autojobs_related_jobs). */
export function relatedJobs(job: Job, limit = 3, now: Date = BUILD_TIME): Job[] {
  const pool = liveJobs(now);
  const same = pool.filter((item) => item.slug !== job.slug && item.category === job.category);
  const rest = pool.filter((item) => item.slug !== job.slug && item.category !== job.category);
  return [...same, ...rest].slice(0, limit);
}

export interface JobFilters {
  keyword?: string;
  job_category?: string;
  job_location?: string;
  job_type?: string;
}

/** Client-side filter — mirrors autojobs_filter_jobs() (AND across taxonomies). */
export function filterJobs(filters: JobFilters, now: Date = BUILD_TIME): Job[] {
  const keyword = (filters.keyword ?? '').trim().toLowerCase();
  return liveJobs(now).filter((job) => {
    if (filters.job_category && job.category !== filters.job_category) return false;
    if (filters.job_location && job.location !== filters.job_location) return false;
    if (filters.job_type && job.type !== filters.job_type) return false;
    if (keyword) {
      const haystack = [
        job.ar.title, job.en.title, job.ar.company, job.en.company,
        job.ar.intro, job.en.intro, job.category, job.location, job.type,
      ].join(' ').toLowerCase();
      if (!haystack.includes(keyword)) return false;
    }
    return true;
  });
}

/**
 * Job body HTML — ported from autojobs_demo_job_body().
 */
const BODY_LABELS: Record<Lang, Record<string, string>> = {
  ar: {
    summary: 'ملخص الوظيفة',
    role: 'المسمى الوظيفي',
    field: 'التخصص',
    place: 'مقر العمل',
    type: 'نوع الدوام',
    salary: 'الراتب',
    tasks: 'المسؤوليات الرئيسية',
    requirements: 'المؤهلات والمتطلبات',
    apply: 'طريقة التقديم',
    apply_text:
      'للتقديم على هذه الوظيفة، استخدم زر «التقديم على الوظيفة» في نهاية الصفحة. يُفضّل إرفاق سيرة ذاتية محدّثة بصيغة PDF.',
    unknown: 'غير محدد',
  },
  en: {
    summary: 'Job Summary',
    role: 'Role',
    field: 'Category',
    place: 'Location',
    type: 'Employment type',
    salary: 'Salary',
    tasks: 'Key responsibilities',
    requirements: 'Requirements',
    apply: 'How to apply',
    apply_text:
      'Use the “Apply for this job” button at the end of this page. Please attach an up-to-date PDF CV.',
    unknown: 'Not specified',
  },
};

const esc = (value: string): string =>
  value
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');

export function jobBody(job: Job, lang: Lang): string {
  const data = jobLang(job, lang);
  const labels = BODY_LABELS[lang];

  const category = termName('job_category', job.category, lang) || labels.unknown;
  const location = termName('job_location', job.location, lang) || labels.unknown;
  const type = termName('job_type', job.type, lang) || labels.unknown;
  const salary = lang === 'ar' ? job.salaryAr : job.salary;

  let html = `<p>${esc(data.intro)}</p>`;
  html += `<h2>${esc(labels.summary)}</h2><ul class="autojobs-job-facts">`;
  html += `<li><strong>${esc(labels.role)}:</strong> ${esc(data.title)}</li>`;
  html += `<li><strong>${esc(labels.field)}:</strong> ${esc(category)}</li>`;
  html += `<li><strong>${esc(labels.place)}:</strong> ${esc(location)}</li>`;
  html += `<li><strong>${esc(labels.type)}:</strong> ${esc(type)}</li>`;
  html += `<li><strong>${esc(labels.salary)}:</strong> ${esc(salary)}</li>`;
  html += '</ul>';

  html += `<h2>${esc(labels.tasks)}</h2><ul>`;
  for (const task of data.tasks) html += `<li>${esc(task)}</li>`;
  html += '</ul>';

  html += `<h2>${esc(labels.requirements)}</h2><ul>`;
  for (const requirement of data.requirements) html += `<li>${esc(requirement)}</li>`;
  html += '</ul>';

  html += `<h2>${esc(labels.apply)}</h2>`;
  html += `<p>${esc(labels.apply_text)}</p>`;

  return html;
}

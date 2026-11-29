/**
 * Aggregator snapshot — build-time view of the public API data.
 *
 * The static site cannot query D1 at request time, so `npm run sync:data`
 * (scripts/sync-data.mjs) pulls /api/* into src/data/aggregator/*.json and the
 * Astro pages import them here. With an empty snapshot every list below is []
 * and the pages render honest empty states — never fake listings.
 *
 * Types mirror functions/api/_lib.js → toPublicRecord() exactly.
 */
import generatedRaw from './aggregator/generated.json';
import jobsRaw from './aggregator/jobs.json';
import scholarshipsRaw from './aggregator/scholarships.json';
import trainingRaw from './aggregator/training.json';
import newsRaw from './aggregator/news.json';
import metaRaw from './aggregator/meta.json';
import countriesRaw from './aggregator/countries.json';

export type ContentKind = 'job' | 'remote_job' | 'government_job' | 'scholarship' | 'training' | 'news';
export type EmploymentType = 'full_time' | 'part_time' | 'contract' | 'internship' | 'volunteer' | 'any';
export type Arrangement = 'remote' | 'hybrid' | 'onsite' | 'unknown';

export interface AggSalary {
  min: number | null;
  max: number | null;
  currency: string | null;
  period: string | null;
  text: string | null;
}

export interface AggSource {
  id: string;
  name: string;
  attribution: string | null;
  license: string | null;
  license_url: string | null;
  home_url: string | null;
}

/** One public API record (see functions/api/_lib.js toPublicRecord). */
export interface AggItem {
  id: string;
  slug: string;
  type: ContentKind;
  title: string;
  title_ar: string | null;
  description: string | null;
  description_ar: string | null;
  company: string | null;
  country: string;
  city: string | null;
  category: string | null;
  employment_type: EmploymentType | null;
  arrangement: Arrangement;
  remote: boolean;
  salary: AggSalary | null;
  published_at: string | null;
  expires_at: string | null;
  status: 'active' | 'expired' | 'hidden';
  language: 'ar' | 'en' | 'other';
  translation_status: 'none' | 'machine' | 'human' | 'na';
  url: string;
  original_url: string;
  application_url: string;
  source: AggSource;
}

export interface AggCountry {
  code: string;
  name_ar: string;
  name_en: string;
  slug: string;
  url: string;
  active_count: number;
  pseudo: boolean;
}

export interface AggCategory {
  slug: string;
  name_ar: string;
  name_en: string;
  content_types: string[];
  active_count: number;
}

interface MetaShape {
  categories: AggCategory[];
  countries: AggCountry[];
  stats: {
    total_active?: number;
    countries?: Record<string, number>;
    types?: Record<string, number>;
    sources?: Array<{ id: string; name: string; type: string; active: number }>;
  };
}

const asArray = <T>(value: unknown): T[] => (Array.isArray(value) ? (value as T[]) : []);

const meta = (metaRaw ?? {}) as Partial<MetaShape>;

export const generated = {
  generated_at: String((generatedRaw as { generated_at?: string })?.generated_at ?? ''),
  base: String((generatedRaw as { base?: string })?.base ?? ''),
  failures: (generatedRaw as { failures?: string[] })?.failures ?? [],
};

/** All active jobs / remote / government listings from the API snapshot. */
export const aggJobs: AggItem[] = asArray<AggItem>(jobsRaw);
export const aggScholarships: AggItem[] = asArray<AggItem>(scholarshipsRaw);
export const aggTraining: AggItem[] = asArray<AggItem>(trainingRaw);
export const aggNews: AggItem[] = asArray<AggItem>(newsRaw);

export const aggCategories: AggCategory[] = asArray<AggCategory>(meta.categories);
// Countries are seeded statically (mirrors migration 0002) so country routes
// always exist; live counts come from the snapshot when available.
export const aggCountries: AggCountry[] = (() => {
  const fromMeta = asArray<AggCountry>(meta.countries);
  if (fromMeta.length) return fromMeta;
  return asArray<AggCountry>(countriesRaw);
})();
export const aggStats = meta.stats ?? { total_active: 0, countries: {}, types: {}, sources: [] };

/** Whether the snapshot is empty (drives honest empty states). */
export const aggEmpty = aggJobs.length + aggScholarships.length + aggTraining.length + aggNews.length === 0;

/* -------------------------------------------------------------------------- */
/* Lookups                                                                     */
/* -------------------------------------------------------------------------- */

export function countryByCode(code: string): AggCountry | null {
  return aggCountries.find((c) => c.code === code) ?? null;
}

export function countryBySlug(slug: string): AggCountry | null {
  return aggCountries.find((c) => c.slug === slug) ?? null;
}

export function categoryBySlug(slug: string | null): AggCategory | null {
  if (!slug) return null;
  return aggCategories.find((c) => c.slug === slug) ?? null;
}

/** Display name for a country in the active language (never invents names). */
export function countryName(code: string, lang: 'ar' | 'en'): string {
  const country = countryByCode(code);
  if (!country) return lang === 'ar' ? 'غير محدد' : 'Unknown';
  return lang === 'ar' ? country.name_ar : country.name_en;
}

export function categoryName(slug: string | null, lang: 'ar' | 'en'): string {
  const category = categoryBySlug(slug);
  if (!category) return '';
  return lang === 'ar' ? category.name_ar : category.name_en;
}

/* -------------------------------------------------------------------------- */
/* Filters + sort + pagination (build-time mirror of /api/jobs)                */
/* -------------------------------------------------------------------------- */

export interface AggFilters {
  /** Content type (jobs pages pin job/remote_job/government_job). */
  type?: ContentKind[];
  country?: string | null;
  category?: string | null;
  remote?: boolean;
  employment?: EmploymentType | null;
  q?: string;
  sort?: 'newest' | 'oldest';
}

export function filterAgg(items: AggItem[], filters: AggFilters = {}): AggItem[] {
  const needle = (filters.q ?? '').trim().toLowerCase();
  const wanted = filters.type;

  const filtered = items.filter((item) => {
    if (wanted && !wanted.includes(item.type)) return false;
    if (filters.country && item.country !== filters.country) return false;
    if (filters.category && item.category !== filters.category) return false;
    if (filters.remote && !item.remote) return false;
    if (filters.employment && item.employment_type !== filters.employment) return false;
    if (item.status !== 'active') return false;
    if (needle) {
      const haystack = [
        item.title, item.title_ar ?? '', item.company ?? '',
        item.description ?? '', item.description_ar ?? '',
        item.city ?? '', item.category ?? '',
      ].join(' ').toLowerCase();
      if (!haystack.includes(needle)) return false;
    }
    return true;
  });

  const dir = filters.sort === 'oldest' ? 1 : -1;
  return filtered.sort((a, b) => {
    const ta = Date.parse(a.published_at ?? '') || 0;
    const tb = Date.parse(b.published_at ?? '') || 0;
    if (ta === tb) return a.slug.localeCompare(b.slug);
    return (ta - tb) * dir;
  });
}

export function paginate<T>(items: T[], page: number, pageSize: number): T[] {
  const safePage = Math.max(1, Math.floor(page) || 1);
  const start = (safePage - 1) * pageSize;
  return items.slice(start, start + pageSize);
}

export function totalPages(total: number, pageSize: number): number {
  return Math.max(1, Math.ceil(total / Math.max(1, pageSize)));
}

/** Pool for a content type (used by counts and sitemap gates). */
export function aggPoolFor(kind: ContentKind): AggItem[] {
  switch (kind) {
    case 'scholarship':
      return aggScholarships;
    case 'training':
      return aggTraining;
    case 'news':
      return aggNews;
    default:
      return aggJobs;
  }
}

/* -------------------------------------------------------------------------- */
/* Sitemap gate — thin/empty pages must not be indexed (spec §12)              */
/* -------------------------------------------------------------------------- */

export const JOB_TYPES: ContentKind[] = ['job', 'remote_job', 'government_job'];

/**
 * A page is indexable only when it has real active content.
 * Used by sitemap.xml.ts and by pages for <meta name="robots" content="noindex">.
 */
export function indexableCountry(slug: string): boolean {
  const country = countryBySlug(slug);
  if (!country || country.pseudo) return false;
  return filterAgg(aggJobs, { type: JOB_TYPES, country: country.code }).length > 0;
}

/** Total active items for a filter — used for counts and indexability gates. */
export function countFor(filters: AggFilters, pool?: AggItem[]): number {
  return filterAgg(pool ?? aggJobs, filters).length;
}

/** Indexable only when the type's pool has active content (no thin pages). */
export function indexableForKinds(kinds: ContentKind[]): boolean {
  return kinds.some((kind) => filterAgg(aggPoolFor(kind), { type: [kind] }).length > 0);
}
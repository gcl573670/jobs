/**
 * Section page builder (Phase 4) — one place that wires the aggregator
 * snapshot into AggView for every route (AR + EN, list + country + type).
 *
 * The snapshot is filterable/sortable/paginated entirely at build time; the
 * client-side main.js filter runs over the rendered cards for instant UX.
 * With an empty snapshot every page renders an honest empty state.
 */
import type { Ctx } from './ctx';
import {
  aggJobs,
  aggNews,
  aggScholarships,
  aggTraining,
  aggCountries,
  countryBySlug,
  filterAgg,
  JOB_TYPES,
  type AggItem,
  type ContentKind,
} from '../data/aggregator';

export interface SectionSpec {
  /** Route key — used for titles/breadcrumbs. */
  key: 'jobs' | 'remote' | 'government' | 'scholarships' | 'training' | 'news';
  /** i18n title + description keys. */
  titleKey: string;
  textKey: string;
  /** Content types included. */
  types: ContentKind[];
  /** Canonical path (AR form). */
  path: string;
  /** Default fixed filters (remote/government). */
  fixed?: { remote?: boolean };
  showCategory: boolean;
  showCountry: boolean;
}

export const SECTIONS: Record<SectionSpec['key'], SectionSpec> = {
  jobs: { key: 'jobs', titleKey: 'job_archive_title', textKey: 'job_archive_text', types: JOB_TYPES, path: '/jobs/', showCategory: true, showCountry: true },
  remote: { key: 'remote', titleKey: 'remote_title', textKey: 'remote_text', types: JOB_TYPES, path: '/jobs/remote/', fixed: { remote: true }, showCategory: true, showCountry: true },
  government: { key: 'government', titleKey: 'government_title', textKey: 'government_text', types: ['government_job'], path: '/jobs/government/', showCategory: false, showCountry: true },
  scholarships: { key: 'scholarships', titleKey: 'scholarships_title', textKey: 'scholarships_text', types: ['scholarship'], path: '/scholarships/', showCategory: false, showCountry: true },
  training: { key: 'training', titleKey: 'training_title', textKey: 'training_text', types: ['training'], path: '/training/', showCategory: false, showCountry: true },
  news: { key: 'news', titleKey: 'news_title', textKey: 'news_text', types: ['news'], path: '/news/', showCategory: false, showCountry: false },
};

/** Pool for a section (jobs sections share the jobs snapshot). */
function poolFor(spec: SectionSpec): AggItem[] {
  if (spec.types.includes('scholarship')) return aggScholarships;
  if (spec.types.includes('training')) return aggTraining;
  if (spec.types.includes('news')) return aggNews;
  return aggJobs;
}

export interface SectionResult {
  title: string;
  description: string;
  items: AggItem[];
  selected: { country?: string; category?: string };
  pinnedType?: string;
  showCategory: boolean;
  showCountry: boolean;
  showFilter: boolean;
  emptyVariant: 'generic' | 'country' | 'filters';
}

export function buildSection(
  ctx: Ctx,
  spec: SectionSpec,
  opts: { countrySlug?: string; keyword?: string } = {},
): SectionResult {
  const title = ctx.t(spec.titleKey);
  const description = ctx.t(spec.textKey);
  const pool = poolFor(spec);

  const selected: { country?: string; category?: string } = {};
  let country = null as ReturnType<typeof countryBySlug>;

  if (opts.countrySlug) {
    country = countryBySlug(opts.countrySlug);
    if (country) selected.country = country.code;
  }

  const items = filterAgg(pool, {
    type: spec.types,
    country: selected.country ?? null,
    remote: spec.fixed?.remote,
    q: opts.keyword,
  });

  const hasFilters = Boolean(opts.keyword || selected.country);
  const emptyVariant: SectionResult['emptyVariant'] = opts.countrySlug
    ? 'country'
    : hasFilters
      ? 'filters'
      : 'generic';

  return {
    title,
    description,
    items,
    selected,
    pinnedType: spec.types.length === 1 ? spec.types[0] : undefined,
    showCategory: spec.showCategory,
    showCountry: spec.showCountry,
    showFilter: spec.key !== 'news',
    emptyVariant,
  };
}

/** Country slug → list of section pages (for getStaticPaths). */
export function countryRoutes(): Array<{ params: { country: string } }> {
  return aggCountries
    .filter((c) => !c.pseudo)
    .map((c) => ({ params: { country: c.slug } }));
}
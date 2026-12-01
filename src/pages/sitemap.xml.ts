/**
 * /sitemap.xml — every indexable Arabic URL (search pages and the 404 are
 * excluded; empty/thin aggregator pages are excluded too).
 */
import type { APIRoute } from 'astro';
import { allJobs } from '../lib/jobs';
import { allArticles, blogTerms } from '../lib/articles';
import { jobCategories, jobLocations, jobTypes } from '../data/terms';
import { legalMap, type LegalKey } from '../data/site';
import { SECTIONS } from '../lib/agg-pages';
import { aggCountries, filterAgg, aggJobs, JOB_TYPES, indexableForKinds } from '../data/aggregator';

const escapeXml = (value: string): string =>
  value.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

export const GET: APIRoute = () => {
  const site = import.meta.env.SITE;

  const paths: string[] = ['/', '/jobs/', '/blog/'];

  for (const job of allJobs) paths.push(`/jobs/${job.slug}/`);
  for (const term of jobCategories) paths.push(`/job-category/${term.slug}/`);
  for (const term of jobLocations) paths.push(`/job-location/${term.slug}/`);
  for (const term of jobTypes) paths.push(`/job-type/${term.slug}/`);
  for (const article of allArticles) paths.push(`/blog/${article.slug}/`);
  for (const term of blogTerms) paths.push(`/category/${term.slug}/`);
  for (const key of Object.keys(legalMap) as LegalKey[]) {
    paths.push(`/${legalMap[key].ar}/`);
  }

  // Aggregator section pages — only index a section when it has real content
  // (thin/empty pages are excluded, spec §12).
  for (const spec of Object.values(SECTIONS)) {
    if (spec.key === 'jobs') continue; // /jobs/ already in the base list
    if (indexableForKinds(spec.types)) paths.push(spec.path);
  }

  // Country pages — only when the country has verified listings.
  for (const country of aggCountries) {
    if (country.pseudo) continue;
    if (filterAgg(aggJobs, { type: JOB_TYPES, country: country.code }).length > 0) {
      paths.push(`/jobs/${country.slug}/`);
    }
  }

  // NOTE: /search/ is intentionally excluded (noindex).

  const urls: string[] = [];

  for (const path of paths) {
    const priority = path === '/' ? '1.0' : '0.7';

    urls.push(
      `<url><loc>${escapeXml(new URL(path, site).toString())}</loc><changefreq>daily</changefreq><priority>${priority}</priority></url>`,
    );
  }

  const xml = `<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n${urls.join('\n')}\n</urlset>\n`;

  return new Response(xml, {
    headers: { 'Content-Type': 'application/xml; charset=utf-8' },
  });
};
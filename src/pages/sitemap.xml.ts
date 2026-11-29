/**
 * /sitemap.xml — every indexable URL in both languages (search pages and
 * the 404 are excluded).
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

  /** [arabic canonical path, served english path] */
  const pairs: Array<[string, string]> = [['/', '/en/'], ['/jobs/', '/en/jobs/'], ['/blog/', '/en/blog/']];

  for (const job of allJobs) pairs.push([`/jobs/${job.slug}/`, `/en/jobs/${job.slug}/`]);
  for (const term of jobCategories) pairs.push([`/job-category/${term.slug}/`, `/en/job-category/${term.slug}/`]);
  for (const term of jobLocations) pairs.push([`/job-location/${term.slug}/`, `/en/job-location/${term.slug}/`]);
  for (const term of jobTypes) pairs.push([`/job-type/${term.slug}/`, `/en/job-type/${term.slug}/`]);
  for (const article of allArticles) pairs.push([`/blog/${article.slug}/`, `/en/blog/${article.slug}/`]);
  for (const term of blogTerms) pairs.push([`/category/${term.slug}/`, `/en/category/${term.slug}/`]);
  for (const key of Object.keys(legalMap) as LegalKey[]) {
    pairs.push([`/${legalMap[key].ar}/`, `/en/${legalMap[key].en}/`]);
  }

  // Aggregator section pages — only index a section when it has real content
  // (thin/empty pages are excluded, spec §12).
  for (const spec of Object.values(SECTIONS)) {
    if (spec.key === 'jobs') continue; // /jobs/ already in the base pairs
    if (indexableForKinds(spec.types)) pairs.push([spec.path, `/en${spec.path}`]);
  }

  // Country pages — only when the country has verified listings.
  for (const country of aggCountries) {
    if (country.pseudo) continue;
    if (filterAgg(aggJobs, { type: JOB_TYPES, country: country.code }).length > 0) {
      pairs.push([`/jobs/${country.slug}/`, `/en/jobs/${country.slug}/`]);
    }
  }

  // NOTE: /search/ and /en/search/ are intentionally excluded (noindex).

  const urls: string[] = [];

  for (const [arPath, enPath] of pairs) {
    const priority = arPath === '/' ? '1.0' : '0.7';

    urls.push(
      `<url><loc>${escapeXml(new URL(arPath, site).toString())}</loc><changefreq>daily</changefreq><priority>${priority}</priority></url>`,
    );
    urls.push(
      `<url><loc>${escapeXml(new URL(enPath, site).toString())}</loc><changefreq>daily</changefreq><priority>${priority}</priority></url>`,
    );
  }

  const xml = `<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n${urls.join('\n')}\n</urlset>\n`;

  return new Response(xml, {
    headers: { 'Content-Type': 'application/xml; charset=utf-8' },
  });
};
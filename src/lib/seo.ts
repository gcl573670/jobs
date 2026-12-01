/**
 * JSON-LD structured data — ported from autojobs_output_schema()
 * in functions.php (Organization, WebSite, JobPosting, BreadcrumbList).
 */
import type { Lang } from '../data/i18n';
import { site, siteName, siteTagline } from '../data/site';
import { termName } from '../data/terms';
import { fmtDate, isExpired, isoDate, toDate } from './dates';
import { jobCompany, jobLang, jobSalary, type Job } from './jobs';
import { articleLang, blogTermName, type Article } from './articles';

const EMPLOYMENT_MAP: Record<string, string> = {
  'full-time': 'FULL_TIME',
  'part-time': 'PART_TIME',
  freelance: 'CONTRACTOR',
  contract: 'CONTRACTOR',
  internship: 'INTERN',
  remote: 'FULL_TIME',
  training: 'INTERN',
};

const COUNTRY_MAP: Record<string, string> = {
  مصر: 'EG', السعودية: 'SA', الإمارات: 'AE', الكويت: 'KW', قطر: 'QA',
  البحرين: 'BH', عمان: 'OM', الأردن: 'JO', المغرب: 'MA', الجزائر: 'DZ',
  تونس: 'TN', العراق: 'IQ', فلسطين: 'PS', لبنان: 'LB', سوريا: 'SY',
  ليبيا: 'LY', السودان: 'SD', اليمن: 'YE',
  Egypt: 'EG', 'Saudi Arabia': 'SA', UAE: 'AE', Kuwait: 'KW', Qatar: 'QA',
  Bahrain: 'BH', Oman: 'OM', Jordan: 'JO', Morocco: 'MA', Algeria: 'DZ',
  Tunisia: 'TN', Iraq: 'IQ', Palestine: 'PS', Lebanon: 'LB', Syria: 'SY',
  Libya: 'LY', Sudan: 'SD', Yemen: 'YE',
};

const CURRENCIES: Record<string, string> = {
  'ريال عماني': 'OMR', 'ريال قطري': 'QAR', 'درهم مغربي': 'MAD', 'دينار أردني': 'JOD',
  'دينار تونسي': 'TND', 'دينار كويتي': 'KWD', جنيه: 'EGP', ريال: 'SAR', درهم: 'AED',
  دينار: 'KWD', دولار: 'USD', يورو: 'EUR',
  EGP: 'EGP', SAR: 'SAR', AED: 'AED', KWD: 'KWD', QAR: 'QAR', OMR: 'OMR',
  BHD: 'BHD', MAD: 'MAD', TND: 'TND', JOD: 'JOD', USD: 'USD', EUR: 'EUR',
};

export interface BreadcrumbItem {
  name: string;
  url?: string;
}

function graphOf(items: unknown[]): string {
  return JSON.stringify({ '@context': 'https://schema.org', '@graph': items }, null, 0);
}

function scriptLd(items: unknown[]): string {
  return `<script type="application/ld+json">${graphOf(items)}</script>`;
}

/** Organization + WebSite graph (front page and every page header). */
export function siteGraph(lang: Lang, homeUrl: string): string {
  const items: unknown[] = [
    {
      '@type': 'Organization',
      '@id': `${homeUrl}#organization`,
      name: siteName(lang),
      url: homeUrl,
      logo: `${homeUrl}assets/images/hero-bg.jpg`,
      description: siteTagline(lang),
    },
    {
      '@type': 'WebSite',
      '@id': `${homeUrl}#website`,
      url: homeUrl,
      name: siteName(lang),
      description: siteTagline(lang),
      inLanguage: lang,
      publisher: { '@id': `${homeUrl}#organization` },
      potentialAction: {
        '@type': 'SearchAction',
        target: { '@type': 'EntryPoint', urlTemplate: `${homeUrl}search/?q={search_term_string}` },
        'query-input': 'required name=search_term_string',
      },
    },
  ];
  return scriptLd(items);
}

/** BreadcrumbList graph. */
export function breadcrumbGraph(items: BreadcrumbItem[]): string {
  const elements = items.map((item, index) => ({
    '@type': 'ListItem',
    position: index + 1,
    name: item.name,
    ...(item.url ? { item: item.url } : {}),
  }));
  return scriptLd([{ '@type': 'BreadcrumbList', itemListElement: elements }]);
}

/** BlogPosting + BreadcrumbList graph for a single blog post. */
export function blogGraph(
  article: Article,
  lang: Lang,
  permalink: string,
  homeUrl: string,
): string {
  const data = articleLang(article, lang);
  const catName = blogTermName(article.category, lang);
  const catUrl = `${homeUrl}category/${article.category}/`;
  const imageUrl = new URL(article.image, homeUrl).toString();

  const blogPosting: Record<string, unknown> = {
    '@type': 'BlogPosting',
    '@id': `${permalink}#blogposting`,
    headline: data.title,
    description: data.excerpt,
    image: imageUrl,
    datePublished: isoDate(article.date),
    dateModified: isoDate(article.date),
    inLanguage: lang,
    mainEntityOfPage: { '@type': 'WebPage', '@id': permalink },
    articleSection: catName,
    author: { '@type': 'Organization', name: siteName(lang), url: homeUrl },
    publisher: { '@id': `${homeUrl}#organization` },
  };

  const breadcrumbs: Record<string, unknown> = {
    '@type': 'BreadcrumbList',
    itemListElement: [
      { '@type': 'ListItem', position: 1, name: siteName(lang), item: homeUrl },
      { '@type': 'ListItem', position: 2, name: 'المدونة', item: `${homeUrl}blog/` },
      { '@type': 'ListItem', position: 3, name: catName, item: catUrl },
      { '@type': 'ListItem', position: 4, name: data.title },
    ],
  };

  return scriptLd([blogPosting, breadcrumbs]);
}

/** JobPosting graph for a single job view. */
export function jobGraph(job: Job, lang: Lang, permalink: string, homeUrl: string): string | null {
  if (isExpired(job.expiry)) return null;

  const data = jobLang(job, lang);
  const location = termName('job_location', job.location, lang);
  const isRemote =
    location.includes('عن بعد') || location.toLowerCase().includes('remote');

  let description = (lang === 'en' && job.en.intro) || data.intro;
  description = description.replace(/\s+/g, ' ').trim();

  const jobPosting: Record<string, unknown> = {
    '@type': 'JobPosting',
    '@id': `${permalink}#jobposting`,
    title: data.title,
    identifier: { '@type': 'PropertyValue', name: siteName(lang), value: job.slug },
    description,
    datePosted: isoDate(job.date),
    employmentType: EMPLOYMENT_MAP[job.type] ?? 'FULL_TIME',
    hiringOrganization: {
      '@type': 'Organization',
      name: jobCompany(job, lang) || siteName(lang),
    },
    url: permalink,
    inLanguage: lang,
    validThrough: job.expiry,
  };

  const salaryRaw = String(jobSalary(job, lang) || '').trim();
  const salaryMatch = salaryRaw.match(/\d[\d.,]*/);
  if (salaryMatch) {
    const salaryNum = Number(salaryMatch[0].replace(/,/g, ''));
    if (salaryNum > 0) {
      let currency = 'USD';
      for (const [needle, code] of Object.entries(CURRENCIES)) {
        if (salaryRaw.toLowerCase().includes(needle.toLowerCase())) {
          currency = code;
          break;
        }
      }
      jobPosting.baseSalary = {
        '@type': 'MonetaryAmount',
        currency,
        value: { '@type': 'QuantitativeValue', value: salaryNum, unitText: 'MONTH' },
      };
    }
  }

  if (isRemote) {
    jobPosting.jobLocationType = 'TELECOMMUTE';
    jobPosting.applicantLocationRequirements = {
      '@type': 'Country',
      name: lang === 'ar' ? 'العالم العربي' : 'MENA region',
    };
  } else {
    let country = 'SA';
    for (const [name, code] of Object.entries(COUNTRY_MAP)) {
      if (location.includes(name)) {
        country = code;
        break;
      }
    }
    jobPosting.jobLocation = {
      '@type': 'Place',
      address: {
        '@type': 'PostalAddress',
        addressLocality: location || (lang === 'ar' ? 'غير محدد' : 'Not specified'),
        addressCountry: country,
      },
    };
  }

  return scriptLd([jobPosting]);
}

/** Pretty absolute URL for the current deployment. */
export function absUrl(path: string): string {
  return new URL(path, site ? import.meta.env.SITE : 'https://example.pages.dev').toString();
}

export { fmtDate, toDate };

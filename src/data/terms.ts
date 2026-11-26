/**
 * Bilingual taxonomy terms — ported 1:1 from
 * inc/cpt-taxonomies.php → autojobs_default_terms().
 */

export interface Term {
  slug: string;
  ar: string;
  en: string;
}

export const jobCategories: Term[] = [
  { slug: 'government-jobs', ar: 'وظائف حكومية', en: 'Government Jobs' },
  { slug: 'it-software', ar: 'برمجة وتقنية', en: 'IT & Software' },
  { slug: 'engineering', ar: 'هندسة', en: 'Engineering' },
  { slug: 'accounting-finance', ar: 'محاسبة ومالية', en: 'Accounting & Finance' },
  { slug: 'sales-marketing', ar: 'مبيعات وتسويق', en: 'Sales & Marketing' },
  { slug: 'design-creative', ar: 'تصميم وإبداع', en: 'Design & Creative' },
  { slug: 'education-training', ar: 'تعليم وتدريب', en: 'Education & Training' },
  { slug: 'healthcare', ar: 'صحة وطب', en: 'Healthcare' },
  { slug: 'remote-work', ar: 'عمل عن بعد', en: 'Remote Work' },
  { slug: 'admin-secretarial', ar: 'إدارة وسكرتارية', en: 'Admin & Secretarial' },
  { slug: 'hospitality-tourism', ar: 'الضيافة والسياحة', en: 'Hospitality & Tourism' },
  { slug: 'transport-logistics', ar: 'النقل واللوجستيات', en: 'Transport & Logistics' },
];

export const jobLocations: Term[] = [
  { slug: 'egypt', ar: 'مصر', en: 'Egypt' },
  { slug: 'saudi-arabia', ar: 'السعودية', en: 'Saudi Arabia' },
  { slug: 'uae', ar: 'الإمارات', en: 'UAE' },
  { slug: 'kuwait', ar: 'الكويت', en: 'Kuwait' },
  { slug: 'qatar', ar: 'قطر', en: 'Qatar' },
  { slug: 'bahrain', ar: 'البحرين', en: 'Bahrain' },
  { slug: 'oman', ar: 'عمان', en: 'Oman' },
  { slug: 'jordan', ar: 'الأردن', en: 'Jordan' },
  { slug: 'morocco', ar: 'المغرب', en: 'Morocco' },
  { slug: 'tunisia', ar: 'تونس', en: 'Tunisia' },
  { slug: 'algeria', ar: 'الجزائر', en: 'Algeria' },
  { slug: 'remote', ar: 'العمل عن بعد', en: 'Remote' },
];

export const jobTypes: Term[] = [
  { slug: 'full-time', ar: 'دوام كامل', en: 'Full-time' },
  { slug: 'part-time', ar: 'دوام جزئي', en: 'Part-time' },
  { slug: 'freelance', ar: 'عمل حر', en: 'Freelance' },
  { slug: 'internship', ar: 'تدريب', en: 'Internship' },
];

export const termLists = {
  job_category: jobCategories,
  job_location: jobLocations,
  job_type: jobTypes,
} as const;

export type TaxonomyKey = keyof typeof termLists;

export function termName(taxonomy: TaxonomyKey, slug: string, lang: 'ar' | 'en'): string {
  const term = termLists[taxonomy].find((item) => item.slug === slug);
  return term ? term[lang] : slug;
}

export function termSlugs(taxonomy: TaxonomyKey): string[] {
  return termLists[taxonomy].map((item) => item.slug);
}

/**
 * Translation adapter — pluggable, no paid API required.
 *
 * Contract (spec §9):
 *  - ORIGINAL text is never modified; translations are stored separately in
 *    `title_ar` / `description_ar` with `translation_status` = machine|human.
 *  - Machine translations are always flagged as machine; they are never
 *    presented as verified Arabic editorial content.
 *  - A future provider (free-tier or paid) can be plugged in by implementing
 *    `TranslationAdapter` — nothing else changes.
 */

export type TranslationStatus = 'none' | 'machine' | 'human' | 'na';

export interface TranslationResult {
  text: string;
  status: Extract<TranslationStatus, 'machine' | 'human'>;
  provider: string;
}

export interface TranslationAdapter {
  readonly id: string;
  /** Return null when no translation is available (caller keeps the original). */
  translate(
    text: string,
    from: 'ar' | 'en' | 'other',
    to: 'ar' | 'en',
  ): Promise<TranslationResult | null>;
}

/** Default adapter: performs no external calls, so nothing is ever invented. */
export class NullTranslationAdapter implements TranslationAdapter {
  readonly id = 'null';

  async translate(): Promise<TranslationResult | null> {
    return null;
  }
}

/**
 * Glossary adapter — a small bilingual job-term dictionary. Fast, free and
 * offline; used for short titles only and always flagged as `machine`.
 */
export class GlossaryTranslationAdapter implements TranslationAdapter {
  readonly id = 'glossary';

  private readonly dict: Record<string, string>;

  constructor(dict: Record<string, string>) {
    this.dict = dict;
  }

  async translate(text: string, from: 'ar' | 'en' | 'other', to: 'ar' | 'en'): Promise<TranslationResult | null> {
    if (from === to) return null;
    const key = text.trim().toLowerCase();
    const hit = this.dict[key];
    if (!hit) return null;
    return { text: hit, status: 'machine', provider: this.id };
  }
}

/** Built-in EN→AR glossary for common job titles (extendable via config). */
export const DEFAULT_GLOSSARY: Record<string, string> = {
  'software engineer': 'مهندس برمجيات',
  'frontend developer': 'مطور واجهات أمامية',
  'backend developer': 'مطور خلفيات',
  'full stack developer': 'مطور برمجيات متكامل',
  'devops engineer': 'مهندس عمليات التطوير',
  'data analyst': 'محلل بيانات',
  'data scientist': 'عالم بيانات',
  'product manager': 'مدير منتجات',
  'project manager': 'مدير مشاريع',
  'accountant': 'محاسب',
  'marketing manager': 'مدير تسويق',
  'sales executive': 'مندوب مبيعات',
  'graphic designer': 'مصمم جرافيك',
  'ux designer': 'مصمم تجربة المستخدم',
  'web designer': 'مصمم مواقع',
  'customer service': 'خدمة عملاء',
  'technical support': 'دعم فني',
  'hr specialist': 'أخصائي موارد بشرية',
  'recruiter': 'مسؤول توظيف',
  'nurse': 'ممرض',
  'teacher': 'معلم',
  'english teacher': 'معلم لغة إنجليزية',
  'driver': 'سائق',
  'warehouse worker': 'عامل مستودع',
  'network engineer': 'مهندس شبكات',
  'security analyst': 'محلل أمن سيبراني',
  'qa engineer': 'مهندس ضمان جودة',
  'machine learning engineer': 'مهندس تعلم الآلة',
  'business analyst': 'محلل أعمال',
  'financial analyst': 'محلل مالي',
  'civil engineer': 'مهندس مدني',
  'mechanical engineer': 'مهندس ميكانيكا',
  'electrical engineer': 'مهندس كهرباء',
  'architect': 'معماري',
  'legal advisor': 'مستشار قانوني',
};

let activeAdapter: TranslationAdapter = new GlossaryTranslationAdapter(DEFAULT_GLOSSARY);

/** Swap the adapter (e.g. to a free-tier MT provider) without touching callers. */
export function setTranslationAdapter(adapter: TranslationAdapter): void {
  activeAdapter = adapter;
}

export function getTranslationAdapter(): TranslationAdapter {
  return activeAdapter;
}

/**
 * Translate into `target` when possible. Never touches `original`;
 * returns the stored value + status for the *_ar / translation_status columns.
 */
export async function translateField(
  original: string,
  from: 'ar' | 'en' | 'other',
  target: 'ar' | 'en',
): Promise<{ text: string; status: TranslationStatus } | null> {
  if (!original?.trim()) return null;
  if (from === target) return { text: original, status: 'na' };
  try {
    const result = await activeAdapter.translate(original, from, target);
    if (!result) return null;
    return { text: result.text, status: result.status };
  } catch {
    return null; // translation failures never break ingestion
  }
}

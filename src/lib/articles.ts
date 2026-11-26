/**
 * Blog article model — src/data/articles.json (extracted from the theme's
 * demo posts) with the figure/placeholder handling of the PHP import.
 */
import rawArticles from '../data/articles.json';
import rawBlogTerms from '../data/blog-terms.json';
import { daysAgo, trimWords } from './dates';
import type { Lang } from '../data/i18n';

export interface BlogTerm {
  slug: string;
  ar: string;
  en: string;
}

interface RawArticle {
  slug: string;
  category: string;
  image: string;
  dateOffsetDays: number;
  ar: { title: string; excerpt: string; content: string };
  en: { title: string; excerpt: string; content: string };
}

export interface Article {
  slug: string;
  category: string;
  image: string;
  date: Date;
  ar: { title: string; excerpt: string; content: string };
  en: { title: string; excerpt: string; content: string };
}

const BUILD_TIME = new Date();

const articles: Article[] = (rawArticles as RawArticle[]).map((raw) => ({
  slug: raw.slug,
  category: raw.category,
  image: raw.image,
  date: daysAgo(raw.dateOffsetDays, BUILD_TIME),
  ar: raw.ar,
  en: raw.en,
}));

export const allArticles: Article[] = articles;
export const blogTerms: BlogTerm[] = rawBlogTerms as BlogTerm[];

export function articleLang(article: Article, lang: Lang) {
  return lang === 'ar' ? article.ar : article.en;
}

export function articleTitle(article: Article, lang: Lang): string {
  return articleLang(article, lang).title;
}

export function articleUrl(article: Article, lang: Lang): string {
  return lang === 'en' ? `/en/blog/${article.slug}/` : `/blog/${article.slug}/`;
}

/** Excerpt with the card's word cap applied (get_the_excerpt + trim). */
export function articleExcerpt(article: Article, lang: Lang, words = 18): string {
  return trimWords(articleLang(article, lang).excerpt, words);
}

/** Blog category helpers. */
export function blogTerm(slug: string): BlogTerm | undefined {
  return blogTerms.find((term) => term.slug === slug);
}

export function blogTermName(slug: string, lang: Lang): string {
  const term = blogTerm(slug);
  return term ? term[lang] : slug;
}

export function blogTermUrl(slug: string, lang: Lang): string {
  return lang === 'en' ? `/en/category/${slug}/` : `/category/${slug}/`;
}

export function articlesInCategory(slug: string): Article[] {
  return articles.filter((article) => article.category === slug);
}

const escapeAttr = (value: string): string =>
  value.replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
const escapeHtml = (value: string): string =>
  value.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

/**
 * Ensure the article has its topic image with refreshed alt/caption —
 * ported from autojobs_demo_content_with_figure().
 */
export function articleContent(article: Article, lang: Lang): string {
  const content = articleLang(article, lang).content;
  const url = article.image;
  if (!url) return content;

  const title = articleLang(article, lang).title;
  const caption = lang === 'ar' ? `صورة تعبيرية عن ${title}` : `Illustrative image: ${title}`;

  const figureMatch = content.match(/<figure[^>]*>[\s\S]*?<\/figure>/i);
  if (figureMatch) {
    let figure = figureMatch[0];
    figure = figure.replace(/(<img[^>]+src=")[^"]*/i, `$1${url}`);
    figure = figure.replace(/alt="[^"]*"/i, `alt="${escapeAttr(title)}"`);
    return content.replace(figureMatch[0], figure);
  }

  const fig = `<figure class="wp-block-image"><img src="${escapeAttr(url)}" alt="${escapeAttr(title)}" loading="lazy"><figcaption>${escapeHtml(caption)}</figcaption></figure>`;
  return content.replace(/<\/p>/, `</p>${fig}`);
}

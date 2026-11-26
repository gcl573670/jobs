/**
 * /robots.txt — generated at build so the sitemap URL always matches the
 * configured site (astro.config.mjs → site).
 */
import type { APIRoute } from 'astro';

export const GET: APIRoute = () => {
  const site = import.meta.env.SITE;

  const body = [
    'User-agent: *',
    'Allow: /',
    '',
    'Disallow: /search/',
    'Disallow: /en/search/',
    '',
    `Sitemap: ${new URL('/sitemap.xml', site).toString()}`,
    '',
  ].join('\n');

  return new Response(body, {
    headers: { 'Content-Type': 'text/plain; charset=utf-8' },
  });
};
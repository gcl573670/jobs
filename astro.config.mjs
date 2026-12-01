import { defineConfig } from 'astro/config';

// Static build for Cloudflare Pages.
// After your first deploy, replace the domain below with your real site URL
// (canonical URLs, JSON-LD and the robots.txt sitemap depend on it).
export default defineConfig({
  site: 'https://jobs-5jd.pages.dev',
  trailingSlash: 'always',
  build: {
    format: 'directory',
  },
  vite: {
    build: {
      cssMinify: true,
    },
  },
});

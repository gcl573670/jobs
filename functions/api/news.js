/** GET /api/news — labour-market news items (excerpts + links only). */
import { makeContentHandler } from './_content.js';

export const onRequestGet = makeContentHandler('news');
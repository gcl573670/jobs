/** GET /api/scholarships — scholarship opportunities (link-only attribution). */
import { makeContentHandler } from './_content.js';

export const onRequestGet = makeContentHandler('scholarship');
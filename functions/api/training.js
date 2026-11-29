/** GET /api/training — training & courses opportunities. */
import { makeContentHandler } from './_content.js';

export const onRequestGet = makeContentHandler('training');
/**
 * Cloudflare Pages Function — /api/subscribe (job alerts)
 *
 * Mirrors autojobs_handle_alerts(): validates the email, reports duplicates
 * and forwards the subscription to WEBHOOK_URL. If a KV namespace named
 * SUBSCRIBERS is bound, subscriptions persist across invocations; otherwise
 * duplicates are only detected inside the current isolate.
 */

const seen = new Map(); // fallback when no KV binding is available

function json(body, status = 200) {
  return new Response(JSON.stringify(body), {
    status,
    headers: { 'Content-Type': 'application/json; charset=UTF-8' },
  });
}

function messages(lang) {
  const ar = lang !== 'en';
  return {
    success: ar
      ? 'تم الاشتراك! ستصلك أحدث الوظائف قريبًا.'
      : 'You are subscribed! Fresh jobs will reach you soon.',
    invalid: ar
      ? 'يرجى إدخال بريد إلكتروني صالح.'
      : 'Please enter a valid email address.',
    duplicate: ar
      ? 'أنت مشترك بالفعل بهذا البريد.'
      : 'This email is already subscribed.',
    error: ar
      ? 'تعذّر إتمام الاشتراك. حاول مرة أخرى.'
      : 'Could not complete the subscription. Please try again.',
  };
}

export async function onRequestPost({ request, env }) {
  let payload;
  try {
    payload = await request.json();
  } catch {
    return json({ success: false, message: messages('ar').invalid }, 400);
  }

  const lang = payload.lang === 'en' ? 'en' : 'ar';
  const text = messages(lang);
  const email = String(payload.email || '').trim().toLowerCase();

  if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) {
    return json({ success: false, message: text.invalid }, 400);
  }

  // Duplicate check — KV when bound, in-memory otherwise.
  let duplicate = false;

  if (env.SUBSCRIBERS) {
    try {
      const existing = await env.SUBSCRIBERS.get(email);
      duplicate = Boolean(existing);
      if (!duplicate) {
        await env.SUBSCRIBERS.put(email, new Date().toISOString());
      }
    } catch {
      duplicate = seen.has(email);
      if (!duplicate) seen.set(email, Date.now());
    }
  } else {
    duplicate = seen.has(email);
    if (!duplicate) seen.set(email, Date.now());
  }

  if (duplicate) {
    return json({ success: true, message: text.duplicate });
  }

  if (env.WEBHOOK_URL) {
    try {
      await fetch(env.WEBHOOK_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          type: 'subscribe',
          lang,
          email,
          page: new URL(request.url).origin,
          time: new Date().toISOString(),
        }),
      });
    } catch {
      // The subscription is already stored — don't fail the visitor.
    }
  }

  return json({ success: true, message: text.success });
}
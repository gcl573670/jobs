/**
 * Cloudflare Pages Function — /api/contact
 *
 * Mirrors autojobs_handle_contact_form(): honeypot + length validation and a
 * 5-messages/hour-per-IP rate limit. Delivery goes to the WEBHOOK_URL env var
 * (Discord/Slack/Zapier/Make style webhook). Without a webhook the response
 * includes a mailto: fallback so the visitor can send the message directly.
 */

/** Sliding-window rate limit (per isolate; resets on cold start). */
const hits = new Map();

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
      ? 'شكرًا لك! وصلت رسالتك وسنرد عليك في أقرب وقت.'
      : 'Thank you! Your message arrived and we will reply shortly.',
    invalid: ar
      ? 'يرجى تعبئة الاسم والبريد الإلكتروني والرسالة بشكل صحيح.'
      : 'Please fill in your name, a valid email and a message.',
    rate: ar
      ? 'تم إرسال عدد كبير من الرسائل. حاول لاحقًا.'
      : 'Too many messages were sent from this connection. Try again later.',
    error: ar
      ? 'تعذّر إرسال الرسالة الآن. يمكنك مراسلتنا مباشرة عبر البريد الإلكتروني.'
      : 'The message could not be sent right now. You can email us directly.',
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

  const name = String(payload.name || '').trim();
  const email = String(payload.email || '').trim();
  const subject = String(payload.subject || '').trim();
  const message = String(payload.message || '').trim();
  const honeypot = String(payload.website || '').trim();

  // Honeypot filled → silently reject.
  if (honeypot) {
    return json({ success: false, message: text.error }, 400);
  }

  const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email);
  if (name.length < 2 || !emailOk || message.length < 10) {
    return json({ success: false, message: text.invalid }, 400);
  }

  // Rate limit: 5 submissions / hour / IP.
  const ip =
    request.headers.get('CF-Connecting-IP') ||
    request.headers.get('x-forwarded-for') ||
    'unknown';
  const key = `contact:${ip}`;
  const now = Date.now();
  const windowMs = 60 * 60 * 1000;
  const recent = (hits.get(key) || []).filter((time) => now - time < windowMs);
  if (recent.length >= 5) {
    hits.set(key, recent);
    return json({ success: false, message: text.rate }, 429);
  }
  recent.push(now);
  hits.set(key, recent);

  const fallbackSubject =
    subject ||
    (lang === 'en'
      ? 'New message from the contact form'
      : 'رسالة جديدة من نموذج التواصل');
  const fallbackBody = `From: ${name} <${email}>\n\n${message}`;

  // Prefer the configured webhook (Discord/Slack/Zapier/Make…).
  if (env.WEBHOOK_URL) {
    try {
      await fetch(env.WEBHOOK_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          type: 'contact',
          lang,
          name,
          email,
          subject: fallbackSubject,
          message,
          page: new URL(request.url).origin,
          time: new Date().toISOString(),
        }),
      });
      return json({ success: true, message: text.success });
    } catch {
      return json({ success: false, message: text.error }, 500);
    }
  }

  // No webhook configured → hand the message back for a mailto: fallback.
  const to = env.CONTACT_EMAIL || 'contact@example.com';
  const mailto = `mailto:${to}?subject=${encodeURIComponent(fallbackSubject)}&body=${encodeURIComponent(fallbackBody)}`;
  const mailtoMessage =
    lang === 'en'
      ? 'Your email app will open so you can send the message directly.'
      : 'سيتم فتح تطبيق البريد لديك لإرسال الرسالة مباشرة.';
  return json({ success: false, mailto, message: mailtoMessage }, 200);
}
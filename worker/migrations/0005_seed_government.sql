-- 0005_seed_government.sql — country-specific government career portals.
-- LINK-ONLY records: type='government', enabled=1 but NEVER fetched (the
-- adapterFor() dispatcher refuses link_only/government sources). They appear
-- on /jobs/<country>/ pages as official portal links, never as scraped data.
--
-- Verification 2026-11-29 (HTTP from this environment):
--   ✅ 200            = fetched OK
--   ⚠ unverified      = official URL documented but 403/timeout/CF challenge here
--   ✗ none            = no official portal could be identified
-- config.notes records the status; the source coverage report mirrors it.

INSERT INTO sources (
  id, name, name_ar, type, country_code, endpoint_url, home_url, fetch_method,
  content_types, license, attribution_text, commercial_use, redistribution,
  link_only, requires_attribution, enabled, refresh_interval_min, rate_limit_sec,
  max_items_per_sync, config
) VALUES
  ('gov-eg', 'الوظائف الحكومية — مصر', 'الوظائف الحكومية (مصر)', 'government', 'EG',
   'https://jobs.caoa.gov.eg/', 'https://jobs.caoa.gov.eg/', 'GET', '["government_jobs"]',
   'Official government portal', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"200"}'),

  ('gov-sa', 'جدرات — السعودية', 'جدرات (السعودية)', 'government', 'SA',
   'https://jadarat.sa/', 'https://jadarat.sa/', 'GET', '["government_jobs"]',
   'Official government portal', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"unverified (403 bot challenge)"}'),

  ('gov-ae', 'دبي كيريرز — الإمارات', 'دبي كيريرز (الإمارات)', 'government', 'AE',
   'https://www.dubaicareers.ae/', 'https://www.dubaicareers.ae/', 'GET', '["government_jobs"]',
   'Official government portal', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"unverified (connection reset)"}'),

  ('gov-kw', 'سلطة العامة للقوى العاملة — الكويت', 'القوى العاملة (الكويت)', 'government', 'KW',
   'https://labour.manpower.gov.kw/', 'https://labour.manpower.gov.kw/', 'GET', '["government_jobs"]',
   'Official government portal', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"unverified (connection refused)"}'),

  ('gov-qa', 'كاوادر — قطر', 'كاوادر (قطر)', 'government', 'QA',
   'https://www.kawader.qa/', 'https://www.kawader.qa/', 'GET', '["government_jobs"]',
   'Official government portal (Ministry of Labour)', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"unverified (DNS from here)"}'),

  ('gov-bh', 'وزارة العمل — البحرين', 'وزارة العمل (البحرين)', 'government', 'BH',
   'https://www.mol.gov.bh/', 'https://www.mol.gov.bh/', 'GET', '["government_jobs"]',
   'Official government portal', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"200"}'),

  ('gov-om', 'الحكومة الإلكترونية — عُمان', 'الوظائف الحكومية (عُمان)', 'government', 'OM',
   'https://gov.om/en/w/apply-for-vacant-government-positions', 'https://gov.om/', 'GET', '["government_jobs"]',
   'Official government portal', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"200"}'),

  ('gov-jo', 'وزارة العمل — الأردن', 'وزارة العمل (الأردن)', 'government', 'JO',
   'https://www.mol.gov.jo/', 'https://www.mol.gov.jo/', 'GET', '["government_jobs"]',
   'Official government portal', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"200"}'),

  ('gov-lb', 'التوظيف الحكومي — لبنان', 'التوظيف الحكومي (لبنان)', 'government', 'LB',
   'https://seniorrecruit.omsar.gov.lb/', 'https://www.labor.gov.lb/', 'GET', '["government_jobs"]',
   'Official government portal', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"200 (seniorrecruit); labor.gov.lb 403 here"}'),

  ('gov-iq', 'منصة مِهَن — العراق', 'منصة مِهَن (العراق)', 'government', 'IQ',
   'https://lvtd.gov.iq/mihan/JobVacancy/JobList', 'https://lvtd.gov.iq/', 'GET', '["government_jobs"]',
   'Official government portal (Ministry of Labour)', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"unverified (timeout)"}'),

  ('gov-ps', 'موائمة فرص العمل — فلسطين', 'موائمة (فلسطين)', 'government', 'PS',
   'https://jobmatch.ps/', 'https://jobmatch.ps/', 'GET', '["government_jobs"]',
   'Official government portal', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"200"}'),

  ('gov-sy', 'بوابة الوظائف — سوريا', 'بوابة الوظائف (سوريا)', 'government', 'SY',
   'https://moad.gov.sy/recruitment/main', 'https://moad.gov.sy/', 'GET', '["government_jobs"]',
   'Official government portal', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"200"}'),

  ('gov-ye', 'لا توجد بوابة موثقة — اليمن', 'بوابات التوظيف (اليمن)', 'government', 'YE',
   NULL, NULL, 'GET', '["government_jobs"]',
   NULL, NULL, 0, 0, 1, 1, 1, 10080, 60, 0,
   '{"verify":"none — no official portal identified (mol.gov.ye DNS fails)"}'),

  ('gov-ma', 'بوابة التشغيل العمومي — المغرب', 'بوابة التشغيل العمومي (المغرب)', 'government', 'MA',
   'https://www.emploi-public.ma/', 'https://www.emploi-public.ma/', 'GET', '["government_jobs"]',
   'Official government portal', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"200"}'),

  ('gov-dz', 'الوكالة الوطنية للتشغيل — الجزائر', 'التشغيل الوطني (الجزائر)', 'government', 'DZ',
   'http://www.anem.dz/', 'http://www.anem.dz/', 'GET', '["government_jobs"]',
   'Official government portal', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"unverified (timeout)"}'),

  ('gov-tn', 'الوكالة التونسية للتكوين المهني — تونس', 'التكوين المهني (تونس)', 'government', 'TN',
   'http://www.emploi.nat.tn/', 'http://www.emploi.nat.tn/', 'GET', '["government_jobs"]',
   'Official government portal (ANETI)', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"unverified (ECONNRESET)"}'),

  ('gov-ly', 'وزارة العمل والتأهيل — ليبيا', 'وزارة العمل (ليبيا)', 'government', 'LY',
   'https://labour.gov.ly/', 'https://labour.gov.ly/', 'GET', '["government_jobs"]',
   'Official government portal', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"200"}'),

  ('gov-sd', 'المنصة الوطنية للتوظيف الحكومي — السودان', 'التوظيف الحكومي (السودان)', 'government', 'SD',
   'https://sudarecboard.nctr.sd/', 'https://sudarecboard.nctr.sd/', 'GET', '["government_jobs"]',
   'Official government portal', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"unverified (DNS)"}'),

  ('gov-mr', 'وكالة التشغيل — موريتانيا', 'التشغيل (موريتانيا)', 'government', 'MR',
   'https://techghil.mr/', 'https://techghil.mr/', 'GET', '["government_jobs"]',
   'Official government agency (Techghil)', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"200"}'),

  ('gov-so', 'الوظائف الوطنية — الصومال', 'الوظائف الوطنية (الصومال)', 'government', 'SO',
   'https://jobs.gov.so/', 'https://jobs.gov.so/', 'GET', '["government_jobs"]',
   'Official government portal', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"200"}'),

  ('gov-dj', 'إي-جوف ديبوتي', 'الوظائف الحكومية (جيبوتي)', 'government', 'DJ',
   'https://www.egouv.dj/', 'https://www.egouv.dj/', 'GET', '["government_jobs"]',
   'Official government portal', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"200"}'),

  ('gov-km', 'حكومة جزر القمر', 'الوظائف الحكومية (جزر القمر)', 'government', 'KM',
   'https://egouv.km/', 'https://egouv.km/', 'GET', '["government_jobs"]',
   'Official government portal', 'البوابة الحكومية الرسمية',
   0, 0, 1, 1, 1, 10080, 60, 0, '{"verify":"200 (no dedicated jobs portal)"}')
ON CONFLICT (id) DO NOTHING;
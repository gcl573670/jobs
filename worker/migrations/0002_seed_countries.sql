-- 0002_seed_countries.sql — all 22 Arab League countries + coverage pseudo-countries.
-- Slugs are URL slugs (matching the site's English route /jobs/<slug>/).
-- Codes follow ISO 3166-1 alpha-2. Re-running is safe (idempotent).

INSERT INTO countries (code, name_ar, name_en, slug, sort_order) VALUES
  ('EG', 'مصر',             'Egypt',        'egypt',          10),
  ('SA', 'السعودية',        'Saudi Arabia', 'saudi-arabia',   11),
  ('AE', 'الإمارات',        'UAE',          'uae',            12),
  ('KW', 'الكويت',          'Kuwait',       'kuwait',         13),
  ('QA', 'قطر',             'Qatar',        'qatar',          14),
  ('BH', 'البحرين',         'Bahrain',      'bahrain',        15),
  ('OM', 'عمان',            'Oman',         'oman',           16),
  ('JO', 'الأردن',          'Jordan',       'jordan',         17),
  ('LB', 'لبنان',           'Lebanon',      'lebanon',        18),
  ('IQ', 'العراق',          'Iraq',         'iraq',           19),
  ('PS', 'فلسطين',          'Palestine',    'palestine',      20),
  ('SY', 'سوريا',           'Syria',        'syria',          21),
  ('YE', 'اليمن',           'Yemen',        'yemen',          22),
  ('MA', 'المغرب',          'Morocco',      'morocco',        23),
  ('DZ', 'الجزائر',         'Algeria',      'algeria',        24),
  ('TN', 'تونس',            'Tunisia',      'tunisia',        25),
  ('LY', 'ليبيا',           'Libya',        'libya',          26),
  ('SD', 'السودان',         'Sudan',        'sudan',          27),
  ('MR', 'موريتانيا',       'Mauritania',   'mauritania',     28),
  ('SO', 'الصومال',         'Somalia',      'somalia',        29),
  ('DJ', 'جيبوتي',          'Djibouti',     'djibouti',       30),
  ('KM', 'جزر القمر',       'Comoros',      'comoros',        31),
  ('WD', 'عالمي',           'Worldwide',    'worldwide',      90),
  ('ME', 'الشرق الأوسط وشمال أفريقيا', 'MENA', 'mena',      91),
  ('XX', 'غير محدد',        'Unknown',      'unknown',        92)
ON CONFLICT (code) DO NOTHING;

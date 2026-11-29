-- 0003_seed_categories.sql — bilingual categories (mirrors src/data/terms.ts
-- jobCategories so site taxonomy and DB agree). Idempotent.

INSERT INTO categories (slug, name_ar, name_en, content_types, sort_order) VALUES
  ('government-jobs',   'وظائف حكومية',      'Government Jobs',      '["jobs","government_jobs"]', 1),
  ('it-software',       'برمجة وتقنية',      'IT & Software',        '["jobs","training"]',        2),
  ('engineering',       'هندسة',             'Engineering',          '["jobs"]',                   3),
  ('accounting-finance','محاسبة ومالية',     'Accounting & Finance', '["jobs"]',                   4),
  ('sales-marketing',   'مبيعات وتسويق',     'Sales & Marketing',    '["jobs"]',                   5),
  ('design-creative',   'تصميم وإبداع',       'Design & Creative',    '["jobs"]',                   6),
  ('education-training','تعليم وتدريب',      'Education & Training', '["jobs","training","scholarships"]', 7),
  ('healthcare',        'صحة وطب',           'Healthcare',           '["jobs"]',                   8),
  ('remote-work',       'عمل عن بعد',        'Remote Work',          '["jobs"]',                   9),
  ('admin-secretarial', 'إدارة وسكرتارية',    'Admin & Secretarial',  '["jobs"]',                  10),
  ('hospitality-tourism','الضيافة والسياحة', 'Hospitality & Tourism','["jobs"]',                  11),
  ('transport-logistics','النقل واللوجستيات', 'Transport & Logistics','["jobs"]',                  12),
  ('scholarships',      'منح دراسية',        'Scholarships',         '["scholarships"]',          20),
  ('training-courses',  'دورات وتدريب',      'Training Courses',     '["training"]',              21),
  ('labour-news',       'أخبار سوق العمل',   'Labour Market News',   '["news"]',                  22),
  ('other',             'أخرى',              'Other',                '["jobs","news","training","scholarships"]', 99)
ON CONFLICT (slug) DO NOTHING;

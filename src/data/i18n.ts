/**
 * Translation dictionary ported 1:1 from the WordPress theme
 * (inc/i18n-strings.php → autojobs_strings()).
 *
 * Keys are identical to the PHP source so behaviour matches the original theme.
 */

export type Lang = 'ar' | 'en';

export type Dict = Record<string, { ar: string; en: string }>;

export const strings: Dict = {
  /* Global */
  skip_content: { ar: 'تخطَّ إلى المحتوى', en: 'Skip to content' },
  toggle_theme: { ar: 'تبديل الوضع الليلي', en: 'Toggle dark mode' },
  open_menu: { ar: 'فتح القائمة', en: 'Open menu' },
  close_menu: { ar: 'إغلاق القائمة', en: 'Close menu' },
  main_menu: { ar: 'القائمة الرئيسية', en: 'Main menu' },
  mobile_menu: { ar: 'قائمة الجوال', en: 'Mobile menu' },
  back_top: { ar: 'العودة إلى الأعلى', en: 'Back to top' },
  browse_latest_jobs: { ar: 'تصفح أحدث الوظائف', en: 'Browse Latest Jobs' },
  switch_language: { ar: 'تغيير اللغة', en: 'Switch language' },
  advertisement: { ar: 'إعلان', en: 'Advertisement' },

  /* Nav */
  nav_home: { ar: 'الرئيسية', en: 'Home' },
  nav_jobs: { ar: 'الوظائف', en: 'Jobs' },
  nav_blog: { ar: 'المدونة', en: 'Blog' },
  nav_about: { ar: 'من نحن', en: 'About' },
  nav_contact: { ar: 'اتصل بنا', en: 'Contact' },
  all_jobs: { ar: 'كل الوظائف', en: 'All Jobs' },

  /* Hero */
  hero_badge: { ar: 'تحديث تلقائي على مدار الساعة', en: 'Automatically updated around the clock' },
  hero_title: { ar: 'وظائف جديدة كل يوم ابحث عن فرصتك القادمة', en: 'Fresh jobs every day. Find your next opportunity.' },
  hero_subtitle: {
    ar: 'منصة توظيف عربية تجمع أحدث الوظائف من مختلف الدول والتخصصات وتحدّث نفسها على مدار الساعة.',
    en: 'A bilingual job portal that gathers fresh openings from trusted sources across countries and industries, and updates itself around the clock.',
  },
  hero_count_badge: { ar: 'أكثر من +%s وظيفة متاحة اليوم', en: '%s+ active jobs today' },
  hero_stat_jobs: { ar: 'وظيفة متاحة', en: 'active jobs' },
  hero_stat_categories: { ar: 'تخصص وظيفي', en: 'job categories' },
  hero_stat_countries: { ar: 'دولة ومنطقة', en: 'countries' },
  last_update: { ar: 'آخر تحديث للوظائف %s', en: 'Jobs updated %s' },
  time_minutes: { ar: 'منذ %s دقيقة', en: '%s min ago' },
  time_hours: { ar: 'منذ %s ساعة', en: '%s hours ago' },
  time_days: { ar: 'منذ %s يوم', en: '%s days ago' },
  time_now: { ar: 'الآن', en: 'just now' },
  trusted_sources: { ar: 'مصادر موثوقة', en: 'Trusted sources' },
  source_label: { ar: 'المصدر: %s', en: 'Source: %s' },

  /* Filter */
  filter_search_label: { ar: 'ابحث عن وظيفة', en: 'Find a job' },
  filter_keyword_ph: { ar: 'المسمى الوظيفي أو الشركة…', en: 'Job title or company…' },
  filter_category: { ar: 'التصنيف', en: 'Category' },
  filter_location: { ar: 'الدولة / المدينة', en: 'Country / City' },
  filter_type: { ar: 'نوع الدوام', en: 'Job type' },
  all_categories: { ar: 'كل التصنيفات', en: 'All categories' },
  all_locations: { ar: 'كل الدول', en: 'All countries' },
  all_types: { ar: 'كل الأنواع', en: 'All types' },
  search: { ar: 'بحث', en: 'Search' },
  reset: { ar: 'إعادة تعيين', en: 'Reset' },

  /* Homepage */
  latest_jobs: { ar: 'أحدث الوظائف', en: 'Latest Jobs' },
  latest_jobs_sub: { ar: 'إعلانات حديثة من مصادر موثوقة، محدّثة باستمرار.', en: 'Fresh listings from trusted sources, updated continuously.' },
  featured_jobs: { ar: 'وظائف مميزة', en: 'Featured Jobs' },
  featured_jobs_sub: { ar: 'فرص مختارة بعناية من أحدث الإعلانات.', en: 'A curated selection of standout opportunities.' },
  urgent: { ar: 'عاجل', en: 'Urgent' },
  view_all_jobs: { ar: 'كل الوظائف', en: 'All jobs' },
  explore_categories: { ar: 'ابحث حسب التخصص', en: 'Browse by Category' },
  explore_categories_sub: { ar: 'اختر مجالك واطلع على الوظائف المتاحة فيه.', en: 'Pick your field and see the openings inside it.' },
  jobs_by_country: { ar: 'وظائف حسب الدولة', en: 'Jobs by Country' },
  category_jobs_count: { ar: '%s وظيفة', en: '%s jobs' },
  how_it_works: { ar: 'كيف تجد وظيفتك؟', en: 'How It Works' },
  how_it_works_sub: { ar: 'ثلاث خطوات بسيطة تفصلك عن فرصتك القادمة.', en: 'Three simple steps between you and your next role.' },
  step1_title: { ar: 'صف وظيفتك', en: 'Describe your job' },
  step1_text: {
    ar: 'اكتب المسمى الوظيفي، واختر التخصص والدولة ونوع الدوام من الفلاتر السريعة.',
    en: 'Type a job title and set the category, country and employment type with the instant filters.',
  },
  step2_title: { ar: 'قارن الفرص', en: 'Compare opportunities' },
  step2_text: {
    ar: 'راجع بطاقات الوظائف: الشركة، الموقع، الراتب، ونوع الدوام في نظرة واحدة سريعة.',
    en: 'Scan each card for company, location, salary and work type at a glance.',
  },
  step3_title: { ar: 'قدّم بأمان', en: 'Apply safely' },
  step3_text: {
    ar: 'انتقل إلى رابط التقديم الرسمي أو المصدر الأصلي، دون أي رسوم أو وسطاء.',
    en: 'Go straight to the official application link or original source — no fees, no middlemen.',
  },
  companies_hiring: { ar: 'شركات تُوظّف الآن', en: 'Companies Hiring Now' },
  companies_hiring_sub: { ar: 'أبرز الشركات التي نشرت وظائف جديدة هذا الأسبوع.', en: 'Leading employers with fresh openings this week.' },
  career_advice: { ar: 'نصائح مهنية', en: 'Career Advice' },
  career_advice_sub: { ar: 'مقالات تساعدك على التقدم في مسارك الوظيفي.', en: 'Practical articles to move your career forward.' },
  blog_index_desc: {
    ar: 'مقالات عربية عملية عن البحث عن عمل، كتابة السيرة الذاتية، مقابلات التوظيف، العمل عن بُعد والراتب — مكتوبة من خبرة حقيقية في سوق عمل الوطن العربي.',
    en: 'Practical articles on job hunting, CV writing, interviews, remote work and salaries — written for the Arab job market.',
  },
  category_index_desc: {
    ar: 'أحدث المقالات ضمن هذا التصنيف، مع نصائح عملية تساعدك على التقدم في مسارك الوظيفي خطوة بخطوة.',
    en: 'The latest articles in this category, with practical tips to move your career forward step by step.',
  },
  all_articles: { ar: 'كل المقالات', en: 'All articles' },
  read_article: { ar: 'اقرأ المقال', en: 'Read article' },
  cta_title: { ar: 'وظيفتك القادمة تبعد نقرة واحدة', en: 'Your next job is one click away' },
  cta_text: {
    ar: 'تصفح آلاف الفرص في مختلف التخصصات والدول، وحدّث سيرتك الذاتية اليوم.',
    en: 'Browse thousands of openings across fields and countries, and refresh your CV today.',
  },
  start_browsing: { ar: 'ابدأ التصفح الآن', en: 'Start browsing now' },

  /* Jobs */
  details: { ar: 'تفاصيل الوظيفة', en: 'View job' },
  posted_ago: { ar: 'منذ %s', en: '%s ago' },
  expired: { ar: 'منتهية', en: 'Expired' },
  company_unknown: { ar: 'شركة غير معلنة', en: 'Company not disclosed' },
  via_source: { ar: 'عبر %s', en: 'via %s' },
  salary_negotiable: { ar: 'يُحدد في المقابلة', en: 'Negotiable' },
  not_specified: { ar: 'غير محدد', en: 'Not specified' },
  load_more: { ar: 'تحميل المزيد من الوظائف', en: 'Load more jobs' },
  showing_x_of_y: { ar: 'عرض %1$s من %2$s وظيفة', en: 'Showing %1$s of %2$s jobs' },
  no_jobs_title: { ar: 'لا توجد وظائف مطابقة', en: 'No matching jobs' },
  no_jobs_text: {
    ar: 'جرّب كلمات بحث أقل، أو اختر تصنيفًا أو دولة أخرى، أو أعد تعيين الفلاتر.',
    en: 'Try fewer keywords, choose another category or country, or reset the filters.',
  },
  view_all_jobs_btn: { ar: 'عرض كل الوظائف', en: 'View all jobs' },
  job_archive_title: { ar: 'كل الوظائف', en: 'All Jobs' },
  job_archive_text: {
    ar: 'تصفح جميع الوظائف المتاحة، وفلتر النتائج حسب التخصص والدولة ونوع الدوام.',
    en: 'Browse every open role and filter results by category, country and employment type.',
  },
  archive_term_text: { ar: 'جميع الوظائف المتاحة ضمن «%s».', en: 'Every open position inside “%s”.' },
  archive_count: { ar: '%s وظيفة', en: '%s jobs' },
  no_archive_jobs: { ar: 'لا توجد وظائف في هذا القسم', en: 'No jobs in this section' },
  no_archive_jobs_text: {
    ar: 'جرّب تصنيفًا آخر أو أزل الفلاتر لعرض جميع الوظائف المتاحة.',
    en: 'Try another category or clear the filters to see everything.',
  },
  browse_archive: { ar: 'تصفح أرشيف الوظائف', en: 'Browse the job archive' },
  prev_page: { ar: 'السابق', en: 'Previous' },
  next_page: { ar: 'التالي', en: 'Next' },

  /* Single job */
  job_summary: { ar: 'ملخص الوظيفة', en: 'Job Summary' },
  company: { ar: 'الشركة', en: 'Company' },
  location: { ar: 'الموقع', en: 'Location' },
  work_type: { ar: 'نوع الدوام', en: 'Employment type' },
  salary: { ar: 'الراتب', en: 'Salary' },
  published: { ar: 'تاريخ النشر', en: 'Date posted' },
  deadline: { ar: 'آخر موعد', en: 'Deadline' },
  published_on: { ar: 'نُشرت: %s', en: 'Posted: %s' },
  deadline_on: { ar: 'آخر موعد: %s', en: 'Deadline: %s' },
  apply_title: { ar: 'هل أنت مهتم بهذه الوظيفة؟', en: 'Interested in this job?' },
  apply_text: {
    ar: 'اضغط الزر أدناه للانتقال إلى صفحة التقديم الرسمية. لا نطلب منك أي بيانات دفع، ولم ولن نطلب رسومًا مقابل التقديم.',
    en: 'Use the button below to continue to the official application page. We never ask for payment details, and we never charge applicants a fee.',
  },
  apply_secure: { ar: 'تقديم آمن ومجاني', en: 'Secure, free application' },
  get_apply_link: { ar: 'الحصول على رابط التقديم', en: 'Get application link' },
  get_apply_email: { ar: 'إظهار البريد الإلكتروني للتقديم', en: 'Show application email' },
  apply_hint: { ar: 'سيظهر رابط التقديم بعد ثوانٍ قليلة.', en: 'The application link appears in a few seconds.' },
  apply_preparing: { ar: 'جارٍ تجهيز رابط التقديم…', en: 'Preparing your application link…' },
  apply_now: { ar: 'التقديم على الوظيفة الآن', en: 'Apply for this job now' },
  apply_email_btn: { ar: 'أرسل سيرتك الذاتية بالبريد', en: 'Send your CV by email' },
  copy_apply_link: { ar: 'نسخ رابط التقديم', en: 'Copy application link' },
  apply_safety: {
    ar: 'احذر من أي جهة تطلب منك دفع رسوم أو مشاركة بيانات بنكية مقابل وظيفة.',
    en: 'Never pay a fee or share bank details to get a job.',
  },
  apply_expired_title: { ar: 'انتهت مدة التقديم على هذه الوظيفة', en: 'The application period has ended' },
  apply_expired_text: {
    ar: 'قد يكون الإعلان ما زال متاحًا على المصدر الأصلي. يمكنك مراجعته، أو تصفح وظائف مشابهة أدناه.',
    en: 'The listing may still be live at its original source. You can check it, or browse similar jobs below.',
  },
  view_original: { ar: 'عرض الإعلان الأصلي', en: 'View original listing' },
  browse_other_jobs: { ar: 'تصفح وظائف أخرى', en: 'Browse other jobs' },
  no_apply_title: { ar: 'طريقة التقديم', en: 'How to apply' },
  no_apply_text: {
    ar: 'لم يُضف رابط تقديم مباشر لهذه الوظيفة. راجع تفاصيل الإعلان أعلاه أو صفحة المصدر للاطلاع على طريقة التقديم.',
    en: 'No direct application link was provided for this job. Review the listing above or the source page for application details.',
  },
  visit_source: { ar: 'زيارة صفحة المصدر', en: 'Visit the source page' },
  source_note: {
    ar: 'تم جمع هذه الوظيفة تلقائيًا من مصدرها المعلن. للتأكد من التفاصيل والتقديم الرسمي، راجع الصفحة الأصلية:',
    en: 'This job was collected automatically from its published source. For full details and official application, check the original page:',
  },
  source_original: { ar: 'المصدر الأصلي', en: 'original source' },
  share_job: { ar: 'شارك الوظيفة:', en: 'Share this job:' },
  share_article: { ar: 'شارك المقال:', en: 'Share this article:' },
  whatsapp: { ar: 'واتساب', en: 'WhatsApp' },
  telegram: { ar: 'تيليجرام', en: 'Telegram' },
  facebook: { ar: 'فيسبوك', en: 'Facebook' },
  copy_link: { ar: 'نسخ الرابط', en: 'Copy link' },
  copied: { ar: 'تم النسخ!', en: 'Copied!' },
  share: { ar: 'مشاركة', en: 'Share' },
  related_jobs: { ar: 'وظائف مشابهة', en: 'Similar Jobs' },
  sidebar_cta_title: { ar: 'لم تجد الوظيفة المناسبة؟', en: 'Not the right role?' },
  sidebar_cta_text: {
    ar: 'تصفح مئات الفرص الأخرى في مختلف التخصصات والدول، وحدّث البحث حسب اهتمامك.',
    en: 'Explore hundreds of other openings across fields and countries and refine your search.',
  },
  apply_for_job: { ar: 'التقديم على الوظيفة', en: 'Apply for this job' },
  expired_cta: { ar: 'انتهت مدة التقديم', en: 'Applications closed' },
  apply_note: { ar: 'التقديم مجاني تمامًا — لا رسوم على الباحثين عن عمل.', en: 'Applying is completely free — no fees for candidates.' },

  cookie_notice: {
    ar: 'نستخدم ملفات تعريف الارتباط لتشغيل الموقع وتذكّر تفضيلاتك وقياس الأداء. يمكنك معرفة التفاصيل أو رفض الملفات غير الضرورية.',
    en: 'We use cookies to run the site, remember your preferences and measure performance. You can read the details or decline non-essential cookies.',
  },
  cookie_accept: { ar: 'موافق، متابعة', en: 'Accept and continue' },
  cookie_more: { ar: 'سياسة الكوكيز', en: 'Cookie policy' },

  /* Sidebar/widgets */
  sidebar_trending: { ar: 'التصنيفات الرائجة', en: 'Trending Categories' },
  sidebar_countries: { ar: 'وظائف حسب الدولة', en: 'Jobs by Country' },
  sidebar_tips: { ar: 'أحدث النصائح', en: 'Recent Career Tips' },
  sidebar_latest_jobs: { ar: 'أحدث الوظائف', en: 'Latest Jobs' },
  sidebar_alerts: { ar: 'تنبيهات الوظائف', en: 'Job Alerts' },
  sidebar_alerts_text: {
    ar: 'اشترك لتصلك أحدث الوظائف المناسبة لتخصصك على بريدك.',
    en: 'Subscribe and get fresh matching jobs delivered to your inbox.',
  },
  email_placeholder: { ar: 'بريدك الإلكتروني', en: 'Your email address' },
  subscribe: { ar: 'اشتراك', en: 'Subscribe' },
  subscribing: { ar: 'جارٍ الاشتراك…', en: 'Subscribing…' },
  subscribed: { ar: 'تم الاشتراك! ستصلك أحدث الوظائف قريبًا.', en: 'You are subscribed! Fresh jobs will reach you soon.' },
  invalid_email: { ar: 'يرجى إدخال بريد إلكتروني صالح.', en: 'Please enter a valid email address.' },
  already_subscribed: { ar: 'أنت مشترك بالفعل بهذا البريد.', en: 'This email is already subscribed.' },
  subscribe_error: { ar: 'تعذّر إتمام الاشتراك. حاول مرة أخرى.', en: 'Could not complete the subscription. Please try again.' },

  /* Contact */
  contact_name: { ar: 'الاسم الكامل', en: 'Full name' },
  contact_email: { ar: 'البريد الإلكتروني', en: 'Email address' },
  contact_subject: { ar: 'الموضوع', en: 'Subject' },
  contact_message: { ar: 'رسالتك', en: 'Your message' },
  contact_name_ph: { ar: 'اكتب اسمك', en: 'Your name' },
  contact_subject_ph: { ar: 'استفسار عام', en: 'General enquiry' },
  contact_message_ph: { ar: 'اكتب تفاصيل رسالتك هنا…', en: 'Write your message here…' },
  contact_spam: { ar: 'اترك هذا الحقل فارغًا', en: 'Leave this field empty' },
  send_message: { ar: 'إرسال الرسالة', en: 'Send message' },
  sending: { ar: 'جارٍ الإرسال…', en: 'Sending…' },
  contact_success: { ar: 'شكرًا لك! وصلت رسالتك وسنرد عليك في أقرب وقت.', en: 'Thank you! Your message arrived and we will reply shortly.' },
  contact_invalid: {
    ar: 'يرجى تعبئة الاسم والبريد الإلكتروني والرسالة بشكل صحيح.',
    en: 'Please fill in your name, a valid email and a message.',
  },
  contact_rate: { ar: 'تم إرسال عدد كبير من الرسائل. حاول لاحقًا.', en: 'Too many messages were sent from this connection. Try again later.' },
  contact_error: {
    ar: 'تعذّر إرسال الرسالة الآن. يمكنك مراسلتنا مباشرة عبر البريد الإلكتروني.',
    en: 'The message could not be sent right now. You can email us directly.',
  },
  contact_info: { ar: 'معلومات التواصل', en: 'Contact information' },
  working_hours: { ar: 'ساعات العمل', en: 'Office hours' },
  working_hours_value: {
    ar: 'من الأحد إلى الخميس، من 9 صباحًا حتى 5 مساءً بتوقيت مكة المكرمة.',
    en: 'Sunday to Thursday, 9am to 5pm (Makkah time).',
  },
  no_fees_note: {
    ar: 'ملاحظة: لا نطلب من المتقدمين أي رسوم، ولا نطلب بيانات بنكية أو بطاقات دفع في أي مرحلة. أي رسالة تطلب ذلك ليست منّا.',
    en: 'Note: we never charge candidates and never request bank or card details at any stage. Any message asking for them is not from us.',
  },

  /* Search / 404 */
  search_title: { ar: 'نتائج البحث', en: 'Search Results' },
  search_found: { ar: 'عثرنا على %1$s نتيجة تطابق «%2$s».', en: 'We found %1$s results matching “%2$s”.' },
  search_placeholder: { ar: 'ابحث عن وظيفة أو مقال…', en: 'Search jobs or articles…' },
  articles_and_tips: { ar: 'المقالات والنصائح', en: 'Articles & Tips' },
  search_no_jobs: { ar: 'جرّب كلمات بحث أخرى أو تصفح التصنيفات.', en: 'Try other keywords or browse the categories.' },
  not_found_title: { ar: 'لم نجد هذه الصفحة', en: 'We could not find that page' },
  not_found_text: {
    ar: 'قد يكون الرابط قديمًا أو أن الوظيفة أُزيلت. جرّب البحث عن وظيفة أخرى أو تصفح أحدث الإعلانات.',
    en: 'The link may be outdated or the job may have been removed. Search for another role or browse the latest listings.',
  },
  breadcrumb: { ar: 'مسار التصفح', en: 'Breadcrumb' },
  page_not_found: { ar: 'الصفحة غير موجودة', en: 'Page not found' },
  search_results_for: { ar: 'نتائج البحث عن: %s', en: 'Search results for: %s' },
  reading_time: { ar: '%s دقيقة قراءة', en: '%s min read' },

  /* Footer */
  quick_links: { ar: 'روابط سريعة', en: 'Quick Links' },
  categories: { ar: 'التصنيفات', en: 'Categories' },
  site_links: { ar: 'الموقع', en: 'Site' },
  footer_about: {
    ar: 'منصة توظيف عربية تجمع الوظائف من المصادر الرسمية وتنشرها مجانًا للباحثين عن عمل، دون أي رسوم على المتقدمين.',
    en: 'A bilingual job portal that collects vacancies from official sources and lists them free of charge to candidates.',
  },
  all_rights: { ar: '© %1$s %2$s. جميع الحقوق محفوظة.', en: '© %1$s %2$s. All rights reserved.' },
  footer_note: {
    ar: 'لا نطلب من المتقدمين أي رسوم. المحتوى لأغراض إعلامية، ويُرجى مراجعة المصدر الرسمي لكل وظيفة.',
    en: 'We never charge applicants. Content is informational; always verify each job at its official source.',
  },
  search_site: { ar: 'بحث في الموقع', en: 'Search the site' },

  /* Aggregator (Phase 4) — Arabic-first section pages */
  nav_remote: { ar: 'وظائف عن بُعد', en: 'Remote Jobs' },
  nav_government: { ar: 'وظائف حكومية', en: 'Government' },
  nav_scholarships: { ar: 'المنح الدراسية', en: 'Scholarships' },
  nav_training: { ar: 'التدريب والدورات', en: 'Training' },
  nav_news: { ar: 'أخبار سوق العمل', en: 'News' },

  remote_title: { ar: 'وظائف عن بُعد', en: 'Remote Jobs' },
  remote_text: {
    ar: 'فرص عمل عن بُعد من مصادر موثوقة، مرتّبة حسب الدولة والتصنيف وقابلة للتصفية لحظيًا.',
    en: 'Remote opportunities from trusted sources, filterable by country and category.',
  },
  government_title: { ar: 'الوظائف الحكومية', en: 'Government Jobs' },
  government_text: {
    ar: 'إعلانات التوظيف الحكومي من بوابات رسمية — يُتاح التقديم دائمًا عبر رابط المصدر الرسمي.',
    en: 'Government vacancies from official portals — applications always go through the official source link.',
  },
  scholarships_title: { ar: 'المنح الدراسية', en: 'Scholarships' },
  scholarships_text: {
    ar: 'منح دراسية وبرامج تمويل من جهات رسمية وموثوقة، مع رابط التقديم الأصلي لكل فرصة.',
    en: 'Scholarships and funding programmes from official institutions, each with its original application link.',
  },
  training_title: { ar: 'التدريب والدورات', en: 'Training & Courses' },
  training_text: {
    ar: 'فرص تدريب ودورات تطويرية من مصادر موثوقة، مع رابط المصدر لكل فرصة.',
    en: 'Training and development opportunities from trusted sources, each linking to the original source.',
  },
  news_title: { ar: 'أخبار سوق العمل', en: 'Labour Market News' },
  news_text: {
    ar: 'أخبار التوظيف وسوق العمل من مصادر إخبارية رسمية — نعرض العنوان والمقتطف والرابط فقط.',
    en: 'Employment and labour-market headlines from official news sources — title, excerpt and link only.',
  },

  /* Filters */
  filter_country: { ar: 'الدولة', en: 'Country' },
  filter_remote: { ar: 'العمل عن بُعد', en: 'Remote only' },
  filter_employment: { ar: 'نوع الدوام', en: 'Employment' },
  filter_sort: { ar: 'الترتيب', en: 'Sort' },
  sort_newest: { ar: 'الأحدث أولًا', en: 'Newest first' },
  sort_oldest: { ar: 'الأقدم أولًا', en: 'Oldest first' },
  all_countries: { ar: 'كل الدول', en: 'All countries' },
  employment_full_time: { ar: 'دوام كامل', en: 'Full-time' },
  employment_part_time: { ar: 'دوام جزئي', en: 'Part-time' },
  employment_contract: { ar: 'عقد', en: 'Contract' },
  employment_internship: { ar: 'تدريب', en: 'Internship' },
  employment_volunteer: { ar: 'تطوع', en: 'Volunteer' },
  employment_any: { ar: 'كل الأنواع', en: 'Any type' },

  /* Listing cards (aggregated) */
  via_attribution: { ar: '%s', en: '%s' },
  no_salary: { ar: 'الراتب غير معلن', en: 'Salary not disclosed' },
  remote_badge: { ar: 'عن بُعد', en: 'Remote' },
  government_badge: { ar: 'حكومي', en: 'Government' },
  machine_translated: { ar: 'ترجمة آلية', en: 'Machine translation' },
  posted_on: { ar: 'نُشر في %s', en: 'Posted on %s' },
  license_note: { ar: 'الترخيص: %s', en: 'Licence: %s' },

  /* Empty states */
  agg_empty_title: { ar: 'لا توجد فرص متاحة حاليًا', en: 'No opportunities right now' },
  agg_empty_text: {
    ar: 'لا توجد نتائج للاستعلام الحالي. جرّب تغيير الفلاتر أو عد لاحقًا — تُحدَّث البيانات تلقائيًا.',
    en: 'Nothing matches the current query. Try different filters or check back later — data updates automatically.',
  },
  agg_empty_country_title: { ar: 'لا توجد وظائف موثّقة لهذه الدولة بعد', en: 'No verified listings for this country yet' },
  agg_empty_country_text: {
    ar: 'الغطاء يعتمد على مصادر فعلية فقط — لا نعرض أي وظائف غير موثّقة. تصفح جميع الوظائف أو اختر دولة أخرى.',
    en: 'Coverage only reflects verified sources — we never show unverified listings. Browse all jobs or pick another country.',
  },
  agg_empty_filters_title: { ar: 'لا نتائج بهذه الفلاتر', en: 'No results with these filters' },
  agg_empty_filters_text: {
    ar: 'جرّب كلمات أقصر أو أزل بعض الفلاتر لتوسيع النتائج.',
    en: 'Try shorter keywords or clear some filters to widen the results.',
  },
  agg_load_more: { ar: 'عرض المزيد', en: 'Load more' },
  agg_showing: { ar: 'عرض %1$s–%2$s من %3$s', en: 'Showing %1$s–%2$s of %3$s' },
  agg_count_items: { ar: '%s فرصة', en: '%s opportunities' },
  agg_count_news: { ar: '%s خبر', en: '%s news items' },
  agg_results_for: { ar: 'نتائج: %s', en: 'Results: %s' },
  agg_no_results: { ar: 'لا نتائج', en: 'No results' },
  agg_retry: { ar: 'تعذّر تحميل البيانات', en: 'Could not load data' },
  agg_source_attribution: { ar: 'المصدر: %s', en: 'Source: %s' },
  agg_unverified_coverage: {
    ar: 'تُعرض الدول وفق تغطية مصادر موثّقة فقط.',
    en: 'Countries reflect verified source coverage only.',
  },
  agg_view_details: { ar: 'التفاصيل', en: 'Details' },
  agg_updated: { ar: 'آخر تحديث للبيانات: %s', en: 'Data last updated: %s' },
};

/**
 * Translate a dictionary key for a language (mirrors autojobs_t()).
 */
export function t(key: string, lang: Lang): string {
  const entry = strings[key];
  if (entry && entry[lang]) return entry[lang];
  if (entry && entry.en) return entry.en;
  return key;
}

/**
 * sprintf-style formatter that supports %s and %1$s / %2$s positional verbs.
 */
export function fmt(template: string, ...args: Array<string | number>): string {
  let i = 0;
  return template.replace(/%(\d+\$)?s/g, (_m, positional) => {
    if (positional) {
      const idx = parseInt(positional, 10) - 1;
      return String(args[idx] ?? '');
    }
    return String(args[i++] ?? '');
  });
}

/** Translate + format in one call. */
export function tf(key: string, lang: Lang, ...args: Array<string | number>): string {
  return fmt(t(key, lang), ...args);
}

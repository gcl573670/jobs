<?php
/**
 * Native bilingual engine: Arabic (RTL) and English (LTR).
 *
 * The active language is resolved from the `autojobs_lang` cookie, then from
 * the WordPress locale. Everything the theme prints goes through
 * autojobs_t(), so switching the cookie switches the whole interface.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Full translation dictionary for the theme (front-end and admin).
 *
 * @return array<string,array<string,string>>
 */
function autojobs_strings() {
	static $strings = null;

	if ( null !== $strings ) {
		return $strings;
	}

	$strings = array(
		/* ---------------------------------------------------------- Global */
		'skip_content'          => array( 'ar' => 'تخطَّ إلى المحتوى', 'en' => 'Skip to content' ),
		'toggle_theme'          => array( 'ar' => 'تبديل الوضع الليلي', 'en' => 'Toggle dark mode' ),
		'open_menu'             => array( 'ar' => 'فتح القائمة', 'en' => 'Open menu' ),
		'close_menu'            => array( 'ar' => 'إغلاق القائمة', 'en' => 'Close menu' ),
		'main_menu'             => array( 'ar' => 'القائمة الرئيسية', 'en' => 'Main menu' ),
		'mobile_menu'           => array( 'ar' => 'قائمة الجوال', 'en' => 'Mobile menu' ),
		'back_top'              => array( 'ar' => 'العودة إلى الأعلى', 'en' => 'Back to top' ),
		'browse_latest_jobs'    => array( 'ar' => 'تصفح أحدث الوظائف', 'en' => 'Browse Latest Jobs' ),
		'switch_language'       => array( 'ar' => 'تغيير اللغة', 'en' => 'Switch language' ),
		'advertisement'         => array( 'ar' => 'إعلان', 'en' => 'Advertisement' ),

		/* ------------------------------------------------------------- Nav */
		'nav_home'              => array( 'ar' => 'الرئيسية', 'en' => 'Home' ),
		'nav_jobs'              => array( 'ar' => 'الوظائف', 'en' => 'Jobs' ),
		'nav_blog'              => array( 'ar' => 'المدونة', 'en' => 'Blog' ),
		'nav_about'             => array( 'ar' => 'من نحن', 'en' => 'About' ),
		'nav_contact'           => array( 'ar' => 'اتصل بنا', 'en' => 'Contact' ),
		'all_jobs'              => array( 'ar' => 'كل الوظائف', 'en' => 'All Jobs' ),

		/* ------------------------------------------------------------ Hero */
		'hero_badge'            => array( 'ar' => 'تحديث تلقائي على مدار الساعة', 'en' => 'Automatically updated around the clock' ),
		'hero_title'            => array( 'ar' => 'وظائف جديدة كل يوم ابحث عن فرصتك القادمة', 'en' => 'Fresh jobs every day. Find your next opportunity.' ),
		'hero_subtitle'         => array( 'ar' => 'منصة توظيف عربية تجمع أحدث الوظائف من مختلف الدول والتخصصات وتحدّث نفسها على مدار الساعة.', 'en' => 'A bilingual job portal that gathers fresh openings from trusted sources across countries and industries, and updates itself around the clock.' ),
		'hero_count_badge'      => array( 'ar' => 'أكثر من +%s وظيفة متاحة اليوم', 'en' => '%s+ active jobs today' ),
		'hero_stat_jobs'        => array( 'ar' => 'وظيفة متاحة', 'en' => 'active jobs' ),
		'hero_stat_categories'  => array( 'ar' => 'تخصص وظيفي', 'en' => 'job categories' ),
		'hero_stat_countries'   => array( 'ar' => 'دولة ومنطقة', 'en' => 'countries' ),
		'last_update'           => array( 'ar' => 'آخر تحديث للوظائف %s', 'en' => 'Jobs updated %s' ),
		'time_minutes'          => array( 'ar' => 'منذ %s دقيقة', 'en' => '%s min ago' ),
		'time_hours'            => array( 'ar' => 'منذ %s ساعة', 'en' => '%s hours ago' ),
		'time_days'             => array( 'ar' => 'منذ %s يوم', 'en' => '%s days ago' ),
		'time_now'              => array( 'ar' => 'الآن', 'en' => 'just now' ),
		'trusted_sources'       => array( 'ar' => 'مصادر موثوقة', 'en' => 'Trusted sources' ),
		'source_label'          => array( 'ar' => 'المصدر: %s', 'en' => 'Source: %s' ),

		/* ---------------------------------------------------------- Filter */
		'filter_search_label'   => array( 'ar' => 'ابحث عن وظيفة', 'en' => 'Find a job' ),
		'filter_keyword_ph'     => array( 'ar' => 'المسمى الوظيفي أو الشركة…', 'en' => 'Job title or company…' ),
		'filter_category'       => array( 'ar' => 'التصنيف', 'en' => 'Category' ),
		'filter_location'       => array( 'ar' => 'الدولة / المدينة', 'en' => 'Country / City' ),
		'filter_type'           => array( 'ar' => 'نوع الدوام', 'en' => 'Job type' ),
		'all_categories'        => array( 'ar' => 'كل التصنيفات', 'en' => 'All categories' ),
		'all_locations'         => array( 'ar' => 'كل الدول', 'en' => 'All countries' ),
		'all_types'             => array( 'ar' => 'كل الأنواع', 'en' => 'All types' ),
		'search'                => array( 'ar' => 'بحث', 'en' => 'Search' ),
		'reset'                 => array( 'ar' => 'إعادة تعيين', 'en' => 'Reset' ),

		/* -------------------------------------------------------- Homepage */
		'latest_jobs'           => array( 'ar' => 'أحدث الوظائف', 'en' => 'Latest Jobs' ),
		'latest_jobs_sub'       => array( 'ar' => 'إعلانات حديثة من مصادر موثوقة، محدّثة باستمرار.', 'en' => 'Fresh listings from trusted sources, updated continuously.' ),
		'featured_jobs'         => array( 'ar' => 'وظائف مميزة', 'en' => 'Featured Jobs' ),
		'featured_jobs_sub'     => array( 'ar' => 'فرص مختارة بعناية من أحدث الإعلانات.', 'en' => 'A curated selection of standout opportunities.' ),
		'urgent'                => array( 'ar' => 'عاجل', 'en' => 'Urgent' ),
		'view_all_jobs'         => array( 'ar' => 'كل الوظائف', 'en' => 'All jobs' ),
		'explore_categories'    => array( 'ar' => 'ابحث حسب التخصص', 'en' => 'Browse by Category' ),
		'explore_categories_sub'=> array( 'ar' => 'اختر مجالك واطلع على الوظائف المتاحة فيه.', 'en' => 'Pick your field and see the openings inside it.' ),
		'jobs_by_country'       => array( 'ar' => 'وظائف حسب الدولة', 'en' => 'Jobs by Country' ),
		'category_jobs_count'   => array( 'ar' => '%s وظيفة', 'en' => '%s jobs' ),
		'how_it_works'          => array( 'ar' => 'كيف تجد وظيفتك؟', 'en' => 'How It Works' ),
		'how_it_works_sub'      => array( 'ar' => 'ثلاث خطوات بسيطة تفصلك عن فرصتك القادمة.', 'en' => 'Three simple steps between you and your next role.' ),
		'step1_title'           => array( 'ar' => 'صف وظيفتك', 'en' => 'Describe your job' ),
		'step1_text'            => array( 'ar' => 'اكتب المسمى الوظيفي، واختر التخصص والدولة ونوع الدوام من الفلاتر السريعة.', 'en' => 'Type a job title and set the category, country and employment type with the instant filters.' ),
		'step2_title'           => array( 'ar' => 'قارن الفرص', 'en' => 'Compare opportunities' ),
		'step2_text'            => array( 'ar' => 'راجع بطاقات الوظائف: الشركة، الموقع، الراتب، ونوع الدوام في نظرة واحدة سريعة.', 'en' => 'Scan each card for company, location, salary and work type at a glance.' ),
		'step3_title'           => array( 'ar' => 'قدّم بأمان', 'en' => 'Apply safely' ),
		'step3_text'            => array( 'ar' => 'انتقل إلى رابط التقديم الرسمي أو المصدر الأصلي، دون أي رسوم أو وسطاء.', 'en' => 'Go straight to the official application link or original source — no fees, no middlemen.' ),
		'companies_hiring'      => array( 'ar' => 'شركات تُوظّف الآن', 'en' => 'Companies Hiring Now' ),
		'companies_hiring_sub'  => array( 'ar' => 'أبرز الشركات التي نشرت وظائف جديدة هذا الأسبوع.', 'en' => 'Leading employers with fresh openings this week.' ),
		'career_advice'         => array( 'ar' => 'نصائح مهنية', 'en' => 'Career Advice' ),
		'career_advice_sub'     => array( 'ar' => 'مقالات تساعدك على التقدم في مسارك الوظيفي.', 'en' => 'Practical articles to move your career forward.' ),
		'all_articles'          => array( 'ar' => 'كل المقالات', 'en' => 'All articles' ),
		'read_article'          => array( 'ar' => 'اقرأ المقال', 'en' => 'Read article' ),
		'cta_title'             => array( 'ar' => 'وظيفتك القادمة تبعد نقرة واحدة', 'en' => 'Your next job is one click away' ),
		'cta_text'              => array( 'ar' => 'تصفح آلاف الفرص في مختلف التخصصات والدول، وحدّث سيرتك الذاتية اليوم.', 'en' => 'Browse thousands of openings across fields and countries, and refresh your CV today.' ),
		'start_browsing'        => array( 'ar' => 'ابدأ التصفح الآن', 'en' => 'Start browsing now' ),

		/* ------------------------------------------------------------ Jobs */
		'details'               => array( 'ar' => 'تفاصيل الوظيفة', 'en' => 'View job' ),
		'posted_ago'            => array( 'ar' => 'منذ %s', 'en' => '%s ago' ),
		'expired'               => array( 'ar' => 'منتهية', 'en' => 'Expired' ),
		'company_unknown'       => array( 'ar' => 'شركة غير معلنة', 'en' => 'Company not disclosed' ),
		'via_source'            => array( 'ar' => 'عبر %s', 'en' => 'via %s' ),
		'salary_negotiable'     => array( 'ar' => 'يُحدد في المقابلة', 'en' => 'Negotiable' ),
		'not_specified'         => array( 'ar' => 'غير محدد', 'en' => 'Not specified' ),
		'load_more'             => array( 'ar' => 'تحميل المزيد من الوظائف', 'en' => 'Load more jobs' ),
		'showing_x_of_y'        => array( 'ar' => 'عرض %1$s من %2$s وظيفة', 'en' => 'Showing %1$s of %2$s jobs' ),
		'no_jobs_title'         => array( 'ar' => 'لا توجد وظائف مطابقة', 'en' => 'No matching jobs' ),
		'no_jobs_text'          => array( 'ar' => 'جرّب كلمات بحث أقل، أو اختر تصنيفًا أو دولة أخرى، أو أعد تعيين الفلاتر.', 'en' => 'Try fewer keywords, choose another category or country, or reset the filters.' ),
		'view_all_jobs_btn'     => array( 'ar' => 'عرض كل الوظائف', 'en' => 'View all jobs' ),
		'job_archive_title'     => array( 'ar' => 'كل الوظائف', 'en' => 'All Jobs' ),
		'job_archive_text'      => array( 'ar' => 'تصفح جميع الوظائف المتاحة، وفلتر النتائج حسب التخصص والدولة ونوع الدوام.', 'en' => 'Browse every open role and filter results by category, country and employment type.' ),
		'archive_term_text'     => array( 'ar' => 'جميع الوظائف المتاحة ضمن «%s».', 'en' => 'Every open position inside “%s”.' ),
		'archive_count'         => array( 'ar' => '%s وظيفة', 'en' => '%s jobs' ),
		'no_archive_jobs'       => array( 'ar' => 'لا توجد وظائف في هذا القسم', 'en' => 'No jobs in this section' ),
		'no_archive_jobs_text'  => array( 'ar' => 'جرّب تصنيفًا آخر أو أزل الفلاتر لعرض جميع الوظائف المتاحة.', 'en' => 'Try another category or clear the filters to see everything.' ),
		'browse_archive'        => array( 'ar' => 'تصفح أرشيف الوظائف', 'en' => 'Browse the job archive' ),
		'prev_page'             => array( 'ar' => 'السابق', 'en' => 'Previous' ),
		'next_page'             => array( 'ar' => 'التالي', 'en' => 'Next' ),

		/* ------------------------------------------------------ Single job */
		'job_summary'           => array( 'ar' => 'ملخص الوظيفة', 'en' => 'Job Summary' ),
		'company'               => array( 'ar' => 'الشركة', 'en' => 'Company' ),
		'location'              => array( 'ar' => 'الموقع', 'en' => 'Location' ),
		'work_type'             => array( 'ar' => 'نوع الدوام', 'en' => 'Employment type' ),
		'salary'                => array( 'ar' => 'الراتب', 'en' => 'Salary' ),
		'published'             => array( 'ar' => 'تاريخ النشر', 'en' => 'Date posted' ),
		'deadline'              => array( 'ar' => 'آخر موعد', 'en' => 'Deadline' ),
		'published_on'          => array( 'ar' => 'نُشرت: %s', 'en' => 'Posted: %s' ),
		'deadline_on'           => array( 'ar' => 'آخر موعد: %s', 'en' => 'Deadline: %s' ),
		'apply_title'           => array( 'ar' => 'هل أنت مهتم بهذه الوظيفة؟', 'en' => 'Interested in this job?' ),
		'apply_text'            => array( 'ar' => 'اضغط الزر أدناه للانتقال إلى صفحة التقديم الرسمية. لا نطلب منك أي بيانات دفع، ولم ولن نطلب رسومًا مقابل التقديم.', 'en' => 'Use the button below to continue to the official application page. We never ask for payment details, and we never charge applicants a fee.' ),
		'apply_secure'          => array( 'ar' => 'تقديم آمن ومجاني', 'en' => 'Secure, free application' ),
		'get_apply_link'        => array( 'ar' => 'الحصول على رابط التقديم', 'en' => 'Get application link' ),
		'get_apply_email'       => array( 'ar' => 'إظهار البريد الإلكتروني للتقديم', 'en' => 'Show application email' ),
		'apply_hint'            => array( 'ar' => 'سيظهر رابط التقديم بعد ثوانٍ قليلة.', 'en' => 'The application link appears in a few seconds.' ),
		'apply_preparing'       => array( 'ar' => 'جارٍ تجهيز رابط التقديم…', 'en' => 'Preparing your application link…' ),
		'apply_now'             => array( 'ar' => 'التقديم على الوظيفة الآن', 'en' => 'Apply for this job now' ),
		'apply_email_btn'       => array( 'ar' => 'أرسل سيرتك الذاتية بالبريد', 'en' => 'Send your CV by email' ),
		'copy_apply_link'       => array( 'ar' => 'نسخ رابط التقديم', 'en' => 'Copy application link' ),
		'apply_safety'          => array( 'ar' => 'احذر من أي جهة تطلب منك دفع رسوم أو مشاركة بيانات بنكية مقابل وظيفة.', 'en' => 'Never pay a fee or share bank details to get a job.' ),
		'apply_expired_title'   => array( 'ar' => 'انتهت مدة التقديم على هذه الوظيفة', 'en' => 'The application period has ended' ),
		'apply_expired_text'    => array( 'ar' => 'قد يكون الإعلان ما زال متاحًا على المصدر الأصلي. يمكنك مراجعته، أو تصفح وظائف مشابهة أدناه.', 'en' => 'The listing may still be live at its original source. You can check it, or browse similar jobs below.' ),
		'view_original'         => array( 'ar' => 'عرض الإعلان الأصلي', 'en' => 'View original listing' ),
		'browse_other_jobs'     => array( 'ar' => 'تصفح وظائف أخرى', 'en' => 'Browse other jobs' ),
		'no_apply_title'        => array( 'ar' => 'طريقة التقديم', 'en' => 'How to apply' ),
		'no_apply_text'         => array( 'ar' => 'لم يُضف رابط تقديم مباشر لهذه الوظيفة. راجع تفاصيل الإعلان أعلاه أو صفحة المصدر للاطلاع على طريقة التقديم.', 'en' => 'No direct application link was provided for this job. Review the listing above or the source page for application details.' ),
		'visit_source'          => array( 'ar' => 'زيارة صفحة المصدر', 'en' => 'Visit the source page' ),
		'source_note'           => array( 'ar' => 'تم جمع هذه الوظيفة تلقائيًا من مصدرها المعلن. للتأكد من التفاصيل والتقديم الرسمي، راجع الصفحة الأصلية:', 'en' => 'This job was collected automatically from its published source. For full details and official application, check the original page:' ),
		'source_original'       => array( 'ar' => 'المصدر الأصلي', 'en' => 'original source' ),
		'share_job'             => array( 'ar' => 'شارك الوظيفة:', 'en' => 'Share this job:' ),
		'share_article'         => array( 'ar' => 'شارك المقال:', 'en' => 'Share this article:' ),
		'whatsapp'              => array( 'ar' => 'واتساب', 'en' => 'WhatsApp' ),
		'telegram'              => array( 'ar' => 'تيليجرام', 'en' => 'Telegram' ),
		'facebook'              => array( 'ar' => 'فيسبوك', 'en' => 'Facebook' ),
		'copy_link'             => array( 'ar' => 'نسخ الرابط', 'en' => 'Copy link' ),
		'copied'                => array( 'ar' => 'تم النسخ!', 'en' => 'Copied!' ),
		'share'                 => array( 'ar' => 'مشاركة', 'en' => 'Share' ),
		'related_jobs'          => array( 'ar' => 'وظائف مشابهة', 'en' => 'Similar Jobs' ),
		'sidebar_cta_title'     => array( 'ar' => 'لم تجد الوظيفة المناسبة؟', 'en' => 'Not the right role?' ),
		'sidebar_cta_text'      => array( 'ar' => 'تصفح مئات الفرص الأخرى في مختلف التخصصات والدول، وحدّث البحث حسب اهتمامك.', 'en' => 'Explore hundreds of other openings across fields and countries and refine your search.' ),
		'apply_for_job'         => array( 'ar' => 'التقديم على الوظيفة', 'en' => 'Apply for this job' ),
		'expired_cta'           => array( 'ar' => 'انتهت مدة التقديم', 'en' => 'Applications closed' ),
		'apply_note'            => array( 'ar' => 'التقديم مجاني تمامًا — لا رسوم على الباحثين عن عمل.', 'en' => 'Applying is completely free — no fees for candidates.' ),

		'cookie_notice'         => array( 'ar' => 'نستخدم ملفات تعريف الارتباط لتشغيل الموقع وتذكّر تفضيلاتك وقياس الأداء. يمكنك معرفة التفاصيل أو رفض الملفات غير الضرورية.', 'en' => 'We use cookies to run the site, remember your preferences and measure performance. You can read the details or decline non-essential cookies.' ),
		'cookie_accept'         => array( 'ar' => 'موافق، متابعة', 'en' => 'Accept and continue' ),
		'cookie_more'           => array( 'ar' => 'سياسة الكوكيز', 'en' => 'Cookie policy' ),

		/* ---------------------------------------------------- Sidebar/widgets */
		'sidebar_trending'      => array( 'ar' => 'التصنيفات الرائجة', 'en' => 'Trending Categories' ),
		'sidebar_countries'     => array( 'ar' => 'وظائف حسب الدولة', 'en' => 'Jobs by Country' ),
		'sidebar_tips'          => array( 'ar' => 'أحدث النصائح', 'en' => 'Recent Career Tips' ),
		'sidebar_latest_jobs'   => array( 'ar' => 'أحدث الوظائف', 'en' => 'Latest Jobs' ),
		'sidebar_alerts'        => array( 'ar' => 'تنبيهات الوظائف', 'en' => 'Job Alerts' ),
		'sidebar_alerts_text'   => array( 'ar' => 'اشترك لتصلك أحدث الوظائف المناسبة لتخصصك على بريدك.', 'en' => 'Subscribe and get fresh matching jobs delivered to your inbox.' ),
		'email_placeholder'     => array( 'ar' => 'بريدك الإلكتروني', 'en' => 'Your email address' ),
		'subscribe'             => array( 'ar' => 'اشتراك', 'en' => 'Subscribe' ),
		'subscribing'           => array( 'ar' => 'جارٍ الاشتراك…', 'en' => 'Subscribing…' ),
		'subscribed'            => array( 'ar' => 'تم الاشتراك! ستصلك أحدث الوظائف قريبًا.', 'en' => 'You are subscribed! Fresh jobs will reach you soon.' ),
		'invalid_email'         => array( 'ar' => 'يرجى إدخال بريد إلكتروني صالح.', 'en' => 'Please enter a valid email address.' ),
		'already_subscribed'    => array( 'ar' => 'أنت مشترك بالفعل بهذا البريد.', 'en' => 'This email is already subscribed.' ),
		'subscribe_error'       => array( 'ar' => 'تعذّر إتمام الاشتراك. حاول مرة أخرى.', 'en' => 'Could not complete the subscription. Please try again.' ),

		/* --------------------------------------------------------- Contact */
		'contact_name'          => array( 'ar' => 'الاسم الكامل', 'en' => 'Full name' ),
		'contact_email'         => array( 'ar' => 'البريد الإلكتروني', 'en' => 'Email address' ),
		'contact_subject'       => array( 'ar' => 'الموضوع', 'en' => 'Subject' ),
		'contact_message'       => array( 'ar' => 'رسالتك', 'en' => 'Your message' ),
		'contact_name_ph'       => array( 'ar' => 'اكتب اسمك', 'en' => 'Your name' ),
		'contact_subject_ph'    => array( 'ar' => 'استفسار عام', 'en' => 'General enquiry' ),
		'contact_message_ph'    => array( 'ar' => 'اكتب تفاصيل رسالتك هنا…', 'en' => 'Write your message here…' ),
		'contact_spam'          => array( 'ar' => 'اترك هذا الحقل فارغًا', 'en' => 'Leave this field empty' ),
		'send_message'          => array( 'ar' => 'إرسال الرسالة', 'en' => 'Send message' ),
		'sending'               => array( 'ar' => 'جارٍ الإرسال…', 'en' => 'Sending…' ),
		'contact_success'       => array( 'ar' => 'شكرًا لك! وصلت رسالتك وسنرد عليك في أقرب وقت.', 'en' => 'Thank you! Your message arrived and we will reply shortly.' ),
		'contact_invalid'       => array( 'ar' => 'يرجى تعبئة الاسم والبريد الإلكتروني والرسالة بشكل صحيح.', 'en' => 'Please fill in your name, a valid email and a message.' ),
		'contact_rate'          => array( 'ar' => 'تم إرسال عدد كبير من الرسائل. حاول لاحقًا.', 'en' => 'Too many messages were sent from this connection. Try again later.' ),
		'contact_error'         => array( 'ar' => 'تعذّر إرسال الرسالة الآن. يمكنك مراسلتنا مباشرة عبر البريد الإلكتروني.', 'en' => 'The message could not be sent right now. You can email us directly.' ),
		'contact_info'          => array( 'ar' => 'معلومات التواصل', 'en' => 'Contact information' ),
		'working_hours'         => array( 'ar' => 'ساعات العمل', 'en' => 'Office hours' ),
		'working_hours_value'   => array( 'ar' => 'من الأحد إلى الخميس، من 9 صباحًا حتى 5 مساءً بتوقيت مكة المكرمة.', 'en' => 'Sunday to Thursday, 9am to 5pm (Makkah time).' ),
		'no_fees_note'          => array( 'ar' => 'ملاحظة: لا نطلب من المتقدمين أي رسوم، ولا نطلب بيانات بنكية أو بطاقات دفع في أي مرحلة. أي رسالة تطلب ذلك ليست منّا.', 'en' => 'Note: we never charge candidates and never request bank or card details at any stage. Any message asking for them is not from us.' ),

		/* --------------------------------------------------- Search / 404 */
		'search_title'          => array( 'ar' => 'نتائج البحث', 'en' => 'Search Results' ),
		'search_found'          => array( 'ar' => 'عثرنا على %1$s نتيجة تطابق «%2$s».', 'en' => 'We found %1$s results matching “%2$s”.' ),
		'search_placeholder'    => array( 'ar' => 'ابحث عن وظيفة أو مقال…', 'en' => 'Search jobs or articles…' ),
		'articles_and_tips'     => array( 'ar' => 'المقالات والنصائح', 'en' => 'Articles & Tips' ),
		'search_no_jobs'        => array( 'ar' => 'جرّب كلمات بحث أخرى أو تصفح التصنيفات.', 'en' => 'Try other keywords or browse the categories.' ),
		'not_found_title'       => array( 'ar' => 'لم نجد هذه الصفحة', 'en' => 'We could not find that page' ),
		'not_found_text'        => array( 'ar' => 'قد يكون الرابط قديمًا أو أن الوظيفة أُزيلت. جرّب البحث عن وظيفة أخرى أو تصفح أحدث الإعلانات.', 'en' => 'The link may be outdated or the job may have been removed. Search for another role or browse the latest listings.' ),
		'breadcrumb'            => array( 'ar' => 'مسار التصفح', 'en' => 'Breadcrumb' ),
		'page_not_found'        => array( 'ar' => 'الصفحة غير موجودة', 'en' => 'Page not found' ),
		'search_results_for'    => array( 'ar' => 'نتائج البحث عن: %s', 'en' => 'Search results for: %s' ),
		'reading_time'          => array( 'ar' => '%s دقيقة قراءة', 'en' => '%s min read' ),

		/* ---------------------------------------------------------- Footer */
		'quick_links'           => array( 'ar' => 'روابط سريعة', 'en' => 'Quick Links' ),
		'categories'            => array( 'ar' => 'التصنيفات', 'en' => 'Categories' ),
		'site_links'            => array( 'ar' => 'الموقع', 'en' => 'Site' ),
		'footer_about'          => array( 'ar' => 'منصة توظيف عربية تجمع الوظائف من المصادر الرسمية وتنشرها مجانًا للباحثين عن عمل، دون أي رسوم على المتقدمين.', 'en' => 'A bilingual job portal that collects vacancies from official sources and lists them free of charge to candidates.' ),
		'all_rights'            => array( 'ar' => '© %1$s %2$s. جميع الحقوق محفوظة.', 'en' => '© %1$s %2$s. All rights reserved.' ),
		'footer_note'           => array( 'ar' => 'لا نطلب من المتقدمين أي رسوم. المحتوى لأغراض إعلامية، ويُرجى مراجعة المصدر الرسمي لكل وظيفة.', 'en' => 'We never charge applicants. Content is informational; always verify each job at its official source.' ),
		'search_site'           => array( 'ar' => 'بحث في الموقع', 'en' => 'Search the site' ),

		/* ------------------------------------------------------ Admin: importer */
		'admin_import_title'    => array( 'ar' => 'السحب التلقائي للوظائف', 'en' => 'Auto-Import Jobs' ),
		'admin_automation'      => array( 'ar' => 'حالة الأتمتة', 'en' => 'Automation status' ),
		'admin_cycle'           => array( 'ar' => 'الدورة الحالية: كل %d ساعة.', 'en' => 'Current cycle: every %d hours.' ),
		'admin_next_run'        => array( 'ar' => 'التشغيل القادم: %s', 'en' => 'Next run: %s' ),
		'admin_no_schedule'     => array( 'ar' => 'لم تُجدول أي دورة بعد.', 'en' => 'No cycle scheduled yet.' ),
		'admin_last_run'        => array( 'ar' => 'آخر تشغيل: %1$s — وظائف جديدة: %2$d، مكررة: %3$d.', 'en' => 'Last run: %1$s — new jobs: %2$d, duplicates: %3$d.' ),
		'admin_run_now'         => array( 'ar' => 'تشغيل السحب الآن', 'en' => 'Run import now' ),
		'admin_running'         => array( 'ar' => 'جارٍ السحب… قد يستغرق بضع ثوانٍ.', 'en' => 'Importing… this can take a few seconds.' ),
		'admin_connection_error'=> array( 'ar' => 'تعذّر الاتصال بالخادم.', 'en' => 'Could not reach the server.' ),
		'admin_new_jobs'        => array( 'ar' => 'وظائف جديدة: %s', 'en' => 'New jobs: %s' ),
		'admin_duplicates'      => array( 'ar' => 'مكررة: %s', 'en' => 'Duplicates: %s' ),
		'admin_alerts'          => array( 'ar' => 'تنبيهات:', 'en' => 'Notices:' ),
		'admin_how'             => array( 'ar' => 'كيف يعمل؟', 'en' => 'How it works' ),
		'admin_how_1'           => array( 'ar' => 'أضف روابط مصادر RSS/Atom الخاصة بالوظائف.', 'en' => 'Add RSS/Atom feeds that publish job listings.' ),
		'admin_how_2'           => array( 'ar' => 'اختر التصنيف والدولة ونوع الدوام لكل مصدر.', 'en' => 'Map each feed to a category, country and employment type.' ),
		'admin_how_3'           => array( 'ar' => 'يعمل السحب تلقائيًا حسب الدورة المحددة، ويمكنك التشغيل الفوري.', 'en' => 'The importer runs on your schedule, and you can trigger it instantly.' ),
		'admin_how_4'           => array( 'ar' => 'يُمنع التكرار عبر رابط المصدر وبصمة العنوان، وتُولَّد صور غلاف تلقائيًا.', 'en' => 'Duplicates are blocked by source URL and title hash, and cover images are generated automatically.' ),
		'admin_frequency'       => array( 'ar' => 'تكرار السحب التلقائي', 'en' => 'Automatic import frequency' ),
		'admin_every_hours'     => array( 'ar' => 'كل %d ساعة', 'en' => 'Every %d hours' ),
		'admin_sources'         => array( 'ar' => 'مصادر الوظائف', 'en' => 'Job sources' ),
		'admin_feed_url'        => array( 'ar' => 'رابط المصدر (RSS / Atom)', 'en' => 'Feed URL (RSS / Atom)' ),
		'admin_feed_name'       => array( 'ar' => 'اسم المصدر', 'en' => 'Source name' ),
		'admin_category'        => array( 'ar' => 'التصنيف', 'en' => 'Category' ),
		'admin_location'        => array( 'ar' => 'الدولة', 'en' => 'Country' ),
		'admin_type'            => array( 'ar' => 'نوع الدوام', 'en' => 'Job type' ),
		'admin_enabled'         => array( 'ar' => 'مفعّل', 'en' => 'Enabled' ),
		'admin_delete'          => array( 'ar' => 'حذف', 'en' => 'Delete' ),
		'admin_no_taxonomy'     => array( 'ar' => 'بدون تصنيف', 'en' => 'No category' ),
		'admin_no_location'     => array( 'ar' => 'بدون تحديد', 'en' => 'No location' ),
		'admin_empty_row_hint'  => array( 'ar' => 'الصف الأخير فارغ لإضافة مصدر جديد. اتركه فارغًا إن لم ترغب بإضافة مصدر.', 'en' => 'The last row is empty for adding a new source. Leave it blank if you do not need one.' ),
		'admin_save_settings'   => array( 'ar' => 'حفظ الإعدادات', 'en' => 'Save settings' ),
		'admin_saved'           => array( 'ar' => 'تم حفظ إعدادات السحب التلقائي بنجاح.', 'en' => 'Auto-import settings saved.' ),
		'admin_no_feeds'        => array( 'ar' => 'لا يوجد أي مصدر مفعّل. أضف مصدرًا وفعّله أولًا.', 'en' => 'No enabled feeds. Add and enable a source first.' ),
		'admin_locked'          => array( 'ar' => 'عملية سحب سابقة لا تزال قيد التنفيذ.', 'en' => 'A previous import is still running.' ),
		'admin_feed_error'      => array( 'ar' => 'تعذّر قراءة المصدر %1$s: %2$s', 'en' => 'Could not read feed %1$s: %2$s' ),
		'admin_post_error'      => array( 'ar' => 'تعذّر حفظ الوظيفة: %s', 'en' => 'Could not save the job: %s' ),
		'admin_access_denied'   => array( 'ar' => 'ليس لديك صلاحية لهذا الإجراء.', 'en' => 'You do not have permission for this action.' ),

		/* -------------------------------------------------------- Admin: setup */
		'setup_title'           => array( 'ar' => 'تهيئة أدسنس والبيانات', 'en' => 'AdSense & Demo Setup' ),
		'setup_legal'           => array( 'ar' => '1. الصفحات القانونية', 'en' => '1. Legal pages' ),
		'setup_legal_text'      => array( 'ar' => 'ينشئ هذا الزر الصفحات الخمس المطلوبة لأدسنس بالعربية والإنجليزية، ويربطها بالتذييل تلقائيًا. الصفحات الموجودة لن تُكرر.', 'en' => 'Creates the five AdSense-required pages in Arabic and English and links them in the footer automatically. Existing pages are kept.' ),
		'setup_create_legal'    => array( 'ar' => 'إنشاء الصفحات القانونية الآن', 'en' => 'Create legal pages now' ),
		'setup_exists'          => array( 'ar' => 'موجودة', 'en' => 'Exists' ),
		'setup_demo'            => array( 'ar' => '2. البيانات التجريبية', 'en' => '2. Demo content' ),
		'setup_demo_text'       => array( 'ar' => 'يضيف 24 وظيفة واقعية ثنائية اللغة و8 مقالات مهنية أصلية بصور موضوعية معبّرة عن كل مقال، إضافة إلى المدونة والقوائم والصفحات القانونية، ليكون الموقع مكتمل المحتوى قبل التقديم لأدسنس.', 'en' => 'Adds 24 realistic bilingual job listings and 8 original career articles with topic-specific imagery, plus the blog, menus and legal pages, so the site is complete before applying to AdSense.' ),
		'setup_demo_count'      => array( 'ar' => 'الوظائف التجريبية الموجودة حاليًا: %d', 'en' => 'Demo jobs currently available: %d' ),
		'setup_import_demo'     => array( 'ar' => 'استيراد البيانات التجريبية الآن', 'en' => 'Import demo content now' ),
		'setup_ads'             => array( 'ar' => '3. مساحات الإعلانات والروابط', 'en' => '3. Ad slots & quick links' ),
		'setup_ads_text'        => array( 'ar' => 'أضف أكواد أدسنس من: تخصيص ← مساحات إعلانات أدسنس. ثم راجع:', 'en' => 'Add AdSense code in Customizer → AdSense slots. Then review:' ),
		'setup_ads_link'        => array( 'ar' => 'مساحات إعلانات أدسنس', 'en' => 'AdSense slots' ),
		'setup_importer_link'   => array( 'ar' => 'إعدادات السحب التلقائي للوظائف', 'en' => 'Auto-import settings' ),
		'setup_menus_link'      => array( 'ar' => 'قوائم الموقع', 'en' => 'Site menus' ),
		'setup_done_legal'      => array( 'ar' => 'تم إنشاء الصفحات القانونية وربطها بتذييل الموقع.', 'en' => 'Legal pages created and linked in the footer.' ),
		'setup_done_demo'       => array( 'ar' => 'تم استيراد الوظائف والمقالات التجريبية بنجاح.', 'en' => 'Demo jobs and articles imported successfully.' ),
		'setup_subscribers'     => array( 'ar' => 'المشتركون في تنبيهات الوظائف: %d', 'en' => 'Job alert subscribers: %d' ),
		'setup_language'        => array( 'ar' => 'لغة الواجهة الحالية', 'en' => 'Current interface language' ),
		'setup_language_hint'   => array( 'ar' => 'يمكن تغيير اللغة من زر AR | EN في واجهة الموقع؛ واجهة الإدارة تتبع نفس اللغة.', 'en' => 'Switch languages with the AR | EN pill on the site; the admin screens follow the same choice.' ),
	);

	return $strings;
}

/**
 * Active interface language.
 *
 * @return string 'ar' or 'en'.
 */
function autojobs_lang() {
	static $lang = null;

	if ( null !== $lang ) {
		return $lang;
	}

	// The WordPress dashboard (Customizer, importer, setup screens) is always
	// Arabic so the owner configures the theme in one language. The front end
	// keeps following the visitor cookie / site locale.
	if ( is_admin() && ! wp_doing_ajax() ) {
		$lang = 'ar';

		return $lang;
	}

	if ( isset( $_COOKIE['autojobs_lang'] ) ) {
		$cookie = strtolower( substr( sanitize_text_field( wp_unslash( $_COOKIE['autojobs_lang'] ) ), 0, 2 ) );

		if ( in_array( $cookie, array( 'ar', 'en' ), true ) ) {
			$lang = $cookie;

			return $lang;
		}
	}

	$locale = function_exists( 'get_locale' ) ? get_locale() : 'en_US';
	$lang   = ( 0 === strpos( (string) $locale, 'ar' ) ) ? 'ar' : 'en';

	return $lang;
}

/**
 * Make WordPress core follow the visitor language too (widget dates, core
 * strings, feeds), so no Arabic leaks into the English view and vice versa.
 *
 * @param string $locale Current locale.
 * @return string
 */
function autojobs_filter_locale( $locale ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $locale;
	}

	return 'en' === autojobs_lang() ? 'en_US' : 'ar';
}
add_filter( 'determine_locale', 'autojobs_filter_locale', 20 );

/**
 * English site name and tagline in RSS feeds.
 *
 * @param string $info Blog info value.
 * @param string $show Requested field.
 * @return string
 */
function autojobs_filter_bloginfo_rss( $info, $show ) {
	if ( 'en' !== autojobs_lang() ) {
		return $info;
	}

	if ( 'name' === $show ) {
		return autojobs_site_name();
	}

	if ( 'description' === $show ) {
		return autojobs_site_tagline();
	}

	return $info;
}
add_filter( 'get_bloginfo_rss', 'autojobs_filter_bloginfo_rss', 10, 2 );

/**
 * Whether the active language is right-to-left.
 *
 * @return bool
 */
function autojobs_is_rtl() {
	return 'ar' === autojobs_lang();
}

/**
 * Translate a dictionary key.
 *
 * @param string $key Translation key.
 * @return string
 */
function autojobs_t( $key ) {
	$strings = autojobs_strings();
	$lang    = autojobs_lang();

	if ( isset( $strings[ $key ][ $lang ] ) ) {
		return $strings[ $key ][ $lang ];
	}

	if ( isset( $strings[ $key ]['en'] ) ) {
		return $strings[ $key ]['en'];
	}

	return $key;
}

/**
 * Bilingual text helper for inline strings (used by admin screens).
 *
 * @param string $ar Arabic text.
 * @param string $en English text.
 * @return string
 */
function autojobs_text( $ar, $en ) {
	return 'ar' === autojobs_lang() ? $ar : $en;
}

/**
 * English replacement for the Arabic site name.
 *
 * Word-for-word mapping of the installed Arabic site name; when no complete
 * mapping exists the neutral brand name is used so the English view never
 * falls back to Arabic text.
 *
 * @return string
 */
function autojobs_site_name_en_default() {
	$map = array(
		'وظائف'    => 'Jobs',
		'وظيفة'    => 'Job',
		'برو'      => 'Pro',
		'موقع'     => 'Site',
		'توظيف'    => 'Employment',
		'العربية'  => 'Arabic',
		'عربي'     => 'Arabic',
		'عالمية'   => 'Global',
		'عالمي'    => 'Global',
		'السعودية' => 'Saudi',
		'مصر'      => 'Egypt',
		'أونلاين'  => 'Online',
		'اونلاين'  => 'Online',
		'أخبار'    => 'News',
		'نيوز'     => 'News',
		'خدمات'    => 'Services',
	);

	$name  = trim( (string) get_option( 'blogname' ) );
	$words = preg_split( '/\s+/u', $name, -1, PREG_SPLIT_NO_EMPTY );
	$out   = array();

	foreach ( (array) $words as $word ) {
		if ( isset( $map[ $word ] ) ) {
			$out[] = $map[ $word ];
			continue;
		}

		if ( function_exists( 'autojobs_has_arabic' ) && autojobs_has_arabic( $word ) ) {
			return 'Jobs Pro';
		}

		$out[] = $word;
	}

	return $out ? implode( ' ', $out ) : 'Jobs Pro';
}

/**
 * Site name in the active language.
 *
 * @return string
 */
function autojobs_site_name() {
	if ( 'ar' === autojobs_lang() ) {
		return (string) get_option( 'blogname' );
	}

	$name = trim( (string) get_theme_mod( 'autojobs_site_name_en', '' ) );

	if ( '' === $name || ( function_exists( 'autojobs_has_arabic' ) && autojobs_has_arabic( $name ) ) ) {
		$name = autojobs_site_name_en_default();
	}

	return $name;
}

/**
 * Site tagline in the active language.
 *
 * @return string
 */
function autojobs_site_tagline() {
	if ( 'ar' === autojobs_lang() ) {
		return (string) get_option( 'blogdescription' );
	}

	$tagline = trim( (string) get_theme_mod( 'autojobs_site_tagline_en', 'Trusted jobs from leading global and regional sources — updated automatically.' ) );

	if ( function_exists( 'autojobs_has_arabic' ) && autojobs_has_arabic( $tagline ) ) {
		$tagline = 'Trusted jobs from leading global and regional sources — updated automatically.';
	}

	return $tagline;
}

/**
 * Translate a short interface label between Arabic and English.
 *
 * Used for menu labels, page titles and editable footer text, which are typed
 * once in the Customizer or the Menus screen and must follow the visitor
 * language without a second copy.
 *
 * @param string      $text Text to translate.
 * @param string|null $to   Target language; defaults to the active one.
 * @return string
 */
function autojobs_translate_label( $text, $to = null ) {
	$text = trim( wp_strip_all_tags( (string) $text ) );
	$to   = $to ? $to : autojobs_lang();

	if ( '' === $text ) {
		return '';
	}

	$has_arabic = function_exists( 'autojobs_has_arabic' ) ? autojobs_has_arabic( $text ) : (bool) preg_match( '/[\x{0600}-\x{06FF}]/u', $text );

	if ( ( 'ar' === $to && $has_arabic ) || ( 'en' === $to && ! $has_arabic ) ) {
		return $text;
	}

	$extra = array(
		'من نحن'             => 'About us',
		'اتصل بنا'           => 'Contact us',
		'سياسة الخصوصية'     => 'Privacy Policy',
		'اتفاقية الاستخدام'  => 'Terms of Use',
		'إخلاء المسؤولية'    => 'Disclaimer',
		'سياسة الكوكيز'      => 'Cookie Policy',
		'سياسة التحرير'      => 'Editorial Policy',
		'الأسئلة الشائعة'    => 'FAQ',
	);

	$pairs = 'en' === $to ? $extra : array_flip( $extra );
	$pairs = array_merge( $pairs, array() );

	foreach ( $pairs as $source => $target ) {
		if ( 0 === strcasecmp( trim( (string) $source ), $text ) ) {
			return (string) $target;
		}
	}

	foreach ( autojobs_strings() as $pair ) {
		$source = isset( $pair[ 'ar' === $to ? 'en' : 'ar' ] ) ? trim( (string) $pair[ 'ar' === $to ? 'en' : 'ar' ] ) : '';

		if ( '' !== $source && 0 === strcasecmp( $source, $text ) && isset( $pair[ $to ] ) ) {
			return (string) $pair[ $to ];
		}
	}

	return $text;
}

/**
 * Localized title of a page or post (menu labels, page headings).
 *
 * @param int    $post_id Post ID.
 * @param string $fallback Current title.
 * @return string
 */
function autojobs_post_label( $post_id, $fallback = '' ) {
	$post_id = (int) $post_id;
	$lang    = autojobs_lang();
	$title   = (string) get_post_meta( $post_id, '_aj_title_' . $lang, true );

	if ( '' === $title ) {
		$title = (string) $fallback;
	}

	if ( '' === $title ) {
		$title = (string) get_the_title( $post_id );
	}

	return autojobs_translate_label( $title, $lang );
}

/**
 * Point the navigation menus at the counterpart language pages and translate
 * their labels, so the English header is fully English and linked to the
 * English legal pages (and vice versa).
 *
 * @param array $items Menu items.
 * @return array
 */
function autojobs_localize_menu_items( $items ) {
	if ( is_admin() || ! is_array( $items ) || ! $items ) {
		return $items;
	}

	$lang = autojobs_lang();
	$map  = autojobs_legal_map();
	$by_ar = array();
	$by_en = array();

	foreach ( $map as $key => $entry ) {
		$by_ar[ $entry['ar'] ] = $key;
		$by_en[ $entry['en'] ] = $key;
	}

	foreach ( $items as $item ) {
		if ( ! is_object( $item ) ) {
			continue;
		}

		$slug = '';

		if ( 'page' === $item->object && ! empty( $item->object_id ) ) {
			$slug = (string) get_post_field( 'post_name', $item->object_id );
		} elseif ( ! empty( $item->url ) ) {
			$path = wp_parse_url( $item->url, PHP_URL_PATH );
			$slug = $path ? trim( (string) $path, '/' ) : '';
		}

		if ( '' !== $slug ) {
			$target_slug = '';

			if ( 'ar' === $lang && isset( $by_en[ $slug ] ) ) {
				$target_slug = $map[ $by_en[ $slug ] ]['ar'];
			} elseif ( 'en' === $lang && isset( $by_ar[ $slug ] ) ) {
				$target_slug = $map[ $by_ar[ $slug ] ]['en'];
			}

			if ( '' !== $target_slug && $target_slug !== $slug ) {
				$page = get_page_by_path( $target_slug );

				if ( $page instanceof WP_Post ) {
					$item->object_id = $page->ID;
					$item->url       = get_permalink( $page );
					$item->title     = autojobs_post_label( $page->ID, $page->post_title );
					continue;
				}
			}
		}

		if ( 'page' === $item->object && ! empty( $item->object_id ) ) {
			$item->title = autojobs_post_label( $item->object_id, $item->title );
		} else {
			$item->title = autojobs_translate_label( $item->title, $lang );
		}
	}

	return $items;
}
add_filter( 'wp_nav_menu_objects', 'autojobs_localize_menu_items', 10 );

/**
 * Translate page headings that were typed in the other language.
 *
 * @param string $title Page title.
 * @param int    $post_id Post ID.
 * @return string
 */
function autojobs_filter_page_title( $title, $post_id = 0 ) {
	if ( is_admin() || ! $post_id ) {
		return $title;
	}

	if ( ! in_array( get_post_type( $post_id ), array( 'page', 'post' ), true ) ) {
		return $title;
	}

	return autojobs_post_label( $post_id, $title );
}
add_filter( 'the_title', 'autojobs_filter_page_title', 10, 2 );

/**
 * Persist the language choice and redirect to the matching page.
 *
 * @return void
 */
function autojobs_handle_language_switch() {
	if ( empty( $_GET['autojobs_lang'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	$lang = sanitize_key( wp_unslash( $_GET['autojobs_lang'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( ! in_array( $lang, array( 'ar', 'en' ), true ) ) {
		return;
	}

	$expires = time() + YEAR_IN_SECONDS;
	$path    = defined( 'COOKIEPATH' ) && COOKIEPATH ? COOKIEPATH : '/';
	$domain  = defined( 'COOKIE_DOMAIN' ) ? COOKIE_DOMAIN : '';

	setcookie(
		'autojobs_lang',
		$lang,
		array(
			'expires'  => $expires,
			'path'     => $path,
			'domain'   => $domain,
			'secure'   => is_ssl(),
			'httponly' => false,
			'samesite' => 'Lax',
		)
	);

	$_COOKIE['autojobs_lang'] = $lang;

	$redirect = isset( $_GET['autojobs_redirect'] ) ? esc_url_raw( wp_unslash( $_GET['autojobs_redirect'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( $redirect ) {
		$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );
	}

	if ( ! $redirect ) {
		$redirect = wp_validate_redirect( remove_query_arg( 'autojobs_lang' ), home_url( '/' ) );
	}

	if ( ! $redirect ) {
		$redirect = home_url( '/' );
	}

	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'init', 'autojobs_handle_language_switch', 1 );

/**
 * Map of bilingual legal pages.
 *
 * @return array<string,array<string,string>>
 */
function autojobs_legal_map() {
	return array(
		'about'   => array( 'ar' => 'about-us', 'en' => 'about-us-en' ),
		'contact' => array( 'ar' => 'contact-us', 'en' => 'contact-us-en' ),
		'privacy' => array( 'ar' => 'privacy-policy', 'en' => 'privacy-policy-en' ),
		'terms'   => array( 'ar' => 'terms-of-use', 'en' => 'terms-of-use-en' ),
		'disclaimer' => array( 'ar' => 'disclaimer', 'en' => 'disclaimer-en' ),
		'cookies'    => array( 'ar' => 'cookie-policy', 'en' => 'cookie-policy-en' ),
		'editorial'  => array( 'ar' => 'editorial-policy', 'en' => 'editorial-policy-en' ),
		'faq'        => array( 'ar' => 'faq', 'en' => 'faq-en' ),
	);
}

/**
 * URL of the legal page for the active language.
 *
 * @param string $key Map key (about, contact, privacy, terms, disclaimer, cookies, editorial, faq).
 * @return string
 */
function autojobs_legal_url( $key ) {
	$map  = autojobs_legal_map();
	$lang = autojobs_lang();

	if ( isset( $map[ $key ][ $lang ] ) ) {
		$page = get_page_by_path( $map[ $key ][ $lang ] );

		if ( $page instanceof WP_Post ) {
			return get_permalink( $page );
		}
	}

	// Fall back to the other language so the link is never dead.
	$other = 'ar' === $lang ? 'en' : 'ar';

	if ( isset( $map[ $key ][ $other ] ) ) {
		$page = get_page_by_path( $map[ $key ][ $other ] );

		if ( $page instanceof WP_Post ) {
			return get_permalink( $page );
		}
	}

	return home_url( '/' );
}

/**
 * Blog page URL (or home when no posts page is set).
 *
 * @return string
 */
function autojobs_blog_url() {
	$page_id = (int) get_option( 'page_for_posts' );

	if ( $page_id ) {
		return get_permalink( $page_id );
	}

	return home_url( '/' );
}

/**
 * URL that switches to the other language while keeping the visitor in context.
 *
 * @return string
 */
function autojobs_switch_url() {
	$other = 'ar' === autojobs_lang() ? 'en' : 'ar';
	$map   = autojobs_legal_map();
	$slug  = '';

	if ( is_page() ) {
		$slug = (string) get_post_field( 'post_name', get_queried_object_id() );
	}

	foreach ( $map as $entry ) {
		if ( '' !== $slug && $entry['ar'] === $slug ) {
			$target = get_page_by_path( $entry['en'] );
			return add_query_arg(
				array(
					'autojobs_lang'     => $other,
					'autojobs_redirect' => rawurlencode( $target instanceof WP_Post ? get_permalink( $target ) : home_url( '/' ) ),
				),
				home_url( '/' )
			);
		}

		if ( '' !== $slug && $entry['en'] === $slug ) {
			$target = get_page_by_path( $entry['ar'] );
			return add_query_arg(
				array(
					'autojobs_lang'     => $other,
					'autojobs_redirect' => rawurlencode( $target instanceof WP_Post ? get_permalink( $target ) : home_url( '/' ) ),
				),
				home_url( '/' )
			);
		}
	}

	$target = add_query_arg( array() );
	$target = remove_query_arg( array( 'autojobs_lang', 'autojobs_redirect' ), $target );

	return add_query_arg(
		array(
			'autojobs_lang'     => $other,
			'autojobs_redirect' => rawurlencode( $target ),
		),
		home_url( '/' )
	);
}

/**
 * Localized post title.
 *
 * @param int $post_id Post ID.
 * @return string Plain text title.
 */
function autojobs_title( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$lang    = autojobs_lang();

	$key = '_aj_title_' . $lang;
	$alt = 'en' === $lang ? '_job_title_en' : '_job_title_ar';

	$title = (string) get_post_meta( $post_id, $key, true );

	if ( '' === $title ) {
		$title = (string) get_post_meta( $post_id, $alt, true );
	}

	if ( '' === $title ) {
		$title = get_the_title( $post_id );
	}

	$title = html_entity_decode( wp_strip_all_tags( $title ), ENT_QUOTES, 'UTF-8' );

	if ( function_exists( 'autojobs_title_auto' ) ) {
		$title = autojobs_title_auto( $post_id, $title, $lang );
	}

	return $title;
}

/**
 * Localized term name.
 *
 * @param WP_Term|int $term Term or term ID.
 * @return string
 */
function autojobs_term_name( $term ) {
	if ( is_int( $term ) ) {
		$term = get_term( $term );
	}

	if ( ! $term instanceof WP_Term ) {
		return '';
	}

	if ( 'en' === autojobs_lang() ) {
		$en = (string) get_term_meta( $term->term_id, '_aj_name_en', true );

		if ( '' !== $en ) {
			return $en;
		}
	} else {
		$ar = (string) get_term_meta( $term->term_id, '_aj_name_ar', true );

		if ( '' !== $ar ) {
			return $ar;
		}
	}

	if ( function_exists( 'autojobs_term_name_auto' ) ) {
		$auto = autojobs_term_name_auto( $term, autojobs_lang() );

		if ( '' !== $auto ) {
			return $auto;
		}
	}

	return $term->name;
}

/**
 * Numeric date in the active language.
 *
 * @param int|string|null $timestamp Timestamp, date string or null for now.
 * @return string
 */
function autojobs_date( $timestamp = null ) {
	if ( null === $timestamp ) {
		$timestamp = current_time( 'timestamp' );
	} elseif ( ! is_numeric( $timestamp ) ) {
		$timestamp = strtotime( (string) $timestamp );
	}

	$timestamp = (int) $timestamp;

	if ( ! $timestamp ) {
		return '';
	}

	if ( 'ar' === autojobs_lang() ) {
		$months = array( 1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل', 5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس', 9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر' );
		$month  = $months[ (int) wp_date( 'n', $timestamp ) ];

		return wp_date( 'j', $timestamp ) . ' ' . $month . ' ' . wp_date( 'Y', $timestamp );
	}

	$months = array( 1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Aug', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec' );

	return $months[ (int) wp_date( 'n', $timestamp ) ] . ' ' . wp_date( 'j', $timestamp ) . ', ' . wp_date( 'Y', $timestamp );
}

/**
 * Relative "time ago" string in the active language.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function autojobs_time_ago( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$time    = (int) get_post_time( 'U', false, $post_id );
	$diff    = max( 0, (int) current_time( 'timestamp' ) - $time );

	if ( $diff < HOUR_IN_SECONDS ) {
		$minutes = max( 1, (int) floor( $diff / MINUTE_IN_SECONDS ) );

		return 'ar' === autojobs_lang()
			? sprintf( '%s دقيقة', number_format_i18n( $minutes ) )
			: sprintf( _n( '%s minute', '%s minutes', $minutes, 'autojobs-pro' ), number_format_i18n( $minutes ) );
	}

	if ( $diff < DAY_IN_SECONDS ) {
		$hours = max( 1, (int) floor( $diff / HOUR_IN_SECONDS ) );

		return 'ar' === autojobs_lang()
			? sprintf( '%s ساعة', number_format_i18n( $hours ) )
			: sprintf( _n( '%s hour', '%s hours', $hours, 'autojobs-pro' ), number_format_i18n( $hours ) );
	}

	if ( $diff < 30 * DAY_IN_SECONDS ) {
		$days = max( 1, (int) floor( $diff / DAY_IN_SECONDS ) );

		return 'ar' === autojobs_lang()
			? sprintf( '%s يوم', number_format_i18n( $days ) )
			: sprintf( _n( '%s day', '%s days', $days, 'autojobs-pro' ), number_format_i18n( $days ) );
	}

	return autojobs_date( $time );
}

/**
 * Reading time in the active language.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function autojobs_reading_time( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$content = wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) );
	$words   = str_word_count( $content );
	$words   = $words > 0 ? $words : (int) ( mb_strlen( $content ) / 6 );
	$minutes = max( 1, (int) ceil( $words / 200 ) );

	return sprintf( autojobs_t( 'reading_time' ), number_format_i18n( $minutes ) );
}

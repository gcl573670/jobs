<?php
/**
 * AdSense readiness: bilingual legal pages, demo content, contact and alerts.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Admin screen
 * ---------------------------------------------------------------------- */

/**
 * Register the setup screen.
 *
 * @return void
 */
function autojobs_setup_menu() {
	add_theme_page(
		autojobs_t( 'setup_title' ),
		autojobs_t( 'setup_title' ),
		'manage_options',
		'autojobs-setup',
		'autojobs_setup_page'
	);
}
add_action( 'admin_menu', 'autojobs_setup_menu' );

/**
 * Render the setup screen.
 *
 * @return void
 */
function autojobs_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$legal_pages = array(
		'about-us'        => array( 'ar' => 'من نحن', 'en' => 'About Us' ),
		'contact-us'      => array( 'ar' => 'اتصل بنا', 'en' => 'Contact Us' ),
		'privacy-policy'  => array( 'ar' => 'سياسة الخصوصية', 'en' => 'Privacy Policy' ),
		'cookie-policy'   => array( 'ar' => 'سياسة الكوكيز', 'en' => 'Cookie Policy' ),
		'terms-of-use'    => array( 'ar' => 'اتفاقية الاستخدام', 'en' => 'Terms of Use' ),
		'disclaimer'      => array( 'ar' => 'إخلاء المسؤولية', 'en' => 'Disclaimer' ),
		'editorial-policy'=> array( 'ar' => 'سياسة التحرير', 'en' => 'Editorial Policy' ),
		'faq'             => array( 'ar' => 'الأسئلة الشائعة', 'en' => 'FAQ' ),
	);

	$subscribers = get_option( 'autojobs_subscribers', array() );
	$subscribers = is_array( $subscribers ) ? $subscribers : array();

	$demo_count = new WP_Query(
		array(
			'post_type'      => 'job',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => '_aj_demo', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
	?>
	<div class="wrap autojobs-admin">
		<h1><?php echo esc_html( autojobs_t( 'setup_title' ) ); ?></h1>

		<?php if ( isset( $_GET['aj_done'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<?php $done = sanitize_key( wp_unslash( $_GET['aj_done'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<?php if ( 'legal' === $done ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php echo esc_html( autojobs_t( 'setup_done_legal' ) ); ?></p></div>
			<?php elseif ( 'demo' === $done ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php echo esc_html( autojobs_t( 'setup_done_demo' ) ); ?></p></div>
			<?php endif; ?>
		<?php endif; ?>

		<p class="description">
			<?php echo esc_html( autojobs_t( 'setup_language' ) ); ?>:
			<strong><?php echo 'ar' === autojobs_lang() ? 'العربية (AR)' : 'English (EN)'; ?></strong> —
			<?php echo esc_html( autojobs_t( 'setup_language_hint' ) ); ?>
		</p>

		<div class="autojobs-admin-cards">
			<div class="autojobs-admin-card">
				<h2><?php echo esc_html( autojobs_t( 'setup_legal' ) ); ?></h2>
				<p><?php echo esc_html( autojobs_t( 'setup_legal_text' ) ); ?></p>
				<ul class="autojobs-admin-list">
					<?php foreach ( $legal_pages as $slug => $titles ) : ?>
						<li>
							<code>/<?php echo esc_html( $slug ); ?></code> — <?php echo esc_html( $titles['ar'] ); ?> / <?php echo esc_html( $titles['en'] ); ?>
							<?php if ( get_page_by_path( $slug ) || get_page_by_path( $slug . '-en' ) ) : ?>
								<span class="autojobs-badge-ok"><?php echo esc_html( autojobs_t( 'setup_exists' ) ); ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="autojobs_create_legal">
					<?php wp_nonce_field( 'autojobs_create_legal' ); ?>
					<?php submit_button( autojobs_t( 'setup_create_legal' ), 'primary', 'submit', false ); ?>
				</form>
			</div>

			<div class="autojobs-admin-card">
				<h2><?php echo esc_html( autojobs_t( 'setup_demo' ) ); ?></h2>
				<p><?php echo esc_html( autojobs_t( 'setup_demo_text' ) ); ?></p>
				<p><?php echo esc_html( sprintf( autojobs_t( 'setup_demo_count' ), (int) $demo_count->found_posts ) ); ?></p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="autojobs_create_demo">
					<?php wp_nonce_field( 'autojobs_create_demo' ); ?>
					<?php submit_button( autojobs_t( 'setup_import_demo' ), 'secondary', 'submit', false ); ?>
				</form>
				<p class="description"><?php echo esc_html( sprintf( autojobs_t( 'setup_subscribers' ), count( $subscribers ) ) ); ?></p>
			</div>
		</div>

		<div class="autojobs-admin-card">
			<h2><?php echo esc_html( autojobs_t( 'setup_ads' ) ); ?></h2>
			<p><?php echo esc_html( autojobs_t( 'setup_ads_text' ) ); ?></p>
			<ul class="autojobs-admin-list">
				<li><a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=autojobs_adsense' ) ); ?>"><?php echo esc_html( autojobs_t( 'setup_ads_link' ) ); ?></a></li>
				<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=job&page=autojobs-importer' ) ); ?>"><?php echo esc_html( autojobs_t( 'setup_importer_link' ) ); ?></a></li>
				<li><a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><?php echo esc_html( autojobs_t( 'setup_menus_link' ) ); ?></a></li>
			</ul>
		</div>
	</div>
	<?php
}

/**
 * Handle the legal pages form.
 *
 * @return void
 */
function autojobs_create_legal_action() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html( autojobs_t( 'admin_access_denied' ) ) );
	}

	check_admin_referer( 'autojobs_create_legal' );

	autojobs_create_legal_pages();

	wp_safe_redirect( add_query_arg( array( 'page' => 'autojobs-setup', 'aj_done' => 'legal' ), admin_url( 'themes.php' ) ) );
	exit;
}
add_action( 'admin_post_autojobs_create_legal', 'autojobs_create_legal_action' );

/**
 * Handle the demo content form.
 *
 * @return void
 */
function autojobs_create_demo_action() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html( autojobs_t( 'admin_access_denied' ) ) );
	}

	check_admin_referer( 'autojobs_create_demo' );

	autojobs_import_demo_content();

	wp_safe_redirect( add_query_arg( array( 'page' => 'autojobs-setup', 'aj_done' => 'demo' ), admin_url( 'themes.php' ) ) );
	exit;
}
add_action( 'admin_post_autojobs_create_demo', 'autojobs_create_demo_action' );

/* -------------------------------------------------------------------------
 * Bilingual legal pages
 * ---------------------------------------------------------------------- */

/**
 * Insert a page when its slug is free.
 *
 * @param string $slug    Slug.
 * @param string $title   Title.
 * @param string $content Content.
 * @return int Page ID or 0.
 */
function autojobs_maybe_create_page( $slug, $title, $content ) {
	$existing = get_page_by_path( $slug );

	if ( $existing instanceof WP_Post ) {
		return 0;
	}

	$content = str_replace( '{{THEME}}', get_template_directory_uri(), (string) $content );

	$page_id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $content,
			'post_author'  => get_current_user_id(),
		),
		true
	);

	if ( is_wp_error( $page_id ) || ! $page_id ) {
		return 0;
	}

	update_post_meta( $page_id, '_aj_generated', '1' );

	return (int) $page_id;
}

/**
 * Create the Arabic and English legal pages.
 *
 * @return int Number created.
 */
function autojobs_create_legal_pages() {
	$site  = get_bloginfo( 'name' );
	$email = autojobs_get_option( 'autojobs_contact_email', get_option( 'admin_email' ) );
	$pages = autojobs_legal_content( $site, $email );
	$count = 0;

	foreach ( $pages as $page ) {
		$existing = get_page_by_path( $page['slug'] );

		if ( $existing instanceof WP_Post ) {
			if ( get_post_meta( $existing->ID, '_aj_generated', true ) ) {
				wp_update_post(
					array(
						'ID'           => $existing->ID,
						'post_title'   => $page['title'],
						'post_content' => str_replace( '{{THEME}}', get_template_directory_uri(), (string) $page['content'] ),
					)
				);
			}

			continue;
		}

		$created = autojobs_maybe_create_page( $page['slug'], $page['title'], $page['content'] );

		if ( $created ) {
			$count++;
		}
	}

	return $count;
}

/**
 * Legal page content in both languages.
 *
 * @param string $site  Site name.
 * @param string $email Contact email.
 * @return array<int,array<string,string>>
 */
function autojobs_legal_content( $site, $email ) {
	$about_ar = <<<HTML
<p>مرحبًا بك في <strong>{$site}</strong>، منصة عربية متخصصة في تجميع وإتاحة الوظائف الشاغرة أمام الباحثين عن عمل في مختلف الدول العربية.</p>
<figure class="wp-block-image"><img src="{{THEME}}/assets/images/covers/cover-3.jpg" alt="فريق يعمل على تنظيم إعلانات الوظائف" loading="lazy"><figcaption>نجمع الوظائف من مصادرها المعلنة وننظمها حسب التخصص والدولة.</figcaption></figure>
<p>بدأت الفكرة من مشكلة يومية بسيطة: الباحث عن عمل يضطر لزيارة عشرات المواقع يوميًا ليجد إعلانًا واحدًا مناسبًا. لذلك بنينا منصة تجمع الإعلانات من المصادر المعلنة، وتنظمها داخل تصنيفات واضحة حسب التخصص والدولة ونوع الدوام، لتصبح رحلة البحث عن وظيفة أقصر وأكثر فاعلية.</p>
<h2>ماذا نقدم؟</h2>
<ul>
<li>أرشيف محدّث تلقائيًا للوظائف في التخصصات التقنية والهندسية والإدارية والمالية والصحية والتعليمية.</li>
<li>فلاتر دقيقة حسب التصنيف والدولة ونوع الدوام، لتصلك النتائج المناسبة بسرعة.</li>
<li>مقالات ونصائح مهنية أصلية تساعدك على كتابة سيرة ذاتية أقوى والاستعداد للمقابلات.</li>
<li>روابط تقديم مباشرة إلى المصدر الأصلي، دون أي رسوم أو وسطاء.</li>
</ul>
<h2>التزامنا</h2>
<p>نحرص على عرض المعلومات كما وردت في مصدرها، ونوضح دائمًا رابط المصدر الأصلي أسفل كل إعلان. المحتوى المنشور لأغراض إعلامية، والقرار النهائي بشأن التقديم أو قبول الوظيفة يبقى لك وحدك.</p>
<p>إذا كانت لديك ملاحظة أو اقتراح أو ترغب في الإبلاغ عن إعلان غير دقيق، تواصل معنا عبر صفحة <a href="/contact-us/">اتصل بنا</a>.</p>
HTML;

	$about_en = <<<HTML
<p>Welcome to <strong>{$site}</strong>, a bilingual job portal that gathers open vacancies for candidates across the Middle East and beyond.</p>
<figure class="wp-block-image"><img src="{{THEME}}/assets/images/covers/cover-3.jpg" alt="A team organising job listings" loading="lazy"><figcaption>We gather vacancies from their published sources and organise them by field and country.</figcaption></figure>
<p>The idea started with a simple daily problem: job seekers had to visit dozens of websites to find one suitable listing. We collect vacancies from their published sources, organise them by category, country and employment type, and keep the archive fresh automatically — so the search takes minutes, not days.</p>
<h2>What we offer</h2>
<ul>
<li>An automatically refreshed archive covering technology, engineering, finance, healthcare, education and administrative roles.</li>
<li>Precise filters by category, country and work type, with instant results.</li>
<li>Original career advice to help you write a stronger CV and prepare for interviews.</li>
<li>Direct links to the original application page — no fees and no middlemen.</li>
</ul>
<h2>Our commitment</h2>
<p>We present information as published by the source and always link to the original listing. Content is informational only; the decision to apply and accept an offer remains yours.</p>
<p>For feedback or to report an inaccurate listing, please use our <a href="/contact-us-en/">Contact page</a>.</p>
HTML;

	$contact_ar = <<<HTML
<p>يسعدنا تواصلك مع فريق <strong>{$site}</strong>. نقرأ كل رسالة تصلنا ونحاول الرد خلال 48 ساعة عمل.</p>
<p>يمكنك مراسلتنا للاستفسار عن المحتوى، أو الإبلاغ عن وظيفة منتهية أو غير دقيقة، أو طلب إضافة مصدر وظائف جديد، أو لمناقشة فرص التعاون والإعلان.</p>
<h2>أرسل رسالتك</h2>
[autojobs_contact_form]
<h2>معلومات التواصل</h2>
<ul>
<li><strong>البريد الإلكتروني:</strong> {$email}</li>
<li><strong>ساعات العمل:</strong> من الأحد إلى الخميس، من 9 صباحًا حتى 5 مساءً بتوقيت مكة المكرمة.</li>
</ul>
<p>ملاحظة: لا نطلب من المتقدمين أي رسوم، ولا نطلب بيانات بنكية أو بطاقات دفع في أي مرحلة. أي رسالة تطلب ذلك ليست منّا.</p>
HTML;

	$contact_en = <<<HTML
<p>We would love to hear from the <strong>{$site}</strong> team. Every message is read, and we aim to reply within 48 business hours.</p>
<p>Contact us about our content, to report an expired or inaccurate listing, to suggest a new job source, or to discuss partnerships and advertising.</p>
<h2>Send your message</h2>
[autojobs_contact_form]
<h2>Contact information</h2>
<ul>
<li><strong>Email:</strong> {$email}</li>
<li><strong>Office hours:</strong> Sunday to Thursday, 9am to 5pm (Makkah time).</li>
</ul>
<p>Note: we never charge candidates and never request bank or card details at any stage. Any message asking for them is not from us.</p>
HTML;

	$privacy_ar = <<<HTML
<p>نحترم خصوصيتك ونحرص على حماية بياناتك. توضح هذه السياسة أنواع المعلومات التي نجمعها عند استخدام <strong>{$site}</strong>، وكيف نستخدمها، وخياراتك بشأنها.</p>
<h2>المعلومات التي نجمعها</h2>
<ul>
<li><strong>بيانات تُرسلها طوعًا:</strong> الاسم والبريد الإلكتروني ونص الرسالة عند استخدام نموذج «اتصل بنا» أو الاشتراك في تنبيهات الوظائف.</li>
<li><strong>بيانات تقنية تلقائية:</strong> نوع المتصفح، نظام التشغيل، الصفحات التي زرتها، ومدة الزيارة، وتُجمع بشكل مجمّع لأغراض تحسين الأداء.</li>
<li><strong>ملفات تعريف الارتباط (Cookies):</strong> تُستخدم لتذكّر تفضيلاتك مثل اللغة والوضع الليلي، ولقياس أداء الصفحات. لمزيد من التفاصيل راجع <a href="/cookie-policy/">سياسة الكوكيز</a>.</li>
</ul>
<h2>إعلانات Google AdSense</h2>
<p>قد نستخدم خدمة Google AdSense لعرض الإعلانات. تستخدم جوجل ملفات تعريف ارتباط، بما في ذلك ملف تعريف ارتباط DoubleClick DART، لعرض إعلانات مبنية على زياراتك السابقة لهذا الموقع أو مواقع أخرى على الإنترنت.</p>
<p>يمكنك زيارة <a href="https://policies.google.com/technologies/ads" target="_blank" rel="noopener nofollow">سياسة الإعلانات في جوجل</a> لمعرفة المزيد، أو تعطيل الإعلانات المخصّصة من <a href="https://adssettings.google.com" target="_blank" rel="noopener nofollow">إعدادات إعلانات جوجل</a>.</p>
<h2>ملفات ارتباط Google وشركائها</h2>
<p>قد تستخدم Google وشركاؤها المعلنون ملفات تعريف الارتباط أو معرّفات الجهاز لعرض إعلانات مخصّصة وقياس فعاليتها. لا نتحكم في هذه الملفات ولا نطّلع على بياناتك الشخصية الموجودة لدى Google. يمكنك مراجعة المصادر الرسمية التالية:</p>
<ul>
<li><a href="https://policies.google.com/privacy" target="_blank" rel="noopener nofollow">سياسة خصوصية Google</a>.</li>
<li><a href="https://policies.google.com/technologies/partner-sites" target="_blank" rel="noopener nofollow">كيف تستخدم Google المعلومات من المواقع التي تستخدم خدماتها</a>.</li>
<li><a href="https://policies.google.com/technologies/cookies" target="_blank" rel="noopener nofollow">سياسة ملفات تعريف الارتباط لدى Google</a>.</li>
<li><a href="https://adssettings.google.com" target="_blank" rel="noopener nofollow">إعدادات إعلانات Google</a> لتعطيل الإعلانات المخصّصة.</li>
<li><a href="https://www.aboutads.info/choices/" target="_blank" rel="noopener nofollow">أداة اختيارات الإعلانات (DAA)</a> لإيقاف الإعلانات السلوكية من الشبكات المشاركة.</li>
<li><a href="https://tools.google.com/dlpage/gaoptout" target="_blank" rel="noopener nofollow">أداة إلغاء الاشتراك في Google Analytics</a> إذا كنّا نستخدم التحليلات.</li>
</ul>
<h2>إعلانات طرف ثالث</h2>
<p>قد تستخدم شبكات إعلانية أخرى ملفات تعريف ارتباط أو تقنيات مشابهة لقياس فعالية إعلاناتها. لا نتحكم في هذه الملفات ولا نملك صلاحية الوصول إلى بياناتها، ويمكنك ضبط تفضيلات الإعلانات من إعدادات متصفحك.</p>
<h2>حقوقك (GDPR / CCPA)</h2>
<p>إذا كنت في الاتحاد الأوروبي أو كاليفورنيا، فقد يكون لك الحق في الاطلاع على بياناتك الشخصية أو تصحيحها أو حذفها أو الاعتراض على معالجتها. ويمكنك طلب ذلك عبر <a href="/contact-us/">اتصل بنا</a> وسنستجيب خلال مدة معقولة.</p>
<h2>روابط خارجية</h2>
<p>يحتوي الموقع على روابط إلى مواقع أخرى ومصادر وظائف خارجية. لا نتحمل مسؤولية سياسات الخصوصية أو المحتوى في تلك المواقع، وننصح بمراجعة سياساتها قبل مشاركة أي بيانات شخصية.</p>
<h2>الاحتفاظ بالبيانات</h2>
<p>نحتفظ برسائل نموذج الاتصال والبريد الإلكتروني للمشتركين للمدة اللازمة للرد وتقديم الخدمة، ثم نحذفها أو نُخفي هويتها عند زوال الحاجة إليها. بيانات التحليلات المجمّعة قد تُحفظ لمدة أطول لأنها لا تحدد هويتك.</p>
<h2>أمان البيانات</h2>
<p>نستخدم اتصالًا مشفّرًا (HTTPS) وضوابط وصول إدارية لحماية البيانات. مع ذلك لا يمكن ضمان أمان أي نقل عبر الإنترنت بنسبة 100%، لذا ننصح بعدم إرسال معلومات حساسة مثل أرقام البطاقات البنكية عبر النماذج.</p>
<h2>خصوصية الأطفال</h2>
<p>الموقع موجّه للباحثين عن عمل بعمر 18 عامًا أو أكثر، ولا نجمع بيانات عن الأطفال عن قصد. إذا اعتقدت أن طفلًا أرسل لنا بيانات، تواصل معنا لحذفها.</p>
<h2>تحديثات السياسة</h2>
<p>قد نحدّث هذه السياسة من وقت لآخر. يُعد استمرارك في استخدام الموقع بعد نشر التحديث موافقة على النسخة السارية.</p>
<p><em>آخر تحديث: نوفمبر 2026.</em></p>
HTML;

	$privacy_en = <<<HTML
<p>We respect your privacy. This policy explains what information <strong>{$site}</strong> collects, how it is used, and the choices you have.</p>
<h2>Information we collect</h2>
<ul>
<li><strong>Information you provide:</strong> your name, email address and message when you use the contact form or subscribe to job alerts.</li>
<li><strong>Technical information:</strong> browser type, operating system, pages visited and time on site, collected in aggregate to improve performance.</li>
<li><strong>Cookies:</strong> used to remember preferences such as language and colour scheme, and to measure page performance. See our <a href="/cookie-policy-en/">Cookie Policy</a> for details.</li>
</ul>
<h2>Google AdSense</h2>
<p>We may use Google AdSense to display advertising. Google uses cookies, including the DoubleClick DART cookie, to serve ads based on your visits to this site and other sites on the internet.</p>
<p>Learn more in <a href="https://policies.google.com/technologies/ads" target="_blank" rel="noopener nofollow">Google’s advertising policies</a>, or opt out of personalised advertising via <a href="https://adssettings.google.com" target="_blank" rel="noopener nofollow">Google Ad Settings</a>.</p>
<h2>Google and partner cookies</h2>
<p>Google and its advertising partners may use cookies or device identifiers to serve personalised ads and measure their performance. We do not control those cookies and do not see the personal data Google holds. Official resources:</p>
<ul>
<li><a href="https://policies.google.com/privacy" target="_blank" rel="noopener nofollow">Google Privacy Policy</a>.</li>
<li><a href="https://policies.google.com/technologies/partner-sites" target="_blank" rel="noopener nofollow">How Google uses information from sites that use its services</a>.</li>
<li><a href="https://policies.google.com/technologies/cookies" target="_blank" rel="noopener nofollow">Google cookie policy</a>.</li>
<li><a href="https://adssettings.google.com" target="_blank" rel="noopener nofollow">Google Ad Settings</a> to turn off personalised ads.</li>
<li><a href="https://www.aboutads.info/choices/" target="_blank" rel="noopener nofollow">Digital Advertising Alliance choices</a> to opt out of behavioural advertising from participating networks.</li>
<li><a href="https://tools.google.com/dlpage/gaoptout" target="_blank" rel="noopener nofollow">Google Analytics opt-out add-on</a> if analytics is in use.</li>
</ul>
<h2>Third-party advertising</h2>
<p>Other advertising networks may use cookies or similar technologies to measure ad performance. We do not control those cookies and cannot access their data; you can manage ad preferences in your browser settings.</p>
<h2>Your rights (GDPR / CCPA)</h2>
<p>If you are located in the European Economic Area or California, you may have the right to access, correct, delete or object to the processing of your personal data. To exercise these rights, contact us via the <a href="/contact-us-en/">contact page</a> and we will respond within a reasonable period.</p>
<h2>External links</h2>
<p>This site links to other websites and job sources. We are not responsible for their privacy practices or content; please review their policies before sharing personal data.</p>
<h2>Data retention</h2>
<p>We keep contact-form messages and alert subscriptions for as long as needed to reply and provide the service, then delete them or anonymise them when no longer needed. Aggregated analytics may be retained longer because it does not identify you.</p>
<h2>Data security</h2>
<p>We use encrypted connections (HTTPS) and administrative access controls to protect data. No transmission over the internet can be guaranteed 100% secure, so please do not send sensitive information such as card numbers through our forms.</p>
<h2>Children’s privacy</h2>
<p>The site is intended for job seekers aged 18 or over, and we do not knowingly collect data from children. If you believe a child has sent us information, contact us and we will delete it.</p>
<h2>Policy updates</h2>
<p>We may update this policy from time to time. Continued use of the site after an update constitutes acceptance of the revised version.</p>
<p><em>Last updated: November 2026.</em></p>
HTML;

	$terms_ar = <<<HTML
<p>باستخدامك موقع <strong>{$site}</strong> فإنك توافق على الشروط الواردة في هذه الاتفاقية. إذا لم توافق عليها، يُرجى التوقف عن استخدام الموقع.</p>
<h2>طبيعة الخدمة</h2>
<p>الموقع منصة تجميع ونشر لإعلانات الوظائف المتاحة علنًا، ولا يعمل كصاحب عمل ولا كوكيل توظيف، ولا يضمن القبول في أي وظيفة أو صحة كل إعلان منشور.</p>
<h2>استخدام المحتوى</h2>
<ul>
<li>يُسمح بالاطلاع على المحتوى واستخدامه لأغراض شخصية غير تجارية.</li>
<li>يُمنع نسخ المحتوى أو إعادة نشره تجاريًا دون إذن كتابي مسبق.</li>
<li>يُمنع استخدام الموقع لأي غرض غير قانوني أو مخالف للأنظمة المعمول بها.</li>
</ul>
<h2>مسؤولية المستخدم</h2>
<p>أنت مسؤول عن صحة البيانات التي ترسلها عبر نماذج الموقع، وعن التحقق من مصداقية أي إعلان قبل التقديم عليه أو مشاركة بياناتك معه.</p>
<h2>الملكية الفكرية</h2>
<p>اسم الموقع وتصميمه وشعاره ومقالاته الأصلية مملوكة لنا أو مرخّصة لنا. إعلانات الوظائف مملوكة لأصحابها الأصليين وتُعرض بإسناد إلى مصدرها. لا يجوز إزالة حقوق الملكية أو إعادة نشر المحتوى تجاريًا دون إذن.</p>
<h2>الإعلانات وسياسات Google</h2>
<p>قد يُعرض على الموقع إعلانات من Google AdSense أو شبكات أخرى. يخضع نشر الإعلانات لسياسات Google، ونلتزم بعدم نشر محتوى مخالف أو مضلل. يمكنك مراجعة <a href="https://support.google.com/publisherpolicies/answer/10502938" target="_blank" rel="noopener nofollow">سياسات ناشري Google</a> و<a href="https://policies.google.com/terms" target="_blank" rel="noopener nofollow">شروط خدمة Google</a> و<a href="https://policies.google.com/technologies/ads" target="_blank" rel="noopener nofollow">سياسة الإعلانات</a>.</p>
<p>لا نتحكم في الإعلانات المعروضة ولا في المنتجات أو الخدمات المعلن عنها، ولا نتحمل مسؤولية أي تعامل يجري بينك وبين المعلن.</p>
<h2>التعديلات</h2>
<p>نحتفظ بالحق في تعديل هذه الاتفاقية أو إيقاف بعض الخدمات أو المحتوى في أي وقت دون إشعار مسبق، مع نشر النسخة المحدثة على هذه الصفحة.</p>
HTML;

	$terms_en = <<<HTML
<p>By using <strong>{$site}</strong> you agree to the terms below. If you do not agree, please stop using the site.</p>
<h2>Nature of the service</h2>
<p>This site aggregates and publishes publicly available job listings. It is not an employer or recruitment agency, and does not guarantee acceptance into any role or the accuracy of every listing.</p>
<h2>Content usage</h2>
<ul>
<li>You may read and use the content for personal, non-commercial purposes.</li>
<li>Republishing or commercial reuse requires prior written permission.</li>
<li>You may not use the site for unlawful purposes or in breach of applicable regulations.</li>
</ul>
<h2>User responsibility</h2>
<p>You are responsible for the accuracy of information you submit through our forms and for verifying any listing before applying or sharing personal data with it.</p>
<h2>Intellectual property</h2>
<p>The site name, design, logo and original articles are owned by us or licensed to us. Job listings belong to their original publishers and are shown with source attribution. You may not remove ownership notices or republish content commercially without permission.</p>
<h2>Advertising and Google policies</h2>
<p>The site may display advertising from Google AdSense or other networks. Advertising is subject to Google policies, and we do not publish prohibited or misleading content. You can review <a href="https://support.google.com/publisherpolicies/answer/10502938" target="_blank" rel="noopener nofollow">Google Publisher Policies</a>, <a href="https://policies.google.com/terms" target="_blank" rel="noopener nofollow">Google Terms of Service</a> and the <a href="https://policies.google.com/technologies/ads" target="_blank" rel="noopener nofollow">advertising policies</a>.</p>
<p>We do not control the ads shown or the products and services advertised, and we are not responsible for any transaction between you and an advertiser.</p>
<h2>Changes</h2>
<p>We may modify these terms or discontinue parts of the service at any time without prior notice, publishing the updated version on this page.</p>
HTML;

	$disclaimer_ar = <<<HTML
<p>جميع المعلومات المنشورة على <strong>{$site}</strong> تُقدَّم بحسن نية ولغرض إعلامي عام فقط.</p>
<h2>موقع تجميع وظائف</h2>
<p>نحن منصة تجميع محتوى، ولسنا الجهة المُعلنة عن الوظائف. يتم جمع الإعلانات من مصادر عامة أو من خلاصات RSS المعلنة، وقد تطرأ تغييرات على الإعلان الأصلي بعد نشره هنا. لذلك ننصح دائمًا بمراجعة المصدر الرسمي المرفق أسفل كل وظيفة قبل التقديم.</p>
<h2>لا رسوم على المتقدمين</h2>
<p>لا نطلب من الباحثين عن عمل أي رسوم مقابل التقديم أو الترشيح أو المقابلات. أي جهة تطلب منك مبالغ مالية باسم الموقع أو باسمنا ليست مرتبطة بنا، ونرجو الإبلاغ عنها فورًا.</p>
<h2>دقة المعلومات</h2>
<p>نبذل جهدًا معقولًا لتحديث الإعلانات وإزالة المنتهي منها، لكننا لا نضمن دقة كل معلومة أو استمرارية أي وظيفة. القرار النهائي في التقديم أو قبول العرض الوظيفي يقع على عاتقك وحدك.</p>
<h2>حدود المسؤولية</h2>
<p>لا نتحمل أي مسؤولية عن أي خسارة مباشرة أو غير مباشرة قد تنشأ عن استخدام الموقع أو الاعتماد على محتواه.</p>
HTML;

	$disclaimer_en = <<<HTML
<p>All information on <strong>{$site}</strong> is provided in good faith for general informational purposes only.</p>
<h2>A job aggregation site</h2>
<p>We aggregate content; we are not the employer advertising the role. Listings are collected from public sources and published RSS feeds, and the original listing may change after publication. Always review the official source linked at the bottom of each job before applying.</p>
<h2>No fees for candidates</h2>
<p>We never charge job seekers for applications, referrals or interviews. Any party requesting payment in our name is not connected to us — please report it immediately.</p>
<h2>Accuracy</h2>
<p>We make reasonable efforts to refresh listings and remove expired ones, but we cannot guarantee the accuracy of every detail or that a role remains open. The decision to apply or accept an offer is yours alone.</p>
<h2>Limitation of liability</h2>
<p>We accept no liability for any direct or indirect loss arising from use of the site or reliance on its content.</p>
HTML;

	$pages = array(
		array( 'slug' => 'about-us', 'title' => 'من نحن', 'content' => $about_ar ),
		array( 'slug' => 'about-us-en', 'title' => 'About Us', 'content' => $about_en ),
		array( 'slug' => 'contact-us', 'title' => 'اتصل بنا', 'content' => $contact_ar ),
		array( 'slug' => 'contact-us-en', 'title' => 'Contact Us', 'content' => $contact_en ),
		array( 'slug' => 'privacy-policy', 'title' => 'سياسة الخصوصية', 'content' => $privacy_ar ),
		array( 'slug' => 'privacy-policy-en', 'title' => 'Privacy Policy', 'content' => $privacy_en ),
		array( 'slug' => 'terms-of-use', 'title' => 'اتفاقية الاستخدام', 'content' => $terms_ar ),
		array( 'slug' => 'terms-of-use-en', 'title' => 'Terms of Use', 'content' => $terms_en ),
		array( 'slug' => 'disclaimer', 'title' => 'إخلاء المسؤولية', 'content' => $disclaimer_ar ),
		array( 'slug' => 'disclaimer-en', 'title' => 'Disclaimer', 'content' => $disclaimer_en ),
	);

	if ( function_exists( 'autojobs_legal_pages_extra' ) ) {
		$pages = array_merge( $pages, autojobs_legal_pages_extra( $site, $email ) );
	}

	return $pages;
}

/* -------------------------------------------------------------------------
 * Demo content
 * ---------------------------------------------------------------------- */

/**
 * Demo jobs dataset (bilingual).
 *
 * @return array<int,array<string,mixed>>
 */
function autojobs_demo_jobs_data() {
	$jobs = array(
		array(
			'slug' => 'senior-php-developer-cairo', 'category' => 'it-software', 'location' => 'egypt', 'type' => 'full-time',
			'salary' => '25,000 – 35,000 EGP / month', 'salary_ar' => '25,000 - 35,000 جنيه شهريًا', 'apply' => 'https://example.com/apply/php-developer',
			'ar' => array(
				'title' => 'مطور PHP أول', 'company' => 'شركة النيل للتقنية',
				'intro' => 'تبحث شركة النيل للتقنية عن مطور PHP أول للانضمام إلى فريق المنصات الرقمية، والمساهمة في بناء وتطوير أنظمة تعمل عليها آلاف الشركات يوميًا. العمل مكتبي في القاهرة الجديدة مع إمكانية يومين عن بُعد أسبوعيًا.',
				'tasks' => array( 'تطوير وصيانة تطبيقات PHP 8 على إطار Laravel.', 'تصميم قواعد بيانات MySQL وكتابة استعلامات عالية الأداء.', 'مراجعة أكواد الفريق وتقديم ملاحظات تقنية بناءة.', 'العمل مع فريق المنتج لتحويل المتطلبات إلى حلول تقنية.' ),
				'requirements' => array( 'خبرة لا تقل عن 5 سنوات في PHP وLaravel.', 'إلمام قوي بـ MySQL وRedis وقوائم الانتظار.', 'خبرة عملية في Git وبيئات CI/CD.', 'مهارات تواصل جيدة بالعربية والإنجليزية.' ),
			),
			'en' => array(
				'title' => 'Senior PHP Developer', 'company' => 'Nile Technology',
				'intro' => 'Nile Technology is hiring a senior PHP developer to join its digital platforms team and help build systems used by thousands of companies every day. Office-based in New Cairo with two remote days per week.',
				'tasks' => array( 'Build and maintain PHP 8 applications on Laravel.', 'Design MySQL schemas and write high-performance queries.', 'Review team code and provide constructive technical feedback.', 'Work with product to turn requirements into technical solutions.' ),
				'requirements' => array( '5+ years of experience with PHP and Laravel.', 'Strong MySQL, Redis and queue fundamentals.', 'Hands-on Git and CI/CD experience.', 'Good communication in Arabic and English.' ),
			),
		),
		array(
			'slug' => 'devops-engineer-dubai', 'category' => 'it-software', 'location' => 'uae', 'type' => 'full-time',
			'salary' => '18,000 – 24,000 AED / month', 'salary_ar' => '18,000 - 24,000 درهم شهريًا', 'apply' => 'https://example.com/apply/devops',
			'ar' => array(
				'title' => 'مهندس DevOps', 'company' => 'سحابة الشرق',
				'intro' => 'مطلوب مهندس DevOps لإدارة البنية السحابية لمنصات تعمل بمعايير عالية للتوفر والأمان. ستكون مسؤولًا عن أتمتة النشر ومراقبة الخدمات وتحسين التكلفة السحابية.',
				'tasks' => array( 'بناء وإدارة خطوط CI/CD باستخدام GitLab.', 'إدارة مجموعات Kubernetes على AWS.', 'إعداد المراقبة والتنبيهات عبر Prometheus وGrafana.', 'تنفيذ سياسات الأمان وإدارة الأسرار.' ),
				'requirements' => array( 'خبرة 3 سنوات على الأقل في DevOps.', 'إتقان Docker وKubernetes وTerraform.', 'معرفة عملية بشبكات Linux والأمان.', 'شهادة AWS أو CKA ميزة إضافية.' ),
			),
			'en' => array(
				'title' => 'DevOps Engineer', 'company' => 'Cloud East',
				'intro' => 'Cloud East is looking for a DevOps engineer to run the cloud infrastructure behind high-availability platforms. You will own deployment automation, service monitoring and cloud cost optimisation.',
				'tasks' => array( 'Build and maintain CI/CD pipelines in GitLab.', 'Operate Kubernetes clusters on AWS.', 'Set up monitoring and alerting with Prometheus and Grafana.', 'Implement security policies and secrets management.' ),
				'requirements' => array( 'At least 3 years of DevOps experience.', 'Strong Docker, Kubernetes and Terraform skills.', 'Practical Linux networking and security knowledge.', 'AWS or CKA certification is a plus.' ),
			),
		),
		array(
			'slug' => 'data-analyst-riyadh', 'category' => 'it-software', 'location' => 'saudi-arabia', 'type' => 'full-time',
			'salary' => '12,000 – 16,000 SAR / month', 'salary_ar' => '12,000 - 16,000 ريال شهريًا', 'apply' => 'https://example.com/apply/data-analyst',
			'ar' => array(
				'title' => 'محلل بيانات', 'company' => 'بيانات الخليج',
				'intro' => 'يبحث فريق البيانات في بيانات الخليج عن محلل بيانات لتحويل البيانات الخام إلى رؤى تساهم في قرارات الأعمال اليومية، بالتعاون المباشر مع فرق التسويق والعمليات.',
				'tasks' => array( 'كتابة استعلامات SQL متقدمة وتحليل النتائج.', 'بناء لوحات معلومات تفاعلية في Power BI.', 'إعداد تقارير دورية عن مؤشرات الأداء الرئيسية.', 'تنظيف البيانات والتحقق من جودتها.' ),
				'requirements' => array( 'إجادة SQL وExcel المتقدم.', 'خبرة بأدوات التصور مثل Power BI أو Tableau.', 'فهم أساسيات الإحصاء وتحليل السلاسل الزمنية.', 'دقة عالية في العمل مع الأرقام.' ),
			),
			'en' => array(
				'title' => 'Data Analyst', 'company' => 'Gulf Data',
				'intro' => 'Gulf Data is looking for a data analyst to turn raw data into insights that shape daily business decisions, working directly with marketing and operations teams.',
				'tasks' => array( 'Write advanced SQL queries and interpret results.', 'Build interactive Power BI dashboards.', 'Produce recurring KPI reports.', 'Clean and validate data quality.' ),
				'requirements' => array( 'Strong SQL and advanced Excel.', 'Experience with Power BI or Tableau.', 'Understanding of statistics and time-series analysis.', 'High attention to detail with numbers.' ),
			),
		),
		array(
			'slug' => 'civil-engineer-jeddah', 'category' => 'engineering', 'location' => 'saudi-arabia', 'type' => 'full-time',
			'salary' => 'Negotiable', 'salary_ar' => 'يُحدد في المقابلة', 'apply' => 'https://example.com/apply/civil-engineer',
			'ar' => array(
				'title' => 'مهندس مدني', 'company' => 'مجموعة البناء الحديث',
				'intro' => 'تحتاج مجموعة البناء الحديث إلى مهندس مدني للإشراف على تنفيذ مشاريع سكنية في جدة، ومتابعة الجدول الزمني والجودة والسلامة في الموقع.',
				'tasks' => array( 'الإشراف اليومي على أعمال التنفيذ في الموقع.', 'مراجعة المخططات والكميات مع فريق التصميم.', 'إعداد تقارير التقدم ومتابعة المقاولين.', 'تطبيق معايير السلامة المهنية.' ),
				'requirements' => array( 'بكالوريوس هندسة مدنية.', 'خبرة 4 سنوات في مشاريع المباني.', 'إجادة AutoCAD وإعداد التقارير الفنية.', 'القدرة على العمل الميداني.' ),
			),
			'en' => array(
				'title' => 'Civil Engineer', 'company' => 'Modern Construction Group',
				'intro' => 'Modern Construction Group needs a civil engineer to supervise residential projects in Jeddah, tracking schedule, quality and on-site safety.',
				'tasks' => array( 'Supervise daily construction work on site.', 'Review drawings and quantities with the design team.', 'Prepare progress reports and follow up with contractors.', 'Enforce health and safety standards.' ),
				'requirements' => array( 'Bachelor’s degree in civil engineering.', '4 years of experience in building projects.', 'Proficiency in AutoCAD and technical reporting.', 'Comfortable working on site.' ),
			),
		),
		array(
			'slug' => 'accountant-kuwait', 'category' => 'accounting-finance', 'location' => 'kuwait', 'type' => 'full-time',
			'salary' => '900 – 1,100 KWD / month', 'salary_ar' => '900 - 1,100 دينار شهريًا', 'apply' => 'mailto:careers@example.com',
			'ar' => array(
				'title' => 'محاسب عام', 'company' => 'مكتب الأمانة للمحاسبة',
				'intro' => 'مطلوب محاسب عام للعمل في مكتب محاسبة بالكويت، مع مسؤولية إعداد القيود الشهرية والتسويات البنكية والإقرارات الضريبية لعملاء المكتب.',
				'tasks' => array( 'تسجيل القيود اليومية ومراجعة الحسابات.', 'إعداد التسويات البنكية وكشوف الرواتب.', 'تجهيز الإقرارات الشهرية والسنوية.', 'التنسيق مع المراجع الخارجي.' ),
				'requirements' => array( 'بكالوريوس محاسبة أو ما يعادله.', 'خبرة سنتين على الأقل في المحاسبة.', 'إجادة برامج المحاسبة وExcel.', 'إقامة قابلة للنقل في الكويت.' ),
			),
			'en' => array(
				'title' => 'General Accountant', 'company' => 'Amana Accounting',
				'intro' => 'Amana Accounting is hiring a general accountant in Kuwait to handle monthly entries, bank reconciliations and tax filings for the firm’s clients.',
				'tasks' => array( 'Record daily entries and review ledgers.', 'Prepare bank reconciliations and payroll.', 'Prepare monthly and annual filings.', 'Coordinate with the external auditor.' ),
				'requirements' => array( 'Bachelor’s degree in accounting or equivalent.', 'At least 2 years of accounting experience.', 'Strong accounting software and Excel skills.', 'Transferable residency in Kuwait.' ),
			),
		),
		array(
			'slug' => 'hr-specialist-doha', 'category' => 'admin-secretarial', 'location' => 'qatar', 'type' => 'full-time',
			'salary' => '10,000 – 13,000 QAR / month', 'salary_ar' => '10,000 - 13,000 ريال قطري', 'apply' => 'https://example.com/apply/hr-specialist',
			'ar' => array(
				'title' => 'أخصائي موارد بشرية', 'company' => 'المجموعة التجارية القطرية',
				'intro' => 'تبحث المجموعة التجارية القطرية عن أخصائي موارد بشرية لإدارة دورة التوظيف الكاملة ومتابعة شؤون الموظفين وفق قانون العمل القطري.',
				'tasks' => array( 'إعلان الوظائف وفرز السير الذاتية وإجراء المقابلات الأولية.', 'إعداد عقود العمل ومتابعة التأشيرات.', 'إدارة الحضور والانصراف والإجازات.', 'تنفيذ برامج تدريب الموظفين الجدد.' ),
				'requirements' => array( 'خبرة سنتين في الموارد البشرية.', 'معرفة بقانون العمل القطري.', 'إجادة العربية والإنجليزية.', 'مهارات تنظيم وتواصل عالية.' ),
			),
			'en' => array(
				'title' => 'HR Specialist', 'company' => 'Qatar Trading Group',
				'intro' => 'Qatar Trading Group is hiring an HR specialist to manage the full recruitment cycle and employee affairs in line with Qatari labour law.',
				'tasks' => array( 'Post vacancies, screen CVs and run first interviews.', 'Prepare employment contracts and follow up on visas.', 'Manage attendance, leave and timekeeping.', 'Deliver onboarding programmes.' ),
				'requirements' => array( '2 years of HR experience.', 'Knowledge of Qatari labour law.', 'Fluent Arabic and English.', 'Strong organisational and communication skills.' ),
			),
		),
		array(
			'slug' => 'sales-representative-cairo', 'category' => 'sales-marketing', 'location' => 'egypt', 'type' => 'full-time',
			'salary' => '8,000 – 12,000 EGP + commission', 'salary_ar' => '8,000 - 12,000 جنيه + عمولة', 'apply' => 'https://example.com/apply/sales-rep',
			'ar' => array(
				'title' => 'مندوب مبيعات', 'company' => 'أسواق البركة',
				'intro' => 'تسعى أسواق البركة لتوسيع فريق المبيعات في القاهرة، وتحتاج مندوبي مبيعات لديهم قدرة على بناء علاقات طويلة الأمد مع العملاء وتحقيق أهداف شهرية.',
				'tasks' => array( 'زيارة العملاء المستهدفين وعرض المنتجات.', 'إعداد عروض الأسعار ومتابعة الطلبات.', 'تحقيق هدف المبيعات الشهري.', 'تحديث بيانات العملاء في نظام CRM.' ),
				'requirements' => array( 'خبرة سنة في المبيعات الميدانية.', 'رخصة قيادة سارية.', 'مهارات إقناع وتفاوض.', 'التزام بالمواعيد والتقارير اليومية.' ),
			),
			'en' => array(
				'title' => 'Sales Representative', 'company' => 'Al Baraka Markets',
				'intro' => 'Al Baraka Markets is expanding its Cairo sales team and needs representatives who build long-term customer relationships and hit monthly targets.',
				'tasks' => array( 'Visit target customers and present products.', 'Prepare quotations and follow up on orders.', 'Achieve the monthly sales target.', 'Keep CRM records up to date.' ),
				'requirements' => array( '1 year of field sales experience.', 'Valid driving licence.', 'Persuasion and negotiation skills.', 'Reliable with daily reporting.' ),
			),
		),
		array(
			'slug' => 'graphic-designer-amman', 'category' => 'design-creative', 'location' => 'jordan', 'type' => 'part-time',
			'salary' => '400 – 600 JOD / month', 'salary_ar' => '400 - 600 دينار شهريًا', 'apply' => 'https://example.com/apply/graphic-designer',
			'ar' => array(
				'title' => 'مصمم جرافيك', 'company' => 'استوديو الإبداع',
				'intro' => 'يبحث استوديو الإبداع في عمّان عن مصمم جرافيك بدوام جزئي لتصميم هويات بصرية ومنشورات لوسائل التواصل لعملاء في قطاعي التعليم والتجارة الإلكترونية.',
				'tasks' => array( 'تصميم منشورات وستوريز متناسقة مع هوية العلامة.', 'إعداد ملفات الطباعة بمواصفات صحيحة.', 'المساهمة في بناء أدلة الهوية البصرية.', 'تعديل التصاميم حسب ملاحظات العملاء.' ),
				'requirements' => array( 'إتقان Adobe Photoshop وIllustrator.', 'ملف أعمال يضم أعمالًا حديثة.', 'معرفة جيدة بقواعد التصميم والتايبوجرافي.', 'القدرة على الالتزام بمواعيد التسليم.' ),
			),
			'en' => array(
				'title' => 'Graphic Designer', 'company' => 'Creative Studio',
				'intro' => 'Creative Studio in Amman is looking for a part-time graphic designer to create brand identities and social content for education and e-commerce clients.',
				'tasks' => array( 'Design posts and stories consistent with brand identity.', 'Prepare print-ready files to spec.', 'Help build brand guideline documents.', 'Revise designs based on client feedback.' ),
				'requirements' => array( 'Strong Adobe Photoshop and Illustrator skills.', 'A portfolio of recent work.', 'Solid typography and design fundamentals.', 'Reliable with delivery deadlines.' ),
			),
		),
		array(
			'slug' => 'it-specialist-government', 'category' => 'government-jobs', 'location' => 'egypt', 'type' => 'full-time',
			'salary' => 'Negotiable', 'salary_ar' => 'يُحدد في المقابلة', 'apply' => 'https://example.com/apply/it-specialist',
			'ar' => array(
				'title' => 'أخصائي نظم معلومات', 'company' => 'مركز التحول الرقمي الحكومي',
				'intro' => 'يعلن مركز التحول الرقمي الحكومي عن حاجة لشغل وظيفة أخصائي نظم معلومات، ضمن فريق دعم الأنظمة الداخلية والخدمات الرقمية للمواطنين.',
				'tasks' => array( 'دعم المستخدمين وحل مشكلات الأنظمة.', 'متابعة النسخ الاحتياطي وسلامة البيانات.', 'توثيق الإجراءات الفنية وإعداد الأدلة.', 'المشاركة في اختبار الأنظمة الجديدة.' ),
				'requirements' => array( 'بكالوريوس حاسبات ومعلومات أو ما يعادله.', 'خبرة سنة في دعم الأنظمة.', 'معرفة بأساسيات الشبكات وقواعد البيانات.', 'اجتياز اختبارات الجهة الحكومية.' ),
			),
			'en' => array(
				'title' => 'Information Systems Specialist', 'company' => 'Government Digital Transformation Centre',
				'intro' => 'The Government Digital Transformation Centre is hiring an information systems specialist to support internal systems and citizen-facing digital services.',
				'tasks' => array( 'Support users and resolve system issues.', 'Maintain backups and data integrity.', 'Document technical procedures and manuals.', 'Take part in testing new systems.' ),
				'requirements' => array( 'Bachelor’s degree in computer science or equivalent.', '1 year of systems support experience.', 'Networking and database fundamentals.', 'Pass the government assessment.' ),
			),
		),
		array(
			'slug' => 'nurse-casablanca', 'category' => 'healthcare', 'location' => 'morocco', 'type' => 'full-time',
			'salary' => '7,000 – 9,000 MAD / month', 'salary_ar' => '7,000 - 9,000 درهم شهريًا', 'apply' => 'https://example.com/apply/nurse',
			'ar' => array(
				'title' => 'ممرض / ممرضة', 'company' => 'مستشفى الشفاء',
				'intro' => 'يحتاج مستشفى الشفاء في الدار البيضاء إلى ممرضين مؤهلين للعمل في قسم الباطنة، ضمن نظام مناوبات يشمل فترات ليلية.',
				'tasks' => array( 'متابعة العلامات الحيوية وتنفيذ تعليمات الأطباء.', 'تحضير المرضى للفحوصات والإجراءات.', 'توثيق الملاحظات في الملف الطبي الإلكتروني.', 'التواصل مع فريق الرعاية وأهل المريض.' ),
				'requirements' => array( 'دبلوم تمريض معتمد.', 'ترخيص مزاولة المهنة ساري.', 'خبرة سنة في بيئة مستشفى.', 'إجادة الفرنسية أو العربية.' ),
			),
			'en' => array(
				'title' => 'Nurse', 'company' => 'Al Shifa Hospital',
				'intro' => 'Al Shifa Hospital in Casablanca needs qualified nurses for its internal medicine ward, on a shift pattern that includes nights.',
				'tasks' => array( 'Monitor vital signs and carry out physician instructions.', 'Prepare patients for tests and procedures.', 'Record notes in the electronic medical file.', 'Communicate with the care team and families.' ),
				'requirements' => array( 'Recognised nursing diploma.', 'Valid professional licence.', '1 year of hospital experience.', 'French or Arabic proficiency.' ),
			),
		),
		array(
			'slug' => 'frontend-developer-remote', 'category' => 'remote-work', 'location' => 'remote', 'type' => 'freelance',
			'salary' => '$2,000 – $3,500 / month', 'salary_ar' => '2,000 - 3,500 دولار شهريًا', 'apply' => 'https://example.com/apply/frontend-remote',
			'ar' => array(
				'title' => 'مطور واجهات أمامية (عن بُعد)', 'company' => 'ريموت لابز',
				'intro' => 'تبحث ريموت لابز عن مطور واجهات أمامية محترف للعمل عن بُعد مع فريق موزع بين عدة دول، على منتجات SaaS تخدم آلاف المستخدمين.',
				'tasks' => array( 'بناء واجهات سريعة ومتوافقة مع الهواتف.', 'تحويل تصاميم Figma إلى مكونات قابلة لإعادة الاستخدام.', 'تحسين الأداء ودرجات Core Web Vitals.', 'المشاركة في مراجعة الأكواد والتخطيط الأسبوعي.' ),
				'requirements' => array( 'خبرة 4 سنوات في JavaScript.', 'إتقان React أو Vue وTypeScript.', 'فهم قوي لـ HTML الدلالي وإمكانية الوصول.', 'ساعات عمل متاحة مع توقيت أوروبا الشرقية.' ),
			),
			'en' => array(
				'title' => 'Frontend Developer (Remote)', 'company' => 'Remote Labs',
				'intro' => 'Remote Labs is hiring an experienced frontend developer to work remotely with a distributed team on SaaS products used by thousands.',
				'tasks' => array( 'Build fast, responsive interfaces.', 'Turn Figma designs into reusable components.', 'Improve performance and Core Web Vitals.', 'Join code reviews and weekly planning.' ),
				'requirements' => array( '4 years of JavaScript experience.', 'Strong React or Vue and TypeScript.', 'Solid semantic HTML and accessibility knowledge.', 'Availability overlapping Eastern European hours.' ),
			),
		),
		array(
			'slug' => 'marketing-intern-dubai', 'category' => 'sales-marketing', 'location' => 'uae', 'type' => 'internship',
			'salary' => '3,000 AED / month stipend', 'salary_ar' => 'مكافأة شهرية 3,000 درهم', 'apply' => 'https://example.com/apply/marketing-intern',
			'ar' => array(
				'title' => 'متدرب تسويق رقمي', 'company' => 'وكالة نمو',
				'intro' => 'تفتح وكالة نمو برنامج تدريب لمدة 6 أشهر في التسويق الرقمي، يمنح المتدرب خبرة عملية في إدارة الحملات وتحليل النتائج، مع إمكانية التعيين بعد اجتياز البرنامج.',
				'tasks' => array( 'مساعدة الفريق في إعداد حملات إعلانية.', 'تحليل نتائج الحملات وصياغة تقارير أسبوعية.', 'كتابة نصوص إعلانية قصيرة.', 'متابعة تفاعل الجمهور على المنصات.' ),
				'requirements' => array( 'حديث التخرج أو طالب في السنة الأخيرة.', 'شغف بالتسويق الرقمي والتعلم السريع.', 'إجادة العربية والإنجليزية.', 'القدرة على العمل 5 أيام أسبوعيًا.' ),
			),
			'en' => array(
				'title' => 'Digital Marketing Intern', 'company' => 'Growth Agency',
				'intro' => 'Growth Agency runs a six-month digital marketing internship with hands-on campaign management and reporting, with the possibility of a full-time offer.',
				'tasks' => array( 'Help the team set up ad campaigns.', 'Analyse campaign results and draft weekly reports.', 'Write short ad copy.', 'Track audience engagement across platforms.' ),
				'requirements' => array( 'Recent graduate or final-year student.', 'Passion for digital marketing and fast learning.', 'Fluent Arabic and English.', 'Available five days a week.' ),
			),
		),
	);

	return function_exists( 'autojobs_demo_jobs_extra' ) ? array_merge( $jobs, autojobs_demo_jobs_extra() ) : $jobs;
}

/**
 * Demo blog posts dataset (bilingual).
 *
 * @return array<int,array<string,mixed>>
 */
function autojobs_demo_posts_data() {
	$posts = array(
		array(
			'slug' => 'ats-cv-guide',
			'category' => array( 'cv-writing', 'job-search' ),
			'ar' => array(
				'title' => 'كيف تكتب سيرة ذاتية تجتاز أنظمة الفرز الآلي ATS',
				'excerpt' => 'أنظمة تتبع المتقدمين تقرأ سيرتك قبل أن يراها البشر. تعرّف على التنسيق والكلمات المفتاحية التي ترفع فرصك في الوصول إلى المقابلة.',
				'content' => '<p>أصبحت معظم الشركات تستخدم أنظمة تتبع المتقدمين (ATS) لفرز السير الذاتية قبل وصولها إلى مسؤول التوظيف. هذا يعني أن سيرتك قد تُرفض آليًا بسبب تنسيق غير مناسب أو كلمات مفتاحية ناقصة، حتى لو كانت خبرتك ممتازة.</p><h2>1. اختر تنسيقًا بسيطًا</h2><p>تجنّب الجداول المعقدة والرسوم البيانية والأعمدة المتعددة. أفضل تنسيق هو قائمة واحدة واضحة بعناوين قياسية مثل «الخبرة العملية» و«التعليم» و«المهارات».</p><h2>2. طابق الكلمات المفتاحية</h2><p>اقرأ وصف الوظيفة بعناية واستخرج المصطلحات المتكررة، ثم استخدم نفس الصياغة في سيرتك. لا تحشِ الكلمات بشكل مصطنع؛ اربطها بإنجازات حقيقية.</p><h2>3. اكتب إنجازات قابلة للقياس</h2><p>بدل «مسؤول عن التسويق»، اكتب «أدرت حملات تسويق رقمية رفعت عدد العملاء المحتملين بنسبة 38% خلال ستة أشهر».</p><h2>4. راجع الأخطاء الإملائية</h2><p>خطأ واحد في اسم الشركة أو المسمى الوظيفي قد يقلل ثقة القارئ بشكل كبير.</p><h2>5. اجعلها صفحة إلى صفحتين</h2><p>لأصحاب الخبرة أقل من خمس سنوات، صفحة واحدة كافية. للأكثر خبرة، صفحتان مقبولتان.</p><p>أخيرًا، خصّص نسخة من سيرتك لكل وظيفة. النسخة المخصصة تتفوق دائمًا على النسخة العامة.</p>',
			),
			'en' => array(
				'title' => 'How to Write a CV That Beats Applicant Tracking Systems',
				'excerpt' => 'ATS software reads your CV before a human does. Learn the formatting and keywords that get your application to the interview stage.',
				'content' => '<p>Most companies now use an applicant tracking system (ATS) to screen CVs before a recruiter sees them. A great CV can still be rejected automatically because of awkward formatting or missing keywords.</p><h2>1. Keep the layout simple</h2><p>Avoid complex tables, graphics and multi-column layouts. Use one clear column with standard headings such as Experience, Education and Skills.</p><h2>2. Mirror the job keywords</h2><p>Read the job description carefully and reuse the exact terms it uses — for example “Agile project management” rather than a loose synonym. Tie each keyword to real work you have done.</p><h2>3. Write measurable achievements</h2><p>Instead of “responsible for marketing”, write “ran digital campaigns that increased qualified leads by 38% in six months”.</p><h2>4. Proofread everything</h2><p>One spelling mistake in a company name can seriously damage trust. Use a spell checker and ask someone else to review the document.</p><h2>5. Keep it to one or two pages</h2><p>Under five years of experience, one page is enough. More senior profiles can use two.</p><p>Finally, tailor a version of your CV for every application. A tailored CV consistently outperforms a generic one.</p>',
			),
		),
		array(
			'slug' => 'job-interview-questions',
			'category' => array( 'interviews' ),
			'ar' => array(
				'title' => 'أكثر أسئلة المقابلات الشخصية شيوعًا وكيف تجيب عنها',
				'excerpt' => 'أسئلة المقابلة ليست اختبارًا للحفظ، بل لطريقة تفكيرك. إليك إجابات نموذجية لأشهر ستة أسئلة في سوق العمل العربي.',
				'content' => '<p>المقابلة الشخصية ليست اختبارًا للمعلومات، بل فرصة لإظهار طريقة تفكيرك وقدرتك على التواصل. الأسئلة تتكرر كثيرًا، والاستعداد لها يمنحك ثقة واضحة.</p><h2>1. حدّثني عن نفسك</h2><p>لا تسرد سيرتك الذاتية كاملة. اذكر خبرتك الحالية، وإنجازين بارزين، ولماذا أنت مهتم بهذه الوظيفة تحديدًا.</p><h2>2. ما نقاط قوتك وضعفك؟</h2><p>اختر قوة مرتبطة بالوظيفة وادعمها بمثال. أما الضعف فاختر شيئًا حقيقيًا لكنه غير جوهري، واشرح الخطوات التي تتخذها لتطويره.</p><h2>3. لماذا تريد العمل معنا؟</h2><p>أظهر أنك قرأت عن الشركة: منتجاتها وقيمها ومشروع حديث. اربط ذلك بمهاراتك.</p><h2>4. أخبرني عن موقف صعب واجهته</h2><p>استخدم طريقة STAR: الموقف، المهمة، الإجراء، النتيجة. اختر موقفًا انتهى بنتيجة إيجابية.</p><h2>5. أين ترى نفسك بعد خمس سنوات؟</h2><p>اذكر مسارًا واقعيًا مرتبطًا بالوظيفة، مثل التخصص في مجال تقني أو قيادة فريق صغير.</p><h2>6. هل لديك أسئلة لنا؟</h2><p>اسأل عن شكل النجاح في الوظيفة بعد ستة أشهر، أو عن أكبر تحدٍ يواجه الفريق. الأسئلة الجيدة تعكس اهتمامًا حقيقيًا.</p>',
			),
			'en' => array(
				'title' => 'The Most Common Interview Questions and How to Answer Them',
				'excerpt' => 'Interviews test how you think, not how well you memorise. Here are strong answers to six questions you will almost certainly hear.',
				'content' => '<p>An interview is not a knowledge quiz; it is a chance to show how you think and communicate. The same questions come up again and again, so preparation pays off immediately.</p><h2>1. Tell me about yourself</h2><p>Do not recite your CV. Summarise your current role, two key achievements and why this job interests you specifically.</p><h2>2. What are your strengths and weaknesses?</h2><p>Choose a strength relevant to the role and back it with an example. For a weakness, pick something real but not central to the job, and explain what you are doing to improve.</p><h2>3. Why do you want to work here?</h2><p>Show that you have researched the company: its products, values and a recent project. Connect that to your skills.</p><h2>4. Tell me about a difficult situation</h2><p>Use STAR — Situation, Task, Action, Result — and pick a story with a positive outcome and a clear lesson.</p><h2>5. Where do you see yourself in five years?</h2><p>Describe a realistic path linked to the role, such as deepening technical expertise or leading a small team.</p><h2>6. Do you have any questions for us?</h2><p>Ask what success looks like after six months, or what the biggest challenge for the team is. Good questions show genuine interest.</p>',
			),
		),
		array(
			'slug' => 'skills-2026',
			'category' => array( 'career-growth' ),
			'ar' => array(
				'title' => '7 مهارات يطلبها سوق العمل العربي في 2026',
				'excerpt' => 'من تحليل البيانات إلى الذكاء الاصطناعي التطبيقي، هذه المهارات تتصدر إعلانات الوظائف في المنطقة العربية هذا العام.',
				'content' => '<p>يتغير سوق العمل العربي بسرعة، وتتغير معه المهارات التي تبحث عنها الشركات. رصدنا الإعلانات المنشورة مؤخرًا، وهذه أبرز سبع مهارات تتكرر في مختلف التخصصات.</p><h2>1. تحليل البيانات</h2><p>لم تعد حكرًا على المحللين. إجادة Excel المتقدم وSQL أصبحت مطلوبة في التسويق والعمليات والموارد البشرية.</p><h2>2. الذكاء الاصطناعي التطبيقي</h2><p>الشركات تبحث عن أشخاص يعرفون استخدام أدوات الذكاء الاصطناعي في عملهم اليومي: صياغة المحتوى، تحليل الملاحظات، وأتمتة المهام المتكررة.</p><h2>3. الأمن السيبراني الأساسي</h2><p>معظم الوظائف التقنية تطلب فهمًا لمبادئ حماية البيانات وإدارة الصلاحيات.</p><h2>4. التواصل بالعربية والإنجليزية</h2><p>الشركات الإقليمية تعمل بلغتين، والقدرة على الكتابة الواضحة شرط أساسي.</p><h2>5. إدارة المشاريع الرشيقة</h2><p>معرفة أساسيات Scrum وKanban مطلوبة في فرق التطوير والتسويق وحتى العمليات.</p><h2>6. التفكير النقدي</h2><p>القدرة على طرح السؤال الصحيح قبل تنفيذ المهمة توفر وقتًا وموارد.</p><h2>7. التعلم المستمر</h2><p>الأدوات تتغير كل عام. من يخصص ساعات أسبوعية للتعلم يبقى في المقدمة.</p>',
			),
			'en' => array(
				'title' => '7 Skills Employers in the Middle East Want in 2026',
				'excerpt' => 'From data analysis to applied AI, these are the skills showing up most often in regional job ads this year.',
				'content' => '<p>The regional job market is changing quickly, and so are the skills employers look for. We reviewed recent listings to identify the seven capabilities that appear across disciplines.</p><h2>1. Data analysis</h2><p>No longer limited to analysts. Advanced Excel and SQL are now requested in marketing, operations and HR roles.</p><h2>2. Applied AI</h2><p>Companies want people who can use AI tools in daily work: drafting content, analysing feedback and automating repetitive tasks.</p><h2>3. Core cybersecurity</h2><p>Most technical roles now expect an understanding of data protection and permission management.</p><h2>4. Bilingual communication</h2><p>Regional companies work in Arabic and English. Clear writing in both is a baseline requirement.</p><h2>5. Agile project management</h2><p>Scrum and Kanban fundamentals are requested in product, marketing and operations teams.</p><h2>6. Critical thinking</h2><p>Asking the right question before executing saves time and money.</p><h2>7. Continuous learning</h2><p>Tools change every year. People who invest a few hours weekly stay ahead.</p>',
			),
		),
		array(
			'slug' => 'remote-work-guide',
			'category' => array( 'remote-work' ),
			'ar' => array(
				'title' => 'العمل عن بُعد: دليل عملي للبدء والاستمرار',
				'excerpt' => 'العمل عن بُعد يمنح حرية كبيرة، لكنه يتطلب انضباطًا وأدوات واضحة. إليك خطة عملية لأول 30 يومًا.',
				'content' => '<p>انتشر العمل عن بُعد في المنطقة العربية بعد 2020، وأصبح خيارًا حقيقيًا للكثير من التخصصات التقنية والإبداعية. لكن النجاح فيه لا يعتمد على المهارة وحدها، بل على تنظيم الوقت والتواصل الواضح.</p><h2>جهّز مساحة عمل ثابتة</h2><p>اختر مكانًا هادئًا بإضاءة جيدة وكرسي مريح وإنترنت مستقر.</p><h2>اتفق على ساعات واضحة</h2><p>حدد مواعيد بداية ونهاية، وأخبر فريقك بأوقات توفرك، واستخدم تقويمًا مشتركًا.</p><h2>اكتب أكثر مما تتحدث</h2><p>في الفرق الموزعة، التواصل المكتوب هو الأساس. اكتب تحديثات قصيرة ووثّق القرارات في مكان واحد.</p><h2>احمِ تركيزك</h2><p>أغلق الإشعارات أثناء فترات العمل العميق، واعتمد على قوائم مهام يومية من ثلاث أولويات فقط.</p><h2>افصل العمل عن الحياة</h2><p>أنهِ يومك بطقس واضح: أغلق الحاسوب، اخرج للمشي، ولا تفتح البريد بعد ساعة معينة.</p><p>أخيرًا، اطلب ملاحظات دورية من مديرك. التوثيق الجيد والتحديثات المنتظمة تجعل مساهمتك مرئية.</p>',
			),
			'en' => array(
				'title' => 'Remote Work: A Practical Guide to Starting and Sustaining It',
				'excerpt' => 'Remote work offers real freedom, but it demands structure and clear communication. Here is a plan for your first 30 days.',
				'content' => '<p>Remote work spread across the Middle East after 2020 and is now a realistic option for many technical and creative roles. Success depends less on talent than on time management and clear communication.</p><h2>Set up a dedicated workspace</h2><p>Choose a quiet spot with good light, a comfortable chair and reliable internet.</p><h2>Agree on clear hours</h2><p>Define start and finish times, share your availability with the team and use a shared calendar.</p><h2>Write more than you speak</h2><p>In distributed teams, written communication is the default. Post short updates and document decisions in one place everyone can find.</p><h2>Protect your focus</h2><p>Turn off notifications during deep work and keep a daily list of three priorities only.</p><h2>Separate work from life</h2><p>End the day with a clear routine: close the laptop, take a walk, and stop checking email after a set hour.</p><p>Finally, ask your manager for regular feedback. Good documentation makes your contribution visible.</p>',
			),
		),
	);

	if ( function_exists( 'autojobs_demo_posts_extra' ) ) {
		$posts = array_merge( $posts, autojobs_demo_posts_extra() );
	}

	return $posts;
}

/**
 * Build a demo job body in one language.
 *
 * @param array  $job  Job data.
 * @param string $lang Language.
 * @return string
 */
function autojobs_demo_job_body( $job, $lang ) {
	$data   = $job[ $lang ];
	$labels = 'ar' === $lang
		? array( 'summary' => 'ملخص الوظيفة', 'role' => 'المسمى الوظيفي', 'field' => 'التخصص', 'place' => 'مقر العمل', 'type' => 'نوع الدوام', 'salary' => 'الراتب', 'tasks' => 'المسؤوليات الرئيسية', 'requirements' => 'المؤهلات والمتطلبات', 'apply' => 'طريقة التقديم', 'apply_text' => 'للتقديم على هذه الوظيفة، استخدم زر «التقديم على الوظيفة» في نهاية الصفحة. يُفضّل إرفاق سيرة ذاتية محدّثة بصيغة PDF.', 'unknown' => 'غير محدد' )
		: array( 'summary' => 'Job Summary', 'role' => 'Role', 'field' => 'Category', 'place' => 'Location', 'type' => 'Employment type', 'salary' => 'Salary', 'tasks' => 'Key responsibilities', 'requirements' => 'Requirements', 'apply' => 'How to apply', 'apply_text' => 'Use the “Apply for this job” button at the end of this page. Please attach an up-to-date PDF CV.', 'unknown' => 'Not specified' );

	$terms = array(
		'job_category' => '',
		'job_location' => '',
		'job_type'     => '',
	);
	$field_map = array( 'category' => 'job_category', 'location' => 'job_location', 'type' => 'job_type' );

	foreach ( $field_map as $field => $taxonomy ) {
		$term = get_term_by( 'slug', $job[ $field ], $taxonomy );
		$terms[ $taxonomy ] = $term instanceof WP_Term ? autojobs_term_name( $term ) : '';
	}

	$salary = 'ar' === $lang ? $job['salary_ar'] : $job['salary'];
	$title  = $data['title'];

	$html  = '<p>' . esc_html( $data['intro'] ) . '</p>';
	$html .= '<h2>' . esc_html( $labels['summary'] ) . '</h2><ul class="autojobs-job-facts">';
	$html .= '<li><strong>' . esc_html( $labels['role'] ) . ':</strong> ' . esc_html( $title ) . '</li>';
	$html .= '<li><strong>' . esc_html( $labels['field'] ) . ':</strong> ' . esc_html( $terms['job_category'] ? $terms['job_category'] : $labels['unknown'] ) . '</li>';
	$html .= '<li><strong>' . esc_html( $labels['place'] ) . ':</strong> ' . esc_html( $terms['job_location'] ? $terms['job_location'] : $labels['unknown'] ) . '</li>';
	$html .= '<li><strong>' . esc_html( $labels['type'] ) . ':</strong> ' . esc_html( $terms['job_type'] ? $terms['job_type'] : $labels['unknown'] ) . '</li>';
	$html .= '<li><strong>' . esc_html( $labels['salary'] ) . ':</strong> ' . esc_html( $salary ) . '</li>';
	$html .= '</ul>';

	$html .= '<h2>' . esc_html( $labels['tasks'] ) . '</h2><ul>';
	foreach ( $data['tasks'] as $task ) {
		$html .= '<li>' . esc_html( $task ) . '</li>';
	}
	$html .= '</ul>';

	$html .= '<h2>' . esc_html( $labels['requirements'] ) . '</h2><ul>';
	foreach ( $data['requirements'] as $requirement ) {
		$html .= '<li>' . esc_html( $requirement ) . '</li>';
	}
	$html .= '</ul>';

	$html .= '<h2>' . esc_html( $labels['apply'] ) . '</h2>';
	$html .= '<p>' . esc_html( $labels['apply_text'] ) . '</p>';

	return $html;
}

/**
 * Import demo jobs and articles.
 *
 * @return void
 */
function autojobs_import_demo_content() {
	autojobs_seed_terms();
	autojobs_create_legal_pages();

	$now = current_time( 'timestamp' );

	foreach ( autojobs_demo_jobs_data() as $index => $job ) {
		$existing = new WP_Query(
			array(
				'post_type'      => 'job',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_key'       => '_aj_demo_slug', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'     => $job['slug'], // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);

		if ( ! empty( $existing->posts ) ) {
			continue;
		}

		$post_date = gmdate( 'Y-m-d H:i:s', $now - ( $index * 8 * HOUR_IN_SECONDS ) );
		$cat       = get_term_by( 'slug', $job['category'], 'job_category' );

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'job',
				'post_status'  => 'publish',
				'post_title'   => $job['ar']['title'],
				'post_name'    => $job['slug'],
				'post_content' => autojobs_demo_job_body( $job, 'ar' ),
				'post_excerpt' => wp_trim_words( $job['ar']['intro'], 40, '…' ),
				'post_date'    => $post_date,
				'post_category'=> array(),
			),
			true
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		update_post_meta( $post_id, '_aj_title_ar', $job['ar']['title'] );
		update_post_meta( $post_id, '_aj_title_en', $job['en']['title'] );
		update_post_meta( $post_id, '_job_title_ar', $job['ar']['title'] );
		update_post_meta( $post_id, '_job_title_en', $job['en']['title'] );
		update_post_meta( $post_id, '_job_content_en', autojobs_demo_job_body( $job, 'en' ) );
		update_post_meta( $post_id, '_aj_content_en', autojobs_demo_job_body( $job, 'en' ) );
		update_post_meta( $post_id, '_job_excerpt_en', wp_trim_words( $job['en']['intro'], 30, '…' ) );
		update_post_meta( $post_id, '_job_company_name', $job['ar']['company'] );
		update_post_meta( $post_id, '_job_company_name_ar', $job['ar']['company'] );
		update_post_meta( $post_id, '_job_company_name_en', $job['en']['company'] );
		update_post_meta( $post_id, '_job_salary', 'ar' === autojobs_lang() ? $job['salary_ar'] : $job['salary'] );
		update_post_meta( $post_id, '_job_apply_url', $job['apply'] );
		update_post_meta( $post_id, '_job_expiry_date', gmdate( 'Y-m-d', $now + 120 * DAY_IN_SECONDS ) );
		update_post_meta( $post_id, '_job_featured', $index < 3 ? '1' : '0' );
		update_post_meta( $post_id, '_aj_demo', '1' );
		update_post_meta( $post_id, '_aj_demo_slug', $job['slug'] );

		foreach ( array( 'job_category' => $job['category'], 'job_location' => $job['location'], 'job_type' => $job['type'] ) as $taxonomy => $slug ) {
			$term = get_term_by( 'slug', $slug, $taxonomy );

			if ( $term instanceof WP_Term ) {
				wp_set_object_terms( $post_id, array( (int) $term->term_id ), $taxonomy, false );
			}
		}

		autojobs_generate_cover( $post_id );
	}

	autojobs_seed_blog_categories();

	foreach ( autojobs_demo_posts_data() as $index => $post ) {
		$content_ar = str_replace( '{{THEME}}', get_template_directory_uri(), (string) $post['ar']['content'] );
		$content_en = str_replace( '{{THEME}}', get_template_directory_uri(), (string) $post['en']['content'] );
		$existing   = get_page_by_path( $post['slug'], OBJECT, 'post' );

		if ( function_exists( 'autojobs_demo_content_with_figure' ) ) {
			$content_ar = autojobs_demo_content_with_figure( $content_ar, $post, 'ar' );
			$content_en = autojobs_demo_content_with_figure( $content_en, $post, 'en' );
		}

		if ( $existing instanceof WP_Post ) {
			autojobs_upgrade_demo_post( $existing->ID, $post );
			wp_update_post(
				array(
					'ID'        => $existing->ID,
					'post_date' => gmdate( 'Y-m-d H:i:s', $now - ( $index * 4 * HOUR_IN_SECONDS ) ),
				)
			);
			continue;
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_title'   => $post['ar']['title'],
				'post_name'    => $post['slug'],
				'post_content' => $content_ar,
				'post_excerpt' => $post['ar']['excerpt'],
				'post_date'    => gmdate( 'Y-m-d H:i:s', $now - ( $index * 4 * HOUR_IN_SECONDS ) ),
			),
			true
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		update_post_meta( $post_id, '_aj_title_ar', $post['ar']['title'] );
		update_post_meta( $post_id, '_aj_title_en', $post['en']['title'] );
		update_post_meta( $post_id, '_aj_content_en', $content_en );
		update_post_meta( $post_id, '_aj_excerpt_en', $post['en']['excerpt'] );
		update_post_meta( $post_id, '_aj_demo', '1' );

		if ( ! empty( $post['category'] ) ) {
			wp_set_object_terms( $post_id, (array) $post['category'], 'category', false );
		}

		autojobs_generate_cover( $post_id );
	}

	autojobs_setup_blog_and_menus();
}

/* -------------------------------------------------------------------------
 * Contact form + job alerts
 * ---------------------------------------------------------------------- */

/**
 * Contact form shortcode.
 *
 * @return string
 */
function autojobs_contact_form_shortcode() {
	$nonce = wp_create_nonce( 'autojobs_contact' );

	ob_start();
	?>
	<form class="autojobs-contact-form" id="autojobs-contact-form" data-autojobs-contact novalidate>
		<div class="autojobs-field-row">
			<p class="autojobs-field">
				<label for="autojobs-contact-name"><?php echo esc_html( autojobs_t( 'contact_name' ) ); ?> <span aria-hidden="true">*</span></label>
				<input type="text" id="autojobs-contact-name" name="name" required autocomplete="name" placeholder="<?php echo esc_attr( autojobs_t( 'contact_name_ph' ) ); ?>">
			</p>
			<p class="autojobs-field">
				<label for="autojobs-contact-email"><?php echo esc_html( autojobs_t( 'contact_email' ) ); ?> <span aria-hidden="true">*</span></label>
				<input type="email" id="autojobs-contact-email" name="email" required autocomplete="email" placeholder="name@example.com" dir="ltr">
			</p>
		</div>

		<p class="autojobs-field">
			<label for="autojobs-contact-subject"><?php echo esc_html( autojobs_t( 'contact_subject' ) ); ?></label>
			<input type="text" id="autojobs-contact-subject" name="subject" placeholder="<?php echo esc_attr( autojobs_t( 'contact_subject_ph' ) ); ?>">
		</p>

		<p class="autojobs-field">
			<label for="autojobs-contact-message"><?php echo esc_html( autojobs_t( 'contact_message' ) ); ?> <span aria-hidden="true">*</span></label>
			<textarea id="autojobs-contact-message" name="message" rows="6" required placeholder="<?php echo esc_attr( autojobs_t( 'contact_message_ph' ) ); ?>"></textarea>
		</p>

		<p class="autojobs-hp" aria-hidden="true">
			<label for="autojobs-website"><?php echo esc_html( autojobs_t( 'contact_spam' ) ); ?></label>
			<input type="text" id="autojobs-website" name="website" tabindex="-1" autocomplete="off">
		</p>

		<input type="hidden" name="nonce" value="<?php echo esc_attr( $nonce ); ?>">

		<p class="autojobs-field autojobs-field--submit">
			<button type="submit" class="autojobs-btn autojobs-btn--primary"><?php echo autojobs_icon( 'mail', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( autojobs_t( 'send_message' ) ); ?></span></button>
			<span class="autojobs-contact-form__status" role="status" aria-live="polite"></span>
		</p>
	</form>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'autojobs_contact_form', 'autojobs_contact_form_shortcode' );

/**
 * Contact AJAX handler.
 *
 * @return void
 */
function autojobs_handle_contact_form() {
	check_ajax_referer( 'autojobs_contact', 'nonce' );

	$honeypot = isset( $_POST['website'] ) ? sanitize_text_field( wp_unslash( $_POST['website'] ) ) : '';

	if ( '' !== $honeypot ) {
		wp_send_json_error( array( 'message' => autojobs_t( 'contact_error' ) ), 400 );
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$subject = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( mb_strlen( $name ) < 2 || ! is_email( $email ) || mb_strlen( $message ) < 10 ) {
		wp_send_json_error( array( 'message' => autojobs_t( 'contact_invalid' ) ), 400 );
	}

	$ip       = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$rate_key = 'autojobs_contact_' . md5( $ip );
	$hits     = (int) get_transient( $rate_key );

	if ( $hits >= 5 ) {
		wp_send_json_error( array( 'message' => autojobs_t( 'contact_rate' ) ), 429 );
	}

	set_transient( $rate_key, $hits + 1, HOUR_IN_SECONDS );

	$to      = autojobs_get_option( 'autojobs_contact_email', get_option( 'admin_email' ) );
	$subject = $subject ? $subject : autojobs_text( 'رسالة جديدة من نموذج اتصل بنا', 'New message from the contact form' );

	$body  = sprintf( "%s: %s\n", autojobs_t( 'contact_name' ), $name );
	$body .= sprintf( "%s: %s\n", autojobs_t( 'contact_email' ), $email );
	$body .= sprintf( "%s: %s\n\n", autojobs_t( 'contact_subject' ), $subject );
	$body .= $message;

	$sent = wp_mail(
		$to,
		'[' . get_bloginfo( 'name' ) . '] ' . $subject,
		$body,
		array(
			'Content-Type: text/plain; charset=UTF-8',
			'Reply-To: ' . $name . ' <' . $email . '>',
		)
	);

	if ( ! $sent ) {
		wp_send_json_error( array( 'message' => autojobs_t( 'contact_error' ) ), 500 );
	}

	wp_send_json_success( array( 'message' => autojobs_t( 'contact_success' ) ) );
}
add_action( 'wp_ajax_autojobs_contact', 'autojobs_handle_contact_form' );
add_action( 'wp_ajax_nopriv_autojobs_contact', 'autojobs_handle_contact_form' );

/**
 * Job alerts (newsletter) AJAX handler.
 *
 * @return void
 */
function autojobs_handle_alerts() {
	check_ajax_referer( 'autojobs_alerts', 'nonce' );

	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';

	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => autojobs_t( 'invalid_email' ) ), 400 );
	}

	$subscribers = get_option( 'autojobs_subscribers', array() );
	$subscribers = is_array( $subscribers ) ? $subscribers : array();

	if ( isset( $subscribers[ $email ] ) ) {
		wp_send_json_success( array( 'message' => autojobs_t( 'already_subscribed' ) ) );
	}

	$subscribers[ $email ] = time();

	update_option( 'autojobs_subscribers', $subscribers, false );

	wp_send_json_success( array( 'message' => autojobs_t( 'subscribed' ) ) );
}
add_action( 'wp_ajax_autojobs_alerts', 'autojobs_handle_alerts' );
add_action( 'wp_ajax_nopriv_autojobs_alerts', 'autojobs_handle_alerts' );

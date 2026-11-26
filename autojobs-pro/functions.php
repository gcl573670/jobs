<?php
/**
 * AutoJobs Pro (توظيف برو) — theme bootstrap.
 *
 * Native bilingual Arabic/English job board theme with zero-config automated
 * content, RSS aggregation, generated cover images and AdSense readiness.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AJ_VERSION', '2.9.4' );
define( 'AJ_PATH', trailingslashit( get_template_directory() ) );
define( 'AJ_URL', trailingslashit( get_template_directory_uri() ) );

require_once AJ_PATH . 'inc/i18n-strings.php';
require_once AJ_PATH . 'inc/auto-translate.php';
require_once AJ_PATH . 'inc/template-tags.php';
require_once AJ_PATH . 'inc/seo.php';
require_once AJ_PATH . 'inc/job-visuals.php';
require_once AJ_PATH . 'inc/demo-jobs.php';
require_once AJ_PATH . 'inc/demo-content.php';
require_once AJ_PATH . 'inc/cpt-taxonomies.php';
require_once AJ_PATH . 'inc/auto-importer.php';
require_once AJ_PATH . 'inc/customizer-options.php';
require_once AJ_PATH . 'inc/customizer-sources.php';
require_once AJ_PATH . 'inc/adsense-setup.php';
require_once AJ_PATH . 'inc/theme-info.php';
require_once AJ_PATH . 'inc/ajax-filter.php';

/**
 * Theme setup.
 *
 * @return void
 */
function autojobs_setup() {
	load_theme_textdomain( 'autojobs-pro', AJ_PATH . 'languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 260,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary'      => __( 'Primary menu', 'autojobs-pro' ),
			'footer_legal' => __( 'Footer legal links', 'autojobs-pro' ),
		)
	);

	add_image_size( 'autojobs-card', 640, 400, true );
	add_image_size( 'autojobs-logo', 120, 120, true );
	add_image_size( 'autojobs-cover', 1200, 630, true );

	$GLOBALS['content_width'] = 820;
}
add_action( 'after_setup_theme', 'autojobs_setup' );

/**
 * Google Fonts URL for the active language.
 *
 * @return string
 */
function autojobs_fonts_url() {
	if ( 'en' === autojobs_lang() ) {
		return 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap';
	}

	return 'https://fonts.googleapis.com/css2?family=Cairo:wght@500;600;700;800&family=Tajawal:wght@400;500;700&display=swap';
}

/**
 * Front-end styles and scripts.
 *
 * @return void
 */
function autojobs_scripts() {
	wp_enqueue_style( 'autojobs-fonts', autojobs_fonts_url(), array(), null );
	wp_enqueue_style( 'autojobs-style', get_stylesheet_uri(), array(), AJ_VERSION );

	wp_enqueue_script(
		'autojobs-main',
		AJ_URL . 'assets/js/main.js',
		array(),
		AJ_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_localize_script(
		'autojobs-main',
		'AutoJobs',
		array(
			'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
			'nonce'     => wp_create_nonce( 'autojobs_public_nonce' ),
			'homeUrl'   => home_url( '/' ),
			'jobsUrl'   => get_post_type_archive_link( 'job' ),
			'lang'      => autojobs_lang(),
			'gate'      => autojobs_option_enabled( 'autojobs_apply_gate', false ),
			'countdown' => max( 3, (int) autojobs_get_option( 'autojobs_apply_countdown', 20 ) ),
			'i18n'      => array(
				'loadMore'      => autojobs_t( 'load_more' ),
				'error'         => 'ar' === autojobs_lang() ? 'حدث خطأ في الاتصال. حاول مرة أخرى.' : 'A connection error occurred. Please try again.',
				'copied'        => autojobs_t( 'copied' ),
				'copyLink'      => autojobs_t( 'copy_link' ),
				'sending'       => autojobs_t( 'sending' ),
				'sendError'     => autojobs_t( 'contact_error' ),
				'subscribing'   => autojobs_t( 'subscribing' ),
				'subscribed'    => autojobs_t( 'subscribed' ),
				'invalidEmail'  => autojobs_t( 'invalid_email' ),
				'subscribeError'=> autojobs_t( 'subscribe_error' ),
				'subscribe'     => autojobs_t( 'subscribe' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'autojobs_scripts' );

/**
 * Load the Google Fonts stylesheet asynchronously (zero render blocking).
 *
 * @param string $html   Link tag.
 * @param string $handle Style handle.
 * @return string
 */
function autojobs_async_fonts( $html, $handle ) {
	if ( 'autojobs-fonts' !== $handle ) {
		return $html;
	}

	$href = autojobs_fonts_url();

	return '<link rel="preload" as="style" href="' . esc_url( $href ) . '" onload="this.onload=null;this.rel=\'stylesheet\'">'
		. '<noscript><link rel="stylesheet" href="' . esc_url( $href ) . '"></noscript>';
}
add_filter( 'style_loader_tag', 'autojobs_async_fonts', 10, 2 );

/**
 * Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 * @return void
 */
function autojobs_customize_register( $wp_customize ) {
	$sanitize_ad = static function ( $value ) {
		return current_user_can( 'unfiltered_html' ) ? $value : wp_kses_post( $value );
	};

	$wp_customize->add_panel(
		'autojobs_theme',
		array(
			'title'    => autojobs_text( 'إعدادات القالب', 'Theme settings' ),
			'priority' => 25,
		)
	);

	/* Hero */
	$wp_customize->add_section(
		'autojobs_hero',
		array(
			'title' => autojobs_text( 'قسم البطل (Hero)', 'Hero section' ),
			'panel' => 'autojobs_theme',
		)
	);

	$hero_fields = array(
		'hero_title'    => array( 'default' => '', 'label' => autojobs_text( 'عنوان قسم البطل', 'Hero title' ), 'type' => 'text', 'sanitize' => 'sanitize_text_field' ),
		'hero_subtitle' => array( 'default' => '', 'label' => autojobs_text( 'وصف قسم البطل', 'Hero subtitle' ), 'type' => 'textarea', 'sanitize' => 'sanitize_textarea_field' ),
		'hero_badge'    => array( 'default' => '', 'label' => autojobs_text( 'شارة قسم البطل', 'Hero badge' ), 'type' => 'text', 'sanitize' => 'sanitize_text_field' ),
	);

	foreach ( $hero_fields as $key => $field ) {
		$wp_customize->add_setting(
			'autojobs_' . $key,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => $field['sanitize'],
			)
		);
		$wp_customize->add_control(
			'autojobs_' . $key,
			array(
				'label'   => $field['label'],
				'section' => 'autojobs_hero',
				'type'    => $field['type'],
			)
		);
	}

	/* Options */
	$wp_customize->add_section(
		'autojobs_options',
		array(
			'title' => autojobs_text( 'إعدادات الوظائف والموقع', 'Jobs & site options' ),
			'panel' => 'autojobs_theme',
		)
	);

	$wp_customize->add_setting( 'autojobs_apply_gate', array( 'default' => false, 'sanitize_callback' => 'wp_validate_boolean' ) );
	$wp_customize->add_control(
		'autojobs_apply_gate',
		array(
			'label'       => autojobs_text( 'تفعيل بوابة التقديم (عدّاد قبل إظهار الرابط)', 'Enable application gate (countdown before revealing the link)' ),
			'description' => autojobs_text( 'يعرض زرًا ثم عدّادًا قصيرًا قبل كشف رابط التقديم.', 'Shows a button and a short countdown before revealing the application link.' ),
			'section'     => 'autojobs_options',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting( 'autojobs_apply_countdown', array( 'default' => 20, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		'autojobs_apply_countdown',
		array(
			'label'       => autojobs_text( 'مدة العدّاد (بالثواني)', 'Countdown length (seconds)' ),
			'section'     => 'autojobs_options',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 3, 'max' => 60, 'step' => 1 ),
		)
	);

	$wp_customize->add_setting( 'autojobs_dark_mode', array( 'default' => true, 'sanitize_callback' => 'wp_validate_boolean' ) );
	$wp_customize->add_control(
		'autojobs_dark_mode',
		array(
			'label'   => autojobs_text( 'إظهار زر الوضع الليلي', 'Show dark mode toggle' ),
			'section' => 'autojobs_options',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting( 'autojobs_contact_email', array( 'default' => get_option( 'admin_email' ), 'sanitize_callback' => 'sanitize_email' ) );
	$wp_customize->add_control(
		'autojobs_contact_email',
		array(
			'label'   => autojobs_text( 'بريد استلام رسائل «اتصل بنا»', 'Contact form recipient email' ),
			'section' => 'autojobs_options',
			'type'    => 'email',
		)
	);

	$wp_customize->add_setting( 'autojobs_footer_text', array( 'default' => '', 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control(
		'autojobs_footer_text',
		array(
			'label'   => autojobs_text( 'نبذة التذييل', 'Footer blurb' ),
			'section' => 'autojobs_options',
			'type'    => 'textarea',
		)
	);

	/* AdSense */
	$wp_customize->add_section(
		'autojobs_adsense',
		array(
			'title'       => autojobs_text( 'مساحات إعلانات أدسنس', 'AdSense slots' ),
			'description' => autojobs_text( 'ألصق كود إعلان أدسنس في كل مساحة. المساحات لها ارتفاع ثابت لمنع اهتزاز التصميم (CLS = 0).', 'Paste AdSense code into each slot. Fixed heights keep layout shift at 0.00 CLS.' ),
			'panel'       => 'autojobs_theme',
		)
	);

	$ad_slots = array(
		'autojobs_ads_header'       => autojobs_text( '1. أعلى الصفحة (Leaderboard)', '1. Header leaderboard' ),
		'autojobs_ads_below_hero'   => autojobs_text( '2. أسفل قسم البحث', '2. Below hero search' ),
		'autojobs_ads_in_article'   => autojobs_text( '3. داخل المقال بعد الفقرة الثانية', '3. In-article after 2nd paragraph' ),
		'autojobs_ads_before_apply' => autojobs_text( '4. قبل زر التقديم', '4. Before apply button' ),
		'autojobs_ads_sidebar'      => autojobs_text( '5. الشريط الجانبي الثابت', '5. Sticky sidebar' ),
	);

	foreach ( $ad_slots as $key => $label ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => '',
				'sanitize_callback' => $sanitize_ad,
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $label,
				'section' => 'autojobs_adsense',
				'type'    => 'textarea',
			)
		);
	}
}
add_action( 'customize_register', 'autojobs_customize_register' );

/**
 * Security hardening and head cleanup.
 *
 * @return void
 */
function autojobs_harden() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
}
add_action( 'init', 'autojobs_harden' );

/**
 * Disable XML-RPC.
 *
 * @return bool
 */
function autojobs_disable_xmlrpc() {
	return false;
}
add_filter( 'xmlrpc_enabled', 'autojobs_disable_xmlrpc' );

/**
 * Defensive HTTP headers.
 *
 * @return void
 */
function autojobs_security_headers() {
	if ( is_admin() || headers_sent() ) {
		return;
	}

	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: geolocation=(), microphone=(), camera=()' );
}
add_action( 'send_headers', 'autojobs_security_headers' );

/**
 * Body classes.
 *
 * @param array $classes Body classes.
 * @return array
 */
function autojobs_body_classes( $classes ) {
	$classes[] = 'autojobs-body';
	$classes[] = 'autojobs-lang-' . autojobs_lang();

	if ( is_singular( 'job' ) ) {
		$classes[] = 'autojobs-single-job';
	}

	if ( is_post_type_archive( 'job' ) || is_tax( array( 'job_category', 'job_location', 'job_type' ) ) ) {
		$classes[] = 'autojobs-job-archive';
	}

	return $classes;
}
add_filter( 'body_class', 'autojobs_body_classes' );

/**
 * Blog excerpt length.
 *
 * @param int $length Length.
 * @return int
 */
function autojobs_excerpt_length( $length ) {
	if ( is_admin() ) {
		return $length;
	}

	return 28;
}
add_filter( 'excerpt_length', 'autojobs_excerpt_length' );

/**
 * Show more jobs per page on the job archive and taxonomy archives.
 *
 * @param WP_Query $query Main query.
 * @return void
 */
function autojobs_archive_jobs_per_page( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( ! $query->is_post_type_archive( 'job' ) && ! $query->is_tax( array( 'job_category', 'job_location', 'job_type' ) ) ) {
		return;
	}

	$per_page = max( 3, min( 48, (int) get_theme_mod( 'autojobs_jobs_per_page', 12 ) ) );

	$query->set( 'posts_per_page', $per_page );
}
add_action( 'pre_get_posts', 'autojobs_archive_jobs_per_page' );

/**
 * Blog excerpt ellipsis.
 *
 * @param string $more More string.
 * @return string
 */
function autojobs_excerpt_more( $more ) {
	return is_admin() ? $more : '…';
}
add_filter( 'excerpt_more', 'autojobs_excerpt_more' );

/**
 * Swap post content for the English translation on demo content.
 *
 * @param string $content Content.
 * @return string
 */
function autojobs_filter_content( $content ) {
	if ( is_admin() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	if ( 'en' !== autojobs_lang() ) {
		return $content;
	}

	$post_id = get_the_ID();
	$english = (string) get_post_meta( $post_id, '_aj_content_en', true );

	if ( '' === $english ) {
		$english = (string) get_post_meta( $post_id, '_job_content_en', true );
	}

	return '' !== $english ? $english : $content;
}
add_filter( 'the_content', 'autojobs_filter_content', 9 );

/**
 * Swap post excerpts for the English translation.
 *
 * @param string $excerpt Excerpt.
 * @return string
 */
function autojobs_filter_excerpt( $excerpt ) {
	if ( is_admin() || ! in_the_loop() || ! is_main_query() || 'en' !== autojobs_lang() ) {
		return $excerpt;
	}

	$post_id = get_the_ID();
	$english = (string) get_post_meta( $post_id, '_aj_excerpt_en', true );

	if ( '' === $english ) {
		$english = (string) get_post_meta( $post_id, '_job_excerpt_en', true );
	}

	return '' !== $english ? $english : $excerpt;
}
add_filter( 'get_the_excerpt', 'autojobs_filter_excerpt', 9 );

/**
 * Localize the document title for the English view.
 *
 * @param array $parts Title parts.
 * @return array
 */
function autojobs_document_title( $parts ) {
	if ( ! is_singular() ) {
		return $parts;
	}

	$post_id = get_queried_object_id();

	if ( 'ar' === autojobs_lang() ) {
		if ( is_singular( 'job' ) ) {
			$parts['title'] = autojobs_title( $post_id );
		}

		return $parts;
	}
	$title   = (string) get_post_meta( $post_id, '_aj_title_en', true );

	if ( '' === $title ) {
		$title = (string) get_post_meta( $post_id, '_job_title_en', true );
	}

	if ( '' !== $title ) {
		$parts['title'] = html_entity_decode( wp_strip_all_tags( $title ), ENT_QUOTES, 'UTF-8' );
	}

	return $parts;
}
add_filter( 'document_title_parts', 'autojobs_document_title' );

/**
 * English document title: localized site name and tagline.
 *
 * @param array $parts Title parts.
 * @return array
 */
function autojobs_document_title_site( $parts ) {
	if ( 'en' !== autojobs_lang() ) {
		return $parts;
	}

	$parts['site'] = autojobs_site_name();

	if ( ! empty( $parts['title'] ) && autojobs_has_arabic( (string) $parts['title'] ) ) {
		unset( $parts['title'] );
	}

	if ( is_front_page() || is_home() ) {
		$parts['tagline'] = autojobs_site_tagline();
	}

	return $parts;
}
add_filter( 'document_title_parts', 'autojobs_document_title_site', 5 );

/**
 * Insert the in-article ad after the second paragraph of job content.
 *
 * @param string $content Post content.
 * @return string
 */
function autojobs_inject_article_ad( $content ) {
	if ( ! is_singular( 'job' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$code = (string) autojobs_get_option( 'autojobs_ads_in_article', '' );

	if ( '' === trim( $code ) ) {
		return $content;
	}

	$ad = '<div class="autojobs-ad autojobs-ad--article"><span class="autojobs-ad__label">' . esc_html( autojobs_t( 'advertisement' ) ) . '</span><div class="autojobs-ad__box">' . wp_kses_post( $code ) . '</div></div>';

	$chunks = explode( '</p>', $content );

	if ( count( $chunks ) < 3 ) {
		return $content . $ad;
	}

	$output = '';
	$last   = count( $chunks ) - 1;

	foreach ( $chunks as $index => $chunk ) {
		$output .= $chunk;

		if ( $index < $last ) {
			$output .= '</p>';
		}

		if ( 1 === $index ) {
			$output .= $ad;
		}
	}

	return $output;
}
add_filter( 'the_content', 'autojobs_inject_article_ad', 12 );

/**
 * Append the source attribution box to imported jobs.
 *
 * @param string $content Content.
 * @return string
 */
function autojobs_source_attribution( $content ) {
	if ( ! is_singular( 'job' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$source = (string) get_post_meta( get_the_ID(), '_job_source_url', true );

	if ( '' === $source ) {
		return $content;
	}

	$source_name = (string) get_post_meta( get_the_ID(), '_job_source_name', true );
	$source_name = $source_name ? $source_name : autojobs_t( 'source_original' );

	$content .= '<aside class="autojobs-source-note">' . autojobs_icon( 'shield', 18 ) . '<p>';
	$content .= esc_html( autojobs_t( 'source_note' ) ) . ' <a href="' . esc_url( $source ) . '" target="_blank" rel="nofollow noopener">' . esc_html( $source_name ) . '</a>.';
	$content .= '</p></aside>';

	return $content;
}
add_filter( 'the_content', 'autojobs_source_attribution', 14 );

/**
 * JSON-LD structured data.
 *
 * @return void
 */
function autojobs_output_schema() {
	$lang  = autojobs_lang();
	$graph = array();

	$organization_logo = '';

	if ( get_theme_mod( 'custom_logo' ) ) {
		$organization_logo = (string) wp_get_attachment_image_url( (int) get_theme_mod( 'custom_logo' ), 'full' );
	}

	if ( '' === $organization_logo ) {
		$organization_logo = AJ_URL . 'assets/images/hero-bg.jpg';
	}

	$graph[] = array(
		'@type'       => 'Organization',
		'@id'         => home_url( '/#organization' ),
		'name'        => autojobs_site_name(),
		'url'         => home_url( '/' ),
		'logo'        => $organization_logo,
		'description' => autojobs_site_tagline(),
	);

	$graph[] = array(
		'@type'           => 'WebSite',
		'@id'             => home_url( '/#website' ),
		'url'             => home_url( '/' ),
		'name'            => autojobs_site_name(),
		'description'     => autojobs_site_tagline(),
		'inLanguage'      => $lang,
		'publisher'       => array( '@id' => home_url( '/#organization' ) ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array(
				'@type'       => 'EntryPoint',
				'urlTemplate' => home_url( '/?s={search_term_string}&post_type=job' ),
			),
			'query-input' => 'required name=search_term_string',
		),
	);

	if ( is_singular( 'job' ) ) {
		$post_id = get_the_ID();
		$meta    = autojobs_job_meta( $post_id );
		$terms   = wp_get_post_terms( $post_id, array( 'job_location', 'job_type' ) );

		$type_slug = '';
		$location  = '';

		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				if ( 'job_type' === $term->taxonomy ) {
					$type_slug = $term->slug;
				}
				if ( 'job_location' === $term->taxonomy ) {
					$location = autojobs_term_name( $term );
				}
			}
		}

		$employment_map = array(
			'full-time'  => 'FULL_TIME',
			'part-time'  => 'PART_TIME',
			'freelance'  => 'CONTRACTOR',
			'contract'   => 'CONTRACTOR',
			'internship' => 'INTERN',
			'remote'     => 'FULL_TIME',
			'training'   => 'INTERN',
		);

		$country_map = array(
			'مصر' => 'EG', 'السعودية' => 'SA', 'الإمارات' => 'AE', 'الكويت' => 'KW', 'قطر' => 'QA',
			'البحرين' => 'BH', 'عمان' => 'OM', 'الأردن' => 'JO', 'المغرب' => 'MA', 'الجزائر' => 'DZ',
			'تونس' => 'TN', 'العراق' => 'IQ', 'فلسطين' => 'PS', 'لبنان' => 'LB', 'سوريا' => 'SY',
			'ليبيا' => 'LY', 'السودان' => 'SD', 'اليمن' => 'YE',
			'Egypt' => 'EG', 'Saudi Arabia' => 'SA', 'UAE' => 'AE', 'Kuwait' => 'KW', 'Qatar' => 'QA',
			'Bahrain' => 'BH', 'Oman' => 'OM', 'Jordan' => 'JO', 'Morocco' => 'MA', 'Algeria' => 'DZ',
			'Tunisia' => 'TN', 'Iraq' => 'IQ', 'Palestine' => 'PS', 'Lebanon' => 'LB', 'Syria' => 'SY',
			'Libya' => 'LY', 'Sudan' => 'SD', 'Yemen' => 'YE',
		);

		$is_remote = ( false !== mb_strpos( $location, 'عن بعد', 0, 'UTF-8' ) || false !== stripos( $location, 'remote' ) );

		$description = wp_strip_all_tags( (string) autojobs_job_description( $post_id ) );
		$description = trim( preg_replace( '/\s+/u', ' ', $description ) );
		$description = mb_substr( $description, 0, 5000, 'UTF-8' );

		$job = array(
			'@type'              => 'JobPosting',
			'@id'                => get_permalink() . '#jobposting',
			'title'              => autojobs_title( $post_id ),
			'identifier'         => array(
				'@type' => 'PropertyValue',
				'name'  => autojobs_site_name(),
				'value' => (string) $post_id,
			),
			'description'        => $description,
			'datePosted'         => get_the_date( 'c', $post_id ),
			'employmentType'     => isset( $employment_map[ $type_slug ] ) ? $employment_map[ $type_slug ] : 'FULL_TIME',
			'hiringOrganization' => array(
				'@type' => 'Organization',
				'name'  => $meta['company'] ? $meta['company'] : autojobs_site_name(),
			),
			'url'                => get_permalink( $post_id ),
			'inLanguage'         => $lang,
		);

		if ( $meta['logo'] ) {
			$job['hiringOrganization']['logo'] = $meta['logo'];
		} elseif ( function_exists( 'autojobs_cover_url' ) && autojobs_cover_url( $post_id ) ) {
			$job['hiringOrganization']['logo'] = autojobs_cover_url( $post_id );
		}

		$job['validThrough'] = $meta['expiry'] ? $meta['expiry'] : gmdate( 'Y-m-d', strtotime( get_the_date( 'Y-m-d', $post_id ) . ' +30 days' ) );

		if ( $is_remote ) {
			$job['jobLocationType']              = 'TELECOMMUTE';
			$job['applicantLocationRequirements'] = array(
				'@type' => 'Country',
				'name'  => 'ar' === $lang ? 'العالم العربي' : 'MENA region',
			);
		} else {
			$country = 'SA';

			foreach ( $country_map as $name => $code ) {
				if ( false !== mb_strpos( $location, $name, 0, 'UTF-8' ) ) {
					$country = $code;
					break;
				}
			}

			$job['jobLocation'] = array(
				'@type'   => 'Place',
				'address' => array(
					'@type'           => 'PostalAddress',
					'addressLocality' => $location ? $location : autojobs_t( 'not_specified' ),
					'addressCountry'  => $country,
				),
			);
		}

		$salary_raw = trim( (string) $meta['salary'] );
		$salary_num = 0;

		if ( preg_match( '/\d[\d.,]*/', $salary_raw, $salary_match ) ) {
			$salary_num = (float) str_replace( array( ',', ' ' ), '', $salary_match[0] );
		}

		if ( $salary_num > 0 ) {
			$currency   = 'USD';
			$currencies = array(
				'ريال عماني'  => 'OMR',
				'ريال قطري'   => 'QAR',
				'درهم مغربي'  => 'MAD',
				'دينار أردني'  => 'JOD',
				'دينار تونسي'  => 'TND',
				'دينار كويتي'  => 'KWD',
				'جنيه'        => 'EGP',
				'ريال'        => 'SAR',
				'درهم'        => 'AED',
				'دينار'       => 'KWD',
				'دولار'       => 'USD',
				'يورو'        => 'EUR',
				'EGP'         => 'EGP',
				'SAR'         => 'SAR',
				'AED'         => 'AED',
				'KWD'         => 'KWD',
				'QAR'         => 'QAR',
				'OMR'         => 'OMR',
				'BHD'         => 'BHD',
				'MAD'         => 'MAD',
				'TND'         => 'TND',
				'JOD'         => 'JOD',
				'USD'         => 'USD',
				'EUR'         => 'EUR',
			);

			foreach ( $currencies as $needle => $code ) {
				if ( false !== mb_stripos( $salary_raw, $needle, 0, 'UTF-8' ) ) {
					$currency = $code;
					break;
				}
			}

			$job['baseSalary'] = array(
				'@type'    => 'MonetaryAmount',
				'currency' => $currency,
				'value'    => array(
					'@type'    => 'QuantitativeValue',
					'value'    => $salary_num,
					'unitText' => 'MONTH',
				),
			);
		}

		// Expired listings must not be published as open JobPosting entries.
		if ( ! autojobs_job_is_expired( $post_id ) ) {
			$graph[] = $job;
		}

		$breadcrumb_items = array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => autojobs_t( 'nav_home' ),
				'item'     => home_url( '/' ),
			),
		);

		$job_categories = get_the_terms( $post_id, 'job_category' );

		if ( is_array( $job_categories ) && $job_categories ) {
			$category_link = get_term_link( $job_categories[0] );

			if ( ! is_wp_error( $category_link ) ) {
				$breadcrumb_items[] = array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => autojobs_term_name( $job_categories[0] ),
					'item'     => $category_link,
				);
			}
		}

		$breadcrumb_items[] = array(
			'@type'    => 'ListItem',
			'position' => count( $breadcrumb_items ) + 1,
			'name'     => autojobs_title( $post_id ),
			'item'     => get_permalink( $post_id ),
		);

		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $breadcrumb_items,
		);
	} elseif ( ( is_singular() && ! is_front_page() ) || is_archive() || is_search() ) {
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => autojobs_t( 'nav_home' ),
					'item'     => home_url( '/' ),
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => html_entity_decode( wp_strip_all_tags( is_singular() ? autojobs_title( get_queried_object_id() ) : wp_get_document_title() ), ENT_QUOTES, 'UTF-8' ),
				),
			),
		);
	}

	echo '<script type="application/ld+json">' . wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
	) . '</script>' . "\n";
}
add_action( 'wp_head', 'autojobs_output_schema', 5 );

/**
 * Prevent indexing of expired jobs.
 *
 * @param bool $noindex Current value.
 * @return bool
 */
function autojobs_noindex_expired( $noindex ) {
	if ( is_singular( 'job' ) && autojobs_job_is_expired() ) {
		return true;
	}

	return $noindex;
}
add_filter( 'wp_robots_noindex', 'autojobs_noindex_expired' );

/**
 * Register the sidebar so manual widgets remain possible.
 *
 * @return void
 */
function autojobs_widgets_init() {
	register_sidebar(
		array(
			'name'          => autojobs_text( 'الشريط الجانبي', 'Sidebar' ),
			'id'            => 'autojobs-sidebar',
			'description'   => autojobs_text( 'تظهر الأدوات التي تضيفها هنا فوق الأدوات التلقائية.', 'Widgets added here appear above the theme’s automatic widgets.' ),
			'before_widget' => '<section id="%1$s" class="autojobs-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="autojobs-widget__title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'autojobs_widgets_init' );

/**
 * Full one-click setup: terms, legal pages, demo content, feeds and cron.
 *
 * @return void
 */
function autojobs_run_full_setup() {
	autojobs_seed_terms();
	autojobs_create_legal_pages();
	autojobs_import_demo_content();
	autojobs_seed_default_feeds();
	autojobs_schedule_importer();

	update_option( 'autojobs_setup_version', AJ_VERSION );

	flush_rewrite_rules();
}

/**
 * Theme activation: populate the site immediately.
 *
 * @return void
 */
function autojobs_after_switch_theme() {
	autojobs_register_job_cpt();
	autojobs_register_job_taxonomies();
	autojobs_run_full_setup();

	wp_schedule_single_event( time() + 2 * MINUTE_IN_SECONDS, 'autojobs_initial_fetch' );
}
add_action( 'after_switch_theme', 'autojobs_after_switch_theme' );

/**
 * Safety net: if activation hooks were skipped, set the site up once.
 *
 * @return void
 */
function autojobs_maybe_setup() {
	if ( get_option( 'autojobs_setup_version' ) === AJ_VERSION ) {
		return;
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	autojobs_run_full_setup();
}
add_action( 'admin_init', 'autojobs_maybe_setup', 20 );

/**
 * Ensure rewrite rules exist after updates.
 *
 * @return void
 */
function autojobs_maybe_flush_rewrites() {
	if ( get_option( 'autojobs_rewrites_flushed' ) === AJ_VERSION ) {
		return;
	}

	flush_rewrite_rules();
	update_option( 'autojobs_rewrites_flushed', AJ_VERSION );
}
add_action( 'init', 'autojobs_maybe_flush_rewrites', 99 );

/**
 * Scheduled initial feed seed after activation.
 *
 * @return void
 */
function autojobs_initial_fetch() {
	if ( get_option( 'autojobs_initial_fetch_done' ) ) {
		return;
	}

	autojobs_run_importer( 4 );
	update_option( 'autojobs_initial_fetch_done', time() );
}
add_action( 'autojobs_initial_fetch', 'autojobs_initial_fetch' );

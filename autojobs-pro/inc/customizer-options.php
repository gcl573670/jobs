<?php
/**
 * Arabic Customizer controls: colours, homepage sections, editable texts,
 * general switches and one-click demo content.
 *
 * Every label and description is Arabic so the Customizer reads naturally for
 * an Arabic site owner, regardless of the visitor language cookie.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register one text/textarea setting with an Arabic label.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 * @param string               $key          Theme mod key without prefix.
 * @param string               $label        Arabic label.
 * @param string               $section      Section id.
 * @param string               $description  Arabic description.
 * @param string               $type         text|textarea|number.
 * @param mixed                $default      Default value.
 * @param array                $input_attrs  Number attributes.
 * @return void
 */
function autojobs_cz_text( $wp_customize, $key, $label, $section, $description = '', $type = 'text', $default = '', $input_attrs = array() ) {
	$mod = 'autojobs_' . $key;

	$wp_customize->add_setting(
		$mod,
		array(
			'default'           => $default,
			'sanitize_callback' => 'textarea' === $type ? 'sanitize_textarea_field' : ( 'number' === $type ? 'absint' : 'sanitize_text_field' ),
		)
	);

	$control = array(
		'label'       => $label,
		'section'     => $section,
		'type'        => $type,
	);

	if ( '' !== $description ) {
		$control['description'] = $description;
	}

	if ( $input_attrs ) {
		$control['input_attrs'] = $input_attrs;
	}

	$wp_customize->add_control( $mod, $control );
}

/**
 * Register one checkbox setting with an Arabic label.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 * @param string               $key          Theme mod key without prefix.
 * @param string               $label        Arabic label.
 * @param string               $section      Section id.
 * @param string               $description  Arabic description.
 * @param bool                 $default      Default state.
 * @return void
 */
function autojobs_cz_checkbox( $wp_customize, $key, $label, $section, $description = '', $default = true ) {
	$mod = 'autojobs_' . $key;

	$wp_customize->add_setting(
		$mod,
		array(
			'default'           => $default,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);

	$control = array(
		'label'   => $label,
		'section' => $section,
		'type'    => 'checkbox',
	);

	if ( '' !== $description ) {
		$control['description'] = $description;
	}

	$wp_customize->add_control( $mod, $control );
}

/**
 * Register the Arabic control groups.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 * @return void
 */
function autojobs_options_customize_register( $wp_customize ) {
	/* ------------------------------------------------------------ Colours */
	$wp_customize->add_section(
		'autojobs_colors',
		array(
			'title'       => 'ألوان القالب',
			'description' => 'اختر اللون الرئيسي ولون التمييز. تُطبَّق الألوان على الأزرار والروابط والبطاقات. الوضع الليلي يحتفظ بتدرجاته الخاصة.',
			'panel'       => 'autojobs_theme',
			'priority'    => 8,
		)
	);

	$wp_customize->add_setting(
		'autojobs_primary_color',
		array(
			'default'           => '#4f46e5',
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'autojobs_primary_color',
			array(
				'label'       => 'اللون الرئيسي',
				'section'     => 'autojobs_colors',
				'description' => 'اللون الأساسي للأزرار والروابط والعناوين المميزة.',
			)
		)
	);

	$wp_customize->add_setting(
		'autojobs_accent_color',
		array(
			'default'           => '#f97316',
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'autojobs_accent_color',
			array(
				'label'       => 'لون التمييز',
				'section'     => 'autojobs_colors',
				'description' => 'يُستخدم في الشارات والتنبيهات والعناصر العاجلة.',
			)
		)
	);

	/* --------------------------------------------------------------- Hero */
	autojobs_cz_checkbox( $wp_customize, 'show_hero', 'إظهار قسم البطل أعلى الصفحة الرئيسية', 'autojobs_hero', 'عند الإيقاف تبدأ الصفحة من قسم التصنيفات مباشرة.', true );
	autojobs_cz_checkbox( $wp_customize, 'show_hero_stats', 'إظهار أرقام الإحصائيات (وظائف / تخصصات / دول)', 'autojobs_hero', '', true );

	/* -------------------------------------------------------- Homepage UI */
	$wp_customize->add_section(
		'autojobs_home',
		array(
			'title'       => 'أقسام الصفحة الرئيسية',
			'description' => 'شغّل أو أوقف كل قسم من أقسام الرئيسية، وعدّل عنوانه ووصفه وزرّه. اترك الحقل فارغًا لاستخدام النص الافتراضي.',
			'panel'       => 'autojobs_theme',
			'priority'    => 12,
		)
	);

	autojobs_cz_text( $wp_customize, 'categories_title', 'عنوان قسم التصنيفات', 'autojobs_home', 'النص الافتراضي: ابحث حسب التخصص.' );
	autojobs_cz_text( $wp_customize, 'categories_sub', 'وصف قسم التصنيفات', 'autojobs_home', '', 'textarea' );
	autojobs_cz_checkbox( $wp_customize, 'show_categories', 'إظهار قسم التصنيفات', 'autojobs_home', '', true );

	autojobs_cz_text( $wp_customize, 'featured_title', 'عنوان قسم الوظائف المميزة', 'autojobs_home' );
	autojobs_cz_text( $wp_customize, 'featured_sub', 'وصف قسم الوظائف المميزة', 'autojobs_home', '', 'textarea' );
	autojobs_cz_checkbox( $wp_customize, 'show_featured', 'إظهار قسم الوظائف المميزة', 'autojobs_home', '', true );

	autojobs_cz_text( $wp_customize, 'companies_title', 'عنوان قسم الشركات', 'autojobs_home', 'يُبنى تلقائيًا من أسماء الشركات في الوظائف المنشورة.' );
	autojobs_cz_text( $wp_customize, 'companies_sub', 'وصف قسم الشركات', 'autojobs_home', '', 'textarea' );
	autojobs_cz_checkbox( $wp_customize, 'show_companies', 'إظهار قسم الشركات', 'autojobs_home', '', true );

	autojobs_cz_text( $wp_customize, 'latest_title', 'عنوان قسم أحدث الوظائف', 'autojobs_home' );
	autojobs_cz_text( $wp_customize, 'latest_sub', 'وصف قسم أحدث الوظائف', 'autojobs_home', '', 'textarea' );
	autojobs_cz_checkbox( $wp_customize, 'show_latest', 'إظهار قسم أحدث الوظائف', 'autojobs_home', '', true );

	autojobs_cz_text( $wp_customize, 'tips_title', 'عنوان قسم المقالات (المدونة)', 'autojobs_home', 'المقالات يضيفها المالك من لوحة التحكم ← المقالات، ويعرضها القالب هنا تلقائيًا.' );
	autojobs_cz_text( $wp_customize, 'tips_sub', 'وصف قسم المقالات', 'autojobs_home', '', 'textarea' );
	autojobs_cz_checkbox( $wp_customize, 'show_tips', 'إظهار قسم المقالات في الرئيسية', 'autojobs_home', '', true );
	autojobs_cz_text( $wp_customize, 'blog_count', 'عدد المقالات المعروضة في الرئيسية', 'autojobs_home', 'من 3 إلى 12 مقالًا.', 'number', 6, array( 'min' => 3, 'max' => 12, 'step' => 1 ) );

	autojobs_cz_text( $wp_customize, 'steps_title', 'عنوان قسم «كيف تجد وظيفتك»', 'autojobs_home' );
	autojobs_cz_text( $wp_customize, 'steps_sub', 'وصف قسم «كيف تجد وظيفتك»', 'autojobs_home', '', 'textarea' );
	autojobs_cz_checkbox( $wp_customize, 'show_steps', 'إظهار قسم خطوات البحث', 'autojobs_home', '', true );

	autojobs_cz_text( $wp_customize, 'step1_title', 'الخطوة الأولى — العنوان', 'autojobs_home' );
	autojobs_cz_text( $wp_customize, 'step1_text', 'الخطوة الأولى — النص', 'autojobs_home', '', 'textarea' );
	autojobs_cz_text( $wp_customize, 'step2_title', 'الخطوة الثانية — العنوان', 'autojobs_home' );
	autojobs_cz_text( $wp_customize, 'step2_text', 'الخطوة الثانية — النص', 'autojobs_home', '', 'textarea' );
	autojobs_cz_text( $wp_customize, 'step3_title', 'الخطوة الثالثة — العنوان', 'autojobs_home' );
	autojobs_cz_text( $wp_customize, 'step3_text', 'الخطوة الثالثة — النص', 'autojobs_home', '', 'textarea' );

	autojobs_cz_text( $wp_customize, 'cta_title', 'عنوان شريط الدعوة للتسجيل', 'autojobs_home' );
	autojobs_cz_text( $wp_customize, 'cta_text', 'وصف شريط الدعوة', 'autojobs_home', '', 'textarea' );
	autojobs_cz_text( $wp_customize, 'cta_btn', 'نص زر شريط الدعوة', 'autojobs_home' );
	autojobs_cz_checkbox( $wp_customize, 'show_cta', 'إظهار شريط الدعوة أسفل الرئيسية', 'autojobs_home', '', true );

	/* ------------------------------------------------------ General options */
	autojobs_cz_checkbox( $wp_customize, 'show_topbar', 'إظهار الشريط العلوي (الوسم وزر اللغة)', 'autojobs_options', 'الشريط الرفيع أعلى الهيدر.', true );
	autojobs_cz_checkbox( $wp_customize, 'show_lang_switch', 'إظهار زر تبديل اللغة AR | EN', 'autojobs_options', 'أوقفه إذا كان الموقع بلغة واحدة.', true );
	autojobs_cz_checkbox( $wp_customize, 'show_header_cta', 'إظهار زر «تصفح أحدث الوظائف» في الهيدر', 'autojobs_options', '', true );
	autojobs_cz_text( $wp_customize, 'header_cta_text', 'نص زر الهيدر', 'autojobs_options', 'اتركه فارغًا لاستخدام: تصفح أحدث الوظائف.' );
	autojobs_cz_checkbox( $wp_customize, 'show_cookie_notice', 'إظهار شريط الكوكيز', 'autojobs_options', 'شريط صغير قابل للإغلاق ويظهر مرة واحدة لكل زائر.', true );
	autojobs_cz_checkbox( $wp_customize, 'show_back_top', 'إظهار زر العودة إلى الأعلى', 'autojobs_options', '', true );
	autojobs_cz_text( $wp_customize, 'jobs_per_page', 'عدد الوظائف في الصفحة', 'autojobs_options', 'يُستخدم في الرئيسية وفي نتائج الفلترة وزر «تحميل المزيد». بين 3 و36. الافتراضي 12.', 'number', 12, array( 'min' => 3, 'max' => 36, 'step' => 1 ) );

	/* ------------------------------------------------ English site identity */
	autojobs_cz_text(
		$wp_customize,
		'site_name_en',
		'اسم الموقع بالإنجليزية',
		'autojobs_options',
		'يظهر في الهيدر والتذييل وحقوق النشر عندما يختار الزائر الإنجليزية. إن تُرك فارغًا يُترجم الاسم العربي تلقائيًا، وإن تعذّر استُخدم «Jobs Pro».',
		'text',
		''
	);
	autojobs_cz_text(
		$wp_customize,
		'site_tagline_en',
		'وصف الموقع بالإنجليزية',
		'autojobs_options',
		'الوصف الظاهر أسفل اسم الموقع في النسخة الإنجليزية. الافتراضي: Trusted jobs from leading global and regional sources — updated automatically.',
		'textarea',
		'Trusted jobs from leading global and regional sources — updated automatically.'
	);
	autojobs_cz_text( $wp_customize, 'footer_text_en', 'نص «عن الموقع» في التذييل — إنجليزي', 'autojobs_options', 'يُستخدم في النسخة الإنجليزية فقط، فلا يظهر نص عربي في التذييل الإنجليزي.', 'textarea', '' );
	autojobs_cz_checkbox( $wp_customize, 'auto_translate', 'ترجمة الوظائف الإنجليزية إلى العربية تلقائيًا', 'autojobs_options', 'عند اختيار العربية تُترجم عناوين الوظائف والأقسام وفقرات الوصف الإنجليزية تلقائيًا وتُحفظ. إن تعذّرت الترجمة يُعرض النص الأصلي كما هو.', true );

	/* ---------------------------------------------------------- Demo data */
	$wp_customize->add_section(
		'autojobs_demo',
		array(
			'title'       => 'بيانات الديمو والمقالات',
			'description' => 'ينشئ القالب عند التفعيل 24 وظيفة تجريبية واقعية و8 مقالات أصلية بصور معبّرة، ويجهّز المدونة والقوائم والصفحات القانونية تلقائيًا. استخدم الخيار أدناه لإعادة الاستيراد بعد الحذف أو لإضافة الوظائف والمقالات الناقصة.',
			'panel'       => 'autojobs_theme',
			'priority'    => 55,
		)
	);

			autojobs_cz_checkbox(
		$wp_customize,
		'demo_import',
		'إعادة استيراد بيانات الديمو عند الحفظ',
		'autojobs_demo',
		'ضع علامة ثم اضغط «نشر». يستورد الوظائف والمقالات الناقصة فقط ولا يكرر الموجود.',
		false
	);
}
add_action( 'customize_register', 'autojobs_options_customize_register', 15 );

/**
 * Import demo content after the owner saves the Customizer checkbox.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 * @return void
 */
function autojobs_customizer_demo_import( $wp_customize ) {
	if ( ! $wp_customize->get_setting( 'autojobs_demo_import' ) || ! get_theme_mod( 'autojobs_demo_import', false ) ) {
		return;
	}

	if ( function_exists( 'autojobs_import_demo_content' ) ) {
		autojobs_import_demo_content();
	}

	remove_theme_mod( 'autojobs_demo_import' );
}
add_action( 'customize_save_after', 'autojobs_customizer_demo_import', 20 );

/**
 * Lighten or darken a hex colour.
 *
 * @param string $hex     Hex colour.
 * @param int    $percent Negative darkens, positive lightens.
 * @return string
 */
function autojobs_shift_color( $hex, $percent ) {
	$hex = ltrim( (string) $hex, '#' );

	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	if ( 6 !== strlen( $hex ) ) {
		return '#' . $hex;
	}

	$out = '#';

	for ( $i = 0; $i < 3; $i++ ) {
		$channel = hexdec( substr( $hex, $i * 2, 2 ) );
		$channel = $percent >= 0
			? (int) round( $channel + ( 255 - $channel ) * ( $percent / 100 ) )
			: (int) round( $channel * ( 1 + $percent / 100 ) );
		$channel = max( 0, min( 255, $channel ) );
		$out    .= str_pad( dechex( $channel ), 2, '0', STR_PAD_LEFT );
	}

	return $out;
}

/**
 * Print the chosen colours as CSS variables (light theme only so the dark
 * palette keeps its own tuned values).
 *
 * @return void
 */
function autojobs_customizer_colors_css() {
	$primary = (string) get_theme_mod( 'autojobs_primary_color', '#4f46e5' );
	$accent  = (string) get_theme_mod( 'autojobs_accent_color', '#f97316' );

	if ( '' === $primary && '' === $accent ) {
		return;
	}

	$primary = $primary ? $primary : '#4f46e5';
	$accent  = $accent ? $accent : '#f97316';

	$css  = 'html:not([data-theme="dark"]){';
	$css .= '--autojobs-primary:' . $primary . ';';
	$css .= '--autojobs-primary-600:' . autojobs_shift_color( $primary, -18 ) . ';';
	$css .= '--autojobs-primary-050:' . autojobs_shift_color( $primary, 92 ) . ';';
	$css .= '--autojobs-accent:' . $accent . ';';
	$css .= '--autojobs-accent-600:' . autojobs_shift_color( $accent, -16 ) . ';';
	$css .= '--autojobs-accent-050:' . autojobs_shift_color( $accent, 90 ) . ';';
	$css .= '}';

	printf( "<style id=\"autojobs-colors\">%s</style>\n", $css ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'autojobs_customizer_colors_css', 20 );

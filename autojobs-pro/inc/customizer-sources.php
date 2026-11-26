<?php
/**
 * Customizer controls for job sources, import language and per-source toggles.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stable theme_mod key for a feed URL.
 *
 * @param string $url Feed URL.
 * @return string
 */
function autojobs_feed_setting_key( $url ) {
	return 'autojobs_feed_' . substr( md5( untrailingslashit( (string) $url ) ), 0, 12 );
}

/**
 * Human label for a feed language value.
 *
 * @param string $lang Language code.
 * @return string
 */
function autojobs_feed_lang_label( $lang ) {
	$lang = strtolower( (string) $lang );

	if ( 'ar' === $lang ) {
		return 'عربي';
	}

	if ( 'en' === $lang ) {
		return 'إنجليزي';
	}

	return 'تلقائي';
}

/**
 * Register the sources section inside the theme panel.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 * @return void
 */
function autojobs_sources_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'autojobs_sources',
		array(
			'title'       => 'مصادر الوظائف والاستيراد',
			'description' => 'تحكّم كامل في المصادر التي تُسحب منها الوظائف، ولغة الوظائف المستوردة، وعدد الإعلانات في كل دورة. إيقاف مصدر يمنع السحب منه فقط، ولا يحذف وظائفه المنشورة.',
			'panel'       => 'autojobs_theme',
			'priority'    => 30,
		)
	);

	$wp_customize->add_setting(
		'autojobs_import_enabled',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'autojobs_import_enabled',
		array(
			'label'       => 'تفعيل السحب التلقائي للوظائف',
			'description' => 'عند إيقافه يتوقف الكرون عن جلب وظائف جديدة، وتبقى الوظائف الحالية كما هي.',
			'section'     => 'autojobs_sources',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'autojobs_import_language',
		array(
			'default'           => 'site',
			'sanitize_callback' => 'autojobs_sanitize_import_language',
		)
	);
	$wp_customize->add_control(
		'autojobs_import_language',
		array(
			'label'       => 'لغة الوظائف المستوردة',
			'description' => '«حسب لغة الموقع» يكتب عناوين الوظيفة (الملخص، التخصص، طريقة التقديم) بالعربية على الموقع العربي، مع إبقاء نص الإعلان الأصلي كما نشره المصدر. لإلزام الإعلانات العربية وحدها اختر «العربية فقط» بعد إضافة مصادر عربية.',
			'section'     => 'autojobs_sources',
			'type'        => 'select',
			'choices'     => array(
				'site' => 'حسب لغة الموقع (موصى به)',
				'ar'   => 'العربية فقط (يتخطى الإعلانات بلغة أخرى)',
				'en'   => 'الإنجليزية فقط',
				'all'  => 'كل اللغات مع تعليقات بلغة الإعلان',
			),
		)
	);

	$wp_customize->add_setting(
		'autojobs_import_limit',
		array(
			'default'           => 20,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'autojobs_import_limit',
		array(
			'label'       => 'عدد الوظائف لكل مصدر في كل دورة',
			'description' => 'بين 1 و50 إعلانًا. القيمة الافتراضية 20، وترفع عدد الوظائف المسحوبة في كل دورة.',
			'section'     => 'autojobs_sources',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 1,
				'max'  => 50,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'autojobs_import_target',
		array(
			'default'           => 240,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'autojobs_import_target',
		array(
			'label'       => 'الحد الأدنى لعدد الوظائف المنشورة (تعبئة تلقائية)',
			'description' => 'كل ساعة يتحقق القالب من عدد الوظائف المنشورة، فإذا كان أقل من هذا الرقم سحب المزيد من المصادر المفعّلة تلقائيًا. الافتراضي 240. اجعله صفرًا لتعطيل التعبئة التلقائية.',
			'section'     => 'autojobs_sources',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 5000,
				'step' => 10,
			),
		)
	);

	$wp_customize->add_setting(
		'autojobs_import_frequency',
		array(
			'default'           => autojobs_import_frequency(),
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'autojobs_import_frequency',
		array(
			'label'       => 'تكرار السحب التلقائي',
			'description' => 'كل كم ساعة يزور المستورد المصادر المفعّلة ويضيف الوظائف الجديدة فقط.',
			'section'     => 'autojobs_sources',
			'type'        => 'select',
			'choices'     => array(
				1  => 'كل ساعة',
				3  => 'كل 3 ساعات',
				6  => 'كل 6 ساعات',
				12 => 'كل 12 ساعة',
			),
		)
	);

	$wp_customize->add_setting(
		'autojobs_source_preset',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_key',
		)
	);
	$wp_customize->add_control(
		'autojobs_source_preset',
		array(
			'label'       => 'إضافة مجموعة مصادر جاهزة',
			'description' => 'اختر مجموعة ثم اضغط «نشر» لإضافتها مرة واحدة. المجموعات: مواقع التوظيف العالمية (Jobicy، Himalayas، Remotive، We Work Remotely، NoDesk، EU Remote Jobs، Jobspresso، LaraJobs، WordPress Jobs)، المصادر العربية (TanitJobs)، ووظائف الشركات العالمية (Mozilla، WordPress).',
			'section'     => 'autojobs_sources',
			'type'        => 'select',
			'choices'     => array(
				''        => 'بدون إضافة',
				'global'  => 'مواقع التوظيف العالمية',
				'arabic'  => 'المصادر العربية',
				'companies' => 'وظائف الشركات العالمية',
				'all'     => 'كل المصادر المتوفرة',
			),
		)
	);

	foreach ( autojobs_get_feeds() as $feed ) {
		$url = isset( $feed['url'] ) ? (string) $feed['url'] : '';

		if ( '' === $url ) {
			continue;
		}

		$key  = autojobs_feed_setting_key( $url );
		$name = ! empty( $feed['name'] ) ? (string) $feed['name'] : wp_parse_url( $url, PHP_URL_HOST );
		$lang = isset( $feed['lang'] ) ? (string) $feed['lang'] : '';

		$wp_customize->add_setting(
			$key,
			array(
				'default'           => ! empty( $feed['enabled'] ),
				'sanitize_callback' => 'wp_validate_boolean',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'       => $name . ' — ' . autojobs_feed_lang_label( $lang ),
				'description' => $url,
				'section'     => 'autojobs_sources',
				'type'        => 'checkbox',
			)
		);
	}

	$wp_customize->add_setting(
		'autojobs_extra_feeds',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'autojobs_extra_feeds',
		array(
			'label'       => 'إضافة مصادر جديدة',
			'description' => 'كل سطر: الاسم | رابط RSS | اللغة (ar أو en). مثال: موقع وظائف | https://example.com/jobs/feed | ar',
			'section'     => 'autojobs_sources',
			'type'        => 'textarea',
		)
	);
}
add_action( 'customize_register', 'autojobs_sources_customize_register', 20 );

/**
 * Sanitize the import language choice.
 *
 * @param string $value Raw value.
 * @return string
 */
function autojobs_sanitize_import_language( $value ) {
	return in_array( $value, array( 'site', 'ar', 'en', 'all' ), true ) ? $value : 'site';
}

/**
 * Persist Customizer source choices into the importer option.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 * @return void
 */
function autojobs_sync_customizer_sources( $wp_customize ) {
	$feeds = autojobs_get_feeds();

	foreach ( $feeds as $index => $feed ) {
		$url = isset( $feed['url'] ) ? (string) $feed['url'] : '';

		if ( '' === $url ) {
			continue;
		}

		$key = autojobs_feed_setting_key( $url );

		if ( $wp_customize->get_setting( $key ) ) {
			$feeds[ $index ]['enabled'] = get_theme_mod( $key, ! empty( $feed['enabled'] ) ) ? 1 : 0;
		}
	}

	$extra = (string) get_theme_mod( 'autojobs_extra_feeds', '' );

	if ( '' !== trim( $extra ) ) {
		$existing = array();

		foreach ( $feeds as $feed ) {
			if ( ! empty( $feed['url'] ) ) {
				$existing[] = untrailingslashit( (string) $feed['url'] );
			}
		}

		foreach ( preg_split( '/\r\n|\r|\n/', $extra ) as $line ) {
			$line = trim( $line );

			if ( '' === $line ) {
				continue;
			}

			$parts = array_map( 'trim', explode( '|', $line ) );
			$url   = '';

			foreach ( $parts as $part ) {
				if ( preg_match( '#^https?://#i', $part ) ) {
					$url = esc_url_raw( $part );
					break;
				}
			}

			if ( ! $url || in_array( untrailingslashit( $url ), $existing, true ) ) {
				continue;
			}

			$name = '';
			$lang = '';

			foreach ( $parts as $part ) {
				if ( $part === $url ) {
					continue;
				}

				if ( in_array( strtolower( $part ), array( 'ar', 'en' ), true ) ) {
					$lang = strtolower( $part );
				} elseif ( '' === $name ) {
					$name = $part;
				}
			}

			$feeds[]    = array(
				'url'      => $url,
				'name'     => sanitize_text_field( $name ? $name : wp_parse_url( $url, PHP_URL_HOST ) ),
				'category' => 0,
				'location' => 0,
				'type'     => 0,
				'lang'     => $lang,
				'enabled'  => 1,
			);
			$existing[] = untrailingslashit( $url );
		}
	}

	update_option( 'autojobs_feeds', $feeds );

	$frequency = (int) get_theme_mod( 'autojobs_import_frequency', autojobs_import_frequency() );
	$frequency = in_array( $frequency, array( 1, 3, 6, 12 ), true ) ? $frequency : 6;

	if ( $frequency !== (int) get_option( 'autojobs_importer_frequency', 6 ) ) {
		update_option( 'autojobs_importer_frequency', $frequency );
		autojobs_schedule_importer();
	}

	$preset = (string) get_theme_mod( 'autojobs_source_preset', '' );

	if ( in_array( $preset, array( 'global', 'arabic', 'companies', 'all' ), true ) ) {
		autojobs_add_feeds_group( $preset );
		remove_theme_mod( 'autojobs_source_preset' );
	}
}
add_action( 'customize_save_after', 'autojobs_sync_customizer_sources' );

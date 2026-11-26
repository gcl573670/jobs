<?php
/**
 * Reusable bilingual template helpers.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Localized elapsed time for a timestamp (locale independent).
 *
 * @param int $timestamp Unix timestamp.
 * @return string
 */
function autojobs_time_since( $timestamp ) {
	$diff = time() - (int) $timestamp;

	if ( $diff < 90 ) {
		return autojobs_t( 'time_now' );
	}

	if ( $diff < HOUR_IN_SECONDS ) {
		return sprintf( autojobs_t( 'time_minutes' ), number_format_i18n( max( 1, (int) floor( $diff / 60 ) ) ) );
	}

	if ( $diff < DAY_IN_SECONDS ) {
		return sprintf( autojobs_t( 'time_hours' ), number_format_i18n( max( 1, (int) floor( $diff / HOUR_IN_SECONDS ) ) ) );
	}

	return sprintf( autojobs_t( 'time_days' ), number_format_i18n( max( 1, (int) floor( $diff / DAY_IN_SECONDS ) ) ) );
}

/**
 * Read a theme mod.
 *
 * @param string $key     Setting key without prefix.
 * @param mixed  $default Default.
 * @return mixed
 */
function autojobs_get_option( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

/**
 * Read a boolean theme mod.
 *
 * @param string $key     Setting key.
 * @param bool   $default Default.
 * @return bool
 */
function autojobs_option_enabled( $key, $default = true ) {
	return (bool) get_theme_mod( $key, $default );
}

/**
 * Editable section text from the Customizer, falling back to the dictionary.
 *
 * @param string $key      Theme mod key without the autojobs_ prefix.
 * @param string $fallback Translation key used when the field is empty.
 * @return string
 */
function autojobs_section_text( $key, $fallback ) {
	return autojobs_localized_text( get_theme_mod( 'autojobs_' . $key, '' ), $fallback );
}

/**
 * Editable text that always matches the active language.
 *
 * A Customizer value typed in Arabic is ignored on the English view (and an
 * English value is ignored on the Arabic view), so a section never shows the
 * wrong language once the visitor switches.
 *
 * @param string $value    Customizer value.
 * @param string $fallback Translation key used when empty or mismatched.
 * @return string
 */
function autojobs_localized_text( $value, $fallback ) {
	$value = trim( (string) $value );

	if ( '' !== $value && function_exists( 'autojobs_has_arabic' ) ) {
		$is_arabic = autojobs_has_arabic( $value );

		if ( 'ar' === autojobs_lang() ? ! $is_arabic : $is_arabic ) {
			$value = '';
		}
	}

	return '' !== $value ? $value : autojobs_t( $fallback );
}

/**
 * Inline SVG icons.
 *
 * @param string $name  Icon key.
 * @param int    $size  Size in pixels.
 * @param string $class Extra class.
 * @return string
 */
function autojobs_icon( $name, $size = 20, $class = '' ) {
	$icons = array(
		'search'       => '<circle cx="11" cy="11" r="7"/><path d="m20.5 20.5-4.2-4.2"/>',
		'map-pin'      => '<path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/>',
		'briefcase'    => '<rect x="3" y="7" width="18" height="13" rx="2.5"/><path d="M8 7V5.5A2.5 2.5 0 0 1 10.5 3h3A2.5 2.5 0 0 1 16 5.5V7"/><path d="M3 12.5h18"/>',
		'clock'        => '<circle cx="12" cy="12" r="9"/><path d="M12 7.5V12l3 1.8"/>',
		'money'        => '<circle cx="12" cy="12" r="9"/><path d="M15 9.2a3.2 3.2 0 0 0-3-1.7c-1.7 0-3 .9-3 2.2 0 1.4 1.4 1.9 3 2.3 1.6.4 3 .9 3 2.3 0 1.3-1.3 2.2-3 2.2a3.2 3.2 0 0 1-3-1.7"/><path d="M12 5.5v13"/>',
		'arrow-left'   => '<path d="M19 12H5"/><path d="m11 18-6-6 6-6"/>',
		'chevron-left' => '<path d="m14 6-6 6 6 6"/>',
		'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
		'moon'         => '<path d="M21 12.8A8.5 8.5 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/>',
		'sun'          => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2.5M12 19.5V22M4.2 4.2l1.8 1.8M18 18l1.8 1.8M2 12h2.5M19.5 12H22M4.2 19.8 6 18M18 6l1.8-1.8"/>',
		'menu'         => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'        => '<path d="m6 6 12 12M18 6 6 18"/>',
		'building'     => '<rect x="4" y="3" width="16" height="18" rx="2.5"/><path d="M9 7.5h2M13 7.5h2M9 11.5h2M13 11.5h2M9 15.5h2M13 15.5h2"/><path d="M10 21v-3h4v3"/>',
		'calendar'     => '<rect x="3.5" y="5" width="17" height="16" rx="2.5"/><path d="M8 3v4M16 3v4M3.5 10h17"/>',
		'check'        => '<path d="m4.5 12.5 5 5 10-11"/>',
		'mail'         => '<rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m4 7 8 6 8-6"/>',
		'external'     => '<path d="M14 4h6v6"/><path d="M20 4 10.5 13.5"/><path d="M18 14v5a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 4 19V8a1.5 1.5 0 0 1 1.5-1.5H11"/>',
		'sliders'      => '<path d="M4 7h16M7 12h10M10 17h4"/>',
		'refresh'      => '<path d="M20 11a8 8 0 1 0-2.4 5.6"/><path d="M20 5v6h-6"/>',
		'shield'       => '<path d="M12 3.2 20 6v6c0 4.4-3.4 8.1-8 8.9-4.6-.8-8-4.5-8-8.9V6Z"/><path d="m8.8 12 2.2 2.2 4.2-4.4"/>',
		'sparkles'     => '<path d="M12 3.5 13.7 8l4.5 1.7-4.5 1.7L12 16l-1.7-4.6L5.8 9.7 10.3 8Z"/><path d="M18.5 15.5l.8 2 2 .8-2 .8-.8 2-.8-2-2-.8 2-.8Z"/>',
		'user'         => '<circle cx="12" cy="8" r="3.5"/><path d="M4.5 21a7.5 7.5 0 0 1 15 0"/>',
		'share'        => '<circle cx="18" cy="5.5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="18.5" r="2.5"/><path d="m8.2 10.8 7.6-4M8.2 13.2l7.6 4"/>',
		'link'         => '<path d="M10.5 13.5a4.5 4.5 0 0 0 6.4 0l2.2-2.2a4.5 4.5 0 0 0-6.4-6.4l-1.1 1.1"/><path d="M13.5 10.5a4.5 4.5 0 0 0-6.4 0l-2.2 2.2a4.5 4.5 0 0 0 6.4 6.4l1.1-1.1"/>',
		'home'         => '<path d="m3 10.5 9-7.5 9 7.5V20a1.5 1.5 0 0 1-1.5 1.5H15V15H9v6.5H4.5A1.5 1.5 0 0 1 3 20Z"/>',
		'tag'          => '<path d="M20.5 12.9 12.9 20.5a2 2 0 0 1-2.8 0L3 13.3V3h10.3l7.2 7.2a2 2 0 0 1 0 2.7Z"/><circle cx="7.5" cy="7.5" r="1.6"/>',
		'phone'        => '<path d="M6.5 3.5h2.8l1.4 3.5-2 1.4a11 11 0 0 0 5 5l1.4-2 3.5 1.4v2.8a2 2 0 0 1-2.2 2A15.5 15.5 0 0 1 4.5 5.7a2 2 0 0 1 2-2.2Z"/>',
		'facebook'     => '<path fill="currentColor" stroke="none" d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H7v3h3v7h3v-7h3l1-3h-4v-2c0-.6.4-1 1-1Z"/>',
		'telegram'     => '<path fill="currentColor" stroke="none" d="M21.3 4.4 2.9 11.6c-.9.3-.9 1.5.1 1.7l4.6 1.2 1.8 5.2c.2.7 1.1.9 1.6.3l2.4-2.5 4.6 3.4c.6.4 1.5.1 1.7-.7l3-14.1c.2-.9-.6-1.6-1.4-1.2Z"/>',
		'whatsapp'     => '<path fill="currentColor" stroke="none" d="M12 2a9.8 9.8 0 0 0-8.4 14.9L2 22l5.3-1.5A9.8 9.8 0 1 0 12 2Zm5.2 13.9c-.2.6-1.2 1.2-1.7 1.2-.4 0-1 .1-3.2-.9-2.6-1.2-4.2-3.9-4.3-4.1-.1-.2-1-1.4-1-2.7 0-1.3.7-1.9 1-2.2.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .6l-.4.6c-.2.2-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.3 2.4 1.4.2.1.4.1.6-.1l.9-1c.2-.2.4-.2.6-.1l2 1c.2.1.4.2.4.3.1.1.1.7-.1 1.1Z"/>',
		'arrow-up'     => '<path d="M12 19V5"/><path d="m6 11 6-6 6 6"/>',
		'rss'          => '<path d="M5 19a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/><path d="M5 12a7 7 0 0 1 7 7"/><path d="M5 5a14 14 0 0 1 14 14"/>',
		'globe'        => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a14 14 0 0 1 0 18a14 14 0 0 1 0-18Z"/>',
		'bell'         => '<path d="M18 9a6 6 0 1 0-12 0c0 5-2 6-2 6h16s-2-1-2-6"/><path d="M10.5 20a2 2 0 0 0 3 0"/>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	$class_attr = 'autojobs-icon' . ( $class ? ' ' . $class : '' );

	return '<svg class="' . esc_attr( $class_attr ) . '" width="' . absint( $size ) . '" height="' . absint( $size ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>';
}

/**
 * Published job count.
 *
 * @return int
 */
function autojobs_jobs_count() {
	$counts = wp_count_posts( 'job' );

	return isset( $counts->publish ) ? (int) $counts->publish : 0;
}

/**
 * Company name for a job in the active language.
 *
 * @param int $post_id Job ID.
 * @return string
 */
function autojobs_company( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$lang    = autojobs_lang();

	$name = (string) get_post_meta( $post_id, '_job_company_name_' . $lang, true );

	if ( '' === $name ) {
		$name = (string) get_post_meta( $post_id, '_job_company_name', true );
	}

	return $name;
}

/**
 * All job meta.
 *
 * @param int $post_id Job ID.
 * @return array<string,string>
 */
function autojobs_job_meta( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	return array(
		'company'     => autojobs_company( $post_id ),
		'logo'        => (string) get_post_meta( $post_id, '_job_company_logo', true ),
		'salary'      => (string) get_post_meta( $post_id, '_job_salary', true ),
		'apply'       => (string) get_post_meta( $post_id, '_job_apply_url', true ),
		'expiry'      => (string) get_post_meta( $post_id, '_job_expiry_date', true ),
		'source'      => (string) get_post_meta( $post_id, '_job_source_url', true ),
		'source_name' => (string) get_post_meta( $post_id, '_job_source_name', true ),
	);
}

/**
 * Whether a job has expired.
 *
 * @param int $post_id Job ID.
 * @return bool
 */
function autojobs_job_is_expired( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$expiry  = (string) get_post_meta( $post_id, '_job_expiry_date', true );

	if ( '' === $expiry ) {
		return false;
	}

	$timestamp = strtotime( $expiry );

	return $timestamp && $timestamp < strtotime( current_time( 'Y-m-d' ) . ' 23:59:59' ) - DAY_IN_SECONDS;
}

/**
 * Company initials for the avatar fallback.
 *
 * @param string $name Company name.
 * @return string
 */
function autojobs_company_initials( $name ) {
	$name = trim( wp_strip_all_tags( (string) $name ) );

	if ( '' === $name ) {
		return 'J';
	}

	$words = preg_split( '/\s+/u', $name );
	$first = mb_substr( $words[0], 0, 1, 'UTF-8' );
	$last  = count( $words ) > 1 ? mb_substr( end( $words ), 0, 1, 'UTF-8' ) : '';

	return $first . $last;
}

/**
 * Job logo URL (custom logo → featured image → generated cover).
 *
 * @param int $post_id Job ID.
 * @return string
 */
function autojobs_job_logo_url( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$meta    = autojobs_job_meta( $post_id );

	if ( $meta['logo'] && preg_match( '/\.(jpe?g|png|gif|webp|svg)(\?|$)/i', (string) $meta['logo'] ) ) {
		return $meta['logo'];
	}

	$thumb = get_the_post_thumbnail_url( $post_id, 'autojobs-logo' );

	if ( $thumb ) {
		return $thumb;
	}

	return '';
}

/**
 * Main cover/hero image for a job card and single view.
 *
 * @param int $post_id Job ID.
 * @return string
 */
function autojobs_job_image_url( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( has_post_thumbnail( $post_id ) ) {
		return (string) get_the_post_thumbnail_url( $post_id, 'autojobs-card' );
	}

	if ( function_exists( 'autojobs_cover_url' ) ) {
		return autojobs_cover_url( $post_id );
	}

	return '';
}

/**
 * Localized term names for a job.
 *
 * @param string $taxonomy Taxonomy.
 * @param int    $post_id  Post ID.
 * @return string
 */
function autojobs_job_terms( $taxonomy, $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$terms   = get_the_terms( $post_id, $taxonomy );

	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}

	$names = array();

	foreach ( $terms as $term ) {
		$names[] = autojobs_term_name( $term );
	}

	return implode( 'ar' === autojobs_lang() ? '، ' : ', ', $names );
}

/**
 * Localized job content (for schema and fallbacks).
 *
 * @param int $post_id Post ID.
 * @return string
 */
function autojobs_job_description( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( 'en' === autojobs_lang() ) {
		$english = (string) get_post_meta( $post_id, '_job_content_en', true );

		if ( '' === $english ) {
			$english = (string) get_post_meta( $post_id, '_aj_content_en', true );
		}

		if ( '' !== $english ) {
			return $english;
		}
	}

	return (string) get_post_field( 'post_content', $post_id );
}

/**
 * Render an AdSense slot.
 *
 * @param string $slot header|hero|article|apply|sidebar.
 * @return void
 */
function autojobs_ad( $slot ) {
	$keys = array(
		'header'  => 'autojobs_ads_header',
		'hero'    => 'autojobs_ads_below_hero',
		'article' => 'autojobs_ads_in_article',
		'apply'   => 'autojobs_ads_before_apply',
		'sidebar' => 'autojobs_ads_sidebar',
	);

	if ( ! isset( $keys[ $slot ] ) ) {
		return;
	}

	$code = (string) autojobs_get_option( $keys[ $slot ], '' );

	if ( '' === trim( $code ) ) {
		return;
	}

	echo '<div class="autojobs-ad autojobs-ad--' . esc_attr( $slot ) . '">';
	echo '<span class="autojobs-ad__label">' . esc_html( autojobs_t( 'advertisement' ) ) . '</span>';
	echo '<div class="autojobs-ad__box">' . wp_kses_post( $code ) . '</div>';
	echo '</div>';
}

/**
 * Render a job card.
 *
 * @param int $post_id Job ID.
 * @return void
 */
function autojobs_render_job_card( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	get_template_part(
		'template-parts/job-card',
		null,
		array( 'post_id' => $post_id )
	);
}

/**
 * Breadcrumbs.
 *
 * @return void
 */
function autojobs_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	$items = array(
		array(
			'label' => autojobs_t( 'nav_home' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( is_singular( 'job' ) ) {
		$terms = get_the_terms( get_the_ID(), 'job_category' );

		if ( $terms && ! is_wp_error( $terms ) ) {
			$items[] = array(
				'label' => autojobs_term_name( $terms[0] ),
				'url'   => get_term_link( $terms[0] ),
			);
		}

		$items[] = array( 'label' => autojobs_title() );
	} elseif ( is_singular( 'post' ) ) {
		$cats = get_the_category();

		if ( $cats ) {
			$items[] = array(
				'label' => $cats[0]->name,
				'url'   => get_category_link( $cats[0] ),
			);
		}

		$items[] = array( 'label' => autojobs_title() );
	} elseif ( is_page() ) {
		$items[] = array( 'label' => autojobs_title() );
	} elseif ( is_post_type_archive( 'job' ) ) {
		$items[] = array( 'label' => autojobs_t( 'nav_jobs' ) );
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$term    = get_queried_object();
		$items[] = array( 'label' => $term instanceof WP_Term ? autojobs_term_name( $term ) : single_term_title( '', false ) );
	} elseif ( is_search() ) {
		$items[] = array(
			'label' => sprintf( autojobs_t( 'search_results_for' ), get_search_query() ),
		);
	} elseif ( is_404() ) {
		$items[] = array( 'label' => autojobs_t( 'page_not_found' ) );
	} elseif ( is_home() ) {
		$items[] = array( 'label' => autojobs_t( 'nav_blog' ) );
	}

	echo '<nav class="autojobs-breadcrumbs" aria-label="' . esc_attr( autojobs_t( 'breadcrumb' ) ) . '"><ol>';

	foreach ( $items as $index => $item ) {
		if ( ! empty( $item['url'] ) && $index < count( $items ) - 1 ) {
			echo '<li><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
		} else {
			echo '<li aria-current="page">' . esc_html( $item['label'] ) . '</li>';
		}
	}

	echo '</ol></nav>';
}

/**
 * Social share buttons.
 *
 * @param string $url   URL.
 * @param string $title Title.
 * @return void
 */
function autojobs_share_buttons( $url = '', $title = '' ) {
	$url   = $url ? $url : get_permalink();
	$title = $title ? $title : autojobs_title();

	$networks = array(
		'whatsapp' => array(
			'label' => autojobs_t( 'whatsapp' ),
			'url'   => 'https://wa.me/?text=' . rawurlencode( $title . ' ' . $url ),
		),
		'telegram' => array(
			'label' => autojobs_t( 'telegram' ),
			'url'   => 'https://t.me/share/url?url=' . rawurlencode( $url ) . '&text=' . rawurlencode( $title ),
		),
		'facebook' => array(
			'label' => autojobs_t( 'facebook' ),
			'url'   => 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $url ),
		),
	);

	$label = is_singular( 'job' ) ? autojobs_t( 'share_job' ) : autojobs_t( 'share_article' );

	echo '<div class="autojobs-share" data-autojobs-share>';
	echo '<span class="autojobs-share__label">' . esc_html( $label ) . '</span>';

	foreach ( $networks as $key => $network ) {
		echo '<a class="autojobs-share__link autojobs-share__link--' . esc_attr( $key ) . '" href="' . esc_url( $network['url'] ) . '" target="_blank" rel="noopener nofollow">' . autojobs_icon( $key, 18 ) . '<span>' . esc_html( $network['label'] ) . '</span></a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	echo '<button type="button" class="autojobs-share__link autojobs-share__link--copy" data-autojobs-copy="' . esc_url( $url ) . '">' . autojobs_icon( 'link', 18 ) . '<span data-autojobs-copy-label>' . esc_html( autojobs_t( 'copy_link' ) ) . '</span></button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	if ( is_singular( 'job' ) ) {
		echo '<button type="button" class="autojobs-share__link autojobs-share__link--native" data-autojobs-native-share data-title="' . esc_attr( $title ) . '" data-url="' . esc_url( $url ) . '" hidden>' . autojobs_icon( 'share', 18 ) . '<span>' . esc_html( autojobs_t( 'share' ) ) . '</span></button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	echo '</div>';
}

/**
 * Get terms for a filter select.
 *
 * @param string $taxonomy Taxonomy.
 * @return array<int,WP_Term>|array<int,mixed>
 */
function autojobs_filter_terms( $taxonomy ) {
	$terms = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => false,
			'number'     => 100,
		)
	);

	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Front-end filter bar.
 *
 * @return void
 */
function autojobs_filter_bar() {
	$selected = array(
		'job_category' => '',
		'job_location' => '',
		'job_type'     => '',
	);

	foreach ( array_keys( $selected ) as $taxonomy ) {
		if ( is_tax( $taxonomy ) ) {
			$term = get_queried_object();

			if ( $term instanceof WP_Term ) {
				$selected[ $taxonomy ] = $term->slug;
			}
		}

		$query_var = get_query_var( $taxonomy );

		if ( ! empty( $query_var ) ) {
			$selected[ $taxonomy ] = sanitize_title( $query_var );
		}

		if ( isset( $_GET[ $taxonomy ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$selected[ $taxonomy ] = sanitize_title( wp_unslash( $_GET[ $taxonomy ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}
	}

	$action = get_post_type_archive_link( 'job' );
	$action = $action ? $action : home_url( '/' );

	$fields = array(
		'job_category' => array(
			'label' => autojobs_t( 'filter_category' ),
			'all'   => autojobs_t( 'all_categories' ),
			'icon'  => 'briefcase',
		),
		'job_location' => array(
			'label' => autojobs_t( 'filter_location' ),
			'all'   => autojobs_t( 'all_locations' ),
			'icon'  => 'map-pin',
		),
		'job_type'     => array(
			'label' => autojobs_t( 'filter_type' ),
			'all'   => autojobs_t( 'all_types' ),
			'icon'  => 'clock',
		),
	);
	?>
	<form class="autojobs-filter" id="autojobs-filter" role="search" method="get" action="<?php echo esc_url( $action ); ?>" data-autojobs-filter>
		<div class="autojobs-filter__field autojobs-filter__field--keyword">
			<label class="autojobs-filter__label" for="autojobs-keyword"><?php echo esc_html( autojobs_t( 'filter_search_label' ) ); ?></label>
			<div class="autojobs-filter__control">
				<?php echo autojobs_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<input type="search" id="autojobs-keyword" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( autojobs_t( 'filter_keyword_ph' ) ); ?>" autocomplete="off">
			</div>
		</div>

		<?php foreach ( $fields as $name => $field ) : ?>
			<div class="autojobs-filter__field">
				<label class="autojobs-filter__label" for="autojobs-<?php echo esc_attr( $name ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
				<div class="autojobs-filter__control">
					<?php echo autojobs_icon( $field['icon'], 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<select id="autojobs-<?php echo esc_attr( $name ); ?>" name="<?php echo esc_attr( $name ); ?>">
						<option value=""><?php echo esc_html( $field['all'] ); ?></option>
						<?php foreach ( autojobs_filter_terms( $name ) as $term ) : ?>
							<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $selected[ $name ], $term->slug ); ?>><?php echo esc_html( autojobs_term_name( $term ) ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>
		<?php endforeach; ?>

		<div class="autojobs-filter__actions">
			<button type="submit" class="autojobs-btn autojobs-btn--primary"><?php echo autojobs_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( autojobs_t( 'search' ) ); ?></span></button>
			<button type="button" class="autojobs-filter__reset" data-autojobs-reset hidden><?php echo autojobs_icon( 'refresh', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( autojobs_t( 'reset' ) ); ?></span></button>
			<input type="hidden" name="autojobs_live" value="1">
		</div>
	</form>
	<?php
}

/**
 * Related jobs grid.
 *
 * @param int $post_id Current job.
 * @param int $limit   Limit.
 * @return void
 */
function autojobs_related_jobs( $post_id = 0, $limit = 3 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$terms   = wp_get_post_terms( $post_id, 'job_category', array( 'fields' => 'ids' ) );

	$args = array(
		'post_type'           => 'job',
		'posts_per_page'      => $limit,
		'post__not_in'        => array( $post_id ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
		'meta_query'          => array( autojobs_live_expiry_meta_query() ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
	);

	if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => 'job_category',
				'field'    => 'term_id',
				'terms'    => $terms,
			),
		);
	}

	$related = new WP_Query( $args );

	if ( ! $related->have_posts() ) {
		return;
	}
	?>
	<section class="autojobs-related">
		<header class="autojobs-section__head">
			<h2 class="autojobs-section__title"><?php echo esc_html( autojobs_t( 'related_jobs' ) ); ?></h2>
			<a class="autojobs-section__more" href="<?php echo esc_url( get_post_type_archive_link( 'job' ) ); ?>"><?php echo esc_html( autojobs_t( 'view_all_jobs' ) ); ?><?php echo autojobs_icon( 'arrow-left', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		</header>
		<div class="autojobs-grid">
			<?php
			while ( $related->have_posts() ) {
				$related->the_post();
				autojobs_render_job_card( get_the_ID() );
			}
			wp_reset_postdata();
			?>
		</div>
	</section>
	<?php
}

/**
 * Primary menu fallback (bilingual).
 *
 * @param array $args Menu args.
 * @return void
 */
function autojobs_primary_menu_fallback( $args = array() ) {
	$menu_class = ! empty( $args['menu_class'] ) ? $args['menu_class'] : 'autojobs-nav__list';

	$links = array(
		array(
			'url'   => home_url( '/' ),
			'label' => autojobs_t( 'nav_home' ),
		),
		array(
			'url'   => get_post_type_archive_link( 'job' ),
			'label' => autojobs_t( 'nav_jobs' ),
		),
	);

	$blog_page = (int) get_option( 'page_for_posts' );

	if ( $blog_page ) {
		$links[] = array(
			'url'   => get_permalink( $blog_page ),
			'label' => autojobs_t( 'nav_blog' ),
		);
	}

	$links[] = array(
		'url'   => autojobs_legal_url( 'about' ),
		'label' => autojobs_t( 'nav_about' ),
	);
	$links[] = array(
		'url'   => autojobs_legal_url( 'contact' ),
		'label' => autojobs_t( 'nav_contact' ),
	);

	echo '<ul class="' . esc_attr( $menu_class ) . '">';

	foreach ( $links as $link ) {
		if ( empty( $link['url'] ) ) {
			continue;
		}

		echo '<li><a href="' . esc_url( $link['url'] ) . '">' . esc_html( $link['label'] ) . '</a></li>';
	}

	echo '</ul>';
}

/**
 * Footer legal menu fallback (bilingual).
 *
 * @return void
 */
function autojobs_footer_pages_fallback() {
	$items = array(
		'about'      => autojobs_t( 'nav_about' ),
		'contact'    => autojobs_t( 'nav_contact' ),
		'privacy'    => 'ar' === autojobs_lang() ? 'سياسة الخصوصية' : 'Privacy Policy',
		'terms'      => 'ar' === autojobs_lang() ? 'اتفاقية الاستخدام' : 'Terms of Use',
		'disclaimer' => 'ar' === autojobs_lang() ? 'إخلاء المسؤولية' : 'Disclaimer',
		'cookies'    => 'ar' === autojobs_lang() ? 'سياسة الكوكيز' : 'Cookie Policy',
		'editorial'  => 'ar' === autojobs_lang() ? 'سياسة التحرير' : 'Editorial Policy',
		'faq'        => 'ar' === autojobs_lang() ? 'الأسئلة الشائعة' : 'FAQ',
	);

	echo '<ul class="autojobs-footer__list">';

	foreach ( $items as $key => $label ) {
		echo '<li><a href="' . esc_url( autojobs_legal_url( $key ) ) . '">' . esc_html( $label ) . '</a></li>';
	}

	echo '</ul>';
}

/**
 * Footer legal menu items for the AR/EN switcher (used in drawer).
 *
 * @return void
 */
function autojobs_legal_links_list() {
	$items = array(
		'privacy'    => 'ar' === autojobs_lang() ? 'سياسة الخصوصية' : 'Privacy Policy',
		'terms'      => 'ar' === autojobs_lang() ? 'اتفاقية الاستخدام' : 'Terms of Use',
		'disclaimer' => 'ar' === autojobs_lang() ? 'إخلاء المسؤولية' : 'Disclaimer',
		'cookies'    => 'ar' === autojobs_lang() ? 'سياسة الكوكيز' : 'Cookie Policy',
		'editorial'  => 'ar' === autojobs_lang() ? 'سياسة التحرير' : 'Editorial Policy',
		'faq'        => 'ar' === autojobs_lang() ? 'الأسئلة الشائعة' : 'FAQ',
		'about'      => autojobs_t( 'nav_about' ),
		'contact'    => autojobs_t( 'nav_contact' ),
	);

	echo '<ul class="autojobs-drawer__legal-list">';

	foreach ( $items as $key => $label ) {
		echo '<li><a href="' . esc_url( autojobs_legal_url( $key ) ) . '">' . esc_html( $label ) . '</a></li>';
	}

	echo '</ul>';
}

/**
 * Language switcher markup.
 *
 * @return void
 */
function autojobs_language_switch() {
	$lang  = autojobs_lang();
	$other = 'ar' === $lang ? 'en' : 'ar';
	?>
	<a class="autojobs-lang" href="<?php echo esc_url( autojobs_switch_url() ); ?>" aria-label="<?php echo esc_attr( autojobs_t( 'switch_language' ) ); ?>" title="<?php echo esc_attr( autojobs_t( 'switch_language' ) ); ?>">
		<?php echo autojobs_icon( 'globe', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<span class="autojobs-lang__current"><?php echo 'ar' === $lang ? 'AR' : 'EN'; ?></span>
		<span class="autojobs-lang__sep" aria-hidden="true">|</span>
		<span class="autojobs-lang__other"><?php echo 'ar' === $other ? 'AR' : 'EN'; ?></span>
	</a>
	<?php
}

/**
 * Sidebar auto widgets + manual widgets.
 *
 * @return void
 */
function autojobs_sidebar_widgets() {
	$categories = get_terms(
		array(
			'taxonomy'   => 'job_category',
			'hide_empty' => true,
			'number'     => 8,
			'orderby'    => 'count',
			'order'      => 'DESC',
		)
	);
	$locations = get_terms(
		array(
			'taxonomy'   => 'job_location',
			'hide_empty' => true,
			'number'     => 6,
			'orderby'    => 'count',
			'order'      => 'DESC',
		)
	);
	$tips = new WP_Query(
		array(
			'post_type'      => 'post',
			'posts_per_page' => 3,
			'no_found_rows'  => true,
			'ignore_sticky_posts' => true,
		)
	);
	$latest_jobs = new WP_Query(
		array(
			'post_type'      => 'job',
			'posts_per_page' => 4,
			'no_found_rows'  => true,
			'meta_query'     => array( autojobs_live_expiry_meta_query() ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		)
	);
	?>
	<aside class="autojobs-sidebar">
		<?php if ( is_active_sidebar( 'autojobs-sidebar' ) ) : ?>
			<?php dynamic_sidebar( 'autojobs-sidebar' ); ?>
		<?php endif; ?>

		<?php if ( ! is_wp_error( $categories ) && $categories ) : ?>
			<section class="autojobs-widget">
				<h2 class="autojobs-widget__title"><?php echo esc_html( autojobs_t( 'sidebar_trending' ) ); ?></h2>
				<ul class="autojobs-tax-list">
					<?php foreach ( $categories as $category ) : ?>
						<li>
							<a href="<?php echo esc_url( get_term_link( $category ) ); ?>">
								<span><?php echo autojobs_icon( 'briefcase', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( autojobs_term_name( $category ) ); ?></span>
								<span class="autojobs-tax-list__count"><?php echo esc_html( number_format_i18n( $category->count ) ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>

		<?php if ( ! is_wp_error( $locations ) && $locations ) : ?>
			<section class="autojobs-widget">
				<h2 class="autojobs-widget__title"><?php echo esc_html( autojobs_t( 'sidebar_countries' ) ); ?></h2>
				<ul class="autojobs-tax-list">
					<?php foreach ( $locations as $location ) : ?>
						<li>
							<a href="<?php echo esc_url( get_term_link( $location ) ); ?>">
								<span><?php echo autojobs_icon( 'map-pin', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( autojobs_term_name( $location ) ); ?></span>
								<span class="autojobs-tax-list__count"><?php echo esc_html( number_format_i18n( $location->count ) ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>

		<section class="autojobs-widget autojobs-widget--alerts">
			<h2 class="autojobs-widget__title"><?php echo esc_html( autojobs_t( 'sidebar_alerts' ) ); ?></h2>
			<p><?php echo esc_html( autojobs_t( 'sidebar_alerts_text' ) ); ?></p>
			<form class="autojobs-alerts-form" data-autojobs-alerts novalidate>
				<label class="screen-reader-text" for="autojobs-alert-email"><?php echo esc_html( autojobs_t( 'contact_email' ) ); ?></label>
				<input type="email" id="autojobs-alert-email" name="email" required placeholder="<?php echo esc_attr( autojobs_t( 'email_placeholder' ) ); ?>" autocomplete="email">
				<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'autojobs_alerts' ) ); ?>">
				<button type="submit" class="autojobs-btn autojobs-btn--primary autojobs-btn--block"><?php echo autojobs_icon( 'bell', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span data-autojobs-alert-label><?php echo esc_html( autojobs_t( 'subscribe' ) ); ?></span></button>
				<span class="autojobs-alerts-form__status" role="status" aria-live="polite"></span>
			</form>
		</section>

		<?php if ( $tips->have_posts() ) : ?>
			<section class="autojobs-widget">
				<h2 class="autojobs-widget__title"><?php echo esc_html( autojobs_t( 'sidebar_tips' ) ); ?></h2>
				<ul class="autojobs-mini-list">
					<?php
					while ( $tips->have_posts() ) {
						$tips->the_post();
						$tip_cover = function_exists( 'autojobs_post_image_url' ) ? autojobs_post_image_url( get_the_ID() ) : get_the_post_thumbnail_url( get_the_ID(), 'thumbnail' );
						?>
						<li class="autojobs-mini">
							<a class="autojobs-mini__thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
								<?php if ( $tip_cover ) : ?>
									<img src="<?php echo esc_url( $tip_cover ); ?>" alt="" width="60" height="45" loading="lazy" decoding="async">
								<?php endif; ?>
							</a>
							<span class="autojobs-mini__body">
								<a class="autojobs-mini__title" href="<?php the_permalink(); ?>"><?php echo esc_html( autojobs_title( get_the_ID() ) ); ?></a>
								<span class="autojobs-mini__meta"><?php echo esc_html( autojobs_date( get_post_time( 'U', false, get_the_ID() ) ) ); ?></span>
							</span>
						</li>
						<?php
					}
					wp_reset_postdata();
					?>
				</ul>
			</section>
		<?php endif; ?>

		<?php if ( $latest_jobs->have_posts() ) : ?>
			<section class="autojobs-widget">
				<h2 class="autojobs-widget__title"><?php echo esc_html( autojobs_t( 'sidebar_latest_jobs' ) ); ?></h2>
				<ul class="autojobs-mini-list">
					<?php
					while ( $latest_jobs->have_posts() ) {
						$latest_jobs->the_post();
						$mini_company = autojobs_company( get_the_ID() );
						?>
						<li class="autojobs-mini">
							<span class="autojobs-mini__body">
								<a class="autojobs-mini__title" href="<?php the_permalink(); ?>"><?php echo esc_html( autojobs_title( get_the_ID() ) ); ?></a>
								<span class="autojobs-mini__meta"><?php echo esc_html( $mini_company ? $mini_company : autojobs_job_terms( 'job_location', get_the_ID() ) ); ?></span>
							</span>
						</li>
						<?php
					}
					wp_reset_postdata();
					?>
				</ul>
			</section>
		<?php endif; ?>

		<?php autojobs_ad( 'sidebar' ); ?>
	</aside>
	<?php
}

<?php
/**
 * Search-engine and social metadata.
 *
 * WordPress already prints the title tag, the canonical link for singular
 * views and noindex for search results. This module fills the gaps Google and
 * social crawlers care about: a meta description for every view, a canonical
 * URL for archives (so filtered duplicates consolidate), and Open Graph /
 * Twitter card tags.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Collapse whitespace and cut text to a search-friendly length.
 *
 * @param string $text   Raw text (may contain HTML).
 * @param int    $length Maximum characters.
 * @return string
 */
function autojobs_seo_trim( $text, $length = 158 ) {
	$text = wp_strip_all_tags( (string) $text );
	$text = trim( preg_replace( '/\s+/u', ' ', $text ) );

	if ( '' === $text ) {
		return '';
	}

	if ( mb_strlen( $text, 'UTF-8' ) > $length ) {
		$text = mb_substr( $text, 0, $length - 1, 'UTF-8' );
		$text = rtrim( $text, " \t\n\r\0\x0B.,،-–—" ) . '…';
	}

	return $text;
}

/**
 * Meta description for the current view.
 *
 * @return string
 */
function autojobs_seo_description() {
	if ( is_404() ) {
		return '';
	}

	// The static front page is technically a page, but its excerpt is usually
	// empty; the site tagline reads far better as the homepage description.
	if ( is_front_page() ) {
		$text = (string) autojobs_site_tagline();

		if ( '' === trim( $text ) ) {
			$text = autojobs_t( 'hero_subtitle' );
		}

		return autojobs_seo_trim( $text );
	}

	if ( is_singular() ) {
		$post_id = (int) get_queried_object_id();
		$text    = '';

		if ( is_singular( 'job' ) ) {
			$text = (string) autojobs_job_description( $post_id );
		}

		if ( '' === trim( $text ) ) {
			$text = (string) get_post_field( 'post_excerpt', $post_id );
		}

		if ( '' === trim( $text ) ) {
			$text = (string) get_post_field( 'post_content', $post_id );
		}

		return autojobs_seo_trim( $text );
	}

	if ( is_home() ) {
		$page_id = (int) get_option( 'page_for_posts' );

		if ( $page_id ) {
			$text = (string) get_post_field( 'post_excerpt', $page_id );

			if ( '' === trim( $text ) ) {
				$text = (string) get_post_field( 'post_content', $page_id );
			}

			$text = autojobs_seo_trim( $text );

			if ( '' !== $text ) {
				return $text;
			}
		}

		return autojobs_seo_trim( autojobs_t( 'career_advice_sub' ) );
	}

	if ( is_post_type_archive( 'job' ) ) {
		return autojobs_seo_trim( autojobs_t( 'job_archive_text' ) );
	}

	if ( is_tax() || is_category() || is_tag() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term ) {
			$text = trim( (string) $term->description );

			if ( '' === $text ) {
				$text = sprintf( autojobs_t( 'archive_term_text' ), autojobs_term_name( $term ) );
			}

			return autojobs_seo_trim( $text );
		}
	}

	if ( is_search() ) {
		return autojobs_seo_trim( sprintf( autojobs_t( 'search_results_for' ), get_search_query() ) );
	}

	return '';
}

/**
 * Canonical URL for archives, the blog index and the homepage.
 *
 * Singular views already get rel="canonical" from WordPress core, so nothing is
 * printed there to avoid a duplicate tag. Filter parameters are deliberately
 * dropped: the clean archive is the canonical version of the same listing.
 *
 * @return string
 */
function autojobs_seo_canonical() {
	if ( is_singular() || is_search() || is_404() ) {
		return '';
	}

	$url = '';

	if ( is_front_page() ) {
		$url = home_url( '/' );
	} elseif ( is_home() ) {
		$page_id = (int) get_option( 'page_for_posts' );
		$url     = $page_id ? (string) get_permalink( $page_id ) : home_url( '/' );
	} elseif ( is_post_type_archive( 'job' ) ) {
		$url = (string) get_post_type_archive_link( 'job' );
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term ) {
			$link = get_term_link( $term );

			if ( ! is_wp_error( $link ) ) {
				$url = (string) $link;
			}
		}
	}

	if ( '' === $url ) {
		return '';
	}

	$paged = max( (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

	if ( $paged > 1 ) {
		$url = get_pagenum_link( $paged );
	}

	return $url;
}

/**
 * Representative image for social previews.
 *
 * @return string
 */
function autojobs_seo_image() {
	if ( is_front_page() ) {
		return AJ_URL . 'assets/images/hero-bg.jpg';
	}

	if ( is_singular() ) {
		$post_id = (int) get_queried_object_id();

		if ( has_post_thumbnail( $post_id ) ) {
			$thumb = get_the_post_thumbnail_url( $post_id, 'large' );

			if ( $thumb ) {
				return (string) $thumb;
			}
		}

		if ( function_exists( 'autojobs_cover_url' ) ) {
			$cover = (string) autojobs_cover_url( $post_id );

			if ( '' !== $cover ) {
				return $cover;
			}
		}
	}

	return AJ_URL . 'assets/images/hero-bg.jpg';
}

/**
 * Print description, canonical, Open Graph and Twitter tags.
 *
 * @return void
 */
function autojobs_seo_head() {
	if ( is_404() || is_feed() || is_robots() ) {
		return;
	}

	$description = autojobs_seo_description();
	$title       = html_entity_decode( wp_strip_all_tags( wp_get_document_title() ), ENT_QUOTES, 'UTF-8' );
	$canonical   = autojobs_seo_canonical();
	$image       = autojobs_seo_image();
	$language     = autojobs_lang();

	if ( '' !== $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}

	if ( '' !== $canonical ) {
		echo '<link rel="canonical" href="' . esc_url( $canonical ) . '">' . "\n";
	}

	echo '<meta property="og:site_name" content="' . esc_attr( autojobs_site_name() ) . '">' . "\n";
	echo '<meta property="og:locale" content="' . esc_attr( 'ar' === $language ? 'ar_AR' : 'en_US' ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( is_singular() && ! is_front_page() ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";

	if ( '' !== $description ) {
		echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	}

	$og_url = $canonical;

	if ( '' === $og_url ) {
		$og_url = is_singular() ? (string) get_permalink() : home_url( '/' );
	}

	echo '<meta property="og:url" content="' . esc_url( $og_url ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";

	if ( '' !== $description ) {
		echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
	}

	echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n";
}
add_action( 'wp_head', 'autojobs_seo_head', 6 );

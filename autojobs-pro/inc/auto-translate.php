<?php
/**
 * Automatic bilingual translation for imported content.
 *
 * Manual translations are stored in post/term meta. When the missing language
 * is selected, this module translates titles, terms and body paragraphs
 * automatically, caches the result (transients + meta) and falls back to the
 * original text whenever the translation service is unreachable.
 *
 * Long text is translated after paint through admin-ajax, so the page never
 * blocks on a remote request.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether a string contains Arabic letters.
 *
 * @param string $text Text.
 * @return bool
 */
function autojobs_has_arabic( $text ) {
	return (bool) preg_match( '/[\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{08A0}-\x{08FF}]/u', (string) $text );
}

/**
 * Whether a string contains a run of Latin letters.
 *
 * @param string $text Text.
 * @return bool
 */
function autojobs_has_latin( $text ) {
	return (bool) preg_match( '/[A-Za-z]{3,}/', (string) $text );
}

/**
 * Whether automatic translation is available for the current request.
 *
 * @return bool
 */
function autojobs_translation_enabled() {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return false;
	}

	return autojobs_option_enabled( 'autojobs_auto_translate', true );
}

/**
 * Whether a string still needs translating into the target language.
 *
 * @param string $text   Text.
 * @param string $target Target language.
 * @return bool
 */
function autojobs_needs_translation( $text, $target ) {
	$text = trim( (string) $text );

	if ( '' === $text ) {
		return false;
	}

	if ( 'en' === $target ) {
		return autojobs_has_arabic( $text );
	}

	return autojobs_has_latin( $text ) && ! autojobs_has_arabic( $text );
}

/**
 * Translate one string through the public Google endpoint, with MyMemory as a
 * fallback. Results are cached for 90 days; failures for 10 minutes.
 *
 * @param string $text   Source text.
 * @param string $target Target language code.
 * @return string Translated text, or an empty string when unavailable.
 */
function autojobs_remote_translate( $text, $target = 'ar' ) {
	$text = trim( wp_strip_all_tags( (string) $text ) );

	if ( '' === $text ) {
		return '';
	}

	$target = 'en' === $target ? 'en' : 'ar';
	$key    = 'aj_tr_' . md5( $target . '|' . $text );
	$cached = get_transient( $key );

	if ( is_string( $cached ) ) {
		return $cached;
	}

	if ( mb_strlen( $text, 'UTF-8' ) > 4500 ) {
		$text = mb_substr( $text, 0, 4500, 'UTF-8' );
	}

	$source     = autojobs_has_arabic( $text ) ? 'ar' : 'en';
	$translated = '';
	$url        = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=' . $source . '&tl=' . $target . '&dt=t&q=' . rawurlencode( $text );
	$response   = wp_remote_get(
		$url,
		array(
			'timeout'    => 4,
			'user-agent' => 'Mozilla/5.0 (compatible; AutoJobsPro/' . AJ_VERSION . ')',
		)
	);

	if ( ! is_wp_error( $response ) && 200 === (int) wp_remote_retrieve_response_code( $response ) ) {
		$body = json_decode( (string) wp_remote_retrieve_body( $response ), true );

		if ( isset( $body[0] ) && is_array( $body[0] ) ) {
			foreach ( $body[0] as $chunk ) {
				if ( isset( $chunk[0] ) && is_string( $chunk[0] ) ) {
					$translated .= $chunk[0];
				}
			}
		}
	}

	if ( '' === trim( $translated ) ) {
		$fallback = wp_remote_get(
			'https://api.mymemory.translated.net/get?q=' . rawurlencode( $text ) . '&langpair=' . $source . '|' . $target,
			array( 'timeout' => 4 )
		);

		if ( ! is_wp_error( $fallback ) && 200 === (int) wp_remote_retrieve_response_code( $fallback ) ) {
			$data = json_decode( (string) wp_remote_retrieve_body( $fallback ), true );

			if ( ! empty( $data['responseData']['translatedText'] ) ) {
				$translated = (string) $data['responseData']['translatedText'];
			}
		}
	}

	$translated = trim( $translated );

	set_transient( $key, $translated, '' !== $translated ? 90 * DAY_IN_SECONDS : 10 * MINUTE_IN_SECONDS );

	return $translated;
}

/**
 * Translate a string into the target language, returning the original text on
 * failure or when it already matches.
 *
 * @param string $text   Source text.
 * @param string $target Target language.
 * @return string
 */
function autojobs_translate_for( $text, $target = 'ar' ) {
	$text   = (string) $text;
	$target = 'en' === $target ? 'en' : 'ar';

	if ( ! autojobs_needs_translation( $text, $target ) ) {
		return $text;
	}

	$translated = autojobs_remote_translate( $text, $target );

	if ( '' === $translated ) {
		return $text;
	}

	if ( 'en' === $target && autojobs_has_arabic( $translated ) ) {
		return $text;
	}

	return $translated;
}

/**
 * Translate to Arabic when needed (kept for backwards compatibility).
 *
 * @param string $text Source text.
 * @return string
 */
function autojobs_translate_ar( $text ) {
	return autojobs_translate_for( $text, 'ar' );
}

/**
 * Whether the current request can afford a synchronous translation.
 *
 * Archives and the homepage render dozens of cards: those are translated in
 * the browser after paint so the page stays fast.
 *
 * @return bool
 */
function autojobs_can_translate_sync() {
	return is_singular() || is_tax() || is_category() || is_tag();
}

/**
 * Localized title with an automatic fallback, cached in post meta.
 *
 * @param int    $post_id Post ID.
 * @param string $title   Current title.
 * @param string $lang    Target language.
 * @return string
 */
function autojobs_title_auto( $post_id, $title, $lang ) {
	$post_id = (int) $post_id;
	$title   = (string) $title;
	$lang    = 'en' === $lang ? 'en' : 'ar';

	if ( ! $post_id || '' === $title || ! autojobs_needs_translation( $title, $lang ) ) {
		return $title;
	}

	if ( ! autojobs_translation_enabled() || ! autojobs_can_translate_sync() ) {
		return $title;
	}

	$meta_key = '_aj_title_' . $lang . '_auto';
	$cached   = (string) get_post_meta( $post_id, $meta_key, true );

	if ( '' !== $cached ) {
		return $cached;
	}

	$translated = autojobs_remote_translate( $title, $lang );

	if ( '' !== $translated && ! autojobs_needs_translation( $translated, $lang ) ) {
		update_post_meta( $post_id, $meta_key, $translated );

		return $translated;
	}

	return $title;
}

/**
 * Arabic title helper (backwards compatible wrapper).
 *
 * @param int    $post_id Post ID.
 * @param string $title   Title.
 * @return string
 */
function autojobs_title_ar_auto( $post_id, $title ) {
	return autojobs_title_auto( $post_id, $title, 'ar' );
}

/**
 * Localized name for a taxonomy term, cached in term meta.
 *
 * @param WP_Term $term Term.
 * @param string  $lang Target language.
 * @return string
 */
function autojobs_term_name_auto( $term, $lang ) {
	if ( ! $term instanceof WP_Term ) {
		return '';
	}

	$name = (string) $term->name;
	$lang = 'en' === $lang ? 'en' : 'ar';

	if ( '' === $name || ! autojobs_needs_translation( $name, $lang ) || ! autojobs_translation_enabled() || ! autojobs_can_translate_sync() ) {
		return $name;
	}

	$meta_key = '_aj_name_' . $lang . '_auto';
	$cached   = (string) get_term_meta( $term->term_id, $meta_key, true );

	if ( '' !== $cached ) {
		return $cached;
	}

	$translated = autojobs_remote_translate( $name, $lang );

	if ( '' !== $translated && ! autojobs_needs_translation( $translated, $lang ) ) {
		update_term_meta( $term->term_id, $meta_key, $translated );

		return $translated;
	}

	return $name;
}

/**
 * Arabic term name helper (backwards compatible wrapper).
 *
 * @param WP_Term $term Term.
 * @return string
 */
function autojobs_term_name_ar_auto( $term ) {
	return autojobs_term_name_auto( $term, 'ar' );
}

/**
 * Apply known translations to already-rendered content.
 *
 * @param string $content Content.
 * @param int    $post_id Post ID.
 * @param string $lang    Language.
 * @return string
 */
function autojobs_apply_translation_map( $content, $post_id, $lang ) {
	$map = get_post_meta( (int) $post_id, '_aj_content_' . $lang . '_map', true );

	if ( ! is_array( $map ) || ! $map ) {
		return $content;
	}

	foreach ( $map as $source => $translation ) {
		$source      = (string) $source;
		$translation = (string) $translation;

		if ( '' === $source || '' === $translation || $source === $translation ) {
			continue;
		}

		$content = str_replace( $source, $translation, $content );
	}

	return $content;
}

/**
 * Swap post content with the known translation of the active language.
 *
 * @param string $content Content.
 * @return string
 */
function autojobs_filter_translated_content( $content ) {
	if ( is_admin() || ! in_the_loop() || ! is_main_query() || ! is_singular( 'job' ) ) {
		return $content;
	}

	return autojobs_apply_translation_map( $content, get_the_ID(), autojobs_lang() );
}
add_filter( 'the_content', 'autojobs_filter_translated_content', 8 );

/**
 * Replace the Arabic site name inside page copy on the English view.
 *
 * @param string $content Content.
 * @return string
 */
function autojobs_filter_english_brand_content( $content ) {
	if ( is_admin() || 'en' !== autojobs_lang() ) {
		return $content;
	}

	$arabic_name = (string) get_option( 'blogname' );

	if ( '' !== $arabic_name && autojobs_has_arabic( $arabic_name ) ) {
		$content = str_replace( $arabic_name, autojobs_site_name(), $content );
	}

	return $content;
}
add_filter( 'the_content', 'autojobs_filter_english_brand_content', 9 );

/**
 * Translate the paragraphs of a job body after the page has painted.
 *
 * @return void
 */
function autojobs_ajax_translate_content() {
	$raw   = file_get_contents( 'php://input' );
	$input = json_decode( (string) $raw, true );

	if ( ! is_array( $input ) ) {
		$input = $_POST; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	}

	$nonce = isset( $input['nonce'] ) ? sanitize_text_field( (string) $input['nonce'] ) : '';

	if ( ! wp_verify_nonce( $nonce, 'autojobs_translate' ) ) {
		wp_send_json_error( array( 'message' => 'Invalid nonce' ), 403 );
	}

	$lang    = isset( $input['lang'] ) && 'en' === $input['lang'] ? 'en' : 'ar';
	$texts   = isset( $input['texts'] ) && is_array( $input['texts'] ) ? array_slice( $input['texts'], 0, 30 ) : array();
	$post_id = isset( $input['postId'] ) ? absint( $input['postId'] ) : 0;
	$out     = array();
	$map     = array();

	foreach ( $texts as $text ) {
		$text = trim( wp_strip_all_tags( (string) $text ) );

		if ( '' === $text ) {
			$out[] = '';
			continue;
		}

		if ( mb_strlen( $text, 'UTF-8' ) > 4000 ) {
			$text = mb_substr( $text, 0, 4000, 'UTF-8' );
		}

		$translated = autojobs_translate_for( $text, $lang );
		$out[]      = $translated;

		if ( $post_id && $translated !== $text ) {
			$map[ $text ] = $translated;
		}
	}

	if ( $post_id && $map ) {
		$meta  = '_aj_content_' . $lang . '_map';
		$saved = get_post_meta( $post_id, $meta, true );
		$saved = is_array( $saved ) ? $saved : array();
		$saved = array_slice( array_merge( $saved, $map ), -400, null, true );

		update_post_meta( $post_id, $meta, $saved );
	}

	wp_send_json_success( array( 'texts' => $out ) );
}
add_action( 'wp_ajax_autojobs_translate_content', 'autojobs_ajax_translate_content' );
add_action( 'wp_ajax_nopriv_autojobs_translate_content', 'autojobs_ajax_translate_content' );

/**
 * Load the progressive translator on the front end.
 *
 * @return void
 */
function autojobs_translate_assets() {
	if ( is_admin() || ! autojobs_translation_enabled() ) {
		return;
	}

	wp_enqueue_script(
		'autojobs-autotranslate',
		AJ_URL . 'assets/js/auto-translate.js',
		array(),
		AJ_VERSION,
		true
	);

	wp_localize_script(
		'autojobs-autotranslate',
		'autojobsTranslate',
		array(
			'endpoint' => admin_url( 'admin-ajax.php?action=autojobs_translate_content' ),
			'nonce'    => wp_create_nonce( 'autojobs_translate' ),
			'lang'     => autojobs_lang(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'autojobs_translate_assets', 30 );

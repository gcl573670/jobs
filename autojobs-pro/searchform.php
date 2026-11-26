<?php
/**
 * Search form.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$autojobs_search_id = 'autojobs-search-' . wp_unique_id();
?>
<form class="autojobs-searchform" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $autojobs_search_id ); ?>"><?php echo esc_html( autojobs_t( 'search' ) ); ?></label>
	<span class="autojobs-searchform__icon"><?php echo autojobs_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
	<input type="search" id="<?php echo esc_attr( $autojobs_search_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( autojobs_t( 'search_placeholder' ) ); ?>">
	<button type="submit" class="autojobs-btn autojobs-btn--primary"><?php echo esc_html( autojobs_t( 'search' ) ); ?></button>
</form>

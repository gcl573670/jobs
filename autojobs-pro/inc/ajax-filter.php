<?php
/**
 * Instant AJAX job filtering and pagination endpoint.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Meta query excluding expired jobs.
 *
 * @return array
 */
function autojobs_live_expiry_meta_query() {
	return array(
		'relation' => 'OR',
		array(
			'key'     => '_job_expiry_date',
			'compare' => 'NOT EXISTS',
		),
		array(
			'key'     => '_job_expiry_date',
			'value'   => current_time( 'Y-m-d' ),
			'compare' => '>=',
			'type'    => 'DATE',
		),
		array(
			'key'   => '_job_expiry_date',
			'value' => '',
		),
	);
}

/**
 * Handle a live filter request.
 *
 * @return void
 */
function autojobs_filter_jobs() {
	$keyword = isset( $_POST['keyword'] ) ? sanitize_text_field( wp_unslash( $_POST['keyword'] ) ) : '';
	$paged   = isset( $_POST['paged'] ) ? max( 1, absint( $_POST['paged'] ) ) : 1;

	$tax_query = array();

	foreach ( array( 'job_category', 'job_location', 'job_type' ) as $taxonomy ) {
		$slug = isset( $_POST[ $taxonomy ] ) ? sanitize_title( wp_unslash( $_POST[ $taxonomy ] ) ) : '';

		if ( '' !== $slug ) {
			$tax_query[] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => $slug,
			);
		}
	}

	if ( count( $tax_query ) > 1 ) {
		$tax_query['relation'] = 'AND';
	}

	$per_page = max( 3, min( 36, (int) get_theme_mod( 'autojobs_jobs_per_page', 12 ) ) );

	$args = array(
		'post_type'           => 'job',
		'post_status'         => 'publish',
		'posts_per_page'      => $per_page,
		'paged'               => $paged,
		's'                   => $keyword,
		'ignore_sticky_posts' => true,
		'meta_query'          => array( autojobs_live_expiry_meta_query() ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
	);

	if ( ! empty( $tax_query ) ) {
		$args['tax_query'] = $tax_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
	}

	$query = new WP_Query( $args );

	ob_start();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			autojobs_render_job_card( get_the_ID() );
		}
	} else {
		echo '<div class="autojobs-empty">';
		echo '<span class="autojobs-empty__icon">' . autojobs_icon( 'search', 30 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<h3 class="autojobs-empty__title">' . esc_html( autojobs_t( 'no_jobs_title' ) ) . '</h3>';
		echo '<p class="autojobs-empty__text">' . esc_html( autojobs_t( 'no_jobs_text' ) ) . '</p>';
		echo '<button type="button" class="autojobs-btn autojobs-btn--ghost" data-autojobs-reset-inline>' . esc_html( autojobs_t( 'view_all_jobs_btn' ) ) . '</button>';
		echo '</div>';
	}

	wp_reset_postdata();

	$html      = (string) ob_get_clean();
	$found     = (int) $query->found_posts;
	$max_pages = (int) $query->max_num_pages;
	$shown     = min( $found, $paged * $per_page );

	wp_send_json_success(
		array(
			'html'      => $html,
			'found'     => $found,
			'maxPages'  => $max_pages,
			'paged'     => $paged,
			'countText' => sprintf(
				autojobs_t( 'showing_x_of_y' ),
				number_format_i18n( $found ? $shown : 0 ),
				number_format_i18n( $found )
			),
		)
	);
}
add_action( 'wp_ajax_autojobs_filter_jobs', 'autojobs_filter_jobs' );
add_action( 'wp_ajax_nopriv_autojobs_filter_jobs', 'autojobs_filter_jobs' );

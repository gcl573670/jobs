<?php
/**
 * 404 — not found.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$autojobs_latest = new WP_Query(
	array(
		'post_type'      => 'job',
		'posts_per_page' => 3,
		'no_found_rows'  => true,
		'meta_query'     => array( autojobs_live_expiry_meta_query() ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
	)
);
?>
<div class="autojobs-container autojobs-404">
	<div class="autojobs-404__inner">
		<span class="autojobs-404__code" aria-hidden="true">404</span>
		<h1 class="autojobs-404__title"><?php echo esc_html( autojobs_t( 'not_found_title' ) ); ?></h1>
		<p class="autojobs-404__text"><?php echo esc_html( autojobs_t( 'not_found_text' ) ); ?></p>

		<div class="autojobs-404__search"><?php get_search_form(); ?></div>

		<a class="autojobs-btn autojobs-btn--primary" href="<?php echo esc_url( get_post_type_archive_link( 'job' ) ); ?>">
			<?php echo esc_html( autojobs_t( 'view_all_jobs_btn' ) ); ?>
			<?php echo autojobs_icon( 'arrow-left', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
	</div>

	<?php if ( $autojobs_latest->have_posts() ) : ?>
		<section class="autojobs-section autojobs-404__latest">
			<header class="autojobs-section__head">
				<div><h2 class="autojobs-section__title"><?php echo esc_html( autojobs_t( 'latest_jobs' ) ); ?></h2></div>
				<a class="autojobs-section__more" href="<?php echo esc_url( get_post_type_archive_link( 'job' ) ); ?>"><?php echo esc_html( autojobs_t( 'view_all_jobs' ) ); ?><?php echo autojobs_icon( 'arrow-left', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</header>
			<div class="autojobs-grid">
				<?php
				while ( $autojobs_latest->have_posts() ) {
					$autojobs_latest->the_post();
					autojobs_render_job_card( get_the_ID() );
				}
				wp_reset_postdata();
				?>
			</div>
		</section>
	<?php endif; ?>
</div>
<?php
get_footer();

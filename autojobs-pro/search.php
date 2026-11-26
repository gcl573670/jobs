<?php
/**
 * Search results: jobs first, then articles.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$autojobs_query  = get_search_query();
$autojobs_total  = (int) $GLOBALS['wp_query']->found_posts;

$autojobs_jobs = new WP_Query(
	array(
		'post_type'           => 'job',
		'post_status'         => 'publish',
		'posts_per_page'      => 9,
		's'                   => $autojobs_query,
		'ignore_sticky_posts' => true,
		'meta_query'          => array( autojobs_live_expiry_meta_query() ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
	)
);

$autojobs_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 6,
		's'                   => $autojobs_query,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
?>
<div class="autojobs-page-head">
	<div class="autojobs-container">
		<?php autojobs_breadcrumbs(); ?>
		<h1 class="autojobs-page-head__title"><?php echo esc_html( autojobs_t( 'search_title' ) ); ?></h1>
		<p class="autojobs-page-head__text">
			<?php echo esc_html( sprintf( autojobs_t( 'search_found' ), number_format_i18n( $autojobs_total ), $autojobs_query ) ); ?>
		</p>
		<div class="autojobs-page-head__search"><?php get_search_form(); ?></div>
	</div>
</div>

<div class="autojobs-container autojobs-search">
	<section class="autojobs-search__section">
		<h2 class="autojobs-section__title"><?php echo esc_html( autojobs_t( 'nav_jobs' ) ); ?></h2>

		<?php if ( $autojobs_jobs->have_posts() ) : ?>
			<div class="autojobs-grid">
				<?php
				while ( $autojobs_jobs->have_posts() ) {
					$autojobs_jobs->the_post();
					autojobs_render_job_card( get_the_ID() );
				}
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<div class="autojobs-empty">
				<span class="autojobs-empty__icon"><?php echo autojobs_icon( 'search', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h3 class="autojobs-empty__title"><?php echo esc_html( autojobs_t( 'no_jobs_title' ) ); ?></h3>
				<p class="autojobs-empty__text"><?php echo esc_html( autojobs_t( 'search_no_jobs' ) ); ?></p>
				<a class="autojobs-btn autojobs-btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'job' ) ); ?>"><?php echo esc_html( autojobs_t( 'view_all_jobs_btn' ) ); ?></a>
			</div>
		<?php endif; ?>
	</section>

	<?php if ( $autojobs_posts->have_posts() ) : ?>
		<section class="autojobs-search__section">
			<h2 class="autojobs-section__title"><?php echo esc_html( autojobs_t( 'articles_and_tips' ) ); ?></h2>
			<div class="autojobs-tips-grid autojobs-tips-grid--compact">
				<?php
				while ( $autojobs_posts->have_posts() ) {
					$autojobs_posts->the_post();
					$autojobs_thumb = autojobs_post_image_url( get_the_ID() );
					?>
					<article class="autojobs-tip">
						<a class="autojobs-tip__thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php if ( $autojobs_thumb ) : ?>
								<img src="<?php echo esc_url( $autojobs_thumb ); ?>" alt="" width="600" height="315" loading="lazy" decoding="async">
							<?php endif; ?>
						</a>
						<div class="autojobs-tip__body">
							<span class="autojobs-tip__meta"><?php echo esc_html( autojobs_date( get_post_time( 'U', false, get_the_ID() ) ) ); ?></span>
							<h3 class="autojobs-tip__title"><a href="<?php the_permalink(); ?>"><?php echo esc_html( autojobs_title( get_the_ID() ) ); ?></a></h3>
						</div>
					</article>
					<?php
				}
				wp_reset_postdata();
				?>
			</div>
		</section>
	<?php endif; ?>
</div>
<?php
get_footer();

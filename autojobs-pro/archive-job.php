<?php
/**
 * Job archive.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$autojobs_is_tax   = is_tax();
$autojobs_term     = $autojobs_is_tax ? get_queried_object() : null;
$autojobs_title    = $autojobs_is_tax && $autojobs_term instanceof WP_Term ? autojobs_term_name( $autojobs_term ) : autojobs_t( 'job_archive_title' );
$autojobs_desc     = $autojobs_is_tax && $autojobs_term instanceof WP_Term
	? sprintf( autojobs_t( 'archive_term_text' ), autojobs_term_name( $autojobs_term ) )
	: autojobs_t( 'job_archive_text' );
$autojobs_found    = (int) $GLOBALS['wp_query']->found_posts;
?>
<div class="autojobs-page-head">
	<div class="autojobs-container">
		<?php autojobs_breadcrumbs(); ?>
		<h1 class="autojobs-page-head__title"><?php echo esc_html( $autojobs_title ); ?></h1>
		<p class="autojobs-page-head__text"><?php echo esc_html( $autojobs_desc ); ?></p>
		<span class="autojobs-page-head__count">
			<?php echo autojobs_icon( 'briefcase', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php echo esc_html( sprintf( autojobs_t( 'archive_count' ), number_format_i18n( $autojobs_found ) ) ); ?></span>
		</span>
	</div>
</div>

<div class="autojobs-container autojobs-archive">
	<?php autojobs_filter_bar(); ?>

	<div class="autojobs-with-sidebar">
		<div class="autojobs-with-sidebar__main">
			<div class="autojobs-grid" data-autojobs-results>
				<?php
				if ( have_posts() ) {
					while ( have_posts() ) {
						the_post();
						autojobs_render_job_card( get_the_ID() );
					}
				} else {
					echo '<div class="autojobs-empty"><span class="autojobs-empty__icon">' . autojobs_icon( 'search', 30 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					echo '<h2 class="autojobs-empty__title">' . esc_html( autojobs_t( 'no_archive_jobs' ) ) . '</h2>';
					echo '<p class="autojobs-empty__text">' . esc_html( autojobs_t( 'no_archive_jobs_text' ) ) . '</p>';
					echo '<a class="autojobs-btn autojobs-btn--ghost" href="' . esc_url( get_post_type_archive_link( 'job' ) ) . '">' . esc_html( autojobs_t( 'browse_archive' ) ) . '</a></div>';
				}
				?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => autojobs_t( 'prev_page' ),
					'next_text' => autojobs_t( 'next_page' ),
					'class'     => 'autojobs-pagination',
				)
			);
			?>
		</div>

		<?php get_sidebar(); ?>
	</div>
</div>
<?php
get_footer();
